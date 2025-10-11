<?php
echo "<h1>🔍 Debug .htaccess</h1>";

// Test .htaccess
if (file_exists('.htaccess')) {
    echo "<p>✅ File .htaccess tồn tại</p>";
    $htaccess = file_get_contents('.htaccess');
    echo "<h3>Nội dung .htaccess:</h3>";
    echo "<pre>" . htmlspecialchars($htaccess) . "</pre>";
} else {
    echo "<p>❌ File .htaccess không tồn tại</p>";
}

// Test mod_rewrite
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p>✅ mod_rewrite đã được load</p>";
    } else {
        echo "<p>❌ mod_rewrite chưa được load</p>";
    }
} else {
    echo "<p>⚠️ Không thể kiểm tra mod_rewrite</p>";
}

// Test URL
echo "<h3>Test URL:</h3>";
echo "<p>REQUEST_URI: " . ($_SERVER['REQUEST_URI'] ?? 'null') . "</p>";
echo "<p>SCRIPT_NAME: " . ($_SERVER['SCRIPT_NAME'] ?? 'null') . "</p>";
echo "<p>PATH_INFO: " . ($_SERVER['PATH_INFO'] ?? 'null') . "</p>";

echo "<h3>Test Links:</h3>";
echo "<p><a href='/HocTuVung/'>Trang chủ (/)</a></p>";
echo "<p><a href='/HocTuVung/index.php'>Trang chủ (index.php)</a></p>";
?>
