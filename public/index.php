<?php
// public/index.php - Super simple routing
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Manually include files
require_once __DIR__ . '/../app/core/Template.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/models/Post.php';
require_once __DIR__ . '/../app/controllers/BlogController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

session_start();

// Get current URL
$requestUri = $_SERVER['REQUEST_URI'];
$scriptPath = '/denisblog/public';

// Remove script path if present
if (strpos($requestUri, $scriptPath) === 0) {
    $path = substr($requestUri, strlen($scriptPath));
} else {
    $path = $requestUri;
}

// Clean up the path
$path = trim($path, '/');
$parts = explode('/', $path);

echo "<!-- Debug: Path = '$path' -->\n";
echo "<!-- Debug: Parts = " . json_encode($parts) . " -->\n";

// Simple routing
if (empty($path) || $path === 'index.php') {
    // Home page
    $controller = new App\Controllers\BlogController();
    $controller->home();
} elseif ($parts[0] === 'admin') {
    // Admin routes
    $admin = new App\Controllers\AdminController();
    
    if (count($parts) === 1 || $parts[1] === 'dashboard') {
        $admin->dashboard();
    } elseif ($parts[1] === 'login') {
        $admin->login();
    } elseif ($parts[1] === 'logout') {
        $admin->logout();
    } elseif ($parts[1] === 'posts') {
        if (isset($parts[2]) && $parts[2] === 'create') {
            $admin->createPost();
        } else {
            $admin->managePosts();
        }
    } else {
        echo "<h1>404 - Admin Page Not Found</h1>";
        echo "<p><a href='/denisblog/public/admin/dashboard'>Go to Admin Dashboard</a></p>";
    }
} elseif ($parts[0] === 'post' && isset($parts[1])) {
    // Single post
    $controller = new App\Controllers\BlogController();
    $controller->showPost($parts[1]);
} elseif ($parts[0] === 'category' && isset($parts[1])) {
    // Category page
    $controller = new App\Controllers\BlogController();
    $controller->category($parts[1]);
} elseif ($parts[0] === 'about') {
    // About page
    $controller = new App\Controllers\BlogController();
    $controller->about();
} else {
    // Try as post slug
    $controller = new App\Controllers\BlogController();
    $controller->showPost($parts[0]);
}