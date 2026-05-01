<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title>Know Vantage | منصة تعلم إنجليزية احترافية</title>

<!-- Bootstrap 5 + Font Awesome + Google Fonts -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">

<style>
:root {
    --main: #070D82;
    --light: #A6C5D7;
    --bg: #A6C5D7;
    --main-dark: #050a5c;
    --yellow: #FFC107;
    --glow: rgba(7,13,130,0.3);
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', 'Tajawal', sans-serif;
    background: var(--bg);
    color: #1e293b;
    overflow-x: hidden;
    scroll-behavior: smooth;
}

/* ========== مؤشر التمرير ========== */
.progress-bar {
    position: fixed;
    top: 0;
    left: 0;
    width: 0%;
    height: 4px;
    background: linear-gradient(90deg, var(--yellow), var(--main));
    z-index: 2000;
    transition: width 0.1s ease;
    box-shadow: 0 0 6px var(--yellow);
}

*:focus-visible {
    outline: 2px solid var(--main);
    outline-offset: 3px;
    border-radius: 8px;
}

/* ========== جزيئات الخلفية ========== */
.particles-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
    overflow: hidden;
}
.particle {
    position: absolute;
    border-radius: 50%;
    animation: floatParticle linear infinite;
    box-shadow: 0 0 4px currentColor;
}
@keyframes floatParticle {
    0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
    20% { opacity: 0.7; }
    80% { opacity: 0.7; }
    100% { transform: translateY(-20vh) rotate(360deg); opacity: 0; }
}

/* ========== زر العودة للأعلى ========== */
.scroll-top-btn {
    position: fixed;
    bottom: 30px;
    left: 30px;
    width: 50px;
    height: 50px;
    background: var(--main);
    color: white;
    border-radius: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 1050;
    box-shadow: 0 4px 15px rgba(7,13,130,0.4);
    transition: all 0.3s ease;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    border: 1px solid rgba(255,255,255,0.3);
}
.scroll-top-btn.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}
.scroll-top-btn:hover {
    background: var(--main-dark);
    transform: scale(1.08);
}
.scroll-top-btn i {
    font-size: 1.4rem;
    animation: bounceUp 1.5s infinite;
}
@keyframes bounceUp {
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-4px);}
}

