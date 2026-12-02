<?php if (empty($title)) { $this->setVar('title', t('submit_email_title')); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
/**
 * Optional view vars:
 *   $success (bool)   - show the success panel
 *   $error   (string) - error message from the API / validation
 *   $old     (array)  - previously submitted values (content, submitter_email, submitter_nickname,
 *                       from, to, subject, date, urls, attachments)
 */
$success = ! empty($success);
$error   = $error ?? null;
$old     = is_array($old ?? null) ? $old : [];
$val     = static fn (string $key): string => esc((string) ($old[$key] ?? ''), 'attr');

$submitEmail = config('Tellglass')->submitEmail ?: 'submit@tellglass.org';
$inputClass  = 'w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent';

// License notice: wrap "ODC-BY-NC license" in a link
$licenseLink = '<a href="' . esc(locale_url('license'), 'attr') . '" class="text-amber-600 hover:text-amber-700 underline">ODC-BY-NC license</a>';
$licenseNotice = str_replace('ODC-BY-NC license', $licenseLink, esc(t('submit_email_license_notice')));
?>
<?php if ($success): ?>
    <div id="submit-success" class="min-h-screen bg-white flex items-center justify-center py-12 px-4">
        <div class="max-w-md w-full bg-white rounded-xl shadow-lg border border-slate-200 p-8 text-center">
            <div class="mb-4">
                <?= tg_icon('check-circle', 'w-16 h-16 text-emerald-500 mx-auto') ?>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mb-2">
                <?= esc(t('submit_email_success_title')) ?>
            </h2>
            <p class="text-slate-600 mb-6">
                <?= esc(t('submit_email_success_text')) ?>
            </p>
            <div class="space-y-3">
                <a
                    href="<?= locale_url('submit/email') ?>"
                    class="block bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors"
                >
                    <?= esc(t('submit_email_success_another')) ?>
                </a>
                <a
                    href="<?= locale_url('') ?>"
                    class="block text-slate-600 hover:text-slate-900 font-medium py-2 transition-colors"
                >
                    <?= esc(t('submit_email_success_home')) ?>
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
<div class="min-h-screen bg-white">
    <!-- Hero Section -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 bg-amber-100 text-amber-800 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                    <?= tg_icon('mail', 'w-4 h-4') ?>
                    <span><?= esc(t('submit_email_badge')) ?></span>
                </div>
                <h1 class="text-hero font-bold text-slate-900 mb-6">
                    <?= esc(t('submit_email_title')) ?>
                </h1>
                <p class="text-body-lg text-slate-600 leading-relaxed">
                    <?= esc(t('submit_email_description')) ?>
                </p>
            </div>
        </div>
    </section>

    <div class="container-custom section-spacing">
        <div class="grid lg:grid-cols-3 gap-12 max-w-7xl mx-auto">
            <!-- Information Sidebar -->
            <div class="lg:col-span-1">
                <h2 class="text-2xl font-bold text-slate-900 mb-6">
                    <?= esc(t('submit_email_sidebar_title')) ?>
                </h2>

                <div class="space-y-6">
                    <!-- Email Types -->
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 mb-3 flex items-center gap-2">
                            <?= tg_icon('mail', 'w-5 h-5 text-amber-600') ?>
                            <?= esc(t('submit_email_types_title')) ?>
                        </h3>
                        <ul class="space-y-2 text-sm text-slate-600">
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                                <li class="flex items-start gap-2">
                                    <span class="text-amber-500 mt-0.5">✓</span>
                                    <span><?= esc(t("submit_email_type{$i}")) ?></span>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </div>

                    <!-- Privacy Notice -->
                    <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <?= tg_icon('shield', 'w-5 h-5 text-emerald-600 shrink-0 mt-0.5') ?>
                            <div>
                                <h3 class="font-semibold text-emerald-900 text-sm mb-1">
                                    <?= esc(t('submit_email_privacy_title')) ?>
                                </h3>
                                <p class="text-emerald-700 text-sm">
                                    <?= esc(t('submit_email_privacy_text')) ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Guidelines -->
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                        <div class="flex items-start gap-3">
                            <?= tg_icon('info', 'w-5 h-5 text-slate-600 shrink-0 mt-0.5') ?>
                            <div>
                                <h3 class="font-semibold text-slate-900 text-sm mb-2">
                                    <?= esc(t('submit_email_guidelines_title')) ?>
                                </h3>
                                <ul class="text-slate-600 text-sm space-y-1">
                                    <?php for ($i = 1; $i <= 4; $i++): ?>
                                        <li>• <?= esc(t("submit_email_guideline{$i}")) ?></li>
                                    <?php endfor; ?>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Alternative Method -->
                    <div class="border-t border-slate-200 pt-6">
                        <h3 class="text-lg font-semibold text-slate-900 mb-3">
                            <?= esc(t('submit_email_alternative_title')) ?>
                        </h3>
                        <p class="text-sm text-slate-600 mb-3">
                            <?= esc(t('submit_email_alternative_text')) ?>
                        </p>
                        <a
                            href="mailto:<?= esc($submitEmail, 'attr') ?>"
                            class="text-amber-600 hover:text-amber-700 font-medium text-sm flex items-center gap-2"
                        >
                            <?= tg_icon('mail', 'w-4 h-4') ?>
                            <?= esc($submitEmail) ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Submission Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">
                        <?= esc(t('submit_email_form_title')) ?>
                    </h2>

                    <?php if ($error): ?>
                        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 flex items-start gap-3">
                            <?= tg_icon('alert-triangle', 'w-5 h-5 text-red-600 shrink-0 mt-0.5') ?>
                            <div>
                                <h3 class="font-semibold text-red-900 text-sm mb-1"><?= esc(t('submit_email_error_title')) ?></h3>
                                <p class="text-red-700 text-sm"><?= esc($error) ?></p>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form id="submit-form" method="post" action="<?= locale_url('submit/email') ?>" data-submit-form class="space-y-6">
                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>

                        <!-- Email Content - REQUIRED -->
                        <div>
                            <label for="content" class="block text-sm font-medium text-slate-700 mb-2">
                                <?= esc(t('submit_email_content_label')) ?> <span class="text-red-600">*</span>
                            </label>
                            <textarea
                                id="content"
                                name="content"
                                required
                                rows="10"
                                minlength="10"
                                class="<?= $inputClass ?> font-mono text-sm"
                                placeholder="<?= esc(t('submit_email_content_placeholder'), 'attr') ?>"
                            ><?= esc((string) ($old['content'] ?? '')) ?></textarea>
                            <p class="mt-2 text-sm text-slate-500">
                                <?= esc(t('submit_email_content_help')) ?>
                            </p>
                        </div>

                        <!-- Submitter Information -->
                        <div class="border-t border-slate-200 pt-6">
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">
                                <?= esc(t('submit_email_your_info_title')) ?>
                            </h3>

                            <div class="space-y-4">
                                <!-- Submitter Email -->
                                <div>
                                    <label for="submitter_email" class="block text-sm font-medium text-slate-700 mb-2">
                                        <?= esc(t('submit_email_your_email_label')) ?>
                                    </label>
                                    <input
                                        type="email"
                                        id="submitter_email"
                                        name="submitter_email"
                                        value="<?= $val('submitter_email') ?>"
                                        class="<?= $inputClass ?>"
                                        placeholder="<?= esc(t('submit_email_your_email_placeholder'), 'attr') ?>"
                                    >
                                    <p class="mt-1 text-xs text-slate-500">
                                        <?= esc(t('submit_email_your_email_help')) ?>
                                    </p>
                                </div>

                                <!-- Submitter Nickname -->
                                <div>
                                    <label for="submitter_nickname" class="block text-sm font-medium text-slate-700 mb-2">
                                        <?= esc(t('submit_email_display_name_label')) ?>
                                    </label>
                                    <input
                                        type="text"
                                        id="submitter_nickname"
                                        name="submitter_nickname"
                                        value="<?= $val('submitter_nickname') ?>"
                                        class="<?= $inputClass ?>"
                                        placeholder="<?= esc(t('submit_email_display_name_placeholder'), 'attr') ?>"
                                    >
                                    <p class="mt-1 text-xs text-slate-500">
                                        <?= esc(t('submit_email_display_name_help')) ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Optional Fields -->
                        <div class="border-t border-slate-200 pt-6">
                            <h3 class="text-lg font-semibold text-slate-900 mb-4">
                                <?= esc(t('submit_email_optional_title')) ?>
                            </h3>

                            <div class="space-y-4">
                                <!-- From -->
                                <div>
                                    <label for="from" class="block text-sm font-medium text-slate-700 mb-2">
                                        <?= esc(t('submit_email_from_label')) ?>
                                    </label>
                                    <input
                                        type="text"
                                        id="from"
                                        name="from"
                                        value="<?= $val('from') ?>"
                                        class="<?= $inputClass ?>"
                                        placeholder="<?= esc(t('submit_email_from_placeholder'), 'attr') ?>"
                                    >
                                </div>

                                <!-- Subject -->
                                <div>
                                    <label for="subject" class="block text-sm font-medium text-slate-700 mb-2">
                                        <?= esc(t('submit_email_subject_label')) ?>
                                    </label>
                                    <input
                                        type="text"
                                        id="subject"
                                        name="subject"
                                        value="<?= $val('subject') ?>"
                                        class="<?= $inputClass ?>"
                                        placeholder="<?= esc(t('submit_email_subject_placeholder'), 'attr') ?>"
                                    >
                                </div>

                                <!-- To -->
                                <div>
                                    <label for="to" class="block text-sm font-medium text-slate-700 mb-2">
                                        <?= esc(t('submit_email_to_label')) ?>
                                    </label>
                                    <input
                                        type="text"
                                        id="to"
                                        name="to"
                                        value="<?= $val('to') ?>"
                                        class="<?= $inputClass ?>"
                                        placeholder="<?= esc(t('submit_email_to_placeholder'), 'attr') ?>"
                                    >
                                </div>

                                <!-- Date -->
                                <div>
                                    <label for="date" class="block text-sm font-medium text-slate-700 mb-2">
                                        <?= esc(t('submit_email_date_label')) ?>
                                    </label>
                                    <input
                                        type="datetime-local"
                                        id="date"
                                        name="date"
                                        value="<?= $val('date') ?>"
                                        class="<?= $inputClass ?>"
                                    >
                                </div>

                                <!-- Suspicious URLs -->
                                <div>
                                    <label for="urls" class="block text-sm font-medium text-slate-700 mb-2">
                                        <?= esc(t('submit_email_urls_label')) ?>
                                    </label>
                                    <textarea
                                        id="urls"
                                        name="urls"
                                        rows="3"
                                        class="<?= $inputClass ?>"
                                        placeholder="<?= esc(t('submit_email_urls_placeholder'), 'attr') ?>"
                                    ><?= esc((string) ($old['urls'] ?? '')) ?></textarea>
                                    <p class="mt-1 text-xs text-slate-500">
                                        <?= esc(t('submit_email_urls_help')) ?>
                                    </p>
                                </div>

                                <!-- Attachments -->
                                <div>
                                    <label for="attachments" class="block text-sm font-medium text-slate-700 mb-2">
                                        <?= esc(t('submit_email_attachments_label')) ?>
                                    </label>
                                    <input
                                        type="text"
                                        id="attachments"
                                        name="attachments"
                                        value="<?= $val('attachments') ?>"
                                        class="<?= $inputClass ?>"
                                        placeholder="<?= esc(t('submit_email_attachments_placeholder'), 'attr') ?>"
                                    >
                                    <p class="mt-1 text-xs text-slate-500">
                                        <?= esc(t('submit_email_attachments_help')) ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Privacy Notice -->
                        <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                            <p class="text-sm text-slate-700">
                                <?= $licenseNotice /* escaped above, link markup added intentionally */ ?>
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end gap-4">
                            <a
                                href="<?= locale_url('') ?>"
                                class="px-6 py-3 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors"
                            >
                                <?= esc(t('submit_email_cancel')) ?>
                            </a>
                            <button
                                type="submit"
                                id="submit-button"
                                class="px-8 py-3 bg-amber-500 hover:bg-amber-600 disabled:bg-amber-300 text-white font-semibold rounded-lg transition-colors flex items-center gap-2"
                            >
                                <span id="submit-sending" class="hidden items-center gap-2">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <?= esc(t('submit_email_submitting')) ?>
                                </span>
                                <span id="submit-idle" class="flex items-center gap-2">
                                    <?= tg_icon('send', 'w-5 h-5') ?>
                                    <?= esc(t('submit_email_submit')) ?>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Additional Info -->
                <div class="mt-8 bg-slate-50 border border-slate-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-slate-900 mb-3">
                        <?= esc(t('submit_email_next_title')) ?>
                    </h3>
                    <div class="space-y-3 text-sm text-slate-600">
                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <div class="flex gap-3">
                                <div class="shrink-0 w-6 h-6 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center font-semibold text-xs"><?= $i ?></div>
                                <p><?= esc(t("submit_email_next_step{$i}")) ?></p>
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var form = document.getElementById('submit-form');
    if (!form) return;
    var content = document.getElementById('content');
    var btn = document.getElementById('submit-button');
    var sending = document.getElementById('submit-sending');
    var idle = document.getElementById('submit-idle');

    function sync() {
        btn.disabled = content.value.length < 10;
    }
    content.addEventListener('input', sync);
    sync();

    form.addEventListener('submit', function () {
        btn.disabled = true;
        sending.classList.remove('hidden');
        sending.classList.add('flex');
        idle.classList.add('hidden');
        idle.classList.remove('flex');
    });
})();
</script>
<?php endif; ?>
<?= $this->endSection() ?>
