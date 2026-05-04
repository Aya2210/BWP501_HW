<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عن الدليل | جامعة الافتراضية السورية</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f0f2f5;
            color: #1e293b;
        }

        /* شريط التنقل */
        .navbar {
            background: #1e293b;
            padding: 15px 0;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }

        .navbar-brand {
            font-size: 1.3rem;
            font-weight: 700;
            color: white !important;
        }

        .navbar-brand i {
            color: #818cf8;
        }

        .nav-link {
            color: #cbd5e1 !important;
            font-weight: 500;
            margin: 0 8px;
            transition: 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            color: white !important;
        }

        /* رأس الصفحة */
        .page-header {
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            padding: 90px 0 55px;
            text-align: center;
            color: white;
            margin-top: 70px;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        /* بطاقات الأهداف */
        .goal-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.05);
            transition: 0.3s;
            height: 100%;
        }

        .goal-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .goal-card h5 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 12px;
            color: #4f46e5;
        }

        .goal-card p {
            color: #64748b;
            line-height: 1.6;
        }

        /* بطاقات الفريق */
        .team-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 18px rgba(0,0,0,0.05);
            transition: 0.3s;
            height: 100%;
            text-align: center;
        }

        .team-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .team-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin: 25px auto 15px;
            border: 3px solid #4f46e5;
            padding: 3px;
        }

        .team-card h5 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .team-card p {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        /* بطاقات السياسات */
        .policy-card {
            background: white;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.04);
            transition: 0.3s;
            height: 100%;
        }

        .policy-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .policy-card h5 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 10px;
            color: #4f46e5;
        }

        .policy-card p {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        /* قسم النبذة */
        .about-text {
            background: white;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .about-text h3 {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #1e293b;
        }

        .about-text p {
            color: #64748b;
            line-height: 1.8;
            font-size: 1rem;
        }

        /* عنوان القسم */
        .section-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 35px;
            position: relative;
            display: inline-block;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -10px;
            right: 0;
            width: 60px;
            height: 3px;
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            border-radius: 3px;
        }

        /* التذييل */
        .footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 45px 0 20px;
            margin-top: 50px;
        }

        .footer h5 {
            color: white;
            font-size: 1.1rem;
            margin-bottom: 18px;
        }

        .footer a {
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
        }

        .footer a:hover {
            color: #a5b4fc;
        }

        .social-icons a {
            display: inline-block;
            width: 36px;
            height: 36px;
            background: #1e293b;
            border-radius: 50%;
            text-align: center;
            line-height: 36px;
            margin-left: 8px;
            color: #94a3b8;
        }

        .social-icons a:hover {
            background: #4f46e5;
            color: white;
        }

        /* أزرار جانبية */
        .whatsapp-btn {
            position: fixed;
            bottom: 20px;
            left: 20px;
            width: 52px;
            height: 52px;
            background: #25D366;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            box-shadow: 0 4px 15px rgba(37,211,102,0.4);
            transition: 0.3s;
            z-index: 999;
        }

        .whatsapp-btn:hover {
            transform: scale(1.08);
            color: white;
        }

        .back-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 45px;
            height: 45px;
            background: #4f46e5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: 0.3s;
            z-index: 999;
        }

        .back-top.show {
            opacity: 1;
            visibility: visible;
        }

        @media (max-width: 768px) {
            .page-header { padding: 70px 0 40px; margin-top: 60px; }
            .page-header h1 { font-size: 1.8rem; }
            .section-title { font-size: 1.5rem; }
            .about-text { padding: 25px; }
        }
    </style>
</head>
<body>

<?php
// ---------------------- بيانات PHP الديناميكية ----------------------

