# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm

- **Thời gian thực hiện**: `2026-09-01 14:49:30`
- **Mục tiêu**: `http://localhost/EnglishDoAn`
- **Tổng thời gian chạy**: `18.1 giây`
- **Tổng trang đã quét**: `353` trang
- **Tổng nút bấm đã kiểm thử**: `6355` nút
- **Tổng liên kết đã quét**: `10400` liên kết
- **Tổng lỗi phát hiện**: `✅ 0 lỗi (100% PASS)`

## 📋 Bảng Tổng Hợp Theo Phân Quyền

| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| **GUEST** | ✅ Thành công | 33 | 324 | 569 | ✅ 0 | 0 | 1022 ms |
| **STUDENT** | ✅ Thành công | 80 | 818 | 2071 | ✅ 0 | ⚠️ 1 | 3950 ms |
| **TEACHER** | ✅ Thành công | 80 | 3244 | 2535 | ✅ 0 | ⚠️ 2 | 5166 ms |
| **MANAGER** | ✅ Thành công | 80 | 794 | 1876 | ✅ 0 | ⚠️ 48 | 4079 ms |
| **ADMIN** | ✅ Thành công | 80 | 1175 | 3349 | ✅ 0 | 0 | 3881 ms |

> [!TIP]
> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.
