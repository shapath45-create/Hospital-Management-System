<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load DoctorModel
require_once __DIR__ . '/../models/doctorModel.php';

$doctorModel = new DoctorModel();

$errors = [];

$formData = [
    'review_patient_id'   => '',
    'review_patient_name' => '',
    'review_status'       => 'normal',
    'doctor_remark'       => '',
];

$savedReview = null;
$success = '';

// Show success message only after a successful POST -> Redirect -> GET
if ($_SERVER['REQUEST_METHOD'] === 'GET') {

    if (
        isset($_SESSION['review_saved']) &&
        is_array($_SESSION['review_saved'])
    ) {
        $savedReview = $_SESSION['review_saved'];

        unset($_SESSION['review_saved']);

        $success = 'Doctor review saved successfully.';
    }
}

// Handle review form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Clear any previous success message
    unset($_SESSION['review_saved']);

    $savedReview = null;
    $success = '';

    // Receive submitted values
    $rawPatientId   = $_POST['review_patient_id'] ?? '';
    $rawPatientName = $_POST['review_patient_name'] ?? '';
    $rawStatus      = $_POST['review_status'] ?? '';
    $rawRemark      = $_POST['doctor_remark'] ?? '';

    // Normalize and retain submitted values
    $formData['review_patient_id'] = is_string($rawPatientId)
        ? strtoupper(trim($rawPatientId))
        : '';

    $formData['review_patient_name'] = is_string($rawPatientName)
        ? trim($rawPatientName)
        : '';

    $formData['review_status'] = is_string($rawStatus)
        ? trim($rawStatus)
        : '';

    $formData['doctor_remark'] = is_string($rawRemark)
        ? trim($rawRemark)
        : '';

    // Validate using DoctorModel
    $modelErrors = $doctorModel->validateReview($formData);

    // Map validation errors to the corresponding form fields
    foreach ($modelErrors as $error) {

        if (stripos($error, 'Patient ID') !== false) {
            $errors['review_patient_id'] = $error;

        } elseif (stripos($error, 'patient name') !== false) {
            $errors['review_patient_name'] = $error;

        } elseif (stripos($error, 'status') !== false) {
            $errors['review_status'] = $error;

        } elseif (stripos($error, 'remark') !== false) {
            $errors['doctor_remark'] = $error;

        } else {
            $errors['general'] = $error;
        }
    }

    // Save only if validation succeeds
    if (empty($errors)) {

        $_SESSION['reviews_temp'] ??= [];

        $_SESSION['reviews_temp'][] = $formData;

        // Store success information for the next GET request
        $_SESSION['review_saved'] = $formData;

        // Redirect through the main index.php router
        header('Location: index.php?page=history');
        exit;
    }
}

$pageTitle = 'Check Patient Reports';

// Load the View
require_once __DIR__ . '/../views/history.php';