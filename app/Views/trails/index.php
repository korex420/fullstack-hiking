<?= $this->setData(['title' => 'Walking and Hiking Trails'])->extend('layout') ?>

<?= $this->section('content') ?>
<h1 class="mb-3">Trails</h1>
<input id="search" type="search" class="form-control mb-2" placeholder="Search by name, place or difficulty" autocomplete="off">
<button id="near-me" class="btn btn-success mb-2">Find trails near me</button>
<p id="status" class="text-muted"></p>
<p id="no-results" class="d-none">No trails match your search.</p>

<div id="trails" class="row g-3">
    <?php foreach ($trails as $trail): ?>
        <div class="col-12 col-md-6 col-lg-4 trail"
             data-id="<?= esc($trail['id'], 'attr') ?>"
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
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/js/near-me.js') ?>"></script>
<script src="<?= base_url('assets/js/search.js') ?>"></script>
<?= $this->endSection() ?>