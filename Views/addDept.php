<?php
// Direct access guard: prevent bypassing addDeptController.php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'addDept.php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/addDeptController.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$deptNameVal = htmlspecialchars((string) ($formData['deptName'] ?? ''), ENT_QUOTES, 'UTF-8');
$deptCodeVal = htmlspecialchars((string) ($formData['deptCode'] ?? ''), ENT_QUOTES, 'UTF-8');
$deptHeadVal = htmlspecialchars((string) ($formData['deptHead'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en-US" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Add Department', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=slate5">
</head>
<body>

    <header class="main-header">
        <h1>Add Department</h1>
    </header>

    <div class="doctor-container">
        <?php if (!empty($errors['deptName']) || !empty($errors['deptCode']) || !empty($errors['deptHead'])): ?>
            <div class="validation-notice" role="alert">
                Please fix the highlighted department fields before saving.
            </div>
        <?php endif; ?>

        <form action="/Hospital-Management-System/Controllers/addDeptController.php" method="post" onsubmit="return validateDepartmentForm()">
            <table class="form-table">
                <tr>
                    <td><label for="deptName">Department Name:</label></td>
                    <td>
                        <input
                            type="text"
                            id="deptName"
                            name="deptName"
                            maxlength="100"
                            value="<?= $deptNameVal ?>"
                            placeholder="Enter department name"
                            required
                        >
                        <span id="deptNameError" class="error-text"><?= htmlspecialchars((string) ($errors['deptName'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="deptCode">Department Code:</label></td>
                    <td>
                        <input
                            type="text"
                            id="deptCode"
                            name="deptCode"
                            maxlength="20"
                            value="<?= $deptCodeVal ?>"
                            placeholder="Enter department code (e.g., DEPT-01)"
                            required
                        >
                        <span id="deptCodeError" class="error-text"><?= htmlspecialchars((string) ($errors['deptCode'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="deptHead">Head of Department:</label></td>
                    <td>
                        <input
                            type="text"
                            id="deptHead"
                            name="deptHead"
                            maxlength="100"
                            value="<?= $deptHeadVal ?>"
                            placeholder="Enter head of department name"
                            required
                        >
                        <span id="deptHeadError" class="error-text"><?= htmlspecialchars((string) ($errors['deptHead'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td class="btn-group">
                        <input type="submit" class="submit-btn" value="Save">
                       <input type="button" class="reset-btn" value="Reset" onclick="resetAddDeptForm()">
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

   <script src="/Hospital-Management-System/Views/script.js?v=dept12"></script>
</body>
</html>