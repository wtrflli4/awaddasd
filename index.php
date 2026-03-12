<?php
session_start();
$page_title = 'Главная — Корочки.есть';
include 'includes/header.php';
?>

<div id="main-slider" class="slider-container">
    <div class="slider">
        <div class="slide">
            <img src="./images/slide1.jpg" alt="Программирование">
            <div class="slide-content">
                <h3>Программирование с нуля</h3>
                <p>Освойте востребованные языки — от основ до реальных проектов</p>
            </div>
        </div>
        <div class="slide">
            <img src="./images/slide2.jpg" alt="Веб-дизайн">
            <div class="slide-content">
                <h3>Веб-дизайн и разработка</h3>
                <p>Создавайте современные сайты и приложения</p>
            </div>
        </div>
        <div class="slide">
            <img src="./images/slide3.jpg" alt="Английский">
            <div class="slide-content">
                <h3>Английский для IT</h3>
                <p>Специализированные курсы для специалистов</p>
            </div>
        </div>
        <div class="slide">
            <img src="./images/slide4.jpg" alt="Аналитика">
            <div class="slide-content">
                <h3>Бизнес-аналитика</h3>
                <p>Анализ данных и принятие решений на основе фактов</p>
            </div>
        </div>
    </div>
    <button class="slider-btn prev"><i class="fas fa-chevron-left"></i></button>
    <button class="slider-btn next"><i class="fas fa-chevron-right"></i></button>
    <div class="slider-dots"></div>
</div>

<!-- Features -->
<div class="row mt-5 mb-4">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="feature-icon"><i class="fas fa-laptop-code"></i></div>
                <h5 class="card-title">Актуальные курсы</h5>
                <p class="card-text">Программы разработаны с учётом требований современного рынка труда</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="feature-icon"><i class="fas fa-clock-rotate-left"></i></div>
                <h5 class="card-title">Гибкий график</h5>
                <p class="card-text">Обучайтесь в удобное время, совмещая с работой или другой учёбой</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="feature-icon"><i class="fas fa-certificate"></i></div>
                <h5 class="card-title">Официальный документ</h5>
                <p class="card-text">Получите сертификат о прохождении курса, признанный работодателями</p>
            </div>
        </div>
    </div>
</div>

<!-- About / CTA -->
<div class="about-section mb-4">
    <div class="hero-badge"><i class="fas fa-star"></i> Образовательная платформа</div>
    <h2 class="display-heading" style="margin-bottom:14px;font-size:clamp(1.6rem,3vw,2.4rem);">
        Учитесь тому,<br>что нужно прямо сейчас
    </h2>
    <p style="max-width:560px;margin-bottom:32px;">
        Широкий выбор курсов для повышения квалификации и освоения новых профессий.
        Практические программы, гибкий формат, реальные результаты.
    </p>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <a href="register.php" class="btn btn-primary">
                <i class="fas fa-rocket"></i> Начать обучение
            </a>
            <a href="login.php" class="btn" style="background:rgba(255,255,255,.1);color:#fff;border:1px solid rgba(255,255,255,.18);">
                <i class="fas fa-arrow-right-to-bracket"></i> Войти
            </a>
        </div>
    <?php else: ?>
        <a href="new_application.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Подать заявку на курс
        </a>
    <?php endif; ?>
</div>

<script src="/3korochki/js/slider.js"></script>
<?php include 'includes/footer.php'; ?>
