# Hướng dẫn cài đặt HocTuVung

## Yêu cầu hệ thống

### Phần mềm cần thiết
- **PHP**: >= 8.0 (khuyến nghị PHP 8.1+)
- **MySQL**: >= 5.7 hoặc MariaDB >= 10.2
- **Web Server**: Apache 2.4+ hoặc Nginx 1.18+
- **Composer**: Để quản lý dependencies PHP
- **phpMyAdmin**: Để quản lý database (tùy chọn)

### PHP Extensions cần thiết
```bash
# Kiểm tra extensions
php -m | grep -E "(pdo|pdo_mysql|json|mbstring|curl|openssl)"
```

Cần có các extensions sau:
- `pdo`
- `pdo_mysql`
- `json`
- `mbstring`
- `curl`
- `openssl`

## Cài đặt trên Windows (XAMPP/WAMP)

### 1. Cài đặt XAMPP
1. Tải XAMPP từ https://www.apachefriends.org/
2. Cài đặt với PHP 8.0+
3. Khởi động Apache và MySQL

### 2. Clone project
```bash
# Mở Command Prompt hoặc Git Bash
cd C:\xampp\htdocs
git clone https://github.com/your-username/hoctu-vung.git
cd hoctu-vung
```

### 3. Cài đặt dependencies
```bash
# Cài đặt Composer nếu chưa có
# Tải từ https://getcomposer.org/download/

# Cài đặt dependencies
composer install
```

### 4. Cấu hình database
1. Mở phpMyAdmin: http://localhost/phpmyadmin
2. Tạo database mới:
```sql
CREATE DATABASE hoctu_vung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
3. Import schema:
```sql
-- Copy nội dung từ database/schema.sql và chạy trong phpMyAdmin
```

### 5. Cấu hình ứng dụng
1. Sao chép file cấu hình:
```bash
copy config\config.example.php config\config.php
```

2. Chỉnh sửa `config/config.php`:
```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'hoctu_vung');
define('DB_USER', 'root');
define('DB_PASS', ''); // Mật khẩu MySQL của bạn

// Application URLs
define('BASE_URL', 'http://localhost/hoctu-vung');

// Security - Thay đổi secret key
define('SECRET_KEY', 'your-unique-secret-key-here');
```

### 6. Cấu hình quyền truy cập
```bash
# Tạo thư mục uploads nếu chưa có
mkdir public\uploads
```

### 7. Chạy ứng dụng
Truy cập: `http://localhost/hoctu-vung`

**Tài khoản admin mặc định:**
- Email: `admin@hoctu-vung.com`
- Password: `password`

## Cài đặt trên Linux (Ubuntu/Debian)

### 1. Cài đặt LAMP stack
```bash
# Cập nhật hệ thống
sudo apt update && sudo apt upgrade -y

# Cài đặt Apache, MySQL, PHP
sudo apt install apache2 mysql-server php8.1 php8.1-mysql php8.1-curl php8.1-mbstring php8.1-xml php8.1-zip php8.1-gd -y

# Cài đặt Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 2. Cấu hình MySQL
```bash
# Bảo mật MySQL
sudo mysql_secure_installation

# Tạo database và user
sudo mysql -u root -p
```

```sql
CREATE DATABASE hoctu_vung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'hoctu_user'@'localhost' IDENTIFIED BY 'your_password';
GRANT ALL PRIVILEGES ON hoctu_vung.* TO 'hoctu_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 3. Clone và cài đặt project
```bash
# Clone project
cd /var/www/html
sudo git clone https://github.com/your-username/hoctu-vung.git
cd hoctu-vung

# Cài đặt dependencies
sudo composer install

# Cấu hình quyền
sudo chown -R www-data:www-data /var/www/html/hoctu-vung
sudo chmod -R 755 /var/www/html/hoctu-vung
sudo chmod -R 777 /var/www/html/hoctu-vung/public/uploads
```

### 4. Cấu hình Apache
```bash
# Tạo virtual host
sudo nano /etc/apache2/sites-available/hoctu-vung.conf
```

```apache
<VirtualHost *:80>
    ServerName hoctu-vung.local
    DocumentRoot /var/www/html/hoctu-vung/public
    
    <Directory /var/www/html/hoctu-vung/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/hoctu-vung_error.log
    CustomLog ${APACHE_LOG_DIR}/hoctu-vung_access.log combined
</VirtualHost>
```

```bash
# Kích hoạt site và rewrite module
sudo a2ensite hoctu-vung.conf
sudo a2enmod rewrite
sudo systemctl restart apache2

# Thêm vào hosts file
echo "127.0.0.1 hoctu-vung.local" | sudo tee -a /etc/hosts
```

### 5. Import database
```bash
mysql -u hoctu_user -p hoctu_vung < database/schema.sql
```

### 6. Cấu hình ứng dụng
```bash
sudo cp config/config.example.php config/config.php
sudo nano config/config.php
```

## Cài đặt với Docker

