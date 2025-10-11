<?php
// Script tạo tài khoản admin
require_once 'config/config.php';
require_once 'vendor/autoload.php';

try {
    $db = new \App\Core\Database();
    $pdo = $db->getConnection();
    
    // Tạo tài khoản admin
    $email = 'admin@hoctu.com';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $name = 'Administrator';
    $role = 'admin';
    
    $sql = "INSERT INTO users (name, email, password_hash, role, created_at) VALUES (?, ?, ?, ?, NOW())";
    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([$name, $email, $password, $role]);
    
    if ($result) {
        echo "✅ Tài khoản admin đã được tạo thành công!<br>";
        echo "📧 Email: admin@hoctu.com<br>";
        echo "🔑 Mật khẩu: admin123<br>";
        echo "<a href='/auth/login'>Đăng nhập ngay</a>";
    } else {
        echo "❌ Lỗi khi tạo tài khoản admin";
    }
} catch (Exception $e) {
    echo "❌ Lỗi: " . $e->getMessage();
}
?>
