<?php
/**
 * Plugin Name: Velvet Chili Restaurant POS
 * Plugin URI: https://obydullah.com/project/velvet-chili-restaurant-pos-wordpress-plugin
 * Description: A free plugin to manage restaurant orders, menu, and sales directly from your WordPress dashboard.
 * Version: 1.0.0
 * Author: Shaik Obydullah
 * Author URI: https://obydullah.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: velvet-chili-restaurant-pos
 */

if (!defined('ABSPATH')) {
    exit;
}

define('VELVET_CHILI_VERSION', '1.0.0');
define('VELVET_CHILI_PATH', plugin_dir_path(__FILE__));
define('VELVET_CHILI_URL', plugin_dir_url(__FILE__));

require_once VELVET_CHILI_PATH . 'includes/class-velvet-chili-restaurant-pos-handler.php';
require_once VELVET_CHILI_PATH . 'includes/class-velvet-chili-restaurant-pos-activator.php';
require_once VELVET_CHILI_PATH . 'includes/class-velvet-chili-restaurant-pos-deactivator.php';

add_action('plugins_loaded', 'velvet_chili_init');
function velvet_chili_init()
{
    static $plugin = null;

    if (null === $plugin) {
        $plugin = new Velvet_Chili_Restaurant_POS_Handler();
    }

    return $plugin;
}

register_activation_hook(__FILE__, ['Velvet_Chili_Restaurant_POS_Activator', 'activate']);
register_deactivation_hook(__FILE__, ['Velvet_Chili_Restaurant_POS_Deactivator', 'deactivate']);