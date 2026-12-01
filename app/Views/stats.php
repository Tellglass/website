<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<section class="page-hero section">
  <div class="container" style="max-width:48rem;margin-inline:auto">
    <div class="badge">Live Dataset Statistics</div>
    <h1 class="text-hero" style="font-size:clamp(2rem,5vw,3.5rem)">Real-Time Dataset Insights</h1>
    <p class="text-body-lg">Explore statistics about our growing dataset of phishing, smishing, and scam messages.</p>
  </div>
</section>

<section class="section section-muted">
  <div class="container">
    <?php if (! empty($error)): ?>
      <div class="alert alert-error"><?= esc($error) ?></div>
    <?php endif; ?>

    <div class="grid-4" style="margin-bottom:2rem">
      <div class="card">
        <div class="stat-value"><?= esc(number_format((int) ($stats['total_submissions'] ?? 0))) ?></div>
        <div class="stat-label">Total Messages</div>
      </div>
      <div class="card">
        <div class="stat-value"><?= esc((string) count($stats['submissions_by_type'] ?? [])) ?></div>
        <div class="stat-label">Message Types</div>
      </div>
      <div class="card">
        <div class="stat-value"><?= esc((string) count($stats['submissions_by_category'] ?? [])) ?></div>
        <div class="stat-label">Threat Categories</div>
      </div>
      <div class="card">
        <div class="stat-value"><?= esc((string) count($stats['languages_detected'] ?? [])) ?></div>
        <div class="stat-label">Languages</div>
      </div>
    </div>

    <div class="grid-3">
      <div class="card">
        <h3>Messages by Type</h3>
        <?php foreach (($stats['submissions_by_type'] ?? []) as $k => $v): ?>
          <div style="display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--slate-100)">
            <span><?= esc((string) $k) ?></span><strong><?= esc((string) $v) ?></strong>
          </div>
        <?php endforeach; ?>
        <?php if (empty($stats['submissions_by_type'])): ?><p class="stat-label">No data yet</p><?php endif; ?>
      </div>
      <div class="card">
        <h3>Threat Categories</h3>
        <?php foreach (($stats['submissions_by_category'] ?? []) as $k => $v): ?>
          <div style="display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--slate-100)">
            <span><?= esc((string) $k) ?></span><strong><?= esc((string) $v) ?></strong>
          </div>
        <?php endforeach; ?>
        <?php if (empty($stats['submissions_by_category'])): ?><p class="stat-label">No data yet</p><?php endif; ?>
      </div>
      <div class="card">
        <h3>Languages Detected</h3>
        <?php foreach (($stats['languages_detected'] ?? []) as $k => $v): ?>
          <div style="display:flex;justify-content:space-between;padding:0.4rem 0;border-bottom:1px solid var(--slate-100)">
            <span><?= esc((string) $k) ?></span><strong><?= esc((string) $v) ?></strong>
          </div>
        <?php endforeach; ?>
        <?php if (empty($stats['languages_detected'])): ?><p class="stat-label">No data yet</p><?php endif; ?>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:48rem">
    <div class="section-title">
      <h2>Leaderboard</h2>
      <p>Optional nicknames from contributors.</p>
    </div>
    <div class="card">
      <?php if (empty($leaderboard)): ?>
        <p class="stat-label">No nicknamed submissions yet.</p>
      <?php else: ?>
        <table class="table">
          <thead><tr><th>#</th><th>Nickname</th><th>Count</th></tr></thead>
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
      <?php endif; ?>
    </div>

    <div class="card" style="margin-top:2rem;text-align:center">
      <h3>Help Us Grow the Dataset</h3>
      <p style="color:var(--slate-600);margin-bottom:1.25rem">Every submission makes detection research stronger.</p>
      <div class="cta-row">
        <a class="btn btn-primary" href="<?= site_url('submit/email') ?>">Submit Email</a>
        <a class="btn btn-dark" href="<?= site_url('submit/sms') ?>">Submit SMS</a>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
