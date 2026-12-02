<?= $this->include('partials/icons') ?>
<?php
$steps = [
    [
        'number'      => 1,
        'icon'        => 'upload',
        'title'       => t('home_how_it_works_step1_title'),
        'description' => t('home_how_it_works_step1_description'),
        'color'       => 'bg-blue-500',
    ],
    [
        'number'      => 2,
        'icon'        => 'lock',
        'title'       => t('home_how_it_works_step2_title'),
        'description' => t('home_how_it_works_step2_description'),
        'color'       => 'bg-purple-500',
    ],
    [
        'number'      => 3,
        'icon'        => 'database',
        'title'       => t('home_how_it_works_step3_title'),
        'description' => t('home_how_it_works_step3_description'),
        'color'       => 'bg-emerald-500',
    ],
    [
        'number'      => 4,
        'icon'        => 'brain',
        'title'       => t('home_how_it_works_step4_title'),
        'description' => t('home_how_it_works_step4_description'),
        'color'       => 'bg-amber-500',
    ],
];
?>
<section id="how-it-works" class="section-spacing bg-white">
    <div class="container-custom">
        <div class="text-center mb-16">
            <h2 class="text-h2 font-bold text-slate-900 mb-4">
                <?= esc(t('home_how_it_works_title')) ?>
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                <?= esc(t('home_how_it_works_subtitle')) ?>
            </p>
        </div>

        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 relative">
                <!-- Connection lines - hidden on mobile -->
                <div class="hidden lg:block absolute top-24 left-0 right-0 h-0.5 bg-linear-to-r from-blue-500 via-purple-500 via-emerald-500 to-amber-500 opacity-20"></div>

                <?php foreach ($steps as $step): ?>
                    <div class="relative flex">
                        <!-- Step card -->
                        <div class="bg-slate-50 rounded-xl p-6 border border-slate-200 hover:border-slate-300 hover:shadow-lg transition-all duration-300 relative z-10 flex flex-col h-full w-full">
                            <!-- Step number badge -->
                            <div class="<?= esc($step['color'], 'attr') ?> text-white w-12 h-12 rounded-full flex items-center justify-center font-bold text-xl mb-4 shadow-lg shrink-0">
                                <?= (int) $step['number'] ?>
                            </div>

                            <!-- Icon -->
                            <div class="text-slate-700 mb-4 shrink-0">
                                <?= tg_icon($step['icon'], 'w-8 h-8') ?>
                            </div>

                            <!-- Content -->
                            <h3 class="text-xl font-bold text-slate-900 mb-3">
                                <?= esc($step['title']) ?>
                            </h3>
                            <p class="text-slate-600 leading-relaxed flex-grow">
                                <?= esc($step['description']) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Call to action -->
        <div class="mt-16 text-center">
            <div class="bg-slate-50 rounded-xl p-8 max-w-3xl mx-auto border border-slate-200">
                <h3 class="text-2xl font-bold text-slate-900 mb-3">
                    <?= esc(t('home_how_it_works_cta_title')) ?>
                </h3>
                <p class="text-slate-600 mb-6">
                    <?= esc(t('home_how_it_works_cta_text')) ?>
                </p>
                <a
                    href="<?= locale_url('about') ?>"
                    class="inline-flex items-center gap-2 text-amber-600 hover:text-amber-700 font-semibold transition-colors"
                >
                    <?= esc(t('home_how_it_works_cta_link')) ?>
                    <?= tg_icon('arrow-right', 'w-4 h-4') ?>
                </a>
            </div>
        </div>
    </div>
</section>
