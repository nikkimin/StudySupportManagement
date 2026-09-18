<?php /* views/documents/index.php */ ?>
<style>
    /* ── LIGHT MODE ── */
    .doc-sidebar {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0px 8px 24px rgba(22, 83, 142, 0.07);
        border: 1px solid rgba(22, 83, 142, 0.08);
    }
    .doc-sidebar h5 {
        color: #4a5568;
        font-size: 0.75rem;
        letter-spacing: 0.8px;
    }
    .doc-sidebar .list-group-item {
        border: none;
        padding: 12px 20px;
        font-weight: 600;
        color: #334155;
        border-radius: 12px;
        margin-bottom: 4px;
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }
    .doc-sidebar .list-group-item.active {
        background-color: var(--primary, #16538E) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(22, 83, 142, 0.25);
    }
    .doc-sidebar .list-group-item:hover:not(.active) {
        background-color: #eef2ff;
        color: var(--primary, #16538E);
    }

    .doc-card {
        background: #ffffff;
        border-radius: 16px;
        box-shadow: 0px 8px 24px rgba(22, 83, 142, 0.06);
        transition: all 0.3s ease;
        border: 1px solid rgba(22, 83, 142, 0.08) !important;
        overflow: hidden;
    }
    .doc-card:hover {
        transform: translateY(-4px);
        box-shadow: 0px 16px 36px rgba(22, 83, 142, 0.12);
        border-color: rgba(22, 83, 142, 0.2) !important;
    }
    .doc-thumb {
        width: 160px;
        height: 110px;
        object-fit: cover;
        border-radius: 10px;
        background: #e8eef8;
    }

    /* Tiêu đề tài liệu */
    .doc-card .doc-title-link {
        color: #0d1c38;
        text-decoration: none;
        font-weight: 700;
        font-size: 17px;
        line-height: 1.4;
        transition: color 0.2s ease;
    }
    .doc-card .doc-title-link:hover { color: var(--primary, #16538E); }

    /* Nút Vào Học */
    .btn-enter-learning {
        background: linear-gradient(135deg, var(--primary, #16538E), #0d3a66);
        color: #ffffff !important;
        font-weight: 700;
        font-size: 13px;
        padding: 8px 20px;
        border-radius: 50px;
        text-decoration: none;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(22, 83, 142, 0.25);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .btn-enter-learning:hover {
        background: linear-gradient(135deg, #F49819, #D9800A);
        color: #ffffff !important;
        box-shadow: 0 6px 16px rgba(244,152,25,0.4);
        transform: translateY(-2px);
    }

    /* Badge */
    .badge-tai-lieu { background-color: #16538E; color: white; }
    .badge-video    { background-color: #1698DC; color: white; }

    /* Search bar */
    .doc-search-bar {
        background: #ffffff;
        border-radius: 10px;
        border: 1px solid rgba(26,52,100,0.1);
        box-shadow: 0 4px 16px rgba(26,52,100,0.06);
    }

    /* Nút Lọc */
    .btn-filter {
        background: linear-gradient(135deg, #16538E, #0d1c38);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        padding: 8px 20px;
        transition: all 0.25s ease;
    }
    .btn-filter:hover {
        background: linear-gradient(135deg, #F49819, #D9800A);
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(244,152,25,0.35);
    }

    /* ── DARK MODE ── */
    [data-theme="dark"] .doc-sidebar {
        background: #161b27 !important;
        border-color: rgba(255,255,255,0.08) !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.3) !important;
    }
    [data-theme="dark"] .doc-sidebar h5 { color: #94a3b8 !important; }
    [data-theme="dark"] .doc-sidebar .list-group-item {
        background-color: transparent !important;
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .doc-sidebar .list-group-item.active {
        background-color: var(--primary, #16538E) !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(22, 83, 142, 0.4) !important;
    }
    [data-theme="dark"] .doc-sidebar .list-group-item:hover:not(.active) {
        background-color: rgba(255,255,255,0.06) !important;
        color: #f1f5f9 !important;
    }

    [data-theme="dark"] .doc-card {
        background: #161b27 !important;
        border-color: rgba(255,255,255,0.08) !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.3) !important;
    }
    [data-theme="dark"] .doc-card .doc-title-link { color: #f1f5f9 !important; }
    [data-theme="dark"] .doc-card .doc-title-link:hover { color: #F49819 !important; }
    [data-theme="dark"] .doc-card p,
    [data-theme="dark"] .doc-card span { color: #cbd5e1 !important; }
    [data-theme="dark"] .doc-card .text-muted { color: #94a3b8 !important; }

    [data-theme="dark"] .btn-enter-learning {
        background: linear-gradient(135deg, #1e2d50, #0d1c38) !important;
        color: #f1f5f9 !important;
        border: 1px solid rgba(255,255,255,0.1);
        box-shadow: none !important;
    }
    [data-theme="dark"] .btn-enter-learning:hover {
        background: linear-gradient(135deg, #F49819, #D9800A) !important;
        color: #ffffff !important;
        border-color: transparent !important;
        box-shadow: 0 4px 12px rgba(244,152,25,0.3) !important;
    }

    [data-theme="dark"] .doc-search-bar {
        background: #161b27 !important;
        border-color: rgba(255,255,255,0.08) !important;
        box-shadow: none !important;
    }
    [data-theme="dark"] .doc-search-bar .input-group-text {
        background-color: #1e2433 !important;
        border-color: rgba(255,255,255,0.12) !important;
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .doc-search-bar .form-control {
        background-color: #1e2433 !important;
        border-color: rgba(255,255,255,0.12) !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .doc-search-bar .form-control::placeholder { color: #64748b !important; }

    [data-theme="dark"] .btn-filter {
        background: linear-gradient(135deg, #1e2d50, #0d1c38) !important;
        color: #f1f5f9 !important;
        border: 1px solid rgba(255,255,255,0.1) !important;
    }
    [data-theme="dark"] .btn-filter:hover {
        background: linear-gradient(135deg, #F49819, #D9800A) !important;
        color: #ffffff !important;
        border-color: transparent !important;
    }

    [data-theme="dark"] .dropdown-menu {
        background-color: #161b27 !important;
        border: 1px solid rgba(255,255,255,0.08) !important;
        box-shadow: 0 8px 24px rgba(0,0,0,0.3) !important;
    }
    [data-theme="dark"] .dropdown-header {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .form-check-label {
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .form-check-input {
        background-color: rgba(255,255,255,0.1);
        border-color: rgba(255,255,255,0.2);
    }
    [data-theme="dark"] .form-check-input:checked {
        background-color: #F49819;
        border-color: #F49819;
    }

    [data-theme="dark"] .text-muted { color: #94a3b8 !important; }

    /* Hero Section */
    .doc-hero-section {
        background: linear-gradient(135deg, #0d1c38 0%, #16538E 100%);
        border-radius: 0 0 24px 24px;
        box-shadow: 0 8px 24px rgba(13, 28, 56, 0.15);
    }
    [data-theme="dark"] .doc-hero-section {
        background: linear-gradient(135deg, #070d18 0%, #0f172a 100%);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
    }

    /* Quick Filter Pills */
    .quick-filter-wrapper {
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 6px;
        -webkit-overflow-scrolling: touch;
    }
    .quick-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 0.88rem;
        font-weight: 700;
        text-decoration: none;
        background: #ffffff;
        color: #334155;
        border: 1.5px solid rgba(22, 83, 142, 0.12);
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
    }
    .quick-pill:hover {
        border-color: var(--primary, #16538E);
        color: var(--primary, #16538E);
        transform: translateY(-2px);
    }
    .quick-pill.active {
        background: var(--primary, #16538E);
        color: #ffffff !important;
        border-color: var(--primary, #16538E);
        box-shadow: 0 4px 12px rgba(22, 83, 142, 0.25);
    }
    [data-theme="dark"] .quick-pill {
        background: #161b27;
        color: #cbd5e1;
        border-color: rgba(255, 255, 255, 0.1);
    }
    [data-theme="dark"] .quick-pill:hover {
        border-color: #38bdf8;
        color: #38bdf8;
    }
    [data-theme="dark"] .quick-pill.active {
        background: #38bdf8;
        color: #0b1120 !important;
        border-color: #38bdf8;
        box-shadow: 0 4px 12px rgba(56, 189, 248, 0.35);
    }

    @media (max-width: 575.98px) {
        .doc-card .d-flex.align-items-start {
            flex-direction: column !important;
        }
        .doc-thumb {
            width: 100% !important;
            height: 150px !important;
        }
        .doc-card .d-flex.justify-content-between {
            flex-direction: column !important;
            gap: 8px !important;
        }
        .doc-card .d-flex.justify-content-between h5 {
            max-width: 100% !important;
        }
        .doc-card p {
            padding-right: 0 !important;
        }
    }
</style>

<!-- Hero Section -->
<div class="doc-hero-section py-5 text-center text-white position-relative mb-4">
    <div class="container position-relative">
        <span class="badge bg-warning text-dark fw-bold rounded-pill px-3 py-1.5 mb-3 shadow-sm" style="font-size: 0.8rem;">
            <i class="fas fa-graduation-cap me-1"></i> KHO ĐỀ THI THỬ & TÀI LIỆU CHUẨN IELTS
        </span>
        <h1 class="fw-bold mb-3 text-white display-6" style="font-size: calc(1.35rem + 1.2vw);">
            Bộ Đề Thi Thử IELTS & Tài Liệu Tự Luyện Online
        </h1>
        <p class="lead mx-auto mb-4 text-light px-3" style="max-width: 720px; font-size: 0.98rem; opacity: 0.92; line-height: 1.6;">
            Trải nghiệm giao diện thi mô phỏng định dạng chuẩn Cambridge & Actual Tests. Tự động tính giờ, tự động chấm điểm Listening, Reading và gửi bài luận Writing cho giáo viên chấm theo 4 tiêu chí.
        </p>
        <div class="d-flex justify-content-center flex-wrap gap-2 gap-sm-3 px-2">
            <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill border border-white border-opacity-20 font-monospace">
                <i class="fas fa-circle-check text-warning me-1"></i> Miễn phí 100%
            </span>
            <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill border border-white border-opacity-20 font-monospace">
                <i class="fas fa-bolt text-warning me-1"></i> Chấm điểm tức thì (L/R)
            </span>
            <span class="badge bg-white bg-opacity-10 text-white px-3 py-2 rounded-pill border border-white border-opacity-20 font-monospace">
                <i class="fas fa-floppy-disk text-warning me-1"></i> Tự động lưu đáp án
            </span>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Main content -->
        <div class="col-12">
            <?php if (Session::hasFlash('success')): ?>
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= Session::getFlash('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (Session::hasFlash('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= Session::getFlash('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php
                // Normalize currentCategory to array
                $selectedCategories = is_array($currentCategory) ? $currentCategory : ($currentCategory && $currentCategory !== 'all' ? [$currentCategory] : []);
                $curRole = Session::get('user_role') ?? '';
                $isStaff = in_array($curRole, ['admin', 'teacher', 'manager']);
                $isStudent = ($curRole === 'student');
                $curAccess = $_GET['access_type'] ?? 'all';
                $isAllSelected = empty($selectedCategories) || in_array('all', $selectedCategories);
            ?>

            <!-- Quick Filter Pills -->
            <div class="quick-filter-wrapper d-flex gap-2 mb-3">
                <a href="<?= url('tai-lieu') ?>" class="quick-pill <?= $isAllSelected ? 'active' : '' ?>">
                    <i class="fas fa-layer-group"></i> Tất cả
                </a>
                <a href="<?= url('tai-lieu?category[]=bo-de-r') ?>" class="quick-pill <?= in_array('bo-de-r', $selectedCategories) ? 'active' : '' ?>">
                    <i class="fas fa-book-open text-primary"></i> IELTS Reading
                </a>
                <a href="<?= url('tai-lieu?category[]=bo-de-l') ?>" class="quick-pill <?= in_array('bo-de-l', $selectedCategories) ? 'active' : '' ?>">
                    <i class="fas fa-headphones text-info"></i> IELTS Listening
                </a>
                <a href="<?= url('tai-lieu?category[]=bo-de-w') ?>" class="quick-pill <?= in_array('bo-de-w', $selectedCategories) ? 'active' : '' ?>">
                    <i class="fas fa-pen-nib text-warning"></i> IELTS Writing
                </a>
                <a href="<?= url('tai-lieu?category[]=tai-lieu') ?>" class="quick-pill <?= in_array('tai-lieu', $selectedCategories) ? 'active' : '' ?>">
                    <i class="fas fa-file-pdf text-danger"></i> Tài liệu giáo trình
                </a>
                <a href="<?= url('tai-lieu?category[]=bieu-mau') ?>" class="quick-pill <?= in_array('bieu-mau', $selectedCategories) ? 'active' : '' ?>">
                    <i class="fas fa-file-lines text-secondary"></i> Biểu mẫu
                </a>
            </div>

            <!-- Search bar -->
            <div class="doc-search-bar p-3 mb-4">
                <form action="<?= url('tai-lieu') ?>" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text border-0 bg-transparent ps-3"><i class="fas fa-magnifying-glass text-muted"></i></span>
                            <input type="text" name="keyword" class="form-control border-0 bg-transparent" placeholder="Tìm kiếm tài liệu & bộ đề tự luyện..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                        </div>
                    </div>

                    <?php if ($isStaff || $isStudent): ?>
                    <div class="col-md-3">
                        <select name="access_type" class="form-select border-0 bg-light rounded-pill px-3">
                            <option value="all" <?= $curAccess === 'all' ? 'selected' : '' ?>>Tất cả quyền truy cập</option>
                            <option value="public" <?= $curAccess === 'public' ? 'selected' : '' ?>>Công khai</option>
                            <option value="student" <?= $curAccess === 'student' ? 'selected' : '' ?>>Dành cho Học viên</option>
                            <?php if ($isStaff): ?>
                            <option value="internal" <?= $curAccess === 'internal' ? 'selected' : '' ?>>Tài liệu Nội bộ</option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Lọc Dropdown -->
                    <div class="col-auto ms-auto d-flex gap-2">
                        <div class="dropdown">
                            <button class="btn btn-filter dropdown-toggle px-4 d-flex align-items-center h-100 rounded-pill" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                                <i class="fas fa-filter me-2"></i>Chi tiết bộ lọc
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-3 shadow border-0" aria-labelledby="filterDropdown" style="min-width: 280px; border-radius: 12px;">
                                <h6 class="dropdown-header px-0 fw-bold text-uppercase small text-muted mb-2">Bộ đề tự luyện mô phỏng</h6>
                                
                                <div class="form-check mb-2">
                                    <input class="form-check-input cursor-pointer" type="checkbox" name="category[]" value="bo-de-r" id="cat-bo-de-r" <?= in_array('bo-de-r', $selectedCategories) ? 'checked' : '' ?>>
                                    <label class="form-check-label cursor-pointer w-100 fw-medium" for="cat-bo-de-r">Reading (R)</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input cursor-pointer" type="checkbox" name="category[]" value="bo-de-l" id="cat-bo-de-l" <?= in_array('bo-de-l', $selectedCategories) ? 'checked' : '' ?>>
                                    <label class="form-check-label cursor-pointer w-100 fw-medium" for="cat-bo-de-l">Listening (L)</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input cursor-pointer" type="checkbox" name="category[]" value="bo-de-w" id="cat-bo-de-w" <?= in_array('bo-de-w', $selectedCategories) ? 'checked' : '' ?>>
                                    <label class="form-check-label cursor-pointer w-100 fw-medium" for="cat-bo-de-w">Writing (W)</label>
                                </div>
                                
                                <hr class="dropdown-divider my-2 opacity-25">
                                <h6 class="dropdown-header px-0 fw-bold text-uppercase small text-muted mb-2">Thời lượng &amp; Sắp xếp</h6>
                                <div class="mb-2">
                                    <label class="form-label small text-muted mb-1">Thời lượng làm bài</label>
                                    <select name="duration" class="form-select form-select-sm rounded-3">
                                        <option value="">Tất cả thời lượng</option>
                                        <option value="under_30" <?= ($currentDuration ?? '') === 'under_30' ? 'selected' : '' ?>>Dưới 30 phút</option>
                                        <option value="30_60" <?= ($currentDuration ?? '') === '30_60' ? 'selected' : '' ?>>30 - 60 phút</option>
                                        <option value="over_60" <?= ($currentDuration ?? '') === 'over_60' ? 'selected' : '' ?>>Trên 60 phút</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small text-muted mb-1">Sắp xếp theo</label>
                                    <select name="sort" class="form-select form-select-sm rounded-3">
                                        <option value="newest" <?= ($currentSort ?? 'newest') === 'newest' ? 'selected' : '' ?>>Mới nhất</option>
                                        <option value="oldest" <?= ($currentSort ?? '') === 'oldest' ? 'selected' : '' ?>>Cũ nhất</option>
                                        <option value="name_asc" <?= ($currentSort ?? '') === 'name_asc' ? 'selected' : '' ?>>Tên A - Z</option>
                                        <option value="name_desc" <?= ($currentSort ?? '') === 'name_desc' ? 'selected' : '' ?>>Tên Z - A</option>
                                        <option value="duration_desc" <?= ($currentSort ?? '') === 'duration_desc' ? 'selected' : '' ?>>Thời lượng nhiều nhất</option>
                                    </select>
                                </div>
                                
                                <hr class="dropdown-divider my-3 opacity-25">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-filter w-100 py-2 rounded-pill">Áp dụng</button>
                                    <a href="<?= url('tai-lieu') ?>" class="btn btn-outline-secondary py-2 px-3 rounded-pill text-nowrap" style="font-size: 0.85rem;">Đặt lại</a>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Tìm kiếm</button>
                    </div>
                </form>
            </div>

            <!-- Document list -->
            <div class="d-flex flex-column gap-3">
                <?php if(!empty($documentList)): ?>
                    <?php foreach ($documentList as $doc): ?>
                        <div class="card doc-card p-3">
                            <div class="d-flex align-items-start gap-3">
                                <?php 
                                    $thumb = !empty($doc['thumbnail']) ? trim($doc['thumbnail']) : '';
                                    if ($thumb === '' || strtolower($thumb) === 'null') {
                                        $thumb = default_document_image();
                                    } elseif (!preg_match('~^(https?://|data:)~i', $thumb)) {
                                        $thumb = get_image($thumb, 'default_images/document-default.jpg');
                                    }
                                    $cat = $doc['category'] ?? 'tai-lieu';
                                    $isPracticeExam = in_array($cat, ['bo-de-r', 'bo-de-l', 'bo-de-w']);
                                    $aType = $doc['access_type'] ?? ($doc['is_internal'] ? 'internal' : 'public');
                                ?>
                                <img src="<?= $thumb ?>" class="doc-thumb" alt="<?= htmlspecialchars($doc['title']) ?>">
                                
                                <div class="d-flex flex-column flex-grow-1 position-relative" style="min-height: 110px;">
                                    
                                    <div class="d-flex justify-content-between align-items-start mb-2" style="padding-right: 5px;">
                                        <h5 class="fw-bold mb-0" style="max-width: 60%; font-size: 17px; line-height: 1.4;">
                                            <a href="<?= url('tai-lieu/' . $doc['slug']) ?>" class="doc-title-link">
                                                <?= htmlspecialchars($doc['title']) ?>
                                            </a>
                                        </h5>
                                        <div class="d-flex align-items-center gap-2 flex-shrink-0 flex-wrap justify-content-end">
                                            <?php if ($isStaff && !empty($doc['quiz_id'])): ?>
                                                <?php $prefix = in_array($curRole, ['admin', 'manager']) ? 'admin' : 'teacher'; ?>
                                                <a href="<?= url("{$prefix}/quizzes/edit/{$doc['quiz_id']}") ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="font-size: 12.5px;" title="Chỉnh sửa đề thi">
                                                    <i class="fas fa-edit"></i> Sửa
                                                </a>
                                                <form method="POST" action="<?= url("{$prefix}/quizzes/return-from-document/{$doc['quiz_id']}") ?>" class="m-0 d-inline">
                                                    <?= csrfField() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="font-size: 12.5px;" onclick="return confirm('Bạn có chắc muốn chuyển bài này trở lại menu Bài tập & Đề thi không? Bài sẽ biến mất khỏi menu Tài liệu.');" title="Chuyển bài thi trở lại menu Đề thi">
                                                        <i class="fas fa-reply"></i> Chuyển về Đề thi
                                                    </button>
                                                </form>
                                                <form method="POST" action="<?= url("{$prefix}/quizzes/delete/{$doc['quiz_id']}") ?>" class="m-0 d-inline">
                                                    <?= csrfField() ?>
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="font-size: 12.5px;" onclick="return confirm('Bạn có chắc chắn muốn xóa bài thi này? Toàn bộ dữ liệu đề thi và tài liệu liên kết sẽ bị xóa hoàn toàn.');" title="Xóa đề thi">
                                                        <i class="fas fa-trash-alt"></i> Xóa
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            <?php if ($isPracticeExam): ?>
                                                <a href="<?= url('tai-lieu/' . $doc['slug'] . '/lam-bai') ?>" class="btn btn-success fw-bold text-nowrap rounded-pill px-3 py-1.5 shadow-sm d-inline-flex align-items-center gap-1" style="font-size: 13px;">
                                                    <i class="fas fa-play-circle"></i> Thi thử ngay
                                                </a>
                                            <?php endif; ?>
                                            <a href="<?= url('tai-lieu/' . $doc['slug']) ?>" class="btn-enter-learning">
                                                Chi tiết <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
                                            </a>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-2 d-flex align-items-center flex-wrap gap-2">
                                        <?php
                                            $categoryConfig = [
                                                'tai-lieu' => ['class' => 'primary', 'label' => 'Tài Liệu'],
                                                'bieu-mau' => ['class' => 'info',    'label' => 'Biểu Mẫu'],
                                                'bo-de-r'  => ['class' => 'primary', 'label' => 'Reading (R)'],
                                                'bo-de-l'  => ['class' => 'info',    'label' => 'Listening (L)'],
                                                'bo-de-w'  => ['class' => 'warning text-dark', 'label' => 'Writing (W)'],
                                                'bo-de-s'  => ['class' => 'success', 'label' => 'Speaking (S)'],
                                                'video'    => ['class' => 'secondary', 'label' => 'Video'],
                                                'game'     => ['class' => 'secondary', 'label' => 'Game'],
                                            ];
                                            $currentConfig = $categoryConfig[$cat] ?? $categoryConfig['tai-lieu'];
                                        ?>
                                        <span class="badge bg-<?= $currentConfig['class'] ?> px-2 py-1 rounded" style="font-size: 11px; font-weight: 600;">
                                            <?= $currentConfig['label'] ?>
                                        </span>

                                        <?php if (!empty($doc['quiz_id'])): ?>
                                            <span class="badge text-white px-2 py-1 rounded shadow-sm" style="background: linear-gradient(135deg, #6366f1, #4f46e5); font-size: 11px; font-weight: 600;">
                                                <i class="fas fa-file-invoice me-1"></i>Đề thi chuyển từ Đề thi
                                            </span>
                                        <?php endif; ?>

                                        <?php if ($aType === 'public'): ?>
                                            <span class="badge bg-success bg-opacity-75 px-2 py-1 rounded" style="font-size: 11px;"><i class="fas fa-globe me-1"></i>Công khai</span>
                                        <?php elseif ($aType === 'student'): ?>
                                            <span class="badge bg-primary bg-opacity-75 px-2 py-1 rounded" style="font-size: 11px;"><i class="fas fa-user-graduate me-1"></i>Học viên</span>
                                        <?php elseif ($aType === 'internal'): ?>
                                            <span class="badge bg-warning text-dark bg-opacity-75 px-2 py-1 rounded" style="font-size: 11px;"><i class="fas fa-lock me-1"></i>Nội bộ</span>
                                        <?php endif; ?>

                                        <?php if ($doc['duration_minutes'] > 0): ?>
                                            <span class="badge bg-light text-secondary border px-2 py-1 rounded" style="font-size: 11px;">
                                                <i class="far fa-clock me-1"></i><?= $doc['duration_minutes'] ?> phút
                                            </span>
                                        <?php endif; ?>

                                        <span class="text-muted small ms-1" style="font-size: 12px;">
                                            <i class="far fa-calendar-alt"></i> <?= date('d/m/Y', strtotime($doc['created_at'])) ?>
                                        </span>
                                        <span class="text-muted small ms-1" style="font-size: 12px;">
                                            <i class="fas fa-user-edit"></i> <?= empty($doc['created_by']) ? 'Hệ thống' : 'Admin' ?>
                                        </span>
                                    </div>
                                    
                                    <p class="text-secondary small mb-0" style="font-size: 13.5px; line-height: 1.5;">
                                        <?= htmlspecialchars($doc['summary'] ?? '') ?>
                                    </p>
                                    
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="card doc-card p-5 text-center text-muted border-0 shadow-sm rounded-4">
                        <div class="mb-3">
                            <i class="fas fa-folder-open fa-3x" style="color: rgba(26,52,100,0.3);"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Chưa tìm thấy đề thi hay tài liệu phù hợp</h5>
                        <p class="text-muted small mb-3">Vui lòng thử từ khóa khác hoặc xóa bớt tiêu chí lọc.</p>
                        <div>
                            <a href="<?= url('tai-lieu') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold" style="font-size: 0.88rem;">
                                <i class="fas fa-arrows-rotate me-1"></i> Xem tất cả tài liệu & bộ đề
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Phân trang tối đa 20 tài liệu / trang -->
            <?php 
                $totP = $totalPages ?? 1;
                $curP = $page ?? 1;
                $totItems = $total ?? count($documentList);
            ?>
            <?php if (!empty($documentList)): ?>
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
                <p class="text-secondary small mb-0">
                    Hiển thị <strong><?= min($totItems, ($curP - 1) * ($perPage ?? 20) + 1) ?> - <?= min($totItems, $curP * ($perPage ?? 20)) ?></strong> trong tổng số <strong><?= $totItems ?></strong> tài liệu / bộ đề
                </p>

                <?php if ($totP > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination pagination-sm mb-0 gap-1">
                            <li class="page-item <?= $curP <= 1 ? 'disabled' : '' ?>">
                                <a class="page-link rounded-pill px-3 py-1.5 <?= $curP <= 1 ? 'text-muted' : 'text-primary' ?>"
                                   href="<?= url('tai-lieu?' . http_build_query(array_merge($_GET, ['page' => $curP - 1]))) ?>">
                                    <i class="fas fa-chevron-left me-1"></i>Trước
                                </a>
                            </li>
                            <?php 
                                $startP = max(1, $curP - 2);
                                $endP   = min($totP, $curP + 2);
                                if ($startP > 1):
                            ?>
                                <li class="page-item"><a class="page-link rounded-circle text-center" style="width:34px;height:34px;line-height:20px;" href="<?= url('tai-lieu?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a></li>
                                <?php if ($startP > 2): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                            <?php endif; ?>

                            <?php for ($p = $startP; $p <= $endP; $p++): ?>
                                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                                    <a class="page-link rounded-circle text-center fw-bold <?= $p === $curP ? 'bg-primary text-white border-primary shadow-sm' : 'text-dark' ?>"
                                       style="width:34px;height:34px;line-height:20px;"
                                       href="<?= url('tai-lieu?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                                        <?= $p ?>
                                    </a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($endP < $totP): ?>
                                <?php if ($endP < $totP - 1): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                                <li class="page-item"><a class="page-link rounded-circle text-center" style="width:34px;height:34px;line-height:20px;" href="<?= url('tai-lieu?' . http_build_query(array_merge($_GET, ['page' => $totP]))) ?>"><?= $totP ?></a></li>
                            <?php endif; ?>

                            <li class="page-item <?= $curP >= $totP ? 'disabled' : '' ?>">
                                <a class="page-link rounded-pill px-3 py-1.5 <?= $curP >= $totP ? 'text-muted' : 'text-primary' ?>"
                                   href="<?= url('tai-lieu?' . http_build_query(array_merge($_GET, ['page' => $curP + 1]))) ?>">
                                    Sau<i class="fas fa-chevron-right ms-1"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>