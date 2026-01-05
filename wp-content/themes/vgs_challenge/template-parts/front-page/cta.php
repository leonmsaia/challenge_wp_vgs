<?php
/**
 * Front Page - CTA Section
 *
 * @package vgs_challenge
 */

$arrow_svg = get_template_directory_uri() . '/assets/svg/arrow.svg';
?>

<section class="relative bg-lime-600 py-16 sm:py-20 lg:py-24">
  <div class="relative mx-auto w-full max-w-7xl px-4">
    
    <!-- Decorative White Arrow (positioned absolutely) -->
    <div class="absolute right-0 top-0 hidden h-full w-64 overflow-hidden lg:block">
      <img
        src="<?php echo esc_url($arrow_svg); ?>"
        alt=""
        aria-hidden="true"
        class="h-full w-full object-contain opacity-90"
        style="filter: brightness(0) invert(1);"
        loading="lazy"
      />
    </div>

    <!-- Content -->
    <div class="relative z-10 mx-auto max-w-4xl text-center">
      
      <!-- Title -->
      <h2 class="mb-4 text-2xl font-extrabold leading-tight text-white sm:mb-6 sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl">
        ¿Necesitas asesoramiento <span class="block sm:inline">PERSONALIZADO?</span>
      </h2>

      <!-- Description Text -->
      <div class="mx-auto mb-6 max-w-3xl space-y-2 text-sm leading-7 text-white/95 sm:mb-8 sm:text-base lg:text-lg">
        <p>
          Todos nuestros Paneles Sandwich disponen de guías de montaje exclusivas.
        </p>
        <p>
          Además, disponemos de un departamento técnico para resolver sus dudas
          y calculamos los elementos necesarios para su correcto montaje e instalación.
        </p>
      </div>

      <!-- CTA Button - White border and white text -->
      <div class="mt-8 sm:mt-10">
        <a
          href="#contacto"
          class="inline-flex items-center justify-center rounded-full border-2 border-white bg-transparent px-8 py-3 text-sm font-extrabold uppercase tracking-wide text-white shadow-lg transition-all hover:bg-white/10 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-lime-300 sm:px-10 sm:py-4 sm:text-base lg:px-12 lg:py-5 lg:text-lg"
        >
          CONTACTA CON NOSOTROS
        </a>
      </div>

    </div>

  </div>
</section>
