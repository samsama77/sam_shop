<?php
/**
 * متحكم المفضلة
 * Wishlist Controller
 */

require_once APP_PATH . '/models/Wishlist.php';

class WishlistController {
    private $wishlistModel;
    
    public function __construct() {
        $this->wishlistModel = new Wishlist();
    }
    
    /**
     * صفحة عرض المفضلة
     */
    public function index() {
        // التحقق من تسجيل الدخول
        if (!isLoggedIn()) {
            $_SESSION['redirect_after_login'] = 'wishlist';
            redirect('login');
            return;
        }
        
        $userId = getUserId();
        $products = $this->wishlistModel->getUserWishlist($userId);
        
        require_once APP_PATH . '/views/wishlist/index.php';
    }
    
    /**
     * تبديل حالة المفضلة (AJAX)
     */
    public function toggle() {
        // إعداد استجابة JSON
        header('Content-Type: application/json');
        
        // التحقق من تسجيل الدخول
        if (!isLoggedIn()) {
            echo json_encode(['success' => false, 'message' => 'Login required', 'redirect' => url('login')]);
            return;
        }
        
        // الحصول على البيانات
        $input = json_decode(file_get_contents('php://input'), true);
        $productId = $input['product_id'] ?? null;
        
        if (!$productId) {
            echo json_encode(['success' => false, 'message' => 'Product ID is required']);
            return;
        }
        
        $userId = getUserId();
        
        // تبديل الحالة
        $isAdded = $this->wishlistModel->toggle($userId, $productId);
        $count = $this->wishlistModel->count($userId);
        
        echo json_encode([
            'success' => true,
            'is_added' => $isAdded,
            'count' => $count,
            'message' => $isAdded ? 
                (isArabic() ? 'تمت الإضافة للمفضلة' : 'Added to wishlist') : 
                (isArabic() ? 'تم الحذف من المفضلة' : 'Removed from wishlist')
        ]);
    }
}
