<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Intake & Vitals Entry</title>
   <link rel="stylesheet" href="assets/common.css">
    <script src="assets/script.js" defer></script>
</head>

<body class="doctor-dashboard-page">

    <header class="doctor-header">
        <div class="doctor-info">
        <h1>Intake & Vitals Entry</h1>
        </div>
    </header>

<main class="dashboard-main">
<p class="welcome-text">Record patient vital signs details.</p>

<form method="POST">
<div>
<label for="patient_id">Patient ID:</label>
<br>
<input type="text" id="patient_id" name="patient_id" placeholder="e.g. PT-101">
</div>
<br>

<div>
<label for="blood_pressure">Blood Pressure (mmHg):</label>
<br>
<input type="text" id="blood_pressure" name="blood_pressure" placeholder="ideal 120/80">
</div>
<br>

<div>
<label for="heart_rate">Heart Rate / Pulse (bpm):</label>
<br>
<input type="number" id="heart_rate" name="heart_rate" placeholder="ideal 75">
</div>
<br>

<div>
<label for="temperature">Temperature (°F):</label>
<br>
 <input type="number" step="0.1" id="temperature" name="temperature" placeholder="ideal 98F">
</div>
<br>

<div>
<label for="spo2">Oxygen Saturation:</label>
<br>
<input type="number" id="spo2" name="Oxygen" placeholder="ideal 98">
</div>
<br>

<div>
<label for="fluid_intake">Fluid / Food Intake (mL):</label>
<br>
<input type="number" id="fluid_intake" name="fluid_intake" placeholder="e.g. 1500">
</div>
<br>

<div>
<label for="fluid_output">Fluid Output (mL):</label>
<br>
<input type="number" id="fluid_output" name="fluid_output" placeholder="e.g. 1200">
</div>
<br>

<div>
<label for="clinical_notes">Initial Assessment / Notes:</label>
<br>
<textarea id="clinical_notes" name="clinical_notes" rows="3" cols="35" placeholder="observations..."></textarea>
</div>
<br>
 
<div class="dashboard-buttons">
<button type="submit">Save Intake & Vitals</button>
</div>
</form>