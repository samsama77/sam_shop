<?php
/**
 * صفحة اختبار بسيطة
 * Simple Test Page
 */

echo "<h1>✅ الموقع يعمل بنجاح!</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>الوقت الحالي: " . date('Y-m-d H:i:s') . "</p>";

// اختبار الاتصال بقاعدة البيانات
try {
    $pdo = new PDO('mysql:host=localhost;dbname=fashion_store', 'root', '');
    echo "<p>✅ الاتصال بقاعدة البيانات ناجح!</p>";
} catch (PDOException $e) {
    echo "<p>❌ خطأ في الاتصال بقاعدة البيانات: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<h2>الروابط للاختبار:</h2>";
echo "<ul>";
echo "<li><a href='" . $_SERVER['REQUEST_URI'] . "'>الصفحة الرئيسية</a></li>";
echo "<li><a href='products'>المنتجات</a></li>";
echo "<li><a href='login'>تسجيل الدخول</a></li>";
echo "</ul>";
