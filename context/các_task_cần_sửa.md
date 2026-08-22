# Các Task Cần Sửa

- **Task 1:** Học viên vào "Lớp học của tôi" -> Hiển thị 2 danh sách "Bài học" + "Bài tập" (định dạng dropdown)
- **Task 2:** Giáo viên "Lớp học của tôi" -> Thêm mục "Bài tập" cạnh 2 nút "Học viên" + "Bài học" (chức năng add bài tập), ưu tiên hiển thị bài mới và chưa hoàn thành - /teacher/quizzes/edit + add phần thêm bài vào lớp: để dropdown + tìm kiếm để thêm bài vào lớp đó.
- **Task 3:** Giáo viên "Lớp học của tôi" -> Thêm mục "Bài tập" cạnh 2 nút "Học viên" + "Bài học" (chức năng add bài tập), ưu tiên hiển thị bài mới và chưa hoàn thành - /teacher/quizzes/edit + add phần thêm bài vào lớp: để dropdown + tìm kiếm để thêm bài vào lớp đó
- **Task 4:** Thêm menu "Phiếu đánh giá kết quả" -> Theo đơn kết quả học viên (kỹ năng, 4 Bài đã làm) - Mỗi bài tập có thêm 1 ô để giáo viên comment
- **Task 5:** Yêu cầu đăng ký khóa học mới: Tên khóa, chọn ca học Sáng/Chiều/Tối
- **Task 6:** Thêm chức năng phê duyệt các mục quan trọng cần phê duyệt (hợp đồng, mở khóa học, mở lớp học) cho role "manager" duyệt các yêu cầu hỗ trợ.
- **Task 7:** Học viên tự yêu cầu đăng ký -> Yêu cầu hỗ trợ -> manager phê duyệt -> admin tạo TK.
- **Task 8:** Các yêu cầu hỗ trợ:

  \+ Đăng kí khóa mới sau khi đã hoàn thành một khóa trước đó:

  1. Chưa có tài khoản: Chọn nút "đăng ký học" ở góc dưới bên trái trang đăng nhập hoặc chọn nút "Đăng ký" sau khi truy cập vào thông tin chi tiết một khóa học -> Hiện form điền thông tin đăng ký (theo ảnh biểu mẫu) -> "Submit" -> Sang menu yêu cầu hỗ trợ phía admin
  2. Đã có tài khoản - Đã học ít nhất 1 khóa trước đó: Xem danh sách khóa học tại footer -> "Đăng ký học" -> điền và gửi biểu mẫu gửi lên yêu cầu hỗ trợ.

- **Task 9:** Danh sách điểm danh: phần ghi chú để dropdown chọn Có phép, Không phép hoặc Phụ đạo
- **Task 10:** Check Mỗi học viên chỉ được phép học một lớp và một khóa tại cùng một thời điểm. Mỗi khóa tương ứng với một cấp độ, phải học xong khóa ở cấp độ thấp trước mới học được cấp độ sau.
- **Task 11:** Yêu cầu chuyển lớp: loại Chuyển lớp, Lý do chuyển lớp, chọn Sáng/Chiều/Tối. Yêu cầu hỗ trợ có phân loại, các yêu cầu liên quan đến hệ thống do admin xử lý, các yêu cầu liên quan đến quản lý đào tạo (Chuyển lớp, Đăng ký học mới, Đăng ký khóa mới, ...) thì do Quản lý (manager) phê duyệt, admin chỉ xem và chỉ có thể đánh dấu hoàn thành khi yêu cầu ở trạng thái "Đã duyệt".

---

**Yêu cầu:** `git pull origin main`
