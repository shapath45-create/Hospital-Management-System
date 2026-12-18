<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>
    <link rel="stylesheet" href="/Hospital-Management-System/Views/common.css">
</head>
<body>

    <header class="main-header">
        <h1>Admin Panel</h1>
    </header>

    <nav class="navbar">
         <a href="/Hospital-Management-System/index.php">Home</a>
          <a href="/Hospital-Management-System/Views/login%20(1).php">Logout</a>
    </nav>

    <div class="admin-container">
        <form>
            <input type="checkbox" id="addToggle" class="add-toggle">

            <label for="addToggle" class="submit-btn">Add</label><br>

            <div class="add-options">
                <a href="addDoctor.php" class="role-link">Doctor</a>
                <a href="addReceptionist.php" class="role-link">Receptionist</a>
            </div>

            <a href="manageDoctors.php" class="login-btn">Manage Doctors</a><br>
            <a href="manageReceptionist.php" class="login-btn">Manage Receptionist</a><br>
            <a href="checkDetails.php" class="login-btn">Check Details</a><br>
            <a href="addDept.php" class="login-btn">Add Department</a><br>
            <a href="addWard.php" class="login-btn">Add Ward</a>
        </form>
    </div>

    <footer class="main-footer">
        <p>&copy; 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

</body>
</html>