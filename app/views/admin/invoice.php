<?php
/**
 * فاتورة الطلب
 * Order Invoice
 */
?>
<!DOCTYPE html>
<html lang="<?php echo getCurrentLang(); ?>" dir="<?php echo getLangDir(); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo isArabic() ? 'فاتورة طلب #' : 'Invoice #'; ?><?php echo $order['order_number']; ?></title>
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <style>
        body { background: #525659; color: black; font-family: 'Cairo', 'Inter', sans-serif; padding: 20px; }
        .invoice-container { 
            max-width: 800px; 
            margin: 0 auto; 
            background: white; 
            padding: 40px; 
            box-shadow: 0 0 10px rgba(0,0,0,0.1); 
            min-height: 100vh;
        }
        .invoice-header { display: flex; justify-content: space-between; margin-bottom: 40px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .store-info h2 { margin: 0; color: var(--primary-color); }
        .invoice-title { text-align: right; }
        .invoice-details { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .box { width: 45%; }
        .box h3 { border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        th, td { border-bottom: 1px solid #eee; padding: 12px; text-align: <?php echo isArabic() ? 'right' : 'left'; ?>; }
        th { background-color: #f9f9f9; font-weight: bold; }
        .totals { margin-left: auto; width: 300px; }
        .total-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px solid #eee; }
        .final-total { font-weight: bold; font-size: 1.2em; border-top: 2px solid #000; border-bottom: none; }
        .footer { text-align: center; margin-top: 60px; color: #777; font-size: 0.9em; }
        
        @media print {
            body { background: white; padding: 0; }
            .invoice-container { box-shadow: none; padding: 0; margin: 0; width: 100%; max-width: 100%; min-height: auto; }
            .no-print { display: none !important; }
            .btn { display: none; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="max-width: 800px; margin: 0 auto 20px auto; text-align: right;">
        <button onclick="window.print()" class="btn btn-primary">
            🖨️ <?php echo isArabic() ? 'طباعة الفاتورة' : 'Print Invoice'; ?>
        </button>
        <button onclick="generatePDF()" class="btn btn-primary" style="margin-left: 10px;">
            📥 <?php echo isArabic() ? 'تحميل PDF' : 'Download PDF'; ?>
        </button>
        <a href="<?php echo url('admin/orders'); ?>" class="btn btn-outline" style="margin-left: 10px;">
            ❌ <?php echo isArabic() ? 'إغلاق' : 'Close'; ?>
        </a>
    </div>

    <div class="invoice-container" id="invoice">
        <!-- Header -->
        <div class="invoice-header">
            <div class="store-info">
                <?php $logo = getSetting('store_logo'); ?>
                <?php if ($logo): ?>
                    <img src="<?php echo getImageUrl($logo); ?>" alt="Logo" style="height: 60px; margin-bottom: 10px;">
                <?php else: ?>
                    <h2><?php echo isArabic() ? getSetting('store_name_ar') : getSetting('store_name_en'); ?></h2>
                <?php endif; ?>
                <div><?php echo getSetting('contact_address'); ?></div>
                <div><?php echo getSetting('contact_email'); ?></div>
                <div><?php echo getSetting('contact_phone'); ?></div>
            </div>
            <div class="invoice-title">
                <h1><?php echo isArabic() ? 'فاتورة' : 'INVOICE'; ?></h1>
                <div># <?php echo $order['order_number']; ?></div>
                <div><?php echo date('Y-m-d', strtotime($order['created_at'])); ?></div>
                <div>
                    <span style="font-weight: bold; padding: 2px 6px; border-radius: 4px; border: 1px solid #ddd; font-size: 0.8em;">
                        <?php echo strtoupper($order['status']); ?>
                    </span>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="invoice-details">
            <div class="box">
                <h3><?php echo isArabic() ? 'بيانات العميل' : 'Bill To'; ?></h3>
                <div><strong><?php echo htmlspecialchars($order['customer_name'] ?? 'Guest'); ?></strong></div>
                <div><?php echo htmlspecialchars($order['shipping_email']); ?></div>
                <div><?php echo htmlspecialchars($order['shipping_phone']); ?></div>
            </div>
            <div class="box">
                <h3><?php echo isArabic() ? 'عنوان الشحن' : 'Ship To'; ?></h3>
                <div><?php echo htmlspecialchars($order['shipping_name']); ?></div>
                <div><?php echo htmlspecialchars($order['shipping_address']); ?></div>
                <div><?php echo htmlspecialchars($order['shipping_city']); ?>, <?php echo htmlspecialchars($order['shipping_country']); ?></div>
            </div>
        </div>

        <!-- Items -->
        <table>
            <thead>
                <tr>
                    <th><?php echo isArabic() ? 'المنتج' : 'Item'; ?></th>
                    <th><?php echo isArabic() ? 'الكمية' : 'Qty'; ?></th>
                    <th><?php echo isArabic() ? 'السعر' : 'Price'; ?></th>
                    <th><?php echo isArabic() ? 'المجموع' : 'Total'; ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($order['items'] as $item): ?>
                    <tr>
                        <td>
                            <div><?php echo htmlspecialchars($item['product_name']); ?></div>
                            <?php if (!empty($item['variant_details'])): ?>
                                <small style="color: #666;"><?php echo htmlspecialchars($item['variant_details']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td><?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo number_format($item['subtotal'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="totals">
            <div class="total-row">
                <span><?php echo isArabic() ? 'المجموع الفرعي' : 'Subtotal'; ?></span>
                <span><?php echo number_format($order['total_amount'], 2); ?></span>
            </div>
            <div class="total-row">
                <span><?php echo isArabic() ? 'الشحن' : 'Shipping'; ?></span>
                <span>0.00</span>
            </div>
            <div class="total-row final-total">
                <span><?php echo isArabic() ? 'الإجمالي' : 'Total'; ?></span>
                <span><?php echo number_format($order['total_amount'], 2); ?> <?php _e('sar'); ?></span>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><?php echo isArabic() ? 'شكراً لتعاملكم معنا!' : 'Thank you for your business!'; ?></p>
        </div>
    </div>
    
    <script>
        function generatePDF() {
            const element = document.getElementById('invoice');
            const opt = {
                margin:       0.5,
                filename:     'invoice_<?php echo $order['order_number']; ?>.pdf',
                image:        { type: 'jpeg', quality: 0.98 },
                html2canvas:  { scale: 2 },
                jsPDF:        { unit: 'in', format: 'letter', orientation: 'portrait' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>
