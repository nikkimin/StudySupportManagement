<?php $currentUser = $currentUser ?? []; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title><?= e($title ?? APP_NAME) ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    <style>
        :root {
            --primary: #1A3464;
            --primary-container: #F5C800;
            --on-primary: #ffffff;
            --on-primary-container: #0d1c38;
            --secondary: #F5C800;
            --secondary-container: #FFF4B3;
            --on-secondary-container: #1A3464;
            --tertiary: #D4A800;
            --tertiary-container: #FFF4B3;
            --surface: #FFFEF5;
            --on-surface: #0d1c38;
            --surface-variant: #EEF0F5;
            --on-surface-variant: #2A4070;
            --surface-container-lowest: #ffffff;
            --surface-container-low: #F5F7FF;
            --surface-container-high: #E8EBF5;
            --outline: #6B7A99;
            --outline-variant: #C5CCE0;
            --error: #ba1a1a;
            
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 72px;
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: var(--surface);
            color: var(--on-surface);
            overflow-x: hidden;
        }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        
        /* Typography Utilities */
        .text-primary-custom { color: var(--primary) !important; }
        .text-outline { color: var(--outline) !important; }
        .text-on-surface-variant { color: var(--on-surface-variant) !important; }
        .text-on-surface { color: var(--on-surface) !important; }
        
        /* Background Utilities */
        .bg-primary-custom { background-color: var(--primary) !important; color: white !important; }
        .bg-surface-container-low { background-color: var(--surface-container-low); }
        .bg-surface-container-lowest { background-color: var(--surface-container-lowest); }
        
        /* ═══ Sidebar ═══ */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--surface-container-low);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(195, 201, 176, 0.4);
            transition: width .3s cubic-bezier(.4,0,.2,1);
            overflow-x: hidden;
        }
        
        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: var(--on-surface-variant);
            font-weight: 500;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.2s;
            margin-bottom: 5px;
            white-space: nowrap;
        }
        .sidebar-nav-link:hover {
            color: var(--primary);
            transform: translateX(4px);
        }
        .sidebar-nav-link.active {
            background-color: var(--primary-container) !important;
            color: var(--primary) !important;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(245,200,0,0.35);
        }
        .sidebar-nav-link.active:hover { transform: none; }
        .sidebar-nav-link.active .material-symbols-outlined { font-variation-settings: 'FILL' 1; }
        
        .nav-category {
            font-size: 0.65rem;
            font-weight: 800;
            color: var(--outline);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 20px 20px 8px 20px;
            white-space: nowrap;
        }

        /* ═══ Sidebar Collapse ═══ */
        .sidebar.sidebar-collapsed {
            width: var(--sidebar-collapsed-width);
            padding-left: 8px;
            padding-right: 8px;
        }
        .sidebar.sidebar-collapsed .brand-logo,
        .sidebar.sidebar-collapsed .nav-label,
        .sidebar.sidebar-collapsed .nav-category {
            opacity: 0;
            width: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .sidebar.sidebar-collapsed .sidebar-nav-link {
            justify-content: center;
            padding: 12px;
            gap: 0;
            border-radius: 8px;
            position: relative;
        }
        /* Tooltip on hover when collapsed */
        .sidebar.sidebar-collapsed .sidebar-nav-link::after {
            content: attr(data-label);
            position: absolute;
            left: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%);
            background: var(--on-surface);
            color: var(--surface);
            padding: 6px 12px;
            border-radius: 4px;
            font-size: .8rem;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity .15s;
            z-index: 9999;
        }
        .sidebar.sidebar-collapsed .sidebar-nav-link:hover::after {
            opacity: 1;
        }
        .sidebar.sidebar-collapsed .sidebar-bottom .nav-label {
            display: none !important;
        }

        /* ═══ Main Wrapper ═══ */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .3s cubic-bezier(.4,0,.2,1);
        }
        .main-wrapper.main-collapsed {
            margin-left: var(--sidebar-collapsed-width);
        }
        
        /* ═══ Topbar ═══ */
        .topbar {
            height: 70px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(195, 201, 176, 0.3);
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
        }
        
        .search-box {
            background-color: var(--surface-container-low);
            border-radius: 50px;
            padding: 8px 20px 8px 45px;
            border: 1px solid transparent;
            font-weight: 500;
            width: 300px;
        }
        .search-box:focus {
            outline: none;
            border-color: rgba(72, 104, 0, 0.3);
            box-shadow: 0 0 0 3px rgba(155, 211, 44, 0.15);
        }
        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--outline);
        }

        /* Toggle Button */
        .sidebar-toggle-btn {
            border: none;
            background: transparent;
            color: var(--on-surface-variant);
            padding: 6px;
            border-radius: 6px;
            cursor: pointer;
            transition: background .15s;
        }
        .sidebar-toggle-btn:hover {
            background: var(--surface-container-high);
        }
        
        /* Reusable Card */
        .card-custom {
            background-color: var(--surface-container-lowest);
            border: 1px solid rgba(195, 201, 176, 0.2);
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            padding: 24px;
        }

        /* ═══ Mobile ═══ */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,.4);
            z-index: 1035;
        }
        .sidebar-overlay.show { display: block; }

        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width) !important;
            }
            .sidebar.mobile-open {
                transform: translateX(0);
            }
            .sidebar.mobile-open .brand-logo,
            .sidebar.mobile-open .nav-label,
            .sidebar.mobile-open .nav-category {
                opacity: 1 !important;
                width: auto !important;
            }
            .main-wrapper {
                margin-left: 0 !important;
            }
        }

        /* ─── Extra variables for new views ─── */
        :root {
            --secondary-container: #FFF4B3;
            --on-secondary-container: #1A3464;
            --tertiary-fixed: #F5C800;
            --on-tertiary-fixed: #0d1c38;
            --surface-container: #EEF0FA;
            --primary-fixed: #F5C800;
            --on-primary-fixed: #0d1c38;
            --secondary-fixed: #FFF4B3;
            --on-secondary-fixed: #1A3464;
            --secondary-fixed-dim: #FFE566;
            --inverse-surface: #1A3464;
            --inverse-on-surface: #F5F7FF;
            --error-container: #ffdad6;
            --on-error-container: #93000a;
        }

        /* Flash alerts */
        .alert { border-radius: 50px !important; border: none !important; }
        .alert-success { background: #d4edda !important; color: #155724 !important; }
        .alert-danger  { background: #ffdad6 !important; color: #93000a !important; }
        .alert-warning { background: #FFF4B3 !important; color: #1A3464 !important; }
        .alert-info    { background: var(--surface-container-high) !important; color: var(--on-surface) !important; }

        /* Hover effects */
        .hover-row { transition: background 0.15s; }
        .hover-row:hover { background: var(--surface-container-low) !important; }
        .dropdown-item.active-dropdown { background: var(--primary-container); color: var(--on-primary-fixed); font-weight: 700; }
        
        /* Form controls */
        .form-control-custom {
            border-radius: 6px !important;
            border: 1.5px solid var(--outline-variant) !important;
            background: var(--surface-container-low) !important;
            padding: 10px 14px !important;
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
        .form-control-custom:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(72,104,0,0.1) !important;
            background: white !important;
        }
        .form-control-custom.is-invalid { border-color: var(--error) !important; }

    </style>
</head>
<body>

    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

    <!-- ═══ Sidebar ═══ -->
    <aside class="sidebar py-4 px-3" id="adminSidebar">
        <!-- Brand -->
        <div class="px-3 mb-4">
            <a href="<?= url('admin/dashboard') ?>" class="text-decoration-none">
                <img src="<?= url('images/logo.svg') ?>" alt="<?= APP_NAME ?>" style="max-width:180px;height:auto;" class="brand-logo d-block">
            </a>
        </div>
        
        <!-- Navigation -->
        <nav class="d-flex flex-column flex-grow-1 overflow-auto mt-2">
            <a href="<?= url('admin/dashboard') ?>" class="sidebar-nav-link <?= activeGroup('admin/dashboard') ? 'active' : '' ?>" data-label="Tổng quan">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="nav-label">Tổng quan</span>
            </a>
            
            <div class="nav-category">Quản lý hệ thống</div>
            <a href="<?= url('admin/users') ?>" class="sidebar-nav-link <?= activeGroup('admin/users') ? 'active' : '' ?>" data-label="Quản lý Người dùng">
                <span class="material-symbols-outlined">group</span>
                <span class="nav-label">Quản lý Người dùng</span>
            </a>
            <a href="<?= url('admin/billboards') ?>" class="sidebar-nav-link <?= activeGroup('admin/billboards') ? 'active' : '' ?>" data-label="Quản lý Billboard">
                <span class="material-symbols-outlined">view_carousel</span>
                <span class="nav-label">Quản lý Billboard</span>
            </a>
            <a href="<?= url('admin/news') ?>" class="sidebar-nav-link <?= activeGroup('admin/news') ? 'active' : '' ?>" data-label="Quản lý Tin tức">
                <span class="material-symbols-outlined">newspaper</span>
                <span class="nav-label">Quản lý Tin tức</span>
            </a>
            <a href="<?= url('admin/documents') ?>" class="sidebar-nav-link <?= activeGroup('admin/documents') ? 'active' : '' ?>" data-label="Quản lý Tài liệu">
                <span class="material-symbols-outlined">description</span>
                <span class="nav-label">Quản lý Tài liệu</span>
            </a>
            
            <div class="nav-category">Phục vụ học tập</div>
            <a href="<?= url('admin/courses') ?>" class="sidebar-nav-link <?= activeGroup('admin/courses') ? 'active' : '' ?>" data-label="Chương trình Khóa học">
                <span class="material-symbols-outlined">menu_book</span>
                <span class="nav-label">Chương trình Khóa học</span>
            </a>
            <a href="<?= url('admin/classes') ?>" class="sidebar-nav-link <?= activeGroup('admin/classes') ? 'active' : '' ?>" data-label="Lớp học">
                <span class="material-symbols-outlined">developer_board</span>
                <span class="nav-label">Lớp học</span>
            </a>

            
            <div class="nav-category">Báo cáo thống kê</div>
            <a href="<?= url('admin/reports') ?>" class="sidebar-nav-link <?= activeGroup('admin/reports') ? 'active' : '' ?>" data-label="Báo cáo Chỉ số">
                <span class="material-symbols-outlined">bar_chart</span>
                <span class="nav-label">Báo cáo Chỉ số</span>
            </a>
        </nav>
        
        <!-- Bottom Action -->
        <div class="mt-auto border-top pt-3 sidebar-bottom" style="border-color: rgba(195, 201, 176, 0.3) !important;">
            <a href="<?= url('auth/logout') ?>" class="sidebar-nav-link text-danger" data-label="Đăng xuất">
                <span class="material-symbols-outlined">logout</span>
                <span class="nav-label">Đăng xuất</span>
            </a>
        </div>
    </aside>

    <!-- ═══ Main Wrapper ═══ -->
    <div class="main-wrapper" id="adminMainWrapper">
        <!-- Topbar -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <!-- Toggle Button -->
                <button class="sidebar-toggle-btn" id="sidebarToggle" onclick="toggleAdminSidebar()">
                    <span class="material-symbols-outlined fs-4">menu</span>
                </button>
            </div>
            
            <!-- User Menu -->
            <div class="d-flex align-items-center gap-4">
                <button class="btn btn-link link-secondary p-0 position-relative text-decoration-none">
                    <span class="material-symbols-outlined fs-5">notifications</span>
                    <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                </button>
                <div class="d-flex align-items-center gap-3" style="cursor:pointer;" onclick="window.location.href='<?= url('profile') ?>'">
                    <div class="text-end d-none d-sm-block">
                        <div class="fw-bold" style="font-size:0.9rem; color:var(--on-surface);"><?= e($currentUser['full_name'] ?? $currentUser['name'] ?? 'Admin') ?></div>
                        <div style="font-size:0.65rem; color:var(--outline); text-transform:uppercase; letter-spacing:0.5px; font-weight:700;">Administrator</div>
                    </div>
                    <?= renderAvatar($currentUser['avatar'] ?? null, $currentUser['full_name'] ?? $currentUser['name'] ?? 'Admin', 40, '0.75rem') ?>
                </div>
            </div>
        </header>

        <!-- Content Area -->
        <main class="flex-grow-1 p-4 p-md-5">
            <div class="mb-4">
                <?= flashMessage() ?>
            </div>

            <?= $content ?>
        </main>
        
        <footer class="py-4 text-center border-top" style="border-color: rgba(195, 201, 176, 0.3) !important; background: var(--surface-container-lowest);">
            <p class="text-outline mb-0" style="font-size: 0.85rem;">Design and Develop by <span class="fw-bold" style="color:var(--primary);">Team3</span> - Version 0.1</p>
        </footer>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // ═══ Sidebar Toggle ═══
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const main    = document.getElementById('adminMainWrapper');
        const overlay = document.getElementById('sidebarOverlay');

        if (window.innerWidth < 992) {
            // Mobile: slide in/out
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('show');
        } else {
            // Desktop: collapse/expand
            sidebar.classList.toggle('sidebar-collapsed');
            main.classList.toggle('main-collapsed');
        }
    }

    function closeMobileSidebar() {
        document.getElementById('adminSidebar').classList.remove('mobile-open');
        document.getElementById('sidebarOverlay').classList.remove('show');
    }

    // Close mobile sidebar on resize to desktop
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) closeMobileSidebar();
    });
    </script>
</body>
</html>