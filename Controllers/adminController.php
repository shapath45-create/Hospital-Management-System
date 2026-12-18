<?php
declare(strict_types=1);

session_start();

$allowedThemes = ['light', 'dark'];
$errors = [];

// 1. Session validation: user_name
$adminName = 'Admin';
if (isset($_SESSION['user_name']) && is_string($_SESSION['user_name'])) {
    $trimmedName = trim($_SESSION['user_name']);
    if ($trimmedName !== '' && mb_strlen($trimmedName) <= 80) {
        $adminName = $trimmedName;
    } else {
        $errors['session'] = 'Invalid session user name.';
    }
}

// 2. Cookie validation: admin_last_visit (last visit stays in cookie)
$lastVisit = 'This is your first visit';
if (isset($_COOKIE['admin_last_visit']) && is_string($_COOKIE['admin_last_visit'])) {
    $cookieVisit = trim($_COOKIE['admin_last_visit']);
    $parsedVisit = DateTimeImmutable::createFromFormat('d M Y, h:i A', $cookieVisit);
    if ($parsedVisit !== false && $parsedVisit->format('d M Y, h:i A') === $cookieVisit) {
        $lastVisit = $cookieVisit;
    } else {
        $errors['cookie_last_visit'] = 'Invalid last visit cookie format.';
    }
}

$currentVisit = date('d M Y, h:i A');
setcookie('admin_last_visit', $currentVisit, [
    'expires'  => time() + (86400 * 30),
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

// 3. Session-based theme (15 seconds TTL)
$theme = 'light';
if (
    isset($_SESSION['admin_theme'], $_SESSION['admin_theme_expires_at']) &&
    is_string($_SESSION['admin_theme']) &&
    is_int($_SESSION['admin_theme_expires_at'])
) {
    $sessionTheme = strtolower(trim($_SESSION['admin_theme']));
    if (time() <= $_SESSION['admin_theme_expires_at'] && in_array($sessionTheme, $allowedThemes, true)) {
        $theme = $sessionTheme;
    } else {
        // মেয়াদ শেষ হলে বা ভুল ভ্যালু হলে session থেকে পরিষ্কার করে দেওয়া
        unset($_SESSION['admin_theme'], $_SESSION['admin_theme_expires_at']);
    }
}

if (array_key_exists('theme', $_GET)) {
    $rawTheme = $_GET['theme'];
    if (!is_string($rawTheme)) {
        $errors['theme'] = 'Theme parameter must be text.';
    } else {
        $requestedTheme = strtolower(trim($rawTheme));
        if (in_array($requestedTheme, $allowedThemes, true)) {
            $_SESSION['admin_theme'] = $requestedTheme;
            $_SESSION['admin_theme_expires_at'] = time() + 15; // ১৫ সেকেন্ড মেয়াদ

            header('Location: /Hospital-Management-System/Controllers/AdminController.php');
            exit;
        }
        $errors['theme'] = 'Only light or dark theme is allowed.';
    }
}

$pageTitle = 'Admin Dashboard';

require_once __DIR__ . '/../Views/admin.php';