/* ========== النافبار ========== */
.creative-nav {
    position: fixed;
    top: 20px;
    left: 0;
    right: 0;
    width: 90%;
    max-width: 1300px;
    margin: 0 auto;
    background: rgba(255,255,255,0.85);
    backdrop-filter: blur(16px);
    border-radius: 80px;
    box-shadow: 0 8px 32px rgba(7,13,130,0.08), 0 0 0 1px rgba(166,197,215,0.3);
    z-index: 1050;
    padding: 0.4rem 1.2rem;
}
.creative-nav .container-fluid {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
}
.nav-brand { display: none; }
.nav-links {
    display: flex;
    gap: 0.8rem;
    list-style: none;
    margin: 0;
    padding: 0;
}
.nav-links li a {
    text-decoration: none;
    font-weight: 600;
    color: #1e2a47;
    padding: 8px 16px;
    border-radius: 40px;
    transition: all 0.2s;
    font-size: 0.95rem;
    display: flex;
    align-items: center;
    gap: 6px;
}
.nav-links li a i { font-size: 0.9rem; color: var(--main); }
.nav-links li a:hover {
    background: rgba(7,13,130,0.08);
    color: var(--main);
    transform: translateY(-2px);
}
.nav-actions {
    display: flex;
    gap: 15px;
    align-items: center;
}
.btn-glow {
    background: var(--main);
    color: white;
    border-radius: 40px;
    padding: 8px 22px;
    font-weight: 700;
    font-size: 0.85rem;
    text-decoration: none;
    transition: 0.25s;
    box-shadow: 0 4px 10px rgba(7,13,130,0.3);
    border: 1px solid rgba(255,255,255,0.2);
    position: relative;
    overflow: hidden;
}
.btn-glow:hover {
    background: var(--main-dark);
    transform: scale(1.02);
}
.btn-glow::after, .btn-outline-glass::after, .cta-btn::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    border-radius: 50%;
    background: rgba(255,255,255,0.3);
    transform: translate(-50%,-50%);
    transition: width 0.4s, height 0.4s;
    pointer-events: none;
}
.btn-glow:active::after, .btn-outline-glass:active::after, .cta-btn:active::after {
    width: 200px;
    height: 200px;
    opacity: 0;
    transition: 0s;
}
.btn-outline-glass {
    background: transparent;
    border: 1.5px solid var(--main);
    color: var(--main);
    border-radius: 40px;
    padding: 8px 20px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.2s;
    position: relative;
    overflow: hidden;
}
.btn-outline-glass:hover {
    background: var(--main);
    color: white;
}
.navbar-toggler-custom {
    background: transparent;
    border: none;
    font-size: 1.7rem;
    color: var(--main);
    cursor: pointer;
    display: none;
}
.language-switcher {
    display: flex;
    gap: 8px;
}
.lang-link {
    text-decoration: none;
    font-weight: 600;
    color: #1e2a47;
    background: rgba(255,255,255,0.2);
    padding: 6px 12px;
    border-radius: 40px;
    font-size: 0.8rem;
    display: flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
}
.lang-link.active {
    background: var(--main);
    color: white;
}
.lang-link:hover {
    background: var(--main);
    color: white;
}
@media (max-width: 992px) {
    .creative-nav { width: 95%; top: 15px; padding: 0.4rem 1rem; }
    .navbar-toggler-custom { display: block; }
    .nav-links {
        position: fixed;
        top: 85px;
        left: 5%;
        right: 5%;
        background: rgba(255,255,255,0.98);
        backdrop-filter: blur(20px);
        flex-direction: column;
        border-radius: 30px;
        padding: 20px;
        transform: translateY(-150%);
        opacity: 0;
        transition: 0.3s;
        z-index: 1040;
        border: 1px solid rgba(7,13,130,0.2);
    }
    .nav-links.show { transform: translateY(0); opacity: 1; }
    .language-switcher { margin-top: 5px; }
}

/* ========== اللوغو المستقل ========== */
.logo-independent {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1100;
    transition: all 0.3s ease;
}
.logo-independent img {
    height: 130px;
    width: auto;
    filter: drop-shadow(0 0 12px rgba(7,13,130,0.7)) drop-shadow(0 0 8px rgba(166,197,215,0.8));
    transition: all 0.3s ease;
    border-radius: 20px;
}
.logo-independent:hover { transform: scale(1.05); }
.logo-independent:hover img { filter: drop-shadow(0 0 22px rgba(7,13,130,0.9)) drop-shadow(0 0 12px var(--light)); }
@media (max-width: 992px) { .logo-independent img { height: 90px; } }

