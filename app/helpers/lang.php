<?php
/**
 * وظائف اللغة المساعدة
 * Language Helper Functions
 */

// تحميل ملف اللغة الحالي
$GLOBALS['lang_data'] = [];
loadLanguage($_SESSION['lang'] ?? DEFAULT_LANG);

/**
 * تحميل ملف اللغة
 */
function loadLanguage($lang) {
    $langFile = ROOT_PATH . '/lang/' . $lang . '.php';
    
    if (file_exists($langFile)) {
        $GLOBALS['lang_data'] = require $langFile;
        $_SESSION['lang'] = $lang;
        $_SESSION['lang_dir'] = ($lang === 'ar') ? 'rtl' : 'ltr';
    } else {
        // تحميل اللغة الافتراضية في حالة عدم وجود الملف
        $GLOBALS['lang_data'] = require ROOT_PATH . '/lang/' . DEFAULT_LANG . '.php';
    }
}

/**
 * الحصول على نص مترجم
 */
function __($key) {
    return $GLOBALS['lang_data'][$key] ?? $key;
}

/**
 * الحصول على نص مترجم مع طباعته
 */
function _e($key) {
    echo __($key);
}

/**
 * تبديل اللغة
 */
function switchLanguage($lang) {
    if (in_array($lang, ['ar', 'en'])) {
        loadLanguage($lang);
    }
}

/**
 * الحصول على اللغة الحالية
 */
function getCurrentLang() {
    return $_SESSION['lang'] ?? DEFAULT_LANG;
}

/**
 * الحصول على اتجاه اللغة الحالية
 */
function getLangDir() {
    return $_SESSION['lang_dir'] ?? 'rtl';
}

/**
 * التحقق من أن اللغة الحالية عربية
 */
function isArabic() {
    return getCurrentLang() === 'ar';
}

/**
 * الحصول على اسم بناءً على اللغة الحالية
 */
function localizedName($nameAr, $nameEn) {
    return isArabic() ? $nameAr : $nameEn;
}

/**
 * الحصول على عمود الاسم المناسب حسب اللغة
 */
function getNameColumn() {
    return isArabic() ? 'name_ar' : 'name_en';
}

/**
 * الحصول على عمود الوصف المناسب حسب اللغة
 */
function getDescColumn() {
    return isArabic() ? 'description_ar' : 'description_en';
}
