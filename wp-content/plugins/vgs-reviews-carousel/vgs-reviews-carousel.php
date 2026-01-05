<?php
/**
 * Plugin Name: VGS Reviews Carousel
 * Description: Reviews carousel consuming a JSON fake API.
 * Version: 1.0.0
 * Text Domain: vgs-reviews
 */

if (!defined('ABSPATH')) exit;

define('VGS_REVIEWS_PATH', plugin_dir_path(__FILE__));
define('VGS_REVIEWS_URL', plugin_dir_url(__FILE__));

require_once VGS_REVIEWS_PATH . 'includes/class-vgs-reviews-shortcode.php';

add_action('plugins_loaded', function () {
    VGS_Reviews_Shortcode::init();
});
