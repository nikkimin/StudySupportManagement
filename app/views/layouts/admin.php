<?php 
$currentUser = $currentUser ?? []; 
$cleanUserName = clean_user_name($currentUser['full_name'] ?? $currentUser['name'] ?? 'Admin');
$roleBadge = role_badge_info($currentUser['role'] ?? 'admin');
$sidebarState = $_COOKIE['admin_sidebar_state'] ?? 'expanded';
$sidebarClass = ($sidebarState === 'collapsed') ? 'sidebar-collapsed' : '';
$mainClass = ($sidebarState === 'collapsed') ? 'main-collapsed' : '';
$roleLabel = match ($currentUser['role'] ?? '') {
    ROLE_MANAGER => 'Giám đốc / Quản lý',
    ROLE_ADMIN => 'Quản trị viên',
    default => 'Quản trị hệ thống',
};
if (empty($_SESSION[CSRF_TOKEN_NAME])) {
    Session::generateCsrf();
}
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
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="<?= e(asset('css/dashboard.css')) ?>" rel="stylesheet">
    
    <style>
        :root {
            /* ── Primary: Navy Blue ── */
            --primary: #16538E;
            --primary-light: #1E6EBC;
            --primary-dark: #0d1c38;
            --primary-container: #DCEEFE;
            --on-primary: #ffffff;
            --on-primary-container: #0d1c38;

            /* ── Accent: Orange ── */
            --secondary: #D9800A;
            --secondary-bright: #F49819;
            --secondary-container: #E2EFFE;
            --on-secondary: #3a2e00;
            --on-secondary-container: #16538E;

            /* ── Tertiary ── */
            --tertiary: #1565C0;
            --tertiary-container: #E3EDFF;

            /* ── Surface ── */
            --surface: #F8FAFF;
            --on-surface: #0d1c38;
            --surface-variant: #EEF1FA;
            --on-surface-variant: #2A4070;
            --surface-container-lowest: #ffffff;
            --surface-container-low: #F0F3FC;
            --surface-container: #E8ECFA;
            --surface-container-high: #DDE3F5;

            /* ── Outline ── */
            --outline: #6B7A99;
            --outline-variant: #B8C4DC;

            /* ── Error ── */
            --error: #ba1a1a;

            /* ── Layout ── */
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 72px;
        }

        /* ══════════════════════════════════════════
           DARK MODE — Comprehensive Overrides
        ══════════════════════════════════════════ */
        [data-theme="dark"] {
            /* Primary */
            --primary:                  #7BAEE8;
            --primary-light:            #9BBFEA;
            --primary-dark:             #4A7ABF;
            --primary-container:        #16538E;
            --on-primary:               #0d1c38;
            --on-primary-container:     #DCEEFE;
            /* Secondary / Accent — orange stays vibrant */
            --secondary:                #F49819;
            --secondary-bright:         #F6A83E;
            --secondary-container:      #3a2e00;
            --on-secondary:             #FFECC8;
            --on-secondary-container:   #F49819;
            /* Tertiary */
            --tertiary:                 #1565C0;
            --tertiary-container:       #1a3055;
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
            --error-container:          #4a0000;
            --on-error-container:       #FFBAB3;
            /* Extra tokens */
            --inverse-surface:          #D6E3FF;
            --inverse-on-surface:       #0d1c38;
            --secondary-fixed:          #3a2e00;
            --on-secondary-fixed:       #F49819;
            --primary-fixed:            #16538E;
            --on-primary-fixed:         #DCEEFE;
        }

        /* ── Topbar ── */
        [data-theme="dark"] .topbar {
            background: rgba(13, 22, 34, 0.95) !important;
            border-bottom: 1px solid rgba(123, 174, 232, 0.12) !important;
            box-shadow: 0 2px 16px rgba(0,0,0,0.4) !important;
        }

        /* ── Body & Text ── */
        [data-theme="dark"] body {
            background-color: var(--surface);
            color: var(--on-surface);
        }
        [data-theme="dark"] .text-muted,
        [data-theme="dark"] .text-secondary {
            color: var(--outline) !important;
        }
        [data-theme="dark"] .text-dark { color: var(--on-surface) !important; }
        [data-theme="dark"] h1,[data-theme="dark"] h2,[data-theme="dark"] h3,
        [data-theme="dark"] h4,[data-theme="dark"] h5,[data-theme="dark"] h6 {
            color: var(--on-surface);
        }

        /* ── Icons (material-symbols) ── */
        [data-theme="dark"] .material-symbols-outlined {
            color: inherit;
        }
        [data-theme="dark"] .topbar .material-symbols-outlined {
            color: var(--on-surface-variant);
        }
        [data-theme="dark"] .sidebar-toggle-btn {
            background: var(--surface-container);
            color: var(--on-surface-variant);
        }
        [data-theme="dark"] .sidebar-toggle-btn:hover {
            background: rgba(123,174,232,0.12);
            color: var(--primary);
        }
        /* Bell icon */
        [data-theme="dark"] .btn-link.link-secondary {
            color: var(--on-surface-variant) !important;
        }
        [data-theme="dark"] .btn-link.link-secondary:hover {
            color: var(--primary) !important;
        }

        /* ── Sidebar (admin has dark sidebar — keep gradient, tweak active) ── */
        [data-theme="dark"] .sidebar {
            background: linear-gradient(180deg, #060d18 0%, #0d1a30 60%, #0f1e38 100%);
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
            font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        [data-theme="dark"] .sidebar-sub-link.active {
            background: rgba(123, 174, 232, 0.16) !important;
            color: #ffffff !important;
            box-shadow: none !important;
            border-left: 3px solid var(--secondary-bright) !important;
        }
        [data-theme="dark"] .nav-category {
            color: rgba(164, 184, 216, 0.5);
        }

        /* ── Cards ── */
        [data-theme="dark"] .card-custom {
            background-color: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3) !important;
        }
        [data-theme="dark"] .card-custom:hover {
            box-shadow: 0 8px 32px rgba(0,0,0,0.4) !important;
        }
        [data-theme="dark"] .bg-surface-container-lowest,
        [data-theme="dark"] .surface-container-lowest {
            background-color: var(--surface-container-lowest) !important;
        }

        /* ── Generic white backgrounds ── */
        [data-theme="dark"] .bg-white,
        [data-theme="dark"] [class*="card"],
        [data-theme="dark"] [style*="background:#fff"],
        [data-theme="dark"] [style*="background: #fff"],
        [data-theme="dark"] [style*="background:white"],
        [data-theme="dark"] [style*="background: white"] {
            background-color: var(--surface-container-low) !important;
            color: var(--on-surface) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .bg-light {
            background-color: var(--surface-container) !important;
        }

        /* ── Tables ── */
        [data-theme="dark"] .table {
            color: var(--on-surface);
            border-color: var(--outline-variant);
        }
        [data-theme="dark"] .table thead th {
            background: var(--surface-container) !important;
            color: var(--on-surface-variant) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .table tbody tr:hover {
            background: var(--surface-container-high) !important;
        }
        [data-theme="dark"] .table td,
        [data-theme="dark"] .table th {
            border-color: var(--outline-variant) !important;
            color: var(--on-surface);
        }
        [data-theme="dark"] .hover-row:hover {
            background: var(--surface-container-high) !important;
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
        [data-theme="dark"] .search-box {
            background-color: var(--surface-container-low) !important;
            color: var(--on-surface);
            border-color: var(--outline-variant);
        }
        [data-theme="dark"] .search-box:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(123,174,232,0.2) !important;
        }

        /* ── Buttons ── */
        .bg-primary-custom { background-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary:hover { background-color: var(--primary-light) !important; border-color: var(--primary-light) !important; color: #ffffff !important; }
        .badge.bg-primary { background-color: var(--primary) !important; color: #ffffff !important; }
        .btn-primary-tonal, .btn-light-primary { background-color: var(--primary-container) !important; border-color: var(--primary-container) !important; color: var(--on-primary-container) !important; }
        .btn-primary-tonal:hover, .btn-light-primary:hover { background-color: #B8D8F8 !important; border-color: #B8D8F8 !important; color: var(--on-primary-container) !important; }

        [data-theme="dark"] .bg-primary-custom { background-color: var(--primary) !important; color: var(--on-primary) !important; }
        [data-theme="dark"] .btn-primary,
        [data-theme="dark"] .btn-primary.text-white {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: var(--on-primary) !important;
        }
        [data-theme="dark"] .btn-primary:hover,
        [data-theme="dark"] .btn-primary.text-white:hover {
            background-color: var(--primary-light) !important;
            border-color: var(--primary-light) !important;
            color: var(--on-primary) !important;
        }
        [data-theme="dark"] .badge.bg-primary,
        [data-theme="dark"] .badge.bg-primary.text-white {
            background-color: var(--primary) !important;
            color: var(--on-primary) !important;
        }
        [data-theme="dark"] .btn-primary-tonal,
        [data-theme="dark"] .btn-light-primary {
            background-color: var(--primary-container) !important;
            border-color: var(--primary-container) !important;
            color: var(--on-primary-container) !important;
        }
        [data-theme="dark"] .btn-outline-primary {
            color: var(--primary) !important;
            border-color: var(--primary) !important;
        }
        [data-theme="dark"] .btn-outline-primary:hover {
            background: var(--primary-container) !important;
            color: var(--on-primary-container) !important;
        }
        [data-theme="dark"] .btn-outline-secondary {
            color: var(--outline) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .btn-outline-secondary:hover {
            background: var(--surface-container-high) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] .bg-primary-custom {
            background-color: var(--primary) !important;
            color: #0d1c38 !important;
        }
        /* Active/Selected pills & badges */
        [data-theme="dark"] .dropdown-item.active-dropdown {
            background: var(--primary-container);
            color: var(--on-primary-container);
        }

        /* ── Badges & Pills ── */
        [data-theme="dark"] .badge.bg-primary {
            background-color: var(--primary) !important;
            color: #0d1c38;
        }
        [data-theme="dark"] .badge.bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        [data-theme="dark"] .badge.bg-warning { background-color: #3a2e00 !important; color: #F49819 !important; }
        [data-theme="dark"] .badge.bg-danger  { background-color: #4a0000 !important; color: #FF8A80 !important; }
        [data-theme="dark"] .badge.bg-secondary { background-color: var(--surface-container-high) !important; color: var(--on-surface-variant) !important; }
        [data-theme="dark"] .badge.bg-light {
            background-color: var(--surface-container-high) !important;
            color: var(--on-surface) !important;
        }

        /* ── Alerts ── */
        [data-theme="dark"] .alert-success { background: var(--secondary-container) !important; color: var(--on-secondary-container) !important; border-left: 3px solid var(--secondary) !important; }
        [data-theme="dark"] .alert-danger  { background: #3d1a1a !important; color: #FFBAB3 !important; border-left: 3px solid #7a1a1a !important; }
        [data-theme="dark"] .alert-warning { background: #3a2e00 !important; color: #F49819 !important; border-left: 3px solid #8a6d00 !important; }
        [data-theme="dark"] .alert-info    { background: var(--surface-container) !important; color: var(--primary) !important; border-left: 3px solid var(--primary) !important; }

        /* ── Dropdowns ── */
        [data-theme="dark"] .dropdown-menu {
            background: var(--surface-container-low);
            border-color: var(--outline-variant);
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
        }
        [data-theme="dark"] .dropdown-item {
            color: var(--on-surface);
        }
        [data-theme="dark"] .dropdown-item:hover {
            background: var(--surface-container-high);
            color: var(--primary);
        }
        [data-theme="dark"] .dropdown-divider {
            border-color: var(--outline-variant);
        }
        /* Notification dropdown */
        [data-theme="dark"] #notifDropdown,
        [data-theme="dark"] [id*="notif"] .dropdown-panel {
            background: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
            box-shadow: 0 8px 40px rgba(0,0,0,0.5) !important;
        }

        /* ── Borders & Dividers ── */
        [data-theme="dark"] .border,
        [data-theme="dark"] .border-top,
        [data-theme="dark"] .border-bottom,
        [data-theme="dark"] .border-start,
        [data-theme="dark"] .border-end {
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] hr {
            border-color: var(--outline-variant);
            opacity: 0.5;
        }

        /* ── Progress & Stats ── */
        [data-theme="dark"] .progress {
            background-color: var(--surface-container-high);
        }
        [data-theme="dark"] .progress-bar {
            background-color: var(--primary);
        }

        /* ── Footer ── */
        [data-theme="dark"] footer {
            background: var(--surface-container-lowest) !important;
            border-top-color: var(--outline-variant) !important;
            color: var(--outline);
        }
        [data-theme="dark"] footer span,
        [data-theme="dark"] footer p { color: var(--outline); }

        /* ── Misc ── */
        [data-theme="dark"] .nav-tabs .nav-link.active {
            background: var(--surface-container-low);
            border-color: var(--outline-variant);
            color: var(--primary);
        }
        [data-theme="dark"] .nav-tabs .nav-link {
            color: var(--on-surface-variant);
        }
        [data-theme="dark"] .list-group-item {
            background: var(--surface-container-low);
            border-color: var(--outline-variant);
            color: var(--on-surface);
        }
        [data-theme="dark"] .modal-content {
            background: var(--surface-container-low);
            border-color: var(--outline-variant);
            color: var(--on-surface);
        }
        [data-theme="dark"] .modal-header,
        [data-theme="dark"] .modal-footer {
            border-color: var(--outline-variant);
        }

        /* ── Bootstrap Table — force full dark override ── */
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
        [data-theme="dark"] .table-light > th,
        [data-theme="dark"] .table-light > td,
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
        /* Striped rows */
        [data-theme="dark"] .table-striped > tbody > tr:nth-of-type(odd) > * {
            background-color: var(--surface-container) !important;
            color: var(--on-surface) !important;
        }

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

        /* btn-light: đổi sang nền tối trong dark mode */
        [data-theme="dark"] .btn-light {
            background-color: var(--surface-container-high) !important;
            border-color: var(--outline-variant) !important;
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] .btn-light:hover {
            background-color: var(--surface-container-high) !important;
            filter: brightness(1.15);
        }
        /* Các nền trắng/sáng theo inline style dạng background-color:... */
        [data-theme="dark"] [style*="background-color:#fff"],
        [data-theme="dark"] [style*="background-color: #fff"],
        [data-theme="dark"] [style*="background-color:#ffffff"],
        [data-theme="dark"] [style*="background-color: #ffffff"],
        [data-theme="dark"] [style*="background-color:white"],
        [data-theme="dark"] [style*="background-color: white"] {
            background-color: var(--surface-container-low) !important;
            color: var(--on-surface) !important;
        }
        /* Chữ bên trong các phần tử nền sáng dùng inline style */
        [data-theme="dark"] [style*="background-color:#fff"] *,
        [data-theme="dark"] [style*="background-color: #fff"] *,
        [data-theme="dark"] [style*="background-color:#ffffff"] *,
        [data-theme="dark"] [style*="background-color: #ffffff"] *,
        [data-theme="dark"] [style*="background-color:white"] *,
        [data-theme="dark"] [style*="background-color: white"] * {
            color: var(--on-surface) !important;
        }
        /* Chữ/icon bên trong nền trắng dạng background:#fff (shorthand) */
        [data-theme="dark"] [style*="background:#fff"] *,
        [data-theme="dark"] [style*="background: #fff"] *,
        [data-theme="dark"] [style*="background:white"] *,
        [data-theme="dark"] [style*="background: white"] * {
            color: var(--on-surface) !important;
        }
        /* Icon material-symbols trên nền tối → luôn màu sáng */
        [data-theme="dark"] .material-symbols-outlined {
            color: inherit;
        }
        /* Nền sáng Bootstrap còn sót: table-secondary, table-info, v.v. → tối hóa */
        [data-theme="dark"] .table-secondary > td,
        [data-theme="dark"] .table-secondary > th,
        [data-theme="dark"] .table > .table-secondary {
            background-color: var(--surface-container) !important;
            color: var(--on-surface-variant) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .table-primary > td,
        [data-theme="dark"] .table-primary > th,
        [data-theme="dark"] .table > .table-primary {
            background-color: var(--primary-container) !important;
            color: var(--on-primary-container) !important;
            border-color: var(--outline-variant) !important;
        }

        /* ── Bootstrap Card — force full dark override ── */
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
        [data-theme="dark"] .card-body { color: var(--on-surface); }
        [data-theme="dark"] .card-title { color: var(--on-surface); }
        [data-theme="dark"] .card-text  { color: var(--on-surface-variant); }
        [data-theme="dark"] .card .text-muted { color: var(--outline) !important; }
        [data-theme="dark"] .card-custom {
            background-color: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
        }

        /* ── Muted / Faded text — boost contrast ── */
        [data-theme="dark"] .text-muted { color: var(--outline) !important; }
        [data-theme="dark"] small, [data-theme="dark"] .small { color: var(--on-surface-variant); }
        /* Override hardcoded rgba grey text (used in faded calendar cells etc.) */
        [data-theme="dark"] [style*="color:rgba(115"],
        [data-theme="dark"] [style*="color: rgba(115"] {
            color: var(--outline) !important;
        }
        [data-theme="dark"] [style*="color:rgba(195"],
        [data-theme="dark"] [style*="color: rgba(195"] {
            color: var(--outline) !important;
        }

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
        [data-theme="dark"] .cal-cell.today .cal-day-num {
            color: var(--primary) !important;
        }
        [data-theme="dark"] .cal-cell.faded {
            background-color: transparent !important;
        }
        [data-theme="dark"] .cal-cell.faded .cal-day-num {
            color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .cal-day-num {
            color: var(--on-surface-variant) !important;
            font-weight: 600;
        }
        [data-theme="dark"] .cal-header { color: var(--outline) !important; }
        /* Calendar table borders */
        [data-theme="dark"] table.table td.border-0 { border-color: transparent !important; }

        /* ── Schedule / Event cards ── */
        [data-theme="dark"] .schedule-event-card {
            background: var(--surface-container-low) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] .schedule-event-card p {
            color: var(--on-surface) !important;
        }
        [data-theme="dark"] .detail-card {
            background: var(--surface-container-low) !important;
            border-top-color: var(--primary) !important;
        }
        [data-theme="dark"] .detail-card p { color: var(--on-surface); }
        [data-theme="dark"] .detail-card h4 { color: var(--on-surface); }

        /* ── Surface container backgrounds used in inline styles ── */
        /* These are already driven by CSS vars — just make sure vars resolve correctly */
        [data-theme="dark"] [style*="rgba(242,245,227"] {
            background: var(--surface-container) !important;
            border-color: var(--outline-variant) !important;
        }
        [data-theme="dark"] [style*="rgba(195,201,176"] {
            border-color: var(--outline-variant) !important;
        }

        /* ── Ensure all text inside tables is visible ── */
        [data-theme="dark"] .table * {
            color: var(--on-surface);
        }
        [data-theme="dark"] .table .text-muted,
        [data-theme="dark"] .table .fw-medium:not(.fw-bold) {
            color: var(--on-surface-variant) !important;
        }
        [data-theme="dark"] .table a:not(.btn) {
            color: var(--primary);
        }
        [data-theme="dark"] .table a:not(.btn):hover {
            color: var(--primary-light);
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
            transition: background .2s, color .2s, transform .3s;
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
            background: linear-gradient(180deg, #0d1c38 0%, #16538E 60%, #1a497a 100%);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            border-right: none;
            box-shadow: 4px 0 20px rgba(13, 28, 56, 0.25);
            transition: width .3s cubic-bezier(.4,0,.2,1);
            overflow: visible;
        }
        
        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 20px;
            color: rgba(255, 255, 255, 0.65);
            font-weight: 500;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.2s;
            margin-bottom: 2px;
            white-space: nowrap;
        }
        .sidebar-nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(4px);
        }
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
        
        .nav-category {
            font-size: 0.65rem;
            font-weight: 800;
            color: rgba(255, 255, 255, 0.35);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 12px 20px 6px 20px;
            white-space: nowrap;
        }

        .brand-logo-small {
            display: none;
        }
        .sidebar.sidebar-collapsed .brand-logo {
            display: none !important;
        }
        .sidebar.sidebar-collapsed .brand-logo-small {
            display: block !important;
            margin: 0 auto;
        }
        /* ═══ Sidebar Collapse ═══ */
        .sidebar.sidebar-collapsed {
            width: var(--sidebar-collapsed-width);
            padding-left: 8px;
            padding-right: 8px;
            overflow: visible !important;
        }
        .sidebar.sidebar-collapsed nav {
            overflow: visible !important;
        }
        .sidebar.sidebar-collapsed .nav-label {
            opacity: 0;
            width: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .sidebar.sidebar-collapsed .nav-category {
            opacity: 0;
            width: 0;
            height: 0;
            margin: 0;
            padding: 0;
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
            background: #0d1c38;
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: .8rem;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity .15s;
            z-index: 9999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .sidebar.sidebar-collapsed .sidebar-nav-link:hover::after {
            opacity: 1;
        }
        .sidebar.sidebar-collapsed .sidebar-bottom .nav-label {
            display: none !important;
        }

        /* ═══ Modern CTA Button (Tạo nhanh) ═══ */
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
        .sidebar.sidebar-collapsed .sidebar-bottom .sidebar-submenu.floating-show {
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
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(26, 52, 100, 0.1);
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            box-shadow: 0 2px 12px rgba(26, 52, 100, 0.06);
        }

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
            border-color: rgba(26, 52, 100, 0.35);
            box-shadow: 0 0 0 3px rgba(26, 52, 100, 0.12);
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
            background: var(--surface-container);
            color: var(--on-surface-variant);
            padding: 6px;
            border-radius: 6px;
            cursor: pointer;
            transition: background .15s;
        }
        .sidebar-toggle-btn:hover {
            background: var(--surface-container-high);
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
        
        /* Reusable Card */
        .card-custom {
            background-color: var(--surface-container-lowest);
            border: 1px solid rgba(26, 52, 100, 0.08);
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(26, 52, 100, 0.06), 0 1px 3px rgba(0,0,0,0.04);
            padding: 24px;
            transition: box-shadow 0.2s ease;
        }
        .card-custom:hover {
            box-shadow: 0 6px 24px rgba(26, 52, 100, 0.1), 0 2px 6px rgba(0,0,0,0.06);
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
            --secondary-container: #E2EFFE;
            --on-secondary-container: #16538E;
            --tertiary-fixed: #F49819;
            --on-tertiary-fixed: #0d1c38;
            --primary-fixed: #DCEEFE;
            --on-primary-fixed: #0d1c38;
            --secondary-fixed: #FFECC8;
            --on-secondary-fixed: #16538E;
            --secondary-fixed-dim: #F6A83E;
            --inverse-surface: #16538E;
            --inverse-on-surface: #F5F7FF;
            --error-container: #ffdad6;
            --on-error-container: #93000a;
        }

        /* Flash alerts */
        .alert { border-radius: 50px !important; border: none !important; }
        .alert-success { background: var(--secondary-container) !important; color: var(--on-secondary-container) !important; border-left: 3px solid var(--secondary) !important; }
        .badge.bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        .text-success { color: var(--secondary) !important; }
        .bg-success { background-color: var(--secondary) !important; color: var(--on-secondary) !important; }
        .alert-danger  { background: #ffdad6 !important; color: #93000a !important; }
        .alert-warning { background: #FFECC8 !important; color: #16538E !important; }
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
            box-shadow: 0 0 0 3px rgba(26, 52, 100, 0.12) !important;
            background: white !important;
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

    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeMobileSidebar()"></div>

    <!-- ═══ Sidebar ═══ -->
    <!-- ═══ Sidebar ═══ -->
    <aside class="sidebar <?= $sidebarClass ?> py-3 px-3" id="adminSidebar">
        <!-- Brand -->
        <div class="px-3 mb-3 text-center" style="min-height: 60px; display: flex; align-items: center; justify-content: center;">
            <a href="<?= url((($currentUser['role'] ?? '') === ROLE_MANAGER) ? 'manager/dashboard' : 'admin/dashboard') ?>" class="text-decoration-none">
                <img src="<?= url('default_images/logo.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="max-height:55px;width:auto;" class="brand-logo">
                <img src="<?= url('default_images/logo-small.svg?v=' . time()) ?>" alt="<?= APP_NAME ?>" style="width:40px;height:40px;" class="brand-logo-small">
            </a>
        </div>
        
        <!-- Navigation -->
        <?php $isManagerUser = ($currentUser['role'] ?? '') === ROLE_MANAGER; ?>
        <?php if ($isManagerUser): ?>
        <!-- ═══ MANAGER NAVIGATION (Giám đốc / Quản lý) ═══ -->
        <?php
        $isManagerApprovalActive = activeGroup('manager/change-requests') || activeGroup('manager/support') || activeGroup('admin/support');
        $isManagerReportsActive  = activeGroup('manager/reports') || activeGroup('admin/reports');
        $isManagerTrainingActive = activeGroup('manager/courses') || activeGroup('manager/classes') || activeGroup('manager/enrollments');
        $isManagerUsersActive    = activeGroup('manager/users');
        ?>
        <nav class="d-flex flex-column flex-grow-1 overflow-y-auto overflow-x-hidden mt-2">
            <!-- 1. TỔNG QUAN -->
            <a href="<?= url('manager/dashboard') ?>" class="sidebar-nav-link <?= (activeGroup('manager/dashboard') || activeGroup('manager')) && !activeGroup('manager/reports') && !activeGroup('manager/support') && !activeGroup('manager/contracts') && !activeGroup('manager/classes') && !activeGroup('manager/courses') && !activeGroup('manager/enrollments') && !activeGroup('manager/users') && !activeGroup('manager/audit-logs') && !activeGroup('assessments') && !activeGroup('manager/change-requests') ? 'active' : '' ?>" data-label="Tổng quan">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="nav-label">Tổng quan</span>
            </a>

            <!-- 2. PHÊ DUYỆT -->
            <?php
            $pendingChangeCount = 0;
            if (class_exists('ChangeRequestModel')) {
                try { $pendingChangeCount = (new ChangeRequestModel())->countPending(); } catch (\Throwable $e) {}
            }
            ?>
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)"
                   class="sidebar-nav-link sidebar-dropdown-toggle <?= $isManagerApprovalActive ? 'active-parent expanded-open' : '' ?>"
                   id="managerApprovalDropdownToggle"
                   data-label="Phê duyệt"
                   onclick="toggleSidebarDropdown(event, 'managerApprovalDropdown')">
                    <span class="material-symbols-outlined">fact_check</span>
                    <span class="nav-label">Phê duyệt</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isManagerApprovalActive ? 'show' : '' ?>" id="managerApprovalDropdown">
                    <div class="floating-menu-title">Phê duyệt</div>
                    <a href="<?= url('manager/change-requests') ?>" class="sidebar-sub-link <?= activeGroup('manager/change-requests') ? 'active' : '' ?>">
                        <span>Phê duyệt thay đổi</span>
                    </a>
                    <a href="<?= url('manager/support') ?>" class="sidebar-sub-link <?= (activeGroup('manager/support') || activeGroup('admin/support')) ? 'active' : '' ?>">
                        <span>Duyệt đơn</span>
                    </a>
                </div>
            </div>

            <!-- 3. ĐÀO TẠO -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="sidebar-nav-link sidebar-dropdown-toggle <?= $isManagerTrainingActive ? 'active-parent expanded-open' : '' ?>" 
                   id="managerTrainingDropdownToggle" 
                   data-label="Đào tạo" 
                   onclick="toggleSidebarDropdown(event, 'managerTrainingDropdown')">
                    <span class="material-symbols-outlined">local_library</span>
                    <span class="nav-label">Đào tạo</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isManagerTrainingActive ? 'show' : '' ?>" id="managerTrainingDropdown">
                    <div class="floating-menu-title">Đào tạo</div>
                    <a href="<?= url('manager/courses') ?>" class="sidebar-sub-link <?= activeGroup('manager/courses') ? 'active' : '' ?>">
                        <span>Khóa học</span>
                    </a>
                    <a href="<?= url('manager/classes') ?>" class="sidebar-sub-link <?= activeGroup('manager/classes') ? 'active' : '' ?>">
                        <span>Lớp học</span>
                    </a>
                    <a href="<?= url('manager/enrollments') ?>" class="sidebar-sub-link <?= activeGroup('manager/enrollments') ? 'active' : '' ?>">
                        <span>Ghi danh</span>
                    </a>
                </div>
            </div>

            <!-- 4. NHÂN SỰ -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="sidebar-nav-link sidebar-dropdown-toggle <?= $isManagerUsersActive ? 'active-parent expanded-open' : '' ?>" 
                   id="managerUsersDropdownToggle" 
                   data-label="Nhân sự" 
                   onclick="toggleSidebarDropdown(event, 'managerUsersDropdown')">
                    <span class="material-symbols-outlined">group</span>
                    <span class="nav-label">Nhân sự</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isManagerUsersActive ? 'show' : '' ?>" id="managerUsersDropdown">
                    <div class="floating-menu-title">Nhân sự</div>
                    <a href="<?= url('manager/users/students') ?>" class="sidebar-sub-link <?= activeGroup('manager/users/students') ? 'active' : '' ?>">
                        <span>Học viên</span>
                    </a>
                    <a href="<?= url('manager/users/staff') ?>" class="sidebar-sub-link <?= activeGroup('manager/users/staff') ? 'active' : '' ?>">
                        <span>Nhân sự</span>
                    </a>
                </div>
            </div>

            <!-- 5. HỢP ĐỒNG -->
            <a href="<?= url('manager/contracts') ?>" class="sidebar-nav-link <?= activeGroup('manager/contracts') ? 'active' : '' ?>" data-label="Hợp đồng">
                <span class="material-symbols-outlined">description</span>
                <span class="nav-label">Hợp đồng</span>
            </a>

            <!-- 6. ĐÁNH GIÁ -->
            <a href="<?= url('assessments') ?>" class="sidebar-nav-link <?= activeGroup('assessments') ? 'active' : '' ?>" data-label="Đánh giá">
                <span class="material-symbols-outlined">psychology</span>
                <span class="nav-label">Đánh giá</span>
            </a>

            <!-- 7. BÁO CÁO & THỐNG KÊ -->
            <a href="<?= url('manager/reports') ?>" 
               class="sidebar-nav-link <?= (activeGroup('manager/reports') || activeGroup('admin/reports')) ? 'active' : '' ?>" 
               data-label="Báo cáo & Thống kê">
                <span class="material-symbols-outlined">insights</span>
                <span class="nav-label">Báo cáo &amp; Thống kê</span>
            </a>

            <!-- 7. NHẬT KÝ HỆ THỐNG -->
            <a href="<?= url('manager/audit-logs') ?>" class="sidebar-nav-link <?= activeGroup('manager/audit-logs') ? 'active' : '' ?>" data-label="Nhật ký">
                <span class="material-symbols-outlined">manage_history</span>
                <span class="nav-label">Nhật ký hệ thống</span>
            </a>
        </nav>
        <?php else: ?>
        <!-- ═══ ADMIN NAVIGATION (Quản trị viên Hệ thống) ═══ -->
        <?php
        $isAdminApprovalActive = activeGroup('admin/change-requests') || activeGroup('admin/support');
        $isAdminTrainingActive = activeGroup('admin/classes') || activeGroup('teacher/quizzes') || activeGroup('teacher/lessons') || activeGroup('admin/quizzes') || activeGroup('admin/lessons') || activeGroup('admin/enrollments') || activeGroup('admin/enrollment') || activeGroup('admin/courses') || activeGroup('assessments');
        $isAdminUsersActive    = activeGroup('admin/users');
        $isAdminContentActive  = activeGroup('admin/documents') || activeGroup('admin/news');
        $isAdminReportsActive  = activeGroup('admin/reports');
        ?>
        <nav class="d-flex flex-column flex-grow-1 overflow-y-auto overflow-x-hidden mt-2">
            <!-- 1. TỔNG QUAN -->
            <a href="<?= url('admin/dashboard') ?>" class="sidebar-nav-link <?= (activeGroup('admin/dashboard') || activeGroup('admin')) && !activeGroup('admin/reports') && !activeGroup('admin/support') && !activeGroup('admin/contracts') && !activeGroup('admin/classes') && !activeGroup('admin/courses') && !activeGroup('admin/enrollments') && !activeGroup('admin/enrollment') && !activeGroup('admin/users') && !activeGroup('admin/documents') && !activeGroup('admin/news') && !activeGroup('admin/quizzes') && !activeGroup('admin/lessons') && !activeGroup('admin/audit-logs') && !activeGroup('assessments') && !activeGroup('admin/change-requests') ? 'active' : '' ?>" data-label="Tổng quan">
                <span class="material-symbols-outlined">dashboard</span>
                <span class="nav-label">Tổng quan</span>
            </a>

            <!-- 2. PHÊ DUYỆT -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)"
                   class="sidebar-nav-link sidebar-dropdown-toggle <?= $isAdminApprovalActive ? 'active-parent expanded-open' : '' ?>"
                   id="adminApprovalDropdownToggle"
                   data-label="Phê duyệt"
                   onclick="toggleSidebarDropdown(event, 'adminApprovalDropdown')">
                    <span class="material-symbols-outlined">fact_check</span>
                    <span class="nav-label">Phê duyệt</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isAdminApprovalActive ? 'show' : '' ?>" id="adminApprovalDropdown">
                    <div class="floating-menu-title">Phê duyệt</div>
                    <a href="<?= url('admin/change-requests') ?>" class="sidebar-sub-link <?= activeGroup('admin/change-requests') ? 'active' : '' ?>">
                        <span>Chờ duyệt thay đổi</span>
                    </a>
                    <a href="<?= url('admin/support') ?>" class="sidebar-sub-link <?= activeGroup('admin/support') ? 'active' : '' ?>">
                        <span>Duyệt hỗ trợ</span>
                    </a>
                </div>
            </div>

            <!-- 3. ĐÀO TẠO -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="sidebar-nav-link sidebar-dropdown-toggle <?= $isAdminTrainingActive ? 'active-parent expanded-open' : '' ?>" 
                   id="adminTrainingDropdownToggle" 
                   data-label="Đào tạo" 
                   onclick="toggleSidebarDropdown(event, 'adminTrainingDropdown')">
                    <span class="material-symbols-outlined">local_library</span>
                    <span class="nav-label">Đào tạo</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isAdminTrainingActive ? 'show' : '' ?>" id="adminTrainingDropdown">
                    <div class="floating-menu-title">Đào tạo</div>
                    <a href="<?= url('admin/courses') ?>" class="sidebar-sub-link <?= activeGroup('admin/courses') ? 'active' : '' ?>">
                        <span>Khóa học</span>
                    </a>
                    <a href="<?= url('admin/classes') ?>" class="sidebar-sub-link <?= activeGroup('admin/classes') ? 'active' : '' ?>">
                        <span>Lớp học</span>
                    </a>
                    <a href="<?= url('admin/enrollments') ?>" class="sidebar-sub-link <?= (activeGroup('admin/enrollments') || activeGroup('admin/enrollment')) ? 'active' : '' ?>">
                        <span>Ghi danh</span>
                    </a>
                    <a href="<?= url('admin/lessons') ?>" class="sidebar-sub-link <?= activeGroup('admin/lessons') ? 'active' : '' ?>">
                        <span>Bài học</span>
                    </a>
                    <a href="<?= url('admin/quizzes') ?>" class="sidebar-sub-link <?= activeGroup('admin/quizzes') ? 'active' : '' ?>">
                        <span>Đề thi</span>
                    </a>
                    <a href="<?= url('assessments') ?>" class="sidebar-sub-link <?= activeGroup('assessments') ? 'active' : '' ?>">
                        <span>Đánh giá</span>
                    </a>
                </div>
            </div>

            <!-- 4. NGƯỜI DÙNG -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="sidebar-nav-link sidebar-dropdown-toggle <?= $isAdminUsersActive ? 'active-parent expanded-open' : '' ?>" 
                   id="adminUsersDropdownToggle" 
                   data-label="Người dùng" 
                   onclick="toggleSidebarDropdown(event, 'adminUsersDropdown')">
                    <span class="material-symbols-outlined">group</span>
                    <span class="nav-label">Người dùng</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isAdminUsersActive ? 'show' : '' ?>" id="adminUsersDropdown">
                    <div class="floating-menu-title">Người dùng</div>
                    <a href="<?= url('admin/users/students') ?>" class="sidebar-sub-link <?= activeGroup('admin/users/students') ? 'active' : '' ?>">
                        <span>Học viên</span>
                    </a>
                    <a href="<?= url('admin/users/staff') ?>" class="sidebar-sub-link <?= activeGroup('admin/users/staff') ? 'active' : '' ?>">
                        <span>Nhân sự</span>
                    </a>
                </div>
            </div>

            <!-- 5. NỘI DUNG -->
            <div class="sidebar-dropdown-wrapper position-relative">
                <a href="javascript:void(0)" 
                   class="sidebar-nav-link sidebar-dropdown-toggle <?= $isAdminContentActive ? 'active-parent expanded-open' : '' ?>" 
                   id="adminContentDropdownToggle" 
                   data-label="Nội dung" 
                   onclick="toggleSidebarDropdown(event, 'adminContentDropdown')">
                    <span class="material-symbols-outlined">folder_special</span>
                    <span class="nav-label">Nội dung</span>
                    <span class="material-symbols-outlined nav-label ms-auto dropdown-chevron">expand_more</span>
                </a>
                <div class="sidebar-submenu <?= $isAdminContentActive ? 'show' : '' ?>" id="adminContentDropdown">
                    <div class="floating-menu-title">Nội dung</div>
                    <a href="<?= url('admin/documents') ?>" class="sidebar-sub-link <?= activeGroup('admin/documents') ? 'active' : '' ?>">
                        <span>Tài liệu</span>
                    </a>
                    <a href="<?= url('admin/news') ?>" class="sidebar-sub-link <?= activeGroup('admin/news') ? 'active' : '' ?>">
                        <span>Tin tức</span>
                    </a>
                </div>
            </div>

            <!-- 6. HỢP ĐỒNG -->
            <a href="<?= url('admin/contracts') ?>" class="sidebar-nav-link <?= activeGroup('admin/contracts') ? 'active' : '' ?>" data-label="Hợp đồng">
                <span class="material-symbols-outlined">description</span>
                <span class="nav-label">Hợp đồng</span>
            </a>

            <!-- 7. BÁO CÁO & THỐNG KÊ -->
            <a href="<?= url('admin/reports') ?>" 
               class="sidebar-nav-link <?= activeGroup('admin/reports') ? 'active' : '' ?>" 
               data-label="Báo cáo & Thống kê">
                <span class="material-symbols-outlined">insights</span>
                <span class="nav-label">Báo cáo &amp; Thống kê</span>
            </a>

            <!-- 8. NHẬT KÝ HỆ THỐNG -->
            <a href="<?= url('admin/audit-logs') ?>" class="sidebar-nav-link <?= activeGroup('admin/audit-logs') ? 'active' : '' ?>" data-label="Nhật ký">
                <span class="material-symbols-outlined">manage_history</span>
                <span class="nav-label">Nhật ký hệ thống</span>
            </a>
        </nav>
        <?php endif; ?>
        
        <!-- User Card Bottom (Thay thế nút Tạo Nhanh & link thô cũ) -->
        <div class="mt-auto border-top pt-3 sidebar-bottom" style="border-top: 1px solid rgba(255,255,255,0.1) !important; border-color: rgba(255,255,255,0.1) !important;">
            <a href="<?= url('profile') ?>" class="sidebar-user-card position-relative" data-label="<?= e($cleanUserName) ?> (<?= e($roleLabel) ?>)" title="Hồ sơ cá nhân">
                <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 36, '0.75rem', 'sidebar-user-avatar', $currentUser['role'] ?? 'admin') ?>
                <div class="sidebar-user-info">
                    <div class="sidebar-user-name"><?= e($cleanUserName) ?></div>
                    <div class="sidebar-user-role"><?= e($roleLabel) ?></div>
                </div>
            </a>
        </div>
    </aside>

    <!-- Sidebar Collapse Button (outside aside to avoid z-index clipping) -->
    <button type="button" class="sidebar-collapse-btn shadow-sm" onclick="toggleAdminSidebar()" title="Đóng/Mở menu">
        <span class="material-symbols-outlined" id="adminSidebarIcon" style="font-size: 1rem;"><?= ($sidebarState === 'collapsed') ? 'chevron_right' : 'chevron_left' ?></span>
    </button>

    <!-- ═══ Main Wrapper ═══ -->
    <div class="main-wrapper <?= $mainClass ?>" id="adminMainWrapper">
        <!-- Topbar -->
        <header class="topbar">
            <!-- Toggle Button & Breadcrumbs -->
            <div class="d-flex align-items-center gap-2 gap-sm-3">
                <!-- Mobile Hamburger Menu Button -->
                <button type="button" class="sidebar-toggle-btn d-lg-none" onclick="toggleAdminSidebar()" title="Mở danh mục menu" style="background: transparent; border: 1px solid var(--outline-variant); width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--on-surface);">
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
            
            <!-- User Menu -->
            <div class="d-flex align-items-center gap-2 gap-sm-3">

                <!-- Quick Action CTA Dropdown on Topbar -->
                <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                <div class="dropdown">
                    <button type="button" class="btn topbar-quick-btn shadow-sm" data-bs-toggle="dropdown" aria-expanded="false" title="Tạo nhanh">
                        <span class="material-symbols-outlined fs-5">add</span>
                        <span class="d-none d-md-inline">Tạo nhanh</span>
                        <span class="material-symbols-outlined fs-6 ms-0.5">expand_more</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 p-2" style="min-width: 220px; z-index: 1060;">
                        <li class="dropdown-header text-uppercase fw-bold text-muted px-3 py-1" style="font-size: 0.68rem; letter-spacing: 0.5px;">Tác vụ nhanh</li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('admin/courses/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">auto_stories</span><span>Thêm khóa học</span></a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('admin/classes/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">local_library</span><span>Thêm lớp học</span></a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('admin/lessons/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">menu_book</span><span>Thêm bài học</span></a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('admin/quizzes/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">quiz</span><span>Thêm đề thi</span></a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('assessments/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">psychology</span><span>Thêm phiếu đánh giá</span></a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('admin/users/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">person_add</span><span>Thêm người dùng</span></a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('admin/contracts/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">description</span><span>Thêm hợp đồng</span></a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('admin/documents/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">upload_file</span><span>Thêm tài liệu</span></a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= url('admin/news/create') ?>"><span class="material-symbols-outlined fs-5 text-primary">post_add</span><span>Thêm tin tức</span></a></li>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Avatar & Profile Dropdown (Tối giản thanh Header: Chỉ giữ duy nhất Avatar tròn 38px) -->
                <div class="dropdown">
                    <button type="button" class="header-avatar-trigger rounded-circle" data-bs-toggle="dropdown" aria-expanded="false" id="userProfileDropdown" title="Tài khoản &amp; Cài đặt">
                        <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 38, '0.82rem', 'rounded-circle shadow-sm', $currentUser['role'] ?? 'admin') ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-3 mt-2 p-2" aria-labelledby="userProfileDropdown" style="min-width: 260px; z-index: 1060;">
                        <!-- Khối thông tin tài khoản (Header section) -->
                        <li class="px-3 py-3 border-bottom mb-1">
                            <div class="d-flex align-items-center gap-3">
                                <?= renderAvatar($currentUser['avatar'] ?? null, $cleanUserName, 52, '1.1rem', 'border shadow-sm flex-shrink-0', $currentUser['role'] ?? 'admin') ?>
                                <div class="overflow-hidden flex-grow-1">
                                    <div class="fw-bold text-dark text-truncate" style="font-size: 0.95rem;"><?= e($cleanUserName) ?></div>
                                    <div class="text-muted small text-truncate mb-1.5" style="font-size: 0.78rem;"><?= e($currentUser['email'] ?? '') ?></div>
                                    <span class="<?= $roleBadge['class'] ?>" style="<?= $roleBadge['style'] ?>"><?= e($roleLabel) ?></span>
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

        <!-- Content Area -->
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
                const mainContent = document.querySelector('.main-wrapper > main');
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
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    // ═══ Sidebar Toggle ═══
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const main    = document.getElementById('adminMainWrapper');
        const overlay = document.getElementById('sidebarOverlay');
        const icon    = document.getElementById('adminSidebarIcon') || document.querySelector('#sidebarToggle .material-symbols-outlined');
        const collapseBtn = document.querySelector('.sidebar-collapse-btn');

        if (window.innerWidth < 992) {
            // Mobile: slide in/out
            sidebar.classList.toggle('mobile-open');
            overlay.classList.toggle('show');
            if (icon) icon.textContent = sidebar.classList.contains('mobile-open') ? 'chevron_left' : 'chevron_right';
        } else {
            // Desktop: collapse/expand
            sidebar.classList.toggle('sidebar-collapsed');
            main.classList.toggle('main-collapsed');
            const isCollapsed = sidebar.classList.contains('sidebar-collapsed');
            document.cookie = "admin_sidebar_state=" + (isCollapsed ? 'collapsed' : 'expanded') + "; path=/; max-age=31536000";
            if (icon) icon.textContent = isCollapsed ? 'chevron_right' : 'chevron_left';
            if (collapseBtn) collapseBtn.style.left = isCollapsed ? '72px' : 'var(--sidebar-width)';
            document.querySelectorAll('.sidebar-submenu.floating-show').forEach(el => el.classList.remove('floating-show'));
            document.querySelectorAll('.sidebar-dropdown-wrapper.is-open').forEach(el => el.classList.remove('is-open'));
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

    // ═══ Sidebar Dropdown (Nội dung của tôi) ═══
    function toggleSidebarDropdown(e, dropdownId) {
        e.preventDefault();
        e.stopPropagation();
        const sidebar = document.getElementById('adminSidebar');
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
        const sidebar = document.getElementById('adminSidebar');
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
    </script>
    <script>
    (function() {
        const BASE = '<?= rtrim(BASE_URL, '/') ?>';
        const isManager = <?= json_encode(($currentUser['role'] ?? '') === ROLE_MANAGER) ?>;
        const role = isManager ? 'manager' : 'admin';
        const ROLE_PREFIX = BASE + '/' + role + '/';
        const DASHBOARD_URL = BASE + '/' + role + '/dashboard';
        
        const currentPath = window.location.pathname.replace(/\/+$/, '');
        let basePath = '';
        try {
            basePath = new URL(BASE, window.location.origin).pathname.replace(/\/+$/, '');
        } catch(e) {}
        
        let appRelative = currentPath.startsWith(basePath) ? currentPath.substring(basePath.length).replace(/^\/+/, '') : '';
        const segments = appRelative.split('/').filter(Boolean);
        
        const isDashboard = segments.length === 0 || 
                            (segments.length === 1 && (segments[0] === 'admin' || segments[0] === 'manager')) ||
                            (segments.length === 2 && (segments[0] === 'admin' || segments[0] === 'manager') && segments[1] === 'dashboard');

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

            // 2. Smart Hierarchical Route Fallbacks
            if (segments.length > 0) {
                if (segments[0] === 'assessments') {
                    window.location.href = BASE + '/assessments';
                    return;
                }

                if (segments[0] === 'support' || segments[0] === 'profile') {
                    window.location.href = DASHBOARD_URL;
                    return;
                }

                if (segments[0] === 'admin' || segments[0] === 'manager') {
                    const mod = segments[1] || '';

                    if (mod === 'users') {
                        window.location.href = BASE + '/' + role + '/users/students';
                        return;
                    }

                    if (mod === 'reports') {
                        window.location.href = BASE + '/' + role + '/reports';
                        return;
                    }

                    if (['classes', 'courses', 'contracts', 'documents', 'news', 'lessons', 'quizzes', 'enrollments'].includes(mod)) {
                        window.location.href = BASE + '/' + role + '/' + mod;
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