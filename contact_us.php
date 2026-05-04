<?php
// تضمين ملف اتصال قاعدة البيانات
require_once 'db.php';

// ---------------------- معالجة نموذج الاتصال ----------------------
$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // التحقق من وجود البيانات
    if (isset($_POST['fullName']) && isset($_POST['email']) && isset($_POST['subjectType']) && isset($_POST['title']) && isset($_POST['message'])) {
        
        $fullName = mysqli_real_escape_string($conn, trim($_POST['fullName']));
        $email = mysqli_real_escape_string($conn, trim($_POST['email']));
        $phone = isset($_POST['phone']) ? mysqli_real_escape_string($conn, trim($_POST['phone'])) : '';
        $subjectType = mysqli_real_escape_string($conn, trim($_POST['subjectType']));
        $title = mysqli_real_escape_string($conn, trim($_POST['title']));
        $message = mysqli_real_escape_string($conn, trim($_POST['message']));
        
        // التحقق من صحة البريد الإلكتروني
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            
            // إدخال البيانات في قاعدة البيانات
            $sql = "INSERT INTO messages (full_name, email, phone, subject_type, title, message) 
                    VALUES ('$fullName', '$email', '$phone', '$subjectType', '$title', '$message')";
            
            if (mysqli_query($conn, $sql)) {
                $success_message = 'تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.';
            } else {
                $error_message = 'حدث خطأ في النظام. الرجاء المحاولة مرة أخرى.';
                // لتتبع الأخطاء (يمكنك إلغاء التعليق للتجربة)
                // $error_message .= ' خطأ: ' . mysqli_error($conn);
            }
        } else {
            $error_message = 'يرجى إدخال بريد إلكتروني صحيح.';
        }
    } else {
        $error_message = 'يرجى تعبئة جميع الحقول المطلوبة.';
    }
}

// جلب إحصائيات الرسائل (اختياري)
$unread_count = 0;
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM messages WHERE status = 'unread'");
if ($result) {
    $row = mysqli_fetch_assoc($result);
    $unread_count = $row['count'];
}

mysqli_close($conn);

// ---------------------- البيانات الثابتة الأخرى ----------------------
// بيانات بطاقات التواصل
$contactCards = [
    [
        'icon' => 'fa-phone-alt',
        'title' => 'اتصل بنا',
        'lines' => ['+963 11 211 3469', '+963 11 211 3470'],
        'note' => 'من الأحد إلى الخميس 9ص-5م'
    ],
    [
        'icon' => 'fa-envelope',
        'title' => 'البريد الإلكتروني',
        'lines' => ['info@virtualuni.edu.sy', 'support@virtualuni.edu.sy'],
        'note' => 'نرد خلال 24 ساعة'
    ],
    [
        'icon' => 'fa-map-marker-alt',
        'title' => 'موقعنا',
        'lines' => ['دمشق، سوريا', 'كفرسوسة، دوار الكارلتون'],
        'note' => 'بناية الجامعة الافتراضية'
    ]
];

// ساعات العمل
$workingHours = [
    ['day' => 'الأحد - الخميس', 'hours' => '9:00 ص - 5:00 م'],
    ['day' => 'الجمعة - السبت', 'hours' => 'مغلق'],
    ['day' => 'الدعم الفني', 'hours' => '24/7']
];

// الأسئلة الشائعة
$faqs = [
    [
        'question' => 'كيف يمكنني التسجيل في فعالية؟',
        'answer' => 'يمكنك التسجيل من خلال الضغط على زر "تسجيل الآن" في صفحة تفاصيل الفعالية، ثم إدخال بياناتك الأساسية.'
    ],
    [
        'question' => 'هل التسجيل في الفعاليات مجاني؟',
        'answer' => 'نعم، جميع الفعاليات المنظمة من قبل الجامعة مجانية بالكامل لجميع الطلاب المسجلين.'
    ],
    [
        'question' => 'كيف أحصل على شهادة مشاركة؟',
        'answer' => 'يتم إرسال شهادة المشاركة عبر بريدك الإلكتروني بعد انتهاء الفعالية مباشرة.'
    ],
    [
        'question' => 'ماذا أفعل إذا واجهت مشكلة تقنية؟',
        'answer' => 'يمكنك التواصل مع الدعم الفني عبر البريد support@virtualuni.edu.sy أو عبر واتساب.'
    ]
];

// روابط سريعة
$quickLinks = [
    ['name' => 'الأسئلة الشائعة', 'url' => '#'],
    ['name' => 'الدعم الفني', 'url' => '#'],
    ['name' => 'سياسة الخصوصية', 'url' => '#'],
    ['name' => 'الشروط والأحكام', 'url' => '#']
];

