<?php
/**
 * لوحة تحكم المسؤول - الرئيسية
 * Admin Dashboard - Home
 */

$pageTitle = isArabic() ? 'لوحة التحكم' : 'Dashboard';
require_once APP_PATH . '/views/layouts/header.php';
require_once APP_PATH . '/models/Order.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <div style="margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; margin-bottom: calc(var(--spacing-unit) * 1); color: var(--primary-color);">
            👑 <?php echo isArabic() ? 'لوحة التحكم' : 'Admin Dashboard'; ?>
        </h1>
        <p style="color: var(--text-secondary);">
            <?php echo isArabic() ? 'مرحباً، ' . getUser()['name'] : 'Welcome, ' . getUser()['name']; ?>
        </p>
    </div>
    
    <!-- Statistics Cards -->
    <div style="
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: calc(var(--spacing-unit) * 3);
        margin-bottom: calc(var(--spacing-unit) * 6);
    ">
        <!-- Products -->
        <div style="
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            color: white;
            box-shadow: var(--shadow-gold);
        ">
            <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">📦</div>
            <div style="font-size: 2rem; font-weight: 700; margin-bottom: calc(var(--spacing-unit) * 1);">
                <?php echo number_format($stats['products']); ?>
            </div>
            <div style="opacity: 0.9;"><?php echo isArabic() ? 'منتج' : 'Products'; ?></div>
        </div>
        
        <!-- Users -->
        <div style="
            background: linear-gradient(135deg, var(--secondary-color), var(--secondary-dark));
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            color: white;
            box-shadow: var(--shadow-lg);
        ">
            <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">👥</div>
            <div style="font-size: 2rem; font-weight: 700; margin-bottom: calc(var(--spacing-unit) * 1);">
                <?php echo number_format($stats['users']); ?>
            </div>
            <div style="opacity: 0.9;"><?php echo isArabic() ? 'مستخدم' : 'Users'; ?></div>
        </div>
        
        <!-- Orders -->
        <div style="
            background: linear-gradient(135deg, var(--accent-color), var(--accent-dark));
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            color: white;
            box-shadow: var(--shadow-lg);
        ">
            <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">📋</div>
            <div style="font-size: 2rem; font-weight: 700; margin-bottom: calc(var(--spacing-unit) * 1);">
                <?php echo number_format($stats['orders']); ?>
            </div>
            <div style="opacity: 0.9;"><?php echo isArabic() ? 'طلب' : 'Orders'; ?></div>
        </div>
        
        <!-- Sales -->
        <div style="
            background: linear-gradient(135deg, var(--success-color), #248350);
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            color: white;
            box-shadow: var(--shadow-lg);
        ">
            <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">💰</div>
            <div style="font-size: 2rem; font-weight: 700; margin-bottom: calc(var(--spacing-unit) * 1);">
                <?php echo number_format($stats['sales'], 2); ?>
            </div>
            <div style="opacity: 0.9;"><?php _e('sar'); ?> - <?php echo isArabic() ? 'المبيعات' : 'Sales'; ?></div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div style="margin-bottom: calc(var(--spacing-unit) * 6);">
        <h2 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 3);">
            <?php echo isArabic() ? 'إجراءات سريعة' : 'Quick Actions'; ?>
        </h2>
        <div style="display: flex; gap: calc(var(--spacing-unit) * 2); flex-wrap: wrap;">
            <a href="<?php echo url('admin/add-product'); ?>" class="btn btn-primary">
                ➕ <?php echo isArabic() ? 'إضافة منتج جديد' : 'Add New Product'; ?>
            </a>
            <a href="<?php echo url('admin/products'); ?>" class="btn btn-outline">
                📦 <?php echo isArabic() ? 'إدارة المنتجات' : 'Manage Products'; ?>
            </a>
            <a href="<?php echo url('admin/orders'); ?>" class="btn btn-outline">
                📋 <?php echo isArabic() ? 'إدارة الطلبات' : 'Manage Orders'; ?>
            </a>
            <a href="<?php echo url('admin/users'); ?>" class="btn btn-outline">
                👥 <?php echo isArabic() ? 'إدارة المستخدمين' : 'Manage Users'; ?>
            </a>
            <a href="<?php echo url('products'); ?>" class="btn btn-outline">
                🏠 <?php echo isArabic() ? 'عرض المتجر' : 'View Store'; ?>
            </a>
            <a href="<?php echo url('admin/settings'); ?>" class="btn btn-outline">
                ⚙️ <?php echo isArabic() ? 'إعدادات المتجر' : 'Store Settings'; ?>
            </a>
            <a href="<?php echo url('admin/reports'); ?>" class="btn btn-outline">
                📈 <?php echo isArabic() ? 'التقارير' : 'Reports'; ?>
            </a>
        </div>
    </div>
    
    <!-- Latest Orders -->
    <div>
        <h2 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 3);">
            <?php echo isArabic() ? 'آخر الطلبات' : 'Latest Orders'; ?>
        </h2>
        
        <?php if (!empty($stats['latestOrders'])): ?>
            <div style="
                background-color: var(--bg-secondary);
                border-radius: 12px;
                overflow: hidden;
            ">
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
                        <?php foreach ($stats['latestOrders'] as $order): ?>
                            <tr style="border-bottom: 1px solid var(--border-color);">
                                <td style="padding: calc(var(--spacing-unit) * 2); font-weight: 600;">
                                    <?php echo htmlspecialchars($order['order_number']); ?>
                                </td>
                                <td style="padding: calc(var(--spacing-unit) * 2);">
                                    <?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?>
                                </td>
                                <td style="padding: calc(var(--spacing-unit) * 2); font-weight: 600; color: var(--primary-color);">
                                    <?php echo number_format($order['total_amount'], 2); ?> <?php _e('sar'); ?>
                                </td>
                                <td style="padding: calc(var(--spacing-unit) * 2);">
                                    <span style="
                                        display: inline-block;
                                        padding: calc(var(--spacing-unit) * 0.5) calc(var(--spacing-unit) * 1.5);
                                        border-radius: 20px;
                                        font-size: 0.875rem;
                                        font-weight: 600;
                                        background-color: <?php 
                                            echo ($order['status'] === 'completed' || $order['status'] === 'delivered') ? 'var(--success-color)' : 
                                                (($order['status'] === 'cancelled' || $order['status'] === 'returned') ? 'var(--danger-color)' : 
                                                ($order['status'] === 'pending' || $order['status'] === 'postponed' ? 'var(--info-color)' : 'var(--warning-color)')); 
                                        ?>;
                                        color: white;
                                    ">
                                        <?php echo Order::getStatuses()[$order['status']] ?? $order['status']; ?>
                                    </span>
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
            <p style="text-align: center; padding: calc(var(--spacing-unit) * 4); color: var(--text-secondary);">
                <?php echo isArabic() ? 'لا توجد طلبات بعد' : 'No orders yet'; ?>
            </p>
        <?php endif; ?>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
