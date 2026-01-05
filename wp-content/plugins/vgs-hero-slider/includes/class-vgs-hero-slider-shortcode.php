<?php
if (!defined('ABSPATH')) exit;

class VGS_Hero_Slider_Shortcode
{
    public static function init(): void
    {
    add_shortcode('vgs_hero_slider', [__CLASS__, 'render']);
    add_action('wp_enqueue_scripts', [__CLASS__, 'register_assets']);
    add_action('wp_enqueue_scripts', [__CLASS__, 'maybe_enqueue_assets'], 20);
}

public static function register_assets(): void
{
    wp_register_script(
        'vgs-hero-slider',
        VGS_HERO_SLIDER_URL . 'assets/hero-slider.js',
        [],
        VGS_HERO_SLIDER_VERSION,
        true
    );
}

    public static function render(array $atts): string
    {
        wp_enqueue_script('vgs-hero-slider');

        $atts = shortcode_atts([
            'limit' => 6,
        ], $atts);

        $q = new WP_Query([
            'post_type'      => VGS_Hero_Slider_CPT::POST_TYPE,
            'posts_per_page' => (int)$atts['limit'],
            'meta_key'       => '_vgs_order',
            'orderby'        => 'meta_value_num',
            'order'          => 'ASC',
            'meta_query'     => [
                [
                    'key'   => '_vgs_active',
                    'value' => '1',
                ]
            ],
            'no_found_rows'  => true,
        ]);

        if (!$q->have_posts()) {
            return '';
        }

        ob_start();
        ?>
        <section class="relative w-full overflow-hidden bg-slate-900 pt-28 text-white sm:pt-32 lg:pt-36"
            data-hero-slider aria-label="Homepage hero slider">
            <div class="relative h-[520px] sm:h-[620px] lg:h-[720px]">

                <?php
                $i = 0;
                while ($q->have_posts()): $q->the_post();
                    $i++;
                    $id = get_the_ID();

                    $subtitle = get_post_meta($id, '_vgs_subtitle', true);
                    $headline = get_post_meta($id, '_vgs_headline', true);
                    $desc     = get_post_meta($id, '_vgs_description', true);

                    $p_text   = get_post_meta($id, '_vgs_primary_text', true);
                    $p_url    = get_post_meta($id, '_vgs_primary_url', true);

                    $s_text   = get_post_meta($id, '_vgs_secondary_text', true);
                    $s_url    = get_post_meta($id, '_vgs_secondary_url', true);

                    $is_active = ($i === 1);
                    $opacity_class = $is_active ? 'opacity-100' : 'opacity-0';
                    $aria_hidden = $is_active ? 'false' : 'true';

                    $img_url = get_the_post_thumbnail_url($id, 'full');
                    ?>
                    <article class="absolute inset-0 <?php echo esc_attr($opacity_class); ?> transition-opacity duration-500"
                        data-slide aria-hidden="<?php echo esc_attr($aria_hidden); ?>">
                        <?php if (!empty($img_url)): ?>
                            <img class="h-full w-full object-cover" src="<?php echo esc_url($img_url); ?>" alt="" loading="<?php echo $is_active ? 'eager' : 'lazy'; ?>" />
                        <?php else: ?>
                            <div class="h-full w-full bg-slate-800"></div>
                        <?php endif; ?>

                        <div class="absolute inset-0 bg-slate-950/50"></div>

                        <div class="absolute inset-0 flex items-center">
                            <div class="mx-auto w-full max-w-6xl px-4">
                                <div class="max-w-2xl">
                                    <?php if ($subtitle): ?>
                                        <p class="text-sm font-semibold tracking-widest text-lime-300"><?php echo esc_html($subtitle); ?></p>
                                    <?php endif; ?>

                                    <?php if ($headline): ?>
                                        <h2 class="mt-3 text-4xl font-extrabold leading-tight sm:text-5xl lg:text-6xl">
                                            <?php echo wp_kses_post($headline); ?>
                                        </h2>
                                    <?php endif; ?>

                                    <?php if ($desc): ?>
                                        <p class="mt-4 max-w-xl text-base text-slate-200 sm:text-lg">
                                            <?php echo esc_html($desc); ?>
                                        </p>
                                    <?php endif; ?>

                                    <div class="mt-6 flex flex-wrap gap-3">
                                        <?php if ($p_text && $p_url): ?>
                                            <a href="<?php echo esc_url($p_url); ?>"
                                                class="inline-flex items-center justify-center rounded-full bg-lime-400 px-6 py-3 text-sm font-semibold text-slate-900 hover:bg-lime-300 focus:outline-none focus:ring-2 focus:ring-lime-300 focus:ring-offset-2 focus:ring-offset-slate-900">
                                                <?php echo esc_html($p_text); ?>
                                            </a>
                                        <?php endif; ?>

                                        <?php if ($s_text && $s_url): ?>
                                            <a href="<?php echo esc_url($s_url); ?>"
                                                class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-6 py-3 text-sm font-semibold text-white hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-slate-900">
                                                <?php echo esc_html($s_text); ?>
                                            </a>
                                        <?php endif; ?>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>

                <button type="button"
                    class="absolute left-4 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/10 p-3 backdrop-blur hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white"
                    data-prev aria-label="Previous slide">
                    <span aria-hidden="true">‹</span>
                </button>

                <button type="button"
                    class="absolute right-4 top-1/2 z-10 -translate-y-1/2 rounded-full bg-white/10 p-3 backdrop-blur hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-white"
                    data-next aria-label="Next slide">
                    <span aria-hidden="true">›</span>
                </button>

                <div class="absolute bottom-6 left-0 right-0 z-10 flex justify-center gap-2" data-dots>
                    <?php for ($d=1; $d<=$i; $d++): ?>
                        <button type="button"
                            class="h-2 w-6 rounded-full <?php echo $d === 1 ? 'bg-white/80' : 'bg-white/30'; ?>"
                            data-dot aria-label="Go to slide <?php echo esc_attr((string)$d); ?>"
                            aria-current="<?php echo $d === 1 ? 'true' : 'false'; ?>"></button>
                    <?php endfor; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }


    public static function maybe_enqueue_assets(): void
{
    if (is_admin()) return;

    // If shortcode exists in the current post content
    if (is_singular()) {
        $post = get_post();
        if ($post && has_shortcode($post->post_content, 'vgs_hero_slider')) {
            wp_enqueue_script('vgs-hero-slider');
            return;
        }
    }

    // If front-page template has the slider markup (data-hero-slider)
    // We can't parse HTML reliably here, so we just enqueue on front page
    // when the theme uses the hero.
    if (is_front_page()) {
        wp_enqueue_script('vgs-hero-slider');
    }
}
}