// أهداف إقامة الفعاليات
$goals = [
    [
        'icon' => 'fa-users',
        'title' => 'تطوير المهارات الشخصية',
        'description' => 'صقل مواهب الطلاب في العمل الجماعي، القيادة، وإدارة الوقت من خلال أنشطة تفاعلية.'
    ],
    [
        'icon' => 'fa-graduation-cap',
        'title' => 'تعزيز الجانب الأكاديمي والمهني',
        'description' => 'ربط الدراسة النظرية بالواقع العملي عبر ورش عمل وندوات ومحاضرات.'
    ],
    [
        'icon' => 'fa-lightbulb',
        'title' => 'تحفيز الابتكار وريادة الأعمال',
        'description' => 'تقديم أفكار ملهمة ومسابقات لتطوير مشاريع جديدة.'
    ],
    [
        'icon' => 'fa-handshake',
        'title' => 'تعزيز التواصل والشبكات',
        'description' => 'بناء علاقات بين الطلاب وأعضاء هيئة التدريس وسوق العمل.'
    ],
    [
        'icon' => 'fa-heart',
        'title' => 'خدمة المجتمع',
        'description' => 'تنظيم فعاليات تطوعية وقوافل طبية لتعزيز المسؤولية المجتمعية.'
    ],
    [
        'icon' => 'fa-smile',
        'title' => 'الترفيه والتفريغ النفسي',
        'description' => 'كسر روتين الدراسة من خلال فعاليات رياضية وفنية.'
    ]
];

// فريق العمل
$team = [
    [
        'name' => 'آية حموش',
        'role' => 'تصميم واجهات HTML',
        'icon' => 'fa-code'
    ],
    [
        'name' => 'فاطمة الريس',
        'role' => 'تنسيق الواجهات CSS',
        'icon' => 'fa-paint-brush'
    ],
    [
        'name' => 'آسراء الرفاعي',
        'role' => 'مطور Backend',
        'icon' => 'fa-database'
    ],
    [
        'name' => 'تقى الجاويش',
        'role' => 'مطور Backend',
        'icon' => 'fa-database'
    ]
];

// سياسات تقديم الفعاليات - القسم الأول
$policiesFirst = [
    [
        'title' => 'فعالية قانونية',
        'description' => 'يجب أن تكون الفعالية مصرح بها من الجهات المختصة.'
    ],
    [
        'title' => 'معلومات دقيقة',
        'description' => 'تقديم معلومات صحيحة وواضحة عن الفعالية.'
    ],
    [
        'title' => 'محتوى مناسب',
        'description' => 'عدم نشر أي محتوى مسيء أو مخالف.'
    ],
    [
        'title' => 'مراجعة قبل النشر',
        'description' => 'يتم التحقق من الفعاليات قبل نشرها.'
    ]
];

// سياسات تقديم الفعاليات - القسم الثاني (الصور والمحتوى)
$policiesSecond = [
    [
        'title' => 'حقوق النشر',
        'description' => 'يجب أن تكون الصور غير منتهكة لحقوق الملكية.'
    ],
    [
        'title' => 'صور غير لائقة',
        'description' => 'يمنع استخدام صور مضللة أو غير مناسبة.'
    ]
];
?>

<!-- شريط التنقل -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-calendar-alt me-2"></i>
            دليل الفعاليات | جامعة الافتراضية
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link" href="events.php">الفعاليات</a></li>
                <li class="nav-item"><a class="nav-link active" href="about.php">عن الجامعة</a></li>
                <li class="nav-item"><a class="nav-link" href="contact.php">اتصل بنا</a></li>
                <li class="nav-item"><a class="nav-link" href="#">الإدارة</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- رأس الصفحة -->
<section class="page-header">
    <div class="container">
        <h1>عن دليل الفعاليات</h1>
        <p class="lead">تعرف على رؤيتنا وأهدافنا وفريق العمل</p>
    </div>
</section>

