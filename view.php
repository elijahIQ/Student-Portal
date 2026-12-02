<?php
session_start();
require_once __DIR__ . '/config/database.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE id = :id");
$stmt->execute([':id' => $id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: dashboard.php');
    exit;
}

$statusNotice = $_SESSION['status_notice'] ?? null;
unset($_SESSION['status_notice']);

$avatarSrc = !empty($student['profile_image'])
    ? 'uploads/' . rawurlencode($student['profile_image'])
    : 'assets/images/avatar.svg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details — <?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand">Student Portal</a>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="register.php">Registration Form</a>
                <a href="dashboard.php">Dashboard</a>
            </nav>
        </div>
    </header>

    <main class="container page-section">
        <div class="page-header">
            <div>
                <h1><?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p>Student ID: <strong><?= htmlspecialchars($student['student_code'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            </div>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">&larr; Back to Dashboard</a>
                <a href="register.php" class="btn btn-primary">+ New Registration</a>
            </div>
        </div>

        <?php if ($statusNotice): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($statusNotice, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <div class="card detail-layout">
            <div class="profile-sidebar">
                <img src="<?= htmlspecialchars($avatarSrc, ENT_QUOTES, 'UTF-8') ?>"
                     alt="Profile image of <?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?>"
                     class="profile-photo">

                <div class="admission-box">
                    <span class="status-pill <?= $student['is_admitted'] ? 'status-admitted' : 'status-pending' ?>">
                        <?= $student['is_admitted'] ? 'Admitted' : 'Not Admitted' ?>
                    </span>

                    <form action="actions/update_admission.php" method="POST" class="admission-form">
                        <input type="hidden" name="student_id" value="<?= (int) $student['id'] ?>">
                        <label class="checkbox-label">
                            <input type="checkbox"
                                   name="is_admitted"
                                   value="1"
                                   <?= $student['is_admitted'] ? 'checked' : '' ?>
                                   onchange="this.form.submit()">
                            <span>Admitted Status</span>
                        </label>
                        <button type="submit" class="btn btn-primary btn-sm">Save Admission Status</button>
                    </form>
                </div>
            </div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="label">Full Name</span>
                    <span class="value"><?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Email Address</span>
                    <span class="value"><?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Phone Number</span>
                    <span class="value"><?= htmlspecialchars($student['phone'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Date of Birth</span>
                    <span class="value"><?= htmlspecialchars($student['date_of_birth'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Gender</span>
                    <span class="value"><?= htmlspecialchars($student['gender'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Program / Course</span>
                    <span class="value"><?= htmlspecialchars($student['program'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Guardian Name</span>
                    <span class="value"><?= htmlspecialchars($student['guardian_name'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Guardian Phone</span>
                    <span class="value"><?= htmlspecialchars($student['guardian_phone'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item full-width">
                    <span class="label">Residential Address</span>
                    <span class="value"><?= nl2br(htmlspecialchars($student['address'], ENT_QUOTES, 'UTF-8')) ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Registered At</span>
                    <span class="value"><?= htmlspecialchars($student['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <div class="detail-item">
                    <span class="label">Last Updated</span>
                    <span class="value"><?= htmlspecialchars($student['updated_at'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
