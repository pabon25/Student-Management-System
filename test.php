<?php
// Diagnostics for APAD site
// - Tests DB connection
// - Verifies upload directories exist and are writable
// - Verifies session functionality

require_once __DIR__ . '/includes/config.php';

// Start session for session tests
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Test database connection
try {
    $stmt = $pdo->query("SELECT 1");
    echo "Database connection successful<br>";
} catch(PDOException $e) {
    echo "Database connection failed: " . htmlspecialchars($e->getMessage()) . "<br>";
}

// Test file permissions (ensure dirs exist first)
$uploadDirs = [__DIR__ . '/uploads/blogs', __DIR__ . '/uploads/events', __DIR__ . '/uploads/partners'];
foreach($uploadDirs as $dir) {
    if(!is_dir($dir)) {
        echo htmlspecialchars($dir) . " does NOT exist<br>";
        continue;
    }
    if(is_writable($dir)) {
        echo htmlspecialchars($dir) . " is writable<br>";
    } else {
        echo htmlspecialchars($dir) . " is NOT writable<br>";
    }
}

// Test session
$_SESSION['test'] = 'test_value';
if(isset($_SESSION['test']) && $_SESSION['test'] === 'test_value') {
    echo "Session working properly<br>";
} else {
    echo "Session not working properly<br>";
}

// Small note: phpinfo() prints sensitive information. Keep it only for short-term debugging.
echo "<hr>PHP INFO (trimmed)<br>";
// show only key PHP values rather than full phpinfo output
echo 'PHP Version: ' . phpversion() . '<br>';
echo 'Session save path: ' . ini_get('session.save_path') . '<br>';
echo 'Loaded php.ini: ' . (php_ini_loaded_file() ?: 'none') . '<br>';

// Uncomment the next line only when you need full phpinfo()
// phpinfo();
?>