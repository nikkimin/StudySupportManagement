# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm

- **Thời gian thực hiện**: `2026-09-14 11:40:07`
- **Mục tiêu**: `http://localhost/EnglishDoAn`
- **Tổng thời gian chạy**: `41.12 giây`
- **Tổng trang đã quét**: `368` trang
- **Tổng nút bấm đã kiểm thử**: `19870` nút
- **Tổng liên kết đã quét**: `19229` liên kết
- **Tổng lỗi phát hiện**: `✅ 0 lỗi (100% PASS)`

## 📋 Bảng Tổng Hợp Theo Phân Quyền

| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **GUEST** | ✅ Thành công | 48 | 495 | 966 | ✅ 0 | 0 | 2024 ms |
| **STUDENT** | ✅ Thành công | 80 | 983 | 3480 | ✅ 0 | 0 | 4980 ms |
| **TEACHER** | ✅ Thành công | 80 | 13826 | 6710 | ✅ 0 | 0 | 22877 ms |
| **MANAGER** | ✅ Thành công | 80 | 1866 | 3149 | ✅ 0 | 0 | 5700 ms |
| **ADMIN** | ✅ Thành công | 80 | 2700 | 4924 | ✅ 0 | 0 | 5532 ms |

> [!TIP]
> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.
