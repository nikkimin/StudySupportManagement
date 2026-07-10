<h2 class="mb-4"><i class="fas fa-unlock-keyhole text-primary me-2"></i>Quên mật khẩu</h2>
<p class="text-muted mb-4" style="font-size:.9rem;">
    Nhập email đăng ký, chúng tôi sẽ gửi hướng dẫn đặt lại mật khẩu.
</p>

<form action="<?= url('auth/forgot') ?>" method="POST" novalidate>
    <?= csrfField() ?>

    <div class="mb-4">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="fas fa-envelope-open-text"></i></span>
            <input type="email" id="email" name="email" class="form-control"
                   placeholder="example@email.com" required autofocus>
        </div>
    </div>

    <button type="submit" class="btn-primary-custom btn">
        <i class="fas fa-share me-2"></i>Gửi yêu cầu
    </button>
</form>

<p class="auth-footer mt-3">
    <a href="<?= url('auth/login') ?>"><i class="fas fa-arrow-left-long me-1"></i>Quay lại đăng nhập</a>
</p>
