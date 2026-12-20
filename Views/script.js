function welcomeMessage() {
    alert("Welcome to Hospital Management System!");
}

    // Patient Registration
var registerForm = document.getElementById("registerForm");

if (registerForm) {

    registerForm.addEventListener("submit", function(event) {

        var name = document.getElementById("name").value.trim();
        var email = document.getElementById("email").value.trim();
        var phone = document.getElementById("phone").value.trim();
        var dob = document.getElementById("dob").value;
        var gender = document.getElementById("gender").value;
        var address = document.getElementById("address").value.trim();
        var password = document.getElementById("password").value;
        var confirmPassword = document.getElementById("confirm_password").value;

        event.preventDefault();

        if (name == "" || email == "" || phone == "" ||
            dob == "" || gender == "" || address == "" ||
            password == "" || confirmPassword == "") {

            alert("Please fill in all fields.");

        }
        else if (!/^[A-Za-z ]+$/.test(name)) {

    alert("Name can contain only English letters and spaces.");

}

        else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

            alert("Please enter a valid email address.");

        }

      else if (!/^01[3-9][0-9]{8}$/.test(phone)) {

    alert("Please enter a valid Bangladesh mobile number.");

}

        else if (new Date(dob) >= new Date()) {

            alert("Date of Birth must be in the past.");

        }

        else if (password.length < 8) {

            alert("Password must be at least 8 characters long.");

        }

        else if (password != confirmPassword) {

            alert("Password and Confirm Password do not match.");

        }

        else {

            alert("Registration Successful!");

        }
    });
}

    // Add Doctor
function validateDoctorForm() {
    var nameInput = document.getElementById("docName");
    var idInput = document.getElementById("docId");
    var deptSelect = document.getElementById("department");
    var phoneInput = document.getElementById("phone");

    var nameError = document.getElementById("nameError");
    var idError = document.getElementById("idError");
    var deptError = document.getElementById("deptError");
    var phoneError = document.getElementById("phoneError");

    var name = nameInput.value.trim();
    var id = idInput.value.trim();
    var department = deptSelect.value;
    var phone = phoneInput.value.trim();

    var namePattern = /^[A-Za-z ]+$/;
    var intPattern = /^[0-9]+$/;
    var phonePattern = /^[0-9]{11}$/;

    if (nameError) nameError.innerHTML = "";
    if (idError) idError.innerHTML = "";
    if (deptError) deptError.innerHTML = "";
    if (phoneError) phoneError.innerHTML = "";

    nameInput.style.borderColor = "";
    idInput.style.borderColor = "";
    deptSelect.style.borderColor = "";
    phoneInput.style.borderColor = "";

    var isValid = true;

    if (name === "" || !namePattern.test(name)) {
        if (nameError) nameError.innerHTML = "Name must contain alphabets only.";
        nameInput.style.borderColor = "red";
        isValid = false;
    }

    if (id === "" || !intPattern.test(id)) {
        if (idError) idError.innerHTML = "ID must be an integer.";
        idInput.style.borderColor = "red";
        isValid = false;
    }

    if (department === "") {
        if (deptError) deptError.innerHTML = "Please select a department.";
        deptSelect.style.borderColor = "red";
        isValid = false;
    }

    if (!phonePattern.test(phone)) {
        if (phoneError) phoneError.innerHTML = "Phone must be an 11-digit integer.";
        phoneInput.style.borderColor = "red";
        isValid = false;
    }

    if (!isValid) {
        alert("Fillup all the field properly");
        return false;
    }
    return true;
}

function resetFormDOM() {
    var nameError = document.getElementById("nameError");
    var idError = document.getElementById("idError");
    var deptError = document.getElementById("deptError");
    var phoneError = document.getElementById("phoneError");

    if (nameError) nameError.innerHTML = "";
    if (idError) idError.innerHTML = "";
    if (deptError) deptError.innerHTML = "";
    if (phoneError) phoneError.innerHTML = "";

    var nameInput = document.getElementById("docName");
    var idInput = document.getElementById("docId");
    var deptSelect = document.getElementById("department");
    var phoneInput = document.getElementById("phone");

    if (nameInput) nameInput.style.borderColor = "";
    if (idInput) idInput.style.borderColor = "";
    if (deptSelect) deptSelect.style.borderColor = "";
    if (phoneInput) phoneInput.style.borderColor = "";
}

    // Add Receptionist
function validateReceptionistForm() {
    var nameInput = document.getElementById("recName");
    var idInput = document.getElementById("recId");
    var phoneInput = document.getElementById("phone");
    var shiftSelect = document.getElementById("shift");

    var nameError = document.getElementById("recNameError");
    var idError = document.getElementById("recIdError");
    var phoneError = document.getElementById("recPhoneError");
    var shiftError = document.getElementById("recShiftError");

    var name = nameInput.value.trim();
    var id = idInput.value.trim();
    var phone = phoneInput.value.trim();
    var shift = shiftSelect.value;

    var namePattern = /^[A-Za-z ]+$/;
    var intPattern = /^[0-9]+$/;
    var phonePattern = /^[0-9]{11}$/;

    if (nameError) nameError.innerHTML = "";
    if (idError) idError.innerHTML = "";
    if (phoneError) phoneError.innerHTML = "";
    if (shiftError) shiftError.innerHTML = "";

    nameInput.style.borderColor = "";
    idInput.style.borderColor = "";
    phoneInput.style.borderColor = "";
    shiftSelect.style.borderColor = "";

    var isValid = true;

    if (name === "" || !namePattern.test(name)) {
        if (nameError) nameError.innerHTML = "Name must contain alphabets only.";
        nameInput.style.borderColor = "red";
        isValid = false;
    }

    if (id === "" || !intPattern.test(id)) {
        if (idError) idError.innerHTML = "ID must be an integer.";
        idInput.style.borderColor = "red";
        isValid = false;
    }

    if (!phonePattern.test(phone)) {
        if (phoneError) phoneError.innerHTML = "Phone must be an 11-digit integer.";
        phoneInput.style.borderColor = "red";
        isValid = false;
    }

    if (shift === "") {
        if (shiftError) shiftError.innerHTML = "Please select a shift.";
        shiftSelect.style.borderColor = "red";
        isValid = false;
    }

    if (!isValid) {
        alert("Fillup all the field properly");
        return false;
    }

    return true;
}

