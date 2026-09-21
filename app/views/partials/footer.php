<?php
// Đảm bảo luôn có CSRF token hợp lệ cho các modal (đăng nhập / đăng ký học)
if (empty($_SESSION[CSRF_TOKEN_NAME])) {
    Session::generateCsrf();
}
$footerCsrfToken = $_SESSION[CSRF_TOKEN_NAME];

$footerIsLoggedIn = Session::isLoggedIn();

// Danh sách khóa học cho modal Đăng ký (chỉ cần khi hiển thị cho khách chưa đăng nhập)
if (!$footerIsLoggedIn && empty($footerCourses)) {
    if (!empty($courses) && is_array($courses)) {
        $footerCourses = $courses;
    } else {
        try {
            require_once BASE_PATH . '/app/models/CourseModel.php';
            $footerCourses = (new CourseModel())->getRoadmap();
        } catch (\Throwable $e) {
            $footerCourses = [];
        }
    }
}
?>
<?php
$currentUser = Session::currentUser();
$role = $currentUser['role'] ?? null;

// Lối tắt động theo phân quyền người dùng
if (!$footerIsLoggedIn) {
    $footerLinks = [
        ['label' => 'Khóa học IELTS', 'url' => url('courses')],
        ['label' => 'Lộ trình đào tạo', 'url' => url('lo-trinh')],
        ['label' => 'Tài liệu & Đề thi thử', 'url' => url('tai-lieu')],
        ['label' => 'Đội ngũ giảng viên', 'url' => url('giao-vien')],
        ['label' => 'Tin tức & Thông báo', 'url' => url('tin-tuc')],
    ];
} elseif ($role === 'student') {
    $footerLinks = [
        ['label' => 'Góc học tập cá nhân', 'url' => url('student/dashboard')],
        ['label' => 'Lịch học cá nhân', 'url' => url('student/schedule')],
        ['label' => 'Bảng điểm & Kết quả', 'url' => url('student/grades')],
        ['label' => 'Luyện đề & Bài tập', 'url' => url('student/quizzes')],
        ['label' => 'Kho tài liệu học tập', 'url' => url('tai-lieu')],
    ];
} elseif ($role === 'teacher') {
    $footerLinks = [
        ['label' => 'Bàn làm việc giảng viên', 'url' => url('teacher/dashboard')],
        ['label' => 'Lịch giảng dạy', 'url' => url('teacher/schedule')],
        ['label' => 'Lớp học phụ trách', 'url' => url('teacher/classes')],
        ['label' => 'Bài viết chờ chấm', 'url' => url('teacher/quizzes/pending-writing')],
        ['label' => 'Ngân hàng đề thi', 'url' => url('teacher/quizzes')],
    ];
} elseif ($role === 'manager') {
    $footerLinks = [
        ['label' => 'Bàn làm việc Quản lý', 'url' => url('manager/dashboard')],
        ['label' => 'Quản lý học viên', 'url' => url('manager/students')],
        ['label' => 'Báo cáo & Thống kê', 'url' => url('manager/reports')],
        ['label' => 'Phê duyệt thay đổi', 'url' => url('manager/change-requests')],
        ['label' => 'Yêu cầu hỗ trợ', 'url' => url('manager/support')],
    ];
} else { // admin
    $footerLinks = [
        ['label' => 'Bảng điều khiển Admin', 'url' => url('admin/dashboard')],
        ['label' => 'Quản lý học viên', 'url' => url('admin/users/students')],
        ['label' => 'Quản lý lớp học', 'url' => url('admin/classes')],
        ['label' => 'Báo cáo điều hành', 'url' => url('admin/reports')],
        ['label' => 'Nhật ký hệ thống', 'url' => url('admin/audit-logs')],
    ];
}
?>

