<?php
declare(strict_types=1);

session_start();

$allowedThemes = ['light', 'dark'];
$draftCookieName = 'add_dept_draft';

function buildDeptCookiePath(): string
{
    $scriptName = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    $parts = explode('/', trim($scriptName, '/'));
    if (count($parts) >= 2 && $parts[0] !== '') {
        return '/' . $parts[0] . '/';
    }
    return '/';
}

function isDeptSecureRequest(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    return isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443;
}

function writeDeptDraftCookie(string $cookieName, array $draft): void
{
    $json = json_encode($draft, JSON_UNESCAPED_UNICODE);
    if ($json === false) {
        return;
    }

    $encoded = base64_encode($json);
    $expires = time() + 60 * 60 * 24 * 7;
    $path = buildDeptCookiePath();
    $secure = isDeptSecureRequest();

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

function clearDeptDraftCookie(string $cookieName): void
{
    $expired = time() - 3600;
    $path = buildDeptCookiePath();
    $secure = isDeptSecureRequest();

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

function decodeDeptDraftCookie(string $raw): ?array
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

function normalizeDeptDraft(array $source): array
{
    return [
        'deptName' => trim(substr((string) ($source['deptName'] ?? ''), 0, 100)),
        'deptCode' => strtoupper(trim(substr((string) ($source['deptCode'] ?? ''), 0, 25))),
        'deptHead' => trim(substr((string) ($source['deptHead'] ?? ''), 0, 100)),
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
        clearDeptDraftCookie($draftCookieName);
        unset($_SESSION['add_dept_draft']);
        session_write_close();
        echo json_encode(['status' => 'cleared']);
        exit;
    }

    $rawBody = file_get_contents('php://input');
    $decoded = is_string($rawBody) && $rawBody !== '' ? json_decode($rawBody, true) : null;
    if (!is_array($decoded)) {
        $decoded = $_POST;
    }

    $draft = normalizeDeptDraft($decoded);
    if ($draft['deptName'] === '' && $draft['deptCode'] === '' && $draft['deptHead'] === '') {
        clearDeptDraftCookie($draftCookieName);
        unset($_SESSION['add_dept_draft']);
    } else {
        writeDeptDraftCookie($draftCookieName, $draft);
        $_SESSION['add_dept_draft'] = $draft;
    }

    session_write_close();
    echo json_encode(['status' => 'saved']);
    exit;
}

$draftData = [
    'deptName' => '',
    'deptCode' => '',
    'deptHead' => '',
];

$cookieDraft = isset($_COOKIE[$draftCookieName]) && is_string($_COOKIE[$draftCookieName])
    ? decodeDeptDraftCookie($_COOKIE[$draftCookieName])
    : null;

if (is_array($cookieDraft)) {
    $draftData = normalizeDeptDraft($cookieDraft);
} elseif (isset($_SESSION['add_dept_draft']) && is_array($_SESSION['add_dept_draft'])) {
    $draftData = normalizeDeptDraft($_SESSION['add_dept_draft']);
}

$errors = [
    'deptName' => '',
    'deptCode' => '',
    'deptHead' => '',
];

$formData = $draftData;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData = normalizeDeptDraft($_POST);

    if ($formData['deptName'] === '') {
        $errors['deptName'] = 'Department name is required.';
    } elseif (!preg_match('/^[A-Za-z &.\-]{2,100}$/', $formData['deptName'])) {
        $errors['deptName'] = 'Use 2-100 letters, spaces, &, dots, or hyphens.';
    }

    if ($formData['deptCode'] === '') {
        $errors['deptCode'] = 'Department code is required.';
    } elseif (!preg_match('/^[A-Z0-9\-]{2,20}$/', $formData['deptCode'])) {
        $errors['deptCode'] = 'Use 2-20 uppercase letters, numbers, or hyphens (e.g., DEPT-01).';
    }

    if ($formData['deptHead'] === '') {
        $errors['deptHead'] = 'Head of department is required.';
    } elseif (!preg_match('/^[A-Za-z .\-]{2,100}$/', $formData['deptHead'])) {
        $errors['deptHead'] = 'Use 2-100 letters, spaces, dots, or hyphens.';
    }

    $hasErrors = ($errors['deptName'] !== '' || $errors['deptCode'] !== '' || $errors['deptHead'] !== '');

    if ($hasErrors) {
        writeDeptDraftCookie($draftCookieName, $formData);
        $_SESSION['add_dept_draft'] = $formData;
    } else {
        if (!isset($_SESSION['departments_temp']) || !is_array($_SESSION['departments_temp'])) {
            $_SESSION['departments_temp'] = [];
        }

        $_SESSION['departments_temp'][] = $formData;

        clearDeptDraftCookie($draftCookieName);
        unset($_SESSION['add_dept_draft']);
        session_write_close();

        header('Location: /Hospital-Management-System/Controllers/addDeptController.php', true, 303);
        exit;
    }
}

$pageTitle = 'Add Department';

require_once __DIR__ . '/../Views/addDept.php';