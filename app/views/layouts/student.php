<?php
/**
 * Layout: Student
 * Converted from HocVienDashBoard.html (Tailwind) → Bootstrap 5 + Custom CSS
 */
$currentUser = $currentUser ?? [];
$cleanUserName = clean_user_name($currentUser['full_name'] ?? $currentUser['name'] ?? 'Học viên');
$roleBadge = role_badge_info($currentUser['role'] ?? 'student');
$sidebarState = $_COOKIE['student_sidebar_state'] ?? 'expanded';
$sidebarClass = ($sidebarState === 'collapsed') ? 'sidebar-collapsed' : '';
$mainClass = ($sidebarState === 'collapsed') ? 'main-collapsed' : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <?php require_once BASE_PATH . '/app/views/partials/csrf_protection.php'; ?>
    <title><?= e($title ?? APP_NAME) ?></title>

    <!-- Script áp dụng theme trước khi render (tránh chớp sáng FOUC) -->
    <script>
        (function() {
            var t = localStorage.getItem('site-theme') || (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Fonts & Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="<?= e(asset('css/dashboard.css')) ?>" rel="stylesheet">

    <!-- KaTeX for Math & Formula Rendering -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/katex.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/katex@0.16.9/dist/contrib/auto-render.min.js" onload="renderMathInElement(document.body, {delimiters: [{left: '$$', right: '$$', display: true}, {left: '$', right: '$', display: false}, {left: '\\(', right: '\\)', display: false}, {left: '\\[', right: '\\]', display: true}], throwOnError: false});"></script>

    <style>
        /* ─── Design Tokens (giống HocVienDashBoard) ─── */
        :root {
            --primary:               #16538E;
            --primary-container:     #F49819;
            --on-primary:            #ffffff;
            --on-primary-container:  #0d1c38;
            --secondary:             #F49819;
            --secondary-bright:      #F49819;
            --secondary-container:   #E2EFFE;
            --on-secondary:          #0d1c38;
            --on-secondary-container:#16538E;
            --tertiary:              #D9800A;
            --tertiary-container:    #E2EFFE;
            --on-tertiary-container: #0d1c38;
            --surface:               #F0F6FC;
            --surface-container-low: #F5F7FF;
            --surface-container:     #EEF0FA;
            --surface-container-high:#E8EBF5;
            --surface-container-lowest:#ffffff;
            --on-surface:            #0d1c38;
            --on-surface-variant:    #2A4070;
            --outline:               #6B7A99;
            --outline-variant:       #C5CCE0;
            --error:                 #ba1a1a;
            --error-container:       #ffdad6;
            --on-error-container:    #93000a;

            --sidebar-width: 260px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--surface);
            color: var(--on-surface);
            overflow-x: hidden;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0,'wght' 400,'GRAD' 0,'opsz' 24;
            line-height: 1;
        }

        /* ─── Sidebar ─── */
        .student-sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #0d1c38 0%, #16538E 60%, #1a497a 100%);
            border-right: none;
            box-shadow: 4px 0 20px rgba(13,28,56,0.25);
            display: flex;
            flex-direction: column;
            padding: 20px 18px;
            z-index: 1040;
            overflow: visible;
        }

        .sidebar-brand-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--primary);
            letter-spacing: -0.5px;
        }
        .sidebar-brand-sub {
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--on-surface-variant);
            opacity: .7;
            margin-top: 2px;
        }

        .s-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 9px 18px;
            border-radius: 50px;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 500;
            font-size: 0.92rem;
            text-decoration: none;
            transition: all .2s;
            margin-bottom: 2px;
        }
        .s-nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            transform: translateX(4px);
        }
        .s-nav-link.active {
            background: rgba(255, 255, 255, 0.1) !important;
            color: #ffffff !important;
            font-weight: 600;
            box-shadow: none !important;
            border-left: 4px solid var(--secondary-bright) !important;
            border-top-left-radius: 4px !important;
            border-bottom-left-radius: 4px !important;
        }
        .s-nav-link.active .material-symbols-outlined {
            color: var(--secondary-bright) !important;
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .s-nav-category {
            font-size: 0.62rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: rgba(255, 255, 255, 0.35);
            margin: 12px 10px 4px;
        }

        /* ═══ Sidebar Dropdown & Submenu ═══ */
        .s-nav-link.active-parent {
            background: rgba(255, 255, 255, 0.06);
            color: #ffffff;
            font-weight: 600;
        }
        .s-nav-link.active-parent .material-symbols-outlined:first-child {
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
        .student-sidebar.sidebar-collapsed .sidebar-user-card {
            padding: 8px 4px;
            justify-content: center;
            background: transparent;
            border-color: transparent;
        }
        .student-sidebar.sidebar-collapsed .sidebar-user-info {
            display: none !important;
        }
        .student-sidebar.sidebar-collapsed .sidebar-user-card::after {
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
        .student-sidebar.sidebar-collapsed .sidebar-user-card:hover::after {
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
        .student-sidebar.sidebar-collapsed .sidebar-submenu {
            display: none !important;
        }
        .student-sidebar.sidebar-collapsed .sidebar-submenu.floating-show {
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
        [data-theme="dark"] .student-sidebar.sidebar-collapsed .sidebar-submenu.floating-show {
            background: linear-gradient(145deg, #081326, #0e2140);
            border-color: rgba(123, 174, 232, 0.25);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.65);
        }
        @keyframes floatMenuIn {
            from { opacity: 0; transform: translateX(-8px) scale(0.96); }
            to { opacity: 1; transform: translateX(0) scale(1); }
        }
        .student-sidebar.sidebar-collapsed .sidebar-submenu.floating-show .floating-menu-title {
            display: block !important;
        }
        .student-sidebar.sidebar-collapsed .sidebar-dropdown-wrapper.is-open .s-nav-link::after {
            opacity: 0 !important;
            display: none !important;
        }

        /* ═══ Modern CTA Button (Vào lớp học ngay) ═══ */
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
        }
        .cta-title {
            font-size: 0.96rem;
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
        [data-theme="dark"] .sidebar-cta-btn {
            background: linear-gradient(135deg, #F49819 0%, #D97706 100%);
            box-shadow: 0 8px 24px -4px rgba(244, 152, 25, 0.5), inset 0 1px 0 rgba(255, 255, 255, 0.25);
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
        .student-sidebar.sidebar-collapsed .sidebar-logout-btn {
            justify-content: center;
            padding: 0 !important;
            width: 44px !important;
            height: 44px !important;
            margin: 0 auto !important;
            border-radius: 12px;
            gap: 0 !important;
        }
        .student-sidebar.sidebar-collapsed .sidebar-logout-btn .nav-label {
            display: none !important;
        }
        .student-sidebar.sidebar-collapsed .sidebar-logout-btn::after {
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
        .student-sidebar.sidebar-collapsed .sidebar-logout-btn:hover::after {
            opacity: 1;
        }

        /* ─── Main Wrapper ─── */
        .student-main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left .3s cubic-bezier(.4,0,.2,1);
        }
        .student-main-wrapper.main-collapsed {
            margin-left: 72px;
        }

        /* ─── Topbar ─── */
        .student-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            height: 72px;
            background: rgba(248,251,233,.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(195,201,176,.25);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 0 36px;
            gap: 20px;
        }

        @media (max-width: 575px) {
            .student-topbar { padding-left: 12px !important; padding-right: 12px !important; }
            .student-topbar > .d-flex:last-child { gap: 8px !important; min-width: 0; }
            .student-topbar > .d-flex:last-child > .btn[title="Báo lỗi"] { padding: 6px !important; }
            .student-topbar > .d-flex:last-child > .btn[title="Báo lỗi"] > span:last-child { display: none; }
            .student-topbar .topbar-divider,
            .student-topbar .topbar-user-name,
            .student-topbar .topbar-user-role { display: none !important; }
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

        .topbar-icon-btn {
            background: none;
            border: none;
            color: var(--on-surface-variant);
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .2s, color .2s;
        }
        .topbar-icon-btn:hover {
            background: var(--surface-container-high);
            color: var(--primary);
        }

        .topbar-divider {
            width: 1px;
            height: 36px;
            background: rgba(195,201,176,.4);
        }

        .topbar-user-name {
            font-size: .9rem;
            font-weight: 700;
            color: var(--on-surface);
            line-height: 1.2;
        }
        .topbar-user-role {
            font-size: .65rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            font-weight: 700;
            color: var(--outline);
        }

        /* ─── Main Content ─── */
        .student-content {
            flex: 1;
            padding: 36px 40px;
        }

        /* Forest gradient hero */
        .forest-gradient {
            background: linear-gradient(45deg, #16538E 0%, #1E6EBC 100%);
        }

        /* ─── Cards ─── */
        .card-custom {
            background-color: var(--surface-container-lowest);
            border: 1px solid rgba(195,201,176,0.2);
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.02);
            padding: 24px;
        }
        .stat-card {
            background: var(--surface-container-lowest);
            border-radius: 10px;
            border: 1px solid rgba(195,201,176,.15);
            box-shadow: 0 4px 24px rgba(25,29,18,.05);
            padding: 24px;
        }

        .event-card {
            background: var(--surface-container-lowest);
            border-radius: 8px;
            border: 1px solid rgba(195,201,176,.2);
            box-shadow: 0 2px 12px rgba(25,29,18,.04);
            padding: 20px 24px;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform .2s;
        }
        .event-card:hover { transform: translateY(-2px); }

        .event-time-badge {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* FAB */
        .student-fab {
            position: fixed;
            bottom: 32px;
            right: 32px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(45deg, #16538E, #1E6EBC);
            color: white;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 30px rgba(26,52,100,.35);
            z-index: 1050;
            transition: transform .2s;
        }
        .student-fab:hover { transform: scale(1.1); }

        /* Footer */
        .student-footer {
            border-top: 1px solid rgba(195,201,176,.3);
            background: var(--surface-container-lowest);
            text-align: center;
            padding: 16px;
            font-size: .82rem;
            color: var(--outline);
        }

        @media (max-width: 991px) {
            .student-sidebar {
                transform: translateX(-100%);
                transition: transform .3s cubic-bezier(.4,0,.2,1);
            }
            .student-sidebar.sidebar-open { transform: translateX(0); }
            .student-main-wrapper { margin-left: 0; }
        }

        /* Sidebar collapse trên Desktop */
        .student-sidebar {
            transition: transform .3s cubic-bezier(.4,0,.2,1), width .3s cubic-bezier(.4,0,.2,1);
            overflow-x: hidden;
        }
        .student-sidebar.sidebar-collapsed {
            width: 72px;
            padding-left: 8px;
            padding-right: 8px;
            overflow: visible !important;
        }
        .student-sidebar.sidebar-collapsed nav {
            overflow: visible !important;
        }
        .brand-logo-small {
            display: none;
        }
        .student-sidebar.sidebar-collapsed .brand-logo {
            display: none !important;
        }
        .student-sidebar.sidebar-collapsed .brand-logo-small {
            display: block !important;
            margin: 0 auto;
        }
        /* Ẩn toàn bộ text label khi collapsed */
        .student-sidebar.sidebar-collapsed .nav-label,
        .student-sidebar.sidebar-collapsed .sidebar-brand-title,
        .student-sidebar.sidebar-collapsed .sidebar-brand-sub,
        .student-sidebar.sidebar-collapsed .sidebar-cta {
            opacity: 0;
            width: 0;
            overflow: hidden;
            white-space: nowrap;
            pointer-events: none;
        }
        .student-sidebar.sidebar-collapsed .s-nav-category {
            opacity: 0;
            width: 0;
            height: 0;
            margin: 0;
            padding: 0;
            overflow: hidden;
            pointer-events: none;
        }
        /* Icon căn giữa khi collapsed */
        .student-sidebar.sidebar-collapsed .s-nav-link {
            justify-content: center;
            padding: 12px;
            border-radius: 8px;
            gap: 0;
        }
        /* Tooltip khi hover icon lúc collapsed */
        .student-sidebar.sidebar-collapsed .s-nav-link {
            position: relative;
        }
        .student-sidebar.sidebar-collapsed .s-nav-link::after {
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
        .student-sidebar.sidebar-collapsed .s-nav-link:hover::after {
            opacity: 1;
        }
        /* Ẩn phần CTA cũ khi collapsed */
        .student-sidebar.sidebar-collapsed .sidebar-bottom-section > a.sidebar-cta {
            display: none !important;
        }
        /* Hiển thị nút CTA thu gọn khi sidebar collapsed */
        .student-sidebar.sidebar-collapsed .sidebar-cta-btn {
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
        .student-sidebar.sidebar-collapsed .sidebar-cta-btn .cta-text,
        .student-sidebar.sidebar-collapsed .sidebar-cta-btn .cta-arrow {
            display: none !important;
        }
        .student-sidebar.sidebar-collapsed .sidebar-cta-btn .cta-icon-wrapper {
            width: 100%;
            height: 100%;
            background: transparent;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .student-sidebar.sidebar-collapsed .sidebar-cta-btn::after {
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
        .student-sidebar.sidebar-collapsed .sidebar-cta-btn:hover::after {
            opacity: 1;
        }
        .student-sidebar.sidebar-collapsed .sidebar-bottom-section > .s-nav-link .nav-label {
            display: none !important;
        }
        .student-main-wrapper {
            transition: margin-left .3s cubic-bezier(.4,0,.2,1);
        }
        .student-main-wrapper.main-collapsed { margin-left: 72px; }

        /* Toggle button */
        .topbar-toggle-btn {
            background: var(--surface-container);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--on-surface-variant);
            transition: background .2s, color .2s;
            flex-shrink: 0;
        }
        .topbar-toggle-btn:hover {
            background: var(--surface-container-high);
            color: var(--primary);
        }

        /* Mobile overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(25,29,18,.35);
            backdrop-filter: blur(2px);
            z-index: 1039;
        }
        .sidebar-overlay.show { display: block; }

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
            --on-secondary:             #FFECC8;
            --on-secondary-container:   #F49819;
            --tertiary:                 #F49819;
            --tertiary-container:       #3a2e00;
            --on-tertiary-container:    #FFECC8;
            /* Surface */
            --surface:                  #070d18;
            --on-surface:               #E2EAFF;
            --surface-container-low:    #0a1324;
            --surface-container:        #101d34;
            --surface-container-high:   #162846;
            --surface-container-lowest: #040810;
            --on-surface-variant:       #A4B8D8;
            /* Outline */
            --outline:                  #7A93B8;
            --outline-variant:          #243450;
            /* States */
            --error:                    #FF8A80;
            --error-container:          #4a0000;
            --on-error-container:       #FFBAB3;
        }

        /* ── Topbar ── */
        [data-theme="dark"] .student-topbar {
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
        [data-theme="dark"] .topbar-user-name { color: var(--on-surface); }
        [data-theme="dark"] .topbar-user-role { color: var(--outline); }

        /* ── Icons ── */
        [data-theme="dark"] .material-symbols-outlined { color: inherit; }
        [data-theme="dark"] .student-topbar .material-symbols-outlined { color: var(--on-surface-variant); }
        [data-theme="dark"] .topbar-icon-btn { color: var(--on-surface-variant); }
        [data-theme="dark"] .topbar-icon-btn:hover {
            background: rgba(123,174,232,0.12) !important;
            color: var(--primary);
        }
        [data-theme="dark"] .topbar-toggle-btn { background: var(--surface-container); color: var(--on-surface-variant); }
        [data-theme="dark"] .topbar-toggle-btn:hover {
            background: rgba(123,174,232,0.12);
            color: var(--primary);
        }
        [data-theme="dark"] .topbar-divider { background: rgba(123,174,232,0.2); }

        /* ── Sidebar (dark navy always — deeper gradient in dark mode) ── */
        [data-theme="dark"] .student-sidebar {
            background: linear-gradient(180deg, #060d18 0%, #0d1a30 60%, #0f1e38 100%) !important;
            border-right: none !important;
            box-shadow: 4px 0 24px rgba(0,0,0,0.5);
        }
        [data-theme="dark"] .s-nav-link {
            color: rgba(200, 220, 255, 0.6);
        }
        [data-theme="dark"] .s-nav-link:hover {
            background: rgba(123, 174, 232, 0.14) !important;
            color: #ffffff;
        }
        [data-theme="dark"] .s-nav-link.active {
            background: rgba(123, 174, 232, 0.16) !important;
            color: #ffffff !important;
            box-shadow: none !important;
            border-left: 4px solid var(--secondary-bright) !important;
        }
        [data-theme="dark"] .s-nav-link.active .material-symbols-outlined {
            color: var(--secondary-bright) !important;
        }
        [data-theme="dark"] .sidebar-sub-link.active {
            background: rgba(123, 174, 232, 0.16) !important;
            color: #ffffff !important;
            box-shadow: none !important;
            border-left: 3px solid var(--secondary-bright) !important;
        }
        [data-theme="dark"] .s-nav-category { color: rgba(164, 184, 216, 0.5); }
        [data-theme="dark"] .sidebar-brand-title { filter: brightness(1.2); }
        [data-theme="dark"] .sidebar-brand-sub { color: rgba(164, 184, 216, 0.7); }
        /* CTA button in sidebar */
        [data-theme="dark"] .sidebar-cta {
            background: linear-gradient(135deg, #0d1c38, #16538E) !important;
            box-shadow: 0 4px 20px rgba(22,152,220,0.2);
        }

        /* ── Cards & Stat Cards ── */
        [data-theme="dark"] .stat-card {
            background: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3) !important;
        }
        [data-theme="dark"] .event-card {
            background: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
        }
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

        /* ── Tables ── */
        [data-theme="dark"] .table { color: var(--on-surface); border-color: var(--outline-variant); }
        [data-theme="dark"] .table thead th {
            background: var(--surface-container) !important;
            color: var(--on-surface-variant) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .table tbody tr:hover { background: var(--surface-container-high) !important; }
        [data-theme="dark"] .table td, [data-theme="dark"] .table th {
            border-color: var(--outline-variant) !important;
            color: var(--on-surface);
        }

        /* ── Forms ── */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select,
        [data-theme="dark"] .form-control-custom {
            background: var(--surface-container) !important;
            border-color: var(--outline-variant) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus,
        [data-theme="dark"] .form-control-custom:focus {
            background: var(--surface-container-high) !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(123,174,232,0.2) !important;
        }
        [data-theme="dark"] .form-control::placeholder { color: var(--outline); }
        [data-theme="dark"] .input-group-text {
            background: var(--surface-container-high);
            border-color: var(--outline-variant);
            color: var(--on-surface-variant);
        }

        /* ── Buttons ── */
        .bg-primary-custom { background-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary:hover { background-color: #1a497a !important; border-color: #1a497a !important; color: #ffffff !important; }
        .badge.bg-primary { background-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary-tonal, .btn-light-primary { background-color: #DCEEFE !important; border-color: #DCEEFE !important; color: #0d1c38 !important; }
        .btn-primary-tonal:hover, .btn-light-primary:hover { background-color: #B8D8F8 !important; border-color: #B8D8F8 !important; color: #0d1c38 !important; }

        [data-theme="dark"] .bg-primary-custom { background-color: var(--primary) !important; color: var(--on-primary) !important; }
        [data-theme="dark"] .btn-primary,
        [data-theme="dark"] .btn-primary.text-white {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: var(--on-primary) !important;
        }
        [data-theme="dark"] .btn-primary:hover,
        [data-theme="dark"] .btn-primary.text-white:hover {
            background-color: #0F3B66 !important;
            border-color: #0F3B66 !important;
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
        /* Forest gradient button stays as-is — dark enough already */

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
        
        .alert-success { background: var(--secondary-container) !important; color: var(--on-secondary-container) !important; border-left: 3px solid var(--secondary) !important; }
        .badge.bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        .text-success { color: var(--secondary) !important; }
        .bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        [data-theme="dark"] .alert-warning { background: #3a2e00 !important; color: #F49819 !important; }
        [data-theme="dark"] .alert-info    { background: var(--surface-container) !important; color: var(--primary) !important; }

        /* ── Bootstrap Dropdown ── */
        [data-theme="dark"] .dropdown-menu {
            background: var(--surface-container-low);
            border-color: var(--outline-variant);
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
        }
        [data-theme="dark"] .dropdown-item { color: var(--on-surface); }
        [data-theme="dark"] .dropdown-item:hover { background: var(--surface-container-high); color: var(--primary); }
        [data-theme="dark"] .dropdown-divider { border-color: var(--outline-variant); }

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
        [data-theme="dark"] .student-footer {
            background: var(--surface-container-lowest) !important;
            border-top-color: var(--outline-variant) !important;
            color: var(--outline);
        }

        /* ── Modal ── */
        [data-theme="dark"] .modal-content { background: var(--surface-container-low); border-color: var(--outline-variant); color: var(--on-surface); }
        [data-theme="dark"] .modal-header, [data-theme="dark"] .modal-footer { border-color: var(--outline-variant); }

        /* ── List group ── */
        [data-theme="dark"] .list-group-item { background: var(--surface-container-low); border-color: var(--outline-variant); color: var(--on-surface); }

        /* ── FAB ── */
        [data-theme="dark"] .student-fab {
            background: linear-gradient(135deg, #0d1c38, #16538E);
            box-shadow: 0 8px 30px rgba(22,152,220,0.25);
        }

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
                /* Fix contrast for inline background primary */
        [data-theme="dark"] [style*="background-color: var(--primary)"],
        [data-theme="dark"] [style*="background-color:var(--primary)"],
        [data-theme="dark"] [style*="background: var(--primary)"],
        [data-theme="dark"] [style*="background:var(--primary)"] {
            color: #0d1c38 !important;
        }
        [data-theme="dark"] [style*="background-color: var(--primary)"] *,
        [data-theme="dark"] [style*="background-color:var(--primary)"] *,
        [data-theme="dark"] [style*="background: var(--primary)"] *,
        [data-theme="dark"] [style*="background:var(--primary)"] * {
            color: #0d1c38 !important;
        }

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
        [data-theme="dark"] [style*="color:rgba(25,29"],
        [data-theme="dark"] [style*="color: rgba(25,29"] { color: var(--outline) !important; }

        /* ── Calendar cells (student schedule) ── */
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

        /* ── Stat/Event cards ── */
        [data-theme="dark"] .stat-card * { color: var(--on-surface); }
        [data-theme="dark"] .event-card * { color: var(--on-surface); }
        [data-theme="dark"] .event-card .text-muted { color: var(--outline) !important; }

        /* ── Hardcoded light backgrounds in inline styles ── */
        [data-theme="dark"] [style*="rgba(242,245,227"] {
            background: var(--surface-container) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] [style*="rgba(195,201,176"] {
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] [style*="rgba(248,251,233"] {
            background: var(--surface-container-low) !important;
        }

        /* Theme Toggle Button */
        .theme-toggle-btn {
            width: 40px;
            height: 40px;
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
        .sidebar:not(.sidebar-collapsed) .sidebar-bottom-section .sidebar-dropdown-wrapper,
        .student-sidebar:not(.sidebar-collapsed) .sidebar-bottom .sidebar-dropdown-wrapper,
        .student-sidebar:not(.sidebar-collapsed) .sidebar-bottom-section .sidebar-dropdown-wrapper {
            display: flex;
            flex-direction: column-reverse;
        }
        .sidebar:not(.sidebar-collapsed) .sidebar-bottom .sidebar-dropdown-wrapper .sidebar-submenu.show,
        .sidebar:not(.sidebar-collapsed) .sidebar-bottom-section .sidebar-dropdown-wrapper .sidebar-submenu.show,
        .student-sidebar:not(.sidebar-collapsed) .sidebar-bottom .sidebar-dropdown-wrapper .sidebar-submenu.show,
        .student-sidebar:not(.sidebar-collapsed) .sidebar-bottom-section .sidebar-dropdown-wrapper .sidebar-submenu.show {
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
.sidebar-collapsed ~ .sidebar-collapse-btn,
.student-sidebar.sidebar-collapsed ~ .sidebar-collapse-btn {
    left: 72px;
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

    <!-- ═══ Sidebar ═══ -->
    <aside class="student-sidebar <?= $sidebarClass ?>" id="studentSidebar">
        <div class="mb-4 px-2 text-center" style="min-height: 60px; display: flex; align-items: center; justify-content: center;">
            <a href="<?= url('student/dashboard') ?>" class="text-decoration-none">
                <img src="<?= url('default_images/logo.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="max-height:55px;width:auto;" class="brand-logo sidebar-brand-title">
                <img src="<?= url('default_images/logo-small.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="width:40px;height:40px;" class="brand-logo-small">
            </a>
        </div>

        <!-- Navigation -->
        <?php
        $isStudyActive    = activeGroup('student/schedule') || activeGroup('student/courses') || activeGroup('student/assignments') || activeGroup('student/quizzes');
        $isLibraryActive  = activeGroup('tai-lieu') || activeGroup('tin-tuc');
        $isProgressActive = activeGroup('student/grades') || activeGroup('student/reports');
        ?>
        <nav class="flex-grow-1 d-flex flex-column overflow-y-auto overflow-x-hidden mt-2">
            <!-- 1. TỔNG QUAN -->
            <a href="<?= url('student/dashboard') ?>" class="s-nav-link <?= activeGroup('student/dashboard') && !activeGroup('student/reports') && !activeGroup('student/grades') ? 'active' : '' ?>" data-label="Tổng quan">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="nav-label">Tổng quan</span>
            </a>

            <!-- 2. LỚP HỌC -->
            <a href="<?= url('student/courses') ?>" class="s-nav-link <?= activeGroup('student/courses') ? 'active' : '' ?>" data-label="Lớp học">
                <span class="material-symbols-outlined">school</span>
                <span class="nav-label">Lớp học</span>
            </a>

            <!-- 3. LỊCH HỌC -->
            <a href="<?= url('student/schedule') ?>" class="s-nav-link <?= activeGroup('student/schedule') ? 'active' : '' ?>" data-label="Lịch học">
                <span class="material-symbols-outlined">event_note</span>
                <span class="nav-label">Lịch học</span>
            </a>

            <!-- 4. BÀI TẬP & ĐỀ THI -->
            <a href="<?= url('student/assignments') ?>" class="s-nav-link <?= (activeGroup('student/assignments') || activeGroup('student/quizzes')) ? 'active' : '' ?>" data-label="Bài tập & Đề thi">
                <span class="material-symbols-outlined">assignment</span>
                <span class="nav-label">Bài tập &amp; Đề thi</span>
            </a>

            <!-- 5. HỌC LIỆU -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="s-nav-link sidebar-dropdown-toggle <?= $isLibraryActive ? 'active-parent expanded-open' : '' ?>" 
                   id="libraryDropdownToggle" 
                   data-label="Học liệu" 
                   onclick="toggleSidebarDropdown(event, 'libraryDropdown')">
                    <span class="material-symbols-outlined">folder_special</span>
                    <span class="nav-label">Học liệu</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isLibraryActive ? 'show' : '' ?>" id="libraryDropdown">
                    <div class="floating-menu-title">Học liệu</div>
                    <a href="<?= url('tai-lieu') ?>" class="sidebar-sub-link <?= activeGroup('tai-lieu') ? 'active' : '' ?>">
                        <span>Tài liệu học tập</span>
                    </a>
                    <a href="<?= url('tin-tuc') ?>" class="sidebar-sub-link <?= activeGroup('tin-tuc') ? 'active' : '' ?>">
                        <span>Tin tức trung tâm</span>
                    </a>
                </div>
            </div>

            <!-- 6. KẾT QUẢ HỌC TẬP -->
            <a href="<?= url('student/reports') ?>" 
               class="s-nav-link <?= (activeGroup('student/reports') || activeGroup('student/grades')) ? 'active' : '' ?>" 
               data-label="Kết quả học tập">
                <span class="material-symbols-outlined">insights</span>
                <span class="nav-label">Kết quả học tập</span>
            </a>

            <!-- 7. HỖ TRỢ -->
            <a href="<?= url('support/requests') ?>" class="s-nav-link <?= activeGroup('support/requests') ? 'active' : '' ?>" data-label="Hỗ trợ">
                <span class="material-symbols-outlined">support_agent</span>
                <span class="nav-label">Hỗ trợ</span>
            </a>
        </nav>

        <!-- User Card Bottom (Thay thế link thô cũ) -->
        <div class="mt-auto pt-3 border-top sidebar-bottom-section" style="border-color: rgba(255,255,255,0.1) !important;">
            <a href="<?= url('profile') ?>" class="sidebar-user-card position-relative" data-label="<?= e($cleanUserName) ?> (Học viên)" title="Hồ sơ cá nhân">
                <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 36, '0.75rem', 'sidebar-user-avatar', 'student') ?>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name"><?= e($cleanUserName) ?></div>
                    <div class="sidebar-user-role">Học viên</div>
                </div>
            </a>
        </div>
    </aside>

    <!-- Sidebar Collapse Button (outside aside to avoid z-index clipping) -->
    <button type="button" class="sidebar-collapse-btn shadow-sm" id="sidebarToggleBtn" title="Đóng/Mở menu">
        <span class="material-symbols-outlined" id="toggleIcon" style="font-size: 1rem;"><?= ($sidebarState === 'collapsed') ? 'chevron_right' : 'chevron_left' ?></span>
    </button>

    <!-- ═══ Main Wrapper ═══ -->
    <div class="student-main-wrapper <?= $mainClass ?>" id="studentMainWrapper">

        <!-- Topbar -->
        <header class="student-topbar" style="justify-content: space-between;">
            <!-- Toggle Button & Breadcrumbs -->
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <!-- Mobile Hamburger Menu Button -->
                <button type="button" class="topbar-toggle-btn d-lg-none flex-shrink-0" onclick="toggleStudentMobileSidebar()" title="Mở danh mục menu" style="background: transparent; border: 1px solid var(--outline-variant); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--on-surface);">
                    <span class="material-symbols-outlined fs-4">menu</span>
                </button>
                <!-- Back Button -->
                <button type="button" class="topbar-toggle-btn flex-shrink-0" onclick="handleBackButton()" title="Quay lại trang trước" style="background: transparent; border: 1px solid var(--outline-variant); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--on-surface);">
                    <span class="material-symbols-outlined fs-4" id="backIcon">arrow_back</span>
                </button>
                <div id="topbarPageTitle" class="h5 mb-0 fw-bold ms-1 text-on-surface d-flex align-items-center gap-2 text-truncate" style="max-width: 500px;">
                    <?= e(trim(explode('|', $title ?? '')[0])) ?>
                </div>
            </div>

            <!-- Phải: User Dropdown (Tối giản thanh Header: Chỉ giữ duy nhất Avatar tròn 38px) -->
            <div class="d-flex align-items-center">
                <div class="dropdown">
                    <button type="button" class="header-avatar-trigger rounded-circle" data-bs-toggle="dropdown" aria-expanded="false" id="studentProfileDropdown" title="Tài khoản &amp; Cài đặt">
                        <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 38, '0.82rem', 'rounded-circle shadow-sm', 'student') ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 p-2" aria-labelledby="studentProfileDropdown" style="min-width: 260px; z-index: 1060;">
                        <!-- Khối thông tin tài khoản (Header section) -->
                        <li class="px-3 py-3 border-bottom mb-1">
                            <div class="d-flex align-items-center gap-3">
                                <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 52, '1.1rem', 'border shadow-sm flex-shrink-0', 'student') ?>
                                <div class="overflow-hidden flex-grow-1">
                                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.95rem;"><?= e($cleanUserName) ?></div>
                                    <div class="text-muted small text-truncate mb-1.5" style="font-size: 0.78rem;"><?= e($currentUser['email'] ?? '') ?></div>
                                    <span class="<?= $roleBadge['class'] ?>" style="<?= $roleBadge['style'] ?>">Học viên</span>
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
        <!-- Content -->
        <main class="student-content">
            <?php if ($flash = flashMessage()): ?>
            <div class="mb-3">
                <?= $flash ?>
            </div>
            <?php endif; ?>
            <?= $content ?>
        </main>
        <script>
            (function(){
                const topbarTitle = document.getElementById('topbarPageTitle');
                const mainContent = document.querySelector('.student-content');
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
                            // If parent div has no other visible content, hide it too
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
    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar     = document.getElementById('studentSidebar');
        const mainWrapper = document.getElementById('studentMainWrapper');
        const toggleBtn   = document.getElementById('sidebarToggleBtn');
        const toggleIcon  = document.getElementById('toggleIcon');
        const overlay     = document.getElementById('sidebarOverlay');
        const isMobile    = () => window.innerWidth <= 991;
        if (toggleBtn) toggleBtn.addEventListener('click', () => {
            if (isMobile()) {
                sidebar.classList.toggle('sidebar-open');
                overlay.classList.toggle('show');
                if (toggleIcon) toggleIcon.textContent = sidebar.classList.contains('sidebar-open') ? 'chevron_left' : 'chevron_right';
            } else {
                sidebar.classList.toggle('sidebar-collapsed');
                mainWrapper.classList.toggle('main-collapsed');
                const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
                if (toggleIcon) toggleIcon.textContent = isCollapsed ? 'chevron_right' : 'chevron_left';
                document.cookie = "student_sidebar_state=" + (isCollapsed ? 'collapsed' : 'expanded') + "; path=/; max-age=31536000";
                document.querySelectorAll('.sidebar-submenu.floating-show').forEach(el => el.classList.remove('floating-show'));
                document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(el => el.classList.remove('is-open'));
                // Update fixed collapse button position
                if (toggleBtn) toggleBtn.style.left = isCollapsed ? '72px' : 'var(--sidebar-width)';
            }
        });

        window.toggleStudentMobileSidebar = function() {
            sidebar.classList.toggle('sidebar-open');
            overlay.classList.toggle('show');
            if (toggleIcon) toggleIcon.textContent = sidebar.classList.contains('sidebar-open') ? 'chevron_left' : 'chevron_right';
        };

        if (overlay) overlay.addEventListener('click', () => {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.remove('show');
            if (toggleIcon) toggleIcon.textContent = 'chevron_right';
            document.querySelectorAll('.sidebar-submenu.floating-show').forEach(el => el.classList.remove('floating-show'));
            document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(el => el.classList.remove('is-open'));
        });

        // ═══ Sidebar Dropdown ═══
        window.toggleSidebarDropdown = function(e, dropdownId) {
            e.preventDefault();
            e.stopPropagation();
            const sidebar = document.getElementById('studentSidebar');
            const dropdown = document.getElementById(dropdownId);
            const toggleBtn = e.currentTarget;
            if (!dropdown || !sidebar) return;

            const isCollapsed = sidebar.classList.contains('sidebar-collapsed');

            if (isCollapsed) {
                const isOpen = dropdown.classList.contains('floating-show');
                document.querySelectorAll('.sidebar-submenu.floating-show').forEach(el => el.classList.remove('floating-show'));
                document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(el => el.classList.remove('is-open'));
                if (!isOpen) {
                    dropdown.classList.add('floating-show');
                    toggleBtn.closest('.sidebar-dropdown-wrapper')?.classList.add('is-open');
                }
            } else {
                const isOpen = dropdown.classList.contains('show');
                // Single Accordion: Đóng các menu khác trước khi mở nhóm mới
                if (!isOpen) {
                    document.querySelectorAll('.sidebar-submenu.show').forEach(el => {
                        el.classList.remove('show');
                    });
                    document.querySelectorAll('.sidebar-dropdown-toggle.expanded-open').forEach(btn => {
                        btn.classList.remove('expanded-open');
                    });
                    dropdown.classList.add('show');
                    toggleBtn.classList.add('expanded-open');
                } else {
                    dropdown.classList.remove('show');
                    toggleBtn.classList.remove('expanded-open');
                }
            }
        };

        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('studentSidebar');
            if (!sidebar || !sidebar.classList.contains('sidebar-collapsed')) return;
            
            const clickedWrapper = e.target.closest('.sidebar-dropdown-wrapper');
            if (!clickedWrapper) {
                document.querySelectorAll('.sidebar-submenu.floating-show').forEach(el => el.classList.remove('floating-show'));
                document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(el => el.classList.remove('is-open'));
            }
        });

        // Tự động thu gọn trên mobile khi load
        if (isMobile()) {
            mainWrapper.style.marginLeft = '0';
            toggleIcon.textContent = 'chevron_right';
        } else if (document.cookie.includes('student_sidebar_state=collapsed')) {
            toggleIcon.textContent = 'chevron_right';
        } else {
            toggleIcon.textContent = 'chevron_left';
        }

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
            document.getElementById('supportForm')?.addEventListener('submit', function(e) {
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
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // ═══ Prevent Unwanted Reload when Clicking Active Sidebar Links ═══
        document.querySelectorAll('.s-nav-link, .sidebar-sub-link').forEach(function(link) {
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
        const ROLE_PREFIX = BASE + '/student/';
        const DASHBOARD_URL = BASE + '/student/dashboard';
        
        const currentPath = window.location.pathname.replace(/\/+$/, '');
        let basePath = '';
        try {
            basePath = new URL(BASE, window.location.origin).pathname.replace(/\/+$/, '');
        } catch(e) {}
        
        let appRelative = currentPath.startsWith(basePath) ? currentPath.substring(basePath.length).replace(/^\/+/, '') : '';
        const segments = appRelative.split('/').filter(Boolean);
        
        const isDashboard = segments.length === 0 || 
                            (segments.length === 1 && segments[0] === 'student') ||
                            (segments.length === 2 && segments[0] === 'student' && segments[1] === 'dashboard');

        let isMenuLevel = false;

        document.addEventListener('DOMContentLoaded', function() {
            // Collect all sidebar navigation paths
            const sidebarPaths = Array.from(document.querySelectorAll('.s-nav-link, .sidebar-sub-link'))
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

            const backBtn = document.querySelector('.topbar-toggle-btn');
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

            // 2. Smart Hierarchical Route Fallbacks for Student
            if (segments.length > 0) {
                if (segments[0] === 'assessments') {
                    window.location.href = BASE + '/assessments';
                    return;
                }

                if (segments[0] === 'support' || segments[0] === 'profile' || segments[0] === 'tin-tuc' || segments[0] === 'tai-lieu') {
                    window.location.href = DASHBOARD_URL;
                    return;
                }

                if (segments[0] === 'student') {
                    const mod = segments[1] || '';

                    if (mod === 'courses' || mod === 'schedule' || mod === 'quizzes' || mod === 'grades') {
                        if (segments.length > 2) {
                            window.location.href = ROLE_PREFIX + mod;
                            return;
                        }
                        window.location.href = DASHBOARD_URL;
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
