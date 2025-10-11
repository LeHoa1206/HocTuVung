<?php
echo "<h1>🎯 Test Apache + PHP</h1>";
echo "<p>✅ Apache đang hoạt động!</p>";
echo "<p>✅ PHP đang hoạt động!</p>";
echo "<p>📁 Thư mục hiện tại: " . __DIR__ . "</p>";
echo "<p>🌐 URL hiện tại: " . $_SERVER['REQUEST_URI'] . "</p>";
echo "<p>🔧 Server: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
echo "<p>📂 Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";

// Test file access
echo "<h2>📁 Test File Access:</h2>";
$files = ['index.php', 'test.php', 'debug-routing.php'];
foreach ($files as $file) {
    if (file_exists($file)) {
        echo "<p>✅ $file: Tồn tại</p>";
    } else {
        echo "<p>❌ $file: Không tồn tại</p>";
    }
}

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

echo "<h2>🚀 Test Links:</h2>";
echo "<p><a href='/HocTuVung/'>Trang chủ (/)</a></p>";
echo "<p><a href='/HocTuVung/index.php'>Trang chủ (index.php)</a></p>";
echo "<p><a href='/HocTuVung/test.php'>Test.php</a></p>";
echo "<p><a href='/HocTuVung/debug-routing.php'>Debug Routing</a></p>";
?>
