<?php
/**
 * Front Page - Hero Section
 *
 * Template part for displaying the hero slider section on the front page.
 * Includes background image, overlay, main headline, title, decorative underline, and CTA button.
 * Navigation arrows for slider functionality (hidden on mobile).
 *
 * @package vgs_challenge
 * 
 * @author Leon M. Saia
 * @author URI https://leonmsaia.com/
 * @email leonmsaia@gmail.com
 * @phone +54 9 11 2374 7372
 */

// Hero background image - puedes cambiar esta ruta según tu imagen
$hero_bg = get_template_directory_uri() . '/assets/images/hero-bg.jpg';
// Fallback si no existe la imagen
if (!file_exists(get_template_directory() . '/assets/images/hero-bg.jpg')) {
	$hero_bg = 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=1920&q=80';
}
?>

<section class="relative min-h-[600px] sm:min-h-[700px] lg:min-h-[800px]">
	<!-- Background Image -->
	<div class="absolute inset-0">
		<img
			src="<?php echo esc_url($hero_bg); ?>"
			alt="Panel Sandwich"
			class="h-full w-full object-cover"
			loading="eager"
		/>
	</div>

	<!-- Dark Blue Overlay -->
	<div class="absolute inset-0 bg-blue-dark/75"></div>

	<!-- Content -->
	<div class="relative z-10 mx-auto flex min-h-[500px] sm:min-h-[600px] lg:min-h-[800px] w-full max-w-7xl items-center justify-center px-4 pt-32 pb-12 sm:pt-40 sm:pb-20">
		<div class="text-center">
			<!-- Main Headline -->
			<h1 class="mb-3 text-2xl font-bold leading-tight text-white sm:mb-4 sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl">
				Venta y corte a medida de
			</h1>
			
			<!-- PANEL SÁNDWICH - Lime Green -->
			<h2 class="mb-4 text-3xl font-extrabold leading-tight text-lime-600 sm:mb-6 sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl">
				PANEL SÁNDWICH
			</h2>

			<!-- Decorative White Underline -->
			<div class="mx-auto mb-6 h-1.5 w-24 bg-white/90 sm:mb-8 sm:h-2 sm:w-32 lg:w-40"></div>

			<!-- CTA Button - Lime green border and white text -->
			<div class="mt-6 sm:mt-8">
				<a
					href="#contacto"
					class="inline-flex items-center justify-center rounded-full border-2 border-lime-600 bg-transparent px-6 py-3 text-sm font-extrabold uppercase tracking-wide text-white shadow-lg transition-all hover:bg-lime-600/20 hover:shadow-xl focus:outline-none focus:ring-4 focus:ring-lime-300 sm:px-10 sm:py-4 sm:text-base lg:px-12 lg:py-5 lg:text-lg"
				>
					CONTACTA CON NOSOTROS
				</a>
			</div>
		</div>

		<!-- Navigation Arrows - Hidden on mobile, visible on desktop -->
		<button
			type="button"
			class="absolute left-2 top-1/2 hidden -translate-y-1/2 rounded-full bg-lime-600 p-3 text-white shadow-lg transition-all hover:bg-lime-700 focus:outline-none focus:ring-4 focus:ring-lime-300 sm:left-4 sm:inline-flex lg:left-8 lg:p-4"
			aria-label="Anterior"
			data-hero-prev
		>
			<svg class="h-5 w-5 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
			</svg>
		</button>

		<button
			type="button"
			class="absolute right-2 top-1/2 hidden -translate-y-1/2 rounded-full bg-lime-600 p-3 text-white shadow-lg transition-all hover:bg-lime-700 focus:outline-none focus:ring-4 focus:ring-lime-300 sm:right-4 sm:inline-flex lg:right-8 lg:p-4"
			aria-label="Siguiente"
			data-hero-next
		>
			<svg class="h-5 w-5 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
				<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
			</svg>
		</button>
	</div>
</section>