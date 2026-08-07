<?php
/**
 * Layout: Student
 * Converted from HocVienDashBoard.html (Tailwind) → Bootstrap 5 + Custom CSS
 */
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
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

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
            overflow-y: auto;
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
            background: linear-gradient(135deg, #F49819, #D9800A) !important;
            color: #0d1c38 !important;
            box-shadow: 0 4px 18px rgba(244,152,25,0.35);
        }
        [data-theme="dark"] .s-nav-link.active .material-symbols-outlined { color: #0d1c38; }
        [data-theme="dark"] .s-nav-category { color: rgba(164, 184, 216, 0.5); }
        [data-theme="dark"] .sidebar-brand-title { filter: brightness(1.2); }
        [data-theme="dark"] .sidebar-brand-sub { color: rgba(164, 184, 216, 0.7); }
        /* CTA button in sidebar */
        [data-theme="dark"] .sidebar-cta {
            background: linear-gradient(45deg, #1a3464, #2a4e8c) !important;
            box-shadow: 0 4px 20px rgba(123,174,232,0.2);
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
        [data-theme="dark"] .btn-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; color: #0d1c38 !important; }
        [data-theme="dark"] .btn-primary:hover { filter: brightness(1.15); }
        [data-theme="dark"] .btn-outline-primary { color: var(--primary) !important; border-color: var(--primary) !important; }
        [data-theme="dark"] .btn-outline-primary:hover { background: var(--primary-container) !important; color: var(--on-primary-container) !important; }
        [data-theme="dark"] .btn-outline-secondary { color: var(--outline) !important; border-color: var(--outline-variant) !important; }
        [data-theme="dark"] .btn-outline-secondary:hover { background: var(--surface-container-high) !important; color: var(--on-surface) !important; }
        [data-theme="dark"] .bg-primary-custom { background-color: var(--primary) !important; color: #0d1c38 !important; }
        /* Forest gradient button stays as-is — dark enough already */

        /* ── Badges ── */
        [data-theme="dark"] .badge.bg-primary { background-color: var(--primary) !important; color: #0d1c38; }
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

        /* ── Notification Dropdown ── */
        [data-theme="dark"] #notifDropdown {
            background: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
            box-shadow: 0 8px 40px rgba(0,0,0,0.5) !important;
        }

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
            background: linear-gradient(45deg, #1a3464, #2a4e8c);
            box-shadow: 0 8px 30px rgba(123,174,232,0.25);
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
            <a href="javascript:void(0)" class="s-nav-link" data-label="Thông báo">
                <span class="material-symbols-outlined">notifications</span>
                <span class="nav-label">Thông báo</span>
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

    <!-- ═══ Main Wrapper ═══ -->
    <div class="student-main-wrapper <?= $mainClass ?>" id="studentMainWrapper">

        <!-- Topbar -->
        <header class="student-topbar" style="justify-content: space-between;">
            <!-- Nút Toggle Sidebar (trái) -->
            <button class="topbar-toggle-btn" id="sidebarToggleBtn" title="Đóng/Mở menu">
                <span class="material-symbols-outlined" id="sidebarToggleIcon"><?= ($sidebarState === 'collapsed') ? 'chevron_right' : 'chevron_left' ?></span>
            </button>

            <!-- Phải: Notif + User -->
            <div class="d-flex align-items-center gap-3">
                <!-- Notification Bell -->
                <div class="position-relative" id="notifWrapper">
                    <button class="topbar-icon-btn position-relative" id="notifBellBtn" title="Thông báo">
                        <span class="material-symbols-outlined">notifications</span>
                        <span id="notifBadge"
                              class="position-absolute"
                              style="top:2px;right:2px;background:var(--error);color:#fff;font-size:0.55rem;font-weight:800;
                                     min-width:16px;height:16px;border-radius:50px;display:none;align-items:center;
                                     justify-content:center;padding:0 3px;border:2px solid white;line-height:1;">0</span>
                    </button>

                    <!-- Dropdown Panel -->
                    <div id="notifDropdown"
                         style="display:none;position:absolute;top:calc(100% + 10px);right:-10px;width:340px;
                                background:#fff;border-radius:8px;box-shadow:0 8px 40px rgba(0,0,0,0.12);
                                border:1px solid rgba(195,201,176,0.3);z-index:9999;overflow:hidden;">
                        <div style="padding:14px 18px 10px;border-bottom:1px solid rgba(195,201,176,0.3);display:flex;align-items:center;justify-content:space-between;">
                            <span style="font-weight:700;font-size:0.9rem;color:var(--on-surface);">Thông báo</span>
                            <button onclick="markAllReadNotif()" id="markAllReadBtn"
                                    style="background:none;border:none;font-size:0.75rem;font-weight:600;color:var(--primary);cursor:pointer;padding:4px 8px;border-radius:4px;transition:background .15s;"
                                    onmouseover="this.style.background='var(--surface-container-low)'"
                                    onmouseout="this.style.background='none'">
                                Đánh dấu tất cả đã đọc
                            </button>
                        </div>
                        <div id="notifList" style="max-height:360px;overflow-y:auto;"></div>
                        <div id="notifEmpty" style="display:none;padding:32px;text-align:center;color:var(--outline);">
                            <span class="material-symbols-outlined" style="font-size:2.5rem;opacity:.4;display:block;margin-bottom:8px;">notifications_none</span>
                            <span style="font-size:0.85rem;">Không có thông báo mới</span>
                        </div>
                    </div>
                </div>

                <!-- Theme Toggle -->
                <button class="theme-toggle-btn" id="themeToggleBtn" title="Chuyển chế độ sáng/tối">
                    <span class="material-symbols-outlined" id="themeToggleIcon">dark_mode</span>
                </button>

                <!-- Nút Báo lỗi -->
                <button type="button" class="btn btn-sm d-flex align-items-center gap-1 rounded-pill px-3 py-1 fw-medium" title="Báo lỗi" style="font-size:0.8rem; border:1px solid var(--outline-variant); color: #e53935; background: transparent;" data-bs-toggle="modal" data-bs-target="#supportModal">
                    <span class="material-symbols-outlined" style="font-size:1.1rem;">bug_report</span>
                    <span>Báo lỗi</span>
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


    </div>

    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const sidebar     = document.getElementById('studentSidebar');
        const mainWrapper = document.getElementById('studentMainWrapper');
        const toggleBtn   = document.getElementById('sidebarToggleBtn');
        const toggleIcon  = document.getElementById('sidebarToggleIcon');
        const overlay     = document.getElementById('sidebarOverlay');
        const isMobile    = () => window.innerWidth <= 991;

        toggleBtn.addEventListener('click', () => {
            if (isMobile()) {
                sidebar.classList.toggle('sidebar-open');
                overlay.classList.toggle('show');
                toggleIcon.textContent = sidebar.classList.contains('sidebar-open') ? 'chevron_left' : 'chevron_right';
            } else {
                sidebar.classList.toggle('sidebar-collapsed');
                mainWrapper.classList.toggle('main-collapsed');
                const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
                toggleIcon.textContent = isCollapsed ? 'chevron_right' : 'chevron_left';
                document.cookie = "student_sidebar_state=" + (isCollapsed ? 'collapsed' : 'expanded') + "; path=/; max-age=31536000";
                document.querySelectorAll('.sidebar-submenu.floating-show').forEach(el => el.classList.remove('floating-show'));
                document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(el => el.classList.remove('is-open'));
            }
        });

        overlay.addEventListener('click', () => {
            sidebar.classList.remove('sidebar-open');
            overlay.classList.remove('show');
            toggleIcon.textContent = 'chevron_right';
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
    </script>

    <script>
    // ═══════════════════════════════════════════════
    // NOTIFICATION SYSTEM
    // ═══════════════════════════════════════════════
    const NOTIF_API = '<?= url('api/notifications') ?>';
    let notifOpen = false;

    document.getElementById('notifBellBtn').addEventListener('click', function(e) {
        e.stopPropagation();
        notifOpen = !notifOpen;
        document.getElementById('notifDropdown').style.display = notifOpen ? 'block' : 'none';
        if (notifOpen) fetchNotifications();
    });

    document.addEventListener('click', function(e) {
        if (notifOpen && !document.getElementById('notifWrapper').contains(e.target)) {
            notifOpen = false;
            document.getElementById('notifDropdown').style.display = 'none';
        }
    });

    function notifIcon(type) {
        const icons = {
            new_lesson:           'menu_book',
            new_quiz:             'quiz',
            new_assignment:       'assignment',
            assignment_submitted: 'assignment_turned_in',
            quiz_submitted:       'edit_note',
            quiz_graded:          'grade',
            support:              'support_agent',
        };
        return icons[type] || 'notifications';
    }

    function renderNotifications(notifications) {
        const list  = document.getElementById('notifList');
        const empty = document.getElementById('notifEmpty');
        if (!notifications || notifications.length === 0) {
            list.innerHTML = '';
            empty.style.display = 'block';
            return;
        }
        empty.style.display = 'none';
        list.innerHTML = notifications.map(n => `
            <div onclick="handleNotifClick(${n.id}, '${n.link || ''}')"
                 style="padding:12px 18px;display:flex;gap:12px;align-items:flex-start;cursor:pointer;
                        transition:background .15s;background:${n.is_read == 1 ? '#fff' : 'rgba(155,211,44,0.06)'};"
                 onmouseover="this.style.background='var(--surface-container-low)'"
                 onmouseout="this.style.background='${n.is_read == 1 ? '#fff' : 'rgba(155,211,44,0.06)'}'">
                <div style="width:36px;height:36px;border-radius:50%;background:${n.is_read == 1 ? 'var(--surface-container-high)' : 'var(--secondary-container)'};
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span class="material-symbols-outlined" style="font-size:1rem;color:${n.is_read == 1 ? 'var(--outline)' : 'var(--secondary)'};">
                        ${notifIcon(n.type)}
                    </span>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:0.82rem;font-weight:${n.is_read == 1 ? '500' : '700'};color:var(--on-surface);
                                line-height:1.3;margin-bottom:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                        ${n.title}
                    </div>
                    <div style="font-size:0.75rem;color:var(--outline);line-height:1.3;display:-webkit-box;
                                -webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                        ${n.message || ''}
                    </div>
                    <div style="font-size:0.68rem;color:var(--outline);margin-top:4px;opacity:.7;">${n.time_ago}</div>
                </div>
                ${n.is_read == 0 ? '<div style="width:7px;height:7px;border-radius:50%;background:var(--primary);flex-shrink:0;margin-top:5px;"></div>' : ''}
                ${n.is_deletable ? `
                <button class="btn btn-sm text-danger p-1" title="Xóa thông báo" onclick="deleteNotif(${n.id}, event)" style="margin-left: 8px;">
                    <span class="material-symbols-outlined" style="font-size:1.1rem;">delete</span>
                </button>
                ` : ''}
            </div>
        `).join('<hr style="margin:0;border-color:rgba(195,201,176,0.2);">');
    }

    function handleNotifClick(id, link) {
        fetch('<?= url('api/notifications/read') ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + id
        })
        .then(r => r.json())
        .then(data => {
            updateBadge(data.unread_count);
            if (link) window.location.href = link;
            else fetchNotifications();
        });
    }

    function markAllReadNotif() {
        fetch('<?= url('api/notifications/read-all') ?>', { method: 'POST' })
        .then(r => r.json())
        .then(() => { updateBadge(0); fetchNotifications(); });
    }

    function updateBadge(count) {
        const badge = document.getElementById('notifBadge');
        if (count > 0) {
            badge.textContent = count > 99 ? '99+' : count;
            badge.style.display = 'flex';
        } else {
            badge.style.display = 'none';
        }
    }

    function fetchNotifications() {
        fetch(NOTIF_API)
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                updateBadge(data.unread_count);
                renderNotifications(data.notifications);
            }
        })
        .catch(() => {});
    }

    fetchNotifications();
    setInterval(fetchNotifications, 30000);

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

    function deleteNotif(id, event) {
        event.stopPropagation();
        if (!confirm('Bạn có chắc chắn muốn xóa thông báo này?')) return;
        fetch('<?= url('api/notifications/delete') ?>', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'id=' + id
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                updateBadge(data.unread_count);
                fetchNotifications();
            } else {
                alert(data.message || 'Có lỗi xảy ra');
            }
        });
    }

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
                fetchNotifications(); // Refresh notifications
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
                    <div class="modal-header">
                        <h5 class="modal-title">Báo lỗi / Yêu cầu hỗ trợ</h5>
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
</body>
</html>