<?php if (empty($title)) { $this->setVar('title', t('stats_title')); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
/**
 * Expects: $stats (array|null) - the API "statistics" object:
 *   total_submissions, submissions_by_type, submissions_by_category,
 *   submissions_by_status, languages_detected, submissions_by_date, updated_at
 * A full API response (with a "statistics" key) is also accepted.
 */
$stats = $stats ?? null;
if (is_array($stats) && isset($stats['statistics']) && is_array($stats['statistics'])) {
    $stats = $stats['statistics'];
}
$stats = is_array($stats) ? $stats : [];

$total       = (int) ($stats['total_submissions'] ?? 0);
$byType      = is_array($stats['submissions_by_type'] ?? null) ? $stats['submissions_by_type'] : [];
$byCategory  = is_array($stats['submissions_by_category'] ?? null) ? $stats['submissions_by_category'] : [];
$byLanguage  = is_array($stats['languages_detected'] ?? null) ? $stats['languages_detected'] : [];
$byDate      = is_array($stats['submissions_by_date'] ?? null) ? $stats['submissions_by_date'] : [];

arsort($byType);
arsort($byCategory);
arsort($byLanguage);
krsort($byDate);
$byDateRecent = array_slice($byDate, 0, 10, true);
$maxDateCount = $byDate !== [] ? max($byDate) : 0;

$languageCount = count(array_filter(array_keys($byLanguage), static fn ($l) => $l !== 'unknown'));

$lastUpdated = '';
if (! empty($stats['updated_at'])) {
    $ts = strtotime((string) $stats['updated_at']);
    if ($ts !== false) {
        $lastUpdated = date('n/j/Y, g:i:s A', $ts);
    }
}

$formatCategoryName = static fn (string $category): string => implode(' ', array_map(
    static fn (string $w): string => ucfirst($w),
    explode('_', $category)
));

$colors = [
    'bg-red-500', 'bg-orange-500', 'bg-amber-500', 'bg-yellow-500', 'bg-lime-500', 'bg-green-500',
    'bg-emerald-500', 'bg-teal-500', 'bg-cyan-500', 'bg-sky-500', 'bg-blue-500', 'bg-indigo-500',
    'bg-violet-500', 'bg-purple-500', 'bg-fuchsia-500', 'bg-pink-500', 'bg-rose-500',
];
$getCategoryColor = static fn (int $index): string => $colors[$index % count($colors)];
$percentOf        = static fn (int $count): string => $total > 0 ? number_format(($count / $total) * 100, 1) : '0.0';

$apiBase = rtrim(config('Tellglass')->apiBaseURL, '/');
?>
<div class="min-h-screen bg-white" id="stats-page" data-stats-url="<?= esc($apiBase . '/api/v1/stats', 'attr') ?>">
    <!-- Hero Section -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 bg-emerald-100 text-emerald-800 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    <?= tg_icon('pie-chart', 'w-4 h-4') ?>
                    <span><?= esc(t('stats_badge')) ?></span>
                </div>
                <h1 class="text-hero font-bold text-slate-900 mb-6">
                    <?= esc(t('stats_title')) ?>
                </h1>
                <p class="text-body-lg text-slate-600 leading-relaxed mb-6">
                    <?= esc(t('stats_description')) ?>
                </p>
                <?php if ($lastUpdated !== ''): ?>
                    <div class="flex items-center justify-center gap-2 text-sm text-slate-500">
                        <?= tg_icon('calendar', 'w-4 h-4') ?>
                        <span><?= esc(t('stats_last_updated')) ?> <?= esc($lastUpdated) ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- Overview Stats -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                <div class="bg-linear-to-br from-emerald-50 to-emerald-100 rounded-xl p-6 border border-emerald-200">
                    <div class="flex items-center gap-3 mb-2">
                        <?= tg_icon('database', 'w-6 h-6 text-emerald-600') ?>
                        <span class="text-sm font-semibold text-emerald-800 uppercase tracking-wide"><?= esc(t('stats_total_messages')) ?></span>
                    </div>
                    <div class="text-4xl font-bold text-emerald-900">
                        <?= number_format($total) ?>
                    </div>
                </div>

                <div class="bg-linear-to-br from-blue-50 to-blue-100 rounded-xl p-6 border border-blue-200">
                    <div class="flex items-center gap-3 mb-2">
                        <?= tg_icon('globe', 'w-6 h-6 text-blue-600') ?>
                        <span class="text-sm font-semibold text-blue-800 uppercase tracking-wide"><?= esc(t('stats_message_types')) ?></span>
                    </div>
                    <div class="text-4xl font-bold text-blue-900">
                        <?= count($byType) ?>
                    </div>
                </div>

                <div class="bg-linear-to-br from-amber-50 to-amber-100 rounded-xl p-6 border border-amber-200">
                    <div class="flex items-center gap-3 mb-2">
                        <?= tg_icon('pie-chart', 'w-6 h-6 text-amber-600') ?>
                        <span class="text-sm font-semibold text-amber-800 uppercase tracking-wide"><?= esc(t('stats_threat_categories')) ?></span>
                    </div>
                    <div class="text-4xl font-bold text-amber-900">
                        <?= count($byCategory) ?>
                    </div>
                </div>

                <div class="bg-linear-to-br from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200">
                    <div class="flex items-center gap-3 mb-2">
                        <?= tg_icon('trending-up', 'w-6 h-6 text-purple-600') ?>
                        <span class="text-sm font-semibold text-purple-800 uppercase tracking-wide"><?= esc(t('stats_languages')) ?></span>
                    </div>
                    <div class="text-4xl font-bold text-purple-900">
                        <?= $languageCount ?>
                    </div>
                </div>
            </div>

            <div class="flex justify-center">
                <button
                    type="button"
                    id="stats-refresh"
                    data-label-refresh="<?= esc(t('stats_refresh'), 'attr') ?>"
                    data-label-refreshing="<?= esc(t('stats_refreshing'), 'attr') ?>"
                    class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-500 hover:bg-emerald-600 disabled:bg-emerald-300 text-white font-semibold rounded-lg transition-colors"
                >
                    <span id="stats-refresh-icon"><?= tg_icon('refresh-cw', 'w-5 h-5') ?></span>
                    <span id="stats-refresh-label"><?= esc(t('stats_refresh')) ?></span>
                </button>
            </div>
        </div>
    </section>

    <!-- Message Types Breakdown -->
    <section class="section-spacing bg-slate-50">
        <div class="container-custom">
            <h2 class="text-h2 font-bold text-slate-900 mb-8">
                <?= esc(t('stats_by_type')) ?>
            </h2>

            <div class="grid md:grid-cols-3 gap-6">
                <?php $index = 0; foreach ($byType as $type => $count): ?>
                    <?php $percentage = $percentOf((int) $count); ?>
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-200">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-semibold text-slate-900 capitalize"><?= esc((string) $type) ?></h3>
                            <span class="px-3 py-1 rounded-full text-xs font-semibold text-white <?= $getCategoryColor($index) ?>">
                                <?= $percentage ?>%
                            </span>
                        </div>
                        <div class="text-3xl font-bold text-slate-900 mb-2">
                            <?= number_format((int) $count) ?>
                        </div>
                        <div class="w-full bg-slate-200 rounded-full h-2">
                            <div
                                class="h-2 rounded-full <?= $getCategoryColor($index) ?>"
                                style="width: <?= $percentage ?>%"
                            ></div>
                        </div>
                    </div>
                <?php $index++; endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Threat Categories Breakdown -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <h2 class="text-h2 font-bold text-slate-900 mb-8">
                <?= esc(t('stats_by_category')) ?>
            </h2>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php $index = 0; foreach ($byCategory as $category => $count): ?>
                    <?php $percentage = $percentOf((int) $count); ?>
                    <div class="bg-slate-50 rounded-xl p-6 border border-slate-200 hover:shadow-md transition-shadow">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-base font-semibold text-slate-900">
                                <?= esc($formatCategoryName((string) $category)) ?>
                            </h3>
                            <span class="text-xs font-medium text-slate-600">
                                <?= $percentage ?>%
                            </span>
                        </div>
                        <div class="text-2xl font-bold text-slate-900 mb-2">
                            <?= number_format((int) $count) ?>
                        </div>
                        <div class="w-full bg-slate-300 rounded-full h-1.5">
                            <div
                                class="h-1.5 rounded-full <?= $getCategoryColor($index) ?>"
                                style="width: <?= $percentage ?>%"
                            ></div>
                        </div>
                    </div>
                <?php $index++; endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Languages Breakdown -->
    <section class="section-spacing bg-slate-50">
        <div class="container-custom">
            <h2 class="text-h2 font-bold text-slate-900 mb-8">
                <?= esc(t('stats_by_language')) ?>
            </h2>

            <div class="grid md:grid-cols-4 gap-6">
                <?php foreach ($byLanguage as $language => $count): ?>
                    <?php
                    $percentage  = $percentOf((int) $count);
                    $displayName = $language === 'en' ? 'English'
                        : ($language === 'unknown' ? 'Unknown'
                        : ($language === 'other' ? 'Other' : strtoupper((string) $language)));
                    ?>
                    <div class="bg-white rounded-xl p-6 shadow-md border border-slate-200">
                        <div class="text-center">
                            <div class="text-sm font-semibold text-slate-600 mb-2 uppercase tracking-wide">
                                <?= esc($displayName) ?>
                            </div>
                            <div class="text-3xl font-bold text-slate-900 mb-1">
                                <?= number_format((int) $count) ?>
                            </div>
                            <div class="text-xs text-slate-500">
                                <?= $percentage ?>% of total
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Recent Activity -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <h2 class="text-h2 font-bold text-slate-900 mb-8">
                <?= esc(t('stats_recent_activity')) ?>
            </h2>

            <div class="bg-slate-50 rounded-xl p-8 border border-slate-200">
                <div class="space-y-4">
                    <?php foreach ($byDateRecent as $date => $count): ?>
                        <?php
                        $ts        = strtotime((string) $date);
                        $dateLabel = $ts !== false ? date('M j, Y', $ts) : (string) $date;
                        $barWidth  = $maxDateCount > 0 ? min(($count / $maxDateCount) * 100, 100) : 0;
                        ?>
                        <div class="flex items-center gap-4">
                            <div class="w-32 text-sm font-medium text-slate-700">
                                <?= esc($dateLabel) ?>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-3">
                                    <div class="flex-1 bg-slate-300 rounded-full h-6 overflow-hidden">
                                        <div
                                            class="bg-linear-to-r from-emerald-500 to-emerald-600 h-6 flex items-center justify-end pr-2"
                                            style="width: <?= number_format($barWidth, 2, '.', '') ?>%; min-width: 60px"
                                        >
                                            <span class="text-xs font-semibold text-white">
                                                <?= number_format((int) $count) ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white">
        <div class="container-custom">
            <div class="max-w-3xl mx-auto text-center bg-white rounded-xl p-8 shadow-lg border border-slate-200">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">
                    <?= esc(t('stats_cta_title')) ?>
                </h2>
                <p class="text-lg text-slate-600 mb-8">
                    <?= esc(t('stats_cta_text')) ?>
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a
                        href="<?= locale_url('submit/email') ?>"
                        class="px-8 py-4 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition-colors"
                    >
                        <?= esc(t('stats_submit_email')) ?>
                    </a>
                    <a
                        href="<?= locale_url('submit/sms') ?>"
                        class="px-8 py-4 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-lg transition-colors"
                    >
                        <?= esc(t('stats_submit_sms')) ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    var btn = document.getElementById('stats-refresh');
    if (!btn) return;
    btn.addEventListener('click', function () {
        btn.disabled = true;
        document.getElementById('stats-refresh-label').textContent = btn.dataset.labelRefreshing;
        var icon = document.querySelector('#stats-refresh-icon svg');
        if (icon) icon.classList.add('animate-spin');
        // Stats are rendered server-side; reloading fetches fresh data.
        window.location.reload();
    });
})();
</script>
<?= $this->endSection() ?>
