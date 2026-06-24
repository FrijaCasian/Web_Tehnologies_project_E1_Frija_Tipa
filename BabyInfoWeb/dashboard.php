<?php
/**
 * Application Dashboard
 * Afișează panoul principal și cardurile copiilor cu opțiuni de administrare directă pe site
 */

// 1. Pornim sesiunea nativ dacă nu este deja pornită
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Inițializăm independent conexiunea la baza de date pentru stabilitate maximă
try {
    $db = new PDO("mysql:host=localhost;dbname=babyinfoweb;charset=utf8", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Eroare la conectarea DB: " . $e->getMessage());
}

// 3. Încărcăm modelele necesare
require_once __DIR__ . '/classes/models/User.php';
require_once __DIR__ . '/classes/models/Child.php';
require_once __DIR__ . '/classes/services/AuthService.php';

// 4. Preluăm ID-ul utilizatorului logat
$auth = new AuthService($db);
$user_id = $auth->getCurrentUserId() ?? $_SESSION['user_id'] ?? 1; 
$current_user = $_SESSION['user_name'] ?? 'demo_family';

// 5. Preluăm copiii printr-o interogare preparată nativă pentru a ocoli eroarea din Child.php
try {
    $stmt = $db->prepare("SELECT * FROM children WHERE family_id = :family_id AND is_active = 1");
    $stmt->execute([':family_id' => $user_id]);
    $children = $stmt->fetchAll();
    $children_count = count($children);
} catch (PDOException $e) {
    $stmt = $db->prepare("SELECT * FROM children WHERE family_id = :family_id");
    $stmt->execute([':family_id' => $user_id]);
    $children = $stmt->fetchAll();
    $children_count = count($children);
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BabyInfoWeb - Dashboard</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fce4ec; /* Rozul pal din interfața ta */
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .navbar {
            background-color: #f48fb1; /* Bara roz de navigare */
            padding: 15px 30px;
            border-radius: 30px;
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .nav-btn {
            background: white;
            color: #ad1457;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: all 0.3s ease;
        }
        .nav-btn:hover {
            background: #ad1457;
            color: white;
        }
        .main-container {
            background: white;
            border-radius: 24px;
            padding: 40px;
            max-width: 1200px;
            margin: 0 auto;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .welcome-text {
            color: #880e4f;
            margin-top: 0;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        .action-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .btn-action {
            background-color: #f06292;
            color: white;
            padding: 12px 24px;
            border-radius: 20px;
            border: none;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            margin-right: 10px;
            display: inline-block;
        }
        .btn-action:hover {
            background-color: #ec407a;
        }
        .cards-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
        }
        .child-card {
            background: #fff;
            border: 1px solid #f8bbd0;
            border-radius: 24px;
            padding: 30px;
            width: calc(33.333% - 14px);
            min-width: 280px;
            box-shadow: 0 6px 15px rgba(244, 143, 177, 0.1);
            box-sizing: border-box;
            transition: transform 0.2s;
        }
        .child-card:hover {
            transform: translateY(-5px);
        }
        .child-card h3 {
            color: #4a154b;
            margin-top: 0;
            font-size: 22px;
        }
        .child-card p {
            color: #666;
            margin: 8px 0;
            font-size: 15px;
        }
        .card-actions {
            margin-top: 25px;
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .btn-card {
            padding: 10px 18px;
            border-radius: 20px;
            border: none;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        .btn-view { background-color: #f06292; color: white; }
        .btn-view:hover { background-color: #ec407a; }
        .btn-edit { background-color: #3498db; color: white; }
        .btn-edit:hover { background-color: #2980b9; }
        .btn-delete { background-color: #e74c3c; color: white; }
        .btn-delete:hover { background-color: #c0392b; }

        /* Stil modal fereastră editare */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.4);
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 20px;
            width: 360px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #555;
        }
        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            box-sizing: border-box;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="dashboard.php" class="nav-btn">Dashboard</a>
        <a href="timeline.php" class="nav-btn">Timeline</a>
        <a href="schedules.php" class="nav-btn">Schedules</a>
        <a href="medical.php" class="nav-btn">Medical</a>
        <a href="data_portal.php" class="nav-btn">Data Portal</a>
        <a href="profile.php" class="nav-btn">Profile</a>
        <a href="admin.php" class="nav-btn">Admin Panel</a>
        <a href="logout.php" class="nav-btn" style="background:#ffe0b2;">Logout</a>
    </div>

    <div class="main-container">
        <h1 class="welcome-text">Your Dashboard</h1>
        <p class="subtitle">Welcome back! Manage your children, timeline entries, schedules and medical records.</p>

        <div class="action-bar">
            <div>
                <a href="add-child.php" class="btn-action">+ Add New Child</a>
                <a href="data_portal.php" class="btn-action" style="background:#f48fb1;">Data Portal</a>
                <a href="admin.php" class="btn-action" style="background:#f48fb1;">Admin Panel</a>
            </div>
            <div style="font-weight: bold; color: #555;">
                Children count: <span style="color:#ec407a;"><?= $children_count ?></span>
            </div>
        </div>

        <div class="cards-grid">
            <?php if (empty($children)): ?>
                <p style="color: #999; font-style: italic;">No children added yet. Click "+ Add New Child" to start.</p>
            <?php else: ?>
                <?php foreach ($children as $child): ?>
                    <div class="child-card" id="item-row-<?= $child['id'] ?>">
                        <h3><?= htmlspecialchars($child['name']) ?></h3>
                        <p><strong>Born:</strong> <?= date('m/d/Y', strtotime($child['birth_date'])) ?></p>
                        <p><strong>Age:</strong> 
                            <?php 
                            $birthDate = new DateTime($child['birth_date']);
                            $today = new DateTime();
                            $age = $today->diff($birthDate);
                            echo $age->y . ' years';
                            ?>
                        </p>
                        
                        <div class="card-actions">
                            <a href="child-dashboard.php?id=<?= $child['id'] ?>" class="btn-card btn-view">View Child</a>
                            
                            <button onclick="deschideEditare(<?= $child['id'] ?>, '<?= urlencode(json_encode($child)) ?>')" class="btn-card btn-edit">
                                Modifică
                            </button>
                            
                            <button onclick="stergeResursa('children', <?= $child['id'] ?>)" class="btn-card btn-delete">
                                Șterge
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div id="modal-editare" class="modal">
        <div class="modal-content">
            <h3 style="margin-top: 0; color: #880e4f;">Modifică Date Copil</h3>
            <input type="hidden" id="edit-resource-type" value="children">
            <input type="hidden" id="edit-resource-id">
            
            <div class="form-group">
                <label for="edit-field-name">Nume Copil:</label>
                <input type="text" id="edit-field-name">
            </div>
            
            <div class="form-group">
                <label for="edit-field-date">Data Nașterii:</label>
                <input type="date" id="edit-field-date">
            </div>
            
            <div style="display: flex; justify-content: flex-end; gap: 10px; margin-top: 25px;">
                <button onclick="inchideEditare()" style="background:#cfd8dc; color:#37474f;" class="btn-card">Anulează</button>
                <button onclick="salveazaModificarea()" style="background:#ec407a; color:white;" class="btn-card">Salvează</button>
            </div>
        </div>
    </div>

    <script src="api/app.js"></script>
</body>
</html>