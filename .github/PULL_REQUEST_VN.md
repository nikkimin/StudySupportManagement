# Nâng cấp quản trị, học vụ, báo cáo và xác thực tài khoản

## Mục tiêu

PR này hoàn thiện các luồng quản trị chính của trung tâm: xác thực và đặt lại mật khẩu, quản lý ghi danh, quản lý bài học/bài kiểm tra, báo cáo vận hành và trải nghiệm điều hướng. Các thay đổi cũng bổ sung cấu trúc dữ liệu cho bài kiểm tra theo phần và dữ liệu mẫu phục vụ việc kiểm thử báo cáo.

## Thay đổi frontend

### Quản trị và báo cáo

- Thiết kế lại trang **Tổng quan Admin** theo dạng thẻ KPI: học viên, giáo viên, quản trị viên, khóa học, lớp đang hoạt động, ghi danh, tài liệu, tin tức, tỷ lệ đạt và chuyên cần.
- Thêm danh sách học viên mới, lớp đang mở, tin tức và tài liệu mới cập nhật trên dashboard.
- Thiết kế lại trang **Báo cáo** với biểu đồ Chart.js cho xu hướng ghi danh 6 tháng, tăng trưởng so với tháng trước, cơ cấu tài khoản, chất lượng học vụ, điểm danh, cảnh báo, khóa học nổi bật, phân bố nội dung và bảng học viên.
- Bổ sung bộ lọc theo khóa học/lớp, thao tác sửa trực tiếp và phản hồi AJAX cho trang quản lý ghi danh.

### Xác thực và trải nghiệm sử dụng

- Thêm trang xác minh email và trang đặt lại mật khẩu; cập nhật trang đăng nhập với liên kết **Quên mật khẩu**.
- Cập nhật sidebar Admin, Giáo viên và Học viên: menu quản lý lớp học, mục thông báo/hỗ trợ, cùng hành vi menu tạo nhanh mở hướng lên để không bị che khuất.
- Cải thiện danh sách bài kiểm tra của giáo viên: gom thao tác xem, kết quả, sửa và ẩn/hiện vào menu rõ ràng hơn; điều chỉnh hiển thị thời lượng bài kiểm tra tương thích dữ liệu cũ/mới.

## Thay đổi backend

### Xác thực và bảo mật

- Bổ sung luồng quên mật khẩu gồm xác minh email, tạo token, hiển thị biểu mẫu đặt lại và cập nhật mật khẩu.
- Token đặt lại được sinh ngẫu nhiên, chỉ lưu bản băm, dùng một lần và hết hạn sau 30 phút.
- Áp dụng kiểm tra CSRF, xác nhận trạng thái tài khoản, xác thực mật khẩu mới và giới hạn tối đa 5 yêu cầu trong 15 phút cho mỗi email.
- Bổ sung các phương thức model để lưu, tìm và xóa token đặt lại mật khẩu.

### Quản trị học vụ

- Bổ sung lọc ghi danh theo trạng thái, khóa học và lớp; hỗ trợ cập nhật ghi danh qua route riêng.
- Kiểm tra tính hợp lệ của khóa học/lớp, trùng lớp học của học viên và sĩ số tối đa trước khi cập nhật.
- Cho phép quản trị viên truy cập danh sách và thao tác bài học/bài kiểm tra với layout Admin, trong khi giáo viên vẫn bị giới hạn theo lớp phụ trách.
- Mở rộng model bài học, bài kiểm tra, lớp học và ghi danh để trả về thông tin chi tiết, sĩ số và kiểm tra xung đột lớp.

### Báo cáo

- Thêm `ReportModel::getOverviewStats()` để tổng hợp số liệu dashboard và danh sách hoạt động gần đây.
- Thêm `ReportModel::getDetailedReportStats()` để tổng hợp xu hướng ghi danh, phân bố vai trò/trạng thái tài khoản, điểm quiz/bài tập, điểm danh, khóa học phổ biến và nội dung.
- Cập nhật `AdminController` và `Admin\ReportController` để truyền đúng dữ liệu tổng quan/báo cáo đến view.
- Bổ sung các route cho đặt lại mật khẩu và các thao tác quản lý ghi danh; cấu hình URL có giá trị dự phòng khi chạy CLI hoặc môi trường thiếu `HTTP_HOST`.

## Thay đổi cơ sở dữ liệu

- Thêm `password_reset_token` và `password_reset_expires` vào bảng `users` để hỗ trợ luồng đặt lại mật khẩu.
- Mở rộng bảng `quizzes` với loại bài kiểm tra, giới hạn lượt phát, quyền xem kết quả và thời lượng.
- Thêm bảng `quiz_sections`; bổ sung `section_id`, chỉ mục và khóa ngoại cho `quiz_questions` để hỗ trợ bài kiểm tra theo phần (ví dụ nghe/đọc).
- Cập nhật dữ liệu mẫu cho học viên, ghi danh, điểm danh, điểm, bài nộp, bài kiểm tra và thông báo; dữ liệu này giúp kiểm thử các trang quản trị và báo cáo.

## Tác động cho người dùng

- Người dùng có thể tự đặt lại mật khẩu theo luồng được bảo vệ.
- Quản trị viên có thêm công cụ để tìm, lọc và điều chỉnh ghi danh mà vẫn đảm bảo sức chứa lớp và tránh trùng lớp.
- Quản trị viên xem được toàn cảnh hoạt động và số liệu học vụ; giáo viên/quản trị viên thao tác bài học và bài kiểm tra thuận tiện hơn.

## Kiểm thử đã thực hiện

- Kiểm tra cú pháp PHP cho các file báo cáo, controller và view được cập nhật.
- Chạy `getDetailedReportStats()` trên MariaDB cục bộ và xác nhận dữ liệu tổng quan, xu hướng 6 tháng và danh sách học viên được trả về.
- Render thử các view Dashboard và Báo cáo với dữ liệu thật, không có lỗi PHP.

## Kiểm thử thủ công đề xuất

- Thử luồng quên mật khẩu với email hợp lệ/không hợp lệ, token hết hạn, mật khẩu yếu và giới hạn yêu cầu.
- Lọc, sửa và kiểm tra trường hợp trùng lớp hoặc lớp đạt sĩ số tối đa ở trang ghi danh.
- Truy cập `/admin/dashboard` và `/admin/reports` để kiểm tra số liệu, biểu đồ và danh sách hiển thị đúng.
- Tạo/sửa bài kiểm tra theo phần và xác nhận dữ liệu `quiz_sections`/`section_id` được lưu đúng.
