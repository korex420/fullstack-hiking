<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Log in</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4" style="max-width: 420px">
    <h1>Log in</h1>
    <?php if (session('message')): ?>
        <div class="alert alert-success"><?= esc(session('message')) ?></div>
    <?php endif; ?>
    <?php foreach (session('errors') ?? [] as $error): ?>
        <div class="alert alert-danger"><?= esc($error) ?></div>
    <?php endforeach; ?>
    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <input class="form-control mb-2" type="email" name="email" placeholder="Email" value="<?= esc(old('email'), 'attr') ?>" required>
        <input class="form-control mb-2" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-success w-100">Log in</button>
    </form>
    <p class="mt-3"><a href="<?= site_url('register') ?>">Create an account</a></p>
</div>
</body>
</html>