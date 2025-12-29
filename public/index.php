<?php
/**
 * نقطة الدخول الرئيسية للتطبيق
 * Application Entry Point
 */

// تحميل ملف الإعدادات
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';

// تحميل المساعدات
require_once APP_PATH . '/helpers/auth.php';
require_once APP_PATH . '/helpers/lang.php';
require_once APP_PATH . '/helpers/upload.php';
require_once APP_PATH . '/helpers/settings.php';
require_once APP_PATH . '/helpers/wishlist_helper.php';

// تحميل نظام التوجيه
require_once ROOT_PATH . '/routes/web.php';

// تنفيذ التوجيه
route();
