<?php
/**
 * متحكم المنتجات
 * Product Controller
 */

require_once APP_PATH . '/models/Product.php';

class ProductController {
    private $productModel;
    
    public function __construct() {
        $this->productModel = new Product();
    }
    
    /**
     * صفحة قائمة المنتجات
     */
    public function index() {
        $filters = [];
        
        // البحث
        if (!empty($_GET['search'])) {
            $filters['search'] = cleanInput($_GET['search']);
        }
        
        // القسم
        if (!empty($_GET['category'])) {
            $filters['category_id'] = (int)$_GET['category'];
        }
        
        // السعر
        if (!empty($_GET['min_price'])) {
            $filters['min_price'] = (float)$_GET['min_price'];
        }
        
        if (!empty($_GET['max_price'])) {
            $filters['max_price'] = (float)$_GET['max_price'];
        }
        
        // الترتيب
        if (!empty($_GET['sort'])) {
            switch ($_GET['sort']) {
                case 'price_low':
                    $filters['order_by'] = 'base_price';
                    $filters['order_dir'] = 'ASC';
                    break;
                case 'price_high':
                    $filters['order_by'] = 'base_price';
                    $filters['order_dir'] = 'DESC';
                    break;
                case 'newest':
                    $filters['order_by'] = 'created_at';
                    $filters['order_dir'] = 'DESC';
                    break;
                case 'popular':
                    $filters['order_by'] = 'views_count';
                    $filters['order_dir'] = 'DESC';
                    break;
            }
        }
        
        // الصفحة
        $filters['page'] = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        
        $products = $this->productModel->getAll($filters);
        $totalProducts = $this->productModel->count($filters);
        $totalPages = ceil($totalProducts / ITEMS_PER_PAGE);
        
        require_once APP_PATH . '/views/product/list.php';
    }
    
    /**
     * صفحة تفاصيل المنتج
     */
    public function detail($slug) {
        $product = $this->productModel->findBySlug($slug);
        
        if (!$product) {
            http_response_code(404);
            echo "Product not found";
            return;
        }
        
        // الحصول على منتجات مشابهة
        $relatedProducts = $this->productModel->getRelated($product['id'], $product['category_id']);
        
        require_once APP_PATH . '/views/product/detail.php';
    }
}
