<?php
/**
 * API Endpoint: Medical Records
 * GET    /api/medical - Get medical records
 * POST   /api/medical - Create medical record
 * PUT    /api/medical/{id} - Update record
 * DELETE /api/medical/{id} - Delete record
 */

$api = require_once __DIR__ . '/index.php';
$db = $api['db'];
$method = $api['method'];
$resource_id = $api['resource_id'];

require_once __DIR__ . '/../classes/models/Medical.php';
require_once __DIR__ . '/../classes/models/Child.php';
require_once __DIR__ . '/../classes/services/AuthService.php';

$auth = new AuthService($db);
if (!$auth->isAuthenticated()) {
    APIResponse::unauthorized('Authentication required');
}

$user_id = $auth->getCurrentUserId();
$medical = new Medical($db);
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

    $records = $medical->getByChildId($child_id);
    APIResponse::success($records);
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['child_id']) || !isset($data['record_type']) || !isset($data['title']) || !isset($data['record_date'])) {
        APIResponse::validationError(['Required fields missing']);
    }

    $child = $child_model->getById($data['child_id']);
    if (!$child || $child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    $record_id = $medical->create(
        $data['child_id'],
        $data['record_type'],
        $data['title'],
        $data['record_date'],
        $data['description'] ?? null,
        $data['healthcare_provider'] ?? null,
        $data['notes'] ?? null
    );

    if ($record_id) {
        APIResponse::created(['id' => $record_id], 'Medical record created successfully');
    } else {
        APIResponse::error('Failed to create medical record');
    }
} elseif ($method === 'PUT') {
    if (!$resource_id) {
        APIResponse::error('Record ID required', null, 400);
    }

    $record = $medical->getById($resource_id);
    if (!$record) {
        APIResponse::notFound('Record not found');
    }

    $child = $child_model->getById($record['child_id']);
    if (!$child || $child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if ($medical->update($resource_id, $data)) {
        APIResponse::success(['id' => $resource_id], 'Medical record updated successfully');
    } else {
        APIResponse::error('Failed to update medical record');
    }
} elseif ($method === 'DELETE') {
    if (!$resource_id) {
        APIResponse::error('Record ID required', null, 400);
    }

    $record = $medical->getById($resource_id);
    if (!$record) {
        APIResponse::notFound('Record not found');
    }

    $child = $child_model->getById($record['child_id']);
    if (!$child || $child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    if ($medical->delete($resource_id)) {
        APIResponse::success(null, 'Medical record deleted successfully');
    } else {
        APIResponse::error('Failed to delete medical record');
    }
}
?>