function resetReceptionistFormDOM() {
    var nameError = document.getElementById("recNameError");
    var idError = document.getElementById("recIdError");
    var phoneError = document.getElementById("recPhoneError");
    var shiftError = document.getElementById("recShiftError");

    if (nameError) nameError.innerHTML = "";
    if (idError) idError.innerHTML = "";
    if (phoneError) phoneError.innerHTML = "";
    if (shiftError) shiftError.innerHTML = "";

    var nameInput = document.getElementById("recName");
    var idInput = document.getElementById("recId");
    var phoneInput = document.getElementById("phone");
    var shiftSelect = document.getElementById("shift");

    if (nameInput) nameInput.style.borderColor = "";
    if (idInput) idInput.style.borderColor = "";
    if (phoneInput) phoneInput.style.borderColor = "";
    if (shiftSelect) shiftSelect.style.borderColor = "";
}

// Add Department Form
function validateDepartmentForm() {
    var nameInput = document.getElementById("deptName");
    var codeInput = document.getElementById("deptCode");
    var headInput = document.getElementById("deptHead");

    var nameError = document.getElementById("deptNameError");
    var codeError = document.getElementById("deptCodeError");
    var headError = document.getElementById("deptHeadError");

    var name = nameInput.value.trim();
    var code = codeInput.value.trim();
    var head = headInput.value.trim();

    var alphaPattern = /^[A-Za-z ]+$/;
    var codePattern = /^[A-Za-z0-9-]+$/;

    if (nameError) nameError.innerHTML = "";
    if (codeError) codeError.innerHTML = "";
    if (headError) headError.innerHTML = "";

    nameInput.style.borderColor = "";
    codeInput.style.borderColor = "";
    headInput.style.borderColor = "";

    var isValid = true;

    if (name === "" || !alphaPattern.test(name)) {
        if (nameError) nameError.innerHTML = "Department name must contain alphabets only.";
        nameInput.style.borderColor = "red";
        isValid = false;
    }

    if (code === "" || !codePattern.test(code)) {
        if (codeError) codeError.innerHTML = "Department code must be valid (e.g., DEPT-01).";
        codeInput.style.borderColor = "red";
        isValid = false;
    }

    if (head === "" || !alphaPattern.test(head)) {
        if (headError) headError.innerHTML = "Head of department must contain alphabets only.";
        headInput.style.borderColor = "red";
        isValid = false;
    }

    if (!isValid) {
        alert("Fillup all the field properly");
        return false;
    }

    return true;
}

function resetDepartmentFormDOM() {
    var nameError = document.getElementById("deptNameError");
    var codeError = document.getElementById("deptCodeError");
    var headError = document.getElementById("deptHeadError");

    if (nameError) nameError.innerHTML = "";
    if (codeError) codeError.innerHTML = "";
    if (headError) headError.innerHTML = "";

    var nameInput = document.getElementById("deptName");
    var codeInput = document.getElementById("deptCode");
    var headInput = document.getElementById("deptHead");

    if (nameInput) nameInput.style.borderColor = "";
    if (codeInput) codeInput.style.borderColor = "";
    if (headInput) headInput.style.borderColor = "";
}

// Add Ward
function validateWardForm() {
    var nameInput = document.getElementById("wardName");
    var codeInput = document.getElementById("wardCode");
    var bedsInput = document.getElementById("totalBeds");

    var nameError = document.getElementById("wardNameError");
    var codeError = document.getElementById("wardCodeError");
    var bedsError = document.getElementById("wardBedsError");

    var name = nameInput.value.trim();
    var code = codeInput.value.trim();
    var beds = bedsInput.value.trim();

    var alphaPattern = /^[A-Za-z ]+$/;
    var codePattern = /^[A-Za-z0-9-]+$/;
    var intPattern = /^[0-9]+$/;

    if (nameError) nameError.innerHTML = "";
    if (codeError) codeError.innerHTML = "";
    if (bedsError) bedsError.innerHTML = "";

    nameInput.style.borderColor = "";
    codeInput.style.borderColor = "";
    bedsInput.style.borderColor = "";

    var isValid = true;

    if (name === "" || !alphaPattern.test(name)) {
        if (nameError) nameError.innerHTML = "Ward name must contain alphabets only.";
        nameInput.style.borderColor = "red";
        isValid = false;
    }

    if (code === "" || !codePattern.test(code)) {
        if (codeError) codeError.innerHTML = "Ward code must be valid (e.g., WARD-01).";
        codeInput.style.borderColor = "red";
        isValid = false;
    }

    if (beds === "" || !intPattern.test(beds) || parseInt(beds, 10) < 1) {
        if (bedsError) bedsError.innerHTML = "Total beds must be an integer (at least 1).";
        bedsInput.style.borderColor = "red";
        isValid = false;
    }

    if (!isValid) {
        alert("Fillup all the field properly");
        return false;
    }

    return true;
}

function resetWardFormDOM() {
    var nameError = document.getElementById("wardNameError");
    var codeError = document.getElementById("wardCodeError");
    var bedsError = document.getElementById("wardBedsError");

    if (nameError) nameError.innerHTML = "";
    if (codeError) codeError.innerHTML = "";
    if (bedsError) bedsError.innerHTML = "";

    var nameInput = document.getElementById("wardName");
    var codeInput = document.getElementById("wardCode");
    var bedsInput = document.getElementById("totalBeds");

    if (nameInput) nameInput.style.borderColor = "";
    if (codeInput) codeInput.style.borderColor = "";
    if (bedsInput) bedsInput.style.borderColor = "";
}

// Manage Doctors Search
function searchDoctors() {
    var searchInput = document.getElementById("doctorSearchInput");
    var noResultSpan = document.getElementById("doctorNoResult");
    var tableBody = document.querySelector(".appointment-table tbody");

    if (!searchInput || !tableBody) return;

    var searchText = searchInput.value.trim().toLowerCase();
    var rows = tableBody.getElementsByTagName("tr");
    var matchedCount = 0;

    for (var i = 0; i < rows.length; i++) {
        var rowData = rows[i].textContent.toLowerCase();

        if (searchText === "" || rowData.indexOf(searchText) !== -1) {
            rows[i].style.display = "";
            matchedCount++;
        } else {
            rows[i].style.display = "none";
        }
    }

    if (noResultSpan) {
        if (matchedCount === 0) {
            noResultSpan.innerHTML = "No doctor found matching \"" + searchInput.value.trim() + "\".";
        } else {
            noResultSpan.innerHTML = "";
        }
    }
}

