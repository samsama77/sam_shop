<?php
/**
 * تقرير المخزون
 * Inventory Stock Report
 */
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLang(); ?>" dir="<?php echo getLangDir(); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo isArabic() ? 'تقرير المخزون' : 'Stock Report'; ?></title>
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
        .status-low { color: #d32f2f; font-weight: bold; }
        .status-ok { color: #388e3c; }
        .summary-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px; }
        .card { background: #f9f9f9; padding: 15px; border-radius: 8px; border: 1px solid #eee; text-align: center; }
        .card-val { font-size: 1.5rem; font-weight: bold; margin-top: 5px; }
        .card-label { font-size: 0.9rem; color: #666; }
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
                <h1><?php echo isArabic() ? 'تقرير المخزون' : 'Inventory Stock Report'; ?></h1>
                <p><?php echo isArabic() ? 'تاريخ التقرير: ' : 'Date: '; ?> <?php echo date('Y-m-d H:i'); ?></p>
                <p><?php echo isArabic() ? getSetting('store_name_ar') : getSetting('store_name_en'); ?></p>
            </div>

            <div class="summary-cards">
                <div class="card">
                    <div class="card-label"><?php echo isArabic() ? 'إجمالي قطع المخزون' : 'Total Units'; ?></div>
                    <div class="card-val"><?php echo number_format($totalStock); ?></div>
                </div>
                <div class="card">
                    <div class="card-label"><?php echo isArabic() ? 'قيمة المخزون المقدرة' : 'Est. Inventory Value'; ?></div>
                    <div class="card-val"><?php echo number_format($totalValue, 2); ?> SAR</div>
                </div>
                <div class="card">
                    <div class="card-label"><?php echo isArabic() ? 'منتجات منخفضة المخزون' : 'Low Stock Items'; ?></div>
                    <div class="card-val" style="color: <?php echo $lowStock > 0 ? '#d32f2f' : '#388e3c'; ?>"><?php echo $lowStock; ?></div>
                </div>
            </div>

            <h3><?php echo isArabic() ? 'تفاصيل المخزون' : 'Inventory Details'; ?></h3>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th><?php echo isArabic() ? 'المنتج' : 'Product'; ?></th>
                        <th><?php echo isArabic() ? 'القسم' : 'Category'; ?></th>
                        <th><?php echo isArabic() ? 'السعر' : 'Price'; ?></th>
                        <th><?php echo isArabic() ? 'الكمية' : 'Quantity'; ?></th>
                        <th><?php echo isArabic() ? 'الحالة' : 'Status'; ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr><td colspan="6" style="text-align: center;"><?php echo isArabic() ? 'لا توجد منتجات' : 'No products found'; ?></td></tr>
                    <?php else: ?>
                        <?php foreach ($products as $index => $product): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($product['name_' . getCurrentLang()]); ?></td>
                                <td><?php echo htmlspecialchars($product['category_name'] ?? '-'); ?></td>
                                <td><?php echo number_format($product['base_price'], 2); ?></td>
                                <td style="font-weight: bold;"><?php echo $product['stock_quantity']; ?></td>
                                <td>
                                    <?php if ($product['stock_quantity'] <= 0): ?>
                                        <span class="status-low"><?php echo isArabic() ? 'نفذت الكمية' : 'Out of Stock'; ?></span>
                                    <?php elseif ($product['stock_quantity'] < 5): ?>
                                        <span class="status-low"><?php echo isArabic() ? 'منخفض' : 'Low'; ?></span>
                                    <?php else: ?>
                                        <span class="status-ok"><?php echo isArabic() ? 'متوفر' : 'In Stock'; ?></span>
                                    <?php endif; ?>
                                </td>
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
                filename:     'stock_report_<?php echo date("Y-m-d"); ?>.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>
