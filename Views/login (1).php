<?php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'login(1).php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/login(1)Controller.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$userIdVal = htmlspecialchars((string) ($formData['userId'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Login - Hazratt Muhammad (sa.) International Hospital', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=slate9">
</head>

<body>

    <header class="main-header">
        <h1>Hazratt Muhammad (sa.) International Hospital</h1>
        <p>Hospital Management System</p>
    </header>

    <div class="login-page">
        <div class="login-container">

            <div class="login-header">
                <h1>Login</h1>
                <p>Login to access your patient account.</p>
            </div>

            <?php if (!empty($errors['general'])): ?>
                <div class="validation-notice" role="alert">
                    <?= htmlspecialchars((string) $errors['general'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="/Hospital-Management-System/Controllers/login(1)Controller.php" method="post" class="login-form" novalidate>

                <label for="userId">ID:</label><br>
                <input
                    type="text"
                    id="userId"
                    name="userId"
                    value="<?= $userIdVal ?>"
                    placeholder="Enter integer ID (e.g., 101)"
                    required
                >
                <span id="userIdError" class="error-text"><?= htmlspecialchars((string) ($errors['userId'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>

                <br><br>

                <label for="password">Password:</label><br>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter password (min 4 characters)"
                    required
                >
                <span id="passwordError" class="error-text"><?= htmlspecialchars((string) ($errors['password'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>

                <br><br>

                <div class="btn-group">
                    <button type="submit" class="login-btn">Login</button>
                    <button type="button" class="reset-btn" onclick="resetLoginForm()">Clear</button>
                </div>

            </form>

            <p>Don't have an account?
                <a href="/Hospital-Management-System/Views/register.php">Register Here</a>
            </p>

            <p><a href="/Hospital-Management-System/Views/index.php">Back to Dashboard</a></p>

        </div>
    </div>

    <footer class="main-footer">
        <p>&copy; 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

    <script src="/Hospital-Management-System/Views/script.js?v=login1"></script>
</body>

</html>