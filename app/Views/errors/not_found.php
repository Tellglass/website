<?php if (empty($title)) { $this->setVar('title', 'Page Not Found'); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?= $this->include('partials/icons') ?>
<div class="min-h-[calc(100vh-200px)] flex items-center justify-center px-4">
    <div class="text-center max-w-lg">
        <div class="text-8xl font-bold text-amber-500 mb-4">404</div>
        <h1 class="text-3xl font-bold text-slate-900 mb-4">Page Not Found</h1>
        <p class="text-slate-600 mb-8">
            The page you're looking for doesn't exist or has been moved.
            Don't worry, even the best phishing detectors sometimes lose their way.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a
                href="<?= locale_url('') ?>"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white font-semibold rounded-lg transition-colors"
            >
                <?= tg_icon('home', 'w-5 h-5') ?>
                Go Home
            </a>
            <button
                type="button"
                onclick="history.back()"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold rounded-lg transition-colors"
            >
                <?= tg_icon('arrow-left', 'w-5 h-5') ?>
                Go Back
            </button>
        </div>
        <p class="mt-8 text-sm text-slate-500">
            Looking for something specific? Try our
            <a href="<?= locale_url('submit/email') ?>" class="text-amber-600 hover:text-amber-700 underline">email submission</a>
            or
            <a href="<?= locale_url('dataset') ?>" class="text-amber-600 hover:text-amber-700 underline">dataset</a>
            pages.
        </p>
    </div>
</div>
<?= $this->endSection() ?>
