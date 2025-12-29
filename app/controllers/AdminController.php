<?php
/**
 * Admin Controller - لوحة تحكم المسؤول
 */

class AdminController {
    
    public function index() {
        // التحقق من صلاحيات المسؤول
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        // إحصائيات عامة
        require_once APP_PATH . '/models/Product.php';
        require_once APP_PATH . '/models/User.php';
        require_once APP_PATH . '/models/Order.php';
        
        $db = Database::getInstance()->getConnection();
        
        // عدد المنتجات
        $stmt = $db->query("SELECT COUNT(*) as count FROM products");
        $productsCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // عدد المستخدمين
        $stmt = $db->query("SELECT COUNT(*) as count FROM users");
        $usersCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // عدد الطلبات
        $stmt = $db->query("SELECT COUNT(*) as count FROM orders");
        $ordersCount = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
        
        // إجمالي المبيعات
        $stmt = $db->query("SELECT SUM(total_amount) as total FROM orders");
        $totalSales = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
        
        // آخر الطلبات
        $stmt = $db->prepare("
            SELECT o.*, u.name as customer_name 
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
            LIMIT 10
        ");
        $stmt->execute();
        $latestOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $stats = [
            'products' => $productsCount,
            'users' => $usersCount,
            'orders' => $ordersCount,
            'sales' => $totalSales,
            'latestOrders' => $latestOrders
        ];
        
        require_once APP_PATH . '/views/admin/dashboard.php';
    }
    
    public function products() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        require_once APP_PATH . '/models/Product.php';
        $productModel = new Product();
        $products = $productModel->getAllAdmin();
        
        require_once APP_PATH . '/views/admin/products.php';
    }
    
    public function orders() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("
            SELECT o.*, u.name as customer_name 
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
        ");
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once APP_PATH . '/views/admin/orders.php';
    }
    
