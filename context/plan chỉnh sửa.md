# Kế hoạch Triển khai (Implementation Plan)

Dưới đây là kế hoạch chi tiết được sắp xếp lại từ các task bạn cung cấp, chia thành các phân hệ logic để dễ dàng theo dõi và triển khai.

## 1. Phân hệ Yêu cầu Hỗ trợ & Phê duyệt (Support & Approval)
Phân hệ này tập trung vào các luồng đăng ký, chuyển lớp và quy trình xem/phê duyệt của các vai trò. (Bao gồm: Task 5, 6, 7, 8, 11)

### 1.1. Luồng Gửi Yêu cầu (Học viên / Khách)
- **Đăng ký học (Chưa có tài khoản):** 
  - Nút "Đăng ký học" ở trang Đăng nhập (góc trái) hoặc nút "Đăng ký" trong trang Chi tiết khóa học.
  - Form biểu mẫu: Điền thông tin cá nhân, Tên khóa học, Ca học (Sáng/Chiều/Tối).
  - Submit -> Sinh ra Yêu cầu hỗ trợ (Task 5, 8.1).
- **Đăng ký học (Đã có tài khoản & đã học):**
  - Vào danh sách khóa học ở Footer -> Nút "Đăng ký học".
  - Điền form tương tự -> Sinh ra Yêu cầu hỗ trợ (Task 8.2).
  - *Luồng xử lý (Task 7):* Khách/Học viên tự yêu cầu -> Manager phê duyệt -> Admin tạo Tài khoản (nếu chưa có) hoặc gán lớp.
- **Yêu cầu Chuyển lớp:**
  - Form yêu cầu gồm: Phân loại (Chuyển lớp), Lý do chuyển, Chọn ca học mới (Sáng/Chiều/Tối) (Task 11).

### 1.2. Phân quyền Xem và Phê duyệt (Task 6, 11)
- **Xem danh sách yêu cầu (Cả 4 quyền):**
  - **Student & Teacher:** Chỉ được xem danh sách các yêu cầu do chính cá nhân họ gửi lên.
  - **Manager & Admin:** Được xem toàn bộ danh sách yêu cầu hỗ trợ.
- **Quyền xử lý / phê duyệt:**
  - **Manager:** Phê duyệt các yêu cầu quan trọng thuộc mảng Đào tạo (Chuyển lớp, Đăng ký học mới, Mở khóa học, Mở lớp học, Hợp đồng).
  - **Admin:** Xử lý các yêu cầu liên quan đến Hệ thống. Đối với các yêu cầu thuộc mảng Đào tạo, Admin chỉ được quyền xem và chỉ có thể đánh dấu "Hoàn thành" khi Manager đã chuyển trạng thái thành "Đã duyệt".

---

## 2. Phân hệ Quản lý Lớp học & Bài tập (Class & Exercise)
Phân hệ này liên quan đến giao diện và chức năng của Giáo viên và Học viên trong lớp học. (Bao gồm: Task 1, 2, 3, 4)

### 2.1. Giao diện Học viên (Task 1)
- Trong menu **"Lớp học của tôi"**: Hiển thị 2 danh sách **"Bài học"** và **"Bài tập"** dưới định dạng Dropdown.

### 2.2. Giao diện Giáo viên (Task 2, 3)
- Trong menu **"Lớp học của tôi"**: Thêm tab/mục **"Bài tập"** nằm cạnh "Học viên" và "Bài học".
- **Chức năng thêm bài tập:**
  - Tại trang `/teacher/quizzes/edit` và khu vực thêm bài vào lớp: Giao diện sử dụng Dropdown kết hợp Ô tìm kiếm để dễ dàng chọn bài.
- **Hiển thị bài tập:** Ưu tiên hiển thị lên đầu các bài tập mới và các bài học viên chưa hoàn thành.

### 2.3. Quản lý Phiếu đánh giá kết quả (Task 4)
- **Menu riêng biệt:** Bổ sung menu "Phiếu đánh giá kết quả" riêng.
- **Phân quyền xử lý:**
  - **Giáo viên:** Tạo mới phiếu và xử lý phiếu.
  - **Admin:** Toàn quyền xử lý phiếu.
  - **Manager:** Chỉ có quyền xem phiếu đánh giá.
- **Logic tạo phiếu:**
  - Dựa trên kết quả đánh giá kỹ năng và **4 bài tập do giáo viên tự chọn**.
  - **Tự động điền (Auto-fill):** Khi giáo viên thêm mới phiếu, các thông tin đã có trên hệ thống (Họ tên học viên, Lớp, Trình độ, GVCN, Giám khảo, Điểm số các bài đã chọn...) sẽ được tự động điền vào form để tiết kiệm thời gian.
  - **Cấu trúc Form (theo biểu mẫu thực tế):**
    - Thông tin chung: Họ tên, Lớp, Trình độ, GVCN, Giám khảo.
    - 1. Bảng điểm chi tiết các kỹ năng (Nghe, Đọc, Viết, Nói): Điểm số, Điểm IELTS tương ứng, Nhận xét chung, Điểm làm được, Điểm cần cải thiện, Cách cải thiện. (Mỗi bài tập được chọn sẽ có ô comment cho giáo viên).
    - 2. Bài chữa chi tiết (Link).
    - 3. Phân tích điểm mạnh, điểm yếu và phương án cải thiện (chi tiết từng kỹ năng).
    - 4. Tổng kết: Band điểm Overall, Xếp loại (Pass/Fail).

---

## 3. Phân hệ Điểm danh (Attendance)
(Bao gồm: Task 9)

- **Danh sách điểm danh:** Cập nhật cột/phần "Ghi chú". Chuyển từ text bình thường sang dạng Dropdown với 3 lựa chọn cố định:
  - Có phép
  - Không phép
  - Phụ đạo

---

## 4. Ràng buộc Nghiệp vụ cốt lõi (Business Rules)
(Bao gồm: Task 10)

Hệ thống cần bổ sung các check validation quan trọng sau khi học viên đăng ký hoặc được gán lớp:
- **Giới hạn học tập:** Mỗi học viên chỉ được phép học **1 lớp** và **1 khóa** tại cùng một thời điểm.
  - *Xử lý ngoại lệ:* Nếu học viên lỡ đăng ký 2 lớp cùng lúc, hệ thống sẽ chặn lại và hiển thị thông báo lỗi chính xác: **"Đã có một lớp học đã đăng ký."**
- **Điều kiện tiên quyết:** Khóa học phân theo cấp độ. Hệ thống phải check học viên đã hoàn thành khóa ở cấp độ thấp thì mới cho phép đăng ký/gán vào khóa ở cấp độ tiếp theo.
