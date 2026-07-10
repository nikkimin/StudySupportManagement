<?php
/**
 * views/auth/login.php
 */
?>

<div class="row w-100 mx-0 align-items-stretch justify-content-center h-100">
    <!-- Cột trái (Billboard Trái) -->
    <div class="col-lg-3 d-none d-lg-flex align-items-center justify-content-center px-4">
        <?php if (!empty($leftBillboards)): ?>
            <div id="leftBillboardCarousel" class="carousel slide shadow-lg rounded overflow-hidden w-100" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($leftBillboards as $index => $bb): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="<?= get_image($bb['image_path']) ?>" class="d-block w-100 rounded" alt="<?= e($bb['title']) ?>" style="height: 580px; object-fit: cover;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Cột giữa (Login Form) -->
    <div class="col-12 col-md-8 col-lg-5 col-xl-4 px-2 d-flex align-items-center">
        <div class="card main-card border-0 shadow-lg w-100" style="min-height: 480px; border-radius: 12px;">
            <div class="card-body p-4 d-flex flex-column justify-content-center">
                <div class="w-100 mx-auto" style="max-width: 450px;">
                    <div class="mb-3">
                        <?= flashMessage() ?>
                    </div>

                    <div class="text-center text-lg-start mb-4">
                        <h1 class="fw-bolder text-dark mb-3" style="font-size: 1.8rem; letter-spacing: -1px;">
                            Chào mừng trở lại
                        </h1>
                        <p class="text-secondary fw-medium">
                            Hệ thống quản lý học tập giảng dạy - <?= e(APP_NAME) ?>.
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
                            <div class="d-flex justify-content-between align-items-center mb-2 px-2">
                                <label for="password" class="form-label fw-bold mb-0" style="font-size:0.9rem;">
                                    Mật khẩu
                                </label>
                                <a href="<?= url('auth/forgot') ?>"
                                   class="text-primary-custom text-decoration-none fw-bold"
                                   style="font-size:0.85rem; transition: color 0.2s;">
                                    Quên mật khẩu?
                                </a>
                            </div>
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

                        <!-- Ghi nhớ đăng nhập -->
                        <div class="form-check mb-4 px-1 ms-4 mt-3">
                            <input id="remember-me" name="remember" type="checkbox"
                                   class="form-check-input" style="border-color: #c6c9b6;">
                            <label for="remember-me"
                                   class="form-check-label text-secondary fw-medium"
                                   style="font-size:0.9rem; padding-top:2px; cursor:pointer;">
                                Ghi nhớ đăng nhập (30 ngày)
                            </label>
                        </div>

                        <!-- Nút đăng nhập -->
                        <button type="submit"
                                id="loginBtn"
                                class="btn btn-primary-custom lumina-gradient text-white btn-custom w-100 py-2 mt-2 shadow border-0"
                                style="font-size: 1.05rem;">
                            <span id="btnText">Xác nhận Đăng nhập</span>
                            <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="position-relative my-4 text-center">
                        <hr class="text-secondary opacity-25">
                        <span class="position-absolute top-50 start-50 translate-middle px-4 bg-white text-secondary fw-medium"
                              style="font-size: 0.9rem;">
                            <i class="fas fa-shield-halved me-1"></i> Quyền truy cập nội bộ
                        </span>
                    </div>

                    <!-- Ghi chú cuối -->
                    <p class="text-center text-secondary fw-medium lh-base mb-0" style="font-size:0.9rem;">
                        Bạn không thể đăng ký tự do, trừ khi bạn là giáo viên hoặc admin, vui lòng liên hệ <strong>Quản lý / Admin</strong> để được cấp tài khoản.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Cột phải (Billboard Phải) -->
    <div class="col-lg-3 d-none d-lg-flex align-items-center justify-content-center px-4">
        <?php if (!empty($rightBillboards)): ?>
            <div id="rightBillboardCarousel" class="carousel slide shadow-lg rounded overflow-hidden w-100" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <?php foreach ($rightBillboards as $index => $bb): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <img src="<?= get_image($bb['image_path']) ?>" class="d-block w-100 rounded" alt="<?= e($bb['title']) ?>" style="height: 580px; object-fit: cover;">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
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