<?php
$isLoginPageFlag = isset($isLoginPage) && $isLoginPage;
$isGuestPublicNav = !Session::isLoggedIn();
?>
    <!-- Top AppBar Toolbar Full Width -->
    <header class="header-custom">
        <nav class="navbar p-0">
            <div class="container-fluid px-0 d-flex align-items-center justify-content-between">
                <!-- Logo thương hiệu (Click luôn quay về trang chủ) -->
                <a class="navbar-brand p-0 d-inline-flex align-items-center" href="<?= url() ?>" title="Về trang chủ <?= APP_NAME ?>">
                    <img src="<?= asset('default_images/logo.svg?v=' . APP_VERSION) ?>" alt="<?= APP_NAME ?>" style="max-height:48px;width:auto;" class="header-logo-img">
                </a>

                <?php
                $curUserRole = Session::get('user_role') ?? 'student';
                $dashRoute = match($curUserRole) {
                    'admin'   => 'admin/dashboard',
                    'manager' => 'manager/dashboard',
                    'teacher' => 'teacher/dashboard',
                    default   => 'student/dashboard',
                };
                ?>
                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <?php if (!$isLoginPageFlag): ?>
                        <?php if ($isGuestPublicNav): ?>
                            <a href="<?= url('auth/login') ?>" class="btn btn-header-login px-3 px-sm-4 py-2">
                                <i class="fas fa-right-to-bracket me-1.5 d-none d-sm-inline"></i><span>Đăng nhập</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= url($dashRoute) ?>" class="btn btn-header-login px-3 px-sm-4 py-2">
                                <i class="fas fa-table-columns me-1.5"></i><span>Bàn làm việc</span>
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>

                    <button id="themeToggleBtn" class="btn theme-toggle-btn" aria-label="Chuyển đổi chế độ sáng/tối" title="Chuyển đổi chế độ sáng/tối">
                        <span class="theme-icon-sun"><i class="fas fa-sun"></i></span>
                        <span class="theme-icon-moon"><i class="fas fa-moon"></i></span>
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <style>
        .header-custom {
            background: #F49819 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: 0 4px 18px rgba(244, 152, 25, 0.32) !important;
            padding: 10px 5% !important;
            position: sticky;
            top: 0;
            z-index: 1030;
            transition: all 0.3s ease;
        }

        .header-custom .navbar {
            position: relative;
        }

        .header-logo-img {
            transition: transform 0.25s ease, filter 0.25s ease;
        }

        .header-custom .navbar-brand:hover .header-logo-img {
            transform: scale(1.03);
            filter: brightness(1.05);
        }

        .btn-header-login {
            border: 2px solid #ffffff;
            background-color: #ffffff;
            color: #16538E;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            white-space: nowrap;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-header-login:hover {
            background-color: #16538E;
            color: #ffffff;
            border-color: #16538E;
            box-shadow: 0 4px 15px rgba(22, 83, 142, 0.3);
            transform: translateY(-1px);
        }

        [data-theme="dark"] .btn-header-login {
            border: 2px solid #F49819;
            background-color: #F49819;
            color: #ffffff;
        }
        [data-theme="dark"] .btn-header-login:hover {
            background-color: #16538E;
            border-color: #16538E;
            color: #ffffff;
        }

        .theme-toggle-btn {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 2px solid #ffffff;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            transition: all 0.3s ease;
            color: #16538E;
            position: relative;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
            flex-shrink: 0;
        }
        .theme-toggle-btn:hover {
            background: #16538E;
            border-color: #16538E;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(22, 83, 142, 0.3);
        }
        .theme-toggle-btn:active {
            transform: scale(0.95);
        }

        /* Mặc định (light): hiện mặt trăng, ẩn mặt trời */
        .theme-icon-sun  { display: none; }
        .theme-icon-moon { display: inline-flex; }

        /* Khi dark mode: hiện mặt trời, ẩn mặt trăng */
        [data-theme="dark"] .theme-icon-sun  { display: inline-flex; }
        [data-theme="dark"] .theme-icon-moon { display: none; }

        /* Dark mode - Header */
        [data-theme="dark"] .header-custom {
            background: #070d18 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08) !important;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.6);
        }
        [data-theme="dark"] .theme-toggle-btn {
            background: rgba(244, 152, 25, 0.15) !important;
            color: #F49819 !important;
            border: 2px solid #F49819 !important;
            box-shadow: 0 0 12px rgba(244, 152, 25, 0.3) !important;
        }
        [data-theme="dark"] .theme-toggle-btn:hover {
            background: #F49819 !important;
            color: #ffffff !important;
            border-color: #F49819 !important;
            box-shadow: 0 0 18px rgba(244, 152, 25, 0.6) !important;
        }

        @media (max-width: 575.98px) {
            .header-custom {
                padding: 8px 14px !important;
            }
            .header-logo-img {
                max-height: 40px !important;
            }
            .theme-toggle-btn {
                width: 38px;
                height: 38px;
                font-size: 0.95rem;
            }
            .btn-header-login {
                padding: 6px 14px !important;
                font-size: 0.84rem;
            }
        }
    </style>

    <script>
    (function() {
        // Áp dụng theme ngay khi DOM sẵn sàng (tránh flash)
        var savedTheme = localStorage.getItem('site-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);

        document.addEventListener('DOMContentLoaded', function() {
            var btn = document.getElementById('themeToggleBtn');
            if (!btn) return;

            btn.addEventListener('click', function() {
                // Tạm thời tắt transitions của các phần tử nặng để chuyển theme tức thì 60fps
                document.documentElement.classList.add('theme-transitioning');
                
                var current = document.documentElement.getAttribute('data-theme') || 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', next);
                localStorage.setItem('site-theme', next);

                // Khôi phục sau 50ms (sau khi DOM repaint xong)
                setTimeout(function() {
                    document.documentElement.classList.remove('theme-transitioning');
                }, 50);

                // Thêm hiệu ứng ripple nhỏ trên nút
                btn.classList.add('clicked');
                setTimeout(function() { btn.classList.remove('clicked'); }, 300);
            });
        });
    })();
    </script>
