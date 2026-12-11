<?php include __DIR__ . '/../layout/header.php'; ?>
<?php include __DIR__ . '/../layout/_nav_admin.php'; ?>

<div class="container mt-4">
    <div class="row">
        <div class="col-md-3">
            <div class="d-flex flex-column align-items-center mb-4">
                <div class="bg-secondary text-white rounded-circle d-flex justify-content-center align-items-center mb-2" style="width: 100px; height: 100px; font-size: 3rem;">
                    А
                </div>
                <h4 class="mb-0">Арина</h4>
                <small class="text-muted">0.0 ★★★★★ Нет отзывов</small>
            </div>

            <hr>

            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Добавить объявление</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= e($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form method="post" enctype="multipart/form-data" action="index.php?controller=advertisement&amp;action=create">
                        <input type="hidden" name="redirect_to" value="my">
                        
                        <?php include __DIR__ . '/_form_fields.php'; ?>
                        
                        <button type="submit" class="btn btn-info bg-primary text-white fw-semibold w-100 mt-2">Добавить</button>
                    </form>
                </div>
            </div>
            
            <a href="index.php" class="btn btn-outline-secondary w-100">
                На главную ленту
            </a>
        </div>

        <div class="col-md-9">
            <h4 class="mb-4">Мои объявления (<?= count($ads) ?>)</h4>
            
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <?php if (empty($ads)): ?>
                    <div class="col-12">
                        <div class="alert alert-info">У вас пока нет объявлений. Самое время добавить!</div>
                    </div>
                <?php else: ?>
                    <?php foreach ($ads as $ad): ?>
                        <?php 
                            $isArchived = ($ad['status_id'] == 3); 
                            $isSold = ($ad['status_id'] == 2);
                            $isInactive = $isArchived || $isSold;
                        ?>
                        <div class="col">
                            <div class="card h-100 shadow-sm <?= $isInactive ? 'opacity-50 bg-light' : '' ?>">
                                <?php if (!empty($ad['photo'])): ?>
                                    <img src="uploads\<?= e($ad['photo']) ?>" class="card-img-top" alt="<?= e($ad['title']) ?>" style="height: 200px; object-fit: cover;">
                                <?php else: ?>
                                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                        <i class="bi bi-image text-muted fs-1"></i>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="card-body">
                                    <h5 class="card-title text-truncate mb-1">
                                        <?= e($ad['title']) ?>
                                        <?php if ($isArchived): ?>
                                            <span class="badge bg-warning text-dark ms-1">Снято</span>
                                        <?php elseif ($isSold): ?>
                                            <span class="badge bg-danger ms-1">Продано</span>
                                        <?php else: ?>
                                            <span class="badge bg-success ms-1">Активно</span>
                                        <?php endif; ?>
                                    </h5>
                                    
                                    <p class="card-text fw-bold fs-5 mb-1"><?= number_format((float) $ad['price'], 0, ',', ' ') ?> ₽</p>
                                    
                                    <p class="card-text text-muted small mb-1">
                                        <span class="badge bg-secondary"><?= e($ad['type_name']) ?></span> 
                                        г. <?= e($ad['city_name']) ?>
                                    </p>
                                </div>
                                
                                <div class="card-footer bg-white border-top-0 d-flex flex-column gap-2">
                                    <a href="index.php?controller=advertisement&action=show&id=<?= (int)$ad['id'] ?>" class="btn btn-outline-primary btn-sm w-100">
                                        Просмотр
                                    </a>
                                    
                                    <div class="d-flex gap-2 flex-wrap">
                                        <?php if ($isInactive): ?>
                                            <a href="index.php?controller=advertisement&action=activate&id=<?= (int)$ad['id'] ?>" class="btn btn-success btn-sm w-100 mb-2">
                                                Вернуть в продажу
                                            </a>
                                        <?php else: ?>
                                            <a href="index.php?controller=advertisement&action=archive&id=<?= (int)$ad['id'] ?>" class="btn btn-warning btn-sm w-100 mb-1">
                                                Снять с продажи
                                            </a>
                                            <a href="index.php?controller=advertisement&action=markSold&id=<?= (int)$ad['id'] ?>" class="btn btn-secondary btn-sm w-100 mb-1">
                                                Продано
                                            </a>
                                            <a href="index.php?controller=advertisement&action=edit&id=<?= (int)$ad['id'] ?>" class="btn btn-info text-white btn-sm w-100">
                                                Редактировать
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="index.php?controller=advertisement&action=delete&id=<?= (int)$ad['id'] ?>" class="btn btn-danger btn-sm w-100 js-delete mt-1">
                                            Удалить навсегда
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>