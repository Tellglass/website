<?php if (empty($title)) { $this->setVar('title', t('contact_title')); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
/**
 * Optional view vars:
 *   $success (bool)  - server-side success state (non-JS fallback)
 *   $error   (string)- server-side error message
 *   $old     (array) - previously submitted values
 */
$success = ! empty($success);
$error   = $error ?? null;
$old     = is_array($old ?? null) ? $old : [];
$val     = static fn (string $key, string $default = ''): string => esc((string) ($old[$key] ?? $default), 'attr');

$emails = [
    ['email' => 'hello@tellglass.org',    'label' => t('contact_email_general')],
    ['email' => 'research@tellglass.org', 'label' => t('contact_email_research')],
    // ['email' => 'partners@tellglass.org', 'label' => t('contact_email_partners')],
    ['email' => 'press@tellglass.org',    'label' => t('contact_email_press')],
];
$submitEmail = config('Tellglass')->submitEmail ?: 'submit@tellglass.org';

$inquiryTypes = [
    'general'      => t('contact_form_inquiry_type_general'),
    'research'     => t('contact_form_inquiry_type_research'),
    'media'        => t('contact_form_inquiry_type_media'),
    // 'partnership'  => t('contact_form_inquiry_type_partnership'),
    'technical'    => t('contact_form_inquiry_type_technical'),
    'data_request' => t('contact_form_inquiry_type_data'),
    'bug_report'   => t('contact_form_inquiry_type_bug'),
    'other'        => t('contact_form_inquiry_type_other'),
];
$selectedInquiry = (string) ($old['inquiryType'] ?? '');
$selectedUrgency = (string) ($old['urgency'] ?? 'normal');
?>
<!-- Success state -->
<div id="contact-success" class="min-h-screen bg-white flex items-center justify-center py-12 px-4 <?= $success ? '' : 'hidden' ?>">
    <div class="max-w-md w-full bg-white rounded-xl shadow-lg border border-slate-200 p-8 text-center">
        <div class="mb-4">
            <?= tg_icon('check-circle', 'w-16 h-16 text-emerald-500 mx-auto') ?>
        </div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">
            <?= esc(t('contact_success_title')) ?>
        </h2>
        <p class="text-slate-600 mb-6">
            <?= esc(t('contact_success_message')) ?>
        </p>
        <a
            href="<?= locale_url('') ?>"
            class="inline-block bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors"
        >
            <?= esc(t('contact_success_button')) ?>
        </a>
    </div>
</div>

<div id="contact-page" class="min-h-screen bg-white <?= $success ? 'hidden' : '' ?>">
    <!-- Hero Section -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-hero font-bold text-slate-900 mb-6">
                    <?= esc(t('contact_title')) ?>
                </h1>
                <p class="text-body-lg text-slate-600 leading-relaxed">
                    <?= esc(t('contact_subtitle')) ?>
                </p>
            </div>
        </div>
    </section>

    <div class="container-custom section-spacing">
        <div class="grid lg:grid-cols-3 gap-12 max-w-7xl mx-auto">
            <!-- Contact Information -->
            <div class="lg:col-span-1">
                <h2 class="text-2xl font-bold text-slate-900 mb-6">
                    <?= esc(t('contact_info_title')) ?>
                </h2>

                <div class="space-y-6">
                    <!-- Email Contacts -->
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 mb-3">
                            <?= esc(t('contact_email_title')) ?>
                        </h3>
                        <div class="space-y-3">
                            <?php foreach ($emails as $contact): ?>
                                <a
                                    href="mailto:<?= esc($contact['email'], 'attr') ?>"
                                    class="flex items-start text-slate-600 hover:text-amber-600 transition-colors"
                                >
                                    <?= tg_icon('mail', 'w-5 h-5 mr-3 mt-0.5 shrink-0 text-amber-600') ?>
                                    <div>
                                        <div class="font-medium text-slate-900"><?= esc($contact['label']) ?></div>
                                        <div class="text-sm"><?= esc($contact['email']) ?></div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Submit Suspicious Messages -->
                    <div class="bg-slate-50 border border-slate-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <?= tg_icon('send', 'w-5 h-5 text-amber-600 mr-2 mt-0.5 shrink-0') ?>
                            <div>
                                <div class="font-medium text-slate-900 text-sm mb-1">
                                    <?= esc(t('contact_submit_title')) ?>
                                </div>
                                <p class="text-slate-600 text-sm mb-2">
                                    <?= esc(t('contact_submit_text')) ?>
                                </p>
                                <div class="space-y-1">
                                    <a href="<?= locale_url('submit/email') ?>" class="text-amber-600 hover:text-amber-700 text-sm block flex items-center">
                                        <?= tg_icon('arrow-right', 'w-4 h-4 mr-1') ?>
                                        <?= esc(t('contact_submit_web')) ?>
                                    </a>
                                    <a href="mailto:<?= esc($submitEmail, 'attr') ?>" class="text-amber-600 hover:text-amber-700 text-sm block flex items-center">
                                        <?= tg_icon('arrow-right', 'w-4 h-4 mr-1') ?>
                                        <?= esc($submitEmail) ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900 mb-3">
                            <?= esc(t('contact_social_title')) ?>
                        </h3>
                        <div class="flex gap-4">
                            <a
                                href="#"
                                aria-label="GitHub"
                                class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-amber-100 hover:text-amber-600 transition-colors"
                            >
                                <?= tg_icon('github', 'w-5 h-5') ?>
                            </a>
                            <a
                                href="#"
                                aria-label="X"
                                class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-amber-100 hover:text-amber-600 transition-colors"
                            >
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </a>
                            <a
                                href="#"
                                aria-label="LinkedIn"
                                class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-amber-100 hover:text-amber-600 transition-colors"
                            >
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Response Time -->
                    <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                        <h3 class="text-sm font-semibold text-slate-900 mb-2">
                            <?= esc(t('contact_response_title')) ?>
                        </h3>
                        <p class="text-sm text-slate-600">
                            <?= esc(t('contact_response_text')) ?>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-8">
                    <h2 class="text-2xl font-bold text-slate-900 mb-6">
                        <?= esc(t('contact_form_title')) ?>
                    </h2>

                    <div
                        id="contact-error"
                        class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 text-sm text-red-700 <?= $error ? '' : 'hidden' ?>"
                        role="alert"
                    ><?= $error ? esc($error) : '' ?></div>

                    <form id="contact-form" method="post" action="<?= locale_url('contact') ?>" class="space-y-6">
                        <?= function_exists('csrf_field') ? csrf_field() : '' ?>

                        <!-- Name and Email -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                                    <?= esc(t('contact_form_name')) ?> <span class="text-red-600">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    required
                                    value="<?= $val('name') ?>"
                                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                    placeholder="<?= esc(t('contact_form_name_placeholder'), 'attr') ?>"
                                >
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-slate-700 mb-2">
                                    <?= esc(t('contact_form_email')) ?> <span class="text-red-600">*</span>
                                </label>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    required
                                    value="<?= $val('email') ?>"
                                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                    placeholder="<?= esc(t('contact_form_email_placeholder'), 'attr') ?>"
                                >
                            </div>
                        </div>

                        <!-- Organization -->
                        <div>
                            <label for="organization" class="block text-sm font-medium text-slate-700 mb-2">
                                <?= esc(t('contact_form_organization')) ?>
                            </label>
                            <input
                                type="text"
                                id="organization"
                                name="organization"
                                value="<?= $val('organization') ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                placeholder="<?= esc(t('contact_form_organization_placeholder'), 'attr') ?>"
                            >
                        </div>

                        <!-- Inquiry Type and Urgency -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="inquiryType" class="block text-sm font-medium text-slate-700 mb-2">
                                    <?= esc(t('contact_form_inquiry_type')) ?> <span class="text-red-600">*</span>
                                </label>
                                <select
                                    id="inquiryType"
                                    name="inquiryType"
                                    required
                                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                >
                                    <option value=""><?= esc(t('contact_form_inquiry_type_select')) ?></option>
                                    <?php foreach ($inquiryTypes as $value => $label): ?>
                                        <option value="<?= esc($value, 'attr') ?>" <?= $selectedInquiry === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label for="urgency" class="block text-sm font-medium text-slate-700 mb-2">
                                    <?= esc(t('contact_form_priority')) ?>
                                </label>
                                <select
                                    id="urgency"
                                    name="urgency"
                                    class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                >
                                    <option value="low" <?= $selectedUrgency === 'low' ? 'selected' : '' ?>><?= esc(t('contact_form_priority_low')) ?></option>
                                    <option value="normal" <?= $selectedUrgency === 'normal' ? 'selected' : '' ?>><?= esc(t('contact_form_priority_normal')) ?></option>
                                    <option value="high" <?= $selectedUrgency === 'high' ? 'selected' : '' ?>><?= esc(t('contact_form_priority_high')) ?></option>
                                </select>
                            </div>
                        </div>

                        <!-- Subject -->
                        <div>
                            <label for="subject" class="block text-sm font-medium text-slate-700 mb-2">
                                <?= esc(t('contact_form_subject')) ?> <span class="text-red-600">*</span>
                            </label>
                            <input
                                type="text"
                                id="subject"
                                name="subject"
                                required
                                value="<?= $val('subject') ?>"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                placeholder="<?= esc(t('contact_form_subject_placeholder'), 'attr') ?>"
                            >
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-slate-700 mb-2">
                                <?= esc(t('contact_form_message')) ?> <span class="text-red-600">*</span>
                            </label>
                            <textarea
                                id="message"
                                name="message"
                                required
                                minlength="10"
                                rows="6"
                                class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                placeholder="<?= esc(t('contact_form_message_placeholder'), 'attr') ?>"
                            ><?= esc((string) ($old['message'] ?? '')) ?></textarea>
                            <p class="mt-2 text-sm text-slate-500">
                                <?= esc(t('contact_form_message_hint')) ?>
                            </p>
                        </div>

                        <!-- Newsletter Subscription -->
                        <div class="bg-slate-50 rounded-lg p-4 border border-slate-200">
                            <label class="flex items-start cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="subscribeNewsletter"
                                    value="1"
                                    <?= ! empty($old['subscribeNewsletter']) ? 'checked' : '' ?>
                                    class="mt-1 h-4 w-4 text-amber-600 focus:ring-amber-500 border-slate-300 rounded"
                                >
                                <span class="ml-3 text-sm text-slate-700">
                                    <?= esc(t('contact_form_newsletter')) ?>
                                </span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end gap-4">
                            <a
                                href="<?= locale_url('') ?>"
                                class="px-6 py-3 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors"
                            >
                                <?= esc(t('contact_form_cancel')) ?>
                            </a>
                            <button
                                type="submit"
                                id="contact-submit"
                                class="px-8 py-3 bg-amber-500 hover:bg-amber-600 disabled:bg-amber-300 text-white font-semibold rounded-lg transition-colors flex items-center"
                            >
                                <span id="contact-submit-sending" class="hidden items-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <?= esc(t('contact_form_sending')) ?>
                                </span>
                                <span id="contact-submit-idle" class="flex items-center">
                                    <?= tg_icon('send', 'w-5 h-5 mr-2') ?>
                                    <?= esc(t('contact_form_send')) ?>
                                </span>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- FAQ Quick Links -->
                <div class="mt-8 bg-slate-50 border border-slate-200 rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-slate-900 mb-3">
                        <?= esc(t('contact_faq_title')) ?>
                    </h3>
                    <div class="grid md:grid-cols-2 gap-3">
                        <a href="<?= locale_url('about') ?>" class="text-amber-600 hover:text-amber-700 text-sm flex items-center">
                            <?= tg_icon('arrow-right', 'w-4 h-4 mr-2') ?>
                            <?= esc(t('contact_faq_about')) ?>
                        </a>
                        <a href="<?= locale_url('dataset') ?>" class="text-amber-600 hover:text-amber-700 text-sm flex items-center">
                            <?= tg_icon('arrow-right', 'w-4 h-4 mr-2') ?>
                            <?= esc(t('contact_faq_dataset')) ?>
                        </a>
                        <a href="<?= locale_url('research') ?>" class="text-amber-600 hover:text-amber-700 text-sm flex items-center">
                            <?= tg_icon('arrow-right', 'w-4 h-4 mr-2') ?>
                            <?= esc(t('contact_faq_api')) ?>
                        </a>
                        <!--
                        <a href="<?= locale_url('partners') ?>" class="text-amber-600 hover:text-amber-700 text-sm flex items-center">
                            <?= tg_icon('arrow-right', 'w-4 h-4 mr-2') ?>
                            <?= esc(t('contact_faq_partners')) ?>
                        </a>
                        -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var form = document.getElementById('contact-form');
    if (!form) return;

    var page = document.getElementById('contact-page');
    var success = document.getElementById('contact-success');
    var errorBox = document.getElementById('contact-error');
    var btn = document.getElementById('contact-submit');
    var sending = document.getElementById('contact-submit-sending');
    var idle = document.getElementById('contact-submit-idle');

    function setBusy(busy) {
        btn.disabled = busy;
        sending.classList.toggle('hidden', !busy);
        sending.classList.toggle('flex', busy);
        idle.classList.toggle('hidden', busy);
        idle.classList.toggle('flex', !busy);
    }

    form.addEventListener('submit', function (e) {
        if (!window.fetch || !window.FormData) return; // fall back to a normal POST
        e.preventDefault();
        errorBox.classList.add('hidden');
        setBusy(true);

        fetch(form.getAttribute('action') || window.location.href, {
            method: 'POST',
            body: new FormData(form),
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin'
        })
            .then(function (res) {
                return res.json().catch(function () { return null; }).then(function (body) {
                    if (!res.ok) {
                        var msg = (body && body.message) ? body.message : ('HTTP ' + res.status);
                        throw new Error(msg);
                    }
                    page.classList.add('hidden');
                    success.classList.remove('hidden');
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            })
            .catch(function (err) {
                errorBox.textContent = err.message || 'Error';
                errorBox.classList.remove('hidden');
            })
            .finally(function () { setBusy(false); });
    });
})();
</script>
<?= $this->endSection() ?>
