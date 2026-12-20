<?php
declare(strict_types=1);

session_start();

$allowedThemes = ['light', 'dark'];
$draftCookieName = 'login_draft';

function buildLoginCookiePath(): string
{
    $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    $parts = explode('/', trim($scriptName, '/'));
    if (count($parts) >= 2 && $parts[0] !== '') {
        return '/' . $parts[0] . '/';
    }
    return '/';
}

function isLoginSecureRequest(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    return isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443;
}

function writeLoginDraftCookie(string $cookieName, array $draft): void
{
    $json = json_encode($draft, JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return;
    }

    $encoded = base64_encode($json);
    $expires = time() + 60 * 60 * 24 * 7;
    $path = buildLoginCookiePath();
    $secure = isLoginSecureRequest();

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

function clearLoginDraftCookie(string $cookieName): void
{
    $expired = time() - 3600;
    $path = buildLoginCookiePath();
    $secure = isLoginSecureRequest();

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

function decodeLoginDraftCookie(string $raw): ?array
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

function normalizeLoginDraft(array $source): array
{
    $rawId = trim((string) ($source['userId'] ?? ''));
    $digitsOnly = preg_replace('/\D+/', '', $rawId);

    return [
        'userId' => is_string($digitsOnly) ? substr($digitsOnly, 0, 12) : '',
    ];
}

header('Cache-Control: no-store, no-cache, must-revalidate, private');
header('Pragma: no-cache');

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
        clearLoginDraftCookie($draftCookieName);
        unset($_SESSION['login_draft']);
        session_write_close();
        echo json_encode(['status' => 'cleared']);
        exit;
    }

    $rawBody = file_get_contents('php://input');
    $decoded = is_string($rawBody) && $rawBody !== '' ? json_decode($rawBody, true) : null;
    if (!is_array($decoded)) {
        $decoded = $_POST;
    }

    $draft = normalizeLoginDraft($decoded);
    if ($draft['userId'] === '') {
        clearLoginDraftCookie($draftCookieName);
        unset($_SESSION['login_draft']);
    } else {
        writeLoginDraftCookie($draftCookieName, $draft);
        $_SESSION['login_draft'] = $draft;
    }

    session_write_close();
    echo json_encode(['status' => 'saved']);
    exit;
}

$draftData = ['userId' => ''];

$cookieDraft = isset($_COOKIE[$draftCookieName]) && is_string($_COOKIE[$draftCookieName])
    ? decodeLoginDraftCookie($_COOKIE[$draftCookieName])
    : null;

if (is_array($cookieDraft)) {
    $draftData = normalizeLoginDraft($cookieDraft);
} elseif (isset($_SESSION['login_draft']) && is_array($_SESSION['login_draft'])) {
    $draftData = normalizeLoginDraft($_SESSION['login_draft']);
}

$errors = [
    'userId'   => '',
    'password' => '',
    'general'  => '',
];

$formData = $draftData;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userIdInput = trim((string) ($_POST['userId'] ?? ''));
    $passwordInput = (string) ($_POST['password'] ?? '');

    $formData = normalizeLoginDraft(['userId' => $userIdInput]);

    if ($userIdInput === '') {
        $errors['userId'] = 'ID is required.';
    } elseif (!ctype_digit($userIdInput)) {
        $errors['userId'] = 'Enter a valid integer ID (e.g., 101).';
    }

    if ($passwordInput === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($passwordInput) < 4) {
        $errors['password'] = 'Password must be at least 4 characters.';
    }

    $hasErrors = ($errors['userId'] !== '' || $errors['password'] !== '');

    if ($hasErrors) {
        writeLoginDraftCookie($draftCookieName, $formData);
        $_SESSION['login_draft'] = $formData;
    } else {
        $_SESSION['auth_user'] = [
            'userId'   => (int) $userIdInput,
            'loggedIn' => true,
        ];

        clearLoginDraftCookie($draftCookieName);
        unset($_SESSION['login_draft']);
        session_write_close();

        header('Location: /Hospital-Management-System/Views/index.php', true, 303);
        exit;
    }
}

$pageTitle = 'Login - Hazratt Muhammad (sa.) International Hospital';

require_once __DIR__ . '/../Views/login (1).php';