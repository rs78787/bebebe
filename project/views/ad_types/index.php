<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<div class="d-flex align-items-center mb-4 mt-3 gap-3 flex-wrap">
    <h2 class="mb-0">Виды объявлений</h2>
    <a href="index.php?controller=ad_type&action=create" class="btn btn-warning btn-lg shadow-sm fw-semibold text-dark">Добавить вид</a>
</div>

<table class="table table-bordered bg-white">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($types as $type): ?>
            <tr>
                <td><?= (int)$type['id'] ?></td>
                <td><?= e($type['name']) ?></td>
                <td>
                    <a href="index.php?controller=ad_type&action=show&id=<?= (int)$type['id'] ?>" class="btn btn-sm btn-outline-secondary">Просмотр</a>
                    <a href="index.php?controller=ad_type&action=edit&id=<?= (int)$type['id'] ?>" class="btn btn-sm btn-outline-primary">Ред.</a>
                    <a href="index.php?controller=ad_type&action=delete&id=<?= (int)$type['id'] ?>" class="btn btn-sm btn-outline-danger js-delete">Удал.</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>