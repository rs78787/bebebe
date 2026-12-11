<?php include __DIR__ . '/../layout/header.php'; ?>

<h1 class="page-title">Новое объявление</h1>

<?php if (!empty($errors)): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $error): ?>
            <p><?= e($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form">
    <label>Название
        <input type="text" name="title" required value="<?= e($old['title'] ?? '') ?>">
    </label>

    <label>Описание
        <textarea name="description"><?= e($old['description'] ?? '') ?></textarea>
    </label>

    <label>Стоимость
        <input type="number" name="price" step="0.01" min="0.01" required
               value="<?= e((string) ($old['price'] ?? '')) ?>">
    </label>

    <label>Фото
        <input type="file" name="photo" accept="image/*">
    </label>

    <label>Клиент
        <select name="client_id" required>
            <option value="">— выберите —</option>
            <?php foreach ($clients as $c): ?>
                <option value="<?= (int) $c['id'] ?>"
                    <?= (isset($old['client_id']) && (int) $old['client_id'] === (int) $c['id']) ? 'selected' : '' ?>>
                    <?= e($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Город
        <select name="city_id" required>
            <option value="">— выберите —</option>
            <?php foreach ($cities as $city): ?>
                <option value="<?= (int) $city['id'] ?>"
                    <?= (isset($old['city_id']) && (int) $old['city_id'] === (int) $city['id']) ? 'selected' : '' ?>>
                    <?= e($city['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Вид объявления
        <select name="type_id" required>
            <option value="">— выберите —</option>
            <?php foreach ($types as $type): ?>
                <option value="<?= (int) $type['id'] ?>"
                    <?= (isset($old['type_id']) && (int) $old['type_id'] === (int) $type['id']) ? 'selected' : '' ?>>
                    <?= e($type['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <button type="submit" class="btn btn-primary">Сохранить</button>
</form>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>