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
            <span class="section-tag" data-aos="fade-down">Legal Agreement</span>
            <h1 data-aos="fade-right">Условия использования</h1>

            <div class="legal-content">
                <div class="policy-hero-card terms-accent" data-aos="fade-up">
                    <p>
                        Добро пожаловать на платформу <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                        представляют собой юридически обязывающий договор между вами (далее — «Пользователь») и <strong><?= $domainTitle ?></strong>.
                        Используя наш ресурс, вы подтверждаете свое полное согласие с данными Условиями в рамках законодательства Италии и ЕС.
                    </p>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>1. Предмет Соглашения</h2>
                    <p>
                        Компания предоставляет Пользователю доступ к материалам сайта
                        <strong><?= $fullDomain ?></strong>, включая: доступ к
                        инновационным стратегиям, аналитическим статьям в блоге, экспертным консультациям и другим инструментам 
                        развития бизнеса. Настоящее Соглашение регулирует все аспекты взаимодействия Пользователя с цифровой инфраструктурой платформы.
                    </p>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>2. Обязанности и права Пользователя</h2>
                    <p>При использовании платформы <strong><?= $domainTitle ?></strong> запрещается:</p>
                    <ul class="legal-list">
                        <li>Публиковать или передавать любую информацию, нарушающую законы о конфиденциальности или интеллектуальной собственности.</li>
                        <li>Предпринимать действия, направленные на дестабилизацию работы серверов или обход систем безопасности <strong><?= $domainTitle ?></strong>.</li>
                        <li>Использовать автоматизированные системы (скреперы, боты) для извлечения данных без письменного согласия.</li>
                        <li>Предоставлять ложные сведения при заполнении форм обратной связи для получения консультаций.</li>
                    </ul>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>3. Интеллектуальная собственность</h2>
                    <div class="property-block">
                        <i class="fas fa-copyright"></i>
                        <p>
                            Весь контент на <strong><?= $fullDomain ?></strong> (тексты, программный код, графические элементы, 3D-визуализации) является исключительной собственностью Компании. 
                            Вам предоставляется ограниченная лицензия для ознакомления в целях развития собственного проекта. Любое коммерческое копирование материалов запрещено.
                        </p>
                    </div>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>4. Ограничение ответственности</h2>
                    <div class="warning-block">
                        <p>
                            Материалы предоставляются по принципу <strong>«как есть» (as is)</strong>. Компания не несет ответственности за финансовые или операционные результаты, 
                            полученные Пользователем в ходе применения инновационных стратегий, описанных на <strong><?= $domainTitle ?></strong>.
                        </p>
                    </div>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>5. Заключительные положения</h2>
                    <p>
                        Мы оставляем за собой право обновлять данные Условия в любое время. Продолжение использования сайта после внесения изменений означает ваше согласие с ними. 
                        Все юридические споры рассматриваются в соответствии с применимым правом по месту регистрации Оператора в Риме, Италия.
                    </p>
                </div>

                <div class="contact-footer-policy" data-aos="fade-up">
                    <h2>Свяжитесь с нами</h2>
                    <p>Если у вас возникли вопросы, касающиеся соблюдения данных Условий, пожалуйста, используйте официальный канал связи:</p>
                    <a href="mailto:solutions@<?= $fullDomain ?>" class="policy-mail">solutions@<?= $fullDomain ?></a>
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