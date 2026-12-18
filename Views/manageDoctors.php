<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors</title>
    <link rel="stylesheet" href="common.css">
</head>
<body>

    <header class="main-header">
        <h1>Manage Doctors</h1>
    </header>

    <div class="manage-container">
        <div class="search-box">
            <label for="doctorSearchInput">Doctor Search:</label>
            <input type="text" id="doctorSearchInput" placeholder="Enter name, ID, department, or phone..." oninput="searchDoctors()">
            <button type="button" onclick="searchDoctors()">Search</button>
        </div>

        <div class="table-container">
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>ID</th>
                        <th>Department</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Dr. Tariq Mahmud</td>
                        <td>DOC-101</td>
                        <td>Cardiology</td>
                        <td>01711-223344</td>
                        <td><a href="javascript:void(0)" class="remove-btn" onclick="removeDoctorRow(this)">Remove</a></td>
                    </tr>
                    <tr>
                        <td>Dr. Farhana Rahman</td>
                        <td>DOC-102</td>
                        <td>Neurology</td>
                        <td>01819-556677</td>
                        <td><a href="javascript:void(0)" class="remove-btn" onclick="removeDoctorRow(this)">Remove</a></td>
                    </tr>
                    <tr>
                        <td>Dr. Kamrul Hasan</td>
                        <td>DOC-103</td>
                        <td>Orthopedics</td>
                        <td>01912-889900</td>
                        <td><a href="javascript:void(0)" class="remove-btn" onclick="removeDoctorRow(this)">Remove</a></td>
                    </tr>
                    <tr>
                        <td>Dr. Nusrat Jahan</td>
                        <td>DOC-104</td>
                        <td>Pediatrics</td>
                        <td>01678-334455</td>
                        <td><a href="javascript:void(0)" class="remove-btn" onclick="removeDoctorRow(this)">Remove</a></td>
                    </tr>
                </tbody>
            </table>
            <span id="doctorNoResult" class="error-text"></span>
        </div>

        <a href="admin.php" class="back-btn" aria-label="Back to Admin Panel" title="Back to Admin Panel">
            Back
        </a>
    </div>

    <footer class="main-footer">
        <p>&copy; 2026 Hazratt Muhammad (sa.) International Hospital.</p>
        <p>All rights reserved</p>
    </footer>

    <script src="script.js"></script>

</body>
</html>