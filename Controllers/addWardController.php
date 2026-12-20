<?php
declare(strict_types=1);

session_start();

$allowedThemes = ['light', 'dark'];
$draftCookieName = 'add_ward_draft';

function buildWardCookiePath(): string
{
    $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    $parts = explode('/', trim($scriptName, '/'));
    if (count($parts) >= 2 && $parts[0] !== '') {
        return '/' . $parts[0] . '/';
    }
    return '/';
}

function isWardSecureRequest(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    return isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443;
}

function writeWardDraftCookie(string $cookieName, array $draft): void
{
    $json = json_encode($draft, JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return;
    }

    $encoded = base64_encode($json);
    $expires = time() + 60 * 60 * 24 * 7;
    $path = buildWardCookiePath();
    $secure = isWardSecureRequest();

    $options = [
        'expires'  => $expires,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => false,
        'samesite' => 'Lax',
    ];

    setcookie($cookieName, $encoded, $options);
    $_COOKIE[$cookieName] = $encoded;

    if ($path !== '/') {
        $options['path'] = $path;
        setcookie($cookieName, $encoded, $options);
    }
}

function clearWardDraftCookie(string $cookieName): void
{
    $expired = time() - 3600;
    $path = buildWardCookiePath();
    $secure = isWardSecureRequest();

    $options = [
        'expires'  => $expired,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => false,
        'samesite' => 'Lax',
    ];

    setcookie($cookieName, '', $options);

    if ($path !== '/') {
        $options['path'] = $path;
        setcookie($cookieName, '', $options);
    }

    unset($_COOKIE[$cookieName]);
}

function decodeWardDraftCookie(string $raw): ?array
{
    if ($raw === '') {
        return null;
    }

    $base64Decoded = base64_decode($raw, true);
    if (is_string($base64Decoded) && $base64Decoded !== '') {
        $data = json_decode($base64Decoded, true);
        if (is_array($data)) {
            return $data;
        }
    }

    $data = json_decode($raw, true);
    if (is_array($data)) {
        return $data;
    }

    $urlDecoded = json_decode(urldecode($raw), true);
    return is_array($urlDecoded) ? $urlDecoded : null;
}

function normalizeWardDraft(array $source): array
{
    $rawBeds = trim((string) ($source['totalBeds'] ?? ''));
    $normalizedBeds = '';
    if ($rawBeds !== '') {
        $digitsOnly = preg_replace('/\D+/', '', $rawBeds);
        $normalizedBeds = is_string($digitsOnly) ? substr($digitsOnly, 0, 5) : '';
    }

    return [
        'wardName'  => trim(substr((string) ($source['wardName'] ?? ''), 0, 100)),
        'wardCode'  => strtoupper(trim(substr((string) ($source['wardCode'] ?? ''), 0, 20))),
        'totalBeds' => $normalizedBeds,
    ];
}

header('Cache-Control: no-store, no-cache, must-revalidate, private');
header('Pragma: no-cache');

// Follow Admin's session-based theme (15s TTL)
$theme = 'light';
if (
    isset($_SESSION['admin_theme'], $_SESSION['admin_theme_expires_at']) &&
    is_string($_SESSION['admin_theme']) &&
    is_numeric($_SESSION['admin_theme_expires_at'])
) {
    $sessionTheme = strtolower(trim($_SESSION['admin_theme']));
    $expiresAt = (int) $_SESSION['admin_theme_expires_at'];
    if (time() <= $expiresAt && in_array($sessionTheme, $allowedThemes, true)) {
        $theme = $sessionTheme;
    } else {
        unset($_SESSION['admin_theme'], $_SESSION['admin_theme_expires_at']);
    }
}

$draftAction = isset($_GET['draft_action']) ? (string) $_GET['draft_action'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($draftAction === 'save' || $draftAction === 'clear')) {
    header('Content-Type: application/json; charset=UTF-8');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    if ($draftAction === 'clear') {
        clearWardDraftCookie($draftCookieName);
        unset($_SESSION['add_ward_draft']);
        session_write_close();
        echo json_encode(['status' => 'cleared']);
        exit;
    }

    $rawBody = file_get_contents('php://input');
    $decoded = is_string($rawBody) && $rawBody !== '' ? json_decode($rawBody, true) : null;
    if (!is_array($decoded)) {
        $decoded = $_POST;
    }

    $draft = normalizeWardDraft($decoded);
    if ($draft['wardName'] === '' && $draft['wardCode'] === '' && $draft['totalBeds'] === '') {
        clearWardDraftCookie($draftCookieName);
        unset($_SESSION['add_ward_draft']);
    } else {
        writeWardDraftCookie($draftCookieName, $draft);
        $_SESSION['add_ward_draft'] = $draft;
    }

    session_write_close();
    echo json_encode(['status' => 'saved']);
    exit;
}

$draftData = [
    'wardName'  => '',
    'wardCode'  => '',
    'totalBeds' => '',
];

$cookieDraft = isset($_COOKIE[$draftCookieName]) && is_string($_COOKIE[$draftCookieName])
    ? decodeWardDraftCookie($_COOKIE[$draftCookieName])
    : null;

if (is_array($cookieDraft)) {
    $draftData = normalizeWardDraft($cookieDraft);
} elseif (isset($_SESSION['add_ward_draft']) && is_array($_SESSION['add_ward_draft'])) {
    $draftData = normalizeWardDraft($_SESSION['add_ward_draft']);
}

$errors = [
    'wardName'  => '',
    'wardCode'  => '',
    'totalBeds' => '',
];

$formData = $draftData;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = normalizeWardDraft($_POST);

    if ($formData['wardName'] === '') {
        $errors['wardName'] = 'Ward name is required.';
    } elseif (!preg_match('/^[A-Za-z &.\-]{2,100}$/', $formData['wardName'])) {
        $errors['wardName'] = 'Use 2-100 letters, spaces, &, dots, or hyphens.';
    }

    if ($formData['wardCode'] === '') {
        $errors['wardCode'] = 'Ward code is required.';
    } elseif (!preg_match('/^[A-Z0-9\-]{2,20}$/', $formData['wardCode'])) {
        $errors['wardCode'] = 'Use 2-20 uppercase letters, numbers, or hyphens (e.g., WARD-01).';
    }

    if ($formData['totalBeds'] === '') {
        $errors['totalBeds'] = 'Total beds is required.';
    } elseif (!ctype_digit($formData['totalBeds']) || (int) $formData['totalBeds'] < 1 || (int) $formData['totalBeds'] > 5000) {
        $errors['totalBeds'] = 'Enter a valid bed count between 1 and 5000.';
    }

    $hasErrors = ($errors['wardName'] !== '' || $errors['wardCode'] !== '' || $errors['totalBeds'] !== '');

    if ($hasErrors) {
        writeWardDraftCookie($draftCookieName, $formData);
        $_SESSION['add_ward_draft'] = $formData;
    } else {
        if (!isset($_SESSION['wards_temp']) || !is_array($_SESSION['wards_temp'])) {
            $_SESSION['wards_temp'] = [];
        }

        $formData['totalBeds'] = (int) $formData['totalBeds'];
        $_SESSION['wards_temp'][] = $formData;

        clearWardDraftCookie($draftCookieName);
        unset($_SESSION['add_ward_draft']);
        session_write_close();

        header('Location: /Hospital-Management-System/Controllers/addWardController.php', true, 303);
        exit;
    }
}

$pageTitle = 'Add Ward';

require_once __DIR__ . '/../Views/addWard.php';