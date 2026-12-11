<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<div class="row">
    <div class="col-12">
        <p class="fw-bold fs-2 mb-2">Произошла ошибка</p>
    </div>
</div>

<div class="alert alert-danger">
    <p class="mb-0"><?= e($error ?? 'Неизвестная ошибка') ?></p>
</div>

<a class="btn btn-secondary" href="index.php">← На главную</a>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>