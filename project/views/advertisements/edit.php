<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="row">
    <div class="col-12">
        <p class="fw-bold fs-2 mb-2">Редактирование объявления #<?= (int) $ad['id'] ?></p>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <?php if (!empty($ad['photo'])): ?>
            <div class="mb-3">
                <img src="<?= e($ad['photo']) ?>" class="photo-preview img-thumbnail" style="max-height: 200px;" alt="">
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data"
              action="index.php?controller=advertisement&amp;action=edit&amp;id=<?= (int) $ad['id'] ?>">
            <?php include __DIR__ . '/_form_fields.php'; ?>
            <button type="submit" class="btn btn-primary">Сохранить</button>
            <a href="index.php?controller=advertisement&amp;action=show&amp;id=<?= (int) $ad['id'] ?>"
               class="btn btn-secondary">Отмена</a>
        </form>
    </div>
</div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>