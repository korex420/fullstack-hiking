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
    <h1 class="mb-4">Trails</h1>
    <div class="row g-3">
        <?php foreach ($trails as $trail): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title"><?= esc($trail['name']) ?></h5>
                        <p class="text-muted"><?= esc($trail['location']) ?></p>
                        <p><?= esc($trail['description']) ?></p>
                        <span class="badge bg-success"><?= esc($trail['difficulty']) ?></span>
                        <span><?= esc($trail['length_km']) ?> km</span>
                        <a href="<?= site_url('trails/' . $trail['id']) ?>" class="btn btn-sm btn-outline-success d-block mt-3">View trail</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>