<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<div class="card shadow-sm mt-4">
    <div class="card-header bg-primary text-white">
        <h4 class="mb-0">Информация о клиенте #<?= (int)$client['id'] ?></h4>
    </div>
    <div class="card-body">
        <dl class="row mb-0 fs-5">
            <dt class="col-sm-3">Имя:</dt>
            <dd class="col-sm-9"><?= e($client['name']) ?></dd>

            <dt class="col-sm-3">Email:</dt>
            <dd class="col-sm-9"><?= e($client['email'] ?: 'Не указан') ?></dd>

            <dt class="col-sm-3">Телефон:</dt>
            <dd class="col-sm-9"><?= e($client['phone'] ?: 'Не указан') ?></dd>
        </dl>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="index.php?controller=client&action=edit&id=<?= (int)$client['id'] ?>" class="btn btn-warning">Редактировать</a>
        <a href="index.php?controller=client&action=delete&id=<?= (int)$client['id'] ?>" class="btn btn-danger js-delete">Удалить</a>
        <a href="index.php?controller=client&action=index" class="btn btn-secondary">Назад к списку</a>
    </div>
</div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>