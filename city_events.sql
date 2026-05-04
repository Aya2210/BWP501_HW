-- --------------------------------------------------------
-- تحديث قاعدة البيانات city_events
-- الحفاظ على بياناتك الموجودة وإضافة الجداول الناقصة
-- --------------------------------------------------------

USE `city_events`;

-- --------------------------------------------------------
-- 1. تحديث جدول users: إضافة حقول جديدة + تشفير كلمة المرور
-- --------------------------------------------------------

-- إضافة حقول جديدة لجدول users (إذا لم تكن موجودة)
ALTER TABLE `users` 
ADD COLUMN IF NOT EXISTS `email` VARCHAR(100) DEFAULT NULL AFTER `password`,
ADD COLUMN IF NOT EXISTS `full_name` VARCHAR(100) DEFAULT NULL AFTER `email`,
ADD COLUMN IF NOT EXISTS `role` ENUM('admin', 'editor', 'viewer') DEFAULT 'editor' AFTER `full_name`,
ADD COLUMN IF NOT EXISTS `last_login` DATETIME DEFAULT NULL AFTER `role`,
ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `last_login`;

-- تحديث كلمة مرور المشفر (admin -> admin123)
-- كلمة المرور الجديدة: admin123 (مشفرة)
UPDATE `users` SET `password` = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE `username` = 'admin';

-- --------------------------------------------------------
-- 2. تحديث جدول events: إضافة حقول جديدة
-- --------------------------------------------------------

-- إضافة حقول جديدة لجدول events (إذا لم تكن موجودة)
ALTER TABLE `events` 
ADD COLUMN IF NOT EXISTS `short_description` VARCHAR(500) DEFAULT NULL AFTER `description`,
ADD COLUMN IF NOT EXISTS `event_time` TIME DEFAULT NULL AFTER `event_date`,
ADD COLUMN IF NOT EXISTS `capacity` INT(11) DEFAULT NULL AFTER `location`,
ADD COLUMN IF NOT EXISTS `registered_count` INT(11) DEFAULT 0 AFTER `capacity`,
ADD COLUMN IF NOT EXISTS `is_free` TINYINT(1) DEFAULT 1 AFTER `registered_count`,
ADD COLUMN IF NOT EXISTS `price` DECIMAL(10,2) DEFAULT 0.00 AFTER `is_free`,
ADD COLUMN IF NOT EXISTS `status` ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming' AFTER `price`,
ADD COLUMN IF NOT EXISTS `featured` TINYINT(1) DEFAULT 0 AFTER `status`,
ADD COLUMN IF NOT EXISTS `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP AFTER `featured`;

-- تحديث الفعاليات الموجودة (جعلها upcoming)
UPDATE `events` SET `status` = 'upcoming', `is_free` = 1 WHERE `status` IS NULL;

-- تحديث بعض الفعاليات كمميزة (featured)
UPDATE `events` SET `featured` = 1 WHERE `id` IN (1, 3, 4);

-- --------------------------------------------------------
-- 3. إنشاء جدول messages (الرسائل)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `full_name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `subject_type` ENUM('استفسار عن فعالية', 'اقتراح فعالية جديدة', 'مشكلة تقنية', 'شكوى أو اقتراح') NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `message` TEXT NOT NULL,
    `status` ENUM('unread', 'read', 'replied') DEFAULT 'unread',
    `admin_reply` TEXT DEFAULT NULL,
    `replied_at` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. إنشاء جدول event_registrations (تسجيلات الفعاليات)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `event_registrations`;
CREATE TABLE IF NOT EXISTS `event_registrations` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `event_id` INT(11) NOT NULL,
    `student_name` VARCHAR(100) NOT NULL,
    `student_email` VARCHAR(100) NOT NULL,
    `student_phone` VARCHAR(20) DEFAULT NULL,
    `student_id` VARCHAR(50) DEFAULT NULL,
    `status` ENUM('pending', 'confirmed', 'cancelled', 'attended') DEFAULT 'pending',
    `registered_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`event_id`) REFERENCES `events`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. إنشاء جدول testimonials (آراء الطلاب)
-- --------------------------------------------------------

DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE IF NOT EXISTS `testimonials` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `student_name` VARCHAR(100) NOT NULL,
    `student_id` VARCHAR(50) DEFAULT NULL,
    `rating` DECIMAL(2,1) DEFAULT 5.0,
    `comment` TEXT NOT NULL,
    `is_approved` TINYINT(1) DEFAULT 1,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- إضافة آراء نموذجية
INSERT INTO `testimonials` (`student_name`, `student_id`, `rating`, `comment`) VALUES
('آية حموش', 'aya_238683', 5, 'تجربة رائعة! الفعاليات منظمة ومفيدة جداً'),
('فاطمة الريس', 'fatemah_313845', 5, 'اكتسبت معرفة جديدة وتفاعلت مع زملائي'),
('آسراء الرفاعي', 'esraa_245951', 5, 'أنصح جميع الطلاب بالمشاركة في الفعاليات');

-- --------------------------------------------------------
-- 6. عرض ملخص التحديثات
-- --------------------------------------------------------

SELECT 'users' AS `الجدول`, COUNT(*) AS `عدد السجلات` FROM `users`
UNION ALL
SELECT 'events', COUNT(*) FROM `events`
UNION ALL
SELECT 'messages', COUNT(*) FROM `messages`
UNION ALL
SELECT 'event_registrations', COUNT(*) FROM `event_registrations`
UNION ALL
SELECT 'testimonials', COUNT(*) FROM `testimonials`;