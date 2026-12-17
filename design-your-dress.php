<?php
/**
 * Plugin Name: Design Your Dress
 * Plugin URI: https://example.com/design-your-dress
 * Description: AI-powered custom dress design system allowing users to upload photos and visualize custom dress designs
 * Version: 1.0.0
 * Author: Development Team
 * Author URI: https://example.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: design-your-dress
 * Domain Path: /languages
 * Requires at least: 5.9
 * Requires PHP: 7.4
 */

if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('DYD_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('DYD_PLUGIN_URL', plugin_dir_url(__FILE__));
define('DYD_PLUGIN_VERSION', '1.0.0');
define('DYD_UPLOADS_DIR', wp_upload_dir()['basedir'] . '/design-your-dress');
define('DYD_UPLOADS_URL', wp_upload_dir()['baseurl'] . '/design-your-dress');

// Autoloader for plugin classes
spl_autoload_register(function ($class) {
    $prefix = 'DYD\\';
    
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    
    $relative_class = substr($class, strlen($prefix));
    $file = DYD_PLUGIN_PATH . 'includes/' . strtr($relative_class, '\\', '/') . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Load main plugin class
require_once DYD_PLUGIN_PATH . 'includes/class-plugin.php';

// Initialize plugin
add_action('plugins_loaded', function () {
    new \DYD\Plugin();
});

// Activation hook
register_activation_hook(__FILE__, function () {
    \DYD\Plugin::activate();
});

// Deactivation hook
register_deactivation_hook(__FILE__, function () {
    \DYD\Plugin::deactivate();
});
