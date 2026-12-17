<?php
namespace DYD\AI;

class AI_Service {
    private $api_key;
    private $api_provider = 'replicate'; // Can be 'replicate' or 'huggingface'
    
    public function __construct() {
        // Get API key from WordPress options
        $this->api_key = get_option('dyd_ai_api_key', '');
    }
    
    /**
     * Generate AI images of user wearing different dress designs
     */
    public function generate_dress_images($design_id, $image_url) {
        global $wpdb;
        
        // Get design details
        $designs_table = $wpdb->prefix . 'dyd_designs';
        $design = $wpdb->get_row($wpdb->prepare("SELECT * FROM $designs_table WHERE id = %d", $design_id));
        
        if (!$design) {
            return false;
        }
        
        // Step 1: Process image (background removal, pose detection)
        $processed_image = $this->process_image($image_url);
        if (!$processed_image) {
            update_post_meta($design_id, 'dyd_error', 'Image processing failed');
            return false;
        }
        
        // Update design with processed image
        $wpdb->update($designs_table, ['processed_image' => $processed_image], ['id' => $design_id]);
        
        // Step 2: Generate prompts for different dress variations
        $prompts = $this->generate_prompts($design);
        
        // Step 3: Generate images for each prompt
        $generated_images = [];
        $images_table = $wpdb->prefix . 'dyd_generated_images';
        
        foreach ($prompts as $index => $prompt) {
            $image_url_result = $this->generate_image($processed_image, $prompt);
            
            if ($image_url_result) {
                $generated_images[] = $image_url_result;
                
                // Save to database
                $wpdb->insert($images_table, [
                    'design_id' => $design_id,
                    'image_url' => $image_url_result,
                    'variation_index' => $index,
                ]);
            }
        }
        
        // Update design status
        if (count($generated_images) > 0) {
            $wpdb->update($designs_table, ['status' => 'completed'], ['id' => $design_id]);
            
            // Save AI prompt used
            $wpdb->update($designs_table, ['ai_prompt' => wp_json_encode($prompts)], ['id' => $design_id]);
        } else {
            $wpdb->update($designs_table, ['status' => 'failed'], ['id' => $design_id]);
        }
        
        return count($generated_images) > 0;
    }
    
    /**
     * Process image: remove background and normalize pose
     */
    private function process_image($image_url) {
        // Download image first
        $image_path = $this->download_image($image_url);
        if (!$image_path) {
            return false;
        }
        
        // Remove background using rembg or similar
        $bg_removed = $this->remove_background($image_path);
        if (!$bg_removed) {
            return false;
        }
        
        // Optional: Pose normalization could be added here
        
        return $bg_removed;
    }
    
    /**
     * Download image to local storage
     */
    private function download_image($image_url) {
        $image_name = 'source_' . time() . '.jpg';
        $image_path = DYD_UPLOADS_DIR . '/' . $image_name;
        
        $response = wp_remote_get($image_url);
        if (is_wp_error($response)) {
            return false;
        }
        
        $image_data = wp_remote_retrieve_body($response);
        file_put_contents($image_path, $image_data);
        
        return $image_path;
    }
    
    /**
     * Remove background from image using API or local processing
     */
    private function remove_background($image_path) {
        // Using Replicate API for background removal
        if ($this->api_provider === 'replicate') {
            return $this->remove_bg_replicate($image_path);
        }
        
        // Alternative: local processing with Python
        return $this->remove_bg_local($image_path);
    }
    
    /**
     * Remove background using Replicate API
     */
    private function remove_bg_replicate($image_path) {
        if (!$this->api_key) {
            return false;
        }
        
        // Read image file
        $image_data = base64_encode(file_get_contents($image_path));
        
        $response = wp_remote_post('https://api.replicate.com/v1/predictions', [
            'headers' => [
                'Authorization' => 'Token ' . $this->api_key,
                'Content-Type' => 'application/json',
            ],
            'body' => wp_json_encode([
                'version' => 'fb77289e41aaf4d91646e399574dd3c33cb53f0ba4b2626eb2e24ddeb84bf07b',
                'input' => [
                    'image' => 'data:image/jpeg;base64,' . $image_data,
                ],
            ]),
        ]);
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $result = json_decode(wp_remote_retrieve_body($response), true);
        
        if (!isset($result['urls']['get'])) {
            return false;
        }
        
        // Poll for result
        $prediction_url = $result['urls']['get'];
        $output = $this->poll_replicate($prediction_url);
        
        if ($output && isset($output['output'])) {
            // Download output image
            $output_name = 'bg_removed_' . time() . '.png';
            $output_path = DYD_UPLOADS_DIR . '/' . $output_name;
            
            $response = wp_remote_get($output['output'][0]);
            if (!is_wp_error($response)) {
                file_put_contents($output_path, wp_remote_retrieve_body($response));
                return $output_path;
            }
        }
        
        return false;
    }
    
