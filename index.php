<?php
require_once __DIR__ . '/config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal — Home</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand">Student Portal</a>
            <nav class="nav-links">
                <a href="index.php" class="active">Home</a>
                <a href="register.php">Registration Form</a>
                <a href="dashboard.php">Dashboard</a>
            </nav>
        </div>
    </header>

    <main class="container hero">
        <div class="hero-card">
            <span class="badge">Admissions &amp; Records</span>
            <h1>Welcome to the Student Admission Portal</h1>
            <p>
                Submit student applications, review complete profiles with uploaded photos,
                update admission status, and search records in real time from the dashboard.
            </p>
            <div class="hero-actions">
                <a href="register.php" class="btn btn-primary">Go to Registration Form</a>
                <a href="dashboard.php" class="btn btn-secondary">Open Dashboard</a>
            </div>
        </div>
    </main>
</body>
</html>
