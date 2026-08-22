    <!-- Top AppBar Toolbar Full Width -->
    <header class="header-custom d-flex justify-content-between align-items-center w-100">
        <div>
            <a href="<?= url() ?>">
                <img src="<?= url('default_images/logo.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="max-height:55px;width:auto;">
            </a>
        </div>

        <div class="d-flex align-items-center gap-3">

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




    </style>


