<?php
/**
 * صفحة إدارة المستخدمين
 * Users Management Page
 */

if (!isAdmin()) {
    redirect('');
    exit;
}

$pageTitle = isArabic() ? 'إدارة المستخدمين' : 'Manage Users';
require_once APP_PATH . '/views/layouts/header.php';

// الحصول على جميع المستخدمين
$db = getDB();
$stmt = $db->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; color: var(--primary-color);">
            👥 <?php echo isArabic() ? 'إدارة المستخدمين' : 'Manage Users'; ?>
        </h1>
        <a href="<?php echo url('admin'); ?>" class="btn btn-outline">
            ← <?php echo isArabic() ? 'العودة للوحة التحكم' : 'Back to Dashboard'; ?>
        </a>
    </div>
    
    <?php if (!empty($users)): ?>
        <div style="background-color: var(--bg-secondary); border-radius: 12px; overflow: hidden;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background-color: var(--primary-color); color: white;">
                    <tr>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            ID
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'الاسم' : 'Name'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'البريد الإلكتروني' : 'Email'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'الهاتف' : 'Phone'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'الدور' : 'Role'; ?>
                        </th>
                        <th style="padding: calc(var(--spacing-unit) * 2); text-align: <?php echo isArabic() ? 'right' : 'left'; ?>;">
                            <?php echo isArabic() ? 'تاريخ التسجيل' : 'Registered'; ?>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr style="border-bottom: 1px solid var(--border-color);">
                            <td style="padding: calc(var(--spacing-unit) * 2); font-weight: 600;">
                                #<?php echo $user['id']; ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); font-weight: 600;">
                                <?php echo htmlspecialchars($user['name']); ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); color: var(--text-secondary);">
                                <?php echo htmlspecialchars($user['email']); ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2);">
                                <?php echo htmlspecialchars($user['phone'] ?? '-'); ?>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2);">
                                <span style="
                                    display: inline-block;
                                    padding: calc(var(--spacing-unit) * 0.5) calc(var(--spacing-unit) * 1.5);
                                    border-radius: 20px;
                                    font-size: 0.875rem;
                                    font-weight: 600;
                                    background-color: <?php echo $user['role'] === 'admin' ? 'var(--primary-color)' : 'var(--secondary-color)'; ?>;
                                    color: white;
                                ">
                                    <?php echo $user['role'] === 'admin' ? (isArabic() ? 'مسؤول' : 'Admin') : (isArabic() ? 'مستخدم' : 'User'); ?>
                                </span>
                            </td>
                            <td style="padding: calc(var(--spacing-unit) * 2); color: var(--text-secondary);">
                                <?php echo date('Y-m-d', strtotime($user['created_at'])); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        
        <div style="margin-top: calc(var(--spacing-unit) * 3); padding: calc(var(--spacing-unit) * 2); background-color: var(--bg-tertiary); border-radius: 8px;">
            <strong><?php echo isArabic() ? 'إجمالي المستخدمين:' : 'Total Users:'; ?></strong> 
            <?php echo count($users); ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: calc(var(--spacing-unit) * 8); background-color: var(--bg-secondary); border-radius: 16px;">
            <div style="font-size: 4rem; margin-bottom: calc(var(--spacing-unit) * 2);">👥</div>
            <h3 style="font-size: 1.5rem;">
                <?php echo isArabic() ? 'لا يوجد مستخدمين' : 'No Users'; ?>
            </h3>
        </div>
    <?php endif; ?>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
