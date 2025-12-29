<?php
/**
 * صفحة إتمام الطلب
 * Checkout Page
 */

$pageTitle = __('checkout');
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 6) 0;">
    <h1 style="font-size: 2.5rem; margin-bottom: calc(var(--spacing-unit) * 4);">
        <?php _e('checkout'); ?> 💳
    </h1>
    
    <?php if (!empty($error)): ?>
        <div style="
            background-color: #fee;
            color: var(--danger-color);
            padding: calc(var(--spacing-unit) * 2);
            border-radius: 8px;
            margin-bottom: calc(var(--spacing-unit) * 3);
            border: 2px solid var(--danger-color);
        ">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo url('checkout'); ?>" data-validate>
        <?php echo csrfField(); ?>
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: calc(var(--spacing-unit) * 4);">
            <!-- Shipping Information -->
            <div>
                <div style="
                    background-color: var(--bg-secondary);
                    padding: calc(var(--spacing-unit) * 4);
                    border-radius: 12px;
                    margin-bottom: calc(var(--spacing-unit) * 3);
                ">
                    <h2 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 3);">
                        <?php _e('shipping_details'); ?>
                    </h2>
                    
                    <div class="form-group">
                        <label class="form-label" for="name"><?php _e('name'); ?></label>
                        <input type="text" id="name" name="name" class="form-input" required value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: calc(var(--spacing-unit) * 2);">
                        <div class="form-group">
                            <label class="form-label" for="email"><?php _e('email'); ?></label>
                            <input type="email" id="email" name="email" class="form-input" required value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="phone"><?php _e('phone'); ?></label>
                            <input type="tel" id="phone" name="phone" class="form-input" required value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="address"><?php _e('address'); ?></label>
                        <textarea id="address" name="address" class="form-textarea" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: calc(var(--spacing-unit) * 2);">
                        <div class="form-group">
                            <label class="form-label" for="city"><?php _e('city'); ?></label>
                            <input type="text" id="city" name="city" class="form-input" required value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label" for="country"><?php _e('country'); ?></label>
                            <input type="text" id="country" name="country" class="form-input" required value="<?php echo htmlspecialchars($user['country'] ?? ''); ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="notes"><?php _e('notes'); ?></label>
                        <textarea id="notes" name="notes" class="form-textarea" rows="2" placeholder="<?php echo isArabic() ? 'ملاحظات إضافية (اختياري)' : 'Additional notes (optional)'; ?>"></textarea>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div style="
                    background-color: var(--bg-secondary);
                    padding: calc(var(--spacing-unit) * 4);
                    border-radius: 12px;
                ">
                    <h2 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 3);">
                        <?php _e('payment_method'); ?>
                    </h2>
                    
                    <div style="display: flex; flex-direction: column; gap: calc(var(--spacing-unit) * 2);">
                        <label style="
                            padding: calc(var(--spacing-unit) * 2);
                            border: 2px solid var(--border-color);
                            border-radius: 8px;
                            cursor: pointer;
                            transition: all var(--transition-fast);
                            display: flex;
                            align-items: center;
                            gap: calc(var(--spacing-unit) * 2);
                        " onmouseover="this.style.borderColor='var(--primary-color)'" onmouseout="if(!this.querySelector('input').checked) this.style.borderColor='var(--border-color)'">
                            <input type="radio" name="payment_method" value="cod" checked style="width: 20px; height: 20px;">
                            <div>
                                <div style="font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 0.5);">
                                    💵 <?php echo isArabic() ? 'الدفع عند الاستلام' : 'Cash on Delivery'; ?>
                                </div>
                                <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                    <?php echo isArabic() ? 'ادفع نقداً عند استلام الطلب' : 'Pay with cash upon delivery'; ?>
                                </div>
                            </div>
                        </label>
                        
                        <label style="
                            padding: calc(var(--spacing-unit) * 2);
                            border: 2px solid var(--border-color);
                            border-radius: 8px;
                            cursor: pointer;
                            transition: all var(--transition-fast);
                            display: flex;
                            align-items: center;
                            gap: calc(var(--spacing-unit) * 2);
                            opacity: 0.6;
                        ">
                            <input type="radio" name="payment_method" value="card" disabled style="width: 20px; height: 20px;">
                            <div>
                                <div style="font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 0.5);">
                                    💳 <?php echo isArabic() ? 'بطاقة ائتمان' : 'Credit Card'; ?>
                                </div>
                                <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                    <?php echo isArabic() ? 'قريباً' : 'Coming soon'; ?>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- Order Summary -->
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
                    
                    <div style="margin-bottom: calc(var(--spacing-unit) * 3); max-height: 300px; overflow-y: auto;">
                        <?php foreach ($cartItems as $item): 
                            $itemName = localizedName($item['name_ar'], $item['name_en']);
                            $itemPrice = $item['discount_price'] ?? $item['base_price'];
                            if ($item['additional_price']) {
                                $itemPrice += $item['additional_price'];
                            }
                            $itemTotal = $itemPrice * $item['quantity'];
                        ?>
                            <div style="display: flex; gap: calc(var(--spacing-unit) * 2); margin-bottom: calc(var(--spacing-unit) * 2);">
                                <div style="width: 60px; height: 60px; border-radius: 8px; overflow: hidden; flex-shrink: 0;">
                                    <img src="<?php echo getImageUrl($item['main_image']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div style="flex: 1;">
                                    <div style="font-weight: 600; font-size: 0.875rem;"><?php echo htmlspecialchars($itemName); ?></div>
                                    <div style="color: var(--text-secondary); font-size: 0.75rem;">
                                        <?php echo isArabic() ? 'الكمية' : 'Qty'; ?>: <?php echo $item['quantity']; ?>
                                    </div>
                                    <div style="color: var(--primary-color); font-weight: 600; font-size: 0.875rem;">
                                        <?php echo number_format($itemTotal, 2); ?> <?php _e('sar'); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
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
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.125rem;">
                        <?php _e('place_order'); ?> ✅
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
    @media (max-width: 968px) {
        form > div {
            grid-template-columns: 1fr !important;
        }
    }
</style>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
