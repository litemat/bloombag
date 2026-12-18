<?php
require __DIR__ . '/../includes/auth.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$product = [
    'name' => '',
    'category' => '',
    'description' => '',
    'price' => '',
    'image_path' => null,
    'is_active' => 1,
    'sort_order' => 0,
];

if ($id > 0) {
    $statement = db()->prepare('SELECT * FROM products WHERE id = :id');
    $statement->execute(['id' => $id]);
    $found = $statement->fetch();
    if (!$found) {
        http_response_code(404);
        exit('Товар не найден. <a href="index.php">Вернуться</a>');
    }
    $product = $found;
}

$categories = db()->query("SELECT DISTINCT category FROM products WHERE category <> '' ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $product['name'] = trim((string)($_POST['name'] ?? ''));
    $product['category'] = trim((string)($_POST['category'] ?? ''));
    $product['description'] = trim((string)($_POST['description'] ?? ''));
    $product['price'] = str_replace(',', '.', trim((string)($_POST['price'] ?? '')));
    $product['sort_order'] = (int)($_POST['sort_order'] ?? 0);
    $product['is_active'] = isset($_POST['is_active']) ? 1 : 0;

    if ($product['name'] === '' || strlen($product['name']) > 160) {
        $errors[] = 'Укажи название товара (не более 160 символов).';
    }
    if ($product['category'] === '' || strlen($product['category']) > 80) {
        $errors[] = 'Укажи категорию (не более 80 символов).';
    }
    if (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', (string)$product['price'])) {
        $errors[] = 'Укажи корректную цену, например 750 или 1250.50.';
    }
    if (strlen($product['description']) > 5000) {
        $errors[] = 'Описание слишком длинное (максимум 5000 символов).';
    }

    $newImagePath = null;
    if (!$errors) {
        try {
            $newImagePath = product_image_upload($_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE]);
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if (!$errors) {
        $oldImagePath = $product['image_path'];
        $imagePath = $newImagePath ?? $oldImagePath;

        try {
            if ($id > 0) {
                $statement = db()->prepare('UPDATE products SET name = :name, category = :category, description = :description, price = :price, image_path = :image_path, is_active = :is_active, sort_order = :sort_order WHERE id = :id');
                $statement->execute([
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'image_path' => $imagePath,
                    'is_active' => $product['is_active'],
                    'sort_order' => $product['sort_order'],
                    'id' => $id,
                ]);
            } else {
                $statement = db()->prepare('INSERT INTO products (name, category, description, price, image_path, is_active, sort_order) VALUES (:name, :category, :description, :price, :image_path, :is_active, :sort_order)');
                $statement->execute([
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'image_path' => $imagePath,
                    'is_active' => $product['is_active'],
                    'sort_order' => $product['sort_order'],
                ]);
            }

            if ($newImagePath !== null && $oldImagePath) {
                delete_product_image($oldImagePath);
            }
            redirect('index.php?saved=1');
        } catch (Throwable $exception) {
            if ($newImagePath !== null) {
                delete_product_image($newImagePath);
            }
            $errors[] = 'Не удалось сохранить товар. Проверь подключение к базе данных.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id > 0 ? 'Изменить товар' : 'Добавить товар' ?> — BloomBag</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="dashboard-body">
    <header class="dashboard-header">
        <div class="dashboard-header-inner">
            <a class="admin-brand" href="../menu.php">bloom<span>bag</span><small>.kz</small></a>
            <a class="logout-button" href="index.php">← К списку товаров</a>
        </div>
    </header>

    <main class="form-page">
        <div class="form-page-heading">
            <p class="admin-eyebrow">BloomBag / Товары</p>
            <h1><?= $id > 0 ? 'Редактировать товар' : 'Новый товар' ?></h1>
            <p class="muted">Заполни информацию — после сохранения товар появится в меню, если он опубликован.</p>
        </div>

        <?php foreach ($errors as $error): ?><div class="notice notice--error"><?= e($error) ?></div><?php endforeach; ?>

        <form method="post" enctype="multipart/form-data" class="product-edit-form">
            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-grid">
                <label class="field-full">Название товара<input name="name" required maxlength="160" placeholder="Например, Круассан с миндалём" value="<?= e($product['name']) ?>"></label>
                <label>Категория<input name="category" list="category-list" required maxlength="80" placeholder="Например, Круассаны" value="<?= e($product['category']) ?>"><datalist id="category-list"><?php foreach ($categories as $category): ?><option value="<?= e($category) ?>"><?php endforeach; ?></datalist><small>Можно выбрать существующую или написать новую.</small></label>
                <label>Цена, ₸<input name="price" type="number" min="0" max="99999999" step="0.01" required placeholder="750" value="<?= e((string)$product['price']) ?>"></label>
                <label class="field-full">Описание<textarea name="description" rows="4" maxlength="5000" placeholder="Коротко расскажи о составе или вкусе..."><?= e($product['description'] ?? '') ?></textarea></label>
                <label class="field-full">Фотография товара<input type="file" name="image" accept="image/jpeg,image/png,image/webp"><small>Форматы JPG, PNG или WebP. Максимальный размер — 5 МБ.</small></label>
                <?php if (!empty($product['image_path'])): ?><div class="current-image field-full"><img src="../<?= e($product['image_path']) ?>" alt="Текущая фотография"><span>Текущая фотография. Чтобы заменить её, выбери новый файл.</span></div><?php endif; ?>
                <label>Порядок сортировки<input name="sort_order" type="number" step="1" value="<?= (int)$product['sort_order'] ?>"><small>Меньшее число отображается выше.</small></label>
                <label class="checkbox-field"><input type="checkbox" name="is_active" value="1" <?= (int)$product['is_active'] === 1 ? 'checked' : '' ?>><span><strong>Опубликовать товар</strong><small>Если снять галочку, товар будет скрыт из меню.</small></span></label>
            </div>
            <div class="form-actions">
                <button class="admin-button admin-button--inline" type="submit">Сохранить товар</button>
                <a class="cancel-link" href="index.php">Отмена</a>
            </div>
        </form>
    </main>
</body>
</html>
