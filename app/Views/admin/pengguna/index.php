<?= $this->extend('layouts/main') ?>

<?= $this->section('judul') ?>Kelola Pengguna<?= $this->endSection() ?>

<?= $this->section('isi') ?>

<h1>Kelola Pengguna</h1>

<table border="1" cellpadding="6">
    <thead>
        <tr><th>ID</th><th>Nama</th><th>Email</th><th>Role</th><th>Ubah Role</th></tr>
    </thead>
    <tbody>
    <?php foreach ($pengguna as $u): ?>
        <tr>
            <td><?= $u['id'] ?></td>
            <td><?= esc($u['nama']) ?></td>
            <td><?= esc($u['email']) ?></td>
            <td><?= esc($u['role']) ?></td>
            <td>
                <?php if ($u['role'] !== 'admin'): ?>
                    <form action="/admin/pengguna/<?= $u['id'] ?>/role" method="post">
                        <?= csrf_field() ?>
                        <select name="role">
                            <option value="user"  <?= $u['role'] === 'user'  ? 'selected' : '' ?>>user</option>
                            <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>admin</option>
                        </select>
                        <button type="submit">Simpan</button>
                    </form>
                <?php else: ?>
                    Admin (terkunci)
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>