    <!-- Top AppBar Toolbar Full Width -->
    <header class="header-custom d-flex justify-content-between align-items-center w-100">
        <div>
            <a href="<?= url() ?>">
                <img src="<?= url('images/logo.png') ?>" alt="<?= APP_NAME ?>" style="max-height:50px;width:auto;">
            </a>
        </div>
        
        <nav class="d-none d-md-flex gap-4">
            <a class="nav-link-custom text-decoration-none" href="<?= url('tai-lieu') ?>">Tài liệu</a>
            <a class="nav-link-custom text-decoration-none" href="<?= url('tin-tuc') ?>">Tin tức</a>
        </nav>
        
        <div>
            <a href="<?= url() ?>" class="btn bg-primary-custom text-white btn-custom px-4 py-2">
                Xem Trung tâm
            </a>
        </div>
    </header>
