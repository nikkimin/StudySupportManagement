<?php /* views/news/index.php */ ?>
<style>
    /* ── LIGHT MODE ── */
    body { background-color: #F0F6FC !important; color: #0d1c38; }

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
    .news-banner h1 { color: #F49819; }

    /* Search section */
    .search-section {
        background: #ffffff !important;
        border: 1px solid rgba(26, 52, 100, 0.1) !important;
        box-shadow: 0px 8px 24px rgba(26, 52, 100, 0.06);
        color: #0d1c38 !important;
        border-radius: 10px;
        position: sticky;
        top: 85px;
        z-index: 1020;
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
        background: linear-gradient(135deg, #F49819, #D9800A);
        color: #ffffff !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(244, 152, 25, 0.35);
    }

    /* Nút "Áp dụng" */
    .btn-search-apply {
        background: linear-gradient(135deg, #16538E, #0d1c38);
        color: #ffffff;
        border: none;
        height: 45px;
        border-radius: 6px;
        font-weight: 600;
        transition: all 0.25s ease;
    }
    .btn-search-apply:hover {
        background: linear-gradient(135deg, #F49819, #D9800A);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(244, 152, 25, 0.35);
    }

    /* ── DARK MODE ── */
    [data-theme="dark"] body { background-color: #0d1117 !important; color: #e2e8f0 !important; }

    [data-theme="dark"] .news-card {
        background: #161b27 !important;
        border-color: rgba(255,255,255,0.08) !important;
        box-shadow: 0 10px 30px rgba(0,0,0,0.3) !important;
    }
    [data-theme="dark"] .news-card .card-body { background: #161b27 !important; }
    [data-theme="dark"] .news-card .card-title { color: #F49819 !important; }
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
        background: linear-gradient(135deg, #F49819, #D9800A);
        color: #ffffff !important;
        border-color: transparent;
    }

    [data-theme="dark"] .btn-search-apply {
        background: linear-gradient(135deg, #1e2d50, #0d1c38);
        color: #f1f5f9;
        border: 1px solid rgba(255,255,255,0.1);
    }
    [data-theme="dark"] .btn-search-apply:hover {
        background: linear-gradient(135deg, #F49819, #D9800A);
        color: #ffffff;
    }
</style>

<div class="news-banner text-center py-5" style="background: url('<?= asset('default_images/tin-tuc.png') ?>?v=<?= file_exists(PUBLIC_PATH . '/default_images/tin-tuc.png') ? filemtime(PUBLIC_PATH . '/default_images/tin-tuc.png') : time() ?>') no-repeat center center; background-size: 100% 100%; min-height: 350px; display: flex; flex-direction: column; justify-content: center; border-radius: 12px; margin-bottom: 2rem;"></div>

<div class="container my-5">
    <!-- Thanh tìm kiếm -->
    <div class="search-section p-4 mb-5">
        <form action="<?= url('tin-tuc') ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tìm kiếm</label>
                <div class="input-group">
                    <span class="input-group-text border-0"><i class="fas fa-magnifying-glass"></i></span>
                    <input type="text" name="keyword" class="form-control border-0" placeholder="Nhập từ khóa..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Chuyên đề</label>
                <select name="category" class="form-select">
                    <option value="all" <?= ($_GET['category'] ?? '') === 'all' ? 'selected' : '' ?>>Tất cả</option>
                    <option value="Tin tức" <?= ($_GET['category'] ?? '') === 'Tin tức' ? 'selected' : '' ?>>Tin tức</option>
                    <option value="IELTS" <?= ($_GET['category'] ?? '') === 'IELTS' ? 'selected' : '' ?>>IELTS</option>
                    <option value="Sự kiện" <?= ($_GET['category'] ?? '') === 'Sự kiện' ? 'selected' : '' ?>>Sự kiện</option>
                    <option value="Khác" <?= ($_GET['category'] ?? '') === 'Khác' ? 'selected' : '' ?>>Khác</option>
                </select>
            </div>
            <?php 
                $curRole = Session::get('user_role') ?? '';
                $isStaff = in_array($curRole, ['admin', 'teacher', 'manager']);
                $isStudent = ($curRole === 'student');
                $curAccess = $_GET['access_type'] ?? 'all';
            ?>
            <?php if ($isStaff || $isStudent): ?>
            <div class="col-md-3">
                <label class="form-label fw-semibold">Loại tin tức</label>
                <select name="access_type" class="form-select">
                    <option value="all" <?= $curAccess === 'all' ? 'selected' : '' ?>>Tất cả loại</option>
                    <option value="public" <?= $curAccess === 'public' ? 'selected' : '' ?>>Công khai</option>
                    <option value="student" <?= $curAccess === 'student' ? 'selected' : '' ?>>Học viên</option>
                    <?php if ($isStaff): ?>
                    <option value="internal" <?= $curAccess === 'internal' ? 'selected' : '' ?>>Nội bộ</option>
                    <?php endif; ?>
                </select>
            </div>
            <?php endif; ?>
            <div class="col-md-auto ms-auto">
                <button type="submit" class="btn btn-search-apply w-100 px-4">Áp dụng</button>
            </div>
        </form>
    </div>

    <!-- Danh sách Card tin tức -->
    <div class="row g-4">
    <?php foreach ($newsList as $news): ?>
    <div class="col-md-4">
        <div class="card h-100 news-card border-0 d-flex flex-column position-relative">
            <?php 
                $thumb = !empty($news['thumbnail']) ? trim($news['thumbnail']) : '';
                if ($thumb === '' || strtolower($thumb) === 'null') {
                    $thumb = default_news_image();
                } elseif (preg_match('~^(https?://|data:)~i', $thumb)) {
                    // Giữ nguyên URL đầy đủ hoặc data URI
                } elseif (preg_match('~^([\\/]?storage|[\\/]?uploads?)[\\/].+~i', $thumb)) {
                    $thumb = get_image(ltrim($thumb, '/'), 'default_images/news-default.jpg');
                } else {
                    $thumb = get_image('uploads/news/' . ltrim($thumb, '/'), 'default_images/news-default.jpg');
                }
                $aType = $news['access_type'] ?? ($news['is_internal'] ? 'internal' : 'public');
            ?>
            <div class="position-relative">
                <img src="<?= $thumb ?>" class="card-img-top" alt="<?= htmlspecialchars($news['title']) ?>">
                <div class="position-absolute top-0 end-0 m-2">
                    <?php if ($aType === 'public'): ?>
                        <span class="badge bg-success bg-opacity-90 shadow-sm px-2 py-1"><i class="fas fa-globe me-1"></i>Công khai</span>
                    <?php elseif ($aType === 'student'): ?>
                        <span class="badge bg-primary bg-opacity-90 shadow-sm px-2 py-1"><i class="fas fa-user-graduate me-1"></i>Học viên</span>
                    <?php elseif ($aType === 'internal'): ?>
                        <span class="badge bg-warning text-dark bg-opacity-90 shadow-sm px-2 py-1"><i class="fas fa-lock me-1"></i>Nội bộ</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="card-body d-flex flex-column p-4">
                <h5 class="card-title fw-bold mb-2"><?= htmlspecialchars($news['title']) ?></h5>
                <p class="text-muted small mb-3">
                    <i class="far fa-clock me-1"></i><?= date('d/m/Y', strtotime($news['created_at'])) ?>
                    <span class="ms-3"><i class="fas fa-user-edit me-1"></i>Tạo bởi: <span class="fw-bold"><?= empty($news['created_by']) ? 'Hệ thống' : 'Admin' ?></span></span>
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