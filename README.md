# Ielts Mentor - Quản lý Trung tâm Anh ngữ

Dự án phát triển website quản lý và hỗ trợ học tập cho Trung tâm Anh ngữ Ielts Mentor, được xây dựng bằng PHP thuần theo mô hình MVC, kết hợp PDO và Bootstrap 5.

## 1. Hướng dẫn cài đặt nhanh

### Yêu cầu
- XAMPP/WAMP (PHP >= 8.1, MySQL, Apache)
- Bật module mod_rewrite của Apache.

### Các bước cài đặt
1. Mã nguồn: Đặt thư mục dự án `EnglishDoAn` vào thư mục `htdocs` của XAMPP.
2. Database: Mở phpMyAdmin và Import file `database/englishcenter_db.sql`.
3. Cấu hình: Kiểm tra và điều chỉnh `config/app.php` nếu cần:
   ```php
   define('BASE_URL', 'http://localhost/EnglishDoAn/public');
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'englishcenter_db');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
4. Truy cập: Vào `http://localhost/EnglishDoAn/public` trên trình duyệt.

## 2. Tài khoản Demo

Sử dụng các tài khoản dưới đây để trải nghiệm hệ thống:

| Chức vụ | Email đăng nhập | Mật khẩu |
| :--- | :--- | :--- |
| Quản trị viên | admin@educentre.vn | 123456 |
| Giáo viên | teacher@educentre.vn | 123456 |
| Học viên | student@educentre.vn | 123456 |

## 3. Cấu trúc thư mục (MVC)

Toàn bộ request đều được điều hướng qua file `public/index.php`.

```text
EnglishDoAn/
├── app/                  # Logic ứng dụng
│   ├── controllers/      # Cấp quyền và xử lý luồng (Admin, Student, Teacher)
│   ├── models/           # Các lớp tương tác CSDL
│   └── views/            # Các trang giao diện hiển thị
├── config/               # Cấu hình hệ thống (Database, v.v)
├── core/                 # Lõi framework PHP tự xây dựng (Router, Model, Controller...)
├── database/             # Nơi chứa file SQL để import CSDL
├── public/               # Thư mục truy cập public của web
│   ├── default_images/   # Ảnh tĩnh mặc định
│   ├── uploads/          # Các file upload của hệ thống (avatars, documents...)
│   └── index.php         # Entry point điều hướng
└── routes/               # Quản lý đường dẫn (URL)
    └── web.php           # Khai báo các route của ứng dụng
```

## 4. Công nghệ sử dụng
- Backend: PHP 8.1+ (OOP, MVC, Custom Router)
- Database: MySQL (PDO)
- Frontend: Bootstrap 5.3, FontAwesome 6
- Máy chủ: Apache (mod_rewrite)
