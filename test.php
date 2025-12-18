<?php
// test.php - Place this in htdocs/denis_blog/
echo "<h1>PHP Test Page</h1>";
echo "<p>PHP Version: " . phpversion() . "</p>";

// Check if XAMPP is working
echo "<h2>XAMPP Check:</h2>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Current File: " . __FILE__ . "<br>";

// Check file permissions
echo "<h2>File Structure Check:</h2>";
$paths = [
    'public/index.php' => 'Main entry point',
    'app/core/Template.php' => 'Template engine',
    'config/database.php' => 'Database config'
];

foreach ($paths as $path => $desc) {
    $fullPath = __DIR__ . '/' . $path;
    if (file_exists($fullPath)) {
        echo "✓ " . $desc . " exists<br>";
    } else {
        echo "✗ " . $desc . " NOT FOUND at: " . $fullPath . "<br>";
    }
}

// Test database
echo "<h2>Database Test:</h2>";
$mysqli = @new mysqli('localhost', 'root', '');
if ($mysqli->connect_error) {
    echo "MySQL Connection Error: " . $mysqli->connect_error;
} else {
    echo "✓ Connected to MySQL server<br>";
    
    // Check if database exists
    $result = $mysqli->query("SHOW DATABASES LIKE 'denis_blog'");
    if ($result->num_rows > 0) {
        echo "✓ Database 'denis_blog' exists<br>";
    } else {
        echo "✗ Database 'denis_blog' does not exist<br>";
    }
    $mysqli->close();
}
?>