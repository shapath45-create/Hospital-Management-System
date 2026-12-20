<?php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'addWard.php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/addWardController.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$wardNameVal = htmlspecialchars((string) ($formData['wardName'] ?? ''), ENT_QUOTES, 'UTF-8');
$wardCodeVal = htmlspecialchars((string) ($formData['wardCode'] ?? ''), ENT_QUOTES, 'UTF-8');
$totalBedsVal = htmlspecialchars((string) ($formData['totalBeds'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en-US" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Add Ward', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=slate5">
</head>
<body>

    <header class="main-header">
        <h1>Add Ward</h1>
    </header>

    <div class="doctor-container">
        <?php if (!empty($errors['wardName']) || !empty($errors['wardCode']) || !empty($errors['totalBeds'])): ?>
            <div class="validation-notice" role="alert">
                Please fix the highlighted ward fields before saving.
            </div>
        <?php endif; ?>

        <form action="/Hospital-Management-System/Controllers/addWardController.php" method="post" onsubmit="return validateWardForm()">
            <table class="form-table">
                <tr>
                    <td><label for="wardName">Ward Name:</label></td>
                    <td>
                        <input
                            type="text"
                            id="wardName"
                            name="wardName"
                            maxlength="100"
                            value="<?= $wardNameVal ?>"
                            placeholder="Enter ward name"
                            required
                        >
                        <span id="wardNameError" class="error-text"><?= htmlspecialchars((string) ($errors['wardName'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="wardCode">Ward Code:</label></td>
                    <td>
                        <input
                            type="text"
                            id="wardCode"
                            name="wardCode"
                            maxlength="20"
                            value="<?= $wardCodeVal ?>"
                            placeholder="Enter ward code (e.g., WARD-01)"
                            required
                        >
                        <span id="wardCodeError" class="error-text"><?= htmlspecialchars((string) ($errors['wardCode'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="totalBeds">Total Beds:</label></td>
                    <td>
                        <input
                            type="number"
                            id="totalBeds"
                            name="totalBeds"
                            min="1"
                            max="5000"
                            value="<?= $totalBedsVal ?>"
                            placeholder="Enter total number of beds"
                            required
                        >
                        <span id="wardBedsError" class="error-text"><?= htmlspecialchars((string) ($errors['totalBeds'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td class="btn-group">
                        <input type="submit" class="submit-btn" value="Save">
                        <input type="button" class="reset-btn" value="Reset" onclick="resetAddWardForm()">
                    </td>
                </tr>
            </table>
        </form>

        <a href="/Hospital-Management-System/Controllers/AdminController.php" class="back-btn" aria-label="Back to Admin Panel" title="Back to Admin Panel">
            Back
        </a>
    </div>

    <footer class="main-footer">
        <p>&copy; 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

    <script src="/Hospital-Management-System/Views/script.js?v=ward1"></script>
</body>
</html>