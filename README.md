# HocTuVung - Nền tảng học từ vựng thông minh

HocTuVung là một web ứng dụng học từ vựng tiếng Anh hiện đại được xây dựng bằng PHP với mô hình MVC, tích hợp AI và nhiều tính năng học tập thú vị.

## 🌟 Tính năng chính

### 📚 Hệ thống học từ vựng
- **Flashcard thông minh**: Hệ thống thẻ học với hiệu ứng lật mượt mà
- **SRS (Spaced Repetition System)**: Thuật toán lặp lại có khoảng cách để tối ưu hóa việc ghi nhớ
- **Nhiều chế độ học**: Flashcard, Quiz, Matching, Listening comprehension
- **Từ điển tích hợp**: Tra cứu từ vựng với nghĩa, phát âm, ví dụ

### 🤖 AI & Chat
- **Chatbot AI**: Trợ giảng thông minh giải thích từ vựng và tạo bài tập
- **Tạo bài tập tự động**: AI tự động tạo quiz và bài tập phù hợp
- **Gợi ý học tập cá nhân hóa**: Đề xuất lộ trình học phù hợp với từng người

### 🎮 Gamification
- **Quiz đa dạng**: Multiple choice, Fill in the blank, Matching
- **Minigames**: Drag & drop, Speed challenge, Memory games
- **Hệ thống điểm và cấp độ**: Theo dõi tiến trình và thành tích
- **Leaderboard**: Bảng xếp hạng để tạo động lực

### 📊 Quản lý & Thống kê
- **Dashboard học tập**: Thống kê chi tiết về tiến trình học
- **Lịch học**: Nhắc nhở và lên kế hoạch ôn tập
- **Báo cáo**: Phân tích hiệu quả học tập
- **Admin panel**: Quản lý người dùng, từ vựng, deck

## 🛠️ Công nghệ sử dụng

### Backend
- **PHP 8.0+**: Ngôn ngữ lập trình chính
- **MVC Architecture**: Mô hình kiến trúc Model-View-Controller
- **MySQL**: Cơ sở dữ liệu quan hệ
- **phpMyAdmin**: Công cụ quản lý database

### Frontend
- **HTML5, CSS3**: Cấu trúc và styling
- **Tailwind CSS**: Framework CSS utility-first
- **JavaScript (Vanilla)**: Tương tác và animation
- **Font Awesome**: Icon library
- **Alpine.js**: Lightweight JavaScript framework

### AI Integration
- **OpenAI API**: Tích hợp ChatGPT cho chatbot
- **Text-to-Speech**: Phát âm từ vựng
- **Image Recognition**: Nhận dạng hình ảnh

## 📋 Yêu cầu hệ thống

- **PHP**: >= 8.0
- **MySQL**: >= 5.7 hoặc MariaDB >= 10.2
- **Web Server**: Apache hoặc Nginx
- **Composer**: Để quản lý dependencies
- **phpMyAdmin**: Để quản lý database (tùy chọn)

## 🚀 Hướng dẫn cài đặt

### 1. Clone repository
```bash
git clone https://github.com/your-username/hoctu-vung.git
cd hoctu-vung
```

### 2. Cài đặt dependencies
```bash
composer install
```

### 3. Cấu hình database
1. Tạo database MySQL:
```sql
CREATE DATABASE hoctu_vung CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

2. Import schema:
```bash
mysql -u root -p hoctu_vung < database/schema.sql
```

### 4. Cấu hình ứng dụng
1. Sao chép file cấu hình:
```bash
cp config/config.example.php config/config.php
```

2. Chỉnh sửa `config/config.php`:
```php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'hoctu_vung');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Application URLs
define('BASE_URL', 'http://localhost/HocTuVung');

