<?php
/**
 * Generic markdown page (privacy / terms / security).
 *
 * Expects:
 *   $pageTitle (string) - page title (used for <title>)
 *   $icon      (string) - icon name, e.g. 'shield' or 'file-text'
 *   $html      (string) - already-rendered HTML (from MarkdownService)
 * Optional:
 *   $slug      (string) - 'privacy' | 'terms' | 'security' (selects the colour scheme)
 */
$pageTitle = $pageTitle ?? '';
$icon      = $icon ?? 'file-text';
$html      = $html ?? '';
$slug      = $slug ?? ($icon === 'shield' ? 'privacy' : 'terms');

if ($pageTitle !== '' && empty($title)) {
    $this->setVar('title', $pageTitle);
}

// Colour schemes copied from privacy.tsx / terms.tsx / security.tsx
if ($slug === 'security') {
    $heroClass = 'section-spacing bg-linear-to-b from-blue-50 to-white border-b border-blue-200';
    $badgeBg   = 'bg-blue-100';
    $iconColor = 'text-blue-600';
} elseif ($slug === 'terms') {
    $heroClass = 'section-spacing bg-linear-to-b from-slate-50 to-white border-b border-slate-200';
    $badgeBg   = 'bg-blue-100';
    $iconColor = 'text-blue-600';
} else {
    $heroClass = 'section-spacing bg-linear-to-b from-slate-50 to-white border-b border-slate-200';
    $badgeBg   = 'bg-green-100';
    $iconColor = 'text-green-600';
}
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<div class="min-h-screen bg-white">
    <!-- Hero Section -->
    <section class="<?= esc($heroClass, 'attr') ?>">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-6 flex justify-center">
                    <div class="<?= esc($badgeBg, 'attr') ?> p-4 rounded-full">
                        <?= tg_icon($icon, 'w-12 h-12 ' . $iconColor) ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Markdown Content -->
    <section class="section-spacing bg-white">
        <div class="container-custom">
            <div class="max-w-4xl mx-auto">
                <div class="prose prose-slate prose-lg max-w-none
                    prose-h1:font-bold prose-h1:text-slate-900 prose-h1:mb-6 prose-h1:text-5xl md:prose-h1:text-6xl
                    prose-h2:font-bold prose-h2:text-slate-900 prose-h2:mb-4 prose-h2:mt-8
                    prose-h3:font-bold prose-h3:text-slate-900 prose-h3:text-2xl prose-h3:mb-4 prose-h3:mt-6
                    prose-h4:font-bold prose-h4:text-slate-900 prose-h4:text-xl prose-h4:mb-3
                    prose-p:text-slate-700 prose-p:mb-4
                    prose-a:text-blue-600 hover:prose-a:text-blue-700 prose-a:underline
                    prose-li:text-slate-700
                    prose-code:bg-slate-100 prose-code:px-2 prose-code:py-1 prose-code:rounded prose-code:text-sm
                    prose-blockquote:border-l-4 prose-blockquote:border-blue-500 prose-blockquote:pl-4 prose-blockquote:italic prose-blockquote:text-slate-600">
                    <?= $html /* trusted: rendered by MarkdownService (raw HTML stripped) */ ?>
                </div>
            </div>
        </div>
    </section>
</div>
<?= $this->endSection() ?>