// Remove Doctor Row
function removeDoctorRow(linkElement) {
    var row = linkElement.closest("tr");
    if (!row || !row.parentNode) return;

    var doctorName = row.cells[0] ? row.cells[0].textContent.trim() : "this doctor";
    var confirmed = confirm("Are you sure you want to remove " + doctorName + "?");

    if (confirmed) {
        row.parentNode.removeChild(row);
        searchDoctors();
    }
}

// Check Patient Details
function searchPatientDetails(event) {
    if (event) {
        event.preventDefault();
    }

    var searchInput = document.getElementById("patientId");
    var noResultSpan = document.getElementById("patientNoResult");
    var tableBody = document.querySelector(".details-container .appointment-table tbody");

    if (!searchInput || !tableBody) return false;

    var query = searchInput.value.trim().toLowerCase();
    var rows = tableBody.getElementsByTagName("tr");
    var matchedCount = 0;

    for (var i = 0; i < rows.length; i++) {
        var rowText = rows[i].textContent.toLowerCase();

        if (query === "" || rowText.indexOf(query) !== -1) {
            rows[i].style.display = "";
            matchedCount++;
        } else {
            rows[i].style.display = "none";
        }
    }

    if (noResultSpan) {
        if (matchedCount === 0) {
            noResultSpan.innerHTML = "No patient found matching \"" + searchInput.value.trim() + "\".";
        } else {
            noResultSpan.innerHTML = "";
        }
    }
    return false;
}

// Manage Receptionist
function searchReceptionists() {
    var searchInput = document.getElementById("receptionistSearchInput");
    var noResultSpan = document.getElementById("receptionistNoResult");
    var tableBody = document.querySelector(".manage-container .appointment-table tbody");

    if (!searchInput || !tableBody) return;

    var query = searchInput.value.trim().toLowerCase();
    var rows = tableBody.getElementsByTagName("tr");
    var matchedCount = 0;

    for (var i = 0; i < rows.length; i++) {
        var rowText = rows[i].textContent.toLowerCase();

        if (query === "" || rowText.indexOf(query) !== -1) {
            rows[i].style.display = "";
            matchedCount++;
        } else {
            rows[i].style.display = "none";
        }
    }

    if (noResultSpan) {
        if (matchedCount === 0) {
            noResultSpan.innerHTML = "No receptionist found matching \"" + searchInput.value.trim() + "\".";
        } else {
            noResultSpan.innerHTML = "";
        }
    }
}

function removeReceptionistRow(linkElement) {
    var row = linkElement.closest("tr");
    if (!row || !row.parentNode) return;

    var receptionistName = row.cells[0] ? row.cells[0].textContent.trim() : "this receptionist";
    var confirmed = confirm("Are you sure you want to remove " + receptionistName + "?");

    if (confirmed) {
        row.parentNode.removeChild(row);
        searchReceptionists();
    }
}

const appointmentForm = document.getElementById("appointmentForm");

if (appointmentForm) {

    appointmentForm.addEventListener("submit", function(event) {

        event.preventDefault();

        const patientName = document.getElementById("patient_name").value.trim();
        const department = document.getElementById("department").value;
        const doctor = document.getElementById("doctor").value;
        const appointmentDate = document.getElementById("date").value;
        const appointmentTime = document.getElementById("time").value;


        if (!/^[A-Za-z ]+$/.test(patientName)) {
    alert("Patient name should contain only letters.");
    return;
        }

        if (department === "") {
            alert("Please select a department.");
            return;
        }

        if (doctor === "") {
            alert("Please select a doctor.");
            return;
        }

        if (appointmentDate === "") {
            alert("Please select appointment date.");
            return;
        }

        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const selectedDate = new Date(appointmentDate + "T00:00:00");

        if (selectedDate < today) {
            alert("Appointment date cannot be in the past.");
            return;
        }

        if (appointmentTime === "") {
            alert("Please select preferred time.");
            return;
        }

        alert("Appointment request submitted successfully!");

        appointmentForm.reset();

    });

}

const profileForm = document.getElementById("profileForm");

if (profileForm) {

    profileForm.addEventListener("submit", function(event) {

        event.preventDefault();

        const name = document.getElementById("name").value.trim();
        const email = document.getElementById("email").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const address = document.getElementById("address").value.trim();

        if (name === "") {
            alert("Please enter your full name.");
            return;
        }

        if (!/^[A-Za-z ]+$/.test(name)) {
            alert("Name should contain only letters.");
            return;
        }

        if (email === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            alert("Please enter a valid email address.");
            return;
        }

        if (!/^01[3-9][0-9]{8}$/.test(phone)) {
            alert("Please enter a valid Bangladeshi phone number.");
            return;
        }

        if (address === "") {
            alert("Please enter your address.");
            return;
        }

        alert("Profile updated successfully!");

    });

}

function searchPatientDoctors() {

    const input = document.getElementById("doctorSearch").value.toLowerCase();
    const table = document.getElementById("doctorTable");
    const rows = table.getElementsByTagName("tr");
    const noDoctorFound = document.getElementById("noDoctorFound");

    let found = 0;

    

    if (found === 0) {
        noDoctorFound.style.display = "block";
    } else {
        noDoctorFound.style.display = "none";
    }
}

function searchPrescriptions() {

    const input = document.getElementById("prescriptionSearch").value.toLowerCase();
    const table = document.getElementById("prescriptionTable");
    const rows = table.getElementsByTagName("tr");
    const noPrescriptionFound = document.getElementById("noPrescriptionFound");

    let found = 0;

    for (let i = 1; i < rows.length; i++) {

        const doctorName = rows[i].getElementsByTagName("td")[0].textContent.toLowerCase();
        const diagnosis = rows[i].getElementsByTagName("td")[1].textContent.toLowerCase();
        const medicine = rows[i].getElementsByTagName("td")[2].textContent.toLowerCase();

        if (doctorName.includes(input) ||
            diagnosis.includes(input) ||
            medicine.includes(input)) {

            rows[i].style.display = "";
            found++;

        } else {

            rows[i].style.display = "none";

        }
    }

    if (found === 0) {
        noPrescriptionFound.style.display = "block";
    } else {
        noPrescriptionFound.style.display = "none";
    }
}  


const appointmentTable = document.getElementById("appointmentTable");

