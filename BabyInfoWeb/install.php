<?php
/**
 * Installation/Setup Script
 * Run this to initialize the database and application
 */

require_once __DIR__ . '/config/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BabyInfoWeb - Setup</title>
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
        .install-container {
            max-width: 720px;
            background: rgba(255, 255, 255, 0.97);
            border-radius: 40px;
            border: 1px solid rgba(255, 190, 217, 0.7);
            box-shadow: 0 30px 80px rgba(203, 96, 155, 0.15);
            padding: 50px 40px;
        }
        h1 {
            color: #8b3774 !important;
            font-size: 2.4rem !important;
            text-align: center !important;
            margin-top: 20px !important;
        }
        h2 {
            color: #7b3b6d !important;
            margin-top: 0 !important;
        }
        p {
            color: #8f4b79 !important;
            line-height: 1.7 !important;
        }
        code {
            background: #fff8fb;
            padding: 2px 6px;
            border-radius: 4px;
            color: #6f2b50;
            font-family: monospace;
        }
        a {
            color: #ff5fa7 !important;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="install-container">
<?php

// Step 1: Create database connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("<h1>❌ Connection Error</h1><p>Failed to connect to MySQL: " . htmlspecialchars($e->getMessage()) . "</p></div></body></html>");
}

// Step 1.5: Try adding missing admin role column for existing installs
try {
    $pdo->exec("USE " . DB_NAME);
    $columnCheck = $pdo->query("SHOW COLUMNS FROM families LIKE 'role'");
    if ($columnCheck && $columnCheck->fetch() === false) {
        $pdo->exec("ALTER TABLE families ADD COLUMN role ENUM('family','admin') NOT NULL DEFAULT 'family'");
    }
} catch (PDOException $e) {
    // Ignore if database/table does not yet exist.
}

// Step 2: Get schema
$schema = include __DIR__ . '/db/schema.php';

// Step 3: Execute schema
try {
    // Split schema into individual statements
    $statements = array_filter(array_map('trim', preg_split('/;[\s\n]+/', $schema)));

    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }

    echo "<h1 style='color: #8b3774; font-size: 2.4rem; text-align: center; margin-top: 20px;'>✓ Installation Successful!</h1>";
    echo "<p style='text-align: center; color: #8f4b79; font-size: 1.05rem; margin: 20px 0 40px 0;'>Database has been initialized with all required tables.</p>";
    echo "<div style='max-width: 600px; margin: 30px auto; background: #fff5fb; padding: 30px; border-radius: 28px; border: 1px solid rgba(255, 199, 225, 0.8);'>";
    echo "<h2 style='color: #7b3b6d; margin-top: 0;'>Demo Credentials</h2>";
    echo "<p style='color: #8f4b79; line-height: 1.7;'>";
    echo "Username: <strong style='color: #6f2b50; font-family: monospace;'>demo_family</strong><br>";
    echo "Password: <strong style='color: #6f2b50; font-family: monospace;'>123456</strong>";
    echo "</p>";
    echo "</div>";
    echo "<div style='text-align: center; margin-top: 40px;'>";
    echo "<a href='index.php' style='display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #ff80b7 0%, #ff5fa7 100%); color: white; border-radius: 999px; text-decoration: none; font-weight: 700; box-shadow: 0 14px 28px rgba(255, 110, 178, 0.25); transition: transform 0.2s;'>Return to Welcome Page</a>";
    echo "</div>";

} catch (PDOException $e) {
    echo "<h1 style='color: #c74545;'>❌ Installation Error</h1>";
    echo "<p style='background: #ffe7e7; padding: 16px; border-radius: 12px; border: 1px solid #f4c2c2; color: #9d2121;'>";
    echo "Error: " . htmlspecialchars($e->getMessage());
    echo "</p>";
    echo "<div style='text-align: center; margin-top: 40px;'>";
    echo "<a href='index.php' style='display: inline-block; padding: 14px 32px; background: rgba(255, 196, 224, 0.9); color: #6f2b50; border-radius: 999px; text-decoration: none; font-weight: 700;'>Return to Welcome Page</a>";
    echo "</div>";
}

// Clean up
$pdo = null;
?>
    </div>
</body>
</html>
