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

    [data-theme="dark"] .text-muted { color: #94a3b8 !important; }
</style>

<div class="container my-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 mb-4">
            <div class="doc-sidebar p-3">
                <h5 class="fw-bold px-3 mb-3 text-uppercase small">Danh mục tài liệu</h5>
                <div class="list-group">
                    <a href="<?= url('tai-lieu?category=all') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'all') ? 'active' : '' ?>">Tất cả</a>
                    <a href="<?= url('tai-lieu?category=tai-lieu') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'tai-lieu') ? 'active' : '' ?>">Tài Liệu</a>
                    <a href="<?= url('tai-lieu?category=video') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'video') ? 'active' : '' ?>">Video</a>
                    <a href="<?= url('tai-lieu?category=game') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'game') ? 'active' : '' ?>">Game</a>
                    <a href="<?= url('tai-lieu?category=listening-video') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'listening-video') ? 'active' : '' ?>">Listening video</a>
                    <?php if (Session::get('user_role') === 'teacher' || Session::get('user_role') === 'admin'): ?>
                    <a href="<?= url('tai-lieu?category=noi-bo') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'noi-bo') ? 'active' : '' ?>">Nội bộ</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Main content -->
        <div class="col-md-9">
            <!-- Search bar -->
            <div class="doc-search-bar p-3 mb-4">
                <form action="<?= url('tai-lieu') ?>" method="GET" class="d-flex gap-2">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($currentCategory) ?>">
                    <div class="input-group">
                        <span class="input-group-text border-0"><i class="fas fa-magnifying-glass text-muted"></i></span>
                        <input type="text" name="keyword" class="form-control border-0" placeholder="Tìm kiếm tài liệu học tập..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn btn-filter px-4">Lọc</button>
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
                                        $thumb = asset('default_images/default.jpg');
                                    } elseif (!preg_match('~^(https?://|data:)~i', $thumb)) {
                                        $thumb = get_image($thumb);
                                    }
                                ?>
                                <img src="<?= $thumb ?>" class="doc-thumb" alt="<?= htmlspecialchars($doc['title']) ?>">
                                
                                <div class="d-flex flex-column flex-grow-1 position-relative" style="min-height: 110px;">
                                    
                                    <div class="d-flex justify-content-between align-items-start mb-1" style="padding-right: 5px;">
                                        <h5 class="fw-bold mb-0" style="max-width: 78%; font-size: 17px; line-height: 1.4;">
                                            <a href="<?= url('tai-lieu/' . $doc['slug']) ?>" class="doc-title-link">
                                                <?= htmlspecialchars($doc['title']) ?>
                                            </a>
                                        </h5>
                                        <a href="<?= url('tai-lieu/' . $doc['slug']) ?>" class="btn-enter-learning">
                                            Vào học <i class="fas fa-chevron-right" style="font-size: 10px;"></i>
                                        </a>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <?php
                                            $categoryConfig = [
                                                'tai-lieu' => ['class' => 'tai-lieu', 'label' => 'Tài Liệu'],
                                                'video'    => ['class' => 'video',    'label' => 'Video'],
                                                'game'     => ['class' => 'success',  'label' => 'Game'],
                                                'listening-video' => ['class' => 'info', 'label' => 'Listening video'],
                                                'noi-bo'   => ['class' => 'secondary', 'label' => 'Nội bộ']
                                            ];
                                            $currentConfig = $categoryConfig[$doc['category']] ?? $categoryConfig['tai-lieu'];
                                        ?>
                                        <span class="badge badge-<?= $currentConfig['class'] ?> px-2 py-1 small rounded" style="font-size: 11px; font-weight: 600;">
                                            <?= $currentConfig['label'] ?>
                                        </span>
                                        <span class="text-muted ms-2 small" style="font-size: 12px;">
                                            <i class="far fa-clock"></i> Ngày đăng: <?= date('H:i . d/m/Y', strtotime($doc['created_at'])) ?>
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