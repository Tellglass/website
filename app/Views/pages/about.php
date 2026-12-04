<?php if (empty($title)) { $this->setVar('title', t('about_title')); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
$problems = [
    ['stat' => '5.3B', 'label' => t('about_problem_stat1')],
    ['stat' => '$10.3B', 'label' => t('about_problem_stat2')],
    ['stat' => '1 in 3', 'label' => t('about_problem_stat3')],
    ['stat' => '87%', 'label' => t('about_problem_stat4')],
];

$approaches = [
    ['icon' => 'users', 'title' => t('about_approach1_title'), 'description' => t('about_approach1_description')],
    ['icon' => 'globe', 'title' => t('about_approach2_title'), 'description' => t('about_approach2_description')],
    ['icon' => 'target', 'title' => t('about_approach3_title'), 'description' => t('about_approach3_description')],
    ['icon' => 'code', 'title' => t('about_approach4_title'), 'description' => t('about_approach4_description')],
];

$messageTypes = [
    ['icon' => 'mail', 'title' => t('about_collect_emails_title'), 'description' => t('about_collect_emails_description')],
    ['icon' => 'smartphone', 'title' => t('about_collect_sms_title'), 'description' => t('about_collect_sms_description')],
    ['icon' => 'message-square', 'title' => t('about_collect_messaging_title'), 'description' => t('about_collect_messaging_description')],
    ['icon' => 'users', 'title' => t('about_collect_social_title'), 'description' => t('about_collect_social_description')],
];

$roadmap = [];
for ($i = 1; $i <= 4; $i++) {
    $roadmap[] = [
        'phase'  => t("about_phase{$i}_title"),
        'period' => t("about_phase{$i}_period"),
        'goals'  => [t("about_phase{$i}_goal1"), t("about_phase{$i}_goal2"), t("about_phase{$i}_goal3")],
    ];
}

$involved = [
    ['icon' => 'graduation-cap', 'color' => 'text-blue-600', 'key' => 'researchers'],
    ['icon' => 'code', 'color' => 'text-purple-600', 'key' => 'developers'],
    ['icon' => 'building', 'color' => 'text-emerald-600', 'key' => 'organizations'],
    ['icon' => 'heart', 'color' => 'text-red-600', 'key' => 'individuals'],
];
?>
<div class="min-h-screen bg-white">
    <!-- Hero Section -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-8 flex justify-center">
                    <div class="relative">
                        <div class="absolute inset-0 bg-amber-500 rounded-full blur-xl opacity-20"></div>
                        <div class="relative bg-white p-4 rounded-full shadow-lg">
                            <img
                                src="<?= cdn_url('img/tellglass-logo.webp') ?>"
                                alt="Tellglass Logo"
                                class="w-24 h-24 object-contain"
                            >
                        </div>
                    </div>
                </div>

                <h1 class="text-hero font-bold text-slate-900 mb-20">
                    <?= esc(t('about_title')) ?>
                </h1>
                <div class="max-w-3xl mx-auto text-left space-y-6 text-xl md:text-2xl text-slate-700 leading-relaxed">
                    <p><?= esc(t('about_story_p1')) ?></p>
                    <p><?= esc(t('about_story_p2')) ?></p>
                    <p class="text-lg md:text-xl text-slate-600"><?= esc(t('about_story_p3')) ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission Section -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-h2 font-bold text-slate-900 mb-6 text-center">
                    <?= esc(t('about_mission_title')) ?>
                </h2>
                <p class="text-lg text-slate-700 leading-relaxed text-center mb-12">
                    <?= esc(t('about_mission_text')) ?>
                </p>
            </div>
        </div>
    </section>

    <!-- The Problem -->
    <section class="section-spacing bg-slate-50">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-h2 font-bold text-slate-900 mb-6 text-center">
                    <?= esc(t('about_problem_title')) ?>
                </h2>
                <p class="text-lg text-slate-700 leading-relaxed text-center mb-12">
                    <?= esc(t('about_problem_text')) ?>
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($problems as $problem): ?>
                        <div class="bg-white rounded-xl p-8 shadow-md border border-slate-200 text-center">
                            <div class="text-5xl font-bold text-amber-600 mb-2">
                                <?= esc($problem['stat']) ?>
                            </div>
                            <div class="text-slate-600">
                                <?= esc($problem['label']) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Approach -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-h2 font-bold text-slate-900 mb-12 text-center">
                    <?= esc(t('about_approach_title')) ?>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php foreach ($approaches as $approach): ?>
                        <div class="bg-slate-50 rounded-xl p-8 border border-slate-200">
                            <div class="text-amber-600 mb-4">
                                <?= tg_icon($approach['icon'], 'w-8 h-8') ?>
                            </div>
                            <h3 class="text-2xl font-bold text-slate-900 mb-3">
                                <?= esc($approach['title']) ?>
                            </h3>
                            <p class="text-slate-600 leading-relaxed">
                                <?= esc($approach['description']) ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- What We Collect -->
    <section class="section-spacing bg-slate-50">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-h2 font-bold text-slate-900 mb-12 text-center">
                    <?= esc(t('about_collect_title')) ?>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <?php foreach ($messageTypes as $type): ?>
                        <div class="bg-white rounded-xl p-6 border border-slate-200 flex items-start gap-4">
                            <div class="bg-amber-100 p-3 rounded-lg text-amber-600 shrink-0">
                                <?= tg_icon($type['icon'], 'w-6 h-6') ?>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-slate-900 mb-2">
                                    <?= esc($type['title']) ?>
                                </h3>
                                <p class="text-slate-600">
                                    <?= esc($type['description']) ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Privacy First -->
                <div class="mt-12 bg-linear-to-br from-slate-800 to-slate-900 rounded-2xl p-10 text-white">
                    <div class="flex items-center gap-3 mb-4">
                        <?= tg_icon('shield', 'w-8 h-8 text-emerald-400') ?>
                        <h3 class="text-2xl font-bold"><?= esc(t('about_privacy_title')) ?></h3>
                    </div>
                    <ul class="space-y-3">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <li class="flex items-start gap-3">
                                <?= tg_icon('check-circle', 'w-6 h-6 text-emerald-400 shrink-0 mt-0.5') ?>
                                <span><?= esc(t("about_privacy{$i}")) ?></span>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Roadmap -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-h2 font-bold text-slate-900 mb-12 text-center">
                    <?= esc(t('about_roadmap_title')) ?>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php foreach ($roadmap as $index => $phase): ?>
                        <div class="bg-slate-50 rounded-xl p-6 border-2 border-slate-200 hover:border-amber-300 transition-all duration-300">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="bg-amber-500 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg">
                                    <?= $index + 1 ?>
                                </div>
                                <div>
                                    <div class="font-bold text-slate-900"><?= esc($phase['phase']) ?></div>
                                    <!--<div class="text-sm text-slate-600"><?= esc($phase['period']) ?></div>-->
                                </div>
                            </div>
                            <ul class="space-y-2">
                                <?php foreach ($phase['goals'] as $goal): ?>
                                    <li class="flex items-start gap-2 text-sm text-slate-700">
                                        <?= tg_icon('check-circle', 'w-4 h-4 text-emerald-600 shrink-0 mt-0.5') ?>
                                        <span><?= esc($goal) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Get Involved -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
            
                <!--
                <h2 class="text-h2 font-bold text-slate-900 mb-12 text-center">
                    <?= esc(t('about_involved_title')) ?>
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-12">
                    <?php foreach ($involved as $group): ?>
                        <div class="bg-white rounded-xl p-8 shadow-md border border-slate-200">
                            <?= tg_icon($group['icon'], 'w-10 h-10 ' . $group['color'] . ' mb-4') ?>
                            <h3 class="text-2xl font-bold text-slate-900 mb-3"><?= esc(t('about_' . $group['key'] . '_title')) ?></h3>
                            <ul class="space-y-2 text-slate-600">
                                <li>• <?= esc(t('about_' . $group['key'] . '_item1')) ?></li>
                                <li>• <?= esc(t('about_' . $group['key'] . '_item2')) ?></li>
                                <li>• <?= esc(t('about_' . $group['key'] . '_item3')) ?></li>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>
                -->

                <!-- CTA -->
                <div class="text-center bg-slate-50 rounded-xl p-8 border border-slate-200">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4">
                        <?= esc(t('about_cta_title')) ?>
                    </h3>
                    <p class="text-slate-600 mb-6">
                        <?= esc(t('about_cta_text')) ?>
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a
                            href="<?= locale_url('submit/email') ?>"
                            class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg"
                        >
                            <?= tg_icon('mail', 'w-5 h-5') ?>
                            <?= esc(t('about_cta_submit')) ?>
                        </a>
                        <!--
                        <a
                            href="<?= locale_url('partners') ?>"
                            class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg"
                        >
                            <?= tg_icon('users', 'w-5 h-5') ?>
                            <?= esc(t('about_cta_partner')) ?>
                        </a>
                        -->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Closing Statement -->
    <section class="py-16 bg-slate-900 text-white">
        <div class="container-custom text-center">
            <p class="text-2xl font-bold mb-2">
                <?= esc(t('about_closing')) ?>
            </p>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
