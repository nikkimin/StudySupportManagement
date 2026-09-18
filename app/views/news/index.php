<?php /* views/news/index.php */ ?>
<style>
    /* ── LIGHT MODE ── */
    .news-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0px 10px 30px rgba(22, 83, 142, 0.07);
        transition: all 0.3s ease;
        border: 1px solid rgba(22, 83, 142, 0.08) !important;
        overflow: hidden;
    }
    .news-card:hover {
        transform: translateY(-6px);
        box-shadow: 0px 20px 40px rgba(22, 83, 142, 0.15);
    }

    /* Banner */
    .news-banner h1 { color: var(--secondary, #F49819); }

    /* Search section */
    .search-section {
        background: #ffffff !important;
        border: 1px solid rgba(22, 83, 142, 0.1) !important;
        box-shadow: 0px 8px 24px rgba(22, 83, 142, 0.06);
        color: #0d1c38 !important;
        border-radius: 16px;
        position: sticky;
        top: 85px;
        z-index: 1020;
    }
    .search-section .form-label { color: #4a5568; }
    .search-section .form-control,
    .search-section .form-select {
        background-color: #f0f4ff !important;
        border: 1px solid rgba(22, 83, 142, 0.15) !important;
        color: #0d1c38 !important;
        border-radius: 10px;
    }
    .search-section .form-control::placeholder { color: #94a3b8; }
    .search-section .input-group-text {
        background-color: #f0f4ff !important;
        border-color: rgba(22, 83, 142, 0.15) !important;
        color: #6b7280;
    }

    /* Card */
    .news-card .card-img-top {
        width: 100%;
        height: 220px;
        object-fit: cover;
        object-position: center;
        border-radius: 16px 16px 0 0;
        background: #e8eef8;
    }
    .news-card .card-title { color: var(--primary, #16538E); }
    .news-card .card-text  { color: #4a5568; }
    .news-card .text-muted { color: #6b7280 !important; }

    /* Nút "Xem chi tiết" */
    .btn-news-detail {
        background: linear-gradient(135deg, var(--primary, #16538E), #0d3a66);
        color: #ffffff !important;
        border: none;
        border-radius: 50px;
        padding: 7px 18px;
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
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(244, 152, 25, 0.35);
    }

    /* Nút "Áp dụng" */
    .btn-search-apply {
        background: linear-gradient(135deg, #16538E, #0d3a66);
        color: #ffffff;
        border: none;
        height: 45px;
        border-radius: 50px;
        font-weight: 600;
        transition: all 0.25s ease;
    }
    .btn-search-apply:hover {
        background: linear-gradient(135deg, #F49819, #D9800A);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(244, 152, 25, 0.35);
        transform: translateY(-2px);
    }

    /* ── DARK MODE ── */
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
    <?php 
        $curCategory = $_GET['category'] ?? 'all';
        $curRole = Session::get('user_role') ?? '';
        $isStaff = in_array($curRole, ['admin', 'teacher', 'manager']);
        $isStudent = ($curRole === 'student');
        $curAccess = $_GET['access_type'] ?? 'all';
        $curFromDate = $_GET['from_date'] ?? '';
        $curToDate = $_GET['to_date'] ?? '';
        $curKeyword = $_GET['keyword'] ?? '';
        $hasAdvanced = (!empty($curFromDate) || !empty($curToDate) || $curAccess !== 'all');

        $categories = [
            'all'      => 'Tất cả chuyên mục',
            'Tin tức'  => 'Tin tức trung tâm',
            'IELTS'    => 'Cẩm nang IELTS',
            'Sự kiện'  => 'Lịch thi & Sự kiện',
            'Khác'     => 'Khác'
        ];
    ?>

    <!-- 1. Lọc nhanh (Quick Filter Pills) -->
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <span class="text-secondary small fw-bold me-1"><i class="fas fa-bolt text-warning me-1"></i>Lọc nhanh:</span>
            <?php foreach ($categories as $catKey => $catLabel):
                $isActive = ($curCategory === $catKey);
            ?>
                <a href="<?= url('tin-tuc?' . http_build_query(array_merge($_GET, ['category' => $catKey, 'page' => 1]))) ?>"
                   class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary bg-white' ?>"
                   style="font-size: 0.82rem;">
                    <?= $catLabel ?>
                </a>
            <?php endforeach; ?>
        </div>

        <!-- Nút toggle Lọc nâng cao -->
        <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 ms-auto"
                type="button" data-bs-toggle="collapse" data-bs-target="#advancedNewsFilter" aria-expanded="<?= $hasAdvanced ? 'true' : 'false' ?>">
            <i class="fas fa-sliders"></i>
            <span>Lọc nâng cao</span>
            <?php if ($hasAdvanced): ?>
                <span class="badge bg-danger rounded-pill ms-1">!</span>
            <?php endif; ?>
        </button>
    </div>

    <!-- 2. Lọc nâng cao xổ xuống (Advanced Filter Panel) -->
    <div class="collapse <?= $hasAdvanced ? 'show' : '' ?> mb-4" id="advancedNewsFilter">
        <div class="card card-body border-0 shadow-sm rounded-4 p-4" style="background: #f8fafc; border: 1px solid rgba(22,83,142,0.1) !important;">
            <form action="<?= url('tin-tuc') ?>" method="GET" class="row g-3 align-items-end">
                <input type="hidden" name="category" value="<?= htmlspecialchars($curCategory) ?>">
                
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-secondary mb-1"><i class="fas fa-search me-1"></i>Từ khóa</label>
                    <input type="text" name="keyword" class="form-control rounded-pill px-3 py-2" style="font-size: 0.88rem;"
                           placeholder="Nhập tiêu đề hoặc tóm tắt..." value="<?= htmlspecialchars($curKeyword) ?>">
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-secondary mb-1"><i class="far fa-calendar-alt me-1"></i>Từ ngày</label>
                    <input type="date" name="from_date" class="form-control rounded-pill px-3 py-2" style="font-size: 0.88rem;"
                           value="<?= htmlspecialchars($curFromDate) ?>">
                </div>

                <div class="col-6 col-md-3">
                    <label class="form-label small fw-bold text-secondary mb-1"><i class="far fa-calendar-alt me-1"></i>Đến ngày</label>
                    <input type="date" name="to_date" class="form-control rounded-pill px-3 py-2" style="font-size: 0.88rem;"
                           value="<?= htmlspecialchars($curToDate) ?>">
                </div>

                <?php if ($isStaff || $isStudent): ?>
                <div class="col-12 col-md-2">
                    <label class="form-label small fw-bold text-secondary mb-1"><i class="fas fa-shield me-1"></i>Loại tin</label>
                    <select name="access_type" class="form-select rounded-pill px-3 py-2" style="font-size: 0.88rem;">
                        <option value="all" <?= $curAccess === 'all' ? 'selected' : '' ?>>Tất cả</option>
                        <option value="public" <?= $curAccess === 'public' ? 'selected' : '' ?>>Công khai</option>
                        <option value="student" <?= $curAccess === 'student' ? 'selected' : '' ?>>Học viên</option>
                        <?php if ($isStaff): ?>
                        <option value="internal" <?= $curAccess === 'internal' ? 'selected' : '' ?>>Nội bộ</option>
                        <?php endif; ?>
                    </select>
                </div>
                <?php endif; ?>

                <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm" style="font-size: 0.88rem;">
                        <i class="fas fa-filter me-1"></i>Áp dụng
                    </button>
                    <a href="<?= url('tin-tuc') ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold" style="font-size: 0.88rem;">
                        Đặt lại
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Danh sách Card tin tức -->
    <?php if (empty($newsList)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center my-4">
            <div class="mb-3">
                <i class="fas fa-newspaper fa-3x text-muted opacity-50"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Chưa tìm thấy bài viết phù hợp</h5>
            <p class="text-secondary small mb-3">Vui lòng thử từ khóa khác hoặc điều chỉnh lại các tiêu chí lọc.</p>
            <div>
                <a href="<?= url('tin-tuc') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold" style="font-size: 0.88rem;">
                    <i class="fas fa-rotate-left me-1"></i>Xem tất cả tin tức
                </a>
            </div>
        </div>
    <?php else: ?>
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

        <!-- Phân trang tối đa 20 tin tức / trang -->
        <?php 
            $totP = $totalPages ?? 1;
            $curP = $page ?? 1;
            $totItems = $total ?? count($newsList);
        ?>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-5 pt-3 border-top">
            <p class="text-secondary small mb-0">
                Hiển thị <strong><?= min($totItems, ($curP - 1) * ($perPage ?? 20) + 1) ?> - <?= min($totItems, $curP * ($perPage ?? 20)) ?></strong> trong tổng số <strong><?= $totItems ?></strong> bài viết
            </p>

            <?php if ($totP > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0 gap-1">
                        <li class="page-item <?= $curP <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link rounded-pill px-3 py-1.5 <?= $curP <= 1 ? 'text-muted' : 'text-primary' ?>"
                               href="<?= url('tin-tuc?' . http_build_query(array_merge($_GET, ['page' => $curP - 1]))) ?>">
                                <i class="fas fa-chevron-left me-1"></i>Trước
                            </a>
                        </li>
                        <?php 
                            $startP = max(1, $curP - 2);
                            $endP   = min($totP, $curP + 2);
                            if ($startP > 1):
                        ?>
                            <li class="page-item"><a class="page-link rounded-circle text-center" style="width:34px;height:34px;line-height:20px;" href="<?= url('tin-tuc?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a></li>
                            <?php if ($startP > 2): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                        <?php endif; ?>

                        <?php for ($p = $startP; $p <= $endP; $p++): ?>
                            <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                                <a class="page-link rounded-circle text-center fw-bold <?= $p === $curP ? 'bg-primary text-white border-primary shadow-sm' : 'text-dark' ?>"
                                   style="width:34px;height:34px;line-height:20px;"
                                   href="<?= url('tin-tuc?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                                    <?= $p ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($endP < $totP): ?>
                            <?php if ($endP < $totP - 1): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                            <li class="page-item"><a class="page-link rounded-circle text-center" style="width:34px;height:34px;line-height:20px;" href="<?= url('tin-tuc?' . http_build_query(array_merge($_GET, ['page' => $totP]))) ?>"><?= $totP ?></a></li>
                        <?php endif; ?>

                        <li class="page-item <?= $curP >= $totP ? 'disabled' : '' ?>">
                            <a class="page-link rounded-pill px-3 py-1.5 <?= $curP >= $totP ? 'text-muted' : 'text-primary' ?>"
                               href="<?= url('tin-tuc?' . http_build_query(array_merge($_GET, ['page' => $curP + 1]))) ?>">
                                Sau<i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>