<?php if (empty($title)) { $this->setVar('title', t('license_title')); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
$keys = static function (string $prefix, int $count): array {
    $out = [];
    for ($i = 1; $i <= $count; $i++) {
        $out[] = t($prefix . $i);
    }

    return $out;
};

$permitted    = $keys('license_permitted', 6);
$prohibited   = $keys('license_prohibited', 6);
$contactFirst = $keys('license_contact_first', 6);
?>
<div class="min-h-screen bg-white">
    <!-- Hero Section -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white border-b border-slate-200">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-6 flex justify-center">
                    <div class="bg-blue-100 p-4 rounded-full">
                        <?= tg_icon('scale', 'w-12 h-12 text-blue-600') ?>
                    </div>
                </div>
                <h1 class="text-hero font-bold text-slate-900 mb-6">
                    <?= esc(t('license_title')) ?>
                </h1>
                <p class="text-xl text-slate-600">
                    <?= esc(t('license_subtitle')) ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Quick Reference -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-h2 font-bold text-slate-900 mb-12 text-center">
                    <?= esc(t('license_summary_title')) ?>
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <!-- Permitted -->
                    <div class="bg-emerald-50 rounded-xl p-6 border-2 border-emerald-200">
                        <div class="flex items-center gap-2 mb-4">
                            <?= tg_icon('check-circle', 'w-6 h-6 text-emerald-600') ?>
                            <h3 class="text-xl font-bold text-emerald-900"><?= esc(t('license_permitted_title')) ?></h3>
                        </div>
                        <ul class="space-y-2">
                            <?php foreach ($permitted as $item): ?>
                                <li class="text-sm text-emerald-800 flex items-start gap-2">
                                    <span class="text-emerald-600 mt-0.5">✓</span>
                                    <span><?= esc($item) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Prohibited -->
                    <div class="bg-red-50 rounded-xl p-6 border-2 border-red-200">
                        <div class="flex items-center gap-2 mb-4">
                            <?= tg_icon('x-circle', 'w-6 h-6 text-red-600') ?>
                            <h3 class="text-xl font-bold text-red-900"><?= esc(t('license_prohibited_title')) ?></h3>
                        </div>
                        <ul class="space-y-2">
                            <?php foreach ($prohibited as $item): ?>
                                <li class="text-sm text-red-800 flex items-start gap-2">
                                    <span class="text-red-600 mt-0.5">✗</span>
                                    <span><?= esc($item) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <!-- Contact First -->
                    <div class="bg-amber-50 rounded-xl p-6 border-2 border-amber-200">
                        <div class="flex items-center gap-2 mb-4">
                            <?= tg_icon('alert-triangle', 'w-6 h-6 text-amber-600') ?>
                            <h3 class="text-xl font-bold text-amber-900"><?= esc(t('license_contact_first_title')) ?></h3>
                        </div>
                        <ul class="space-y-2">
                            <?php foreach ($contactFirst as $item): ?>
                                <li class="text-sm text-amber-800 flex items-start gap-2">
                                    <span class="text-amber-600 mt-0.5">⚠</span>
                                    <span><?= esc($item) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>

                <div class="bg-blue-50 rounded-xl p-6 border border-blue-200 text-center">
                    <p class="text-blue-900 font-semibold mb-2">
                        <?= esc(t('license_questions_text')) ?>
                    </p>
                    <a
                        href="mailto:hello@tellglass.org"
                        class="text-blue-600 hover:text-blue-700 font-semibold"
                    >
                        hello@tellglass.org
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- License Details -->
    <section class="section-spacing bg-slate-50">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto prose prose-slate prose-lg">
                <h2 class="text-h2 font-bold text-slate-900 mb-8"><?= esc(t('license_full_title')) ?></h2>

                <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-200 mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><?= esc(t('license_definitions_title')) ?></h3>

                    <div class="space-y-4">
                        <div>
                            <p class="text-slate-700"><?= esc(t('license_definitions_dataset')) ?></p>
                        </div>

                        <div>
                            <p class="text-slate-700"><?= esc(t('license_definitions_use')) ?></p>
                        </div>

                        <div>
                            <p class="text-slate-700"><?= esc(t('license_definitions_commercial')) ?></p>
                        </div>

                        <div>
                            <p class="text-slate-700"><?= esc(t('license_definitions_noncommercial')) ?></p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-200 mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><?= esc(t('license_grant_title')) ?></h3>
                    <p class="text-slate-700 mb-3"><?= esc(t('license_grant_text')) ?></p>
                    <ul class="list-disc pl-6 text-slate-700 space-y-2">
                        <li><?= esc(t('license_grant1')) ?></li>
                        <li><?= esc(t('license_grant2')) ?></li>
                        <li><?= esc(t('license_grant3')) ?></li>
                        <li><?= esc(t('license_grant4')) ?></li>
                    </ul>
                </div>

                <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-200 mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><?= esc(t('license_conditions_title')) ?></h3>

                    <div class="space-y-4">
                        <div>
                            <h4 class="font-bold text-slate-900"><?= esc(t('license_conditions_attribution_title')) ?></h4>
                            <p class="text-slate-700 mb-2"><?= esc(t('license_conditions_attribution_text')) ?></p>
                            <ul class="list-disc pl-6 text-slate-700 space-y-1">
                                <li><?= esc(t('license_conditions_attribution1')) ?></li>
                                <li><?= esc(t('license_conditions_attribution2')) ?></li>
                                <li><?= esc(t('license_conditions_attribution3')) ?></li>
                            </ul>
                        </div>

                        <div>
                            <h4 class="font-bold text-slate-900"><?= esc(t('license_conditions_sharealike_title')) ?></h4>
                            <p class="text-slate-700 mb-2"><?= esc(t('license_conditions_sharealike_text')) ?></p>
                            <ul class="list-disc pl-6 text-slate-700 space-y-1">
                                <li><?= esc(t('license_conditions_sharealike1')) ?></li>
                                <li><?= esc(t('license_conditions_sharealike2')) ?></li>
                                <li><?= esc(t('license_conditions_sharealike3')) ?></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-200 mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><?= esc(t('license_restrictions_title')) ?></h3>

                    <div class="space-y-4">
                        <div>
                            <p class="text-slate-700 mb-2"><?= esc(t('license_restrictions_intro')) ?></p>
                            <ul class="list-disc pl-6 text-slate-700 space-y-1">
                                <?php for ($i = 1; $i <= 6; $i++): ?>
                                    <li><?= esc(t("license_restrictions{$i}")) ?></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-200 mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><?= esc(t('license_commercial_title')) ?></h3>
                    <p class="text-slate-700 mb-4">
                        <?= esc(t('license_commercial_text')) ?>
                    </p>
                    <p class="text-slate-700 mb-2"><?= esc(t('license_commercial_contact')) ?></p>
                    <ul class="list-disc pl-6 text-slate-700 space-y-1">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <li><?= esc(t("license_commercial{$i}")) ?></li>
                        <?php endfor; ?>
                    </ul>
                </div>

                <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-200 mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><?= esc(t('license_disclaimer_title')) ?></h3>
                    <p class="text-slate-700 font-semibold">
                        <?= esc(t('license_disclaimer_text')) ?>
                    </p>
                </div>

                <div class="bg-white rounded-xl p-8 shadow-sm border border-slate-200">
                    <h3 class="text-2xl font-bold text-slate-900 mb-4"><?= esc(t('license_questions_title')) ?></h3>
                    <p class="text-slate-700 mb-4">
                        <?= esc(t('license_questions_text')) ?>
                    </p>
                    <p class="text-slate-700"><strong><?= esc(t('license_questions_licensing')) ?></strong> <a href="mailto:licensing@tellglass.org" class="text-blue-600 hover:text-blue-700">licensing@tellglass.org</a></p>
                    <p class="text-slate-700"><strong><?= esc(t('license_questions_general')) ?></strong> <a href="mailto:hello@tellglass.org" class="text-blue-600 hover:text-blue-700">hello@tellglass.org</a></p>
                </div>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
