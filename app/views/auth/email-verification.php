<?php
/**
 * views/auth/email-verification.php
 * Trang xác minh email để đặt lại mật khẩu
 */
?>

<div class="text-center mb-4">
    <h1 class="fw-bolder text-dark mb-3" style="font-size: 1.8rem; letter-spacing: -1px;">
        <i class="fas fa-envelope text-primary me-2"></i>Xác minh Email
    </h1>
    <p class="text-secondary fw-medium" style="font-size: 0.95rem;">
        Nhập địa chỉ email của bạn để yêu cầu đặt lại mật khẩu
    </p>
</div>

<div class="mb-3">
    <?= flashMessage() ?>
</div>

<form action="<?= url('auth/password-reset') ?>" method="POST" id="emailVerificationForm" novalidate>
    <?= csrfField() ?>

    <!-- Email Input -->
    <div class="mb-4">
        <label for="email" class="form-label fw-bold px-2 mb-2" style="font-size:0.9rem;">
            <i class="fas fa-envelope me-1"></i>Địa chỉ Email
        </label>
        <div class="input-group">
            <span class="input-group-text" style="background: #F5F7FF; border: 1px solid rgba(197, 204, 224, 0.3);">
                <i class="fas fa-at text-muted"></i>
            </span>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control form-control-custom shadow-sm"
                value="<?= old('email') ?>"
                placeholder="example@email.com"
                autocomplete="email"
                required
                autofocus
            >
        </div>
        <small class="text-muted d-block mt-2" style="font-size: 0.85rem;">
            <i class="fas fa-info-circle me-1"></i>
            Email này phải trùng với email đã đăng ký trong hệ thống
        </small>
    </div>

    <!-- Submit Button -->
    <button type="submit"
            id="submitBtn"
            class="btn btn-primary-custom lumina-gradient text-white btn-custom w-100 py-2 mt-3 shadow border-0"
            style="font-size: 1.05rem;">
        <span id="btnText"><i class="fas fa-check me-2"></i>Xác nhận</span>
        <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
    </button>
</form>

<!-- Divider -->
<div class="position-relative my-4 text-center">
    <hr class="text-secondary opacity-25">
</div>

<!-- Back to Login Link -->
<p class="text-center mb-0">
    <a href="<?= url('auth/login') ?>" class="text-primary text-decoration-none fw-medium" style="font-size: 0.95rem;">
        <i class="fas fa-arrow-left me-1"></i>Quay lại đăng nhập
    </a>
</p>

<script>
(function () {
    // Disable button khi submit để tránh click nhiều lần
    document.getElementById('emailVerificationForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        const txt = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');
        
        btn.disabled = true;
        txt.textContent = 'Đang xử lý...';
        spinner.classList.remove('d-none');
    });
})();
</script>
