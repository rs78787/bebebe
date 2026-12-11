<?php
declare(strict_types=1);

function save_uploaded_photo(array $file, string $uploadsDir): ?string
{
    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new InvalidArgumentException('Ошибка загрузки файла (код ' . $file['error'] . ').');
    }
    $maxSize = 5 * 1024 * 1024;
    if ($file['size'] > $maxSize) {
        throw new InvalidArgumentException('Файл слишком большой (максимум 5 МБ).');
    }
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];
    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new InvalidArgumentException('Недопустимый тип файла. Разрешены JPG, PNG, GIF, WEBP.');
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $targetPath = rtrim($uploadsDir, '/') . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new RuntimeException('Не удалось сохранить файл на сервере.');
    }
    return $filename;
}