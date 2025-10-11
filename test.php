<?php
/**
 * Test file to check if everything is working
 */

echo "<h1>HocTuVung Test</h1>";

// Test 1: Check if files exist
echo "<h2>1. File Check:</h2>";
$files = [
    'index.php' => __DIR__ . '/index.php',
    'config.php' => __DIR__ . '/config/config.php',
    'autoload.php' => __DIR__ . '/vendor/autoload.php',
    'Application.php' => __DIR__ . '/app/Core/Application.php'
];

foreach ($files as $name => $path) {
    if (file_exists($path)) {
        echo "✅ {$name}: OK<br>";
    } else {
        echo "❌ {$name}: NOT FOUND<br>";
    }
}

// Test 2: Check PHP extensions
echo "<h2>2. PHP Extensions:</h2>";
$extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring', 'curl'];
foreach ($extensions as $ext) {
    if (extension_loaded($ext)) {
        echo "✅ {$ext}: OK<br>";
    } else {
        echo "❌ {$ext}: NOT LOADED<br>";
    }
}

// Test 3: Check autoloader
echo "<h2>3. Autoloader Test:</h2>";
try {
    require_once __DIR__ . '/vendor/autoload.php';
    echo "✅ Autoloader: OK<br>";
} catch (Exception $e) {
    echo "❌ Autoloader: ERROR - " . $e->getMessage() . "<br>";
}

// Test 4: Check config
echo "<h2>4. Config Test:</h2>";
try {
    // Define constants first
    define('ROOT_PATH', __DIR__);
    define('APP_PATH', ROOT_PATH . '/app');
    define('CONFIG_PATH', ROOT_PATH . '/config');
    define('PUBLIC_PATH', ROOT_PATH . '/public');
    define('VENDOR_PATH', ROOT_PATH . '/vendor');
    
    require_once __DIR__ . '/config/config.php';
    echo "✅ Config: OK<br>";
    echo "Database: " . DB_HOST . " / " . DB_NAME . "<br>";
} catch (Exception $e) {
    echo "❌ Config: ERROR - " . $e->getMessage() . "<br>";
}

// Test 5: Check Application
echo "<h2>5. Application Test:</h2>";
try {
    $app = new \App\Core\Application();
    echo "✅ Application: OK<br>";
} catch (Exception $e) {
    echo "❌ Application: ERROR - " . $e->getMessage() . "<br>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<h2>6. Server Info:</h2>";
echo "PHP Version: " . PHP_VERSION . "<br>";
echo "Server: " . $_SERVER['SERVER_SOFTWARE'] . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Request URI: " . $_SERVER['REQUEST_URI'] . "<br>";
?>
