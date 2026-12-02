<?php if (empty($title)) { $this->setVar('title', t('research_title')); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$apiBase = 'https://api.tellglass.org';

$cards = [
    [
        'bg'     => 'bg-blue-100 dark:bg-blue-900',
        'color'  => 'text-blue-600 dark:text-blue-400',
        'path'   => 'M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4',
        'title'  => t('research_dataset_title'),
        'text'   => t('research_dataset_description'),
    ],
    [
        'bg'     => 'bg-green-100 dark:bg-green-900',
        'color'  => 'text-green-600 dark:text-green-400',
        'path'   => 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
        'title'  => t('research_auth_title'),
        'text'   => t('research_auth_description'),
    ],
    [
        'bg'     => 'bg-orange-100 dark:bg-orange-900',
        'color'  => 'text-orange-600 dark:text-orange-400',
        'path'   => 'M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        'title'  => t('research_examples_title'),
        'text'   => t('research_examples_description'),
    ],
];
?>
<div class="min-h-screen bg-linear-to-br from-purple-50 via-white to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
    <div class="container mx-auto px-4 py-16 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="text-center mb-16">
            <h1 class="text-5xl font-bold text-gray-900 dark:text-white mb-6">
                <?= esc(t('research_title')) ?>
            </h1>
            <p class="text-xl text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                <?= esc(t('research_subtitle')) ?>
            </p>
        </div>

        <!-- Cards Grid -->
        <div class="grid md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <!-- API Documentation Card -->
            <a
                href="<?= locale_url('research/api-docs') ?>"
                class="group block bg-white dark:bg-gray-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border border-gray-100 dark:border-gray-700 hover:border-purple-500 dark:hover:border-purple-400"
            >
                <div class="p-8">
                    <div class="w-16 h-16 bg-purple-100 dark:bg-purple-900 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg
                            class="w-8 h-8 text-purple-600 dark:text-purple-400"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"
                            />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                        <?= esc(t('research_api_docs_title')) ?>
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        <?= esc(t('research_api_docs_description')) ?>
                    </p>
                    <div class="flex items-center text-purple-600 dark:text-purple-400 font-semibold group-hover:translate-x-2 transition-transform duration-300">
                        <?= esc(t('research_api_docs_link')) ?>
                        <svg
                            class="w-5 h-5 ml-2"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M17 8l4 4m0 0l-4 4m4-4H3"
                            />
                        </svg>
                    </div>
                </div>
            </a>

            <?php foreach ($cards as $card): ?>
                <div class="block bg-white dark:bg-gray-800 rounded-2xl shadow-lg overflow-hidden border border-gray-100 dark:border-gray-700">
                    <div class="p-8">
                        <div class="w-16 h-16 <?= $card['bg'] ?> rounded-xl flex items-center justify-center mb-6">
                            <svg
                                class="w-8 h-8 <?= $card['color'] ?>"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                                aria-hidden="true"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="<?= esc($card['path'], 'attr') ?>"
                                />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                            <?= esc($card['title']) ?>
                        </h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-4">
                            <?= esc($card['text']) ?>
                        </p>
                        <span class="inline-flex items-center px-4 py-2 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-lg font-medium">
                            <?= esc(t('research_coming_soon')) ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Quick Start Section -->
        <div class="mt-16 max-w-4xl mx-auto bg-linear-to-r from-purple-600 to-blue-600 rounded-2xl shadow-xl p-8 text-white">
            <h2 class="text-3xl font-bold mb-4"><?= esc(t('research_quickstart_title')) ?></h2>
            <p class="text-purple-100 mb-6">
                <?= esc(t('research_quickstart_intro')) ?>
            </p>
            <div class="bg-black bg-opacity-20 rounded-lg p-6 font-mono text-sm overflow-x-auto">
                <div class="text-purple-200"><?= esc(t('research_quickstart_register')) ?></div>
                <div class="text-white mt-2">
                    curl -X POST <?= esc($apiBase) ?>/api/v1/auth/register \
                </div>
                <div class="text-white ml-4">-H "Content-Type: application/json" \</div>
                <div class="text-white ml-4">
                    -d '{"email":"researcher@university.edu","password":"SecurePass123!"}'
                </div>
                <div class="text-purple-200 mt-4"><?= esc(t('research_quickstart_submit')) ?></div>
                <div class="text-white mt-2">
                    curl -X POST <?= esc($apiBase) ?>/api/v1/submissions \
                </div>
                <div class="text-white ml-4">-H "Content-Type: application/json" \</div>
                <div class="text-white ml-4">
                    -d '{"type":"email","content":"Suspicious message..."}'
                </div>
            </div>
            <div class="mt-6">
                <a
                    href="<?= locale_url('research/api-docs') ?>"
                    class="inline-flex items-center px-6 py-3 bg-white text-purple-600 font-semibold rounded-lg hover:bg-purple-50 transition-colors duration-300"
                >
                    <?= esc(t('research_quickstart_explore')) ?>
                    <svg
                        class="w-5 h-5 ml-2"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3"
                        />
                    </svg>
                </a>
            </div>
        </div>

        <!-- Support Section -->
        <div class="mt-16 text-center">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                <?= esc(t('research_support_title')) ?>
            </h2>
            <p class="text-gray-600 dark:text-gray-400 mb-6">
                <?= esc(t('research_support_text')) ?>
            </p>
            <a
                href="mailto:research@tellglass.org"
                class="inline-flex items-center px-6 py-3 bg-purple-600 text-white font-semibold rounded-lg hover:bg-purple-700 transition-colors duration-300"
            >
                <?= esc(t('research_support_button')) ?>
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
