<?php
/**
 * Course chapter.
 * Expects:
 *   $chapter  (array)  - CourseService::getChapter() result:
 *       slug, number, meta (chapter entry), frontmatter (title, duration, learningObjectives[]),
 *       html, previous (chapter entry|null), next (chapter entry|null), course (metadata)
 *   $courseId (string) - 'individuals' | 'professionals'
 */
$chapter  = $chapter ?? [];
$courseId = $courseId ?? ($chapter['course']['id'] ?? 'individuals');
$frontmatter = is_array($chapter['frontmatter'] ?? null) ? $chapter['frontmatter'] : [];
$chapterInfo = is_array($chapter['meta'] ?? null) ? $chapter['meta'] : [];
$chapterTitle = $frontmatter['title'] ?? ($chapterInfo['title'] ?? '');
if (empty($title) && $chapterTitle !== '') {
    $this->setVar('title', $chapterTitle);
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
        'crumb'      => 'hover:text-purple-600',
        'courseName' => 'Professionals Course',
        'badge'      => 'bg-purple-100 text-purple-600 px-3 py-1 rounded-full text-sm font-semibold',
        'objectives' => 'bg-purple-50 border-l-4 border-purple-500 p-6 rounded-r-lg',
        'objIcon'    => 'w-5 h-5 text-purple-500 shrink-0 mt-0.5',
        'prev'       => 'group flex items-center gap-3 p-4 rounded-lg border-2 border-gray-200 hover:border-purple-500 hover:bg-purple-50 transition-all',
        'prevArrow'  => 'w-5 h-5 text-gray-400 group-hover:text-purple-600',
        'prevLabel'  => 'text-sm text-gray-600 group-hover:text-purple-600 font-medium',
        'next'       => 'group flex items-center justify-end gap-3 p-4 rounded-lg border-2 border-purple-500 bg-purple-50 hover:bg-purple-100 transition-all',
        'nextLabel'  => 'text-sm text-purple-600 font-medium',
        'nextArrow'  => 'w-5 h-5 text-purple-600',
        'back'       => 'inline-flex items-center gap-2 text-purple-600 hover:text-purple-800 font-medium',
    ]
    : [
        'crumb'      => 'hover:text-blue-600',
        'courseName' => 'Individuals Course',
        'badge'      => 'bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-sm font-semibold',
        'objectives' => 'bg-blue-50 border-l-4 border-blue-500 p-6 rounded-r-lg',
        'objIcon'    => 'w-5 h-5 text-blue-500 shrink-0 mt-0.5',
        'prev'       => 'group flex items-center gap-3 p-4 rounded-lg border-2 border-gray-200 hover:border-blue-500 hover:bg-blue-50 transition-all',
        'prevArrow'  => 'w-5 h-5 text-gray-400 group-hover:text-blue-600',
        'prevLabel'  => 'text-sm text-gray-600 group-hover:text-blue-600 font-medium',
        'next'       => 'group flex items-center justify-end gap-3 p-4 rounded-lg border-2 border-blue-500 bg-blue-50 hover:bg-blue-100 transition-all',
        'nextLabel'  => 'text-sm text-blue-600 font-medium',
        'nextArrow'  => 'w-5 h-5 text-blue-600',
        'back'       => 'inline-flex items-center gap-2 text-blue-600 hover:text-blue-800 font-medium',
    ];

$course        = is_array($chapter['course'] ?? null) ? $chapter['course'] : [];
$totalChapters = count($course['chapters'] ?? []);
$chapterNumber = $chapter['number'] ?? null;
$duration      = $frontmatter['duration'] ?? ($chapterInfo['duration'] ?? null);
$objectives    = is_array($frontmatter['learningObjectives'] ?? null) ? $frontmatter['learningObjectives'] : [];
$previous      = is_array($chapter['previous'] ?? null) ? $chapter['previous'] : null;
$next          = is_array($chapter['next'] ?? null) ? $chapter['next'] : null;

