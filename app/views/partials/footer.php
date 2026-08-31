<?php
// Đảm bảo luôn có CSRF token hợp lệ cho các modal (đăng nhập / đăng ký học)
if (empty($_SESSION[CSRF_TOKEN_NAME])) {
    Session::generateCsrf();
}
$footerCsrfToken = $_SESSION[CSRF_TOKEN_NAME];

$footerIsLoggedIn = Session::isLoggedIn();

// Danh sách khóa học cho modal Đăng ký (chỉ cần khi hiển thị cho khách chưa đăng nhập)
if (!$footerIsLoggedIn && !isset($footerCourses)) {
    if (isset($courses) && is_array($courses)) {
        $footerCourses = $courses;
    } else {
        require_once BASE_PATH . '/app/models/CourseModel.php';
        $footerCourses = (new CourseModel())->getActive();
    }
}
?>
<style>
    .bg-footer-custom { background-color: #033366; }
    .footer-custom a { text-decoration: none; color: #fff; }
    .footer-custom a:hover { text-decoration: underline; }
    .footer-title { padding-bottom: 10px; margin-bottom: 15px; font-size: 14px; }
    .footer-links-list li { margin-bottom: 10px; font-size: 14px; }
    .footer-links-list li strong { font-weight: normal; } /* Bỏ in đậm Cơ sở 1,2,3 nếu muốn giống hình, nhưng để lại cho đẹp cũng được */
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; margin-top: 30px; font-size: 14px; }
</style>

<footer class="footer-custom bg-footer-custom py-5 text-white">
    <div class="container">
        <div class="row g-4 justify-content-between">
            <div class="col-12 col-md-5 col-lg-4">
                <div class="mb-4">
                    <a href="<?= url() ?>">
                        <img src="<?= url('default_images/logo.svg') ?>" alt="IELTS LOGIN" class="img-fluid" style="max-height: 60px;">
                    </a>
                </div>
                <h6 class="footer-title text-uppercase fw-bold mb-3">Cơ sở tại Hải Phòng</h6>
                <div class="footer-divider mb-3"></div>
                <ul class="list-unstyled footer-links-list">
                    <li class="mb-2"><strong class="text-orange">Cơ sở 1:</strong> Số 92 Nguyễn Đức Cảnh, phường Lê Chân, Hải Phòng</li>
                    <li class="mb-2"><strong class="text-orange">Cơ sở 2:</strong> Số 59 Trần Thành Ngọ, phường Phù Liễn, Hải Phòng</li>
                    <li class="mb-2"><strong class="text-orange">Cơ sở 3:</strong> Số 205 đường tỉnh 351, phường An Dương, Hải Phòng</li>
                </ul>
            </div>

            <!-- Cột 2: Khóa học IELTS & Danh mục khác -->
            <div class="col-12 col-md-3 col-lg-3">
                <!-- Khóa học IELTS -->
                <div class="mb-4">
                    <h6 class="footer-title text-uppercase fw-bold mb-3">Khóa học IELTS</h6>
                    <div class="footer-divider mb-3"></div>
                    <ul class="list-unstyled footer-links-list">
                        <li><a href="<?= url('courses') ?>">Xem tất cả khóa học</a></li>
                        <li><a href="<?= url('lo-trinh') ?>">Lộ trình học</a></li>
                    </ul>
                </div>
                <!-- Danh mục khác -->
                <div>
                    <h6 class="footer-title text-uppercase fw-bold mb-3">Danh mục khác</h6>
                    <div class="footer-divider mb-3"></div>
                    <ul class="list-unstyled footer-links-list">
                        <li><a href="<?= url('gioi-thieu') ?>">Về <?= e(APP_NAME) ?></a></li>
                        <li><a href="<?= url('giao-vien') ?>">Góc giảng viên</a></li>
                        <li><a href="<?= url('tin-tuc') ?>">Tin tức</a></li>
                        <li><a href="<?= url('tai-lieu') ?>">Tài liệu</a></li>
                        <?php if (!$footerIsLoggedIn): ?>
                            <li><a href="#" data-bs-toggle="modal" data-bs-target="#registerModal">Đăng ký học</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <!-- Cột 3: Thông tin liên hệ -->
            <div class="col-12 col-md-4 col-lg-4">
                <h6 class="footer-title text-uppercase fw-bold mb-3">Thông tin liên hệ</h6>
                <div class="footer-divider mb-3"></div>
                <ul class="list-unstyled footer-links-list">
                    <li class="mb-2">
                        <i class="fa-solid fa-phone me-2 text-orange"></i>
                        <strong>Số điện thoại:</strong>
                        <a href="tel:0358648258" class="text-white text-decoration-none">0358648258</a>
                    </li>
                    <li class="mb-2">
                        <i class="fa-regular fa-envelope me-2 text-orange"></i>
                        <strong>Email:</strong>
                        <a href="mailto:IELTSloginhaiphong@gmail.com" class="text-white text-decoration-none">IELTSloginhaiphong@gmail.com</a>
                    </li>
                </ul>
            </div>

        </div>

    </div>
</footer>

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
                <a href="<?= url('auth/login') ?>" class="btn btn-link text-primary text-decoration-none fw-medium p-0 m-0" style="font-size:0.9rem;">
                    Quên mật khẩu?
                </a>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Toggle hiện/ẩn mật khẩu trong modal đăng nhập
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

    // Nếu URL có ?course_id=xx (từ trang lộ trình / khóa học), mở sẵn modal đăng ký với khóa đã chọn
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
});
</script>
<?php endif; ?>
