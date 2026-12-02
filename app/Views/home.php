<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php /* View data ($stats, $leaderboard) is shared with included partials automatically. */ ?>
<div class="min-h-screen bg-white">
    <?= $this->include('partials/home/hero') ?>
    <?= $this->include('partials/home/stats_counter') ?>
    <?= $this->include('partials/home/leaderboard') ?>
    <?= $this->include('partials/home/how_it_works') ?>
    <?= $this->include('partials/home/impact') ?>
    <?= $this->include('partials/home/threat_examples') ?>
</div>
<?= $this->endSection() ?>
