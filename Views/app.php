<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Check Appointments</title>
    <link rel="stylesheet" href="assets/common.css">
    <script src="assets/script.js" defer></script>
</head>
<body class="doctor-dashboard-page">

    <header class="doctor-header">
        <div class="doctor-info">
            <h1>Check Appointments</h1>
        </div>
    </header>

    <main class="dashboard-main">
        <form method="POST">
            <div>
                <label for="patient_id">Patient ID:</label>
                <input type="text" id="patient_id" name="patient_id" style="display: block; margin: auto;">
            </div>

            <br>

            <div>
                <label for="appointment_date">Appointment Date:</label>
                <input type="date" id="appointment_date" name="appointment_date" style="display: block; margin: auto;">
            </div>

            <br>

            <div>
                <label for="appointment_time">Appointment Time:</label>
                <input type="time" id="appointment_time" name="appointment_time" style="display: block; margin: auto;">
            </div>

            <br>

            <div class="dashboard-buttons">
                <button type="submit">Check Appointment</button>
            </div>
        </form>

        <br>

        <div class="dashboard-buttons">
            <button type="button" onclick="window.location.href='dash.html'">Back</button>
        </div>
    </main>

    <footer class="hospital-footer">
        <p>Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

</body>
</html>