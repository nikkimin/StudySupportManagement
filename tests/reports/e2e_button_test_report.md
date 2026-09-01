# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm

- **Thời gian thực hiện**: `2026-09-01 13:40:21`
- **Mục tiêu**: `http://localhost/EnglishDoAn`
- **Tổng thời gian chạy**: `38.14 giây`
- **Tổng trang đã quét**: `367` trang
- **Tổng nút bấm đã kiểm thử**: `6415` nút
- **Tổng liên kết đã quét**: `10894` liên kết
- **Tổng lỗi phát hiện**: `✅ 0 lỗi (100% PASS)`

## 📋 Bảng Tổng Hợp Theo Phân Quyền

| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **GUEST** | ✅ Thành công | 47 | 457 | 807 | ✅ 0 | 0 | 2531 ms |
| **STUDENT** | ✅ Thành công | 80 | 825 | 2045 | ✅ 0 | ⚠️ 1 | 7246 ms |
| **TEACHER** | ✅ Thành công | 80 | 3240 | 2465 | ✅ 0 | ⚠️ 2 | 9508 ms |
| **MANAGER** | ✅ Thành công | 80 | 722 | 2205 | ✅ 0 | ⚠️ 48 | 8802 ms |
| **ADMIN** | ✅ Thành công | 80 | 1171 | 3372 | ✅ 0 | 0 | 10029 ms |

> [!TIP]
> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.
