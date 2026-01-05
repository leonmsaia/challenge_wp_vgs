<?php
/**
 * Front Page - Features
 *
 * @package vgs_challenge
 */

$icons_path = get_template_directory_uri() . '/assets/icons/';

$features = [
  [
    'icon' => $icons_path . 'icon-1.png',
    'title' => 'Atención real y personalizada',
    'text' => 'Asesoramiento y personalización.'
  ],
  [
    'icon' => $icons_path . 'icon-2.png',
    'title' => 'Asesoramiento técnico especializado',
    'text' => 'Técnico especializado.'
  ],
  [
    'icon' => $icons_path . 'icon-3.png',
    'title' => 'Logística eficiente y adaptable',
    'text' => 'Eficiente y adaptable.'
  ],
  [
    'icon' => $icons_path . 'icon-4.png',
    'title' => 'Compromiso con la calidad',
    'text' => 'Compromiso y control.'
  ],
];
?>

<section class="py-12 sm:py-16">
  <div class="mx-auto w-full max-w-6xl px-4">

    <header class="col-span-12 mb-8 text-center sm:mb-10">
      <h2 class="text-xl font-extrabold text-slate-900 sm:text-2xl lg:text-3xl">
        ¿Por qué nuestro <span class="text-lime-600">PANEL SÁNDWICH</span>?
      </h2>
      <div class="mx-auto mt-2 h-1 w-20 bg-blue-dark sm:mt-3 sm:w-24"></div>
      <p class="mt-3 text-sm text-slate-600 sm:text-base">
        Beneficios principales para tu proyecto, con foco en calidad y servicio.
      </p>
    </header>

    <div class="grid grid-cols-12 gap-4 sm:gap-6">
      <?php foreach ($features as $feature): ?>
        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
          <div class="h-full rounded-xl bg-slate-100 p-5 shadow-sm ring-1 ring-slate-200 sm:rounded-2xl sm:p-6">
            <div class="mb-3 inline-flex h-10 w-10 items-center justify-center sm:mb-4 sm:h-12 sm:w-12">
              <img
                src="<?php echo esc_url($feature['icon']); ?>"
                alt=""
                aria-hidden="true"
                class="h-full w-full object-contain"
                loading="lazy"
              />
            </div>
            <h3 class="text-sm font-bold text-slate-900 leading-tight sm:text-base"><?php echo esc_html($feature['title']); ?></h3>
            <p class="mt-2 text-xs text-slate-600 sm:text-sm"><?php echo esc_html($feature['text']); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>
