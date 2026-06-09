<?php
/**
 * API Endpoint: Timeline
 * GET    /api/timeline/{child_id} - Get timeline events
 * POST   /api/timeline - Create timeline event
 * GET    /api/timeline/{id} - Get specific event
 * PUT    /api/timeline/{id} - Update event
 * DELETE /api/timeline/{id} - Delete event
 */

$api = require_once __DIR__ . '/index.php';
$db = $api['db'];
$method = $api['method'];
$resource_id = $api['resource_id'];

require_once __DIR__ . '/../classes/models/Timeline.php';
require_once __DIR__ . '/../classes/models/Child.php';
require_once __DIR__ . '/../classes/services/AuthService.php';

// Check authentication
$auth = new AuthService($db);
if (!$auth->isAuthenticated()) {
    APIResponse::unauthorized('Authentication required');
}

$user_id = $auth->getCurrentUserId();
$timeline = new Timeline($db);
$child_model = new Child($db);

if ($method === 'GET') {
    if ($resource_id) {
        // Get specific event
        $event = $timeline->getById($resource_id);
        if (!$event) {
            APIResponse::notFound('Event not found');
        }
        
        // Verify ownership
        $child = $child_model->getById($event['child_id']);
        if (!$child || $child['family_id'] !== $user_id) {
            APIResponse::forbidden('Access denied');
        }
        
        APIResponse::success($event);
    } else {
        // Get events for child - child_id should be in query params
        $child_id = $_GET['child_id'] ?? null;
        $limit = $_GET['limit'] ?? 50;
        $offset = $_GET['offset'] ?? 0;

        if (!$child_id) {
            APIResponse::error('child_id parameter required', null, 400);
        }

        $child = $child_model->getById($child_id);
        if (!$child || $child['family_id'] !== $user_id) {
            APIResponse::forbidden('Access denied');
        }

        $events = $timeline->getByChildId($child_id, $limit, $offset);
        APIResponse::success($events);
    }
} elseif ($method === 'POST') {
    // Create timeline event
    $data = json_decode(file_get_contents('php://input'), true);

    if (!isset($data['child_id']) || !isset($data['title']) || !isset($data['event_type'])) {
        APIResponse::validationError(['child_id' => 'Required', 'title' => 'Required', 'event_type' => 'Required']);
    }

    // Verify ownership
    $child = $child_model->getById($data['child_id']);
    if (!$child || $child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    $event_id = $timeline->create(
        $data['child_id'],
        $data['title'],
        $data['event_type'],
        $data['description'] ?? null,
        $data['media_path'] ?? null,
        $data['event_date'] ?? null
    );

    if ($event_id) {
        APIResponse::created(['id' => $event_id], 'Event created successfully');
    } else {
        APIResponse::error('Failed to create event');
    }
} elseif ($method === 'PUT') {
    // Update event
    if (!$resource_id) {
        APIResponse::error('Event ID required', null, 400);
    }

    $event = $timeline->getById($resource_id);
    if (!$event) {
        APIResponse::notFound('Event not found');
    }

    $child = $child_model->getById($event['child_id']);
    if (!$child || $child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if ($timeline->update($resource_id, $data)) {
        APIResponse::success(['id' => $resource_id], 'Event updated successfully');
    } else {
        APIResponse::error('Failed to update event');
    }
} elseif ($method === 'DELETE') {
    // Delete event
    if (!$resource_id) {
        APIResponse::error('Event ID required', null, 400);
    }

    $event = $timeline->getById($resource_id);
    if (!$event) {
        APIResponse::notFound('Event not found');
    }

    $child = $child_model->getById($event['child_id']);
    if (!$child || $child['family_id'] !== $user_id) {
        APIResponse::forbidden('Access denied');
    }

    if ($timeline->delete($resource_id)) {
        APIResponse::success(null, 'Event deleted successfully');
    } else {
        APIResponse::error('Failed to delete event');
    }
} else {
    APIResponse::error('Method not allowed', null, 405);
}
?>
