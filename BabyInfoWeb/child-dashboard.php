<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = $current_user;
$child_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$child_id) {
    header('Location: dashboard.php');
    exit;
}

$childModel = new Child($db);
$timelineModel = new Timeline($db);
$scheduleModel = new Schedule($db);
$medicalModel = new Medical($db);

$child = $childModel->getById($child_id);
if (!$child || $child['family_id'] != $user['id']) {
    header('Location: dashboard.php');
    exit;
}

$eventCount = $timelineModel->getCount($child_id);
$scheduleCount = count($scheduleModel->getUpcoming($child_id, 30));
$medicalCount = count($medicalModel->getByChildId($child_id));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($child['name']); ?> - BabyInfoWeb</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1><?php echo htmlspecialchars($child['name']); ?>’s Dashboard</h1>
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
        <div class="card">
            <h2><?php echo htmlspecialchars($child['name']); ?></h2>
            <p>Birth date: <?php echo htmlspecialchars($child['birth_date']); ?></p>
            <p>Gender: <?php echo htmlspecialchars($child['gender'] ?: 'Not set'); ?></p>
            <div class="stats">
                <div class="stat">
                    <h3>Timeline Events</h3>
                    <p><?php echo $eventCount; ?> event<?php echo $eventCount === 1 ? '' : 's'; ?></p>
                </div>
                <div class="stat">
                    <h3>Upcoming Schedules</h3>
                    <p><?php echo $scheduleCount; ?> scheduled item<?php echo $scheduleCount === 1 ? '' : 's'; ?></p>
                </div>
                <div class="stat">
                    <h3>Medical Records</h3>
                    <p><?php echo $medicalCount; ?> record<?php echo $medicalCount === 1 ? '' : 's'; ?></p>
                </div>
            </div>
            <div class="actions">
                <a class="button-link" href="timeline.php?child_id=<?php echo $child_id; ?>">View Timeline</a>
                <a class="button-link" href="schedules.php?child_id=<?php echo $child_id; ?>">View Schedules</a>
                <a class="button-link" href="medical.php?child_id=<?php echo $child_id; ?>">View Medical</a>
            </div>
        </div>
    </div>
</body>
</html>