/* ========== سلايدر الهيرو ========== */
.hero-slider {
    position: relative;
    z-index: 2;
}
.carousel-item {
    height: 100vh;
    min-height: 650px;
}
.carousel-item img {
    object-fit: cover;
    height: 100%;
    width: 100%;
}
.carousel-item::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0,0,0,0.65), rgba(0,0,0,0.4));
    z-index: 1;
}
.hero-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    color: white;
    z-index: 2;
    width: 100%;
    padding: 0 20px;
}
.hero-content h1 {
    font-weight: 800;
    font-size: 4.2rem;
    background: linear-gradient(135deg, #ffffff 0%, var(--light) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    text-shadow: 0 2px 15px rgba(0,0,0,0.2);
    letter-spacing: -0.5px;
    display: inline-block;
    position: relative;
    animation: gentleFloat 3s ease-in-out infinite;
    margin-bottom: 0.5rem;
    font-family: 'Inter', 'Tajawal', sans-serif;
}
@keyframes gentleFloat {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-6px); }
    100% { transform: translateY(0px); }
}
.hero-content h1::after {
    content: '';
    position: absolute;
    bottom: -12px;
    left: 50%;
    transform: translateX(-50%);
    width: 80px;
    height: 4px;
    background: linear-gradient(90deg, var(--yellow), var(--main), var(--light));
    border-radius: 4px;
    transition: width 0.4s ease, background 0.3s;
}
.hero-content h1:hover::after {
    width: 160px;
    background: linear-gradient(90deg, var(--light), var(--yellow), var(--main));
}
.hero-content p {
    font-size: 1.4rem;
    margin-top: 1.5rem;
}
.cta-btn {
    background: white;
    color: var(--main);
    border-radius: 60px;
    padding: 12px 34px;
    font-weight: 700;
    text-decoration: none;
    display: inline-block;
    margin-top: 25px;
    transition: 0.2s;
    position: relative;
    overflow: hidden;
}
.cta-btn:hover { transform: scale(1.02); background: #f8f9fa; }
.carousel-control-prev, .carousel-control-next {
    width: 5%;
    opacity: 0.7;
}
.carousel-control-prev:hover, .carousel-control-next:hover { opacity: 1; }
.carousel-indicators button {
    background-color: var(--light);
    width: 10px;
    height: 10px;
    border-radius: 50%;
    margin: 0 6px;
}
.carousel-indicators button.active { background-color: var(--yellow); }

/* ========== بقية الأقسام (بدون تغيير) ========== */
.trust-card {
    background: white;
    border-radius: 60px;
    padding: 18px 35px;
    max-width: 620px;
    margin: -50px auto 0;
    text-align: center;
    box-shadow: 0 0 15px rgba(7,13,130,0.2), 0 0 0 1px rgba(166,197,215,0.3);
    animation: softPulse 3s infinite;
    z-index: 3;
    position: relative;
}
@keyframes softPulse {
    0% { box-shadow: 0 0 8px rgba(7,13,130,0.2); }
    50% { box-shadow: 0 0 22px rgba(7,13,130,0.4), 0 0 6px var(--light); }
    100% { box-shadow: 0 0 8px rgba(7,13,130,0.2); }
}
.trust-stats {
    display: flex;
    justify-content: center;
    gap: 2rem;
    flex-wrap: wrap;
}
.stat-item { display: flex; align-items: center; gap: 12px; }
.stat-icon {
    background: var(--bg);
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--main);
    font-size: 1.5rem;
}
.stat-number { font-size: 1.6rem; font-weight: 800; color: var(--main); }

.section-with-bg {
    position: relative;
    background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format');
    background-size: cover;
    background-attachment: fixed;
    background-position: center 40%;
    padding: 60px 0;
    z-index: 2;
}
.section-with-bg::before {
    content: "";
    position: absolute;
    top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(246,247,255,0.88);
    pointer-events: none;
    z-index: 1;
}
.section-with-bg .container { position: relative; z-index: 2; }

.feature-card, .course-card {
    background: rgba(255,255,255,0.95);
    border-radius: 28px;
    padding: 1.8rem;
    text-align: center;
    margin-bottom: 20px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
    backdrop-filter: blur(2px);
    transition: all 0.3s ease;
    border: 2px solid rgba(166,197,215,0.6);
}
.feature-card:hover, .course-card:hover {
    border: 3px solid var(--main);
    transform: translateY(-12px) scale(1.02);
    background: white;
}
.course-card:hover {
    transform: rotateX(3deg) rotateY(-3deg) translateY(-8px);
}
.feature-card:hover .feature-icon, .course-card:hover i:first-of-type {
    animation: gentlePulse 0.6s ease;
}
@keyframes gentlePulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.08); text-shadow: 0 0 8px var(--main); }
    100% { transform: scale(1); }
}
.feature-card, .course-card {
    opacity: 0;
    transform: translateY(30px);
    animation: fadeInUp 0.6s forwards;
}
.feature-card:nth-child(1) { animation-delay: 0.1s; }
.feature-card:nth-child(2) { animation-delay: 0.2s; }
.feature-card:nth-child(3) { animation-delay: 0.3s; }
.course-card:nth-child(1) { animation-delay: 0.4s; }
.course-card:nth-child(2) { animation-delay: 0.5s; }
.course-card:nth-child(3) { animation-delay: 0.6s; }
@keyframes fadeInUp {
    to { opacity: 1; transform: translateY(0); }
}

