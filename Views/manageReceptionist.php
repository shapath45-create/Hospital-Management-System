<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Receptionist</title>
    <link rel="stylesheet" href="common.css">
</head>
<body>

    <header class="main-header">
        <h1>Manage Receptionist</h1>
    </header>

    <div class="manage-container">
        <div class="search-box">
            <label for="receptionistSearchInput">Receptionist Search:</label>
            <input type="text" id="receptionistSearchInput" placeholder="Enter name, ID, shift, or phone..." oninput="searchReceptionists()">
            <button type="button" onclick="searchReceptionists()">Search</button>
        </div>

        <div class="table-container">
            <table class="appointment-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>ID</th>
                        <th>Shift</th>
                        <th>Phone</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Tanvir Ahmed</td>
                        <td>REC-201</td>
                        <td>Morning (8:00 AM - 4:00 PM)</td>
                        <td>01715-112233</td>
                        <td><a href="javascript:void(0)" class="remove-btn" onclick="removeReceptionistRow(this)">Remove</a></td>
                    </tr>
                    <tr>
                        <td>Maliha Karim</td>
                        <td>REC-202</td>
                        <td>Evening (4:00 PM - 12:00 AM)</td>
                        <td>01818-445566</td>
                        <td><a href="javascript:void(0)" class="remove-btn" onclick="removeReceptionistRow(this)">Remove</a></td>
                    </tr>
                    <tr>
                        <td>Sajibul Islam</td>
                        <td>REC-203</td>
                        <td>Night (12:00 AM - 8:00 AM)</td>
                        <td>01914-778899</td>
                        <td><a href="javascript:void(0)" class="remove-btn" onclick="removeReceptionistRow(this)">Remove</a></td>
                    </tr>
                </tbody>
            </table>
            <span id="receptionistNoResult" class="error-text"></span>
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