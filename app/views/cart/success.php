<?php
/**
 * صفحة نجاح الطلب
 * Order Success Page
 */

$pageTitle = __('order_confirmed');
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 8) 0;">
    <div style="max-width: 600px; margin: 0 auto; text-align: center;">
        <!-- Success Icon with Animation -->
        <div class="pulse" style="
            width: 120px;
            height: 120px;
            margin: 0 auto calc(var(--spacing-unit) * 4);
            background: linear-gradient(135deg, var(--success-color), #059669);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.3);
        ">
            ✅
        </div>
        
        <h1 style="font-size: 2.5rem; margin-bottom: calc(var(--spacing-unit) * 2); color: var(--success-color);">
            <?php _e('thank_you'); ?>
        </h1>
        
        <p style="font-size: 1.25rem; color: var(--text-secondary); margin-bottom: calc(var(--spacing-unit) * 4);">
            <?php echo isArabic() ? 
                'تم استلام طلبك بنجاح وسيتم معالجته قريباً' : 
                'Your order has been received and will be processed soon'; ?>
        </p>
        
        <!-- Order Details -->
        <div style="
            background-color: var(--bg-secondary);
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            margin-bottom: calc(var(--spacing-unit) * 4);
            text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;
        ">
            <div style="margin-bottom: calc(var(--spacing-unit) * 2);">
                <span style="color: var(--text-secondary); font-size: 0.875rem;"><?php _e('order_number'); ?>:</span>
                <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color);">
                    <?php echo htmlspecialchars($order['order_number']); ?>
                </div>
            </div>
            
            <div style="margin-bottom: calc(var(--spacing-unit) * 2);">
                <span style="color: var(--text-secondary); font-size: 0.875rem;"><?php _e('total'); ?>:</span>
                <div style="font-size: 1.5rem; font-weight: 700;">
                    <?php echo number_format($order['total_amount'], 2); ?> <?php _e('sar'); ?>
                </div>
            </div>
            
            <div style="margin-bottom: calc(var(--spacing-unit) * 2);">
                <span style="color: var(--text-secondary); font-size: 0.875rem;"><?php _e('payment_method'); ?>:</span>
                <div style="font-size: 1.125rem; font-weight: 600;">
                    <?php echo $order['payment_method'] === 'cod' ? 
                        (isArabic() ? 'الدفع عند الاستلام' : 'Cash on Delivery') : 
                        $order['payment_method']; ?>
                </div>
            </div>
            
            <div>
                <span style="color: var(--text-secondary); font-size: 0.875rem;">
                    <?php echo isArabic() ? 'حالة الطلب' : 'Order Status'; ?>:
                </span>
                <div style="
                    display: inline-block;
                    background-color: var(--warning-color);
                    color: white;
                    padding: calc(var(--spacing-unit) * 0.5) calc(var(--spacing-unit) * 2);
                    border-radius: 20px;
                    font-weight: 600;
                    margin-top: calc(var(--spacing-unit) * 1);
                ">
                    <?php echo isArabic() ? 'قيد المعالجة' : 'Processing'; ?>
                </div>
            </div>
        </div>
        
        <!-- Next Steps -->
        <div style="
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: calc(var(--spacing-unit) * 3);
            border-radius: 12px;
            margin-bottom: calc(var(--spacing-unit) * 4);
        ">
            <h3 style="font-size: 1.25rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                <?php echo isArabic() ? 'ماذا بعد؟' : "What's Next?"; ?>
            </h3>
            <ul style="
                list-style: none;
                text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;
                line-height: 2;
            ">
                <li>📧 <?php echo isArabic() ? 'ستصلك رسالة تأكيد على بريدك الإلكتروني' : "You'll receive a confirmation email"; ?></li>
                <li>📦 <?php echo isArabic() ? 'سنقوم بتجهيز طلبك خلال 1-2 يوم عمل' : "We'll prepare your order within 1-2 business days"; ?></li>
                <li>🚚 <?php echo isArabic() ? 'الشحن يستغرق 3-5 أيام عمل' : "Shipping takes 3-5 business days"; ?></li>
            </ul>
        </div>
        
        <!-- Actions -->
        <div style="display: flex; gap: calc(var(--spacing-unit) * 2); justify-content: center;">
            <a href="<?php echo url('orders'); ?>" class="btn btn-primary">
                <?php _e('orders'); ?>
            </a>
            <a href="<?php echo url('products'); ?>" class="btn btn-outline">
                <?php _e('continue_shopping'); ?>
            </a>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
