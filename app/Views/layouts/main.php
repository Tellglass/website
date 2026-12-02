<?php
/**
 * Main site layout.
 *
 * Optional view vars: $title, $description, $metaKeywords
 * Optional sections:  head (extra <head> tags), scripts (extra scripts before </body>)
 */
$siteName    = 'Tellglass';
$defaultTitle = "Tellglass Research Initiative - Building the World's Most Comprehensive Anti-Phishing Dataset";
$pageTitle   = ! empty($title) ? $title . ' | ' . $siteName : $defaultTitle;
$pageDesc    = ! empty($description)
    ? $description
    : 'Open-source phishing and smishing detection dataset. Submit suspicious emails and SMS to help train AI models with 99.9% accuracy. Free dataset under ODC-BY-NC license.';
$pageKeywords = ! empty($metaKeywords)
    ? $metaKeywords
    : 'phishing, smishing, scam detection, AI dataset, open source, cybersecurity, fraud prevention';
?>
<!DOCTYPE html>
<html lang="<?= esc(current_locale(), 'attr') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($pageDesc, 'attr') ?>">
    <meta name="keywords" content="<?= esc($pageKeywords, 'attr') ?>">
    <meta name="apple-mobile-web-app-title" content="Tellglass">

    <link rel="icon" type="image/png" href="<?= base_url('favicon-96x96.png') ?>" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="<?= base_url('favicon.svg') ?>">
    <link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= base_url('apple-touch-icon.png') ?>">
    <link rel="manifest" href="<?= base_url('site.webmanifest') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
    <?= $this->renderSection('head') ?>
</head>
<body>
    <?= $this->include('partials/header') ?>

    <?= $this->renderSection('content') ?>

    <?= $this->include('partials/footer') ?>

    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
