<?php
/**
 * Plugin Name: WP Page Speed Monitor
 * Description: Page speed monitor with charts and metrics.
 * Author: Leva Lukyanov
 * Version: 1.1
 */

if (!defined('ABSPATH')) exit;

require_once __DIR__ . '/src/Autoloader.php';

define('WPSPEED_PATH', plugin_dir_path(__FILE__));
define('WPSPEED_URL', plugin_dir_url(__FILE__));

\WPSpeed\Autoloader::register();

register_activation_hook(__FILE__, function () {
    \WPSpeed\Infrastructure\Database\Migration::up();
});

add_action('plugins_loaded', function () {
    $plugin = new \WPSpeed\Plugin();
    $plugin->init();
});