if (appointmentTable) {

    const searchInput = document.getElementById("appointmentSearch");
    const statusFilter = document.getElementById("statusFilter");

    function filterAppointments() {

        const searchValue = searchInput.value.toLowerCase();
        const selectedStatus = statusFilter.value.toLowerCase();

        const rows = appointmentTable.getElementsByTagName("tr");
        const noAppointmentFound = document.getElementById("noAppointmentFound");

        let found = 0;

        for (let i = 1; i < rows.length; i++) {

            const appointmentID = rows[i].cells[0].textContent.toLowerCase();
            const doctorName = rows[i].cells[1].textContent.toLowerCase();
            const status = rows[i].cells[5].textContent.toLowerCase();

            const matchesSearch =
                appointmentID.includes(searchValue) ||
                doctorName.includes(searchValue);

            const matchesStatus =
                selectedStatus === "" || status === selectedStatus;

            if (matchesSearch && matchesStatus) {
                rows[i].style.display = "";
                found++;
            } else {
                rows[i].style.display = "none";
            }
        }

        noAppointmentFound.style.display =
            found === 0 ? "block" : "none";
    }

    searchInput.addEventListener("input", filterAppointments);
    statusFilter.addEventListener("change", filterAppointments);
} 

document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.querySelector(".login-form");
    const userIdInput = document.getElementById("userId");
    const passwordInput = document.getElementById("password");

    if (!loginForm || !userIdInput || !passwordInput) return;

    function createErrorElement(id) {
        const span = document.createElement("span");
        span.id = id;
        span.style.color = "#e74c3c";
        span.style.fontSize = "13px";
        span.style.display = "none";
        span.style.marginTop = "4px";
        span.style.marginBottom = "8px";
        return span;
    }

    const idError = createErrorElement("idError");
    const passwordError = createErrorElement("passwordError");

    userIdInput.insertAdjacentElement("afterend", idError);
    passwordInput.insertAdjacentElement("afterend", passwordError);

    function setFieldError(inputEl, errorEl, message) {
        inputEl.style.border = "1.5px solid #e74c3c";
        errorEl.textContent = message;
        errorEl.style.display = "block";
    }

    function clearFieldError(inputEl, errorEl) {
        inputEl.style.border = "1px solid #ccc";
        errorEl.textContent = "";
        errorEl.style.display = "none";
    }

    userIdInput.addEventListener("input", function () {
        clearFieldError(userIdInput, idError);
    });

    passwordInput.addEventListener("input", function () {
        clearFieldError(passwordInput, passwordError);
    });

    loginForm.addEventListener("reset", function () {
        clearFieldError(userIdInput, idError);
        clearFieldError(passwordInput, passwordError);
    });

    loginForm.addEventListener("submit", function (event) {
        clearFieldError(userIdInput, idError);
        clearFieldError(passwordInput, passwordError);

        let isValid = true;
        const rawId = userIdInput.value.trim();
        const password = passwordInput.value;

        if (!/^-?\d+$/.test(rawId)) {
            setFieldError(userIdInput, idError, "ID must be an integer.");
            isValid = false;
        }

        if (password.length < 4) {
            setFieldError(passwordInput, passwordError, "Password must be at least 4 characters.");
            isValid = false;
        }

        if (!isValid) {
            event.preventDefault();
        }
    });
});



