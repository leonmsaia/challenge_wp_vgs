<?php
/**
 * Front Page - Reviews Section
 *
 * @package vgs_challenge
 */

$reviews = [
  [
    'name' => 'Carlos Javier',
    'date' => '30/01/2024',
    'rating' => 5,
    'text' => 'Me considero un cliente satisfecho. Me asesoraron como ninguna otra empresa. Cumplieron en los tiempos y excelente trato humano.',
    'avatar' => get_template_directory_uri() . '/assets/images/avatar-placeholder.jpg'
  ],
  [
    'name' => 'Carlos Javier',
    'date' => '30/01/2024',
    'rating' => 5,
    'text' => 'Atención muy buena por parte del comercial y entrega muy rápida.',
    'avatar' => get_template_directory_uri() . '/assets/images/avatar-placeholder.jpg'
  ],
  [
    'name' => 'Carlos Javier',
    'date' => '30/01/2024',
    'rating' => 5,
    'text' => 'Necesitaba unos paneles para un trabajo en mi casa, fui de forma particular y me atendieron muy bien y me explicaron todo al detalle, acabe comprando lo que necesita y sin duda volveré.',
    'avatar' => get_template_directory_uri() . '/assets/images/avatar-placeholder.jpg'
  ],
];
?>

<section class="bg-slate-100 py-12 sm:py-16">
  <div class="mx-auto w-full max-w-6xl px-4">
    
    <!-- Header with navigation arrows -->
    <header class="mb-8 flex flex-col items-center justify-center gap-3 sm:mb-10 sm:flex-row sm:gap-4">
      <h2 class="text-xl font-extrabold text-blue-dark sm:text-2xl lg:text-3xl">
        Reseñas de <span class="text-lime-600">CLIENTES</span>
      </h2>
      
      <!-- Navigation arrows (circular buttons) -->
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-white text-blue-dark transition-all hover:bg-slate-50 focus:outline-none focus:ring-4 focus:ring-slate-300 sm:h-10 sm:w-10"
          aria-label="Anterior"
          data-reviews-prev
        >
          <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
          </svg>
        </button>
        <button
          type="button"
          class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-blue-dark text-white transition-all hover:bg-blue-dark/90 focus:outline-none focus:ring-4 focus:ring-blue-dark/30 sm:h-10 sm:w-10"
          aria-label="Siguiente"
          data-reviews-next
        >
          <svg class="h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
        </button>
      </div>
    </header>

    <!-- Reviews Grid - Horizontal 3 cards -->
    <div class="grid grid-cols-1 gap-4 sm:gap-6 md:grid-cols-3">
      <?php foreach ($reviews as $index => $review): ?>
        <div class="rounded-xl bg-white p-5 shadow-sm ring-1 sm:rounded-2xl sm:p-6 <?php echo $index === 0 ? 'ring-blue-dark' : 'ring-slate-200'; ?>">
          
          <!-- Avatar and Name Row -->
          <div class="mb-3 flex items-center gap-3 sm:mb-4 sm:gap-4">
            <!-- Avatar (circular image) -->
            <img
              src="<?php echo esc_url($review['avatar']); ?>"
              alt="<?php echo esc_attr($review['name']); ?>"
              class="h-10 w-10 shrink-0 rounded-full object-cover sm:h-12 sm:w-12"
              loading="lazy"
              onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($review['name']); ?>&background=random'"
            />
            <!-- Name -->
            <h3 class="text-xs font-bold text-blue-dark sm:text-sm"><?php echo esc_html($review['name']); ?></h3>
          </div>

          <!-- Stars -->
          <div class="mb-2 flex items-center gap-0.5">
            <?php for ($i = 0; $i < $review['rating']; $i++): ?>
              <span class="text-lg text-yellow-400 sm:text-xl">★</span>
            <?php endfor; ?>
          </div>

          <!-- Date -->
          <p class="mb-2 text-xs text-slate-500 sm:mb-3"><?php echo esc_html($review['date']); ?></p>

          <!-- Review Text -->
          <p class="text-xs leading-6 text-slate-700 sm:text-sm"><?php echo esc_html($review['text']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</section>