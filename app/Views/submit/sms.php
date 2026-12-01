<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php if (! empty($success)): ?>
  <section class="section">
    <div class="container">
      <div class="card success-panel">
        <div class="check">✓</div>
        <h2>SMS Submitted Successfully!</h2>
        <p style="color:var(--slate-600);margin-bottom:1.5rem">
          Thank you for contributing to the Tellglass dataset. Your submission will be anonymized and processed.
          <?php if (! empty($submission['category'])): ?>
            Category: <strong><?= esc($submission['category']) ?></strong>.
          <?php endif; ?>
        </p>
        <a class="btn btn-primary btn-block" href="<?= site_url('submit/sms') ?>">Submit Another SMS</a>
        <p style="margin-top:1rem"><a href="<?= site_url('/') ?>">Return to Home</a></p>
      </div>
    </div>
  </section>
<?php else: ?>

<section class="page-hero section">
  <div class="container" style="max-width:48rem;margin-inline:auto">
    <div class="badge">SMS Submission</div>
    <h1 class="text-hero" style="font-size:clamp(2rem,5vw,3.5rem)">Submit a Suspicious Text</h1>
    <p class="text-body-lg">Paste smishing messages you’ve received. We redact phone numbers and personal details before storage.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="grid-sidebar">
      <aside>
        <h2 style="font-size:1.5rem">What to Submit</h2>
        <div class="card" style="margin-top:1rem">
          <ul class="list-check">
            <li>Package / delivery scam texts</li>
            <li>Bank or tax shortcodes</li>
            <li>Prize and gift-card scams</li>
            <li>Account verification texts</li>
          </ul>
        </div>
        <p style="margin-top:1rem"><a href="<?= site_url('submit/email') ?>">Submitting an email instead?</a></p>
      </aside>

      <div>
        <?php if (! empty($error)): ?>
          <div class="alert alert-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <form class="form card" method="post" action="<?= site_url('submit/sms') ?>">
          <?= csrf_field() ?>
          <label>Message content *
            <textarea name="content" required minlength="10" placeholder="Paste the SMS text here"><?= esc($old['content'] ?? '') ?></textarea>
          </label>
          <label>Your nickname (optional)
            <input type="text" name="submitter_nickname" maxlength="50" value="<?= esc($old['submitter_nickname'] ?? '') ?>">
          </label>
          <label>Your email (optional)
            <input type="email" name="submitter_email" value="<?= esc($old['submitter_email'] ?? '') ?>">
          </label>
          <label>Sender phone / shortcode
            <input type="text" name="phone_number" value="<?= esc($old['phone_number'] ?? '') ?>">
          </label>
          <label>Date
            <input type="text" name="date" value="<?= esc($old['date'] ?? '') ?>">
          </label>
          <button class="btn btn-primary" type="submit">Submit SMS</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php endif; ?>

<?= $this->endSection() ?>
