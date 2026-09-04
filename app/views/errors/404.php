<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Không tìm thấy trang | <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script>
        (function() {
            var t = localStorage.getItem('site-theme') || 'light';
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F0F6FC;
            color: #0d1c38;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .error-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 50px 40px;
            box-shadow: 0 20px 40px rgba(13, 28, 56, 0.08);
            max-width: 520px;
            width: 100%;
            text-align: center;
        }
        .error-badge {
            font-size: 5.5rem;
            font-weight: 800;
            color: #16538E;
            line-height: 1;
            letter-spacing: -2px;
        }
        .error-icon {
            color: #F49819;
            font-size: 3.5rem;
            margin-bottom: 15px;
        }
        .btn-brand {
            background: #16538E;
            color: #ffffff;
            border-radius: 50px;
            padding: 12px 32px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(22, 83, 142, 0.25);
            transition: all 0.25s ease;
        }
        .btn-brand:hover {
            background: #124373;
            color: #ffffff;
            transform: translateY(-2px);
        }
        [data-theme="dark"] body {
            background: #070d18;
            color: #E2EAFF;
        }
        [data-theme="dark"] .error-card {
            background: #0a1324;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        [data-theme="dark"] .error-badge {
            color: #7BAEE8;
        }
    </style>
</head>
<body>
<div class="error-card">
    <div class="error-icon"><i class="fas fa-ghost"></i></div>
    <div class="error-badge">404</div>
    <h2 class="fw-bold mt-3 mb-2">Trang không tồn tại</h2>
    <p class="text-secondary mb-4">Trang bạn đang tìm kiếm không tồn tại, đã đổi địa chỉ hoặc đã bị xóa khỏi hệ thống.</p>
    <a href="<?= url('') ?>" class="btn-brand"><i class="fas fa-house"></i> Về trang chủ</a>
</div>
</body>
</html>
