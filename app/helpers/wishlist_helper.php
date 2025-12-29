<?php
/**
 * Wishlist Helper - مساعد المفضلة
 */

require_once APP_PATH . '/models/Wishlist.php';

/**
 * الحصول على معرفات منتجات المفضلة للمستخدم الحالي
 * 
 * @return array
 */
function getWishlistIds() {
    static $wishlistIds = null;
    
    // إذا تم التحميل مسبقاً في هذا الطلب
    if ($wishlistIds !== null) {
        return $wishlistIds;
    }
    
    if (!isLoggedIn()) {
        $wishlistIds = [];
        return [];
    }
    
    // محاولة الحصول عليها من الجلسة (لتقليل استعلامات قاعدة البيانات)
    // لكن نحتاج تحديثها عند الإضافة/الحذف، لذا الأفضل طلبها من قاعدة البيانات مباشرة أو تحديث الجلسة بعناية
    // هنا سنطلبها من قاعدة البيانات لضمان الدقة
    
    $wishlistModel = new Wishlist();
    $wishlistIds = $wishlistModel->getUserWishlistIds(getUserId());
    
    return $wishlistIds;
}

/**
 * التحقق مما إذا كان المنتج في المفضلة
 * 
 * @param int $productId
 * @return bool
 */
function inWishlist($productId) {
    if (!isLoggedIn()) {
        return false;
    }
    
    $ids = getWishlistIds();
    return in_array($productId, $ids);
}
