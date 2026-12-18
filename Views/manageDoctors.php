<?php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'manageDoctors.php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/ManageDoctorsController.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$doctorRows = (isset($doctors) && is_array($doctors)) ? $doctors : [];
?>
<!DOCTYPE html>
<html lang="en-US" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Manage Doctors', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=slate2">
</head>
<body>

    <header class="main-header">
        <h1>Manage Doctors</h1>
    </header>

    <div class="manage-container">
        <div class="search-box">
            <label for="doctorSearchInput">Doctor Search:</label>
            <input
                type="text"
                id="doctorSearchInput"
                maxlength="60"
                placeholder="Enter name, ID, department, or phone..."
                oninput="searchDoctors()"
            >
            <button type="button" onclick="searchDoctors()">Search</button>
            <span id="doctorSearchError" class="error-text" aria-live="polite"></span>
        </div>

        <div class="table-container">
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>ID</th>
                        <th>Department</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($doctorRows as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) ($row['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['department'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><a href="javascript:void(0)" class="remove-btn" onclick="removeDoctorRow(this)">Remove</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <span id="doctorNoResult" class="error-text"></span>
        </div>

        <a href="/Hospital-Management-System/Controllers/AdminController.php" class="back-btn" aria-label="Back to Admin Panel" title="Back to Admin Panel">
            Back
        </a>
    </div>

    <footer class="main-footer">
        <p>&copy; 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

    <script src="/Hospital-Management-System/Views/script.js?v=manage1"></script>

</body>
</html>