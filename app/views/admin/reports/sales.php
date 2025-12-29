<?php
/**
 * تقرير المبيعات
 * Sales Report
 */
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLang(); ?>" dir="<?php echo getLangDir(); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo isArabic() ? 'تقرير المبيعات' : 'Sales Report'; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body { background: white; color: black; font-family: 'Cairo', 'Inter', sans-serif; }
        .report-container { max-width: 1000px; margin: 0 auto; padding: 40px; }
        .no-print { margin-bottom: 20px; text-align: right; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: <?php echo isArabic() ? 'right' : 'left'; ?>; }
        th { background-color: #f4f4f4; font-weight: bold; }
        .header-info { margin-bottom: 40px; border-bottom: 2px solid #000; padding-bottom: 20px; }
        .total-box { background: #f9f9f9; padding: 20px; border-radius: 8px; margin-bottom: 30px; border: 1px solid #eee; }
    </style>
</head>
<body>

    <div class="report-container">
        <div class="no-print">
            <button onclick="window.print()" class="btn btn-primary">
                🖨️ <?php echo isArabic() ? 'طباعة' : 'Print'; ?>
            </button>
            <button onclick="generatePDF()" class="btn btn-primary" style="margin-left: 10px;">
                📥 <?php echo isArabic() ? 'تحميل PDF' : 'Download PDF'; ?>
            </button>
            <a href="<?php echo url('admin/reports'); ?>" class="btn btn-outline" style="margin-left: 10px;">
                ❌ <?php echo isArabic() ? 'إغلاق' : 'Close'; ?>
            </a>
        </div>

        <div id="report-content">
            <div class="header-info">
                <h1><?php echo isArabic() ? 'تقرير المبيعات' : 'Sales Report'; ?></h1>
                <p><?php echo isArabic() ? 'تاريخ التقرير: ' : 'Date: '; ?> <?php echo date('Y-m-d H:i'); ?></p>
                <p><?php echo isArabic() ? getSetting('store_name_ar') : getSetting('store_name_en'); ?></p>
            </div>

            <div class="total-box">
                <h3 style="margin-top: 0;"><?php echo isArabic() ? 'ملخص المبيعات' : 'Sales Summary'; ?></h3>
                <div style="display: flex; gap: 40px;">
                    <div>
                        <div style="font-size: 0.9rem; color: #666;"><?php echo isArabic() ? 'إجمالي الإيرادات' : 'Total Revenue'; ?></div>
                        <div style="font-size: 1.5rem; font-weight: bold;"><?php echo number_format($totalSales['total'] ?? 0, 2); ?> SAR</div>
                    </div>
                    <div>
                        <div style="font-size: 0.9rem; color: #666;"><?php echo isArabic() ? 'عدد الطلبات المكتملة' : 'Completed Orders'; ?></div>
                        <div style="font-size: 1.5rem; font-weight: bold;"><?php echo number_format($totalSales['count'] ?? 0); ?></div>
                    </div>
                </div>
            </div>

            <h3><?php echo isArabic() ? 'المبيعات الشهرية' : 'Monthly Sales'; ?></h3>
            <table>
                <thead>
                    <tr>
                        <th><?php echo isArabic() ? 'الشهر' : 'Month'; ?></th>
                        <th><?php echo isArabic() ? 'عدد الطلبات' : 'Orders Count'; ?></th>
                        <th><?php echo isArabic() ? 'المجموع' : 'Total'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($monthlySales)): ?>
                        <tr><td colspan="3" style="text-align: center;"><?php echo isArabic() ? 'لا توجد بيانات' : 'No data available'; ?></td></tr>
                    <?php else: ?>
                        <?php foreach ($monthlySales as $month): ?>
                            <tr>
                                <td><?php echo $month['month']; ?></td>
                                <td><?php echo $month['count']; ?></td>
                                <td><?php echo number_format($month['total'], 2); ?> SAR</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>

            <h3><?php echo isArabic() ? 'أفضل المنتجات مبيعاً' : 'Top Selling Products'; ?></h3>
            <table>
                <thead>
                    <tr>
                        <th><?php echo isArabic() ? 'اسم المنتج' : 'Product Name'; ?></th>
                        <th><?php echo isArabic() ? 'الكمية المباعة' : 'Quantity Sold'; ?></th>
                        <th><?php echo isArabic() ? 'الإيرادات' : 'Revenue'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topProducts)): ?>
                        <tr><td colspan="3" style="text-align: center;"><?php echo isArabic() ? 'لا توجد بيانات' : 'No data available'; ?></td></tr>
                    <?php else: ?>
                        <?php foreach ($topProducts as $product): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($product['product_name']); ?></td>
                                <td><?php echo $product['sold_qty']; ?></td>
                                <td><?php echo number_format($product['total_revenue'], 2); ?> SAR</td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
            
            <div style="margin-top: 50px; font-size: 0.8rem; color: #666; border-top: 1px solid #eee; padding-top: 10px;">
                Generated by <?php echo isArabic() ? getSetting('store_name_ar') : getSetting('store_name_en'); ?> Admin Panel
            </div>
        </div>
    </div>

    <script>
        function generatePDF() {
            const element = document.getElementById('report-content');
            const opt = {
                margin:       0.5,
                filename:     'sales_report_<?php echo date("Y-m-d"); ?>.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>
