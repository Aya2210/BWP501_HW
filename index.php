<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دليل فعاليات الجامعة الافتراضية السورية</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        /* الاحتفاظ بجميع الستايلات كما هي دون تغيير */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Cairo', sans-serif; background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%); color: #1e293b; }
        ::-webkit-scrollbar { width: 10px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 10px; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 10px; }
        .navbar { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); box-shadow: 0 5px 30px rgba(0,0,0,0.1); padding: 1rem 0; transition: all 0.3s ease; }
        .navbar.scrolled { padding: 0.5rem 0; }
        .navbar-brand { font-size: 1.5rem; font-weight: 800; background: linear-gradient(135deg, #fff, #c7d2fe); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-link { color: #cbd5e1 !important; font-weight: 500; margin: 0 8px; transition: all 0.3s ease; position: relative; }
        .nav-link:hover { color: white !important; transform: translateY(-2px); }
        .nav-link::after { content: ''; position: absolute; bottom: -5px; left: 50%; transform: translateX(-50%); width: 0; height: 2px; background: linear-gradient(135deg, #6366f1, #8b5cf6); transition: width 0.3s ease; }
        .nav-link:hover::after, .nav-link.active::after { width: 80%; }
        .nav-link.active { color: white !important; }
        .hero { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 0 0 50px 50px; padding: 100px 0 80px; position: relative; overflow: hidden; }
        .hero::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,154.7C960,171,1056,181,1152,165.3C1248,149,1344,107,1392,85.3L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom; background-size: cover; opacity: 0.3; }
        .hero h1 { font-size: 3.5rem; font-weight: 800; animation: fadeInUp 0.8s ease; }
        .hero p { font-size: 1.2rem; animation: fadeInUp 1s ease; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        .event-card { background: white; border-radius: 20px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.05); transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); height: 100%; position: relative; }
        .event-card:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(0,0,0,0.15); }
        .event-card img { width: 100%; height: 220px; object-fit: cover; transition: transform 0.5s ease; }
        .event-card:hover img { transform: scale(1.05); }
        .event-badge { position: absolute; top: 15px; right: 15px; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; padding: 5px 15px; border-radius: 30px; font-size: 0.8rem; font-weight: 600; z-index: 1; }
        .event-date-badge { position: absolute; bottom: 15px; left: 15px; background: rgba(0,0,0,0.7); color: white; padding: 8px 12px; border-radius: 10px; font-size: 0.8rem; text-align: center; z-index: 1; }
        .event-date-badge .day { font-size: 1.2rem; font-weight: bold; }
        .category-card { background: white; border-radius: 20px; padding: 30px 20px; text-align: center; transition: all 0.3s ease; cursor: pointer; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .category-card:hover { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; transform: translateY(-5px); }
        .category-card i { font-size: 3rem; margin-bottom: 15px; color: #6366f1; transition: all 0.3s ease; }
        .category-card:hover i { color: white; }
        .carousel-control-prev, .carousel-control-next { width: 50px; height: 50px; background: rgba(0,0,0,0.5); border-radius: 50%; top: 50%; transform: translateY(-50%); opacity: 0; transition: all 0.3s ease; }
        .carousel:hover .carousel-control-prev, .carousel:hover .carousel-control-next { opacity: 1; }
        .stats-section { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 60px 0; border-radius: 30px; margin: 40px 0; }
        .stat-item { text-align: center; color: white; }
        .stat-number { font-size: 2.5rem; font-weight: 800; display: block; }
        .testimonial-card { background: white; border-radius: 20px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin: 15px; text-align: center; transition: all 0.3s ease; }
        .testimonial-card:hover { transform: translateY(-5px); box-shadow: 0 20px 40px rgba(0,0,0,0.1); }
        .testimonial-card img { width: 80px; height: 80px; border-radius: 50%; margin-bottom: 15px; object-fit: cover; border: 3px solid #6366f1; }
        .student-id { font-size: 0.8rem; color: #8b5cf6; direction: ltr; display: inline-block; background: #f3e8ff; padding: 3px 10px; border-radius: 20px; margin-top: 5px; }
        .footer { background: #0f172a; color: #94a3b8; padding: 60px 0 20px; margin-top: 60px; }
        .footer h5 { color: white; margin-bottom: 20px; }
        .footer a { color: #94a3b8; text-decoration: none; transition: all 0.3s ease; }
        .footer a:hover { color: #8b5cf6; transform: translateX(-5px); display: inline-block; }
        .social-icons a { display: inline-block; width: 40px; height: 40px; background: rgba(255,255,255,0.1); border-radius: 50%; text-align: center; line-height: 40px; margin: 0 5px; transition: all 0.3s ease; }
        .social-icons a:hover { background: #8b5cf6; transform: translateY(-3px); }
        .back-to-top { position: fixed; bottom: 30px; right: 30px; width: 50px; height: 50px; background: linear-gradient(135deg, #6366f1, #8b5cf6); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; cursor: pointer; opacity: 0; visibility: hidden; transition: all 0.3s ease; z-index: 1000; }
        .back-to-top.show { opacity: 1; visibility: visible; }
        @media (max-width: 768px) { .hero h1 { font-size: 2rem; } .stat-number { font-size: 1.8rem; } .testimonial-card { margin: 10px; } }
        .whatsapp-float { position: fixed; bottom: 30px; left: 30px; width: 55px; height: 55px; background: #25D366; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 30px; box-shadow: 0 5px 20px rgba(37,211,102,0.4); transition: all 0.3s ease; z-index: 1000; }
        .whatsapp-float:hover { transform: scale(1.1); color: white; box-shadow: 0 8px 25px rgba(37,211,102,0.6); }
    </style>
</head>
<body>

<?php
// ---------------------- بيانات PHP الديناميكية ----------------------
// تعريف مصفوفة الفعاليات المعروضة (يمكن استبدالها لاحقاً بقاعدة بيانات)
$featuredEvents = [
    [
        'img' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=500',
        'alt' => 'مؤتمر الذكاء الاصطناعي',
        'badge' => 'ثقافة',
        'day' => '15',
        'month' => 'أبريل',
        'title' => 'مؤتمر الذكاء الاصطناعي في التعليم',
        'desc' => 'استكشاف مستقبل التعليم باستخدام تقنيات الذكاء الاصطناعي',
        'location' => 'مركز التعلم مدى الحياة',
        'link' => 'Events details.html'
    ],
    [
        'img' => 'https://svuonline.org/sites/default/files/default_images/news-images/-1_0.jpg',
        'alt' => 'المسابقة البرمجية العالمية ICPC 2026',
        'badge' => 'تكنولوجيا',
        'day' => '21',
        'month' => 'شباط',
        'title' => '"المسابقة البرمجية العالمية"',
        'desc' => 'تنافس بين أقسام الجامعة في أجواء حماسية',
        'location' => 'في الجامعة الافتراضية السورية في دمشق',
        'link' => 'Events details.html'
    ],
    [
        'img' => 'https://images.unsplash.com/photo-1507838153414-b4b713384a76?w=500',
        'alt' => 'مهرجان الموسيقى',
        'badge' => 'موسيقى',
        'day' => '20',
        'month' => 'أبريل',
        'title' => 'مهرجان الربيع الموسيقي',
        'desc' => 'عروض موسيقية حية لطلاب الجامعة',
        'location' => 'المسرح الكبير',
        'link' => 'Events details.html'
    ]
];

$latestEvents = [
    [
        'img' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=500',
        'badge' => 'تكنولوجيا',
        'title' => 'هاكاثون البرمجة السنوي',
        'desc' => 'تحدي برمجي لمدة 24 ساعة لحل مشكلات واقعية',
        'date' => '30 أبريل 2024',
        'location' => 'مركز الابتكار'
    ],
    [
        'img' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=500',
        'badge' => 'ثقافة',
        'title' => 'محاضرة: مستقبل التعليم الرقمي',
        'desc' => 'يقدمها الدكتور أحمد المنصوري، خبير التعليم الرقمي',
        'date' => '2 مايو 2024',
        'location' => 'القاعة A'
    ],
    [
        'img' => 'https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=500',
        'badge' => 'تطوير مهني',
        'title' => 'معرض التوظيف السنوي',
        'desc' => 'فرصة للقاء كبرى الشركات والتقديم على وظائف',
        'date' => '5 مايو 2024',
        'location' => 'قاعة المؤتمرات'
    ]
];

// بيانات آراء الطلاب
$testimonials = [
    ['name' => 'آية حموش', 'id' => 'aya_238683', 'rating' => 5, 'text' => '"تجربة رائعة! الفعاليات منظمة ومفيدة جداً، ساعدتني في تطوير مهاراتي والتواصل مع زملائي."'],
    ['name' => 'فاطمة الريس', 'id' => 'fatemah_313845', 'rating' => 5, 'text' => '"اكتسبت معرفة جديدة وتفاعلت مع زملائي في بيئة أكاديمية محفزة."'],
    ['name' => 'آسراء الرفاعي', 'id' => 'esraa_245951', 'rating' => 5, 'text' => '"أنصح جميع الطلاب بالمشاركة في الفعاليات، فرصة رائعة للتعلم والتواصل مع الخبراء."'],
    ['name' => 'تقى الجاويش', 'id' => 'tuka_288661', 'rating' => 4.5, 'text' => '"دليل الفعاليات سهل الاستخدام ويقدم محتوى متنوع يناسب جميع الاهتمامات والمواهب."']
];

// إحصائيات (يمكن جلبها من قاعدة بيانات)
$stats = [
    ['icon' => 'fa-calendar-alt', 'number' => 150, 'label' => 'فعالية منفذة'],
    ['icon' => 'fa-users', 'number' => 5000, 'label' => 'طالب مشارك'],
    ['icon' => 'fa-chalkboard-user', 'number' => 50, 'label' => 'متحدث متميز'],
    ['icon' => 'fa-trophy', 'number' => 25, 'label' => 'جائزة محلية']
];

// بيانات التصنيفات
$categories = [
    ['icon' => 'fa-book', 'name' => 'ثقافة', 'count' => 12],
    ['icon' => 'fa-futbol', 'name' => 'رياضة', 'count' => 8],
    ['icon' => 'fa-music', 'name' => 'موسيقى', 'count' => 6],
    ['icon' => 'fa-users', 'name' => 'عائلي', 'count' => 10]
];
?>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            <i class="fas fa-calendar-alt me-2"></i>
            دليل الفعاليات | جامعة الافتراضية السورية
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="index.php">الرئيسية</a></li>
                <li class="nav-item"><a class="nav-link" href="events.php">جميع الفعاليات</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">عن الجامعة</a></li>
                <li class="nav-item"><a class="nav-link" href="contact_us.php">اتصل بنا</a></li>
                <li class="nav-item"><a class="nav-link" href="Event_details.php">تفاصيل الفعاليات</a> </li>
                <li class="nav-item"><a class="nav-link" href="#"><i class="fas fa-lock me-1"></i> الإدارة</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="hero">
    <div class="container text-center text-white position-relative">
        <h1 class="mb-4">مرحباً بكم في دليل فعاليات<br>الجامعة الافتراضية السورية</h1>
        <p class="mb-4">اكتشف أحدث الفعاليات والأنشطة الطلابية، وشارك في تجربة تعليمية مميزة</p>
        <a href="events.php" class="btn btn-light btn-lg px-5 rounded-pill">
            <i class="fas fa-arrow-left me-2"></i> استكشف الفعاليات
        </a>
    </div>
</section>

<main>
    <div class="container mt-5">
        <!-- Featured Events Carousel -->
        <section class="mb-5" data-aos="fade-up">
            <div class="text-center mb-4">
                <h2 class="fw-bold">
                    <i class="fas fa-star text-warning me-2"></i>
                    فعاليات بارزة هذا الأسبوع
                </h2>
                <div class="divider mx-auto" style="width: 80px; height: 3px; background: linear-gradient(135deg, #6366f1, #8b5cf6);"></div>
            </div>

            <div id="featuredCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <div class="row">
                            <?php foreach ($featuredEvents as $index => $event): ?>
                            <div class="col-md-4 mb-3">
                                <div class="event-card">
                                    <img src="<?php echo $event['img']; ?>" alt="<?php echo $event['alt']; ?>">
                                    <span class="event-badge"><?php echo $event['badge']; ?></span>
                                    <div class="event-date-badge">
                                        <div class="day"><?php echo $event['day']; ?></div>
                                        <div class="month"><?php echo $event['month']; ?></div>
                                    </div>
                                    <div class="p-3">
                                        <h5 class="fw-bold"><?php echo $event['title']; ?></h5>
                                        <p class="text-muted small"><?php echo $event['desc']; ?></p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <small class="text-muted"><i class="fas fa-map-marker-alt"></i> <?php echo $event['location']; ?></small>
                                            <a href="<?php echo $event['link']; ?>" class="btn btn-sm btn-outline-primary rounded-pill">تفاصيل</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#featuredCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#featuredCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </section>

        <!-- Categories -->
        <section class="mb-5" data-aos="fade-up" data-aos-delay="100">
            <div class="text-center mb-4">
                <h2 class="fw-bold">
                    <i class="fas fa-tags me-2"></i>
                    التصنيفات السريعة
                </h2>
                <div class="divider mx-auto" style="width: 80px; height: 3px; background: linear-gradient(135deg, #6366f1, #8b5cf6);"></div>
            </div>
            <div class="row">
                <?php foreach ($categories as $cat): ?>
                <div class="col-md-3 col-6 mb-3">
                    <a href="#" class="text-decoration-none">
                        <div class="category-card">
                            <i class="fas <?php echo $cat['icon']; ?>"></i>
                            <h5 class="mb-0"><?php echo $cat['name']; ?></h5>
                            <small class="text-muted"><?php echo $cat['count']; ?> فعالية</small>
                        </div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="stats-section mb-5" data-aos="zoom-in">
            <div class="container">
                <div class="row">
                    <?php foreach ($stats as $stat): ?>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="stat-item">
                            <i class="fas <?php echo $stat['icon']; ?> fa-3x mb-2"></i>
                            <span class="stat-number" data-count="<?php echo $stat['number']; ?>">0</span>
                            <span><?php echo $stat['label']; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Latest Events -->
        <section class="mb-5" data-aos="fade-up">
            <div class="text-center mb-4">
                <h2 class="fw-bold">
                    <i class="fas fa-newspaper me-2"></i>
                    أحدث الفعاليات
                </h2>
                <div class="divider mx-auto" style="width: 80px; height: 3px; background: linear-gradient(135deg, #6366f1, #8b5cf6);"></div>
            </div>
            <div class="row">
                <?php foreach ($latestEvents as $event): ?>
                <div class="col-md-4 mb-4">
                    <div class="event-card">
                        <img src="<?php echo $event['img']; ?>" alt="<?php echo $event['title']; ?>">
                        <span class="event-badge"><?php echo $event['badge']; ?></span>
                        <div class="p-3">
                            <h5 class="fw-bold"><?php echo $event['title']; ?></h5>
                            <p class="text-muted small"><?php echo $event['desc']; ?></p>
                            <div class="mt-3">
                                <small class="text-muted d-block"><i class="fas fa-calendar"></i> <?php echo $event['date']; ?></small>
                                <small class="text-muted d-block"><i class="fas fa-map-marker-alt"></i> <?php echo $event['location']; ?></small>
                            </div>
                            <a href="#" class="btn btn-primary w-100 mt-3 rounded-pill">تسجيل الآن</a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="text-center mt-4">
                <a href="events.php" class="btn btn-outline-primary btn-lg rounded-pill px-5">
                    عرض جميع الفعاليات <i class="fas fa-arrow-left me-2"></i>
                </a>
            </div>
        </section>

        <!-- Testimonials -->
        <section class="mb-5" data-aos="fade-up">
            <div class="text-center mb-4">
                <h2 class="fw-bold">
                    <i class="fas fa-comments me-2"></i>
                    آراء الطلاب المشاركين
                </h2>
                <div class="divider mx-auto" style="width: 80px; height: 3px; background: linear-gradient(135deg, #6366f1, #8b5cf6);"></div>
                <p class="text-muted mt-2">ما يقوله طلابنا عن تجربتهم مع فعاليات الجامعة</p>
            </div>
            <div class="row">
                <?php foreach ($testimonials as $student): ?>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <img src="https://i.pinimg.com/736x/d2/9e/52/d29e52c8cfec7320b1fe09c8421c4156.jpg" alt="<?php echo $student['name']; ?>">
                        <h5 class="mt-2 mb-0"><?php echo $student['name']; ?></h5>
                        <div class="student-id"><?php echo $student['id']; ?></div>
                        <p class="text-warning mt-2">
                            <?php
                            $fullStars = floor($student['rating']);
                            $halfStar = ($student['rating'] - $fullStars) >= 0.5;
                            for ($i = 0; $i < $fullStars; $i++) echo '<i class="fas fa-star"></i>';
                            if ($halfStar) echo '<i class="fas fa-star-half-alt"></i>';
                            ?>
                        </p>
                        <p class="text-muted"><?php echo $student['text']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>
</main>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-university me-2"></i> جامعة الافتراضية السورية</h5>
                <p class="text-muted">نسعى لتقديم أفضل الفعاليات والأنشطة لطلابنا، ونعمل على تطوير تجربة تعليمية متكاملة تجمع بين الأصالة والمعاصرة.</p>
                <div class="social-icons mt-3">
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.facebook.com/share/14ZyeNMca6d/" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="https://www.linkedin.com/posts/syrianvirtualuniversity_%D9%83%D9%84%D9%85%D8%A9-%D8%B1%D8%A6%D9%8A%D8%B3-%D8%A7%D9%84%D8%AC%D8%A7%D9%85%D8%B9%D8%A9-%D8%A7%D9%84%D8%AF%D9%83%D8%AA%D9%88%D8%B1-%D8%B9%D8%A8%D8%A7%D8%AF%D8%A9-%D8%A7%D9%84%D8%AA%D8%A7%D9%85%D8%B1-activity-7379896261828558848-ZVZr?utm_source=share&utm_medium=member_android&rcm=ACoAAFTEsGMBe5gbGSngH2gOlaa_N0x_Iowb_Yg" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://youtube.com/@syrianvirtualuniversitysvu?si=s5gYdczIilwAOgM_" target="_blank"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-headset me-2"></i> تواصل معنا</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="fas fa-phone me-2"></i> +963 11 211 3469</li>
                    <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@virtualuni.edu</li>
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> سوريا، كفرسوسة - دوار الكارلتون</li>
                    <li class="mb-2"><i class="fas fa-clock me-2"></i> الأحد - الخميس: 9 صباحاً - 5 مساءً</li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5><i class="fas fa-link me-2"></i> روابط سريعة</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="index.php"><i class="fas fa-chevron-left me-1"></i> الرئيسية</a></li>
                    <li class="mb-2"><a href="events.php"><i class="fas fa-chevron-left me-1"></i> جميع الفعاليات</a></li>
                    <li class="mb-2"><a href="about.php"><i class="fas fa-chevron-left me-1"></i> عن الجامعة</a></li>
                    <li class="mb-2"><a href="contact_us.php"><i class="fas fa-chevron-left me-1"></i> اتصل بنا</a></li>
                    <li class="mb-2"><a href="#"><i class="fas fa-chevron-left me-1"></i> سياسة الخصوصية</a></li>
                </ul>
            </div>
        </div>
        <hr class="bg-secondary mt-4">
        <div class="text-center">
            <p class="mb-0">&copy; 2026 جامعة الافتراضية السورية - جميع الحقوق محفوظة</p>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<div class="back-to-top" id="backToTop">
    <i class="fas fa-arrow-up"></i>
</div>

<!-- WhatsApp Float Button -->
<a href="https://wa.me/963112113469" class="whatsapp-float" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });

    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) navbar.classList.add('scrolled');
        else navbar.classList.remove('scrolled');
    });

    const backToTop = document.getElementById('backToTop');
    window.addEventListener('scroll', function() {
        if (window.scrollY > 300) backToTop.classList.add('show');
        else backToTop.classList.remove('show');
    });
    backToTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    const counters = document.querySelectorAll('.stat-number');
    const speed = 200;
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-count'));
        let count = 0;
        const increment = target / speed;
        const updateCount = () => {
            if (count < target) {
                count += increment;
                counter.innerText = Math.ceil(count);
                setTimeout(updateCount, 10);
            } else counter.innerText = target;
        };
        updateCount();
    };
    const observerOptions = { threshold: 0.5, rootMargin: "0px" };
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    counters.forEach(counter => observer.observe(counter));
</script>
</body>
</html>