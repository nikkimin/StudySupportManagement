# Kế Hoạch Nâng Cấp & Chuẩn Hóa Toàn Diện Dashboard Bento Box (Admin, Manager, Teacher, Student)

Tài liệu này cập nhật toàn bộ quy tắc đặt tên và cấu trúc Bento Box theo chỉ đạo mới nhất của Thầy hướng dẫn:
- **Tuyệt đối không lạm dụng ký tự và dấu `&`** trong tên thẻ Bento.
- **Tên Bento siêu ngắn gọn, trong sáng (2 đến 4 từ)**, đọc lên là người dùng (Admin, Manager, Teacher, Học sinh) hiểu ngay lập tức chức năng và nghiệp vụ.
- **Tối giản hóa giao diện**: Chỉ hiển thị con số thống kê cô đọng hoặc biểu đồ trực quan, không chèn quá nhiều số liệu và chữ rườm rà.
- **Nút chuyển đổi (Toggle View)**: Chuyển đổi tức thì giữa **[Biểu đồ trực quan]** $\longleftrightarrow$ **[Con số đơn giản]**.
- **Bộ lọc thời gian động trên thẻ**: Chọn mốc thời gian linh hoạt (1D, 1W, 1M, 3M, 6M, 1Y, Tùy biến).
- **Quy định 2 luồng tương tác chuẩn**:
  + **Click thân thẻ**: Xổ danh sách tác vụ / hành động khẩn cấp cần xử lý tại chỗ.
  + **Click chân thẻ `Chi tiết [Tên bento] →`**: Điều hướng trực tiếp sang trang chuyên sâu tương ứng.

---

## 1. Bảng Tổng Hợp Tên Thẻ Chuẩn Hóa Trên 4 Phân Quyền

| Phân quyền | Số thẻ | Danh sách tên Bento chuẩn hóa (2-4 từ, KHÔNG có dấu `&`) |
|---|---|---|
| **1. Admin** | 6 thẻ | **1. Phê duyệt** $\rightarrow$ **2. Học viên** $\rightarrow$ **3. Đánh giá** $\rightarrow$ **4. Điểm danh** $\rightarrow$ **5. Bài học** $\rightarrow$ **6. Hợp đồng** |
| **2. Manager** | 6 thẻ | **1. Phê duyệt** $\rightarrow$ **2. Học viên** $\rightarrow$ **3. Đánh giá** $\rightarrow$ **4. Điểm danh** $\rightarrow$ **5. Bài học** $\rightarrow$ **6. Khiếu nại** |
| **3. Teacher** | 4 thẻ | **1. Bài chờ chấm** $\rightarrow$ **2. Lịch dạy** $\rightarrow$ **3. Đánh giá** $\rightarrow$ **4. Bài học** |
| **4. Student** | 4 thẻ | **1. Bài tập** $\rightarrow$ **2. Điểm số** $\rightarrow$ **3. Chuyên cần** $\rightarrow$ **4. Lịch học** |

---

## 2. Đặc Tả Chi Tiết Từng Phân Quyền

---

### PHÂN QUYỀN 1: ADMIN (Quản trị viên Hệ thống) - 6 Thẻ Bento

```
┌───────────────────────────┬───────────────────────────┬───────────────────────────┐
│ 1. PHÊ DUYỆT (2 từ)       │ 2. HỌC VIÊN (2 từ)        │ 3. ĐÁNH GIÁ (2 từ)        │
├───────────────────────────┼───────────────────────────┼───────────────────────────┤
│ 4. ĐIỂM DANH (2 từ)       │ 5. BÀI HỌC (2 từ)         │ 6. HỢP ĐỒNG (2 từ)        │
└───────────────────────────┴───────────────────────────┴───────────────────────────┘
```

