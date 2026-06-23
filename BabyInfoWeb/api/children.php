<?php
/**
 * API Endpoint: Children
 * GET    /api/children - Get all children for user
 * POST   /api/children - Create new child
 * GET    /api/children/{id} - Get specific child
 * PUT    /api/children/{id} - Update child
 * DELETE /api/children/{id} - Delete child
 */

$api = require_once __DIR__ . '/index.php';
$db = $api['db'];
$method = $api['method'];
$resource_id = $api['resource_id'];

require_once __DIR__ . '/../classes/models/User.php';
require_once __DIR__ . '/../classes/models/Child.php';
require_once __DIR__ . '/../classes/services/AuthService.php';

// Check authentication
$auth = new AuthService($db);
if (!$auth->isAuthenticated()) {
    APIResponse::unauthorized('Authentication required');
}

$user_id = $auth->getCurrentUserId();
$child = new Child($db);

if ($method === 'GET') {
    if ($resource_id) {
        // Get specific child
        $child_data = $child->getById($resource_id);
        if (!$child_data || (int)$child_data['family_id'] !== (int)$user_id) {
            APIResponse::notFound('Child not found');
        }
        APIResponse::success($child_data);
    } else {
        // Get all children for user
        $children = $child->getByFamilyId($user_id);
        APIResponse::success($children);
    }
} elseif ($method === 'POST') {
    // Create new child
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['name']) || !isset($data['birth_date'])) {
        APIResponse::validationError(['name' => 'Name required', 'birth_date' => 'Birth date required']);
    }

    $child_id = $child->create(
        $user_id,
        $data['name'],
        $data['birth_date'],
        $data['gender'] ?? null,
        $data['photo_path'] ?? null
    );

    if ($child_id) {
        APIResponse::created(['id' => $child_id], 'Child created successfully');
    } else {
        APIResponse::error('Failed to create child');
    }
} elseif ($method === 'PUT') {
    // Update child
    if (!$resource_id) {
        APIResponse::error('Child ID required', null, 400);
    }

    $child_data = $child->getById($resource_id);
    if (!$child_data || (int)$child_data['family_id'] !== (int)$user_id) {
        APIResponse::notFound('Child not found');
    }

    $raw_data = json_decode(file_get_contents('php://input'), true);
    if (!$raw_data) {
        APIResponse::error('Invalid JSON payload', null, 400);
    }

    // MODIFICARE AUTOMATĂ: Whitelisting împotriva Mass Assignment
    $allowed_fields = ['name', 'birth_date', 'gender', 'photo_path'];
    $filtered_data = array_intersect_key($raw_data, array_flip($allowed_fields));

    if (empty($filtered_data)) {
        APIResponse::error('No valid fields to update', null, 400);
    }

    if ($child->update($resource_id, $filtered_data)) {
        APIResponse::success(['id' => $resource_id], 'Child updated successfully');
    } else {
        APIResponse::error('Failed to update child');
    }
} elseif ($method === 'DELETE') {
    // Delete child
    if (!$resource_id) {
        APIResponse::error('Child ID required', null, 400);
    }

    $child_data = $child->getById($resource_id);
    if (!$child_data || (int)$child_data['family_id'] !== (int)$user_id) {
        APIResponse::notFound('Child not found');
    }

    if ($child->delete($resource_id)) {
        APIResponse::success(null, 'Child deleted successfully');
    } else {
        APIResponse::error('Failed to delete child');
    }
} else {
    APIResponse::error('Method not allowed', null, 405);
}
?>