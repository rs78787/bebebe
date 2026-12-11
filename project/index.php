<?php
declare(strict_types=1);
session_start();  

require_once __DIR__ . '/src/autoload.php';
require_once __DIR__ . '/config/database.php';

$controllerName = $_GET['controller'] ?? 'advertisement';
$action         = $_GET['action'] ?? 'index';
$id             = isset($_GET['id']) ? (int) $_GET['id'] : null;

$controllers = [
    'advertisement' => 'AdvertisementController',
    'client'        => 'ClientController',
    'city'          => 'CityController',
    'ad_type'       => 'AdTypeController',
    'ad_status'     => 'AdStatusController',
];

if (!isset($controllers[$controllerName])) {
    render_error('Раздел не найден', 404);
}

$controllerClass = $controllers[$controllerName];
$controller      = new $controllerClass($pdo);

if (!method_exists($controller, $action)) {
    render_error('Действие не найдено', 404);
}

if ($id !== null) {
    $controller->$action($id);
}
else {
    $controller->$action();
}