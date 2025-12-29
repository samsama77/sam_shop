<?php
/**
 * الصفحة الرئيسية
 * Home Page
 */

$pageTitle = __('home');
require_once APP_PATH . '/models/Product.php';

$productModel = new Product();
// عرض أحدث 8 منتجات بدلاً من المميزة فقط
$featuredProducts = $productModel->getAll(['limit' => 8]);

require_once APP_PATH . '/views/layouts/header.php';
?>

<!-- Hero Section -->
<section class="hero" style="
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    padding: calc(var(--spacing-unit) * 10) 0;
    text-align: center;
    color: white;
    position: relative;
    overflow: hidden;
">
    <div class="container" style="position: relative; z-index: 1;">
        <h1 class="fade-in" style="
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 700;
            margin-bottom: calc(var(--spacing-unit) * 2);
        ">
            <?php echo isArabic() ? 
                'اكتشف أحدث صيحات الموضة' : 
                'Discover The Latest Fashion Trends'; ?>
        </h1>
        <p class="fade-in" style="
            font-size: 1.25rem;
            margin-bottom: calc(var(--spacing-unit) * 4);
            opacity: 0.95;
        ">
            <?php echo isArabic() ? 
                'تسوق الآن واحصل على خصومات تصل إلى 50%' : 
                'Shop Now and Get Up to 50% Off'; ?>
        </p>
        <a href="<?php echo url('products'); ?>" class="btn btn-primary" style="
            background: white;
            color: var(--primary-color);
            font-size: 1.125rem;
            padding: calc(var(--spacing-unit) * 2) calc(var(--spacing-unit) * 4);
        ">
            <?php _e('shop'); ?> 🛍️
        </a>
    </div>
    
    <!-- Decorative Elements -->
    <div style="
        position: absolute;
        top: -50%;
        <?php echo isArabic() ? 'right' : 'left'; ?>: -10%;
        width: 500px;
        height: 500px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        filter: blur(80px);
    "></div>
    <div style="
        position: absolute;
        bottom: -30%;
        <?php echo isArabic() ? 'left' : 'right'; ?>: -5%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        filter: blur(60px);
    "></div>
</section>

