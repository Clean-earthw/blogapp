<?php
namespace App\Core;

class Auth
{
    private $db;
    
    public function __construct()
    {
        $this->db = Database::getInstance();
    }
    
    public function login($username, $password)
    {
        // Debug output
        echo "<!-- DEBUG Auth::login() called -->\n";
        echo "<!-- DEBUG Username: $username -->\n";
        echo "<!-- DEBUG Password: $password -->\n";
        
        $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        
        if (!$stmt) {
            echo "<!-- DEBUG SQL prepare failed: " . $this->db->getConnection()->error . " -->\n";
            return false;
        }
        
        $stmt->bind_param('ss', $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        // Debug what we found
        if ($user) {
            echo "<!-- DEBUG User found in database -->\n";
            echo "<!-- DEBUG User ID: {$user['id']} -->\n";
            echo "<!-- DEBUG Stored password hash: {$user['password']} -->\n";
            
            // Test password verification
            $passwordMatch = password_verify($password, $user['password']);
            echo "<!-- DEBUG password_verify result: " . ($passwordMatch ? 'TRUE' : 'FALSE') . " -->\n";
            
            // Also test with a fresh hash
            $testHash = password_hash($password, PASSWORD_DEFAULT);
            echo "<!-- DEBUG Fresh hash of input: $testHash -->\n";
            echo "<!-- DEBUG Fresh hash verify: " . (password_verify($password, $testHash) ? 'TRUE' : 'FALSE') . " -->\n";
            
            if ($passwordMatch) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = $user['is_admin'];
                $_SESSION['name'] = $user['name'];
                echo "<!-- DEBUG Login SUCCESS -->\n";
                return true;
            }
        } else {
            echo "<!-- DEBUG No user found with username/email: $username -->\n";
        }
        
        echo "<!-- DEBUG Login FAILED -->\n";
        return false;
    }
    
    public function logout()
    {
        session_destroy();
        return true;
    }
    
    public function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }
    
    public function isAdmin()
    {
        return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1;
    }
    
    public function requireAdmin()
    {
        if (!$this->isLoggedIn() || !$this->isAdmin()) {
            header('Location: /denisblog/public/admin/login');
            exit;
        }
    }
    
    public function getUser()
    {
        if ($this->isLoggedIn()) {
            return [
                'id' => $_SESSION['user_id'],
                'username' => $_SESSION['username'],
                'name' => $_SESSION['name'],
                'is_admin' => $_SESSION['is_admin']
            ];
        }
        return null;
    }
    
    // NEW METHOD: Direct password test
    public function testPassword($username, $password)
    {
        $sql = "SELECT password FROM users WHERE username = ? OR email = ?";
        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bind_param('ss', $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($user) {
            return password_verify($password, $user['password']);
        }
        
        return false;
    }
}