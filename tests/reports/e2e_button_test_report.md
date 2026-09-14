# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm

- **Thời gian thực hiện**: `2026-09-14 08:04:02`
- **Mục tiêu**: `http://localhost/EnglishDoAn`
- **Tổng thời gian chạy**: `38.84 giây`
- **Tổng trang đã quét**: `371` trang
- **Tổng nút bấm đã kiểm thử**: `19839` nút
- **Tổng liên kết đã quét**: `18632` liên kết
- **Tổng lỗi phát hiện**: `✅ 0 lỗi (100% PASS)`

## 📋 Bảng Tổng Hợp Theo Phân Quyền

| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **GUEST** | ✅ Thành công | 51 | 524 | 834 | ✅ 0 | 0 | 2152 ms |
| **STUDENT** | ✅ Thành công | 80 | 887 | 3333 | ✅ 0 | 0 | 5219 ms |
| **TEACHER** | ✅ Thành công | 80 | 13800 | 6513 | ✅ 0 | 0 | 20319 ms |
| **MANAGER** | ✅ Thành công | 80 | 1867 | 3013 | ✅ 0 | 0 | 5835 ms |
| **ADMIN** | ✅ Thành công | 80 | 2761 | 4939 | ✅ 0 | 0 | 5308 ms |

> [!TIP]
> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.
