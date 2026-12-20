<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Login<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<h1>Login</h1>

<form action="/login" method="post">
    <?= csrf_field() ?>

    <label>Email</label><br>
    <input type="email" name="email" value="<?= esc(old('email')) ?>" required><br><br>

    <label>Password</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Masuk</button>
</form>

<p>Belum punya akun? <a href="/register">Daftar</a></p>

<?= $this->endSection() ?>