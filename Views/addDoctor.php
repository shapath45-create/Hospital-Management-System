<?php
// Direct access guard: prevent bypassing AddDoctorController.php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'addDoctor.php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/AddDoctorController.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$validationErrors = (isset($errors) && is_array($errors)) ? $errors : [];
$oldData = (isset($formData) && is_array($formData)) ? $formData : [
    'docName'    => '',
    'docId'      => '',
    'department' => '',
    'phone'      => '',
];
$departments = [
    'Cardiology',
    'Neurology',
    'Orthopedics',
    'Pediatrics',
    'General Medicine',
    'Surgery',
];
?>
<!DOCTYPE html>
<html lang="en-US" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Add Doctor', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=black2">
</head>
<body>
    <header class="main-header">
        <h1>Add Doctor</h1>
    </header>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'saved' && is_array($savedDoctor ?? null)): ?>
        <div class="admin-status-bar">
            <span>
                Doctor saved in session:
                <strong><?= htmlspecialchars((string) ($savedDoctor['docName'] ?? ''), ENT_QUOTES, 'UTF-8') ?></strong>
                (<?= htmlspecialchars((string) ($savedDoctor['docId'] ?? ''), ENT_QUOTES, 'UTF-8') ?>)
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
        <form action="/Hospital-Management-System/Controllers/AddDoctorController.php" method="post" onsubmit="return validateDoctorForm()">
            <table class="form-table">
                <tr>
                    <td><label for="docName">Name:</label></td>
                    <td>
                        <input
                            type="text"
                            id="docName"
                            name="docName"
                            placeholder="Enter doctor's name"
                            value="<?= htmlspecialchars((string) ($oldData['docName'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                        <span id="nameError" class="error-text"></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="docId">ID:</label></td>
                    <td>
                        <input
                            type="text"
                            id="docId"
                            name="docId"
                            placeholder="e.g. DOC-101"
                            value="<?= htmlspecialchars((string) ($oldData['docId'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                        <span id="idError" class="error-text"></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="department">Department:</label></td>
                    <td>
                        <select id="department" name="department" required>
                            <option value="" disabled <?= ($oldData['department'] ?? '') === '' ? 'selected' : '' ?>>Select Department</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= htmlspecialchars($dept, ENT_QUOTES, 'UTF-8') ?>" <?= ($oldData['department'] ?? '') === $dept ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dept, ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span id="deptError" class="error-text"></span>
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
                        <span id="phoneError" class="error-text"></span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td class="btn-group">
                        <input type="submit" class="submit-btn" value="Save">
                        <input type="reset" class="reset-btn" value="Reset" onclick="resetFormDOM()">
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

    <script src="/Hospital-Management-System/Views/script.js"></script>
</body>
</html>