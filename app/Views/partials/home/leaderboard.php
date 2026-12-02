<?= $this->include('partials/icons') ?>
<?php
/**
 * Expects: $leaderboard (array) - list of ['nickname' => string, 'submission_count' => int].
 * A full API response (with a "leaderboard" key) is also accepted.
 * null => error state (API unavailable).
 */
$leaderboard = $leaderboard ?? null;
if (is_array($leaderboard) && isset($leaderboard['leaderboard']) && is_array($leaderboard['leaderboard'])) {
    $leaderboard = $leaderboard['leaderboard'];
}

$hasError = ! is_array($leaderboard);
$entries  = $hasError ? [] : array_values($leaderboard);
$topThree = array_slice($entries, 0, 3);
$rest     = array_slice($entries, 3, 7);

$formatNickname = static function (string $nickname): string {
    return mb_strlen($nickname) > 30 ? mb_substr($nickname, 0, 27) . '...' : $nickname;
};

$rankIcon = static function (int $index): string {
    if ($index === 0) {
        return tg_icon('trophy', 'w-6 h-6 text-amber-500');
    }
    if ($index === 1) {
        return tg_icon('medal', 'w-6 h-6 text-slate-400');
    }
    if ($index === 2) {
        return tg_icon('medal', 'w-6 h-6 text-orange-600');
    }

    return tg_icon('award', 'w-5 h-5 text-slate-400');
};

$apiBase = rtrim(config('Tellglass')->apiBaseURL, '/');
?>
<section
    id="leaderboard"
    class="section-spacing bg-white"
    data-leaderboard-url="<?= esc($apiBase . '/api/v1/leaderboard', 'attr') ?>"
    data-refresh-interval="60000"
