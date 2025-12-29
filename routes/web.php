<?php
/**
 * نظام التوجيه
 * Routing System
 */

function route() {
    // الحصول على المسار المطلوب
    $url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : '';
    $url = filter_var($url, FILTER_SANITIZE_URL);
    
    // تقسيم المسار
    $urlParts = $url ? explode('/', $url) : [];
    
    // تحديد الـ Controller والـ Action
    $controllerName = !empty($urlParts[0]) ? ucfirst($urlParts[0]) . 'Controller' : 'HomeController';
    $action = isset($urlParts[1]) ? $urlParts[1] : 'index';
    $params = array_slice($urlParts, 2);
    
    // معالجة الطلبات الخاصة
    if ($url === '' || $url === 'home') {
        require_once APP_PATH . '/views/home.php';
        return;
    }
    
    // إدارة المستخدمين (يجب أن تكون قبل معالج admin العام)
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'users') {
        require_once APP_PATH . '/views/admin/users.php';
        return;
    }
    
    // إضافة منتج (يجب أن تكون قبل معالج admin العام)
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'add-product') {
        require_once APP_PATH . '/views/admin/add_product.php';
        return;
    }
    
    // حفظ منتج (معالج POST)
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'save-product') {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->saveProduct();
        return;
    }
    
    // تعديل منتج
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'edit-product' && isset($urlParts[2])) {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->editProduct($urlParts[2]);
        return;
    }
    
    // تحديث منتج (معالج POST)
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'update-product' && isset($urlParts[2])) {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->updateProduct($urlParts[2]);
        return;
    }
    
    // حذف منتج (معالج POST)
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'delete-product' && isset($urlParts[2])) {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->deleteProduct($urlParts[2]);
        return;
    }

    // حفظ الإعدادات
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'save-settings') {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->saveSettings();
        return;
    }

    // تقارير
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'reports') {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        
        if (isset($urlParts[2])) {
            switch ($urlParts[2]) {
                case 'sales':
                    $controller->reportSales();
                    break;
                case 'stock':
                    $controller->reportStock();
                    break;
                case 'orders':
                    $controller->reportOrders();
                    break;
                default:
                    $controller->reports();
            }
        } else {
            $controller->reports();
        }
        return;
    }

    // تحديث حالة الطلب
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'update-order-status') {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->updateOrderStatus();
        return;
    }

    // طباعة الفاتورة
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin' && isset($urlParts[1]) && $urlParts[1] === 'orders' && isset($urlParts[2]) && $urlParts[2] === 'invoice' && isset($urlParts[3])) {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->printInvoice($urlParts[3]);
        return;
    }
    
    // معالجة لوحة التحكم العامة - يجب أن تكون بعد جميع المسارات الفرعية
    if (!empty($urlParts[0]) && $urlParts[0] === 'admin') {
        require_once APP_PATH . '/controllers/AdminController.php';
        $controller = new AdminController();
        
        $action = isset($urlParts[1]) ? $urlParts[1] : 'index';
        
        if (method_exists($controller, $action)) {
            $controller->{$action}();
        } else {
            $controller->index();
        }
        return;
    }
    
    // معالجة المنتجات
    if ($urlParts[0] === 'products' || $urlParts[0] === 'product') {
        require_once APP_PATH . '/controllers/ProductController.php';
        $controller = new ProductController();
        
        if (isset($urlParts[1])) {
            if ($urlParts[1] === 'detail' && isset($urlParts[2])) {
                $controller->detail($urlParts[2]);
            } elseif (method_exists($controller, $urlParts[1])) {
                $controller->{$urlParts[1]}($params);
            } else {
                $controller->detail($urlParts[1]);
            }
        } else {
            $controller->index();
        }
        return;
    }
    
    // معالجة السلة
    if ($urlParts[0] === 'cart') {
        require_once APP_PATH . '/controllers/CartController.php';
        $controller = new CartController();
        
        $action = isset($urlParts[1]) ? $urlParts[1] : 'index';
        
        if (method_exists($controller, $action)) {
            $controller->{$action}();
        } else {
            $controller->index();
        }
        return;
    }
    
    // معالجة الطلبات
    if ($urlParts[0] === 'order' || $urlParts[0] === 'checkout') {
        require_once APP_PATH . '/controllers/OrderController.php';
        $controller = new OrderController();
        
        $action = isset($urlParts[1]) ? $urlParts[1] : 'checkout';
        
        if (method_exists($controller, $action)) {
            $controller->{$action}();
        } else {
            $controller->checkout();
        }
        return;
    }
    
    
    
    // معالجة المفضلة
    if ($urlParts[0] === 'wishlist') {
        require_once APP_PATH . '/controllers/WishlistController.php';
        $controller = new WishlistController();
        
        $action = isset($urlParts[1]) ? $urlParts[1] : 'index';
        
        if (method_exists($controller, $action)) {
            $controller->{$action}();
        } else {
            $controller->index();
        }
        return;
    }

    // معالجة المصادقة
    if ($urlParts[0] === 'auth' || $urlParts[0] === 'login' || $urlParts[0] === 'register' || $urlParts[0] === 'logout') {
        require_once APP_PATH . '/controllers/AuthController.php';
        $controller = new AuthController();
        
        switch ($urlParts[0]) {
            case 'login':
                $controller->login();
                break;
            case 'register':
                $controller->register();
                break;
            case 'logout':
                $controller->logout();
                break;
            default:
                if (isset($urlParts[1]) && method_exists($controller, $urlParts[1])) {
                    $controller->{$urlParts[1]}();
                } else {
                    $controller->login();
                }
        }
        return;
    }
    
    // صفحة الحساب الشخصي
    if (!empty($urlParts[0]) && $urlParts[0] === 'account') {
        require_once APP_PATH . '/views/account/index.php';
        return;
    }
    
    // تبديل اللغة
    if ($urlParts[0] === 'lang' && isset($urlParts[1])) {
        switchLanguage($urlParts[1]);
        header('Location: ' . $_SERVER['HTTP_REFERER'] ?? APP_URL);
        exit;
    }
    
    // تبديل الثيم
    if ($urlParts[0] === 'theme' && isset($urlParts[1])) {
        $_SESSION['theme'] = $urlParts[1] === 'dark' ? 'dark' : 'light';
        header('Location: ' . $_SERVER['HTTP_REFERER'] ?? APP_URL);
        exit;
    }
    
    // صفحة 404
    http_response_code(404);
    echo "404 - Page Not Found";
}

/**
 * إنشاء رابط URL
 */
function url($path = '') {
    return APP_URL . '/' . ltrim($path, '/');
}

/**
 * إنشاء رابط للأصول الثابتة
 */
function asset($path = '') {
    return APP_URL . '/assets/' . ltrim($path, '/');
}

/**
 * إعادة التوجيه
 */
function redirect($path) {
    header('Location: ' . url($path));
    exit;
}