<style>
/* ── Clean & Minimalist Footer ── */
.app-footer {
    background-color: var(--surface-container-low, #F0F3FC);
    border-top: 1px solid var(--outline-variant, rgba(0, 0, 0, 0.08));
    color: var(--on-surface, #0d1c38);
    transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
    font-size: 0.88rem;
}

.footer-desc {
    color: var(--outline, #6B7A99);
    line-height: 1.6;
    font-size: 0.85rem;
    max-width: 320px;
}

.footer-heading {
    font-size: 0.8rem;
    font-weight: 700;
    letter-spacing: 0.8px;
    color: var(--primary, #16538E);
    margin-bottom: 1rem;
}

.footer-nav-list li {
    margin-bottom: 0.55rem;
}

.footer-nav-link {
    color: var(--outline, #6B7A99);
    text-decoration: none;
    font-weight: 500;
    font-size: 0.85rem;
    transition: all 0.2s ease;
    display: inline-block;
}

.footer-nav-link:hover {
    color: var(--secondary, #F49819);
    transform: translateX(3px);
}

.footer-contact-item {
    color: var(--outline, #6B7A99);
    line-height: 1.6;
    font-size: 0.85rem;
    margin-bottom: 0.55rem;
}

.footer-contact-item strong {
    color: var(--on-surface, #0d1c38);
    font-weight: 600;
}

.footer-contact-item a {
    color: var(--outline, #6B7A99);
    text-decoration: none;
    transition: color 0.2s;
}

.footer-contact-item a:hover {
    color: var(--secondary, #F49819);
    text-decoration: underline;
}

/* Circular Social Buttons */
.footer-social-btn {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: var(--surface-container-lowest, #ffffff);
    border: 1px solid var(--outline-variant, rgba(0, 0, 0, 0.12));
    color: var(--primary, #16538E);
    text-decoration: none;
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    font-size: 0.88rem;
}

.footer-social-btn:hover {
    background: var(--primary, #16538E);
    border-color: var(--primary, #16538E);
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(22, 83, 142, 0.2);
}

/* ── Floating Contact & Back-to-Top Widget ── */
.floating-action-bar {
    position: fixed;
    right: 20px;
    bottom: 24px;
    z-index: 1040;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
}

.floating-btn {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    border: none;
    cursor: pointer;
    font-size: 1.1rem;
}

.floating-btn:hover {
    transform: scale(1.08) translateY(-2px);
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2);
}

.floating-btn-zalo {
    background: #0068FF;
    color: #ffffff !important;
}

.floating-btn-hotline {
    background: linear-gradient(135deg, #F49819 0%, #e65c00 100%);
    color: #ffffff !important;
}

.floating-btn-backtotop {
    background: var(--surface-container-lowest, #ffffff);
    color: var(--primary, #16538E) !important;
    border: 1px solid var(--outline-variant, rgba(0, 0, 0, 0.12));
    opacity: 0;
    visibility: hidden;
    transform: translateY(10px);
}

.floating-btn-backtotop.show {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
}

.floating-btn-backtotop:hover {
    background: var(--primary, #16538E);
    color: #ffffff !important;
    border-color: var(--primary, #16538E);
}

/* Dark Mode Overrides */
[data-theme="dark"] .app-footer {
    background-color: var(--surface-container-low, #0a1324) !important;
    border-color: var(--outline-variant, #243450) !important;
    color: var(--on-surface, #E2EAFF) !important;
}
[data-theme="dark"] .footer-heading {
    color: var(--primary, #7BAEE8) !important;
}
[data-theme="dark"] .footer-desc,
[data-theme="dark"] .footer-nav-link,
[data-theme="dark"] .footer-contact-item,
[data-theme="dark"] .footer-contact-item a {
    color: var(--outline, #A4B8D8) !important;
}
[data-theme="dark"] .footer-contact-item strong {
    color: var(--on-surface, #E2EAFF) !important;
}
[data-theme="dark"] .footer-social-btn {
    background: var(--surface-container, #101d34) !important;
    border-color: var(--outline-variant, #243450) !important;
    color: var(--primary, #7BAEE8) !important;
}
[data-theme="dark"] .footer-social-btn:hover {
    background: var(--primary, #7BAEE8) !important;
    border-color: var(--primary, #7BAEE8) !important;
    color: #0d1c38 !important;
}
[data-theme="dark"] .footer-nav-link:hover {
    color: var(--secondary, #F6A83E) !important;
}
[data-theme="dark"] .floating-btn-backtotop {
    background: var(--surface-container, #101d34) !important;
    border-color: var(--outline-variant, #243450) !important;
    color: #7BAEE8 !important;
}
[data-theme="dark"] .floating-btn-backtotop:hover {
    background: #7BAEE8 !important;
    color: #0d1c38 !important;
}
</style>

<footer class="app-footer py-4">
    <div class="container">
        <div class="row g-4 justify-content-between align-items-start">
            
            <!-- CỘT 1: THƯƠNG HIỆU & MẠNG XÃ HỘI -->
            <div class="col-12 col-md-5 col-lg-4">
                <div class="mb-2">
                    <a href="<?= url() ?>" class="text-decoration-none d-inline-block">
                        <img src="<?= url('default_images/logo.svg') ?>" alt="IELTS LOGIN" style="max-height: 42px; width: auto;">
                    </a>
                </div>
                <p class="footer-desc mb-3">
                    Hệ thống quản lý và hỗ trợ học tập IELTS Login – Unlock your success.
                </p>
                <!-- Nút mạng xã hội tròn nhỏ gọn -->
                <div class="d-flex align-items-center gap-2 mb-3">
                    <a href="https://www.facebook.com/ilv.education" target="_blank" rel="noopener noreferrer" class="footer-social-btn" title="Fanpage Facebook ILV Education" aria-label="Facebook">
                        <i class="fa-brands fa-facebook-f"></i>
                    </a>
                    <a href="https://zalo.me/0358648258" target="_blank" rel="noopener noreferrer" class="footer-social-btn" title="Nhắn tin Zalo (0358 648 258)" aria-label="Zalo">
                        <i class="fa-solid fa-comment-dots"></i>
                    </a>
                    <a href="tel:0358648258" class="footer-social-btn" title="Hotline: 0358 648 258" aria-label="Hotline">
                        <i class="fa-solid fa-phone"></i>
                    </a>
                    <a href="mailto:IELTSloginhaiphong@gmail.com" class="footer-social-btn" title="Email: IELTSloginhaiphong@gmail.com" aria-label="Email">
                        <i class="fa-regular fa-envelope"></i>
                    </a>
                </div>
                <div class="small text-muted" style="font-size: 0.78rem;">
                    &copy; <?= date('Y') ?> <strong><?= e(APP_NAME) ?></strong>. Tất cả quyền được bảo lưu.
                </div>
            </div>

            <!-- CỘT 2: KHÁM PHÁ / LỐI TẮT -->
            <div class="col-6 col-md-3 col-lg-3">
                <h6 class="footer-heading text-uppercase"><?= $footerIsLoggedIn ? 'LỐI TẮT' : 'KHÁM PHÁ' ?></h6>
                <ul class="list-unstyled footer-nav-list mb-0">
                    <?php foreach ($footerLinks as $lnk): ?>
                        <li>
                            <a href="<?= $lnk['url'] ?>" class="footer-nav-link">
                                <?= e($lnk['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                    <?php if (!$footerIsLoggedIn): ?>
                        <li>
                            <a href="#" class="footer-nav-link text-primary fw-semibold" data-bs-toggle="modal" data-bs-target="#registerModal">
                                + Đăng ký tư vấn học
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>

            <!-- CỘT 3: LIÊN HỆ -->
            <div class="col-12 col-md-4 col-lg-4">
                <h6 class="footer-heading text-uppercase">LIÊN HỆ</h6>
                <div class="footer-contact-item">
                    <strong>Trụ sở:</strong> 92 Nguyễn Đức Cảnh, P. An Biên, Q. Lê Chân, Hải Phòng
                </div>
                <div class="footer-contact-item">
                    <strong>Hotline:</strong> <a href="tel:0358648258">0358 648 258</a> &bull; <a href="tel:0934247374">0934 247 374</a>
                </div>
                <div class="footer-contact-item">
                    <strong>Email:</strong> <a href="mailto:IELTSloginhaiphong@gmail.com">IELTSloginhaiphong@gmail.com</a>
                </div>
                <div class="footer-contact-item small text-muted">
                    <span>Giờ làm việc: 08:00 – 21:30 (Thứ 2 – CN)</span>
                </div>
            </div>

        </div>
    </div>
</footer>

<!-- ============================================================ -->
<!-- WIDGET NÚT NỔI LIÊN HỆ & CUỘN TRANG (FLOATING ACTION BUTTONS) -->
<!-- ============================================================ -->
<div class="floating-action-bar" id="footerFloatingBar">
    <!-- Nút Cuộn Lên Đầu Trang -->
    <button type="button" class="floating-btn floating-btn-backtotop" id="btnBackToTop" title="Cuộn lên đầu trang" aria-label="Lên đầu trang">
        <i class="fa-solid fa-arrow-up"></i>
    </button>
    <!-- Nút Chat Zalo -->
    <a href="https://zalo.me/0358648258" target="_blank" rel="noopener noreferrer" class="floating-btn floating-btn-zalo" title="Nhắn tin Zalo tư vấn" aria-label="Zalo">
        <i class="fa-solid fa-comment-dots"></i>
    </a>
    <!-- Nút Gọi Hotline -->
    <a href="tel:0358648258" class="floating-btn floating-btn-hotline" title="Gọi Hotline: 0358 648 258" aria-label="Hotline">
        <i class="fa-solid fa-phone"></i>
    </a>
</div>

<?php if (!$footerIsLoggedIn): ?>
<!-- ============================================================ -->
<!-- MODAL ĐĂNG NHẬP -->
<!-- ============================================================ -->
<div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold text-primary-custom" id="loginModalLabel">Đăng nhập tài khoản</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body pt-2">
        <p class="text-secondary small mb-4">Hệ thống quản lý, hỗ trợ đào tạo - <?= e(APP_NAME) ?>.</p>

        <form action="<?= url('auth/login') ?>" method="POST" id="modalLoginForm" novalidate>
            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= e($footerCsrfToken) ?>">

            <div class="mb-3">
                <label for="modalLoginEmail" class="form-label fw-bold">Email truy cập</label>
                <input id="modalLoginEmail" name="email" type="email" class="form-control form-control-custom"
                       placeholder="Điền email đã được hệ thống cấp" autocomplete="email" required>
            </div>

            <div class="mb-3">
                <label for="modalLoginPassword" class="form-label fw-bold">Mật khẩu</label>
                <div class="position-relative">
                    <input id="modalLoginPassword" name="password" type="password" class="form-control form-control-custom pe-5"
                           placeholder="••••••••" autocomplete="current-password" required>
                    <button type="button" id="modalTogglePassword"
                            class="btn btn-link position-absolute top-50 end-0 translate-middle-y me-1 text-muted p-2 border-0"
                            style="z-index:10;" aria-label="Hiện/ẩn mật khẩu">
                        <i class="fas fa-eye" id="modalEyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary-custom lumina-gradient text-white btn-custom w-100 py-2 mt-2 shadow border-0" style="font-size:1.05rem;">
                Đăng nhập
            </button>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <button type="button" class="btn btn-link text-primary text-decoration-none fw-bold p-0" style="font-size:0.9rem;"
                        data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#registerModal">
                    Đăng ký học ngay
                </button>
                <button type="button" class="btn btn-link text-primary text-decoration-none fw-medium p-0 m-0" style="font-size:0.9rem;"
                        data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#footerForgotPasswordModal">
                    Quên mật khẩu?
                </button>
            </div>
        </form>

        <p class="text-center text-secondary small mt-4 mb-0">
            Vui lòng liên hệ <strong>Quản lý / Admin</strong> nếu bạn chưa có tài khoản.
        </p>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================ -->
<!-- MODAL HƯỚNG DẪN QUÊN MẬT KHẨU -->
<!-- ============================================================ -->
<div class="modal fade" id="footerForgotPasswordModal" tabindex="-1" aria-labelledby="footerForgotPasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow-lg" style="border-radius:18px;">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold text-primary-custom" id="footerForgotPasswordModalLabel">
            <i class="fas fa-unlock-keyhole me-2"></i>Quên mật khẩu
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body pt-2">
        <div class="alert alert-info border-0 rounded-3 small mb-3">
            <i class="fas fa-shield-halved me-1"></i>
            Tài khoản học viên và giảng viên được cấp và quản lý trực tiếp bởi <strong>Phòng Đào tạo / Học vụ</strong> nhằm bảo mật kết quả học tập.
        </div>
        <p class="text-secondary small mb-3">
            Nếu quên mật khẩu hoặc chưa được cấp lại tài khoản, bạn vui lòng liên hệ ngay với trung tâm qua các kênh sau để được hỗ trợ cấp lại ngay:
        </p>

        <div class="d-flex flex-column gap-2 mb-3">
            <a href="tel:0358648258" class="btn btn-outline-warning text-dark fw-bold text-start p-2.5 rounded-3 d-flex align-items-center gap-3">
                <span class="d-inline-flex align-items-center justify-content-center bg-warning text-dark rounded-circle" style="width:36px;height:36px;">
                    <i class="fas fa-phone"></i>
                </span>
                <div>
                    <div class="small fw-bold">Hotline Học vụ & Đào tạo</div>
                    <div class="fs-6 fw-bold text-primary-custom">0358 648 258</div>
                </div>
            </a>
            <a href="https://zalo.me/0358648258" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary fw-bold text-start p-2.5 rounded-3 d-flex align-items-center gap-3">
                <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle" style="width:36px;height:36px;">
                    <i class="fas fa-comment-dots"></i>
                </span>
                <div>
                    <div class="small fw-bold">Nhắn tin Zalo hỗ trợ trực tiếp</div>
                    <div class="small text-secondary">Zalo OA: 0358 648 258 (Trực tuyến 08:00 - 21:00)</div>
                </div>
            </a>
        </div>

        <div class="p-3 bg-light rounded-3 text-secondary small">
            <i class="fas fa-envelope me-1 text-primary"></i>Email hỗ trợ kỹ thuật: <strong>IELTSloginhaiphong@gmail.com</strong>
        </div>
      </div>
      <div class="modal-footer border-top-0 pt-0">
        <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal">Đóng</button>
        <button type="button" class="btn btn-primary-custom fw-medium px-4" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#loginModal">
            Quay lại Đăng nhập
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ============================================================ -->
<!-- MODAL ĐĂNG KÝ HỌC -->
<!-- ============================================================ -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold text-primary-custom" id="registerModalLabel">Đăng ký học</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <form action="<?= url('course-registration/submit') ?>" method="POST" id="modalRegisterForm">
        <div class="modal-body pt-2">
            <p class="text-secondary small mb-4">Gửi thông tin để trung tâm tư vấn và xếp lớp phù hợp. Chúng tôi sẽ liên hệ lại sớm nhất.</p>
            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= e($footerCsrfToken) ?>">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-medium">Họ và tên <span class="text-danger">*</span></label>
                    <input class="form-control form-control-custom" name="name" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Email <span class="text-danger">*</span></label>
                    <input class="form-control form-control-custom" type="email" name="email" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Số điện thoại <span class="text-danger">*</span></label>
                    <input class="form-control form-control-custom" name="phone" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Khóa học quan tâm <span class="text-danger">*</span></label>
                    <select class="form-select form-control-custom" name="course_id" id="modalRegisterCourse" required>
                        <option value="">-- Chọn khóa học --</option>
                        <?php foreach ($footerCourses as $fc): ?>
                            <option value="<?= (int)$fc['id'] ?>"><?= e($fc['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-medium">Ca học mong muốn</label>
                    <select class="form-select form-control-custom" name="requested_schedule">
                        <option value="">Không cố định</option>
                        <option value="Sáng">Sáng</option>
                        <option value="Chiều">Chiều</option>
                        <option value="Tối">Tối</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-medium">Ghi chú / mục tiêu học</label>
                    <textarea class="form-control form-control-custom" name="reason" rows="3" style="border-radius:16px;"></textarea>
                </div>
            </div>
        </div>
        <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal">Hủy</button>
            <button type="submit" class="btn btn-primary-custom fw-medium px-4">Gửi yêu cầu</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Toggle hiện/ẩn mật khẩu trong modal đăng nhập
    var toggleBtn = document.getElementById('modalTogglePassword');
    var pwInput   = document.getElementById('modalLoginPassword');
    var eyeIcon   = document.getElementById('modalEyeIcon');
    if (toggleBtn && pwInput && eyeIcon) {
        toggleBtn.addEventListener('click', function () {
            var isHidden = pwInput.type === 'password';
            pwInput.type = isHidden ? 'text' : 'password';
            eyeIcon.classList.toggle('fa-eye', !isHidden);
            eyeIcon.classList.toggle('fa-eye-slash', isHidden);
            pwInput.focus();
        });
    }

    // 2. Tự động mở modal đăng ký nếu URL có query params
    var params = new URLSearchParams(window.location.search);
    var openRegister = params.get('open_register');
    var courseId = params.get('course_id');
    if (courseId) {
        var select = document.getElementById('modalRegisterCourse');
        if (select) select.value = courseId;
    }
    if (openRegister === '1') {
        var modalEl = document.getElementById('registerModal');
        if (modalEl && window.bootstrap) {
            new bootstrap.Modal(modalEl).show();
        }
    }

    // 3. Xử lý nút Cuộn lên đầu trang (Back to Top)
    var btnBackToTop = document.getElementById('btnBackToTop');
    if (btnBackToTop) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 280) {
                btnBackToTop.classList.add('show');
            } else {
                btnBackToTop.classList.remove('show');
            }
        });

        btnBackToTop.addEventListener('click', function () {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
});
</script>
