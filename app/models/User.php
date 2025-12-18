<?php
namespace App\Models;

use App\Core\Database;

class User
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    public function createAdminUser()
    {
        // Check if admin exists
        $sql = "SELECT id FROM users WHERE username = 'admin'";
        $result = $this->db->fetchOne($sql);
        
        if (!$result) {
            $sql = "INSERT INTO users (username, email, password, name, is_admin) 
                    VALUES (?, ?, ?, ?, 1)";
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $this->db->query($sql, ['admin', 'admin@denisblog.com', $hashedPassword, 'Denis Admin']);
        }
    }
}