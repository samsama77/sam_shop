<?php
/**
 * متحكم الطلبات
 * Order Controller
 */

require_once APP_PATH . '/models/Order.php';
require_once APP_PATH . '/controllers/CartController.php';

class OrderController {
    private $orderModel;
    private $cartController;
    
    public function __construct() {
        $this->orderModel = new Order();
        $this->cartController = new CartController();
    }
    
    /**
     * صفحة الدفع
     */
    public function checkout() {
        requireAuth();
        
        // الحصول على منتجات السلة
        $cartItems = $this->getCartItemsForOrder();
        
        if (empty($cartItems)) {
            redirect('cart');
        }
        
        $cartTotal = $this->calculateTotal($cartItems);
        $user = getCurrentUser();
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // التحقق من CSRF
            if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
                $error = 'Invalid request';
            } else {
                $shippingData = [
                    'name' => cleanInput($_POST['name'] ?? ''),
                    'email' => cleanInput($_POST['email'] ?? ''),
                    'phone' => cleanInput($_POST['phone'] ?? ''),
                    'address' => cleanInput($_POST['address'] ?? ''),
                    'city' => cleanInput($_POST['city'] ?? ''),
                    'country' => cleanInput($_POST['country'] ?? ''),
                    'notes' => cleanInput($_POST['notes'] ?? '')
                ];
                
                $paymentMethod = cleanInput($_POST['payment_method'] ?? 'cod');
                
                // التحقق من البيانات
                if (empty($shippingData['name']) || empty($shippingData['email']) || 
                    empty($shippingData['phone']) || empty($shippingData['address']) || 
                    empty($shippingData['city']) || empty($shippingData['country'])) {
                    $error = __('required_field');
                } else {
                    $result = $this->orderModel->create(getUserId(), $cartItems, $shippingData, $paymentMethod);
                    
                    if ($result['success']) {
                        redirect('order/success/' . $result['order_number']);
                    } else {
                        $error = $result['message'];
                    }
                }
            }
        }
        
        require_once APP_PATH . '/views/cart/checkout.php';
    }
    
    /**
     * صفحة نجاح الطلب
     */
    public function success($orderNumber = null) {
        requireAuth();
        
        if (!$orderNumber) {
            redirect('');
        }
        
        try {
            $db = getDB();
            $stmt = $db->prepare("SELECT * FROM orders WHERE order_number = ? AND user_id = ?");
            $stmt->execute([$orderNumber, getUserId()]);
            $order = $stmt->fetch();
            
            if (!$order) {
                redirect('');
            }
            
        } catch (PDOException $e) {
            redirect('');
        }
        
        require_once APP_PATH . '/views/cart/success.php';
    }
    
    /**
     * الحصول على منتجات السلة للطلب
     */
    private function getCartItemsForOrder() {
        try {
            $db = getDB();
            $userId = getUserId();
            
            $sql = "SELECT c.*, p.id as product_id, p.name_ar, p.name_en, p.base_price, p.discount_price,
                    pv.id as variant_id, pv.size, pv.color_name_ar, pv.color_name_en, pv.additional_price
                    FROM cart c
                    INNER JOIN products p ON c.product_id = p.id
                    LEFT JOIN product_variants pv ON c.variant_id = pv.id
                    WHERE c.user_id = ?";
            
            $stmt = $db->prepare($sql);
            $stmt->execute([$userId]);
            
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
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
}
