<?php
/**
 * Front Page - Quote Form
 *
 * @package vgs_challenge
 */

$mark_svg = get_template_directory_uri() . '/assets/svg/mark.svg'; // adjust if your folder is different
?>

<section class="bg-slate-100 py-12 sm:py-16">
  <div class="mx-auto w-full max-w-6xl px-4">

    <!-- Header -->
    <header class="text-center">
      <h2 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl lg:text-3xl">
        Pide <span class="text-lime-600">PRESUPUESTO</span>
      </h2>

      <!-- SVG mark below PRESUPUESTO -->
      <div class="mt-2 flex justify-center sm:mt-3">
        <img
          src="<?php echo esc_url($mark_svg); ?>"
          alt=""
          aria-hidden="true"
          class="h-4 w-auto opacity-90 sm:h-5"
          loading="lazy"
        />
      </div>

      <p class="mx-auto mt-3 max-w-2xl text-xs leading-6 text-slate-600 sm:mt-4 sm:text-sm">
        Completá tus datos y te respondemos con una cotización rápida y personalizada.
      </p>
    </header>

    <!-- Form card -->
    <div class="mx-auto mt-8 max-w-4xl sm:mt-10">
      <form
        class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-slate-200 sm:rounded-2xl sm:p-6 lg:p-8"
        action="#"
        method="post"
      >
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
          <!-- Left Column -->
          
          <!-- Name -->
          <div>
            <label class="block text-sm font-semibold text-slate-700" for="name">
              Nombre <span class="text-red-500">*</span>
            </label>
            <input
              id="name"
              name="name"
              type="text"
              required
              placeholder="Nombre"
              class="mt-2 h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 shadow-sm
                     placeholder:text-slate-400
                     focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-200/60 sm:h-11 sm:rounded-xl sm:px-4 sm:focus:ring-4"
            />
          </div>

          <!-- Right Column - Phone -->
          <div>
            <label class="block text-sm font-semibold text-slate-700" for="phone">Teléfono</label>
            <input
              id="phone"
              name="phone"
              type="tel"
              placeholder="+34"
              class="mt-2 h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 shadow-sm
                     placeholder:text-slate-400
                     focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-200/60 sm:h-11 sm:rounded-xl sm:px-4 sm:focus:ring-4"
            />
          </div>

          <!-- Left Column - Material -->
          <div>
            <label class="block text-sm font-semibold text-slate-700" for="material">
              Material <span class="text-red-500">*</span>
            </label>
            <div class="relative mt-2">
              <select
                id="material"
                name="material"
                required
                class="h-10 w-full appearance-none rounded-lg border border-slate-200 bg-white px-3 pr-8 text-sm text-slate-900 shadow-sm
                       focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-200/60 sm:h-11 sm:rounded-xl sm:px-4 sm:pr-10 sm:focus:ring-4"
              >
                <option value="" selected disabled>Material</option>
                <option value="cubierta">Cubierta</option>
                <option value="fachada">Fachada</option>
                <option value="lana_roca">Lana de roca</option>
              </select>

              <!-- chevron -->
              <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-lime-600" aria-hidden="true">
                ▾
              </span>
            </div>
          </div>

          <!-- Right Column - Square meters -->
          <div>
            <label class="block text-sm font-semibold text-slate-700" for="sqm">
              Metros cuadrados <span class="text-red-500">*</span>
            </label>
            <div class="relative mt-2">
              <input
                id="sqm"
                name="sqm"
                type="number"
                min="0"
                step="1"
                required
                placeholder="m2"
                class="h-10 w-full rounded-lg border border-slate-200 bg-white px-3 pr-10 text-sm text-slate-900 shadow-sm
                       placeholder:text-slate-400
                       focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-200/60 sm:h-11 sm:rounded-xl sm:px-4 sm:pr-12 sm:focus:ring-4"
              />
              <span class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400" aria-hidden="true">
                m²
              </span>
            </div>
          </div>

          <!-- Left Column - Email -->
          <div>
            <label class="block text-sm font-semibold text-slate-700" for="email">
              Correo electrónico <span class="text-red-500">*</span>
            </label>
            <input
              id="email"
              name="email"
              type="email"
              required
              placeholder="mail@mail.com"
              class="mt-2 h-10 w-full rounded-lg border border-slate-200 bg-white px-3 text-sm text-slate-900 shadow-sm
                     placeholder:text-slate-400
                     focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-200/60 sm:h-11 sm:rounded-xl sm:px-4 sm:focus:ring-4"
            />
          </div>

          <!-- Right Column - Province -->
          <div>
            <label class="block text-sm font-semibold text-slate-700" for="province">
              Provincia de entrega <span class="text-red-500">*</span>
            </label>
            <div class="relative mt-2">
              <select
                id="province"
                name="province"
                required
                class="h-10 w-full appearance-none rounded-lg border border-slate-200 bg-white px-3 pr-8 text-sm text-slate-900 shadow-sm
                       focus:border-lime-500 focus:outline-none focus:ring-2 focus:ring-lime-200/60 sm:h-11 sm:rounded-xl sm:px-4 sm:pr-10 sm:focus:ring-4"
              >
                <option value="" selected disabled>Seleccione provincia</option>
                <option value="caba">CABA</option>
                <option value="buenos_aires">Buenos Aires</option>
                <option value="cordoba">Córdoba</option>
              </select>

              <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-lime-600" aria-hidden="true">
                ▾
              </span>
            </div>
          </div>

          <!-- Checkboxes -->
          <div class="sm:col-span-2">
            <div class="mt-1 space-y-3 text-xs text-slate-600">
              <label class="flex items-start gap-3">
                <input
                  type="checkbox"
                  class="mt-0.5 h-4 w-4 rounded border-slate-300 text-lime-600 focus:ring-lime-200"
                />
                <span>
                  Acepto recibir información comercial, así como descuentos, promociones y actualizaciones de producto pertinentes.
                </span>
              </label>

              <label class="flex items-start gap-3">
                <input
                  type="checkbox"
                  required
                  class="mt-0.5 h-4 w-4 rounded border-slate-300 text-lime-600 focus:ring-lime-200"
                />
                <span>
                  Confirmo que he leído y aceptado la
                  <a
                    href="#"
                    class="font-semibold text-blue-dark underline decoration-slate-300 underline-offset-2 hover:decoration-slate-500"
                  >
                    política de privacidad y venta
                  </a>.
                  <span class="text-red-500">*</span>
                </span>
              </label>
            </div>
          </div>

          <!-- Submit -->
          <div class="sm:col-span-2">
            <div class="pt-3 text-center">
              <button
                type="submit"
                class="inline-flex h-11 w-full items-center justify-center rounded-full bg-blue-dark px-8 text-sm font-semibold text-white
                       shadow-sm hover:bg-blue-dark/90 focus:outline-none focus:ring-4 focus:ring-blue-dark/30 sm:h-12 sm:w-auto sm:px-10"
              >
                PIDE PRESUPUESTO
              </button>
            </div>

            <p class="mt-4 text-center text-xs text-slate-500">
              Respondemos normalmente dentro de 24–48 hs hábiles.
            </p>
          </div>

        </div>
      </form>
    </div>

  </div>
</section>
