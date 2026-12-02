<?= $this->setData(['title' => 'Log in'])->extend('layout') ?>

<?= $this->section('content') ?>
<div class="mx-auto" style="max-width: 420px">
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
<?= $this->endSection() ?>