<?php
namespace DYD;

class Plugin {
    public static function activate() {
        // Create uploads directory
        if (!file_exists(DYD_UPLOADS_DIR)) {
            wp_mkdir_p(DYD_UPLOADS_DIR);
        }
        
        // Create database tables
        self::create_database_tables();
        
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    public static function deactivate() {
        // Flush rewrite rules
        flush_rewrite_rules();
    }
    
    private static function create_database_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        
        // Designs table
        $designs_table = $wpdb->prefix . 'dyd_designs';
        $sql_designs = "CREATE TABLE IF NOT EXISTS $designs_table (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            user_id BIGINT NOT NULL,
            user_email VARCHAR(255) NOT NULL,
            user_name VARCHAR(255) NOT NULL,
            user_phone VARCHAR(20),
            occasion VARCHAR(50) NOT NULL,
            dress_style VARCHAR(100) NOT NULL,
            color VARCHAR(50) NOT NULL,
            fabric_vibe VARCHAR(100) NOT NULL,
            upload_image VARCHAR(500),
            processed_image VARCHAR(500),
            ai_prompt LONGTEXT,
            status VARCHAR(50) DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY user_session (user_id, created_at)
        ) $charset_collate;";
        
        // Generated images table
        $images_table = $wpdb->prefix . 'dyd_generated_images';
        $sql_images = "CREATE TABLE IF NOT EXISTS $images_table (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            design_id BIGINT NOT NULL,
            image_url VARCHAR(500) NOT NULL,
            variation_index INT DEFAULT 0,
            is_selected BOOLEAN DEFAULT FALSE,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (design_id) REFERENCES $designs_table(id)
        ) $charset_collate;";
        
        // Quotes table
        $quotes_table = $wpdb->prefix . 'dyd_quotes';
        $sql_quotes = "CREATE TABLE IF NOT EXISTS $quotes_table (
            id BIGINT AUTO_INCREMENT PRIMARY KEY,
            design_id BIGINT NOT NULL,
            selected_image_id BIGINT,
            quote_amount DECIMAL(10, 2),
            quote_status VARCHAR(50) DEFAULT 'pending',
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            FOREIGN KEY (design_id) REFERENCES $designs_table(id),
            FOREIGN KEY (selected_image_id) REFERENCES $images_table(id)
        ) $charset_collate;";
        
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql_designs);
        dbDelta($sql_images);
        dbDelta($sql_quotes);
    }
    
    public function __construct() {
        // Initialize components
        new API\API();
        new Admin\Admin_Dashboard();
        new Utilities\Background_Processor();
        
        // Register hooks
        add_action('wp_enqueue_scripts', [$this, 'enqueue_frontend_assets']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_admin_assets']);
        add_shortcode('design_your_dress', [$this, 'render_shortcode']);
    }
    
    public function enqueue_frontend_assets() {
        // Only load on pages with the shortcode
        wp_register_style('dyd-main', DYD_PLUGIN_URL . 'assets/css/main.css', [], DYD_PLUGIN_VERSION);
        wp_register_script('dyd-wizard', DYD_PLUGIN_URL . 'assets/js/wizard.js', ['jquery'], DYD_PLUGIN_VERSION, true);
        wp_register_script('dyd-gallery', DYD_PLUGIN_URL . 'assets/js/gallery.js', ['jquery'], DYD_PLUGIN_VERSION, true);
        
        wp_localize_script('dyd-wizard', 'DYD_Config', [
            'apiUrl' => rest_url('dyd/v1/'),
            'pluginUrl' => DYD_PLUGIN_URL,
            'maxUploadSize' => wp_max_upload_size(),
            'nonce' => wp_create_nonce('dyd_nonce'),
        ]);
    }
    
    public function enqueue_admin_assets() {
        wp_enqueue_style('dyd-admin', DYD_PLUGIN_URL . 'assets/css/admin.css', [], DYD_PLUGIN_VERSION);
        wp_enqueue_script('dyd-admin', DYD_PLUGIN_URL . 'assets/js/admin.js', ['jquery'], DYD_PLUGIN_VERSION, true);
    }
    
    public function render_shortcode() {
        wp_enqueue_style('dyd-main');
        wp_enqueue_script('dyd-wizard');
        wp_enqueue_script('dyd-gallery');
        
        ob_start();
        include DYD_PLUGIN_PATH . 'templates/form.php';
        return ob_get_clean();
    }
}
