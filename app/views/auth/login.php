<?php
/**
 * views/auth/login.php
 */
?>

<div class="row w-100 mx-0 align-items-stretch justify-content-center h-100">
    <!-- Cột giữa (Login Form) -->
    <div class="col-12 col-md-8 col-lg-5 col-xl-4 px-2 d-flex align-items-center">
        <div class="card main-card border-0 shadow-lg w-100" style="min-height: 480px; border-radius: 12px;">
            <div class="card-body p-4 d-flex flex-column justify-content-center">
                <div class="w-100 mx-auto" style="max-width: 450px;">
                    <div class="mb-3">
                        <?= flashMessage() ?>
                    </div>

                    <div class="text-center mb-4">
                        <h1 class="fw-bolder text-dark mb-3" style="font-size: 1.8rem; letter-spacing: -1px;">
                            Đăng nhập tài khoản
                        </h1>
                        <p class="text-secondary fw-medium">
                            Hệ thống quản lý, hỗ trợ đào tạo - <?= e(APP_NAME) ?>.
                        </p>
                    </div>

                    <form action="<?= url('auth/login') ?>" method="POST" id="loginForm" novalidate>
                        <?= csrfField() ?>

                        <!-- Email -->
                        <div class="mb-4">
                            <label for="email" class="form-label fw-bold px-2 mb-2" style="font-size:0.9rem;">
                                Email truy cập
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="<?= old('email') ?>"
                                class="form-control form-control-custom shadow-sm"
                                placeholder="Điền email đã được hệ thống cấp"
                                autocomplete="email"
                                required
                                <?= old('email') ? '' : 'autofocus' ?>
                            >
                        </div>

                        <!-- Mật khẩu -->
                        <div class="mb-4">
                            <label for="password" class="form-label fw-bold px-2 mb-2" style="font-size:0.9rem;">
                                Mật khẩu
                            </label>
                            <div class="position-relative">
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="form-control form-control-custom shadow-sm pe-5"
                                    placeholder="••••••••"
                                    autocomplete="current-password"
                                    required
                                    <?= old('email') ? 'autofocus' : '' ?>
                                >
                                <button type="button"
                                        id="togglePassword"
                                        class="btn btn-link position-absolute top-50 end-0 translate-middle-y me-1 text-muted p-2 border-0"
                                        style="z-index:10;"
                                        aria-label="Hiện/ẩn mật khẩu">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Nút đăng nhập -->
                        <button type="submit"
                                id="loginBtn"
                                class="btn btn-primary-custom lumina-gradient text-white btn-custom w-100 py-2 mt-2 shadow border-0"
                                style="font-size: 1.05rem;">
                            <span id="btnText">Đăng nhập</span>
                            <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                        </button>

                        <!-- Link quên mật khẩu -->
                        <div class="text-center mt-3">
                            <button type="button" class="btn btn-link text-primary text-decoration-none fw-medium p-0 m-0" style="font-size: 0.9rem;" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">
                                <i class="fas fa-key me-1"></i>Quên mật khẩu?
                            </button>
                        </div>
                        <div class="text-center mt-2">
                            <a href="<?= url('course-registration') ?>" class="btn btn-link text-primary text-decoration-none fw-bold p-0" style="font-size:0.9rem;">
                                Đăng ký học ngay
                            </a>
                        </div>
                    </form>

                    <!-- Divider -->
                    <div class="position-relative my-4 text-center">
                        <hr class="text-secondary opacity-25">
                        <span class="position-absolute top-50 start-50 translate-middle px-4 bg-white text-secondary fw-medium"
                              style="font-size: 0.9rem;">
                            <i class="fas fa-shield-halved me-1"></i> Website nội bộ
                        </span>
                    </div>

                    <!-- Ghi chú cuối -->
                    <p class="text-center text-secondary fw-medium lh-base mb-0" style="font-size:0.9rem;">
                        Vui lòng liên hệ <strong>Quản lý / Admin</strong> nếu bạn chưa có tài khoản.
                    </p>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
