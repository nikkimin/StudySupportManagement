<?php
/**
 * views/auth/reset-password.php
 * Trang đặt lại mật khẩu
 */
?>

<div class="text-center mb-4">
    <h1 class="fw-bolder text-dark mb-3" style="font-size: 1.8rem; letter-spacing: -1px;">
        <i class="fas fa-lock text-primary me-2"></i>Đặt lại mật khẩu
    </h1>
    <p class="text-secondary fw-medium" style="font-size: 0.95rem;">
        Nhập mật khẩu mới để hoàn tất quá trình đặt lại
    </p>
</div>

<div class="mb-3">
    <?= flashMessage() ?>
</div>

<form action="<?= url('auth/reset-password') ?>" method="POST" id="resetPasswordForm" novalidate>
    <?= csrfField() ?>

    <!-- Hidden Token -->
    <input type="hidden" name="token" value="<?= e($token ?? '') ?>">

    <!-- New Password Input -->
    <div class="mb-4">
        <label for="password" class="form-label fw-bold px-2 mb-2" style="font-size:0.9rem;">
            <i class="fas fa-key me-1"></i>Mật khẩu mới
        </label>
        <div class="position-relative">
            <input
                id="password"
                name="password"
                type="password"
                class="form-control form-control-custom shadow-sm pe-5"
                placeholder="••••••••"
                autocomplete="new-password"
                required
                autofocus
                minlength="8"
            >
            <button type="button"
                    id="togglePassword"
                    class="btn btn-link position-absolute top-50 end-0 translate-middle-y me-1 text-muted p-2 border-0"
                    style="z-index:10;"
                    aria-label="Hiện/ẩn mật khẩu">
                <i class="fas fa-eye" id="eyeIcon"></i>
            </button>
        </div>
        <small class="text-muted d-block mt-2" style="font-size: 0.85rem;">
            <i class="fas fa-info-circle me-1"></i>
            Mật khẩu phải có ít nhất 8 ký tự
        </small>
    </div>

    <!-- Confirm Password Input -->
    <div class="mb-4">
        <label for="password_confirmation" class="form-label fw-bold px-2 mb-2" style="font-size:0.9rem;">
            <i class="fas fa-check-circle me-1"></i>Xác nhận mật khẩu
        </label>
        <div class="position-relative">
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="form-control form-control-custom shadow-sm pe-5"
                placeholder="••••••••"
                autocomplete="new-password"
                required
                minlength="8"
            >
            <button type="button"
                    id="togglePasswordConfirm"
                    class="btn btn-link position-absolute top-50 end-0 translate-middle-y me-1 text-muted p-2 border-0"
                    style="z-index:10;"
                    aria-label="Hiện/ẩn mật khẩu">
                <i class="fas fa-eye" id="eyeIconConfirm"></i>
            </button>
        </div>
        <small class="text-muted d-block mt-2" style="font-size: 0.85rem;">
            <i class="fas fa-info-circle me-1"></i>
            Nhập lại mật khẩu để xác nhận
        </small>
    </div>

    <!-- Password Match Indicator -->
    <div class="mb-4" id="passwordMatchIndicator" style="display: none;">
        <small id="matchMessage" class="d-block" style="font-size: 0.85rem;"></small>
    </div>

    <!-- Submit Button -->
    <button type="submit"
            id="submitBtn"
            class="btn btn-primary-custom lumina-gradient text-white btn-custom w-100 py-2 mt-3 shadow border-0"
            style="font-size: 1.05rem;">
        <span id="btnText"><i class="fas fa-save me-2"></i>Lưu mật khẩu</span>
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
    const pwInput = document.getElementById('password');
    const pwConfirmInput = document.getElementById('password_confirmation');
    const toggleBtn = document.getElementById('togglePassword');
    const toggleBtnConfirm = document.getElementById('togglePasswordConfirm');
    const eyeIcon = document.getElementById('eyeIcon');
    const eyeIconConfirm = document.getElementById('eyeIconConfirm');
    const matchIndicator = document.getElementById('passwordMatchIndicator');
    const matchMessage = document.getElementById('matchMessage');
    const form = document.getElementById('resetPasswordForm');

    // Toggle password visibility
    toggleBtn.addEventListener('click', function () {
        const isHidden = pwInput.type === 'password';
        pwInput.type = isHidden ? 'text' : 'password';
        eyeIcon.classList.toggle('fa-eye', !isHidden);
        eyeIcon.classList.toggle('fa-eye-slash', isHidden);
        pwInput.focus();
    });

    toggleBtnConfirm.addEventListener('click', function () {
        const isHidden = pwConfirmInput.type === 'password';
        pwConfirmInput.type = isHidden ? 'text' : 'password';
        eyeIconConfirm.classList.toggle('fa-eye', !isHidden);
        eyeIconConfirm.classList.toggle('fa-eye-slash', isHidden);
        pwConfirmInput.focus();
    });

    // Check password match in real-time
    function checkPasswordMatch() {
        if (pwInput.value && pwConfirmInput.value) {
            matchIndicator.style.display = 'block';
            if (pwInput.value === pwConfirmInput.value) {
                matchMessage.innerHTML = '<i class="fas fa-check-circle text-success me-1"></i>Mật khẩu khớp';
                matchMessage.className = 'text-success fw-medium';
            } else {
                matchMessage.innerHTML = '<i class="fas fa-times-circle text-danger me-1"></i>Mật khẩu không khớp';
                matchMessage.className = 'text-danger fw-medium';
            }
        } else if (matchIndicator.style.display === 'block' && !pwInput.value && !pwConfirmInput.value) {
            matchIndicator.style.display = 'none';
        }
    }

    pwInput.addEventListener('input', checkPasswordMatch);
    pwConfirmInput.addEventListener('input', checkPasswordMatch);

    // Disable button khi submit
    form.addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        const txt = document.getElementById('btnText');
        const spinner = document.getElementById('btnSpinner');
        
        btn.disabled = true;
        txt.textContent = 'Đang lưu...';
        spinner.classList.remove('d-none');
    });
})();
</script>
