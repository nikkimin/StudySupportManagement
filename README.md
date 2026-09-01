# Website Quản Lý Trung Tâm & Hỗ Trợ Học Tập IELTS Login

> **Đề tài đồ án**: Xây dựng nền tảng quản lý trung tâm Anh ngữ và hỗ trợ học tập trực tuyến chuẩn IELTS.  
> **Kiến trúc**: PHP thuần mô hình MVC, kết nối MySQL qua PDO Prepared Statements, giao diện Responsive với Bootstrap 5.3, Dark/Light Mode và tích hợp bộ kiểm thử tự động QA đạt 100% Pass Rate.

---

## 1. Giới Thiệu Dự Án

Dự án là giải pháp quản lý đào tạo và hỗ trợ học tập trực tuyến tại trung tâm Anh ngữ **IELTS Login**. Website được thiết kế theo mô hình MVC gọn gàng, không phụ thuộc vào framework nặng, phù hợp cho học sinh, sinh viên tham khảo học tập, làm đồ án môn học hoặc khóa luận tốt nghiệp ngành Công nghệ thông tin / Kỹ thuật phần mềm.

### Điểm nổi bật của hệ thống:
- **Dễ cài đặt và triển khai**: Chạy trực tiếp trên môi trường XAMPP / WAMP với Apache và MySQL mà không cần cài đặt gói bổ trợ phức tạp.
- **Phân quyền người dùng (RBAC 4 cấp)**: Tách biệt quyền hạn giữa Quản trị viên (Admin), Quản lý (Manager), Giáo viên (Teacher) và Học viên (Student).
- **Luyện thi và khảo thí IELTS trực tuyến**:
  - Bài thi Listening & Reading: Tự động chấm điểm, hỗ trợ câu hỏi Trắc nghiệm (MCQ), Điền từ (Fill-in), True/False/Not Given, Yes/No/Not Given, Bản đồ (Map Labeling).
  - Bài thi Writing: Học viên nộp bài Task 1 & Task 2, giáo viên chấm điểm trực tiếp theo 4 tiêu chí chuẩn IELTS (*Task Achievement, Coherence & Cohesion, Lexical Resource, Grammatical Range & Accuracy*).
- **Quản lý lớp học và điểm danh**: Tự động sinh lịch học, giáo viên điểm danh theo từng ca học, theo dõi tỉ lệ chuyên cần và kiểm toán thời gian điểm danh.
- **Báo cáo và thống kê**: Dashboard trực quan với biểu đồ Chart.js thống kê tăng trưởng học viên, chuyên cần, điểm trung bình và bảng xếp hạng.
- **Bảo mật hệ thống**: Mã hóa mật khẩu `bcrypt`, cơ chế Rate Limiting chống tấn công Brute-force, bảo vệ CSRF Token, lọc dữ liệu đầu vào chống XSS và SQL Injection qua PDO.

---

## 2. Hướng Dẫn Cài Đặt (4 Bước)

### Bước 1: Sao chép mã nguồn vào thư mục Web Server
Đặt toàn bộ thư mục dự án `EnglishDoAn` vào thư mục `htdocs` của XAMPP:
```text
D:\xampp\htdocs\EnglishDoAn
```
*(Nếu cài đặt XAMPP ở ổ đĩa C, đường dẫn tương ứng là `C:\xampp\htdocs\EnglishDoAn`)*.

---

### Bước 2: Khởi động dịch vụ
Mở **XAMPP Control Panel** và bật 2 dịch vụ:
- **Apache** (Cổng mặc định: 80, 443)
- **MySQL** (Cổng mặc định: 3306)

---

