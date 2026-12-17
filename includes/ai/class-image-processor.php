<?php
namespace DYD\AI;

class Image_Processor {
    /**
     * Remove background from image using Python rembg library
     */
    public static function remove_background_local($image_path) {
        // Check if rembg is installed
        $check_cmd = 'python3 -c "import rembg" 2>/dev/null && echo "ok"';
        $output = shell_exec($check_cmd);
        
        if (trim($output) !== 'ok') {
            return null; // rembg not installed
        }
        
        $output_path = DYD_UPLOADS_DIR . '/bg_removed_' . time() . '.png';
        
        // Run rembg on image
        $command = sprintf(
            'python3 -m rembg i %s %s 2>&1',
            escapeshellarg($image_path),
            escapeshellarg($output_path)
        );
        
        $output = [];
        $status = null;
        exec($command, $output, $status);
        
        if ($status === 0 && file_exists($output_path)) {
            return $output_path;
        }
        
        // Log error for debugging
        error_log('Background removal failed: ' . implode("\n", $output));
        return null;
    }
    
    /**
     * Resize image to standard dimensions
     */
    public static function resize_image($image_path, $width = 768, $height = 1024) {
        $image_editor = wp_get_image_editor($image_path);
        
        if (is_wp_error($image_editor)) {
            return null;
        }
        
        // Calculate center crop
        $image_editor->resize($width, $height, true);
        
        $resized = $image_editor->save();
        
        if (is_wp_error($resized)) {
            return null;
        }
        
        return $resized['path'];
    }
    
    /**
     * Add watermark to image
     */
    public static function add_watermark($image_path, $watermark_text = 'Preview') {
        if (!extension_loaded('gd')) {
            return $image_path; // GD required for watermark
        }
        
        $image = imagecreatefromjpeg($image_path);
        
        if (!$image) {
            return $image_path;
        }
        
        // Get image dimensions
        $width = imagesx($image);
        $height = imagesy($image);
        
        // Create semi-transparent overlay
        $overlay = imagecreatetruecolor($width, $height);
        imagesavealpha($overlay, true);
        
        $transparent = imagecolorallocatealpha($overlay, 255, 255, 255, 127);
        imagefill($overlay, 0, 0, $transparent);
        
        // Add watermark text
        $textColor = imagecolorallocate($image, 255, 255, 255);
        $fontSize = 5;
        $textWidth = imagefontwidth($fontSize) * strlen($watermark_text);
        $textX = ($width - $textWidth) / 2;
        $textY = $height - 60;
        
        // Add text with shadow
        imagestring($image, $fontSize, $textX + 1, $textY + 1, $watermark_text, imagecolorallocate($image, 0, 0, 0));
        imagestring($image, $fontSize, $textX, $textY, $watermark_text, $textColor);
        
        // Save watermarked image
        $output_path = DYD_UPLOADS_DIR . '/watermarked_' . time() . '.jpg';
        imagejpeg($image, $output_path, 90);
        
        imagedestroy($image);
        imagedestroy($overlay);
        
        return $output_path;
    }
    
    /**
     * Validate image dimensions and quality
     */
    public static function validate_image($image_path) {
        if (!file_exists($image_path)) {
            return false;
        }
        
        $size = getimagesize($image_path);
        
        if (!$size) {
            return false;
        }
        
        list($width, $height) = $size;
        
        // Check minimum dimensions (full body photo)
        if ($width < 300 || $height < 500) {
            return false;
        }
        
        // Check aspect ratio (should be roughly portrait)
        $ratio = $height / $width;
        if ($ratio < 1.2 || $ratio > 2.5) {
            return false;
        }
        
        // Check file size
        $file_size = filesize($image_path);
        if ($file_size > 10 * 1024 * 1024) { // 10MB
            return false;
        }
        
        return true;
    }
    
    /**
     * Extract pose information from image (optional - for future use)
     */
    public static function detect_pose($image_path) {
        // This could use OpenPose or MediaPipe for pose detection
        // For now, returns placeholder
        return [
            'estimated_pose' => 'standing',
            'face_visible' => true,
            'full_body_visible' => true,
        ];
    }
    
    /**
     * Compress image for faster processing
     */
    public static function compress_image($image_path, $quality = 85) {
        $image_editor = wp_get_image_editor($image_path);
        
        if (is_wp_error($image_editor)) {
            return null;
        }
        
        $compressed = $image_editor->save(null, null, null, $quality);
        
        if (is_wp_error($compressed)) {
            return null;
        }
        
        return $compressed['path'];
    }
}
