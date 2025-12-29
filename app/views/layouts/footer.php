    </main>
    <!-- End Main Content -->
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <!-- About Section -->
                <div class="footer-section">
                    <h3><?php _e('about_us'); ?></h3>
                    <p style="color: var(--text-secondary); line-height: 1.8;">
                        <?php echo isArabic() ? 
                            'متجر الأزياء هو وجهتك المثالية للحصول على أحدث صيحات الموضة والملابس العصرية بأفضل الأسعار.' :
                            'Fashion Store is your ideal destination for the latest fashion trends and modern clothing at the best prices.'; ?>
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div class="footer-section">
                    <h3><?php echo isArabic() ? 'روابط سريعة' : 'Quick Links'; ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo url('products'); ?>"><?php _e('shop'); ?></a></li>
                        <li><a href="<?php echo url('products?sort=newest'); ?>"><?php _e('new_arrivals'); ?></a></li>
                        <li><a href="<?php echo url('products?sort=popular'); ?>"><?php _e('best_sellers'); ?></a></li>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="<?php echo url('orders'); ?>"><?php _e('orders'); ?></a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <!-- Customer Service -->
                <div class="footer-section">
                    <h3><?php echo isArabic() ? 'خدمة العملاء' : 'Customer Service'; ?></h3>
                    <ul class="footer-links">
                        <li><a href="<?php echo url('contact'); ?>"><?php _e('contact_us'); ?></a></li>
                        <li><a href="<?php echo url('terms'); ?>"><?php _e('terms'); ?></a></li>
                        <li><a href="<?php echo url('privacy'); ?>"><?php _e('privacy'); ?></a></li>
                        <li><a href="<?php echo url('faq'); ?>"><?php echo isArabic() ? 'الأسئلة الشائعة' : 'FAQ'; ?></a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div class="footer-section">
                    <h3><?php echo isArabic() ? 'تواصل معنا' : 'Contact Us'; ?></h3>
                    <ul class="footer-links">
                        <?php if ($email = getSetting('contact_email', 'san288204@gmail.com')): ?>
                            <li>📧 <?php echo htmlspecialchars($email); ?></li>
                        <?php endif; ?>
                        
                        <?php if ($phone = getSetting('contact_phone', '+967 776 408 901')): ?>
                            <li>📱 <span dir="ltr"><?php echo htmlspecialchars($phone); ?></span></li>
                        <?php endif; ?>
                        
                        <?php if ($address = getSetting('contact_address', 'صنعاء، الجمهورية اليمنية')): ?>
                            <li>📍 <?php echo htmlspecialchars($address); ?></li>
                        <?php endif; ?>
                    </ul>
                    <div style="margin-top: calc(var(--spacing-unit) * 2); display: flex; gap: calc(var(--spacing-unit) * 2);">
                        <?php if ($fb = getSetting('facebook_url', '#')): ?>
                            <a href="<?php echo htmlspecialchars($fb); ?>" target="_blank" style="font-size: 1.5rem;" aria-label="Facebook">📘</a>
                        <?php endif; ?>
                        
                        <?php if ($insta = getSetting('instagram_url', '#')): ?>
                            <a href="<?php echo htmlspecialchars($insta); ?>" target="_blank" style="font-size: 1.5rem;" aria-label="Instagram">📷</a>
                        <?php endif; ?>
                        
                        <?php if ($tw = getSetting('twitter_url', '#')): ?>
                            <a href="<?php echo htmlspecialchars($tw); ?>" target="_blank" style="font-size: 1.5rem;" aria-label="Twitter">🐦</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo isArabic() ? getSetting('store_name_ar', 'متجر الأزياء') : getSetting('store_name_en', 'Fashion Store'); ?>. <?php _e('all_rights_reserved'); ?></p>
            </div>
        </div>
    </footer>
    
    <!-- JavaScript -->
    <script src="<?php echo asset('js/main.js'); ?>"></script>
    
    <?php if (isset($additionalJS)): ?>
        <?php foreach ($additionalJS as $js): ?>
            <script src="<?php echo asset('js/' . $js); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Show session messages -->
    <?php if (isset($_SESSION['cart_message'])): ?>
        <script>
            showNotification('<?php echo htmlspecialchars($_SESSION['cart_message']); ?>', 'success');
        </script>
        <?php unset($_SESSION['cart_message']); ?>
    <?php endif; ?>
</body>
</html>