| # | Tên Bento | Thống kê số gì? | Biểu đồ trực quan gì? | Xổ xuống tác vụ gì khi ấn thẻ? | Dẫn đến trang nào khi ấn `Chi tiết →`? |
|---|---|---|---|---|---|
| **1** | **Phê duyệt** *(2 từ)* | Chờ duyệt: **13**, Hoàn tất: **85%** | Mini Radial Gauge tiến độ xử lý | Danh sách 13 đề xuất thay đổi dữ liệu kèm nút Duyệt nhanh / Từ chối | `<?= url('admin/change-requests') ?>` |
| **2** | **Học viên** *(2 từ)* | Tổng học viên: **1,250**, Tuyển mới: **+45**, Nguy cơ: **6** | Mini Sparkline đường xu hướng tuyển sinh | Danh sách học viên cảnh báo nguy cơ (GPA < 5.0, vắng nhiều) & Học viên chờ xếp lớp | `<?= url('admin/users/students') ?>` |
| **3** | **Đánh giá** *(2 từ)* | **Điểm**: Đạt chuẩn **84.5%**<br>**Chuyên cần**: **91.0%** | Dual Circular Gauge vòng đôi (Xanh lá cho Điểm, Xanh dương cho Chuyên cần) | Danh sách các lớp học có điểm số hoặc chuyên cần dưới chuẩn đào tạo cần đôn đốc | `<?= url('admin/reports#academicResultsSection') ?>` |
| **4** | **Điểm danh** *(2 từ)* | Tỷ lệ điểm danh: **94.2%**, Ca trễ hạn: **3** | Mini Donut Chart tỷ lệ ca dạy (Đã điểm danh / Trễ / Chưa điểm danh) | Danh sách ca dạy quá hạn chưa điểm danh kèm nút **"Nhắc GV"** khẩn cấp | `<?= url('admin/reports/compliance#attendanceComplianceSection') ?>` |
| **5** | **Bài học** *(2 từ)* | Ca học thiếu bài 7 ngày tới: **5** | Mini Bar Chart cột số bài thiếu theo từng ngày | Danh sách ca học sắp diễn ra nhưng chưa có nội dung bài học kèm nút "Thêm bài" | `<?= url('admin/lessons') ?>` |
| **6** | **Hợp đồng** *(2 từ)* | Hợp đồng chờ ký: **8**, Khiếu nại chờ xử lý: **4** | Mini Stacked Progress Bar phân bổ tồn đọng | Danh sách Hợp đồng đào tạo bản nháp cần hoàn thiện & Khiếu nại học viên | `<?= url('admin/contracts') ?>` |

---

### PHÂN QUYỀN 2: MANAGER (Giám đốc Trung tâm / Điều hành Học vụ) - 6 Thẻ Bento

```
┌───────────────────────────┬───────────────────────────┬───────────────────────────┐
│ 1. PHÊ DUYỆT (2 từ)       │ 2. HỌC VIÊN (2 từ)        │ 3. ĐÁNH GIÁ (2 từ)        │
├───────────────────────────┼───────────────────────────┼───────────────────────────┤
│ 4. ĐIỂM DANH (2 từ)       │ 5. BÀI HỌC (2 từ)         │ 6. KHIẾU NẠI (2 từ)       │
└───────────────────────────┴───────────────────────────┴───────────────────────────┘
```

| # | Tên Bento | Thống kê số gì? | Biểu đồ trực quan gì? | Xổ xuống tác vụ gì khi ấn thẻ? | Dẫn đến trang nào khi ấn `Chi tiết →`? |
|---|---|---|---|---|---|
| **1** | **Phê duyệt** *(2 từ)* | Chờ Giám đốc duyệt: **13**, Đã duyệt: **42** | Mini Radial Progress Gauge tỷ lệ duyệt hoàn tất (**76%**) | Danh sách các đề xuất thay đổi điểm, ca dạy, hợp đồng chờ Giám đốc ký duyệt kèm nút Duyệt/Từ chối | `<?= url('manager/change-requests') ?>` |
| **2** | **Học viên** *(2 từ)* | Tổng học viên: **1,250**, Nguy cơ bỏ học: **6** | Mini Sparkline đường xu hướng duy trì học viên | Danh sách học viên nguy cơ cao (GPA < 5.0 hoặc chuyên cần < 75%) để chỉ đạo can thiệp | `<?= url('manager/students') ?>` |
| **3** | **Đánh giá** *(2 từ)* | **Điểm**: Đạt chuẩn **84.5%**<br>**Chuyên cần**: **91.0%** | Dual Circular Gauge vòng đôi mục tiêu đào tạo | Danh sách các lớp/khóa học có chất lượng thấp nhất để Giám đốc họp chấn chỉnh | `<?= url('manager/reports') ?>` |
| **4** | **Điểm danh** *(2 từ)* | Chuyên cần toàn trung tâm: **91.5%**, Vi phạm trễ >24h: **2** | Mini Donut Chart phân bổ tỷ lệ Có mặt / Muộn / Vắng | Danh sách giảng viên và ca dạy vi phạm kỷ luật điểm danh quá hạn để Giám đốc xử lý | `<?= url('manager/reports/compliance') ?>` |
| **5** | **Bài học** *(2 từ)* | Ca thiếu giáo án: **3**, Đợt thi thử: **185** | Mini Bar Chart tiến độ cập nhật bài học | Danh sách các lớp học sắp tới thiếu bài giảng cần bổ sung | `<?= url('assessments') ?>` |
| **6** | **Khiếu nại** *(2 từ)* | Đơn khiếu nại: **3**, Hợp đồng chờ ký: **5** | Mini Stacked Bar tỷ lệ giải quyết tồn đọng | Danh sách khiếu nại học vụ & Hợp đồng đào tạo chờ Giám đốc ký duyệt | `<?= url('manager/support') ?>` |

