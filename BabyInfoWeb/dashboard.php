<?php
/**
 * Dashboard placeholder
 * This is the main application page after login
 */

require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

$user = $current_user;
$child_model = new Child($db);
$children = $child_model->getByFamilyId($user['id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - BabyInfoWeb</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="dashboard">
    <?php include __DIR__ . '/includes/header.php'; ?>

    <section class="page-panel">
        <h2>Your Dashboard</h2>
        <p class="page-intro">Manage your children, timeline entries, schedules and medical records from a single responsive dashboard.</p>

        <div class="actions" style="justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <a class="button-link" href="add-child.php">+ Add New Child</a>
                <a class="button-link" href="data_portal.php">Data Portal</a>
                <?php if ($auth->isAdmin()): ?>
                    <a class="button-link" href="admin.php">Admin Panel</a>
                <?php endif; ?>
            </div>
            <div>
                <strong>Children count:</strong> <span id="children-count"><?php echo count($children); ?></span>
            </div>
        </div>

        <div id="children-message" class="alert success"></div>
        <div class="cards" id="children-grid">
            <?php if (empty($children)): ?>
                <div class="card">
                    <p>No children added yet. <a href="add-child.php">Add a child</a></p>
                </div>
            <?php else: ?>
                <?php foreach ($children as $child): ?>
                    <div class="card">
                        <h3><?php echo htmlspecialchars($child['name']); ?></h3>
                        <p>Born: <?php echo date('M d, Y', strtotime($child['birth_date'])); ?></p>
                        <p>Age: <?php 
                            $months = $child_model->getAgeInMonths($child['birth_date']);
                            echo $months < 12 ? $months . ' months' : floor($months / 12) . ' years';
                        ?></p>
                        <a href="child-dashboard.php?id=<?php echo $child['id']; ?>"><button>View Child</button></a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <script src="public/js/dashboard.js"></script>
    <?php include __DIR__ . '/includes/footer.php'; ?>
