<?php
/**
 * Main site layout.
 *
 * Optional view vars: $title, $description, $metaKeywords
 * Optional sections:  head (extra <head> tags), scripts (extra scripts before </body>)
 */
$siteName     = 'Tellglass';
$defaultTitle = "Tellglass Research Initiative - Building the World's Most Comprehensive Anti-Phishing Dataset";
$defaultDesc  = 'Open-source phishing and smishing dataset. Submit suspicious emails and SMS to train AI detection models. Free under ODC-BY-NC.';
$pageTitle    = ! empty($title) ? $title . ' | ' . $siteName : $defaultTitle;
$pageDesc     = seo_truncate(! empty($description) ? $description : $defaultDesc);
$pageKeywords = ! empty($metaKeywords)
    ? $metaKeywords
    : 'phishing, smishing, scam detection, AI dataset, open source, cybersecurity, fraud prevention';
$canonicalUrl = canonical_url();
$ogImageUrl   = base_url('og-image.png');
?>
<!DOCTYPE html>
<html lang="<?= esc(current_locale(), 'attr') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle) ?></title>
    <meta name="description" content="<?= esc($pageDesc) ?>">
    <meta name="keywords" content="<?= esc($pageKeywords) ?>">
    <meta name="apple-mobile-web-app-title" content="Tellglass">
    <link rel="canonical" href="<?= esc($canonicalUrl) ?>">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= esc($siteName) ?>">
    <meta property="og:title" content="<?= esc($pageTitle) ?>">
    <meta property="og:description" content="<?= esc($pageDesc) ?>">
    <meta property="og:url" content="<?= esc($canonicalUrl) ?>">
    <meta property="og:image" content="<?= esc($ogImageUrl) ?>">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= esc($pageTitle) ?>">
    <meta name="twitter:description" content="<?= esc($pageDesc) ?>">
    <meta name="twitter:image" content="<?= esc($ogImageUrl) ?>">

    <link rel="icon" type="image/png" href="<?= cdn_url('img/favicon-16x16.png') ?>" sizes="16x16">
    <link rel="icon" type="image/png" href="<?= cdn_url('img/favicon-32x32.png') ?>" sizes="32x32">
    <link rel="shortcut icon" href="<?= cdn_url('img/favicon.ico') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= cdn_url('img/apple-touch-icon.png') ?>">
    <link rel="manifest" href="<?= base_url('site.webmanifest') ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700;900&family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="<?= cdn_url('css/app.css') ?>">
    <?= $this->renderSection('head') ?>
    <script type="text/javascript">
        (function(c,l,a,r,i,t,y){
            c[a]=c[a]||function(){(c[a].q=c[a].q||[]).push(arguments)};
            t=l.createElement(r);t.async=1;t.src="https://www.clarity.ms/tag/"+i;
            y=l.getElementsByTagName(r)[0];y.parentNode.insertBefore(t,y);
        })(window, document, "clarity", "script", "znh0e9i35f");
    </script>
</head>
<body>
    <?= $this->include('partials/header') ?>

    <?= $this->renderSection('content') ?>

    <?= $this->include('partials/footer') ?>

    <script src="<?= cdn_url('js/app.js') ?>"></script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
