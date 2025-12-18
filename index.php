<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Simple autoloader
spl_autoload_register(function ($class) {
    // Convert namespace to file path
    $class = str_replace('App\\', '', $class);
    $file = __DIR__ . '/../app/' . str_replace('\\', '/', $class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Start session
session_start();

// Get the base path dynamically
$scriptDir = dirname($_SERVER['SCRIPT_NAME']);
$basePath = rtrim($scriptDir, '/');

// Get the request URI
$requestUri = $_SERVER['REQUEST_URI'];

// Remove the base path from request URI
if (strpos($requestUri, $basePath) === 0) {
    $requestUri = substr($requestUri, strlen($basePath));
}

// Clean up the URI
$uri = parse_url($requestUri, PHP_URL_PATH);
$uri = rtrim($uri, '/');
if (empty($uri)) {
    $uri = '/';
}

// Debug info (remove this later)
echo "Base Path: $basePath<br>";
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
echo "Parsed URI: $uri<br><hr>";

// Now let's route properly
if ($uri === '/' || $uri === '/index.php') {
    // Load the blog controller and show home page
    require_once __DIR__ . '/../app/controllers/BlogController.php';
    $controller = new App\Controllers\BlogController();
    $controller->home();
} elseif (preg_match('/^\/post\/(.+)$/', $uri, $matches)) {
    // Show single post
    require_once __DIR__ . '/../app/controllers/BlogController.php';
    $controller = new App\Controllers\BlogController();
    $controller->showPost($matches[1]);
} elseif (preg_match('/^\/category\/(.+)$/', $uri, $matches)) {
    // Show category posts
    require_once __DIR__ . '/../app/controllers/BlogController.php';
    $controller = new App\Controllers\BlogController();
    $controller->category($matches[1]);
} elseif ($uri === '/about') {
    // Show about page
    require_once __DIR__ . '/../app/controllers/BlogController.php';
    $controller = new App\Controllers\BlogController();
    $controller->about();
} else {
    // 404 Not Found
    http_response_code(404);
    echo "<h1>404 - Page Not Found</h1>";
    echo "<p>The page you requested was not found.</p>";
    echo "<p><a href='$basePath/'>Go to Homepage</a></p>";
}