.countdown-section {
    background: linear-gradient(135deg, var(--main), var(--light));
    border-radius: 55px;
    padding: 2rem;
    margin: 40px auto;
    max-width: 900px;
    text-align: center;
    box-shadow: 0 20px 35px rgba(0,0,0,0.2);
    transition: all 0.4s ease;
    position: relative;
    overflow: hidden;
}
.countdown-section:hover {
    transform: translateY(-5px);
    box-shadow: 0 30px 45px rgba(7,13,130,0.4);
}
.countdown-section::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
    opacity: 0;
    transition: opacity 0.6s;
    pointer-events: none;
}
.countdown-section:hover::before { opacity: 1; }
.countdown-title {
    font-size: 1.9rem;
    font-weight: 800;
    margin-bottom: 1rem;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
}
.countdown-title i { font-size: 2.2rem; animation: bounceIcon 2s infinite; }
@keyframes bounceIcon {
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-5px);}
}
.countdown-box {
    display: flex;
    justify-content: center;
    gap: 25px;
    flex-wrap: wrap;
}
.countdown-item {
    background: rgba(255,255,255,0.2);
    backdrop-filter: blur(12px);
    border-radius: 30px;
    padding: 15px 24px;
    min-width: 100px;
    text-align: center;
    border: 1px solid rgba(255,255,255,0.4);
    transition: all 0.3s ease;
}
.countdown-item:hover {
    transform: scale(1.05);
    background: rgba(255,255,255,0.3);
}
.countdown-number {
    font-size: 3rem;
    font-weight: 900;
    color: white;
    line-height: 1.1;
}
.countdown-label {
    font-size: 0.9rem;
    opacity: 0.95;
    margin-top: 6px;
}
.countdown-note {
    margin-top: 1.2rem;
    background: rgba(0,0,0,0.15);
    display: inline-block;
    padding: 6px 18px;
    border-radius: 40px;
    backdrop-filter: blur(4px);
}
@media (max-width: 768px) {
    .countdown-section { padding: 1.5rem; max-width: 95%; }
    .countdown-box { gap: 12px; }
    .countdown-item { min-width: 70px; padding: 10px 12px; }
    .countdown-number { font-size: 2rem; }
    .countdown-title { font-size: 1.3rem; }
}

