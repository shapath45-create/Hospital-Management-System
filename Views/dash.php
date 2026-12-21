<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
   <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css?v=slate9">
    <script src="Views/script.js" defer></script>
</head>
<body class="doctor-dashboard-page">

    <header class="doctor-header">
        <div class="doctor-info">
            <h1>Asif Khandaker</h1>
            <p>MBBS, FCPS | Medicine Department</p>
            <span>Doctor Portal</span>
        </div>
    </header>

    <main class="dashboard-main">
        <h2>Doctor Dashboard</h2>
        <p class="welcome-text">Welcome, Doctor! Manage your patients and medical activities.</p>

        <div class="dashboard-buttons">
            <button type="button" onclick="window.location.href='Views/app.php'">Check Appointments</button>
            <button type="button" onclick="window.location.href='Views/prescribe.php'">Prescribe Medicine</button>
            <button type="button" onclick="window.location.href='Views/history.php'">Check Treatment History</button>
            <button type="button" onclick="window.location.href='Views/vitals.php'">Intake & Vitals</button>
           
        </div>

        <div class="bottom-logout-area">
            <button type="button" class="logout-btn" onclick="window.location.href='login (1).html'">
                Logout
            </button>
        </div>
    </main>

    <footer class="hospital-footer">
        <p>Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

</body>
</html>