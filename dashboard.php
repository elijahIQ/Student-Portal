<?php
require_once __DIR__ . '/config/database.php';

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $pdo->prepare("
        SELECT * FROM students
        WHERE student_code LIKE :q1
           OR full_name LIKE :q2
           OR email LIKE :q3
           OR phone LIKE :q4
           OR program LIKE :q5
           OR gender LIKE :q6
           OR guardian_name LIKE :q7
           OR CASE WHEN is_admitted = 1 THEN 'Admitted' ELSE 'Not Admitted' END LIKE :q8
        ORDER BY created_at DESC
    ");
    $stmt->execute([
        ':q1' => $like, ':q2' => $like, ':q3' => $like, ':q4' => $like,
        ':q5' => $like, ':q6' => $like, ':q7' => $like, ':q8' => $like,
    ]);
} else {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY created_at DESC");
}

$students = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand">Student Portal</a>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="register.php">Registration Form</a>
                <a href="dashboard.php" class="active">Dashboard</a>
            </nav>
        </div>
    </header>

    <main class="container page-section">
        <div class="page-header">
            <div>
                <h1>Students Dashboard</h1>
                <p>Search student records, view full profiles, and track admission status.</p>
            </div>
            <div class="header-actions">
                <a href="register.php" class="btn btn-primary">+ Go to Registration Form</a>
            </div>
        </div>

        <div class="card">
            <form method="GET" action="dashboard.php" class="search-bar" id="dashboardSearchForm">
                <input type="search"
                       id="tableSearchInput"
                       name="q"
                       value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                       placeholder="Search by ID, name, email, phone, program, guardian, or admission status..."
                       aria-label="Search students">
                <button type="submit" class="btn btn-secondary">Search</button>
                <?php if ($search !== ''): ?>
                    <a href="dashboard.php" class="btn btn-link">Reset</a>
                <?php endif; ?>
            </form>

            <div class="table-responsive">
                <table class="data-table" id="studentsTable">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>DOB</th>
                            <th>Gender</th>
                            <th>Program</th>
                            <th>Guardian</th>
                            <th>Admission Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr id="emptyServerRow">
                                <td colspan="11" class="empty-cell">No student records found.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $row): ?>
                                <?php
                                $thumb = !empty($row['profile_image'])
                                    ? 'uploads/' . rawurlencode($row['profile_image'])
                                    : 'assets/images/avatar.svg';
                                $statusText = $row['is_admitted'] ? 'Admitted' : 'Not Admitted';
                                ?>
                                <tr class="student-row">
                                    <td>
                                        <img src="<?= htmlspecialchars($thumb, ENT_QUOTES, 'UTF-8') ?>"
                                             alt="<?= htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8') ?>"
                                             class="table-avatar">
                                    </td>
                                    <td><?= htmlspecialchars($row['student_code'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['phone'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['date_of_birth'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['gender'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['program'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['guardian_name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($row['guardian_phone'], ENT_QUOTES, 'UTF-8') ?>)</td>
                                    <td>
                                        <span class="status-pill <?= $row['is_admitted'] ? 'status-admitted' : 'status-pending' ?>">
                                            <?= $statusText ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="view.php?id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-primary">View</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>
