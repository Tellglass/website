<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="page-hero section">
  <div class="container" style="max-width:48rem;margin-inline:auto">
    <h1 class="text-hero" style="font-size:clamp(2rem,5vw,3.5rem)">Contact</h1>
    <p class="text-body-lg">Forward samples or reach the project team.</p>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:40rem">
    <div class="card">
      <p style="color:var(--slate-600)">
        Forward phishing samples to
        <a href="mailto:<?= esc($submitEmail) ?>"><strong><?= esc($submitEmail) ?></strong></a>
        or use the <a href="<?= site_url('submit/email') ?>">web form</a>.
      </p>
      <p style="color:var(--slate-600);margin-bottom:0">
        General questions: <a href="mailto:info@tellglass.org">info@tellglass.org</a>
      </p>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
