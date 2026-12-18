<?php
session_start();
$lastVisit = $_COOKIE['admin_last_visit'] ?? 'This is your first visit';
$currentVisit = date('d M Y, h:i A');

setcookie('admin_last_visit', $currentVisit, [
    'expires'  => time() + (86400 * 30),
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$theme = $_COOKIE['admin_theme'] ?? 'light';
if (isset($_GET['theme']) && in_array($_GET['theme'], ['light', 'dark'], true)) {
    $theme = $_GET['theme'];
    setcookie('admin_theme', $theme, [
        'expires'  => time() + (86400 * 30),
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

$pageTitle = 'Admin Dashboard';
$adminName = $_SESSION['user_name'] ?? 'Admin';

require_once __DIR__ . '/../Views/admin.php';