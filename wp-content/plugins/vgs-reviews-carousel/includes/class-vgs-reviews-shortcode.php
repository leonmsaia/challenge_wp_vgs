<?php
if (!defined('ABSPATH')) exit;

class VGS_Reviews_Shortcode
{
    public static function init(): void
    {
        add_shortcode('vgs_reviews', [__CLASS__, 'render']);
        add_action('wp_enqueue_scripts', [__CLASS__, 'assets']);
    }

    public static function assets(): void
    {
        wp_register_script(
            'vgs-reviews',
            VGS_REVIEWS_URL . 'assets/reviews.js',
            [],
            '1.0.0',
            true
        );
    }

    public static function render(): string
    {
        wp_enqueue_script('vgs-reviews');

        $json_url = VGS_REVIEWS_URL . 'data/reviews.json';

        ob_start(); ?>
        <section class="bg-[#EEF3F7] py-10 sm:py-14">
            <div class="mx-auto w-full max-w-6xl px-4">

                <!-- Header row -->
                <div class="relative flex items-center justify-center">
                    <h2 class="text-center text-2xl font-extrabold text-indigo-700 sm:text-3xl">
                        Reseñas de <span class="text-lime-600">CLIENTES</span>
                    </h2>

                    <!-- Controls (top-right) -->
                    <div class="absolute right-0 flex items-center gap-3">
                        <button type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-indigo-700 bg-transparent text-indigo-700 hover:bg-white/40 focus:outline-none focus:ring-2 focus:ring-indigo-300"
                            aria-label="Previous"
                            data-reviews-prev>
                            ←
                        </button>
                        <button type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-indigo-700 text-white hover:bg-indigo-600 focus:outline-none focus:ring-2 focus:ring-indigo-300"
                            aria-label="Next"
                            data-reviews-next>
                            →
                        </button>
                    </div>
                </div>

                <!-- Carousel -->
                <div class="mt-8"
                    data-reviews-carousel
                    data-source="<?php echo esc_url($json_url); ?>">

                    <!-- viewport -->
                    <div class="overflow-hidden">
                        <!-- track -->
                        <div class="flex gap-8 transition-transform duration-500 will-change-transform"
                            data-reviews-track>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <?php
        return ob_get_clean();
    }
}
