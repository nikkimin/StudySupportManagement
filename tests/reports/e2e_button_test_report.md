# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm

- **Thời gian thực hiện**: `2026-09-01 14:40:16`
- **Mục tiêu**: `http://localhost/EnglishDoAn`
- **Tổng thời gian chạy**: `18.7 giây`
- **Tổng trang đã quét**: `367` trang
- **Tổng nút bấm đã kiểm thử**: `6578` nút
- **Tổng liên kết đã quét**: `10986` liên kết
- **Tổng lỗi phát hiện**: `✅ 0 lỗi (100% PASS)`

## 📋 Bảng Tổng Hợp Theo Phân Quyền

| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **GUEST** | ✅ Thành công | 47 | 457 | 807 | ✅ 0 | 0 | 1602 ms |
| **STUDENT** | ✅ Thành công | 80 | 809 | 2063 | ✅ 0 | ⚠️ 1 | 4142 ms |
| **TEACHER** | ✅ Thành công | 80 | 3244 | 2542 | ✅ 0 | ⚠️ 2 | 5311 ms |
| **MANAGER** | ✅ Thành công | 80 | 838 | 2137 | ✅ 0 | ⚠️ 48 | 3865 ms |
| **ADMIN** | ✅ Thành công | 80 | 1230 | 3437 | ✅ 0 | 0 | 3775 ms |

> [!TIP]
> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.
