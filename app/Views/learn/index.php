<?php if (empty($title)) { $this->setVar('title', 'Learn to Protect Yourself from Digital Threats'); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
$courses = [
    [
        'slug'      => 'individuals',
        'emoji'     => '👤',
        'title'     => 'Individuals Course',
        'text'      => 'Protect yourself and your family from daily digital threats',
        'level'     => 'Beginner-friendly',
        'topics'    => [
            'Email and SMS phishing scams',
            'Social media and romance scams',
            'Banking, shopping, and delivery fraud',
            'Cryptocurrency and investment scams',
            "What to do if you're targeted",
        ],
        // Full class strings so Tailwind can detect them
        'card'      => 'group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-blue-500',
        'heading'   => 'text-3xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors',
        'iconColor' => 'text-blue-500',
        'check'     => 'text-blue-500 mt-0.5',
        'cta'       => 'bg-blue-600 group-hover:bg-blue-700 text-white py-3 px-6 rounded-lg font-semibold text-center transition-colors',
    ],
    [
        'slug'      => 'professionals',
        'emoji'     => '💼',
        'title'     => 'Professionals Course',
        'text'      => 'Defend your organization from sophisticated business attacks',
        'level'     => 'Intermediate level',
        'topics'    => [
            'Business Email Compromise (BEC)',
            'CEO fraud and whaling attacks',
            'Wire transfer and invoice fraud',
            'Supply chain and deepfake threats',
            'Building security-conscious organizations',
        ],
        'card'      => 'group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden border-2 border-transparent hover:border-purple-500',
        'heading'   => 'text-3xl font-bold text-gray-900 mb-3 group-hover:text-purple-600 transition-colors',
        'iconColor' => 'text-purple-500',
        'check'     => 'text-purple-500 mt-0.5',
        'cta'       => 'bg-purple-600 group-hover:bg-purple-700 text-white py-3 px-6 rounded-lg font-semibold text-center transition-colors',
    ],
];
?>
<div class="min-h-screen bg-linear-to-b from-blue-50 to-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Header -->
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-2 bg-blue-100 text-blue-800 px-4 py-2 rounded-full text-sm font-semibold mb-6">
                <?= tg_icon('graduation-cap', 'w-4 h-4') ?>
                <span>Free Educational Courses</span>
            </div>
            <h1 class="text-5xl font-bold text-gray-900 mb-6">
                Learn to Protect Yourself from Digital Threats
            </h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Choose the course that's right for you. Both courses are comprehensive,
                free, and designed to give you practical skills to recognize and defend
                against phishing, smishing, and scam attempts.
            </p>
        </div>

        <!-- Courses Grid -->
        <div class="grid md:grid-cols-2 gap-8 max-w-6xl mx-auto">
            <?php foreach ($courses as $course): ?>
                <a href="<?= locale_url('learn/' . $course['slug']) ?>" class="<?= $course['card'] ?>">
                    <div class="p-8">
                        <div class="text-6xl mb-6"><?= $course['emoji'] ?></div>
                        <h2 class="<?= $course['heading'] ?>">
                            <?= esc($course['title']) ?>
                        </h2>
                        <p class="text-lg text-gray-600 mb-6">
                            <?= esc($course['text']) ?>
                        </p>

                        <!-- Course Details -->
                        <div class="space-y-3 mb-6">
                            <div class="flex items-center gap-2 text-gray-700">
                                <?= tg_icon('clock', 'w-5 h-5 ' . $course['iconColor']) ?>
                                <span>~2 hours • 12 chapters</span>
                            </div>
                            <div class="flex items-center gap-2 text-gray-700">
                                <?= tg_icon('target', 'w-5 h-5 ' . $course['iconColor']) ?>
                                <span><?= esc($course['level']) ?></span>
                            </div>
                        </div>

                        <!-- Key Topics -->
                        <div class="border-t border-gray-200 pt-6">
                            <h3 class="font-semibold text-gray-900 mb-3">What you'll learn:</h3>
                            <ul class="space-y-2 text-gray-600">
                                <?php foreach ($course['topics'] as $topic): ?>
                                    <li class="flex items-start gap-2">
                                        <span class="<?= $course['check'] ?>">✓</span>
                                        <span><?= esc($topic) ?></span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- CTA -->
                        <div class="mt-8">
                            <div class="<?= $course['cta'] ?>">
                                Start Learning →
                            </div>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Why Take These Courses -->
        <div class="mt-20 bg-white rounded-2xl shadow-lg p-8 max-w-4xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">
                Why Take These Courses?
            </h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-red-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <?= tg_icon('shield', 'w-8 h-8 text-red-600') ?>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">$12.5B Lost in 2024</h3>
                    <p class="text-gray-600 text-sm">
                        Consumers lost $12.5 billion to fraud in 2024 alone
                    </p>
                </div>
                <div class="text-center">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <?= tg_icon('target', 'w-8 h-8 text-orange-600') ?>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">1 in 3 Fall Victim</h3>
                    <p class="text-gray-600 text-sm">
                        One in three people have fallen for phishing attempts
                    </p>
                </div>
                <div class="text-center">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <?= tg_icon('graduation-cap', 'w-8 h-8 text-green-600') ?>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">86% Improvement</h3>
                    <p class="text-gray-600 text-sm">
                        Training reduces phishing success rates by up to 86%
                    </p>
                </div>
            </div>
        </div>

        <!-- Key Differences -->
        <div class="mt-16 max-w-4xl mx-auto">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">
                Which Course Is Right for You?
            </h2>
            <div class="bg-gray-50 rounded-xl p-6">
                <div class="grid md:grid-cols-2 gap-6">
                    <div>
                        <h3 class="font-bold text-blue-600 mb-3">Choose Individuals if you:</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Want to protect your personal finances</li>
                            <li>• Use email, text, and social media daily</li>
                            <li>• Shop online or use banking apps</li>
                            <li>• Want to help family members stay safe</li>
                            <li>• Prefer jargon-free explanations</li>
                        </ul>
                    </div>
                    <div>
                        <h3 class="font-bold text-purple-600 mb-3">Choose Professionals if you:</h3>
                        <ul class="space-y-2 text-gray-700 text-sm">
                            <li>• Work in business, IT, or finance</li>
                            <li>• Handle company finances or wire transfers</li>
                            <li>• Manage employees or security policies</li>
                            <li>• Need to protect organizational assets</li>
                            <li>• Want advanced threat intelligence</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
