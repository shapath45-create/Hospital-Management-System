<?php
declare(strict_types=1);

session_start();

$errors = [];

$formData = [
    'patient_id' => '',
    'medicine'   => '',
    'diagnosis'  => '',
];

$savedPrescription = null;
$success = '';

if (isset($_SESSION['prescription_saved']) && is_array($_SESSION['prescription_saved'])) {
    $savedPrescription = $_SESSION['prescription_saved'];
    unset($_SESSION['prescription_saved']);

    $success = 'Prescription submitted successfully.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $rawPatientId = $_POST['patient_id'] ?? '';
    $rawMedicine = $_POST['medicine'] ?? '';
    $rawDiagnosis = $_POST['diagnosis'] ?? '';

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

    // Medicine validation
    if (!is_string($rawMedicine)) {
        $errors['medicine'] = 'Medicine name must be text.';
    } else {
        $formData['medicine'] = trim($rawMedicine);

        if ($formData['medicine'] === '') {
            $errors['medicine'] = 'Medicine name is required.';
        } elseif (
            strlen($formData['medicine']) < 2 ||
            strlen($formData['medicine']) > 100
        ) {
            $errors['medicine'] = 'Medicine name must be between 2 and 100 characters.';
        } elseif (!preg_match('/^[A-Za-z0-9][A-Za-z0-9\s.,()+\-\/]*$/', $formData['medicine'])) {
            $errors['medicine'] = 'Medicine name contains invalid characters.';
        }
    }

    // Diagnosis validation
    if (!is_string($rawDiagnosis)) {
        $errors['diagnosis'] = 'Diagnosis must be text.';
    } else {
        $formData['diagnosis'] = trim($rawDiagnosis);

        if ($formData['diagnosis'] === '') {
            $errors['diagnosis'] = 'Diagnosis is required.';
        } elseif (
            strlen($formData['diagnosis']) < 3 ||
            strlen($formData['diagnosis']) > 1000
        ) {
            $errors['diagnosis'] = 'Diagnosis must be between 3 and 1000 characters.';
        }
    }

    // Save prescription if there are no errors
    if (empty($errors)) {

        $_SESSION['prescriptions_temp'] ??= [];

        $_SESSION['prescriptions_temp'][] = $formData;

        $_SESSION['prescription_saved'] = $formData;

        header('Location: PrescribeController.php?status=saved');
        exit;
    }
}

$pageTitle = 'Prescribe Medicine';

require_once __DIR__ . '/../views/prescribe.php';