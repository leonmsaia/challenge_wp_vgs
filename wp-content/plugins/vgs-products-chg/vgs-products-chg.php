<?php
/**
 * Plugin Name: VGS Products CHG
 * Description: Custom Products CPT with inventory-oriented fields and REST support.
 * Version: 1.0.0
 * Author: Leon M Saia Agency
 * Text Domain: vgs-products-chg
 */

if (!defined('ABSPATH')) exit;

define('VGS_PRODUCTS_CHG_VERSION', '1.0.0');
define('VGS_PRODUCTS_CHG_PATH', plugin_dir_path(__FILE__));
define('VGS_PRODUCTS_CHG_URL', plugin_dir_url(__FILE__));

require_once VGS_PRODUCTS_CHG_PATH . 'includes/class-vgs-products-cpt.php';
require_once VGS_PRODUCTS_CHG_PATH . 'includes/class-vgs-products-metaboxes.php';
require_once VGS_PRODUCTS_CHG_PATH . 'includes/class-vgs-products-rest.php';
require_once VGS_PRODUCTS_CHG_PATH . 'includes/class-vgs-products-shortcode.php';

add_action('plugins_loaded', function () {
    VGS_Products_CPT::init();
    VGS_Products_Metaboxes::init();
    VGS_Products_REST::init();
    VGS_Products_Shortcode::init();
});

register_activation_hook(__FILE__, function () {
    VGS_Products_CPT::register();
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});
