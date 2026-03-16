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
            <span class="section-tag" data-aos="fade-down">Legal Notice</span>
            <div class="legal-header" data-aos="fade-right">
                <i class="fas fa-exclamation-triangle warning-icon"></i>
                <h1>Отказ от ответственности (Дисклеймер)</h1>
            </div>

            <div class="legal-content">
                <div class="legal-block" data-aos="fade-up">
                    <p>
                        <strong>Общая информация:</strong> Все материалы, аналитические статьи и сведения,
                        опубликованные на платформе <strong><?= $domainTitle ?></strong>, носят исключительно
                        информационно-ознакомительный характер. Они не являются и не должны
                        рассматриваться как профессиональный юридический, финансовый или инвестиционный совет. 
                        Контент не является публичной офертой в рамках законодательства Италии или стран ЕС.
                    </p>
                </div>

                <div class="legal-block" data-aos="fade-up">
                    <p>
                        <strong>Отсутствие гарантий:</strong> Команда <strong><?= $domainTitle ?></strong> прилагает все усилия для обеспечения точности данных, но не дает никаких гарантий
                        относительно полноты или актуальности представленной в блоге информации. 
                        Любые упоминания стратегий роста, инновационных методик или результатов наших партнеров 
                        не гарантируют аналогичных результатов для вашего бизнеса в будущем.
                    </p>
                </div>

                <div class="legal-block" data-aos="fade-up">
                    <p>
                        <strong>Ограничение ответственности:</strong> Администрация <strong><?= $fullDomain ?></strong>,
                        его владельцы и эксперты не несут ответственности за любые прямые или косвенные убытки, 
                        возникшие в результате принятия вами решений на основе контента данного ресурса. 
                        Применение предложенных методологий и использование передовой цифровой инфраструктуры 
                        осуществляется пользователем на его собственный страх и риск.
                    </p>
                </div>

                <div class="legal-block risk-warning" data-aos="fade-up">
                    <p>
                        <strong>Предупреждение о рисках:</strong> Любые инновационные преобразования и изменения бизнес-процессов 
                        сопряжены с определенным уровнем коммерческого риска. Перед внедрением решений, которые меняют правила игры, 
                        мы настоятельно рекомендуем провести глубокий внутренний аудит и проконсультироваться с 
                        независимыми специалистами в соответствующей области.
                    </p>
                </div>

                <div class="legal-block agreement" data-aos="fade-up">
                    <p>
                        <strong>Подтверждение пользователя:</strong> Используя платформу <strong><?= $domainTitle ?></strong>, 
                        вы подтверждаете, что действуете по собственной воле, полностью осознаете специфику 
                        рынка консалтинговых услуг и принимаете все условия данного отказа от ответственности.
                    </p>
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