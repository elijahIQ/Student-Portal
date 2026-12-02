<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../dashboard.php');
    exit;
}

$studentId = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT);
$isAdmitted = isset($_POST['is_admitted']) && $_POST['is_admitted'] === '1' ? 1 : 0;

if (!$studentId) {
    header('Location: ../dashboard.php');
    exit;
}

$stmt = $pdo->prepare("UPDATE students SET is_admitted = :is_admitted WHERE id = :id");
$stmt->execute([
    ':is_admitted' => $isAdmitted,
    ':id'          => $studentId,
]);

$_SESSION['status_notice'] = $isAdmitted
    ? 'Admission status updated to Admitted.'
    : 'Admission status updated to Not Admitted.';

header('Location: ../view.php?id=' . $studentId);
exit;
