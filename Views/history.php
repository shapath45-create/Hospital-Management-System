<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Check Patient Reports</title>

<link rel="stylesheet" href="../assets/common.css">
    <script src="assets/script.js" defer></script>
</head>

<body class="doctor-dashboard-page">

<header class="doctor-header">
    <div class="doctor-info">
        <h1>Check Patient Reports</h1>
    </div>
</header>

<form method="post">

<p>
<datalist id="patient_list">
<option value="PT-101 — Nadia Islam">
<option value="PT-102 — Tariq Mahmud">
<option value="PT-103 — Rohan Chowdhury">
<option value="PT-104 — Farhana Akter">
<option value="PT-105 — Mahmudul Hasan">
</datalist>
</p>

</form>


<hr>

<h2>Patient Reports</h2>

<table border="1">


<tr>
<th>Patient ID</th>
<th>Patient Name</th>
<th>Age / Sex</th>
<th>Report Type & Date</th> 
<th>Key Findings</th>
</tr>
        

<tbody>

<tr>
<td>PT-101</td>
<td>Nadia Islam</td>
<td>34F</td>
<td>CBC & TSH (2026-11-25)</td>
<td>Hb 11.4 g/dL (mildly low), WBC normal, TSH 2.1 mIU/L</td>
</tr>

<tr>
<td>PT-102</td>
<td>Tariq Mahmud</td>
<td>52M</td>
<td>HbA1c & Lipid Panel (2026-11-24)</td>
<td>HbA1c 6.8%, LDL 118 mg/dL, Triglycerides 165 mg/dL</td>
</tr>

<tr>
<td>PT-103</td>
<td>Rohan Chowdhury</td>
<td>27M</td>
<td>Chest X-Ray PA (2026-11-26)</td>
<td>Lung fields clear, normal cardiothoracic ratio, no effusion</td>
</tr>

<tr>
<td>PT-104</td>
<td>Farhana Akter</td>
<td>41F</td>
<td>Urine R/M & Culture (2026-11-27)</td>
<td>Pus cells 18-22/HPF, positive bacterial growth</td>
</tr>

<tr>
<td>PT-105</td>
<td>Mahmudul Hasan</td>
<td>60M</td>
<td>12-Lead ECG & Electrolytes (2026-11-26)</td>
<td>Normal sinus rhythm (74 bpm), Na+ 140, K+ 4.2 mmol/L</td>
</tr>

</tbody>

</table>


<hr>
<h2 style="text-align: center;">Record Doctor Review Note</h2>

<style>
    .form-group {
        margin-bottom: 18px;
    }

    .error-message {
        color: red;
        font-size: 13px;
        margin-top: 5px;
    }

    .success-message {
        color: green;
        font-size: 14px;
        margin-top: 5px;
    }
</style>

<div style="text-align: center;">

<?php if (!empty($success) && empty($errors)): ?>
    <p class="success-message">
        <?= htmlspecialchars($success) ?>
    </p>
<?php endif; ?>

    <form action="../index.php?page=history" method="POST">

        <!-- Patient ID -->
        <div class="form-group">
            <label for="review_patient_id">Patient ID</label>
            <br>

            <input
                type="text"
                id="review_patient_id"
                name="review_patient_id"
                placeholder="Enter ID"
                value="<?= htmlspecialchars($formData['review_patient_id'] ?? '') ?>"
            >

            <?php if (!empty($errors['review_patient_id'])): ?>
                <p class="error-message">
                    <?= htmlspecialchars($errors['review_patient_id']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Patient Name -->
        <div class="form-group">
            <label for="review_patient_name">Patient Name</label>
            <br>

            <input
                type="text"
                id="review_patient_name"
                name="review_patient_name"
                placeholder="Enter Name"
                value="<?= htmlspecialchars($formData['review_patient_name'] ?? '') ?>"
            >

            <?php if (!empty($errors['review_patient_name'])): ?>
                <p class="error-message">
                    <?= htmlspecialchars($errors['review_patient_name']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Report Status -->
        <div class="form-group">
            <label for="review_status">Report Status</label>
            <br>

            <select id="review_status" name="review_status">
                <option value="">Select Report Status</option>

                <option value="normal"
                    <?= ($formData['review_status'] ?? '') === 'normal' ? 'selected' : '' ?>>
                    Normal
                </option>

                <option value="abnormal_nonurgent"
                    <?= ($formData['review_status'] ?? '') === 'abnormal_nonurgent' ? 'selected' : '' ?>>
                    Abnormal — Non-urgent
                </option>

                <option value="critical"
                    <?= ($formData['review_status'] ?? '') === 'critical' ? 'selected' : '' ?>>
                    Critical — Immediate Action
                </option>
            </select>

            <?php if (!empty($errors['review_status'])): ?>
                <p class="error-message">
                    <?= htmlspecialchars($errors['review_status']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Doctor's Remark -->
        <div class="form-group">
            <label for="doctor_remark">
                Doctor's Remark & Next Step
            </label>
            <br>

            <textarea
                id="doctor_remark"
                name="doctor_remark"
                rows="3"
                cols="50"
                placeholder="Write clinical interpretation, medicine adjustment, or follow-up plan..."
            ><?= htmlspecialchars($formData['doctor_remark'] ?? '') ?></textarea>

            <?php if (!empty($errors['doctor_remark'])): ?>
                <p class="error-message">
                    <?= htmlspecialchars($errors['doctor_remark']) ?>
                </p>
            <?php endif; ?>
        </div>

        <p>
            <button type="reset">Clear</button>
            <button type="submit">Save Review</button>
        </p>

    </form>
</div>

<p>
    <button
        type="button"
        onclick="window.location.href='../index.php?page=dashboard'">
        Back
    </button>
</p>