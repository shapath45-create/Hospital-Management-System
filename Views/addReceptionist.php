<?php
// Direct access guard: prevent bypassing AddReceptionistController.php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'addReceptionist.php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/AddReceptionistController.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$validationErrors = (isset($errors) && is_array($errors)) ? $errors : [];
$oldData = (isset($formData) && is_array($formData)) ? $formData : [
    'recName' => '',
    'recId'   => '',
    'phone'   => '',
    'shift'   => '',
];
$shifts = [
    'Morning' => 'Morning (8:00 AM - 4:00 PM)',
    'Evening' => 'Evening (4:00 PM - 12:00 AM)',
    'Night'   => 'Night (12:00 AM - 8:00 AM)',
];
?>
<!DOCTYPE html>
<html lang="en-US" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Add Receptionist', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=slate1">
</head>
<body>
    <header class="main-header">
        <h1>Add Receptionist</h1>
    </header>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'saved' && is_array($savedReceptionist ?? null)): ?>
        <div class="admin-status-bar">
            <span>
                Receptionist saved in session:
                <strong><?= htmlspecialchars((string) ($savedReceptionist['recName'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                (ID: <?= htmlspecialchars((string) ($savedReceptionist['recId'] ?? ''), ENT_QUOTES, 'UTF-8') ?>)
            </span>
        </div>
    <?php endif; ?>

    <?php if (!empty($validationErrors)): ?>
        <div class="validation-notice">
            <?php foreach ($validationErrors as $msg): ?>
                <div><?= htmlspecialchars((string) $msg, ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="doctor-container">
        <form action="/Hospital-Management-System/Controllers/AddReceptionistController.php" method="post" onsubmit="return validateReceptionistForm()">
            <table class="form-table">
                <tr>
                    <td><label for="recName">Name:</label></td>
                    <td>
                        <input
                            type="text"
                            id="recName"
                            name="recName"
                            placeholder="Enter receptionist's name"
                            value="<?= htmlspecialchars((string) ($oldData['recName'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                        <span id="recNameError" class="error-text"></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="recId">ID:</label></td>
                    <td>
                        <input
                            type="text"
                            id="recId"
                            name="recId"
                            inputmode="numeric"
                            pattern="\d+"
                            placeholder="e.g. 201"
                            value="<?= htmlspecialchars((string) ($oldData['recId'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                        <span id="recIdError" class="error-text"></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="phone">Phone:</label></td>
                    <td>
                        <input
                            type="tel"
                            id="phone"
                            name="phone"
                            placeholder="e.g. 01712345678"
                            value="<?= htmlspecialchars((string) ($oldData['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                        <span id="recPhoneError" class="error-text"></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="shift">Shift:</label></td>
                    <td>
                        <select id="shift" name="shift" required>
                            <option value="" disabled <?= ($oldData['shift'] ?? '') === '' ? 'selected' : '' ?>>Select Shift</option>
                            <?php foreach ($shifts as $shiftKey => $shiftLabel): ?>
                                <option value="<?= htmlspecialchars($shiftKey, ENT_QUOTES, 'UTF-8') ?>" <?= ($oldData['shift'] ?? '') === $shiftKey ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($shiftLabel, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span id="recShiftError" class="error-text"></span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td class="btn-group">
                        <input type="submit" class="submit-btn" value="Save">
                        <button type="button" class="reset-btn" id="resetReceptionistBtn" onclick="resetAddReceptionistForm()">Reset</button>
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

    <script src="/Hospital-Management-System/Views/script.js?v=rec1"></script>
</body>
</html>