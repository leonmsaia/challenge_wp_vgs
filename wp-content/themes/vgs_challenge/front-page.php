<?php
/**
 * Template Name: Front Page
 *
 * The template for displaying the front page.
 * Includes all sections: hero slider, features, products, quote form, professionals, reviews, and CTA.
 *
 * @package vgs_challenge
 * 
 * @author Leon M. Saia
 * @author URI https://leonmsaia.com/
 * @email leonmsaia@gmail.com
 * @phone +54 9 11 2374 7372
 */

get_header(); ?>

<main id="primary" class="site-main">

  <?php get_template_part('template-parts/front-page/hero-slider'); ?>

  <?php get_template_part('template-parts/front-page/features'); ?>

  <?php get_template_part('template-parts/front-page/products', null, [
      'post_type' => 'vgs_product',
      'posts_per_page' => 6,
  ]); ?>

  <?php get_template_part('template-parts/front-page/quote-form'); ?>

  <!-- Contact anchor (for CTA) -->
  <div id="contacto" class="sr-only" aria-hidden="true"></div>

  <?php get_template_part('template-parts/front-page/professionals'); ?>

  <?php get_template_part('template-parts/front-page/reviews'); ?>

  <?php get_template_part('template-parts/front-page/cta'); ?>

</main>

<?php get_footer();
