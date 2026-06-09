<?php
/**
 * Logout handler
 */

require_once __DIR__ . '/includes/bootstrap.php';

$auth->logout();
header('Location: ' . APP_URL . '/login.php');
exit;
?>
