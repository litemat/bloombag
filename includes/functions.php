<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        exit('Сессия формы устарела. Обновите страницу и попробуйте ещё раз.');
    }
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function money(int|float|string $amount): string
{
    $config = require __DIR__ . '/config.php';
    return number_format((float)$amount, 0, ',', ' ') . ' ' . ($config['app']['currency'] ?? '₸');
}

function product_image_upload(array $file): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Не удалось загрузить фотографию. Попробуйте ещё раз.');
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        throw new RuntimeException('Фотография должна быть не больше 5 МБ.');
    }

    $tmpPath = $file['tmp_name'] ?? '';
    if (!is_uploaded_file($tmpPath)) {
        throw new RuntimeException('Некорректный файл фотографии.');
    }

    $imageInfo = @getimagesize($tmpPath);
    if ($imageInfo === false) {
        throw new RuntimeException('Файл не является изображением.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmpPath);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Разрешены только изображения JPG, PNG и WebP.');
    }

    $uploadDir = dirname(__DIR__) . '/uploads/products';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('Не удалось создать папку для фотографий.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($tmpPath, $uploadDir . '/' . $filename)) {
        throw new RuntimeException('Не удалось сохранить фотографию на сервере.');
    }

    return 'uploads/products/' . $filename;
}

function delete_product_image(?string $imagePath): void
{
    if (!$imagePath || !preg_match('~^uploads/products/[a-f0-9]{32}\.(jpg|png|webp)$~', $imagePath)) {
        return;
    }

    $absolutePath = dirname(__DIR__) . '/' . $imagePath;
    if (is_file($absolutePath)) {
        @unlink($absolutePath);
    }
}
