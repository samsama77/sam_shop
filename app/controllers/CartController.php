<?php
/**
 * متحكم السلة
 * Cart Controller
 */

class CartController {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * صفحة السلة
     */
    public function index() {
        $cartItems = $this->getCartItems();
        $cartTotal = $this->calculateTotal($cartItems);
        
        require_once APP_PATH . '/views/cart/cart.php';
    }
    
    /**
     * إضافة منتج للسلة
     */
    public function add() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cart');
        }
        
        $productId = (int)($_POST['product_id'] ?? 0);
        $variantId = !empty($_POST['variant_id']) ? (int)$_POST['variant_id'] : null;
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        
        if ($productId <= 0) {
            redirect('cart');
        }
        
        try {
            // التحقق من وجود المنتج في السلة
            $existing = $this->getCartItem($productId, $variantId);
            
            if ($existing) {
                // تحديث الكمية
                $newQuantity = $existing['quantity'] + $quantity;
                $stmt = $this->db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
                $stmt->execute([$newQuantity, $existing['id']]);
            } else {
                // إضافة منتج جديد
                $userId = isLoggedIn() ? getUserId() : null;
                $sessionId = !$userId ? session_id() : null;
                
                $stmt = $this->db->prepare("INSERT INTO cart (user_id, session_id, product_id, variant_id, quantity) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$userId, $sessionId, $productId, $variantId, $quantity]);
            }
            
            $_SESSION['cart_message'] = __('added_to_cart');
            
        } catch (PDOException $e) {
            // معالجة الخطأ
        }
        
        // إعادة توجيه AJAX
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => __('added_to_cart')]);
            exit;
        }
        
        redirect('cart');
    }
    
    /**
     * تحديث السلة
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect('cart');
        }
        
        $cartId = (int)($_POST['cart_id'] ?? 0);
        $quantity = max(1, (int)($_POST['quantity'] ?? 1));
        
        try {
            $stmt = $this->db->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            $stmt->execute([$quantity, $cartId]);
            
            $_SESSION['cart_message'] = __('cart_updated');
        } catch (PDOException $e) {
            // معالجة الخطأ
        }
        
        redirect('cart');
    }
    
    /**
     * حذف منتج من السلة
     */
    public function remove() {
        $cartId = (int)($_GET['id'] ?? 0);
        
        try {
            $stmt = $this->db->prepare("DELETE FROM cart WHERE id = ?");
            $stmt->execute([$cartId]);
            
            $_SESSION['cart_message'] = __('removed_from_cart');
        } catch (PDOException $e) {
            // معالجة الخطأ
        }
        
        redirect('cart');
    }
    
    /**
     * الحصول على منتجات السلة
     */
    private function getCartItems() {
        try {
            $userId = isLoggedIn() ? getUserId() : null;
            $sessionId = !$userId ? session_id() : null;
            
            $sql = "SELECT c.*, p.name_ar, p.name_en, p.base_price, p.discount_price, p.main_image,
                    pv.size, pv.color_name_ar, pv.color_name_en, pv.additional_price
                    FROM cart c
                    INNER JOIN products p ON c.product_id = p.id
                    LEFT JOIN product_variants pv ON c.variant_id = pv.id
                    WHERE " . ($userId ? "c.user_id = ?" : "c.session_id = ?");
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId ?? $sessionId]);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * الحصول على منتج من السلة
     */
    private function getCartItem($productId, $variantId) {
        try {
            $userId = isLoggedIn() ? getUserId() : null;
            $sessionId = !$userId ? session_id() : null;
            
            $sql = "SELECT * FROM cart WHERE product_id = ? AND " . 
                   ($variantId ? "variant_id = ?" : "variant_id IS NULL") . " AND " .
                   ($userId ? "user_id = ?" : "session_id = ?");
            
            $params = [$productId];
            if ($variantId) $params[] = $variantId;
            $params[] = $userId ?? $sessionId;
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
    
    /**
     * حساب الإجمالي
     */
    private function calculateTotal($cartItems) {
        $total = 0;
        
        foreach ($cartItems as $item) {
            $price = $item['discount_price'] ?? $item['base_price'];
            if ($item['additional_price']) {
                $price += $item['additional_price'];
            }
            $total += $price * $item['quantity'];
        }
        
        return $total;
    }
    
    /**
     * عدد العناصر في السلة
     */
    public function count() {
        try {
            $userId = isLoggedIn() ? getUserId() : null;
            $sessionId = !$userId ? session_id() : null;
            
            $sql = "SELECT SUM(quantity) FROM cart WHERE " . ($userId ? "user_id = ?" : "session_id = ?");
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId ?? $sessionId]);
            
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }
}
