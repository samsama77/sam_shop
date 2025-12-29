<?php
/**
 * صفحة السلة
 * Cart Page
 */

$pageTitle = __('shopping_cart');
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 6) 0;">
    <h1 style="font-size: 2.5rem; margin-bottom: calc(var(--spacing-unit) * 4);">
        <?php _e('shopping_cart'); ?> 🛒
    </h1>
    
    <?php if (!empty($cartItems)): ?>
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: calc(var(--spacing-unit) * 4);">
            <!-- Cart Items -->
            <div>
                <?php foreach ($cartItems as $item): 
                    $itemName = localizedName($item['name_ar'], $item['name_en']);
                    $itemPrice = $item['discount_price'] ?? $item['base_price'];
                    if ($item['additional_price']) {
                        $itemPrice += $item['additional_price'];
                    }
                    $itemTotal = $itemPrice * $item['quantity'];
                    $variantInfo = '';
                    if ($item['size']) {
                        $variantInfo .= __('size') . ': ' . $item['size'] . ' ';
                    }
                    if ($item['color_name_ar'] || $item['color_name_en']) {
                        $variantInfo .= __('color') . ': ' . localizedName($item['color_name_ar'], $item['color_name_en']);
                    }
                ?>
                    <div style="
                        display: flex;
                        gap: calc(var(--spacing-unit) * 3);
                        background-color: var(--bg-secondary);
                        padding: calc(var(--spacing-unit) * 3);
                        border-radius: 12px;
                        margin-bottom: calc(var(--spacing-unit) * 2);
                    ">
                        <!-- Image -->
                        <div style="width: 120px; height: 120px; border-radius: 8px; overflow: hidden; flex-shrink: 0;">
                            <img src="<?php echo getImageUrl($item['main_image']); ?>" alt="<?php echo htmlspecialchars($itemName); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        
                        <!-- Info -->
                        <div style="flex: 1;">
                            <h3 style="font-size: 1.25rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                                <?php echo htmlspecialchars($itemName); ?>
                            </h3>
                            <?php if ($variantInfo): ?>
                                <p style="color: var(--text-secondary); margin-bottom: calc(var(--spacing-unit) * 1); font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($variantInfo); ?>
                                </p>
                            <?php endif; ?>
                            <p style="font-size: 1.25rem; font-weight: 600; color: var(--primary-color);">
                                <?php echo number_format($itemPrice, 2); ?> <?php _e('sar'); ?>
                            </p>
                        </div>
                        
                        <!-- Quantity & Actions -->
                        <div style="display: flex; flex-direction: column; justify-content: space-between; align-items: flex-end;">
                            <form method="POST" action="<?php echo url('cart/update'); ?>" style="display: flex; align-items: center; gap: calc(var(--spacing-unit) * 1);">
                                <input type="hidden" name="cart_id" value="<?php echo $item['id']; ?>">
                                <input 
                                    type="number" 
                                    name="quantity" 
                                    value="<?php echo $item['quantity']; ?>" 
                                    min="1" 
                                    max="10"
                                    class="form-input"
                                    style="width: 80px; padding: calc(var(--spacing-unit) * 1);"
                                    onchange="this.form.submit()"
                                >
                            </form>
                            
                            <div>
                                <p style="font-size: 1.125rem; font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 1);">
                                    <?php echo number_format($itemTotal, 2); ?> <?php _e('sar'); ?>
                                </p>
                                <a href="<?php echo url('cart/remove?id=' . $item['id']); ?>" style="color: var(--danger-color); font-size: 0.875rem;">
                                    🗑️ <?php _e('remove'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Cart Summary -->
            <div>
                <div style="
                    background-color: var(--bg-secondary);
                    padding: calc(var(--spacing-unit) * 3);
                    border-radius: 12px;
                    position: sticky;
                    top: calc(var(--spacing-unit) * 10);
                ">
                    <h3 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 3); padding-bottom: calc(var(--spacing-unit) * 2); border-bottom: 2px solid var(--border-color);">
                        <?php _e('order_summary'); ?>
                    </h3>
                    
                    <div style="margin-bottom: calc(var(--spacing-unit) * 2);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: calc(var(--spacing-unit) * 1.5); color: var(--text-secondary);">
                            <span><?php _e('subtotal'); ?></span>
                            <span><?php echo number_format($cartTotal, 2); ?> <?php _e('sar'); ?></span>
                        </div>
                        <div style="display: flex; justify-content: space-between; margin-bottom: calc(var(--spacing-unit) * 1.5); color: var(--text-secondary);">
                            <span><?php echo isArabic() ? 'الشحن' : 'Shipping'; ?></span>
                            <span><?php echo isArabic() ? 'مجاني' : 'Free'; ?></span>
                        </div>
                    </div>
                    
                    <div style="
                        display: flex;
                        justify-content: space-between;
                        padding-top: calc(var(--spacing-unit) * 2);
                        border-top: 2px solid var(--border-color);
                        font-size: 1.5rem;
                        font-weight: 700;
                        margin-bottom: calc(var(--spacing-unit) * 3);
                    ">
                        <span><?php _e('total'); ?></span>
                        <span style="color: var(--primary-color);"><?php echo number_format($cartTotal, 2); ?> <?php _e('sar'); ?></span>
                    </div>
                    
                    <a href="<?php echo url('checkout'); ?>" class="btn btn-primary" style="width: 100%; font-size: 1.125rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                        <?php _e('proceed_to_checkout'); ?> →
                    </a>
                    
                    <a href="<?php echo url('products'); ?>" class="btn btn-outline" style="width: 100%;">
                        <?php _e('continue_shopping'); ?>
                    </a>
                </div>
            </div>
        </div>
        
    <?php else: ?>
        <div style="
            text-align: center;
            padding: calc(var(--spacing-unit) * 10);
            background-color: var(--bg-secondary);
            border-radius: 16px;
        ">
            <div style="font-size: 5rem; margin-bottom: calc(var(--spacing-unit) * 3);">🛒</div>
            <h2 style="font-size: 2rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                <?php _e('cart_empty'); ?>
            </h2>
            <p style="color: var(--text-secondary); margin-bottom: calc(var(--spacing-unit) * 4); font-size: 1.125rem;">
                <?php echo isArabic() ? 'ابدأ التسوق الآن واضف منتجاتك المفضلة' : 'Start shopping and add your favorite products'; ?>
            </p>
            <a href="<?php echo url('products'); ?>" class="btn btn-primary" style="font-size: 1.125rem;">
                <?php _e('continue_shopping'); ?>
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
    @media (max-width: 968px) {
        .container > div:first-child {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
