<?php
/**
 * Admin CSV import for users
 */

require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

if (!$auth->isAdmin()) {
    header('Location: ' . APP_URL . '/dashboard.php');
    exit;
}

require_once __DIR__ . '/classes/models/User.php';
$userModel = new User($db);

$results = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['users_csv'])) {
    $file = $_FILES['users_csv'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $results[] = ['status' => 'error', 'message' => 'File upload failed.'];
    } else {
        $handle = fopen($file['tmp_name'], 'r');
        if ($handle === false) {
            $results[] = ['status' => 'error', 'message' => 'Unable to open the uploaded file.'];
        } else {
            $row = 0;
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                $row++;
                if ($row === 1 && stripos(implode(',', $data), 'username') !== false) {
                    continue;
                }

                if (count($data) < 3) {
                    $results[] = ['status' => 'error', 'message' => "Row {$row} is missing required columns."];
                    continue;
                }

                [$username, $email, $password] = array_map('trim', array_slice($data, 0, 3));
                $role = trim($data[3] ?? 'family');
                if ($role !== 'admin') {
                    $role = 'family';
                }

                if (empty($username) || empty($email) || empty($password) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $results[] = ['status' => 'error', 'message' => "Row {$row} contains invalid data."];
                    continue;
                }

                if ($userModel->userExists($username)) {
                    $results[] = ['status' => 'warning', 'message' => "User '{$username}' already exists."];
                    continue;
                }

                $newId = $userModel->register($username, $email, $password);
                if ($newId) {
                    if ($role === 'admin') {
                        $userModel->setRole($newId, 'admin');
                    }
                    $results[] = ['status' => 'success', 'message' => "Imported '{$username}' successfully."];
                } else {
                    $results[] = ['status' => 'error', 'message' => "Failed to import '{$username}'."];
                }
            }
            fclose($handle);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Import Users - BabyInfoWeb</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <section class="page-panel">
        <h2>Import Users from CSV</h2>
        <p class="page-intro">Review the results and return to the admin panel when finished.</p>

        <div class="card">
            <?php if (empty($results)): ?>
                <p>No results to show. Please upload a CSV from the admin panel.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($results as $result): ?>
                        <li class="alert <?php echo $result['status'] === 'error' ? 'error' : ($result['status'] === 'warning' ? 'success' : 'success'); ?>">
                            <?php echo htmlspecialchars($result['message']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <div class="actions" style="margin-top: 24px;">
            <a class="button-link" href="admin.php">Back to Admin Panel</a>
        </div>
    </section>
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
