<?php
/**
 * صفحة المفضلة
 * Wishlist Page
 */

$pageTitle = __('wishlist');
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <h1 style="font-size: 2.5rem; margin-bottom: calc(var(--spacing-unit) * 4); color: var(--primary-color);">
        ❤️ <?php _e('wishlist'); ?>
    </h1>

    <?php if (empty($products)): ?>
        <div style="text-align: center; padding: calc(var(--spacing-unit) * 8); background-color: var(--bg-secondary); border-radius: 16px;">
            <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">💔</div>
            <h2 style="margin-bottom: calc(var(--spacing-unit) * 2);"><?php echo isArabic() ? 'قائمة المفضلة فارغة' : 'Your wishlist is empty'; ?></h2>
            <p style="color: var(--text-secondary); margin-bottom: calc(var(--spacing-unit) * 4);">
                <?php echo isArabic() ? 'تصفح المنتجات وأضف ما يعجبك إلى هنا!' : 'Browse products and add your favorites here!'; ?>
            </p>
            <a href="<?php echo url('products'); ?>" class="btn btn-primary">
                <?php _e('start_shopping'); ?>
            </a>
        </div>
    <?php else: ?>
        <div class="products-grid">
            <?php foreach ($products as $product): 
                $productName = localizedName($product['name_ar'], $product['name_en']);
                $productPrice = $product['discount_price'] ?? $product['base_price'];
                $hasDiscount = !empty($product['discount_price']);
                $discountPercent = $hasDiscount ? round((($product['base_price'] - $product['discount_price']) / $product['base_price']) * 100) : 0;
            ?>
                <div class="product-card fade-in" id="wishlist-item-<?php echo $product['id']; ?>">
                    <div class="product-image">
                        <img src="<?php echo getImageUrl($product['main_image']); ?>" alt="<?php echo htmlspecialchars($productName); ?>">
                        
                        <?php if ($hasDiscount): ?>
                            <div class="product-badge">
                                -<?php echo $discountPercent; ?>%
                            </div>
                        <?php endif; ?>
                        
                        <div class="product-actions" style="opacity: 1; transform: translateX(0);">
                            <button class="product-action-btn" onclick="addToCart(<?php echo $product['id']; ?>)" aria-label="<?php _e('add_to_cart'); ?>">
                                🛒
                            </button>
                            <button class="product-action-btn" onclick="toggleWishlist(<?php echo $product['id']; ?>)" aria-label="<?php _e('remove'); ?>" style="color: var(--danger-color); background-color: var(--bg-primary);">
                                🗑️
                            </button>
                        </div>
                    </div>
                    
                    <div class="product-info">
                        <div class="product-category">
                            <?php echo localizedName($product['category_name_ar'], $product['category_name_en']); ?>
                        </div>
                        <h3 class="product-title">
                            <a href="<?php echo url('product/' . $product['slug']); ?>">
                                <?php echo htmlspecialchars($productName); ?>
                            </a>
                        </h3>
                        <div class="product-price">
                            <span class="price-current"><?php echo number_format($productPrice, 2); ?> <?php _e('sar'); ?></span>
                            <?php if ($hasDiscount): ?>
                                <span class="price-original"><?php echo number_format($product['base_price'], 2); ?> <?php _e('sar'); ?></span>
                            <?php endif; ?>
                        </div>
                        <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary" style="width: 100%;">
                            <?php _e('add_to_cart'); ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
function toggleWishlist(productId) {
    fetch('<?php echo url('wishlist/toggle'); ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ product_id: productId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Since we are in wishlist page, toggle usually means remove
            // But checking is_added just in case
            if (!data.is_added) {
                const item = document.getElementById('wishlist-item-' + productId);
                if (item) {
                    item.style.opacity = '0';
                    setTimeout(() => item.remove(), 300);
                    
                    // Check if it was the last item
                    const grid = document.querySelector('.products-grid');
                    if (grid && grid.children.length <= 1) {
                         location.reload(); // Reload to show empty state
                    }
                }
            }
            showNotification(data.message, 'success');
        } else {
            if (data.redirect) {
                window.location.href = data.redirect;
            } else {
                showNotification(data.message, 'error');
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('<?php echo isArabic() ? 'حدث خطأ ما' : 'An error occurred'; ?>', 'error');
    });
}
</script>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
