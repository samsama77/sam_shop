<?php
/**
 * Settings Helper - مساعد الإعدادات
 */

/**
 * الحصول على قيمة إعداد معين
 * 
 * @param string $key مفتاح الإعداد
 * @param mixed $default القيمة الافتراضية
 * @return mixed
 */
function getSetting($key, $default = null) {
    static $settings = null;
    
    if ($settings === null) {
        $db = Database::getInstance()->getConnection();
        try {
            $stmt = $db->query("SELECT `key`, `value` FROM settings");
            $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (PDOException $e) {
            $settings = [];
        }
    }
    
    return $settings[$key] ?? $default;
}

/**
 * تحديث إعداد معين
 * 
 * @param string $key مفتاح الإعداد
 * @param mixed $value القيمة
 * @return bool
 */
function updateSetting($key, $value) {
    $db = Database::getInstance()->getConnection();
    try {
        $stmt = $db->prepare("INSERT INTO settings (`key`, `value`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `value` = ?");
        return $stmt->execute([$key, $value, $value]);
    } catch (PDOException $e) {
        return false;
    }
}
