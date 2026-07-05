<?php /* views/news/index.php */ ?>
<style>
    /* ── LIGHT MODE ── */
    body { background-color: #FFFEF5 !important; color: #0d1c38; }

    .news-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0px 10px 30px rgba(26, 52, 100, 0.07);
        transition: all 0.3s ease;
        border: 1px solid rgba(26, 52, 100, 0.08) !important;
    }
    .news-card:hover {
        transform: translateY(-8px);
        box-shadow: 0px 20px 40px rgba(26, 52, 100, 0.15);
    }

    /* Banner */
    .news-banner h1 { color: #F5C800; }

    /* Search section */
    .search-section {
        background: #ffffff !important;
        border: 1px solid rgba(26, 52, 100, 0.1) !important;
        box-shadow: 0px 8px 24px rgba(26, 52, 100, 0.06);
        color: #0d1c38 !important;
        border-radius: 10px;
    }
    .search-section .form-label { color: #4a5568; }
    .search-section .form-control,
    .search-section .form-select {
        background-color: #f0f4ff !important;
        border: 1px solid rgba(26, 52, 100, 0.15) !important;
        color: #0d1c38 !important;
    }
    .search-section .form-control::placeholder { color: #94a3b8; }
    .search-section .input-group-text {
        background-color: #f0f4ff !important;
        border-color: rgba(26, 52, 100, 0.15) !important;
        color: #6b7280;
    }

    /* Card */
    .news-card .card-img-top {
        width: 100%;
        height: 220px;
        object-fit: cover;
        object-position: center;
        border-radius: 12px 12px 0 0;
        background: #e8eef8;
    }
    .news-card .card-title { color: #1A3464; }
    .news-card .card-text  { color: #4a5568; }
    .news-card .text-muted { color: #6b7280 !important; }

    /* Nút "Xem chi tiết" */
    .btn-news-detail {
        background: linear-gradient(135deg, #1A3464, #0d1c38);
        color: #ffffff !important;
        border: none;
        border-radius: 6px;
        padding: 6px 16px;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.25s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .btn-news-detail:hover {
        background: linear-gradient(135deg, #F5C800, #e6b800);
        color: #0d1c38 !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(245, 200, 0, 0.35);
    }

    /* Nút "Áp dụng" */
    .btn-search-apply {
        background: linear-gradient(135deg, #1A3464, #0d1c38);
        color: #ffffff;
        border: none;
        height: 45px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.25s ease;
    }
    .btn-search-apply:hover {
        background: linear-gradient(135deg, #F5C800, #e6b800);
        color: #0d1c38;
        box-shadow: 0 4px 12px rgba(245, 200, 0, 0.35);
    }

    /* ── DARK MODE ── */
    [data-theme="dark"] body { background-color: #0d1117 !important; color: #e2e8f0 !important; }

    [data-theme="dark"] .news-card {
        background: #161b27 !important;
        border-color: rgba(255,255,255,0.08) !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3) !important;
    }
    [data-theme="dark"] .news-card .card-body { background: #161b27 !important; }
    [data-theme="dark"] .news-card .card-title { color: #F5C800 !important; }
    [data-theme="dark"] .news-card .card-text  { color: #cbd5e1 !important; }
    [data-theme="dark"] .news-card .text-muted  { color: #94a3b8 !important; }

    [data-theme="dark"] .search-section {
        background: #161b27 !important;
        border-color: rgba(255,255,255,0.08) !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] .search-section .form-label { color: #cbd5e1 !important; }
    [data-theme="dark"] .search-section .form-control,
    [data-theme="dark"] .search-section .form-select {
        background-color: #1e2433 !important;
        border-color: rgba(255,255,255,0.12) !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .search-section .form-control::placeholder { color: #64748b !important; }
    [data-theme="dark"] .search-section .input-group-text {
        background-color: #1e2433 !important;
        border-color: rgba(255,255,255,0.12) !important;
        color: #94a3b8 !important;
    }

    [data-theme="dark"] .btn-news-detail {
        background: linear-gradient(135deg, #1e2d50, #0d1c38);
        color: #f1f5f9 !important;
        border: 1px solid rgba(255,255,255,0.1);
    }
    [data-theme="dark"] .btn-news-detail:hover {
        background: linear-gradient(135deg, #F5C800, #e6b800);
        color: #0d1c38 !important;
        border-color: transparent;
    }

    [data-theme="dark"] .btn-search-apply {
        background: linear-gradient(135deg, #1e2d50, #0d1c38);
        color: #f1f5f9;
        border: 1px solid rgba(255,255,255,0.1);
    }
    [data-theme="dark"] .btn-search-apply:hover {
        background: linear-gradient(135deg, #F5C800, #e6b800);
        color: #0d1c38;
    }
</style>

<div class="news-banner text-center py-5" style="background: linear-gradient(rgba(13,28,56,0.75), rgba(13,28,56,0.85)), url('<?= asset('images/banner-bg.png') ?>'); background-size: cover; background-position: center;">
    <h1 class="display-4 fw-bold" style="color: #F5C800;">Tin tức</h1>
    <p class="text-light opacity-75">Danh sách các tin mới nhất</p>
</div>

<div class="container my-5">
    <!-- Thanh tìm kiếm -->
    <div class="search-section p-4 mb-5">
        <form action="<?= url('tin-tuc') ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-semibold">Tìm kiếm</label>
                <div class="input-group">
                    <span class="input-group-text border-0"><i class="fas fa-search"></i></span>
                    <input type="text" name="keyword" class="form-control border-0" placeholder="Nhập từ khóa..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Chuyên đề</label>
                <select name="category" class="form-select">
                    <option value="all" <?= ($_GET['category'] ?? '') === 'all' ? 'selected' : '' ?>>Tất cả</option>
                    <option value="Tin tức" <?= ($_GET['category'] ?? '') === 'Tin tức' ? 'selected' : '' ?>>Tin tức</option>
                    <option value="IELTS" <?= ($_GET['category'] ?? '') === 'IELTS' ? 'selected' : '' ?>>IELTS</option>
                    <option value="Sự kiện" <?= ($_GET['category'] ?? '') === 'Sự kiện' ? 'selected' : '' ?>>Sự kiện</option>
                    <option value="Khác" <?= ($_GET['category'] ?? '') === 'Khác' ? 'selected' : '' ?>>Khác</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-search-apply w-100">Áp dụng</button>
            </div>
        </form>
    </div>

    <!-- Danh sách Card tin tức -->
    <div class="row g-4">
    <?php foreach ($newsList as $news): ?>
    <div class="col-md-4">
        <div class="card h-100 news-card border-0 d-flex flex-column">
            <?php 
                $thumb = !empty($news['thumbnail']) ? trim($news['thumbnail']) : '';
                if ($thumb === '' || strtolower($thumb) === 'null') {
                    $thumb = 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=500';
                } elseif (preg_match('~^(https?://|data:)~i', $thumb)) {
                    // Giữ nguyên URL đầy đủ hoặc data URI
                } elseif (preg_match('~^([\\/]?storage|[\\/]?uploads?)[\\/].+~i', $thumb)) {
                    $thumb = asset(ltrim($thumb, '/'));
                } else {
                    $thumb = asset('uploads/news/' . ltrim($thumb, '/'));
                }
            ?>
            <img src="<?= $thumb ?>" class="card-img-top" alt="<?= htmlspecialchars($news['title']) ?>" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=500';">
            
            <div class="card-body d-flex flex-column p-4">
                <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($news['title']) ?></h5>
                <p class="text-muted small mb-3">
                    <i class="far fa-clock me-1"></i><?= date('d/m/Y', strtotime($news['created_at'])) ?>
                </p>
                <p class="card-text small flex-grow-1">
                    <?= htmlspecialchars($news['summary']) ?>
                </p>
                <a href="<?= url('news/' . $news['slug']) ?>" class="btn-news-detail mt-3 align-self-start">
                    <i class="fas fa-arrow-right"></i> Xem chi tiết
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>