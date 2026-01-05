<?php
/**
 * Plugin Name: VGS Hero Slider
 * Description: CPT-based Hero Slider with shortcode and vanilla JS controls.
 * Version: 1.0.0
 * Text Domain: vgs-hero-slider
 */

if (!defined('ABSPATH')) exit;

define('VGS_HERO_SLIDER_VERSION', '1.0.0');
define('VGS_HERO_SLIDER_PATH', plugin_dir_path(__FILE__));
define('VGS_HERO_SLIDER_URL', plugin_dir_url(__FILE__));

require_once VGS_HERO_SLIDER_PATH . 'includes/class-vgs-hero-slider-cpt.php';
require_once VGS_HERO_SLIDER_PATH . 'includes/class-vgs-hero-slider-metaboxes.php';
require_once VGS_HERO_SLIDER_PATH . 'includes/class-vgs-hero-slider-shortcode.php';

add_action('plugins_loaded', function () {
    VGS_Hero_Slider_CPT::init();
    VGS_Hero_Slider_Metaboxes::init();
    VGS_Hero_Slider_Shortcode::init();
});

register_activation_hook(__FILE__, function () {
    VGS_Hero_Slider_CPT::register();
    flush_rewrite_rules();
});

register_deactivation_hook(__FILE__, function () {
    flush_rewrite_rules();
});
