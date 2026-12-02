<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($trail['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <a href="<?= site_url('/') ?>">&larr; All trails</a>
    <h1 class="mt-3"><?= esc($trail['name']) ?></h1>
    <p class="text-muted"><?= esc($trail['location']) ?></p>
    <p><?= esc($trail['description']) ?></p>
    <p><?= esc($trail['length_km']) ?> km, about <?= esc($trail['duration_minutes']) ?> minutes, <?= esc($trail['difficulty']) ?></p>

    <h2 class="h4 mt-4">5 day forecast</h2>
    <div id="weather" class="row g-2"
         data-lat="<?= esc($trail['latitude'], 'attr') ?>"
         data-lon="<?= esc($trail['longitude'], 'attr') ?>">
        <p>Loading forecast...</p>
    </div>
    <small><a href="https://open-meteo.com/">Weather data by Open-Meteo.com</a></small>
</div>
<script src="<?= base_url('assets/js/weather.js') ?>"></script>
</body>
</html>