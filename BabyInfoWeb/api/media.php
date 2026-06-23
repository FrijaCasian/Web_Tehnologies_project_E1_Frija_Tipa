<?php
/**
 * API Endpoint: Media
 * GET    /api/media - Get media files
 * POST   /api/media - Upload media
 * DELETE /api/media/{id} - Delete media
 */

$api = require_once __DIR__ . '/index.php';
$db = $api['db'];
$method = $api['method'];
$resource_id = $api['resource_id'];

require_once __DIR__ . '/../classes/models/User.php';
require_once __DIR__ . '/../classes/models/Media.php';
require_once __DIR__ . '/../classes/models/Child.php';
require_once __DIR__ . '/../classes/services/AuthService.php';
require_once __DIR__ . '/../classes/services/UploadService.php';

$auth = new AuthService($db);
if (!$auth->isAuthenticated()) {
    APIResponse::unauthorized('Authentication required');
}

$user_id = $auth->getCurrentUserId();
$media_model = new Media($db);
$child_model = new Child($db);
$upload = new UploadService();

if ($method === 'GET') {
    $child_id = $_GET['child_id'] ?? null;
    $media_type = $_GET['type'] ?? null;
    $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;
    $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;

    if (!$child_id) {
        APIResponse::error('child_id parameter required', null, 400);
    }

    $child = $child_model->getById($child_id);
    if (!$child || (int)$child['family_id'] !== (int)$user_id) {
        APIResponse::forbidden('Access denied');
    }

    if ($media_type) {
        $media = $media_model->getByType($child_id, $media_type);
    } else {
        $media = $media_model->getByChildId($child_id, $limit, $offset);
    }

    APIResponse::success($media);
} elseif ($method === 'POST') {
    $child_id = $_POST['child_id'] ?? null;

    if (!$child_id) {
        APIResponse::error('child_id required', null, 400);
    }

    $child = $child_model->getById($child_id);
    if (!$child || (int)$child['family_id'] !== (int)$user_id) {
        APIResponse::forbidden('Access denied');
    }

    if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
        APIResponse::error('No valid file provided', null, 400);
    }

    $subfolder = 'child_' . $child_id;
    $upload_result = $upload->upload($_FILES['file'], $subfolder);

    if (!$upload_result['success']) {
        APIResponse::error($upload_result['message']);
    }

    $media_id = $media_model->create(
        $child_id,
        $_POST['title'] ?? 'Untitled',
        $_POST['media_type'] ?? 'photo',
        $upload_result['file_path'],
        $upload_result['file_size'],
        $_POST['description'] ?? null
    );

    if ($media_id) {
        APIResponse::created(['id' => $media_id, 'file_path' => $upload_result['file_path']], 'Media uploaded successfully');
    } else {
        // Rollback fizic în caz de eroare la inserarea în baza de date
        $upload->deleteFile($upload_result['file_path']);
        APIResponse::error('Failed to save media record');
    }
} elseif ($method === 'DELETE') {
    if (!$resource_id) {
        APIResponse::error('Media ID required', null, 400);
    }

    $media = $media_model->getById($resource_id);
    if (!$media) {
        APIResponse::notFound('Media not found');
    }

    $child = $child_model->getById($media['child_id']);
    if (!$child || (int)$child['family_id'] !== (int)$user_id) {
        APIResponse::forbidden('Access denied');
    }

    // MODIFICARE AUTOMATĂ: Curățarea fișierului fizic de pe disc la ștergerea rândului
    if ($media_model->delete($resource_id)) {
        if (!empty($media['file_path'])) {
            $upload->deleteFile($media['file_path']);
        }
        APIResponse::success(null, 'Media deleted successfully');
    } else {
        APIResponse::error('Failed to delete media');
    }
} else {
    APIResponse::error('Method not allowed', null, 405);
}
?>