<div class="container" style="margin-top: -30px;">
    <!-- نبذة عن الموقع -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-10">
            <div class="about-text">
                <h3><i class="fas fa-bullseye me-2" style="color: #4f46e5;"></i> هدفنا ورؤيتنا</h3>
                <p>
                    يهدف موقع دليل الفعاليات إلى إثراء التجربة التعليمية بتعزيز التواصل الاجتماعي، وتنمية المهارات الشخصية 
                    والمهنية للطلاب خارج القاعات الدراسية، بالإضافة إلى بناء روح الانتماء للجامعة وتحفيز الابتكار وريادة الأعمال، 
                    ومساعدة الطلاب على اكتشاف أفضل الفعاليات في جامعتهم بسهولة، من خلال عرض فعاليات متنوعة تشمل الثقافة، 
                    الرياضة، الموسيقى، والأنشطة العائلية.
                </p>
            </div>
        </div>
    </div>

    <!-- أهداف إقامة الفعاليات -->
    <div class="mb-5">
        <div class="text-center mb-4">
            <h2 class="section-title">أهم أهداف إقامة الفعاليات بالجامعة</h2>
        </div>
        
        <div class="row g-4">
            <?php foreach ($goals as $goal): ?>
            <div class="col-md-6">
                <div class="goal-card">
                    <h5><i class="fas <?php echo $goal['icon']; ?> me-2"></i> <?php echo $goal['title']; ?></h5>
                    <p><?php echo $goal['description']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- فريق العمل -->
    <div class="mb-5">
        <div class="text-center mb-4">
            <h2 class="section-title">فريق العمل</h2>
            <p class="text-muted">الطلاب المتميزون الذين أشرفوا على هذا المشروع</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <?php foreach ($team as $member): ?>
            <div class="col-md-4 col-lg-3">
                <div class="team-card">
                    <img src="https://i.pinimg.com/736x/d2/9e/52/d29e52c8cfec7320b1fe09c8421c4156.jpg" class="team-img" alt="<?php echo $member['name']; ?>">
                    <h5><?php echo $member['name']; ?></h5>
                    <p><i class="fas <?php echo $member['icon']; ?> me-1"></i> <?php echo $member['role']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- سياسات تقديم الفعاليات -->
    <div class="mb-5">
        <div class="text-center mb-4">
            <h2 class="section-title">سياسات تقديم الفعاليات</h2>
        </div>
        
        <div class="row g-4">
            <?php foreach ($policiesFirst as $policy): ?>
            <div class="col-md-6">
                <div class="policy-card">
                    <h5><i class="fas fa-check-circle me-2" style="color: #10b981;"></i> <?php echo $policy['title']; ?></h5>
                    <p><?php echo $policy['description']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <h4 class="text-center mt-5 mb-4" style="color: #1e293b; font-weight: 700;">الصور والمحتوى</h4>
        
        <div class="row g-4">
            <?php foreach ($policiesSecond as $policy): ?>
            <div class="col-md-6">
                <div class="policy-card">
                    <h5><i class="fas fa-copyright me-2" style="color: #f59e0b;"></i> <?php echo $policy['title']; ?></h5>
                    <p><?php echo $policy['description']; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- التذييل -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="fas fa-university me-2"></i> جامعة الافتراضية السورية</h5>
                <p class="small">نسعى لتقديم أفضل الفعاليات والأنشطة لطلابنا.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <h5>روابط سريعة</h5>
                <ul class="list-unstyled small">
                    <li class="mb-2"><a href="index.php">الرئيسية</a></li>
                    <li class="mb-2"><a href="events.php">جميع الفعاليات</a></li>
                    <li class="mb-2"><a href="contact.php">اتصل بنا</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>تابعنا</h5>
                <p class="small">كن على اطلاع بآخر الفعاليات والأخبار</p>
                <div class="input-group">
                    <input type="email" class="form-control form-control-sm" placeholder="بريدك الإلكتروني" style="background:#1e293b; border:none;">
                    <button class="btn btn-primary btn-sm" style="background:#4f46e5;">اشتراك</button>
                </div>
            </div>
        </div>
        <hr class="mt-3">
        <div class="text-center small">
            <p class="mb-0">&copy; 2024 جامعة الافتراضية السورية - جميع الحقوق محفوظة</p>
        </div>
    </div>
</footer>

<!-- أزرار جانبية -->
<a href="https://wa.me/963112113469" class="whatsapp-btn" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<div class="back-top" id="backTop">
    <i class="fas fa-arrow-up"></i>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // زر العودة للأعلى
    const backTop = document.getElementById('backTop');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 250) {
            backTop.classList.add('show');
        } else {
            backTop.classList.remove('show');
        }
    });
    backTop.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
</script>
</body>
</html>