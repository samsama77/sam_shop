<?php
/**
 * ملف الإعدادات الرئيسي
 * Main Configuration File
 */

// إعدادات قاعدة البيانات / Database Settings
define('DB_HOST', 'localhost');
define('DB_NAME', 'fashion_store');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// إعدادات التطبيق / Application Settings
define('APP_NAME', 'Fashion Store');
define('APP_NAME_AR', 'متجر الأزياء');
define('APP_URL', 'http://localhost:8080/my_pro/public');
define('APP_ENV', 'development'); // development or production

// المسارات / Paths
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');

// إعدادات الجلسة / Session Settings
define('SESSION_NAME', 'fashion_store_session');
define('SESSION_LIFETIME', 7200); // 2 hours

// إعدادات الأمان / Security Settings
define('CSRF_TOKEN_NAME', 'csrf_token');
define('PASSWORD_MIN_LENGTH', 8);

// إعدادات الصور / Image Settings
define('MAX_IMAGE_SIZE', 5242880); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('IMAGE_QUALITY', 85);

// الإعدادات الافتراضية / Default Settings
define('DEFAULT_LANG', 'ar');
define('DEFAULT_CURRENCY', 'SAR');
define('ITEMS_PER_PAGE', 12);

// وضع العرض / Display Mode
define('ENABLE_DEBUG', APP_ENV === 'development');

// عرض الأخطاء في وضع التطوير فقط
if (ENABLE_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// المنطقة الزمنية / Timezone
date_default_timezone_set('Asia/Riyadh');

// بدء الجلسة / Start Session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

// تعيين اللغة الافتراضية / Set Default Language
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = DEFAULT_LANG;
}

// تعيين الثيم الافتراضي / Set Default Theme
if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = 'light';
}
