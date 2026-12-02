<?php
/**
 * Course hub.
 * Expects:
 *   $course   (array)  - metadata.json contents (title, subtitle, description, duration, difficulty, chapters[])
 *   $courseId (string) - 'individuals' | 'professionals'
 */
$course   = $course ?? [];
$courseId = $courseId ?? ($course['id'] ?? 'individuals');
if (empty($title) && ! empty($course['title'])) {
    $this->setVar('title', $course['title']);
}
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<?php
$isPro = $courseId === 'professionals';

// Full class strings per theme so Tailwind can detect them
$theme = $isPro
    ? [
        'page'      => 'min-h-screen bg-linear-to-b from-purple-50 to-white',
        'back'      => 'inline-flex items-center gap-2 text-purple-600 hover:text-purple-800 mb-8 font-medium',
        'icon'      => 'text-purple-500',
        'card'      => 'block bg-white rounded-xl shadow hover:shadow-lg transition-all duration-200 p-6 group border-2 border-transparent hover:border-purple-500',
        'numBox'    => 'shrink-0 w-12 h-12 bg-purple-100 group-hover:bg-purple-200 rounded-lg flex items-center justify-center',
        'num'       => 'text-purple-600 font-bold text-lg',
        'chTitle'   => 'text-xl font-bold text-gray-900 group-hover:text-purple-600 transition-colors mb-2',
        'start'     => 'inline-flex items-center gap-2 bg-purple-600 hover:bg-purple-700 text-white font-bold py-4 px-8 rounded-lg text-lg transition-colors',
        'level'     => 'Intermediate Level',
        'emoji'     => '💼',
    ]
    : [
        'page'      => 'min-h-screen bg-linear-to-b from-blue-50 to-white',
        'back'      => 'inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 mb-8 font-medium',
        'icon'      => 'text-blue-500',
        'card'      => 'block bg-white rounded-xl shadow hover:shadow-lg transition-all duration-200 p-6 group border-2 border-transparent hover:border-blue-500',
        'numBox'    => 'shrink-0 w-12 h-12 bg-blue-100 group-hover:bg-blue-200 rounded-lg flex items-center justify-center',
        'num'       => 'text-blue-600 font-bold text-lg',
        'chTitle'   => 'text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors mb-2',
        'start'     => 'inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 px-8 rounded-lg text-lg transition-colors',
        'level'     => 'Beginner-Friendly',
        'emoji'     => '👤',
    ];

$chapters = is_array($course['chapters'] ?? null) ? $course['chapters'] : [];
$first    = $chapters[0]['slug'] ?? null;
?>
<div class="<?= $theme['page'] ?>">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Back Link -->
        <a href="<?= locale_url('learn') ?>" class="<?= $theme['back'] ?>">
            <?= tg_icon('arrow-left', 'w-4 h-4') ?>
            Back to Courses
        </a>

        <!-- Course Header -->
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-12 mb-8">
            <div class="text-6xl mb-6"><?= esc($course['icon'] ?? $theme['emoji']) ?></div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4"><?= esc($course['title'] ?? '') ?></h1>
            <p class="text-2xl text-gray-600 mb-6"><?= esc($course['subtitle'] ?? '') ?></p>
            <p class="text-lg text-gray-700 mb-8"><?= esc($course['description'] ?? '') ?></p>

            <!-- Course Stats -->
            <div class="flex flex-wrap gap-6">
                <div class="flex items-center gap-2 text-gray-700">
                    <?= tg_icon('clock', 'w-5 h-5 ' . $theme['icon']) ?>
                    <span class="font-medium"><?= esc($course['duration'] ?? '') ?></span>
                </div>
                <div class="flex items-center gap-2 text-gray-700">
                    <?= tg_icon('book-open', 'w-5 h-5 ' . $theme['icon']) ?>
                    <span class="font-medium"><?= count($chapters) ?> Chapters</span>
                </div>
                <div class="flex items-center gap-2 text-gray-700">
                    <?= tg_icon('target', 'w-5 h-5 ' . $theme['icon']) ?>
                    <span class="font-medium"><?= esc($theme['level']) ?></span>
                </div>
            </div>
        </div>

        <!-- Chapters List -->
        <div class="space-y-4">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Course Chapters</h2>
            <?php foreach ($chapters as $chapter): ?>
                <a
                    href="<?= locale_url('learn/' . $courseId . '/' . ($chapter['slug'] ?? '')) ?>"
                    class="<?= $theme['card'] ?>"
                >
                    <div class="flex items-start gap-4">
                        <!-- Chapter Number -->
                        <div class="<?= $theme['numBox'] ?>">
                            <span class="<?= $theme['num'] ?>"><?= esc((string) ($chapter['number'] ?? '')) ?></span>
                        </div>

                        <!-- Chapter Content -->
                        <div class="flex-1 min-w-0">
                            <h3 class="<?= $theme['chTitle'] ?>">
                                <?= esc($chapter['title'] ?? '') ?>
                            </h3>
                            <p class="text-gray-600 mb-3"><?= esc($chapter['description'] ?? '') ?></p>
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <?= tg_icon('clock', 'w-4 h-4') ?>
                                <span><?= esc($chapter['duration'] ?? '') ?></span>
                            </div>
                        </div>

                        <!-- Completion Indicator (placeholder for now) -->
                        <div class="shrink-0 hidden md:block">
                            <?= tg_icon('check-circle', 'w-6 h-6 text-gray-300') ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Start Button -->
        <?php if ($first): ?>
            <div class="mt-12 text-center">
                <a
                    href="<?= locale_url('learn/' . $courseId . '/' . $first) ?>"
                    class="<?= $theme['start'] ?>"
                >
                    Start Course
                    <span class="text-2xl">→</span>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
