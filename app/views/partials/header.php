    <!-- Top AppBar Toolbar Full Width -->
    <header class="header-custom d-flex justify-content-between align-items-center w-100">
        <div>
            <a href="<?= url() ?>">
                <img src="<?= url('default_images/logo.svg') ?>" alt="<?= APP_NAME ?>" style="max-height:55px;width:auto;">
            </a>
        </div>
        
        <nav class="d-none d-md-flex gap-3">
            <a class="btn btn-header-nav text-decoration-none" href="<?= url('tai-lieu') ?>">Tài liệu</a>
            <a class="btn btn-header-nav text-decoration-none" href="<?= url('tin-tuc') ?>">Tin tức</a>
        </nav>
        
        <div class="d-flex align-items-center gap-3">
            <!-- Nút chuyển đổi Dark/Light Mode -->
            <button id="themeToggleBtn"
                    class="btn theme-toggle-btn"
                    aria-label="Chuyển đổi chế độ sáng/tối"
                    title="Chuyển đổi chế độ sáng/tối">
                <span class="theme-icon-sun"><i class="fas fa-sun"></i></span>
                <span class="theme-icon-moon"><i class="fas fa-moon"></i></span>
            </button>

            <a href="<?= url() ?>" class="btn btn-header-login px-4 py-2">
                Đăng nhập
            </a>
        </div>
    </header>

    <style>
        .btn-header-nav {
            border: 1px solid rgba(255, 255, 255, 0.6);
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-radius: 50px;
            padding: 8px 24px;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-header-nav:hover {
            background-color: rgba(255, 255, 255, 0.25);
            color: #ffffff;
            border-color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-header-login {
            border: 2px solid #F5C800;
            background-color: #F5C800;
            color: #1A3464;
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        .btn-header-login:hover {
            background-color: transparent;
            color: #F5C800;
            border-color: #F5C800;
        }

        [data-theme="dark"] .btn-header-nav {
            border-color: rgba(245, 200, 0, 0.4);
            color: #F5C800;
            background-color: transparent;
        }
        [data-theme="dark"] .btn-header-nav:hover {
            background-color: rgba(245, 200, 0, 0.15);
            color: #F5C800;
            border-color: #F5C800;
        }

        .theme-toggle-btn {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.4);
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }
        .theme-toggle-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            border-color: #F5C800;
            color: #F5C800;
            transform: scale(1.05);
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
            background: #0a0f1e !important;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.6);
        }
        [data-theme="dark"] .theme-toggle-btn {
            color: #F5C800;
            border-color: rgba(245, 200, 0, 0.4);
        }
        [data-theme="dark"] .theme-toggle-btn:hover {
            background: rgba(245, 200, 0, 0.15);
            border-color: #F5C800;
        }
        [data-theme="dark"] .nav-link-custom {
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .nav-link-custom:hover {
            color: #F5C800 !important;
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
                var current = document.documentElement.getAttribute('data-theme') || 'light';
                var next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', next);
                localStorage.setItem('site-theme', next);

                // Thêm hiệu ứng ripple nhỏ
                btn.classList.add('clicked');
                setTimeout(function() { btn.classList.remove('clicked'); }, 300);
            });
        });
    })();
    </script>
