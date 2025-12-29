<?php
/**
 * نموذج المنتج
 * Product Model
 */

class Product {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * الحصول على جميع المنتجات
     */
    public function getAll($filters = []) {
        try {
            $nameCol = getNameColumn();
            $descCol = getDescColumn();
            
            $sql = "SELECT p.*, c.name_ar as category_name_ar, c.name_en as category_name_en 
                    FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    WHERE p.is_active = 1";
            
            $params = [];
            
            // فلترة حسب القسم
            if (!empty($filters['category_id'])) {
                $sql .= " AND p.category_id = ?";
                $params[] = $filters['category_id'];
            }
            
            // فلترة حسب البحث
            if (!empty($filters['search'])) {
                $sql .= " AND (p.name_ar LIKE ? OR p.name_en LIKE ? OR p.description_ar LIKE ? OR p.description_en LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            // فلترة حسب السعر
            if (!empty($filters['min_price'])) {
                $sql .= " AND p.base_price >= ?";
                $params[] = $filters['min_price'];
            }
            
            if (!empty($filters['max_price'])) {
                $sql .= " AND p.base_price <= ?";
                $params[] = $filters['max_price'];
            }
            
            // الترتيب
            $orderBy = $filters['order_by'] ?? 'created_at';
            $orderDir = $filters['order_dir'] ?? 'DESC';
            $sql .= " ORDER BY p.{$orderBy} {$orderDir}";
            
            // الصفحات
            $page = $filters['page'] ?? 1;
            $limit = $filters['limit'] ?? ITEMS_PER_PAGE;
            $offset = ($page - 1) * $limit;
            $sql .= " LIMIT ? OFFSET ?";
            $params[] = (int)$limit;
            $params[] = (int)$offset;
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * الحصول على منتج بواسطة المعرف
     */
    public function findById($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT p.*, c.name_ar as category_name_ar, c.name_en as category_name_en 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ? AND p.is_active = 1
            ");
            $stmt->execute([$id]);
            
            $product = $stmt->fetch();
            
            if ($product) {
                // زيادة عدد المشاهدات
                $this->incrementViews($id);
                
                // الحصول على الأشكال
                $product['variants'] = $this->getVariants($id);
                
                // الحصول على الصور الإضافية
                $product['images'] = $this->getImages($id);
            }
            
            return $product;
            
        } catch (PDOException $e) {
            return null;
        }
    }
    
    /**
     * الحصول على منتج بواسطة Slug
     */
    public function findBySlug($slug) {
        try {
            $stmt = $this->db->prepare("
                SELECT p.*, c.name_ar as category_name_ar, c.name_en as category_name_en 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.slug = ? AND p.is_active = 1
            ");
            $stmt->execute([$slug]);
            
            $product = $stmt->fetch();
            
            if ($product) {
                $this->incrementViews($product['id']);
                $product['variants'] = $this->getVariants($product['id']);
                $product['images'] = $this->getImages($product['id']);
            }
            
            return $product;
            
        } catch (PDOException $e) {
            return null;
        }
    }
    
    /**
     * الحصول على المنتجات المميزة
     */
    public function getFeatured($limit = 8) {
        try {
            $stmt = $this->db->prepare("
                SELECT p.*, c.name_ar as category_name_ar, c.name_en as category_name_en 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.is_featured = 1 AND p.is_active = 1 
                ORDER BY p.created_at DESC 
                LIMIT ?
            ");
            $stmt->execute([$limit]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * الحصول على أشكال المنتج
     */
    public function getVariants($productId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM product_variants WHERE product_id = ? AND is_active = 1 ORDER BY size");
            $stmt->execute([$productId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * الحصول على صور المنتج
     */
    public function getImages($productId) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM product_images WHERE product_id = ? ORDER BY sort_order");
            $stmt->execute([$productId]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * زيادة عدد المشاهدات
     */
    private function incrementViews($id) {
        try {
            $stmt = $this->db->prepare("UPDATE products SET views_count = views_count + 1 WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            // تجاهل الأخطاء
        }
    }
    
    /**
     * الحصول على منتجات مشابهة
     */
    public function getRelated($productId, $categoryId, $limit = 4) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM products 
                WHERE category_id = ? AND id != ? AND is_active = 1 
                ORDER BY RAND() 
                LIMIT ?
            ");
            $stmt->execute([$categoryId, $productId, $limit]);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * عد إجمالي المنتجات
     */
    public function count($filters = []) {
        try {
            $sql = "SELECT COUNT(*) FROM products WHERE is_active = 1";
            $params = [];
            
            if (!empty($filters['category_id'])) {
                $sql .= " AND category_id = ?";
                $params[] = $filters['category_id'];
            }
            
            if (!empty($filters['search'])) {
                $sql .= " AND (name_ar LIKE ? OR name_en LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchColumn();
        } catch (PDOException $e) {
            return 0;
        }
    }
    
    /**
     * الحصول على جميع المنتجات للإدارة (بدون فلترة النشطة)
     */
    public function getAllAdmin($filters = []) {
        try {
            $sql = "SELECT p.*, c.name_ar as category_name_ar, c.name_en as category_name_en 
                    FROM products p 
                    LEFT JOIN categories c ON p.category_id = c.id 
                    WHERE 1=1";
            
            $params = [];
            
            if (!empty($filters['search'])) {
                $sql .= " AND (p.name_ar LIKE ? OR p.name_en LIKE ?)";
                $searchTerm = '%' . $filters['search'] . '%';
                $params[] = $searchTerm;
                $params[] = $searchTerm;
            }
            
            $sql .= " ORDER BY p.created_at DESC";
            
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            
            return $stmt->fetchAll();
            
        } catch (PDOException $e) {
            return [];
        }
    }
    
    /**
     * تحديث المنتج
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE products SET 
                    category_id = ?,
                    name_ar = ?,
                    name_en = ?,
                    description_ar = ?,
                    description_en = ?,
                    base_price = ?,
                    discount_price = ?,
                    stock_quantity = ?,
                    is_active = ?,
                    is_featured = ?";
            
            $params = [
                $data['category_id'],
                $data['name_ar'],
                $data['name_en'],
                $data['description_ar'] ?? '',
                $data['description_en'] ?? '',
                $data['base_price'],
                $data['discount_price'] ?? null,
                $data['stock_quantity'],
                $data['is_active'] ?? 0,
                $data['is_featured'] ?? 0
            ];
            
            // إضافة الصورة إذا تم تحديثها
            if (!empty($data['main_image'])) {
                $sql .= ", main_image = ?";
                $params[] = $data['main_image'];
            }
            
            $sql .= " WHERE id = ?";
            $params[] = $id;
            
            $stmt = $this->db->prepare($sql);
            return $stmt->execute($params);
            
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * حذف المنتج
     */
    public function delete($id) {
        try {
            // الحصول على بيانات المنتج أولاً
            $product = $this->findById($id);
            if (!$product) {
                return false;
            }
            
            // حذف الصور المرتبطة
            $stmt = $this->db->prepare("DELETE FROM product_images WHERE product_id = ?");
            $stmt->execute([$id]);
            
            // حذف الأشكال المرتبطة
            $stmt = $this->db->prepare("DELETE FROM product_variants WHERE product_id = ?");
            $stmt->execute([$id]);
            
            // حذف المنتج
            $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
            $result = $stmt->execute([$id]);
            
            // حذف الصورة الرئيسية من الملفات
            if ($result && !empty($product['main_image'])) {
                $imagePath = UPLOAD_PATH . '/' . $product['main_image'];
                if (file_exists($imagePath)) {
                    @unlink($imagePath);
                }
            }
            
            return $result;
            
        } catch (PDOException $e) {
            return false;
        }
    }
    
    /**
     * الحصول على منتج بدون شرط النشاط (للإدارة)
     */
    public function findByIdAdmin($id) {
        try {
            $stmt = $this->db->prepare("
                SELECT p.*, c.name_ar as category_name_ar, c.name_en as category_name_en 
                FROM products p 
                LEFT JOIN categories c ON p.category_id = c.id 
                WHERE p.id = ?
            ");
            $stmt->execute([$id]);
            
            return $stmt->fetch();
            
        } catch (PDOException $e) {
            return null;
        }
    }
}
