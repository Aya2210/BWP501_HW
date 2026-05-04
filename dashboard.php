<?php
// admin/dashboard.php
require_once 'config.php';
requireLogin(); // التأكد من أن المستخدم مسجل دخوله

// جلب إحصائيات
$stats = [];

// عدد الرسائل غير المقروءة
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM messages WHERE status = 'unread'");
$stats['unread_messages'] = mysqli_fetch_assoc($result)['count'];

// إجمالي الرسائل
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM messages");
$stats['total_messages'] = mysqli_fetch_assoc($result)['count'];

// عدد الفعاليات (إذا كان لديك جدول events)
$result = mysqli_query($conn, "SELECT COUNT(*) as count FROM events");
$stats['total_events'] = $result ? mysqli_fetch_assoc($result)['count'] : 0;

// آخر 5 رسائل
$result = mysqli_query($conn, "SELECT * FROM messages ORDER BY created_at DESC LIMIT 5");
$recent_messages = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $recent_messages[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: #f1f5f9;
        }
        .sidebar {
            background: #1e293b;
            min-height: 100vh;
            padding: 20px;
        }
        .sidebar h4 {
            color: white;
            margin-bottom: 30px;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: #94a3b8;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #4f46e5;
            color: white;
        }
        .sidebar .nav-link i {
            margin-left: 10px;
        }
        .content {
            padding: 25px;
        }
        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .stats-card i {
            font-size: 40px;
            margin-bottom: 15px;
            color: #4f46e5;
        }
        .stats-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        .table-custom {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .table-custom th {
            background: #f8fafc;
            padding: 15px;
        }
        .welcome-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 25px;
            color: white;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 p-0">
                <div class="sidebar">
                    <h4 class="text-center">
                        <i class="fas fa-calendar-alt me-2"></i>
                        لوحة التحكم
                    </h4>
                    <nav class="nav flex-column">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt"></i> الرئيسية
                        </a>
                        <a class="nav-link" href="messages.php">
                            <i class="fas fa-envelope"></i> الرسائل
                            <?php if ($stats['unread_messages'] > 0): ?>
                            <span class="badge bg-danger float-start"><?php echo $stats['unread_messages']; ?></span>
                            <?php endif; ?>
                        </a>
                        <a class="nav-link" href="events.php">
                            <i class="fas fa-calendar"></i> الفعاليات
                        </a>
                        <a class="nav-link" href="users.php">
                            <i class="fas fa-users"></i> المستخدمين
                        </a>
                        <a class="nav-link" href="settings.php">
                            <i class="fas fa-cog"></i> الإعدادات
                        </a>
                        <hr class="bg-secondary my-3">
                        <a class="nav-link" href="logout.php">
                            <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Content -->
            <div class="col-md-9 col-lg-10">
                <div class="content">
                    <div class="welcome-header">
                        <h2><i class="fas fa-user-shield me-2"></i> مرحباً، <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</h2>
                        <p class="mb-0">نحن سعداء بعودتك. إليك ملخص سريع للنشاطات</p>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-4">
                            <div class="stats-card">
                                <i class="fas fa-envelope"></i>
                                <h3><?php echo $stats['total_messages']; ?></h3>
                                <p class="text-muted mb-0">إجمالي الرسائل</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-card">
                                <i class="fas fa-envelope-open"></i>
                                <h3><?php echo $stats['unread_messages']; ?></h3>
                                <p class="text-muted mb-0">رسائل غير مقروءة</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-card">
                                <i class="fas fa-calendar-alt"></i>
                                <h3><?php echo $stats['total_events']; ?></h3>
                                <p class="text-muted mb-0">الفعاليات المنشورة</p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Messages -->
                    <div class="table-custom">
                        <div class="p-3 bg-light border-bottom">
                            <h5 class="mb-0"><i class="fas fa-clock me-2"></i> آخر الرسائل الواردة</h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>المرسل</th>
                                        <th>البريد الإلكتروني</th>
                                        <th>الموضوع</th>
                                        <th>التاريخ</th>
                                        <th>الحالة</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($recent_messages)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">لا توجد رسائل حتى الآن</td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($recent_messages as $msg): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($msg['full_name']); ?></td>
                                            <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                            <td><?php echo htmlspecialchars($msg['title']); ?></td>
                                            <td><?php echo date('Y-m-d', strtotime($msg['created_at'])); ?></td>
                                            <td>
                                                <?php if ($msg['status'] == 'unread'): ?>
                                                <span class="badge bg-danger">جديد</span>
                                                <?php else: ?>
                                                <span class="badge bg-success">مقروء</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="messages.php" class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>