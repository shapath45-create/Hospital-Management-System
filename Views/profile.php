<?php
session_start();

$success = "";
$errors = [];

$name = $_SESSION["patient_name"] ?? "Mehedi Hassan";
$email = $_SESSION["patient_email"] ?? "patient@example.com";
$phone = $_SESSION["patient_phone"] ?? "01700000000";
$address = $_SESSION["patient_address"] ?? "Dhaka, Bangladesh";
$previousProfileName = $_COOKIE["patient_profile_name"] ?? "No previous profile update found";
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");

    if (empty($name)) {
        $errors[] = "Name is required.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }

    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $errors[] = "Enter a valid phone number.";
    }

    if (empty($address)) {
        $errors[] = "Address is required.";
    }

    if (empty($errors)) {
        $_SESSION["patient_name"] = $name;
        $_SESSION["patient_email"] = $email;
        $_SESSION["patient_phone"] = $phone;
        $_SESSION["patient_address"] = $address;
        setcookie("patient_profile_name", $name, [
    "expires" => time() + (86400 * 7),
    "path" => "/",
    "httponly" => true,
    "samesite" => "Lax"
]);

        $success = "Profile updated successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Patient Profile</title>
    <link rel="stylesheet" href="common.css">
</head>

<body class="profile-page">

  <div class="profile-container">

    <div class="profile-header">
        <h1>My Profile</h1>
        <p>View or update your personal information.</p>
    </div>
    <p>
    Previous Profile Name:
    <?php echo htmlspecialchars($previousProfileName); ?>
</p>

    <form action="#" method="post" class="profile-form" id="profileForm" novalidate>
        <?php if (!empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <div class="success-message">
        <?php echo htmlspecialchars($success); ?>
    </div>
<?php endif; ?>

        <label for="name">Full Name:</label><br>
        <input type="text" id="name" name="name"
             value="<?php echo htmlspecialchars($name); ?>" required>

        <br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email"
              value="<?php echo htmlspecialchars($email); ?>" required>

        <br><br>

        <label for="phone">Phone Number:</label><br>
        <input type="tel" id="phone" name="phone"
              value="<?php echo htmlspecialchars($phone); ?>" required>

        <br><br>

        <label for="address">Address:</label><br>
       <textarea id="address" name="address"
          rows="3" cols="30"><?php echo htmlspecialchars($address); ?></textarea>

        <br><br>

        <button type="submit">Update Profile</button>
        <button type="reset">Reset</button>

    </form>
       </div>
    <p><a href="../index.html">Back to Dashboard</a></p>

    <script src="script.js"></script>

</body>
</html>