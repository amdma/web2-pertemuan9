<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?><?= esc($judul) ?><?= $this->endSection() ?>

<?= $this->section('isi') ?>

<h1><?= esc($judul) ?></h1>

<form action="<?= esc($aksi) ?>" method="post">
    <?= csrf_field() ?>

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= esc(old('nama', $p['nama'] ?? '')) ?>" required><br><br>

    <label>Harga (Rp)</label><br>
    <input type="number" name="harga" min="1" value="<?= esc(old('harga', $p['harga'] ?? '')) ?>" required><br><br>

    <button type="submit">Simpan</button>
</form>

<p><a href="/produk">&larr; Kembali</a></p>

<?= $this->endSection() ?>