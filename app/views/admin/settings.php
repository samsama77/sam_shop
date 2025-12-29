<?php
/**
 * صفحة إعدادات المتجر
 * Store Settings Page
 */

if (!isAdmin()) {
    redirect('');
    exit;
}

$pageTitle = isArabic() ? 'إعدادات المتجر' : 'Store Settings';
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 4) 0;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: calc(var(--spacing-unit) * 4);">
        <h1 style="font-size: 2.5rem; color: var(--primary-color);">
            ⚙️ <?php echo isArabic() ? 'إعدادات المتجر' : 'Store Settings'; ?>
        </h1>
        <a href="<?php echo url('admin'); ?>" class="btn btn-outline">
            ← <?php echo isArabic() ? 'العودة للرئيسية' : 'Back to Dashboard'; ?>
        </a>
    </div>
    
    <?php if (isset($_SESSION['success'])): ?>
        <div style="background-color: var(--success-color); color: white; padding: calc(var(--spacing-unit) * 2); border-radius: 8px; margin-bottom: calc(var(--spacing-unit) * 3);">
            ✓ <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        <div style="background-color: var(--danger-color); color: white; padding: calc(var(--spacing-unit) * 2); border-radius: 8px; margin-bottom: calc(var(--spacing-unit) * 3);">
            ❌ <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo url('admin/save-settings'); ?>" enctype="multipart/form-data" style="
        background-color: var(--bg-secondary);
        padding: calc(var(--spacing-unit) * 4);
        border-radius: 16px;
        max-width: 800px;
    ">
        <?php echo csrfField(); ?>
        
        <h3 style="margin-bottom: calc(var(--spacing-unit) * 3);"><?php echo isArabic() ? 'المعلومات الأساسية' : 'Basic Information'; ?></h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: calc(var(--spacing-unit) * 3);">
            <!-- Store Name Arabic -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'اسم المتجر بالعربية' : 'Store Name (Arabic)'; ?></label>
                <input type="text" name="store_name_ar" class="form-input" value="<?php echo htmlspecialchars($settings['store_name_ar'] ?? ''); ?>">
            </div>
            
            <!-- Store Name English -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'اسم المتجر بالإنجليزية' : 'Store Name (English)'; ?></label>
                <input type="text" name="store_name_en" class="form-input" value="<?php echo htmlspecialchars($settings['store_name_en'] ?? ''); ?>">
            </div>
        </div>

        <!-- Store Logo -->
        <div class="form-group" style="margin-top: calc(var(--spacing-unit) * 3);">
            <label class="form-label"><?php echo isArabic() ? 'شعار المتجر' : 'Store Logo'; ?></label>
            <?php if (!empty($settings['store_logo'])): ?>
                <div style="margin-bottom: 10px;">
                    <img src="<?php echo getImageUrl($settings['store_logo']); ?>" alt="Current Logo" style="max-height: 100px; border-radius: 8px; border: 1px solid var(--border-color);">
                </div>
            <?php endif; ?>
            <input type="file" name="store_logo" class="form-input" accept="image/*">
        </div>

        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: calc(var(--spacing-unit) * 4) 0;">

        <h3 style="margin-bottom: calc(var(--spacing-unit) * 3);"><?php echo isArabic() ? 'معلومات التواصل' : 'Contact Information'; ?></h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: calc(var(--spacing-unit) * 3);">
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'البريد الإلكتروني' : 'Email Address'; ?></label>
                <input type="email" name="contact_email" class="form-input" value="<?php echo htmlspecialchars($settings['contact_email'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'رقم الهاتف' : 'Phone Number'; ?></label>
                <input type="text" name="contact_phone" class="form-input" value="<?php echo htmlspecialchars($settings['contact_phone'] ?? ''); ?>">
            </div>
        </div>

        <div class="form-group" style="margin-top: calc(var(--spacing-unit) * 3);">
            <label class="form-label"><?php echo isArabic() ? 'العنوان' : 'Address'; ?></label>
            <textarea name="contact_address" class="form-textarea" rows="2"><?php echo htmlspecialchars($settings['contact_address'] ?? ''); ?></textarea>
        </div>

        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: calc(var(--spacing-unit) * 4) 0;">

        <h3 style="margin-bottom: calc(var(--spacing-unit) * 3);"><?php echo isArabic() ? 'روابط التواصل الاجتماعي' : 'Social Media Links'; ?></h3>
        
        <div class="form-group">
            <label class="form-label">Facebook</label>
            <input type="url" name="facebook_url" class="form-input" value="<?php echo htmlspecialchars($settings['facebook_url'] ?? ''); ?>">
        </div>

        <div class="form-group" style="margin-top: calc(var(--spacing-unit) * 2);">
            <label class="form-label">Twitter / X</label>
            <input type="url" name="twitter_url" class="form-input" value="<?php echo htmlspecialchars($settings['twitter_url'] ?? ''); ?>">
        </div>

        <div class="form-group" style="margin-top: calc(var(--spacing-unit) * 2);">
            <label class="form-label">Instagram</label>
            <input type="url" name="instagram_url" class="form-input" value="<?php echo htmlspecialchars($settings['instagram_url'] ?? ''); ?>">
        </div>

        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: calc(var(--spacing-unit) * 4) 0;">

        <h3 style="margin-bottom: calc(var(--spacing-unit) * 3);"><?php echo isArabic() ? 'تخصيص المظهر' : 'Theme Customization'; ?></h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: calc(var(--spacing-unit) * 3);">
            <!-- Primary Color -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'اللون الرئيسي' : 'Primary Color'; ?></label>
                <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="primary_color" value="<?php echo htmlspecialchars($settings['primary_color']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['primary_color']); ?>" class="form-input" readonly>
                </div>
            </div>

            <!-- Secondary Color -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'اللون الثانوي' : 'Secondary Color'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="secondary_color" value="<?php echo htmlspecialchars($settings['secondary_color']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['secondary_color']); ?>" class="form-input" readonly>
                </div>
            </div>

            <!-- Background Primary -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'لون الخلفية الرئيسي' : 'Main Background'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="bg_primary" value="<?php echo htmlspecialchars($settings['bg_primary']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['bg_primary']); ?>" class="form-input" readonly>
                </div>
            </div>

             <!-- Background Secondary (Cards) -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'لون خلفية الكروت' : 'Cards Background'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="bg_secondary" value="<?php echo htmlspecialchars($settings['bg_secondary']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['bg_secondary']); ?>" class="form-input" readonly>
                </div>
            </div>
            
            <!-- Text Color -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'لون النص الرئيسي' : 'Main Text Color'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="text_primary" value="<?php echo htmlspecialchars($settings['text_primary']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['text_primary']); ?>" class="form-input" readonly>
                </div>
            </div>
        </div>
        
        <div style="margin-top: calc(var(--spacing-unit) * 2); background-color: var(--bg-tertiary); padding: calc(var(--spacing-unit) * 2); border-radius: 8px;">
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">
                ℹ️ <?php echo isArabic() ? 'هذه الألوان ستطبق عند تفعيل الوضع النهاري (Light Mode).' : 'These colors apply when Light Mode is active.'; ?>
            </p>
        </div>

        <hr style="border: 0; border-top: 1px solid var(--border-color); margin: calc(var(--spacing-unit) * 4) 0;">

        <h3 style="margin-bottom: calc(var(--spacing-unit) * 3);">
            🌙 <?php echo isArabic() ? 'تخصيص الوضع الليلي' : 'Dark Mode Customization'; ?>
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: calc(var(--spacing-unit) * 3);">
            <!-- Primary Color -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'اللون الرئيسي' : 'Primary Color'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="dark_primary_color" value="<?php echo htmlspecialchars($settings['dark_primary_color']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['dark_primary_color']); ?>" class="form-input" readonly>
                </div>
            </div>

            <!-- Secondary Color -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'اللون الثانوي' : 'Secondary Color'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="dark_secondary_color" value="<?php echo htmlspecialchars($settings['dark_secondary_color']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['dark_secondary_color']); ?>" class="form-input" readonly>
                </div>
            </div>

            <!-- Background Primary -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'لون الخلفية الرئيسي' : 'Main Background'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="dark_bg_primary" value="<?php echo htmlspecialchars($settings['dark_bg_primary']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['dark_bg_primary']); ?>" class="form-input" readonly>
                </div>
            </div>

             <!-- Background Secondary (Cards) -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'لون خلفية الكروت' : 'Cards Background'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="dark_bg_secondary" value="<?php echo htmlspecialchars($settings['dark_bg_secondary']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['dark_bg_secondary']); ?>" class="form-input" readonly>
                </div>
            </div>
            
            <!-- Text Color -->
            <div class="form-group">
                <label class="form-label"><?php echo isArabic() ? 'لون النص الرئيسي' : 'Main Text Color'; ?></label>
                 <div style="display: flex; gap: 10px; align-items: center;">
                    <input type="color" name="dark_text_primary" value="<?php echo htmlspecialchars($settings['dark_text_primary']); ?>" style="height: 40px; padding: 2px; width: 60px;">
                    <input type="text" value="<?php echo htmlspecialchars($settings['dark_text_primary']); ?>" class="form-input" readonly>
                </div>
            </div>
        </div>

        <div style="margin-top: calc(var(--spacing-unit) * 2); background-color: var(--bg-tertiary); padding: calc(var(--spacing-unit) * 2); border-radius: 8px;">
            <p style="margin: 0; color: var(--text-secondary); font-size: 0.9rem;">
                ℹ️ <?php echo isArabic() ? 'هذه الألوان ستطبق عند تفعيل الوضع الليلي (Dark Mode).' : 'These colors apply when Dark Mode is active.'; ?>
            </p>
        </div>
        
        <div style="display: flex; gap: calc(var(--spacing-unit) * 2); margin-top: calc(var(--spacing-unit) * 4);">
            <button type="submit" class="btn btn-primary">
                ✓ <?php echo isArabic() ? 'حفظ الإعدادات' : 'Save Settings'; ?>
            </button>
            <a href="<?php echo url('admin'); ?>" class="btn btn-outline">
                <?php echo isArabic() ? 'إلغاء' : 'Cancel'; ?>
            </a>
        </div>
    </form>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
