<?php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'manageReceptionist.php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/ManageReceptionistController.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$receptionistRows = (isset($receptionists) && is_array($receptionists)) ? $receptionists : [];
?>
<!DOCTYPE html>
<html lang="en-US" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Manage Receptionist', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=slate3">
</head>
<body>

    <header class="main-header">
        <h1>Manage Receptionist</h1>
    </header>

    <div class="manage-container">
        <div class="search-box">
            <label for="receptionistSearchInput">Receptionist Search:</label>
            <input
                type="text"
                id="receptionistSearchInput"
                maxlength="60"
                placeholder="Enter name, ID, shift, or phone..."
                oninput="searchReceptionists()"
            >
            <button type="button" onclick="searchReceptionists()">Search</button>
            <span id="receptionistSearchError" class="error-text" aria-live="polite"></span>
        </div>

        <div class="table-container">
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>ID</th>
                        <th>Shift</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($receptionistRows as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) ($row['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['shift'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><a href="javascript:void(0)" class="remove-btn" onclick="removeReceptionistRow(this)">Remove</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <span id="receptionistNoResult" class="error-text"></span>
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