<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<div class="row mt-3 mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <p class="fw-bold fs-2 mb-0">Объявления</p>
    </div>
</div>

<div class="row align-items-start mt-3">
    <div class="col-md-3">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Добавить объявление</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger"><?= e($errors[0]) ?></div>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data" action="index.php?controller=advertisement&amp;action=create">
                    <?php include __DIR__ . '/_form_fields.php'; ?>
                    <button type="submit" class="btn btn-primary w-100 mt-2">Добавить</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-9">
        <h2 class="mb-4">Объявления <span class="text-muted fs-5"><?= count($ads) ?></span></h2>
        <div class="ad-list">
            <?php if (empty($ads)): ?>
                <p class="text-muted">Объявлений не найдено</p>
            <?php else: ?>
                <?php foreach ($ads as $ad): ?>
                    <?php 
                        $statusId = $ad['status_id'];
                        $badgeClass = 'bg-secondary'; 
                        if ($statusId == 1) $badgeClass = 'bg-success';
                        elseif ($statusId == 2) $badgeClass = 'bg-danger';
                        elseif ($statusId == 3) $badgeClass = 'bg-warning text-dark';
                    ?>
                    <div class="card mb-3 shadow-sm border-0 border-bottom position-relative">
                        <div class="card-header bg-white border-bottom-0 pt-3 pb-0 d-flex justify-content-between align-items-center">
                            <div>
                                <span class="badge <?= $badgeClass ?>">
                                    <?= e($ad['status_name'] ?? 'Неизвестно') ?>
                                </span>
                            </div>
                            <small class="text-muted">ID: <?= (int)$ad['id'] ?></small>
                        </div>
                        <div class="card-body pt-2">
                            <div class="d-flex flex-column flex-md-row gap-4">
                                
                                <div class="ad-image flex-shrink-0">
                                    <?php if (!empty($ad['photo'])): ?>
                                        <img src="uploads/<?= e($ad['photo']) ?>" alt="<?= e($ad['title']) ?>" class="rounded" style="width: 180px; height: 180px; object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 180px; height: 180px;">
                                            <i class="bi bi-image text-muted fs-1"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="ad-info flex-grow-1 d-flex flex-column">
                                    <a href="index.php?controller=advertisement&action=show&id=<?= (int) $ad['id'] ?>" class="text-decoration-none text-dark">
                                        <h4 class="mb-2 fw-semibold"><?= e($ad['title']) ?></h4>
                                    </a>
                                    <div class="fw-bold fs-4 mb-2 text-primary"><?= number_format((float) $ad['price'], 0, ',', ' ') ?> ₽</div>
                                    
                                    <div class="mb-2">
                                        <span class="badge bg-secondary me-2"><?= e($ad['type_name']) ?></span>
                                        <span class="text-muted small"><i class="bi bi-geo-alt"></i> г. <?= e($ad['city_name']) ?></span>
                                    </div>
                                    
                                    <p class="text-muted small mb-3"><?= e($ad['description']) ?></p>
                                    
                                    <div class="mt-auto d-flex gap-2">
                                        <a href="index.php?controller=advertisement&action=show&id=<?= (int) $ad['id'] ?>" class="btn btn-sm btn-outline-secondary">Просмотр</a>
                                        <a href="index.php?controller=advertisement&action=edit&id=<?= (int) $ad['id'] ?>" class="btn btn-sm btn-outline-primary">Редактировать</a>
                                        <a href="index.php?controller=advertisement&action=delete&id=<?= (int) $ad['id'] ?>&csrf_token=<?= e(generate_csrf_token()) ?>" class="btn btn-sm btn-outline-danger js-delete">Удалить</a>
                                    </div>
                                </div>

                                <div class="ad-seller d-flex flex-column align-items-md-end justify-content-between" style="min-width: 220px;">
                                    <div class="d-flex align-items-center gap-2 mb-3">
                                        <div class="bg-light border rounded-circle d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                                            <i class="bi bi-person text-muted"></i>
                                        </div>
                                        <div class="small lh-sm">
                                            <div class="fw-semibold text-truncate" style="max-width: 150px;"><?= e($ad['client_name']) ?></div>
                                            <div class="text-muted">Продавец</div>
                                        </div>
                                    </div>

                                    <div class="dropdown mt-auto w-100 position-relative" style="z-index: 1050;">
                                        <button class="btn btn-sm btn-outline-dark dropdown-toggle w-100" type="button" data-bs-toggle="dropdown">
                                            Сменить статус
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end w-100 shadow">
                                            <?php foreach ($statuses as $status): ?>
                                                <li>
                                                    <a class="dropdown-item d-flex justify-content-between align-items-center <?= $ad['status_id'] == $status['id'] ? 'active' : '' ?>" 
                                                       href="index.php?controller=advertisement&action=changeStatus&id=<?= (int)$ad['id'] ?>&status_id=<?= (int)$status['id'] ?>">
                                                        <?= e($status['name']) ?>
                                                        <?php if ($ad['status_id'] == $status['id']): ?>
                                                            <i class="bi bi-check2"></i>
                                                        <?php endif; ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../layout/footer.php'; ?>