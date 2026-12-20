<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescribe Medicine</title>
    <link rel="stylesheet" href="assets/common.css">
    <script src="assets/script.js" defer></script>
</head>

<body class="doctor-dashboard-page">

    <header class="doctor-header">
        <div class="doctor-info">
            <h1>Prescribe Medicine</h1>
           </div>
    </header>

    <main class="dashboard-main">
      <form method="POST">

            <div>
                <label for="patient_id">Patient ID:</label>
                <br>
                <input type="text" id="patient_id" name="patient_id" required>
            </div>

            <br>

            <div>
                <label for="medicine">Medicine:</label>
                <br>
                <input type="text" id="medicine" name="medicine" required>
            </div>

            <br>

            <div>
                <label for="diagnosis">Diagnosis:</label>
                <br>
                <textarea id="diagnosis" name="diagnosis" rows="4" required></textarea>
            </div>

            <br>

            <div class="dashboard-buttons">
                <button type="submit">Submit Prescription</button>
            </div>

        </form>

        <br>

        <div class="dashboard-buttons">
            <button type="button" onclick="window.location.href='dash.html'">
                Back
            </button>
        </div>
    </main>

    <footer class="hospital-footer">
        <p>© 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

</body>

</html>