<?php
/**
 * متحكم المصادقة
 * Auth Controller
 */

require_once APP_PATH . '/models/User.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    /**
     * صفحة تسجيل الدخول
     */
    public function login() {
        // إذا كان المستخدم مسجل دخول بالفعل، إعادة توجيه للرئيسية
        if (isLoggedIn()) {
            redirect('');
        }
        
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF
            if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $error = 'Invalid request';
            } else {
                $email = cleanInput($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                
                if (empty($email) || empty($password)) {
                    $error = __('required_field');
                } else {
                    $result = $this->userModel->login($email, $password);
                    
                    if ($result['success']) {
                        loginUser($result['user']['id']);
                        
                        // إعادة توجيه للصفحة المطلوبة أو الرئيسية
                        $redirect = $_SESSION['redirect_after_login'] ?? '';
                        unset($_SESSION['redirect_after_login']);
                        
                        redirect($redirect ?: '');
                    } else {
                        $error = $result['message'];
                    }
                }
            }
        }
        
        require_once APP_PATH . '/views/auth/login.php';
    }
    
    /**
     * صفحة التسجيل
     */
    public function register() {
        // إذا كان المستخدم مسجل دخول بالفعل، إعادة توجيه للرئيسية
        if (isLoggedIn()) {
            redirect('');
        }
        
        $error = '';
        $success = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF
            if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $error = 'Invalid request';
            } else {
                $name = cleanInput($_POST['name'] ?? '');
                $email = cleanInput($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';
                $phone = cleanInput($_POST['phone'] ?? '');
                
                // التحقق من المدخلات
                if (empty($name) || empty($email) || empty($password)) {
                    $error = __('required_field');
                } elseif (!validateEmail($email)) {
                    $error = __('invalid_email');
                } elseif (strlen($password) < PASSWORD_MIN_LENGTH) {
                    $error = __('password_min_length');
                } elseif ($password !== $confirmPassword) {
                    $error = __('passwords_not_match');
                } else {
                    $result = $this->userModel->create([
                        'name' => $name,
                        'email' => $email,
                        'password' => $password,
                        'phone' => $phone
                    ]);
                    
                    if ($result['success']) {
                        // تسجيل الدخول تلقائياً
                        loginUser($result['user_id']);
                        redirect('');
                    } else {
                        $error = $result['message'];
                    }
                }
            }
        }
        
        require_once APP_PATH . '/views/auth/register.php';
    }
    
    /**
     * تسجيل الخروج
     */
    public function logout() {
        logoutUser();
        redirect('');
    }
}
