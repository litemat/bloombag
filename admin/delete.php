<?php
require __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Метод не поддерживается.');
}

verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    redirect('index.php');
}

$statement = db()->prepare('SELECT image_path FROM products WHERE id = :id');
$statement->execute(['id' => $id]);
$product = $statement->fetch();

if ($product) {
    $delete = db()->prepare('DELETE FROM products WHERE id = :id');
    $delete->execute(['id' => $id]);
    delete_product_image($product['image_path'] ?? null);
}

redirect('index.php?deleted=1');
