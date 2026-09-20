<?php
/**
 * views/auth/login.php
 */
?>

<div class="login-edu-container position-relative w-100 py-2 py-md-3">
    <!-- 1. Ambient Dynamic Glowing Orbs -->
    <div class="edu-orb edu-orb-1" aria-hidden="true"></div>
    <div class="edu-orb edu-orb-2" aria-hidden="true"></div>
    <div class="edu-orb edu-orb-3" aria-hidden="true"></div>

    <!-- 2. SVG Background Grid & Geometric Waves -->
    <div class="edu-bg-grid" aria-hidden="true">
        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="eduDotsPattern" x="0" y="0" width="36" height="36" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.5" fill="currentColor" opacity="0.35" />
                </pattern>
                <linearGradient id="waveGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#16538E" stop-opacity="0.15" />
                    <stop offset="100%" stop-color="#F49819" stop-opacity="0.05" />
                </linearGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#eduDotsPattern)" />
            <!-- Soft Dynamic Curved Waves -->
            <path d="M-100,200 C300,50 600,350 1200,120 C1600,-40 1900,280 2200,180" fill="none" stroke="url(#waveGrad1)" stroke-width="2.5" class="edu-wave-line" />
            <path d="M-50,380 C350,180 750,520 1350,260 C1750,90 2050,420 2350,320" fill="none" stroke="url(#waveGrad1)" stroke-width="1.8" stroke-dasharray="6,8" class="edu-wave-line-reverse" />
        </svg>
    </div>

    <!-- 3. Floating IELTS Educational Vector Icons (Rich Constellation) -->
    <div class="edu-particle-icon particle-1" title="IELTS Global"><i class="fas fa-earth-americas"></i></div>
    <div class="edu-particle-icon particle-2" title="Academic Reading"><i class="fas fa-book-open"></i></div>
    <div class="edu-particle-icon particle-3" title="Target IELTS 8.0"><i class="fas fa-bullseye"></i></div>
    <div class="edu-particle-icon particle-4" title="Listening Skills"><i class="fas fa-headphones-simple"></i></div>
    <div class="edu-particle-icon particle-5" title="Writing Task"><i class="fas fa-feather-pointed"></i></div>
    <div class="edu-particle-icon particle-6" title="Speaking Fluency"><i class="fas fa-comments"></i></div>
    <div class="edu-particle-icon particle-7" title="Honor Medal"><i class="fas fa-medal"></i></div>
    <div class="edu-particle-icon particle-8" title="Graduation Cap"><i class="fas fa-graduation-cap"></i></div>
    <div class="edu-particle-icon particle-9" title="Academic Idea"><i class="fas fa-lightbulb"></i></div>
    <div class="edu-particle-icon particle-10" title="IELTS Trophy"><i class="fas fa-trophy"></i></div>
    <div class="edu-particle-icon particle-11" title="Band Score Growth"><i class="fas fa-chart-line"></i></div>
    <div class="edu-particle-icon particle-12" title="Course Books"><i class="fas fa-book-bookmark"></i></div>
    <div class="edu-particle-icon particle-13" title="Star Achiever"><i class="fas fa-star"></i></div>
    <div class="edu-particle-icon particle-14" title="University Campus"><i class="fas fa-building-columns"></i></div>
    <div class="edu-particle-icon particle-15" title="Mock Test Timer"><i class="fas fa-stopwatch"></i></div>
    <div class="edu-particle-icon particle-16" title="Grammar & Vocabulary"><i class="fas fa-spell-check"></i></div>
    <div class="edu-particle-icon particle-17" title="Study Rocket"><i class="fas fa-rocket"></i></div>
    <div class="edu-particle-icon particle-18" title="Pen Nib"><i class="fas fa-pen-nib"></i></div>
    <div class="edu-particle-icon particle-19" title="Certificate"><i class="fas fa-certificate"></i></div>
    <div class="edu-particle-icon particle-20" title="Dialogue"><i class="fas fa-comment-dots"></i></div>

    <!-- 5. Central Login Card -->
    <div class="container position-relative" style="z-index: 10;">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-11 col-md-10 col-lg-8 col-xl-6 col-xxl-5 px-3" style="max-width: 500px;">
                <div class="card main-card edu-glass-card border-0 shadow-lg w-100 position-relative">
                    <!-- Top Rainbow Accent Bar -->
                    <div class="card-accent-bar"></div>

                    <div class="card-body p-3 p-sm-4 px-md-5 d-flex flex-column justify-content-center">
                        <div class="w-100 mx-auto">
                            <!-- Flash Message -->
                            <div class="mb-2">
                                <?= flashMessage() ?>
                            </div>

                            <!-- Header Card -->
                            <div class="text-center mb-3">
                                <div class="login-logo-wrapper mb-2 mx-auto text-center">
                                    <img src="<?= url('default_images/logo.svg') ?>" alt="<?= e(APP_NAME) ?>" class="img-fluid login-logo-img">
                                </div>
                                <h1 class="fw-bolder text-dark mb-1 text-nowrap" style="font-size: 1.5rem; letter-spacing: -0.4px;">
                                    Đăng nhập tài khoản
                                </h1>
                                <p class="text-secondary small fw-medium mb-0 text-nowrap">
                                    Hệ thống quản lý, hỗ trợ đào tạo — <span class="fw-bold text-primary-custom"><?= e(APP_NAME) ?></span>
                                </p>
                            </div>

                            <form action="<?= url('auth/login') ?>" method="POST" id="loginForm" novalidate>
                                <?= csrfField() ?>

                                <!-- Email -->
                                <div class="mb-2 pb-1">
                                    <label for="email" class="form-label fw-bold small text-secondary px-1 mb-1">
                                        Email truy cập
                                    </label>
                                    <div class="edu-input-pill d-flex align-items-center">
                                        <i class="fas fa-envelope text-muted edu-field-icon"></i>
                                        <input
                                            id="email"
                                            name="email"
                                            type="email"
                                            value="<?= old('email') ?>"
                                            class="edu-pill-control flex-grow-1"
                                            placeholder="name@educentre.vn"
                                            autocomplete="email"
                                            required
                                            <?= old('email') ? '' : 'autofocus' ?>
                                        >
                                    </div>
                                </div>

                                <!-- Password -->
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-bold small text-secondary px-1 mb-1">
                                        Mật khẩu
                                    </label>
                                    <div class="edu-input-pill d-flex align-items-center">
                                        <i class="fas fa-lock text-muted edu-field-icon"></i>
                                        <input
                                            id="password"
                                            name="password"
                                            type="password"
                                            class="edu-pill-control flex-grow-1"
                                            placeholder="••••••••"
                                            autocomplete="current-password"
                                            required
                                            <?= old('email') ? 'autofocus' : '' ?>
                                        >
                                        <button type="button"
                                                id="togglePassword"
                                                class="btn btn-link text-muted p-1 border-0 edu-eye-btn"
                                                aria-label="Hiện/ẩn mật khẩu">
                                            <i class="fas fa-eye" id="eyeIcon"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Nút đăng nhập -->
                                <button type="submit"
                                        id="loginBtn"
                                        class="btn btn-primary-custom lumina-gradient text-white btn-custom w-100 py-2 mt-1 shadow border-0 fw-bold d-flex align-items-center justify-content-center"
                                        style="font-size: 1rem;">
                                    <span id="btnText"><i class="fas fa-arrow-right-to-bracket me-2"></i>Đăng nhập</span>
                                    <span id="btnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status"></span>
                                </button>

                                <!-- Link đăng ký & quên mật khẩu -->
                                <div class="d-flex justify-content-between align-items-center mt-2 pt-1">
                                    <a href="<?= url('course-registration') ?>" class="btn btn-link text-primary-custom text-decoration-none fw-bold p-0 small">
                                        <i class="fas fa-pen-nib me-1"></i>Đăng ký khóa học
                                    </a>
                                    <button type="button" class="btn btn-link text-secondary text-decoration-none fw-medium p-0 m-0 small" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">
                                        <i class="fas fa-key me-1"></i>Quên mật khẩu?
                                    </button>
                                </div>
                            </form>

                            <!-- Divider -->
                            <div class="position-relative my-3 text-center">
                                <hr class="text-secondary opacity-25 m-0">
                                <span class="position-absolute top-50 start-50 translate-middle px-3 bg-white text-secondary fw-semibold rounded-pill border text-nowrap"
                                      style="font-size: 0.78rem; letter-spacing: 0.3px;">
                                    <i class="fas fa-shield-halved text-warning me-1"></i> Cổng thông tin nội bộ
                                </span>
                            </div>

                            <!-- Ghi chú cuối -->
                            <p class="text-center text-secondary small mb-0 pt-1 lh-base text-nowrap" style="font-size: 0.8rem;">
                                Chưa có tài khoản? Vui lòng liên hệ <strong class="text-primary-custom">Quản lý / Admin</strong> để được hỗ trợ.
                            </p>
                        </div>
                    </div>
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
        msgBox.replaceChildren();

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
            msgBox.textContent = '';
            const icon = document.createElement('i');
            if (data.success) {
                msgBox.classList.add('alert-success');
                icon.className = 'fas fa-check-circle me-1';
                msgBox.appendChild(icon);
                msgBox.appendChild(document.createTextNode(' ' + (data.message || 'Yêu cầu đã được gửi.')));
                document.getElementById('forgotEmail').value = '';
            } else {
                msgBox.classList.add('alert-danger');
                icon.className = 'fas fa-exclamation-circle me-1';
                msgBox.appendChild(icon);
                msgBox.appendChild(document.createTextNode(' ' + (data.message || 'Có lỗi xảy ra.')));
            }
        })
        .catch(err => {
            msgBox.classList.remove('d-none');
            msgBox.classList.add('alert-danger');
            msgBox.textContent = '';
            const icon = document.createElement('i');
            icon.className = 'fas fa-exclamation-circle me-1';
            msgBox.appendChild(icon);
            msgBox.appendChild(document.createTextNode(' Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại đường truyền mạng.'));
        })
        .finally(() => {
            btn.disabled = false;
            spinner.classList.add('d-none');
        });
    });
