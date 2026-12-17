<?php
namespace DYD\API;

class API {
    private $namespace = 'dyd/v1';
    
    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }
    
    public function register_routes() {
        // Form submission endpoint
        register_rest_route($this->namespace, '/submit-form', [
            'methods' => 'POST',
            'callback' => [$this, 'submit_form'],
            'permission_callback' => '__return_true',
        ]);
        
        // Image upload endpoint
        register_rest_route($this->namespace, '/upload-image', [
            'methods' => 'POST',
            'callback' => [$this, 'upload_image'],
            'permission_callback' => '__return_true',
        ]);
        
        // Get design results
        register_rest_route($this->namespace, '/get-results/(?P<design_id>\d+)', [
            'methods' => 'GET',
            'callback' => [$this, 'get_results'],
            'permission_callback' => '__return_true',
        ]);
        
        // Submit quote
        register_rest_route($this->namespace, '/submit-quote', [
            'methods' => 'POST',
            'callback' => [$this, 'submit_quote'],
            'permission_callback' => '__return_true',
        ]);
        
        // Get design status
        register_rest_route($this->namespace, '/get-status/(?P<design_id>\d+)', [
            'methods' => 'GET',
            'callback' => [$this, 'get_status'],
            'permission_callback' => '__return_true',
        ]);
    }
    
    public function submit_form($request) {
        global $wpdb;
        
        $params = $request->get_json_params();
        
        // Validate input
        $required_fields = ['occasion', 'dress_style', 'color', 'fabric_vibe', 'user_email', 'user_name'];
        foreach ($required_fields as $field) {
            if (empty($params[$field])) {
                return new \WP_Error('missing_field', "Missing required field: $field", ['status' => 400]);
            }
        }
        
        // Insert design record
        $design_data = [
            'user_email' => sanitize_email($params['user_email']),
            'user_name' => sanitize_text_field($params['user_name']),
            'user_phone' => sanitize_text_field($params['user_phone'] ?? ''),
            'occasion' => sanitize_text_field($params['occasion']),
            'dress_style' => sanitize_text_field($params['dress_style']),
            'color' => sanitize_text_field($params['color']),
            'fabric_vibe' => sanitize_text_field($params['fabric_vibe']),
            'user_id' => get_current_user_id(),
            'status' => 'pending',
        ];
        
        $designs_table = $wpdb->prefix . 'dyd_designs';
        $result = $wpdb->insert($designs_table, $design_data);
        
        if (!$result) {
            return new \WP_Error('db_error', 'Failed to save design', ['status' => 500]);
        }
        
        $design_id = $wpdb->insert_id;
        
        return [
            'success' => true,
            'design_id' => $design_id,
            'message' => 'Design saved successfully',
        ];
    }
    
    public function upload_image($request) {
        if (empty($_FILES['image'])) {
            return new \WP_Error('no_image', 'No image uploaded', ['status' => 400]);
        }
        
        $design_id = $request->get_param('design_id');
        if (!$design_id) {
            return new \WP_Error('missing_id', 'Design ID required', ['status' => 400]);
        }
        
        $file = $_FILES['image'];
        
        // Validate file type
        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($file['type'], $allowed_types)) {
            return new \WP_Error('invalid_type', 'Invalid image type', ['status' => 400]);
        }
        
        // Upload image
        require_once(ABSPATH . 'wp-admin/includes/image.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');
        
        // Create custom upload directory
        if (!file_exists(DYD_UPLOADS_DIR)) {
            wp_mkdir_p(DYD_UPLOADS_DIR);
        }
        
        $upload = wp_handle_upload($file, ['test_form' => false]);
        
        if (isset($upload['error'])) {
            return new \WP_Error('upload_error', $upload['error'], ['status' => 500]);
        }
        
        // Save image path to design
        global $wpdb;
        $designs_table = $wpdb->prefix . 'dyd_designs';
        $wpdb->update($designs_table, ['upload_image' => $upload['url']], ['id' => $design_id]);
        
        // Trigger background processing
        $this->queue_ai_generation($design_id, $upload['url']);
        
        return [
            'success' => true,
            'image_url' => $upload['url'],
            'file_path' => $upload['file'],
            'message' => 'Image uploaded successfully. Processing started...',
        ];
    }
    
    public function get_results($request) {
        global $wpdb;
        
        $design_id = (int) $request['design_id'];
        
        $images_table = $wpdb->prefix . 'dyd_generated_images';
        $images = $wpdb->get_results(
            $wpdb->prepare("SELECT * FROM $images_table WHERE design_id = %d ORDER BY variation_index ASC", $design_id)
        );
        
        return [
            'design_id' => $design_id,
            'images' => $images,
            'count' => count($images),
        ];
    }
    
    public function submit_quote($request) {
        global $wpdb;
        
        $params = $request->get_json_params();
        $design_id = $params['design_id'];
        $image_id = $params['image_id'];
        
        if (!$design_id || !$image_id) {
            return new \WP_Error('missing_params', 'Missing design or image ID', ['status' => 400]);
        }
        
        // Mark image as selected
        $images_table = $wpdb->prefix . 'dyd_generated_images';
        $wpdb->update($images_table, ['is_selected' => true], ['id' => $image_id]);
        
        // Create quote record
        $quotes_table = $wpdb->prefix . 'dyd_quotes';
        $quote_data = [
            'design_id' => $design_id,
            'selected_image_id' => $image_id,
            'quote_status' => 'pending',
        ];
        
        $wpdb->insert($quotes_table, $quote_data);
        $quote_id = $wpdb->insert_id;
        
        // Send notification email
        $this->send_quote_notification($design_id, $image_id, $quote_id);
        
        return [
            'success' => true,
            'quote_id' => $quote_id,
            'message' => 'Quote request submitted successfully',
        ];
    }
    
    public function get_status($request) {
        global $wpdb;
        
        $design_id = (int) $request['design_id'];
        $designs_table = $wpdb->prefix . 'dyd_designs';
        
        $design = $wpdb->get_row(
            $wpdb->prepare("SELECT * FROM $designs_table WHERE id = %d", $design_id)
        );
        
        if (!$design) {
            return new \WP_Error('not_found', 'Design not found', ['status' => 404]);
        }
        
        return [
            'design_id' => $design_id,
            'status' => $design->status,
            'created_at' => $design->created_at,
            'updated_at' => $design->updated_at,
        ];
    }
    
    private function queue_ai_generation($design_id, $image_url) {
        // This will be called via background job
        update_option('dyd_processing_' . $design_id, [
            'status' => 'queued',
            'image_url' => $image_url,
            'timestamp' => current_time('mysql'),
        ]);
        
        // Schedule background task (using WordPress cron)
        wp_schedule_single_event(time(), 'dyd_process_ai_generation', [$design_id]);
    }
    
    private function send_quote_notification($design_id, $image_id, $quote_id) {
        global $wpdb;
        
        $designs_table = $wpdb->prefix . 'dyd_designs';
        $design = $wpdb->get_row($wpdb->prepare("SELECT * FROM $designs_table WHERE id = %d", $design_id));
        
        if (!$design) return;
        
        // Admin notification
        $admin_email = get_option('admin_email');
        $subject = sprintf(__('New Design Quote Request - #%d', 'design-your-dress'), $quote_id);
        $message = sprintf(
            __("New quote request submitted:\n\nFrom: %s (%s)\nPhone: %s\nDesign ID: %d\n\nDesign Details:\nOccasion: %s\nStyle: %s\nColor: %s\nFabric/Vibe: %s", 'design-your-dress'),
            $design->user_name,
            $design->user_email,
            $design->user_phone,
            $design_id,
            $design->occasion,
            $design->dress_style,
            $design->color,
            $design->fabric_vibe
        );
        
        wp_mail($admin_email, $subject, $message);
        
        // Customer notification
        $customer_subject = __('Your Design Quote Request Received', 'design-your-dress');
        $customer_message = sprintf(
            __("Thank you %s!\n\nWe've received your dress design request. Our team will review and send you a quote soon.\n\nRequest ID: %d\n\nBest regards,\nOur Design Team", 'design-your-dress'),
            $design->user_name,
            $quote_id
        );
        
        wp_mail($design->user_email, $customer_subject, $customer_message);
    }
}
