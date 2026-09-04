# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm

- **Thời gian thực hiện**: `2026-09-04 18:14:27`
- **Mục tiêu**: `http://localhost/EnglishDoAn`
- **Tổng thời gian chạy**: `18.99 giây`
- **Tổng trang đã quét**: `357` trang
- **Tổng nút bấm đã kiểm thử**: `6248` nút
- **Tổng liên kết đã quét**: `11100` liên kết
- **Tổng lỗi phát hiện**: `✅ 0 lỗi (100% PASS)`

## 📋 Bảng Tổng Hợp Theo Phân Quyền

| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **GUEST** | ✅ Thành công | 37 | 376 | 638 | ✅ 0 | 0 | 1356 ms |
| **STUDENT** | ✅ Thành công | 80 | 675 | 2050 | ✅ 0 | 0 | 4200 ms |
| **TEACHER** | ✅ Thành công | 80 | 2996 | 2771 | ✅ 0 | 0 | 5364 ms |
| **MANAGER** | ✅ Thành công | 80 | 856 | 1867 | ✅ 0 | 0 | 3843 ms |
| **ADMIN** | ✅ Thành công | 80 | 1345 | 3774 | ✅ 0 | 0 | 4217 ms |

> [!TIP]
> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.
