    <!-- Top AppBar Toolbar Full Width -->
    <header class="header-custom d-flex justify-content-between align-items-center w-100">
        <div>
            <a href="<?= url() ?>">
                <img src="<?= url('default_images/logo.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="max-height:55px;width:auto;">
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">
            <!-- Nút chuyển đổi Dark/Light Mode -->
            <button id="themeToggleBtn"
                    class="btn theme-toggle-btn"
                    aria-label="Chuyển đổi chế độ sáng/tối"
                    title="Chuyển đổi chế độ sáng/tối">
                <span class="theme-icon-sun"><i class="fas fa-sun"></i></span>
                <span class="theme-icon-moon"><i class="fas fa-moon"></i></span>
            </button>

            <?php if (!(isset($isLoginPage) && $isLoginPage)): ?>
            <a href="<?= url() ?>" class="btn btn-header-login px-4 py-2">
                &lt;--- Quay lại
            </a>
            <?php endif; ?>
        </div>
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

        .btn-header-login {
            border: 2px solid #ffffff;
            background-color: #ffffff;
            color: #16538E;
            border-radius: 50px;
            font-weight: 700;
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
        [data-theme="dark"] .nav-link-custom {
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .nav-link-custom:hover {
            color: #F49819 !important;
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