    /**
     * حفظ منتج جديد
     */
    public function saveProduct() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        // التحقق من CSRF
        if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token';
            redirect('admin/add-product');
            return;
        }
        
        // التحقق من البيانات المطلوبة
        $required = ['name_ar', 'name_en', 'category_id', 'base_price', 'stock_quantity'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error'] = 'Please fill all required fields';
                redirect('admin/add-product');
                return;
            }
        }
        
        // رفع الصورة
        if (!isset($_FILES['main_image']) || $_FILES['main_image']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['error'] = 'Please upload a product image';
            redirect('admin/add-product');
            return;
        }
        
        $uploadResult = uploadImage($_FILES['main_image'], 'products');
        if (!$uploadResult['success']) {
            $_SESSION['error'] = $uploadResult['message'] ?? 'Failed to upload image';
            redirect('admin/add-product');
            return;
        }
        
        $imagePath = $uploadResult['path'];
        
        // إنشاء slug من الاسم الإنجليزي
        $slug = strtolower(str_replace(' ', '-', trim($_POST['name_en']))) . '-' . time();
        
        try {
            $db = Database::getInstance()->getConnection();
            
            $stmt = $db->prepare("
                INSERT INTO products (
                    category_id, name_ar, name_en, slug, description_ar, description_en,
                    base_price, discount_price, main_image, stock_quantity, is_active
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $_POST['category_id'],
                $_POST['name_ar'],
                $_POST['name_en'],
                $slug,
                $_POST['description_ar'] ?? '',
                $_POST['description_en'] ?? '',
                $_POST['base_price'],
                !empty($_POST['discount_price']) ? $_POST['discount_price'] : null,
                $imagePath,
                $_POST['stock_quantity'],
                isset($_POST['is_active']) ? 1 : 0
            ]);
            
            $_SESSION['success'] = 'Product added successfully!';
            redirect('admin/products');
            
        } catch (PDOException $e) {
            // حذف الصورة المرفوعة في حالة الخطأ
            if (file_exists(UPLOAD_PATH . '/' . $imagePath)) {
                unlink(UPLOAD_PATH . '/' . $imagePath);
            }
            
            $_SESSION['error'] = 'Database error: ' . $e->getMessage();
            redirect('admin/add-product');
        }
    }
    
    /**
     * عرض صفحة تعديل المنتج
     */
    public function editProduct($id) {
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        require_once APP_PATH . '/models/Product.php';
        $productModel = new Product();
        $product = $productModel->findByIdAdmin($id);
        
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            redirect('admin/products');
            return;
        }
        
        // الحصول على الأقسام
        $db = Database::getInstance()->getConnection();
        $stmt = $db->query("SELECT * FROM categories WHERE is_active = 1 ORDER BY name_ar");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once APP_PATH . '/views/admin/edit-product.php';
    }
    
    /**
     * تحديث المنتج
     */
    public function updateProduct($id) {
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        // التحقق من CSRF
        if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token';
            redirect('admin/edit-product/' . $id);
            return;
        }
        
        require_once APP_PATH . '/models/Product.php';
        $productModel = new Product();
        
        // التحقق من وجود المنتج
        $product = $productModel->findByIdAdmin($id);
        if (!$product) {
            $_SESSION['error'] = 'Product not found';
            redirect('admin/products');
            return;
        }
        
        // التحقق من البيانات المطلوبة
        $required = ['name_ar', 'name_en', 'category_id', 'base_price', 'stock_quantity'];
        foreach ($required as $field) {
            if (empty($_POST[$field])) {
                $_SESSION['error'] = 'Please fill all required fields';
                redirect('admin/edit-product/' . $id);
                return;
            }
        }
        
        // تجهيز البيانات
        $data = [
            'category_id' => $_POST['category_id'],
            'name_ar' => $_POST['name_ar'],
            'name_en' => $_POST['name_en'],
            'description_ar' => $_POST['description_ar'] ?? '',
            'description_en' => $_POST['description_en'] ?? '',
            'base_price' => $_POST['base_price'],
            'discount_price' => !empty($_POST['discount_price']) ? $_POST['discount_price'] : null,
            'stock_quantity' => $_POST['stock_quantity'],
            'is_active' => isset($_POST['is_active']) ? 1 : 0,
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0
        ];
        
        // معالجة رفع الصورة الجديدة إذا تم تحديدها
        if (isset($_FILES['main_image']) && $_FILES['main_image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['main_image'], 'products');
            if ($uploadResult['success']) {
                // حذف الصورة القديمة
                if (!empty($product['main_image'])) {
                    $oldImagePath = UPLOAD_PATH . '/' . $product['main_image'];
                    if (file_exists($oldImagePath)) {
                        @unlink($oldImagePath);
                    }
                }
                $data['main_image'] = $uploadResult['path'];
            }
        }
        
        // تحديث المنتج
        if ($productModel->update($id, $data)) {
            $_SESSION['success'] = isArabic() ? 'تم تحديث المنتج بنجاح' : 'Product updated successfully';
            redirect('admin/products');
        } else {
            $_SESSION['error'] = isArabic() ? 'فشل تحديث المنتج' : 'Failed to update product';
            redirect('admin/edit-product/' . $id);
        }
    }
    
    /**
     * حذف المنتج
     */
    public function deleteProduct($id) {
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        // التحقق من CSRF
        if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token';
            redirect('admin/products');
            return;
        }
        
        require_once APP_PATH . '/models/Product.php';
        $productModel = new Product();
        
        if ($productModel->delete($id)) {
            $_SESSION['success'] = isArabic() ? 'تم حذف المنتج بنجاح' : 'Product deleted successfully';
        } else {
            $_SESSION['error'] = isArabic() ? 'فشل حذف المنتج' : 'Failed to delete product';
        }
        
        redirect('admin/products');
    }
    /**
     * صفحة الإعدادات
     */
    public function settings() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        $settings = [
            'store_name_ar' => getSetting('store_name_ar'),
            'store_name_en' => getSetting('store_name_en'),
            'store_logo' => getSetting('store_logo'),
            'contact_email' => getSetting('contact_email'),
            'contact_phone' => getSetting('contact_phone'),
            'contact_address' => getSetting('contact_address'),
            'facebook_url' => getSetting('facebook_url'),
            'twitter_url' => getSetting('twitter_url'),
            'instagram_url' => getSetting('instagram_url'),
            // Colors
            'primary_color' => getSetting('primary_color', '#C9A961'),
            'secondary_color' => getSetting('secondary_color', '#1A1A2E'),
            'bg_primary' => getSetting('bg_primary', '#FFFFFF'),
            'bg_secondary' => getSetting('bg_secondary', '#F8F7F4'),
            'text_primary' => getSetting('text_primary', '#1A1A1A'),
            
            // Dark Mode Colors
            'dark_primary_color' => getSetting('dark_primary_color', '#E8D7B5'),
            'dark_secondary_color' => getSetting('dark_secondary_color', '#1A1A2E'),
            'dark_bg_primary' => getSetting('dark_bg_primary', '#0F0F1E'),
            'dark_bg_secondary' => getSetting('dark_bg_secondary', '#1A1A2E'),
            'dark_text_primary' => getSetting('dark_text_primary', '#F8F7F4')
        ];
        
        require_once APP_PATH . '/views/admin/settings.php';
    }

    /**
     * حفظ الإعدادات
     */
    public function saveSettings() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }

        if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token';
            redirect('admin/settings');
            return;
        }

        $fields = [
            'store_name_ar', 'store_name_en', 'contact_email', 
            'contact_phone', 'contact_address', 
            'facebook_url', 'twitter_url', 'instagram_url',
            // Light Mode
            'primary_color', 'secondary_color', 'bg_primary', 'bg_secondary', 'text_primary',
            // Dark Mode
            'dark_primary_color', 'dark_secondary_color', 'dark_bg_primary', 'dark_bg_secondary', 'dark_text_primary'
        ];

        foreach ($fields as $field) {
            if (isset($_POST[$field])) {
                updateSetting($field, $_POST[$field]);
            }
        }

        // Handle Logo Upload
        if (isset($_FILES['store_logo']) && $_FILES['store_logo']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadImage($_FILES['store_logo'], 'settings');
            if ($uploadResult['success']) {
                // Delete old logo if exists is too logic heavy for now, just overwrite setting
                updateSetting('store_logo', $uploadResult['path']);
            } else {
                $_SESSION['error'] = $uploadResult['message'];
            }
        }

        $_SESSION['success'] = isArabic() ? 'تم تحديث الإعدادات بنجاح' : 'Settings updated successfully';
        redirect('admin/settings');
    }

    /**
     * تحديث حالة الطلب
     */
    public function updateOrderStatus() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }

        if (!isset($_POST['csrf_token']) || !verifyCsrfToken($_POST['csrf_token'])) {
            $_SESSION['error'] = 'Invalid security token';
            redirect('admin/orders');
            return;
        }

        if (!isset($_POST['order_id']) || !isset($_POST['status'])) {
            redirect('admin/orders');
            return;
        }

        require_once APP_PATH . '/models/Order.php';
        $orderModel = new Order();
        
        if ($orderModel->updateStatus($_POST['order_id'], $_POST['status'])) {
            $_SESSION['success'] = isArabic() ? 'تم تحديث حالة الطلب بنجاح' : 'Order status updated successfully';
        } else {
            $_SESSION['error'] = isArabic() ? 'فشل تحديث حالة الطلب' : 'Failed to update order status';
        }
        
        redirect('admin/orders');
    }

    /**
     * صفحة التقارير الرئيسية
     */
    public function reports() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }
        
        require_once APP_PATH . '/views/admin/reports.php';
    }

    /**
     * تقرير المبيعات
     */
    public function reportSales() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }

        $db = Database::getInstance()->getConnection();
        
        // إجمالي المبيعات
        $stmt = $db->query("SELECT SUM(total_amount) as total, COUNT(*) as count FROM orders WHERE status = 'completed'");
        $totalSales = $stmt->fetch(PDO::FETCH_ASSOC);

        // المبيعات حسب الشهر (آخر 6 أشهر)
        $stmt = $db->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') as month, SUM(total_amount) as total, COUNT(*) as count
            FROM orders 
            WHERE status = 'completed' 
            GROUP BY month 
            ORDER BY month DESC 
            LIMIT 6
        ");
        $monthlySales = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // أفضل المنتجات مبيعاً
        $stmt = $db->query("
            SELECT product_name, SUM(quantity) as sold_qty, SUM(subtotal) as total_revenue
            FROM order_items
            JOIN orders ON order_items.order_id = orders.id
            WHERE orders.status = 'completed'
            GROUP BY product_id
            ORDER BY sold_qty DESC
            LIMIT 10
        ");
        $topProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once APP_PATH . '/views/admin/reports/sales.php';
    }

    /**
     * تقرير مخزون المنتجات
     */
    public function reportStock() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }

        require_once APP_PATH . '/models/Product.php';
        $productModel = new Product();
        $products = $productModel->getAllAdmin();
        
        // إحصائيات المخزون
        $totalStock = 0;
        $totalValue = 0;
        $lowStock = 0;

        foreach ($products as $product) {
            $totalStock += $product['stock_quantity'];
            $totalValue += $product['stock_quantity'] * $product['base_price'];
            if ($product['stock_quantity'] < 5) {
                $lowStock++;
            }
        }

        require_once APP_PATH . '/views/admin/reports/stock.php';
    }

    /**
     * تقرير الطلبات
     */
    public function reportOrders() {
        if (!isAdmin()) {
            redirect('login');
            return;
        }

        $db = Database::getInstance()->getConnection();
        
        // جلب جميع الطلبات مع بيانات المستخدم
        $stmt = $db->query("
            SELECT o.*, u.name as customer_name, u.email as customer_email
            FROM orders o
            LEFT JOIN users u ON o.user_id = u.id
            ORDER BY o.created_at DESC
        ");
        $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require_once APP_PATH . '/views/admin/reports/orders.php';
    }
    /**
     * طباعة الفاتورة
     */
    public function printInvoice($id) {
        if (!isAdmin()) {
            redirect('login');
            return;
        }

        require_once APP_PATH . '/models/Order.php';
        $orderModel = new Order();
        $order = $orderModel->findById($id);

        if (!$order) {
            $_SESSION['error'] = 'Order not found';
            redirect('admin/orders');
            return;
        }

        // Calculate subtotal and tax if needed (assuming tax is included or simple calculation for now)
        // For this example, we just pass the order data
        
        require_once APP_PATH . '/views/admin/invoice.php';
    }
}
