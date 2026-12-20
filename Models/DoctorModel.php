<?php

declare(strict_types=1);

class DoctorModel
{
    // Check Patient ID
    public function isValidPatientId(string $id): bool
    {
        return (bool) preg_match(
            '/^PT-\d{3}$/',
            strtoupper(trim($id))
        );
    }

    // 1. Appointment Validation
    public function validateAppointment(array $data): array
    {
        $errors = [];

        $patientId = strtoupper(trim($data['patient_id'] ?? ''));
        $date = trim($data['appointment_date'] ?? '');
        $time = trim($data['appointment_time'] ?? '');

        if (!$this->isValidPatientId($patientId)) {
            $errors[] = "Invalid Patient ID. Example: PT-101.";
        }

        $dateObj = DateTime::createFromFormat('!Y-m-d', $date);

        if (!$dateObj || $dateObj->format('Y-m-d') !== $date) {
            $errors[] = "Please select a valid appointment date.";
        }

        if (
            $time === '' ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)
        ) {
            $errors[] = "Please select a valid appointment time.";
        }

        return $errors;
    }

    // 2. Prescription Validation
    public function validatePrescription(array $data): array
    {
        $errors = [];

        $patientId = strtoupper(trim($data['patient_id'] ?? ''));
        $medicine = trim($data['medicine'] ?? '');
        $diagnosis = trim($data['diagnosis'] ?? '');

        if (!$this->isValidPatientId($patientId)) {
            $errors[] = "Invalid Patient ID. Example: PT-101.";
        }

        if (mb_strlen($medicine) < 2 || mb_strlen($medicine) > 100) {
            $errors[] = "Medicine name must be between 2 and 100 characters.";
        }

        if (mb_strlen($diagnosis) < 3 || mb_strlen($diagnosis) > 1000) {
            $errors[] = "Diagnosis must be between 3 and 1000 characters.";
        }

        return $errors;
    }

    // 3. Patient History / Report Validation
    public function validateReview(array $data): array
    {
        $errors = [];

        $patientId = strtoupper(trim($data['review_patient_id'] ?? ''));
        $patientName = trim($data['review_patient_name'] ?? '');
        $status = trim($data['review_status'] ?? '');
        $remark = trim($data['doctor_remark'] ?? '');

        $allowedStatuses = [
            'normal',
            'abnormal_nonurgent',
            'critical'
        ];

        if (!$this->isValidPatientId($patientId)) {
            $errors[] = "Invalid Patient ID. Example: PT-101.";
        }

        if (
            mb_strlen($patientName) < 2 ||
            mb_strlen($patientName) > 80 ||
            !preg_match("/^[\p{L}\s.'-]+$/u", $patientName)
        ) {
            $errors[] = "Please enter a valid patient name.";
        }

        if (!in_array($status, $allowedStatuses, true)) {
            $errors[] = "Please select a valid report status.";
        }

        if (mb_strlen($remark) < 3 || mb_strlen($remark) > 2000) {
            $errors[] = "Doctor's remark must be between 3 and 2000 characters.";
        }

        return $errors;
    }

    // 4. Intake & Vitals Validation
    public function validateVitals(array $data): array
    {
        $errors = [];

        $patientId = strtoupper(trim($data['patient_id'] ?? ''));
        $bp = trim($data['blood_pressure'] ?? '');
        $heartRate = $data['heart_rate'] ?? '';
        $temperature = $data['temperature'] ?? '';
        $spo2 = $data['spo2'] ?? $data['Oxygen'] ?? '';
        $intake = $data['fluid_intake'] ?? '';
        $output = $data['fluid_output'] ?? '';
        $notes = trim($data['clinical_notes'] ?? '');

        if (!$this->isValidPatientId($patientId)) {
            $errors[] = "Invalid Patient ID. Example: PT-101.";
        }

        if (!preg_match('/^\d{2,3}\/\d{2,3}$/', $bp)) {
            $errors[] = "Invalid Blood Pressure. Example: 120/80.";
        }

        $hr = filter_var($heartRate, FILTER_VALIDATE_INT);

        if ($hr === false || $hr < 1 || $hr > 250) {
            $errors[] = "Heart rate must be between 1 and 250 bpm.";
        }

        $temp = filter_var($temperature, FILTER_VALIDATE_FLOAT);

        if ($temp === false || $temp < 80 || $temp > 115) {
            $errors[] = "Temperature must be between 80 and 115.";
        }

        $oxygen = filter_var($spo2, FILTER_VALIDATE_INT);

        if ($oxygen === false || $oxygen < 1 || $oxygen > 100) {
            $errors[] = "SpO2 must be between 1% and 100%.";
        }

        $fluidIntake = filter_var($intake, FILTER_VALIDATE_INT);

        if ($fluidIntake === false || $fluidIntake < 0 || $fluidIntake > 20000) {
            $errors[] = "Invalid fluid intake amount.";
        }

        $fluidOutput = filter_var($output, FILTER_VALIDATE_INT);

        if ($fluidOutput === false || $fluidOutput < 0 || $fluidOutput > 20000) {
            $errors[] = "Invalid fluid output amount.";
        }

        if (mb_strlen($notes) > 2000) {
            $errors[] = "Clinical notes cannot exceed 2000 characters.";
        }

        return $errors;
    }
}