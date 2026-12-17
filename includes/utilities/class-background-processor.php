<?php
namespace DYD\Utilities;

class Background_Processor {
    public function __construct() {
        add_action('dyd_process_ai_generation', [$this, 'process_ai_generation']);
    }
    
    /**
     * Process AI generation for a design (called via WordPress cron)
     */
    public function process_ai_generation($design_id) {
        global $wpdb;
        
        $designs_table = $wpdb->prefix . 'dyd_designs';
        $design = $wpdb->get_row($wpdb->prepare("SELECT * FROM $designs_table WHERE id = %d", $design_id));
        
        if (!$design || !$design->upload_image) {
            return;
        }
        
        // Update status to processing
        $wpdb->update($designs_table, ['status' => 'processing'], ['id' => $design_id]);
        
        // Initialize AI service
        $ai_service = new \DYD\AI\AI_Service();
        
        // Generate images
        $result = $ai_service->generate_dress_images($design_id, $design->upload_image);
        
        if (!$result) {
            $wpdb->update($designs_table, ['status' => 'failed'], ['id' => $design_id]);
        }
    }
    
    /**
     * Schedule background task
     */
    public static function schedule_task($design_id) {
        if (!wp_next_scheduled('dyd_process_ai_generation', [$design_id])) {
            wp_schedule_single_event(time(), 'dyd_process_ai_generation', [$design_id]);
        }
    }
}
