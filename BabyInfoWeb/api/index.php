<?php
/**
 * API Initialization
 * Central entry point for REST API requests
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/services/APIResponse.php';

// Initialize database
$db = new Database();

// Set response headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// API versioning
$api_version = isset($_GET['v']) ? $_GET['v'] : API_VERSION;

// Parse request
$request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$script_dir = dirname($_SERVER['SCRIPT_NAME']);
$request_path = str_replace($script_dir, '', $request_uri);
$request_parts = array_filter(explode('/', $request_path));

// Method
$method = $_SERVER['REQUEST_METHOD'];

// Extract resource and ID from path
// Pattern: /api/v1/resource/id
$resource = $request_parts[2] ?? null;
$resource_id = $request_parts[3] ?? null;

return [
    'db' => $db,
    'method' => $method,
    'resource' => $resource,
    'resource_id' => $resource_id,
    'api_version' => $api_version,
    'request_path' => $request_path
];
?>
