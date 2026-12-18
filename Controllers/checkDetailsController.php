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

$patients = [
    [
        'id'        => 'PAT-301',
        'name'      => 'Rafiqul Islam',
        'age'       => '42',
        'gender'    => 'Male',
        'phone'     => '01711-908070',
        'condition' => 'Chest Pain',
        'doctorId'  => 'DOC-101',
    ],
    [
        'id'        => 'PAT-302',
        'name'      => 'Sadia Afrin',
        'age'       => '29',
        'gender'    => 'Female',
        'phone'     => '01817-654321',
        'condition' => 'Migraine',
        'doctorId'  => 'DOC-102',
    ],
    [
        'id'        => 'PAT-303',
        'name'      => 'Mahmudul Hasan',
        'age'       => '54',
        'gender'    => 'Male',
        'phone'     => '01913-246810',
        'condition' => 'Knee Fracture',
        'doctorId'  => 'DOC-103',
    ],
    [
        'id'        => 'PAT-304',
        'name'      => 'Afsana Mim',
        'age'       => '8',
        'gender'    => 'Female',
        'phone'     => '01675-135790',
        'condition' => 'Viral Fever',
        'doctorId'  => 'DOC-104',
    ],
];

$pageTitle = 'Check Details';

require_once __DIR__ . '/../Views/checkDetails.php';