<!-- Categories Section -->
<section class="categories-section" style="padding: calc(var(--spacing-unit) * 8) 0;">
    <div class="container">
        <h2 class="section-title" style="
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: calc(var(--spacing-unit) * 6);
            color: var(--text-primary);
        ">
            <?php echo isArabic() ? 'تسوق حسب الفئة' : 'Shop by Category'; ?>
        </h2>
        
        <div style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: calc(var(--spacing-unit) * 3);
        ">
            <!-- Men Category -->
            <a href="<?php echo url('products?category=1'); ?>" class="category-card" style="
                background: linear-gradient(135deg, var(--secondary-color), var(--secondary-dark));
                padding: calc(var(--spacing-unit) * 6);
                border-radius: 16px;
                text-align: center;
                color: white;
                transition: transform var(--transition-normal);
                box-shadow: var(--shadow-lg);
            " onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display: inline-block;">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <polyline points="17 11 19 13 23 9"></polyline>
                    </svg>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 600;"><?php _e('men'); ?></h3>
            </a>
            
            <!-- Women Category -->
            <a href="<?php echo url('products?category=2'); ?>" class="category-card" style="
                background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
                padding: calc(var(--spacing-unit) * 6);
                border-radius: 16px;
                text-align: center;
                color: white;
                transition: transform var(--transition-normal);
                box-shadow: var(--shadow-gold);
            " onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display: inline-block;">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="23" y1="21" x2="23" y2="13"></line>
                        <line x1="19" y1="17" x2="23" y2="17"></line>
                    </svg>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 600;"><?php _e('women'); ?></h3>
            </a>
            
            <!-- Kids Category -->
            <a href="<?php echo url('products?category=3'); ?>" class="category-card" style="
                background: linear-gradient(135deg, var(--accent-color), var(--accent-dark));
                padding: calc(var(--spacing-unit) * 6);
                border-radius: 16px;
                text-align: center;
                color: white;
                transition: transform var(--transition-normal);
                box-shadow: var(--shadow-lg);
            " onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display: inline-block;">
                        <circle cx="12" cy="8" r="3"></circle>
                        <path d="M12 11c-2.5 0-5 1.5-5 4v6h10v-6c0-2.5-2.5-4-5-4z"></path>
                    </svg>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 600;"><?php _e('kids'); ?></h3>
            </a>
            
            <!-- Accessories Category -->
            <a href="<?php echo url('products?category=4'); ?>" class="category-card" style="
                background: linear-gradient(135deg, #5A4A42, #3D2F28);
                padding: calc(var(--spacing-unit) * 6);
                border-radius: 16px;
                text-align: center;
                color: white;
                transition: transform var(--transition-normal);
                box-shadow: var(--shadow-lg);
            " onmouseover="this.style.transform='translateY(-8px)'" onmouseout="this.style.transform='translateY(0)'">
                <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                    <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="display: inline-block;">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                </div>
                <h3 style="font-size: 1.5rem; font-weight: 600;"><?php _e('accessories'); ?></h3>
            </a>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured-products" style="
    padding: calc(var(--spacing-unit) * 8) 0;
    background-color: var(--bg-secondary);
">
    <div class="container">
        <div style="
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: calc(var(--spacing-unit) * 4);
        ">
            <h2 style="font-size: 2.5rem; color: var(--text-primary);">
                <?php _e('featured_products'); ?>
            </h2>
            <a href="<?php echo url('products'); ?>" class="btn btn-outline">
                <?php _e('view_all'); ?> →
            </a>
        </div>
        
        <?php if (!empty($featuredProducts)): ?>
            <div class="products-grid">
                <?php foreach ($featuredProducts as $product): 
                    $productName = localizedName($product['name_ar'], $product['name_en']);
                    $productPrice = $product['discount_price'] ?? $product['base_price'];
                    $hasDiscount = !empty($product['discount_price']);
                    $discountPercent = $hasDiscount ? round((($product['base_price'] - $product['discount_price']) / $product['base_price']) * 100) : 0;
                ?>
                    <div class="product-card fade-in">
                        <div class="product-image">
                            <img src="<?php echo getImageUrl($product['main_image']); ?>" alt="<?php echo htmlspecialchars($productName); ?>">
                            
                            <?php if ($hasDiscount): ?>
                                <div class="product-badge">
                                    -<?php echo $discountPercent; ?>%
                                </div>
                            <?php endif; ?>
                            
                            <div class="product-actions">
                                <button class="product-action-btn" onclick="addToCart(<?php echo $product['id']; ?>)" aria-label="Add to cart">
                                    🛒
                                </button>
                                <button class="product-action-btn <?php echo inWishlist($product['id']) ? 'active' : ''; ?>" 
                                        onclick="toggleWishlist(<?php echo $product['id']; ?>, this)" 
                                        aria-label="Add to wishlist">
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
        <?php else: ?>
            <p style="text-align: center; color: var(--text-secondary); padding: calc(var(--spacing-unit) * 4);">
                <?php _e('no_products'); ?>
            </p>
        <?php endif; ?>
    </div>
</section>

<!-- Features Section -->
<section class="features" style="padding: calc(var(--spacing-unit) * 8) 0;">
    <div class="container">
        <div style="
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: calc(var(--spacing-unit) * 4);
        ">
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">🚚</div>
                <h3 style="font-size: 1.25rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                    <?php echo isArabic() ? 'شحن مجاني' : 'Free Shipping'; ?>
                </h3>
                <p style="color: var(--text-secondary);">
                    <?php echo isArabic() ? 'للطلبات فوق 200 ريال' : 'For orders over 200 SAR'; ?>
                </p>
            </div>
            
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">🔒</div>
                <h3 style="font-size: 1.25rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                    <?php echo isArabic() ? 'دفع آمن' : 'Secure Payment'; ?>
                </h3>
                <p style="color: var(--text-secondary);">
                    <?php echo isArabic() ? '100% آمن ومشفر' : '100% Secure & Encrypted'; ?>
                </p>
            </div>
            
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">↩️</div>
                <h3 style="font-size: 1.25rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                    <?php echo isArabic() ? 'إرجاع سهل' : 'Easy Returns'; ?>
                </h3>
                <p style="color: var(--text-secondary);">
                    <?php echo isArabic() ? 'خلال 30 يوم' : 'Within 30 days'; ?>
                </p>
            </div>
            
            <div style="text-align: center;">
                <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">💬</div>
                <h3 style="font-size: 1.25rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                    <?php echo isArabic() ? 'دعم 24/7' : '24/7 Support'; ?>
                </h3>
                <p style="color: var(--text-secondary);">
                    <?php echo isArabic() ? 'خدمة عملاء متواصلة' : 'Always here to help'; ?>
                </p>
            </div>
        </div>
    </div>
</section>

<script>
function toggleWishlist(productId, btnElement) {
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
            if (data.is_added) {
                btnElement.classList.add('active');
            } else {
                btnElement.classList.remove('active');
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
