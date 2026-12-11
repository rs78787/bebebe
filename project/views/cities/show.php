<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<div class="card shadow-sm mt-4 w-50">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Город #<?= (int)$city['id'] ?></h4>
    </div>
    <div class="card-body">
        <dl class="row mb-0 fs-5">
            <dt class="col-sm-4">Название:</dt>
            <dd class="col-sm-8"><?= e($city['name']) ?></dd>
        </dl>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="index.php?controller=city&action=edit&id=<?= (int)$city['id'] ?>" class="btn btn-warning">Редактировать</a>
        <a href="index.php?controller=city&action=delete&id=<?= (int)$city['id'] ?>" class="btn btn-danger js-delete">Удалить</a>
        <a href="index.php?controller=city&action=index" class="btn btn-secondary">Назад к списку</a>
    </div>
</div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>