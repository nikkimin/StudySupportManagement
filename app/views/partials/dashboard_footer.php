<?php
/**
 * Dashboard Footer - Đồng bộ giao diện 3 cột chuẩn nhận diện thương hiệu cho giao diện nội bộ
 * (Admin, Manager, Teacher, Student)
 */
$currentUser = Session::currentUser();
$role = $currentUser['role'] ?? null;

// Lối tắt động theo từng vai trò nội bộ
if ($role === 'student') {
    $dashQuickLinks = [
        ['label' => 'Góc học tập cá nhân', 'url' => url('student/dashboard')],
        ['label' => 'Lịch học cá nhân', 'url' => url('student/schedule')],
        ['label' => 'Bảng điểm & Kết quả', 'url' => url('student/grades')],
        ['label' => 'Luyện đề thi & Bài tập', 'url' => url('student/quizzes')],
        ['label' => 'Kho tài liệu ôn luyện', 'url' => url('tai-lieu')],
    ];
} elseif ($role === 'teacher') {
    $dashQuickLinks = [
        ['label' => 'Bàn làm việc giảng viên', 'url' => url('teacher/dashboard')],
        ['label' => 'Lịch giảng dạy hôm nay', 'url' => url('teacher/schedule')],
        ['label' => 'Lớp học phụ trách', 'url' => url('teacher/classes')],
        ['label' => 'Bài viết chờ chấm', 'url' => url('teacher/quizzes/pending-writing')],
        ['label' => 'Ngân hàng đề thi', 'url' => url('teacher/quizzes')],
    ];
} elseif ($role === 'manager') {
    $dashQuickLinks = [
        ['label' => 'Bàn làm việc Quản lý', 'url' => url('manager/dashboard')],
        ['label' => 'Quản lý học viên', 'url' => url('manager/students')],
        ['label' => 'Báo cáo & Thống kê', 'url' => url('manager/reports')],
        ['label' => 'Phê duyệt thay đổi', 'url' => url('manager/change-requests')],
        ['label' => 'Yêu cầu hỗ trợ', 'url' => url('manager/support')],
    ];
} else { // admin
    $dashQuickLinks = [
        ['label' => 'Bảng điều khiển Admin', 'url' => url('admin/dashboard')],
        ['label' => 'Quản lý người dùng', 'url' => url('admin/users/students')],
        ['label' => 'Quản lý lớp học', 'url' => url('admin/classes')],
        ['label' => 'Báo cáo điều hành', 'url' => url('admin/reports')],
        ['label' => 'Nhật ký hệ thống', 'url' => url('admin/audit-logs')],
    ];
}
?>

