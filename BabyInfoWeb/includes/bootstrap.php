<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/services/AuthService.php';

require_once __DIR__ . '/../classes/models/User.php';
require_once __DIR__ . '/../classes/models/Child.php';
require_once __DIR__ . '/../classes/models/Timeline.php';
require_once __DIR__ . '/../classes/models/Schedule.php';
require_once __DIR__ . '/../classes/models/Media.php';
require_once __DIR__ . '/../classes/models/Medical.php';
require_once __DIR__ . '/../classes/models/Relationship.php';
$db = new Database();

// Initialize authentication
$auth = new AuthService($db);

// Check session timeout
if ($auth->isAuthenticated()) {
    if (!$auth->checkSessionTimeout()) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}

// Get current user if authenticated
$current_user = $auth->getCurrentUser();

// Helper function to require authentication
function require_auth() {
    global $auth;
    if (!$auth->isAuthenticated()) {
        header('Location: ' . APP_URL . '/login.php');
        exit;
    }
}

// Helper function to get current user ID
function get_user_id() {
    global $auth;
    return $auth->getCurrentUserId();
}

// Helper function for logging
function log_action($action, $resource_type = null, $resource_id = null, $changes = null) {
    global $db, $auth;
    
    if (!$auth->isAuthenticated()) {
        return;
    }

    $sql = "INSERT INTO audit_log (family_id, action, resource_type, resource_id, changes, ip_address, user_agent) 
            VALUES (:family_id, :action, :resource_type, :resource_id, :changes, :ip_address, :user_agent)";

    $db->query($sql, [
        ':family_id' => $auth->getCurrentUserId(),
        ':action' => $action,
        ':resource_type' => $resource_type,
        ':resource_id' => $resource_id,
        ':changes' => $changes ? json_encode($changes) : null,
        ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ':user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null
    ]);
}

// Development helper function
function dd($var) {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    exit;
}

// Development helper function
function dump($var) {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
}
?>