>
    <div class="container-custom">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="flex justify-center mb-4">
                <div class="bg-emerald-100 p-4 rounded-full">
                    <?= tg_icon('trending-up', 'w-8 h-8 text-emerald-600') ?>
                </div>
            </div>
            <h2 class="text-h2 font-bold text-slate-900 mb-4">
                <?= esc(t('home_leaderboard_title')) ?>
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                <?= esc(t('home_leaderboard_subtitle')) ?>
            </p>
        </div>

        <?php if ($hasError): ?>
            <!-- Error State -->
            <div class="max-w-2xl mx-auto bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                <p class="text-red-600 font-medium"><?= esc(t('home_leaderboard_error')) ?></p>
            </div>
        <?php endif; ?>

        <?php if (! $hasError && $topThree !== []): ?>
            <!-- Top 3 Podium -->
            <div class="mb-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto">
                    <?php if (isset($topThree[1])): ?>
                        <!-- 2nd Place -->
                        <div class="md:order-1 md:mt-8">
                            <div class="bg-linear-to-br from-slate-50 to-slate-100 rounded-xl p-6 shadow-lg border-2 border-slate-300 text-center">
                                <div class="flex justify-center mb-3">
                                    <?= $rankIcon(1) ?>
                                </div>
                                <div class="text-3xl font-bold text-slate-700 mb-1">#2</div>
                                <div class="text-sm font-medium text-slate-900 mb-2 truncate" title="<?= esc($topThree[1]['nickname'] ?? '', 'attr') ?>">
                                    <?= esc($formatNickname((string) ($topThree[1]['nickname'] ?? ''))) ?>
                                </div>
                                <div class="text-2xl font-bold text-slate-600">
                                    <?= number_format((int) ($topThree[1]['submission_count'] ?? 0)) ?>
                                </div>
                                <div class="text-xs text-slate-500 mt-1"><?= esc(t('home_leaderboard_submissions')) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($topThree[0])): ?>
                        <!-- 1st Place -->
                        <div class="md:order-2">
                            <div class="bg-linear-to-br from-amber-50 to-amber-100 rounded-xl p-8 shadow-xl border-2 border-amber-400 text-center relative">
                                <div class="absolute -top-4 left-1/2 -translate-x-1/2 bg-amber-500 text-white px-4 py-1 rounded-full text-xs font-bold">
                                    <?= esc(t('home_leaderboard_top_contributor')) ?>
                                </div>
                                <div class="flex justify-center mb-3 mt-2">
                                    <?= $rankIcon(0) ?>
                                </div>
                                <div class="text-4xl font-bold text-amber-700 mb-1">#1</div>
                                <div class="text-base font-bold text-slate-900 mb-3 truncate" title="<?= esc($topThree[0]['nickname'] ?? '', 'attr') ?>">
                                    <?= esc($formatNickname((string) ($topThree[0]['nickname'] ?? ''))) ?>
                                </div>
                                <div class="text-3xl font-bold text-amber-600">
                                    <?= number_format((int) ($topThree[0]['submission_count'] ?? 0)) ?>
                                </div>
                                <div class="text-sm text-slate-600 mt-1"><?= esc(t('home_leaderboard_submissions')) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($topThree[2])): ?>
                        <!-- 3rd Place -->
                        <div class="md:order-3 md:mt-8">
                            <div class="bg-linear-to-br from-orange-50 to-orange-100 rounded-xl p-6 shadow-lg border-2 border-orange-400 text-center">
                                <div class="flex justify-center mb-3">
                                    <?= $rankIcon(2) ?>
                                </div>
                                <div class="text-3xl font-bold text-orange-700 mb-1">#3</div>
                                <div class="text-sm font-medium text-slate-900 mb-2 truncate" title="<?= esc($topThree[2]['nickname'] ?? '', 'attr') ?>">
                                    <?= esc($formatNickname((string) ($topThree[2]['nickname'] ?? ''))) ?>
                                </div>
                                <div class="text-2xl font-bold text-orange-600">
                                    <?= number_format((int) ($topThree[2]['submission_count'] ?? 0)) ?>
                                </div>
                                <div class="text-xs text-slate-500 mt-1"><?= esc(t('home_leaderboard_submissions')) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <?php if (! $hasError && $rest !== []): ?>
            <!-- Rest of Top 10 -->
            <div class="max-w-3xl mx-auto">
                <h3 class="text-xl font-bold text-slate-900 mb-6 text-center">
                    <?= esc(t('home_leaderboard_top_4_10')) ?>
                </h3>
                <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
                    <div class="divide-y divide-slate-100">
                        <?php foreach ($rest as $index => $entry): ?>
                            <?php $actualRank = $index + 4; ?>
                            <div class="flex items-center justify-between p-4 hover:bg-slate-50 transition-colors">
                                <div class="flex items-center gap-4 flex-1 min-w-0">
                                    <div class="shrink-0 w-10 h-10 rounded-full border-2 bg-slate-50 text-slate-600 border-slate-200 flex items-center justify-center font-bold text-sm">
                                        #<?= $actualRank ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="font-medium text-slate-900 truncate" title="<?= esc($entry['nickname'] ?? '', 'attr') ?>">
                                            <?= esc($entry['nickname'] ?? '') ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="shrink-0 text-right">
                                    <div class="text-xl font-bold text-slate-700">
                                        <?= number_format((int) ($entry['submission_count'] ?? 0)) ?>
                                    </div>
                                    <div class="text-xs text-slate-500"><?= esc(t('home_leaderboard_submissions')) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (! $hasError && $entries === []): ?>
            <!-- Empty State -->
            <div class="max-w-2xl mx-auto bg-slate-50 border border-slate-200 rounded-xl p-12 text-center">
                <?= tg_icon('trophy', 'w-16 h-16 text-slate-300 mx-auto mb-4') ?>
                <h3 class="text-xl font-bold text-slate-700 mb-2">
                    <?= esc(t('home_leaderboard_no_contributors')) ?>
                </h3>
                <p class="text-slate-600">
                    <?= esc(t('home_leaderboard_be_first')) ?>
                </p>
            </div>
        <?php endif; ?>

        <?php if (! $hasError && $entries !== []): ?>
            <!-- Call to Action -->
            <div class="mt-12 text-center">
                <div class="bg-emerald-50 border-2 border-emerald-200 rounded-xl p-6 max-w-2xl mx-auto">
                    <p class="text-slate-700 mb-4">
                        <strong><?= esc(t('home_leaderboard_cta_text')) ?></strong> <?= esc(t('home_leaderboard_cta_description')) ?>
                    </p>
                    <a
                        href="<?= locale_url('submit/email') ?>"
                        class="inline-block bg-emerald-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition-colors shadow-md hover:shadow-lg"
                    >
                        <?= esc(t('home_leaderboard_cta_button')) ?>
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
