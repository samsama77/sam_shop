<?php
/**
 * نموذج المستخدم
 * User Model
 */

class User {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * إنشاء مستخدم جديد
     */
    public function create($data) {
        try {
            // التحقق من عدم وجود البريد الإلكتروني
            if ($this->emailExists($data['email'])) {
                return ['success' => false, 'message' => __('email_exists')];
            }
            
            // تشفير كلمة المرور
            $hashedPassword = hashPassword($data['password']);
            
            $sql = "INSERT INTO users (name, email, password, phone, address, city, country) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                $data['name'],
                $data['email'],
                $hashedPassword,
                $data['phone'] ?? null,
                $data['address'] ?? null,
                $data['city'] ?? null,
                $data['country'] ?? null
            ]);
            
            if ($result) {
                return [
                    'success' => true,
                    'user_id' => $this->db->lastInsertId(),
                    'message' => __('register_success')
                ];
            }
            
            return ['success' => false, 'message' => 'Registration failed'];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * تسجيل الدخول
     */
    public function login($email, $password) {
        try {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            
            if ($user && verifyPassword($password, $user['password'])) {
                return [
                    'success' => true,
                    'user' => $user,
                    'message' => __('login_success')
                ];
            }
            
            return ['success' => false, 'message' => __('login_failed')];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * الحصول على مستخدم بواسطة المعرف
     */
    public function findById($id) {
        try {
            $stmt = $this->db->prepare("SELECT id, name, email, phone, address, city, country, role, created_at FROM users WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            return null;
        }
    }
    
    /**
     * تحديث بيانات المستخدم
     */
    public function update($id, $data) {
        try {
            $sql = "UPDATE users SET name = ?, phone = ?, address = ?, city = ?, country = ? WHERE id = ?";
            
            $stmt = $this->db->prepare($sql);
            $result = $stmt->execute([
                $data['name'],
                $data['phone'] ?? null,
                $data['address'] ?? null,
                $data['city'] ?? null,
                $data['country'] ?? null,
                $id
            ]);
            
            return ['success' => $result];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * تغيير كلمة المرور
     */
    public function changePassword($id, $oldPassword, $newPassword) {
        try {
            $user = $this->findById($id);
            
            if (!$user || !verifyPassword($oldPassword, $user['password'])) {
                return ['success' => false, 'message' => 'Invalid current password'];
            }
            
            $hashedPassword = hashPassword($newPassword);
            $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
            $result = $stmt->execute([$hashedPassword, $id]);
            
            return ['success' => $result];
            
        } catch (PDOException $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
    
    /**
     * التحقق من وجود البريد الإلكتروني
     */
    public function emailExists($email) {
        try {
            $stmt = $this->db->prepare("SELECT COUNT(*) FROM users WHERE email = ?");
            $stmt->execute([$email]);
            return $stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            return false;
        }
    }
}
