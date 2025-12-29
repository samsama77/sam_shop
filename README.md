# 👔 متجر الأزياء - Fashion Store

متجر إلكتروني احترافي للملابس مبني بـ PHP و MySQL مع تصميم عصري ودعم كامل للغة العربية والإنجليزية.

A professional online clothing store built with PHP and MySQL featuring modern design and full Arabic/English language support.

![PHP](https://img.shields.io/badge/PHP-7.4+-blue.svg)
![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)

## ✨ المميزات / Features

### 🎨 التصميم / Design
- ✅ تصميم عصري وأنيق مستوحى من أفضل متاجر الأزياء العالمية
- ✅ وضع ليلي/نهاري مع تأثيرات Neon في الوضع الليلي
- ✅ تأثيرات حركة سلسة (Smooth Animations)
- ✅ تصميم متجاوب (Responsive) لجميع الأجهزة
- ✅ بطاقات منتجات بتأثيرات Hover متقدمة

### 🌍 اللغات / Languages
- ✅ دعم كامل للعربية والإنجليزية
- ✅ تبديل سلس بين اللغات
- ✅ دعم RTL/LTR تلقائي
- ✅ خطوط احترافية لكل لغة

### 🛍️ المنتجات / Products
- ✅ عرض المنتجات مع صور عالية الجودة
- ✅ تصنيفات متعددة (رجالي، نسائي، أطفال، إكسسوارات)
- ✅ نظام المقاسات والألوان (Variants)
- ✅ البحث والفلترة المتقدمة
- ✅ ترتيب حسب السعر والأحدث والأكثر شهرة
- ✅ منتجات مشابهة ومميزة

### 🛒 السلة والطلبات / Cart & Orders
- ✅ إضافة/حذف/تحديث المنتجات
- ✅ دعم للمستخدمين المسجلين وغير المسجلين (Session)
- ✅ نظام طلبات كامل
- ✅ صفحة Checkout احترافية
- ✅ إدارة المخزون التلقائية

### 🔐 الأمان / Security
- ✅ CSRF Protection
- ✅ تشفير كلمات المرور (bcrypt)
- ✅ Prepared Statements (PDO)
- ✅ تنظيف المدخلات
- ✅ Session Management آمن

### ⚡ الأداء / Performance
- ✅ استعلامات محسّنة مع Indexes
- ✅ نمط Singleton لقاعدة البيانات
- ✅ Lazy Loading للصور
- ✅ Browser Caching
- ✅ ضغط الصور التلقائي

## 📁 البنية المعمارية / Architecture

```
my_pro/
│
├── public/                    # نقطة الدخول العامة
│   ├── index.php             # Entry Point
│   ├── .htaccess
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css     # CSS شامل مع Dark Mode
│   │   └── js/
│   │       └── main.js       # JavaScript رئيسي
│   └── uploads/
│       └── products/         # صور المنتجات
│
├── app/
│   ├── controllers/          # المتحكمات
│   │   ├── AuthController.php
│   │   ├── ProductController.php
│   │   ├── CartController.php
│   │   └── OrderController.php
│   │
│   ├── models/               # النماذج
│   │   ├── User.php
│   │   ├── Product.php
│   │   └── Order.php
│   │
│   ├── views/                # العروض
│   │   ├── layouts/
│   │   │   ├── header.php
│   │   │   └── footer.php
│   │   ├── home.php
│   │   ├── product/
│   │   ├── cart/
│   │   └── auth/
│   │
│   └── helpers/              # الوظائف المساعدة
│       ├── auth.php
│       ├── lang.php
│       └── upload.php
│
├── config/                   # الإعدادات
│   ├── config.php
│   └── database.php
│
├── routes/                   # التوجيه
│   └── web.php
│
├── lang/                     # ملفات اللغة
│   ├── ar.php
│   └── en.php
│
├── storage/                  # التخزين
│   └── logs/
│
├── database.sql              # قاعدة البيانات
├── .htaccess
└── README.md
```

## 🚀 التثبيت / Installation

### المتطلبات / Requirements
- PHP 7.4 أو أحدث
- MySQL 5.7 أو أحدث
- Apache مع mod_rewrite
- GD Library (لمعالجة الصور)

### خطوات التثبيت / Installation Steps

#### 1. استنساخ المشروع / Clone Project
```bash
# انسخ المشروع إلى مجلد htdocs
cd C:\xampp\htdocs
```

#### 2. إنشاء قاعدة البيانات / Create Database
```bash
# افتح phpMyAdmin
http://localhost/phpmyadmin

# أنشئ قاعدة بيانات جديدة
CREATE DATABASE fashion_store;

# استورد ملف database.sql
```

أو استخدم سطر الأوامر:
```bash
mysql -u root -p < database.sql
```

#### 3. تعديل الإعدادات / Configure Settings

عدّل ملف `config/config.php` إذا لزم الأمر:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'fashion_store');
define('DB_USER', 'root');
define('DB_PASS', '');
```

#### 4. ضبط الصلاحيات / Set Permissions

تأكد من أن المجلدات التالية قابلة للكتابة:
```bash
chmod -R 755 public/uploads
chmod -R 755 storage
```

في Windows (PowerShell):
```powershell
icacls "public\uploads" /grant Users:F /T
icacls "storage" /grant Users:F /T
```

#### 5. تشغيل المشروع / Run Project

افتح المتصفح وانتقل إلى:
```
http://localhost/my_pro/public
```

## 👤 بيانات الدخول التجريبية / Demo Credentials

### مستخدم عادي / Customer
- **Email:** ahmed@example.com
- **Password:** password123

### مسؤول / Admin
- **Email:** admin@example.com
- **Password:** password123

## 🎯 الاستخدام / Usage

### تبديل اللغة / Switch Language
انقر على زر اللغة في الرأس (Header)

### تبديل الثيم / Switch Theme
انقر على أيقونة الشمس/القمر في الرأس

### إضافة منتج للسلة / Add to Cart
1. تصفح المنتجات
2. اختر المنتج
3. اختر المقاس (إن وُجد)
4. انقر "إضافة للسلة"

### إتمام طلب / Complete Order
1. افتح السلة
2. انقر "إتمام الطلب"
3. املأ بيانات الشحن
4. اختر طريقة الدفع
5. أكد الطلب

## 🗂️ قاعدة البيانات / Database

### الجداول / Tables
- `users` - المستخدمون
- `categories` - التصنيفات
- `products` - المنتجات
- `product_images` - صور المنتجات
- `product_variants` - أشكال المنتجات (مقاسات/ألوان)
- `cart` - السلة
- `orders` - الطلبات
- `order_items` - تفاصيل الطلبات
- `reviews` - التقييمات
- `wishlist` - المفضلة

## 🎨 التخصيص / Customization

### تغيير الألوان / Change Colors
عدّل المتغيرات في `public/assets/css/style.css`:
```css
:root {
    --primary-color: #6366f1;
    --secondary-color: #ec4899;
    /* ... */
}
```

### إضافة لغة جديدة / Add New Language
1. أنشئ ملف في `lang/` (مثلاً `fr.php`)
2. انسخ محتوى `ar.php` أو `en.php`
3. ترجم النصوص
4. عدّل `helpers/lang.php` لإضافة اللغة

## 📝 TODO للمطور / Developer TODO

### 🔐 الأمان
- [ ] إضافة Rate Limiting
- [ ] تفعيل 2FA للمسؤولين
- [ ] تحسين Session Security
- [ ] إضافة reCAPTCHA للنماذج

### 🖼️ الصور
- [ ] تحسين نظام ضغط الصور
- [ ] إضافة دعم WebP
- [ ] استخدام CDN للصور

### 💳 الدفع
- [ ] ربط Stripe
- [ ] ربط PayPal
- [ ] ربط بوابات دفع محلية (Moyasar, Paymob)

### 🚀 الأداء
- [ ] إضافة Redis للـ Caching
- [ ] تحسين الاستعلامات المعقدة
- [ ] Lazy Loading للمنتجات
- [ ] إضافة Pagination AJAX

### 📱 المميزات
- [ ] لوحة تحكم للمسؤول
- [ ] نظام التقييمات الكامل
- [ ] نظام المفضلة
- [ ] تتبع الطلبات
- [ ] إشعارات البريد الإلكتروني
- [ ] نظام الكوبونات والخصومات

## 🐛 استكشاف الأخطاء / Troubleshooting

### خطأ 404 على جميع الصفحات
- تأكد من تفعيل `mod_rewrite` في Apache
- تحقق من ملف `.htaccess`

### الصور لا تظهر
- تحقق من صلاحيات مجلد `uploads`
- تأكد من وجود الصور في `public/uploads/products`

### خطأ في قاعدة البيانات
- تحقق من بيانات الاتصال في `config/config.php`
- تأكد من تشغيل MySQL
- تأكد من استيراد `database.sql`

## 📄 الترخيص / License

هذا المشروع مرخص تحت رخصة MIT - انظر ملف LICENSE للتفاصيل

This project is licensed under the MIT License - see LICENSE file for details

## 👨‍💻 المطور / Developer

تم تطويره بواسطة / Developed by: **Antigravity AI**

## 🙏 شكر خاص / Acknowledgments

- Google Fonts (Inter, Cairo)
- Emojis للأيقونات
- مجتمع PHP المفتوح المصدر

---

**ملاحظة:** هذا مشروع تعليمي/تجريبي. للاستخدام في الإنتاج، يُنصح بإضافة المزيد من الأمان والاختبارات.

**Note:** This is a demo/educational project. For production use, additional security and testing are recommended.