---

### PHÂN QUYỀN 3: TEACHER (Giảng viên) - 4 Thẻ Bento Trọng Tâm

```
┌───────────────────────────────────────┬───────────────────────────────────────┐
│ 1. BÀI CHỜ CHẤM (3 từ)                │ 2. LỊCH DẠY (2 từ)                    │
├───────────────────────────────────────┼───────────────────────────────────────┤
│ 3. ĐÁNH GIÁ (2 từ)                    │ 4. BÀI HỌC (2 từ)                     │
└───────────────────────────────────────┴───────────────────────────────────────┘
```

| # | Tên Bento | Thống kê số gì? | Biểu đồ trực quan gì? | Xổ xuống tác vụ gì khi ấn thẻ? | Dẫn đến trang nào khi ấn `Chi tiết →`? |
|---|---|---|---|---|---|
| **1** | **Bài chờ chấm** *(3 từ)* | Chờ chấm: **12** bài, Quá hạn >7 ngày: **2** bài | Mini Radial Progress Gauge tiến độ chấm bài | Danh sách bài Writing IELTS và bài tập về nhà chờ chấm kèm nút "Chấm bài ngay" | `<?= url('teacher/quizzes/pending-writing') ?>` |
| **2** | **Lịch dạy** *(2 từ)* | Ca dạy hôm nay: **3** ca, Chưa điểm danh: **1** ca | Mini Timeline Bar tiến độ các ca dạy trong ngày | Danh sách các ca dạy hôm nay (giờ, phòng học) kèm nút **"Điểm danh ngay"** / Xem buổi học | `<?= url('teacher/reports/attendance') ?>` |
| **3** | **Đánh giá** *(2 từ)* | **Điểm**: Đạt chuẩn **88.0%**<br>**Chuyên cần**: **92.5%** | Dual Circular Gauge hoặc Donut xếp loại học lực | Danh sách học viên trong lớp bị điểm < 5.0 hoặc vắng nhiều $\ge 2$ buổi cần giáo viên nhắc nhở | `<?= url('teacher/reports/grades') ?>` |
| **4** | **Bài học** *(2 từ)* | Ca học chưa soạn bài: **2** ca, Đề thi đang mở: **8** | Mini Bar Chart số bài học đã soạn vs chưa soạn | Danh sách các ca dạy sắp tới chưa có bài học/giáo án kèm nút "Soạn bài ngay" | `<?= url('teacher/classes') ?>` |

---

### PHÂN QUYỀN 4: STUDENT (Học sinh / Học viên) - 4 Thẻ Bento Học Tập

```
┌───────────────────────────────────────┬───────────────────────────────────────┐
│ 1. BÀI TẬP (2 từ)                     │ 2. ĐIỂM SỐ (2 từ)                     │
├───────────────────────────────────────┼───────────────────────────────────────┤
│ 3. CHUYÊN CẦN (2 từ)                  │ 4. LỊCH HỌC (2 từ)                    │
└───────────────────────────────────────┴───────────────────────────────────────┘
```

