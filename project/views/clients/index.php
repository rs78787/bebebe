<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<div class="d-flex align-items-center mb-4 mt-3 gap-3 flex-wrap">
    <h2 class="mb-0">Клиенты</h2>
    <a href="index.php?controller=client&action=create" class="btn btn-warning btn-lg shadow-sm fw-semibold text-dark">Добавить клиента</a>
</div>

<table class="table table-bordered bg-white">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Имя</th>
            <th>Email</th>
            <th>Телефон</th>
            <th>Действия</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= (int)$client['id'] ?></td>
                <td><?= e($client['name']) ?></td>
                <td><?= e($client['email']) ?></td>
                <td><?= e($client['phone']) ?></td>
                <td>
                    <a href="index.php?controller=client&action=show&id=<?= (int)$client['id'] ?>" class="btn btn-sm btn-outline-secondary">Просмотр</a>
                    <a href="index.php?controller=client&action=edit&id=<?= (int)$client['id'] ?>" class="btn btn-sm btn-outline-primary">Ред.</a>
                    <a href="index.php?controller=client&action=delete&id=<?= (int)$client['id'] ?>" class="btn btn-sm btn-outline-danger js-delete">Удал.</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>