</script>

<!-- STYLES CHO PHƯƠNG ÁN 4: IELTS EDUCATIONAL VECTOR & MOTION -->
<style>
/* 1. Main Container Wrapper */
.login-edu-container {
    min-height: calc(100vh - 72px);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
    background: radial-gradient(circle at 12% 18%, rgba(22, 152, 220, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 88% 75%, rgba(244, 152, 25, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(22, 83, 142, 0.05) 0%, transparent 60%),
                #f3f8fd;
    transition: background 0.4s ease;
}

/* 2. Ambient Glowing Orbs */
.edu-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
}
.edu-orb-1 {
    width: 360px;
    height: 360px;
    top: -60px;
    left: 5%;
    background: radial-gradient(circle, rgba(22, 152, 220, 0.35) 0%, rgba(22, 152, 220, 0) 70%);
    filter: blur(60px);
    animation: floatOrb1 16s ease-in-out infinite alternate;
}
.edu-orb-2 {
    width: 340px;
    height: 340px;
    bottom: -40px;
    right: 6%;
    background: radial-gradient(circle, rgba(244, 152, 25, 0.32) 0%, rgba(244, 152, 25, 0) 70%);
    filter: blur(65px);
    animation: floatOrb2 20s ease-in-out infinite alternate;
}
.edu-orb-3 {
    width: 280px;
    height: 280px;
    bottom: 10%;
    left: 8%;
    background: radial-gradient(circle, rgba(22, 83, 142, 0.25) 0%, rgba(22, 83, 142, 0) 70%);
    filter: blur(50px);
    animation: floatOrb3 14s ease-in-out infinite alternate;
}

@keyframes floatOrb1 {
    0%   { transform: translate(0, 0) scale(1); }
    50%  { transform: translate(40px, 50px) scale(1.12); }
    100% { transform: translate(-30px, 70px) scale(0.95); }
}
@keyframes floatOrb2 {
    0%   { transform: translate(0, 0) scale(1); }
    50%  { transform: translate(-50px, -40px) scale(1.15); }
    100% { transform: translate(30px, -60px) scale(0.92); }
}
@keyframes floatOrb3 {
    0%   { transform: translate(0, 0) scale(0.95); }
    100% { transform: translate(60px, -30px) scale(1.2); }
}

/* 3. Background Grid & Animated Wave Lines */
.edu-bg-grid {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 2;
    color: #16538E;
}
.edu-wave-line {
    animation: waveDrift 18s ease-in-out infinite alternate;
}
.edu-wave-line-reverse {
    animation: waveDriftRev 22s ease-in-out infinite alternate;
}
@keyframes waveDrift {
    0%   { transform: translateX(-40px) translateY(0); }
    100% { transform: translateX(60px) translateY(25px); }
}
@keyframes waveDriftRev {
    0%   { transform: translateX(50px) translateY(0); }
    100% { transform: translateX(-50px) translateY(-20px); }
}

/* 4. Floating IELTS Educational Particles (Icons) */
.edu-particle-icon {
    position: absolute;
    color: #16538E;
    opacity: 0.38;
    pointer-events: none;
    z-index: 3;
    transition: all 0.3s ease;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.12));
}

