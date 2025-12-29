<?php
/**
 * صفحة تفاصيل المنتج
 * Product Detail Page
 */

$productName = localizedName($product['name_ar'], $product['name_en']);
$productDesc = localizedName($product['description_ar'], $product['description_en']);
$pageTitle = $productName;

require_once APP_PATH . '/views/layouts/header.php';

$productPrice = $product['discount_price'] ?? $product['base_price'];
$hasDiscount = !empty($product['discount_price']);
$discountPercent = $hasDiscount ? round((($product['base_price'] - $product['discount_price']) / $product['base_price']) * 100) : 0;
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 6) 0;">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: calc(var(--spacing-unit) * 6); margin-bottom: calc(var(--spacing-unit) * 8);">
        
        <!-- Product Images -->
        <div>
            <div style="
                background-color: var(--bg-secondary);
                border-radius: 16px;
                overflow: hidden;
                margin-bottom: calc(var(--spacing-unit) * 2);
                aspect-ratio: 4/5;
            ">
                <img 
                    id="main-product-image"
                    src="<?php echo getImageUrl($product['main_image']); ?>" 
                    alt="<?php echo htmlspecialchars($productName); ?>"
                    style="width: 100%; height: 100%; object-fit: cover;"
                >
            </div>
            
            <?php if (!empty($product['images'])): ?>
                <div style="display: flex; gap: calc(var(--spacing-unit) * 2);">
                    <div class="product-thumbnail active" data-image="<?php echo getImageUrl($product['main_image']); ?>" style="
                        width: 80px;
                        height: 80px;
                        border-radius: 8px;
                        overflow: hidden;
                        cursor: pointer;
                        border: 3px solid var(--primary-color);
                    ">
                        <img src="<?php echo getImageUrl($product['main_image']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    
                    <?php foreach ($product['images'] as $image): ?>
                        <div class="product-thumbnail" data-image="<?php echo getImageUrl($image['image_path']); ?>" style="
                            width: 80px;
                            height: 80px;
                            border-radius: 8px;
                            overflow: hidden;
                            cursor: pointer;
                            border: 3px solid transparent;
                            transition: border-color var(--transition-fast);
                        " onmouseover="this.style.borderColor='var(--primary-color)'" onmouseout="if(!this.classList.contains('active')) this.style.borderColor='transparent'">
                            <img src="<?php echo getImageUrl($image['image_path']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Product Info -->
        <div>
            <div style="margin-bottom: calc(var(--spacing-unit) * 1);">
                <span style="
                    background-color: var(--primary-color);
                    color: white;
                    padding: calc(var(--spacing-unit) * 0.5) calc(var(--spacing-unit) * 1.5);
                    border-radius: 20px;
                    font-size: 0.875rem;
                    font-weight: 600;
                ">
                    <?php echo localizedName($product['category_name_ar'], $product['category_name_en']); ?>
                </span>
            </div>
            
            <h1 style="font-size: 2.5rem; margin-bottom: calc(var(--spacing-unit) * 2); line-height: 1.2;">
                <?php echo htmlspecialchars($productName); ?>
            </h1>
            
            <div style="
                display: flex;
                align-items: center;
                gap: calc(var(--spacing-unit) * 2);
                margin-bottom: calc(var(--spacing-unit) * 3);
            ">
                <span id="product-price" style="font-size: 2.5rem; font-weight: 700; color: var(--primary-color);">
                    <?php echo number_format($productPrice, 2); ?> <?php _e('sar'); ?>
                </span>
                <?php if ($hasDiscount): ?>
                    <span style="font-size: 1.5rem; color: var(--text-muted); text-decoration: line-through;">
                        <?php echo number_format($product['base_price'], 2); ?> <?php _e('sar'); ?>
                    </span>
                    <span style="
                        background-color: var(--danger-color);
                        color: white;
                        padding: calc(var(--spacing-unit) * 0.5) calc(var(--spacing-unit) * 1.5);
                        border-radius: 20px;
                        font-weight: 700;
                    ">
                        -<?php echo $discountPercent; ?>%
                    </span>
                <?php endif; ?>
            </div>
            
            <p style="
                color: var(--text-secondary);
                line-height: 1.8;
                margin-bottom: calc(var(--spacing-unit) * 4);
                font-size: 1.125rem;
            ">
                <?php echo nl2br(htmlspecialchars($productDesc)); ?>
            </p>
            
            <!-- Variants -->
            <?php if (!empty($product['variants'])): ?>
                <form method="POST" action="<?php echo url('cart/add'); ?>" style="margin-bottom: calc(var(--spacing-unit) * 3);">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <input type="hidden" name="variant_id" id="variant-id" value="">
                    
                    <!-- Sizes -->
                    <?php 
                    $sizes = array_unique(array_column($product['variants'], 'size'));
                    if (!empty($sizes) && $sizes[0]): 
                    ?>
                        <div style="margin-bottom: calc(var(--spacing-unit) * 3);">
                            <label style="display: block; font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 1.5);">
                                <?php _e('size'); ?>
                            </label>
                            <div style="display: flex; gap: calc(var(--spacing-unit) * 1); flex-wrap: wrap;">
                                <?php foreach ($product['variants'] as $variant): ?>
                                    <button 
                                        type="button"
                                        class="size-btn"
                                        data-variant-id="<?php echo $variant['id']; ?>"
                                        data-price="<?php echo number_format(($productPrice + ($variant['additional_price'] ?? 0)), 2); ?>"
                                        style="
                                            padding: calc(var(--spacing-unit) * 1.5) calc(var(--spacing-unit) * 2.5);
                                            border: 2px solid var(--border-color);
                                            border-radius: 8px;
                                            background-color: var(--bg-primary);
                                            font-weight: 600;
                                            transition: all var(--transition-fast);
                                        "
                                        onmouseover="this.style.borderColor='var(--primary-color)'"
                                        onmouseout="if(!this.classList.contains('active')) this.style.borderColor='var(--border-color)'"
                                    >
                                        <?php echo htmlspecialchars($variant['size']); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Quantity -->
                    <div style="margin-bottom: calc(var(--spacing-unit) * 3);">
                        <label style="display: block; font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 1.5);">
                            <?php _e('quantity'); ?>
                        </label>
                        <input 
                            type="number" 
                            name="quantity" 
                            value="1" 
                            min="1" 
                            max="10"
                            class="form-input"
                            style="max-width: 120px;"
                        >
                    </div>
                    
                    <!-- Actions -->
                    <div style="display: flex; gap: calc(var(--spacing-unit) * 2);">
                        <button type="submit" class="btn btn-primary" style="flex: 1; font-size: 1.125rem;">
                            🛒 <?php _e('add_to_cart'); ?>
                        </button>
                        <button type="button" class="btn btn-outline" style="min-width: 60px;">
                            ❤️
                        </button>
                    </div>
                </form>
            <?php endif; ?>
            
            <!-- Product Features -->
            <div style="
                background-color: var(--bg-secondary);
                padding: calc(var(--spacing-unit) * 3);
                border-radius: 12px;
                margin-top: calc(var(--spacing-unit) * 4);
            ">
                <div style="display: flex; gap: calc(var(--spacing-unit) * 3); flex-wrap: wrap;">
                    <div style="flex: 1; min-width: 150px;">
                        <div style="font-size: 2rem; margin-bottom: calc(var(--spacing-unit) * 1);">✅</div>
                        <p style="font-size: 0.875rem; color: var(--text-secondary);">
                            <?php echo isArabic() ? 'ضمان الجودة' : 'Quality Guarantee'; ?>
                        </p>
                    </div>
                    <div style="flex: 1; min-width: 150px;">
                        <div style="font-size: 2rem; margin-bottom: calc(var(--spacing-unit) * 1);">🚚</div>
                        <p style="font-size: 0.875rem; color: var(--text-secondary);">
                            <?php echo isArabic() ? 'شحن سريع' : 'Fast Shipping'; ?>
                        </p>
                    </div>
                    <div style="flex: 1; min-width: 150px;">
                        <div style="font-size: 2rem; margin-bottom: calc(var(--spacing-unit) * 1);">↩️</div>
                        <p style="font-size: 0.875rem; color: var(--text-secondary);">
                            <?php echo isArabic() ? 'إرجاع مجاني' : 'Free Returns'; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
        <section>
            <h2 style="font-size: 2rem; margin-bottom: calc(var(--spacing-unit) * 4);">
                <?php _e('related_products'); ?>
            </h2>
            <div class="products-grid">
                <?php foreach ($relatedProducts as $relProduct): 
                    $relName = localizedName($relProduct['name_ar'], $relProduct['name_en']);
                    $relPrice = $relProduct['discount_price'] ?? $relProduct['base_price'];
                ?>
                    <div class="product-card">
                        <div class="product-image">
                            <a href="<?php echo url('product/' . $relProduct['slug']); ?>">
                                <img src="<?php echo getImageUrl($relProduct['main_image']); ?>" alt="<?php echo htmlspecialchars($relName); ?>">
                            </a>
                        </div>
                        <div class="product-info">
                            <h3 class="product-title">
                                <a href="<?php echo url('product/' . $relProduct['slug']); ?>">
                                    <?php echo htmlspecialchars($relName); ?>
                                </a>
                            </h3>
                            <div class="product-price">
                                <span class="price-current"><?php echo number_format($relPrice, 2); ?> <?php _e('sar'); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>
</div>

<style>
    .size-btn.active {
        border-color: var(--primary-color) !important;
        background-color: var(--primary-color) !important;
        color: white !important;
    }
    
    @media (max-width: 768px) {
        .container > div:first-child {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
