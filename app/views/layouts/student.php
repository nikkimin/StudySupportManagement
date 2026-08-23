<?php
/**
 * Layout: Student
 * Converted from HocVienDashBoard.html (Tailwind) → Bootstrap 5 + Custom CSS
 */
$currentUser = $currentUser ?? [];
$sidebarState = $_COOKIE['student_sidebar_state'] ?? 'expanded';
$sidebarClass = ($sidebarState === 'collapsed') ? 'sidebar-collapsed' : '';
$mainClass = ($sidebarState === 'collapsed') ? 'main-collapsed' : '';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title><?= e($title ?? APP_NAME) ?></title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- Fonts & Material Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=swap" rel="stylesheet"/>

    <style>
        /* ─── Design Tokens (giống HocVienDashBoard) ─── */
        :root {
            --primary:               #16538E;
            --primary-container:     #F49819;
            --on-primary:            #ffffff;
            --on-primary-container:  #0d1c38;
            --secondary:             #F49819;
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
            background: linear-gradient(135deg, #F49819, #D9800A);
            color: #0d1c38;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(245,200,0,.4);
        }
        .s-nav-link.active .material-symbols-outlined {
            font-variation-settings: 'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;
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
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            font-weight: 700;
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
            margin-left: 28px;
            padding-left: 10px;
            border-left: 1.5px solid rgba(255, 255, 255, 0.18);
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
            gap: 12px;
            padding: 9px 16px;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 500;
            font-size: 0.9rem;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.2s;
            margin-bottom: 2px;
            white-space: nowrap;
        }
        .sidebar-sub-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
            transform: translateX(4px);
        }
        .sidebar-sub-link.active {
            background: linear-gradient(135deg, #F49819, #D9800A) !important;
            color: #0d1c38 !important;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(244, 152, 25, 0.4);
        }
        .sidebar-sub-link.active:hover {
            transform: none;
        }
        .sidebar-sub-link.active .material-symbols-outlined {
            font-variation-settings: 'FILL' 1;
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

        /* ── Topbar ── */

        /* ── Body & Text ── */
        [data-theme="dark"] h1,[data-theme="dark"] h2,[data-theme="dark"] h3,

        /* ── Icons ── */

        /* ── Sidebar (dark navy always — deeper gradient in dark mode) ── */
        /* CTA button in sidebar */

        /* ── Cards & Stat Cards ── */

        /* ── Generic white/light backgrounds ── */
        [data-theme="dark"] .bg-white,
        [data-theme="dark"] [style*="background:#fff"],
        [data-theme="dark"] [style*="background: #fff"],
        [data-theme="dark"] [style*="background:white"],

        /* ── Tables ── */

        /* ── Forms ── */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select,
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus,

        /* ── Buttons ── */
        .bg-primary-custom { background-color: #DCEEFE !important; color: #0d1c38 !important; }
        .btn-primary { background-color: #DCEEFE !important; border-color: #DCEEFE !important; color: #0d1c38 !important; }
        .btn-primary:hover { background-color: #B8D8F8 !important; border-color: #B8D8F8 !important; color: #0d1c38 !important; }
        .badge.bg-primary { background-color: #DCEEFE !important; color: #0d1c38 !important; }

        /* Forest gradient button stays as-is — dark enough already */

        /* ── Badges ── */

        /* ── Alerts ── */
        
        .alert-success { background: var(--secondary-container) !important; color: var(--on-secondary-container) !important; border-left: 3px solid var(--secondary) !important; }
        .badge.bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        .text-success { color: var(--secondary) !important; }
        .bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }

        /* ── Bootstrap Dropdown ── */

        /* ── Borders & Dividers ── */
        [data-theme="dark"] .border, [data-theme="dark"] .border-top,
        [data-theme="dark"] .border-bottom, [data-theme="dark"] .border-start,

        /* ── Progress ── */

        /* ── Nav Tabs ── */

        /* ── Footer ── */

        /* ── Modal ── */

        /* ── List group ── */

        /* ── FAB ── */

        /* ── Bootstrap Table — force full dark ── */
        /* Override Bootstrap 5 CSS variables so internals respect dark mode */
        [data-theme="dark"] .table-light,
        [data-theme="dark"] thead.table-light,
        [data-theme="dark"] thead.table-light tr,
        [data-theme="dark"] tbody tr td,

        /* ── Contrast fix: nền sáng/trắng → chữ tối | nền tối → chữ sáng ── */
                /* Fix contrast for inline background primary */
        [data-theme="dark"] [style*="background-color: var(--primary)"],
        [data-theme="dark"] [style*="background-color:var(--primary)"],
        [data-theme="dark"] [style*="background: var(--primary)"],
        [data-theme="dark"] [style*="background-color: var(--primary)"] *,
        [data-theme="dark"] [style*="background-color:var(--primary)"] *,
        [data-theme="dark"] [style*="background: var(--primary)"] *,

        /* Inline style dạng background-color:... */
        [data-theme="dark"] [style*="background-color:#fff"],
        [data-theme="dark"] [style*="background-color: #fff"],
        [data-theme="dark"] [style*="background-color:#ffffff"],
        [data-theme="dark"] [style*="background-color: #ffffff"],
        [data-theme="dark"] [style*="background-color:white"],
        [data-theme="dark"] [style*="background-color:#fff"] *,
        [data-theme="dark"] [style*="background-color: #fff"] *,
        [data-theme="dark"] [style*="background-color:#ffffff"] *,
        [data-theme="dark"] [style*="background-color: #ffffff"] *,
        [data-theme="dark"] [style*="background-color:white"] *,
        [data-theme="dark"] [style*="background:#fff"] *,
        [data-theme="dark"] [style*="background: #fff"] *,
        [data-theme="dark"] [style*="background:white"] *,
        /* Nền sáng Bootstrap còn sót → tối hóa */
        [data-theme="dark"] .table-secondary > td, [data-theme="dark"] .table-secondary > th,
        [data-theme="dark"] .table-primary > td, [data-theme="dark"] .table-primary > th,

        /* ── Bootstrap Card — force full dark ── */

        /* ── Muted text boost ── */
        [data-theme="dark"] [style*="color:rgba(115"],
        [data-theme="dark"] [style*="color:rgba(195"],
        [data-theme="dark"] [style*="color:rgba(25,29"],

        /* ── Calendar cells (student schedule) ── */

        /* ── Stat/Event cards ── */

        /* ── Hardcoded light backgrounds in inline styles ── */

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
    transition: all 0.2s ease;
}

.footer-custom .footer-links-list a:hover {
    color: #F49819 !important; /* Đổi màu sang cam khi hover */
    padding-left: 4px;
}

/* Đồng bộ Dark Mode cho Footer */

/* Sidebar Collapse Button Floating Style - Square */
.sidebar-collapse-btn {
    position: fixed;
    top: 50%;
    left: var(--sidebar-width);
    transform: translateX(-50%) translateY(-50%);
    width: 26px;
    height: 26px;
    border-radius: 4px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    background-color: #F49819;
    color: #ffffff !important;
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1300;
    cursor: pointer;
    box-shadow: 0 2px 10px rgba(0,0,0,0.35);
    transition: left 0.3s cubic-bezier(.4,0,.2,1), background-color 0.2s ease, transform 0.2s ease;
}
.sidebar-collapsed ~ .sidebar-collapse-btn,
.student-sidebar.sidebar-collapsed ~ .sidebar-collapse-btn {
    left: 72px;
}
.sidebar-collapse-btn:hover {
    background-color: #e08510 !important;
    color: #ffffff !important;
    border-color: #e08510 !important;
    transform: translateX(-50%) translateY(-50%) scale(1.12);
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
        $isReportsActive = activeGroup('student/dashboard') || activeGroup('student/grades');
        $isStudyActive = activeGroup('student/schedule') || activeGroup('student/courses');
        $isLibraryActive = activeGroup('student/quizzes') || activeGroup('tai-lieu') || activeGroup('tin-tuc');
        ?>
        <nav class="flex-grow-1 d-flex flex-column mt-2">
            <!-- Dropdown: Báo cáo -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="s-nav-link sidebar-dropdown-toggle <?= $isReportsActive ? 'active-parent expanded-open' : '' ?>" 
                   id="reportsDropdownToggle" 
                   data-label="Báo cáo" 
                   onclick="toggleSidebarDropdown(event, 'reportsDropdown')">
                    <span class="material-symbols-outlined">insights</span>
                    <span class="nav-label">Báo cáo</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isReportsActive ? 'show' : '' ?>" id="reportsDropdown">
                    <div class="floating-menu-title">Báo cáo</div>
                    <a href="<?= url('student/dashboard') ?>" class="sidebar-sub-link <?= activeGroup('student/dashboard') ? 'active' : '' ?>">
                        <span class="material-symbols-outlined fs-6">analytics</span>
                        <span>Tổng quan</span>
                    </a>
                    <a href="<?= url('student/grades') ?>" class="sidebar-sub-link <?= activeGroup('student/grades') ? 'active' : '' ?>">
                        <span class="material-symbols-outlined fs-6">military_tech</span>
                        <span>Kết quả học tập</span>
                    </a>
                </div>
            </div>

            <!-- Dropdown: Học tập -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="s-nav-link sidebar-dropdown-toggle <?= $isStudyActive ? 'active-parent expanded-open' : '' ?>" 
                   id="studyDropdownToggle" 
                   data-label="Học tập" 
                   onclick="toggleSidebarDropdown(event, 'studyDropdown')">
                    <span class="material-symbols-outlined">school</span>
                    <span class="nav-label">Học tập</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isStudyActive ? 'show' : '' ?>" id="studyDropdown">
                    <div class="floating-menu-title">Học tập</div>
                    <a href="<?= url('student/schedule') ?>" class="sidebar-sub-link <?= activeGroup('student/schedule') ? 'active' : '' ?>">
                        <span class="material-symbols-outlined fs-6">event_note</span>
                        <span>Lịch học</span>
                    </a>
                    <a href="<?= url('student/courses') ?>" class="sidebar-sub-link <?= activeGroup('student/courses') ? 'active' : '' ?>">
                        <span class="material-symbols-outlined fs-6">local_library</span>
                        <span>Lớp học của tôi</span>
                    </a>
                </div>
            </div>

            <!-- Dropdown: Thư viện -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="s-nav-link sidebar-dropdown-toggle <?= $isLibraryActive ? 'active-parent expanded-open' : '' ?>" 
                   id="libraryDropdownToggle" 
                   data-label="Thư viện" 
                   onclick="toggleSidebarDropdown(event, 'libraryDropdown')">
                    <span class="material-symbols-outlined">library_books</span>
                    <span class="nav-label">Thư viện</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isLibraryActive ? 'show' : '' ?>" id="libraryDropdown">
                    <div class="floating-menu-title">Thư viện</div>
                    <a href="<?= url('student/quizzes') ?>" class="sidebar-sub-link <?= activeGroup('student/quizzes') ? 'active' : '' ?>">
                        <span class="material-symbols-outlined fs-6">assignment</span>
                        <span>Bài tập</span>
                    </a>
                    <a href="<?= url('tai-lieu') ?>" class="sidebar-sub-link <?= activeGroup('tai-lieu') ? 'active' : '' ?>">
                        <span class="material-symbols-outlined fs-6">folder_open</span>
                        <span>Tài liệu</span>
                    </a>
                    <a href="<?= url('tin-tuc') ?>" class="sidebar-sub-link <?= activeGroup('tin-tuc') ? 'active' : '' ?>">
                        <span class="material-symbols-outlined fs-6">article</span>
                        <span>Tin tức</span>
                    </a>
                </div>
            </div>
            <a href="<?= url('support/requests') ?>" class="s-nav-link <?= activeGroup('support/requests') ? 'active' : '' ?>" data-label="Yêu cầu hỗ trợ">
                <span class="material-symbols-outlined">support_agent</span>
                <span class="nav-label">Yêu cầu hỗ trợ</span>
            </a>
        </nav>

        <!-- CTA -->
        <div class="mt-auto pt-3 sidebar-bottom-section" style="border-top: 1px solid rgba(255,255,255,.12);">
            <a href="<?= url('student/courses') ?>" class="sidebar-cta-btn mb-3" data-label="Học thôi">
                <span class="cta-icon-wrapper">
                    <span class="material-symbols-outlined">rocket_launch</span>
                </span>
                <span class="cta-text">
                    <span class="cta-title">Học thôi</span>
                    <span class="cta-subtitle">Vào lớp học ngay</span>
                </span>
                <span class="material-symbols-outlined cta-arrow">arrow_forward</span>
            </a>
            <a href="<?= url('auth/logout') ?>" class="sidebar-logout-btn" data-label="Đăng xuất">
                <span class="material-symbols-outlined">logout</span>
                <span class="nav-label">Đăng xuất</span>
            </a>
        </div>
    </aside>

    <!-- Sidebar Collapse Button (outside aside to avoid z-index clipping) -->
    <button class="sidebar-collapse-btn shadow-sm" id="sidebarToggleBtn" title="Đóng/Mở menu">
        <span class="material-symbols-outlined" id="toggleIcon" style="font-size: 1rem;"><?= ($sidebarState === 'collapsed') ? 'chevron_right' : 'chevron_left' ?></span>
    </button>

    <!-- ═══ Main Wrapper ═══ -->
    <div class="student-main-wrapper <?= $mainClass ?>" id="studentMainWrapper">

        <!-- Topbar -->
        <header class="student-topbar" style="justify-content: space-between;">
<!-- Toggle Button & Breadcrumbs -->
            <div class="d-flex align-items-center gap-3">
                <!-- Back Button -->
                <button class="topbar-toggle-btn flex-shrink-0" onclick="handleBackButton()" title="Quay lại trang trước" style="background: transparent; border: 1px solid var(--outline-variant); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--on-surface);">
                    <span class="material-symbols-outlined fs-4" id="backIcon">arrow_back</span>
                </button>
                <div id="topbarPageTitle" class="h5 mb-0 fw-bold ms-1 text-on-surface d-flex align-items-center gap-2 text-truncate" style="max-width: 500px;">
                    <?= e(trim(explode('|', $title ?? '')[0])) ?>
                </div>
            </div>

            <!-- Phải: Notif + User -->
            <div class="d-flex align-items-center gap-3">


                <!-- Theme Toggle -->
                <button class="theme-toggle-btn" id="themeToggleBtn" title="Chuyển chế độ sáng/tối">
                    <span class="material-symbols-outlined" id="themeToggleIcon">dark_mode</span>
                </button>


                <div class="topbar-divider"></div>








                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="topbar-user-name"><?= e($currentUser['full_name'] ?? $currentUser['name'] ?? 'Học viên') ?></div>
                        <div class="topbar-user-role">Học viên</div>
                    </div>
                    <a href="<?= url('profile') ?>">
                        <?= renderAvatar($currentUser['avatar'] ?? null, $currentUser['full_name'] ?? $currentUser['name'] ?? 'Học viên', 40, '0.85rem', '', 'student') ?>
                    </a>
                </div>
            </div>
        </header>
        <!-- Content -->
        <main class="student-content">
            <?= flashMessage() ?>
            <?= $content ?>
        </main>
        <?php require_once __DIR__ . '/../partials/footer.php'; ?>
        <script>
            (function(){
                const topbarTitle = document.getElementById('topbarPageTitle');
                const mainContent = document.querySelector('.student-content');
                if (topbarTitle && mainContent) {
                    const titles = mainContent.querySelectorAll('h2, h3');
                    for (const title of titles) {
                        if (title.closest('.modal')) continue;
                        
                        // Check if it's a main page title by font-size or classes
                        let isMainTitle = false;
                        const inlineSize = title.style.fontSize;
                        if (inlineSize && inlineSize.includes('rem') && parseFloat(inlineSize) >= 1.5) {
                            isMainTitle = true;
                        } else if (title.classList.contains('fs-1') || title.classList.contains('fs-2') || title.classList.contains('fs-3') || title.classList.contains('fs-4') || inlineSize.includes('20px')) {
                            // Some titles don't have inline style but have fs-* classes or inline px
                            isMainTitle = true;
                        } else if (title.classList.contains('fw-bolder') || title.classList.contains('fw-black')) {
                            // Final fallback: check computed style just in case
                            const computed = parseFloat(window.getComputedStyle(title).fontSize);
                            if (computed >= 22) isMainTitle = true;
                        }
                        
                        if (isMainTitle) {
                            topbarTitle.innerHTML = title.innerHTML;
                            topbarTitle.style.setProperty('display', 'flex', 'important');
                            // Normalize icon sizes in topbar
                            const icons = topbarTitle.querySelectorAll('.material-symbols-outlined, i');
                            icons.forEach(icon => {
                                icon.className = icon.className.replace(/fs-\d/g, '').trim();
                                icon.style.fontSize = '1.4rem';
                            });
                            title.style.display = 'none';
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
                if (!isOpen) {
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

        // ═══ Dark / Light Mode Toggle ═══
        (function () {
            const btn  = document.getElementById('themeToggleBtn');
            const icon = document.getElementById('themeToggleIcon');
            const html = document.documentElement;

            const saved = localStorage.getItem('site-theme') || 'light';
            applyTheme(saved);

            btn.addEventListener('click', () => {
                const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                applyTheme(next);
                localStorage.setItem('site-theme', next);
            });

            function applyTheme(theme) {
                html.setAttribute('data-theme', theme);
                icon.textContent = theme === 'dark' ? 'light_mode' : 'dark_mode';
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

    <!-- Transfer Class Modal -->
    <div class="modal fade" id="transferClassModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="transferClassForm" action="<?= url('api/support/transfer-class') ?>" method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Yêu cầu chuyển lớp</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Ca học mong muốn *</label>
                            <select class="form-select" name="shift" required>
                                <option value="">-- Chọn ca học --</option>
                                <option value="morning">Sáng</option>
                                <option value="afternoon">Chiều</option>
                                <option value="evening">Tối</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lý do chuyển lớp *</label>
                            <textarea class="form-control" name="reason" rows="4" required placeholder="Nêu rõ lý do bạn muốn chuyển lớp..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
                        <button type="submit" class="btn btn-primary">Gửi yêu cầu</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const transferForm = document.getElementById('transferClassForm');
        if (transferForm) {
            transferForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const btn = this.querySelector('button[type="submit"]');
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Đang gửi...';

                fetch(this.action, {
                    method: 'POST',
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    btn.disabled = false;
                    btn.textContent = 'Gửi yêu cầu';
                    if (data.success) {
                        alert('Đã gửi yêu cầu chuyển lớp thành công.');
                        bootstrap.Modal.getInstance(document.getElementById('transferClassModal')).hide();
                        this.reset();
                    } else {
                        alert('Lỗi: ' + (data.message || 'Đã có lỗi xảy ra.'));
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.textContent = 'Gửi yêu cầu';
                    alert('Lỗi hệ thống khi gửi form.');
                    console.error(err);
                });
            });
        }
    });
    </script>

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
    (function() {
        const BASE = '<?= rtrim(BASE_URL, '/') ?>';
        const ROLE_PREFIX = BASE + '/student/';
        const DASHBOARD_URL = BASE + '/student/dashboard';
        
        const currentHref = window.location.href.split('?')[0].split('#')[0];
        let relativePath = currentHref.toLowerCase().startsWith(ROLE_PREFIX.toLowerCase()) ? currentHref.substring(ROLE_PREFIX.length) : '';
        if (relativePath.endsWith('/')) {
            relativePath = relativePath.slice(0, -1);
        }
        const segments = relativePath.split('/').filter(Boolean);
        const isHomeLevel = segments.length <= 1;

        document.addEventListener('DOMContentLoaded', function() {
            const backIcon = document.getElementById('backIcon');
            if (!backIcon) return;
            backIcon.textContent = isHomeLevel ? 'home' : 'arrow_back';
        });

        window.handleBackButton = function() {
            if (isHomeLevel) {
                window.location.href = DASHBOARD_URL;
                return;
            }

            const actionVerbs = ['edit', 'show', 'create', 'update', 'delete', 'destroy', 'grade-writing'];

            if (segments.length > 0) {
                const lastSegment = segments[segments.length - 1];
                if (/^\d+$/.test(lastSegment)) {
                    segments.pop();
                    if (segments.length > 0 && actionVerbs.includes(segments[segments.length - 1])) {
                        segments.pop();
                    }
                } else {
                    segments.pop();
                }
            }

            if (segments.length === 0) {
                window.location.href = DASHBOARD_URL;
                return;
            }

            const targetUrl = ROLE_PREFIX + segments.join('/');
            window.location.href = targetUrl;
        };
    })();
    </script>
</body>
</html>