document.addEventListener("DOMContentLoaded", () => {
    // 1. Helper Function: DOM Manipulation-এর মাধ্যমে ফর্মের নিচে মেসেজ ও রেজাল্ট বক্স তৈরি
    function showFeedback(form, message, isSuccess = true) {
        let feedbackBox = form.querySelector(".js-feedback-box");
        if (!feedbackBox) {
            feedbackBox = document.createElement("div");
            feedbackBox.className = "js-feedback-box";
            feedbackBox.style.marginTop = "15px";
            feedbackBox.style.padding = "12px";
            feedbackBox.style.borderRadius = "6px";
            feedbackBox.style.fontWeight = "bold";
            feedbackBox.style.textAlign = "center";
            form.appendChild(feedbackBox);
        }

        feedbackBox.style.backgroundColor = isSuccess ? "#d4edda" : "#f8d7da";
        feedbackBox.style.color = isSuccess ? "#155724" : "#721c24";
        feedbackBox.style.border = isSuccess ? "1px solid #c3e6cb" : "1px solid #f5c6cb";
        feedbackBox.innerHTML = message;
    }

    // Patient ID ভ্যালিডেশন ফাংশন (ফরম্যাট: PT-101)
    function isValidPatientID(id) {
        const pattern = /^PT-\d{3,}$/i;
        return pattern.test(id.trim());
    }

    const pageTitle = document.title;

    // ==========================================
    // 1. DASHBOARD PAGE (dash.html) - DOM Manipulation
    // ==========================================
    if (pageTitle.includes("Doctor Dashboard")) {
        const welcomeText = document.querySelector(".welcome-text");
        if (welcomeText) {
            const hour = new Date().getHours();
            let greeting = "Good Evening";
            if (hour < 12) greeting = "Good Morning";
            else if (hour < 18) greeting = "Good Afternoon";

            const dateStr = new Date().toLocaleDateString("en-US", {
                weekday: "long", year: "numeric", month: "short", day: "numeric"
            });

            welcomeText.innerHTML = `${greeting}, <strong>Dr. Asif Khandaker</strong>! <br><small>Today is ${dateStr}</small>`;
        }
    }

    // ==========================================
    // 2. CHECK APPOINTMENTS PAGE (app.html)
    // ==========================================
    if (pageTitle.includes("Check Appointments")) {
        const form = document.querySelector("form");
        const dateInput = document.getElementById("appointment_date");

        // আজকের আগের তারিখ সিলেক্ট করা বন্ধ করা (DOM Attribute Manipulation)
        const today = new Date().toISOString().split("T")[0];
        if (dateInput) dateInput.setAttribute("min", today);

        form.addEventListener("submit", (e) => {
            e.preventDefault(); // পেজ রিলোড বন্ধ করবে

            const patientId = document.getElementById("patient_id").value.trim().toUpperCase();
            const appDate = dateInput.value;
            const appTime = document.getElementById("appointment_time").value;

            // Validation
            if (!isValidPatientID(patientId)) {
                showFeedback(form, "❌ Invalid Patient ID! Use format like 'PT-101'.", false);
                return;
            }
            if (appDate < today) {
                showFeedback(form, "❌ Appointment date cannot be in the past!", false);
                return;
            }

            // DOM Manipulation: অ্যাপয়েন্টমেন্ট কনফার্মেশন কার্ড দেখানো
            showFeedback(
                form,
                `✅ Appointment Confirmed!<br>Patient: <strong>${patientId}</strong> | Date: ${appDate} | Time: ${appTime}`,
                true
            );
        });
    }

    // ==========================================
    // 3. PRESCRIBE MEDICINE PAGE (Prescribe.html)
    // ==========================================
    if (pageTitle.includes("Prescribe Medicine")) {
        const form = document.querySelector("form");

        // DOM Manipulation: প্রেসক্রিপশন লিস্ট দেখানোর জন্য নিচে একটি কন্টেইনার তৈরি
        const listContainer = document.createElement("div");
        listContainer.style.marginTop = "20px";
        listContainer.innerHTML = "<h3>Recent Prescriptions (Session)</h3><ul id='rx_list' style='list-style:none; padding:0;'></ul>";
        form.parentNode.insertBefore(listContainer, form.nextSibling);

        form.addEventListener("submit", (e) => {
            e.preventDefault();

            const patientId = document.getElementById("patient_id").value.trim().toUpperCase();
            const medicine = document.getElementById("medicine").value.trim();
            const diagnosis = document.getElementById("diagnosis").value.trim();

            // Validation
            if (!isValidPatientID(patientId)) {
                showFeedback(form, "❌ Invalid Patient ID! Example: PT-101", false);
                return;
            }
            if (medicine.length < 3) {
                showFeedback(form, "❌ Please enter a valid medicine name (min 3 characters).", false);
                return;
            }
            if (diagnosis.length < 5) {
                showFeedback(form, "❌ Diagnosis details are too short.", false);
                return;
            }

            showFeedback(form, `✅ Prescription saved for ${patientId}!`, true);

            // DOM Manipulation: নতুন প্রেসক্রিপশন লিস্টে যোগ করা
            const rxList = document.getElementById("rx_list");
            const li = document.createElement("li");
            li.style.background = "#f1f8ff";
            li.style.border = "1px solid #cce5ff";
            li.style.padding = "10px";
            li.style.marginBottom = "8px";
            li.style.borderRadius = "5px";
            li.innerHTML = `<strong>${patientId}</strong> — 💊 <em>${medicine}</em> <br> <small>Diagnosis: ${diagnosis}</small>`;
            rxList.prepend(li);

            form.reset();
        });
    }

    // ==========================================
    // 4. CHECK PATIENT REPORTS (history.html)
    // ==========================================
    if (pageTitle.includes("Check Patient Reports")) {
        const forms = document.querySelectorAll("form");
        const reviewForm = forms[1]; // দ্বিতীয় ফর্মটি হলো Doctor Review Note
        const idInput = document.getElementById("review_patient_id");
        const nameInput = document.getElementById("review_patient_name");

        // ডামি ডাটাবেস (Auto-fill করার জন্য)
        const patientsDB = {
            "PT-101": "Nadia Islam",
            "PT-102": "Tariq Mahmud",
            "PT-103": "Rohan Chowdhury",
            "PT-104": "Farhana Akter",
            "PT-105": "Mahmudul Hasan"
        };

        // DOM Manipulation: Patient ID টাইপ করলে অটোমেটিক নাম বসে যাবে
        idInput.addEventListener("input", () => {
            const val = idInput.value.trim().toUpperCase();
            if (patientsDB[val]) {
                nameInput.value = patientsDB[val];
            }
        });

        reviewForm.addEventListener("submit", (e) => {
            e.preventDefault();

            const pId = idInput.value.trim().toUpperCase();
            const pName = nameInput.value.trim();
            const statusSelect = document.getElementById("review_status");
            const statusText = statusSelect.options[statusSelect.selectedIndex].text;
            const statusVal = statusSelect.value;
            const remark = document.getElementById("doctor_remark").value.trim();

            // Validation
            if (!isValidPatientID(pId)) {
                showFeedback(reviewForm, "❌ Invalid Patient ID! Format: PT-101", false);
                return;
            }
            if (remark.length < 5) {
                showFeedback(reviewForm, "❌ Please write a meaningful clinical remark.", false);
                return;
            }

            // DOM Manipulation: সরাসরি উপরের রিপোর্ট টেবিলে নতুন রো (Row) যোগ করা
            const tableBody = document.querySelector("table tbody");
            const newRow = document.createElement("tr");

            // Critical হলে রো-এর রঙ লালচে হবে
            if (statusVal === "critical") {
                newRow.style.backgroundColor = "#ffe6e6";
                newRow.style.fontWeight = "bold";
            }

            const today = new Date().toISOString().split("T")[0];
            newRow.innerHTML = `
                <td>${pId}</td>
                <td>${pName}</td>
                <td>N/A</td>
                <td>Doctor Review (${today})</td>
                <td><strong>[${statusText}]</strong> ${remark}</td>
            `;
            tableBody.appendChild(newRow);

            showFeedback(reviewForm, `✅ Review added to the report table for ${pName}!`, true);
            reviewForm.reset();
        });
    }

    // ==========================================
    // 5. INTAKE & VITALS ENTRY (vitals.html)
    // ==========================================
    if (pageTitle.includes("Intake & Vitals Entry")) {
        const form = document.querySelector("form");

        form.addEventListener("submit", (e) => {
            e.preventDefault();

            const pId = document.getElementById("patient_id").value.trim().toUpperCase();
            const bp = document.getElementById("blood_pressure").value.trim();
            const hr = parseInt(document.getElementById("heart_rate").value);
            const temp = parseFloat(document.getElementById("temperature").value);
            const spo2 = parseInt(document.getElementById("spo2").value);
            const intake = parseInt(document.getElementById("fluid_intake").value) || 0;
            const output = parseInt(document.getElementById("fluid_output").value) || 0;

            // Validation
            if (!isValidPatientID(pId)) {
                showFeedback(form, "❌ Invalid Patient ID! Use format like PT-101.", false);
                return;
            }
            if (!/^\d{2,3}\/\d{2,3}$/.test(bp)) {
                showFeedback(form, "❌ Invalid Blood Pressure! Use format like 120/80.", false);
                return;
            }
            if (hr < 30 || hr > 220) {
                showFeedback(form, "❌ Heart Rate must be between 30 and 220 bpm.", false);
                return;
            }
            if (temp < 90 || temp > 110) {
                showFeedback(form, "❌ Temperature must be between 90°F and 110°F.", false);
                return;
            }
            if (spo2 < 50 || spo2 > 100) {
                showFeedback(form, "❌ Oxygen Saturation (SpO2) must be between 50% and 100%.", false);
                return;
            }

            // DOM Manipulation: ফ্লুইড ব্যালেন্স ক্যালকুলেশন ও অ্যাবনরমাল অ্যালার্ট
            const fluidBalance = intake - output;
            let alerts = [];
            if (spo2 < 95) alerts.push("⚠️ Low SpO2");
            if (temp > 100.4) alerts.push("⚠️ Fever Detected");
            if (hr > 100 || hr < 60) alerts.push("⚠️ Abnormal Heart Rate");

            const alertMsg = alerts.length > 0 ? `<br><span style="color:#b30000;">Alerts: ${alerts.join(", ")}</span>` : "<br>All vitals within normal range.";

            showFeedback(
                form,
                `✅ Vitals Recorded for <strong>${pId}</strong>!<br>Net Fluid Balance: <strong>${fluidBalance} mL</strong> ${alertMsg}`,
                true
            );
        });
    }
});

