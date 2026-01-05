<?php
if (!defined('ABSPATH')) exit;

class VGS_Products_REST
{
    public static function init(): void
    {
        add_action('rest_api_init', [__CLASS__, 'register']);
    }

    public static function register(): void
    {
        foreach ([
            'sku' => '_vgs_sku',
            'price' => '_vgs_price',
            'stock' => '_vgs_stock',
        ] as $field => $meta) {
            register_rest_field(VGS_Products_CPT::POST_TYPE, $field, [
                'get_callback' => fn($obj) => get_post_meta($obj['id'], $meta, true),
            ]);
        }
    }
}
