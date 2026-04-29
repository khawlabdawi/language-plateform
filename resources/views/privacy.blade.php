<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>سياسة الخصوصية | LingoAura</title>

    <!-- Bootstrap 5 + Font Awesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --main: #070D82;
            --light: #A6C5D7;
            --bg: #F6F7FF;
            --main-dark: #050a5c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: #1e293b;
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        /* خلفية الجزيئات المتحركة */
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
            background: rgba(7, 13, 130, 0.7);
            border-radius: 50%;
            animation: floatParticle linear infinite;
            box-shadow: 0 0 4px rgba(7,13,130,0.3);
        }
        @keyframes floatParticle {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 0; }
            20% { opacity: 0.7; }
            80% { opacity: 0.7; }
            100% { transform: translateY(-20vh) rotate(360deg); opacity: 0; }
        }

        /* أثر الماوس المتوهج */
        .cursor-trail {
            position: fixed;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(7,13,130,0.6), rgba(166,197,215,0.2));
            pointer-events: none;
            z-index: 9999;
            transform: translate(-50%, -50%);
            transition: width 0.2s, height 0.2s;
            filter: blur(2px);
            box-shadow: 0 0 12px rgba(7,13,130,0.5);
        }
        .cursor-trail.active {
            width: 48px;
            height: 48px;
            background: radial-gradient(circle, rgba(7,13,130,0.8), rgba(166,197,215,0.4));
            filter: blur(3px);
        }

        /* زر العودة للأعلى */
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
            animation: bounceUp 1.5s infinite;
        }
        @keyframes bounceUp {
            0%,100%{transform:translateY(0);}
            50%{transform:translateY(-4px);}
        }

        /* ========== نافبار مطابق للصفحة الرئيسية ========== */
        .creative-nav {
            position: fixed;
            top: 20px;
            left: 0;
            right: 0;
            width: 90%;
            max-width: 1300px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            border-radius: 80px;
            box-shadow: 0 8px 32px rgba(7, 13, 130, 0.08), 0 0 0 1px rgba(166, 197, 215, 0.3);
            z-index: 1050;
            padding: 0.4rem 1.2rem;
        }
        .creative-nav .container-fluid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .logo-icon {
            background: linear-gradient(145deg, var(--main), var(--light));
            width: 42px;
            height: 42px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            animation: iconGlow 2s infinite alternate;
        }
        @keyframes iconGlow {
            0% { box-shadow: 0 0 2px rgba(255,255,255,0.3), 0 0 2px rgba(7,13,130,0.2); }
            100% { box-shadow: 0 0 18px rgba(166,197,215,0.8), 0 0 8px var(--main); }
        }
        .brand-text {
            font-weight: 800;
            font-size: 1.6rem;
            background: linear-gradient(135deg, var(--main), var(--light));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            animation: glowPulse 2s infinite alternate;
        }
        @keyframes glowPulse {
            0% { text-shadow: 0 0 2px rgba(7,13,130,0.2), 0 0 1px rgba(166,197,215,0.3); }
            100% { text-shadow: 0 0 15px rgba(7,13,130,0.6), 0 0 8px rgba(166,197,215,0.8); }
        }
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
        }
        .nav-links li a:hover {
            background: rgba(7, 13, 130, 0.08);
            color: var(--main);
        }
        .nav-actions {
            display: flex;
            gap: 15px;
        }
        .btn-glow {
            background: var(--main);
            color: white;
            border-radius: 40px;
            padding: 8px 22px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 4px 10px rgba(7,13,130,0.3);
        }
        .btn-outline-glass {
            background: transparent;
            border: 1.5px solid var(--main);
            color: var(--main);
            border-radius: 40px;
            padding: 8px 20px;
            font-weight: 600;
            text-decoration: none;
        }
        .navbar-toggler-custom {
            background: transparent;
            border: none;
            font-size: 1.7rem;
            color: var(--main);
            cursor: pointer;
            display: none;
        }
        @media (max-width: 992px) {
            .creative-nav { width: 95%; top: 15px; }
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
                transition: all 0.3s;
                z-index: 1040;
                border: 1px solid rgba(7,13,130,0.2);
            }
            .nav-links.show { transform: translateY(0); opacity: 1; }
        }

        /* الهيدر البسيط */
        .inner-hero {
            background: linear-gradient(125deg, var(--main) 0%, #2b31aa 45%, var(--light) 100%);
            color: white;
            padding: 140px 20px 90px;
            text-align: center;
            border-radius: 0 0 48px 48px;
            margin-bottom: 30px;
        }
        .inner-hero h1 {
            font-weight: 800;
            font-size: 2.8rem;
        }

        /* بطاقة الخصوصية */
        .privacy-card {
            background: rgba(255,255,255,0.96);
            backdrop-filter: blur(4px);
            border-radius: 40px;
            box-shadow: 0 20px 35px rgba(0,0,0,0.1);
            overflow: hidden;
            border: 1px solid rgba(166,197,215,0.5);
            transition: transform 0.3s;
            margin-bottom: 60px;
        }
        .privacy-card:hover {
            transform: translateY(-5px);
        }
        .privacy-card .card-header {
            background: linear-gradient(135deg, var(--main-dark), var(--main));
            padding: 1.5rem;
            border-bottom: none;
        }
        .privacy-card .card-body {
            padding: 2rem;
        }
        .privacy-card h5 {
            color: var(--main);
            font-weight: 700;
            margin-top: 1.5rem;
            margin-bottom: 0.8rem;
            border-right: 4px solid var(--light);
            padding-right: 12px;
        }
        .alert-info {
            background: rgba(166,197,215,0.2);
            border: 1px solid var(--light);
            color: var(--main-dark);
            border-radius: 60px;
        }
        .btn-primary {
            background: var(--main);
            border: none;
            border-radius: 40px;
            padding: 10px 28px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-primary:hover {
            background: var(--main-dark);
            transform: scale(1.02);
        }

        /* فوتر مطابق للصفحة الرئيسية */
        .footer-modern {
            background: linear-gradient(145deg, var(--main-dark), var(--main));
            color: #eef2ff;
            padding-top: 3rem;
            border-radius: 40px 40px 0 0;
            margin-top: 60px;
        }
        .footer-logo h4 {
            font-weight: 800;
            font-size: 1.7rem;
            background: linear-gradient(135deg, #fff, var(--light));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        .footer-desc {
            font-size: 0.9rem;
            opacity: 0.8;
        }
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
            background: var(--light);
            border-radius: 3px;
        }
        .footer-links ul {
            list-style: none;
            padding: 0;
        }
        .footer-links ul li {
            margin-bottom: 0.6rem;
        }
        .footer-links ul li a {
            color: #e2e8ff;
            text-decoration: none;
            transition: 0.2s;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .footer-links ul li a:hover {
            color: white;
            transform: translateX(-4px);
        }
        .social-icons {
            display: flex;
            gap: 15px;
            margin-top: 1.5rem;
        }
        .social-icons a {
            background: rgba(255,255,255,0.12);
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: 0.2s;
        }
        .social-icons a:hover {
            background: var(--light);
            color: var(--main-dark);
            transform: translateY(-3px);
        }
        .newsletter-form {
            display: flex;
            gap: 8px;
            margin-top: 1rem;
        }
        .newsletter-form input {
            background: rgba(255,255,255,0.15);
            border: none;
            border-radius: 50px;
            padding: 10px 18px;
            color: white;
            width: 70%;
        }
        .newsletter-form button {
            background: var(--light);
            border: none;
            border-radius: 50px;
            padding: 0 18px;
            color: var(--main);
            font-weight: 700;
        }
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.15);
            margin-top: 2rem;
            padding: 1.2rem 0;
            text-align: center;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<!-- خلفية الجزيئات -->
<div class="particles-bg" id="particlesBg"></div>

<!-- أثر الماوس -->
<div class="cursor-trail" id="cursorTrail"></div>

<!-- نافبار -->
<nav class="creative-nav">
    <div class="container-fluid">
        <a class="nav-brand" href="{{ url('/') }}">
            <div class="logo-icon"><i class="fas fa-gem"></i></div>
            <span class="brand-text">LingoAura</span>
        </a>
        <button class="navbar-toggler-custom" id="navToggler"><i class="fas fa-bars-staggered"></i></button>
        <ul class="nav-links" id="navLinks">
            <li><a href="{{ url('/') }}"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="{{ url('/#features') }}"><i class="fas fa-star"></i> المميزات</a></li>
            <li><a href="{{ url('/#courses') }}"><i class="fas fa-book"></i> الدورات</a></li>
            <li><a href="#"><i class="fas fa-headset"></i> الدعم</a></li>
        </ul>
        <div class="nav-actions">
            <a href="#" class="btn-outline-glass"><i class="fas fa-user"></i> دخول</a>
            <a href="#" class="btn-glow"><i class="fas fa-graduation-cap"></i> ابدأ مجاناً</a>
        </div>
    </div>
</nav>

<!-- هيدر بسيط -->
<div class="inner-hero">
    <div class="container">
        <h1><i class="fas fa-shield-alt"></i> سياسة الخصوصية</h1>
        <p class="mt-2">نحن نحمي بياناتك ونهتم بسلامتك الرقمية</p>
    </div>
</div>

<!-- محتوى السياسة -->
<div class="container">
    <div class="privacy-card">
        <div class="card-header text-white">
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle"></i> 
                <strong>آخر تحديث:</strong> {{ date('Y-m-d') }} &nbsp;|&nbsp;
                <strong>تاريخ النفاذ:</strong> {{ date('Y-m-d') }}
            </div>
        </div>
        <div class="card-body">
            <!-- كل المحتوى الأصلي سيبقى كما هو -->
            <p class="text-muted">نحن في منصة LingoAura نلتزم بحماية خصوصيتك وبياناتك الشخصية. توضح هذه السياسة كيفية جمع بياناتك واستخدامها وحمايتها.</p>

            <h5>📌 1. المعلومات التي نجمعها</h5>
            <p>عند استخدامك لمنصتنا، قد نجمع المعلومات التالية:</p>
            <ul>
                <li><strong>معلومات الحساب:</strong> الاسم، البريد الإلكتروني، كلمة المرور (مشفرة باستخدام bcrypt)</li>
                <li><strong>معلومات التعلم:</strong> الكورسات المشتركة، التقدم في الدروس، الشهادات المحصل عليها</li>
                <li><strong>معلومات الدفع:</strong> طريقة الدفع، حالة الدفع (نحن <strong>لا نخزن</strong> تفاصيل البطاقات البنكية)</li>
                <li><strong>معلومات تقنية:</strong> عنوان IP، نوع المتصفح، نظام التشغيل (لتحسين الأداء)</li>
            </ul>

            <h5>🔧 2. كيف نستخدم معلوماتك</h5>
            <ul>
                <li>تقديم خدمات المنصة (الكورسات، الدروس، الشهادات)</li>
                <li>تحسين تجربة التعلم وتخصيص المحتوى</li>
                <li>إرسال إشعارات مهمة (تفعيل الكورس، كلمة اليوم، تحديثات المنصة)</li>
                <li>دعم العملاء وحل المشكلات التقنية</li>
                <li>تحليل استخدام المنصة لتحسين الأداء</li>
            </ul>

            <h5>👁️ 3. من يمكنه الوصول إلى معلوماتك</h5>
            <ul>
                <li><strong>أنت (الطالب):</strong> تستطيع رؤية جميع بياناتك الشخصية وتقدمك في الكورسات</li>
                <li><strong>المدير (Admin):</strong> يمكنه رؤية اسمك، بريدك الإلكتروني، كورساتك المشتركة، وحالة الدفع (لأغراض الدعم والإدارة فقط)</li>
                <li><strong>لا يتم مشاركة معلوماتك مع أي طرف ثالث</strong> دون موافقتك المسبقة، إلا إذا كان ذلك مطلوباً بموجب القانون</li>
            </ul>

            <h5>🔒 4. كيف نحمي معلوماتك</h5>
            <ul>
                <li>✅ نستخدم تشفير SSL (عند رفع الموقع على السيرفر)</li>
                <li>✅ كلمات المرور مشفرة باستخدام bcrypt (لا يمكن فك تشفيرها)</li>
                <li>✅ نستخدم HTTPS لحماية البيانات أثناء النقل بين المتصفح والخادم</li>
                <li>✅ نقوم بتحديث النظام باستمرار لحمايته من الثغرات الأمنية</li>
                <li>✅ نحد من وصول الموظفين إلى بيانات المستخدمين</li>
            </ul>

            <h5>🍪 5. ملفات تعريف الارتباط (Cookies)</h5>
            <p>نستخدم ملفات تعريف الارتباط لتحسين تجربتك على المنصة:</p>
            <ul>
                <li><strong>Cookies الأساسية:</strong> ضرورية لعمل المنصة (تسجيل الدخول، تفضيل اللغة)</li>
                <li><strong>Cookies التحليلية:</strong> تساعدنا على فهم كيفية استخدام المنصة (Google Analytics)</li>
                <li><strong>Cookies التفضيلات:</strong> تذكر إعداداتك (مثل تفضيل اللغة)</li>
            </ul>
            <p>يمكنك التحكم في ملفات تعريف الارتباط من خلال إعدادات المتصفح الخاص بك.</p>

            <h5>🇪🇺 6. حقوقك بموجب اللائحة العامة لحماية البيانات (GDPR)</h5>
            <p>إذا كنت مقيمًا في الاتحاد الأوروبي، فإنك تتمتع بالحقوق التالية بموجب GDPR:</p>
            <ul>
                <li><strong>حق الوصول:</strong> يمكنك طلب نسخة من جميع بياناتك الشخصية المخزنة لدينا.</li>
                <li><strong>حق التصحيح:</strong> يمكنك طلب تصحيح أي بيانات غير دقيقة.</li>
                <li><strong>حق المحو (الحق في النسيان):</strong> يمكنك طلب حذف بياناتك الشخصية.</li>
                <li><strong>حق تقييد المعالجة:</strong> يمكنك طلب تقييد طريقة معالجة بياناتك.</li>
                <li><strong>حق نقل البيانات:</strong> يمكنك طلب نسخة من بياناتك بتنسيق قابل للقراءة آلياً.</li>
                <li><strong>حق الاعتراض:</strong> يمكنك الاعتراض على معالجة بياناتك لأغراض تسويقية.</li>
            </ul>
            <p>لممارسة أي من هذه الحقوق، يرجى التواصل معنا على: <strong>gdpr@LingoAura.com</strong></p>

            <h5>📧 7. حقوقك العامة</h5>
            <ul>
                <li>يمكنك طلب نسخة من بياناتك المخزنة في أي وقت</li>
                <li>يمكنك طلب تصحيح أي معلومات غير صحيحة</li>
                <li>يمكنك طلب حذف حسابك (سيتم حذف جميع بياناتك نهائياً)</li>
                <li>يمكنك إلغاء الاشتراك من الإيميلات التسويقية في أي وقت</li>
            </ul>

            <h5>👶 8. خصوصية الأطفال</h5>
            <p>منصتنا غير موجهة للأطفال دون سن 13 عامًا. نحن لا نجمع عمدًا معلومات شخصية من الأطفال دون سن 13 عامًا. إذا اكتشفنا أننا جمعنا معلومات من طفل دون سن 13 عامًا، فسنقوم بحذف تلك المعلومات فورًا.</p>

            <h5>📝 9. تغييرات سياسة الخصوصية</h5>
            <p>قد نقوم بتحديث سياسة الخصوصية من وقت لآخر. سيتم إعلامك بأي تغييرات جوهرية من خلال:</p>
            <ul>
                <li>إشعار على المنصة</li>
                <li>البريد الإلكتروني (للتغييرات الهامة)</li>
                <li>تحديث تاريخ "آخر تحديث" في أعلى الصفحة</li>
            </ul>

            <h5>📞 10. تواصل معنا</h5>
            <ul>
                <li><strong>للاستفسارات العامة:</strong> support@LingoAura.com</li>
                <li><strong>للاستفسارات القانونية (GDPR):</strong> gdpr@LingoAura.com</li>
                <li><strong>لطلب حذف البيانات:</strong> privacy@LingoAura.com</li>
            </ul>

            <hr>
            <div class="text-center">
                <p class="text-muted">باستخدامك لمنصتنا، فإنك توافق على سياسة الخصوصية هذه.</p>
                <a href="{{ url('/') }}" class="btn btn-primary">
                    <i class="fas fa-home"></i> العودة إلى الرئيسية
                </a>
            </div>
        </div>
    </div>
</div>

<!-- فوتر مطابق للرئيسية -->
<footer class="footer-modern">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-4 col-md-6">
                <div class="footer-logo"><h4>LingoAura</h4></div>
                <p class="footer-desc">منصة تعليمية مبتكرة تساعدك على إتقان الإنجليزية بثقة.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-links"><h6>اكتشف</h6><ul><li><a href="{{ url('/') }}"><i class="fas fa-angle-left"></i> الرئيسية</a></li><li><a href="{{ url('/#features') }}"><i class="fas fa-angle-left"></i> المميزات</a></li><li><a href="{{ url('/#courses') }}"><i class="fas fa-angle-left"></i> الدورات</a></li></ul></div>
            </div>
            <div class="col-lg-2 col-md-6">
                <div class="footer-links"><h6>الدعم</h6><ul><li><a href="#"><i class="fas fa-angle-left"></i> الأسئلة الشائعة</a></li><li><a href="#"><i class="fas fa-angle-left"></i> تواصل معنا</a></li><li><a href="{{ url('/privacy') }}"><i class="fas fa-angle-left"></i> سياسة الخصوصية</a></li></ul></div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="footer-newsletter"><h6>اشترك في النشرة</h6><p class="small opacity-75">أحدث الدروس والعروض.</p><div class="newsletter-form"><input type="email" placeholder="بريدك"><button><i class="fas fa-paper-plane"></i> اشتراك</button></div></div>
            </div>
        </div>
        <div class="footer-bottom"><span>© {{ date('Y') }} LingoAura – جميع الحقوق محفوظة</span></div>
    </div>
</footer>

<!-- زر العودة للأعلى -->
<div class="scroll-top-btn" id="scrollTopBtn"><i class="fas fa-chevron-up"></i></div>

<script>
    // أثر الماوس
    const trail = document.getElementById('cursorTrail');
    document.addEventListener('mousemove', (e) => {
        trail.style.left = e.clientX + 'px';
        trail.style.top = e.clientY + 'px';
        trail.classList.add('active');
        clearTimeout(trail.timeout);
        trail.timeout = setTimeout(() => trail.classList.remove('active'), 150);
    });

    // الجزيئات
    function createParticles() {
        const container = document.getElementById('particlesBg');
        for (let i = 0; i < 50; i++) {
            const p = document.createElement('div');
            p.classList.add('particle');
            const size = Math.random() * 18 + 8;
            p.style.width = size + 'px';
            p.style.height = size + 'px';
            p.style.left = Math.random() * 100 + '%';
            p.style.animationDuration = Math.random() * 12 + 6 + 's';
            p.style.animationDelay = Math.random() * 12 + 's';
            p.style.background = `rgba(7, 13, 130, ${Math.random() * 0.5 + 0.4})`;
            container.appendChild(p);
        }
    }
    createParticles();

    // زر العودة للأعلى
    const scrollBtn = document.getElementById('scrollTopBtn');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 500) scrollBtn.classList.add('show');
        else scrollBtn.classList.remove('show');
    });
    scrollBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    // قائمة الموبايل
    const toggler = document.getElementById('navToggler');
    const navLinks = document.getElementById('navLinks');
    toggler.addEventListener('click', () => navLinks.classList.toggle('show'));
    document.querySelectorAll('.nav-links a').forEach(link => link.addEventListener('click', () => navLinks.classList.remove('show')));
</script>
</body>
</html>