<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="<?= site_url('/') ?>">Trails</a>
        <div class="text-white">
            <?php if (session('user_id')): ?>
                <?= esc(session('user_name')) ?>
                <form method="post" action="<?= site_url('logout') ?>" class="d-inline">
                    <?= csrf_field() ?>
                    <button class="btn btn-sm btn-outline-light ms-2">Log out</button>
                </form>
            <?php else: ?>
                <a class="btn btn-sm btn-outline-light" href="<?= site_url('login') ?>">Log in</a>
                <a class="btn btn-sm btn-light" href="<?= site_url('register') ?>">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container py-4">
    <?= $this->renderSection('content') ?>
</main>
<?= $this->renderSection('scripts') ?>
</body>
</html>