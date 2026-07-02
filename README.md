# Anh Ngữ Phương Liên - Hệ thống Quản lý và Hỗ trợ giảng dạy trực tuyến

Đây là Đồ án tốt nghiệp / Bài tập lớn phát triển hệ thống web quản lý Trung tâm Anh ngữ. Mặc dù cấu trúc lấy cảm hứng từ cấu trúc phân nhánh của Laravel, hệ thống này được xây dựng hoàn toàn bằng **PHP thuần (Vanilla PHP) theo kiến trúc MVC tự viết**, kết hợp cùng PDO (cho Database) và Bootstrap 5 (giao diện).

---

## 🚀 1. Hướng dẫn cài đặt và chạy ứng dụng

### Yêu cầu nền tảng
- XAMPP/WAMP (PHP >= 8.1, MySQL 5.7+, Apache)
- Module **mod_rewrite** của Apache phải được bật.

### Các bước cài đặt

**Bước 1: Clone/Copy dự án**
Đặt thư mục dự án (ví dụ `EnglishDoAn`) vào bên trong thư mục `htdocs` của XAMPP.
Đường dẫn dự kiến: `C:\xampp\htdocs\EnglishDoAn\` hoặc `D:\xampp\htdocs\EnglishDoAn\`.

**Bước 2: Cài đặt Database**
1. Mở phpMyAdmin (thường là `http://localhost/phpmyadmin/`).
2. Tab Import (Nhập), chọn file `database/englishcenter_db.sql`.
3. Nhấn Import. Script này sẽ tự động tạo database tên là `englishcenter_db` kèm theo dữ liệu mẫu.

**Bước 3: Cấu hình ứng dụng**
Mở file `config/app.php` và kiểm tra lại thông số:
```php
define('BASE_URL', 'http://localhost/EnglishDoAn/public');  // Thay 'EnglishDoAn' bằng tên thư mục thực tế của bạn
define('DB_HOST', 'localhost');
define('DB_NAME', 'englishcenter_db');
define('DB_USER', 'root');
define('DB_PASS', '');                              

**Bước 4: Trải nghiệm hệ thống**
1. Mở trình duyệt: `http://localhost/EnglishDoAn/public`
2. Sử dụng các tài khoản dùng thử bên dưới để đăng nhập.

---

## 🔑 2. Thông tin tài khoản Demo

> **⚡ Chú ý:** Hiện tại để thuận tiện cho việc báo cáo / test, cơ chế băm mật khẩu (bcrypt) đang được BỎ QUA TẠM THỜI trong  `AuthController.php`. Passwords đang so sánh plain-text (chữ thường). Nên nhớ điều chỉnh lại trước khi triển khai thực tế.

| Vai trò | Email đăng nhập | Mật khẩu (Test) |
|---|---|---|
| **Admin (Quản trị)** | `admin@educentre.vn` | `123` |
| **Giáo viên 1** | `lan.nguyen@educentre.vn` | `123` |
| **Giáo viên 2** | `minh.tran@educentre.vn` | `123` |

---

## 📁 3. Ý nghĩa cấu trúc thư mục

Toàn bộ hệ thống quản lý các request bằng cơ chế Front-Controller đi qua `public/index.php`.

```text
EnglishDoAn/
│
├── .htaccess                 # Cấu hình Apache, tự động redirect URL về folder public/
├── README.md                 # Tài liệu hướng dẫn sử dụng (file bạn đang đọc)
│
├── app/                      # CHỨA TOÀN BỘ LOGIC NGHIỆP VỤ (MVC)
│   ├── controllers/          # Nhận Request, xử lý Logic, gọi Model và trả về View
│   │   ├── admin/            # Các Controller dành riêng cho hệ thống của Admin
│   │   ├── student/          # Các Controller dành cho sinh viên/học viên
│   │   └── teacher/          # Các Controller dành cho Giảng viên
│   │
│   ├── models/               # Xử lý tương tác CSDL bằng Core\Database
│   │   ├── CourseModel.php   # Model ví dụ: xử lý truy vấn bảng courses
│   │   └── UserModel.php     # Model ví dụ: xử lý truy vấn bảng users
│   │
│   └── views/                # Chứa giao diện (HTML/PHP mixed)
│       ├── admin/            # Các template view cho Admin
│       ├── auth/             # Các template Đăng nhập, Đăng ký, Quên mật khẩu
│       ├── errors/           # Các trang lỗi (404, 403...)
│       ├── layouts/          # Layout chính (Master templates) chèn views con vào $content
│       ├── student/          # Các template view cho Học viên
│       └── teacher/          # Các template view cho Giảng viên
│
├── config/
│   └── app.php               # Lưu trữ tất cả Config (Database, constants, uploads limits...)
│
├── core/                     # KIẾN TRÚC LÕI (FRAMEWORK engine làm từ số 0)
│   ├── App.php               # Trái tim của ứng dụng, nạp file, autoload class
│   ├── Controller.php        # Class cha cho toàn bộ Controller (support view rendering)
│   ├── Database.php          # Class kết nối Singleton PDO Database thao tác với MySQL
│   ├── Model.php             # Class cha cho toàn bộ Model (base CRUD: all, find, create...)
│   ├── Router.php            # Bộ chia route - điều hướng URL sang Controller khớp
│   ├── Session.php           # Quản lý $_SESSION, chống CSRF, Flash Messages
│   └── helpers.php           # Global functions: url(), asset(), old(), activeGroup()...
│
├── database/                 # KHỞI TẠO DỮ LIỆU
│   └── englishcenter_db.sql  # DDL và DML MySQL schema để reset hệ thống
│
├── public/                   # THƯ MỤC TRUY CẬP TỪ BÊN NGOÀI (DOCUMENT ROOT THỰC SỰ)
│   ├── .htaccess             # Quy tắc URL Rewrite (ẩn index.php trên url)
│   ├── css/                  # Compiled styles hoặc custom Vanilla CSS
│   ├── fonts/                # Web fonts
│   ├── images/               # Chứa ảnh avatars, defaults, tĩnh
│   ├── index.php             # Front Controller: Khai báo toàn cục, gọi App->run()
│   └── js/                   # Custom scripts (XHR/AJAX)
│
├── routes/                   # KHAI BÁO PATHs
│   └── web.php               # Nơi định nghĩa bảng Route: $router->get('/url', 'Ctrl', 'act')
│
└── storage/                  # DỮ LIỆU ĐỘNG DO ỨNG DỤNG TẠO RA
    ├── cache/                # Chứa file hệ thống sinh ra (không track git)
    ├── logs/                 # Chứa Error log file (chỉ ghi log)
    └── uploads/              # Cấu trúc uploads (Materials, Video bài giảng, Avatars...)
```

---

## 🛠️ 4. Công nghệ sử dụng
- **Backend:** PHP 8.1+, Kiến trúc OOP (Hướng đối tượng) và MVC thuần (Custom Routing, Autoloading).
- **Cơ sở dữ liệu:** MySQL (sử dụng thư viện `PDO` an toàn chống SQL Injection).
- **Frontend CSS Framework:** Bootstrap 5.3 (Load via CDN)
- **Frontend Icons:** FontAwesome 6
- **Server Environment:** Apache (với mod_rewrite)
