<?php
/**
 * API Endpoint: Users
 * GET    /api/users - List users
 * POST   /api/users - Create user
 * GET    /api/users/{id} - Get specific user
 * PUT    /api/users/{id} - Update user
 * DELETE /api/users/{id} - Delete user
 */

$api = require_once __DIR__ . '/index.php';
$db = $api['db'];
$method = $api['method'];
$resource_id = $api['resource_id'] ?? null;

if (!$resource_id && isset($_GET['id'])) {
    $resource_id = intval($_GET['id']);
}

require_once __DIR__ . '/../classes/models/User.php';
require_once __DIR__ . '/../classes/services/AuthService.php';

$auth = new AuthService($db);
if (!$auth->isAuthenticated()) {
    APIResponse::unauthorized('Authentication required');
}

if (!$auth->isAdmin()) {
    APIResponse::forbidden('Admin access required');
}

$userModel = new User($db);

if ($method === 'GET') {
    if ($resource_id) {
        $user = $userModel->getById($resource_id);
        if (!$user) {
            APIResponse::notFound('User not found');
        }
        APIResponse::success($user);
    }

    if (isset($_GET['format']) && strtolower($_GET['format']) === 'csv') {
        $users = $userModel->getAll();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="babyinfoweb-users.csv"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['id', 'username', 'email', 'role', 'is_active', 'created_at', 'updated_at']);
        foreach ($users as $user) {
            fputcsv($output, [$user['id'], $user['username'], $user['email'], $user['role'], $user['is_active'], $user['created_at'], $user['updated_at']]);
        }
        fclose($output);
        exit;
    }

    $users = $userModel->getAll();
    APIResponse::success($users);
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (empty($data['username']) || empty($data['email']) || empty($data['password'])) {
        APIResponse::validationError(['username' => 'Username is required', 'email' => 'Email is required', 'password' => 'Password is required']);
    }

    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        APIResponse::validationError(['email' => 'Invalid email format']);
    }

    if ($userModel->userExists($data['username'])) {
        APIResponse::error('A user with that username already exists');
    }

    $newUserId = $userModel->register($data['username'], $data['email'], $data['password']);
    if (!$newUserId) {
        APIResponse::error('Failed to create user');
    }

    if (!empty($data['role']) && in_array($data['role'], ['family', 'admin'], true)) {
        $userModel->setRole($newUserId, $data['role']);
    }

    APIResponse::created(['id' => $newUserId], 'User created successfully');
}

if ($method === 'PUT') {
    if (!$resource_id) {
        APIResponse::error('User ID required', null, 400);
    }

    $user = $userModel->getById($resource_id);
    if (!$user) {
        APIResponse::notFound('User not found');
    }

    $data = json_decode(file_get_contents('php://input'), true);
    if (empty($data)) {
        APIResponse::error('No data provided', null, 400);
    }

    if (isset($data['username']) && $userModel->userExists($data['username']) && $data['username'] !== $user['username']) {
        APIResponse::error('Username already taken');
    }

    if ($userModel->update($resource_id, $data)) {
        APIResponse::success(['id' => $resource_id], 'User updated successfully');
    }

    APIResponse::error('Failed to update user');
}

if ($method === 'DELETE') {
    if (!$resource_id) {
        APIResponse::error('User ID required', null, 400);
    }

    $user = $userModel->getById($resource_id);
    if (!$user) {
        APIResponse::notFound('User not found');
    }

    if ($userModel->delete($resource_id)) {
        APIResponse::success(null, 'User deleted successfully');
    }

    APIResponse::error('Failed to delete user');
}

APIResponse::error('Method not allowed', null, 405);
