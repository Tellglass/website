<?= $this->include('partials/icons') ?>
<?php
$whatWeEnable = [
    [
        'icon'        => 'brain',
        'title'       => t('home_impact_enable1_title'),
        'description' => t('home_impact_enable1_description'),
        'stat'        => t('home_impact_enable1_stat'),
    ],
    [
        'icon'        => 'zap',
        'title'       => t('home_impact_enable2_title'),
        'description' => t('home_impact_enable2_description'),
        'stat'        => t('home_impact_enable2_stat'),
    ],
    [
        'icon'        => 'trending-up',
        'title'       => t('home_impact_enable3_title'),
        'description' => t('home_impact_enable3_description'),
        'stat'        => t('home_impact_enable3_stat'),
    ],
];

$whoBenefits = [
    [
        'icon'        => 'users',
        'title'       => t('home_impact_benefit1_title'),
        'description' => t('home_impact_benefit1_description'),
    ],
    [
        'icon'        => 'building',
        'title'       => t('home_impact_benefit2_title'),
        'description' => t('home_impact_benefit2_description'),
    ],
    [
        'icon'        => 'graduation-cap',
        'title'       => t('home_impact_benefit3_title'),
        'description' => t('home_impact_benefit3_description'),
    ],
];

$openSourceItems = [1, 2, 3, 4];
?>
<section class="section-spacing bg-linear-to-b from-slate-50 to-white">
    <div class="container-custom">
        <!-- Main heading -->
        <div class="text-center mb-20">
            <h2 class="text-h2 font-bold text-slate-900 mb-4">
                <?= esc(t('home_impact_title')) ?>
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                <?= esc(t('home_impact_subtitle')) ?>
            </p>
        </div>

        <!-- What we enable -->
        <div class="mb-20">
            <h3 class="text-h3 font-bold text-slate-900 text-center mb-12">
                <?= esc(t('home_impact_what_enables_title')) ?>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <?php foreach ($whatWeEnable as $item): ?>
                    <div
                        class="bg-white rounded-xl p-8 shadow-md border border-slate-200 hover:shadow-xl hover:border-amber-300 transition-all duration-300 relative overflow-hidden group"
                    >
                        <div class="absolute top-0 right-0 text-8xl font-black text-slate-50 group-hover:text-amber-50 transition-colors -mr-4 -mt-4">
                            <?= esc($item['stat']) ?>
                        </div>
                        <div class="relative z-10">
                            <div class="text-amber-600 mb-4">
                                <?= tg_icon($item['icon'], 'w-8 h-8') ?>
                            </div>
                            <h4 class="text-xl font-bold text-slate-900 mb-3">
                                <?= esc($item['title']) ?>
                            </h4>
                            <p class="text-slate-600 leading-relaxed">
                                <?= esc($item['description']) ?>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Who benefits -->
        <div class="mb-16">
            <h3 class="text-h3 font-bold text-slate-900 text-center mb-12">
                <?= esc(t('home_impact_who_benefits_title')) ?>
            </h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <?php foreach ($whoBenefits as $benefit): ?>
                    <div class="text-center">
                        <div class="bg-slate-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-700 hover:bg-amber-100 hover:text-amber-600 transition-all duration-300">
                            <?= tg_icon($benefit['icon'], 'w-10 h-10') ?>
                        </div>
                        <h4 class="text-2xl font-bold text-slate-900 mb-3">
                            <?= esc($benefit['title']) ?>
                        </h4>
                        <p class="text-slate-600 leading-relaxed max-w-sm mx-auto">
                            <?= esc($benefit['description']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Open source commitment -->
        <div class="max-w-4xl mx-auto mt-20">
            <div class="bg-linear-to-br from-slate-800 to-slate-900 rounded-2xl p-12 text-white shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute inset-0" style="background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E&quot;);"></div>
                </div>
                <div class="relative z-10">
                    <h3 class="text-3xl font-bold mb-6 text-center">
                        <?= esc(t('home_impact_opensource_title')) ?>
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <?php foreach ($openSourceItems as $n): ?>
                            <div class="flex items-start gap-3">
                                <?= tg_icon('check-circle', 'w-6 h-6 text-emerald-400 shrink-0 mt-1') ?>
                                <div>
                                    <div class="font-semibold mb-1"><?= esc(t('home_impact_opensource_item' . $n . '_title')) ?></div>
                                    <div class="text-slate-300 text-sm"><?= esc(t('home_impact_opensource_item' . $n . '_text')) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-center text-slate-300 italic text-lg">
                        "<?= esc(t('home_impact_opensource_quote')) ?>"
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
