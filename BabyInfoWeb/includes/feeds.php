<?php
/**
 * Feed Generator
 * Generates RSS, Atom, and JSON feeds
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Database.php';
require_once __DIR__ . '/../classes/models/Timeline.php';
require_once __DIR__ . '/../classes/models/Child.php';
require_once __DIR__ . '/../classes/services/RSSService.php';

$db = new Database();
$rss_service = new RSSService($db);

$type = $_GET['type'] ?? 'rss';
$child_id = $_GET['child_id'] ?? null;

if (!$child_id) {
    header('HTTP/1.0 400 Bad Request');
    echo 'Child ID required';
    exit;
}

// Verify child exists
$child_model = new Child($db);
$child = $child_model->getById($child_id);

if (!$child) {
    header('HTTP/1.0 404 Not Found');
    echo 'Child not found';
    exit;
}

// Generate appropriate feed
switch ($type) {
    case 'rss':
        header('Content-Type: application/rss+xml; charset=utf-8');
        echo $rss_service->generateFeed($child_id);
        break;
    case 'atom':
        header('Content-Type: application/atom+xml; charset=utf-8');
        echo $rss_service->generateAtomFeed($child_id);
        break;
    case 'json':
        header('Content-Type: application/json; charset=utf-8');
        echo $rss_service->generateJsonFeed($child_id);
        break;
    default:
        header('HTTP/1.0 400 Bad Request');
        echo 'Invalid feed type';
}
?>
