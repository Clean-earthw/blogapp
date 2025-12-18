<?php
// Database setup script
$mysqli = new mysqli('localhost', 'root', '');

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

echo "<h1>Database Setup</h1>";

// Create database
if ($mysqli->query("CREATE DATABASE IF NOT EXISTS denis_blog")) {
    echo "✓ Database created<br>";
} else {
    echo "✗ Error creating database: " . $mysqli->error . "<br>";
}

$mysqli->select_db('denis_blog');

// Create posts table
$sql = "CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT NOT NULL,
    category ENUM('lifestyle', 'health', 'nature', 'coding', 'games', 'travel') NOT NULL,
    featured_image VARCHAR(255),
    views INT DEFAULT 0,
    status ENUM('draft', 'published') DEFAULT 'published',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($mysqli->query($sql)) {
    echo "✓ Posts table created<br>";
} else {
    echo "✗ Error creating posts table: " . $mysqli->error . "<br>";
}

// Create media table
$sql = "CREATE TABLE IF NOT EXISTS media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    path VARCHAR(500) NOT NULL,
    uploaded_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($mysqli->query($sql)) {
    echo "✓ Media table created<br>";
} else {
    echo "✗ Error creating media table: " . $mysqli->error . "<br>";
}

// Insert sample posts
$samplePosts = [
    ['Building My Blog', 'building-my-blog', 'Creating this blog from scratch with PHP and MySQL.', 'coding'],
    ['Morning Wellness Routine', 'morning-wellness-routine', 'My healthy morning routine for productivity.', 'health'],
    ['First Vegetable Garden', 'first-vegetable-garden', 'Starting my first vegetable garden.', 'nature']
];

foreach ($samplePosts as $post) {
    $title = $post[0];
    $slug = $post[1];
    $content = $post[2];
    $category = $post[3];
    
    $sql = "INSERT IGNORE INTO posts (title, slug, content, category) 
            VALUES ('$title', '$slug', '$content', '$category')";
    $mysqli->query($sql);
}

echo "✓ Sample posts inserted<br>";

$mysqli->close();

echo "<hr>";
echo "<h2>Setup Complete!</h2>";
echo "<p><a href='/denisblog/public/'>Go to Blog</a></p>";
echo "<p><a href='/denisblog/public/admin/login'>Go to Admin Login</a></p>";