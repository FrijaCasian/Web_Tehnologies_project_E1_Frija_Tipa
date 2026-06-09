<?php
/**
 * BabyInfoWeb - Configuration File
 * Central configuration for the application
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'babyinfoweb');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'BabyInfoWeb');
define('APP_VERSION', '1.0.0');
define('APP_URL', 'http://localhost/BabyInfoWeb');
define('APP_DEBUG', true);

// Session Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour
define('SESSION_NAME', 'babyinfoweb_session');

// Upload Configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/media/');
define('UPLOAD_MAX_SIZE', 52428800); // 50MB
define('ALLOWED_FILE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'video/mp4', 'audio/mpeg']);

// API Configuration
define('API_ENABLED', true);
define('API_VERSION', 'v1');
define('API_RATE_LIMIT', 100); // requests per minute

// Security Settings
define('PASSWORD_MIN_LENGTH', 8);
define('ENABLE_2FA', false);

// Error Reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
}

// Set timezone
date_default_timezone_set('Europe/Bucharest');
?>
