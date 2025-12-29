<?php
/**
 * لوحة تحكم المنتجات
 * Admin Products Management
 */

$pageTitle = isArabic() ? 'إدارة المنتجات' : 'Manage Products';
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; color: var(--primary-color);">
            📦 <?php echo isArabic() ? 'إدارة المنتجات' : 'Manage Products'; ?>
        </h1>
        <a href="<?php echo url('admin'); ?>" class="btn btn-outline">
            ← <?php echo isArabic() ? 'العودة للوحة التحكم' : 'Back to Dashboard'; ?>
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div style="background-color: var(--success-color); color: white; padding: calc(var(--spacing-unit) * 2); border-radius: 8px; margin-bottom: calc(var(--spacing-unit) * 3);">
            ✅ <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div style="background-color: var(--danger-color); color: white; padding: calc(var(--spacing-unit) * 2); border-radius: 8px; margin-bottom: calc(var(--spacing-unit) * 3);">
            ❌ <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($products)): ?>
        <div style="background-color: var(--bg-secondary); border-radius: 12px; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background-color: var(--primary-color); color: white;">
                    <tr>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'الصورة' : 'Image'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'اسم المنتج' : 'Product Name'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php _e('category'); ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php _e('price'); ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'المخزون' : 'Stock'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'الحالة' : 'Status'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: center;">
                            <?php echo isArabic() ? 'الإجراءات' : 'Actions'; ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): 
                        $productName = localizedName($product['name_ar'], $product['name_en']);
                        $categoryName = localizedName($product['category_name_ar'], $product['category_name_en']);
                    ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: calc(var(--spacing-unit) * 2);">
                                <img src="<?php echo getImageUrl($product['main_image']); ?>" 
                                     alt="<?php echo htmlspecialchars($productName); ?>"
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); font-weight: 600;">
                                <?php echo htmlspecialchars($productName); ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); color: var(--text-secondary);">
                                <?php echo htmlspecialchars($categoryName); ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); font-weight: 600; color: var(--primary-color);">
                                <?php echo number_format($product['base_price'], 2); ?> <?php _e('sar'); ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2);">
                                <span style="
                                    display: inline-block;
                                    padding: calc(var(--spacing-unit) * 0.5) calc(var(--spacing-unit) * 1.5);
                                    border-radius: 20px;
                                    font-size: 0.875rem;
                                    font-weight: 600;
                                    background-color: <?php echo $product['stock_quantity'] > 10 ? 'var(--success-color)' : ($product['stock_quantity'] > 0 ? 'var(--warning-color)' : 'var(--danger-color)'); ?>;
                                    color: white;
                                ">
                                    <?php echo $product['stock_quantity']; ?>
                                </span>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2);">
                                <span style="
                                    display: inline-block;
                                    padding: calc(var(--spacing-unit) * 0.5) calc(var(--spacing-unit) * 1.5);
                                    border-radius: 20px;
                                    font-size: 0.875rem;
                                    font-weight: 600;
                                    background-color: <?php echo $product['is_active'] ? 'var(--success-color)' : 'var(--danger-color)'; ?>;
                                    color: white;
                                ">
                                    <?php echo $product['is_active'] ? (isArabic() ? 'نشط' : 'Active') : (isArabic() ? 'معطل' : 'Inactive'); ?>
                                </span>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); text-align: center;">
                                <div style="display: inline-flex; gap: calc(var(--spacing-unit) * 1);">
                                    <!-- زر التعديل -->
                                    <a href="<?php echo url('admin/edit-product/' . $product['id']); ?>" 
                                       class="btn btn-primary"
                                       style="padding: calc(var(--spacing-unit) * 1) calc(var(--spacing-unit) * 2); font-size: 0.875rem;">
                                        ✏️ <?php echo isArabic() ? 'تعديل' : 'Edit'; ?>
                                    </a>
                                    
                                    <!-- زر الحذف -->
                                    <button type="button" 
                                            class="btn btn-danger delete-btn"
                                            data-product-id="<?php echo $product['id']; ?>"
                                            data-product-name="<?php echo htmlspecialchars($productName); ?>"
                                            style="padding: calc(var(--spacing-unit) * 1) calc(var(--spacing-unit) * 2); font-size: 0.875rem;">
                                        🗑️ <?php echo isArabic() ? 'حذف' : 'Delete'; ?>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: calc(var(--spacing-unit) * 8); background-color: var(--bg-secondary); border-radius: 16px;">
            <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">📦</div>
            <h3 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                <?php echo isArabic() ? 'لا توجد منتجات' : 'No Products'; ?>
            </h3>
        </div>
    <?php endif; ?>
</div>

<!-- نموذج الحذف المخفي -->
<div id="deleteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 9999; align-items: center; justify-content: center;">
    <div style="background: var(--bg-primary); border-radius: 16px; padding: calc(var(--spacing-unit) * 4); max-width: 500px; width: 90%; box-shadow: 0 10px 40px rgba(0,0,0,0.3);">
        <h3 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 2); color: var(--danger-color);">
            ⚠️ <?php echo isArabic() ? 'تأكيد الحذف' : 'Confirm Delete'; ?>
        </h3>
        <p style="margin-bottom: calc(var(--spacing-unit) * 3); color: var(--text-secondary);">
            <?php echo isArabic() ? 'هل أنت متأكد من حذف المنتج:' : 'Are you sure you want to delete:'; ?>
            <strong id="productNameDisplay" style="color: var(--text-primary);"></strong>?
        </p>
        <form id="deleteForm" method="POST" action="">
            <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
            <div style="display: flex; gap: calc(var(--spacing-unit) * 2); justify-content: flex-end;">
                <button type="button" id="cancelDelete" class="btn btn-outline">
                    <?php echo isArabic() ? 'إلغاء' : 'Cancel'; ?>
                </button>
                <button type="submit" class="btn btn-danger">
                    🗑️ <?php echo isArabic() ? 'حذف' : 'Delete'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteModal');
    const deleteForm = document.getElementById('deleteForm');
    const productNameDisplay = document.getElementById('productNameDisplay');
    const cancelBtn = document.getElementById('cancelDelete');
    const deleteBtns = document.querySelectorAll('.delete-btn');
    
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            const productName = this.dataset.productName;
            
            productNameDisplay.textContent = productName;
            deleteForm.action = '<?php echo url('admin/delete-product/'); ?>' + productId;
            deleteModal.style.display = 'flex';
        });
    });
    
    cancelBtn.addEventListener('click', function() {
        deleteModal.style.display = 'none';
    });
    
    deleteModal.addEventListener('click', function(e) {
        if (e.target === deleteModal) {
            deleteModal.style.display = 'none';
        }
    });
});
</script>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
