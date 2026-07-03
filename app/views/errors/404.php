<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Không tìm thấy trang | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .error-page { display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:100vh; text-align:center; background:#f5f7fb; }
        .error-code { font-size:8rem; font-weight:800; color:#4f46e5; line-height:1; }
        .error-title { font-size:2rem; color:#1e293b; margin:.5rem 0; }
        .error-desc { color:#64748b; margin-bottom:2rem; }
        .btn-home { background:#4f46e5; color:#fff; padding:.75rem 2rem; border-radius:4px; text-decoration:none; font-weight:600; }
        .btn-home:hover { background:#4338ca; }
    </style>
</head>
<body>
<div class="error-page">
    <div class="error-code"><i class="fas fa-ghost"></i></div>
    <div class="error-code">404</div>
    <div class="error-title">Trang không tồn tại</div>
    <p class="error-desc">Trang bạn đang tìm kiếm không tồn tại hoặc đã bị di chuyển.</p>
    <a href="<?= url('') ?>" class="btn-home"><i class="fas fa-home"></i> Về trang chủ</a>
</div>
</body>
</html>
