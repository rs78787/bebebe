<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<h2 class="mt-3 mb-4">Редактирование статуса #<?= (int)$status['id'] ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><?= e($errors[0]) ?></div>
<?php endif; ?>

<form method="post" class="w-50">
    <div class="mb-3">
        <label class="form-label">Название статуса *</label>
        <input type="text" name="name" class="form-control" required value="<?= e($old['name'] ?? '') ?>">
    </div>
    <button type="submit" class="btn btn-primary">Сохранить</button>
    <a href="index.php?controller=ad_status&action=index" class="btn btn-secondary">Отмена</a>
</form>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>