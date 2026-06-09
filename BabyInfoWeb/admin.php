<?php
/**
 * Admin panel for BabyInfoWeb
 */

require_once __DIR__ . '/includes/bootstrap.php';
require_auth();

if (!$auth->isAdmin()) {
    header('Location: ' . APP_URL . '/dashboard.php');
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - BabyInfoWeb</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>

    <section class="page-panel">
        <h2>Admin Panel</h2>
        <p class="page-intro">Manage users, export application data, and keep your web application administration in one place.</p>

        <div id="admin-message" class="alert" style="display:block; min-height: 48px; visibility: visible;"></div>

        <div class="card" style="margin-bottom: 24px;">
            <h3>User Management</h3>
            <div class="table-wrapper">
                <table id="admin-users-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5">Loading users…</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card" style="margin-bottom: 24px;">
            <h3>Create New User</h3>
            <form id="admin-add-user-form">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Role</label>
                    <select name="role">
                        <option value="family">Family</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <button type="submit">Create User</button>
            </form>
        </div>

        <div class="card">
            <h3>Export Data</h3>
            <p>Download the current user base in JSON or CSV format.</p>
            <div class="actions">
                <a class="button-link" href="api/users.php?format=json" target="_blank">Export JSON</a>
                <a class="button-link" href="api/users.php?format=csv" target="_blank">Export CSV</a>
            </div>
        </div>

        <div class="card" style="margin-top: 24px;">
            <h3>Import Users from CSV</h3>
            <p>Upload a CSV file with columns: username,email,password,role</p>
            <form action="admin_import.php" method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>CSV File</label>
                    <input type="file" name="users_csv" accept=".csv" required>
                </div>
                <button type="submit">Import Users</button>
            </form>
        </div>
    </section>

    <script src="public/js/admin.js"></script>
    <?php include __DIR__ . '/includes/footer.php'; ?>
</body>
</html>
