<?php
/**
 * Environment Configuration Example
 * Copy this file to config.php and update the values
 */

// Environment
define('ENVIRONMENT', 'development'); // development, production
define('DEBUG', ENVIRONMENT === 'development');

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'hoctu_vung');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Application URLs
define('BASE_URL', 'http://localhost/HocTuVung');
define('ASSETS_URL', BASE_URL . '/public/assets');

// Security
define('SECRET_KEY', 'your-secret-key-here-change-in-production');
define('CSRF_TOKEN_NAME', 'csrf_token');

// AI Integration (Optional)
define('OPENAI_API_KEY', 'your-openai-api-key-here');
define('OPENAI_API_URL', 'https://api.openai.com/v1');

// File Upload
define('UPLOAD_PATH', ROOT_PATH . '/public/uploads');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB

// Pagination
define('ITEMS_PER_PAGE', 20);

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS

// Timezone
date_default_timezone_set('Asia/Ho_Chi_Minh');

// Error Reporting
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
