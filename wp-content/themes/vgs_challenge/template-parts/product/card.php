<?php
/**
 * Product Card Component
 *
 * @package vgs_challenge
 */

$post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();

$title = get_the_title( $post_id );
$link  = get_permalink( $post_id );

$thumb_url = get_the_post_thumbnail_url( $post_id, 'large' );
$excerpt   = wp_strip_all_tags( get_the_excerpt( $post_id ) );

if ( empty( $excerpt ) ) {
  $excerpt = wp_strip_all_tags( get_post_field( 'post_content', $post_id ) );
  $excerpt = wp_trim_words( $excerpt, 18 );
} else {
  $excerpt = wp_trim_words( $excerpt, 18 );
}
?>

<article class="group h-full overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-200">
  <a href="<?php echo esc_url( $link ); ?>" class="block">
    <div class="aspect-[4/3] w-full bg-slate-100">
      <?php if ( $thumb_url ) : ?>
        <img
          class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
          src="<?php echo esc_url( $thumb_url ); ?>"
          alt="<?php echo esc_attr( $title ); ?>"
          loading="lazy"
        />
      <?php else : ?>
        <div class="flex h-full items-center justify-center text-sm text-slate-500">
          No image
        </div>
      <?php endif; ?>
    </div>

    <div class="p-6">
      <h3 class="text-base font-extrabold text-slate-900">
        <?php echo esc_html( $title ); ?>
      </h3>

      <p class="mt-2 text-sm text-slate-600">
        <?php echo esc_html( $excerpt ); ?>
      </p>

      <div class="mt-5">
        <span class="inline-flex items-center justify-center rounded-full border-2 border-lime-600 bg-transparent px-4 py-2 text-xs font-semibold text-lime-600 transition-all hover:bg-lime-600 hover:text-white">
          LEER MÁS
        </span>
      </div>
    </div>
  </a>
</article>
