<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = $current_user;
$error = '';
$success = '';

$childModel = new Child($db);
$scheduleModel = new Schedule($db);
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

$date = trim($_GET['date'] ?? date('Y-m-d'));
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    $date = date('Y-m-d');
}

$schedules = [];
if ($selectedChild) {
    $schedules = $scheduleModel->getByDate($selectedChild['id'], $date);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selectedChild) {
    $schedule_type = trim($_POST['schedule_type'] ?? '');
    $start_time = trim($_POST['start_time'] ?? '');
    $end_time = trim($_POST['end_time'] ?? '');
    $scheduled_date = trim($_POST['scheduled_date'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if (empty($schedule_type) || empty($start_time) || empty($end_time) || empty($scheduled_date)) {
        $error = 'All schedule fields are required.';
    } else {
        $schedule_id = $scheduleModel->create($selectedChild['id'], $schedule_type, $start_time, $end_time, $scheduled_date, $notes);
        if ($schedule_id) {
            $success = 'Schedule created successfully.';
            header('Location: schedules.php?child_id=' . $selectedChild['id'] . '&date=' . urlencode($scheduled_date));
            exit;
        }
        $error = 'Unable to create schedule. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Schedules - BabyInfoWeb</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Schedules</h1>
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
                    <div class="form-group" style="flex:1; min-width:220px;">
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>" onchange="this.form.submit()">
                    </div>
                </form>
            <?php endif; ?>
        </div>

        <?php if ($selectedChild): ?>
            <div class="row">
                <div class="column card">
                    <h2>Today's Schedules</h2>
                    <?php if (empty($schedules)): ?>
                        <p>No schedules found for <?php echo htmlspecialchars($date); ?>.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr><th>Type</th><th>Time</th><th>Notes</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schedules as $schedule): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($schedule['schedule_type']); ?></td>
                                        <td><?php echo htmlspecialchars($schedule['start_time']) . ' - ' . htmlspecialchars($schedule['end_time']); ?></td>
                                        <td><?php echo htmlspecialchars($schedule['notes']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
                <div class="column card">
                    <h2>Add Schedule</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="schedule_type">Type</label>
                            <select id="schedule_type" name="schedule_type" required>
                                <option value="">Select type</option>
                                <?php foreach (Schedule::SCHEDULE_TYPES as $type): ?>
                                    <option value="<?php echo $type; ?>"<?php echo (($_POST['schedule_type'] ?? '') === $type) ? ' selected' : ''; ?>><?php echo ucfirst($type); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="scheduled_date">Date</label>
                            <input type="date" id="scheduled_date" name="scheduled_date" value="<?php echo htmlspecialchars($_POST['scheduled_date'] ?? $date); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="start_time">Start Time</label>
                            <input type="time" id="start_time" name="start_time" value="<?php echo htmlspecialchars($_POST['start_time'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="end_time">End Time</label>
                            <input type="time" id="end_time" name="end_time" value="<?php echo htmlspecialchars($_POST['end_time'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="notes">Notes</label>
                            <textarea id="notes" name="notes" rows="4"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit">Add Schedule</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