(function () {
    // Toggle hiện/ẩn mật khẩu
    const toggleBtn = document.getElementById('togglePassword');
    const pwInput   = document.getElementById('password');
    const eyeIcon   = document.getElementById('eyeIcon');

    toggleBtn.addEventListener('click', function () {
        const isHidden = pwInput.type === 'password';
        pwInput.type = isHidden ? 'text' : 'password';
        eyeIcon.classList.toggle('fa-eye',       !isHidden);
        eyeIcon.classList.toggle('fa-eye-slash',  isHidden);
        pwInput.focus();
    });

    // Spinner khi submit (tránh click nhiều lần)
    document.getElementById('loginForm').addEventListener('submit', function () {
        const btn     = document.getElementById('loginBtn');
        const txt     = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');
        btn.disabled  = true;
        txt.textContent = 'Đang xử lý...';
        spinner.classList.remove('d-none');
    });
})();
</script>

<!-- Modal Quên mật khẩu -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold text-primary" id="forgotPasswordModalLabel"><i class="fas fa-unlock-keyhole me-2"></i>Quên mật khẩu</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
      </div>
      <div class="modal-body">
        <p class="text-secondary small mb-4">Vui lòng nhập địa chỉ email bạn đã đăng ký. Hệ thống sẽ gửi yêu cầu hỗ trợ đến Quản trị viên để giúp bạn khôi phục mật khẩu.</p>
        <form id="forgotPasswordForm">
            <div class="mb-3">
                <label for="forgotEmail" class="form-label fw-medium text-dark small">Địa chỉ Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-white text-muted border-end-0"><i class="fas fa-envelope"></i></span>
                    <input type="email" class="form-control border-start-0" id="forgotEmail" name="email" placeholder="name@example.com" required>
                </div>
            </div>
            <div id="forgotMsg" class="d-none alert mt-3 mb-0" role="alert"></div>
            <div class="text-end mt-4">
                <button type="button" class="btn btn-light me-2 fw-medium" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary-custom fw-medium px-4" id="btnSubmitForgot">
                    <span id="spinnerForgot" class="spinner-border spinner-border-sm me-2 d-none" role="status"></span>
                    Gửi yêu cầu
                </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
    // Xử lý gửi yêu cầu quên mật khẩu (phải đặt SAU modal HTML)
    document.getElementById('forgotPasswordForm').addEventListener('submit', function (e) {
        e.preventDefault();
        
        const email = document.getElementById('forgotEmail').value;
        const btn = document.getElementById('btnSubmitForgot');
        const spinner = document.getElementById('spinnerForgot');
        const msgBox = document.getElementById('forgotMsg');
        
        btn.disabled = true;
        spinner.classList.remove('d-none');
        msgBox.className = 'd-none alert mt-3 mb-0';
        msgBox.innerHTML = '';

        fetch('<?= url('auth/forgot-password-request') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: new URLSearchParams({
                '<?= CSRF_TOKEN_NAME ?>': '<?= $csrf_token ?>',
                'email': email
            })
        })
        .then(async response => {
            const data = await response.json().catch(() => null);
            if (!data) {
                return { success: false, message: 'Máy chủ phản hồi không đúng định dạng JSON.' };
            }
            return data;
        })
        .then(data => {
            msgBox.classList.remove('d-none');
            if (data.success) {
                msgBox.classList.add('alert-success');
                msgBox.innerHTML = '<i class="fas fa-check-circle me-1"></i> ' + data.message;
                document.getElementById('forgotEmail').value = '';
            } else {
                msgBox.classList.add('alert-danger');
                msgBox.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> ' + (data.message || 'Có lỗi xảy ra.');
            }
        })
        .catch(err => {
            msgBox.classList.remove('d-none');
            msgBox.classList.add('alert-danger');
            msgBox.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại đường truyền mạng.';
        })
        .finally(() => {
            btn.disabled = false;
            spinner.classList.add('d-none');
        });
    });
</script>