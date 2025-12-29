<?php
/**
 * صفحة التسجيل
 * Register Page
 */

$pageTitle = __('register');
require_once APP_PATH . '/views/layouts/header.php';
?>

<div class="container" style="padding: calc(var(--spacing-unit) * 6) 0;">
    <div style="max-width: 450px; margin: 0 auto;">
        <div style="
            background-color: var(--bg-primary);
            padding: calc(var(--spacing-unit) * 4);
            border-radius: 16px;
            box-shadow: var(--shadow-xl);
        ">
            <h1 style="
                font-size: 2rem;
                text-align: center;
                margin-bottom: calc(var(--spacing-unit) * 3);
                color: var(--primary-color);
            ">
                <?php _e('register'); ?>
            </h1>
            
            <?php if (!empty($error)): ?>
                <div style="
                    background-color: #fee;
                    color: var(--danger-color);
                    padding: calc(var(--spacing-unit) * 2);
                    border-radius: 8px;
                    margin-bottom: calc(var(--spacing-unit) * 3);
                    border: 2px solid var(--danger-color);
                ">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="<?php echo url('register'); ?>" data-validate>
                <?php echo csrfField(); ?>
                
                <div class="form-group">
                    <label class="form-label" for="name"><?php _e('name'); ?></label>
                    <input 
                        type="text" 
                        id="name" 
                        name="name" 
                        class="form-input" 
                        required
                        value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email"><?php _e('email'); ?></label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        required
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="phone"><?php _e('phone'); ?></label>
                    <input 
                        type="tel" 
                        id="phone" 
                        name="phone" 
                        class="form-input"
                        value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                    >
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password"><?php _e('password'); ?></label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        required
                        minlength="8"
                    >
                    <small style="color: var(--text-secondary); font-size: 0.875rem;">
                        <?php _e('password_min_length'); ?>
                    </small>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="confirm_password"><?php _e('confirm_password'); ?></label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        class="form-input" 
                        required
                    >
                </div>
                
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: calc(var(--spacing-unit) * 2);">
                    <?php _e('register'); ?>
                </button>
            </form>
            
            <div style="
                text-align: center;
                margin-top: calc(var(--spacing-unit) * 3);
                padding-top: calc(var(--spacing-unit) * 3);
                border-top: 1px solid var(--border-color);
            ">
                <p style="color: var(--text-secondary);">
                    <?php echo isArabic() ? 'لديك حساب بالفعل؟' : 'Already have an account?'; ?>
                    <a href="<?php echo url('login'); ?>" style="color: var(--primary-color); font-weight: 600;">
                        <?php _e('login'); ?>
                    </a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require_once APP_PATH . '/views/layouts/footer.php'; ?>
