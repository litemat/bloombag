<?php
require __DIR__ . '/../includes/auth.php';
require_admin();

$products = db()->query('SELECT * FROM products ORDER BY created_at DESC, id DESC')->fetchAll();
$total = count($products);
$active = count(array_filter($products, static fn(array $product): bool => (int)$product['is_active'] === 1));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Товары — админка BloomBag</title>
    <link rel="stylesheet" href="../css/admin.css">
</head>
<body class="dashboard-body">
    <header class="dashboard-header">
        <div class="dashboard-header-inner">
            <a class="admin-brand" href="../menu.php">bloom<span>bag</span><small>.kz</small></a>
            <div class="dashboard-user">
                <span>Вы вошли как <strong><?= e($_SESSION['admin_username'] ?? 'Администратор') ?></strong></span>
                <form method="post" action="logout.php">
                    <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                    <button class="logout-button" type="submit">Выйти</button>
                </form>
            </div>
        </div>
    </header>

    <main class="dashboard-main">
        <div class="dashboard-title-row">
            <div>
                <p class="admin-eyebrow">BloomBag / Управление</p>
                <h1>Товары меню</h1>
                <p class="muted">Добавляй позиции, меняй цены и управляй тем, что видят посетители сайта.</p>
            </div>
            <a class="admin-button admin-button--inline" href="product-form.php">＋ Добавить товар</a>
        </div>

        <?php if (isset($_GET['saved'])): ?><div class="notice">Товар успешно сохранён.</div><?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?><div class="notice">Товар удалён.</div><?php endif; ?>

        <div class="stats-row">
            <div class="stat-card"><span>Всего товаров</span><strong><?= $total ?></strong></div>
            <div class="stat-card"><span>Опубликовано</span><strong><?= $active ?></strong></div>
            <div class="stat-card"><span>Скрыто</span><strong><?= $total - $active ?></strong></div>
        </div>

        <section class="table-card">
            <?php if (!$products): ?>
                <div class="admin-empty">
                    <h2>Пока нет товаров</h2>
                    <p>Добавь первую позицию — она появится в меню сайта.</p>
                    <a class="admin-button admin-button--inline" href="product-form.php">Добавить первый товар</a>
                </div>
            <?php else: ?>
                <div class="table-scroll">
                    <table class="products-table">
                        <thead><tr><th>Товар</th><th>Категория</th><th>Цена</th><th>Порядок</th><th>Статус</th><th>Действия</th></tr></thead>
                        <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <div class="table-product">
                                        <?php if (!empty($product['image_path'])): ?>
                                            <img src="../<?= e($product['image_path']) ?>" alt="">
                                        <?php else: ?>
                                            <div class="table-placeholder">✿</div>
                                        <?php endif; ?>
                                        <div><strong><?= e($product['name']) ?></strong><small><?= e($product['description'] ?? '') ?></small></div>
                                    </div>
                                </td>
                                <td><?= e($product['category']) ?></td>
                                <td class="table-price"><?= e(money($product['price'])) ?></td>
                                <td><?= (int)$product['sort_order'] ?></td>
                                <td><span class="status <?= (int)$product['is_active'] === 1 ? 'status--active' : 'status--hidden' ?>"><?= (int)$product['is_active'] === 1 ? 'Опубликован' : 'Скрыт' ?></span></td>
                                <td>
                                    <div class="table-actions">
                                        <a class="small-action" href="product-form.php?id=<?= (int)$product['id'] ?>">Изменить</a>
                                        <form method="post" action="delete.php" onsubmit="return confirm('Удалить этот товар?');">
                                            <input type="hidden" name="_csrf" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="id" value="<?= (int)$product['id'] ?>">
                                            <button class="small-action small-action--danger" type="submit">Удалить</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
        <p class="dashboard-footnote"><a href="../menu.php" target="_blank" rel="noopener noreferrer">Открыть меню сайта ↗</a></p>
    </main>
</body>
</html>
