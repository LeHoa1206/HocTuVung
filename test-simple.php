<?php
echo "<h1>🎯 HocTuVung - Test</h1>";
echo "<p>✅ PHP hoạt động!</p>";
echo "<p>📁 Thư mục: " . __DIR__ . "</p>";
echo "<p>🌐 URL: " . $_SERVER['REQUEST_URI'] . "</p>";

// Test file access
if (file_exists('index.php')) {
    echo "<p>✅ index.php tồn tại</p>";
    echo "<p><a href='index.php'>Thử index.php</a></p>";
} else {
    echo "<p>❌ index.php không tồn tại</p>";
}

echo "<h2>Test Links:</h2>";
echo "<p><a href='index.php'>index.php</a></p>";
echo "<p><a href='test.php'>test.php</a></p>";
echo "<p><a href='debug-htaccess.php'>debug-htaccess.php</a></p>";
?>