//addDoctor://

function resetAddDoctorForm() {
    const form = document.querySelector('.doctor-container form');
    const baseUrl = window.location.pathname;
    const clearUrl = `${baseUrl}?draft_action=clear`;

    if (form) {
        form.reset();
    }

    ['docName', 'docId', 'phone'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });

    const deptEl = document.getElementById('department');
    if (deptEl) deptEl.selectedIndex = 0;

    document.querySelectorAll('.doctor-container .error-text').forEach((el) => {
        el.textContent = '';
    });

    const notice = document.querySelector('.validation-notice');
    if (notice) notice.remove();

    fetch(clearUrl, {
        method: 'POST',
        cache: 'no-store',
        keepalive: true
    }).finally(() => {
        window.location.replace(baseUrl);
    });
}

(function () {
    const docNameEl = document.getElementById('docName');
    const docIdEl = document.getElementById('docId');
    const deptEl = document.getElementById('department');
    if (!docNameEl || !docIdEl || !deptEl) return;

    const form = docNameEl.closest('form');
    if (!form) return;

    const baseUrl = window.location.pathname;
    const draftSaveUrl = `${baseUrl}?draft_action=save`;

    let isSubmittingSave = false;
    let isResetting = false;
    let debounceTimer = null;

    function readFields() {
        return {
            docName: docNameEl.value ?? '',
            docId: docIdEl.value ?? '',
            department: deptEl.value ?? '',
            phone: document.getElementById('phone')?.value ?? ''
        };
    }

    function sendDraftSave(useBeacon) {
        if (isSubmittingSave || isResetting) return;
        const body = JSON.stringify(readFields());

        if (useBeacon && navigator.sendBeacon) {
            const blob = new Blob([body], { type: 'text/plain;charset=UTF-8' });
            navigator.sendBeacon(draftSaveUrl, blob);
            return;
        }

        fetch(draftSaveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body,
            keepalive: true
        }).catch(() => {});
    }

    function scheduleAutoSave() {
        if (isSubmittingSave || isResetting) return;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => sendDraftSave(false), 300);
    }

    ['input', 'change'].forEach((evt) => {
        form.addEventListener(evt, scheduleAutoSave);
    });

    form.addEventListener('submit', () => {
        isSubmittingSave = true;
        clearTimeout(debounceTimer);
    });

    window.addEventListener('pagehide', () => sendDraftSave(true));

    const resetBtn = document.getElementById('resetDoctorBtn');
    if (resetBtn && !resetBtn.hasAttribute('onclick')) {
        resetBtn.addEventListener('click', (e) => {
            e.preventDefault();
            isResetting = true;
            clearTimeout(debounceTimer);
            resetAddDoctorForm();
        });
    }
})();
//addReceptionist:

function resetAddReceptionistForm() {
    const form = document.querySelector('.doctor-container form');
    const baseUrl = window.location.pathname;
    const clearUrl = `${baseUrl}?draft_action=clear`;

    if (form) {
        form.reset();
    }

    ['recName', 'recId', 'phone'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });

    const shiftEl = document.getElementById('shift');
    if (shiftEl) shiftEl.selectedIndex = 0;

    document.querySelectorAll('.doctor-container .error-text').forEach((el) => {
        el.textContent = '';
    });

    const notice = document.querySelector('.validation-notice');
    if (notice) notice.remove();

    fetch(clearUrl, {
        method: 'POST',
        cache: 'no-store',
        keepalive: true
    }).finally(() => {
        window.location.replace(baseUrl);
    });
}

(function () {
    const recNameEl = document.getElementById('recName');
    const recIdEl = document.getElementById('recId');
    const shiftEl = document.getElementById('shift');
    if (!recNameEl || !recIdEl || !shiftEl) return;

    const form = recNameEl.closest('form');
    if (!form) return;

    const baseUrl = window.location.pathname;
    const draftSaveUrl = `${baseUrl}?draft_action=save`;

    let isSubmittingSave = false;
    let debounceTimer = null;

    function readFields() {
        return {
            recName: document.getElementById('recName')?.value ?? '',
            recId: document.getElementById('recId')?.value ?? '',
            phone: document.getElementById('phone')?.value ?? '',
            shift: document.getElementById('shift')?.value ?? ''
        };
    }

    function sendDraftSave(useBeacon) {
        if (isSubmittingSave) return;
        const body = JSON.stringify(readFields());

        if (useBeacon && navigator.sendBeacon) {
            const blob = new Blob([body], { type: 'application/json' });
            navigator.sendBeacon(draftSaveUrl, blob);
            return;
        }

        fetch(draftSaveUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body,
            keepalive: true
        }).catch(() => {});
    }

    function scheduleAutoSave() {
        if (isSubmittingSave) return;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => sendDraftSave(false), 300);
    }

    ['input', 'change'].forEach((evt) => {
        form.addEventListener(evt, scheduleAutoSave);
    });

    form.addEventListener('submit', () => {
        isSubmittingSave = true;
        clearTimeout(debounceTimer);
    });

    window.addEventListener('pagehide', () => sendDraftSave(true));
})();

