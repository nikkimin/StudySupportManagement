# 🎓 Ielts Mentor - Quản lý Trung tâm Anh ngữ

Dự án phát triển hệ thống quản lý học tập (LMS) cho Trung tâm Anh ngữ, được xây dựng bằng **PHP thuần (Vanilla PHP) theo mô hình MVC**, kết hợp **PDO** và **Bootstrap 5**.

---

## 🚀 1. Hướng dẫn cài đặt nhanh

### Yêu cầu
- **XAMPP/WAMP** (PHP >= 8.1, MySQL, Apache)
- Bật module **mod_rewrite** của Apache.

### Các bước cài đặt
1. **Mã nguồn**: Đặt thư mục dự án `EnglishDoAn` vào thư mục `htdocs` của XAMPP.
2. **Database**: Mở phpMyAdmin và Import file `database/englishcenter_db.sql`.
3. **Cấu hình**: Kiểm tra và điều chỉnh `config/app.php` nếu cần:
   ```php
   define('BASE_URL', 'http://localhost/EnglishDoAn/public');
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'englishcenter_db');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```
4. **Truy cập**: Vào `http://localhost/EnglishDoAn/public` trên trình duyệt.

---

## 🔑 2. Tài khoản Demo

Sử dụng các tài khoản dưới đây để trải nghiệm các chức năng của hệ thống:

| Chức vụ | Email đăng nhập | Mật khẩu |
| :--- | :--- | :--- |
| 👑 **Quản trị viên** | `admin@educentre.vn` | `123456` |
| 👨‍🏫 **Giáo viên** | `teacher@educentre.vn` | `123456` |
| 🎓 **Học viên** | `student@educentre.vn` | `123456` |

---

## 📁 3. Cấu trúc thư mục (MVC)

Toàn bộ request đều được điều hướng qua file `public/index.php`.

- 📂 **app/** - Chứa toàn bộ logic ứng dụng (Controllers, Models, Views).
- 📂 **config/** - Các file cấu hình biến môi trường, thông số tĩnh.
- 📂 **core/** - Lõi Framework tự viết (Router, App, Database class...).
- 📂 **database/** - Chứa file `.sql` để tạo dữ liệu.
- 📂 **public/** - Thư mục public web (CSS, JS, Images, và index.php).
- 📂 **routes/** - Nơi khai báo các URL router của hệ thống.
- 📂 **storage/** - Lưu trữ các file do hệ thống tạo ra (Uploads, logs, cache).

---

## 🛠️ 4. Công nghệ sử dụng
- **Backend:** PHP 8.1+ (OOP, mô hình MVC, Custom Router)
- **Database:** MySQL (Sử dụng PDO an toàn chống SQL Injection)
- **Frontend:** Bootstrap 5.3 (CSS Framework), FontAwesome 6
- **Máy chủ:** Apache (mod_rewrite)
