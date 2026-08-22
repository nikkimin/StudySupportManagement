# IELTS Login

Website quản lý trung tâm Anh ngữ và hỗ trợ học tập, xây dựng bằng PHP thuần theo mô hình MVC. Ứng dụng dùng PDO cho MySQL, Bootstrap 5.3 cho giao diện và hỗ trợ chế độ sáng/tối.

## Yêu cầu

- XAMPP hoặc WAMP gồm Apache, PHP 8.0 trở lên và MySQL.
- Apache bật `mod_rewrite`.
- Trình duyệt hiện đại có hỗ trợ JavaScript và `localStorage`.

## Cài đặt

1. Đặt thư mục dự án vào `htdocs` của XAMPP:

    ```text
    D:\xampp\htdocs\EnglishDoAn
    ```

2. Khởi động Apache và MySQL.
3. Tạo database `englishcenter_db` trong phpMyAdmin.
4. Import [database/englishcenter_db.sql](database/englishcenter_db.sql).
5. Kiểm tra thông tin kết nối trong [config/app.php](config/app.php):

    ```php
    define('DB_HOST', 'localhost');
    define('DB_PORT', '3306');
    define('DB_NAME', 'englishcenter_db');
    define('DB_USER', 'root');
    define('DB_PASS', '');
    ```

6. Truy cập:

    ```text
    http://localhost/EnglishDoAn/
    ```

Nếu cấu hình Apache dùng `public` làm thư mục gốc, truy cập URL tương ứng của virtual host. Không dùng PHP built-in server trực tiếp nếu chưa cấu hình router cho file tĩnh.

## Tài khoản demo

Mật khẩu của các tài khoản demo là `123456`.

| Vai trò | Email |
| --- | --- |
| Quản trị viên | `admin@educentre.vn` |
| Quản lý | `manager@educentre.vn` |
| Giáo viên | `teacher@educentre.vn` |
| Học viên | `student@educentre.vn` |

### Quyền chính

- **Quản trị viên:** quản lý toàn bộ người dùng, khóa học, lớp, tài liệu, tin tức, hỗ trợ và báo cáo.
- **Quản lý:** xem dashboard, báo cáo và các nghiệp vụ quản lý được cấp quyền; không chỉnh sửa/xóa tài khoản người dùng.
- **Giáo viên:** quản lý lớp, lịch dạy, điểm danh, bài học, bài tập, tài liệu và chấm điểm.
- **Học viên:** xem lớp học, lịch học, bài tập, điểm số và tài liệu học tập.

## Cấu trúc chính

```text
EnglishDoAn/
├── app/
│   ├── controllers/      # Xử lý request và phân quyền
│   ├── models/           # Truy vấn và thao tác dữ liệu
│   └── views/            # Giao diện theo vai trò
├── config/               # Cấu hình ứng dụng và database
├── core/                 # Router, Controller, Model, Session, Database
├── database/             # File SQL khởi tạo database
├── public/               # Entry point và tài nguyên public
├── routes/               # Khai báo route
├── scratch/              # Khu vực thử nghiệm cục bộ
└── storage/logs/         # Log ứng dụng
```

## Kiểm thử nhanh

1. Đăng nhập lần lượt bằng bốn tài khoản demo.
2. Xác nhận mỗi vai trò được chuyển đến đúng dashboard và chỉ thấy menu được cấp quyền.
3. Bật/tắt chế độ sáng/tối, tải lại trang và kiểm tra theme được giữ lại.
4. Kiểm tra ở desktop và mobile, đặc biệt topbar, sidebar, bảng dữ liệu, form và modal.
5. Kiểm tra cú pháp PHP:

    ```powershell
    $php = 'D:\xampp\php\php.exe'
    Get-ChildItem -Recurse -Filter *.php | ForEach-Object { & $php -l $_.FullName }
    ```

Repository hiện chưa có PHPUnit hoặc bộ test tự động; các luồng nghiệp vụ cần được kiểm thử qua trình duyệt và database phát triển.

## Công nghệ

- PHP 8.0+ với OOP, MVC và custom router.
- MySQL qua PDO.
- Bootstrap 5.3, Font Awesome 6 và Material Symbols.
- Apache với `mod_rewrite`.
