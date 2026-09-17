<?php 
$currentUser = $currentUser ?? [];
$cleanUserName = clean_user_name($currentUser['full_name'] ?? $currentUser['name'] ?? 'Giảng viên');
$roleBadge = role_badge_info($currentUser['role'] ?? 'teacher');
$sidebarState = $_COOKIE['teacher_sidebar_state'] ?? 'expanded';
$sidebarClass = ($sidebarState === 'collapsed') ? 'sidebar-collapsed' : '';
$mainClass = ($sidebarState === 'collapsed') ? 'main-collapsed' : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <?php require_once BASE_PATH . '/app/views/partials/csrf_protection.php'; ?>
    <title><?= e($title ?? APP_NAME) ?></title>
    
    <!-- Script áp dụng theme trước khi render (tránh chớp sáng FOUC) -->
    <script>
        (function() {
            var t = localStorage.getItem('site-theme') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="<?= e(asset('css/dashboard.css')) ?>" rel="stylesheet">
    <style>
        :root {
            --primary: #16538E;
            --primary-container: #F49819;
            --on-primary: #ffffff;
            --on-primary-container: #0d1c38;
            --secondary: #F49819;
            --secondary-bright: #F49819;
            --secondary-container: #E2EFFE;
            --on-secondary-container: #16538E;
            --tertiary: #D9800A;
            --tertiary-container: #E2EFFE;
            --on-tertiary-container: #0d1c38;
            --surface: #F0F6FC;
            --on-surface: #0d1c38;
            --on-surface-variant: #2A4070;
            --surface-container-lowest: #ffffff;
            --surface-container-low: #F5F7FF;
            --surface-container: #EEF0FA;
            --surface-container-high: #E8EBF5;
            --outline: #6B7A99;
            --outline-variant: #C5CCE0;
            --error: #ba1a1a;
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 72px;
        }
        body { font-family:'Plus Jakarta Sans',sans-serif; background-color:var(--surface); color:var(--on-surface); overflow-x:hidden; }
        .material-symbols-outlined { font-variation-settings:'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24; }

        /* Utilities */
        .text-primary-custom { color:var(--primary)!important; }
        .text-outline { color:var(--outline)!important; }
        .text-on-surface-variant { color:var(--on-surface-variant)!important; }
        /* Buttons */
        .bg-primary-custom { background-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary:hover { background-color: #1E6EBC !important; border-color: #1E6EBC !important; color: #ffffff !important; }
        .badge.bg-primary { background-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary-tonal, .btn-light-primary { background-color: #DCEEFE !important; border-color: #DCEEFE !important; color: #0d1c38 !important; }
        .btn-primary-tonal:hover, .btn-light-primary:hover { background-color: #B8D8F8 !important; border-color: #B8D8F8 !important; color: #0d1c38 !important; }

        /* Card */
        .card-custom { background-color:var(--surface-container-lowest); border:1px solid rgba(195,201,176,0.2); border-radius:10px; box-shadow:0 4px 20px rgba(0,0,0,0.02); padding:24px; }

        /* Sidebar — dark navy like admin */
        .sidebar { width:var(--sidebar-width); background:linear-gradient(180deg, #0d1c38 0%, #16538E 60%, #1a497a 100%); position:fixed; top:0; left:0; height:100vh; z-index:1040; display:flex; flex-direction:column; border-right:none; box-shadow:4px 0 20px rgba(13,28,56,0.25); transition:width .3s cubic-bezier(.4,0,.2,1); overflow:visible; }
        .sidebar.sidebar-collapsed { width:var(--sidebar-collapsed-width); padding-left:8px; padding-right:8px; overflow:visible!important; }
        .sidebar.sidebar-collapsed nav { overflow:visible!important; }
        .sidebar.sidebar-collapsed .nav-label { opacity:0; width:0; overflow:hidden; pointer-events:none; }
        .sidebar.sidebar-collapsed .nav-category { opacity:0; width:0; height:0; margin:0; padding:0; overflow:hidden; pointer-events:none; }
        .sidebar.sidebar-collapsed .sidebar-nav-link { justify-content:center; padding:12px; gap:0; border-radius:8px; position:relative; }
        .sidebar.sidebar-collapsed .sidebar-nav-link::after { content:attr(data-label); position:absolute; left:calc(100% + 12px); top:50%; transform:translateY(-50%); background:#0d1c38; color:#ffffff; padding:6px 14px; border-radius:6px; font-size:.8rem; font-weight:600; white-space:nowrap; opacity:0; pointer-events:none; transition:opacity .15s; z-index:9999; box-shadow:0 4px 12px rgba(0,0,0,0.2); }
        .sidebar.sidebar-collapsed .sidebar-nav-link:hover::after { opacity:1; }

        /* Nav links */
        .brand-logo-small { display: none; }
        .sidebar.sidebar-collapsed .brand-logo { display: none !important; }
        .sidebar.sidebar-collapsed .brand-logo-small { display: block !important; margin: 0 auto; }
        
        .sidebar-nav-link { display:flex; align-items:center; gap:12px; padding:10px 20px; color:rgba(255,255,255,0.65); font-weight:500; border-radius:50px; text-decoration:none; transition:all .2s; margin-bottom:2px; white-space:nowrap; }
        .sidebar-nav-link:hover { color:#ffffff; background:rgba(255,255,255,0.1); transform:translateX(4px); }
        .sidebar-nav-link.active {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: none !important;
            border-left: 4px solid var(--secondary-bright) !important;
            border-top-left-radius: 4px !important;
            border-bottom-left-radius: 4px !important;
        }
        .sidebar-nav-link.active:hover { transform: none; }
        .sidebar-nav-link.active .material-symbols-outlined {
            color: var(--secondary-bright) !important;
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        
        /* ═══ Sidebar Dropdown & Submenu ═══ */
        .sidebar-nav-link.active-parent {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
            font-weight: 600;
        }
        .sidebar-nav-link.active-parent .material-symbols-outlined:first-child {
            color: var(--secondary-bright);
        }
        .dropdown-chevron {
            transition: transform 0.25s ease;
        }
        .sidebar-dropdown-toggle.expanded-open .dropdown-chevron {
            transform: rotate(180deg);
        }
        .sidebar-submenu {
            display: none;
            margin-left: 20px;
            padding-left: 10px;
            border-left: 1.5px solid rgba(255, 255, 255, 0.15);
            margin-top: 4px;
            margin-bottom: 6px;
        }
        .sidebar-submenu.show {
            display: block;
            animation: fadeInDownSub 0.2s ease;
        }
        @keyframes fadeInDownSub {
            from { opacity: 0; transform: translateY(-4px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .sidebar-sub-link {
            display: flex;
            align-items: center;
            padding: 8px 12px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 500;
            font-size: 0.88rem;
            border-radius: 6px;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 2px;
            white-space: nowrap;
            position: relative;
        }
        .sidebar-sub-link::before {
            content: '';
            display: inline-block;
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.4);
            margin-right: 10px;
            flex-shrink: 0;
            transition: all 0.2s ease;
        }
        .sidebar-sub-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(3px);
        }
        .sidebar-sub-link:hover::before {
            background-color: var(--secondary-bright);
            transform: scale(1.4);
        }
        .sidebar-sub-link.active {
            background: rgba(255, 255, 255, 0.12) !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: none !important;
            border-left: 3px solid var(--secondary-bright) !important;
            border-top-left-radius: 3px !important;
            border-bottom-left-radius: 3px !important;
        }
        .sidebar-sub-link.active::before {
            background-color: var(--secondary-bright);
            box-shadow: 0 0 6px var(--secondary-bright);
            transform: scale(1.4);
        }
        .sidebar-sub-link.active:hover {
            transform: none;
        }

        /* ═══ Sidebar User Card ═══ */
        .sidebar-user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s ease;
            overflow: hidden;
            width: 100%;
        }
        .sidebar-user-card:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }
        .sidebar-user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
            border: 1.5px solid rgba(255, 255, 255, 0.25);
        }
        .sidebar-user-info {
            min-width: 0;
            flex: 1;
        }
        .sidebar-user-name {
            font-size: 0.84rem;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar-user-role {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.65);
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .sidebar.sidebar-collapsed .sidebar-user-card {
            padding: 8px 4px;
            justify-content: center;
            background: transparent;
            border-color: transparent;
        }
        .sidebar.sidebar-collapsed .sidebar-user-info {
            display: none !important;
        }
        .sidebar.sidebar-collapsed .sidebar-user-card::after {
            content: attr(data-label);
            position: absolute;
            left: calc(100% + 12px);
            top: 50%;
            transform: translateY(-50%);
            background: #0d1c38;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.15s ease;
            box-shadow: 0 4px 12px rgba(0,0,0,0.3);
            z-index: 10600;
        }
        .sidebar.sidebar-collapsed .sidebar-user-card:hover::after {
            opacity: 1;
        }
        .floating-menu-title {
            display: none;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: rgba(255, 255, 255, 0.45);
            padding: 6px 12px 8px 12px;
            margin-bottom: 6px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        }

        /* ═══ Sidebar Collapsed Dropdown Override ═══ */
        .sidebar.sidebar-collapsed .sidebar-submenu {
            display: none !important;
        }
        .sidebar.sidebar-collapsed .sidebar-submenu.floating-show {
            display: block !important;
            position: absolute;
            left: calc(100% + 14px);
            top: 0;
            width: 220px;
            margin: 0;
            padding: 10px;
            background: linear-gradient(145deg, #0d1c38, #112d52);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 14px;
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.45), 0 0 0 1px rgba(255, 255, 255, 0.05);
            z-index: 10500;
            animation: floatMenuIn 0.18s cubic-bezier(0.16, 1, 0.3, 1);
        }
        [data-theme="dark"] .sidebar.sidebar-collapsed .sidebar-submenu.floating-show {
            background: linear-gradient(145deg, #081326, #0e2140);
            border-color: rgba(123, 174, 232, 0.25);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.65);
        }
        @keyframes floatMenuIn {
            from { opacity: 0; transform: translateX(-8px) scale(0.96); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }
        .sidebar.sidebar-collapsed .sidebar-submenu.floating-show .floating-menu-title {
            display: block !important;
        }
        .sidebar.sidebar-collapsed .sidebar-dropdown-wrapper.is-open .sidebar-nav-link::after {
            opacity: 0 !important;
            display: none !important;
        }
        
        .nav-category { font-size:.65rem; font-weight:800; color:rgba(255,255,255,0.35); text-transform:uppercase; letter-spacing:1.5px; margin:12px 20px 6px 20px; white-space:nowrap; }

        /* ═══ Modern CTA Button (Tạo bài học mới) ═══ */
        .sidebar-cta-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            background: linear-gradient(135deg, #F49819 0%, #EA580C 100%);
            color: #ffffff !important;
            padding: 11px 12px;
            border-radius: 14px;
            text-decoration: none;
            box-shadow: 0 8px 24px -4px rgba(234, 88, 12, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.18);
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            position: relative;
            overflow: hidden;
        }
        .sidebar-cta-btn::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 50%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
            transform: skewX(-20deg);
            transition: left 0.6s ease;
        }
        .sidebar-cta-btn:hover::before {
            left: 150%;
        }
        .sidebar-cta-btn:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 12px 28px -4px rgba(234, 88, 12, 0.65), inset 0 1px 0 rgba(255, 255, 255, 0.4);
            color: #ffffff !important;
        }
        .cta-icon-wrapper {
            width: 38px; height: 38px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.22);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            backdrop-filter: blur(4px);
        }
        .cta-icon-wrapper .material-symbols-outlined {
            font-size: 1.3rem;
            color: #ffffff;
            transition: transform 0.3s ease;
        }
        .sidebar-cta-btn:hover .cta-icon-wrapper .material-symbols-outlined {
            transform: rotate(-15deg) scale(1.15);
        }
        .cta-text {
            display: flex;
            flex-direction: column;
            overflow: hidden;
            text-align: left;
            justify-content: center;
        }
        .cta-title {
            font-size: 1rem;
            font-weight: 800;
            line-height: 1.2;
            white-space: nowrap;
        }
        .cta-subtitle {
            font-size: 0.72rem;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.88);
            white-space: nowrap;
        }
        .cta-arrow {
            margin-left: auto;
            font-size: 1.15rem;
            opacity: 0.8;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }
        .sidebar-cta-btn:hover .cta-arrow {
            transform: translateX(4px);
            opacity: 1;
        }
        .cta-chevron {
            margin-left: auto;
            font-size: 1.4rem;
            opacity: 0.9;
            transition: transform 0.25s ease, opacity 0.25s ease;
        }
        .sidebar-dropdown-toggle.expanded-open .cta-chevron {
            transform: rotate(180deg);
        }
        [data-theme="dark"] .sidebar-cta-btn {
            background: linear-gradient(135deg, #F49819 0%, #D97706 100%);
            box-shadow: 0 8px 24px -4px rgba(244, 152, 25, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.25);
        }

        /* Hiển thị nút CTA thu gọn khi sidebar collapsed */
        .sidebar.sidebar-collapsed .sidebar-cta-btn {
            display: flex !important;
            position: relative;
            justify-content: center;
            align-items: center;
            padding: 0 !important;
            width: 44px !important;
            height: 44px !important;
            margin: 0 auto 12px auto !important;
            border-radius: 12px;
            box-shadow: 0 4px 16px -2px rgba(234, 88, 12, 0.6);
            gap: 0 !important;
        }
        .sidebar.sidebar-collapsed .sidebar-cta-btn .cta-text,
        .sidebar.sidebar-collapsed .sidebar-cta-btn .cta-arrow,
        .sidebar.sidebar-collapsed .sidebar-cta-btn .cta-chevron {
            display: none !important;
        }
        .sidebar.sidebar-collapsed .sidebar-cta-btn .cta-icon-wrapper {
            width: 100%;
            height: 100%;
            background: transparent;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar.sidebar-collapsed .sidebar-cta-btn::after {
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
            font-weight: 700;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity .15s;
            z-index: 9999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        }
        .sidebar.sidebar-collapsed .sidebar-cta-btn:hover::after {
            opacity: 1;
        }
        .sidebar.sidebar-collapsed .sidebar-bottom-section > .sidebar-nav-link .nav-label {
            display: none !important;
        }
        .sidebar.sidebar-collapsed .sidebar-bottom-section .sidebar-submenu.floating-show {
            top: auto !important;
            bottom: 0 !important;
        }

        /* ═══ Modern Logout Button ═══ */
        .sidebar-logout-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 10px 16px;
            border-radius: 14px;
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.25);
            color: #FCA5A5 !important;
            font-weight: 600;
            font-size: 0.92rem;
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
            margin-top: 4px;
            position: relative;
        }
        .sidebar-logout-btn .material-symbols-outlined {
            font-size: 1.3rem;
            color: #FCA5A5;
            transition: transform 0.25s ease, color 0.25s ease;
        }
        .sidebar-logout-btn:hover {
            background: linear-gradient(135deg, #DC2626 0%, #B91C1C 100%);
            border-color: rgba(239, 68, 68, 0.8);
            color: #ffffff !important;
            box-shadow: 0 8px 20px -4px rgba(220, 38, 38, 0.5);
            transform: translateY(-1px);
        }
        .sidebar-logout-btn:hover .material-symbols-outlined {
            color: #ffffff;
            transform: translateX(2px);
        }
        .sidebar.sidebar-collapsed .sidebar-logout-btn {
            justify-content: center;
            padding: 0 !important;
            width: 44px !important;
            height: 44px !important;
            margin: 0 auto !important;
            border-radius: 12px;
            gap: 0 !important;
        }
        .sidebar.sidebar-collapsed .sidebar-logout-btn .nav-label {
            display: none !important;
        }
        .sidebar.sidebar-collapsed .sidebar-logout-btn::after {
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
            font-weight: 700;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity .15s;
            z-index: 9999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        }
        .sidebar.sidebar-collapsed .sidebar-logout-btn:hover::after {
            opacity: 1;
        }

        /* Main */
        .main-wrapper { margin-left:var(--sidebar-width); min-height:100vh; display:flex; flex-direction:column; transition:margin-left .3s cubic-bezier(.4,0,.2,1); }
        .main-wrapper.main-collapsed { margin-left:var(--sidebar-collapsed-width); }

        /* Topbar */
        .topbar { height:70px; background:rgba(255,255,255,0.85); backdrop-filter:blur(16px); border-bottom:1px solid rgba(195,201,176,0.3); position:sticky; top:0; z-index:1030; display:flex; justify-content:space-between; align-items:center; padding:0 30px; }
        .sidebar-toggle-btn { border:none; background:var(--surface-container); color:var(--on-surface-variant); padding:6px; border-radius:6px; cursor:pointer; transition:background .15s; }
        .sidebar-toggle-btn:hover { background:var(--surface-container-high); }

        /* ═══ Topbar Quick Create Button ═══ */
        .topbar-quick-btn {
            display: inline-flex !important;
            align-items: center !important;
            gap: 6px !important;
            padding: 7px 18px !important;
            font-size: 0.84rem !important;
            font-weight: 600 !important;
            border-radius: 50px !important;
            border: none !important;
            background: linear-gradient(135deg, #F49819 0%, #EA580C 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(234, 88, 12, 0.35) !important;
            transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
            cursor: pointer;
            text-decoration: none !important;
            outline: none !important;
        }
        .topbar-quick-btn:hover,
        .topbar-quick-btn:focus,
        .topbar-quick-btn:active,
        .topbar-quick-btn.show,
        .dropdown.show > .topbar-quick-btn {
            background: linear-gradient(135deg, #F6A83E 0%, #F49819 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 6px 18px rgba(244, 152, 25, 0.45) !important;
            transform: translateY(-1px);
        }
        .topbar-quick-btn *,
        .topbar-quick-btn .material-symbols-outlined,
        .topbar-quick-btn:hover *,
        .topbar-quick-btn:focus *,
        .topbar-quick-btn:active *,
        .topbar-quick-btn.show * {
            color: #ffffff !important;
            fill: currentColor !important;
        }
        [data-theme="dark"] .topbar-quick-btn {
            background: linear-gradient(135deg, #F49819 0%, #EA580C 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(244, 152, 25, 0.4) !important;
        }
        [data-theme="dark"] .topbar-quick-btn:hover,
        [data-theme="dark"] .topbar-quick-btn:focus,
        [data-theme="dark"] .topbar-quick-btn:active,
        [data-theme="dark"] .topbar-quick-btn.show,
        [data-theme="dark"] .dropdown.show > .topbar-quick-btn {
            background: linear-gradient(135deg, #F6A83E 0%, #F49819 100%) !important;
            color: #ffffff !important;
            box-shadow: 0 6px 20px rgba(244, 152, 25, 0.55) !important;
        }
        [data-theme="dark"] .topbar .topbar-quick-btn .material-symbols-outlined,
        [data-theme="dark"] .topbar .topbar-quick-btn:hover .material-symbols-outlined,
        [data-theme="dark"] .topbar .topbar-quick-btn:focus .material-symbols-outlined,
        [data-theme="dark"] .topbar .topbar-quick-btn:active .material-symbols-outlined,
        [data-theme="dark"] .topbar .topbar-quick-btn.show .material-symbols-outlined {
            color: #ffffff !important;
            fill: #ffffff !important;
        }

        /* Alerts */
        .alert { border:none; border-radius:7px; }
        .alert-success { background: var(--secondary-container) !important; color: var(--on-secondary-container) !important; border-left: 3px solid var(--secondary) !important; }
        .badge.bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        .text-success { color: var(--secondary) !important; }
        .bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        .alert-danger  { background:#fef2f2; color:#991b1b; }
        .alert-warning { background:#fffbeb; color:#92400e; }
        .alert-info    { background:#eff6ff; color:#1e40af; }

        /* Form */
        .form-control-custom, .form-select-custom { border-radius:6px!important; border:1px solid var(--outline-variant)!important; padding:10px 14px!important; transition:border-color .2s,box-shadow .2s!important; background:#fff!important; font-family:'Plus Jakarta Sans',sans-serif!important; }
        .form-control-custom:focus, .form-select-custom:focus { border-color:var(--primary)!important; box-shadow:0 0 0 3px rgba(26,52,100,.1)!important; }

        /* Table */
        .table-custom thead th { background:rgba(242,245,227,0.5); font-size:.72rem; font-weight:800; color:var(--outline); text-transform:uppercase; letter-spacing:.08em; border-color:rgba(195,201,176,0.3)!important; }
        .table-custom tbody tr { transition:background .15s; }
        .table-custom tbody tr:hover { background:rgba(242,245,227,0.8)!important; }
        .table-custom td { vertical-align:middle; border-color:rgba(195,201,176,0.2)!important; }

        /* Mobile */
        .sidebar-overlay { display:none; position:fixed; inset:0; background:rgba(0,0,0,.4); z-index:1035; }
        .sidebar-overlay.show { display:block; }
        @media(max-width:991px) {
            .sidebar { transform:translateX(-100%); width:var(--sidebar-width)!important; }
            .sidebar.mobile-open { transform:translateX(0); }
            .main-wrapper { margin-left:0!important; }
        }

        @media(max-width:575px) {
            .topbar { padding:0 12px; }
            .topbar > .d-flex:last-child { gap:8px !important; min-width:0; }
            .topbar > .d-flex:last-child > .btn[title="Báo lỗi"] { padding:6px !important; }
            .topbar > .d-flex:last-child > .btn[title="Báo lỗi"] > span:last-child { display:none; }
        }

        /* Header Avatar Trigger Minimal UX */
        .header-avatar-trigger {
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 2px !important;
            border: 2px solid transparent !important;
            cursor: pointer;
            background: transparent;
            line-height: 1;
        }
        .header-avatar-trigger:hover,
        .header-avatar-trigger:focus-visible,
        .header-avatar-trigger[aria-expanded="true"] {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(22, 83, 142, 0.18) !important;
            transform: scale(1.05);
        }
        [data-theme="dark"] .header-avatar-trigger:hover,
        [data-theme="dark"] .header-avatar-trigger:focus-visible,
        [data-theme="dark"] .header-avatar-trigger[aria-expanded="true"] {
            border-color: var(--secondary-bright) !important;
            box-shadow: 0 0 0 3px rgba(244, 152, 25, 0.3) !important;
        }
        #dropdownThemeSwitch:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        [data-theme="dark"] #dropdownThemeSwitch:checked {
            background-color: var(--secondary-bright);
            border-color: var(--secondary-bright);
        }

        /* ══════════════════════════════════════════
           DARK MODE — Comprehensive Overrides
        ══════════════════════════════════════════ */
        [data-theme="dark"] {
            /* Primary */
            --primary:                  #7BAEE8;
            --primary-container:        #16538E;
            --on-primary:               #0d1c38;
            --on-primary-container:     #DCEEFE;
            /* Secondary / Accent — orange stays vibrant */
            --secondary:                #F49819;
            --secondary-bright:         #F6A83E;
            --secondary-container:      #3a2e00;
            --on-secondary-container:   #F49819;
            --tertiary:                 #F49819;
            --tertiary-container:       #3a2e00;
            /* Surface */
            --surface:                  #070d18;
            --on-surface:               #E2EAFF;
            --surface-variant:          #162846;
            --on-surface-variant:       #A4B8D8;
            --surface-container-lowest: #040810;
            --surface-container-low:    #0a1324;
            --surface-container:        #101d34;
            --surface-container-high:   #162846;
            /* Outline */
            --outline:                  #7A93B8;
            --outline-variant:          #243450;
            /* States */
            --error:                    #FF8A80;
            /* Bootstrap body bg override */
            --bs-body-bg:               #070d18;
            --bs-body-color:            #E2EAFF;
        }

        /* ── Topbar ── */
        [data-theme="dark"] .topbar {
            background: rgba(13, 22, 34, 0.95) !important;
            border-bottom: 1px solid rgba(123, 174, 232, 0.12) !important;
            box-shadow: 0 2px 16px rgba(0,0,0,0.4) !important;
        }

        /* ── Body & Text ── */
        [data-theme="dark"] body { background-color: var(--surface); color: var(--on-surface); }
        [data-theme="dark"] .text-muted, [data-theme="dark"] .text-secondary { color: var(--outline) !important; }
        [data-theme="dark"] .text-dark { color: var(--on-surface) !important; }
        [data-theme="dark"] h1,[data-theme="dark"] h2,[data-theme="dark"] h3,
        [data-theme="dark"] h4,[data-theme="dark"] h5,[data-theme="dark"] h6 { color: var(--on-surface); }

        /* ── Icons ── */
        [data-theme="dark"] .material-symbols-outlined { color: inherit; }
        [data-theme="dark"] .topbar .material-symbols-outlined { color: var(--on-surface-variant); }
        [data-theme="dark"] .sidebar-toggle-btn { background: var(--surface-container); color: var(--on-surface-variant); }
        [data-theme="dark"] .sidebar-toggle-btn:hover {
            background: rgba(123,174,232,0.12);
            color: var(--primary);
        }
        [data-theme="dark"] .btn-link.link-secondary { color: var(--on-surface-variant) !important; }
        [data-theme="dark"] .btn-link.link-secondary:hover { color: var(--primary) !important; }

        /* ── Sidebar (dark navy always — deeper gradient in dark mode) ── */
        [data-theme="dark"] .sidebar {
            background: linear-gradient(180deg, #060d18 0%, #0d1a30 60%, #0f1e38 100%) !important;
            box-shadow: 4px 0 24px rgba(0,0,0,0.5);
        }
        [data-theme="dark"] .sidebar-nav-link {
            color: rgba(200, 220, 255, 0.6);
        }
        [data-theme="dark"] .sidebar-nav-link:hover {
            color: #ffffff;
            background: rgba(123, 174, 232, 0.14);
        }
        [data-theme="dark"] .sidebar-nav-link.active {
            background: rgba(123, 174, 232, 0.16) !important;
            color: #ffffff !important;
            box-shadow: none !important;
            border-left: 4px solid var(--secondary-bright) !important;
        }
        [data-theme="dark"] .sidebar-nav-link.active .material-symbols-outlined {
            color: var(--secondary-bright) !important;
        }
        [data-theme="dark"] .sidebar-sub-link.active {
            background: rgba(123, 174, 232, 0.16) !important;
            color: #ffffff !important;
            box-shadow: none !important;
            border-left: 3px solid var(--secondary-bright) !important;
        }
        [data-theme="dark"] .nav-category { color: rgba(164, 184, 216, 0.5); }

        /* ── Cards ── */
        [data-theme="dark"] .card-custom {
            background-color: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3) !important;
        }

        /* ── Generic white/light backgrounds ── */
        [data-theme="dark"] .bg-white,
        [data-theme="dark"] [style*="background:#fff"],
        [data-theme="dark"] [style*="background: #fff"],
        [data-theme="dark"] [style*="background:white"],
        [data-theme="dark"] [style*="background: white"] {
            background-color: var(--surface-container-low) !important;
            color: var(--on-surface) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .bg-light { background-color: var(--surface-container-high) !important; }

        /* ── Profile pill in topbar ── */
        [data-theme="dark"] a[style*="background:white"],
        [data-theme="dark"] a[style*="background: white"] {
            background: var(--surface-container) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] a[style*="background:white"]:hover,
        [data-theme="dark"] a[style*="background: white"]:hover {
            border-color: var(--primary) !important;
            box-shadow: 0 2px 8px rgba(123,174,232,0.2) !important;
        }

        /* ── Tables ── */
        [data-theme="dark"] .table { color: var(--on-surface); border-color: var(--outline-variant); }
        [data-theme="dark"] .table thead th {
            background: var(--surface-container) !important;
            color: var(--on-surface-variant) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .table-custom tbody tr:hover { background: var(--surface-container-high) !important; }
        [data-theme="dark"] .table td, [data-theme="dark"] .table th {
            border-color: var(--outline-variant) !important;
            color: var(--on-surface);
        }
        [data-theme="dark"] .hover-row:hover { background: var(--surface-container-high) !important; }

        /* ── Forms ── */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select,
        [data-theme="dark"] .form-control-custom,
        [data-theme="dark"] .form-select-custom {
            background: var(--surface-container) !important;
            border-color: var(--outline-variant) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] .form-control:disabled,
        [data-theme="dark"] .form-control[readonly],
        [data-theme="dark"] .form-select:disabled,
        [data-theme="dark"] .form-select[readonly] {
            background: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
            color: var(--on-surface-variant) !important;
            opacity: 0.8;
        }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus,
        [data-theme="dark"] .form-control-custom:focus {
            background: var(--surface-container-high) !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(123,174,232,0.2) !important;
        }
        [data-theme="dark"] .form-control::placeholder { color: var(--outline) !important; }
        [data-theme="dark"] .form-control::-webkit-calendar-picker-indicator { filter: invert(0.8); }
        [data-theme="dark"] .form-control[type="file"]::file-selector-button,
        [data-theme="dark"] .form-control[type="file"]::-webkit-file-upload-button {
            background: var(--surface-container-high) !important;
            color: var(--on-surface) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .input-group-text {
            background: var(--surface-container-high);
            border-color: var(--outline-variant);
            color: var(--on-surface-variant);
        }
        /* Filter dropdown buttons (btn.bg-white) used across listing pages */
        [data-theme="dark"] .btn.bg-white,
        [data-theme="dark"] button.bg-white {
            background-color: var(--surface-container) !important;
            color: var(--on-surface) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .btn.bg-white:hover,
        [data-theme="dark"] button.bg-white:hover {
            background-color: var(--surface-container-high) !important;
        }

        /* ── Buttons ── */
        [data-theme="dark"] .bg-primary-custom { background-color: var(--primary) !important; color: var(--on-primary) !important; }
        [data-theme="dark"] .btn-primary,
        [data-theme="dark"] .btn-primary.text-white {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: var(--on-primary) !important;
        }
        [data-theme="dark"] .btn-primary:hover,
        [data-theme="dark"] .btn-primary.text-white:hover {
            filter: brightness(1.15);
            color: var(--on-primary) !important;
        }
        [data-theme="dark"] .btn-primary-tonal,
        [data-theme="dark"] .btn-light-primary {
            background-color: var(--primary-container) !important;
            border-color: var(--primary-container) !important;
            color: var(--on-primary-container) !important;
        }
        [data-theme="dark"] .btn-outline-primary { color: var(--primary) !important; border-color: var(--primary) !important; }
        [data-theme="dark"] .btn-outline-primary:hover { background: var(--primary-container) !important; color: var(--on-primary-container) !important; }
        [data-theme="dark"] .btn-outline-secondary { color: var(--outline) !important; border-color: var(--outline-variant) !important; }
        [data-theme="dark"] .btn-outline-secondary:hover { background: var(--surface-container-high) !important; color: var(--on-surface) !important; }

        /* ── Badges ── */
        [data-theme="dark"] .badge.bg-primary,
        [data-theme="dark"] .badge.bg-primary.text-white {
            background-color: var(--primary) !important;
            color: var(--on-primary) !important;
        }
        [data-theme="dark"] .badge.bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        [data-theme="dark"] .badge.bg-warning { background-color: #3a2e00 !important; color: #F49819 !important; }
        [data-theme="dark"] .badge.bg-danger  { background-color: #4a0000 !important; color: #FF8A80 !important; }
        [data-theme="dark"] .badge.bg-secondary { background-color: var(--surface-container-high) !important; color: var(--on-surface-variant) !important; }
        [data-theme="dark"] .badge.bg-light { background-color: var(--surface-container-high) !important; color: var(--on-surface) !important; }

        /* ── Alerts ── */
        [data-theme="dark"] .alert-success { background: var(--secondary-container) !important; color: var(--on-secondary-container) !important; border-left: 3px solid var(--secondary) !important; }
        [data-theme="dark"] .alert-danger  { background: #3d1a1a !important; color: #FFBAB3 !important; }
        [data-theme="dark"] .alert-warning { background: #3a2e00 !important; color: #F49819 !important; }
        [data-theme="dark"] .alert-info    { background: var(--surface-container) !important; color: var(--primary) !important; }

        /* ── Dropdown ── */
        [data-theme="dark"] .dropdown-menu {
            background: var(--surface-container-low);
            border-color: var(--outline-variant);
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
        }
        [data-theme="dark"] .dropdown-item { color: var(--on-surface); }
        [data-theme="dark"] .dropdown-item:hover { background: var(--surface-container-high); color: var(--primary); }
        [data-theme="dark"] .dropdown-divider { border-color: var(--outline-variant); }
        [data-theme="dark"] #notifDropdown {
            background: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
            box-shadow: 0 8px 40px rgba(0,0,0,0.5) !important;
        }

        /* ── Borders & Dividers ── */
        [data-theme="dark"] .border, [data-theme="dark"] .border-top,
        [data-theme="dark"] .border-bottom, [data-theme="dark"] .border-start,
        [data-theme="dark"] .border-end { border-color: var(--outline-variant) !important; }
        [data-theme="dark"] hr { border-color: var(--outline-variant); opacity: 0.5; }

        /* ── Progress ── */
        [data-theme="dark"] .progress { background-color: var(--surface-container-high); }
        [data-theme="dark"] .progress-bar { background-color: var(--primary); }

        /* ── Nav Tabs ── */
        [data-theme="dark"] .nav-tabs .nav-link { color: var(--on-surface-variant); }
        [data-theme="dark"] .nav-tabs .nav-link.active { background: var(--surface-container-low); border-color: var(--outline-variant); color: var(--primary); }

        /* ── Footer ── */
        [data-theme="dark"] footer {
            background: var(--surface-container-lowest) !important;
            border-top-color: var(--outline-variant) !important;
            color: var(--outline);
        }

        /* ── Modal ── */
        [data-theme="dark"] .modal-content { background: var(--surface-container-low); border-color: var(--outline-variant); color: var(--on-surface); }
        [data-theme="dark"] .modal-header, [data-theme="dark"] .modal-footer { border-color: var(--outline-variant); }

        /* ── List group ── */
        [data-theme="dark"] .list-group-item { background: var(--surface-container-low); border-color: var(--outline-variant); color: var(--on-surface); }

        /* ── Bootstrap Table — force full dark ── */
        /* Override Bootstrap 5 CSS variables so internals respect dark mode */
        [data-theme="dark"] .table {
            --bs-table-color:        var(--on-surface);
            --bs-table-bg:           var(--surface-container-low);
            --bs-table-border-color: var(--outline-variant);
            --bs-table-striped-color: var(--on-surface);
            --bs-table-striped-bg:   var(--surface-container);
            --bs-table-hover-color:  var(--on-surface);
            --bs-table-hover-bg:     var(--surface-container-high);
            --bs-table-active-color: var(--on-surface);
            --bs-table-active-bg:    var(--surface-container-high);
        }
        [data-theme="dark"] .table-light,
        [data-theme="dark"] thead.table-light,
        [data-theme="dark"] thead.table-light tr,
        [data-theme="dark"] thead.table-light th {
            background-color: var(--surface-container) !important;
            color: var(--on-surface-variant) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .table-hover > tbody > tr:hover > * {
            background-color: var(--surface-container-high) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] tbody tr {
            background-color: var(--surface-container-low) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] tbody tr td,
        [data-theme="dark"] tbody tr th {
            color: var(--on-surface) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .table * { color: var(--on-surface); }
        [data-theme="dark"] .table a:not(.btn) { color: var(--primary); }
        [data-theme="dark"] .table .text-muted { color: var(--outline) !important; }

        /* ── Contrast fix: nền sáng/trắng → chữ tối | nền tối → chữ sáng ── */
        [data-theme="dark"] .btn-light {
            background-color: var(--surface-container-high) !important;
            border-color: var(--outline-variant) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] .btn-light:hover { filter: brightness(1.15); }
        /* Inline style dạng background-color:... */
        [data-theme="dark"] [style*="background-color:#fff"],
        [data-theme="dark"] [style*="background-color: #fff"],
        [data-theme="dark"] [style*="background-color:#ffffff"],
        [data-theme="dark"] [style*="background-color: #ffffff"],
        [data-theme="dark"] [style*="background-color:white"],
        [data-theme="dark"] [style*="background-color: white"] {
            background-color: var(--surface-container-low) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] [style*="background-color:#fff"] *,
        [data-theme="dark"] [style*="background-color: #fff"] *,
        [data-theme="dark"] [style*="background-color:#ffffff"] *,
        [data-theme="dark"] [style*="background-color: #ffffff"] *,
        [data-theme="dark"] [style*="background-color:white"] *,
        [data-theme="dark"] [style*="background-color: white"] * { color: var(--on-surface) !important; }
        [data-theme="dark"] [style*="background:#fff"] *,
        [data-theme="dark"] [style*="background: #fff"] *,
        [data-theme="dark"] [style*="background:white"] *,
        [data-theme="dark"] [style*="background: white"] * { color: var(--on-surface) !important; }
        /* Nền sáng Bootstrap còn sót → tối hóa */
        [data-theme="dark"] .table-secondary > td, [data-theme="dark"] .table-secondary > th,
        [data-theme="dark"] .table > .table-secondary {
            background-color: var(--surface-container) !important;
            color: var(--on-surface-variant) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .table-primary > td, [data-theme="dark"] .table-primary > th,
        [data-theme="dark"] .table > .table-primary {
            background-color: var(--primary-container) !important;
            color: var(--on-primary-container) !important;
            border-color: var(--outline-variant) !important;
        }

        /* ── Bootstrap Card — force full dark ── */
        [data-theme="dark"] .card {
            background-color: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] .card-header {
            background-color: var(--surface-container) !important;
            border-bottom-color: var(--outline-variant) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] .card-footer {
            background-color: var(--surface-container) !important;
            border-top-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .card-body, [data-theme="dark"] .card-title { color: var(--on-surface); }
        [data-theme="dark"] .card .text-muted { color: var(--outline) !important; }

        /* ── Muted text boost ── */
        [data-theme="dark"] .text-muted { color: var(--outline) !important; }
        [data-theme="dark"] small, [data-theme="dark"] .small { color: var(--on-surface-variant); }
        [data-theme="dark"] [style*="color:rgba(115"],
        [data-theme="dark"] [style*="color: rgba(115"] { color: var(--outline) !important; }
        [data-theme="dark"] [style*="color:rgba(195"],
        [data-theme="dark"] [style*="color: rgba(195"] { color: var(--outline) !important; }

        /* ── Calendar cells ── */
        [data-theme="dark"] .cal-cell {
            background-color: var(--surface-container) !important;
        }
        [data-theme="dark"] .cal-cell:hover {
            background-color: var(--surface-container-high) !important;
        }
        [data-theme="dark"] .cal-cell.today {
            background-color: rgba(123,174,232,0.12) !important;
            border-color: rgba(123,174,232,0.35) !important;
        }
        [data-theme="dark"] .cal-cell.today .cal-day-num { color: var(--primary) !important; }
        [data-theme="dark"] .cal-cell.faded { background-color: transparent !important; }
        [data-theme="dark"] .cal-cell.faded .cal-day-num { color: var(--outline-variant) !important; }
        [data-theme="dark"] .cal-day-num { color: var(--on-surface-variant) !important; }
        [data-theme="dark"] .cal-header { color: var(--outline) !important; }
        [data-theme="dark"] table.table td.border-0 { border-color: transparent !important; }

        /* ── Schedule / Event cards ── */
        [data-theme="dark"] .schedule-event-card {
            background: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .schedule-event-card p { color: var(--on-surface) !important; }
        [data-theme="dark"] .detail-card {
            background: var(--surface-container-low) !important;
            border-top-color: var(--primary) !important;
        }
        [data-theme="dark"] .detail-card p,
        [data-theme="dark"] .detail-card h4 { color: var(--on-surface); }

        /* ── Hardcoded light backgrounds in inline styles ── */
        [data-theme="dark"] [style*="rgba(242,245,227"] {
            background: var(--surface-container) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] [style*="rgba(195,201,176"] {
            border-color: var(--outline-variant) !important;
        }

        /* Theme Toggle Button */
        .theme-toggle-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: none;
            background: transparent;
            color: var(--on-surface-variant);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .2s, color .2s;
            flex-shrink: 0;
        }
        .theme-toggle-btn:hover {
            background: var(--surface-container-high);
            color: var(--primary);
        }
        .theme-toggle-btn .material-symbols-outlined {
            font-size: 1.3rem;
            transition: transform .4s cubic-bezier(.34,1.56,.64,1);
        }
        .theme-toggle-btn:active .material-symbols-outlined {
            transform: rotate(30deg) scale(0.9);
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
        /* Quick Create dropup when sidebar is expanded (not collapsed) */
        .sidebar:not(.sidebar-collapsed) .sidebar-bottom .sidebar-dropdown-wrapper,
        .sidebar:not(.sidebar-collapsed) .sidebar-bottom-section .sidebar-dropdown-wrapper {
            display: flex;
            flex-direction: column-reverse;
        }
        .sidebar:not(.sidebar-collapsed) .sidebar-bottom .sidebar-dropdown-wrapper .sidebar-submenu.show,
        .sidebar:not(.sidebar-collapsed) .sidebar-bottom-section .sidebar-dropdown-wrapper .sidebar-submenu.show {
            margin-top: 0 !important;
            margin-bottom: 8px !important;
            animation: fadeInUpSub 0.2s ease !important;
        }
        @keyframes fadeInUpSub {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        /* Column Toggle */
        .column-extra { display: none !important; }
        .show-all-columns .column-extra { display: table-cell !important; }
        .btn-toggle-columns.active {
            background-color: var(--primary-container) !important;
            color: var(--on-primary-container) !important;
            border-color: var(--primary) !important;
        }
    
        /* ═══ Custom Scrollbar cho Sidebar ═══ */
        .sidebar:not(.sidebar-collapsed) nav::-webkit-scrollbar {
            width: 6px;
        }
        .sidebar:not(.sidebar-collapsed) nav::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar:not(.sidebar-collapsed) nav::-webkit-scrollbar-thumb {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
        }
        .sidebar:not(.sidebar-collapsed) nav::-webkit-scrollbar-thumb:hover {
            background-color: rgba(255, 255, 255, 0.4);
        }
        .sidebar:not(.sidebar-collapsed) nav {
            scrollbar-width: thin;
            scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
        }
</style>
<style>
.custom-breadcrumb {
    background: transparent;
    padding: 0;
}
.custom-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
    content: "chevron_right";
    font-family: 'Material Symbols Outlined';
    font-size: 1.1rem;
    vertical-align: text-bottom;
    color: var(--outline);
    font-weight: 500;
    line-height: 1;
}
.custom-breadcrumb .breadcrumb-item {
    display: inline-flex;
    align-items: center;
}
.custom-breadcrumb .breadcrumb-item a {
    color: var(--on-surface-variant);
    transition: all 0.2s ease;
    border-radius: 6px;
    padding: 4px 8px;
    text-decoration: none;
    font-weight: 500;
}
.custom-breadcrumb .breadcrumb-item a:hover {
    color: var(--primary);
    background: rgba(22, 83, 142, 0.08);
}
.custom-breadcrumb .breadcrumb-item.active a {
    color: var(--primary);
    font-weight: 700;
    background: rgba(22, 83, 142, 0.04);
}
[data-theme="dark"] .custom-breadcrumb .breadcrumb-item a:hover {
    background: rgba(123, 174, 232, 0.15);
    color: #7baee8;
}
[data-theme="dark"] .custom-breadcrumb .breadcrumb-item.active a {
    color: #7baee8;
    background: rgba(123, 174, 232, 0.08);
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

/* Đồng bộ Dark Mode cho Footer */
[data-theme="dark"] .footer-custom {
    background-color: #070d18 !important; /* Màu đen tối cho chế độ tối */
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

/* Sidebar Collapse Button Floating Style */
.sidebar-collapse-btn {
    position: fixed;
    top: 50%;
    left: var(--sidebar-width);
    transform: translateX(-50%) translateY(-50%);
    width: 22px;
    height: 44px;
    border-radius: 0 6px 6px 0;
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-left: none;
    background-color: rgba(13, 28, 56, 0.75);
    color: rgba(255, 255, 255, 0.65) !important;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1045;
    cursor: pointer;
    box-shadow: 3px 0 12px rgba(0,0,0,0.25);
    transition: left 0.3s cubic-bezier(.4,0,.2,1), background-color 0.2s ease, color 0.2s ease, width 0.2s ease;
    backdrop-filter: blur(4px);
    opacity: 0.7;
}
.sidebar-collapse-btn:hover {
    background-color: #F49819 !important;
    color: #ffffff !important;
    border-color: #F49819 !important;
    width: 26px;
    opacity: 1;
    box-shadow: 3px 0 16px rgba(244,152,25,0.45);
}
.sidebar.sidebar-collapsed ~ .sidebar-collapse-btn {
    left: var(--sidebar-collapsed-width);
}
[data-theme="dark"] .sidebar-collapse-btn {
    background-color: rgba(4, 8, 16, 0.85);
    border-color: rgba(123, 174, 232, 0.15);
    color: rgba(164, 184, 216, 0.7) !important;
}
[data-theme="dark"] .sidebar-collapse-btn:hover {
    background-color: #F49819 !important;
    border-color: #F49819 !important;
    color: #ffffff !important;
}
body.modal-open .sidebar-collapse-btn {
    display: none !important;
    opacity: 0 !important;
    visibility: hidden !important;
    pointer-events: none !important;
}
@media (max-width: 991.98px) {
    .sidebar-collapse-btn { display: none !important; }
}
</style>
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

<!-- Sidebar -->
<aside class="sidebar <?= $sidebarClass ?> py-3 px-3" id="teacherSidebar">
    <div class="px-3 mb-3 text-center" style="min-height: 60px; display: flex; align-items: center; justify-content: center;">
        <a href="<?= url('teacher/dashboard') ?>" class="text-decoration-none">
            <img src="<?= url('default_images/logo.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="max-height:55px;width:auto;" class="brand-logo">
            <img src="<?= url('default_images/logo-small.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="width:40px;height:40px;" class="brand-logo-small">
        </a>
    </div>
    <?php
    $isTrainingActive = activeGroup('teacher/classes') || activeGroup('teacher/schedule') || activeGroup('teacher/attendance');
    $isLibraryActive  = activeGroup('teacher/lessons') || activeGroup('teacher/quizzes') || activeGroup('teacher/documents') || activeGroup('tai-lieu') || activeGroup('tin-tuc');
    $isReportsActive  = activeGroup('teacher/reports') || activeGroup('teacher/grades');
    ?>
    <nav class="d-flex flex-column flex-grow-1 overflow-y-auto overflow-x-hidden mt-2">
        <!-- 1. TỔNG QUAN -->
        <a href="<?= url('teacher/dashboard') ?>" class="sidebar-nav-link <?= activeGroup('teacher/dashboard') && !activeGroup('teacher/reports') && !activeGroup('teacher/grades') ? 'active' : '' ?>" data-label="Tổng quan">
            <span class="material-symbols-outlined">dashboard</span>
            <span class="nav-label">Tổng quan</span>
        </a>

        <!-- 2. LỚP PHỤ TRÁCH -->
        <div class="sidebar-dropdown-wrapper position-relative">
            <a href="javascript:void(0)" 
               class="sidebar-nav-link sidebar-dropdown-toggle <?= $isTrainingActive ? 'active-parent expanded-open' : '' ?>" 
               id="trainingDropdownToggle" 
               data-label="Lớp phụ trách" 
               onclick="toggleSidebarDropdown(event, 'trainingDropdown')">
                <span class="material-symbols-outlined">school</span>
                <span class="nav-label">Lớp phụ trách</span>
                <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
            </a>
            <div class="sidebar-submenu <?= $isTrainingActive ? 'show' : '' ?>" id="trainingDropdown">
                <div class="floating-menu-title">Lớp phụ trách</div>
                <a href="<?= url('teacher/schedule') ?>" class="sidebar-sub-link <?= activeGroup('teacher/schedule') ? 'active' : '' ?>">
                    <span>Lịch dạy</span>
                </a>
                <a href="<?= url('teacher/classes') ?>" class="sidebar-sub-link <?= activeGroup('teacher/classes') ? 'active' : '' ?>">
                    <span>Lớp học</span>
                </a>
                <a href="<?= url('teacher/attendance') ?>" class="sidebar-sub-link <?= activeGroup('teacher/attendance') ? 'active' : '' ?>">
                    <span>Điểm danh</span>
                </a>
            </div>
        </div>

        <!-- 3. HỌC LIỆU -->
        <div class="sidebar-dropdown-wrapper position-relative">
            <a href="javascript:void(0)" 
               class="sidebar-nav-link sidebar-dropdown-toggle <?= $isLibraryActive ? 'active-parent expanded-open' : '' ?>" 
               id="libraryDropdownToggle" 
               data-label="Học liệu" 
               onclick="toggleSidebarDropdown(event, 'libraryDropdown')">
                <span class="material-symbols-outlined">folder_special</span>
                <span class="nav-label">Học liệu</span>
                <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
            </a>
            <div class="sidebar-submenu <?= $isLibraryActive ? 'show' : '' ?>" id="libraryDropdown">
                <div class="floating-menu-title">Học liệu</div>
                <a href="<?= url('teacher/lessons') ?>" class="sidebar-sub-link <?= activeGroup('teacher/lessons') ? 'active' : '' ?>">
                    <span>Bài học</span>
                </a>
                <a href="<?= url('teacher/quizzes') ?>" class="sidebar-sub-link <?= activeGroup('teacher/quizzes') && !activeGroup('teacher/quizzes/pending-writing') ? 'active' : '' ?>">
                    <span>Bài kiểm tra & Đề thi</span>
                </a>
                <a href="<?= url('teacher/quizzes/pending-writing') ?>" class="sidebar-sub-link <?= activeGroup('teacher/quizzes/pending-writing') ? 'active' : '' ?>">
                    <span>Chấm bài tự luận</span>
                </a>
                <a href="<?= url('tai-lieu') ?>" class="sidebar-sub-link <?= (activeGroup('teacher/documents') || activeGroup('tai-lieu')) ? 'active' : '' ?>">
                    <span>Tài liệu</span>
                </a>
                <a href="<?= url('tin-tuc') ?>" class="sidebar-sub-link <?= activeGroup('tin-tuc') ? 'active' : '' ?>">
                    <span>Tin tức</span>
                </a>
            </div>
        </div>

        <!-- 4. BÁO CÁO -->
        <a href="<?= url('teacher/reports') ?>" 
           class="sidebar-nav-link <?= activeGroup('teacher/reports') ? 'active' : '' ?>" 
           data-label="Báo cáo">
            <span class="material-symbols-outlined">insights</span>
            <span class="nav-label">Báo cáo</span>
        </a>

        <!-- 5. ĐÁNH GIÁ -->
        <a href="<?= url('assessments') ?>" class="sidebar-nav-link <?= activeGroup('assessments') ? 'active' : '' ?>" data-label="Đánh giá">
            <span class="material-symbols-outlined">psychology</span>
            <span class="nav-label">Đánh giá</span>
        </a>

        <!-- 6. HỖ TRỢ -->
        <a href="<?= url('support/requests') ?>" class="sidebar-nav-link <?= activeGroup('support/requests') ? 'active' : '' ?>" data-label="Hỗ trợ">
            <span class="material-symbols-outlined">support_agent</span>
            <span class="nav-label">Hỗ trợ</span>
        </a>
    </nav>

    <!-- User Card Bottom (Thay thế nút Tạo Nhanh & link thô cũ) -->
    <div class="mt-auto pt-3 border-top sidebar-bottom-section" style="border-top: 1px solid rgba(255,255,255,0.1) !important; border-color: rgba(255,255,255,0.1) !important;">
        <a href="<?= url('profile') ?>" class="sidebar-user-card position-relative" data-label="<?= e($cleanUserName) ?> (Giảng viên)" title="Hồ sơ cá nhân">
            <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 36, '0.75rem', 'sidebar-user-avatar', 'teacher') ?>
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?= e($cleanUserName) ?></div>
                <div class="sidebar-user-role">Giảng viên</div>
            </div>
        </a>
    </div>
</aside>

<!-- Sidebar Collapse Button (outside aside to avoid z-index clipping) -->
<button type="button" class="sidebar-collapse-btn shadow-sm" onclick="toggleTeacherSidebar()" title="Đóng/Mở menu">
    <span class="material-symbols-outlined" id="sidebarToggleIcon" style="font-size: 1rem;"><?= ($sidebarState === 'collapsed') ? 'chevron_right' : 'chevron_left' ?></span>
</button>

<!-- Main -->
<div class="main-wrapper <?= $mainClass ?>" id="teacherMainWrapper">
    <header class="topbar">
        <div class="d-flex align-items-center gap-2 gap-sm-3">
            <!-- Mobile Hamburger Menu Button -->
            <button type="button" class="sidebar-toggle-btn d-lg-none" onclick="toggleTeacherSidebar()" title="Mở danh mục menu" style="background: transparent; border: 1px solid var(--outline-variant); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--on-surface);">
                <span class="material-symbols-outlined fs-4">menu</span>
            </button>
            <!-- Back Button -->
            <button type="button" class="sidebar-toggle-btn" onclick="handleBackButton()" title="Quay lại trang trước" style="background: transparent; border: 1px solid var(--outline-variant); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--on-surface);">
                <span class="material-symbols-outlined fs-4" id="backIcon">arrow_back</span>
            </button>
            <div id="topbarPageTitle" class="h5 mb-0 fw-bold ms-1 text-on-surface d-flex align-items-center gap-2 text-truncate" style="max-width: 500px;">
                <?= e(trim(explode('|', $title ?? '')[0])) ?>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 gap-sm-3">

            <!-- Quick Action CTA Dropdown on Topbar -->
            <div class="dropdown">
                <button type="button" class="btn topbar-quick-btn shadow-sm" data-bs-toggle="dropdown" aria-expanded="false" title="Tạo nhanh">
                    <span class="material-symbols-outlined fs-5">add</span>
                    <span class="d-none d-md-inline">Tạo nhanh</span>
                    <span class="material-symbols-outlined fs-6 ms-0.5">expand_more</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 p-2" style="min-width: 220px; z-index: 1060;">
                    <li class="dropdown-header text-uppercase fw-bold text-muted px-3 py-1" style="font-size: 0.68rem; letter-spacing: 0.5px;">Tác vụ nhanh</li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('teacher/lessons/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">auto_stories</span><span>Thêm bài học</span></a></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('teacher/quizzes/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">quiz</span><span>Tạo đề thi mới</span></a></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('assessments/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">psychology</span><span>Thêm phiếu đánh giá</span></a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('support/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">support_agent</span><span>Gửi hỗ trợ</span></a></li>
                </ul>
            </div>

            <!-- Avatar & Profile Dropdown (Tối giản thanh Header: Chỉ giữ duy nhất Avatar tròn 38px) -->
            <div class="dropdown">
                <button type="button" class="header-avatar-trigger rounded-circle" data-bs-toggle="dropdown" aria-expanded="false" id="teacherProfileDropdown" title="Tài khoản &amp; Cài đặt">
                    <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 38, '0.82rem', 'rounded-circle shadow-sm', 'teacher') ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 p-2" aria-labelledby="teacherProfileDropdown" style="min-width: 260px; z-index: 1060;">
                    <!-- Khối thông tin tài khoản (Header section) -->
                    <li class="px-3 py-3 border-bottom mb-1">
                        <div class="d-flex align-items-center gap-3">
                            <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 52, '1.1rem', 'border shadow-sm flex-shrink-0', 'teacher') ?>
                            <div class="overflow-hidden flex-grow-1">
                                <div class="fw-bold text-dark text-truncate" style="font-size: 0.95rem;"><?= e($cleanUserName) ?></div>
                                <div class="text-muted small text-truncate mb-1.5" style="font-size: 0.78rem;"><?= e($currentUser['email'] ?? '') ?></div>
                                <span class="<?= $roleBadge['class'] ?>" style="<?= $roleBadge['style'] ?>">Giảng viên</span>
                            </div>
                        </div>
                    </li>

                    <!-- Khối chức năng & Cài đặt (Menu items) -->
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2.5 py-2 px-3 rounded-2" href="<?= url('profile') ?>">
                            <span class="material-symbols-outlined fs-5 text-primary">account_circle</span>
                            <span style="font-size: 0.88rem;">Hồ sơ cá nhân</span>
                        </a>
                    </li>
                    <li>
                        <div class="dropdown-item d-flex align-items-center justify-content-between py-2 px-3 rounded-2 user-select-none" id="dropdownThemeToggle" style="cursor: pointer;">
                            <div class="d-flex align-items-center gap-2.5">
                                <span class="material-symbols-outlined fs-5" id="dropdownThemeIcon">dark_mode</span>
                                <span style="font-size: 0.88rem;" id="dropdownThemeLabel">Giao diện tối</span>
                            </div>
                            <div class="form-check form-switch m-0 p-0 d-flex align-items-center">
                                <input class="form-check-input ms-0 cursor-pointer" type="checkbox" role="switch" id="dropdownThemeSwitch" style="cursor: pointer;">
                            </div>
                        </div>
                    </li>

                    <li><hr class="dropdown-divider my-2"></li>

                    <!-- Khối thoát tài khoản -->
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2.5 py-2 px-3 rounded-2 text-danger fw-semibold" href="<?= url('auth/logout') ?>">
                            <span class="material-symbols-outlined fs-5 text-danger">logout</span>
                            <span style="font-size: 0.88rem;">Đăng xuất</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <main class="flex-grow-1 p-3 p-md-4">
        <?php if ($flash = flashMessage()): ?>
        <div class="mb-3">
            <?= $flash ?>
        </div>
        <?php endif; ?>
        <?= $content ?>
    </main>
    <!-- Footer -->
    
    <script>
            (function(){
                const topbarTitle = document.getElementById('topbarPageTitle');
                const mainContent = document.querySelector('main.flex-grow-1');
                if (topbarTitle && mainContent) {
                    const titles = mainContent.querySelectorAll('h1, h2, h3, h4');
                    for (const title of titles) {
                        if (title.closest('.modal, .card, .card-custom, .stat-card, .table-responsive, [class*="contract-paper"], .certificate-box, [class*="paper"]')) continue;
                        
                        let isMainTitle = false;
                        const inlineSize = title.style.fontSize;
                        const topText = topbarTitle.textContent.trim().toLowerCase();
                        const thisText = title.textContent.trim().toLowerCase();

                        if (title.tagName === 'H1' || (topText && (thisText === topText || thisText.startsWith(topText) || topText.startsWith(thisText)))) {
                            isMainTitle = true;
                        } else if (inlineSize && inlineSize.includes('rem') && parseFloat(inlineSize) >= 1.5) {
                            isMainTitle = true;
                        } else if (title.classList.contains('fs-1') || title.classList.contains('fs-2') || title.classList.contains('fs-3') || title.classList.contains('fs-4') || inlineSize.includes('20px')) {
                            isMainTitle = true;
                        } else if (title.classList.contains('fw-bolder') || title.classList.contains('fw-black') || title.classList.contains('fw-bold')) {
                            const computed = parseFloat(window.getComputedStyle(title).fontSize);
                            if (computed >= 22) isMainTitle = true;
                        }
                        
                        if (isMainTitle) {
                            topbarTitle.innerHTML = title.innerHTML;
                            topbarTitle.style.setProperty('display', 'flex', 'important');
                            const icons = topbarTitle.querySelectorAll('.material-symbols-outlined, i');
                            icons.forEach(icon => {
                                icon.className = icon.className.replace(/fs-\d/g, '').trim();
                                icon.style.fontSize = '1.4rem';
                            });
                            title.style.display = 'none';
                            const parent = title.parentElement;
                            if (parent && parent !== mainContent && parent.children.length === 1) {
                                parent.style.display = 'none';
                            }
                            break;
                        }
                    }
                }
            })();
    </script>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleTeacherSidebar() {
    const s = document.getElementById('teacherSidebar');
    const m = document.getElementById('teacherMainWrapper');
    const o = document.getElementById('sidebarOverlay');
    const icon = document.getElementById('sidebarToggleIcon');
    const collapseBtn = document.querySelector('.sidebar-collapse-btn');
    if (window.innerWidth < 992) {
        s.classList.toggle('mobile-open');
        o.classList.toggle('show');
        if (icon) icon.textContent = s.classList.contains('mobile-open') ? 'chevron_left' : 'chevron_right';
    } else {
        s.classList.toggle('sidebar-collapsed');
        m.classList.toggle('main-collapsed');
        const isCollapsed = s.classList.contains('sidebar-collapsed');
        document.cookie = "teacher_sidebar_state=" + (isCollapsed ? 'collapsed' : 'expanded') + "; path=/; max-age=31536000";
        if (icon) icon.textContent = isCollapsed ? 'chevron_right' : 'chevron_left';
        if (collapseBtn) collapseBtn.style.left = isCollapsed ? '72px' : 'var(--sidebar-width)';
        document.querySelectorAll('.sidebar-submenu.floating-show').forEach(el => el.classList.remove('floating-show'));
        document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(el => el.classList.remove('is-open'));
    }
}
function closeMobileSidebar() {
    document.getElementById('teacherSidebar').classList.remove('mobile-open');
    document.getElementById('sidebarOverlay').classList.remove('show');
    const icon = document.getElementById('sidebarToggleIcon');
    if (icon) icon.textContent = 'chevron_right';
}
window.addEventListener('resize', () => { if (window.innerWidth >= 992) closeMobileSidebar(); });

// ═══ Sidebar Dropdown (Nội dung của tôi) ═══
function toggleSidebarDropdown(e, dropdownId) {
    e.preventDefault();
    e.stopPropagation();
    const sidebar = document.getElementById('teacherSidebar');
    const dropdown = document.getElementById(dropdownId);
    const toggleBtn = e.currentTarget;
    
    if (!dropdown || !sidebar || !toggleBtn) return;

    const isCollapsed = sidebar.classList.contains('sidebar-collapsed');

    if (isCollapsed) {
        const isOpen = dropdown.classList.contains('floating-show');
        document.querySelectorAll('.sidebar-submenu.floating-show').forEach(function(el) { el.classList.remove('floating-show'); });
        document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(function(el) { el.classList.remove('is-open'); });
        if (!isOpen) {
            dropdown.classList.add('floating-show');
            const wrapper = toggleBtn.closest('.sidebar-dropdown-wrapper');
            if (wrapper) wrapper.classList.add('is-open');
        }
    } else {
        const isOpen = dropdown.classList.contains('show');

        // Auto-collapse (Single Accordion): Tự động đóng tất cả các dropdown khác đang mở
        sidebar.querySelectorAll('.sidebar-submenu.show').forEach(function(other) {
            if (other !== dropdown) {
                other.classList.remove('show');
                const otherToggle = other.closest('.sidebar-dropdown-wrapper')?.querySelector('.sidebar-dropdown-toggle');
                if (otherToggle) otherToggle.classList.remove('expanded-open');
            }
        });

        if (!isOpen) {
            dropdown.classList.add('show');
            toggleBtn.classList.add('expanded-open');
        } else {
            dropdown.classList.remove('show');
            toggleBtn.classList.remove('expanded-open');
        }
    }
}

document.addEventListener('click', function(e) {
    const sidebar = document.getElementById('teacherSidebar');
    if (!sidebar || !sidebar.classList.contains('sidebar-collapsed')) return;
    
    const clickedWrapper = e.target.closest('.sidebar-dropdown-wrapper');
    if (!clickedWrapper) {
        document.querySelectorAll('.sidebar-submenu.floating-show').forEach(el => el.classList.remove('floating-show'));
        document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(el => el.classList.remove('is-open'));
    }
});

// ═══ Dark / Light Mode Toggle in Dropdown ═══
(function () {
    const toggleItem = document.getElementById('dropdownThemeToggle');
    const themeSwitch = document.getElementById('dropdownThemeSwitch');
    const icon = document.getElementById('dropdownThemeIcon');
    const label = document.getElementById('dropdownThemeLabel');
    const html = document.documentElement;

    const saved = localStorage.getItem('site-theme') || 'light';
    applyTheme(saved);

    if (toggleItem) {
        toggleItem.addEventListener('click', (e) => {
            e.stopPropagation();
            const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            localStorage.setItem('site-theme', next);
        });
    }

    if (themeSwitch) {
        themeSwitch.addEventListener('click', (e) => {
            e.stopPropagation();
        });
        themeSwitch.addEventListener('change', (e) => {
            e.stopPropagation();
            const next = themeSwitch.checked ? 'dark' : 'light';
            if (html.getAttribute('data-theme') !== next) {
                applyTheme(next);
                localStorage.setItem('site-theme', next);
            }
        });
    }

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        const isDark = theme === 'dark';
        if (themeSwitch) themeSwitch.checked = isDark;
        if (icon) {
            icon.textContent = isDark ? 'light_mode' : 'dark_mode';
            icon.className = isDark ? 'material-symbols-outlined fs-5 text-warning' : 'material-symbols-outlined fs-5 text-secondary';
        }
        if (label) label.textContent = isDark ? 'Giao diện tối' : 'Chế độ tối';
        window.dispatchEvent(new CustomEvent('siteThemeChanged', { detail: { theme } }));
    }
})();

// Helper JS cho dropdown bộ lọc nhiều lựa chọn (multiselect filter dropdown)
function updateFilterDropdownText(dropdown) {
    if (!dropdown) return;
    const btnText = dropdown.querySelector('.filter-dropdown-text');
    if (!btnText) return;
    const defaultText = btnText.getAttribute('data-default') || 'Tất cả';
    const checked = dropdown.querySelectorAll('.filter-checkbox-item:checked');
    if (checked.length === 0) {
        btnText.innerHTML = '<span class="text-muted">' + defaultText + '</span>';
    } else if (checked.length === 1) {
        const label = checked[0].closest('label');
        const span = label ? label.querySelector('span:not(.badge)') : null;
        btnText.textContent = span ? span.textContent.trim() : '1 đã chọn';
    } else {
        btnText.textContent = 'Đã chọn (' + checked.length + ')';
    }
}
document.addEventListener('change', function(e) {
    if (e.target && e.target.classList.contains('filter-checkbox-item')) {
        updateFilterDropdownText(e.target.closest('.dropdown'));
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const supportForm = document.getElementById('supportForm');
    if (supportForm) {
        supportForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Đang gửi...';

        fetch('<?= url('api/support/submit') ?>', {
            method: 'POST',
            body: fd
        })
        .then(r => r.json())
        .then(data => {
            btn.disabled = false;
            btn.textContent = 'Gửi báo cáo';
            if (data.success) {
                alert(data.message);
                bootstrap.Modal.getInstance(document.getElementById('supportModal')).hide();
                this.reset();
            } else {
                alert(data.message || 'Lỗi gửi báo cáo');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.textContent = 'Gửi báo cáo';
            alert('Lỗi kết nối server.');
        });
    });
    }
});

    // ═══ Toggle All Columns ═══
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('toggleAllColumnsBtn');
        const table = document.querySelector('.table-responsive table');
        
        if (toggleBtn && table) {
            const storageKey = 'show_all_cols_' + window.location.pathname;
            const savedState = localStorage.getItem(storageKey);
            
            if (savedState === 'true') {
                table.classList.add('show-all-columns');
                toggleBtn.classList.add('active');
            }
            
            toggleBtn.addEventListener('click', function() {
                table.classList.toggle('show-all-columns');
                const isShowing = table.classList.contains('show-all-columns');
                
                if (isShowing) {
                    this.classList.add('active');
                    localStorage.setItem(storageKey, 'true');
                } else {
                    this.classList.remove('active');
                    localStorage.setItem(storageKey, 'false');
                }
            });
        }
    });
    </script>

<!-- Support Modal -->
<div class="modal fade" id="supportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="supportForm">
                <?= csrfField() ?>
                <div class="modal-header">
                    <h5 class="modal-title">Yêu cầu hỗ trợ</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Tiêu đề</label>
                        <input type="text" class="form-control" name="title" required placeholder="VD: Lỗi nộp bài tập...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mô tả chi tiết</label>
                        <textarea class="form-control" name="content" rows="4" required placeholder="Mô tả chi tiết lỗi bạn gặp phải..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-primary">Gửi báo cáo</button>
                </div>
            </form>
        </div>
    </div>
</div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ═══ Prevent Unwanted Reload when Clicking Active Sidebar Links ═══
        document.querySelectorAll('.sidebar-nav-link, .sidebar-sub-link').forEach(function(link) {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (!href || href === 'javascript:void(0)' || href.startsWith('#')) return;

                try {
                    const targetUrl = new URL(this.href, window.location.origin);
                    const currentUrl = new URL(window.location.href);

                    if (targetUrl.pathname === currentUrl.pathname && targetUrl.search === currentUrl.search) {
                        e.preventDefault();
                        window.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                } catch (err) {}
            });
        });
    });

    (function() {
        const BASE = '<?= rtrim(BASE_URL, '/') ?>';
        const ROLE_PREFIX = BASE + '/teacher/';
        const DASHBOARD_URL = BASE + '/teacher/dashboard';
        
        const currentPath = window.location.pathname.replace(/\/+$/, '');
        let basePath = '';
        try {
            basePath = new URL(BASE, window.location.origin).pathname.replace(/\/+$/, '');
        } catch(e) {}
        
        let appRelative = currentPath.startsWith(basePath) ? currentPath.substring(basePath.length).replace(/^\/+/, '') : '';
        const segments = appRelative.split('/').filter(Boolean);
        
        const isDashboard = segments.length === 0 || 
                            (segments.length === 1 && segments[0] === 'teacher') ||
                            (segments.length === 2 && segments[0] === 'teacher' && segments[1] === 'dashboard');

        let isMenuLevel = false;

        document.addEventListener('DOMContentLoaded', function() {
            // Collect all sidebar navigation paths
            const sidebarPaths = Array.from(document.querySelectorAll('.sidebar-nav-link, .sidebar-sub-link'))
                .map(a => {
                    const href = a.getAttribute('href');
                    if (!href || href === 'javascript:void(0)' || href.startsWith('#')) return null;
                    try {
                        return new URL(a.href, window.location.origin).pathname.replace(/\/+$/, '');
                    } catch (e) {
                        return null;
                    }
                })
                .filter(Boolean);

            isMenuLevel = isDashboard || sidebarPaths.includes(currentPath);

            const backBtn = document.querySelector('.sidebar-toggle-btn');
            const backIcon = document.getElementById('backIcon');
            
            if (backIcon) {
                backIcon.textContent = isMenuLevel ? 'home' : 'arrow_back';
            }
            if (backBtn) {
                backBtn.setAttribute('title', isDashboard ? 'Trang chủ' : (isMenuLevel ? 'Về trang chủ (Dashboard)' : 'Quay lại danh sách'));
            }
        });

        window.handleBackButton = function() {
            if (isDashboard) {
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }

            // If on a menu level page, return directly to dashboard
            if (isMenuLevel) {
                window.location.href = DASHBOARD_URL;
                return;
            }

            // 1. Check document.referrer for same-origin navigation
            const referrer = document.referrer;
            if (referrer) {
                try {
                    const refUrl = new URL(referrer);
                    const curUrl = new URL(window.location.href);
                    const isSameOrigin = refUrl.origin === curUrl.origin;
                    const isAuth = refUrl.pathname.includes('/auth/');
                    const isSamePage = refUrl.pathname === curUrl.pathname;

                    if (isSameOrigin && !isAuth && !isSamePage && refUrl.pathname.startsWith(basePath)) {
                        window.location.href = referrer;
                        return;
                    }
                } catch (e) {}
            }

            // 2. Smart Hierarchical Route Fallbacks for Teacher
            if (segments.length > 0) {
                if (segments[0] === 'assessments') {
                    window.location.href = BASE + '/assessments';
                    return;
                }

                if (segments[0] === 'support' || segments[0] === 'profile' || segments[0] === 'tin-tuc') {
                    window.location.href = DASHBOARD_URL;
                    return;
                }

                if (segments[0] === 'teacher') {
                    const mod = segments[1] || '';

                    if (['lessons', 'quizzes', 'classes', 'schedule', 'attendance', 'documents'].includes(mod)) {
                        window.location.href = ROLE_PREFIX + mod;
                        return;
                    }

                    if (mod === 'reports') {
                        window.location.href = DASHBOARD_URL;
                        return;
                    }
                }
            }

            window.location.href = DASHBOARD_URL;
        };
    })();
    </script>
    <?php require_once __DIR__ . '/../partials/deep_linking_helper.php'; ?>
    <?php require_once __DIR__ . '/../partials/image_picker_modal.php'; ?>
</body>
</html>