| # | Tên Bento | Thống kê số gì? | Biểu đồ trực quan gì? | Xổ xuống tác vụ gì khi ấn thẻ? | Dẫn đến trang nào khi ấn `Chi tiết →`? |
|---|---|---|---|---|---|
| **1** | **Bài tập** *(2 từ)* | Bài cần nộp: **3** bài (Nghe: 1, Đọc: 1, Viết: 1), Sát hạn chót: **1** | Mini Donut Chart phân bổ 3 kỹ năng hoặc Mini Radial Gauge tiến độ nộp bài (**82%**) | Danh sách các bài tập về nhà & bài thi thử đang mở kèm hạn chót và nút **"Làm bài ngay"** | `<?= url('student/quizzes') ?>` |
| **2** | **Điểm số** *(2 từ)* | Band hiện tại: **6.5 / 9.0** (GPA: **7.2**), Tỷ lệ đạt chuẩn: **90%** | Mini Sparkline Line Chart đường xu hướng tiến bộ điểm số qua các lần thi | Danh sách 3 bài kiểm tra gần nhất có điểm số và nhận xét chi tiết của giáo viên kèm nút "Xem bài làm" | `<?= url('student/reports') ?>#paneGrades` |
| **3** | **Chuyên cần** *(2 từ)* | Chuyên cần: **95%** (Đạt chuẩn an toàn), Buổi vắng: **1** buổi | Mini Circular Ring Gauge chuyên cần màu xanh lá đạt chuẩn | Lịch sử điểm danh các buổi học gần nhất (Có mặt, Đi muộn, Vắng) để học viên đối soát | `<?= url('student/reports') ?>#paneAttendance` |
| **4** | **Lịch học** *(2 từ)* | Buổi học kế tiếp: **Hôm nay 18:00**, Hoàn thành khóa: **65%** | Mini Timeline Bar tiến độ khóa học & vị trí buổi học tiếp theo | Chi tiết ca học kế tiếp (giờ học, phòng học, giáo viên, bài học) và lịch 3 buổi tiếp theo | `<?= url('student/schedule') ?>` |

---

## 3. Thiết Kế UI Bento Box Tối Giản & Nút Chuyển Đổi (Toggle View)

Mỗi thẻ Bento trên cả 4 phân quyền đều tuân thủ cấu trúc giao diện tinh giản:
- **Tên thẻ**: Đúng 2-4 từ tiếng Việt trong sáng (ví dụ: `PHÊ DUYỆT`, `HỌC VIÊN`, `BÀI TẬP`, `ĐIỂM SỐ`), tuyệt đối không có `&`.
- **Chế độ xem mặc định**: Con số thống kê to rõ + nhãn phụ tóm tắt.
- **Nút chuyển đổi icon `[📊]`**: Chuyển tức thì sang chế độ xem biểu đồ thu nhỏ (Mini Sparkline, Radial Gauge, Donut).
- **Menu thời gian mini**: Chọn nhanh `1D`, `1W`, `1M`, `3M`, `6M`, `1Y`, hoặc `Tùy biến`.
- **Luồng click kép độc lập**:
  + Ấn vào thân thẻ $\rightarrow$ mở rộng danh sách tác vụ / hành động cụ thể ngay bên dưới.
  + Ấn vào dòng `Chi tiết [Tên bento] →` $\rightarrow$ chuyển trang quản lý chi tiết (ngăn chặn nổi bọt sự kiện `event.stopPropagation()`).

---

## 4. Bảng Chuẩn Hóa Điểm Danh Thời Gian Thực (Manager & Admin)

Bố trí trực tiếp bên dưới hàng Bento của Manager và Admin, chuẩn hóa từ `AttendanceModel::getTodayAttendanceMonitor()`:
- Phân nhóm theo ca: Ca sáng (`08:00 - 09:30`), Ca chiều (`14:00 - 15:30`), Ca tối (`18:00 - 19:30`).
- Thông tin lớp, giáo viên, phòng học.
- Trạng thái thời gian thực: Đã điểm danh (xanh), Đang diễn ra (vàng), Quá hạn (đỏ), Chưa tới giờ (xám).
- Phân bổ học viên chuẩn 3 cột:
  $$\text{Có mặt (Present)} \quad \Big| \quad \text{Muộn (Late)} \quad \Big| \quad \text{Vắng (Absent)} \quad / \quad \text{Tổng sĩ số (Enrolled)}$$
