<?php
/**
 * BabyInfoWeb - Main Landing/Welcome Page
 * Guides users through the setup and login process
 */

// Check if app is already installed by checking if database connection works
$is_installed = false;
$config_file = __DIR__ . '/config/config.php';

if (file_exists($config_file)) {
    require_once $config_file;
    require_once __DIR__ . '/classes/Database.php';
    
    try {
        $db = new Database(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        // Try a simple query to verify database connection
        if ($db->query("SELECT 1")) {
            $is_installed = true;
        }
    } catch (Exception $e) {
        $is_installed = false;
    }
}

// Start session for login detection
if (session_status() === PHP_SESSION_NONE) {
    session_name('babyinfoweb_session');
    session_start();
}

// If user is already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BabyInfoWeb - Welcome</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background: linear-gradient(135deg, #ffe4f2 0%, #fff0f8 50%, #fff8fd 100%) !important;
            color: #5b2d50 !important;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .welcome-container {
            max-width: 720px;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 40px;
            border: 1px solid rgba(255, 190, 217, 0.7);
            box-shadow: 0 30px 80px rgba(203, 96, 155, 0.15);
            padding: 50px 40px;
            text-align: center;
        }
        .welcome-header {
            margin-bottom: 40px;
        }
        .welcome-header h1 {
            font-size: 3.2rem;
            color: #8b3774;
            margin: 0 0 12px 0;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .welcome-header p {
            color: #9d4f7b;
            font-size: 1.15rem;
            margin: 0;
            line-height: 1.6;
        }
        .butterfly {
            font-size: 1.5rem;
            margin-left: 8px;
        }
        .steps {
            text-align: left;
            margin: 40px 0;
        }
        .step {
            display: flex;
            gap: 20px;
            margin-bottom: 28px;
            align-items: flex-start;
        }
        .step-number {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #ff80b7 0%, #ff5fa7 100%);
            color: white;
            border-radius: 50%;
            font-weight: 700;
            font-size: 1.4rem;
            flex-shrink: 0;
        }
        .step-content h3 {
            margin: 0 0 6px 0;
            color: #7b3b6d;
            font-size: 1.1rem;
            font-weight: 700;
        }
        .step-content p {
            margin: 0;
            color: #8f4b79;
            line-height: 1.6;
            font-size: 0.95rem;
        }
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 14px;
            margin-top: 40px;
        }
        .action-button {
            display: inline-block;
            padding: 14px 32px;
            border-radius: 999px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1.05rem;
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            cursor: pointer;
        }
        .button-primary {
            background: linear-gradient(135deg, #ff80b7 0%, #ff5fa7 100%);
            color: white;
            box-shadow: 0 14px 28px rgba(255, 110, 178, 0.25);
        }
        .button-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(255, 110, 178, 0.32);
        }
        .button-secondary {
            background: rgba(255, 196, 224, 0.9);
            color: #6f2b50;
            box-shadow: 0 8px 20px rgba(255, 182, 220, 0.2);
        }
        .button-secondary:hover {
            transform: translateY(-2px);
            background: rgba(255, 182, 220, 0.95);
        }
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .status-installed {
            background: #e7f7e8;
            color: #1f7d3c;
            border: 1px solid #b9dfc5;
        }
        .status-not-installed {
            background: #ffe7e7;
            color: #9d2121;
            border: 1px solid #f4c2c2;
        }
    </style>
</head>
<body>
    <div class="welcome-container">
        <div class="welcome-header">
            <h1>BabyInfoWeb <span class="butterfly">🦋</span></h1>
            <p>A sweet place to track your little one's milestones with magic and love</p>
        </div>

        <?php if ($is_installed): ?>
            <div class="status-badge status-installed">✓ System Ready</div>
        <?php else: ?>
            <div class="status-badge status-not-installed">⚠ Setup Required</div>
        <?php endif; ?>

        <div class="steps">
            <div class="step">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Initialize Database</h3>
                    <p><?php echo $is_installed ? '✓ Complete' : 'Run the setup to create tables'; ?></p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Create an Account</h3>
                    <p>Register or use the demo account to get started</p>
                </div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Manage Your Children</h3>
                    <p>Add profiles and track timelines, schedules, and medical records</p>
                </div>
            </div>
        </div>

        <div class="action-buttons">
            <?php if (!$is_installed): ?>
                <a href="install.php" class="action-button button-primary">Get Started - Run Setup</a>
            <?php else: ?>
                <a href="login.php" class="action-button button-primary">Login to Your Account</a>
                <div style="text-align: center; color: #8f4b79; font-size: 0.95rem; margin-top: 8px;">
                    Demo account: <strong>demo_family</strong> / <strong>123456</strong>
                </div>
            <?php endif; ?>

            <?php if ($is_installed): ?>
                <a href="login.php?action=register" class="action-button button-secondary">Create New Account</a>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
