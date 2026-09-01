# Website Quản Lý và Hỗ Trợ Học Tập Tại IELTS Login

Hệ thống quản lý trung tâm Anh ngữ và nền tảng hỗ trợ học tập IELTS trực tuyến cho trung tâm **IELTS Login**, được xây dựng bằng **PHP thuần theo mô hình MVC hiện đại**, kết nối MySQL qua PDO, giao diện chuẩn responsive với **Bootstrap 5.3**, Dark/Light Mode, cùng **Bộ Kiểm Thử Tự Động Hóa (QA Test Automation Suite)** đạt 100% Pass Rate.

---

## 🌟 Tính Năng Chính

- **Phân quyền 4 cấp độ (RBAC)**: Quản trị viên (Admin), Quản lý (Manager), Giáo viên (Teacher), Học viên (Student).
- **Quản lý khóa học & lộ trình IELTS**: Lộ trình theo thang điểm (Band score), phân loại học phí, cấp độ (Beginner, Intermediate, Advanced).
- **Quản lý lớp học & lịch học thông minh**: Tự động sinh lịch học (Class Sessions) từ cấu hình thời khóa biểu, tài liệu đính kèm lớp.
- **Đăng ký khóa học & Kiểm tra điều kiện (Enrollment Engine)**: Chống trùng lịch/khóa học, kiểm tra điều kiện điểm đầu vào.
- **Hệ thống thi & làm bài tập IELTS trực tuyến (Quiz Engine)**:
  - Hỗ trợ đầy đủ các dạng bài: Trắc nghiệm đơn/nhiều đáp án (MCQ), True/False/Not Given, Yes/No/Not Given, Điền từ (Fill-in), Map/Diagram, Chấm bài Writing theo Rubric IELTS.
  - Tự động chuẩn hóa câu trả lời và hỗ trợ nhiều phương án thay thế.
  - Bảo mật bằng mã truy cập (Access Code) và chống gian lận.
- **Điểm danh & Chấm điểm (Attendance & Grading)**: Điểm danh hàng loạt, kiểm toán vi phạm thời gian điểm danh, tính điểm trung bình và xếp hạng (Ranking).
- **Trung tâm hỗ trợ (Support Center)**: Tiếp nhận và xử lý luồng yêu cầu (Chuyển lớp, bảo lưu, hỗ trợ tài khoản) qua quy trình phê duyệt chặt chẽ.
- **Kiểm toán hệ thống (Audit Logging)**: Tự động ghi log chi tiết lịch sử thao tác, so khớp diff dữ liệu, ẩn thông tin nhạy cảm và nhận diện thiết bị người dùng.
- **Báo cáo & Thống kê KPI**: Dashboard trực quan với biểu đồ xu hướng học viên, tỉ lệ chuyên cần, tỉ lệ đạt chuẩn trung tâm.
- **Bảo mật & Rate Limiting**: Chống tấn công Brute-force đăng nhập, bảo vệ CSRF token, mã hóa mật khẩu `bcrypt`, lọc dữ liệu XSS.

---

## 📋 Yêu Cầu Hệ Thống

- **Web Server**: Apache với `mod_rewrite` được kích hoạt (khuyến nghị XAMPP / WAMP).
- **PHP**: Phiên bản 8.0 trở lên (hỗ trợ PDO, OpenSSL, mbstring, ctype).
- **Database**: MySQL 5.7+ hoặc MariaDB 10.4+.
- **Trình duyệt**: Hỗ trợ JavaScript hiện đại và LocalStorage (Chrome, Edge, Firefox, Safari).

---

## 🚀 Hướng Dẫn Cài Đặt

### 1. Đặt source code vào thư mục Web Server
Đặt thư mục dự án vào `htdocs` của XAMPP:
```text
D:\xampp\htdocs\EnglishDoAn
```

### 2. Khởi động dịch vụ
Khởi động **Apache** và **MySQL** từ XAMPP Control Panel.

### 3. Tạo cơ sở dữ liệu
1. Mở phpMyAdmin tại `http://localhost/phpmyadmin/`.
2. Tạo database mới với tên: `englishcenter_db` (Collation: `utf8mb4_unicode_ci`).
3. Import file dữ liệu mẫu: [`database/englishcenter_db.sql`](database/englishcenter_db.sql).

### 4. Cấu hình kết nối
Kiểm tra cấu hình trong [`config/app.php`](config/app.php):
```php
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'englishcenter_db');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 5. Truy cập ứng dụng
Mở trình duyệt và truy cập:
```text
http://localhost/EnglishDoAn/
```

---

## 👥 Tài Khoản Demo & Phân Quyền

> **Mật khẩu chung cho tất cả tài khoản:** `123456`

| Vai trò | Email đăng nhập | Mô tả quyền hạn |
| :--- | :--- | :--- |
| **Quản trị viên (Admin)** | `admin@educentre.vn` | Toàn quyền hệ thống: quản lý người dùng, khóa học, lớp, duyệt yêu cầu, xem báo cáo, cấu hình và audit log. |
| **Quản lý (Manager)** | `manager@educentre.vn` | Giám sát vận hành, duyệt yêu cầu chuyển lớp/hỗ trợ, theo dõi báo cáo và tình hình lớp học. |
| **Giáo viên (Teacher)** | `teacher@educentre.vn` | Quản lý lớp phụ trách, giáo án, điểm danh học viên, tạo đề thi, chấm điểm Writing/Speaking. |
| **Học viên (Student)** | `student@educentre.vn` | Xem thời khóa biểu, tài liệu bài học, làm bài thi/luyện tập trực tuyến, theo dõi bảng điểm và gửi yêu cầu hỗ trợ. |

---

## 🧪 Kiểm Thử Tự Động Hóa (QA Test Automation)

Dự án được trang bị bộ kiểm thử toàn diện (Unit & Integration Test Engine) được thiết kế chuyên biệt để bảo đảm tính toàn vẹn và độ tin cậy của hệ thống.

```
================================================================
                    TEST SUMMARY REPORT                         
