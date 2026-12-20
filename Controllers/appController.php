<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load the Model
require_once __DIR__ . '/../models/doctorModel.php';

$doctorModel = new DoctorModel();

$errors = [];

$formData = [
    'patient_id'       => '',
    'appointment_date' => '',
    'appointment_time' => '',
];

$savedAppointment = null;
$success = '';

// Show success message after redirect
if (
    isset($_SESSION['appointment_saved']) &&
    is_array($_SESSION['appointment_saved'])
) {
    $savedAppointment = $_SESSION['appointment_saved'];
    unset($_SESSION['appointment_saved']);

    $success = 'Appointment information submitted successfully.';
}

// Handle appointment form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Accept only string values from the form
    $rawPatientId = $_POST['patient_id'] ?? '';
    $rawDate = $_POST['appointment_date'] ?? '';
    $rawTime = $_POST['appointment_time'] ?? '';

    $formData['patient_id'] = is_string($rawPatientId)
        ? strtoupper(trim($rawPatientId))
        : '';

    $formData['appointment_date'] = is_string($rawDate)
        ? trim($rawDate)
        : '';

    $formData['appointment_time'] = is_string($rawTime)
        ? trim($rawTime)
        : '';

    // Validate using DoctorModel
    $modelErrors = $doctorModel->validateAppointment($formData);

    // Convert the Model's list of errors into field-based errors
    // so the existing app.php view can display them beside inputs.
    foreach ($modelErrors as $error) {

        if (stripos($error, 'Patient ID') !== false) {
            $errors['patient_id'] = $error;

        } elseif (stripos($error, 'appointment date') !== false) {
            $errors['appointment_date'] = $error;

        } elseif (stripos($error, 'appointment time') !== false) {
            $errors['appointment_time'] = $error;

        } else {
            $errors['general'] = $error;
        }
    }

    // Save appointment only when validation succeeds
    if (empty($errors)) {

        $_SESSION['appointments_temp'] ??= [];

        $_SESSION['appointments_temp'][] = $formData;

        $_SESSION['appointment_saved'] = $formData;

        // Redirect through the main router
        header('Location: index.php?page=appointments');
        exit;
    }
}

$pageTitle = 'Check Appointments';

// Load the View
require_once __DIR__ . '/../views/app.php';