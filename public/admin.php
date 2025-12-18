<?php
// public/admin.php - Admin entry point
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include required files
require_once __DIR__ . '/../app/core/Template.php';
require_once __DIR__ . '/../app/core/Database.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

session_start();

// Get the admin action
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$parts = explode('/', $path);

// Remove 'denisblog/public' from parts
$parts = array_filter($parts, function($part) {
    return !in_array($part, ['denisblog', 'public']);
});

$action = $parts[2] ?? 'dashboard'; // parts[0]=denisblog, parts[1]=public, parts[2]=action

$admin = new App\Controllers\AdminController();

switch ($action) {
    case 'login':
        $admin->login();
        break;
    case 'logout':
        $admin->logout();
        break;
    case 'posts':
        $admin->managePosts();
        break;
    case 'dashboard':
    default:
        $admin->dashboard();
        break;
}