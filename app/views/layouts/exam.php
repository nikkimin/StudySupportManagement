<?php
/**
 * Layout: Exam (Focus Mode)
 * Dùng cho các trang làm bài tự luyện / thi thử — KHÔNG kèm header/footer/sidebar
 * của site, để tránh vỡ giao diện (đặc biệt với khách vãng lai không đăng nhập).
 */
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(!empty($title) ? ($title . ' - ' . APP_NAME) : APP_NAME) ?></title>
    <link rel="icon" type="image/svg+xml" href="<?= url('default_images/logo-small.svg') ?>">

    <!-- Preload Fonts & Material Symbols (Khắc phục lỗi preload và FOUT flash ligature icons) -->
    <link rel="preload" href="<?= e(asset('fonts/material-symbols-outlined.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/material-symbols.css')) ?>?v=<?= file_exists(PUBLIC_PATH . '/css/material-symbols.css') ? filemtime(PUBLIC_PATH . '/css/material-symbols.css') : '1.0' ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200&display=block" rel="stylesheet">

    <style>
        :root {
            --primary:               #16538E;
            --primary-container:     #F49819;
            --on-primary:            #ffffff;
            --surface:               #F0F6FC;
            --surface-container-low: #F5F7FF;
            --surface-container:     #EEF0FA;
            --surface-container-high:#E8EBF5;
            --on-surface:            #0d1c38;
            --on-surface-variant:    #2A4070;
            --outline:               #6B7A99;
            --outline-variant:       #C5CCE0;
            --error:                 #ba1a1a;
        }
        html, body {
            height: 100%;
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--surface);
            color: var(--on-surface);
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            vertical-align: middle;
        }
        /* Thanh trên cùng cố định: logo, tên đề, timer, nộp bài */
        .exam-topbar {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: #fff;
            border-bottom: 1px solid var(--outline-variant);
            box-shadow: 0 2px 10px rgba(13,28,56,0.06);
        }
        .exam-logo {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.05rem;
            white-space: nowrap;
        }
        .exam-timer {
            font-family: 'Courier New', monospace;
            font-weight: 800;
            font-size: 1.15rem;
            color: var(--primary);
            background: var(--surface-container-low);
            border-radius: 50px;
            padding: 6px 18px;
            border: 1px solid var(--outline-variant);
        }
        .exam-timer.exam-timer-danger {
            color: var(--error);
            background: #FFEBEE;
            border-color: #FFCDD2;
        }
        .exam-main {
            min-height: calc(100vh - 64px);
        }
    </style>
</head>
<body>
    <?= $content ?? '' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
