<?php
session_start();
require_once __DIR__ . '/config/database.php';

$feedback = $_SESSION['form_feedback'] ?? null;
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['form_feedback'], $_SESSION['old_input']);

function old_val(array $old, string $key, string $default = ''): string {
    return htmlspecialchars($old[$key] ?? $default, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration Form</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand">Student Portal</a>
            <nav class="nav-links">
                <a href="index.php">Home</a>
                <a href="register.php" class="active">Registration Form</a>
                <a href="dashboard.php">Dashboard</a>
            </nav>
        </div>
    </header>

    <main class="container page-section">
        <div class="page-header">
            <div>
                <h1>Student Registration Form</h1>
                <p>Complete all fields below to register a new student record.</p>
            </div>
            <div class="header-actions">
                <a href="dashboard.php" class="btn btn-secondary">&larr; Back to Dashboard</a>
            </div>
        </div>

        <div class="card">
            <?php if ($feedback): ?>
                <div class="alert alert-<?= $feedback['type'] === 'success' ? 'success' : 'error' ?>" role="alert">
                    <?= htmlspecialchars($feedback['message'], ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <form action="actions/save_student.php" method="POST" enctype="multipart/form-data" class="form-grid">
                <div class="form-group">
                    <label for="full_name">Full Name *</label>
                    <input type="text" id="full_name" name="full_name" required value="<?= old_val($oldInput, 'full_name') ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" required value="<?= old_val($oldInput, 'email') ?>">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number *</label>
                    <input type="text" id="phone" name="phone" required value="<?= old_val($oldInput, 'phone') ?>">
                </div>

                <div class="form-group">
                    <label for="date_of_birth">Date of Birth *</label>
                    <input type="date" id="date_of_birth" name="date_of_birth" required value="<?= old_val($oldInput, 'date_of_birth') ?>">
                </div>

                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select id="gender" name="gender" required>
                        <option value="">Select gender</option>
                        <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                            <option value="<?= $g ?>" <?= (isset($oldInput['gender']) && $oldInput['gender'] === $g) ? 'selected' : '' ?>>
                                <?= $g ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="program">Program / Course *</label>
                    <input type="text" id="program" name="program" required placeholder="e.g., BSc Computer Science" value="<?= old_val($oldInput, 'program') ?>">
                </div>

                <div class="form-group">
                    <label for="guardian_name">Guardian / Emergency Contact Name *</label>
                    <input type="text" id="guardian_name" name="guardian_name" required value="<?= old_val($oldInput, 'guardian_name') ?>">
                </div>

                <div class="form-group">
                    <label for="guardian_phone">Guardian / Emergency Contact Phone *</label>
                    <input type="text" id="guardian_phone" name="guardian_phone" required value="<?= old_val($oldInput, 'guardian_phone') ?>">
                </div>

                <div class="form-group full-width">
                    <label for="address">Residential Address *</label>
                    <textarea id="address" name="address" rows="3" required><?= old_val($oldInput, 'address') ?></textarea>
                </div>

                <div class="form-group full-width">
                    <label for="profile_image">Profile Image (JPG, PNG, WEBP — max 2MB)</label>
                    <input type="file" id="profile_image" name="profile_image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                </div>

                <div class="form-actions full-width">
                    <button type="submit" class="btn btn-primary">Submit Registration</button>
                    <a href="dashboard.php" class="btn btn-secondary">View Dashboard</a>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
