<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if (! empty($success)): ?>
  <section class="section">
    <div class="container">
      <div class="card success-panel">
        <div class="check">✓</div>
        <h2>Email Submitted Successfully!</h2>
        <p style="color:var(--slate-600);margin-bottom:1.5rem">
          Thank you for contributing to the Tellglass dataset. Your submission will be anonymized and processed.
          <?php if (! empty($submission['category'])): ?>
            Category: <strong><?= esc($submission['category']) ?></strong>.
          <?php endif; ?>
        </p>
        <a class="btn btn-primary btn-block" href="<?= site_url('submit/email') ?>">Submit Another Email</a>
        <p style="margin-top:1rem"><a href="<?= site_url('/') ?>">Return to Home</a></p>
      </div>
    </div>
  </section>
<?php else: ?>

<section class="page-hero section">
  <div class="container" style="max-width:48rem;margin-inline:auto">
    <div class="badge">Email Submission</div>
    <h1 class="text-hero" style="font-size:clamp(2rem,5vw,3.5rem)">Submit a Suspicious Email</h1>
    <p class="text-body-lg">Help build a comprehensive phishing detection dataset. Paste the email content below.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-sidebar">
      <aside>
        <h2 style="font-size:1.5rem">What to Submit</h2>
        <div class="card" style="margin-top:1rem">
          <h3 style="font-size:1.1rem">Email types we collect</h3>
          <ul class="list-check">
            <li>Phishing emails (fake banks, companies)</li>
            <li>Spear-phishing (targeted attacks)</li>
            <li>Business Email Compromise (BEC)</li>
            <li>Invoice and payment fraud</li>
            <li>Account takeover notices</li>
          </ul>
        </div>
        <div class="card" style="margin-top:1rem">
          <h3 style="font-size:1.1rem">Privacy</h3>
          <p style="color:var(--slate-600);font-size:0.9rem;margin:0">
            We store anonymized text only. Optional nickname appears on the leaderboard. Submitter IP is not stored.
          </p>
        </div>
        <p style="margin-top:1rem"><a href="<?= site_url('submit/sms') ?>">Submitting an SMS instead?</a></p>
      </aside>

      <div>
        <?php if (! empty($error)): ?>
          <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <form class="form card" method="post" action="<?= site_url('submit/email') ?>">
          <?= csrf_field() ?>
          <label>Message content *
            <textarea name="content" required minlength="10" placeholder="Paste the full email body here"><?= esc($old['content'] ?? '') ?></textarea>
          </label>
          <label>Your nickname (optional)
            <input type="text" name="submitter_nickname" maxlength="50" value="<?= esc($old['submitter_nickname'] ?? '') ?>">
          </label>
          <label>Your email (optional)
            <input type="email" name="submitter_email" value="<?= esc($old['submitter_email'] ?? '') ?>">
          </label>
          <label>From
            <input type="text" name="from" value="<?= esc($old['from'] ?? '') ?>">
          </label>
          <label>To
            <input type="text" name="to" value="<?= esc($old['to'] ?? '') ?>">
          </label>
          <label>Subject
            <input type="text" name="subject" value="<?= esc($old['subject'] ?? '') ?>">
          </label>
          <label>Date
            <input type="text" name="date" value="<?= esc($old['date'] ?? '') ?>">
          </label>
          <button class="btn btn-primary" type="submit">Submit Email</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php endif; ?>

<?= $this->endSection() ?>
