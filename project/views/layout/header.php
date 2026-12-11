<!DOCTYPE html>
<html lang="ru">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/vendor/bootstrap-5.3.8-dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/icons/bootstrap-icons.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

  <?php $flashSuccess = get_flash('success'); ?>
  <?php if ($flashSuccess !== null): ?>
    <div class="container mt-3">
      <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?= e($flashSuccess) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  <?php endif; ?>

  <?php $flashError = get_flash('error'); ?>
  <?php if ($flashError !== null): ?>
    <div class="container mt-3">
      <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> <?= e($flashError) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  <?php endif; ?>

  <nav class="navbar navbar-expand-lg bg-dark border-bottom border-body py-1" data-bs-theme="dark">
    <div class="container d-flex justify-content-between align-items-center">
      <ul class="navbar-nav d-flex flex-row align-items-center">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Для бизнеса</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Продавать</a></li>
            <li><a class="dropdown-item" href="#">Покупать</a></li>
            <li><a class="dropdown-item" href="#">Нанимать</a></li>
            <li><a class="dropdown-item" href="#">Запустить рекламу</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="#">Карьера в Авито</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Помощь</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Каталоги</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Каталоги автомобилей</a></li>
            <li><a class="dropdown-item" href="#">Каталоги новостроек</a></li>
          </ul>
        </li>
        <li class="nav-item"><a class="nav-link" href="#">#яПомогаю</a></li>
      </ul>

      <ul class="navbar-nav d-flex flex-row align-items-center gap-3">
        <a href="#" class="nav-link text-white d-flex align-items-center gap-1" style="font-size: 15px;">
          <i class="bi bi-file-earmark-text"></i> Мои объявления
        </a>

        <div class="d-flex align-items-center gap-3 ms-3">
          <a class="text-white" href="#"><i class="bi bi-heart-fill fs-5"></i></a>
          <a class="text-white" href="#"><i class="bi bi-bell-fill fs-5"></i></a>
          <a class="text-white" href="#"><i class="bi bi-chat-text-fill fs-5"></i></a>
          <a class="text-white" href="#"><i class="bi bi-basket-fill fs-5"></i></a>
          <a class="text-white" href="#" title="Мои объявления">
            <i class="bi bi-person-circle fs-4 ms-2"></i>
          </a>
        </div>
      </ul>
    </div>
  </nav>


  <nav class="navbar navbar-expand-lg bg-white border-bottom py-2">
    <div class="container d-flex align-items-center gap-3">
      <a class="navbar-brand fs-3 fw-bold text-dark d-flex align-items-center gap-2" href="index.php">
        <span style="letter-spacing: -1px;">Авито</span>
      </a>

      <div class="dropdown me-3">
        <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
          Все категории
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="#">Транспорт</a></li>
          <li><a class="dropdown-item" href="#">Недвижимость</a></li>
          <li><a class="dropdown-item" href="#">Работа</a></li>
          <li><a class="dropdown-item" href="#">Электроника</a></li>
          <li><a class="dropdown-item" href="#">Для дома и дачи</a></li>
        </ul>
      </div>


      <form class="d-flex flex-grow-1" role="search" action="index.php" method="GET">
        <input type="hidden" name="controller" value="advertisement">
        <input type="hidden" name="action" value="index">

        <div class="input-group">
          <input class="form-control border-info" type="search" name="search" placeholder="Поиск по объявлениям" value="<?= e($_GET['search'] ?? '') ?>">
          <button class="btn btn-info bg-primary text-white px-4 fw-semibold" type="submit">Найти</button>
        </div>
      </form>

    </div>
  </nav>

  <div class="container mt-4">