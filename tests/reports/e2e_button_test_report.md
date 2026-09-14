# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm

- **Thời gian thực hiện**: `2026-09-14 14:33:55`
- **Mục tiêu**: `http://localhost/EnglishDoAn`
- **Tổng thời gian chạy**: `40.21 giây`
- **Tổng trang đã quét**: `373` trang
- **Tổng nút bấm đã kiểm thử**: `19440` nút
- **Tổng liên kết đã quét**: `19633` liên kết
- **Tổng lỗi phát hiện**: `✅ 0 lỗi (100% PASS)`

## 📋 Bảng Tổng Hợp Theo Phân Quyền

| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **GUEST** | ✅ Thành công | 53 | 763 | 1108 | ✅ 0 | 0 | 2122 ms |
| **STUDENT** | ✅ Thành công | 80 | 993 | 3598 | ✅ 0 | 0 | 5681 ms |
| **TEACHER** | ✅ Thành công | 80 | 13100 | 6812 | ✅ 0 | 0 | 20523 ms |
| **MANAGER** | ✅ Thành công | 80 | 1883 | 3178 | ✅ 0 | 0 | 6528 ms |
| **ADMIN** | ✅ Thành công | 80 | 2701 | 4937 | ✅ 0 | 0 | 5351 ms |

> [!TIP]
> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.
