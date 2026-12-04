<?php if (empty($title)) { $this->setVar('title', t('dataset_title')); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
$accessCards = [
/*
    [
        'icon'    => 'github',
        'title'   => 'GitHub Dump',
        'text'    => 'Full PostgreSQL database dump with all anonymized submissions, updated weekly.',
        'items'   => ['Complete dataset export', 'SQL format for easy import', 'No authentication required', 'Weekly updates'],
        'button'  => 'Download from GitHub',
        'href'    => '#',
        'external' => true,
        'best'    => 'Best for: Researchers, bulk analysis, offline use',
        'primary' => true,
    ],
*/
    [
        'icon'    => 'code',
        'title'   => 'REST API',
        'text'    => 'Programmatic access to query and filter the dataset in real-time.',
        'items'   => ['Real-time data access', 'Advanced filtering & search', 'OpenAPI documentation', 'Rate limits: 1000 req/hour'],
        'button'  => 'View API Docs',
        'href'    => locale_url('research'),
        'external' => false,
        'best'    => 'Best for: Applications, integrations, dynamic queries',
        'primary' => false,
    ],
/*
    [
        'icon'    => 'users',
        'title'   => 'Partner Access',
        'text'    => 'Enhanced access for academic institutions, security companies, and verified researchers.',
        'items'   => ['Bulk submission API', 'Higher rate limits', 'Early access to new models', 'Dedicated support'],
        'button'  => 'Become a Partner',
        'href'    => locale_url('partners'),
        'external' => false,
        'best'    => 'Best for: Organizations, bulk contributors, researchers',
        'primary' => false,
    ],
*/
];

$submissionFields = [
    ['submission_id', 'UUID', 'Primary key, unique identifier'],
    ['message_type', 'VARCHAR(20)', 'email, sms, whatsapp, telegram, signal, other'],
    ['threat_level', 'VARCHAR(20)', 'low, medium, high, critical, unknown'],
    ['attack_type', 'VARCHAR(50)', 'phishing, spear-phishing, smishing, BEC, romance_scam, etc.'],
    ['subject_text', 'TEXT', 'Email subject or SMS preview (PII redacted)'],
    ['body_text', 'TEXT', 'Message content (PII redacted)'],
    ['raw_headers', 'JSONB', 'Email headers with PII removed'],
    ['detected_language', 'VARCHAR(10)', "ISO 639-1 language code (e.g., 'en', 'es', 'fr')"],
    ['detected_country', 'VARCHAR(2)', "ISO 3166-1 country code (e.g., 'US', 'GB')"],
    ['sender_domain', 'VARCHAR(255)', 'Sender domain (preserved for pattern analysis)'],
    ['sender_domain_hash', 'BYTEA', 'SHA-256 hash of full sender email'],
    ['claimed_sender_name', 'VARCHAR(255)', 'Display name from sender (may be spoofed)'],
    ['message_timestamp', 'TIMESTAMPTZ', 'When message was originally sent'],
    ['submission_timestamp', 'TIMESTAMPTZ', 'When submitted to Tellglass'],
    ['verified', 'BOOLEAN', 'Manually verified as malicious'],
    ['confidence_score', 'DECIMAL(3,2)', 'ML model confidence (0.00-1.00)'],
];

$tables = [
    [
        'title' => 'URLs Table',
        'intro' => 'Extracted and analyzed URLs with threat intelligence:',
        'rows'  => [
            ['url_id', 'UUID primary key'],
            ['full_url', 'Complete URL (defanged)'],
            ['domain', 'Domain name'],
            ['threat_status', 'safe, suspicious, malicious'],
            ['is_shortened', 'URL shortener detection'],
            ['blocklist_sources', 'Which blocklists flagged it'],
        ],
    ],
    [
        'title' => 'Attachments Table',
        'intro' => 'Metadata about file attachments (no file content stored):',
        'rows'  => [
            ['attachment_id', 'UUID primary key'],
            ['filename', 'Original filename'],
            ['file_hash', 'SHA-256 hash'],
            ['mime_type', 'File type'],
            ['is_executable', 'Executable file detection'],
            ['malware_scan_result', 'clean, suspicious, malicious'],
        ],
    ],
    [
        'title' => 'Email Details Table',
        'intro' => 'Extended metadata for email messages:',
        'rows'  => [
            ['spf_result', 'SPF validation (pass/fail)'],
            ['dkim_result', 'DKIM signature validation'],
            ['dmarc_result', 'DMARC validation'],
            ['uses_url_shorteners', 'Contains bit.ly, tinyurl, etc.'],
            ['uses_homoglyphs', 'Lookalike characters (paypa1.com)'],
        ],
    ],
    [
        'title' => 'SMS Details Table',
        'intro' => 'Extended metadata for SMS/text messages:',
        'rows'  => [
            ['message_length', 'Character count'],
            ['sender_type', 'shortcode, longcode, alphanumeric'],
            ['contains_url', 'Message includes URL'],
            ['urgency_keywords', 'Contains urgent/immediate language'],
        ],
    ],
];
?>
<div class="min-h-screen bg-white">
    <!-- Hero Section -->
    <section class="section-spacing bg-linear-to-b from-slate-50 to-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-hero font-bold text-slate-900 mb-6">
                    <?= esc(t('dataset_title')) ?>
                </h1>
                <p class="text-body-lg text-slate-600 leading-relaxed">
                    <?= esc(t('dataset_subtitle')) ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Access Types -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <div class="text-center mb-12">
                <h2 class="text-h2 font-bold text-slate-900 mb-4">
                    <?= esc(t('dataset_access_title')) ?>
                </h2>
                <p class="text-lg text-slate-600 max-w-3xl mx-auto">
                    Choose the access method that best fits your needs. All data is released under Creative Commons CC0 (Public Domain).
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <?php foreach ($accessCards as $card): ?>
                    <div class="<?= $card['primary'] ? 'bg-white rounded-xl shadow-md border-2 border-amber-500 p-8' : 'bg-slate-50 rounded-xl border border-slate-200 p-8' ?>">
                        <div class="flex items-center mb-4">
                            <?= tg_icon($card['icon'], 'w-8 h-8 text-amber-600 mr-3') ?>
                            <h3 class="text-xl font-bold text-slate-900">
                                <?= esc($card['title']) ?>
                            </h3>
                        </div>
                        <p class="text-slate-600 mb-6">
                            <?= esc($card['text']) ?>
                        </p>
                        <ul class="space-y-3 mb-6">
                            <?php foreach ($card['items'] as $item): ?>
                                <li class="flex items-start">
                                    <?= tg_icon('check-circle', 'w-5 h-5 text-emerald-600 mr-2 mt-0.5 shrink-0') ?>
                                    <span class="text-sm text-slate-700"><?= esc($item) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <a
                            href="<?= esc($card['href'], 'attr') ?>"
                            <?= $card['external'] ? 'target="_blank" rel="noopener noreferrer"' : '' ?>
                            class="block w-full <?= $card['primary'] ? 'bg-amber-500 hover:bg-amber-600' : 'bg-slate-800 hover:bg-slate-900' ?> text-white font-semibold py-3 px-4 rounded-lg text-center transition-colors"
                        >
                            <?= esc($card['button']) ?>
                        </a>
                        <p class="text-xs text-slate-500 mt-4 text-center">
                            <?= esc($card['best']) ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Data Format & Schema -->
    <section class="section-spacing bg-slate-50">
        <div class="container-custom">
            <h2 class="text-h2 font-bold text-slate-900 mb-8 text-center">
                Data Format &amp; Schema
            </h2>

            <div class="max-w-6xl mx-auto">
                <div class="bg-white rounded-xl p-8 shadow-md border border-slate-200 mb-8">
                    <h3 class="text-xl font-semibold text-slate-900 mb-4">
                        Core Tables: Submissions
                    </h3>
                    <p class="text-slate-600 mb-6">
                        The main <code class="bg-slate-100 px-2 py-1 rounded text-sm">submissions</code> table stores all phishing, smishing, and scam messages with anonymized content and metadata:
                    </p>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider"><?= esc(t('dataset_schema_field')) ?></th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider"><?= esc(t('dataset_schema_type')) ?></th>
                                    <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider"><?= esc(t('dataset_schema_desc')) ?></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                <?php foreach ($submissionFields as $i => $row): ?>
                                    <tr<?= $i % 2 === 1 ? ' class="bg-slate-50"' : '' ?>>
                                        <td class="px-4 py-3 text-sm font-mono text-slate-900"><?= esc($row[0]) ?></td>
                                        <td class="px-4 py-3 text-sm text-slate-600"><?= esc($row[1]) ?></td>
                                        <td class="px-4 py-3 text-sm text-slate-600"><?= esc($row[2]) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <?php foreach ($tables as $table): ?>
                        <div class="bg-white rounded-xl p-6 shadow-md border border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-900 mb-3">
                                <?= esc($table['title']) ?>
                            </h3>
                            <p class="text-sm text-slate-600 mb-4">
                                <?= esc($table['intro']) ?>
                            </p>
                            <ul class="space-y-2 text-sm">
                                <?php foreach ($table['rows'] as $row): ?>
                                    <li class="flex items-start">
                                        <span class="font-mono text-xs bg-slate-100 px-2 py-1 rounded mr-2"><?= esc($row[0]) ?></span>
                                        <span class="text-slate-600"><?= esc($row[1]) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="bg-white rounded-xl p-6 shadow-md border-l-4 border-emerald-500">
                    <div class="flex items-start">
                        <?= tg_icon('info', 'w-6 h-6 text-emerald-600 mr-3 shrink-0 mt-0.5') ?>
                        <div>
                            <h3 class="text-lg font-semibold text-slate-900 mb-2">
                                Privacy Guarantee
                            </h3>
                            <p class="text-slate-600">
                                All personal information (email addresses, phone numbers, names, addresses, etc.) is automatically detected and redacted using advanced PII detection algorithms before being added to the dataset. URLs are defanged to prevent accidental clicks.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Usage Examples -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <h2 class="text-h2 font-bold text-slate-900 mb-8 text-center">
                Usage Examples
            </h2>

            <div class="grid md:grid-cols-2 gap-8 max-w-6xl mx-auto">
                <!-- Python Example -->
                <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-amber-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M14.25.18l.9.2.73.26.59.3.45.32.34.34.25.34.16.33.1.3.04.26.02.2-.01.13V8.5l-.05.63-.13.55-.21.46-.26.38-.3.31-.33.25-.35.19-.35.14-.33.1-.3.07-.26.04-.21.02H8.77l-.69.05-.59.14-.5.22-.41.27-.33.32-.27.35-.2.36-.15.37-.1.35-.07.32-.04.27-.02.21v3.06H3.17l-.21-.03-.28-.07-.32-.12-.35-.18-.36-.26-.36-.36-.35-.46-.32-.59-.28-.73-.21-.88-.14-1.05-.05-1.23.06-1.22.16-1.04.24-.87.32-.71.36-.57.4-.44.42-.33.42-.24.4-.16.36-.1.32-.05.24-.01h.16l.06.01h8.16v-.83H6.18l-.01-2.75-.02-.37.05-.34.11-.31.17-.28.25-.26.31-.23.38-.2.44-.18.51-.15.58-.12.64-.1.71-.06.77-.04.84-.02 1.27.05zm-6.3 1.98l-.23.33-.08.41.08.41.23.34.33.22.41.09.41-.09.33-.22.23-.34.08-.41-.08-.41-.23-.33-.33-.22-.41-.09-.41.09zm13.09 3.95l.28.06.32.12.35.18.36.27.36.35.35.47.32.59.28.73.21.88.14 1.04.05 1.23-.06 1.23-.16 1.04-.24.86-.32.71-.36.57-.4.45-.42.33-.42.24-.4.16-.36.09-.32.05-.24.02-.16-.01h-8.22v.82h5.84l.01 2.76.02.36-.05.34-.11.31-.17.29-.25.25-.31.24-.38.2-.44.17-.51.15-.58.13-.64.09-.71.07-.77.04-.84.01-1.27-.04-1.07-.14-.9-.2-.73-.25-.59-.3-.45-.33-.34-.34-.25-.34-.16-.33-.1-.3-.04-.25-.02-.2.01-.13v-5.34l.05-.64.13-.54.21-.46.26-.38.3-.32.33-.24.35-.2.35-.14.33-.1.3-.06.26-.04.21-.02.13-.01h5.84l.69-.05.59-.14.5-.21.41-.28.33-.32.27-.35.2-.36.15-.36.1-.35.07-.32.04-.28.02-.21V6.07h2.09l.14.01zm-6.47 14.25l-.23.33-.08.41.08.41.23.33.33.23.41.08.41-.08.33-.23.23-.33.08-.41-.08-.41-.23-.33-.33-.23-.41-.08-.41.08z"/>
                        </svg>
                        Python with pandas
                    </h3>
                    <pre class="bg-slate-900 text-slate-100 rounded-lg p-4 overflow-x-auto text-sm"><code>import pandas as pd
import requests

# Using the API
response = requests.get(
    'https://api.tellglass.org/v1/submissions',
    params={
        'message_type': 'email',
        'language': 'en',
        'limit': 1000
    }
)
df = pd.DataFrame(response.json())

# Or load from GitHub dump
df = pd.read_sql(
    'SELECT * FROM submissions',
    'postgresql://localhost/tellglass'
)

# Analyze threat types
df['threat_type'].value_counts()</code></pre>
                </div>

                <!-- JavaScript Example -->
                <div class="bg-slate-50 rounded-xl p-6 border border-slate-200">
                    <h3 class="text-xl font-semibold text-slate-900 mb-4 flex items-center">
                        <svg class="w-6 h-6 mr-2 text-amber-600" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M0 0h24v24H0V0zm22.034 18.276c-.175-1.095-.888-2.015-3.003-2.873-.736-.345-1.554-.585-1.797-1.14-.091-.33-.105-.51-.046-.705.15-.646.915-.84 1.515-.66.39.12.75.42.976.9 1.034-.676 1.034-.676 1.755-1.125-.27-.42-.404-.601-.586-.78-.63-.705-1.469-1.065-2.834-1.034l-.705.089c-.676.165-1.32.525-1.71 1.005-1.14 1.291-.811 3.541.569 4.471 1.365 1.02 3.361 1.244 3.616 2.205.24 1.17-.87 1.545-1.966 1.41-.811-.18-1.26-.586-1.755-1.336l-1.83 1.051c.21.48.45.689.81 1.109 1.74 1.756 6.09 1.666 6.871-1.004.029-.09.24-.705.074-1.65l.046.067zm-8.983-7.245h-2.248c0 1.938-.009 3.864-.009 5.805 0 1.232.063 2.363-.138 2.711-.33.689-1.18.601-1.566.48-.396-.196-.597-.466-.83-.855-.063-.105-.11-.196-.127-.196l-1.825 1.125c.305.63.75 1.172 1.324 1.517.855.51 2.004.675 3.207.405.783-.226 1.458-.691 1.811-1.411.51-.93.402-2.07.397-3.346.012-2.054 0-4.109 0-6.179l.004-.056z"/>
                        </svg>
                        JavaScript / Node.js
                    </h3>
                    <pre class="bg-slate-900 text-slate-100 rounded-lg p-4 overflow-x-auto text-sm"><code>// Using fetch API
const response = await fetch(
  'https://api.tellglass.org/v1/submissions',
  {
    method: 'GET',
    headers: {
      'Content-Type': 'application/json'
    }
  }
);

const data = await response.json();

// Filter phishing emails
const phishingEmails = data.filter(
  item => item.threat_type === 'phishing' &amp;&amp;
          item.message_type === 'email'
);

console.log(
  `Found ${phishingEmails.length} phishing emails`
);</code></pre>
                </div>
            </div>
        </div>
    </section>

    <!-- License & Terms -->
    <section class="section-spacing bg-slate-50">
        <div class="container-custom">
            <h2 class="text-h2 font-bold text-slate-900 mb-8 text-center">
                License &amp; Terms of Use
            </h2>

            <div class="max-w-4xl mx-auto bg-white rounded-xl p-8 shadow-md border border-slate-200">
                <h3 class="text-xl font-semibold text-slate-900 mb-4">
                    Creative Commons CC0 (Public Domain)
                </h3>
                <p class="text-slate-600 mb-4">
                    The Tellglass dataset is released under <strong>Creative Commons Zero (CC0)</strong>, dedicating it to the public domain. This means:
                </p>
                <ul class="list-disc pl-6 space-y-2 text-slate-600 mb-6">
                    <li>You can copy, modify, and distribute the dataset without asking permission</li>
                    <li>You can use it for commercial or non-commercial purposes</li>
                    <li>No attribution is required (though appreciated!)</li>
                    <li>No warranty or liability is provided</li>
                </ul>

                <h3 class="text-xl font-semibold text-slate-900 mb-4">
                    Ethical Use Guidelines
                </h3>
                <p class="text-slate-600 mb-4">
                    While the data is public domain, we encourage ethical use:
                </p>
                <ul class="list-disc pl-6 space-y-2 text-slate-600 mb-6">
                    <li><strong>Do not</strong> attempt to re-identify anonymized individuals</li>
                    <li><strong>Do not</strong> use the data to create or improve malicious tools</li>
                    <li><strong>Do</strong> use it to improve security and protect people</li>
                    <li><strong>Do</strong> share your findings and improvements with the community</li>
                </ul>

                <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-4">
                    <p class="text-emerald-900 text-sm">
                        <strong>Suggested Citation:</strong> Tellglass Research Initiative. (2025). Tellglass Phishing and Scam Message Dataset. Retrieved from https://tellglass.org/dataset
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="section-spacing bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center bg-slate-50 rounded-xl p-8 border border-slate-200">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">
                    Ready to Get Started?
                </h2>
                <p class="text-lg text-slate-600 mb-8">
                    Download the dataset and start building better detection systems today.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a
                        href="#"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg"
                    >
                        <?= tg_icon('github', 'w-5 h-5') ?>
                        Download from GitHub
                    </a>
                    <a
                        href="<?= locale_url('research') ?>"
                        class="inline-flex items-center justify-center gap-2 px-8 py-4 bg-slate-800 hover:bg-slate-900 text-white font-semibold rounded-lg transition-all duration-200 shadow-lg"
                    >
                        <?= tg_icon('code', 'w-5 h-5') ?>
                        View API Documentation
                    </a>
                </div>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