### Bước 3: Tạo và Import Cơ Sở Dữ Liệu
1. Mở trình duyệt web và truy cập phpMyAdmin: [`http://localhost/phpmyadmin/`](http://localhost/phpmyadmin/).
2. Tạo mới một cơ sở dữ liệu với tên: `englishcenter_db` (Bảng mã: `utf8mb4_unicode_ci`).
3. Chọn cơ sở dữ liệu vừa tạo -> Chọn tab **Import** (Nhập) -> Chọn tệp tin [`database/englishcenter_db.sql`](database/englishcenter_db.sql) trong thư mục dự án -> Nhấn **Import**.

---

### Bước 4: Truy cập ứng dụng
Mở trình duyệt và truy cập:
```text
http://localhost/EnglishDoAn/
```

> **Thông số cấu hình kết nối mặc định** trong file [`config/app.php`](config/app.php):
> ```php
> define('DB_HOST', 'localhost');
> define('DB_NAME', 'englishcenter_db');
> define('DB_USER', 'root');
> define('DB_PASS', ''); // Mặc định trong XAMPP để trống
> ```

---

## 3. Tài Khoản Dùng Thử & Phân Quyền

> **Mật khẩu chung cho tất cả tài khoản:** `123456`

| Vai trò | Email đăng nhập | Chức năng nghiệp vụ chính |
| :--- | :--- | :--- |
| **Quản trị viên (Admin)** | `admin@educentre.vn` | Quản lý toàn bộ người dùng, lớp học, khóa học, duyệt yêu cầu hỗ trợ, xem báo cáo thống kê KPI, theo dõi nhật ký kiểm toán (Audit Logs). |
| **Quản lý (Manager)** | `manager@educentre.vn` | Giám sát vận hành trung tâm, xử lý đơn xin chuyển lớp, bảo lưu, theo dõi tình trạng các lớp học đang mở. |
| **Giáo viên (Teacher)** | `teacher@educentre.vn` | Quản lý lớp phụ trách, điểm danh học viên từng buổi học, tạo bài tập về nhà, chấm bài thi IELTS Writing theo chuẩn 4 tiêu chí. |
| **Học viên (Student)** | `student@educentre.vn` | Xem thời khóa biểu cá nhân, tải tài liệu bài học, làm bài kiểm tra Listening/Reading online, nộp bài tập Writing, theo dõi bảng điểm và gửi yêu cầu hỗ trợ. |

---

## 4. Bộ Kiểm Thử Tự Động Hóa (QA Test Automation)

Dự án tích hợp sẵn bộ kiểm thử tự động phục vụ đánh giá chất lượng phần mềm khi báo cáo và bảo vệ đồ án:

### 1. Kiểm thử đơn vị và tích hợp (Unit & Integration Tests):
Kiểm tra tính đúng đắn của logic nghiệp vụ, models, controllers, phân quyền và bảo mật:
```powershell
& "D:\xampp\php\php.exe" tests/runner.php
```
*(Kết quả: **66/66 test cases PASS (100%)** với 541 assertions, thời gian thực thi ~0.6 giây).*

### 2. Kiểm thử tự động giao diện và nút bấm (E2E Multi-Role UI Crawler):
Tự động đăng nhập lần lượt 5 vai trò (Admin, Manager, Teacher, Student, Guest), bóc tách DOM và kiểm tra toàn bộ liên kết, biểu mẫu, nút bấm:
```powershell
& "D:\xampp\php\php.exe" tests/e2e_runner.php
```
*(Báo cáo kết quả kiểm thử giao diện được xuất tự động tại: [`tests/reports/e2e_button_test_report.html`](tests/reports/e2e_button_test_report.html)).*

---

## 5. Cấu Trúc Thư Mục Dự Án

```text
EnglishDoAn/
├── app/
│   ├── controllers/          # Xử lý điều hướng và logic nghiệp vụ (Admin, Teacher, Student...)
│   ├── models/               # Xử lý truy vấn CSDL qua PDO (UserModel, ClassModel, QuizModel...)
│   └── views/                # Giao diện người dùng HTML/PHP chuẩn Bootstrap 5.3
├── config/                   # Cấu hình hệ thống, kết nối cơ sở dữ liệu (app.php)
├── core/                     # Khung kiến trúc MVC (Router, Controller, Model, Database, Session, AuditLogger)
├── database/                 # Chứa CSDL mẫu (englishcenter_db.sql) đã nạp sẵn dữ liệu thực tế
├── public/                   # Thư mục gốc web chứa tài nguyên tĩnh (CSS, JS, hình ảnh) và file index.php
├── routes/                   # Định nghĩa các tuyến đường URL của website (web.php)
├── storage/                  # Lưu trữ file tải lên và log ứng dụng
├── tests/                    # Bộ kiểm thử tự động hóa (Unit tests, Integration tests, E2E runner)
└── README.md                 # Tài liệu hướng dẫn sử dụng
```

---

## 6. Công Nghệ Sử Dụng

- **Backend**: PHP 8.0+ thuần (Lập trình hướng đối tượng OOP, kiến trúc MVC, PDO Prepared Statements).
- **Cơ sở dữ liệu**: MySQL / MariaDB (Quan hệ khóa ngoại Foreign Keys, Transactions).
- **Frontend**: Bootstrap 5.3, JavaScript ES6, Font Awesome 6, Chart.js (biểu đồ thống kê), SweetAlert2.
- **Kiểm thử**: Custom PHP Testing Framework & E2E DOM Crawler tích hợp sẵn.
- **Web Server**: Apache 2.4 với module URL Rewriting (`.htaccess`).

---

## 7. Bản Quyền & Mục Đích Học Tập

Dự án được phát triển phục vụ đề tài học tập: **"Website Quản Lý và Hỗ Trợ Học Tập Tại IELTS Login"**. Sinh viên có thể tự do tham khảo, kế thừa và mở rộng thêm các tính năng theo yêu cầu đề tài.
