<input type="hidden" name="csrf_token" value="<?= e(generate_csrf_token()) ?>">

<label class="form-label">Название *</label>
<input type="text" name="title" class="form-control mb-3" required maxlength="255"
       value="<?= e($old['title'] ?? '') ?>" placeholder="Например, Panasonic KX-TS2365">

<label class="form-label">Описание</label>
<textarea name="description" class="form-control mb-3" rows="3" maxlength="2000"
          placeholder="Коротко о товаре"><?= e($old['description'] ?? '') ?></textarea>

<label class="form-label">Стоимость, ₽ *</label>
<input type="number" name="price" class="form-control mb-3" required min="0.01" step="0.01"
       value="<?= e((string) ($old['price'] ?? '')) ?>" placeholder="0">

<label class="form-label">Клиент *</label>
<select name="client_id" class="form-select mb-3" required>
    <option value="">Выберите клиента</option>
    <?php foreach ($clients as $c): ?>
        <option value="<?= (int) $c['id'] ?>" <?= ((int)($old['client_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
            <?= e($c['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

<label class="form-label">Город *</label>
<select name="city_id" class="form-select mb-3" required>
    <option value="">Выберите город</option>
    <?php foreach ($cities as $city): ?>
        <option value="<?= (int) $city['id'] ?>"
            <?= ((int) ($old['city_id'] ?? 0) === (int) $city['id']) ? 'selected' : '' ?>>
            <?= e($city['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

<label class="form-label">Вид объявления *</label>
<select name="type_id" class="form-select mb-3" required>
    <option value="">Выберите вид</option>
    <?php foreach ($types as $type): ?>
        <option value="<?= (int) $type['id'] ?>"
            <?= ((int) ($old['type_id'] ?? 0) === (int) $type['id']) ? 'selected' : '' ?>>
            <?= e($type['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

<label class="form-label">Статус *</label>
<select name="status_id" class="form-select mb-3" required>
    <?php foreach ($statuses as $status): ?>
        <option value="<?= (int) $status['id'] ?>"
            <?= ((int) ($old['status_id'] ?? 1) === (int) $status['id']) ? 'selected' : '' ?>>
            <?= e($status['name']) ?>
        </option>
    <?php endforeach; ?>
</select>

<label class="form-label">Фото</label>
<input type="file" name="photo" class="form-control mb-2" accept="image/*">
<small class="text-muted d-block mb-3">Макс. 5 МБ. JPG, PNG, GIF, WEBP.</small>