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

$shiftLabels = [
    'Morning' => 'Morning (8:00 AM - 4:00 PM)',
    'Evening' => 'Evening (4:00 PM - 12:00 AM)',
    'Night'   => 'Night (12:00 AM - 8:00 AM)',
];

$receptionists = [
    ['name' => 'Tanvir Ahmed',  'id' => 'REC-201', 'shift' => 'Morning (8:00 AM - 4:00 PM)',  'phone' => '01715-112233'],
    ['name' => 'Maliha Karim',  'id' => 'REC-202', 'shift' => 'Evening (4:00 PM - 12:00 AM)', 'phone' => '01818-445566'],
    ['name' => 'Sajibul Islam', 'id' => 'REC-203', 'shift' => 'Night (12:00 AM - 8:00 AM)',   'phone' => '01914-778899'],
];

if (isset($_SESSION['receptionists_temp']) && is_array($_SESSION['receptionists_temp'])) {
    foreach ($_SESSION['receptionists_temp'] as $rec) {
        if (!is_array($rec)) {
            continue;
        }
        $rawShift = (string) ($rec['shift'] ?? '');
        $receptionists[] = [
            'name'  => (string) ($rec['recName'] ?? ''),
            'id'    => (string) ($rec['recId'] ?? ''),
            'shift' => $shiftLabels[$rawShift] ?? $rawShift,
            'phone' => (string) ($rec['phone'] ?? ''),
        ];
    }
}

$pageTitle = 'Manage Receptionist';

require_once __DIR__ . '/../Views/manageReceptionist.php';