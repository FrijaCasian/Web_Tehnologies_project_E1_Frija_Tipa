<?php
/**
 * Development Server Setup Script
 * Run with: php -S localhost:8000
 * Place this in the project root if running without Apache/XAMPP
 */

// Routes for development server
$requested_file = __DIR__ . $_SERVER['REQUEST_URI'];

// If file exists and is not a directory, serve it
if (is_file($requested_file)) {
    return false;
}

// If directory, look for index.php
if (is_dir($requested_file)) {
    if (is_file($requested_file . '/index.php')) {
        $_SERVER['SCRIPT_NAME'] = $_SERVER['REQUEST_URI'] . '/index.php';
        require $requested_file . '/index.php';
        return true;
    }
}

// API routing
if (preg_match('#^/api/([a-z]+)(/[0-9]+)?#', $_SERVER['REQUEST_URI'], $matches)) {
    $_SERVER['SCRIPT_NAME'] = '/api/' . $matches[1] . '.php';
    require __DIR__ . '/api/' . $matches[1] . '.php';
    return true;
}

// Feed routing
if (preg_match('#^/feeds/(rss|atom|json)/([0-9]+)#', $_SERVER['REQUEST_URI'], $matches)) {
    $_GET['type'] = $matches[1];
    $_GET['child_id'] = $matches[2];
    require __DIR__ . '/includes/feeds.php';
    return true;
}

// Default - return 404
header('HTTP/1.0 404 Not Found');
echo '<h1>404 Not Found</h1>';
return false;
?>
