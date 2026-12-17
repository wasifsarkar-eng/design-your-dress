<?php
namespace DYD\Admin;

class Admin_Dashboard {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'register_settings']);
    }
    
    public function add_admin_menu() {
        add_menu_page(
            __('Design Your Dress', 'design-your-dress'),
            __('Design Your Dress', 'design-your-dress'),
            'manage_options',
            'dyd-dashboard',
            [$this, 'render_dashboard'],
            'dashicons-color'
        );
        
        add_submenu_page(
            'dyd-dashboard',
            __('All Designs', 'design-your-dress'),
            __('Designs', 'design-your-dress'),
            'manage_options',
            'dyd-designs'
        );
        
        add_submenu_page(
            'dyd-dashboard',
            __('Quotes', 'design-your-dress'),
            __('Quotes', 'design-your-dress'),
            'manage_options',
            'dyd-quotes'
        );
        
        add_submenu_page(
            'dyd-dashboard',
            __('Settings', 'design-your-dress'),
            __('Settings', 'design-your-dress'),
            'manage_options',
            'dyd-settings',
            [$this, 'render_settings']
        );
    }
    
    public function register_settings() {
        register_setting('dyd_settings_group', 'dyd_ai_api_key');
        register_setting('dyd_settings_group', 'dyd_ai_provider');
        register_setting('dyd_settings_group', 'dyd_admin_email');
        register_setting('dyd_settings_group', 'dyd_enable_watermark');
    }
    
    public function render_dashboard() {
        global $wpdb;
        
        ?>
        <div class="wrap">
            <h1><?php _e('Design Your Dress Dashboard', 'design-your-dress'); ?></h1>
            
            <div class="dyd-stats">
                <?php
                $designs_table = $wpdb->prefix . 'dyd_designs';
                $quotes_table = $wpdb->prefix . 'dyd_quotes';
                
                $total_designs = $wpdb->get_var("SELECT COUNT(*) FROM $designs_table");
                $completed_designs = $wpdb->get_var("SELECT COUNT(*) FROM $designs_table WHERE status = 'completed'");
                $pending_designs = $wpdb->get_var("SELECT COUNT(*) FROM $designs_table WHERE status = 'pending'");
                $total_quotes = $wpdb->get_var("SELECT COUNT(*) FROM $quotes_table");
                
                echo '<div class="stat-box">
                    <h3>' . __('Total Designs', 'design-your-dress') . '</h3>
                    <p class="stat-number">' . $total_designs . '</p>
                </div>';
                
                echo '<div class="stat-box">
                    <h3>' . __('Completed', 'design-your-dress') . '</h3>
                    <p class="stat-number">' . $completed_designs . '</p>
                </div>';
                
                echo '<div class="stat-box">
                    <h3>' . __('Pending', 'design-your-dress') . '</h3>
                    <p class="stat-number">' . $pending_designs . '</p>
                </div>';
                
                echo '<div class="stat-box">
                    <h3>' . __('Quote Requests', 'design-your-dress') . '</h3>
                    <p class="stat-number">' . $total_quotes . '</p>
                </div>';
                ?>
            </div>
            
            <h2><?php _e('Recent Designs', 'design-your-dress'); ?></h2>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('ID', 'design-your-dress'); ?></th>
                        <th><?php _e('User', 'design-your-dress'); ?></th>
                        <th><?php _e('Occasion', 'design-your-dress'); ?></th>
                        <th><?php _e('Style', 'design-your-dress'); ?></th>
                        <th><?php _e('Status', 'design-your-dress'); ?></th>
                        <th><?php _e('Created', 'design-your-dress'); ?></th>
                        <th><?php _e('Actions', 'design-your-dress'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $designs = $wpdb->get_results(
                        "SELECT * FROM $designs_table ORDER BY created_at DESC LIMIT 10"
                    );
                    
                    foreach ($designs as $design) {
                        echo '<tr>';
                        echo '<td>' . $design->id . '</td>';
                        echo '<td>' . esc_html($design->user_name) . '<br><small>' . esc_html($design->user_email) . '</small></td>';
                        echo '<td>' . esc_html($design->occasion) . '</td>';
                        echo '<td>' . esc_html($design->dress_style) . '</td>';
                        echo '<td><span class="status-' . $design->status . '">' . ucfirst($design->status) . '</span></td>';
                        echo '<td>' . human_time_diff(strtotime($design->created_at), current_time('timestamp')) . ' ' . __('ago', 'design-your-dress') . '</td>';
                        echo '<td><a href="?page=dyd-design-detail&id=' . $design->id . '">' . __('View', 'design-your-dress') . '</a></td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <?php
    }
    
    public function render_settings() {
        ?>
        <div class="wrap">
            <h1><?php _e('Design Your Dress Settings', 'design-your-dress'); ?></h1>
            
            <form method="post" action="options.php">
                <?php settings_fields('dyd_settings_group'); ?>
                <?php do_settings_sections('dyd_settings_group'); ?>
                
                <table class="form-table">
                    <tr>
                        <th scope="row"><label for="dyd_ai_provider"><?php _e('AI Provider', 'design-your-dress'); ?></label></th>
                        <td>
                            <select name="dyd_ai_provider" id="dyd_ai_provider">
                                <option value="replicate" <?php selected(get_option('dyd_ai_provider', 'replicate'), 'replicate'); ?>>Replicate</option>
                                <option value="huggingface" <?php selected(get_option('dyd_ai_provider', 'replicate'), 'huggingface'); ?>>Hugging Face</option>
                            </select>
                            <p class="description"><?php _e('Choose your AI service provider for image generation.', 'design-your-dress'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="dyd_ai_api_key"><?php _e('API Key', 'design-your-dress'); ?></label></th>
                        <td>
                            <input type="password" name="dyd_ai_api_key" id="dyd_ai_api_key" value="<?php echo esc_attr(get_option('dyd_ai_api_key')); ?>" class="regular-text">
                            <p class="description"><?php _e('Enter your API key for the selected provider.', 'design-your-dress'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="dyd_admin_email"><?php _e('Admin Email', 'design-your-dress'); ?></label></th>
                        <td>
                            <input type="email" name="dyd_admin_email" id="dyd_admin_email" value="<?php echo esc_attr(get_option('dyd_admin_email', get_option('admin_email'))); ?>" class="regular-text">
                            <p class="description"><?php _e('Email address to receive quote notifications.', 'design-your-dress'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><label for="dyd_enable_watermark"><?php _e('Enable Watermark', 'design-your-dress'); ?></label></th>
                        <td>
                            <input type="checkbox" name="dyd_enable_watermark" id="dyd_enable_watermark" value="1" <?php checked(get_option('dyd_enable_watermark'), 1); ?>>
                            <p class="description"><?php _e('Add watermark to generated images for preview.', 'design-your-dress'); ?></p>
                        </td>
                    </tr>
                </table>
                
                <?php submit_button(); ?>
            </form>
        </div>
        <?php
    }
}
