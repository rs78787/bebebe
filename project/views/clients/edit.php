<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<h2 class="mt-3 mb-4">Редактирование клиента #<?= (int)$client['id'] ?></h2>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><?= e($errors[0]) ?></div>
<?php endif; ?>

<form method="post" class="w-50">
    <div class="mb-3">
        <label class="form-label">Имя *</label>
        <input type="text" name="name" class="form-control" required value="<?= e($old['name'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" value="<?= e($old['email'] ?? '') ?>">
    </div>
    <div class="mb-3">
        <label class="form-label">Телефон</label>
        <input type="text" name="phone" class="form-control" value="<?= e($old['phone'] ?? '') ?>">
    </div>
    <button type="submit" class="btn btn-primary">Сохранить</button>
    <a href="index.php?controller=client&action=index" class="btn btn-secondary">Отмена</a>
</form>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>