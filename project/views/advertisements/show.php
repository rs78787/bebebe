<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<div class="row">
    <div class="col-12">
        <p class="fw-bold fs-2 mb-2"><?= e($ad['title']) ?></p>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <?php if (!empty($ad['photo'])): ?>
                    <img src="uploads/<?= e($ad['photo']) ?>" class="photo-large img-thumbnail" alt="">
                <?php else: ?>
                    <div class="text-muted p-5 border rounded text-center">Без фото</div>
                <?php endif; ?>
            </div>
            <div class="col-md-6">
                <p class="fs-3 fw-bold text-primary mb-3">
                    <?= number_format((float) $ad['price'], 0, ',', ' ') ?> ₽
                </p>

                <dl class="row mb-0">
                    <dt class="col-sm-4">Клиент</dt>
                    <dd class="col-sm-8"><?= e($ad['client_name']) ?></dd>

                    <dt class="col-sm-4">Город</dt>
                    <dd class="col-sm-8"><?= e($ad['city_name']) ?></dd>

                    <dt class="col-sm-4">Вид</dt>
                    <dd class="col-sm-8"><?= e($ad['type_name']) ?></dd>

                    <dt class="col-sm-4">Статус</dt>
                    <dd class="col-sm-8"><?= e($ad['status_name'] ?? 'Не указан') ?></dd>

                    <dt class="col-sm-4">Описание</dt>
                    <dd class="col-sm-8"><?= nl2br(e($ad['description'])) ?></dd>
                </dl>
            </div>
        </div>

        <div class="mt-4">
            <a href="index.php?controller=advertisement&amp;action=edit&amp;id=<?= (int) $ad['id'] ?>" class="btn btn-info">Редактировать</a>
            <a href="index.php?controller=advertisement&amp;action=delete&amp;id=<?= (int) $ad['id'] ?>&csrf_token=<?= e(generate_csrf_token()) ?>" class="btn btn-danger js-delete">Удалить</a>
            <a href="index.php?controller=advertisement&amp;action=index" class="btn btn-secondary">К списку</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>