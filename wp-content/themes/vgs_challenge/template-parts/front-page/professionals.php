<?php
/**
 * Front Page - Professionals Section
 *
 * @package vgs_challenge
 */

$img_main  = get_template_directory_uri() . '/assets/images/steel.png';
$arrow_svg = get_template_directory_uri() . '/assets/svg/arrow.svg';

$items = [
    [
        'icon' => get_template_directory_uri() . '/assets/icons/icon-1.png',
        'title' => 'Punto de venta',
        'text' => 'de panel sándwich',
    ],
    [
        'icon' => get_template_directory_uri() . '/assets/icons/icon-2.png',
        'title' => 'Diseño y fabricación',
        'text' => 'de estructuras',
    ],
    [
        'icon' => get_template_directory_uri() . '/assets/icons/icon-3.png',
        'title' => 'Ingeniería',
        'text' => '',
    ],
    [
        'icon' => get_template_directory_uri() . '/assets/icons/icon-4.png',
        'title' => 'Construcción',
        'text' => 'modular prefabricada',
    ],
];
?>

<section class="bg-white py-10 sm:py-14 lg:py-16">
    <div class="mx-auto w-full max-w-6xl px-4">

        <!-- TOP: 2 columns (Figma layout) -->
        <div class="relative flex flex-col gap-10 lg:flex-row lg:items-center lg:gap-12">

            <!-- LEFT: image -->
            <div class="w-full lg:w-[42%]">
                <div class="overflow-hidden rounded-2xl bg-slate-200 shadow-sm ring-1 ring-slate-200">
                    <img
                        src="<?php echo esc_url($img_main); ?>"
                        alt="Panel sandwich"
                        class="h-[320px] w-full object-cover sm:h-[360px] lg:h-[320px]"
                        loading="lazy"
                    />
                </div>
            </div>

            <!-- RIGHT: content -->
            <div class="relative w-full lg:w-[58%]">
                <h2 class="text-2xl font-extrabold tracking-tight text-indigo-700 sm:text-3xl lg:text-4xl">
                    Profesionales y <span class="text-lime-600">CERCANOS</span>
                </h2>

                <p class="mt-4 max-w-xl text-xs leading-7 text-slate-600 sm:mt-5 sm:text-sm">
                    Por eso, en <span class="font-semibold text-indigo-700">XXXXX</span> estamos en constante desarrollo en los materiales y técnicas
                    de la construcción modular prefabricada.
                </p>

                <p class="mt-3 max-w-xl text-xs leading-7 text-slate-600 sm:mt-4 sm:text-sm">
                    Contamos con un excelente equipo de ingenieros, delineantes, técnicos y montadores con experiencia y profesionalidad con el fin de que el cliente siempre tenga el mejor resultado posible.
                </p>

                <p class="mt-3 max-w-xl text-xs leading-7 text-slate-600 sm:mt-4 sm:text-sm">
                    Nos encanta asesorarte e intentar dar solución a tus inquietudes y proyectos y para ello creemos en el trato personal y humano para poder resolver todas tus dudas.
                </p>

                <div class="mt-6 sm:mt-7">
                    <a
                        href="#contacto"
                        class="inline-flex items-center justify-center rounded-full border-2 border-lime-600 bg-transparent px-8 py-2.5 text-xs font-extrabold tracking-wide text-indigo-700
                               hover:bg-lime-50 focus:outline-none focus:ring-4 focus:ring-lime-200 sm:px-10 sm:py-3"
                    >
                        CONTACTA CON NOSOTROS
                    </a>
                </div>

                <!-- Arrow (desktop only) -->
                <img
                    src="<?php echo esc_url($arrow_svg); ?>"
                    alt=""
                    aria-hidden="true"
                    class="pointer-events-none absolute right-0 top-0 hidden h-[260px] w-[260px] translate-x-10 -translate-y-4 opacity-100 lg:block"
                    loading="lazy"
                />
            </div>
        </div>

        <!-- BOTTOM: feature bar (single row, separators like figma) -->
        <div class="mt-12 rounded-2xl bg-slate-50 px-4 py-5 ring-1 ring-slate-200">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-0 lg:divide-x lg:divide-indigo-200">

                <?php foreach ($items as $it): ?>
                    <div class="flex items-center gap-4 px-3 py-3 lg:px-6">
                        <div class="shrink-0">
                            <img
                                src="<?php echo esc_url($it['icon']); ?>"
                                alt=""
                                aria-hidden="true"
                                class="h-12 w-12 object-contain"
                                loading="lazy"
                            />
                        </div>

                        <div class="min-w-0">
                            <div class="text-sm font-extrabold text-indigo-700 leading-5">
                                <?php echo esc_html($it['title']); ?>
                            </div>
                            <?php if (!empty($it['text'])): ?>
                                <div class="text-sm font-semibold text-indigo-700/90 leading-5">
                                    <?php echo esc_html($it['text']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>
        </div>

    </div>
</section>