<style>
/* ── Unified Dashboard Footer ── */
.dashboard-app-footer {
    background-color: var(--surface-container-low, #F0F3FC);
    border-top: 1px solid var(--outline-variant, rgba(0, 0, 0, 0.08));
    color: var(--on-surface, #0d1c38);
    transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
    font-size: 0.84rem;
}

.dash-footer-brand {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--primary, #16538E);
    letter-spacing: -0.2px;
}

.dash-footer-desc {
    color: var(--outline, #6B7A99);
    line-height: 1.55;
    font-size: 0.8rem;
    max-width: 320px;
}

.dash-footer-heading {
    font-size: 0.78rem;
    font-weight: 800;
    letter-spacing: 0.8px;
    color: var(--primary, #16538E);
    margin-bottom: 0.85rem;
}

.dash-footer-nav li {
    margin-bottom: 0.45rem;
}

.dash-footer-link {
    color: var(--outline, #6B7A99);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.82rem;
    transition: all 0.2s ease;
    display: inline-block;
}

.dash-footer-link:hover {
    color: var(--secondary, #F49819);
    transform: translateX(3px);
}

.dash-contact-item {
    color: var(--outline, #6B7A99);
    line-height: 1.55;
    font-size: 0.82rem;
    margin-bottom: 0.5rem;
}

.dash-contact-item strong {
    color: var(--on-surface, #0d1c38);
    font-weight: 600;
}

.dash-contact-item a {
    color: var(--outline, #6B7A99);
    text-decoration: none;
    transition: color 0.2s;
}

.dash-contact-item a:hover {
    color: var(--secondary, #F49819);
    text-decoration: underline;
}

/* Circular Social / Action Buttons */
.dash-social-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--surface-container-lowest, #ffffff);
    border: 1.5px solid var(--outline-variant, rgba(0, 0, 0, 0.12));
    color: var(--primary, #16538E);
    text-decoration: none;
    transition: all 0.2s ease;
    font-size: 0.88rem;
}

.dash-social-btn:hover {
    background: var(--primary, #16538E);
    border-color: var(--primary, #16538E);
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 3px 10px rgba(22, 83, 142, 0.2);
}

.dash-substrip {
    border-top: 1px solid var(--outline-variant, rgba(0, 0, 0, 0.08));
    color: var(--outline, #6B7A99);
    font-size: 0.76rem;
}

.dash-substrip a {
    color: var(--outline, #6B7A99);
    text-decoration: none;
    transition: color 0.2s;
}

.dash-substrip a:hover {
    color: var(--secondary, #F49819);
}

.dash-status-dot {
    width: 7px;
    height: 7px;
    background-color: #22c55e;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 2px rgba(34, 197, 94, 0.2);
}

/* Dark Mode Overrides */
[data-theme="dark"] .dashboard-app-footer {
    background-color: var(--surface-container-low, #0a1324) !important;
    border-color: var(--outline-variant, #243450) !important;
    color: var(--on-surface, #E2EAFF) !important;
}
[data-theme="dark"] .dash-footer-brand,
[data-theme="dark"] .dash-footer-heading {
    color: var(--primary, #7BAEE8) !important;
}
[data-theme="dark"] .dash-footer-desc,
[data-theme="dark"] .dash-footer-link,
[data-theme="dark"] .dash-contact-item,
[data-theme="dark"] .dash-contact-item a,
[data-theme="dark"] .dash-substrip,
[data-theme="dark"] .dash-substrip a {
    color: var(--outline, #A4B8D8) !important;
}
[data-theme="dark"] .dash-contact-item strong {
    color: var(--on-surface, #E2EAFF) !important;
}
[data-theme="dark"] .dash-social-btn {
    background: var(--surface-container, #101d34) !important;
    border-color: var(--outline-variant, #243450) !important;
    color: var(--primary, #7BAEE8) !important;
}
[data-theme="dark"] .dash-social-btn:hover {
    background: var(--primary, #7BAEE8) !important;
    border-color: var(--primary, #7BAEE8) !important;
    color: #0d1c38 !important;
}
[data-theme="dark"] .dash-footer-link:hover {
    color: var(--secondary, #F6A83E) !important;
}
</style>

<footer class="dashboard-app-footer pt-4 pb-3 px-3 px-md-4 mt-auto">
    <div class="container-fluid px-0">
        <!-- 3 Cột Chính Chuẩn Theo Mẫu Tham Khảo -->
        <div class="row g-3 g-lg-4 justify-content-between mb-3">
            
            <!-- CỘT 1: THƯƠNG HIỆU & HỖ TRỢ NHANH -->
            <div class="col-12 col-md-5 col-lg-4">
                <div class="mb-2">
                    <img src="<?= url('default_images/logo.svg') ?>" alt="IELTS LOGIN" style="max-height: 38px; width: auto;">
                </div>
                <p class="dash-footer-desc mb-3">
                    Hệ thống quản lý và hỗ trợ học tập IELTS Login – Unlock your success
                </p>
                <!-- Hàng nút icon tròn (Action Buttons) -->
                <div class="d-flex align-items-center gap-2">
                    <a href="mailto:IELTSloginhaiphong@gmail.com" class="dash-social-btn" title="Gửi Email hỗ trợ" aria-label="Email">
                        <i class="fa-regular fa-envelope"></i>
                    </a>
                    <a href="https://www.facebook.com/ilv.education" target="_blank" rel="noopener noreferrer" class="dash-social-btn" title="Theo dõi Fanpage Facebook ILV Education" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://zalo.me/0358648258" target="_blank" rel="noopener noreferrer" class="dash-social-btn" title="Nhắn tin Zalo tư vấn (0358 648 258)" aria-label="Zalo">
                        <i class="fa-solid fa-comment-dots"></i>
                    </a>
                    <a href="tel:0358648258" class="dash-social-btn" title="Hotline hỗ trợ kỹ thuật" aria-label="Hotline">
                        <i class="fa-solid fa-phone"></i>
                    </a>
                </div>
            </div>

            <!-- CỘT 2: LỐI TẮT THEO VAI TRÒ NỘI BỘ -->
            <div class="col-6 col-md-3 col-lg-3">
                <h6 class="dash-footer-heading text-uppercase">LỐI TẮT</h6>
                <ul class="list-unstyled dash-footer-nav mb-0">
                    <?php foreach ($dashQuickLinks as $lnk): ?>
                        <li>
                            <a href="<?= $lnk['url'] ?>" class="dash-footer-link">
                                <?= e($lnk['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- CỘT 3: LIÊN HỆ & THÔNG TIN HỖ TRỢ -->
            <div class="col-12 col-md-4 col-lg-4">
                <h6 class="dash-footer-heading text-uppercase">LIÊN HỆ</h6>
                <div class="dash-contact-item">
                    <strong>Trụ sở:</strong> 92 Nguyễn Đức Cảnh, P. An Biên, Q. Lê Chân, Hải Phòng
                </div>
                <div class="dash-contact-item">
                    <strong>Hotline:</strong> <a href="tel:0358648258">0358 648 258</a> &bull; <a href="tel:0934247374">0934 247 374</a>
                </div>
                <div class="dash-contact-item">
                    <strong>Email:</strong> <a href="mailto:IELTSloginhaiphong@gmail.com">IELTSloginhaiphong@gmail.com</a>
                </div>
                <div class="dash-contact-item small text-muted">
                    <span>Thời gian hỗ trợ học vụ: 08:00 – 21:30</span>
                </div>
            </div>

        </div>

        <!-- DẢI CHÂN TRANG PHỤ (SUB-FOOTER STRIP) -->
        <div class="dash-substrip pt-2.5 mt-3 d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
            <div>
                &copy; <?= date('Y') ?> <strong><?= e(APP_NAME) ?></strong>. Tất cả quyền được bảo lưu.
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="dash-status-dot"></span>
                <span style="font-size: 0.74rem; font-weight: 500;">Hệ thống ổn định &bull; v2.5</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <a href="<?= url('tin-tuc') ?>">Tin tức</a>
                <span>&bull;</span>
                <a href="<?= url('tai-lieu') ?>">Tài liệu</a>
                <span>&bull;</span>
                <a href="<?= url('support/requests') ?>">Hỗ trợ</a>
            </div>
        </div>
    </div>
</footer>