// AI Integration (tùy chọn)
define('OPENAI_API_KEY', 'your-openai-api-key');
```

### 5. Cấu hình web server

#### Apache
Tạo virtual host hoặc đặt project trong thư mục web root của Apache.

#### Nginx
```nginx
server {
    listen 80;
    server_name hoctu-vung.local;
    root /path/to/hoctu-vung/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### 6. Cấu hình quyền truy cập
```bash
chmod -R 755 public/uploads
chmod -R 755 public/assets
```

### 7. Chạy ứng dụng
Truy cập: `http://localhost/HocTuVung`

**Tài khoản admin mặc định:**
- Email: `admin@hoctu-vung.com`
- Password: `password`

## 📁 Cấu trúc thư mục

```
HocTuVung/
├── app/
│   ├── Controllers/         # Controllers
│   ├── Models/             # Models
│   ├── Views/              # View templates
│   └── Core/               # Core classes
├── config/                 # Configuration files
├── database/               # Database schema và migrations
├── public/                 # Public assets
│   ├── assets/            # CSS, JS, images
│   └── uploads/           # Uploaded files
├── vendor/                # Composer dependencies
├── .htaccess             # Apache configuration
├── composer.json          # Composer configuration
└── index.php             # Entry point
```

## 🔧 Cấu hình nâng cao

### Cron Jobs
Thiết lập cron job để chạy các tác vụ định kỳ:
```bash
# Cập nhật lịch ôn tập SRS
0 0 * * * php /path/to/hoctu-vung/cron/srs_update.php

# Gửi email nhắc nhở
0 9 * * * php /path/to/hoctu-vung/cron/reminders.php
```

### Redis Cache (tùy chọn)
```php
// config/config.php
define('REDIS_HOST', 'localhost');
define('REDIS_PORT', 6379);
```

### Email Configuration
```php
// config/config.php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');
define('SMTP_PASSWORD', 'your-app-password');
```

## 🧪 Testing

```bash
# Chạy unit tests
composer test

# Chạy với coverage
composer test-coverage
```

## 📈 Performance Optimization

### 1. Caching
- Enable OPcache trong PHP
- Sử dụng Redis cho session storage
- Cache database queries

### 2. Database Optimization
- Thêm indexes cho các truy vấn thường xuyên
- Sử dụng prepared statements
- Optimize slow queries

### 3. Frontend Optimization
- Minify CSS/JS
- Compress images
- Use CDN for static assets

## 🔒 Security

### 1. Input Validation
- Validate tất cả input từ user
- Sử dụng prepared statements
- Escape output

### 2. Authentication
- Hash passwords với bcrypt
- CSRF protection
- Session security

### 3. File Upload
- Validate file types
- Scan for malware
- Store outside web root

## 🤝 Contributing

1. Fork repository
2. Tạo feature branch: `git checkout -b feature/new-feature`
3. Commit changes: `git commit -am 'Add new feature'`
4. Push branch: `git push origin feature/new-feature`
5. Tạo Pull Request

## 📝 License

Dự án này được phân phối dưới MIT License. Xem file `LICENSE` để biết thêm chi tiết.

## 📞 Hỗ trợ

- **Email**: support@hoctu-vung.com
- **GitHub Issues**: [Tạo issue](https://github.com/your-username/hoctu-vung/issues)
- **Documentation**: [Wiki](https://github.com/your-username/hoctu-vung/wiki)

## 🎯 Roadmap

### Phase 1 (Hoàn thành)
- [x] Cấu trúc MVC cơ bản
- [x] Hệ thống authentication
- [x] CRUD từ vựng và deck
- [x] Giao diện responsive

### Phase 2 (Đang phát triển)
- [ ] Hệ thống flashcard và SRS
- [ ] Tích hợp từ điển
- [ ] Quiz và minigames
- [ ] AI chat integration

### Phase 3 (Kế hoạch)
- [ ] Mobile app
- [ ] Social features
- [ ] Advanced analytics
- [ ] Multi-language support

---

**HocTuVung** - Học từ vựng thông minh, hiệu quả và thú vị! 🚀