(function () {
    function clearFormFields(fieldIds, selectId) {
        const container = document.querySelector('.doctor-container');
        const form = container ? container.querySelector('form') : null;
        if (form) {
            form.reset();
        }

        fieldIds.forEach((id) => {
            const el = document.getElementById(id);
            if (el) el.value = '';
        });

        if (selectId) {
            const selectEl = document.getElementById(selectId);
            if (selectEl) selectEl.selectedIndex = 0;
        }

        if (container) {
            container.querySelectorAll('.error-text').forEach((el) => {
                el.textContent = '';
            });
        }

        const notice = document.querySelector('.validation-notice');
        if (notice) notice.remove();
    }

    function clearDraftAndReload(clearFlagName) {
        const baseUrl = window.location.pathname;
        const clearUrl = `${baseUrl}?draft_action=clear`;

        window[clearFlagName] = true;

        fetch(clearUrl, {
            method: 'POST',
            cache: 'no-store',
            keepalive: true
        }).finally(() => {
            window.location.replace(baseUrl);
        });
    }

    window.resetAddDoctorForm = function () {
        clearFormFields(['docName', 'docId', 'phone'], 'department');
        clearDraftAndReload('__doctorResetting');
    };

    window.resetAddReceptionistForm = function () {
        clearFormFields(['recName', 'recId', 'phone'], 'shift');
        clearDraftAndReload('__receptionistResetting');
    };

    function initDraftForm(config) {
        const requiredEls = config.requiredIds.map((id) => document.getElementById(id));
        if (requiredEls.some((el) => !el)) return;

        const form = requiredEls[0].closest('form');
        if (!form) return;

        const baseUrl = window.location.pathname;
        const draftSaveUrl = `${baseUrl}?draft_action=save`;

        let isSubmittingSave = false;
        let debounceTimer = null;

        function isResetting() {
            return Boolean(window[config.resetFlagName]);
        }

        function readPayload() {
            const payload = {};
            config.fieldIds.forEach((id) => {
                payload[id] = document.getElementById(id)?.value ?? '';
            });
            return payload;
        }

        function sendDraftSave(useBeacon) {
            if (isSubmittingSave || isResetting()) return;
            const body = JSON.stringify(readPayload());

            if (useBeacon && navigator.sendBeacon) {
                const blob = new Blob([body], { type: 'text/plain;charset=UTF-8' });
                navigator.sendBeacon(draftSaveUrl, blob);
                return;
            }

            fetch(draftSaveUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body,
                keepalive: true
            }).catch(() => {});
        }

        function scheduleAutoSave() {
            if (isSubmittingSave || isResetting()) return;
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => sendDraftSave(false), 300);
        }

        ['input', 'change'].forEach((evt) => {
            form.addEventListener(evt, scheduleAutoSave);
        });

        form.addEventListener('submit', () => {
            isSubmittingSave = true;
            clearTimeout(debounceTimer);
        });

        window.addEventListener('pagehide', () => sendDraftSave(true));
        document.addEventListener('visibilitychange', () => {
            if (document.visibilityState === 'hidden') {
                sendDraftSave(true);
            }
        });
    }

    initDraftForm({
        requiredIds: ['docName', 'docId', 'department'],
        fieldIds: ['docName', 'docId', 'department', 'phone'],
        resetFlagName: '__doctorResetting'
    });

    initDraftForm({
        requiredIds: ['recName', 'recId', 'shift'],
        fieldIds: ['recName', 'recId', 'phone', 'shift'],
        resetFlagName: '__receptionistResetting'
    });

window.resetAddDeptForm = function () {
        clearFormFields(['deptName', 'deptCode', 'deptHead'], null);
        clearDraftAndReload('__deptResetting');
    };

    window.resetDepartmentFormDOM = window.resetAddDeptForm;

    initDraftForm({
        requiredIds: ['deptName', 'deptCode', 'deptHead'],
        fieldIds: ['deptName', 'deptCode', 'deptHead'],
        resetFlagName: '__deptResetting'
    });


})();

function validateAndNormalizeDoctorSearch(rawValue) {
    const cleaned = String(rawValue ?? '').replace(/\s+/g, ' ').trim();

    if (cleaned.length > 60) {
        return { valid: false, query: '', message: 'Search query must be 60 characters or fewer.' };
    }

    if (/[<>`"'\\]/.test(cleaned)) {
        return { valid: false, query: '', message: 'Special characters (<, >, ", \', `, \\) are not allowed.' };
    }

    if (cleaned !== '' && !/^[A-Za-z0-9.\-\s+]+$/.test(cleaned)) {
        return { valid: false, query: '', message: 'Use only letters, numbers, spaces, dots, hyphens, or +.' };
    }

    return { valid: true, query: cleaned.toLowerCase(), message: '' };
}

function searchDoctors() {
    const input = document.getElementById('doctorSearchInput');
    const errorEl = document.getElementById('doctorSearchError');
    const noResultEl = document.getElementById('doctorNoResult');
    const rows = document.querySelectorAll('.appointment-table tbody tr');

    if (!input || !rows.length) return;

    const result = validateAndNormalizeDoctorSearch(input.value);

    if (errorEl) {
        errorEl.textContent = result.message;
    }

    if (!result.valid) {
        rows.forEach((row) => {
            row.style.display = 'none';
        });
        if (noResultEl) noResultEl.textContent = '';
        return;
    }

    let visibleCount = 0;
    rows.forEach((row) => {
        const text = row.textContent.toLowerCase();
        const match = result.query === '' || text.includes(result.query);
        row.style.display = match ? '' : 'none';
        if (match) visibleCount++;
    });

    if (noResultEl) {
        noResultEl.textContent = (result.query !== '' && visibleCount === 0)
            ? 'No matching doctor found.'
            : '';
    }
}

window.resetAddDeptForm = function () {
    window.__deptResetting = true;

    const form = document.querySelector('.doctor-container form');
    if (form) {
        form.reset();
    }

    ['deptName', 'deptCode', 'deptHead'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });

    document.querySelectorAll('.doctor-container .error-text').forEach((el) => {
        el.textContent = '';
    });

    const notice = document.querySelector('.validation-notice');
    if (notice) notice.remove();

    document.cookie = 'add_dept_draft=; Max-Age=0; path=/; SameSite=Lax';
    document.cookie = 'add_dept_draft=; Max-Age=0; path=/Hospital-Management-System/; SameSite=Lax';

    const baseUrl = window.location.pathname;
    const clearUrl = `${baseUrl}?draft_action=clear`;

    fetch(clearUrl, {
        method: 'POST',
        credentials: 'same-origin',
        cache: 'no-store',
        keepalive: true
    }).finally(() => {
        window.location.replace(baseUrl);
    });
};

