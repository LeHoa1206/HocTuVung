<?php
// Script để sửa httpd.conf tự động
$httpdConf = 'C:\LTV\apache\conf\httpd.conf';

if (file_exists($httpdConf)) {
    $content = file_get_contents($httpdConf);
    
    // Bật mod_rewrite
    $content = str_replace('#LoadModule rewrite_module modules/mod_rewrite.so', 'LoadModule rewrite_module modules/mod_rewrite.so', $content);
    
    // Bật AllowOverride
    $content = str_replace('AllowOverride None', 'AllowOverride All', $content);
    
    // Backup file gốc
    copy($httpdConf, $httpdConf . '.backup');
    
    // Ghi file mới
    file_put_contents($httpdConf, $content);
    
    echo "✅ Đã sửa httpd.conf thành công!<br>";
    echo "📁 Backup được lưu tại: " . $httpdConf . ".backup<br>";
    echo "🔄 Hãy restart Apache trong XAMPP Control Panel<br>";
    echo "🌐 Sau đó truy cập: <a href='/HocTuVung/'>http://localhost/HocTuVung/</a>";
} else {
    echo "❌ Không tìm thấy file httpd.conf tại: " . $httpdConf;
}
?>
