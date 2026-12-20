<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Appointments</title>

    <link rel="stylesheet" href="../assets/common.css">
    <script src="../assets/script.js" defer></script>

    <style>
        .error-message {
            color: red;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        .form-group {
            margin-bottom: 15px;
        }
    </style>
</head>

<body class="doctor-dashboard-page">

    <header class="doctor-header">
        <div class="doctor-info">
            <h1>Check Appointments</h1>
        </div>
    </header>

    <main class="dashboard-main">

        <form method="POST" action="index.php?page=appointments">

            <div class="form-group">
                <label for="patient_id">Patient ID:</label>

                <input
                    type="text"
                    id="patient_id"
                    name="patient_id"
                    value="<?= htmlspecialchars($formData['patient_id'] ?? '') ?>"
                    style="display: block; margin: auto;"
                >

                <?php if (isset($errors['patient_id'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['patient_id']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="appointment_date">Appointment Date:</label>

                <input
                    type="date"
                    id="appointment_date"
                    name="appointment_date"
                    value="<?= htmlspecialchars($formData['appointment_date'] ?? '') ?>"
                    style="display: block; margin: auto;"
                >

                <?php if (isset($errors['appointment_date'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['appointment_date']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="appointment_time">Appointment Time:</label>

                <input
                    type="time"
                    id="appointment_time"
                    name="appointment_time"
                    value="<?= htmlspecialchars($formData['appointment_time'] ?? '') ?>"
                    style="display: block; margin: auto;"
                >

                <?php if (isset($errors['appointment_time'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['appointment_time']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if (isset($errors['general'])): ?>
                <p class="error-message">
                    <?= htmlspecialchars($errors['general']) ?>
                </p>
            <?php endif; ?>

            <div class="dashboard-buttons">
                <button type="submit">Check Appointment</button>
            </div>

        </form>

        <br>

        <div class="dashboard-buttons">
            <button type="button"
                onclick="window.location.href='../index.php?page=dashboard'">
                Back
            </button>
        </div>

    </main>

    <footer class="hospital-footer">
        <p>Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

</body>
</html>