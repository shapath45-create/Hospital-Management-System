<?php
// Direct access guard: prevent bypassing CheckDetailsController.php
$isDirectViewAccess =
    (isset($_SERVER['SCRIPT_FILENAME']) && realpath($_SERVER['SCRIPT_FILENAME']) === realpath(__FILE__)) ||
    (basename((string) ($_SERVER['SCRIPT_NAME'] ?? '')) === 'checkDetails.php');

if ($isDirectViewAccess) {
    header('Location: /Hospital-Management-System/Controllers/CheckDetailsController.php');
    exit;
}

$allowedThemes = ['light', 'dark'];
$activeTheme = (isset($theme) && in_array($theme, $allowedThemes, true)) ? $theme : 'light';
$patientRows = (isset($patients) && is_array($patients)) ? $patients : [];
?>
<!DOCTYPE html>
<html lang="en-US" data-theme="<?= htmlspecialchars($activeTheme, ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Check Details', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=slate4">
</head>
<body>

    <header class="main-header">
        <h1>Check Patient Details</h1>
    </header>

    <div class="details-container">
        <form class="search-box" action="#" method="get" onsubmit="return searchPatientDetails(event)">
            <label for="patientId">Patient ID:</label>
            <input
                type="text"
                id="patientId"
                name="patientId"
                maxlength="60"
                placeholder="Enter Patient ID (e.g., PAT-301)"
                oninput="searchPatientDetails()"
            >
            <button type="submit" class="submit-btn">Search</button>
            <span id="patientSearchError" class="error-text" aria-live="polite"></span>
        </form>

        <div class="table-container">
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Patient ID</th>
                        <th>Patient Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Condition</th>
                        <th>Appointed Doctor ID</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($patientRows as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) ($row['id'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['age'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['gender'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['condition'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string) ($row['doctorId'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <span id="patientNoResult" class="error-text"></span>
        </div>

        <a href="/Hospital-Management-System/Controllers/AdminController.php" class="back-btn" aria-label="Back to Admin Panel" title="Back to Admin Panel">
            Back
        </a>
    </div>

    <footer class="main-footer">
        <p>&copy; 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

    <script src="/Hospital-Management-System/Views/script.js?v=manage2"></script>

</body>
</html>