<?php
session_start();
var_dump($_SESSION);
$appointments = [];

if (isset($_SESSION["appointment_data"])) {
    $appointments[] = $_SESSION["appointment_data"];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>My Appointments</title>
    <link rel="stylesheet" href="common.css">
</head>

<body class="appointments-page">

    <div class="appointments-container">

        <div class="appointments-header">
            <h1>My Appointments</h1>
            <p>View your appointment information below.</p>
        </div>

        <div class="appointment-search">
    <input type="text" id="appointmentSearch"
           placeholder="Search by Appointment ID or Doctor Name...">

    <select id="statusFilter">
        <option value="">All Status</option>
        <option value="pending">Pending</option>
        <option value="confirmed">Confirmed</option>
    </select>
    </div>

        <div class="table-container">

            <table class="appointment-table" id="appointmentTable">

                <tr>
                    <th>Appointment ID</th>
                    <th>Doctor Name</th>
                    <th>Department</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>

                <?php foreach ($appointments as $index => $appointment): ?>
    <tr>
        <td><?php echo 101 + $index; ?></td>
        <td><?php echo htmlspecialchars($appointment["patient_name"]); ?></td>
        <td><?php echo htmlspecialchars($appointment["doctor"]); ?></td>
        <td><?php echo htmlspecialchars($appointment["department"]); ?></td>
        <td><?php echo htmlspecialchars($appointment["date"]); ?></td>
        <td><?php echo htmlspecialchars($appointment["time"]); ?></td>
        <td><?php echo htmlspecialchars($appointment["status"]); ?></td>
    </tr>
<?php endforeach; ?>

            </table>

            <p id="noAppointmentFound" style="display: none;">
             No Appointment Found!
            </p>

        </div>

        <div class="appointment-links">

            <a href="appointment.html">Book New Appointment</a>

            <a href="index.html">Back to Dashboard</a>

        </div>

    </div>

    <script src="script.js"></script>

</body>
</html>