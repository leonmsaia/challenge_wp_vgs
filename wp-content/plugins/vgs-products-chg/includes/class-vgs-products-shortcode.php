<?php
if (!defined('ABSPATH')) exit;

class VGS_Products_Shortcode
{
    public static function init(): void
    {
        add_shortcode('vgs_products', [__CLASS__, 'render']);
    }

    public static function render(array $atts): string
    {
        $q = new WP_Query([
            'post_type' => VGS_Products_CPT::POST_TYPE,
            'posts_per_page' => 12,
        ]);

        if (!$q->have_posts()) {
            return '<p>No products found.</p>';
        }

        ob_start(); ?>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php while ($q->have_posts()) : $q->the_post(); ?>
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold text-lg mb-2"><?php the_title(); ?></h3>
                    <p class="text-sm mb-2"><?php the_excerpt(); ?></p>
                    <p class="text-sm">SKU: <?= esc_html(get_post_meta(get_the_ID(), '_vgs_sku', true)) ?></p>
                    <p class="font-bold mt-2">$<?= esc_html(get_post_meta(get_the_ID(), '_vgs_price', true)) ?></p>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
        <?php
        return ob_get_clean();
    }
}
