<?php
if (!defined('ABSPATH')) exit;

class VGS_Products_Metaboxes
{
    public static function init(): void
    {
        add_action('add_meta_boxes', [__CLASS__, 'register']);
        add_action('save_post', [__CLASS__, 'save'], 10, 2);
    }

    public static function register(): void
    {
        add_meta_box(
            'vgs_product_data',
            'Product Data',
            [__CLASS__, 'render'],
            VGS_Products_CPT::POST_TYPE,
            'normal',
            'high'
        );
    }

    public static function render(WP_Post $post): void
    {
        wp_nonce_field('vgs_product_nonce', 'vgs_product_nonce');

        $fields = [
            'sku' => '_vgs_sku',
            'price' => '_vgs_price',
            'stock' => '_vgs_stock',
        ];
        ?>
        <table class="form-table">
            <?php foreach ($fields as $label => $key): ?>
                <tr>
                    <th><label><?= ucfirst($label) ?></label></th>
                    <td>
                        <input type="text" name="<?= esc_attr($key) ?>"
                               value="<?= esc_attr(get_post_meta($post->ID, $key, true)) ?>"
                               class="regular-text"/>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php
    }

    public static function save(int $post_id, WP_Post $post): void
    {
        if ($post->post_type !== VGS_Products_CPT::POST_TYPE) return;
        if (!isset($_POST['vgs_product_nonce'])) return;
        if (!wp_verify_nonce($_POST['vgs_product_nonce'], 'vgs_product_nonce')) return;
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        foreach (['_vgs_sku', '_vgs_price', '_vgs_stock'] as $meta) {
            if (isset($_POST[$meta])) {
                update_post_meta($post_id, $meta, sanitize_text_field($_POST[$meta]));
            }
        }
    }
}
