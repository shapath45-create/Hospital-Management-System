<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Hazratt Muhammad (sa.) International Hospital</title>
    <link rel="stylesheet" href="common.css">
</head>

<body>

    <header class="main-header">
        <h1>Hazratt Muhammad (sa.) International Hospital</h1>
        <p>Hospital Management System</p>
    </header>

    <div class="login-page">
        <div class="login-container">

            <div class="login-header">
                <h1>Login</h1>
                <p>Login to access your patient account.</p>
            </div>

            <form action="#" method="get" class="login-form" novalidate>

                <label for="userId">ID:</label><br>
                <input type="text" id="userId" name="userId"
                       placeholder="Enter integer ID (e.g., 101)" required>

                <br><br>

                <label for="password">Password:</label><br>
                <input type="password" id="password" name="password"
                       placeholder="Enter password (min 4 characters)" required>

                <br><br>

                <div class="btn-group">
                    <button type="submit" class="login-btn">Login</button>
                    <button type="reset" class="reset-btn">Clear</button>
                </div>

            </form>

            <p>Don't have an account?
                <a href="register.php">Register Here</a>
            </p>

            <p><a href="index.php">Back to Dashboard</a></p>

        </div>
    </div>

    <footer class="main-footer">
        <p>&copy; 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>