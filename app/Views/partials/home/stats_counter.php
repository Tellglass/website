<?= $this->include('partials/icons') ?>
<?php
/**
 * Expects: $stats (array|null) - the API "statistics" object:
 *   total_submissions, submissions_by_type, submissions_by_category,
 *   languages_detected, ...
 * A full API response (with a "statistics" key) is also accepted.
 * When null, the placeholder state is rendered and the inline script tries to
 * fetch the data client-side (same behaviour as the original React component).
 */
$stats = $stats ?? null;
if (is_array($stats) && isset($stats['statistics']) && is_array($stats['statistics'])) {
    $stats = $stats['statistics'];
}

$loading = ! is_array($stats);

$languageCount   = 0;
$categoryCount   = 0;
$typeCount       = 0;
$totalSubmissions = 0;

if (! $loading) {
    $languages       = is_array($stats['languages_detected'] ?? null) ? $stats['languages_detected'] : [];
    $languageCount   = count(array_filter(array_keys($languages), static fn ($l) => $l !== 'unknown'));
    $categoryCount   = count($stats['submissions_by_category'] ?? []);
    $typeCount       = count($stats['submissions_by_type'] ?? []);
    $totalSubmissions = (int) ($stats['total_submissions'] ?? 0);
}

$progressRaw     = ($totalSubmissions / 1000000) * 100;
$progressLabel   = number_format($progressRaw, 2) . '%';
$progressWidth   = min($progressRaw, 100);

$cards = [
    [
        'key'    => 'total',
        'icon'   => 'database',
        'value'  => $loading ? '...' : number_format($totalSubmissions),
        'label'  => t('home_stats_messages_collected'),
        'suffix' => null,
        'color'  => 'text-emerald-600',
    ],
    [
        'key'    => 'languages',
        'icon'   => 'languages',
        'value'  => $loading ? '...' : (string) $languageCount,
        'label'  => t('home_stats_languages_detected'),
        'suffix' => '+',
        'color'  => 'text-blue-600',
    ],
    [
        'key'    => 'types',
        'icon'   => 'globe',
        'value'  => $loading ? '...' : (string) $typeCount,
        'label'  => t('home_stats_message_types'),
        'suffix' => null,
        'color'  => 'text-purple-600',
    ],
    [
        'key'    => 'categories',
        'icon'   => 'target',
        'value'  => $loading ? '...' : (string) $categoryCount,
        'label'  => t('home_stats_threat_categories'),
        'suffix' => '+',
        'color'  => 'text-amber-600',
    ],
];

$apiBase = rtrim(config('Tellglass')->apiBaseURL, '/');
?>
<section
    id="home-stats"
    class="section-spacing bg-slate-50 border-y border-slate-200"
    data-stats-url="<?= esc($apiBase . '/api/v1/stats', 'attr') ?>"
    data-stats-loaded="<?= $loading ? '0' : '1' ?>"
    data-loading-text="<?= esc(t('home_stats_loading'), 'attr') ?>"
    data-progress-text="<?= esc(t('home_stats_progress_text'), 'attr') ?>"
>
    <div class="container-custom">
        <div class="text-center mb-16">
            <h2 class="text-h2 font-bold text-slate-900 mb-4">
                <?= esc(t('home_stats_title')) ?>
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                <?= esc(t('home_stats_subtitle')) ?>
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach ($cards as $card): ?>
                <div
                    class="bg-white rounded-xl p-8 shadow-md hover:shadow-xl transition-all duration-300 border border-slate-200 hover:border-slate-300"
                >
                    <div class="<?= esc($card['color'], 'attr') ?> mb-4 flex justify-center">
                        <?= tg_icon($card['icon'], 'w-8 h-8') ?>
                    </div>
                    <div class="text-4xl font-bold text-slate-900 mb-2 text-center">
                        <span data-stat="<?= esc($card['key'], 'attr') ?>"><?= esc($card['value']) ?></span><?php if ($card['suffix']): ?><span class="text-2xl"><?= esc($card['suffix']) ?></span><?php endif; ?>
                    </div>
                    <div class="text-sm font-medium text-slate-600 text-center uppercase tracking-wide">
                        <?= esc($card['label']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Progress toward goal -->
        <div class="mt-16 max-w-4xl mx-auto">
            <div class="bg-white rounded-xl p-8 shadow-md border border-slate-200">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-sm font-semibold text-slate-700 uppercase tracking-wide">
                        <?= esc(t('home_stats_progress_title')) ?>
                    </span>
                    <span class="text-2xl font-bold text-slate-900" data-stat="progress-label">
                        <?= $loading ? '...' : esc($progressLabel) ?>
                    </span>
                </div>
                <div class="w-full bg-slate-200 rounded-full h-4 overflow-hidden">
                    <div
                        data-stat="progress-bar"
                        class="bg-linear-to-r from-emerald-500 to-emerald-600 h-4 rounded-full transition-all duration-1000 ease-out relative overflow-hidden"
                        style="width: <?= $loading ? '0' : number_format($progressWidth, 4, '.', '') ?>%"
                    >
                        <div class="absolute inset-0 bg-linear-to-r from-transparent via-white/30 to-transparent animate-shimmer"></div>
                    </div>
                </div>
                <p class="text-sm text-slate-500 mt-3 text-center" data-stat="progress-text">
                    <?= $loading ? esc(t('home_stats_loading')) : esc(number_format($totalSubmissions) . ' ' . t('home_stats_progress_text')) ?>
                </p>
            </div>
        </div>
    </div>

    <style>
        @keyframes shimmer {
            0% {
                transform: translateX(-100%);
            }
            100% {
                transform: translateX(100%);
            }
        }
        .animate-shimmer {
            animation: shimmer 2s infinite;
        }
    </style>

    <script>
    (function () {
        var root = document.getElementById('home-stats');
        if (!root || root.dataset.statsLoaded === '1') return;

        function set(key, value) {
            var el = root.querySelector('[data-stat="' + key + '"]');
            if (el) el.textContent = value;
        }

        fetch(root.dataset.statsUrl)
            .then(function (res) { return res.json(); })
            .then(function (data) {
                var s = data && data.statistics ? data.statistics : null;
                if (!s) return;
                var total = s.total_submissions || 0;
                var langs = Object.keys(s.languages_detected || {}).filter(function (l) { return l !== 'unknown'; }).length;
                var pct = (total / 1000000) * 100;
                set('total', total.toLocaleString());
                set('languages', String(langs));
                set('types', String(Object.keys(s.submissions_by_type || {}).length));
                set('categories', String(Object.keys(s.submissions_by_category || {}).length));
                set('progress-label', pct.toFixed(2) + '%');
                set('progress-text', total.toLocaleString() + ' ' + root.dataset.progressText);
                var bar = root.querySelector('[data-stat="progress-bar"]');
                if (bar) bar.style.width = Math.min(pct, 100) + '%';
            })
            .catch(function (err) { console.error('Failed to fetch stats:', err); });
    })();
    </script>
</section>
