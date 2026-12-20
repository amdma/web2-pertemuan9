<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Produk<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<?php $admin = session()->get('role') === 'admin'; ?>

<h1>Daftar Produk</h1>

<?php if ($admin): ?>
    <p><a href="/produk/tambah">+ Tambah Produk</a></p>
<?php endif; ?>

<table border="1" cellpadding="6">
    <thead>
        <tr><th>No</th><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($produk as $i => $p): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= esc($p['nama']) ?></td>
            <td><?= number_format((int) $p['harga'], 0, ',', '.') ?></td>
            <td>
                <?php if ($admin): ?>
                    <a href="/produk/ubah/<?= $p['id'] ?>">Ubah</a>
                    <form action="/produk/hapus/<?= $p['id'] ?>" method="post" style="display:inline"
                          onsubmit="return confirm('Hapus produk ini?')">
                        <?= csrf_field() ?>
                        <button type="submit">Hapus</button>
                    </form>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>