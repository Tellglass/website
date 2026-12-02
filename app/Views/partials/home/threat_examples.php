<?= $this->include('partials/icons') ?>
<?php
// Language strings store line breaks as a literal "\n" sequence; convert to real newlines.
$unescapeNewlines = static fn (string $s): string => str_replace(['\\n', '\n'], "\n", $s);

$examples = [];
foreach ([1 => 'email', 2 => 'sms', 3 => 'email'] as $n => $type) {
    $examples[] = [
        'type'     => $type,
        'title'    => t("home_threats_example{$n}_title"),
        'preview'  => $unescapeNewlines(t("home_threats_example{$n}_preview")),
        'category' => t("home_threats_example{$n}_category"),
        'redFlags' => [
            t("home_threats_example{$n}_flag1"),
            t("home_threats_example{$n}_flag2"),
            t("home_threats_example{$n}_flag3"),
            t("home_threats_example{$n}_flag4"),
        ],
    ];
}
?>
<section class="section-spacing bg-white border-t border-slate-200">
    <div class="container-custom">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-red-50 text-red-700 px-4 py-2 rounded-full mb-4 font-semibold text-sm">
                <?= tg_icon('alert-triangle', 'w-4 h-4') ?>
                <?= esc(t('home_threats_badge')) ?>
            </div>
            <h2 class="text-h2 font-bold text-slate-900 mb-4">
                <?= esc(t('home_threats_title')) ?>
            </h2>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto">
                <?= esc(t('home_threats_subtitle')) ?>
            </p>
        </div>

        <div class="max-w-6xl mx-auto space-y-8">
            <?php foreach ($examples as $example): ?>
                <div
                    class="bg-slate-50 rounded-xl border-2 border-slate-200 overflow-hidden hover:border-red-200 transition-all duration-300"
                >
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">
                        <!-- Left side - Message preview -->
                        <div class="p-8 bg-white border-b lg:border-b-0 lg:border-r border-slate-200">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="p-2 rounded-lg <?= $example['type'] === 'email' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' ?>">
                                    <?= $example['type'] === 'email'
                                        ? tg_icon('mail', 'w-5 h-5')
                                        : tg_icon('smartphone', 'w-5 h-5') ?>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-slate-900">
                                        <?= esc($example['title']) ?>
                                    </h3>
                                    <div class="text-sm text-slate-500 font-medium">
                                        <?= esc($example['category']) ?>
                                    </div>
                                </div>
                            </div>

                            <div class="bg-slate-900 rounded-lg p-4 font-mono text-sm text-slate-300 whitespace-pre-wrap overflow-x-auto"><?= esc($example['preview']) ?></div>
                        </div>

                        <!-- Right side - Red flags -->
                        <div class="p-8">
                            <div class="flex items-center gap-2 mb-4">
                                <?= tg_icon('alert-triangle', 'w-5 h-5 text-red-600') ?>
                                <h4 class="font-bold text-slate-900 text-lg">
                                    <?= esc(t('home_threats_red_flags_title')) ?>
                                </h4>
                            </div>
                            <ul class="space-y-3">
                                <?php foreach ($example['redFlags'] as $flagIndex => $flag): ?>
                                    <li class="flex items-start gap-3">
                                        <div class="w-6 h-6 rounded-full bg-red-100 text-red-700 flex items-center justify-center shrink-0 font-bold text-sm mt-0.5">
                                            <?= $flagIndex + 1 ?>
                                        </div>
                                        <span class="text-slate-700 leading-relaxed">
                                            <?= esc($flag) ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Educational callout -->
        <div class="mt-16 max-w-4xl mx-auto">
            <div class="bg-linear-to-br from-blue-50 to-purple-50 rounded-xl p-8 border border-blue-200">
                <h3 class="text-2xl font-bold text-slate-900 mb-4 text-center">
                    <?= esc(t('home_threats_cta_title')) ?>
                </h3>
                <p class="text-slate-700 mb-6 text-center leading-relaxed">
                    <?= esc(t('home_threats_cta_text')) ?>
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a
                        href="<?= locale_url('submit/email') ?>"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition-all duration-200"
                    >
                        <?= esc(t('home_threats_cta_submit')) ?>
                        <?= tg_icon('external-link', 'w-4 h-4') ?>
                    </a>
                    <a
                        href="<?= locale_url('learn') ?>"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-white hover:bg-slate-50 text-slate-700 font-semibold rounded-lg border-2 border-slate-300 hover:border-slate-400 transition-all duration-200"
                    >
                        <?= esc(t('home_threats_cta_learn')) ?>
                        <?= tg_icon('external-link', 'w-4 h-4') ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
