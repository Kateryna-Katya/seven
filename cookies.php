<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> | Экспертный консалтинг</title>
    
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect x='20' y='20' width='60' height='60' rx='10' fill='none' stroke='%23888' stroke-width='8'/><path d='M30 50 L70 50 M50 30 L50 70' stroke='%23fff' stroke-width='8' stroke-linecap='round'/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-black text-white">

    <header class="header" id="header">
        <div class="container header__container">
            <a href="./#home" class="header__logo">
                <span class="logo__dot"></span>
                <?= $domainTitle ?>
            </a>
            
            <nav class="header__nav">
                <ul class="header__menu">
                    <li><a href="./#home" class="header__link">Главная</a></li>
                    <li><a href="./#strategies" class="header__link">Стратегии</a></li>
                    <li><a href="./#services" class="header__link">Услуги</a></li>
                    <li><a href="./#expertise" class="header__link">Экспертиза</a></li>
                    <li><a href="./#cases" class="header__link">Кейсы</a></li>
                </ul>
            </nav>

            <a href="./#contact" class="btn btn--outline header__btn">Связаться</a>

            <button class="burger" aria-label="Menu">
                <span></span>
            </button>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages">
        <div class="container">
            <span class="section-tag" data-aos="fade-down">Compliance</span>
            <h1 data-aos="fade-right">Политика использования файлов cookie</h1>

            <div class="legal-content">
                <p class="lead-text" data-aos="fade-up">
                    Добро пожаловать на <strong><?= $domainTitle ?></strong>! Чтобы улучшить ваш опыт
                    взаимодействия с нашим консалтинг-блогом, обеспечить его корректную работу и
                    анализировать активность пользователей, мы используем файлы cookie и
                    схожие технологии.
                </p>

                <h2 data-aos="fade-up">Что такое файлы cookie?</h2>
                <p data-aos="fade-up">
                    Файл cookie — это небольшой фрагмент данных (текстовый файл),
                    который веб-сайт сохраняет на вашем устройстве, когда вы его посещаете. 
                    Это позволяет платформе <strong><?= $domainTitle ?></strong> "помнить" ваши действия 
                    и предпочтения (например, выбор языка, настройки региона Италия и другие параметры) 
                    в течение определенного времени.
                </p>

                <h2 data-aos="fade-up">Какие типы файлов cookie мы используем?</h2>
                <p data-aos="fade-up">
                    Мы классифицируем файлы cookie, используемые на сайте <strong><?= $fullDomain ?></strong>, по
                    следующим категориям:
                </p>
                <ul class="legal-list" data-aos="fade-up">
                    <li>
                        <strong>Строго необходимые:</strong> Критически важны для функционирования. Позволяют безопасно перемещаться по разделам <strong><?= $domainTitle ?></strong>.
                    </li>
                    <li>
                        <strong>Аналитические:</strong> Сбор анонимной информации о том, как посетители взаимодействуют с нашими аналитическими материалами.
                    </li>
                    <li>
                        <strong>Функциональные:</strong> Позволяют запоминать ваш выбор для более персонализированного опыта в рамках блога.
                    </li>
                    <li>
                        <strong>Маркетинговые:</strong> Используются для предоставления информации о решениях, соответствующих вашим интересам в сфере инноваций.
                    </li>
                </ul>

                <h2 data-aos="fade-up">Зачем мы используем файлы cookie?</h2>
                <ul class="legal-list" data-aos="fade-up">
                    <li>Обеспечение стабильной и безопасной работы цифровой инфраструктуры.</li>
                    <li>Анализ пользовательского поведения для оптимизации консалтинговых стратегий.</li>
                    <li>Персонализация контента для пользователей в Италии и странах ЕС.</li>
                    <li>Предоставление релевантной информации о передовых технологиях.</li>
                </ul>

                <h2 data-aos="fade-up">Ваш выбор и управление</h2>
                <p data-aos="fade-up">
                    Вы имеете полный контроль над файлами cookie. Вы можете в любой момент изменить свои настройки 
                    в браузере или через наш Cookie-попап. Обратите внимание: отключение строго необходимых cookie 
                    может привести к некорректной работе интерактивных элементов (например, 3D-визуализаций).
                </p>

                <h2 data-aos="fade-up">Файлы cookie третьих сторон</h2>
                <p data-aos="fade-up">
                    На некоторых страницах мы используем внешние сервисы, такие как библиотеки визуализации (например, <strong>Three.js</strong> или <strong>GSAP</strong>) и инструменты аналитики. Эти сервисы могут устанавливать собственные cookie.
                </p>

                <div class="contact-info-block" data-aos="fade-up">
                    <h2>Контактная информация</h2>
                    <p>
                        Если у вас возникли вопросы касательно политики cookie на <strong><?= $domainTitle ?></strong>, свяжитесь с нами:
                    </p>
                    <ul class="contact-data">
                        <li><strong>Email:</strong> <a href="mailto:solutions@<?= $fullDomain ?>">solutions@<?= $fullDomain ?></a></li>
                        <li><strong>Телефон:</strong> <a href="tel:+390697639143">+39 06 97639143</a></li>
                        <li><strong>Адрес:</strong> Via dei Condotti, 10, 00187 Roma RM, Italy</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__col">
                <a href="./#home" class="footer__logo"><?= $domainTitle ?></a>
                <p class="footer__tagline">Инновационные стратегии для переосмысления вашего подхода к развитию.</p>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Навигация</h4>
                <ul class="footer__list">
                    <li><a href="./#home">Главная</a></li>
                    <li><a href="./#strategies">Стратегии</a></li>
                    <li><a href="./#services">Услуги</a></li>
                    <li><a href="./#cases">Кейсы</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Документы</h4>
                <ul class="footer__list">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Контакты</h4>
                <ul class="footer__contacts">
                    <li><a href="tel:+390697639143">+39 06 97639143</a></li>
                    <li><a href="mailto:solutions@<?= $fullDomain ?>">solutions@<?= $fullDomain ?></a></li>
                    <li><address>Via dei Condotti, 10, 00187 Roma RM, Italy</address></li>
                </ul>
            </div>
        </div>
        <div class="container footer__bottom">
            <p>&copy; <?= date('Y') ?> <?= $domainTitle ?>. Все права защищены.</p>
        </div>
    </footer>
    <div class="mobile-menu" id="mobile-menu">
        <nav class="mobile-menu__nav">
            <a href="./#home" class="mobile-link">Главная</a>
            <a href="./#strategies" class="mobile-link">Стратегии</a>
            <a href="./#services" class="mobile-link">Услуги</a>
            <a href="./#expertise" class="mobile-link">Экспертиза</a>
            <a href="./#blog" class="mobile-link">Блог</a>
            <a href="./#contact" class="mobile-link">Связаться</a>
        </nav>
    </div>
    
    <div id="cookie-popup" class="cookie-popup">
        <div class="cookie-popup__content">
            <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.</p>
            <button id="cookie-accept" class="btn btn--outline btn--small">Принять</button>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r134/three.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="script.js"></script>
</body>
</html>