================================================================
Total Test Cases  : 66 Test Methods
Total Assertions  : 517 Assertions
Pass Rate         : 100% PASS (66/66)
Execution Time    : ~470 ms
Target Coverage   : 100.0%
================================================================
```

### Chạy Bộ Kiểm Thử Đơn Vị & Tích Hợp (Unit & Integration Tests)
Chạy lệnh sau trên terminal PowerShell:
```powershell
& "D:\xampp\php\php.exe" tests/runner.php
```

### Chạy Bộ Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Toàn Bộ Nút Bấm (E2E Multi-Role UI Crawler)
Tự động đăng nhập lần lượt từng vai trò (Admin, Manager, Teacher, Student, Guest), bóc tách DOM, duyệt qua hàng trăm trang và kiểm thử hàng nghìn nút bấm, liên kết, modal và biểu mẫu:
```powershell
# Chạy toàn bộ 5 phân quyền & xuất báo cáo HTML/Markdown
& "D:\xampp\php\php.exe" tests/e2e_runner.php

# Hoặc chạy riêng từng vai trò cụ thể:
& "D:\xampp\php\php.exe" tests/e2e_runner.php --role=admin
& "D:\xampp\php\php.exe" tests/e2e_runner.php --role=teacher
& "D:\xampp\php\php.exe" tests/e2e_runner.php --role=student
& "D:\xampp\php\php.exe" tests/e2e_runner.php --role=manager
& "D:\xampp\php\php.exe" tests/e2e_runner.php --role=guest
```

> **Báo cáo trực quan sinh tự động tại:**
> - `tests/reports/e2e_button_test_report.html` (Mở trực tiếp trên trình duyệt)
> - `tests/reports/e2e_button_test_report.md`
> - `tests/reports/e2e_button_test_report.json`

### Kiểm Tra Cú Pháp Toàn Dự Án
```powershell
$php = 'D:\xampp\php\php.exe'
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { & $php -l $_.FullName }
```

---

## 📁 Cấu Trúc Thư Mục Dự Án

```text
EnglishDoAn/
├── app/
│   ├── controllers/          # Bộ điều hướng nghiệp vụ & phân quyền (Admin, Teacher, Student)
│   ├── models/               # Xử lý truy vấn dữ liệu & logic nghiệp vụ
│   └── views/                # Giao diện người dùng theo từng vai trò (Layouts, Partials, Errors)
├── config/                   # Cấu hình hệ thống, database, constants và routes
├── core/                     # Khung kiến trúc MVC (App, Controller, Model, Database, Router, Session, AuditLogger, Helpers)
├── database/                 # CSDL mẫu englishcenter_db.sql
├── public/                   # Tài nguyên tĩnh (assets, CSS, JS, hình ảnh tải lên) và index.php
├── routes/                   # Định nghĩa các tuyến đường (web routes)
├── storage/                  # Lưu trữ file tạm, logs ứng dụng
├── tests/                    # Bộ kiểm thử tự động hóa (QA Test Suite)
│   ├── bootstrap.php         # Khởi tạo môi trường test
│   ├── TestCase.php          # Base test class & assertions engine
│   ├── runner.php            # CLI Test Runner & Báo cáo độ bao phủ
│   ├── Unit/                 # Kiểm thử đơn vị (Core, Models, Controllers)
│   └── Integration/          # Kiểm thử tích hợp & Regression workflow
└── README.md                 # Tài liệu hướng dẫn dự án
```

---

## 🛠️ Công Nghệ Sử Dụng

- **Backend**: PHP 8.0+ (OOP, MVC Pattern, Custom Router, PDO Prepared Statements).
- **Database**: MySQL 5.7+ / MariaDB với quan hệ khóa ngoại (Foreign Keys) và Transactions.
- **Frontend**: Bootstrap 5.3, JavaScript (ES6+), Font Awesome 6, Material Symbols, Chart.js.
- **Testing**: Custom PHP Testing Engine, CLI Color Reporter, Reflection-based Method Coverage.
- **Server**: Apache 2.4 với module URL Rewriting (`.htaccess`).

---

## 📄 Bản Quyền & Giấy Phép

Dự án được phát triển phục vụ đề tài môn học / đồ án tốt nghiệp: **"Website quản lý và hỗ trợ học tập tại IELTS Login"**.
