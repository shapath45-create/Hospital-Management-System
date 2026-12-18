<?php
declare(strict_types=1);

session_start();

$allowedThemes = ['light', 'dark'];
$allowedShifts = [
    'Morning',
    'Evening',
    'Night',
];

$errors = [];
$formData = [
    'recName' => '',
    'recId'   => '',
    'phone'   => '',
    'shift'   => '',
];
$savedReceptionist = null;

$clipText = static function (string $value, int $maxLen): string {
    if (function_exists('mb_substr')) {
        return mb_substr($value, 0, $maxLen, 'UTF-8');
    }
    return substr($value, 0, $maxLen);
};

$draftCookieName = 'add_receptionist_draft';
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

// Follow Admin's session-based theme (15s TTL)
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

// Draft actions from Views/script.js (auto-save on typing/leave, clear on Reset)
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
                'recName' => isset($payload['recName']) && is_string($payload['recName'])
                    ? mb_substr(preg_replace('/\s+/', ' ', trim($payload['recName'])) ?? '', 0, 80) : '',
                'recId'   => isset($payload['recId']) && is_string($payload['recId'])
                    ? (preg_replace('/\D+/', '', trim($payload['recId'])) ?? '') : '',
                'phone'   => isset($payload['phone']) && is_string($payload['phone'])
                    ? mb_substr(trim($payload['phone']), 0, 20) : '',
                'shift'   => isset($payload['shift']) && is_string($payload['shift'])
                    ? trim($payload['shift']) : '',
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

// Load saved draft from cookie (keep partial values for auto-fill)
if (isset($_COOKIE[$draftCookieName]) && is_string($_COOKIE[$draftCookieName])) {
    $decoded = json_decode($_COOKIE[$draftCookieName], true);
    if (is_array($decoded)) {
        if (isset($decoded['recName']) && is_string($decoded['recName'])) {
            $formData['recName'] = mb_substr(preg_replace('/\s+/', ' ', trim($decoded['recName'])) ?? '', 0, 80);
        }
        if (isset($decoded['recId']) && is_string($decoded['recId'])) {
            $formData['recId'] = preg_replace('/\D+/', '', trim($decoded['recId'])) ?? '';
        }
        if (isset($decoded['phone']) && is_string($decoded['phone'])) {
            $formData['phone'] = mb_substr(trim($decoded['phone']), 0, 20);
        }
        if (
            isset($decoded['shift']) &&
            is_string($decoded['shift']) &&
            in_array($decoded['shift'], $allowedShifts, true)
        ) {
            $formData['shift'] = $decoded['shift'];
        }
    }
}

if (isset($_SESSION['receptionist_saved']) && is_array($_SESSION['receptionist_saved'])) {
    $savedReceptionist = $_SESSION['receptionist_saved'];
    unset($_SESSION['receptionist_saved']);
}

// Server-side POST validation + PRG
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rawName  = $_POST['recName'] ?? '';
    $rawId    = $_POST['recId'] ?? '';
    $rawPhone = $_POST['phone'] ?? '';
    $rawShift = $_POST['shift'] ?? '';

    $draftPayload = [
        'recName' => is_string($rawName) ? (preg_replace('/\s+/', ' ', trim($rawName)) ?? '') : '',
        'recId'   => is_string($rawId) ? (preg_replace('/\D+/', '', trim($rawId)) ?? '') : '',
        'phone'   => is_string($rawPhone) ? (preg_replace('/[\s\-]/', '', trim($rawPhone)) ?? '') : '',
        'shift'   => is_string($rawShift) ? trim($rawShift) : '',
    ];

    setcookie(
        $draftCookieName,
        json_encode($draftPayload, JSON_UNESCAPED_UNICODE) ?: '{}',
        $cookieOptions
    );

    if (!is_string($rawName)) {
        $errors['recName'] = 'Receptionist name must be text.';
    } else {
        $formData['recName'] = $draftPayload['recName'];
        if ($formData['recName'] === '') {
            $errors['recName'] = 'Receptionist name is required.';
        } elseif (mb_strlen($formData['recName']) < 3 || mb_strlen($formData['recName']) > 80) {
            $errors['recName'] = 'Receptionist name must be between 3 and 80 characters.';
        } elseif (!preg_match('/^[A-Za-z.\s\-]+$/', $formData['recName'])) {
            $errors['recName'] = 'Receptionist name can only contain letters, spaces, dots, and hyphens.';
        }
    }

    if (!is_string($rawId)) {
        $errors['recId'] = 'Receptionist ID must be a valid integer.';
    } else {
        $formData['recId'] = $draftPayload['recId'];
        if ($formData['recId'] === '') {
            $errors['recId'] = 'Receptionist ID is required.';
        } elseif (!preg_match('/^\d+$/', $formData['recId'])) {
            $errors['recId'] = 'Receptionist ID must be an integer (e.g. 201).';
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

    if (!is_string($rawShift)) {
        $errors['shift'] = 'Invalid shift selection.';
    } else {
        $formData['shift'] = $draftPayload['shift'];
        if (!in_array($formData['shift'], $allowedShifts, true)) {
            $errors['shift'] = 'Please select a valid shift.';
        }
    }

    if (empty($errors)) {
        $_SESSION['receptionists_temp'] ??= [];
        $_SESSION['receptionists_temp'][] = $formData;
        $_SESSION['receptionist_saved'] = $formData;

        $clearDraftCookie();

        header('Location: /Hospital-Management-System/Controllers/AddReceptionistController.php?status=saved');
        exit;
    }
}

$pageTitle = 'Add Receptionist';

require_once __DIR__ . '/../Views/addReceptionist.php';