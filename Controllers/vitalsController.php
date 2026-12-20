<?php
declare(strict_types=1);

session_start();

$errors = [];

$formData = [
    'patient_id'     => '',
    'blood_pressure' => '',
    'heart_rate'     => '',
    'temperature'    => '',
    'spo2'           => '',
    'fluid_intake'   => '',
    'fluid_output'   => '',
    'clinical_notes' => '',
];

$savedVitals = null;
$success = '';

if (isset($_SESSION['vitals_saved']) && is_array($_SESSION['vitals_saved'])) {
    $savedVitals = $_SESSION['vitals_saved'];
    unset($_SESSION['vitals_saved']);
    $success = 'Intake and vital signs saved successfully.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $rawPatientId = $_POST['patient_id'] ?? '';
    $rawBloodPressure = $_POST['blood_pressure'] ?? '';
    $rawHeartRate = $_POST['heart_rate'] ?? '';
    $rawTemperature = $_POST['temperature'] ?? '';

    // Accept both Oxygen and spo2 field names
    $rawSpo2 = $_POST['spo2'] ?? ($_POST['Oxygen'] ?? '');

    $rawFluidIntake = $_POST['fluid_intake'] ?? '';
    $rawFluidOutput = $_POST['fluid_output'] ?? '';
    $rawNotes = $_POST['clinical_notes'] ?? '';

    // Patient ID validation
    if (!is_string($rawPatientId)) {
        $errors['patient_id'] = 'Patient ID must be text.';
    } else {
        $formData['patient_id'] = strtoupper(trim($rawPatientId));

        if ($formData['patient_id'] === '') {
            $errors['patient_id'] = 'Patient ID is required.';
        } elseif (!preg_match('/^PT-\d{3}$/', $formData['patient_id'])) {
            $errors['patient_id'] = 'Enter a valid Patient ID (e.g. PT-101).';
        }
    }

    // Blood pressure validation
    if (!is_string($rawBloodPressure)) {
        $errors['blood_pressure'] = 'Blood pressure must be text.';
    } else {
        $formData['blood_pressure'] = trim($rawBloodPressure);

        if ($formData['blood_pressure'] === '') {
            $errors['blood_pressure'] = 'Blood pressure is required.';
        } elseif (!preg_match('/^\d{2,3}\/\d{2,3}$/', $formData['blood_pressure'])) {
            $errors['blood_pressure'] = 'Enter blood pressure in the format 120/80.';
        } else {
            [$systolic, $diastolic] = array_map(
                'intval',
                explode('/', $formData['blood_pressure'])
            );

            if (
                $systolic < 50 || $systolic > 250 ||
                $diastolic < 30 || $diastolic > 150
            ) {
                $errors['blood_pressure'] = 'Enter a plausible blood pressure value.';
            }
        }
    }

    // Numeric fields validation
$numericFields = [
    'heart_rate' => [$rawHeartRate, 'Heart rate', 1, 250, true],
    'temperature' => [$rawTemperature, 'Temperature', 80, 115, false],
    'spo2' => [$rawSpo2, 'Oxygen saturation', 1, 100, true],
    'fluid_intake' => [$rawFluidIntake, 'Fluid intake', 0, 20000, true],
    'fluid_output' => [$rawFluidOutput, 'Fluid output', 0, 20000, true],
];

// Validate each numeric field
foreach ($numericFields as $field => [$rawValue, $label, $min, $max, $integerOnly]) {

    if (
        !is_string($rawValue) &&
        !is_int($rawValue) &&
        !is_float($rawValue)
    ) {
        $errors[$field] = $label . ' must be a number.';
        continue;
    }

    $value = trim((string) $rawValue);
    $formData[$field] = $value;

    // Check required field
    if ($value === '') {
        $errors[$field] = $label . ' is required.';

    // Check numeric value
    } elseif (!is_numeric($value)) {
        $errors[$field] = $label . ' must be numeric.';

    // Check whole number requirement
    } elseif ($integerOnly && !preg_match('/^\d+$/', $value)) {
        $errors[$field] = $label . ' must be a whole number.';

    // Check minimum and maximum values
    } elseif ((float) $value < $min || (float) $value > $max) {
        $errors[$field] = $label . " must be between {$min} and {$max}.";
    }
}

    // Clinical notes validation
    if (!is_string($rawNotes)) {
        $errors['clinical_notes'] = 'Clinical notes must be text.';
    } else {
        $formData['clinical_notes'] = trim($rawNotes);

        if (strlen($formData['clinical_notes']) > 2000) {
            $errors['clinical_notes'] = 'Clinical notes cannot exceed 2000 characters.';
        }
    }

    // Save data if no errors
    if (empty($errors)) {

        $_SESSION['vitals_temp'] ??= [];

        $_SESSION['vitals_temp'][] = $formData;

        $_SESSION['vitals_saved'] = $formData;

        header('Location: VitalsController.php?status=saved');
        exit;
    }
}

$pageTitle = 'Intake & Vitals Entry';

require_once __DIR__ . '/../views/vitals.php';