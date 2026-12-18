<?php
declare(strict_types=1);

session_start();

$allowedThemes = ['light', 'dark'];
$allowedDepartments = [
    'Cardiology',
    'Neurology',
    'Orthopedics',
    'Pediatrics',
    'General Medicine',
    'Surgery',
];

$errors = [];
$formData = [
    'docName'    => '',
    'docId'      => '',
    'department' => '',
    'phone'      => '',
];
$savedDoctor = null;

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

if (isset($_SESSION['doctor_saved']) && is_array($_SESSION['doctor_saved'])) {
    $savedDoctor = $_SESSION['doctor_saved'];
    unset($_SESSION['doctor_saved']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawName  = $_POST['docName'] ?? '';
    $rawId    = $_POST['docId'] ?? '';
    $rawDept  = $_POST['department'] ?? '';
    $rawPhone = $_POST['phone'] ?? '';

    if (!is_string($rawName)) {
        $errors['docName'] = 'Doctor name must be text.';
    } else {
        $formData['docName'] = preg_replace('/\s+/', ' ', trim($rawName)) ?? '';
        if ($formData['docName'] === '') {
            $errors['docName'] = 'Doctor name is required.';
        } elseif (mb_strlen($formData['docName']) < 3 || mb_strlen($formData['docName']) > 80) {
            $errors['docName'] = 'Doctor name must be between 3 and 80 characters.';
        } elseif (!preg_match('/^[A-Za-z.\s\-]+$/', $formData['docName'])) {
            $errors['docName'] = 'Doctor name can only contain letters, spaces, dots, and hyphens.';
        }
    }

    if (!is_string($rawId)) {
        $errors['docId'] = 'Doctor ID must be text.';
    } else {
        $formData['docId'] = strtoupper(trim($rawId));
        if ($formData['docId'] === '') {
            $errors['docId'] = 'Doctor ID is required.';
        } elseif (!preg_match('/^DOC-\d{3,6}$/', $formData['docId'])) {
            $errors['docId'] = 'Doctor ID must follow format DOC-101 (3 to 6 digits).';
        }
    }

    if (!is_string($rawDept)) {
        $errors['department'] = 'Invalid department selection.';
    } else {
        $formData['department'] = trim($rawDept);
        if (!in_array($formData['department'], $allowedDepartments, true)) {
            $errors['department'] = 'Please select a valid department.';
        }
    }

    if (!is_string($rawPhone)) {
        $errors['phone'] = 'Phone number must be text.';
    } else {
        $cleanPhone = preg_replace('/[\s\-]/', '', trim($rawPhone)) ?? '';
        $formData['phone'] = $cleanPhone;
        if ($cleanPhone === '') {
            $errors['phone'] = 'Phone number is required.';
        } elseif (!preg_match('/^(?:\+8801|01)[3-9]\d{8}$/', $cleanPhone)) {
            $errors['phone'] = 'Enter a valid Bangladesh phone number (e.g. 01712345678).';
        }
    }

    if (empty($errors)) {
        $_SESSION['doctors_temp'] ??= [];
        $_SESSION['doctors_temp'][] = $formData;
        $_SESSION['doctor_saved'] = $formData;

        header('Location: /Hospital-Management-System/Controllers/addDoctorController.php?status=saved');
        exit;
    }
}

$pageTitle = 'Add Doctor';

require_once __DIR__ . '/../Views/addDoctor.php';