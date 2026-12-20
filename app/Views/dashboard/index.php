<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<h1>Dashboard</h1>
<p>Halo, <strong><?= esc(session()->get('nama')) ?></strong>.
   Role Anda: <?= esc(session()->get('role')) ?></p>

<?= $this->endSection() ?>