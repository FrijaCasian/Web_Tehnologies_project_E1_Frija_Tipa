<?php
if (!defined('APP_URL')) {
    exit;
}
?>
<header>
    <div class="container">
        <h1>BabyInfoWeb <span class="sparkle">🦋</span></h1>
        <?php if ($auth->isAuthenticated()): ?>
            <p class="subtitle">Welcome back, <?php echo htmlspecialchars($current_user['username']); ?>. Manage the family's moments with secure tools.</p>
        <?php else: ?>
            <p class="subtitle">A responsive application for child care tracking and family management.</p>
        <?php endif; ?>
    </div>
</header>
<nav>
    <a href="<?php echo APP_URL; ?>/dashboard.php">Dashboard</a>
    <a href="<?php echo APP_URL; ?>/timeline.php">Timeline</a>
    <a href="<?php echo APP_URL; ?>/schedules.php">Schedules</a>
    <a href="<?php echo APP_URL; ?>/medical.php">Medical</a>
    <a href="<?php echo APP_URL; ?>/data_portal.php">Data Portal</a>
    <a href="<?php echo APP_URL; ?>/profile.php">Profile</a>
    <?php if ($auth->isAuthenticated() && $auth->isAdmin()): ?>
        <a href="<?php echo APP_URL; ?>/admin.php">Admin Panel</a>
    <?php endif; ?>
    <a href="<?php echo APP_URL; ?>/logout.php">Logout</a>
</nav>
<div class="container">