/* 20 Constellation Particle Locations & Colors */
.particle-1  { top: 10%; left: 8%; font-size: 2.2rem; color: #38bdf8; animation: pFloat1 9s ease-in-out infinite alternate; }
.particle-2  { top: 26%; left: 16%; font-size: 1.8rem; color: #fbbf24; animation: pFloat2 11s ease-in-out 1s infinite alternate; }
.particle-3  { top: 44%; left: 6%; font-size: 2.0rem; color: #818cf8; animation: pFloat3 8s ease-in-out 0.5s infinite alternate; }
.particle-4  { top: 62%; left: 14%; font-size: 1.7rem; color: #f97316; animation: pFloat1 10s ease-in-out 2s infinite alternate; }
.particle-5  { top: 78%; left: 7%; font-size: 1.9rem; color: #14b8a6; animation: pFloat2 12s ease-in-out 1.5s infinite alternate; }
.particle-6  { top: 88%; left: 18%; font-size: 1.6rem; color: #3b82f6; animation: pFloat3 9.5s ease-in-out infinite alternate; }
.particle-7  { top: 6%; left: 24%; font-size: 1.5rem; color: #eab308; animation: pFloat1 13s ease-in-out 2.5s infinite alternate; }
.particle-8  { top: 36%; left: 23%; font-size: 1.8rem; color: #0ea5e9; animation: pFloat2 10.5s ease-in-out 0.8s infinite alternate; }
.particle-9  { top: 54%; left: 24%; font-size: 1.5rem; color: #a855f7; animation: pFloat3 12.5s ease-in-out 1.2s infinite alternate; }
.particle-10 { bottom: 6%; left: 27%; font-size: 2.0rem; color: #f59e0b; animation: pFloat1 11.5s ease-in-out 1.8s infinite alternate; }

.particle-11 { top: 8%; right: 9%; font-size: 2.2rem; color: #10b981; animation: pFloat2 9s ease-in-out 0.4s infinite alternate; }
.particle-12 { top: 23%; right: 18%; font-size: 1.9rem; color: #3b82f6; animation: pFloat1 11.5s ease-in-out 1.6s infinite alternate; }
.particle-13 { top: 40%; right: 7%; font-size: 1.7rem; color: #f59e0b; animation: pFloat3 8.5s ease-in-out 0.7s infinite alternate; }
.particle-14 { top: 58%; right: 15%; font-size: 2.1rem; color: #06b6d4; animation: pFloat1 10s ease-in-out 2.2s infinite alternate; }
.particle-15 { top: 74%; right: 8%; font-size: 1.8rem; color: #8b5cf6; animation: pFloat2 12s ease-in-out 1.3s infinite alternate; }
.particle-16 { top: 88%; right: 20%; font-size: 1.6rem; color: #f43f5e; animation: pFloat3 9s ease-in-out 0.9s infinite alternate; }
.particle-17 { top: 6%; right: 26%; font-size: 2.0rem; color: #ea580c; animation: pFloat1 13s ease-in-out 2s infinite alternate; }
.particle-18 { top: 32%; right: 24%; font-size: 1.6rem; color: #38bdf8; animation: pFloat2 11s ease-in-out 1.1s infinite alternate; }
.particle-19 { top: 66%; right: 25%; font-size: 1.7rem; color: #eab308; animation: pFloat3 10.5s ease-in-out 0.6s infinite alternate; }
.particle-20 { bottom: 10%; right: 13%; font-size: 1.8rem; color: #6366f1; animation: pFloat1 12s ease-in-out 1.7s infinite alternate; }

@keyframes pFloat1 {
    0%   { transform: translateY(0px) rotate(0deg) scale(1); }
    50%  { transform: translateY(-18px) rotate(12deg) scale(1.1); }
    100% { transform: translateY(10px) rotate(-10deg) scale(0.94); }
}
@keyframes pFloat2 {
    0%   { transform: translateY(0px) rotate(0deg) scale(1); }
    50%  { transform: translateY(16px) rotate(-14deg) scale(0.92); }
    100% { transform: translateY(-12px) rotate(8deg) scale(1.08); }
}
@keyframes pFloat3 {
    0%   { transform: translateY(0px) rotate(0deg) scale(0.95); }
    50%  { transform: translateY(-20px) rotate(10deg) scale(1.12); }
    100% { transform: translateY(6px) rotate(-6deg) scale(1); }
}

/* 5. Main Login Card Enhancement */
.main-card.edu-glass-card,
.edu-glass-card {
    background: rgba(255, 255, 255, 0.94) !important;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(22, 83, 142, 0.12) !important;
    border-radius: 20px !important;
    box-shadow: 0 24px 60px rgba(22, 83, 142, 0.12), 0 4px 16px rgba(244, 152, 25, 0.08) !important;
    overflow: hidden;
    min-height: auto !important;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}
.edu-glass-card:hover {
    box-shadow: 0 30px 70px rgba(22, 83, 142, 0.16), 0 6px 20px rgba(244, 152, 25, 0.12) !important;
}
.card-accent-bar {
    height: 4px;
    width: 100%;
    background: linear-gradient(90deg, #16538E 0%, #1698DC 45%, #F49819 100%);
}

.login-logo-wrapper {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 6px 14px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 3px 12px rgba(22, 83, 142, 0.08);
    border: 1px solid rgba(22, 83, 142, 0.08);
}
.login-logo-img {
    max-height: 42px;
    width: auto;
    display: block;
}

/* Unified Pill Input Fields (No Bootstrap Input-Group Bugs) */
.edu-input-pill {
    background-color: #F5F7FF;
    border: 1px solid rgba(197, 204, 224, 0.45);
    border-radius: 50px;
    padding: 0 16px 0 18px;
    transition: all 0.25s ease;
    height: 46px;
}
.edu-input-pill:focus-within {
    background-color: #ffffff;
    border-color: #1698DC;
    box-shadow: 0 0 0 4px rgba(22, 152, 220, 0.18);
}
.edu-field-icon {
    font-size: 1rem;
    margin-right: 12px;
    flex-shrink: 0;
}
.edu-input-pill input,
.edu-input-pill .edu-pill-control {
    border: none !important;
    outline: none !important;
    background: transparent !important;
    background-color: transparent !important;
    box-shadow: none !important;
    color: #1a1c18 !important;
    font-weight: 500;
    font-size: 0.95rem;
    height: 100%;
    padding: 0 4px !important;
    width: 100%;
}
.edu-input-pill input::placeholder,
.edu-input-pill .edu-pill-control::placeholder {
    color: #94a3b8;
}
.edu-eye-btn {
    flex-shrink: 0;
    font-size: 1.05rem;
    color: #94a3b8 !important;
    transition: color 0.2s;
    line-height: 1;
}
.edu-eye-btn:hover {
    color: #16538E !important;
}

/* Triệt để sửa lỗi ô input bị hộp trắng do Chrome / Edge Autofill */
.edu-input-pill input:-webkit-autofill,
.edu-input-pill input:-webkit-autofill:hover, 
.edu-input-pill input:-webkit-autofill:focus, 
.edu-input-pill input:-webkit-autofill:active,
.edu-pill-control:-webkit-autofill,
.edu-pill-control:-webkit-autofill:hover, 
.edu-pill-control:-webkit-autofill:focus, 
.edu-pill-control:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 1000px #F5F7FF inset !important;
    -webkit-text-fill-color: #1a1c18 !important;
    caret-color: #1a1c18 !important;
    transition: background-color 5000s ease-in-out 0s;
}
.edu-input-pill:focus-within input:-webkit-autofill {
    -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
}

/* 6. Dark Mode Styling */
[data-theme="dark"] .login-edu-container {
    background: radial-gradient(circle at 12% 18%, rgba(22, 152, 220, 0.18) 0%, transparent 45%),
                radial-gradient(circle at 88% 75%, rgba(244, 152, 25, 0.18) 0%, transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(13, 27, 52, 0.9) 0%, transparent 65%),
                #060c18 !important;
}
[data-theme="dark"] .edu-bg-grid {
    color: #94a3b8;
}
[data-theme="dark"] .edu-particle-icon {
    opacity: 0.55;
    filter: drop-shadow(0 2px 10px rgba(0, 0, 0, 0.4));
}

[data-theme="dark"] .main-card.edu-glass-card,
[data-theme="dark"] .edu-glass-card {
    background: rgba(12, 22, 41, 0.92) !important;
    border-color: rgba(255, 255, 255, 0.1) !important;
    box-shadow: 0 24px 60px rgba(0, 0, 0, 0.7) !important;
}
[data-theme="dark"] .login-logo-wrapper {
    background: #ffffff !important;
    border-color: rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.4);
}

[data-theme="dark"] .edu-input-pill {
    background-color: #1e2433 !important;
    border-color: rgba(255, 255, 255, 0.12) !important;
}
[data-theme="dark"] .edu-input-pill:focus-within {
    background-color: #252d42 !important;
    border-color: #1698DC !important;
    box-shadow: 0 0 0 4px rgba(22, 152, 220, 0.25) !important;
}
[data-theme="dark"] .edu-input-pill input,
[data-theme="dark"] .edu-input-pill .edu-pill-control {
    background: transparent !important;
    background-color: transparent !important;
    color: #f1f5f9 !important;
}
[data-theme="dark"] .edu-input-pill input::placeholder,
[data-theme="dark"] .edu-input-pill .edu-pill-control::placeholder {
    color: #64748b !important;
}
[data-theme="dark"] .edu-eye-btn {
    color: #94a3b8 !important;
}
[data-theme="dark"] .edu-eye-btn:hover {
    color: #38bdf8 !important;
}

/* Triệt để sửa Autofill trên Dark Mode */
[data-theme="dark"] .edu-input-pill input:-webkit-autofill,
[data-theme="dark"] .edu-input-pill input:-webkit-autofill:hover, 
[data-theme="dark"] .edu-input-pill input:-webkit-autofill:focus, 
[data-theme="dark"] .edu-input-pill input:-webkit-autofill:active,
[data-theme="dark"] .edu-pill-control:-webkit-autofill,
[data-theme="dark"] .edu-pill-control:-webkit-autofill:hover, 
[data-theme="dark"] .edu-pill-control:-webkit-autofill:focus, 
[data-theme="dark"] .edu-pill-control:-webkit-autofill:active {
    -webkit-box-shadow: 0 0 0 1000px #1e2433 inset !important;
    -webkit-text-fill-color: #f1f5f9 !important;
    caret-color: #f1f5f9 !important;
    transition: background-color 5000s ease-in-out 0s;
}
[data-theme="dark"] .edu-input-pill:focus-within input:-webkit-autofill {
    -webkit-box-shadow: 0 0 0 1000px #252d42 inset !important;
}

[data-theme="dark"] .position-relative span.rounded-pill {
    background-color: #0c1629 !important;
    border-color: rgba(255, 255, 255, 0.15) !important;
    color: #cbd5e1 !important;
}
</style>