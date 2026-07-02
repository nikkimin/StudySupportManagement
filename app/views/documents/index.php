<style>
    body { background-color: #fafdF2 !important; color: #1a1c18; }
    
    .doc-sidebar {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0px 10px 30px rgba(72, 104, 0, 0.03);
        border: 1px solid rgba(198, 201, 182, 0.2);
    }
    .doc-sidebar .list-group-item {
        border: none;
        padding: 14px 20px;
        font-weight: 600;
        color: #444740;
        border-radius: 12px;
        margin-bottom: 5px;
        transition: all 0.2s ease;
    }
    .doc-sidebar .list-group-item.active {
        background-color: #e2f0d3 !important;
        color: #486800 !important;
    }
    .doc-sidebar .list-group-item:hover:not(.active) {
        background-color: #f0f4e8;
        color: #1a1c18;
    }
    
    .doc-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0px 10px 30px rgba(72, 104, 0, 0.04);
        transition: all 0.3s ease;
        border: 1px solid rgba(198, 201, 182, 0.2) !important;
    }
    .doc-card:hover {
        transform: translateY(-3px);
        box-shadow: 0px 15px 35px rgba(72, 104, 0, 0.08);
    }
    .doc-thumb {
        width: 160px;
        height: 110px;
        object-fit: cover;
        border-radius: 12px;
        background: #f4f7eb;
    }
    
    /* Hiệu ứng khi hover vào tiêu đề bài viết */
    .hover-green {
        transition: color 0.2s ease;
    }
    .hover-green:hover {
        color: #82b440 !important;
    }

    /* CSS cấu trúc nút Vào Học ở bên phải */
    .btn-enter-learning {
        background: #82b440;
        color: #ffffff;
        font-weight: bold;
        font-size: 14px;
        padding: 8px 18px;
        border-radius: 20px;
        text-decoration: none;
        transition: all 0.2s ease;
        box-shadow: 0 4px 12px rgba(130, 180, 64, 0.2);
    }
    .btn-enter-learning:hover {
        background: #6e9b34;
        color: #ffffff;
        transform: scale(1.03);
    }
    

    .badge-tai-lieu { background-color: #486800; color: white; }
    .badge-video { background-color: #198754; color: white; }
</style>

<div class="container my-5">
    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="doc-sidebar p-3">
                <h5 class="fw-bold px-3 mb-3 text-secondary small text-uppercase">Danh mục tài liệu</h5>
                <div class="list-group">
                    <a href="<?= url('tai-lieu?category=all') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'all') ? 'active' : '' ?>">Tất cả</a>
                    <a href="<?= url('tai-lieu?category=tai-lieu') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'tai-lieu') ? 'active' : '' ?>">Tài Liệu</a>
                    <a href="<?= url('tai-lieu?category=video') ?>" class="list-group-item list-group-item-action <?= ($currentCategory === 'video') ? 'active' : '' ?>">Video</a>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <div class="card p-3 mb-4 border-0 shadow-sm" style="border-radius: 15px; background: #fff;">
                <form action="<?= url('tai-lieu') ?>" method="GET" class="d-flex gap-2">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($currentCategory) ?>">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" name="keyword" class="form-control bg-light border-0" placeholder="Tìm kiếm tài liệu học tập..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn text-white fw-bold px-4" style="background: #82b440; border-radius: 10px;">Lọc</button>
                </form>
            </div>

            <div class="d-flex flex-column gap-3">
                <?php if(!empty($documentList)): ?>
                    <?php foreach ($documentList as $doc): ?>
                        <div class="card doc-card p-3">
                            <div class="d-flex align-items-start gap-3">
                                <?php 
                                    $thumb = !empty($doc['thumbnail']) ? trim($doc['thumbnail']) : 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?q=80&w=200';
                                    if (!preg_match('~^(https?://|data:)~i', $thumb)) {
                                        $thumb = asset($thumb);
                                    }
                                ?>
                                <img src="<?= $thumb ?>" class="doc-thumb" alt="<?= htmlspecialchars($doc['title']) ?>">
                                
                                <div class="d-flex flex-column flex-grow-1 position-relative" style="min-height: 110px;">
                                    
                                    <div class="d-flex justify-content-between align-items-start mb-1" style="padding-right: 5px;">
                                        <h5 class="fw-bold mb-0" style="color: #1a1c18; font-size: 18px; line-height: 1.4; max-width: 78%;">
                                            <a href="<?= url('tai-lieu/' . $doc['slug']) ?>" class="text-decoration-none text-dark hover-green">
                                                <?= htmlspecialchars($doc['title']) ?>
                                            </a>
                                        </h5>
                                        <a href="<?= url('tai-lieu/' . $doc['slug']) ?>" class="btn-enter-learning d-flex align-items-center gap-1">
                                            Vào học <i class="fas fa-chevron-right" style="font-size: 11px;"></i>
                                        </a>
                                    </div>
                                    
                                    <div class="mb-2">
                                        <?php
                                            // Định nghĩa mảng map danh mục chuẩn hóa để tránh lỗi CSS trống nhãn
                                            $categoryConfig = [
                                                'tai-lieu' => ['class' => 'tai-lieu', 'label' => 'Tài Liệu'],
                                                'video'    => ['class' => 'video',    'label' => 'Video']
                                            ];
                                            
                                            // Lấy cấu hình theo danh mục trong DB, nếu không có (hoặc danh mục cũ) mặc định về 'tai-lieu'
                                            $currentConfig = $categoryConfig[$doc['category']] ?? $categoryConfig['tai-lieu'];
                                        ?>
                                        <span class="badge badge-<?= $currentConfig['class'] ?> px-2 py-1 small rounded" style="font-size: 11px; font-weight: 600;">
                                            <?= $currentConfig['label'] ?>
                                        </span>
                                        <span class="text-muted ms-2 small" style="font-size: 12px;">
                                            <i class="far fa-clock"></i> Ngày đăng: <?= date('H:i . d/m/Y', strtotime($doc['created_at'])) ?>
                                        </span>
                                    </div>
                                    
                                    <p class="text-secondary small mb-0 text-truncate-2" style="font-size: 13.5px; padding-right: 140px; line-height: 1.5;">
                                        <?= htmlspecialchars($doc['summary'] ?? '') ?>
                                    </p>
                                    
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-muted">
                        <i class="fas fa-folder-open fa-3x mb-3"></i>
                        <p>Hiện không có tài liệu nào trong mục này.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>