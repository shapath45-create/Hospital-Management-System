<?php
// Direct access guard: prevent bypassing AdminController.php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'admin.php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/AdminController.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$displayName = (isset($adminName) && is_string($adminName) && trim($adminName) !== '') ? trim($adminName) : 'Admin';
$displayLastVisit = (isset($lastVisit) && is_string($lastVisit) && trim($lastVisit) !== '') ? $lastVisit : 'This is your first visit';
$validationErrors = (isset($errors) && is_array($errors)) ? $errors : [];
?>
<!DOCTYPE html>
<html lang="en-US" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Admin Panel', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=15s">
</head>
<body>

    <header class="main-header">
        <h1>Admin Panel</h1>
    </header>

    <nav class="navbar">
        <a href="/Hospital-Management-System/index.php">Home</a>
        <a href="/Hospital-Management-System/Views/login%20(1).php">Logout</a>
        <a href="/Hospital-Management-System/Controllers/AdminController.php?theme=dark" class="theme-btn">Dark</a>
        <a href="/Hospital-Management-System/Controllers/AdminController.php?theme=light" class="theme-btn">Light</a>
    </nav>

    <div class="admin-status-bar">
        <span>Welcome, <strong><?= htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8') ?></strong></span>
        <span>Last visit: <strong><?= htmlspecialchars($displayLastVisit, ENT_QUOTES, 'UTF-8') ?></strong></span>
        <span>Theme: <strong><?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?></strong></span>
    </div>

    <?php if (!empty($validationErrors)): ?>
        <div class="validation-notice">
            <?php foreach ($validationErrors as $msg): ?>
                <div><?= htmlspecialchars((string) $msg, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="admin-container">
        <form>
            <input type="checkbox" id="addToggle" class="add-toggle">

            <label for="addToggle" class="submit-btn">Add</label><br>

            <div class="add-options">
                <a href="/Hospital-Management-System/Views/addDoctor.php" class="role-link">Doctor</a>
                <a href="/Hospital-Management-System/Views/addReceptionist.php" class="role-link">Receptionist</a>
            </div>

            <a href="/Hospital-Management-System/Views/manageDoctors.php" class="login-btn">Manage Doctors</a><br>
            <a href="/Hospital-Management-System/Views/manageReceptionist.php" class="login-btn">Manage Receptionist</a><br>
            <a href="/Hospital-Management-System/Views/checkDetails.php" class="login-btn">Check Details</a><br>
            <a href="/Hospital-Management-System/Views/addDept.php" class="login-btn">Add Department</a><br>
            <a href="/Hospital-Management-System/Views/addWard.php" class="login-btn">Add Ward</a>
        </form>
    </div>

    <footer class="main-footer">
        <p>&copy; 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

</body>
</html>