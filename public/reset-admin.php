<?php
// reset-admin.php - Reset admin password
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../app/core/Database.php';

$db = App\Core\Database::getInstance();
$conn = $db->getConnection();

echo "<h1>Admin Password Reset</h1>";

// Check if users table exists
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows == 0) {
    echo "Creating users table...<br>";
    
    $sql = "CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        name VARCHAR(100),
        is_admin BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    if ($conn->query($sql)) {
        echo "✓ Users table created<br>";
    } else {
        echo "✗ Error creating table: " . $conn->error . "<br>";
    }
}

// Create new password hash for 'admin123'
$password = 'admin123';
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

echo "Password: $password<br>";
echo "Hashed: $hashedPassword<br><br>";

// Insert or update admin user
$sql = "INSERT INTO users (username, email, password, name, is_admin) 
        VALUES (?, ?, ?, ?, 1)
        ON DUPLICATE KEY UPDATE 
        password = VALUES(password),
        updated_at = CURRENT_TIMESTAMP";

$stmt = $conn->prepare($sql);
$stmt->bind_param('ssss', 
    'admin', 
    'admin@denisblog.com', 
    $hashedPassword, 
    'Denis Admin'
);

if ($stmt->execute()) {
    echo "✓ Admin user created/updated successfully!<br>";
    echo "Username: admin<br>";
    echo "Password: admin123<br>";
    echo "Email: admin@denisblog.com<br>";
} else {
    echo "✗ Error: " . $stmt->error . "<br>";
}

// Test the password
echo "<h2>Password Verification Test:</h2>";
$testPassword = 'admin123';
$testHash = password_hash($testPassword, PASSWORD_DEFAULT);
echo "Test password: $testPassword<br>";
echo "Test hash: $testHash<br>";
echo "Password verify test: " . (password_verify($testPassword, $testHash) ? '✓ PASS' : '✗ FAIL') . "<br>";

// Show all users
echo "<h2>Current Users in Database:</h2>";
$result = $conn->query("SELECT id, username, email, is_admin FROM users");
if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Admin</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['username']}</td>";
        echo "<td>{$row['email']}</td>";
        echo "<td>" . ($row['is_admin'] ? 'Yes' : 'No') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No users found in database.<br>";
}

echo "<hr>";
echo "<a href='/denisblog/public/admin/login'>Go to Admin Login</a>";