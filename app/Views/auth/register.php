<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Daftar<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<h1>Daftar Akun</h1>

<form action="/register" method="post">
    <?= csrf_field() ?>

    <label>Nama</label><br>
    <input type="text" name="nama" value="<?= esc(old('nama')) ?>" required><br><br>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= esc(old('email')) ?>" required><br><br>

    <label>Password (min. 8 karakter)</label><br>
    <input type="password" name="password" required><br><br>

    <label>Ulangi Password</label><br>
    <input type="password" name="password_confirm" required><br><br>

    <button type="submit">Daftar</button>
</form>

<p>Sudah punya akun? <a href="/login">Login</a></p>

<?= $this->endSection() ?>