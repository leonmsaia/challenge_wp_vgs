<?php
/**
 * Front Page - Products
 *
 * @package vgs_challenge
 */

$post_type      = $args['post_type'] ?? 'vgs_product';
$posts_per_page = (int) ($args['posts_per_page'] ?? 6);

$products = new WP_Query([
  'post_type'           => $post_type,
  'posts_per_page'      => $posts_per_page,
  'post_status'         => 'publish',
  'ignore_sticky_posts' => true,
  'no_found_rows'       => true,
  'orderby'             => 'date',
  'order'               => 'DESC',
]);
?>

<section class="py-12 sm:py-16">
  <div class="mx-auto w-full max-w-6xl px-4">

    <header id="productos" class="mb-10 text-center">
      <h2 class="text-2xl font-extrabold text-slate-900 sm:text-3xl">
        <span class="text-lime-600">Panel Sandwich</span> para tu proyecto
      </h2>
      <p class="mt-3 text-base text-slate-600">
        Últimos productos cargados.
      </p>
    </header>

    <div class="grid grid-cols-12 gap-6">
      <?php if ($products->have_posts()): ?>
        <?php while ($products->have_posts()): $products->the_post(); ?>
          <div class="col-span-12 md:col-span-6 lg:col-span-4">
            <?php get_template_part('template-parts/product/card', null, ['post_id' => get_the_ID()]); ?>
          </div>
        <?php endwhile; wp_reset_postdata(); ?>
      <?php else: ?>
        <div class="col-span-12">
          <p class="rounded-xl bg-slate-50 p-6 text-center text-sm text-slate-600 ring-1 ring-slate-200">
            No products found yet. Please add some “Productos” in the admin.
          </p>
        </div>
      <?php endif; ?>
    </div>

  </div>
</section>
