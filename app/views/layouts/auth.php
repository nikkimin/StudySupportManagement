<!DOCTYPE html>
<html lang="vi" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php require_once BASE_PATH . '/app/views/partials/csrf_protection.php'; ?>
    <title><?= e($title ?? 'Đăng nhập') ?> | <?= APP_NAME ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= url('default_images/logo-small.svg') ?>">
    
    <!-- Preload Fonts & Material Symbols (Khắc phục lỗi preload và FOUT flash ligature icons) -->
    <link rel="preload" href="<?= e(asset('fonts/material-symbols-outlined.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/material-symbols.css')) ?>?v=<?= file_exists(PUBLIC_PATH . '/css/material-symbols.css') ? filemtime(PUBLIC_PATH . '/css/material-symbols.css') : '1.0' ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">
    <link href="<?= e(asset('css/dashboard.css')) ?>" rel="stylesheet">

    <!-- Script áp dụng theme trước khi render (tránh flash) -->
    <script>
        (function() {
            var t = localStorage.getItem('site-theme') || 'light';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #F0F6FC 0%, #E2EFFE 50%, #EDF5FF 100%);
            color: #0d1c38;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        :root {
            --surface-container-lowest: #ffffff;
            --surface-container-low: #F0F3FC;
            --surface-container: #EEF0FA;
        }
        [data-theme="dark"] {
            --surface-container-lowest: #161b27;
            --surface-container-low: #0c1629;
            --surface-container: #1e2433;
        }

        /* Hero & CTA Buttons dùng chung */
        .btn-hero-primary {
            background: linear-gradient(135deg, #F49819 0%, #e65c00 100%);
            color: #ffffff !important;
            border: 1px solid #F49819;
            border-radius: 50px;
            box-shadow: 0 4px 16px rgba(244, 152, 25, 0.35);
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
        }
        .btn-hero-primary:hover {
            background: linear-gradient(135deg, #d9840f 0%, #cf5200 100%);
            color: #ffffff !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 22px rgba(244, 152, 25, 0.45);
        }
        .btn-hero-outline {
            background: rgba(255, 255, 255, 0.08);
            color: #ffffff !important;
            border: 1px solid rgba(255, 255, 255, 0.4);
            border-radius: 50px;
            transition: all 0.25s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-hero-outline:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #ffffff !important;
            transform: translateY(-2px);
        }
        
        /* Chuyển đổi Color Scheme từ Tailwind sang Bootstrap CSS Custom */
        .text-primary-custom { color: #16538E !important; }
        .text-light-green { color: #F49819 !important; }
        .bg-primary-custom { background-color: #16538E !important; }
        .btn-primary-custom { background-color: #16538E !important; color: #ffffff !important; border: none !important; }
        .btn-primary-custom:hover { background-color: #124373 !important; color: #ffffff !important; }
        .bg-footer { background-color: #EEF0FA; } 
        .lumina-gradient { background: linear-gradient(135deg, #16538E 0%, #1698DC 100%); }
        
        /* Header */
        .header-custom {
            background: #F49819 !important;
            backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0px 4px 20px rgba(244, 152, 25, 0.35);
            padding: 10px 5% !important; 
            position: sticky;
            top: 0;
            z-index: 1030;
            transition: all 0.3s ease;
        }
        
        /* Card Layout */
        .main-card {
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0px 24px 48px rgba(26,52,100,0.10);
            min-height: 600px; 
            border: none;
            overflow: hidden;
        }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.4);
            max-width: 450px;
        }
        
        /* Forms & Buttons */
        .btn-custom {
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 4px 15px rgba(26, 52, 100, 0.2);
            position: relative;
            overflow: hidden; 
            z-index: 1;
        }
        
        .btn-custom::after {
            content: '';
            position: absolute;
            top: 0;
            left: -150%;
            width: 60%;
            height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg); 
            z-index: -1;
            transition: left 0.6s ease-in-out; 
        }

        .btn-custom:hover::after {
            left: 150%;
        }
        
        .form-control-custom {
            border-radius: 50px;
            padding: 18px 24px;
            background-color: #F5F7FF;
            border: 1px solid rgba(197, 204, 224, 0.3);
            color: #1a1c18;
            font-weight: 500;
        }
        .form-control-custom:focus {
            box-shadow: 0 0 0 4px rgba(22, 152, 220, 0.2);
            border-color: #1698DC;
            background-color: #fff;
        }
        
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        
        /* Custom Footer Styling */
        .footer-custom {
            background-color: #002d57 !important; /* Xanh Navy thương hiệu (Light mode) */
            color: #e2e8f0 !important;
            font-size: 0.9rem;
            line-height: 1.6;
            padding: 64px 40px;
        }

        .footer-custom .footer-title {
            color: #ffffff !important;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }

        /* Đường gạch ngang nhỏ dưới tiêu đề giống mẫu */
        .footer-custom .footer-divider {
            height: 1px;
            background-color: rgba(255, 255, 255, 0.2);
            width: 100%;
        }

        .footer-custom .text-orange {
            color: #F49819 !important; /* Màu cam thương hiệu */
        }

        /* Danh sách link */
        .footer-custom .footer-links-list {
            margin-bottom: 0;
        }

        .footer-custom .footer-links-list li {
            margin-bottom: 8px;
        }

        .footer-custom .footer-links-list a {
            color: #cbd5e1 !important;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s ease;
        }

        .footer-custom .footer-links-list a:hover {
            color: #F49819 !important; /* Đổi màu sang cam khi hover */
            transform: translateX(4px);
        }

        /* ============================================================
           DARK MODE — GLOBAL STYLES
           Nguyên tắc: nền tối → chữ sáng | nền sáng → chữ tối
           ============================================================ */

        /* Targeted smooth transition without layout thrashing */
        body, header, footer, .card, .main-card, .btn, .nav-link,
        .feature-card, .teacher-card, .home-news-card, .home-doc-card,
        .about-intro-section, .about-value-box, .proof-stat-card,
        .achievement-card, .testimonial-card, .course-public-card,
        .home-edu-container, .login-edu-container {
            transition: background-color 0.25s ease, color 0.2s ease,
                        border-color 0.25s ease;
        }

        /* Khi đang chuyển theme (theme-transitioning): tạm tắt transition các phần tử phức tạp để tránh lag giật */
        html.theme-transitioning *,
        html.theme-transitioning *::before,
        html.theme-transitioning *::after {
            transition: none !important;
        }

        /* ── Body ── */
        [data-theme="dark"] body {
            background: linear-gradient(135deg, #060b14 0%, #0a1426 50%, #0d1b34 100%) !important;
            color: #e2e8f0 !important;
        }

        /* ── Typography chung ── */
        [data-theme="dark"] h1, [data-theme="dark"] h2,
        [data-theme="dark"] h3, [data-theme="dark"] h4,
        [data-theme="dark"] h5, [data-theme="dark"] h6 {
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] p,
        [data-theme="dark"] span,
        [data-theme="dark"] li,
        [data-theme="dark"] td,
        [data-theme="dark"] th {
            color: #e2e8f0;
        }
        [data-theme="dark"] .text-dark    { color: #f1f5f9 !important; }
        [data-theme="dark"] .text-secondary { color: #cbd5e1 !important; }
        [data-theme="dark"] .text-muted   { color: #94a3b8 !important; }
        [data-theme="dark"] small, [data-theme="dark"] .small { color: #94a3b8 !important; }

        /* ── Labels & Form ── */
        [data-theme="dark"] label,
        [data-theme="dark"] .form-label  { color: #f1f5f9 !important; }

        [data-theme="dark"] .form-control-custom {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] .form-control-custom::placeholder { color: #64748b !important; }
        [data-theme="dark"] .form-control-custom:focus {
            background-color: #252d42 !important;
            border-color: #F49819 !important;
            box-shadow: 0 0 0 4px rgba(245,200,0,0.15) !important;
        }

        [data-theme="dark"] .form-control,
        [data-theme="dark"] input[type="text"],
        [data-theme="dark"] input[type="search"],
        [data-theme="dark"] input[type="email"] {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] .form-control::placeholder { color: #64748b !important; }

        [data-theme="dark"] .form-select {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] .form-select option {
            background-color: #1e2433;
            color: #f1f5f9;
        }

        [data-theme="dark"] .input-group-text {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: #94a3b8 !important;
        }

        [data-theme="dark"] .form-check-input {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.25) !important;
        }
        [data-theme="dark"] .form-check-input:checked {
            background-color: #16538E !important;
            border-color: #16538E !important;
        }
        [data-theme="dark"] .form-check-label { color: #cbd5e1 !important; }

        /* ── Nút toggle mật khẩu ── */
        [data-theme="dark"] .btn-link.text-muted { color: #94a3b8 !important; }

        /* ── Card login ── */
        [data-theme="dark"] .main-card {
            background-color: #0c1629 !important;
            box-shadow: 0px 24px 48px rgba(0,0,0,0.6) !important;
            border: 1px solid rgba(255,255,255,0.1) !important;
        }
        [data-theme="dark"] .card-body { color: #e2e8f0 !important; }

        /* ── Divider (login) ── */
        [data-theme="dark"] hr {
            border-color: rgba(255,255,255,0.15) !important;
            opacity: 1 !important;
        }
        [data-theme="dark"] .position-relative span.bg-white {
            background-color: #161b27 !important;
            color: #94a3b8 !important;
        }

        /* ── Alert / Flash ── */
        [data-theme="dark"] .alert {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.1) !important;
            color: #e2e8f0 !important;
        }

        /* ── Modal ── */
        [data-theme="dark"] .modal-content {
            background-color: #0c1629 !important;
            border-color: rgba(255,255,255,0.1) !important;
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .modal-header {
            border-bottom-color: rgba(255,255,255,0.1) !important;
        }
        [data-theme="dark"] .modal-footer {
            border-top-color: rgba(255,255,255,0.1) !important;
        }
        [data-theme="dark"] .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        [data-theme="dark"] .btn-light {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] .btn-light:hover {
            background-color: #2a3447 !important;
            color: #ffffff !important;
        }

        /* ── HR ── */
        [data-theme="dark"] hr { border-color: rgba(255,255,255,0.12) !important; }

        /* ── Footer ── */
        [data-theme="dark"] .footer-custom {
            background-color: #070d18 !important; /* Màu đen tối cho chế độ tối */
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }
        [data-theme="dark"] .footer-custom h5,
        [data-theme="dark"] .footer-custom h6 { color: #f1f5f9 !important; }
        [data-theme="dark"] .footer-custom p,
        [data-theme="dark"] .footer-custom a,
        [data-theme="dark"] .footer-custom div { color: #cbd5e1 !important; }
        [data-theme="dark"] .footer-custom a:hover { color: #F49819 !important; }

        /* ── Search section (tin-tức / tài-liệu) ── */
        [data-theme="dark"] .search-section {
            background: #161b27 !important;
            border-color: rgba(255,255,255,0.08) !important;
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] .search-section .form-label  { color: #cbd5e1 !important; }
        [data-theme="dark"] .search-section .form-control,
        [data-theme="dark"] .search-section .form-select  {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] .search-section .input-group-text {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: #94a3b8 !important;
        }
        [data-theme="dark"] .search-section .form-control::placeholder { color: #64748b !important; }

        /* ── Tài liệu — Sidebar ── */
        [data-theme="dark"] .doc-sidebar {
            background: #161b27 !important;
            border-color: rgba(255,255,255,0.08) !important;
        }
        [data-theme="dark"] .doc-sidebar h5 { color: #94a3b8 !important; }
        [data-theme="dark"] .doc-sidebar .list-group-item {
            background-color: transparent !important;
            color: #cbd5e1 !important;
        }
        [data-theme="dark"] .doc-sidebar .list-group-item.active {
            background-color: rgba(130,180,64,0.2) !important;
            color: #16538E !important;
        }
        [data-theme="dark"] .doc-sidebar .list-group-item:hover:not(.active) {
            background-color: rgba(255,255,255,0.05) !important;
            color: #f1f5f9 !important;
        }

        /* ── Tài liệu — Card ── */
        [data-theme="dark"] .doc-card {
            background: #161b27 !important;
            border-color: rgba(255,255,255,0.08) !important;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.3) !important;
        }
        [data-theme="dark"] .doc-card h5,
        [data-theme="dark"] .doc-card h5 a { color: #f1f5f9 !important; }
        [data-theme="dark"] .doc-card p,
        [data-theme="dark"] .doc-card span  { color: #cbd5e1 !important; }

        /* Search bar dạng .card.shadow-sm trong tài liệu */
        [data-theme="dark"] .col-md-9 > .card,
        [data-theme="dark"] .card.shadow-sm {
            background: #161b27 !important;
            border-color: rgba(255,255,255,0.08) !important;
        }
        [data-theme="dark"] .input-group-text.bg-light {
            background-color: #1e2433 !important;
            border-color: rgba(255,255,255,0.12) !important;
            color: #94a3b8 !important;
        }
        [data-theme="dark"] .form-control.bg-light {
            background-color: #1e2433 !important;
            color: #f1f5f9 !important;
        }
        [data-theme="dark"] .form-control.bg-light::placeholder { color: #64748b !important; }

        /* ── Tin tức — Card ── */
        [data-theme="dark"] .news-card {
            background: #161b27 !important;
            border-color: rgba(255,255,255,0.08) !important;
        }
        [data-theme="dark"] .news-card .card-body { background: #161b27 !important; }
        [data-theme="dark"] .news-card h5.card-title { color: #16538E !important; }
        [data-theme="dark"] .news-card .card-text,
        [data-theme="dark"] .news-card p           { color: #cbd5e1 !important; }
        [data-theme="dark"] .news-card .text-muted  { color: #94a3b8 !important; }

        /* ── Detail pages — news & document ── */
        [data-theme="dark"] .news-detail-container,
        [data-theme="dark"] .doc-detail-container {
            background-color: #0d1117 !important;
        }
        [data-theme="dark"] .news-detail-title,
        [data-theme="dark"] .doc-detail-title      { color: #16538E !important; }
        [data-theme="dark"] .news-detail-meta,
        [data-theme="dark"] .doc-detail-meta       { color: #94a3b8 !important; border-color: rgba(255,255,255,0.1) !important; }
        [data-theme="dark"] .news-detail-body,
        [data-theme="dark"] .doc-detail-body       { color: #e2e8f0 !important; }
        [data-theme="dark"] .news-detail-body strong,
        [data-theme="dark"] .doc-detail-body strong { color: #16538E !important; }
        [data-theme="dark"] .news-detail-body table td,
        [data-theme="dark"] .news-detail-body table th,
        [data-theme="dark"] .doc-detail-body table td,
        [data-theme="dark"] .doc-detail-body table th {
            border-color: rgba(255,255,255,0.12) !important;
            color: #e2e8f0 !important;
        }
        [data-theme="dark"] .news-detail-body table,
        [data-theme="dark"] .doc-detail-body table {
            background-color: #161b27 !important;
        }
        [data-theme="dark"] .back-link { color: #16538E !important; border-color: rgba(255,255,255,0.12) !important; }
        [data-theme="dark"] .back-link:hover { color: #a3d060 !important; }

        /* Doc embed wrapper (nền tối cố định — giữ nguyên) */
        [data-theme="dark"] .doc-embed-wrapper {
            background-color: #1a1c18 !important;
            border-color: rgba(255,255,255,0.1) !important;
        }

        /* ── Text inline style overrides ── */
        [data-theme="dark"] a.text-dark,
        [data-theme="dark"] .text-dark.hover-green { color: #f1f5f9 !important; }
        [data-theme="dark"] h5[style*="color: #1a1c18"],
        [data-theme="dark"] h5[style*="color:#1a1c18"] { color: #f1f5f9 !important; }
        [data-theme="dark"] p[style*="color: #1a1c18"],
        [data-theme="dark"] p[style*="color:#1a1c18"]   { color: #e2e8f0 !important; }

        /* ── Container fluid ── */
        [data-theme="dark"] .container-fluid { color: #e2e8f0; }
    </style>
</head>
<body>

    <?php require_once __DIR__ . '/../partials/header.php'; ?>

    <?php 
        $isLogin = isset($isLoginPage) && $isLoginPage; 
        $isHome  = isset($isHomePage) && $isHomePage;
        $isRoadmap = isset($isRoadmapPage) && $isRoadmapPage;
        $isFullBleed = $isLogin || $isHome || $isRoadmap;

        // Tạo một mảng chứa các trang muốn hiển thị FULL màn hình public rộng rãi
        $fullWidthPages = [
            'tin-tuc', 'news', 'tai-lieu', 'document', 'courses', 'lo-trinh', 
            'giao-vien', 'gioi-thieu', 'course-registration', 'thank-you', 
            'support', 'dang-ky', 'cam-on'
        ];
        $isFullWidth = false;

        foreach ($fullWidthPages as $page) {
            if (strpos($_SERVER['REQUEST_URI'] ?? '', $page) !== false) {
                $isFullWidth = true;
                break;
            }
        }

        // Ưu tiên check biến cứng được truyền trực tiếp từ Controller (nếu có)
        if (isset($isNewsPage) && $isNewsPage === true) $isFullWidth = true;
        if (isset($isDocumentPage) && $isDocumentPage === true) $isFullWidth = true;
        if (isset($isLoginPage) && $isLoginPage === true) $isFullWidth = true;
        if (isset($isCoursePage) && $isCoursePage === true) $isFullWidth = true;
        if (isset($isHomePage) && $isHomePage === true) $isFullWidth = true;
        if (isset($isAboutPage) && $isAboutPage === true) $isFullWidth = true;
        if (isset($isTeachersPage) && $isTeachersPage === true) $isFullWidth = true;
        if (isset($isRoadmapPage) && $isRoadmapPage === true) $isFullWidth = true;

        if ($isFullBleed) {
            $mainClass = 'flex-grow-1 d-flex align-items-stretch p-0';
        } elseif ($isFullWidth) {
            $mainClass = 'flex-grow-1 w-100 d-block p-0';
        } else {
            $mainClass = 'flex-grow-1 d-flex align-items-center px-3 pb-3 p-md-5 justify-content-center';
        }
    ?>
    <main class="<?= $mainClass ?>">
        <?php if ($isFullWidth): ?>
            
            <div class="<?= $isFullBleed ? 'container-fluid p-0' : 'w-100' ?>">
                <?= $content ?>
            </div>

        <?php else: ?>
            
            <div class="container p-0" style="max-width: 550px;">
                <div class="card main-card">
                    <div class="card-body p-4 p-md-5 d-flex flex-column justify-content-center">
                        <div class="w-100 mx-auto" style="max-width: 450px;">
                            <div class="mb-3">
                                <?= flashMessage() ?>
                            </div>
                            <?= $content ?>
                        </div>
                    </div>
                </div>
            </div>

        <?php endif; ?>
    </main>

    <?php require_once __DIR__ . '/../partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>