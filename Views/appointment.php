<?php
session_start();
var_dump($_SESSION);

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $patient_name = trim($_POST["patient_name"] ?? "");
    $department = $_POST["department"] ?? "";
    $doctor = $_POST["doctor"] ?? "";
    $date = $_POST["date"] ?? "";
    $time = $_POST["time"] ?? "";
    $reason = trim($_POST["reason"] ?? "");

    if (empty($patient_name)) {
        $errors[] = "Patient name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $patient_name)) {
        $errors[] = "Patient name should contain only letters.";
    }

    if (empty($department)) {
        $errors[] = "Please select a department.";
    }

    if (empty($doctor)) {
        $errors[] = "Please select a doctor.";
    }

    if (empty($date)) {
        $errors[] = "Please select appointment date.";
    } elseif ($date < date("Y-m-d")) {
        $errors[] = "Appointment date cannot be in the past.";
    }

    if (empty($time)) {
        $errors[] = "Please select preferred time.";
    }
if (empty($errors)) {
    $_SESSION["appointment_patient"] = $patient_name;

    $_SESSION["appointment_data"] = [
        "patient_name" => $patient_name,
        "doctor" => $doctor,
        "department" => $department,
        "date" => $date,
        "time" => $time,
        "reason" => $reason,
        "status" => "Pending"
    ];

    setcookie("appointment_patient", $patient_name, [
        "expires" => time() + (86400 * 7),
        "path" => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    $success = "Appointment request submitted successfully!";
}

        $success = "Appointment request submitted successfully!";
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Book Appointment</title> 
     <link rel="stylesheet" href="common.css">
</head>

<body class="booking-page">
<div class="booking-container">

    <div class="booking-header">
        <h1>Book an Appointment</h1>
        <p>Fill in the form to request an appointment.</p>
    </div> 
    <?php if (!empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="success-message">
        <p><?php echo htmlspecialchars($success); ?></p>
    </div>
<?php endif; ?>
   <form action="#" method="post" class="booking-form" id="appointmentForm" novalidate>

        <label for="patient_name">Patient Name:</label><br>
        <input type="text" id="patient_name"
       name="patient_name"
       value="<?php echo htmlspecialchars($_POST['patient_name'] ?? ($_SESSION['appointment_patient'] ?? '')); ?>"
       required>

        <br><br>

        <label for="department">Select Department:</label><br>
    

<select id="department" name="department" required>
    <option value="">Choose Department</option>
    <option value="cardiology" <?php if (($_POST['department'] ?? '') == 'cardiology') echo 'selected'; ?>>Cardiology</option>
    <option value="neurology" <?php if (($_POST['department'] ?? '') == 'neurology') echo 'selected'; ?>>Neurology</option>
    <option value="orthopedics" <?php if (($_POST['department'] ?? '') == 'orthopedics') echo 'selected'; ?>>Orthopedics</option>
</select>

        <br><br>

        <label for="doctor">Select Doctor:</label><br>

<select id="doctor" name="doctor" required>
    <option value="">Choose Doctor</option>
    <option value="DOC-101">Dr. Tariq Mahmud</option>
    <option value="DOC-102">Dr. Farhana Rahman</option>
    <option value="DOC-103">Dr. Kamrul Hasan</option>
    <option value="Dr. Nusrat Jahan">Dr. Nusrat Jahan</option>
</select>

        <br><br>

        <label for="date">Appointment Date:</label><br>
        <input type="date" id="date" name="date" required>

        <br><br>

        <label for="time">Preferred Time:</label><br>

        <select id="time" name="time" required>
            <option value="">Choose Time</option>
            <option value="10:00">10:00 AM</option>
            <option value="11:00">11:00 AM</option>
            <option value="12:00">12:00 PM</option>
            <option value="14:00">2:00 PM</option>
        </select>

        <br><br>

        <label for="reason">Reason for Appointment:</label><br>

        <textarea id="reason" name="reason"
                  rows="4" cols="30"
                  placeholder="Describe your problem"></textarea>

        <br><br>

        <button type="submit">Request Appointment</button>
        <button type="reset">Clear Form</button>

    </form> 
    <?php if (isset($_SESSION["appointment_patient"])): ?>
    <p>
        Patient Session:
        <?php echo htmlspecialchars($_SESSION["appointment_patient"]); ?>
    </p>
<?php endif; ?>
    </div>

    <p><a href="index.html">Back to Dashboard</a></p>

    <script src="script.js"></script>

</body>
</html>