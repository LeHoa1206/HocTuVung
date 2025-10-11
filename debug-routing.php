<?php
echo "<h1>🎯 HocTuVung - Test Routing</h1>";
echo "<p>✅ Apache đang hoạt động!</p>";
echo "<p>✅ PHP đang hoạt động!</p>";
echo "<p>📁 Thư mục hiện tại: " . __DIR__ . "</p>";
echo "<p>🌐 URL hiện tại: " . $_SERVER['REQUEST_URI'] . "</p>";

// Test routing
$requestUri = $_SERVER['REQUEST_URI'];
echo "<h2>🔍 Phân tích Request:</h2>";
echo "<p>REQUEST_URI: " . $requestUri . "</p>";
echo "<p>SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "</p>";
echo "<p>PATH_INFO: " . ($_SERVER['PATH_INFO'] ?? 'null') . "</p>";

// Test .htaccess
echo "<h2>📝 Test .htaccess:</h2>";
if (file_exists('.htaccess')) {
    echo "<p>✅ File .htaccess tồn tại</p>";
    $htaccess = file_get_contents('.htaccess');
    if (strpos($htaccess, 'RewriteEngine On') !== false) {
        echo "<p>✅ RewriteEngine đã bật</p>";
    } else {
        echo "<p>❌ RewriteEngine chưa bật</p>";
    }
} else {
    echo "<p>❌ File .htaccess không tồn tại</p>";
}

// Test mod_rewrite
echo "<h2>🔧 Test mod_rewrite:</h2>";
if (function_exists('apache_get_modules')) {
    $modules = apache_get_modules();
    if (in_array('mod_rewrite', $modules)) {
        echo "<p>✅ mod_rewrite đã được load</p>";
    } else {
        echo "<p>❌ mod_rewrite chưa được load</p>";
    }
} else {
    echo "<p>⚠️ Không thể kiểm tra mod_rewrite (có thể đang dùng PHP built-in server)</p>";
}

echo "<h2>🚀 Hành động tiếp theo:</h2>";
echo "<p><a href='/HocTuVung/'>Thử truy cập trang chủ</a></p>";
echo "<p><a href='/HocTuVung/index.php'>Truy cập trực tiếp index.php</a></p>";
echo "<p><a href='/HocTuVung/test.php'>Chạy test.php</a></p>";
?>