- Thanh tỷ lệ có mặt trực quan (% progress) + Nút "Nhắc GV".

---

## 5. Danh Sách Các File Triển Khai

### Backend & API
- [MODIFY] [ReportModel.php](file:///d:/xampp/htdocs/EnglishDoAn/app/models/ReportModel.php):
  + Hàm `getBentoMiniChartData()` và `getDynamicChartData()`.
- [MODIFY] [ReportController.php](file:///d:/xampp/htdocs/EnglishDoAn/app/controllers/admin/ReportController.php):
  + Action `getChartDataApi()` trả về JSON biểu đồ.
- [MODIFY] [routes/web.php](file:///d:/xampp/htdocs/EnglishDoAn/routes/web.php):
  + Route `GET /api/reports/chart-data`.
- [MODIFY] [AdminController.php](file:///d:/xampp/htdocs/EnglishDoAn/app/controllers/AdminController.php)
- [MODIFY] [ManagerController.php](file:///d:/xampp/htdocs/EnglishDoAn/app/controllers/ManagerController.php)
- [MODIFY] [TeacherController.php](file:///d:/xampp/htdocs/EnglishDoAn/app/controllers/TeacherController.php)
- [MODIFY] [StudentController.php](file:///d:/xampp/htdocs/EnglishDoAn/app/controllers/StudentController.php)

### Views (Giao diện)
- [MODIFY] [admin/dashboard.php](file:///d:/xampp/htdocs/EnglishDoAn/app/views/admin/dashboard.php) (6 Bento)
- [MODIFY] [manager/dashboard.php](file:///d:/xampp/htdocs/EnglishDoAn/app/views/manager/dashboard.php) (6 Bento)
- [MODIFY] [teacher/dashboard.php](file:///d:/xampp/htdocs/EnglishDoAn/app/views/teacher/dashboard.php) (4 Bento)
- [MODIFY] [student/dashboard.php](file:///d:/xampp/htdocs/EnglishDoAn/app/views/student/dashboard.php) (4 Bento)

---

## 6. Kế Hoạch Xác Minh (Verification Plan)

### Automated Syntax Check
```powershell
php -l app/models/ReportModel.php
php -l app/controllers/admin/ReportController.php
php -l app/controllers/AdminController.php
php -l app/controllers/ManagerController.php
php -l app/controllers/TeacherController.php
php -l app/controllers/StudentController.php
php -l app/views/admin/dashboard.php
php -l app/views/manager/dashboard.php
php -l app/views/teacher/dashboard.php
php -l app/views/student/dashboard.php
php -l routes/web.php
```

### Manual & Visual Verification
1. **Kiểm tra tên các thẻ Bento**:
   - Toàn bộ tên thẻ đều từ 2 đến 4 từ tiếng Việt trong sáng, tuyệt đối không có ký tự `&`.
2. **Kiểm tra cả 4 phân quyền (Admin, Manager, Teacher, Student)**:
   - Đăng nhập lần lượt vào 4 tài khoản với 4 vai trò.
   - Thử bấm nút Toggle View `[📊]` trên từng thẻ $\rightarrow$ chuyển đổi trơn tru giữa Con số và Biểu đồ.
   - Bấm vào thân thẻ $\rightarrow$ xổ ngăn tác vụ khẩn cấp / bài tập cần làm ngay.
   - Bấm vào dòng `Chi tiết [Tên bento] →` $\rightarrow$ chuyển đúng trang chuyên môn.
3. **Kiểm tra nghiệp vụ**:
   - Không còn chữ Maker-Checker $\rightarrow$ Chỉ còn "Phê duyệt".
   - Không còn chữ Học và kỷ luật $\rightarrow$ Đổi thành "Đánh giá" (tách bạch rõ ràng 2 cột "Điểm" và "Chuyên cần").
   - Không còn chữ Lấp đầy chỗ ngồi $\rightarrow$ Đổi thành "Điểm danh".
4. **Kiểm tra Bảng điểm danh thời gian thực**:
   - Hiển thị chính xác các ca học trong ngày trên Dashboard Admin và Manager.
