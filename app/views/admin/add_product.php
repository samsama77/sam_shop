<?php
/**
 * صفحة إضافة/تعديل منتج
 * Add/Edit Product Page
 */

if (!isAdmin()) {
    redirect('');
    exit;
}

$pageTitle = isArabic() ? 'إضافة منتج جديد' : 'Add New Product';
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; color: var(--primary-color);">
            ➕ <?php echo isArabic() ? 'إضافة منتج جديد' : 'Add New Product'; ?>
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
    
    <form method="POST" action="<?php echo url('admin/save-product'); ?>" enctype="multipart/form-data" style="
        background-color: var(--bg-secondary);
        padding: calc(var(--spacing-unit) * 4);
        border-radius: 16px;
        max-width: 800px;
    ">
        <?php echo csrfField(); ?>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: calc(var(--spacing-unit) * 3);">
            <!-- Arabic Name -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'اسم المنتج بالعربية' : 'Product Name (Arabic)'; ?> *</label>
                <input type="text" name="name_ar" class="form-input" required>
            </div>
            
            <!-- English Name -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'اسم المنتج بالإنجليزية' : 'Product Name (English)'; ?> *</label>
                <input type="text" name="name_en" class="form-input" required>
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr; gap: calc(var(--spacing-unit) * 3);">
            <!-- Category -->
            <div class="form-group">
                <label class="form-label"><?php _e('category'); ?> *</label>
                <select name="category_id" class="form-select" required>
                    <option value="">-- <?php echo isArabic() ? 'اختر التصنيف' : 'Select Category'; ?> --</option>
                    <option value="1"><?php echo isArabic() ? 'رجالي' : 'Men'; ?></option>
                    <option value="2"><?php echo isArabic() ? 'نسائي' : 'Women'; ?></option>
                    <option value="3"><?php echo isArabic() ? 'أطفال' : 'Kids'; ?></option>
                    <option value="4"><?php echo isArabic() ? 'إكسسوارات' : 'Accessories'; ?></option>
                </select>
            </div>
        </div>
        
        <!-- Description Arabic -->
        <div class="form-group">
            <label class="form-label"><?php echo isArabic() ? 'الوصف بالعربية' : 'Description (Arabic)'; ?></label>
            <textarea name="description_ar" class="form-textarea" rows="3"></textarea>
        </div>
        
        <!-- Description English -->
        <div class="form-group">
            <label class="form-label"><?php echo isArabic() ? 'الوصف بالإنجليزية' : 'Description (English)'; ?></label>
            <textarea name="description_en" class="form-textarea" rows="3"></textarea>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: calc(var(--spacing-unit) * 3);">
            <!-- Price -->
            <div class="form-group">
                <label class="form-label"><?php _e('price'); ?> (SAR) *</label>
                <input type="number" step="0.01" name="base_price" class="form-input" required>
            </div>
            
            <!-- Discount Price -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'سعر الخصم' : 'Discount Price'; ?> (SAR)</label>
                <input type="number" step="0.01" name="discount_price" class="form-input">
            </div>
            
            <!-- Stock -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'الكمية' : 'Stock Quantity'; ?> *</label>
                <input type="number" name="stock_quantity" class="form-input" required value="0">
            </div>
        </div>
        
        <!-- Main Image -->
        <div class="form-group">
            <label class="form-label"><?php echo isArabic() ? 'الصورة الرئيسية' : 'Main Image'; ?> *</label>
            <input type="file" name="main_image" class="form-input" accept="image/*" required>
            <small style="color: var(--text-secondary); display: block; margin-top: calc(var(--spacing-unit) * 1);">
                <?php echo isArabic() ? 'صيغ مدعومة: JPG, PNG, WEBP - الحد الأقصى: 5MB' : 'Supported: JPG, PNG, WEBP - Max: 5MB'; ?>
            </small>
        </div>
        
        <!-- Active Status -->
        <div class="form-group" style="display: flex; align-items: center; gap: calc(var(--spacing-unit) * 2);">
            <input type="checkbox" name="is_active" value="1" checked id="is_active" style="width: 20px; height: 20px;">
            <label for="is_active" style="margin: 0; cursor: pointer;">
                <?php echo isArabic() ? 'تفعيل المنتج فوراً' : 'Activate Product Immediately'; ?>
            </label>
        </div>
        
        <div style="display: flex; gap: calc(var(--spacing-unit) * 2); margin-top: calc(var(--spacing-unit) * 4);">
            <button type="submit" class="btn btn-primary">
                ✓ <?php echo isArabic() ? 'حفظ المنتج' : 'Save Product'; ?>
            </button>
            <a href="<?php echo url('admin/products'); ?>" class="btn btn-outline">
                <?php echo isArabic() ? 'إلغاء' : 'Cancel'; ?>
            </a>
        </div>
    </form>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
