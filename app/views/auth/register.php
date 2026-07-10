<h2 class="mb-4"><i class="fas fa-person-circle-plus text-primary me-2"></i>Đăng ký tài khoản</h2>

<form action="<?= url('auth/register') ?>" method="POST" novalidate>
    <?= csrfField() ?>

    <!-- Họ tên -->
    <div class="mb-3">
        <label for="full_name" class="form-label">Họ và tên</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-circle-user"></i></span>
            <input type="text" id="full_name" name="full_name" class="form-control"
                   placeholder="Nguyễn Văn A" required autofocus>
        </div>
    </div>

    <!-- Email -->
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-envelope-open-text"></i></span>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="example@email.com" required>
        </div>
    </div>

    <!-- Số điện thoại -->
    <div class="mb-3">
        <label for="phone" class="form-label">Số điện thoại</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-phone-volume"></i></span>
            <input type="tel" id="phone" name="phone" class="form-control" placeholder="0901234567">
        </div>
    </div>

    <!-- Mật khẩu -->
    <div class="mb-3">
        <label for="password" class="form-label">Mật khẩu</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-shield-halved"></i></span>
            <input type="password" id="password" name="password" class="form-control"
                   placeholder="Tối thiểu 6 ký tự" required>
        </div>
    </div>

    <!-- Xác nhận mật khẩu -->
    <div class="mb-4">
        <label for="password_confirm" class="form-label">Xác nhận mật khẩu</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-shield-halved"></i></span>
            <input type="password" id="password_confirm" name="password_confirm" class="form-control"
                   placeholder="Nhập lại mật khẩu" required>
        </div>
    </div>

    <button type="submit" class="btn-primary-custom btn">
        <i class="fas fa-person-circle-plus me-2"></i>Tạo tài khoản
    </button>
</form>

<p class="auth-footer mt-3">
    Đã có tài khoản?
    <a href="<?= url('auth/login') ?>">Đăng nhập</a>
</p>
