<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intake & Vitals Entry</title>

    <link rel="stylesheet" href="../assets/common.css">
    <script src="../assets/script.js" defer></script>

    <style>
        .error-message {
            color: red;
            font-size: 13px;
            display: block;
            margin-top: 5px;
        }

        .form-group {
            margin-bottom: 15px;
        }
    </style>
</head>

<body class="doctor-dashboard-page">

    <header class="doctor-header">
        <div class="doctor-info">
            <h1>Intake & Vitals Entry</h1>
        </div>
    </header>

    <main class="dashboard-main">

        <p class="welcome-text">Record patient vital signs details.</p>

        <form method="POST" action="../index.php?page=vitals">

            <div class="form-group">
                <label for="patient_id">Patient ID:</label>
                <br>
                <input type="text" id="patient_id" name="patient_id"
                    placeholder="e.g. PT-101"
                    value="<?= htmlspecialchars($formData['patient_id'] ?? '') ?>">

                <?php if (isset($errors['patient_id'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['patient_id']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="blood_pressure">Blood Pressure (mmHg):</label>
                <br>
                <input type="text" id="blood_pressure" name="blood_pressure"
                    placeholder="ideal 120/80"
                    value="<?= htmlspecialchars($formData['blood_pressure'] ?? '') ?>">

                <?php if (isset($errors['blood_pressure'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['blood_pressure']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="heart_rate">Heart Rate / Pulse (bpm):</label>
                <br>
                <input type="number" id="heart_rate" name="heart_rate"
                    placeholder="ideal 75"
                    value="<?= htmlspecialchars($formData['heart_rate'] ?? '') ?>">

                <?php if (isset($errors['heart_rate'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['heart_rate']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="temperature">Temperature (°F):</label>
                <br>
                <input type="number" step="0.1" id="temperature" name="temperature"
                    placeholder="ideal 98F"
                    value="<?= htmlspecialchars($formData['temperature'] ?? '') ?>">

                <?php if (isset($errors['temperature'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['temperature']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="spo2">Oxygen Saturation:</label>
                <br>
                <input type="number" id="spo2" name="spo2"
                    placeholder="ideal 98"
                    value="<?= htmlspecialchars($formData['spo2'] ?? '') ?>">

                <?php if (isset($errors['spo2'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['spo2']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="fluid_intake">Fluid / Food Intake (mL):</label>
                <br>
                <input type="number" id="fluid_intake" name="fluid_intake"
                    placeholder="e.g. 1500"
                    value="<?= htmlspecialchars($formData['fluid_intake'] ?? '') ?>">

                <?php if (isset($errors['fluid_intake'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['fluid_intake']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="fluid_output">Fluid Output (mL):</label>
                <br>
                <input type="number" id="fluid_output" name="fluid_output"
                    placeholder="e.g. 1200"
                    value="<?= htmlspecialchars($formData['fluid_output'] ?? '') ?>">

                <?php if (isset($errors['fluid_output'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['fluid_output']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="clinical_notes">Initial Assessment / Notes:</label>
                <br>
                <textarea id="clinical_notes" name="clinical_notes"
                    rows="3" cols="35"
                    placeholder="observations..."><?= htmlspecialchars($formData['clinical_notes'] ?? '') ?></textarea>

                <?php if (isset($errors['clinical_notes'])): ?>
                    <span class="error-message">
                        <?= htmlspecialchars($errors['clinical_notes']) ?>
                    </span>
                <?php endif; ?>
            </div>

            <?php if (isset($errors['general'])): ?>
                <p class="error-message">
                    <?= htmlspecialchars($errors['general']) ?>
                </p>
            <?php endif; ?>

            <div class="dashboard-buttons">
                <button type="submit">Save Intake & Vitals</button>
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

</body>
</html>
