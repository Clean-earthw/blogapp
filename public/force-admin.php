<?php
// force-admin.php - Force admin login
session_start();

// Force set admin session
$_SESSION['user_id'] = 999;
$_SESSION['username'] = 'admin';
$_SESSION['is_admin'] = 1;
$_SESSION['name'] = 'Denis Admin';

echo "<h1>Admin Session Forced!</h1>";
echo "<p>You are now logged in as admin.</p>";
echo "<p><a href='/denisblog/public/admin/dashboard'>Go to Dashboard</a></p>";

echo "<h3>Session Data:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";