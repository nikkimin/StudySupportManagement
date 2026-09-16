<?php
$isLoginPageFlag = isset($isLoginPage) && $isLoginPage;
$isGuestPublicNav = !Session::isLoggedIn();
?>
    <!-- Top AppBar Toolbar Full Width -->
    <header class="header-custom">
        <nav class="navbar navbar-expand-lg p-0">
            <div class="container-fluid px-0">
                <a class="navbar-brand p-0 me-auto" href="<?= url() ?>">
                    <img src="<?= url('default_images/logo.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="max-height:50px;width:auto;">
                </a>

                <?php if ($isGuestPublicNav): ?>
                <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar" aria-controls="publicNavbar" aria-expanded="false" aria-label="Mở menu">
                    <i class="fas fa-bars fa-lg"></i>
                </button>

                <div class="collapse navbar-collapse" id="publicNavbar">
                    <ul class="navbar-nav mx-auto gap-lg-2 my-3 my-lg-0 nav-pills-custom header-nav-centered">
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom px-3 py-2 <?= active('', 'nav-link-active') ?>" href="<?= url() ?>">
                                <i class="fas fa-house me-2 nav-item-icon"></i>Trang chủ
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom px-3 py-2 <?= activeGroup('courses', 'nav-link-active') ?>" href="<?= url('courses') ?>">
                                <i class="fas fa-graduation-cap me-2 nav-item-icon"></i>Khóa học
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom px-3 py-2 <?= activeGroup('tin-tuc', 'nav-link-active') ?><?= activeGroup('news', 'nav-link-active') ?>" href="<?= url('tin-tuc') ?>">
                                <i class="fas fa-newspaper me-2 nav-item-icon"></i>Tin tức
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom px-3 py-2 <?= activeGroup('tai-lieu', 'nav-link-active') ?>" href="<?= url('tai-lieu') ?>">
                                <i class="fas fa-book-open me-2 nav-item-icon"></i>Tài liệu & Đề thi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-link-custom px-3 py-2" href="#" data-bs-toggle="modal" data-bs-target="#registerModal">
                                <i class="fas fa-pen-to-square me-2 nav-item-icon"></i>Đăng ký học
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2 gap-lg-3 flex-wrap ms-auto">
                        <button id="themeToggleBtn" class="btn theme-toggle-btn" aria-label="Chuyển đổi chế độ sáng/tối" title="Chuyển đổi chế độ sáng/tối">
                            <span class="theme-icon-sun"><i class="fas fa-sun"></i></span>
                            <span class="theme-icon-moon"><i class="fas fa-moon"></i></span>
                        </button>

                        <?php if (!$isLoginPageFlag): ?>
                            <a href="<?= url('auth/login') ?>" class="btn btn-header-login px-4 py-2">
                                Đăng nhập
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <?php else: ?>
                <!-- Đã đăng nhập nhưng đang xem trang public (courses/tin-tuc/tai-lieu) -->
                <?php
                $curUserRole = Session::get('user')['role'] ?? 'student';
                $dashRoute = match($curUserRole) {
                    'admin'   => 'admin/dashboard',
                    'manager' => 'manager/dashboard',
                    'teacher' => 'teacher/dashboard',
                    default   => 'student/dashboard',
                };
                ?>
                <div class="d-flex align-items-center gap-3 ms-auto">
                    <button id="themeToggleBtn" class="btn theme-toggle-btn" aria-label="Chuyển đổi chế độ sáng/tối" title="Chuyển đổi chế độ sáng/tối">
                        <span class="theme-icon-sun"><i class="fas fa-sun"></i></span>
                        <span class="theme-icon-moon"><i class="fas fa-moon"></i></span>
                    </button>
                    <a href="<?= url($dashRoute) ?>" class="btn btn-header-login px-4 py-2">
                        <i class="fas fa-table-columns me-2"></i> Bàn làm việc
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </nav>
    </header>

    <style>
        .header-custom {
            background: #F49819 !important;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
            box-shadow: 0 4px 20px rgba(244, 152, 25, 0.35) !important;
            padding: 12px 5% !important;
            position: sticky;
            top: 0;
            z-index: 1030;
            transition: all 0.3s ease;
        }

        .header-custom .navbar {
            position: relative;
        }

        /* Guarantee 100% absolute centering of nav pills on desktop */
        @media (min-width: 992px) {
            .header-nav-centered {
                position: absolute !important;
                left: 50% !important;
                top: 50% !important;
                transform: translate(-50%, -50%) !important;
                margin: 0 !important;
                z-index: 10;
            }
        }

        /* Navigation Pills Wrapper */
        .nav-pills-custom {
            background: rgba(0, 0, 0, 0.08);
            padding: 4px 6px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
        }

        .nav-link-custom {
            color: #ffffff !important;
            font-weight: 600;
            font-size: 0.92rem;
            border-radius: 50px;
            transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
            position: relative;
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            letter-spacing: 0.2px;
            border: 1px solid transparent;
        }
        .nav-item-icon {
            font-size: 0.95rem;
            opacity: 0.85;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }
        .nav-link-custom:hover { 
            background: rgba(255, 255, 255, 0.22) !important;
            color: #ffffff !important;
            border-color: rgba(255, 255, 255, 0.35);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }
        .nav-link-custom:hover .nav-item-icon {
            transform: scale(1.18);
            opacity: 1;
        }
        .nav-link-custom.nav-link-active {
            background: #ffffff !important;
            color: #16538E !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
            font-weight: 700;
        }
        .nav-link-custom.nav-link-active .nav-item-icon {
            color: #F49819 !important;
            opacity: 1;
        }

        .btn-header-nav {
            border: 2px solid #ffffff;
            background-color: transparent;
            color: #ffffff;
            border-radius: 50px;
            padding: 8px 24px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn-header-nav:hover {
            background-color: #16538E;
            color: #ffffff;
            border-color: #16538E;
            transform: translateY(-1px);
        }

        .btn-header-outline {
            border: 2px solid #ffffff;
            background-color: transparent;
            color: #ffffff;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            white-space: nowrap;
            transition: all 0.3s ease;
        }
        .btn-header-outline:hover {
            background-color: rgba(255,255,255,0.15);
            color: #ffffff;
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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }
        .btn-header-login:hover {
            background-color: #16538E;
            color: #ffffff;
            border-color: #16538E;
            box-shadow: 0 4px 15px rgba(22, 83, 142, 0.3);
        }

        [data-theme="dark"] .btn-header-nav {
            border-color: rgba(244, 152, 25, 0.4);
            color: #F49819;
            background-color: transparent;
        }
        [data-theme="dark"] .btn-header-nav:hover {
            background-color: rgba(244, 152, 25, 0.15);
            color: #ffffff;
            border-color: #F49819;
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
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid #ffffff;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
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
            transform: scale(1.08);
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
        [data-theme="dark"] .nav-pills-custom {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
        }
        [data-theme="dark"] .nav-link-custom {
            color: #cbd5e1 !important;
        }
        [data-theme="dark"] .nav-link-custom:hover {
            background: rgba(244, 152, 25, 0.15) !important;
            color: #F49819 !important;
            border-color: rgba(244, 152, 25, 0.3);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        [data-theme="dark"] .nav-link-custom:hover .nav-item-icon {
            color: #F49819 !important;
        }
        [data-theme="dark"] .nav-link-custom.nav-link-active {
            background: #F49819 !important;
            color: #070d18 !important;
            box-shadow: 0 4px 14px rgba(244, 152, 25, 0.4);
        }
        [data-theme="dark"] .nav-link-custom.nav-link-active .nav-item-icon {
            color: #070d18 !important;
        }

        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: #F49819;
                border-radius: 12px;
                padding: 16px;
                margin-top: 8px;
            }
            [data-theme="dark"] .navbar-collapse {
                background: #070d18;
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