(function () {
    const nameEl = document.getElementById('deptName');
    const codeEl = document.getElementById('deptCode');
    const headEl = document.getElementById('deptHead');
    if (!nameEl || !codeEl || !headEl) return;

    const form = nameEl.closest('form');
    if (!form) return;

    const baseUrl = window.location.pathname;
    const draftSaveUrl = `${baseUrl}?draft_action=save`;

    let isSubmittingSave = false;
    let debounceTimer = null;

    function sendDraftSave(useBeacon) {
        if (isSubmittingSave || window.__deptResetting) return;
        const body = JSON.stringify({
            deptName: nameEl.value ?? '',
            deptCode: codeEl.value ?? '',
            deptHead: headEl.value ?? ''
        });

        if (useBeacon && navigator.sendBeacon) {
            const blob = new Blob([body], { type: 'text/plain;charset=UTF-8' });
            navigator.sendBeacon(draftSaveUrl, blob);
            return;
        }

        fetch(draftSaveUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body,
            keepalive: true
        }).catch(() => {});
    }

    function scheduleAutoSave() {
        if (isSubmittingSave || window.__deptResetting) return;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => sendDraftSave(false), 300);
    }

    ['input', 'change'].forEach((evt) => {
        form.addEventListener(evt, scheduleAutoSave);
    });

    form.addEventListener('submit', () => {
        isSubmittingSave = true;
        clearTimeout(debounceTimer);
    });

    window.addEventListener('pagehide', () => sendDraftSave(true));
})();

window.resetDepartmentFormDOM = window.resetAddDeptForm;

//addWard//

window.resetAddWardForm = function () {
    window.__wardResetting = true;

    const form = document.querySelector('.doctor-container form');
    if (form) {
        form.reset();
    }

    ['wardName', 'wardCode', 'totalBeds'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });

    document.querySelectorAll('.doctor-container .error-text').forEach((el) => {
        el.textContent = '';
    });

    const notice = document.querySelector('.validation-notice');
    if (notice) notice.remove();

    const cookieClear = 'add_ward_draft=; expires=Thu, 01 Jan 1970 00:00:00 GMT; SameSite=Lax';
    document.cookie = `${cookieClear}; path=/`;
    const parts = window.location.pathname.split('/').filter(Boolean);
    if (parts.length >= 1) {
        document.cookie = `${cookieClear}; path=/${parts[0]}/`;
    }

    const baseUrl = window.location.pathname;
    const clearUrl = `${baseUrl}?draft_action=clear`;

    fetch(clearUrl, {
        method: 'POST',
        credentials: 'same-origin',
        cache: 'no-store',
        keepalive: true
    }).finally(() => {
        window.location.replace(baseUrl);
    });
};

window.resetWardFormDOM = window.resetAddWardForm;

(function () {
    const nameEl = document.getElementById('wardName');
    const codeEl = document.getElementById('wardCode');
    const bedsEl = document.getElementById('totalBeds');
    if (!nameEl || !codeEl || !bedsEl) return;

    const form = nameEl.closest('form');
    if (!form) return;

    const baseUrl = window.location.pathname;
    const draftSaveUrl = `${baseUrl}?draft_action=save`;

    let isSubmittingSave = false;
    let debounceTimer = null;

    function sendDraftSave(useBeacon) {
        if (isSubmittingSave || window.__wardResetting) return;
        const body = JSON.stringify({
            wardName: nameEl.value ?? '',
            wardCode: codeEl.value ?? '',
            totalBeds: bedsEl.value ?? ''
        });

        if (useBeacon && navigator.sendBeacon) {
            const blob = new Blob([body], { type: 'text/plain;charset=UTF-8' });
            navigator.sendBeacon(draftSaveUrl, blob);
            return;
        }

        fetch(draftSaveUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body,
            keepalive: true
        }).catch(() => {});
    }

    function scheduleAutoSave() {
        if (isSubmittingSave || window.__wardResetting) return;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => sendDraftSave(false), 300);
    }

    ['input', 'change'].forEach((evt) => {
        form.addEventListener(evt, scheduleAutoSave);
    });

    form.addEventListener('submit', () => {
        isSubmittingSave = true;
        clearTimeout(debounceTimer);
    });

    window.addEventListener('pagehide', () => sendDraftSave(true));
})();

window.resetLoginForm = function () {
    window.__loginResetting = true;

    const form = document.querySelector('.login-form');
    if (form) {
        form.reset();
    }

    ['userId', 'password'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.value = '';
    });

    document.querySelectorAll('.login-container .error-text').forEach((el) => {
        el.textContent = '';
    });

    const notice = document.querySelector('.login-container .validation-notice');
    if (notice) notice.remove();

    const cookieClear = 'login_draft=; expires=Thu, 01 Jan 1970 00:00:00 GMT; SameSite=Lax';
    document.cookie = `${cookieClear}; path=/`;
    const parts = window.location.pathname.split('/').filter(Boolean);
    if (parts.length >= 1) {
        document.cookie = `${cookieClear}; path=/${parts[0]}/`;
    }

    const baseUrl = window.location.pathname;
    const clearUrl = `${baseUrl}?draft_action=clear`;

    fetch(clearUrl, {
        method: 'POST',
        credentials: 'same-origin',
        cache: 'no-store',
        keepalive: true
    }).finally(() => {
        window.location.replace(baseUrl);
    });
};

//login//

(function () {
    const userIdEl = document.getElementById('userId');
    const passwordEl = document.getElementById('password');
    if (!userIdEl || !passwordEl) return;

    const form = userIdEl.closest('form');
    if (!form) return;

    const baseUrl = window.location.pathname;
    const draftSaveUrl = `${baseUrl}?draft_action=save`;

    let isSubmittingSave = false;
    let debounceTimer = null;

    function sendDraftSave(useBeacon) {
        if (isSubmittingSave || window.__loginResetting) return;
        const body = JSON.stringify({
            userId: userIdEl.value ?? ''
        });

        if (useBeacon && navigator.sendBeacon) {
            const blob = new Blob([body], { type: 'text/plain;charset=UTF-8' });
            navigator.sendBeacon(draftSaveUrl, blob);
            return;
        }

        fetch(draftSaveUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body,
            keepalive: true
        }).catch(() => {});
    }

    function scheduleAutoSave() {
        if (isSubmittingSave || window.__loginResetting) return;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => sendDraftSave(false), 300);
    }

    ['input', 'change'].forEach((evt) => {
        userIdEl.addEventListener(evt, scheduleAutoSave);
    });

    form.addEventListener('submit', () => {
        isSubmittingSave = true;
        clearTimeout(debounceTimer);
    });

    window.addEventListener('pagehide', () => sendDraftSave(true));
})();