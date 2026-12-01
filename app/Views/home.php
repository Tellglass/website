<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php
$total = (int) ($stats['total_submissions'] ?? 0);
$langCount = count(array_filter(
    array_keys($stats['languages_detected'] ?? []),
    static fn ($k) => $k !== 'unknown'
));
$typeCount = count($stats['submissions_by_type'] ?? []);
$catCount = count($stats['submissions_by_category'] ?? []);
$progress = min(($total / 1000000) * 100, 100);
?>

<section class="hero section">
  <div class="hero-pattern" aria-hidden="true"></div>
  <div class="container">
    <div class="hero-inner">
      <div class="logo-glow">
        <div class="logo-glow-inner">
          <img src="<?= base_url('tellglass-logo.jpg') ?>" alt="Tellglass">
        </div>
      </div>

      <h1 class="text-hero">
        Building the World's Biggest
        <span class="accent">Anti-Phishing Dataset</span>
      </h1>

      <p class="text-body-lg">
        An open-source research initiative collecting phishing, smishing, and scam messages to train AI models capable of detecting malicious communications with
        <strong>99.9% accuracy</strong>.
      </p>

      <div class="threat-stats">
        <div><span class="pulse-dot"></span> <strong>5.3B</strong> phishing emails sent daily</div>
        <div><span class="pulse-dot"></span> <strong>$10.3B</strong> lost to scams annually</div>
        <div><span class="pulse-dot"></span> <strong>1 in 3</strong> people have fallen victim</div>
      </div>

      <div class="cta-row">
        <a class="btn btn-primary" href="<?= site_url('submit/email') ?>">Submit a Phishing Email</a>
        <a class="btn btn-dark" href="<?= site_url('submit/sms') ?>">Submit a Smishing Text</a>
      </div>

      <div class="info-banner">
        <div>
          <strong>Quick submission via email forwarding</strong>
          Simply forward suspicious emails to
          <a href="mailto:<?= esc($submitEmail) ?>"><?= esc($submitEmail) ?></a>
          and we'll automatically process them.
        </div>
      </div>

      <p class="privacy-note">All submissions are automatically anonymized. No tracking. GDPR-minded storage policy.</p>
    </div>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <div class="section-title">
      <h2>Live Dataset Snapshot</h2>
      <p>Every contribution strengthens research into how phishing and scams actually look in the wild.</p>
    </div>

    <div class="grid-4">
      <div class="card">
        <div class="card-icon emerald">▣</div>
        <div class="stat-value"><?= esc(number_format($total)) ?></div>
        <div class="stat-label">Messages collected</div>
      </div>
      <div class="card">
        <div class="card-icon blue">文</div>
        <div class="stat-value"><?= esc((string) $langCount) ?><span style="font-size:1.25rem">+</span></div>
        <div class="stat-label">Languages detected</div>
      </div>
      <div class="card">
        <div class="card-icon purple">◎</div>
        <div class="stat-value"><?= esc((string) $typeCount) ?></div>
        <div class="stat-label">Message types</div>
      </div>
      <div class="card">
        <div class="card-icon amber">◎</div>
        <div class="stat-value"><?= esc((string) $catCount) ?><span style="font-size:1.25rem">+</span></div>
        <div class="stat-label">Threat categories</div>
      </div>
    </div>

    <div class="card progress-card">
      <div class="progress-head">
        <span>Progress toward 1M samples</span>
        <span><?= esc(number_format($progress, 2)) ?>%</span>
      </div>
      <div class="progress-track">
        <div class="progress-fill" style="width: <?= esc((string) $progress) ?>%"></div>
      </div>
      <p class="progress-note"><?= esc(number_format($total)) ?> of 1,000,000 messages</p>
    </div>
  </div>
</section>

<?php if (! empty($leaderboard)): ?>
<section class="section">
  <div class="container" style="max-width:48rem">
    <div class="section-title">
      <h2>Top contributors</h2>
      <p>Nicknames from people who chose to share them with submissions.</p>
    </div>
    <div class="card">
      <table class="table">
        <thead>
          <tr><th>#</th><th>Nickname</th><th>Submissions</th></tr>
        </thead>
        <tbody>
          <?php foreach ($leaderboard as $i => $row): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><?= esc($row['nickname'] ?? '') ?></td>
              <td><?= esc((string) ($row['submission_count'] ?? 0)) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php endif; ?>

<?= $this->endSection() ?>
