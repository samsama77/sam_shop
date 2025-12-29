-- ===================================
-- قاعدة بيانات متجر الملابس الإلكتروني
-- Fashion Store Database
-- ===================================

-- إنشاء قاعدة البيانات
CREATE DATABASE IF NOT EXISTS `fashion_store` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `fashion_store`;

-- ===================================
-- جدول المستخدمين / Users Table
-- ===================================
CREATE TABLE `users` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `address` TEXT DEFAULT NULL,
  `city` VARCHAR(50) DEFAULT NULL,
  `country` VARCHAR(50) DEFAULT NULL,
  `role` ENUM('customer', 'admin') DEFAULT 'customer',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_email` (`email`),
  INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول التصنيفات / Categories Table
-- ===================================
CREATE TABLE `categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name_ar` VARCHAR(100) NOT NULL,
  `name_en` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) NOT NULL UNIQUE,
  `image` VARCHAR(255) DEFAULT NULL,
  `parent_id` INT UNSIGNED DEFAULT NULL,
  `sort_order` INT DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_slug` (`slug`),
  INDEX `idx_parent` (`parent_id`),
  FOREIGN KEY (`parent_id`) REFERENCES `categories`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول المنتجات / Products Table
-- ===================================
CREATE TABLE `products` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category_id` INT UNSIGNED NOT NULL,
  `name_ar` VARCHAR(200) NOT NULL,
  `name_en` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(200) NOT NULL UNIQUE,
  `description_ar` TEXT,
  `description_en` TEXT,
  `base_price` DECIMAL(10, 2) NOT NULL,
  `discount_price` DECIMAL(10, 2) DEFAULT NULL,
  `main_image` VARCHAR(255) NOT NULL,
  `is_featured` TINYINT(1) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `stock_quantity` INT DEFAULT 0,
  `views_count` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_category` (`category_id`),
  INDEX `idx_slug` (`slug`),
  INDEX `idx_featured` (`is_featured`),
  INDEX `idx_active` (`is_active`),
  FULLTEXT INDEX `idx_search_ar` (`name_ar`, `description_ar`),
  FULLTEXT INDEX `idx_search_en` (`name_en`, `description_en`),
  FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول صور المنتجات / Product Images Table