.footer-modern {
    background: linear-gradient(135deg, var(--main), var(--light));
    color: white;
    padding-top: 3rem;
    border-radius: 40px 40px 0 0;
    margin-top: 60px;
}
.footer-logo {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 1rem;
}
.footer-logo .logo-icon-small {
    background: white;
    width: 45px;
    height: 45px;
    border-radius: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--main);
    font-size: 1.6rem;
}
.footer-logo h4 {
    font-weight: 800;
    font-size: 1.7rem;
    background: linear-gradient(135deg, #fff, var(--light));
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
}
.footer-desc { font-size: 0.9rem; opacity: 0.9; }
.footer-links h6, .footer-newsletter h6 {
    font-weight: 700;
    margin-bottom: 1.2rem;
    position: relative;
    display: inline-block;
}
.footer-links h6:after {
    content: '';
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 35px;
    height: 3px;
    background: white;
    border-radius: 3px;
}
.footer-links ul { list-style: none; padding: 0; }
.footer-links ul li { margin-bottom: 0.6rem; }
.footer-links ul li a {
    color: white;
    text-decoration: none;
    transition: 0.2s;
    font-size: 0.9rem;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.footer-links ul li a:hover { color: #f0f0f0; transform: translateX(-4px); }
.social-icons {
    display: flex;
    gap: 15px;
    margin-top: 1.5rem;
}
.social-icons a {
    background: rgba(255,255,255,0.2);
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: 0.2s;
}
.social-icons a i { color: white; }
.social-icons a:hover {
    background: white;
}
.social-icons a:hover i { color: var(--main); }
.newsletter-form {
    display: flex;
    gap: 8px;
    margin-top: 1rem;
}
.newsletter-form input {
    background: rgba(255,255,255,0.2);
    border: none;
    border-radius: 50px;
    padding: 10px 18px;
    color: white;
    width: 70%;
}
.newsletter-form input::placeholder { color: rgba(255,255,255,0.7); }
.newsletter-form button {
    background: white;
    border: none;
    border-radius: 50px;
    padding: 0 18px;
    color: var(--main);
    font-weight: 700;
    transition: 0.2s;
}
.newsletter-form button:hover { background: #f0f0f0; transform: scale(0.98); }
.footer-bottom {
    border-top: 1px solid rgba(255,255,255,0.2);
    margin-top: 2rem;
    padding: 1.2rem 0;
    text-align: center;
    font-size: 0.8rem;
    color: rgba(255,255,255,0.9);
}
</style>
</head>
<body>

<div class="progress-bar" id="progressBar"></div>
<div class="particles-bg" id="particlesBg"></div>

<a href="{{ url('/') }}" class="logo-independent" aria-label="الرئيسية - شعار المنصة">
    <img src="{{ asset('images/logo.png') }}" alt="شعار المنصة" loading="lazy">
</a>

<nav class="creative-nav" aria-label="القائمة الرئيسية">
    <div class="container-fluid">
        <a class="nav-brand" style="display: none;"></a>
        <button class="navbar-toggler-custom" id="navToggler" aria-label="فتح القائمة"><i class="fas fa-bars-staggered"></i></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="{{ route('welcome') }}"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="#features"><i class="fas fa-star"></i> المميزات</a></li>
            <li><a href="{{ route('courses.index') }}"><i class="fas fa-book"></i> الدورات</a></li>
            <li><a href="#contact"><i class="fas fa-headset"></i> الدعم</a></li>
        </ul>
        <div class="nav-actions">
            <div class="language-switcher">
                <a href="#" class="lang-link active"><i class="fas fa-globe"></i> English</a>
                <a href="#" class="lang-link"><i class="fas fa-language"></i> العربية</a>
            </div>
            <a href="{{ route('login') }}" class="btn-outline-glass" aria-label="تسجيل الدخول"><i class="fas fa-user"></i> دخول</a>
            <a href="{{ route('register') }}" class="btn-glow" aria-label="إنشاء حساب جديد"><i class="fas fa-graduation-cap"></i> ابدأ مجاناً</a>
        </div>
    </div>
</nav>

<!-- Hero Slider ثابت يعمل -->
<div class="hero-slider">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=2070&auto=format" alt="Graduation cap">
                <div class="hero-content">
                    <h1>know vantage</h1>
                    <p>Interactive lessons, smart learning paths, and a supportive community.</p>
                    <a href="#" class="cta-btn">Explore Now <i class="fas fa-arrow-left me-1"></i></a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=2070&auto=format" alt="Student learning">
                <div class="hero-content">
                    <h1>know vantage</h1>
                    <p>Interactive lessons, smart learning paths, and a supportive community.</p>
                    <a href="#" class="cta-btn">Explore Now <i class="fas fa-arrow-left me-1"></i></a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=2071&auto=format" alt="Group of students">
                <div class="hero-content">
                    <h1>know vantage</h1>
                    <p>Interactive lessons, smart learning paths, and a supportive community.</p>
                    <a href="#" class="cta-btn">Explore Now <i class="fas fa-arrow-left me-1"></i></a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=2070&auto=format" alt="Certificate">
                <div class="hero-content">
                    <h1>know vantage</h1>
                    <p>Interactive lessons, smart learning paths, and a supportive community.</p>
                    <a href="#" class="cta-btn">Explore Now <i class="fas fa-arrow-left me-1"></i></a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</div>

<div style="display: flex; justify-content: center; margin-top: -45px;">
    <div class="trust-card">
        <div class="trust-stats">
            <div class="stat-item"><div class="stat-icon"><i class="fas fa-users"></i></div><div class="stat-text"><div class="stat-number">١,٢٠٠+</div><div class="stat-label">طلاب نشطين</div></div></div>
            <div class="stat-item"><div class="stat-icon"><i class="fas fa-layer-group"></i></div><div class="stat-text"><div class="stat-number">٥٠+</div><div class="stat-label">دورة متكاملة</div></div></div>
            <div class="stat-item"><div class="stat-icon"><i class="fas fa-chart-simple"></i></div><div class="stat-text"><div class="stat-number">٩٨%</div><div class="stat-label">معدل نجاح</div></div></div>
        </div>
    </div>
</div>

<div class="section-with-bg" id="features">
    <div class="container py-5">
        <div class="text-center mb-4"><h2 style="color:var(--main-dark); font-weight:800;">Why Choose Us?</h2></div>
        <div class="row g-4">
            <div class="col-md-4"><div class="feature-card"><i class="fas fa-play-circle fa-3x" style="color:var(--main);"></i><h5 class="mt-3">Interactive Videos</h5><p>Engaging lessons with instant exercises</p></div></div>
            <div class="col-md-4"><div class="feature-card"><i class="fas fa-chart-line fa-3x" style="color:var(--main);"></i><h5 class="mt-3">Real-time Progress</h5><p>Detailed reports to track your improvement</p></div></div>
            <div class="col-md-4"><div class="feature-card"><i class="fas fa-certificate fa-3x" style="color:var(--main);"></i><h5 class="mt-3">Verified Certificates</h5><p>Add to your professional profile</p></div></div>
        </div>
    </div>
</div>

<div class="section-with-bg" id="courses" style="padding-top: 0;">
    <div class="container py-5">
        <h3 class="text-center mb-4" style="color:var(--main-dark); font-weight:800;">Top Courses</h3>
        <div class="row g-4">
            <div class="col-md-4"><div class="course-card"><i class="fas fa-spell-check fa-2x"></i><h5>Advanced Grammar</h5><p>Complete coverage of all grammar rules</p><a href="#" class="btn btn-sm rounded-pill mt-2" style="background:var(--light); color:var(--main-dark);" aria-label="Enroll in Grammar course">Enroll</a></div></div>
            <div class="col-md-4"><div class="course-card"><i class="fas fa-comments fa-2x"></i><h5>Real Conversations</h5><p>Training for daily life situations</p><a href="#" class="btn btn-sm rounded-pill mt-2" style="background:var(--light); color:var(--main-dark);" aria-label="Enroll in Conversations course">Enroll</a></div></div>
            <div class="col-md-4"><div class="course-card"><i class="fas fa-podcast fa-2x"></i><h5>Intensive Listening</h5><p>Understand different accents easily</p><a href="#" class="btn btn-sm rounded-pill mt-2" style="background:var(--light); color:var(--main-dark);" aria-label="Enroll in Listening course">Enroll</a></div></div>
        </div>
    </div>
</div>

<div class="container">
    <div class="countdown-section">
        <div class="countdown-title">
            <i class="fas fa-graduation-cap"></i> 
            "Fluency in 30 Days" Course Coming Soon
            <i class="fas fa-star-of-life"></i>
        </div>
        <div class="countdown-box">
            <div class="countdown-item"><div class="countdown-number" id="days">00</div><div class="countdown-label">Days</div></div>
            <div class="countdown-item"><div class="countdown-number" id="hours">00</div><div class="countdown-label">Hours</div></div>
            <div class="countdown-item"><div class="countdown-number" id="minutes">00</div><div class="countdown-label">Minutes</div></div>
            <div class="countdown-item"><div class="countdown-number" id="seconds">00</div><div class="countdown-label">Seconds</div></div>
        </div>
        <div class="countdown-note">
            <i class="fas fa-gift"></i> Subscribe now to get 30% off at launch!
        </div>
    </div>
</div>

<footer class="footer-modern" id="contact">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-4 col-md-6">
                <div class="footer-logo">
                    <div class="logo-icon-small"><i class="fas fa-gem"></i></div>
                    <h4>Know Vantage</h4>
                </div>
                <p class="footer-desc">An innovative educational platform to help you master English with confidence.</p>
                <div class="social-icons">
                    <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-links"><h6>Discover</h6><ul><li><a href="#"><i class="fas fa-angle-left"></i> Home</a></li><li><a href="#features"><i class="fas fa-angle-left"></i> Features</a></li><li><a href="#courses"><i class="fas fa-angle-left"></i> Courses</a></li></ul></div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-links"><h6>Support</h6><ul><li><a href="#"><i class="fas fa-angle-left"></i> FAQ</a></li><li><a href="#"><i class="fas fa-angle-left"></i> Contact Us</a></li><li><a href="{{ route('privacy') }}"><i class="fas fa-angle-left"></i> Privacy Policy</a></li></ul></div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="footer-newsletter"><h6>Newsletter</h6><p class="small opacity-75">Latest lessons and offers.</p><div class="newsletter-form"><input type="email" placeholder="Your email" aria-label="Email address"><button aria-label="Subscribe"><i class="fas fa-paper-plane"></i> Subscribe</button></div></div>
            </div>
        </div>
        <div class="footer-bottom"><span>© 2026 Know Vantage – All Rights Reserved</span></div>
    </div>
</footer>

<div class="scroll-top-btn" id="scrollTopBtn" aria-label="Back to top"><i class="fas fa-chevron-up"></i></div>

<script>
    // جزيئات الخلفية
    function createParticles() {
        const container = document.getElementById('particlesBg');
        if(!container) return;
        const isMobile = window.innerWidth < 768;
        const particleCount = isMobile ? 35 : 70;
        const colors = ['#070D82', '#FFC107'];
        for(let i=0; i<particleCount; i++) {
            const p = document.createElement('div');
            p.classList.add('particle');
            const size = Math.random() * 18 + 6;
            p.style.width = size+'px'; p.style.height = size+'px';
            p.style.left = Math.random()*100+'%';
            p.style.animationDuration = Math.random()*12+6+'s';
            p.style.animationDelay = Math.random()*15+'s';
            const col = colors[Math.floor(Math.random()*colors.length)];
            p.style.background = col;
            p.style.boxShadow = `0 0 6px ${col}`;
            container.appendChild(p);
        }
    }
    createParticles();

    // شريط التمرير
    const progressBar = document.getElementById('progressBar');
    window.addEventListener('scroll', () => {
        const scrollTop = window.scrollY;
        const docHeight = document.documentElement.scrollHeight - window.innerHeight;
        const percent = (scrollTop / docHeight) * 100;
        progressBar.style.width = percent + '%';
    });

    // العد التنازلي
    function startCountdown() {
        const target = new Date();
        target.setDate(target.getDate() + 10);
        target.setHours(20,0,0,0);
        function update() {
            const now = new Date();
            const diff = target - now;
            if(diff<=0) {
                document.getElementById('days').innerText='00';
                document.getElementById('hours').innerText='00';
                document.getElementById('minutes').innerText='00';
                document.getElementById('seconds').innerText='00';
                return;
            }
            const days = Math.floor(diff/(1000*60*60*24));
            const hours = Math.floor((diff%86400000)/3600000);
            const mins = Math.floor((diff%3600000)/60000);
            const secs = Math.floor((diff%60000)/1000);
            document.getElementById('days').innerText = days<10?'0'+days:days;
            document.getElementById('hours').innerText = hours<10?'0'+hours:hours;
            document.getElementById('minutes').innerText = mins<10?'0'+mins:mins;
            document.getElementById('seconds').innerText = secs<10?'0'+secs:secs;
        }
        update();
        setInterval(update,1000);
    }
    startCountdown();

    // زر العودة للأعلى
    const scrollBtn = document.getElementById('scrollTopBtn');
    window.addEventListener('scroll', () => {
        if(window.scrollY>500) scrollBtn.classList.add('show');
        else scrollBtn.classList.remove('show');
    });
    scrollBtn.addEventListener('click', () => window.scrollTo({top:0,behavior:'smooth'}));

    // قائمة الموبايل
    const toggler = document.getElementById('navToggler');
    const navLinks = document.getElementById('navLinks');
    if(toggler) {
        toggler.addEventListener('click', () => navLinks.classList.toggle('show'));
        document.querySelectorAll('.nav-links a').forEach(link => link.addEventListener('click', () => navLinks.classList.remove('show')));
    }
</script>
</body>
</html>