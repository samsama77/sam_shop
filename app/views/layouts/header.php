<!DOCTYPE html>
<html lang="<?php echo getCurrentLang(); ?>" dir="<?php echo getLangDir(); ?>" data-theme="<?php echo $_SESSION['theme'] ?? 'light'; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?><?php echo isArabic() ? getSetting('store_name_ar', 'متجر الأزياء') : getSetting('store_name_en', 'Fashion Store'); ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="<?php echo isset($pageDescription) ? $pageDescription : (isArabic() ? getSetting('store_name_ar') : getSetting('store_name_en')); ?>">
    <meta name="keywords" content="fashion, clothing, online store, ملابس, أزياء">
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <!-- Main CSS -->
    <link rel="stylesheet" href="<?php echo asset('css/style.css'); ?>">
    
    <?php if (isset($additionalCSS)): ?>
        <?php foreach ($additionalCSS as $css): ?>
            <link rel="stylesheet" href="<?php echo asset('css/' . $css); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Dynamic Theme Colors -->
    <style>
        :root {
            <?php if ($p = getSetting('primary_color')): ?>--primary-color: <?php echo $p; ?>;<?php endif; ?>
            <?php if ($s = getSetting('secondary_color')): ?>--secondary-color: <?php echo $s; ?>;<?php endif; ?>
            <?php if ($bp = getSetting('bg_primary')): ?>--bg-primary: <?php echo $bp; ?>;<?php endif; ?>
            <?php if ($bs = getSetting('bg_secondary')): ?>--bg-secondary: <?php echo $bs; ?>;<?php endif; ?>
            <?php if ($tp = getSetting('text_primary')): ?>--text-primary: <?php echo $tp; ?>;<?php endif; ?>
        }
        
        [data-theme="dark"] {
            <?php if ($dp = getSetting('dark_primary_color')): ?>--primary-color: <?php echo $dp; ?>;<?php endif; ?>
            <?php if ($ds = getSetting('dark_secondary_color')): ?>--secondary-color: <?php echo $ds; ?>;<?php endif; ?>
            <?php if ($dbp = getSetting('dark_bg_primary')): ?>--bg-primary: <?php echo $dbp; ?>;<?php endif; ?>
            <?php if ($dbs = getSetting('dark_bg_secondary')): ?>--bg-secondary: <?php echo $dbs; ?>;<?php endif; ?>
            <?php if ($dtp = getSetting('dark_text_primary')): ?>--text-primary: <?php echo $dtp; ?>;<?php endif; ?>
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-container container">
            <!-- Logo -->
            <a href="<?php echo url(''); ?>" class="logo" style="display: flex; align-items: center; gap: 10px;">
                <?php 
                $storeLogo = getSetting('store_logo');
                if ($storeLogo): 
                ?>
                    <img src="<?php echo getImageUrl($storeLogo); ?>" alt="Logo" style="height: 40px; width: auto;">
                <?php else: ?>
                    <span style="font-size: 24px;">👔</span>
                <?php endif; ?>
                
                <span><?php echo isArabic() ? getSetting('store_name_ar', 'متجر الأزياء') : getSetting('store_name_en', 'Fashion Store'); ?></span>
            </a>
            
            <!-- Navigation -->
            <nav class="nav">
                <ul class="nav-links">
                    <li><a href="<?php echo url(''); ?>" class="nav-link"><?php _e('home'); ?></a></li>
                    <li><a href="<?php echo url('products'); ?>" class="nav-link"><?php _e('shop'); ?></a></li>
                    <li><a href="<?php echo url('products?category=1'); ?>" class="nav-link"><?php _e('men'); ?></a></li>
                    <li><a href="<?php echo url('products?category=2'); ?>" class="nav-link"><?php _e('women'); ?></a></li>
                    <li><a href="<?php echo url('products?category=3'); ?>" class="nav-link"><?php _e('kids'); ?></a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="<?php echo url('admin'); ?>" class="nav-link" style="color: var(--primary-color); font-weight: 700;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="display: inline-block; vertical-align: middle; margin-inline-end: 4px;">
                                <rect x="3" y="3" width="7" height="7"></rect>
                                <rect x="14" y="3" width="7" height="7"></rect>
                                <rect x="14" y="14" width="7" height="7"></rect>
                                <rect x="3" y="14" width="7" height="7"></rect>
                            </svg>
                            <?php echo isArabic() ? 'لوحة التحكم' : 'Dashboard'; ?>
                        </a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            
            <!-- Header Actions -->
            <div class="header-actions">
                <!-- Theme Toggle -->
                <button class="icon-btn" id="theme-toggle" aria-label="Toggle theme">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <?php if (($_SESSION['theme'] ?? 'light') === 'dark'): ?>
                            <!-- Sun Icon -->
                            <circle cx="12" cy="12" r="5"></circle>
                            <line x1="12" y1="1" x2="12" y2="3"></line>
                            <line x1="12" y1="21" x2="12" y2="23"></line>
                            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                            <line x1="1" y1="12" x2="3" y2="12"></line>
                            <line x1="21" y1="12" x2="23" y2="12"></line>
                            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                        <?php else: ?>
                            <!-- Moon Icon -->
                            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                        <?php endif; ?>
                    </svg>
                </button>
                
                <!-- Language Toggle -->
                <button class="icon-btn" id="lang-toggle" aria-label="Toggle language">
                    <span style="font-weight: 600; font-size: 0.875rem;"><?php echo getCurrentLang() === 'ar' ? 'EN' : 'عربي'; ?></span>
                </button>
                
                <!-- Wishlist -->
                <a href="<?php echo url('wishlist'); ?>" class="icon-btn" aria-label="Wishlist">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                    </svg>
                </a>
                
                <!-- Cart -->
                <a href="<?php echo url('cart'); ?>" class="icon-btn" aria-label="Cart">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                    <?php
                    // عرض عدد المنتجات في السلة
                    try {
                        require_once APP_PATH . '/controllers/CartController.php';
                        $cartController = new CartController();
                        $cartCount = $cartController->count();
                        if ($cartCount > 0):
                    ?>
                        <span class="cart-badge"><?php echo $cartCount; ?></span>
                    <?php endif; } catch (Exception $e) {} ?>
                </a>
                
                <!-- User Account -->
                <?php if (isLoggedIn()): ?>
                    <a href="<?php echo url('account'); ?>" class="icon-btn" aria-label="Account">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                            <circle cx="12" cy="7" r="4"></circle>
                        </svg>
                    </a>
                    <a href="<?php echo url('logout'); ?>" class="btn btn-outline" style="padding: 8px 16px; font-size: 0.875rem;">
                        <?php _e('logout'); ?>
                    </a>
                <?php else: ?>
                    <a href="<?php echo url('login'); ?>" class="btn btn-primary" style="padding: 8px 16px; font-size: 0.875rem;">
                        <?php _e('login'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </header>
    
    <!-- Main Content -->
    <main class="main-content">
