<?php
require __DIR__ . '/includes/bootstrap.php';

// Главная показывает три первых активных товара из той же базы, что и menu.php.
$homeProducts = db()->query(
    'SELECT id, name, category, description, price, image_path
     FROM products
     WHERE is_active = 1
     ORDER BY sort_order ASC, created_at DESC, id DESC
     LIMIT 3'
)->fetchAll();

$config = require __DIR__ . '/includes/config.php';
$whatsapp = preg_replace('/\D+/', '', (string)($config['app']['whatsapp'] ?? '77003366282'));
$individualMessage = rawurlencode('Здравствуйте! У меня индивидуальный заказ');
$wholesaleMessage = rawurlencode('Здравствуйте! Меня интересуют оптовые условия сотрудничества.');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BloomBag — Свежая выпечка</title>
    <meta name="description" content="BloomBag — свежая выпечка, десерты и ароматная сдоба каждый день в городе Конаев.">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- ШАПКА САЙТА -->
    <header class="header">
        <div class="container header__inner">
            <a href="index.php" class="logo">bloom<span>bag</span><small>.kz</small></a>

            <nav class="navigation" aria-label="Основная навигация">
                <ul class="navigation__list">
                    <li><a href="#home">Главная</a></li>
                    <li><a href="menu.php">Меню</a></li>
                    <li><a href="#about">О нас</a></li>
                    <li><a href="#contacts">Контакты</a></li>
                </ul>
            </nav>

            <a href="tel:+77003366282" class="header__phone">+7 (700) 336-62-82</a>
        </div>
    </header>

    <main>
        <!-- ГЛАВНЫЙ ЭКРАН -->
        <section class="hero" id="home">
            <div class="container hero__inner">
                <div class="hero__content">
                    <span class="subtitle">С любовью из нашей пекарни</span>
                    <h1>Маленькое удовольствие <span>каждый день</span> г. Конаев</h1>
                    <p class="hero__description">
                        Свежая выпечка, ароматные круассаны и десерты,
                        которые делают день немного слаще.
                    </p>
                    <div class="hero__buttons">
                        <a href="#catalog" class="button button--primary">Смотреть меню</a>
                        <a href="#about" class="button button--light">О нашей пекарне</a>
                    </div>
                    <div class="hero__note"><span>✦</span> Готовим с заботой каждый день</div>
                </div>

                <div class="hero__image">
                    <img
                        src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&amp;fit=crop&amp;w=1200&amp;q=85"
                        alt="Свежие румяные круассаны">
                    <div class="hero__label">
                        <span>Свежая выпечка</span>
                        <strong>Каждый день</strong>
                    </div>
                </div>
            </div>
        </section>

        <!-- КАТАЛОГ: ТОВАРЫ ПОДГРУЖАЮТСЯ ИЗ MYSQL -->
        <section class="catalog section" id="catalog">
            <div class="container">
                <div class="section-heading">
                    <span class="subtitle">Наш ассортимент</span>
                    <h2>Что-то вкусное для тебя</h2>
                    <p>Выбирай любимые лакомства из нашей коллекции.</p>
                </div>

                <?php if ($homeProducts): ?>
                    <div class="products">
                        <?php foreach ($homeProducts as $product): ?>
                            <article class="product">
                                <div class="product__image">
                                    <?php if (!empty($product['image_path'])): ?>
                                        <img src="<?= e($product['image_path']) ?>" alt="<?= e($product['name']) ?>" loading="lazy">
                                    <?php else: ?>
                                        <div class="product__placeholder"><span>✿</span><small>BloomBag</small></div>
                                    <?php endif; ?>
                                </div>
                                <div class="product__info">
                                    <?php if (!empty($product['category'])): ?>
                                        <span class="product__category"><?= e($product['category']) ?></span>
                                    <?php endif; ?>
                                    <h3><?= e($product['name']) ?></h3>
                                    <?php if (!empty($product['description'])): ?>
                                        <p><?= e($product['description']) ?></p>
                                    <?php endif; ?>
                                    <span class="product__price"><?= e(money($product['price'])) ?></span>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="catalog-empty">
                        <p>Скоро здесь появятся наши вкусности.</p>
                    </div>
                <?php endif; ?>

                <a href="menu.php" class="button button--primary catalog__button">Показать ещё »</a>

                <div class="individual">
                    Есть особые пожелания?
                    <a href="https://wa.me/<?= e($whatsapp) ?>?text=<?= e($individualMessage) ?>" target="_blank" rel="noopener noreferrer">
                        Закажите индивидуально ⁞ WhatsApp
                    </a>
                </div>

                <div class="wholesale">
                    <a href="https://wa.me/<?= e($whatsapp) ?>?text=<?= e($wholesaleMessage) ?>" target="_blank" rel="noopener noreferrer">
                        Оптовые заказы — вопросы и предложения
                    </a>
                </div>
            </div>
        </section>

        <!-- О ПЕКАРНЕ -->
        <section class="about section" id="about">
            <div class="container about__inner">
                <div class="about__image">
                    <img
                        src="https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&amp;fit=crop&amp;w=1000&amp;q=85"
                        alt="Свежая выпечка нашей пекарни" loading="lazy">
                </div>
                <div class="about__content">
                    <span class="subtitle">Немного о нас</span>
                    <h2>Вкус, который создаёт настроение</h2>
                    <p>BloomBag — место, где аромат свежей выпечки встречается с любовью.</p>
                    <p>
                        Мы верим, что маленькие радости делают жизнь прекраснее.
                        Поэтому создаём вкусную выпечку, чтобы каждый твой день
                        начинался с улыбки.
                    </p>
                    <a href="#contacts" class="button button--primary">Связаться с нами</a>
                </div>
            </div>
        </section>

        <!-- КОНТАКТЫ -->
        <section class="contacts section" id="contacts">
            <div class="container contacts__inner">
                <div>
                    <span class="subtitle">Мы на связи</span>
                    <h2>Будем рады твоему заказу!</h2>
                    <p>Свяжись с нами, чтобы узнать подробнее о меню и доставке.</p>
                </div>
                <a href="https://wa.me/<?= e($whatsapp) ?>" target="_blank" rel="noopener noreferrer" class="button button--primary">
                    Написать в WhatsApp
                </a>
            </div>
        </section>
    </main>

    <!-- ПОДВАЛ -->
    <footer class="footer">
        <div class="container footer__inner">
            <a href="index.php" class="logo logo--footer">bloom<span>bag</span><small>.kz</small></a>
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