-- ===================================
CREATE TABLE `product_images` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `image_path` VARCHAR(255) NOT NULL,
  `sort_order` INT DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_product` (`product_id`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول أشكال المنتجات / Product Variants Table
-- (الألوان والمقاسات)
-- ===================================
CREATE TABLE `product_variants` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `color_name_ar` VARCHAR(50) DEFAULT NULL,
  `color_name_en` VARCHAR(50) DEFAULT NULL,
  `color_code` VARCHAR(7) DEFAULT NULL,
  `size` VARCHAR(20) DEFAULT NULL,
  `additional_price` DECIMAL(10, 2) DEFAULT 0,
  `stock_quantity` INT DEFAULT 0,
  `sku` VARCHAR(100) UNIQUE,
  `is_active` TINYINT(1) DEFAULT 1,
  INDEX `idx_product` (`product_id`),
  INDEX `idx_sku` (`sku`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول السلة / Cart Table
-- ===================================
CREATE TABLE `cart` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED DEFAULT NULL,
  `session_id` VARCHAR(100) DEFAULT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `variant_id` INT UNSIGNED DEFAULT NULL,
  `quantity` INT NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_session` (`session_id`),
  INDEX `idx_product` (`product_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`variant_id`) REFERENCES `product_variants`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول الطلبات / Orders Table
-- ===================================
CREATE TABLE `orders` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `order_number` VARCHAR(50) NOT NULL UNIQUE,
  `total_amount` DECIMAL(10, 2) NOT NULL,
  `status` ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
  `payment_method` VARCHAR(50) DEFAULT NULL,
  `payment_status` ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
  `shipping_name` VARCHAR(100) NOT NULL,
  `shipping_email` VARCHAR(150) NOT NULL,
  `shipping_phone` VARCHAR(20) NOT NULL,
  `shipping_address` TEXT NOT NULL,
  `shipping_city` VARCHAR(50) NOT NULL,
  `shipping_country` VARCHAR(50) NOT NULL,
  `notes` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_user` (`user_id`),
  INDEX `idx_order_number` (`order_number`),
  INDEX `idx_status` (`status`),
  INDEX `idx_payment_status` (`payment_status`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول تفاصيل الطلبات / Order Items Table
-- ===================================
CREATE TABLE `order_items` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `order_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `variant_id` INT UNSIGNED DEFAULT NULL,
  `product_name` VARCHAR(200) NOT NULL,
  `variant_details` VARCHAR(100) DEFAULT NULL,
  `price` DECIMAL(10, 2) NOT NULL,
  `quantity` INT NOT NULL,
  `subtotal` DECIMAL(10, 2) NOT NULL,
  INDEX `idx_order` (`order_id`),
  FOREIGN KEY (`order_id`) REFERENCES `orders`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول التقييمات / Reviews Table
-- ===================================
CREATE TABLE `reviews` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `product_id` INT UNSIGNED NOT NULL,
  `user_id` INT UNSIGNED NOT NULL,
  `rating` TINYINT UNSIGNED NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `comment` TEXT,
  `is_approved` TINYINT(1) DEFAULT 0,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX `idx_product` (`product_id`),
  INDEX `idx_user` (`user_id`),
  INDEX `idx_approved` (`is_approved`),
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- جدول المفضلة / Wishlist Table
-- ===================================
CREATE TABLE `wishlist` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT UNSIGNED NOT NULL,
  `product_id` INT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_wishlist` (`user_id`, `product_id`),
  INDEX `idx_user` (`user_id`),
  INDEX `idx_product` (`product_id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`product_id`) REFERENCES `products`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===================================
-- بيانات تجريبية / Sample Data
-- ===================================

-- إنشاء مستخدم تجريبي (كلمة المرور: password123)
INSERT INTO `users` (`name`, `email`, `password`, `phone`, `city`, `country`, `role`) VALUES
('Ahmed Hassan', 'ahmed@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+966501234567', 'Riyadh', 'Saudi Arabia', 'customer'),
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+966501234568', 'Riyadh', 'Saudi Arabia', 'admin');

-- التصنيفات الرئيسية
INSERT INTO `categories` (`name_ar`, `name_en`, `slug`, `sort_order`) VALUES
('رجالي', 'Men', 'men', 1),
('نسائي', 'Women', 'women', 2),
('أطفال', 'Kids', 'kids', 3),
('إكسسوارات', 'Accessories', 'accessories', 4);

-- تصنيفات فرعية للرجالي
INSERT INTO `categories` (`name_ar`, `name_en`, `slug`, `parent_id`, `sort_order`) VALUES
('قمصان رجالية', 'Men Shirts', 'men-shirts', 1, 1),
('بناطيل رجالية', 'Men Pants', 'men-pants', 1, 2),
('جاكيتات رجالية', 'Men Jackets', 'men-jackets', 1, 3);

-- تصنيفات فرعية للنسائي
INSERT INTO `categories` (`name_ar`, `name_en`, `slug`, `parent_id`, `sort_order`) VALUES
('فساتين', 'Dresses', 'dresses', 2, 1),
('بلوزات', 'Blouses', 'blouses', 2, 2),
('تنانير', 'Skirts', 'skirts', 2, 3);

-- ===================================
-- منتجات تجريبية / Sample Products
-- ===================================

-- منتجات رجالية
INSERT INTO `products` (`category_id`, `name_ar`, `name_en`, `slug`, `description_ar`, `description_en`, `base_price`, `discount_price`, `main_image`, `is_featured`, `stock_quantity`) VALUES
(5, 'قميص كلاسيكي أبيض', 'Classic White Shirt', 'classic-white-shirt', 'قميص قطني فاخر بتصميم كلاسيكي مناسب لجميع المناسبات', 'Premium cotton shirt with classic design suitable for all occasions', 199.00, 149.00, 'shirt-white-1.jpg', 1, 50),
(5, 'قميص كاجوال أزرق', 'Casual Blue Shirt', 'casual-blue-shirt', 'قميص كاجوال عصري مريح للارتداء اليومي', 'Modern casual shirt comfortable for daily wear', 179.00, NULL, 'shirt-blue-1.jpg', 1, 40),
(6, 'بنطلون جينز أسود', 'Black Jeans Pants', 'black-jeans-pants', 'بنطلون جينز عالي الجودة بقصة عصرية', 'High quality jeans with modern cut', 249.00, 199.00, 'jeans-black-1.jpg', 1, 35),
(7, 'جاكيت جلد بني', 'Brown Leather Jacket', 'brown-leather-jacket', 'جاكيت جلد طبيعي فاخر', 'Premium natural leather jacket', 899.00, 799.00, 'jacket-brown-1.jpg', 1, 15);

-- منتجات نسائية
INSERT INTO `products` (`category_id`, `name_ar`, `name_en`, `slug`, `description_ar`, `description_en`, `base_price`, `discount_price`, `main_image`, `is_featured`, `stock_quantity`) VALUES
(8, 'فستان سهرة أنيق', 'Elegant Evening Dress', 'elegant-evening-dress', 'فستان سهرة راقي بتصميم عصري', 'Elegant evening dress with modern design', 599.00, 499.00, 'dress-elegant-1.jpg', 1, 20),
(8, 'فستان صيفي زهري', 'Floral Summer Dress', 'floral-summer-dress', 'فستان صيفي خفيف بنقشة زهور', 'Light summer dress with floral pattern', 329.00, NULL, 'dress-summer-1.jpg', 1, 30),
(9, 'بلوزة حريرية', 'Silk Blouse', 'silk-blouse', 'بلوزة حريرية فاخرة بألوان متعددة', 'Premium silk blouse in multiple colors', 279.00, 229.00, 'blouse-silk-1.jpg', 0, 25);

-- إضافة أشكال للمنتجات (ألوان ومقاسات)
INSERT INTO `product_variants` (`product_id`, `color_name_ar`, `color_name_en`, `color_code`, `size`, `stock_quantity`, `sku`) VALUES
-- قميص أبيض
(1, 'أبيض', 'White', '#FFFFFF', 'S', 10, 'SH-WH-S-001'),
(1, 'أبيض', 'White', '#FFFFFF', 'M', 15, 'SH-WH-M-001'),
(1, 'أبيض', 'White', '#FFFFFF', 'L', 15, 'SH-WH-L-001'),
(1, 'أبيض', 'White', '#FFFFFF', 'XL', 10, 'SH-WH-XL-001'),

-- قميص أزرق
(2, 'أزرق', 'Blue', '#4A90E2', 'S', 8, 'SH-BL-S-002'),
(2, 'أزرق', 'Blue', '#4A90E2', 'M', 12, 'SH-BL-M-002'),
(2, 'أزرق', 'Blue', '#4A90E2', 'L', 12, 'SH-BL-L-002'),
(2, 'أزرق', 'Blue', '#4A90E2', 'XL', 8, 'SH-BL-XL-002'),

-- جينز أسود
(3, 'أسود', 'Black', '#000000', '30', 7, 'JN-BK-30-003'),
(3, 'أسود', 'Black', '#000000', '32', 10, 'JN-BK-32-003'),
(3, 'أسود', 'Black', '#000000', '34', 10, 'JN-BK-34-003'),
(3, 'أسود', 'Black', '#000000', '36', 8, 'JN-BK-36-003'),

-- فستان سهرة (ألوان متعددة)
(5, 'أسود', 'Black', '#000000', 'S', 5, 'DR-BK-S-005'),
(5, 'أسود', 'Black', '#000000', 'M', 7, 'DR-BK-M-005'),
(5, 'أحمر', 'Red', '#E74C3C', 'S', 4, 'DR-RD-S-005'),
(5, 'أحمر', 'Red', '#E74C3C', 'M', 4, 'DR-RD-M-005');

-- ===================================
-- انتهى
-- ===================================
