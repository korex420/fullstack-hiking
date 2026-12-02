<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Walking and Hiking Trails</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="text-end">
    <?php if (session('user_id')): ?>
        Hi, <?= esc(session('user_name')) ?>
        <form method="post" action="<?= site_url('logout') ?>" class="d-inline">
            <?= csrf_field() ?>
            <button class="btn btn-link">Log out</button>
        </form>
    <?php else: ?>
        <a href="<?= site_url('login') ?>">Log in</a> | <a href="<?= site_url('register') ?>">Register</a>
    <?php endif; ?>
</div>
    <h1 class="mb-3">Trails</h1>
    <button id="near-me" class="btn btn-success mb-2">Find trails near me</button>
    <p id="status" class="text-muted"></p>

    <div id="trails" class="row g-3">
        <?php foreach ($trails as $trail): ?>
            <div class="col-12 col-md-6 col-lg-4 trail"
                 data-lat="<?= esc($trail['latitude'], 'attr') ?>"
                 data-lon="<?= esc($trail['longitude'], 'attr') ?>">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($trail['name']) ?></h5>
                        <p class="text-muted"><?= esc($trail['location']) ?></p>
                        <p><?= esc($trail['description']) ?></p>
                        <span class="badge bg-success"><?= esc($trail['difficulty']) ?></span>
                        <span><?= esc($trail['length_km']) ?> km</span>
                        <p class="distance fw-bold mt-2 mb-0"></p>
                        <a href="<?= site_url('trails/' . $trail['id']) ?>" class="btn btn-sm btn-outline-success d-block mt-3">View trail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<script src="<?= base_url('assets/js/near-me.js') ?>"></script>
</body>
</html>