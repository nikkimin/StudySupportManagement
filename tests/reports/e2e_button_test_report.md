# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm

- **Thời gian thực hiện**: `2026-09-14 11:14:32`
- **Mục tiêu**: `http://localhost/EnglishDoAn`
- **Tổng thời gian chạy**: `32.06 giây`
- **Tổng trang đã quét**: `367` trang
- **Tổng nút bấm đã kiểm thử**: `19804` nút
- **Tổng liên kết đã quét**: `16789` liên kết
- **Tổng lỗi phát hiện**: `✅ 0 lỗi (100% PASS)`

## 📋 Bảng Tổng Hợp Theo Phân Quyền

| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **GUEST** | ✅ Thành công | 47 | 480 | 768 | ✅ 0 | 0 | 1592 ms |
| **STUDENT** | ✅ Thành công | 80 | 983 | 2920 | ✅ 0 | 0 | 4730 ms |
| **TEACHER** | ✅ Thành công | 80 | 13826 | 6150 | ✅ 0 | 0 | 16540 ms |
| **MANAGER** | ✅ Thành công | 80 | 1838 | 2592 | ✅ 0 | 0 | 4729 ms |
| **ADMIN** | ✅ Thành công | 80 | 2677 | 4359 | ✅ 0 | 0 | 4460 ms |

> [!TIP]
> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.