### 1. Tạo Dockerfile
```dockerfile
FROM php:8.1-apache

# Cài đặt extensions
RUN docker-php-ext-install pdo pdo_mysql

# Cài đặt Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Cấu hình Apache
RUN a2enmod rewrite

# Copy source code
COPY . /var/www/html/
WORKDIR /var/www/html

# Cài đặt dependencies
RUN composer install --no-dev --optimize-autoloader

# Cấu hình quyền
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 755 /var/www/html
```

### 2. Tạo docker-compose.yml
```yaml
version: '3.8'

services:
  web:
    build: .
    ports:
      - "8080:80"
    volumes:
      - .:/var/www/html
    depends_on:
      - db
    environment:
      - DB_HOST=db
      - DB_NAME=hoctu_vung
      - DB_USER=root
      - DB_PASS=password

  db:
    image: mysql:8.0
    environment:
      - MYSQL_ROOT_PASSWORD=password
      - MYSQL_DATABASE=hoctu_vung
    volumes:
      - mysql_data:/var/lib/mysql
    ports:
      - "3306:3306"

volumes:
  mysql_data:
```

### 3. Chạy với Docker
```bash
# Build và chạy
docker-compose up -d

# Import database
docker-compose exec db mysql -u root -ppassword hoctu_vung < database/schema.sql
```

## Cấu hình nâng cao

### 1. SSL/HTTPS
```bash
# Cài đặt Let's Encrypt (Ubuntu)
sudo apt install certbot python3-certbot-apache -y
sudo certbot --apache -d your-domain.com
```

### 2. Cron Jobs
```bash
# Thêm vào crontab
crontab -e

# Cập nhật SRS mỗi ngày lúc 0:00
0 0 * * * php /path/to/hoctu-vung/cron/srs_update.php

# Gửi email nhắc nhở mỗi ngày lúc 9:00
0 9 * * * php /path/to/hoctu-vung/cron/reminders.php
```

### 3. Redis Cache
```bash
# Cài đặt Redis
sudo apt install redis-server -y

# Cấu hình trong config.php
define('REDIS_HOST', 'localhost');
define('REDIS_PORT', 6379);
```

### 4. Email Configuration
```php
// config/config.php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
```

## Troubleshooting

### Lỗi thường gặp

1. **Database connection failed**
   - Kiểm tra thông tin database trong config.php
   - Đảm bảo MySQL đang chạy
   - Kiểm tra user và password

2. **Permission denied**
   ```bash
   sudo chown -R www-data:www-data /path/to/hoctu-vung
   sudo chmod -R 755 /path/to/hoctu-vung
   ```

3. **Composer not found**
   ```bash
   # Cài đặt Composer globally
   curl -sS https://getcomposer.org/installer | php
   sudo mv composer.phar /usr/local/bin/composer
   ```

4. **Apache rewrite not working**
   ```bash
   sudo a2enmod rewrite
   sudo systemctl restart apache2
   ```

5. **PHP extensions missing**
   ```bash
   # Ubuntu/Debian
   sudo apt install php8.1-mysql php8.1-curl php8.1-mbstring php8.1-xml php8.1-zip
   
   # CentOS/RHEL
   sudo yum install php-mysql php-curl php-mbstring php-xml php-zip
   ```

### Kiểm tra cài đặt
```bash
# Kiểm tra PHP version
php -v

# Kiểm tra extensions
php -m

# Kiểm tra Composer
composer --version

# Kiểm tra MySQL
mysql --version
```

## Bảo mật

### 1. Cấu hình production
```php
// config/config.php
define('ENVIRONMENT', 'production');
define('DEBUG', false);
define('SESSION_SECURE', true); // Chỉ với HTTPS
```

### 2. File permissions
```bash
# Chỉ cho phép web server đọc
chmod 644 config/config.php
chmod 755 public/uploads
```

### 3. Database security
- Sử dụng user riêng cho ứng dụng
- Không sử dụng root user
- Bật SSL cho MySQL connection

### 4. Web server security
```apache
# .htaccess
<Files "config.php">
    Order allow,deny
    Deny from all
</Files>
```

## Backup và Restore

### Backup database
```bash
mysqldump -u username -p hoctu_vung > backup_$(date +%Y%m%d).sql
```

### Restore database
```bash
mysql -u username -p hoctu_vung < backup_20231201.sql
```

### Backup files
```bash
tar -czf hoctu-vung-backup-$(date +%Y%m%d).tar.gz /path/to/hoctu-vung
```

## Monitoring và Logs

### 1. Log files
- Apache: `/var/log/apache2/`
- PHP: `/var/log/php/`
- Application: `logs/` (nếu có)

### 2. Monitoring tools
- **htop**: Monitor system resources
- **mysqladmin**: Monitor MySQL
- **tail -f**: Monitor log files

### 3. Performance optimization
- Enable OPcache
- Use Redis for caching
- Optimize database queries
- Compress static assets

---

**Lưu ý**: Đây là hướng dẫn cài đặt cơ bản. Với môi trường production, bạn cần thêm các biện pháp bảo mật và tối ưu hóa khác.
