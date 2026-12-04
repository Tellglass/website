<?php if (empty($title)) { $this->setVar('title', 'Become a Partner'); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
/**
 * Optional view vars:
 *   $success (bool), $error (string), $old (array of previously posted values)
 */
$success = ! empty($success);
$error   = $error ?? null;
$old     = is_array($old ?? null) ? $old : [];
$val     = static fn (string $key): string => esc((string) ($old[$key] ?? ''), 'attr');

$inputClass = 'w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent';

$benefits = [
    ['icon' => 'zap', 'title' => 'Priority API Access', 'text' => 'Higher rate limits, bulk submission endpoints, and early access to new features.'],
    ['icon' => 'lightbulb', 'title' => 'Research Collaboration', 'text' => 'Co-author papers, access pre-publication models, and contribute to cutting-edge AI research.'],
    ['icon' => 'trending-up', 'title' => 'Brand Recognition', 'text' => 'Logo placement on our website, mentions in research papers, and public acknowledgment.'],
    ['icon' => 'clock', 'title' => 'Early Access', 'text' => 'Get trained models, threat intelligence feeds, and dataset updates before public release.'],
    ['icon' => 'target', 'title' => 'Dedicated Support', 'text' => 'Direct communication channel with our team for technical assistance and custom integrations.'],
    ['icon' => 'users', 'title' => 'Network Access', 'text' => 'Connect with other partners, researchers, and industry leaders in cybersecurity.'],
];

$orgTypes = [
    'academic'        => 'Academic Institution',
    'enterprise'      => 'Enterprise / Corporation',
    'government'      => 'Government Agency',
    'nonprofit'       => 'Non-Profit Organization',
    'security_vendor' => 'Security Vendor',
    'other'           => 'Other',
];

$contributionOptions = [
    'data'         => 'Data Contributions (phishing/scam samples)',
    'funding'      => 'Financial Support',
    'research'     => 'Research & Development',
    'technology'   => 'Technology & Infrastructure',
    'distribution' => 'Distribution & Promotion',
    'other'        => 'Other',
];
$selectedContrib = is_array($old['contributionTypes'] ?? null) ? $old['contributionTypes'] : [];
$selectedOrgType = (string) ($old['organizationType'] ?? '');
?>
<!-- Success state -->
<div id="partners-success" class="min-h-screen bg-white flex items-center justify-center py-12 px-4 <?= $success ? '' : 'hidden' ?>">
    <div class="max-w-md w-full bg-white rounded-xl shadow-lg border border-slate-200 p-8 text-center">
        <div class="mb-4">
            <?= tg_icon('check-circle', 'w-16 h-16 text-emerald-500 mx-auto') ?>
        </div>
        <h2 class="text-2xl font-bold text-slate-900 mb-2">
            Partnership Request Submitted!
        </h2>
        <p class="text-slate-600 mb-6">
            Thank you for your interest in partnering with Tellglass. Our team will review your application and get back to you within 3-5 business days.
        </p>
        <a
            href="<?= locale_url('') ?>"
            class="inline-block bg-amber-500 hover:bg-amber-600 text-white font-semibold py-3 px-6 rounded-lg transition-colors"
        >
            Return to Home
        </a>
    </div>
</div>

<div id="partners-page" class="min-h-screen bg-white <?= $success ? 'hidden' : '' ?>">
    <!-- Hero Section -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-hero font-bold text-slate-900 mb-6">
                    Become a Partner
                </h1>
                <p class="text-body-lg text-slate-600 leading-relaxed">
                    Join leading organizations worldwide in building the most comprehensive open-source dataset to fight phishing, smishing, and digital scams.
                </p>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="text-h2 font-bold text-slate-900 mb-4">
                    Partnership Benefits
                </h2>
                <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                    Partners receive enhanced access, recognition, and early insights from the world's largest scam dataset.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <?php foreach ($benefits as $benefit): ?>
                    <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                        <div class="w-12 h-12 bg-amber-100 rounded-lg flex items-center justify-center mb-4">
                            <?= tg_icon($benefit['icon'], 'w-6 h-6 text-amber-600') ?>
                        </div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">
                            <?= esc($benefit['title']) ?>
                        </h3>
                        <p class="text-slate-600">
                            <?= esc($benefit['text']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Current Partners -->
    <section class="section-spacing bg-slate-50">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="text-h2 font-bold text-slate-900 mb-4">
                    Our Partners
                </h2>
                <p class="text-lg text-slate-600">
                    Join these leading organizations in the fight against digital deception
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 items-center justify-items-center opacity-60 max-w-4xl mx-auto">
                <?php for ($i = 1; $i <= 4; $i++): ?>
                    <div class="w-32 h-20 bg-slate-200 rounded flex items-center justify-center text-slate-400 text-xs">
                        Partner Logo
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <!-- Partnership Form -->
    <section id="partner-application" class="section-spacing bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-xl shadow-lg border border-slate-200 p-8">
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-slate-900 mb-2">
                        Partnership Application
                    </h2>
                    <p class="text-slate-600">
                        Fill out the form below and our team will contact you within 3-5 business days to discuss the partnership.
                    </p>
                </div>

                <div
                    id="partners-error"
                    class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4 text-sm text-red-700 <?= $error ? '' : 'hidden' ?>"
                    role="alert"
                ><?= $error ? esc($error) : '' ?></div>

                <form id="partners-form" method="post" action="<?= locale_url('partners') ?>" data-mock-form data-success-target="#partners-success" data-hide-on-success="#partners-page" class="space-y-8">
                    <?= function_exists('csrf_field') ? csrf_field() : '' ?>

                    <!-- Organization Information -->
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">
                            Organization Information
                        </h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="organizationName" class="block text-sm font-medium text-slate-700 mb-2">
                                    Organization Name <span class="text-red-600">*</span>
                                </label>
                                <input type="text" id="organizationName" name="organizationName" required value="<?= $val('organizationName') ?>" class="<?= $inputClass ?>">
                            </div>

                            <div>
                                <label for="organizationType" class="block text-sm font-medium text-slate-700 mb-2">
                                    Organization Type <span class="text-red-600">*</span>
                                </label>
                                <select id="organizationType" name="organizationType" required class="<?= $inputClass ?>">
                                    <option value="">Select type...</option>
                                    <?php foreach ($orgTypes as $value => $label): ?>
                                        <option value="<?= esc($value, 'attr') ?>" <?= $selectedOrgType === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label for="website" class="block text-sm font-medium text-slate-700 mb-2">
                                    Website <span class="text-red-600">*</span>
                                </label>
                                <input type="url" id="website" name="website" required placeholder="https://example.com" value="<?= $val('website') ?>" class="<?= $inputClass ?>">
                            </div>

                            <div>
                                <label for="country" class="block text-sm font-medium text-slate-700 mb-2">
                                    Country <span class="text-red-600">*</span>
                                </label>
                                <input type="text" id="country" name="country" required value="<?= $val('country') ?>" class="<?= $inputClass ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Contact Person -->
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">
                            Primary Contact
                        </h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="contactName" class="block text-sm font-medium text-slate-700 mb-2">
                                    Full Name <span class="text-red-600">*</span>
                                </label>
                                <input type="text" id="contactName" name="contactName" required value="<?= $val('contactName') ?>" class="<?= $inputClass ?>">
                            </div>

                            <div>
                                <label for="contactTitle" class="block text-sm font-medium text-slate-700 mb-2">
                                    Job Title <span class="text-red-600">*</span>
                                </label>
                                <input type="text" id="contactTitle" name="contactTitle" required value="<?= $val('contactTitle') ?>" class="<?= $inputClass ?>">
                            </div>

                            <div>
                                <label for="contactEmail" class="block text-sm font-medium text-slate-700 mb-2">
                                    Email Address <span class="text-red-600">*</span>
                                </label>
                                <input type="email" id="contactEmail" name="contactEmail" required value="<?= $val('contactEmail') ?>" class="<?= $inputClass ?>">
                            </div>

                            <div>
                                <label for="contactPhone" class="block text-sm font-medium text-slate-700 mb-2">
                                    Phone Number
                                </label>
                                <input type="tel" id="contactPhone" name="contactPhone" value="<?= $val('contactPhone') ?>" class="<?= $inputClass ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Partnership Details -->
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">
                            Partnership Details
                        </h3>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-slate-700 mb-3">
                                How would you like to contribute? <span class="text-red-600">*</span>
                            </label>
                            <div class="grid md:grid-cols-2 gap-3">
                                <?php foreach ($contributionOptions as $value => $label): ?>
                                    <label class="flex items-start cursor-pointer">
                                        <input
                                            type="checkbox"
                                            name="contributionTypes[]"
                                            value="<?= esc($value, 'attr') ?>"
                                            <?= in_array($value, $selectedContrib, true) ? 'checked' : '' ?>
                                            class="mt-1 h-4 w-4 text-amber-600 focus:ring-amber-500 border-slate-300 rounded"
                                        >
                                        <span class="ml-2 text-sm text-slate-700">
                                            <?= esc($label) ?>
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mb-6">
                            <label for="contributionDescription" class="block text-sm font-medium text-slate-700 mb-2">
                                Describe Your Proposed Contribution <span class="text-red-600">*</span>
                            </label>
                            <textarea
                                id="contributionDescription"
                                name="contributionDescription"
                                required
                                rows="4"
                                placeholder="Please provide details about what you can contribute and how you envision the partnership..."
                                class="<?= $inputClass ?>"
                            ><?= esc((string) ($old['contributionDescription'] ?? '')) ?></textarea>
                        </div>

                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="expectedVolume" class="block text-sm font-medium text-slate-700 mb-2">
                                    Expected Data Volume (if applicable)
                                </label>
                                <input type="text" id="expectedVolume" name="expectedVolume" placeholder="e.g., 10,000 messages per month" value="<?= $val('expectedVolume') ?>" class="<?= $inputClass ?>">
                            </div>

                            <div>
                                <label for="existingDataset" class="block text-sm font-medium text-slate-700 mb-2">
                                    Existing Dataset Size (if any)
                                </label>
                                <input type="text" id="existingDataset" name="existingDataset" placeholder="e.g., 500,000 samples" value="<?= $val('existingDataset') ?>" class="<?= $inputClass ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Technical Details -->
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">
                            Technical Information
                        </h3>

                        <div class="mb-6">
                            <label for="technicalCapabilities" class="block text-sm font-medium text-slate-700 mb-2">
                                Technical Capabilities & Infrastructure
                            </label>
                            <textarea
                                id="technicalCapabilities"
                                name="technicalCapabilities"
                                rows="3"
                                placeholder="Describe your technical setup, APIs, data processing capabilities, etc..."
                                class="<?= $inputClass ?>"
                            ><?= esc((string) ($old['technicalCapabilities'] ?? '')) ?></textarea>
                        </div>

                        <div class="space-y-3">
                            <label class="flex items-start cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="apiIntegration"
                                    value="1"
                                    <?= ! empty($old['apiIntegration']) ? 'checked' : '' ?>
                                    class="mt-1 h-4 w-4 text-amber-600 focus:ring-amber-500 border-slate-300 rounded"
                                >
                                <span class="ml-2 text-sm text-slate-700">
                                    We need API integration for automated data submission
                                </span>
                            </label>

                            <label class="flex items-start cursor-pointer">
                                <input
                                    type="checkbox"
                                    name="bulkSubmission"
                                    value="1"
                                    <?= ! empty($old['bulkSubmission']) ? 'checked' : '' ?>
                                    class="mt-1 h-4 w-4 text-amber-600 focus:ring-amber-500 border-slate-300 rounded"
                                >
                                <span class="ml-2 text-sm text-slate-700">
                                    We require bulk submission capabilities
                                </span>
                            </label>
                        </div>
                    </div>

                    <!-- Timeline & Budget -->
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">
                            Timeline & Budget
                        </h3>
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label for="timeline" class="block text-sm font-medium text-slate-700 mb-2">
                                    Proposed Timeline
                                </label>
                                <input type="text" id="timeline" name="timeline" placeholder="e.g., Start in Q3 2025, 12-month commitment" value="<?= $val('timeline') ?>" class="<?= $inputClass ?>">
                            </div>

                            <div>
                                <label for="budget" class="block text-sm font-medium text-slate-700 mb-2">
                                    Budget Range (if applicable)
                                </label>
                                <input type="text" id="budget" name="budget" placeholder="e.g., $50,000 - $100,000" value="<?= $val('budget') ?>" class="<?= $inputClass ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    <div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-4 pb-2 border-b border-slate-200">
                            Additional Information
                        </h3>
                        <div>
                            <label for="additionalInfo" class="block text-sm font-medium text-slate-700 mb-2">
                                Any other information you'd like to share?
                            </label>
                            <textarea
                                id="additionalInfo"
                                name="additionalInfo"
                                rows="4"
                                placeholder="Additional details, special requirements, questions, etc..."
                                class="<?= $inputClass ?>"
                            ><?= esc((string) ($old['additionalInfo'] ?? '')) ?></textarea>
                        </div>
                    </div>

                    <!-- Terms Agreement -->
                    <div class="bg-slate-50 rounded-lg p-6 border border-slate-200">
                        <label class="flex items-start cursor-pointer">
                            <input
                                type="checkbox"
                                name="agreeToTerms"
                                value="1"
                                required
                                class="mt-1 h-4 w-4 text-amber-600 focus:ring-amber-500 border-slate-300 rounded"
                            >
                            <span class="ml-3 text-sm text-slate-700">
                                I agree to Tellglass's partnership terms and conditions, including data privacy policies,
                                open-source licensing (CC0), and ethical use guidelines. I confirm that I have the
                                authority to submit this partnership application on behalf of my organization. <span class="text-red-600">*</span>
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end gap-4">
                        <a
                            href="<?= locale_url('') ?>"
                            class="px-6 py-3 border border-slate-300 rounded-lg text-slate-700 hover:bg-slate-50 transition-colors"
                        >
                            Cancel
                        </a>
                        <button
                            type="submit"
                            id="partners-submit"
                            class="px-8 py-3 bg-amber-500 hover:bg-amber-600 disabled:bg-amber-300 text-white font-semibold rounded-lg transition-colors flex items-center"
                        >
                            <span id="partners-submit-sending" class="hidden items-center">
                                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Submitting...
                            </span>
                            <span id="partners-submit-idle">Submit Application</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Contact Info -->
    <section class="section-spacing bg-slate-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-2xl font-bold text-slate-900 mb-4">
                Questions About Partnership?
            </h2>
            <p class="text-slate-600 mb-6">
                Our partnerships team is here to help answer any questions you may have.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                <a
                    href="mailto:partners@tellglass.org"
                    class="flex items-center text-amber-600 hover:text-amber-700 font-medium"
                >
                    <?= tg_icon('mail', 'w-5 h-5 mr-2') ?>
                    partners@tellglass.org
                </a>
            </div>
        </div>
    </section>
</div>

<script>
(function () {
    var form = document.getElementById('partners-form');
    if (!form) return;

    var page = document.getElementById('partners-page');
    var success = document.getElementById('partners-success');
    var errorBox = document.getElementById('partners-error');
    var btn = document.getElementById('partners-submit');
    var sending = document.getElementById('partners-submit-sending');
    var idle = document.getElementById('partners-submit-idle');

    function setBusy(busy) {
        btn.disabled = busy;
        sending.classList.toggle('hidden', !busy);
        sending.classList.toggle('flex', busy);
        idle.classList.toggle('hidden', busy);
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
                if (!res.ok) throw new Error('HTTP ' + res.status);
                page.classList.add('hidden');
                success.classList.remove('hidden');
                window.scrollTo({ top: 0, behavior: 'smooth' });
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
