<?php
/**
 * صفحة قائمة المنتجات
 * Products List Page
 */

$pageTitle = __('products');
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <!-- Page Header -->
    <div style="margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; margin-bottom: calc(var(--spacing-unit) * 2);">
            <?php _e('products'); ?>
        </h1>
        
        <!-- Filters & Sort -->
        <div style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: calc(var(--spacing-unit) * 2);
            flex-wrap: wrap;
            background-color: var(--bg-secondary);
            padding: calc(var(--spacing-unit) * 2);
            border-radius: 12px;
        ">
            <!-- Search -->
            <form id="search-form" method="GET" action="<?php echo url('products'); ?>" style="flex: 1; min-width: 250px;">
                <div style="position: relative;">
                    <input 
                        type="text" 
                        name="search" 
                        id="search-input"
                        class="form-input" 
                        placeholder="<?php _e('search'); ?>..." 
                        value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>"
                        style="padding-right: 40px;"
                    >
                    <button type="submit" style="
                        position: absolute;
                        <?php echo isArabic() ? 'left' : 'right'; ?>: 8px;
                        top: 50%;
                        transform: translateY(-50%);
                        background: none;
                        border: none;
                        font-size: 1.25rem;
                    ">🔍</button>
                </div>
            </form>
            
            <!-- Sort -->
            <div style="display: flex; gap: calc(var(--spacing-unit) * 2); align-items: center;">
                <label style="font-weight: 600;"><?php _e('sort_by'); ?>:</label>
                <select 
                    class="form-select" 
                    onchange="window.location.href='<?php echo url('products'); ?>?sort=' + this.value"
                    style="min-width: 200px;"
                >
                    <option value=""><?php echo isArabic() ? 'الافتراضي' : 'Default'; ?></option>
                    <option value="price_low" <?php echo ($_GET['sort'] ?? '') === 'price_low' ? 'selected' : ''; ?>>
                        <?php _e('price_low_high'); ?>
                    </option>
                    <option value="price_high" <?php echo ($_GET['sort'] ?? '') === 'price_high' ? 'selected' : ''; ?>>
                        <?php _e('price_high_low'); ?>
                    </option>
                    <option value="newest" <?php echo ($_GET['sort'] ?? '') === 'newest' ? 'selected' : ''; ?>>
                        <?php _e('newest'); ?>
                    </option>
                    <option value="popular" <?php echo ($_GET['sort'] ?? '') === 'popular' ? 'selected' : ''; ?>>
                        <?php _e('popular'); ?>
                    </option>
                </select>
            </div>
        </div>
    </div>
    
    <!-- Products Grid -->
    <?php if (!empty($products)): ?>
        <div class="products-grid">
            <?php foreach ($products as $product): 
                $productName = localizedName($product['name_ar'], $product['name_en']);
                $productPrice = $product['discount_price'] ?? $product['base_price'];
                $hasDiscount = !empty($product['discount_price']);
                $discountPercent = $hasDiscount ? round((($product['base_price'] - $product['discount_price']) / $product['base_price']) * 100) : 0;
            ?>
                <div class="product-card">
                    <div class="product-image">
                        <a href="<?php echo url('product/' . $product['slug']); ?>">
                            <img src="<?php echo getImageUrl($product['main_image']); ?>" alt="<?php echo htmlspecialchars($productName); ?>">
                        </a>
                        
                        <?php if ($hasDiscount): ?>
                            <div class="product-badge">
                                -<?php echo $discountPercent; ?>%
                            </div>
                        <?php endif; ?>
                        
                        <div class="product-actions">
                            <button class="product-action-btn" onclick="addToCart(<?php echo $product['id']; ?>)" aria-label="Add to cart">
                                🛒
                            </button>
                            <button class="product-action-btn" aria-label="Add to wishlist">
                                ❤️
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
                        <a href="<?php echo url('product/' . $product['slug']); ?>" class="btn btn-primary" style="width: 100%;">
                            <?php echo isArabic() ? 'عرض التفاصيل' : 'View Details'; ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
            <div style="
                display: flex;
                justify-content: center;
                gap: calc(var(--spacing-unit) * 1);
                margin-top: calc(var(--spacing-unit) * 6);
            ">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a 
                        href="<?php echo url('products?page=' . $i . (isset($_GET['search']) ? '&search=' . urlencode($_GET['search']) : '') . (isset($_GET['sort']) ? '&sort=' . $_GET['sort'] : '')); ?>"
                        class="btn <?php echo ($filters['page'] ?? 1) == $i ? 'btn-primary' : 'btn-outline'; ?>"
                        style="min-width: 40px;"
                    >
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
        
    <?php else: ?>
        <div style="
            text-align: center;
            padding: calc(var(--spacing-unit) * 8);
            background-color: var(--bg-secondary);
            border-radius: 16px;
        ">
            <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">📦</div>
            <h3 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                <?php _e('no_products'); ?>
            </h3>
            <p style="color: var(--text-secondary); margin-bottom: calc(var(--spacing-unit) * 3);">
                <?php echo isArabic() ? 'جرب البحث عن شيء آخر' : 'Try searching for something else'; ?>
            </p>
            <a href="<?php echo url('products'); ?>" class="btn btn-primary">
                <?php echo isArabic() ? 'عرض جميع المنتجات' : 'View All Products'; ?>
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
