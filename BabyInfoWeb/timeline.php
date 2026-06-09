<?php
require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = $current_user;
$error = '';
$success = '';

$childModel = new Child($db);
$timelineModel = new Timeline($db);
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

$events = [];
if ($selectedChild) {
    $events = $timelineModel->getByChildId($selectedChild['id']);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $selectedChild) {
    $title = trim($_POST['title'] ?? '');
    $event_type = trim($_POST['event_type'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $event_date = trim($_POST['event_date'] ?? date('Y-m-d H:i'));

    if (empty($title) || empty($event_type) || empty($event_date)) {
        $error = 'Title, type, and date/time are required.';
    } else {
        $event_id = $timelineModel->create($selectedChild['id'], $title, $event_type, $description, null, $event_date);
        if ($event_id) {
            $success = 'Timeline event added successfully.';
            header('Location: timeline.php?child_id=' . $selectedChild['id']);
            exit;
        }
        $error = 'Unable to add timeline event. Please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Timeline - BabyInfoWeb</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Timeline</h1>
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
                    <h2>Recent Events</h2>
                    <?php if (empty($events)): ?>
                        <p>No timeline events yet for <?php echo htmlspecialchars($selectedChild['name']); ?>.</p>
                    <?php else: ?>
                        <table>
                            <thead>
                                <tr><th>Date</th><th>Type</th><th>Title</th><th>Description</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($events as $event): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($event['event_date']); ?></td>
                                        <td><?php echo htmlspecialchars($event['event_type']); ?></td>
                                        <td><?php echo htmlspecialchars($event['title']); ?></td>
                                        <td><?php echo htmlspecialchars($event['description']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
                <div class="column card">
                    <h2>Add Timeline Event</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="title">Title</label>
                            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="event_type">Event Type</label>
                            <select id="event_type" name="event_type" required>
                                <option value="">Select type</option>
                                <?php foreach (Timeline::EVENT_TYPES as $type): ?>
                                    <option value="<?php echo $type; ?>"<?php echo (($_POST['event_type'] ?? '') === $type) ? ' selected' : ''; ?>><?php echo ucfirst($type); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="event_date">Event Date & Time</label>
                            <input type="datetime-local" id="event_date" name="event_date" value="<?php echo htmlspecialchars($_POST['event_date'] ?? date('Y-m-d\TH:i')); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                        </div>
                        <button type="submit">Add Event</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
