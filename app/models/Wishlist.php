<?php
/**
 * نموذج المفضلة
 * Wishlist Model
 */

class Wishlist {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * إضافة منتج للمفضلة
     */
    public function add($userId, $productId) {
        try {
            $stmt = $this->db->prepare("INSERT IGNORE INTO wishlist (user_id, product_id) VALUES (?, ?)");
            return $stmt->execute([$userId, $productId]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * إزالة منتج من المفضلة
     */
    public function remove($userId, $productId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
            return $stmt->execute([$userId, $productId]);
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * التحقق مما إذا كان المنتج في المفضلة
     */
    public function check($userId, $productId) {
        try {
            $stmt = $this->db->prepare("SELECT id FROM wishlist WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
            return $stmt->fetch() !== false;
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * تبديل حالة المفضلة (إضافة/حذف)
     * يعود بـ true إذا تمت الإضافة، و false إذا تم الحذف
     */
    public function toggle($userId, $productId) {
        if ($this->check($userId, $productId)) {
            $this->remove($userId, $productId);
            return false; // Removed
        } else {
            $this->add($userId, $productId);
            return true; // Added
        }
    }
    
    /**
     * الحصول على قائمة مفضلة المستخدم
     */
    public function getUserWishlist($userId) {
        try {
            $nameCol = getNameColumn(); // helper function from lang.php
            
            $sql = "SELECT p.*, c.name_ar as category_name_ar, c.name_en as category_name_en, w.created_at as added_at 
                    FROM wishlist w 
                    JOIN products p ON w.product_id = p.id 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    WHERE w.user_id = ? AND p.is_active = 1 
                    ORDER BY w.created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute([$userId]);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * الحصول على معرفات المنتجات في المفضلة
     */
    public function getUserWishlistIds($userId) {
        try {
            $stmt = $this->db->prepare("SELECT product_id FROM wishlist WHERE user_id = ?");
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * عد العناصر في المفضلة
     */
    public function count($userId) {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM wishlist WHERE user_id = ?");
            $stmt->execute([$userId]);
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }
}
