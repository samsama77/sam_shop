<?php
/**
 * صفحة الحساب الشخصي للمستخدم
 * User Account Page
 */

if (!isLoggedIn()) {
    redirect('login');
    exit;
}

$user = getCurrentUser();
$pageTitle = isArabic() ? 'حسابي' : 'My Account';

// الحصول على طلبات المستخدم
$db = getDB();
$stmt = $db->prepare("
    SELECT * FROM orders 
    WHERE user_id = ? 
    ORDER BY created_at DESC 
    LIMIT 10
");
$stmt->execute([getUserId()]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <h1 style="font-size: 2.5rem; margin-bottom: calc(var(--spacing-unit) * 4); color: var(--primary-color);">
        👤 <?php echo isArabic() ? 'حسابي الشخصي' : 'My Account'; ?>
    </h1>
    
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: calc(var(--spacing-unit) * 4); margin-bottom: calc(var(--spacing-unit) * 6);">
        <!-- User Info Card -->
        <div style="
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            color: white;
            text-align: center;
            box-shadow: var(--shadow-gold);
        ">
            <div style="width: 100px; height: 100px; background-color: rgba(255,255,255,0.2); border-radius: 50%; margin: 0 auto calc(var(--spacing-unit) * 3); display: flex; align-items: center; justify-content: center; font-size: 3rem;">
                <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <h2 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                <?php echo htmlspecialchars($user['name']); ?>
            </h2>
            <p style="opacity: 0.9; margin-bottom: calc(var(--spacing-unit) * 2);">
                <?php echo htmlspecialchars($user['email']); ?>
            </p>
            <div style="padding: calc(var(--spacing-unit) * 1) calc(var(--spacing-unit) * 2); background-color: rgba(255,255,255,0.2); border-radius: 20px; display: inline-block;">
                <?php echo $user['role'] === 'admin' ? (isArabic() ? '👑 مسؤول' : '👑 Admin') : (isArabic() ? '👤 مستخدم' : '👤 User'); ?>
            </div>
        </div>
        
        <!-- User Details -->
        <div style="background-color: var(--bg-secondary); padding: calc(var(--spacing-unit) * 4); border-radius: 16px;">
            <h3 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 3); color: var(--primary-color);">
                <?php echo isArabic() ? 'معلومات الحساب' : 'Account Information'; ?>
            </h3>
            
            <div style="display: grid; gap: calc(var(--spacing-unit) * 2);">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 0.5); color: var(--text-secondary);">
                        <?php echo isArabic() ? 'الاسم' : 'Name'; ?>
                    </label>
                    <div style="padding: calc(var(--spacing-unit) * 1.5); background-color: var(--bg-primary); border-radius: 8px;">
                        <?php echo htmlspecialchars($user['name']); ?>
                    </div>
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 0.5); color: var(--text-secondary);">
                        <?php echo isArabic() ? 'البريد الإلكتروني' : 'Email'; ?>
                    </label>
                    <div style="padding: calc(var(--spacing-unit) * 1.5); background-color: var(--bg-primary); border-radius: 8px;">
                        <?php echo htmlspecialchars($user['email']); ?>
                    </div>
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 0.5); color: var(--text-secondary);">
                        <?php echo isArabic() ? 'رقم الهاتف' : 'Phone Number'; ?>
                    </label>
                    <div style="padding: calc(var(--spacing-unit) * 1.5); background-color: var(--bg-primary); border-radius: 8px;">
                        <?php echo htmlspecialchars($user['phone'] ?? (isArabic() ? 'غير محدد' : 'Not set')); ?>
                    </div>
                </div>
                
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: calc(var(--spacing-unit) * 0.5); color: var(--text-secondary);">
                        <?php echo isArabic() ? 'تاريخ التسجيل' : 'Member Since'; ?>
                    </label>
                    <div style="padding: calc(var(--spacing-unit) * 1.5); background-color: var(--bg-primary); border-radius: 8px;">
                        <?php 
                        if (isset($user['created_at'])) {
                            echo date('F j, Y', strtotime($user['created_at']));
                        } else {
                            echo isArabic() ? 'غير متوفر' : 'Not available';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Orders Section -->
    <div>
        <h2 style="font-size: 2rem; margin-bottom: calc(var(--spacing-unit) * 3); color: var(--text-primary);">
            📦 <?php echo isArabic() ? 'طلباتي' : 'My Orders'; ?>
        </h2>
        
        <?php if (!empty($orders)): ?>
            <div style="display: grid; gap: calc(var(--spacing-unit) * 3);">
                <?php foreach ($orders as $order): ?>
                    <div style="
                        background-color: var(--bg-secondary);
                        padding: calc(var(--spacing-unit) * 3);
                        border-radius: 12px;
                        border-left: 4px solid var(--primary-color);
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                    ">
                        <div>
                            <div style="font-weight: 700; font-size: 1.125rem; margin-bottom: calc(var(--spacing-unit) * 1);">
                                <?php echo isArabic() ? 'طلب رقم:' : 'Order #'; ?> <?php echo htmlspecialchars($order['order_number']); ?>
                            </div>
                            <div style="color: var(--text-secondary); font-size: 0.875rem;">
                                <?php echo date('F j, Y - H:i', strtotime($order['created_at'])); ?>
                            </div>
                        </div>
                        <div style="text-align: <?php echo isArabic() ? 'left' : 'right'; ?>;">
                            <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color); margin-bottom: calc(var(--spacing-unit) * 1);">
                                <?php echo number_format($order['total_amount'], 2); ?> <?php _e('sar'); ?>
                            </div>
                            <span style="
                                display: inline-block;
                                padding: calc(var(--spacing-unit) * 0.5) calc(var(--spacing-unit) * 1.5);
                                border-radius: 20px;
                                font-size: 0.875rem;
                                font-weight: 600;
                                background-color: var(--warning-color);
                                color: white;
                            ">
                                <?php echo htmlspecialchars($order['status']); ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="
                text-align: center;
                padding: calc(var(--spacing-unit) * 8);
                background-color: var(--bg-secondary);
                border-radius: 16px;
            ">
                <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">📦</div>
                <h3 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                    <?php echo isArabic() ? 'لا توجد طلبات بعد' : 'No orders yet'; ?>
                </h3>
                <a href="<?php echo url('products'); ?>" class="btn btn-primary">
                    <?php echo isArabic() ? 'ابدأ التسوق الآن' : 'Start Shopping Now'; ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
