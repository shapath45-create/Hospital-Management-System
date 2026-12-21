<?php
session_start();

$errors = [];
$success = "";
$cookieName = $_COOKIE['patient_name'] ?? 'No previous registration found';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $dob = trim($_POST["dob"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

   if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
    $errors[] = "Please enter a valid Bangladeshi phone number.";
}

    $dobDate = DateTime::createFromFormat('!Y-m-d', $dob);
$today = new DateTime('today');

if (
    empty($dob) ||
    !$dobDate ||
    $dobDate->format('Y-m-d') !== $dob
) {
    $errors[] = "Please enter a valid date of birth.";
} elseif ($dobDate >= $today) {
    $errors[] = "Date of birth cannot be today or a future date.";
}

    if (empty($gender)) {
        $errors[] = "Please select gender.";
    }

    if (empty($address)) {
        $errors[] = "Address is required.";
    }

    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }

    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

   if (empty($errors)) {

    $_SESSION['patient_name'] = $name;

    setcookie("patient_name", $name, [
        'expires' => time() + (86400 * 7),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    $success = "Registration form submitted successfully!";
}
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Patient Registration</title> 
    <link rel="stylesheet" href="common.css">
</head>

<body class="register-page">
<header class="main-header">
    <h1>Hospital Management System</h1>
    <p>Patient Portal</p>
</header>

<nav class="navbar">
    <a href="index.html">Home</a>
    <a href="register.html">Register</a>
    <a href="login.html">Login</a>
    <a href="appointment.html">Book Appointment</a>
    <a href="my-appointments.html">My Appointments</a>
    <a href="profile.html">My Profile</a>
</nav>

  <div class="register-container">

    <div class="register-header page-title">
        <h1>Patient Registration</h1>
        <p>Create a new patient account.</p>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>

<?php endif; ?>

<p>
    Welcome back,
    <?php echo htmlspecialchars($cookieName); ?>!
</p>
<?php if (isset($_SESSION['patient_name'])): ?>
    <p>
        Patient Session:
        <?php echo htmlspecialchars($_SESSION['patient_name']); ?>
    </p>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="success-message">
        <p><?php echo htmlspecialchars($success); ?></p>
    </div>
<?php endif; ?>
    <form action="#" method="post" class="register-form" id="registerForm" novalidate>

        <label for="name">Full Name:</label><br>
        <input type="text" id="name" name="name"
               placeholder="Enter your full name" required>
        <br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email"
               placeholder="Enter your email" required>
        <br><br>

        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone"
               placeholder="Enter your phone number" required>
        <br><br>

        <label for="dob">Date of Birth:</label><br>
        <input type="date" id="dob" name="dob" required>
        <br><br>

        <label for="gender">Gender:</label><br>

        <select id="gender" name="gender" required>
            <option value="">Select Gender</option>
            <option value="male">Male</option>
            <option value="female">Female</option>
            <option value="other">Other</option>
        </select>

        <br><br>

        <label for="address">Address:</label><br>
        <textarea id="address" name="address"
                  rows="4" cols="30"
                  placeholder="Enter your address" required></textarea>

        <br><br>

        <label for="password">Password:</label><br>
        <input type="password" id="password"
               name="password" required>
        <br><br>

        <label for="confirm_password">Confirm Password:</label><br>
        <input type="password" id="confirm_password"
               name="confirm_password" required>
        <br><br>

        <button type="submit" class="submit-btn">Register</button>
        <button type="reset">Clear Form</button>

    </form>
    </div>

    <p>Already have an account?
      <a href="login.html">Login Here</a>
   <p>
    <a href="index.html" class="back-btn">Back to Dashboard</a>
</p>
<footer class="main-footer">
    <p>Hospital Management System</p>
    <p>Patient Panel | All Rights Reserved</p>
</footer>

<script src="script.js"></script>

</body>
</html>