<?php
/**
 * API Endpoint: Relationships
 * GET    /api/relationships - Get child relationships
 * POST   /api/relationships - Create relationship
 * DELETE /api/relationships/{id} - Delete relationship
 */

$api = require_once __DIR__ . '/index.php';
$db = $api['db'];
$method = $api['method'];
$resource_id = $api['resource_id'];

require_once __DIR__ . '/../classes/models/Relationship.php';
require_once __DIR__ . '/../classes/models/Child.php';
require_once __DIR__ . '/../classes/services/AuthService.php';

$auth = new AuthService($db);
if (!$auth->isAuthenticated()) {
    APIResponse::unauthorized('Authentication required');
}

$user_id = $auth->getCurrentUserId();
$relationship = new Relationship($db);
$child_model = new Child($db);

if ($method === 'GET') {
    $child_id = $_GET['child_id'] ?? null;

    if (!$child_id) {
        APIResponse::error('child_id parameter required', null, 400);
    }

    $child = $child_model->getById($child_id);
    if (!$child || $child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    $relationships = $relationship->getRelatedChildren($child_id);
    APIResponse::success($relationships);
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['child_id']) || !isset($data['related_child_id']) || !isset($data['relationship_type'])) {
        APIResponse::validationError(['Required fields missing']);
    }

    $child = $child_model->getById($data['child_id']);
    if (!$child || $child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    $related_child = $child_model->getById($data['related_child_id']);
    if (!$related_child || $related_child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    $rel_id = $relationship->create(
        $data['child_id'],
        $data['related_child_id'],
        $data['relationship_type']
    );

    if ($rel_id) {
        APIResponse::created(['id' => $rel_id], 'Relationship created successfully');
    } else {
        APIResponse::error('Failed to create relationship (may already exist)');
    }
} elseif ($method === 'DELETE') {
    if (!$resource_id) {
        APIResponse::error('Relationship ID required', null, 400);
    }

    // Get the relationship to verify ownership
    $sql = "SELECT r.id, c.family_id FROM relationships r 
            JOIN children c ON r.child_id = c.id 
            WHERE r.id = :id";
    $db->query($sql, [':id' => $resource_id]);
    $rel = $db->fetch();

    if (!$rel || $rel['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    if ($relationship->delete($resource_id)) {
        APIResponse::success(null, 'Relationship deleted successfully');
    } else {
        APIResponse::error('Failed to delete relationship');
    }
}
?>
