<?php
/**
 * لوحة تحكم الطلبات
 * Admin Orders Management
 */

$pageTitle = isArabic() ? 'إدارة الطلبات' : 'Manage Orders';
require_once APP_PATH . '/views/layouts/header.php';
require_once APP_PATH . '/models/Order.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; color: var(--primary-color);">
            📋 <?php echo isArabic() ? 'إدارة الطلبات' : 'Manage Orders'; ?>
        </h1>
        <a href="<?php echo url('admin'); ?>" class="btn btn-outline">
            ← <?php echo isArabic() ? 'العودة للوحة التحكم' : 'Back to Dashboard'; ?>
        </a>
    </div>
    
    <?php if (!empty($orders)): ?>
        <div style="background-color: var(--bg-secondary); border-radius: 12px; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background-color: var(--primary-color); color: white;">
                    <tr>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'رقم الطلب' : 'Order #'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'العميل' : 'Customer'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'العنوان' : 'Address'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php _e('total'); ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'الحالة' : 'Status'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'التاريخ' : 'Date'; ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: calc(var(--spacing-unit) * 2); font-weight: 600;">
                                <?php echo htmlspecialchars($order['order_number']); ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2);">
                                <div style="font-weight: 600;"><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></div>
                                <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                    <?php echo htmlspecialchars($order['email']); ?>
                                </div>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); color: var(--text-secondary); font-size: 0.875rem; max-width: 200px;">
                                <?php echo htmlspecialchars($order['shipping_address']); ?>, 
                                <?php echo htmlspecialchars($order['city']); ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); font-weight: 600; color: var(--primary-color);">
                                <?php echo number_format($order['total_amount'], 2); ?> <?php _e('sar'); ?>
                                <br>
                                <a href="<?php echo url('admin/orders/invoice/' . $order['id']); ?>" target="_blank" style="font-size: 0.8rem; color: var(--text-secondary); text-decoration: underline;">
                                    🖨️ <?php echo isArabic() ? 'فاتورة' : 'Invoice'; ?>
                                </a>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2);">
                                <form action="<?php echo url('admin/update-order-status'); ?>" method="POST" style="margin: 0;">
                                    <?php echo csrfField(); ?>
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" onchange="this.form.submit()" style="
                                        padding: 6px 12px;
                                        border-radius: 8px;
                                        border: 1px solid var(--border-color);
                                        background-color: var(--bg-primary);
                                        color: var(--text-primary);
                                        font-size: 0.875rem;
                                        cursor: pointer;
                                        width: 100%;
                                        min-width: 140px;
                                    ">
                                        <?php foreach (Order::getStatuses() as $key => $label): ?>
                                            <option value="<?php echo $key; ?>" <?php echo $order['status'] === $key ? 'selected' : ''; ?>>
                                                <?php echo $label; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </form>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); color: var(--text-secondary);">
                                <?php echo date('Y-m-d H:i', strtotime($order['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: calc(var(--spacing-unit) * 8); background-color: var(--bg-secondary); border-radius: 16px;">
            <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">📋</div>
            <h3 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                <?php echo isArabic() ? 'لا توجد طلبات' : 'No Orders'; ?>
            </h3>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
