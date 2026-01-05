<?php
if (!defined('ABSPATH')) exit;

class VGS_Hero_Slider_Metaboxes
{
    public static function init(): void
    {
        add_action('add_meta_boxes', [__CLASS__, 'register']);
        add_action('save_post', [__CLASS__, 'save'], 10, 2);
    }

    public static function register(): void
    {
        add_meta_box(
            'vgs_hero_slide_data',
            'Slide Content',
            [__CLASS__, 'render'],
            VGS_Hero_Slider_CPT::POST_TYPE,
            'normal',
            'high'
        );
    }

    public static function render(\WP_Post $post): void
    {
        wp_nonce_field('vgs_hero_slide_nonce', 'vgs_hero_slide_nonce');

        $subtitle = get_post_meta($post->ID, '_vgs_subtitle', true);
        $headline = get_post_meta($post->ID, '_vgs_headline', true);
        $desc     = get_post_meta($post->ID, '_vgs_description', true);

        $primary_text = get_post_meta($post->ID, '_vgs_primary_text', true);
        $primary_url  = get_post_meta($post->ID, '_vgs_primary_url', true);

        $secondary_text = get_post_meta($post->ID, '_vgs_secondary_text', true);
        $secondary_url  = get_post_meta($post->ID, '_vgs_secondary_url', true);

        $order   = get_post_meta($post->ID, '_vgs_order', true);
        $active  = get_post_meta($post->ID, '_vgs_active', true);

        ?>
        <style>
            .vgs-grid{display:grid;grid-template-columns:180px 1fr;gap:12px;max-width:860px}
            .vgs-grid label{font-weight:600}
            .vgs-grid input[type="text"], .vgs-grid input[type="url"], .vgs-grid textarea{width:100%}
            .vgs-help{color:#666;font-size:12px;margin-top:4px}
        </style>

        <div class="vgs-grid">
            <div>
                <label for="vgs_subtitle">Subtitle</label>
                <div class="vgs-help">Small upper label (e.g. VENTA Y CORTE A MEDIDA).</div>
            </div>
            <div><input type="text" id="vgs_subtitle" name="vgs_subtitle" value="<?php echo esc_attr($subtitle); ?>"></div>

            <div>
                <label for="vgs_headline">Headline HTML</label>
                <div class="vgs-help">You can include &lt;span&gt; to highlight words.</div>
            </div>
            <div><input type="text" id="vgs_headline" name="vgs_headline" value="<?php echo esc_attr($headline); ?>"></div>

            <div>
                <label for="vgs_description">Description</label>
            </div>
            <div><textarea id="vgs_description" name="vgs_description" rows="3"><?php echo esc_textarea($desc); ?></textarea></div>

            <div>
                <label for="vgs_primary_text">Primary Button Text</label>
            </div>
            <div><input type="text" id="vgs_primary_text" name="vgs_primary_text" value="<?php echo esc_attr($primary_text); ?>"></div>

            <div>
                <label for="vgs_primary_url">Primary Button URL</label>
            </div>
            <div><input type="url" id="vgs_primary_url" name="vgs_primary_url" value="<?php echo esc_attr($primary_url); ?>"></div>

            <div>
                <label for="vgs_secondary_text">Secondary Button Text</label>
                <div class="vgs-help">Optional.</div>
            </div>
            <div><input type="text" id="vgs_secondary_text" name="vgs_secondary_text" value="<?php echo esc_attr($secondary_text); ?>"></div>

            <div>
                <label for="vgs_secondary_url">Secondary Button URL</label>
                <div class="vgs-help">Optional.</div>
            </div>
            <div><input type="url" id="vgs_secondary_url" name="vgs_secondary_url" value="<?php echo esc_attr($secondary_url); ?>"></div>

            <div>
                <label for="vgs_order">Order</label>
                <div class="vgs-help">Lower numbers appear first.</div>
            </div>
            <div><input type="text" id="vgs_order" name="vgs_order" value="<?php echo esc_attr($order !== '' ? $order : '10'); ?>"></div>

            <div>
                <label for="vgs_active">Active</label>
            </div>
            <div>
                <label style="display:inline-flex;align-items:center;gap:8px;">
                    <input type="checkbox" id="vgs_active" name="vgs_active" value="1" <?php checked($active, '1'); ?>>
                    Show this slide in the slider
                </label>
            </div>

            <div></div>
            <div class="vgs-help">
                Use the Featured Image as the slide background image.
            </div>
        </div>
        <?php
    }

    public static function save(int $post_id, \WP_Post $post): void
    {
        if ($post->post_type !== VGS_Hero_Slider_CPT::POST_TYPE) return;
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!isset($_POST['vgs_hero_slide_nonce'])) return;
        if (!wp_verify_nonce($_POST['vgs_hero_slide_nonce'], 'vgs_hero_slide_nonce')) return;
        if (!current_user_can('edit_post', $post_id)) return;

        $subtitle = isset($_POST['vgs_subtitle']) ? sanitize_text_field($_POST['vgs_subtitle']) : '';
        $headline = isset($_POST['vgs_headline']) ? wp_kses_post($_POST['vgs_headline']) : '';
        $desc     = isset($_POST['vgs_description']) ? sanitize_textarea_field($_POST['vgs_description']) : '';

        $primary_text = isset($_POST['vgs_primary_text']) ? sanitize_text_field($_POST['vgs_primary_text']) : '';
        $primary_url  = isset($_POST['vgs_primary_url']) ? esc_url_raw($_POST['vgs_primary_url']) : '';

        $secondary_text = isset($_POST['vgs_secondary_text']) ? sanitize_text_field($_POST['vgs_secondary_text']) : '';
        $secondary_url  = isset($_POST['vgs_secondary_url']) ? esc_url_raw($_POST['vgs_secondary_url']) : '';

        $order  = isset($_POST['vgs_order']) ? intval($_POST['vgs_order']) : 10;
        $active = isset($_POST['vgs_active']) ? '1' : '0';

        update_post_meta($post_id, '_vgs_subtitle', $subtitle);
        update_post_meta($post_id, '_vgs_headline', $headline);
        update_post_meta($post_id, '_vgs_description', $desc);

        update_post_meta($post_id, '_vgs_primary_text', $primary_text);
        update_post_meta($post_id, '_vgs_primary_url', $primary_url);

        update_post_meta($post_id, '_vgs_secondary_text', $secondary_text);
        update_post_meta($post_id, '_vgs_secondary_url', $secondary_url);

        update_post_meta($post_id, '_vgs_order', (string)$order);
        update_post_meta($post_id, '_vgs_active', $active);
    }
}
