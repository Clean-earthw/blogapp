<?php
// direct-login.php - Bypass all checks
session_start();

// Include Auth class directly
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';

$auth = new App\Core\Auth();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    echo "<h2>Login Attempt:</h2>";
    echo "Username: $username<br>";
    echo "Password: $password<br><br>";
    
    // Try login
    $result = $auth->login($username, $password);
    
    if ($result) {
        echo "<h3 style='color: green;'>✅ LOGIN SUCCESS!</h3>";
        echo "<p><a href='/denisblog/public/admin/dashboard'>Go to Dashboard</a></p>";
    } else {
        echo "<h3 style='color: red;'>❌ LOGIN FAILED</h3>";
        
        // Test password directly
        echo "<h4>Direct Password Test:</h4>";
        $testResult = $auth->testPassword($username, $password);
        echo "Direct test result: " . ($testResult ? '✅ PASS' : '❌ FAIL') . "<br>";
        
        // Check database
        $db = App\Core\Database::getInstance();
        $conn = $db->getConnection();
        $sql = "SELECT username, password, LENGTH(password) as hash_length FROM users WHERE username = ? OR email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param('ss', $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            echo "<br>User found in database:<br>";
            echo "Username: {$user['username']}<br>";
            echo "Password hash length: {$user['hash_length']} chars<br>";
            echo "Password hash (first 50 chars): " . substr($user['password'], 0, 50) . "...<br>";
            
            // Generate new hash to compare
            $newHash = password_hash($password, PASSWORD_DEFAULT);
            echo "<br>New hash of '$password':<br>";
            echo substr($newHash, 0, 50) . "...<br>";
            
            echo "<br>password_verify('$password', stored_hash): " . 
                 (password_verify($password, $user['password']) ? '✅ TRUE' : '❌ FALSE') . "<br>";
        } else {
            echo "<br>❌ User not found in database<br>";
        }
    }
    
    echo "<hr>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Direct Login Test</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .login-box { max-width: 500px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { background: #007bff; color: white; padding: 10px; border: none; width: 100%; }
        .debug { background: #f5f5f5; padding: 10px; margin: 10px 0; font-family: monospace; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>Direct Login Test (Bypass)</h1>
        
        <form method="POST">
            <input type="text" name="username" placeholder="Username" value="admin" required>
            <input type="password" name="password" placeholder="Password" value="admin123" required>
            <button type="submit">Test Login</button>
        </form>
        
        <div class="debug">
            <h4>Default Credentials:</h4>
            <p>Username: admin</p>
            <p>Password: admin123</p>
            <p>Email: admin@denisblog.com</p>
        </div>
        
        <p><a href="/denisblog/public/setup-database.php">Reset Database</a> | 
           <a href="/denisblog/public/admin/login">Go to Admin Login</a></p>
    </div>
</body>
</html>