<?php
/**
 * صفحة التقارير - Reports Dashboard
 */

$pageTitle = isArabic() ? 'التقارير' : 'Reports';
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; color: var(--primary-color);">
            📈 <?php echo isArabic() ? 'التقارير' : 'Reports'; ?>
        </h1>
        <a href="<?php echo url('admin'); ?>" class="btn btn-outline">
            ← <?php echo isArabic() ? 'العودة للوحة التحكم' : 'Back to Dashboard'; ?>
        </a>
    </div>

    <div style="
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: calc(var(--spacing-unit) * 3);
    ">
        <!-- Sales Report -->
        <div style="
            background: linear-gradient(135deg, var(--bg-secondary), var(--bg-primary));
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            transition: transform 0.2s;
        " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">💰</div>
            <h2 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                <?php echo isArabic() ? 'تقرير المبيعات' : 'Sales Report'; ?>
            </h2>
            <p style="color: var(--text-secondary); margin-bottom: calc(var(--spacing-unit) * 3);">
                <?php echo isArabic() ? 'عرض إجمالي المبيعات، المبيعات الشهرية، وأفضل المنتجات مبيعاً.' : 'View total sales, monthly breakdown, and top selling products.'; ?>
            </p>
            <a href="<?php echo url('admin/reports/sales'); ?>" class="btn btn-primary" style="width: 100%; text-align: center;">
                <?php echo isArabic() ? 'عرض التقرير' : 'View Report'; ?>
            </a>
        </div>

        <!-- Inventory Report -->
        <div style="
            background: linear-gradient(135deg, var(--bg-secondary), var(--bg-primary));
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            transition: transform 0.2s;
        " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">📦</div>
            <h2 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                <?php echo isArabic() ? 'تقرير المخزون' : 'Inventory Report'; ?>
            </h2>
            <p style="color: var(--text-secondary); margin-bottom: calc(var(--spacing-unit) * 3);">
                <?php echo isArabic() ? 'عرض المنتجات المتوفرة، الكميات المتبقية، وقيمة المخزون.' : 'View available products, remaining stock, and inventory value.'; ?>
            </p>
            <a href="<?php echo url('admin/reports/stock'); ?>" class="btn btn-primary" style="width: 100%; text-align: center;">
                <?php echo isArabic() ? 'عرض التقرير' : 'View Report'; ?>
            </a>
        </div>

        <!-- Orders Report -->
        <div style="
            background: linear-gradient(135deg, var(--bg-secondary), var(--bg-primary));
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            transition: transform 0.2s;
        " onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='translateY(0)'">
            <div style="font-size: 3rem; margin-bottom: calc(var(--spacing-unit) * 2);">📋</div>
            <h2 style="font-size: 1.5rem; margin-bottom: calc(var(--spacing-unit) * 2);">
                <?php echo isArabic() ? 'تقرير الطلبات' : 'Orders Report'; ?>
            </h2>
            <p style="color: var(--text-secondary); margin-bottom: calc(var(--spacing-unit) * 3);">
                <?php echo isArabic() ? 'عرض جميع الطلبات مع تفاصيل العملاء والحالات.' : 'View all orders with customer details and statuses.'; ?>
            </p>
            <a href="<?php echo url('admin/reports/orders'); ?>" class="btn btn-primary" style="width: 100%; text-align: center;">
                <?php echo isArabic() ? 'عرض التقرير' : 'View Report'; ?>
            </a>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
