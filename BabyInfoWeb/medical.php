<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = $current_user;
$error = '';
$success = '';

$childModel = new Child($db);
$medicalModel = new Medical($db);
$children = $childModel->getByFamilyId($user['id']);

$child_id = filter_input(INPUT_GET, 'child_id', FILTER_VALIDATE_INT);
if (!$child_id && !empty($children)) {
    $child_id = $children[0]['id'];
}

$selectedChild = $child_id ? $childModel->getById($child_id) : null;

if ($child_id && (!$selectedChild || $selectedChild['family_id'] != $user['id'])) {
    $error = 'Selected child not found.';
    $selectedChild = null;
}

$records = [];
if ($selectedChild) {
    $records = $medicalModel->getByChildId($selectedChild['id']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selectedChild) {
    $record_type = trim($_POST['record_type'] ?? '');
    $title = trim($_POST['title'] ?? '');
    $record_date = trim($_POST['record_date'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $healthcare_provider = trim($_POST['healthcare_provider'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (empty($record_type) || empty($title) || empty($record_date)) {
        $error = 'Type, title, and date are required.';
    } else {
        $record_id = $medicalModel->create($selectedChild['id'], $record_type, $title, $record_date, $description, $healthcare_provider, $notes);
        if ($record_id) {
            $success = 'Medical record added successfully.';
            header('Location: medical.php?child_id=' . $selectedChild['id']);
            exit;
        }
        $error = 'Unable to add medical record. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical - BabyInfoWeb</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Medical Records</h1>
    </header>
    <nav>
        <a href="dashboard.php">Dashboard</a>
        <a href="timeline.php?child_id=<?php echo $child_id; ?>">Timeline</a>
        <a href="schedules.php?child_id=<?php echo $child_id; ?>">Schedules</a>
        <a href="medical.php?child_id=<?php echo $child_id; ?>">Medical</a>
        <a href="profile.php">Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
    <div class="container">
        <?php if ($error): ?><div class="alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($success): ?><div class="alert success"><?php echo htmlspecialchars($success); ?></div><?php endif; ?>
        <div class="card">
            <h2>Choose Child</h2>
            <?php if (empty($children)): ?>
                <p>No child found. <a href="add-child.php">Add a child first.</a></p>
            <?php else: ?>
                <form method="GET" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
                    <div class="form-group" style="flex:1; min-width:220px;">
                        <label for="child_id">Child</label>
                        <select id="child_id" name="child_id" onchange="this.form.submit()">
                            <?php foreach ($children as $child): ?>
                                <option value="<?php echo $child['id']; ?>"<?php echo $child['id'] === $child_id ? ' selected' : ''; ?>><?php echo htmlspecialchars($child['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <?php if ($selectedChild): ?>
            <div class="row">
                <div class="column card">
                    <h2>Medical History</h2>
                    <?php if (empty($records)): ?>
                        <p>No medical records yet for <?php echo htmlspecialchars($selectedChild['name']); ?>.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr><th>Date</th><th>Type</th><th>Title</th><th>Provider</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($records as $record): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($record['record_date']); ?></td>
                                        <td><?php echo htmlspecialchars($record['record_type']); ?></td>
                                        <td><?php echo htmlspecialchars($record['title']); ?></td>
                                        <td><?php echo htmlspecialchars($record['healthcare_provider']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
                <div class="column card">
                    <h2>Add Medical Record</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="record_type">Record Type</label>
                            <select id="record_type" name="record_type" required>
                                <option value="">Select type</option>
                                <?php foreach (Medical::RECORD_TYPES as $type): ?>
                                    <option value="<?php echo $type; ?>"<?php echo (($_POST['record_type'] ?? '') === $type) ? ' selected' : ''; ?>><?php echo ucfirst($type); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="record_date">Date</label>
                            <input type="date" id="record_date" name="record_date" value="<?php echo htmlspecialchars($_POST['record_date'] ?? date('Y-m-d')); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="healthcare_provider">Provider</label>
                            <input type="text" id="healthcare_provider" name="healthcare_provider" value="<?php echo htmlspecialchars($_POST['healthcare_provider'] ?? ''); ?>">
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea id="notes" name="notes" rows="4"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit">Add Record</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
