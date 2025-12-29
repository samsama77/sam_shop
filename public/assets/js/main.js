/**
 * متجر الأزياء - JavaScript الرئيسي
 * Fashion Store - Main JavaScript
 */

// ============================================
// THEME TOGGLE - تبديل الثيم
// ============================================

function initTheme() {
    // تحميل الثيم المحفوظ
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    
    const themeToggle = document.getElementById('theme-toggle');
    if (themeToggle) {
        updateThemeIcon(savedTheme);
        
        themeToggle.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            
            // إرسال للخادم
            fetch(`/my_pro/public/theme/${newTheme}`)
                .catch(err => console.log(err));
        });
    }
}

function updateThemeIcon(theme) {
    const icon = document.querySelector('#theme-toggle i');
    if (icon) {
        icon.className = theme === 'dark' ? '🌞' : '🌙';
        icon.textContent = theme === 'dark' ? '🌞' : '🌙';
    }
}

// ============================================
// LANGUAGE TOGGLE - تبديل اللغة
// ============================================

function initLanguage() {
    const langToggle = document.getElementById('lang-toggle');
    if (langToggle) {
        langToggle.addEventListener('click', () => {
            const currentLang = document.documentElement.getAttribute('lang') || 'ar';
            const newLang = currentLang === 'ar' ? 'en' : 'ar';
            
            window.location.href = `/my_pro/public/lang/${newLang}`;
        });
    }
}

// ============================================
// CART FUNCTIONALITY - وظائف السلة
// ============================================

function addToCart(productId, variantId = null, quantity = 1) {
    const formData = new FormData();
    formData.append('product_id', productId);
    if (variantId) formData.append('variant_id', variantId);
    formData.append('quantity', quantity);
    
    fetch('/my_pro/public/cart/add', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showNotification(data.message || 'تم إضافة المنتج للسلة', 'success');
            updateCartCount();
        } else {
            showNotification(data.message || 'حدث خطأ', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('حدث خطأ في الاتصال', 'error');
    });
}

function updateCartCount() {
    // يمكن تحسينها بطلب AJAX للحصول على عدد العناصر
    location.reload();
}

// ============================================
// NOTIFICATIONS - الإشعارات
// ============================================

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        background-color: ${type === 'success' ? '#10b981' : type === 'error' ? '#ef4444' : '#6366f1'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3);
        z-index: 10000;
        animation: slideIn 0.3s ease-out;
        max-width: 400px;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease-out';
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// إضافة أنماط الحركة
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
    
    [dir="rtl"] .notification {
        right: auto !important;
        left: 20px !important;
    }
    
    [dir="rtl"] @keyframes slideIn {
        from {
            transform: translateX(-400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    [dir="rtl"] @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(-400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// ============================================
// SMOOTH SCROLL - التمرير السلس
// ============================================

function initSmoothScroll() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// ============================================
// PRODUCT IMAGE GALLERY - معرض صور المنتج
// ============================================

function initProductGallery() {
    const thumbnails = document.querySelectorAll('.product-thumbnail');
    const mainImage = document.getElementById('main-product-image');
    
    thumbnails.forEach(thumb => {
        thumb.addEventListener('click', function() {
            if (mainImage) {
                mainImage.src = this.dataset.image;
                
                // تحديث الصورة النشطة
                thumbnails.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            }
        });
    });
}

// ============================================
// VARIANT SELECTOR - اختيار الشكل
// ============================================

function initVariantSelector() {
    const sizeButtons = document.querySelectorAll('.size-btn');
    const colorButtons = document.querySelectorAll('.color-btn');
    const variantInput = document.getElementById('variant-id');
    const priceDisplay = document.getElementById('product-price');
    
    sizeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            sizeButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            if (variantInput) {
                variantInput.value = this.dataset.variantId;
            }
            
            if (priceDisplay && this.dataset.price) {
                priceDisplay.textContent = this.dataset.price;
            }
        });
    });
    
    colorButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            colorButtons.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            if (variantInput) {
                variantInput.value = this.dataset.variantId;
            }
        });
    });
}

// ============================================
// SEARCH FUNCTIONALITY - وظيفة البحث
// ============================================

function initSearch() {
    const searchForm = document.getElementById('search-form');
    const searchInput = document.getElementById('search-input');
    
    if (searchForm) {
        searchForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const query = searchInput.value.trim();
            if (query) {
                window.location.href = `/my_pro/public/products?search=${encodeURIComponent(query)}`;
            }
        });
    }
}

// ============================================
// LAZY LOADING IMAGES - تحميل الصور الكسول
// ============================================

function initLazyLoading() {
    const images = document.querySelectorAll('img[data-src]');
    
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.removeAttribute('data-src');
                observer.unobserve(img);
            }
        });
    });
    
    images.forEach(img => imageObserver.observe(img));
}

// ============================================
// FORM VALIDATION - التحقق من النماذج
// ============================================

function initFormValidation() {
    const forms = document.querySelectorAll('form[data-validate]');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            const requiredFields = form.querySelectorAll('[required]');
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('error');
                    showNotification(`${field.name || 'حقل'} مطلوب`, 'error');
                } else {
                    field.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    });
}

// ============================================
// INITIALIZE ALL - تهيئة كل شيء
// ============================================

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initLanguage();
    initSmoothScroll();
    initProductGallery();
    initVariantSelector();
    initSearch();
    initLazyLoading();
    initFormValidation();
    
    // إظهار الرسائل المحفوظة
    const savedMessage = sessionStorage.getItem('notification');
    if (savedMessage) {
        showNotification(savedMessage, 'success');
        sessionStorage.removeItem('notification');
    }
});

// ============================================
// EXPOSE FUNCTIONS GLOBALLY
// ============================================

window.addToCart = addToCart;
window.showNotification = showNotification;
