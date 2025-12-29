<?php
/**
 * نموذج الطلب
 * Order Model
 */

class Order {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * إنشاء طلب جديد
     */
    public function create($userId, $cartItems, $shippingData, $paymentMethod) {
        try {
            $this->db->beginTransaction();
            
            // حساب الإجمالي
            $total = 0;
            foreach ($cartItems as $item) {
                $price = $item['discount_price'] ?? $item['base_price'];
                if ($item['additional_price']) {
                    $price += $item['additional_price'];
                }
                $total += $price * $item['quantity'];
            }
            
            // إنشاء رقم الطلب
            $orderNumber = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
            
            // إدخال الطلب
            $sql = "INSERT INTO orders (user_id, order_number, total_amount, payment_method, shipping_name, shipping_email, shipping_phone, shipping_address, shipping_city, shipping_country, notes) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([
                $userId,
                $orderNumber,
                $total,
                $paymentMethod,
                $shippingData['name'],
                $shippingData['email'],
                $shippingData['phone'],
                $shippingData['address'],
                $shippingData['city'],
                $shippingData['country'],
                $shippingData['notes'] ?? null
            ]);
            
            $orderId = $this->db->lastInsertId();
            
            // إدخال تفاصيل الطلب
            $sql = "INSERT INTO order_items (order_id, product_id, variant_id, product_name, variant_details, price, quantity, subtotal) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            
            foreach ($cartItems as $item) {
                $price = $item['discount_price'] ?? $item['base_price'];
                if ($item['additional_price']) {
                    $price += $item['additional_price'];
                }
                
                $productName = localizedName($item['name_ar'], $item['name_en']);
                $variantDetails = '';
                
                if ($item['variant_id']) {
                    $size = $item['size'] ?? '';
                    $color = localizedName($item['color_name_ar'] ?? '', $item['color_name_en'] ?? '');
                    $variantDetails = trim("$color $size");
                }
                
                $subtotal = $price * $item['quantity'];
                
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['variant_id'],
                    $productName,
                    $variantDetails,
                    $price,
                    $item['quantity'],
                    $subtotal
                ]);
                
                // تقليل الكمية المتوفرة
                if ($item['variant_id']) {
                    $updateStmt = $this->db->prepare("UPDATE product_variants SET stock_quantity = stock_quantity - ? WHERE id = ?");
                    $updateStmt->execute([$item['quantity'], $item['variant_id']]);
                } else {
                    $updateStmt = $this->db->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                    $updateStmt->execute([$item['quantity'], $item['product_id']]);
                }
            }
            
            // مسح السلة
            $this->clearCart($userId);
            
            $this->db->commit();
            
            return [
                'success' => true,
                'order_id' => $orderId,
                'order_number' => $orderNumber
            ];
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * الحصول على طلبات المستخدم
     */
    public function getUserOrders($userId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * الحصول على طلب بواسطة المعرف
     */
    public function findById($id) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM orders WHERE id = ?");
            $stmt->execute([$id]);
            $order = $stmt->fetch();
            
            if ($order) {
                $order['items'] = $this->getOrderItems($id);
            }
            
            return $order;
        } catch (PDOException $e) {
            return null;
        }
    }
    
    /**
     * الحصول على تفاصيل الطلب
     */
    public function getOrderItems($orderId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM order_items WHERE order_id = ?");
            $stmt->execute([$orderId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * مسح السلة
     */
    private function clearCart($userId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM cart WHERE user_id = ?");
            $stmt->execute([$userId]);
        } catch (PDOException $e) {
            // تجاهل الأخطاء
        }
    }
    
    /**
     * تحديث حالة الطلب
     */
    public function updateStatus($id, $status) {
        try {
            $stmt = $this->db->prepare("UPDATE orders SET status = ? WHERE id = ?");
            return $stmt->execute([$status, $id]);
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * قائمة حالات الطلب المتاحة
     */
    public static function getStatuses() {
        return [
            'pending' => isArabic() ? 'قيد الانتظار' : 'Pending',
            'processing' => isArabic() ? 'قيد التجهيز' : 'Processing',
            'pending_delivery' => isArabic() ? 'قيد التسليم' : 'Out for Delivery',
            'completed' => isArabic() ? 'تم التسليم' : 'Delivered',
            'cancelled' => isArabic() ? 'تم إلغاء العملية' : 'Cancelled',
            'postponed' => isArabic() ? 'تم التأجيل' : 'Postponed',
            'returned' => isArabic() ? 'مسترجع' : 'Returned'
        ];
    }
}