// روابط التذييل
$footerLinks = [
    ['name' => 'الرئيسية', 'url' => 'index.php'],
    ['name' => 'جميع الفعاليات', 'url' => 'events.php'],
    ['name' => 'عن الجامعة', 'url' => 'about.php']
];

// روابط التواصل الاجتماعي
$socialLinks = [
    ['icon' => 'fab fa-facebook-f', 'url' => '#'],
    ['icon' => 'fab fa-twitter', 'url' => '#'],
    ['icon' => 'fab fa-instagram', 'url' => '#']
];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا | جامعة الافتراضية السورية</title>
    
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

        .page-header {
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            padding: 90px 0 55px;
            text-align: center;
            color: white;
            margin-top: 70px;
            position: relative;
        }

        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .contact-card {
            background: white;
            border-radius: 20px;
            padding: 28px 20px;
            text-align: center;
            box-shadow: 0 5px 18px rgba(0,0,0,0.05);
            transition: 0.3s;
            height: 100%;
        }

        .contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }

        .contact-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        .contact-icon i {
            font-size: 30px;
            color: white;
        }

        .contact-card h4 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .contact-card p {
            color: #64748b;
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-container {
            background: white;
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .form-container h3 {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 11px 16px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,0.1);
        }

        .submit-btn {
            background: linear-gradient(120deg, #4f46e5, #7c3aed);
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1rem;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79,70,229,0.35);
        }

        .info-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }

        .info-card h4 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }

        .hours-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #e2e8f0;
        }

        .map-container {
            border-radius: 16px;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .faq-section {
            background: white;
            border-radius: 24px;
            padding: 35px;
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .faq-item {
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
        }

        .faq-question {
            font-weight: 600;
            cursor: pointer;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 5px 0;
        }

        .faq-question i {
            color: #4f46e5;
            transition: 0.3s;
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: 0.3s;
            color: #64748b;
            padding: 0 15px;
        }

        .faq-item.active .faq-answer {
            max-height: 150px;
            padding: 12px 15px 5px;
        }

        .faq-item.active .faq-question i {
            transform: rotate(180deg);
        }

        .footer {
            background: #0f172a;
            color: #94a3b8;
            padding: 45px 0 20px;
            margin-top: 20px;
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

        .alert-custom {
            border-radius: 12px;
            margin-bottom: 20px;
        }

        /* Badge للرسائل غير المقروءة */
        .badge-notify {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            padding: 4px 8px;
            font-size: 11px;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .page-header { padding: 70px 0 40px; margin-top: 60px; }
            .page-header h1 { font-size: 1.8rem; }
            .form-container { padding: 22px; }
            .contact-card { padding: 20px; }
        }
    </style>
</head>
<body>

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
                <li class="nav-item"><a class="nav-link" href="about.php">عن الجامعة</a></li>
                <li class="nav-item"><a class="nav-link active" href="contact.php">اتصل بنا</a></li>
                <li class="nav-item position-relative">
                    <a class="nav-link" href="admin/messages.php">
                        <i class="fas fa-envelope me-1"></i> الإدارة
                        <?php if ($unread_count > 0): ?>
                        <span class="badge-notify"><?php echo $unread_count; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- رأس الصفحة -->
<section class="page-header">
    <div class="container">
        <h1>تواصل معنا</h1>
        <p class="lead">نحن هنا لخدمتك، تواصل معنا عبر أي من القنوات التالية</p>
    </div>
</section>

<div class="container" style="margin-top: -30px;">
    
    <!-- عرض رسائل النجاح أو الخطأ -->
    <?php if ($success_message): ?>
    <div class="alert alert-success alert-custom" role="alert">
        <i class="fas fa-check-circle me-2"></i> <?php echo $success_message; ?>
    </div>
    <?php endif; ?>
    
    <?php if ($error_message): ?>
    <div class="alert alert-danger alert-custom" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error_message; ?>
    </div>
    <?php endif; ?>

    <!-- بطاقات التواصل -->
    <div class="row g-4">
        <?php foreach ($contactCards as $card): ?>
        <div class="col-md-4">
            <div class="contact-card">
                <div class="contact-icon">
                    <i class="fas <?php echo $card['icon']; ?>"></i>
                </div>
                <h4><?php echo $card['title']; ?></h4>
                <?php foreach ($card['lines'] as $line): ?>
                <p><?php echo $line; ?></p>
                <?php endforeach; ?>
                <p class="text-muted small"><?php echo $card['note']; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- نموذج الاتصال + معلومات جانبية -->
    <div class="row g-4 mt-2">
        <div class="col-lg-7">
            <div class="form-container">
                <h3>أرسل لنا رسالة</h3>
                <p class="text-muted mb-4">سنسعد بتلقي استفساراتكم واقتراحاتكم</p>
                
                <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" id="contactForm">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">الاسم الكامل *</label>
                            <input type="text" name="fullName" class="form-control" placeholder="أدخل اسمك" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">البريد الإلكتروني *</label>
                            <input type="email" name="email" class="form-control" placeholder="example@domain.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الجوال</label>
                            <input type="tel" name="phone" class="form-control" placeholder="09xxxxxxxx">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نوع الاستفسار *</label>
                            <select name="subjectType" class="form-select" required>
                                <option value="">اختر النوع</option>
                                <option>استفسار عن فعالية</option>
                                <option>اقتراح فعالية جديدة</option>
                                <option>مشكلة تقنية</option>
                                <option>شكوى أو اقتراح</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">عنوان الرسالة *</label>
                            <input type="text" name="title" class="form-control" placeholder="موضوع رسالتك" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">نص الرسالة *</label>
                            <textarea name="message" rows="4" class="form-control" placeholder="اكتب رسالتك هنا..." required></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                <label class="form-check-label" for="agreeTerms">
                                    أوافق على سياسة الخصوصية وشروط الاستخدام
                                </label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn submit-btn w-100">
                                <i class="fas fa-paper-plane me-2"></i> إرسال الرسالة
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <!-- ساعات العمل -->
            <div class="info-card">
                <h4><i class="fas fa-clock me-2"></i> ساعات العمل</h4>
                <?php foreach ($workingHours as $hour): ?>
                <div class="hours-item">
                    <span><?php echo $hour['day']; ?></span>
                    <span><?php echo $hour['hours']; ?></span>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- الخريطة -->
            <div class="map-container">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3320.789!2d36.276!3d33.513!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1518e6d4d2c3e2b7%3A0x1b8b3b2b8b2b8b2b!2z2YXYtdmK2YUg2KfZhNir2YTYrNmK!5e0!3m2!1sar!2s!4v1700000000000!5m2!1sar!2s" 
                    width="100%" 
                    height="200" 
                    style="border:0; border-radius: 16px;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>

            <!-- روابط سريعة -->
            <div class="info-card">
                <h4><i class="fas fa-link me-2"></i> روابط سريعة</h4>
                <div class="row">
                    <div class="col-6">
                        <ul class="list-unstyled">
                            <?php 
                            $half = ceil(count($quickLinks) / 2);
                            for ($i = 0; $i < $half; $i++): 
                            ?>
                            <li class="mb-2"><a href="<?php echo $quickLinks[$i]['url']; ?>" class="text-decoration-none"><?php echo $quickLinks[$i]['name']; ?></a></li>
                            <?php endfor; ?>
                        </ul>
                    </div>
                    <div class="col-6">
                        <ul class="list-unstyled">
                            <?php for ($i = $half; $i < count($quickLinks); $i++): ?>
                            <li class="mb-2"><a href="<?php echo $quickLinks[$i]['url']; ?>" class="text-decoration-none"><?php echo $quickLinks[$i]['name']; ?></a></li>
                            <?php endfor; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- الأسئلة الشائعة -->
    <div class="faq-section">
        <div class="text-center mb-4">
            <h3 class="fw-bold">الأسئلة الشائعة</h3>
            <p class="text-muted">أجوبة على أكثر الأسئلة شيوعاً</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <?php foreach ($faqs as $index => $faq): ?>
                <div class="faq-item">
                    <div class="faq-question">
                        <span><?php echo $faq['question']; ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <?php echo $faq['answer']; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- التذييل -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h5><i class="fas fa-university me-2"></i> جامعة الافتراضية</h5>
                <p class="small">نسعى لتقديم أفضل الفعاليات والأنشطة لطلابنا.</p>
                <div class="social-icons">
                    <?php foreach ($socialLinks as $social): ?>
                    <a href="<?php echo $social['url']; ?>"><i class="<?php echo $social['icon']; ?>"></i></a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <h5>روابط سريعة</h5>
                <ul class="list-unstyled small">
                    <?php foreach ($footerLinks as $link): ?>
                    <li><a href="<?php echo $link['url']; ?>"><?php echo $link['name']; ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-md-4 mb-3">
                <h5>النشرة البريدية</h5>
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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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

    // الأسئلة الشائعة
    const faqs = document.querySelectorAll('.faq-item');
    faqs.forEach(item => {
        const q = item.querySelector('.faq-question');
        q.addEventListener('click', () => {
            item.classList.toggle('active');
        });
    });

    <?php if ($success_message): ?>
    // عرض رسالة نجاح باستخدام SweetAlert
    Swal.fire({
        icon: 'success',
        title: 'تم الإرسال!',
        text: '<?php echo $success_message; ?>',
        confirmButtonColor: '#4f46e5'
    });
    <?php endif; ?>
</script>
</body>
</html>