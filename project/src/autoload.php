<?php
declare(strict_types=1);

spl_autoload_register(static function (string $className): void
{
    $snake = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $className));

    $paths = [
        __DIR__ . '/models/'      . $snake . '.php',
        __DIR__ . '/controllers/' . $snake . '.php',
        __DIR__ . '/helpers/'     . $snake . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

require_once __DIR__ . '/helpers/helpers.php';
require_once __DIR__ . '/helpers/upload.php';