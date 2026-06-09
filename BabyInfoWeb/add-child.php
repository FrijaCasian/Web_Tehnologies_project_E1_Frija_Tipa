<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = $current_user;
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $birth_date = trim($_POST['birth_date'] ?? '');
    $gender = trim($_POST['gender'] ?? '');

    if (empty($name) || empty($birth_date)) {
        $error = 'Name and birth date are required.';
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $birth_date)) {
        $error = 'Birth date must be in YYYY-MM-DD format.';
    } else {
        $childModel = new Child($db);
        $child_id = $childModel->create($user['id'], $name, $birth_date, $gender ?: null);

        if ($child_id) {
            header('Location: child-dashboard.php?id=' . $child_id);
            exit;
        }
        $error = 'Unable to add child. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Child - BabyInfoWeb</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Add Child</h1>
    </header>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="timeline.php">Timeline</a>
        <a href="schedules.php">Schedules</a>
        <a href="medical.php">Medical</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <div class="card">
            <?php if ($error): ?>
                <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="name">Child Name</label>
                    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="birth_date">Birth Date</label>
                    <input type="date" id="birth_date" name="birth_date" value="<?php echo htmlspecialchars($_POST['birth_date'] ?? ''); ?>" required>
                </div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender">
                        <option value="">Select gender</option>
                        <option value="M"<?php echo (($_POST['gender'] ?? '') === 'M') ? ' selected' : ''; ?>>Male</option>
                        <option value="F"<?php echo (($_POST['gender'] ?? '') === 'F') ? ' selected' : ''; ?>>Female</option>
                        <option value="Other"<?php echo (($_POST['gender'] ?? '') === 'Other') ? ' selected' : ''; ?>>Other</option>
                    </select>
                </div>
                <button type="submit">Add Child</button>
            </form>
        </div>
    </div>
</body>
</html>