    /**
     * Remove background using local Python script
     */
    private function remove_bg_local($image_path) {
        // This would require rembg to be installed: pip install rembg
        $output_path = DYD_UPLOADS_DIR . '/bg_removed_' . time() . '.png';
        
        $command = 'python -m rembg i ' . escapeshellarg($image_path) . ' ' . escapeshellarg($output_path);
        $output = [];
        $status = null;
        
        exec($command, $output, $status);
        
        if ($status === 0 && file_exists($output_path)) {
            return $output_path;
        }
        
        return false;
    }
    
    /**
     * Generate prompts for dress variations
     */
    private function generate_prompts($design) {
        $base_prompt = sprintf(
            'A realistic professional fashion photo of a woman wearing a %s %s %s dress designed for %s, %s style, perfect fit, elegant, studio lighting, high quality, detailed fabric texture, professional photography',
            $design->fabric_vibe,
            $design->color,
            $design->dress_style,
            $design->occasion,
            $this->get_style_descriptor($design->fabric_vibe)
        );
        
        $variations = [
            $base_prompt,
            str_replace('studio lighting', 'natural daylight, outdoor setting', $base_prompt),
            str_replace('studio lighting', 'elegant evening lighting, dramatic shadows', $base_prompt),
            sprintf(
                'Close-up detailed shot of a %s %s dress, %s fabric, worn by a woman, professional fashion photography, studio lighting',
                $design->color,
                $design->dress_style,
                $design->fabric_vibe
            ),
            str_replace('woman wearing', 'woman in profile wearing', $base_prompt),
            sprintf(
                'A woman wearing a beautiful %s %s gown with %s aesthetic, full body shot, jewelry, professional makeup, fashion magazine quality',
                $design->color,
                $design->dress_style,
                $design->fabric_vibe
            ),
        ];
        
        return array_slice($variations, 0, 6);
    }
    
    /**
     * Get stylistic descriptor based on fabric/vibe
     */
    private function get_style_descriptor($fabric_vibe) {
        $descriptors = [
            'luxury' => 'luxurious, sophisticated, premium',
            'minimal' => 'minimalist, clean lines, modern',
            'bold' => 'bold, vibrant, statement-making',
            'elegant' => 'elegant, refined, sophisticated',
            'casual' => 'casual, relaxed, comfortable',
            'royal' => 'regal, opulent, kingdom-worthy',
        ];
        
        return $descriptors[$fabric_vibe] ?? 'beautiful, stylish';
    }
    
    /**
     * Generate image using Replicate API with inpainting/virtual try-on
     */
    private function generate_image($processed_image, $prompt) {
        if (!$this->api_key) {
            return false;
        }
        
        // Use Stable Diffusion for image generation
        $image_data = base64_encode(file_get_contents($processed_image));
        
        $response = wp_remote_post('https://api.replicate.com/v1/predictions', [
            'headers' => [
                'Authorization' => 'Token ' . $this->api_key,
                'Content-Type' => 'application/json',
            ],
            'body' => wp_json_encode([
                'version' => 'db21e45d3f7023abc2f8db89ff321cba54d00e690cb469f9c028106e1b621b73',
                'input' => [
                    'prompt' => $prompt,
                    'image' => 'data:image/png;base64,' . $image_data,
                    'width' => 768,
                    'height' => 1024,
                    'num_outputs' => 1,
                    'scheduler' => 'K_EULER',
                    'num_inference_steps' => 25,
                    'guidance_scale' => 7.5,
                ],
            ]),
        ]);
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $result = json_decode(wp_remote_retrieve_body($response), true);
        
        if (!isset($result['urls']['get'])) {
            return false;
        }
        
        // Poll for result
        $output = $this->poll_replicate($result['urls']['get']);
        
        if ($output && isset($output['output'])) {
            // Download and save output image
            $output_name = 'generated_' . time() . '_' . rand(100, 999) . '.jpg';
            $output_path = DYD_UPLOADS_DIR . '/' . $output_name;
            
            $response = wp_remote_get($output['output'][0]);
            if (!is_wp_error($response)) {
                file_put_contents($output_path, wp_remote_retrieve_body($response));
                
                // Return public URL
                return DYD_UPLOADS_URL . '/' . $output_name;
            }
        }
        
        return false;
    }
    
    /**
     * Poll Replicate API for prediction result
     */
    private function poll_replicate($prediction_url, $max_attempts = 30) {
        $attempt = 0;
        
        while ($attempt < $max_attempts) {
            $response = wp_remote_get($prediction_url, [
                'headers' => [
                    'Authorization' => 'Token ' . $this->api_key,
                ],
            ]);
            
            if (is_wp_error($response)) {
                sleep(2);
                $attempt++;
                continue;
            }
            
            $result = json_decode(wp_remote_retrieve_body($response), true);
            
            if ($result['status'] === 'succeeded') {
                return $result;
            }
            
            if ($result['status'] === 'failed') {
                return false;
            }
            
            // Wait before next attempt
            sleep(2);
            $attempt++;
        }
        
        return false;
    }
}
