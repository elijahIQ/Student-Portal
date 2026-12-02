<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../register.php');
    exit;
}

$fields = ['full_name', 'email', 'phone', 'date_of_birth', 'gender', 'program', 'guardian_name', 'guardian_phone', 'address'];
$data = [];
foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}

$_SESSION['old_input'] = $data;

foreach ($fields as $field) {
    if ($data[$field] === '') {
        $_SESSION['form_feedback'] = [
            'type' => 'error',
            'message' => 'Please complete all required fields before submitting.'
        ];
        header('Location: ../register.php');
        exit;
    }
}

if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $_SESSION['form_feedback'] = [
        'type' => 'error',
        'message' => 'Please enter a valid email address.'
    ];
    header('Location: ../register.php');
    exit;
}

$uploadedFilename = null;
if (!empty($_FILES['profile_image']['name']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['form_feedback'] = [
            'type' => 'error',
            'message' => 'Error uploading profile image. Please try again.'
        ];
        header('Location: ../register.php');
        exit;
    }

    $maxSize = 2 * 1024 * 1024;
    if ($_FILES['profile_image']['size'] > $maxSize) {
        $_SESSION['form_feedback'] = [
            'type' => 'error',
            'message' => 'Profile image must be 2MB or smaller.'
        ];
        header('Location: ../register.php');
        exit;
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES['profile_image']['tmp_name']);

    if (!isset($allowedMime[$mime])) {
        $_SESSION['form_feedback'] = [
            'type' => 'error',
            'message' => 'Invalid image format. Only JPG, PNG, and WEBP are allowed.'
        ];
        header('Location: ../register.php');
        exit;
    }

    $uploadDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $uploadedFilename = 'student_' . bin2hex(random_bytes(8)) . '.' . $allowedMime[$mime];
    $destination = $uploadDir . '/' . $uploadedFilename;

    if (!move_uploaded_file($_FILES['profile_image']['tmp_name'], $destination)) {
        $_SESSION['form_feedback'] = [
            'type' => 'error',
            'message' => 'Failed to save uploaded profile image.'
        ];
        header('Location: ../register.php');
        exit;
    }
}

$studentCode = 'STU-' . date('Y') . '-' . strtoupper(bin2hex(random_bytes(3)));

try {
    $stmt = $pdo->prepare("
        INSERT INTO students (
            student_code, full_name, email, phone, date_of_birth, gender,
            program, address, guardian_name, guardian_phone, profile_image, is_admitted
        ) VALUES (
            :student_code, :full_name, :email, :phone, :date_of_birth, :gender,
            :program, :address, :guardian_name, :guardian_phone, :profile_image, 0
        )
    ");

    $stmt->execute([
        ':student_code'  => $studentCode,
        ':full_name'     => $data['full_name'],
        ':email'         => $data['email'],
        ':phone'         => $data['phone'],
        ':date_of_birth' => $data['date_of_birth'],
        ':gender'        => $data['gender'],
        ':program'       => $data['program'],
        ':address'       => $data['address'],
        ':guardian_name' => $data['guardian_name'],
        ':guardian_phone'=> $data['guardian_phone'],
        ':profile_image' => $uploadedFilename,
    ]);

    unset($_SESSION['old_input']);
    $_SESSION['form_feedback'] = [
        'type' => 'success',
        'message' => "Student registered successfully! Assigned ID: {$studentCode}."
    ];
    header('Location: ../register.php');
    exit;
} catch (PDOException $e) {
    $_SESSION['form_feedback'] = [
        'type' => 'error',
        'message' => 'Database error while saving student: ' . $e->getMessage()
    ];
    header('Location: ../register.php');
    exit;
}
