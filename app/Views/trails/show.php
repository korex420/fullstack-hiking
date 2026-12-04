<?= $this->setData(['title' => $trail['name']])->extend('layout') ?>

<?= $this->section('content') ?>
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

<h2 class="h4 mt-4">Reviews</h2>
<?php if (session('user_id')): ?>
    <form id="review-form" class="mb-3" method="post" enctype="multipart/form-data"
          action="<?= site_url('trails/' . $trail['id'] . '/reviews') ?>">
        <?= csrf_field() ?>
        <select name="rating" class="form-select mb-2" required>
            <option value="">Rating</option>
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <option value="<?= $i ?>"><?= $i ?> out of 5</option>
            <?php endfor; ?>
        </select>
        <textarea name="comment" class="form-control mb-2" placeholder="How was your walk?" maxlength="1000" required></textarea>
        <label class="form-label" for="photo">Photo (optional)</label>
        <input id="photo" type="file" name="photo" class="form-control mb-2" accept="image/*" capture="environment">
        <button class="btn btn-success">Post review</button>
        <p id="review-status" class="mt-2"></p>
    </form>
<?php else: ?>
    <p><a href="<?= site_url('login') ?>">Log in</a> to leave a review.</p>
<?php endif; ?>
<div id="reviews" data-url="<?= site_url('trails/' . $trail['id'] . '/reviews') ?>"></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/weather.js') ?>"></script>
<script src="<?= base_url('assets/js/reviews.js') ?>"></script>
<?= $this->endSection() ?>