<?php
/**
 * وظائف المصادقة المساعدة
 * Authentication Helper Functions
 */

/**
 * التحقق من تسجيل دخول المستخدم
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * الحصول على معرف المستخدم الحالي
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * اختصار للحصول على المستخدم الحالي
 */
function getUser() {
    return getCurrentUser();
}

/**
 * الحصول على بيانات المستخدم الحالي
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT id, name, email, phone, role FROM users WHERE id = ?");
        $stmt->execute([getUserId()]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

/**
 * تسجيل دخول المستخدم
 */
function loginUser($userId) {
    $_SESSION['user_id'] = $userId;
    $_SESSION['logged_in'] = true;
    
    // تجديد معرف الجلسة لمنع اختطاف الجلسة
    session_regenerate_id(true);
}

/**
 * تسجيل خروج المستخدم
 */
function logoutUser() {
    $_SESSION = [];
    
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    session_destroy();
}

/**
 * التحقق من أن المستخدم مسؤول
 */
function isAdmin() {
    if (!isLoggedIn()) {
        return false;
    }
    
    $user = getCurrentUser();
    return isset($user['role']) && $user['role'] === 'admin';
}

/**
 * حماية الصفحة (يتطلب تسجيل دخول)
 */
function requireAuth() {
    if (!isLoggedIn()) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
        redirect('login');
    }
}

/**
 * حماية الصفحة (يتطلب صلاحيات مسؤول)
 */
function requireAdmin() {
    if (!isAdmin()) {
        redirect('');
    }
}

/**
 * إنشاء CSRF Token
 */
function generateCsrfToken() {
    if (!isset($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

/**
 * التحقق من CSRF Token
 */
function verifyCsrfToken($token) {
    return isset($_SESSION[CSRF_TOKEN_NAME]) && hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
}

/**
 * حقل CSRF مخفي للنماذج
 */
function csrfField() {
    $token = generateCsrfToken();
    return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars($token) . '">';
}

/**
 * تنظيف المدخلات
 */
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * التحقق من صحة البريد الإلكتروني
 */
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

/**
 * تشفير كلمة المرور
 */
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

/**
 * التحقق من كلمة المرور
 */
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}
