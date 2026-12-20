<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $this->renderSection('judul') ?> | Katalog Produk</title>
</head>
<body>

<nav>
    <strong>Katalog Produk</strong>

    <?php if (session()->get('logged_in')): ?>
        <a href="/dashboard">Dashboard</a>
        <a href="/produk">Produk</a>

        <?php if (session()->get('role') === 'admin'): ?>
            <a href="/admin/pengguna">Kelola Pengguna</a>
        <?php endif; ?>

        <span>
            <?= esc(session()->get('nama')) ?> (<?= esc(session()->get('role')) ?>)

            <form action="/logout" method="post" style="display:inline">
                <?= csrf_field() ?>
                <button type="submit">Logout</button>
            </form>
        </span>
    <?php endif; ?>
</nav>

<main>
    <?php if (session()->getFlashdata('success')): ?>
        <div style="background:#d9f2e3;padding:10px">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div style="background:#fde0e3;padding:10px">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')): ?>
        <div style="background:#fde0e3;padding:10px">
            <?php foreach (session()->getFlashdata('errors') as $e): ?>
                <p>• <?= esc($e) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?= $this->renderSection('isi') ?>
</main>

</body>
</html>