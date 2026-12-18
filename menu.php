<?php
require __DIR__ . '/includes/bootstrap.php';

$selectedCategory = trim((string)($_GET['category'] ?? ''));
$categories = db()->query("SELECT DISTINCT category FROM products WHERE is_active = 1 AND category <> '' ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

if ($selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) {
    $selectedCategory = '';
}

if ($selectedCategory !== '') {
    $statement = db()->prepare('SELECT * FROM products WHERE is_active = 1 AND category = :category ORDER BY sort_order ASC, name ASC');
    $statement->execute(['category' => $selectedCategory]);
    $products = $statement->fetchAll();
} else {
    $products = db()->query('SELECT * FROM products WHERE is_active = 1 ORDER BY category ASC, sort_order ASC, name ASC')->fetchAll();
}

$config = require __DIR__ . '/includes/config.php';
$whatsapp = preg_replace('/\D+/', '', (string)($config['app']['whatsapp'] ?? '77003366282'));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Меню BloomBag: свежая выпечка, круассаны, хлеб и десерты.">
    <title>Меню — BloomBag</title>
    <link rel="stylesheet" href="css/menu.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="brand">bloom<span>bag</span><small>.kz</small></a>
            <nav class="main-nav" aria-label="Основная навигация">
                <a href="index.php">Главная</a>
                <a class="is-current" href="menu.php">Меню</a>
                <a href="index.html#about">О нас</a>
                <a href="index.html#contacts">Контакты</a>
            </nav>
            <a class="header-phone" href="tel:+77003366282">+7 (700) 336-62-82</a>
        </div>
    </header>

    <main>
        <section class="menu-intro">
            <div class="container">
                <p class="eyebrow">С любовью из нашей пекарни</p>
                <h1>Наше меню</h1>
                <p>Выбирай что-то вкусное к завтраку, кофе или особому моменту.</p>
            </div>
        </section>

        <section class="menu-section container">
            <?php if ($categories): ?>
                <nav class="category-nav" aria-label="Категории меню">
                    <a class="category-chip <?= $selectedCategory === '' ? 'is-active' : '' ?>" href="menu.php">Всё меню</a>
                    <?php foreach ($categories as $category): ?>
                        <a class="category-chip <?= $selectedCategory === $category ? 'is-active' : '' ?>" href="?category=<?= rawurlencode($category) ?>"><?= e($category) ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

            <?php if (!$products): ?>
                <div class="empty-state">
                    <span class="empty-icon">✿</span>
                    <h2><?= $selectedCategory ? 'В этой категории пока нет товаров' : 'Меню скоро появится' ?></h2>
                    <p>Мы готовим для тебя что-то вкусное. Загляни немного позже.</p>
                    <?php if ($selectedCategory): ?><a class="text-link" href="menu.php">Показать всё меню</a><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <article class="menu-product">
                            <div class="menu-product-image">
                                <?php if (!empty($product['image_path'])): ?>
                                    <img src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                                <?php else: ?>
                                    <div class="image-placeholder"><span>✿</span><small>BloomBag</small></div>
                                <?php endif; ?>
                            </div>
                            <div class="menu-product-info">
                                <span class="product-category"><?= e($product['category']) ?></span>
                                <h2><?= e($product['name']) ?></h2>
                                <?php if (!empty($product['description'])): ?>
                                    <p class="product-description"><?= nl2br(e($product['description'])) ?></p>
                                <?php endif; ?>
                                <div class="product-bottom">
                                    <strong class="product-price"><?= e(money($product['price'])) ?></strong>
                                    <a class="order-link" href="https://wa.me/<?= e($whatsapp) ?>?text=<?= rawurlencode('Здравствуйте! Хочу заказать: ' . $product['name']) ?>" target="_blank" rel="noopener noreferrer">Заказать ↗</a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="menu-cta">
            <div class="container menu-cta-inner">
                <div>
                    <p class="eyebrow">Есть вопросы?</p>
                    <h2>Поможем выбрать самое вкусное</h2>
                    <p>Напиши нам — расскажем о наличии и поможем оформить заказ.</p>
                </div>
                <a class="primary-button" href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer">Написать в WhatsApp</a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <a href="index.php" class="brand brand--footer">bloom<span>bag</span><small>.kz</small></a>
            <p>© <?= date('Y') ?> BloomBag. Свежая выпечка с любовью. г. Конаев.</p>
            <a href="tel:+77003366282">+7 (700) 336-62-82</a>
        </div>
    </footer>

    <button class="back-to-top" type="button" aria-label="Вернуться наверх">
        ⇱
    </button>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const button = document.querySelector('.back-to-top');

            if (!button) return;

            // Показываем кнопку после прокрутки 350px
            function toggleButton() {
                if (window.scrollY > 350) {
                    button.classList.add('is-visible');
                } else {
                    button.classList.remove('is-visible');
                }
            }

            window.addEventListener('scroll', toggleButton, {
                passive: true
            });

            // Возвращаемся наверх при нажатии
            button.addEventListener('click', function () {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            toggleButton();

        });
    </script>
</body>
</html>
