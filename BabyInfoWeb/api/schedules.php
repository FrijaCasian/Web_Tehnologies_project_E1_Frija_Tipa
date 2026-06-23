<?php
/**
 * API Endpoint: Schedules
 * GET    /api/schedules - Get schedules
 * POST   /api/schedules - Create schedule
 * PUT    /api/schedules/{id} - Update schedule
 * DELETE /api/schedules/{id} - Delete schedule
 */

$api = require_once __DIR__ . '/index.php';
$db = $api['db'];
$method = $api['method'];
$resource_id = $api['resource_id'];

require_once __DIR__ . '/../classes/models/User.php';
require_once __DIR__ . '/../classes/models/Schedule.php';
require_once __DIR__ . '/../classes/models/Child.php';
require_once __DIR__ . '/../classes/services/AuthService.php';

$auth = new AuthService($db);
if (!$auth->isAuthenticated()) {
    APIResponse::unauthorized('Authentication required');
}

$user_id = $auth->getCurrentUserId();
$schedule = new Schedule($db);
$child_model = new Child($db);

if ($method === 'GET') {
    $child_id = $_GET['child_id'] ?? null;
    $date = $_GET['date'] ?? null;

    // MODIFICARE AUTOMATĂ: Dacă nu avem child_id, selectăm primul copil al familiei logate
    if (!$child_id) {
        $my_children = $child_model->getByFamilyId($user_id);
        if (!empty($my_children)) {
            $child_id = $my_children[0]['id'];
        } else {
            APIResponse::success([]);
            exit;
        }
    }

    $child = $child_model->getById($child_id);
    if (!$child || (int)$child['family_id'] !== (int)$user_id) {
        APIResponse::forbidden('Access denied');
    }

    if ($date) {
        $schedules = $schedule->getByDate($child_id, $date);
    } else {
        $schedules = $schedule->getUpcoming($child_id);
    }

    APIResponse::success($schedules);
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['child_id']) || !isset($data['schedule_type']) || !isset($data['start_time']) || !isset($data['end_time']) || !isset($data['scheduled_date'])) {
        APIResponse::validationError(['Required fields missing']);
    }

    $child = $child_model->getById($data['child_id']);
    if (!$child || (int)$child['family_id'] !== (int)$user_id) {
        APIResponse::forbidden('Access denied');
    }

    $schedule_id = $schedule->create(
        $data['child_id'],
        $data['schedule_type'],
        $data['start_time'],
        $data['end_time'],
        $data['scheduled_date'],
        $data['notes'] ?? null
    );

    if ($schedule_id) {
        APIResponse::created(['id' => $schedule_id], 'Schedule created successfully');
    } else {
        APIResponse::error('Failed to create schedule');
    }
} elseif ($method === 'PUT') {
    if (!$resource_id) {
        APIResponse::error('Schedule ID required', null, 400);
    }

    $sch = $schedule->getById($resource_id);
    if (!$sch) {
        APIResponse::notFound('Schedule not found');
    }

    $child = $child_model->getById($sch['child_id']);
    if (!$child || (int)$child['family_id'] !== (int)$user_id) {
        APIResponse::forbidden('Access denied');
    }

    $raw_data = json_decode(file_get_contents('php://input'), true);
    if (!$raw_data) {
        APIResponse::error('Invalid JSON payload', null, 400);
    }

    // MODIFICARE AUTOMATĂ: Whitelisting (Filtrare câmpuri permise)
    $allowed_fields = ['schedule_type', 'start_time', 'end_time', 'scheduled_date', 'notes'];
    $filtered_data = array_intersect_key($raw_data, array_flip($allowed_fields));

    if (empty($filtered_data)) {
        APIResponse::error('No valid fields to update', null, 400);
    }

    if ($schedule->update($resource_id, $filtered_data)) {
        APIResponse::success(['id' => $resource_id], 'Schedule updated successfully');
    } else {
        APIResponse::error('Failed to update schedule');
    }
} elseif ($method === 'DELETE') {
    if (!$resource_id) {
        APIResponse::error('Schedule ID required', null, 400);
    }

    $sch = $schedule->getById($resource_id);
    if (!$sch) {
        APIResponse::notFound('Schedule not found');
    }

    $child = $child_model->getById($sch['child_id']);
    if (!$child || (int)$child['family_id'] !== (int)$user_id) {
        APIResponse::forbidden('Access denied');
    }

    if ($schedule->delete($resource_id)) {
        APIResponse::success(null, 'Schedule deleted successfully');
    } else {
        APIResponse::error('Failed to delete schedule');
    }
} else {
    APIResponse::error('Method not allowed', null, 405);
}
?>