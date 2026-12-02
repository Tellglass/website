<?php if (empty($title)) { $this->setVar('title', t('api_docs_title')); } ?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5/swagger-ui.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="min-h-screen bg-white">
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <h1 class="text-4xl font-bold text-gray-900 mb-2">
                <?= esc(t('api_docs_title')) ?>
            </h1>
            <p class="text-gray-600">
                <?= esc(t('api_docs_subtitle')) ?>
            </p>
        </div>
        <div id="swagger-ui" data-spec-url="<?= esc(base_url('api-docs.json'), 'attr') ?>"></div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5/swagger-ui-bundle.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swagger-ui-dist@5/swagger-ui-standalone-preset.js"></script>
<script>
window.addEventListener('load', function () {
    var container = document.getElementById('swagger-ui');
    if (!container || !window.SwaggerUIBundle) return;

    window.SwaggerUIBundle({
        url: container.dataset.specUrl,
        dom_id: '#swagger-ui',
        deepLinking: true,
        presets: [
            window.SwaggerUIBundle.presets.apis,
            window.SwaggerUIStandalonePreset
        ],
        plugins: [
            window.SwaggerUIBundle.plugins.DownloadUrl
        ],
        layout: 'StandaloneLayout',
        persistAuthorization: true
    });
});
</script>
<?= $this->endSection() ?>