// Post-process rendered markdown to match ChapterRenderer.tsx:
//  - external-style links open in a new tab
//  - tables are wrapped for horizontal scrolling
$html = (string) ($chapter['html'] ?? '');
$html = preg_replace('/<a (?![^>]*\btarget=)/i', '<a target="_blank" rel="noopener noreferrer" ', $html) ?? $html;
$html = preg_replace('/<table(\s[^>]*)?>/i', '<div class="overflow-x-auto my-8"><table class="min-w-full border-collapse">', $html) ?? $html;
$html = str_replace('</table>', '</table></div>', $html);
?>
<div class="min-h-screen bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-sm text-gray-600 mb-8">
            <a href="<?= locale_url('learn') ?>" class="<?= $theme['crumb'] ?>">
                Learn
            </a>
            <span>/</span>
            <a href="<?= locale_url('learn/' . $courseId) ?>" class="<?= $theme['crumb'] ?>">
                <?= esc($theme['courseName']) ?>
            </a>
            <span>/</span>
            <span class="text-gray-900 font-medium">Chapter <?= esc((string) $chapterNumber) ?></span>
        </div>

        <!-- Chapter Header -->
        <div class="mb-12">
            <div class="flex items-center gap-3 mb-4">
                <div class="<?= $theme['badge'] ?>">
                    Chapter <?= esc((string) $chapterNumber) ?> of <?= $totalChapters ?>
                </div>
                <?php if (! empty($duration)): ?>
                    <div class="flex items-center gap-1 text-gray-600 text-sm">
                        <?= tg_icon('clock', 'w-4 h-4') ?>
                        <span><?= esc($duration) ?></span>
                    </div>
                <?php endif; ?>
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">
                <?= esc($chapterTitle) ?>
            </h1>
            <?php if ($objectives !== []): ?>
                <div class="<?= $theme['objectives'] ?>">
                    <h2 class="font-bold text-gray-900 mb-3">Learning Objectives:</h2>
                    <ul class="space-y-2">
                        <?php foreach ($objectives as $objective): ?>
                            <li class="flex items-start gap-2 text-gray-700">
                                <?= tg_icon('check-circle-old', $theme['objIcon']) ?>
                                <span><?= esc($objective) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>

        <!-- Chapter Content -->
        <article class="mb-16">
            <div class="prose prose-lg max-w-none prose-headings:font-bold prose-h1:text-4xl prose-h2:text-3xl prose-h2:mt-12 prose-h2:mb-6 prose-h3:text-2xl prose-h3:mt-8 prose-h3:mb-4 prose-p:text-gray-700 prose-p:leading-relaxed prose-a:text-blue-600 prose-a:no-underline hover:prose-a:underline prose-strong:text-gray-900 prose-strong:font-semibold prose-ul:my-6 prose-li:my-2 prose-code:bg-gray-100 prose-code:px-2 prose-code:py-1 prose-code:rounded prose-code:text-sm prose-code:before:content-none prose-code:after:content-none prose-blockquote:border-l-4 prose-blockquote:border-yellow-500 prose-blockquote:bg-yellow-50 prose-blockquote:py-4 prose-blockquote:px-6 prose-blockquote:not-italic prose-blockquote:rounded-r-lg prose-table:border-collapse prose-th:bg-gray-100 prose-th:p-3 prose-th:text-left prose-td:p-3 prose-td:border-t prose-td:border-gray-200 prose-h2:border-b-2 prose-h2:border-gray-200 prose-h2:pb-3 prose-pre:bg-gray-900 prose-pre:text-gray-100 prose-pre:p-4 prose-pre:rounded-lg prose-pre:overflow-x-auto">
                <?= $html /* trusted: rendered by MarkdownService (raw HTML stripped) */ ?>
            </div>
        </article>

        <!-- Navigation -->
        <div class="border-t-2 border-gray-200 pt-8">
            <div class="flex flex-col sm:flex-row justify-between gap-4">
                <!-- Previous Chapter -->
                <div class="flex-1">
                    <?php if ($previous): ?>
                        <a
                            href="<?= locale_url('learn/' . $courseId . '/' . ($previous['slug'] ?? '')) ?>"
                            class="<?= $theme['prev'] ?>"
                        >
                            <?= tg_icon('arrow-left', $theme['prevArrow']) ?>
                            <div class="text-left">
                                <div class="<?= $theme['prevLabel'] ?>">
                                    Previous Chapter
                                </div>
                                <div class="text-gray-900 font-semibold">
                                    <?= esc($previous['title'] ?? '') ?>
                                </div>
                            </div>
                        </a>
                    <?php else: ?>
                        <div class="p-4 rounded-lg border-2 border-gray-100 bg-gray-50">
                            <div class="text-sm text-gray-400">This is the first chapter</div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Next Chapter -->
                <div class="flex-1">
                    <?php if ($next): ?>
                        <a
                            href="<?= locale_url('learn/' . $courseId . '/' . ($next['slug'] ?? '')) ?>"
                            class="<?= $theme['next'] ?>"
                        >
                            <div class="text-right">
                                <div class="<?= $theme['nextLabel'] ?>">Next Chapter</div>
                                <div class="text-gray-900 font-semibold">
                                    <?= esc($next['title'] ?? '') ?>
                                </div>
                            </div>
                            <?= tg_icon('arrow-right', $theme['nextArrow']) ?>
                        </a>
                    <?php else: ?>
                        <a
                            href="<?= locale_url('learn/' . $courseId) ?>"
                            class="group flex items-center justify-end gap-3 p-4 rounded-lg border-2 border-green-500 bg-green-50 hover:bg-green-100 transition-all"
                        >
                            <div class="text-right">
                                <div class="text-sm text-green-600 font-medium">Course Complete!</div>
                                <div class="text-gray-900 font-semibold">Back to Course Hub</div>
                            </div>
                            <?= tg_icon('check-circle-old', 'w-5 h-5 text-green-600') ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Back to Course Hub -->
        <div class="mt-8 text-center">
            <a
                href="<?= locale_url('learn/' . $courseId) ?>"
                class="<?= $theme['back'] ?>"
            >
                <?= tg_icon('arrow-left', 'w-4 h-4') ?>
                Back to Course Hub
            </a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
