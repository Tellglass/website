<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="page-hero section">
  <div class="container" style="max-width:48rem;margin-inline:auto">
    <h1 class="text-hero" style="font-size:clamp(2rem,5vw,3.5rem)">About Tellglass</h1>
    <p class="text-body-lg">A tell is the sign that gives a lie away. The glass is what you look through.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:48rem">
    <div class="card" style="display:grid;gap:1rem">
      <p style="color:var(--slate-600);margin:0">
        Tellglass collects phishing, smishing, and scam messages so researchers can study how deception shows up in everyday inboxes and texts.
      </p>
      <p style="color:var(--slate-600);margin:0">
        Submitted text is anonymized before storage. Optional nicknames power a public leaderboard. Original message bodies and submitter IP addresses are not kept by design.
      </p>
      <p style="color:var(--slate-600);margin:0">
        Classification in the API uses keyword heuristics today — not a trained detector. Accuracy goals on marketing pages are targets, not measured results.
      </p>
      <div class="cta-row" style="justify-content:flex-start;margin:0.5rem 0 0">
        <a class="btn btn-primary" href="<?= site_url('submit/email') ?>">Contribute a sample</a>
        <a class="btn btn-dark" href="<?= site_url('stats') ?>">View statistics</a>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
