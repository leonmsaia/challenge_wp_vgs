<?php
if (!defined('ABSPATH')) exit;

class VGS_Products_CPT
{
    public const POST_TYPE = 'vgs_product';
    public const TAX_CATEGORY = 'vgs_product_category';
    public const TAX_TAG = 'vgs_product_tag';

    public static function init(): void
    {
        add_action('init', [__CLASS__, 'register']);
        add_filter('manage_' . self::POST_TYPE . '_posts_columns', [__CLASS__, 'columns']);
        add_action('manage_' . self::POST_TYPE . '_posts_custom_column', [__CLASS__, 'render_columns'], 10, 2);
    }

    public static function register(): void
    {
        register_post_type(self::POST_TYPE, [
            'labels' => [
                'name' => 'Products',
                'singular_name' => 'Product',
            ],
            'public' => true,
            'has_archive' => true,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-cart',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt'],
            'rewrite' => ['slug' => 'products'],
        ]);

        register_taxonomy(self::TAX_CATEGORY, self::POST_TYPE, [
            'label' => 'Categories',
            'hierarchical' => true,
            'show_in_rest' => true,
        ]);

        register_taxonomy(self::TAX_TAG, self::POST_TYPE, [
            'label' => 'Tags',
            'hierarchical' => false,
            'show_in_rest' => true,
        ]);
    }

    public static function columns(array $columns): array
    {
        return [
            'cb' => $columns['cb'],
            'title' => 'Product',
            'sku' => 'SKU',
            'price' => 'Price',
            'stock' => 'Stock',
            'date' => 'Date',
        ];
    }

    public static function render_columns(string $column, int $post_id): void
    {
        if ($column === 'sku') {
            echo esc_html(get_post_meta($post_id, '_vgs_sku', true));
        }

        if ($column === 'price') {
            echo esc_html(get_post_meta($post_id, '_vgs_price', true));
        }

        if ($column === 'stock') {
            echo esc_html(get_post_meta($post_id, '_vgs_stock', true));
        }
    }
}
