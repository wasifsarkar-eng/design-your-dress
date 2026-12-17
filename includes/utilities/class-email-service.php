<?php
namespace DYD\Utilities;

class Email_Service {
    /**
     * Send quote notification to admin
     */
    public static function send_admin_notification($design_id, $image_id, $quote_id) {
        global $wpdb;
        
        $designs_table = $wpdb->prefix . 'dyd_designs';
        $images_table = $wpdb->prefix . 'dyd_generated_images';
        
        $design = $wpdb->get_row($wpdb->prepare("SELECT * FROM $designs_table WHERE id = %d", $design_id));
        $image = $wpdb->get_row($wpdb->prepare("SELECT * FROM $images_table WHERE id = %d", $image_id));
        
        if (!$design || !$image) {
            return false;
        }
        
        $admin_email = get_option('dyd_admin_email', get_option('admin_email'));
        
        $subject = sprintf(
            __('[New Quote] Design Request #%d from %s', 'design-your-dress'),
            $quote_id,
            $design->user_name
        );
        
        $message = self::get_admin_email_template($design, $image, $quote_id);
        
        return wp_mail($admin_email, $subject, $message, self::get_email_headers());
    }
    
    /**
     * Send confirmation to user
     */
    public static function send_user_notification($design_id, $quote_id) {
        global $wpdb;
        
        $designs_table = $wpdb->prefix . 'dyd_designs';
        $design = $wpdb->get_row($wpdb->prepare("SELECT * FROM $designs_table WHERE id = %d", $design_id));
        
        if (!$design) {
            return false;
        }
        
        $subject = __('Your Design Quote Request Received', 'design-your-dress');
        $message = self::get_user_email_template($design, $quote_id);
        
        return wp_mail($design->user_email, $subject, $message, self::get_email_headers());
    }
    
    /**
     * Get admin email template
     */
    private static function get_admin_email_template($design, $image, $quote_id) {
        $site_name = get_option('blogname');
        
        $message = sprintf(
            __("Hello Admin,\n\nA new quote request has been submitted on %s.\n\n" .
            "Quote Request #%d\n" .
            "===================\n\n" .
            "Customer Information:\n" .
            "Name: %s\n" .
            "Email: %s\n" .
            "Phone: %s\n\n" .
            "Design Details:\n" .
            "Occasion: %s\n" .
            "Dress Style: %s\n" .
            "Color: %s\n" .
            "Fabric/Vibe: %s\n\n" .
            "Selected Design Image:\n" .
            "%s\n\n" .
            "View all requests: %s\n\n" .
            "Best regards,\nDesign Your Dress System", 'design-your-dress'),
            $site_name,
            $quote_id,
            $design->user_name,
            $design->user_email,
            $design->user_phone,
            $design->occasion,
            $design->dress_style,
            $design->color,
            $design->fabric_vibe,
            $image->image_url,
            admin_url('admin.php?page=dyd-quotes')
        );
        
        return $message;
    }
    
    /**
     * Get user email template
     */
    private static function get_user_email_template($design, $quote_id) {
        $site_name = get_option('blogname');
        
        $message = sprintf(
            __("Hello %s,\n\nThank you for using Design Your Dress!\n\n" .
            "We've received your design request and are reviewing your custom dress design.\n\n" .
            "Request Details:\n" .
            "Quote Request ID: %d\n" .
            "Submitted: %s\n\n" .
            "Your Design Details:\n" .
            "Occasion: %s\n" .
            "Dress Style: %s\n" .
            "Color: %s\n" .
            "Fabric/Vibe: %s\n\n" .
            "Our team will review your design and send you a custom quote within 24 hours.\n\n" .
            "If you have any questions, please don't hesitate to contact us.\n\n" .
            "Best regards,\n%s Team", 'design-your-dress'),
            $design->user_name,
            $quote_id,
            human_time_diff(strtotime($design->created_at), current_time('timestamp')) . ' ago',
            $design->occasion,
            $design->dress_style,
            $design->color,
            $design->fabric_vibe,
            $site_name
        );
        
        return $message;
    }
    
    /**
     * Get email headers
     */
    private static function get_email_headers() {
        return [
            'Content-Type: text/plain; charset=UTF-8',
        ];
    }
}
