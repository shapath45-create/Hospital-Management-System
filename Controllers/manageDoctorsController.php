<?php
declare(strict_types=1);

session_start();

$allowedThemes = ['light', 'dark'];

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
        unset($_SESSION['admin_theme'], $_SESSION['admin_theme_expires_at']);
    }
}

$doctors = [
    ['name' => 'Dr. Tariq Mahmud',   'id' => 'DOC-101', 'department' => 'Cardiology', 'phone' => '01711-223344'],
    ['name' => 'Dr. Farhana Rahman', 'id' => 'DOC-102', 'department' => 'Neurology',  'phone' => '01819-556677'],
    ['name' => 'Dr. Kamrul Hasan',   'id' => 'DOC-103', 'department' => 'Orthopedics','phone' => '01912-889900'],
    ['name' => 'Dr. Nusrat Jahan',   'id' => 'DOC-104', 'department' => 'Pediatrics', 'phone' => '01678-334455'],
];

if (isset($_SESSION['doctors_temp']) && is_array($_SESSION['doctors_temp'])) {
    foreach ($_SESSION['doctors_temp'] as $doc) {
        if (!is_array($doc)) {
            continue;
        }
        $doctors[] = [
            'name'       => (string) ($doc['docName'] ?? ''),
            'id'         => (string) ($doc['docId'] ?? ''),
            'department' => (string) ($doc['department'] ?? ''),
            'phone'      => (string) ($doc['phone'] ?? ''),
        ];
    }
}

$pageTitle = 'Manage Doctors';

require_once __DIR__ . '/../Views/manageDoctors.php';