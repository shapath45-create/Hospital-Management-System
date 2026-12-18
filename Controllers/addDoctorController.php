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

$draftCookieName = 'add_doctor_draft';
$draftCookiePath = '/';

$cookieOptions = [
    'expires'  => time() + (86400 * 7),
    'path'     => $draftCookiePath,
    'httponly' => true,
    'samesite' => 'Lax',
];

$clearCookiePaths = [
    '/',
    '/Hospital%20Management%20System/',
    '/Hospital-Management-System/',
];

$clearDraftCookie = static function () use ($draftCookieName, $clearCookiePaths): void {
    foreach ($clearCookiePaths as $path) {
        setcookie($draftCookieName, '', [
            'expires'  => time() - 3600,
            'path'     => $path,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
    unset($_COOKIE[$draftCookieName]);
};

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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['draft_action'])) {
    $action = (string) $_GET['draft_action'];

    if ($action === 'clear') {
        $clearDraftCookie();
        http_response_code(204);
        exit;
    }

    if ($action === 'save') {
        $rawJson = file_get_contents('php://input');
        $payload = is_string($rawJson) ? json_decode($rawJson, true) : null;

        if (is_array($payload)) {
            $draftToSave = [
                'docName'    => isset($payload['docName']) && is_string($payload['docName'])
                    ? mb_substr(preg_replace('/\s+/', ' ', trim($payload['docName'])) ?? '', 0, 80) : '',
                'docId'      => isset($payload['docId']) && is_string($payload['docId'])
                    ? (preg_replace('/\D+/', '', trim($payload['docId'])) ?? '') : '',
                'department' => isset($payload['department']) && is_string($payload['department'])
                    ? trim($payload['department']) : '',
                'phone'      => isset($payload['phone']) && is_string($payload['phone'])
                    ? mb_substr(trim($payload['phone']), 0, 20) : '',
            ];

            setcookie(
                $draftCookieName,
                json_encode($draftToSave, JSON_UNESCAPED_UNICODE) ?: '{}',
                $cookieOptions
            );
        }

        http_response_code(204);
        exit;
    }

    http_response_code(400);
    exit;
}

if (isset($_COOKIE[$draftCookieName]) && is_string($_COOKIE[$draftCookieName])) {
    $decoded = json_decode($_COOKIE[$draftCookieName], true);
    if (is_array($decoded)) {
        if (isset($decoded['docName']) && is_string($decoded['docName'])) {
            $formData['docName'] = mb_substr(preg_replace('/\s+/', ' ', trim($decoded['docName'])) ?? '', 0, 80);
        }
        if (isset($decoded['docId']) && is_string($decoded['docId'])) {
            $formData['docId'] = preg_replace('/\D+/', '', trim($decoded['docId'])) ?? '';
        }
        if (
            isset($decoded['department']) &&
            is_string($decoded['department']) &&
            in_array($decoded['department'], $allowedDepartments, true)
        ) {
            $formData['department'] = $decoded['department'];
        }
        if (isset($decoded['phone']) && is_string($decoded['phone'])) {
            $formData['phone'] = mb_substr(trim($decoded['phone']), 0, 20);
        }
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

    $draftPayload = [
        'docName'    => is_string($rawName) ? (preg_replace('/\s+/', ' ', trim($rawName)) ?? '') : '',
        'docId'      => is_string($rawId) ? (preg_replace('/\D+/', '', trim($rawId)) ?? '') : '',
        'department' => is_string($rawDept) ? trim($rawDept) : '',
        'phone'      => is_string($rawPhone) ? (preg_replace('/[\s\-]/', '', trim($rawPhone)) ?? '') : '',
    ];

    setcookie(
        $draftCookieName,
        json_encode($draftPayload, JSON_UNESCAPED_UNICODE) ?: '{}',
        $cookieOptions
    );

    if (!is_string($rawName)) {
        $errors['docName'] = 'Doctor name must be text.';
    } else {
        $formData['docName'] = $draftPayload['docName'];
        if ($formData['docName'] === '') {
            $errors['docName'] = 'Doctor name is required.';
        } elseif (mb_strlen($formData['docName']) < 3 || mb_strlen($formData['docName']) > 80) {
            $errors['docName'] = 'Doctor name must be between 3 and 80 characters.';
        } elseif (!preg_match('/^[A-Za-z.\s\-]+$/', $formData['docName'])) {
            $errors['docName'] = 'Doctor name can only contain letters, spaces, dots, and hyphens.';
        }
    }

    if (!is_string($rawId)) {
        $errors['docId'] = 'Doctor ID must be a valid integer.';
    } else {
        $formData['docId'] = $draftPayload['docId'];
        if ($formData['docId'] === '') {
            $errors['docId'] = 'Doctor ID is required.';
        } elseif (!preg_match('/^\d+$/', $formData['docId'])) {
            $errors['docId'] = 'Doctor ID must be an integer (e.g. 101).';
        }
    }

    if (!is_string($rawDept)) {
        $errors['department'] = 'Invalid department selection.';
    } else {
        $formData['department'] = $draftPayload['department'];
        if (!in_array($formData['department'], $allowedDepartments, true)) {
            $errors['department'] = 'Please select a valid department.';
        }
    }

    if (!is_string($rawPhone)) {
        $errors['phone'] = 'Phone number must be text.';
    } else {
        $formData['phone'] = $draftPayload['phone'];
        if ($formData['phone'] === '') {
            $errors['phone'] = 'Phone number is required.';
        } elseif (!preg_match('/^(?:\+8801|01)[3-9]\d{8}$/', $formData['phone'])) {
            $errors['phone'] = 'Enter a valid Bangladesh phone number (e.g. 01712345678).';
        }
    }

    if (empty($errors)) {
        $_SESSION['doctors_temp'] ??= [];
        $_SESSION['doctors_temp'][] = $formData;
        $_SESSION['doctor_saved'] = $formData;

        $clearDraftCookie();

        header('Location: /Hospital-Management-System/Controllers/AddDoctorController.php?status=saved');
        exit;
    }
}

$pageTitle = 'Add Doctor';

require_once __DIR__ . '/../Views/addDoctor.php';