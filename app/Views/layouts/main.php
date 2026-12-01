<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= esc($title ?? 'Tellglass') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Merriweather:wght@700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('assets/css/tellglass.css') ?>">
</head>
<body>
  <?php $path = trim(service('uri')->getPath(), '/'); ?>
  <header class="site-header">
    <div class="container">
      <div class="site-header-inner">
        <a class="brand" href="<?= site_url('/') ?>">
          <img src="<?= base_url('tellglass-logo.jpg') ?>" alt="Tellglass">
          <span>Tellglass</span>
        </a>

        <nav class="nav" aria-label="Primary">
          <a class="<?= $path === '' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Home</a>
          <a class="<?= str_starts_with($path, 'stats') ? 'active' : '' ?>" href="<?= site_url('stats') ?>">Statistics</a>
          <a class="<?= str_starts_with($path, 'submit/email') ? 'active' : '' ?>" href="<?= site_url('submit/email') ?>">Submit Email</a>
          <a class="<?= str_starts_with($path, 'submit/sms') ? 'active' : '' ?>" href="<?= site_url('submit/sms') ?>">Submit SMS</a>
          <a class="<?= str_starts_with($path, 'about') ? 'active' : '' ?>" href="<?= site_url('about') ?>">About</a>
        </nav>

        <label class="nav-toggle" for="nav-toggle" aria-label="Open menu">
          <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </label>
      </div>

      <input type="checkbox" id="nav-toggle" hidden>
      <nav class="mobile-nav" aria-label="Mobile">
        <a href="<?= site_url('/') ?>">Home</a>
        <a href="<?= site_url('stats') ?>">Statistics</a>
        <a href="<?= site_url('submit/email') ?>">Submit Email</a>
        <a href="<?= site_url('submit/sms') ?>">Submit SMS</a>
        <a href="<?= site_url('about') ?>">About</a>
        <a href="<?= site_url('contact') ?>">Contact</a>
      </nav>
    </div>
  </header>

  <main>
    <?= $this->renderSection('content') ?>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand">
            <img src="<?= base_url('tellglass-logo.jpg') ?>" alt="">
            <span>Tellglass</span>
          </div>
          <p class="footer-copy">
            An open research project collecting phishing, smishing, and scam messages so threats hiding in plain sight become visible.
          </p>
        </div>
        <div class="footer-col">
          <h3>Contribute</h3>
          <a href="<?= site_url('submit/email') ?>">Submit Email</a>
          <a href="<?= site_url('submit/sms') ?>">Submit SMS</a>
          <a href="mailto:<?= esc(config('Tellglass')->submitEmail) ?>"><?= esc(config('Tellglass')->submitEmail) ?></a>
        </div>
        <div class="footer-col">
          <h3>Project</h3>
          <a href="<?= site_url('stats') ?>">Statistics</a>
          <a href="<?= site_url('about') ?>">About</a>
          <a href="<?= site_url('contact') ?>">Contact</a>
        </div>
      </div>
      <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> Tellglass</span>
        <span>Submissions are anonymized. No tracking of submitter IP.</span>
      </div>
    </div>
  </footer>
</body>
</html>
