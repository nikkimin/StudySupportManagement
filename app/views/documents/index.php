<?php /* views/documents/index.php */ ?>
<style>
    /* ── LIGHT MODE ── */
    body { background-color: #F0F6FC !important; color: #0d1c38; }

    .doc-sidebar {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0px 8px 24px rgba(26, 52, 100, 0.07);
        border: 1px solid rgba(26, 52, 100, 0.08);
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
        border-radius: 8px;
        margin-bottom: 4px;
        transition: all 0.2s ease;
        font-size: 0.95rem;
    }
    .doc-sidebar .list-group-item.active {
        background-color: #1A3464 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(26,52,100,0.25);
    }
    .doc-sidebar .list-group-item:hover:not(.active) {
        background-color: #eef2ff;
        color: #1A3464;
    }

    .doc-card {
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0px 8px 24px rgba(26, 52, 100, 0.06);
        transition: all 0.3s ease;
        border: 1px solid rgba(26, 52, 100, 0.08) !important;
    }
    .doc-card:hover {
        transform: translateY(-3px);
        box-shadow: 0px 16px 36px rgba(26, 52, 100, 0.12);
        border-color: rgba(26, 52, 100, 0.2) !important;
    }
    .doc-thumb {
        width: 160px;
        height: 110px;
        object-fit: cover;
        border-radius: 8px;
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
    .doc-card .doc-title-link:hover { color: #1A3464; }

    /* Nút Vào Học */
    .btn-enter-learning {
        background: linear-gradient(135deg, #1A3464, #0d1c38);
        color: #ffffff !important;
        font-weight: 700;
        font-size: 13px;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.25s ease;
        box-shadow: 0 4px 12px rgba(26, 52, 100, 0.25);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .btn-enter-learning:hover {
        background: linear-gradient(135deg, #F49819, #D9800A);
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(244,152,25,0.35);
        transform: scale(1.03);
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
    [data-theme="dark"] body { background-color: #0d1117 !important; color: #e2e8f0 !important; }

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
        background-color: #1A3464 !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(26,52,100,0.4) !important;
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
</style>

<div class="container my-5">
    <div class="row">
        <!-- Main content -->
        <div class="col-12">
            <?php
                // Normalize currentCategory to array
                $selectedCategories = is_array($currentCategory) ? $currentCategory : ($currentCategory && $currentCategory !== 'all' ? [$currentCategory] : []);
                $curRole = Session::get('user_role') ?? '';
                $isStaff = in_array($curRole, ['admin', 'teacher', 'manager']);
                $isStudent = ($curRole === 'student');
                $curAccess = $_GET['access_type'] ?? 'all';
            ?>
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
                                <i class="fas fa-filter me-2"></i>Danh mục
                            </button>
                            <div class="dropdown-menu dropdown-menu-end p-3 shadow border-0" aria-labelledby="filterDropdown" style="min-width: 280px; border-radius: 12px;">
                                <h6 class="dropdown-header px-0 fw-bold text-uppercase small text-muted mb-2">Danh mục chính</h6>
                                
                                <div class="form-check mb-2">
                                    <input class="form-check-input cursor-pointer" type="checkbox" name="category[]" value="tai-lieu" id="cat-tai-lieu" <?= in_array('tai-lieu', $selectedCategories) ? 'checked' : '' ?>>
                                    <label class="form-check-label cursor-pointer w-100 fw-medium" for="cat-tai-lieu">Tài liệu</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input cursor-pointer" type="checkbox" name="category[]" value="bieu-mau" id="cat-bieu-mau" <?= in_array('bieu-mau', $selectedCategories) ? 'checked' : '' ?>>
                                    <label class="form-check-label cursor-pointer w-100 fw-medium" for="cat-bieu-mau">Biểu mẫu</label>
                                </div>

                                <hr class="dropdown-divider my-2 opacity-25">
                                <h6 class="dropdown-header px-0 fw-bold text-uppercase small text-primary mb-2">Bộ đề tự luyện mô phỏng</h6>
                                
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
                                <div class="form-check mb-2">
                                    <input class="form-check-input cursor-pointer" type="checkbox" name="category[]" value="bo-de-s" id="cat-bo-de-s" <?= in_array('bo-de-s', $selectedCategories) ? 'checked' : '' ?>>
                                    <label class="form-check-label cursor-pointer w-100 fw-medium" for="cat-bo-de-s">Speaking (S)</label>
                                </div>
                                
                                <hr class="dropdown-divider my-3 opacity-25">
                                <button type="submit" class="btn btn-filter w-100 py-2 rounded-pill">Áp dụng bộ lọc</button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Lọc</button>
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
                                    
                                    <div class="d-flex justify-content-between align-items-start mb-1" style="padding-right: 5px;">
                                        <h5 class="fw-bold mb-0" style="max-width: 72%; font-size: 17px; line-height: 1.4;">
                                            <a href="<?= url('tai-lieu/' . $doc['slug']) ?>" class="doc-title-link">
                                                <?= htmlspecialchars($doc['title']) ?>
                                            </a>
                                        </h5>
                                        <div class="d-flex align-items-center gap-2">
                                            <?php if ($isPracticeExam): ?>
                                                <a href="<?= url('tai-lieu/' . $doc['slug'] . '/lam-bai') ?>" class="btn btn-success fw-bold text-nowrap rounded-pill px-3 py-1 shadow-sm" style="font-size: 13px;">
                                                    <i class="fas fa-play-circle me-1"></i> Làm bài ngay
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
                                    
                                    <p class="text-secondary small mb-0" style="font-size: 13.5px; padding-right: 140px; line-height: 1.5;">
                                        <?= htmlspecialchars($doc['summary'] ?? '') ?>
                                    </p>
                                    
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-folder-open fa-3x mb-3" style="color: rgba(26,52,100,0.25);"></i>
                        <p>Hiện không có tài liệu nào trong mục này.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>