<?php
/**
 * Template part for displaying the header content
 *
 * Displays the site header including top bar (lime green with email and phone CTA)
 * and navigation menu (floating dark blue overlay). Includes mobile menu toggle.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package vgs_challenge
 * 
 * @author Leon M. Saia
 * @author URI https://leonmsaia.com/
 * @email leonmsaia@gmail.com
 * @phone +54 9 11 2374 7372
 */
?>

<header id="masthead" class="absolute top-0 left-0 right-0 z-50 w-full">

	<!-- Top bar - Lime Green (más gruesa) -->
	<div class="bg-lime-600 text-white">
		<div class="mx-auto flex w-full max-w-7xl items-center justify-between px-4 py-3 text-xs sm:text-sm">
			<div class="flex items-center gap-1.5 sm:gap-2">
				<span class="inline-flex h-4 w-4 items-center justify-center sm:h-5 sm:w-5" aria-hidden="true">✉</span>
				<a href="mailto:correo@dominio.es" class="font-medium hover:underline truncate">
					<span class="hidden sm:inline">correo@dominio.es</span>
					<span class="sm:hidden">correo@...</span>
				</a>
			</div>

			<!-- CTA Teléfono - Botón destacado -->
			<a
				href="tel:123456789"
				class="inline-flex items-center gap-1.5 rounded-full bg-lime-500 px-3 py-1.5 text-xs font-semibold text-white shadow-sm transition-all hover:bg-lime-400 sm:gap-2 sm:px-5 sm:py-2.5 sm:text-sm"
			>
				<span class="inline-flex h-4 w-4 items-center justify-center sm:h-5 sm:w-5" aria-hidden="true">☎</span>
				<span class="hidden sm:inline">123 456 789</span>
				<span class="sm:hidden">123 456 789</span>
			</a>
		</div>
	</div>

	<!-- Navigation Bar - Flotante sobre el hero (Dark Blue Overlay) -->
	<div class="relative bg-blue-dark/90 backdrop-blur-md">
		<div class="mx-auto w-full max-w-7xl px-4">
			<!-- Desktop menu - Centered -->
			<nav id="site-navigation" class="hidden items-center justify-center gap-8 py-4 text-sm font-medium text-white lg:flex" aria-label="<?php esc_attr_e( 'Main Navigation', '_tw' ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'menu-1',
						'menu_id'        => 'primary-menu',
						'container'      => false,
						'fallback_cb'    => false,
						'menu_class'     => 'flex items-center justify-center gap-6 text-sm font-medium text-white sm:gap-8',
						'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
						'link_before'    => '',
						'link_after'     => '',
					)
				);
				?>
			</nav>

			<!-- Mobile menu header -->
			<div class="flex items-center justify-between py-3 lg:hidden">
				<!-- Logo/Brand (mobile) -->
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-sm font-extrabold text-white">
					<?php bloginfo( 'name' ); ?>
				</a>

				<!-- Mobile menu toggle -->
				<button
					type="button"
					class="inline-flex items-center justify-center rounded-xl bg-white/10 p-2.5 text-white hover:bg-white/15"
					aria-controls="primary-menu"
					aria-expanded="false"
					data-mobile-menu-toggle
				>
					<span class="sr-only"><?php esc_html_e( 'Open menu', '_tw' ); ?></span>
					<svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
						<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
					</svg>
				</button>
			</div>
		</div>
		<!-- Separator line -->
		<div class="h-px bg-blue-300/30"></div>
	</div>

	<!-- Mobile menu panel -->
	<div class="hidden bg-blue-dark/95 backdrop-blur-sm lg:hidden" data-mobile-menu>
		<div class="mx-auto w-full max-w-7xl px-4 py-4">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'menu-1',
					'container'      => false,
					'fallback_cb'    => false,
					'menu_class'     => 'flex flex-col gap-3 text-sm font-medium text-white',
					'items_wrap'     => '<ul class="%2$s">%3$s</ul>',
				)
			);
			?>
		</div>
	</div>

</header>
