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
            <span class="section-tag" data-aos="fade-down">Privacy & Security</span>
            <h1 data-aos="fade-right">Политика конфиденциальности</h1>

            <div class="legal-content">
                <div class="policy-hero-card" data-aos="fade-up">
                    <p>
                        Политика конфиденциальности распространяется на персональные данные,
                        предоставляемые клиентами <strong><?= $domainTitle ?></strong>, как для оказания услуг по стратегическому консалтингу, так и для других взаимодействий в рамках нашей цифровой инфраструктуры.
                    </p>
                </div>

                <div class="policy-notice" data-aos="fade-up">
                    <p>
                        <strong><?= $domainTitle ?></strong> оставляет за собой право вносить изменения в положения Политики согласно законодательству ЕС. Предоставляя свои данные, вы даете полное согласие на их обработку способами, предусмотренными настоящим документом для обеспечения безопасности и качества экспертной поддержки.
                    </p>
                </div>

                <h2 data-aos="fade-up">Порядок сбора, хранения и уничтожения</h2>
                <div class="storage-info" data-aos="fade-up">
                    <div class="storage-item">
                        <i class="fas fa-history"></i>
                        <span>Срок хранения согласно регламентам ЕС</span>
                    </div>
                    <div class="storage-item">
                        <i class="fas fa-user-check"></i>
                        <span>Только при наличии вашего согласия</span>
                    </div>
                </div>
                <p data-aos="fade-up">
                    Для предотвращения утечки данных мы используем передовые методы шифрования и информационной защиты. Уничтожение или блокирование данных осуществляется по запросу клиента или при завершении целей сбора, необходимых для предоставления консультаций.
                </p>

                <div class="data-collection-grid">
                    <div class="data-box" data-aos="fade-up">
                        <h3><i class="fas fa-microchip"></i> Техническая информация</h3>
                        <ul>
                            <li>IP-адрес и лог доступа</li>
                            <li>Источники перехода на <strong><?= $fullDomain ?></strong></li>
                            <li>Данные браузера и глубина просмотра разделов</li>
                        </ul>
                    </div>
                    <div class="data-box" data-aos="fade-up" data-aos-delay="100">
                        <h3><i class="fas fa-id-card"></i> Персонализация</h3>
                        <ul>
                            <li>Имя пользователя / Организация</li>
                            <li>E-mail и контактный телефон</li>
                            <li>История запросов на аналитику и услуги</li>
                        </ul>
                    </div>
                </div>

                <h2 data-aos="fade-up">Цели обработки персональных данных</h2>
                <ul class="legal-list" data-aos="fade-up">
                    <li>Предоставление доступа к аналитическим материалам блога.</li>
                    <li>Учет предпочтений при разработке инновационных бизнес-стратегий.</li>
                    <li>Информирование о новых решениях, которые меняют правила игры.</li>
                    <li>Обеспечение оперативной экспертной связи по региону Италия.</li>
                </ul>

                <h2 data-aos="fade-up">Использование Cookies</h2>
                <p data-aos="fade-up">
                    Файлы cookie позволяют нам анализировать трафик и сохранять ваши предпочтения (например, настройки региона Италия), чтобы сделать использование платформы <strong><?= $fullDomain ?></strong> максимально эффективным. Вы всегда можете ограничить их использование в настройках своего браузера.
                </p>

                <div class="rights-block" data-aos="fade-up">
                    <h2>Ваши права</h2>
                    <p>
                        Если вы хотите актуализировать свои данные или отозвать согласие на их обработку, свяжитесь с экспертной командой <strong><?= $domainTitle ?></strong>:
                    </p>
                    <a href="mailto:solutions@<?= $fullDomain ?>" class="contact-btn">solutions@<?= $fullDomain ?></a>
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