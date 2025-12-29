<?php
/**
 * وظائف رفع الصور المساعدة
 * Upload Helper Functions
 */

/**
 * رفع صورة
 */
function uploadImage($file, $directory = 'products') {
    // التحقق من وجود الملف
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'message' => 'No file uploaded'];
    }
    
    // التحقق من الأخطاء
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Upload error: ' . $file['error']];
    }
    
    // التحقق من حجم الملف
    if ($file['size'] > MAX_IMAGE_SIZE) {
        return ['success' => false, 'message' => 'File size exceeds maximum allowed size'];
    }
    
    // التحقق من نوع الصورة
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
        return ['success' => false, 'message' => 'Invalid file type'];
    }
    
    // إنشاء اسم فريد للملف
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = uniqid() . '_' . time() . '.' . $extension;
    
    // المسار الكامل
    $uploadPath = UPLOAD_PATH . '/' . $directory;
    
    // إنشاء المجلد إذا لم يكن موجوداً
    if (!file_exists($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }
    
    $targetPath = $uploadPath . '/' . $fileName;
    
    // نقل الملف
    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        // ضغط الصورة (فقط إذا كان GD متاحاً)
        if (extension_loaded('gd')) {
            compressImage($targetPath, $targetPath, IMAGE_QUALITY);
        }
        
        return [
            'success' => true,
            'filename' => $fileName,
            'path' => $directory . '/' . $fileName
        ];
    } else {
        return ['success' => false, 'message' => 'Failed to move uploaded file'];
    }
}

/**
 * ضغط الصورة
 */
function compressImage($source, $destination, $quality) {
    $info = getimagesize($source);
    
    if ($info === false) {
        return false;
    }
    
    $mime = $info['mime'];
    
    switch ($mime) {
        case 'image/jpeg':
            $image = imagecreatefromjpeg($source);
            imagejpeg($image, $destination, $quality);
            break;
            
        case 'image/png':
            $image = imagecreatefrompng($source);
            // PNG uses compression level 0-9
            $pngQuality = floor(($quality / 100) * 9);
            imagepng($image, $destination, $pngQuality);
            break;
            
        case 'image/webp':
            $image = imagecreatefromwebp($source);
            imagewebp($image, $destination, $quality);
            break;
            
        default:
            return false;
    }
    
    imagedestroy($image);
    return true;
}

/**
 * حذف صورة
 */
function deleteImage($filename, $directory = 'products') {
    $path = UPLOAD_PATH . '/' . $directory . '/' . $filename;
    
    if (file_exists($path)) {
        return unlink($path);
    }
    
    return false;
}

/**
 * الحصول على رابط الصورة
 */
function getImageUrl($filename, $directory = '') {
    if (empty($filename)) {
        return asset('images/placeholder.jpg');
    }
    
    // إذا كان المسار يحتوي على مجلد مسبقاً (مثل products/image.jpg)
    if (strpos($filename, '/') !== false) {
        return APP_URL . '/uploads/' . $filename;
    }
    
    // إذا كان مجرد اسم ملف
    if (!empty($directory)) {
        return APP_URL . '/uploads/' . $directory . '/' . $filename;
    }
    
    return APP_URL . '/uploads/' . $filename;
}

/**
 * التحقق من وجود الصورة
 */
function imageExists($filename, $directory = 'products') {
    $path = UPLOAD_PATH . '/' . $directory . '/' . $filename;
    return file_exists($path);
}
