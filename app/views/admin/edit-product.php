<?php
/**
 * صفحة تعديل المنتج
 * Edit Product Page
 */

$pageTitle = isArabic() ? 'تعديل المنتج' : 'Edit Product';
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; color: var(--primary-color);">
            ✏️ <?php echo isArabic() ? 'تعديل المنتج' : 'Edit Product'; ?>
        </h1>
        <a href="<?php echo url('admin/products'); ?>" class="btn btn-outline">
            ← <?php echo isArabic() ? 'العودة للمنتجات' : 'Back to Products'; ?>
        </a>
    </div>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div style="background-color: var(--danger-color); color: white; padding: calc(var(--spacing-unit) * 2); border-radius: 8px; margin-bottom: calc(var(--spacing-unit) * 3);">
            ❌ <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <div style="background-color: var(--bg-secondary); border-radius: 16px; padding: calc(var(--spacing-unit) * 4); box-shadow: 0 4px 20px rgba(0,0,0,0.1);">
        <form method="POST" action="<?php echo url('admin/update-product/' . $product['id']); ?>" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: calc(var(--spacing-unit) * 3);">
                <!-- الاسم بالعربي -->
                <div>
                    <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                        <?php echo isArabic() ? 'الاسم بالعربي' : 'Arabic Name'; ?> <span style="color: var(--danger-color);">*</span>
                    </label>
                    <input type="text" 
                           name="name_ar" 
                           value="<?php echo htmlspecialchars($product['name_ar']); ?>"
                           required
                           style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px solid var(--border-color); border-radius: 8px; font-size: 1rem; transition: border-color 0.3s;">
                </div>
                
                <!-- الاسم بالإنجليزي -->
                <div>
                    <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                        <?php echo isArabic() ? 'الاسم بالإنجليزي' : 'English Name'; ?> <span style="color: var(--danger-color);">*</span>
                    </label>
                    <input type="text" 
                           name="name_en" 
                           value="<?php echo htmlspecialchars($product['name_en']); ?>"
                           required
                           style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px solid var(--border-color); border-radius: 8px; font-size: 1rem;">
                </div>
            </div>
            
            <div style="margin-top: calc(var(--spacing-unit) * 3); display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: calc(var(--spacing-unit) * 3);">
                <!-- القسم -->
                <div>
                    <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                        <?php echo isArabic() ? 'القسم' : 'Category'; ?> <span style="color: var(--danger-color);">*</span>
                    </label>
                    <select name="category_id" 
                            required
                            style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px solid var(--border-color); border-radius: 8px; font-size: 1rem; background-color: var(--bg-primary);">
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $cat['id'] == $product['category_id'] ? 'selected' : ''; ?>>
                                <?php echo localizedName($cat['name_ar'], $cat['name_en']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- السعر الأساسي -->
                <div>
                    <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                        <?php echo isArabic() ? 'السعر الأساسي' : 'Base Price'; ?> (<?php _e('sar'); ?>) <span style="color: var(--danger-color);">*</span>
                    </label>
                    <input type="number" 
                           name="base_price" 
                           value="<?php echo $product['base_price']; ?>"
                           step="0.01" 
                           min="0" 
                           required
                           style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px solid var(--border-color); border-radius: 8px; font-size: 1rem;">
                </div>
                
                <!-- سعر الخصم -->
                <div>
                    <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                        <?php echo isArabic() ? 'سعر الخصم' : 'Discount Price'; ?> (<?php _e('sar'); ?>)
                    </label>
                    <input type="number" 
                           name="discount_price" 
                           value="<?php echo $product['discount_price'] ?? ''; ?>"
                           step="0.01" 
                           min="0"
                           style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px solid var(--border-color); border-radius: 8px; font-size: 1rem;">
                </div>
                
                <!-- الكمية -->
                <div>
                    <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                        <?php echo isArabic() ? 'الكمية المتاحة' : 'Stock Quantity'; ?> <span style="color: var(--danger-color);">*</span>
                    </label>
                    <input type="number" 
                           name="stock_quantity" 
                           value="<?php echo $product['stock_quantity']; ?>"
                           min="0" 
                           required
                           style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px solid var(--border-color); border-radius: 8px; font-size: 1rem;">
                </div>
            </div>
            
            <!-- الوصف بالعربي -->
            <div style="margin-top: calc(var(--spacing-unit) * 3);">
                <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                    <?php echo isArabic() ? 'الوصف بالعربي' : 'Arabic Description'; ?>
                </label>
                <textarea name="description_ar" 
                          rows="4"
                          style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px solid var(--border-color); border-radius: 8px; font-size: 1rem; resize: vertical;"><?php echo htmlspecialchars($product['description_ar']); ?></textarea>
            </div>
            
            <!-- الوصف بالإنجليزي -->
            <div style="margin-top: calc(var(--spacing-unit) * 3);">
                <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                    <?php echo isArabic() ? 'الوصف بالإنجليزي' : 'English Description'; ?>
                </label>
                <textarea name="description_en" 
                          rows="4"
                          style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px solid var(--border-color); border-radius: 8px; font-size: 1rem; resize: vertical;"><?php echo htmlspecialchars($product['description_en']); ?></textarea>
            </div>
            
            <!-- الصورة الحالية و رفع صورة جديدة -->
            <div style="margin-top: calc(var(--spacing-unit) * 3);">
                <label style="display: block; margin-bottom: calc(var(--spacing-unit) * 1); font-weight: 600; color: var(--text-primary);">
                    <?php echo isArabic() ? 'الصورة الرئيسية' : 'Main Image'; ?>
                </label>
                
                <div style="margin-bottom: calc(var(--spacing-unit) * 2);">
                    <img src="<?php echo getImageUrl($product['main_image']); ?>" 
                         alt="<?php echo htmlspecialchars(localizedName($product['name_ar'], $product['name_en'])); ?>"
                         style="width: 200px; height: 200px; object-fit: cover; border-radius: 12px; border: 3px solid var(--border-color);">
                </div>
                
                <input type="file" 
                       name="main_image" 
                       accept="image/*"
                       style="width: 100%; padding: calc(var(--spacing-unit) * 1.5); border: 2px dashed var(--border-color); border-radius: 8px; font-size: 1rem;">
                <p style="margin-top: calc(var(--spacing-unit) * 1); color: var(--text-secondary); font-size: 0.875rem;">
                    <?php echo isArabic() ? 'اترك الحقل فارغاً للحفاظ على الصورة الحالية' : 'Leave empty to keep current image'; ?>
                </p>
            </div>
            
            <!-- الخيارات -->
            <div style="margin-top: calc(var(--spacing-unit) * 3); display: flex; gap: calc(var(--spacing-unit) * 3);">
                <label style="display: flex; align-items: center; gap: calc(var(--spacing-unit) * 1); cursor: pointer;">
                    <input type="checkbox" 
                           name="is_active" 
                           value="1"
                           <?php echo $product['is_active'] ? 'checked' : ''; ?>
                           style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="font-weight: 600;"><?php echo isArabic() ? 'منتج نشط' : 'Active Product'; ?></span>
                </label>
                
                <label style="display: flex; align-items: center; gap: calc(var(--spacing-unit) * 1); cursor: pointer;">
                    <input type="checkbox" 
                           name="is_featured" 
                           value="1"
                           <?php echo $product['is_featured'] ? 'checked' : ''; ?>
                           style="width: 18px; height: 18px; cursor: pointer;">
                    <span style="font-weight: 600;"><?php echo isArabic() ? 'منتج مميز' : 'Featured Product'; ?></span>
                </label>
            </div>
            
            <!-- أزرار الإجراءات -->
            <div style="margin-top: calc(var(--spacing-unit) * 4); display: flex; gap: calc(var(--spacing-unit) * 2); justify-content: flex-end;">
                <a href="<?php echo url('admin/products'); ?>" class="btn btn-outline">
                    <?php echo isArabic() ? 'إلغاء' : 'Cancel'; ?>
                </a>
                <button type="submit" class="btn btn-primary">
                    💾 <?php echo isArabic() ? 'حفظ التغييرات' : 'Save Changes'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
