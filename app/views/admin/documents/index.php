<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size: 2.5rem; letter-spacing: -1px;">Quản lý Tài liệu</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size: 1.1rem;">Quản lý tài nguyên học tập, video và game cho học viên.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= url('tai-lieu') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-on-surface-variant d-inline-flex align-items-center gap-2" style="background-color: var(--surface-container-high); border: 1px solid var(--outline-variant);">
            <span class="material-symbols-outlined fs-5">visibility</span> Xem trang Tài liệu
        </a>
        <a href="<?= url('admin/documents/create') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2" style="background-color: var(--primary); box-shadow: 0 4px 15px rgba(26,52,100,0.2);">
            <span class="material-symbols-outlined fs-5">upload_file</span> Thêm Tài liệu
        </a>
    </div>
</div>

<?php if (Session::hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo Session::getFlash('success'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card-custom p-0 overflow-hidden border-0">
    <!-- Filter -->
    <form method="GET" action="<?= url('admin/documents') ?>" class="px-4 py-3 border-bottom m-0" style="background-color: var(--surface-container-low);">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-md-4 col-lg-3">
                <div class="input-group shadow-sm rounded-pill overflow-hidden" style="border: 1px solid var(--outline-variant); background: white;">
                    <span class="input-group-text bg-white border-0" style="padding-left: 20px;"><i class="fas fa-magnifying-glass text-outline"></i></span>
                    <input type="text" name="keyword" class="form-control border-0 fw-medium shadow-none px-2"
                           placeholder="Nhập từ khóa..." value="<?= e($keyword ?? '') ?>" style="background: transparent;">
                </div>
            </div>
            
            <div class="col-12 col-md-3 col-lg-2">
                <select name="category" class="form-select form-control-custom rounded-pill shadow-sm" onchange="this.form.submit()">
                    <option value="">Tất cả danh mục</option>
                    <option value="tai-lieu" <?= ($category ?? '') == 'tai-lieu' ? 'selected' : '' ?>>Tài Liệu</option>
                    <option value="video" <?= ($category ?? '') == 'video' ? 'selected' : '' ?>>Video</option>
                    <option value="game" <?= ($category ?? '') == 'game' ? 'selected' : '' ?>>Game</option>
                    <option value="listening-video" <?= ($category ?? '') == 'listening-video' ? 'selected' : '' ?>>Listening video</option>
                    <option value="noi-bo" <?= ($category ?? '') == 'noi-bo' ? 'selected' : '' ?>>Nội bộ</option>
                </select>
            </div>

            <div class="col-12 col-md-3 col-lg-2">
                <select name="status" class="form-select form-control-custom rounded-pill shadow-sm" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <option value="published" <?= ($status ?? '') == 'published' ? 'selected' : '' ?>>Chính thức</option>
                    <option value="pending" <?= ($status ?? '') == 'pending' ? 'selected' : '' ?>>Chờ duyệt</option>
                    <option value="draft" <?= ($status ?? '') == 'draft' ? 'selected' : '' ?>>Nháp</option>
                </select>
            </div>

            <div class="col-12 col-md-3 col-lg-2">
                <input type="date" name="date" class="form-control form-control-custom rounded-pill shadow-sm px-3" value="<?= e($date ?? '') ?>" onchange="this.form.submit()">
            </div>

            <div class="col-12 col-md-2 col-lg-3 d-flex justify-content-md-end gap-2">
                <button type="submit" class="btn btn-outline-success rounded-pill fw-bold px-3 d-none">Lọc</button>
                <a href="<?= url('admin/documents') ?>" class="btn rounded-pill fw-bold d-flex align-items-center justify-content-center px-4" style="background-color: var(--surface-container-high); color: var(--on-surface-variant); border: 1px solid var(--outline-variant);">
                    Xóa lọc
                </a>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-surface-container">
                <tr>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Tiêu Đề</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Danh Mục</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Người Tạo</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Trạng Thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Ngày Tạo</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($documents)): ?>
                    <?php 
                    $catLabels = [
                        'tai-lieu' => 'Tài Liệu',
                        'video' => 'Video',
                        'game' => 'Game',
                        'listening-video' => 'Listening video',
                        'noi-bo' => 'Nội bộ'
                    ];
                    foreach ($documents as $doc): 
                    ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low">
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #D-<?= str_pad($doc['id'], 4, '0', STR_PAD_LEFT) ?>
                        </td>
                        <td class="px-4 py-3 fw-bolder text-on-surface">
                            <?= e($doc['title']) ?>
                        </td>
                        <td class="px-4 py-3 fw-medium text-outline" style="font-size:0.9rem;">
                            <?= e($catLabels[$doc['category']] ?? 'Không xác định') ?>
                        </td>
                        <td class="px-4 py-3 fw-medium text-outline" style="font-size:0.9rem;">
                            <?= e($doc['created_by_name'] ?? 'Hệ thống') ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if ($doc['status'] === 'published'): ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:var(--primary);"></div>
                                <span class="fw-bold text-on-surface" style="font-size:0.85rem;">Chính thức</span>
                            </div>
                            <?php elseif ($doc['status'] === 'pending'): ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:#F5C800;"></div>
                                <span class="fw-bold text-warning" style="font-size:0.85rem;">Chờ duyệt</span>
                            </div>
                            <?php else: ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:var(--outline);"></div>
                                <span class="fw-bold text-outline" style="font-size:0.85rem;">Nháp</span>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-outline" style="font-size:0.85rem;">
                            <?= date('d/m/Y H:i', strtotime($doc['created_at'])) ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <a href="<?= url('admin/documents/edit/' . $doc['id']) ?>"
                               class="btn btn-link text-primary-custom p-2 rounded-circle hover-bg-surface text-decoration-none"
                               title="Chỉnh sửa">
                                <span class="material-symbols-outlined fs-5">edit</span>
                            </a>
                            <button type="button" class="btn btn-link text-danger p-2 rounded-circle hover-bg-surface text-decoration-none" title="Xóa" onclick="deleteDocument(<?= $doc['id'] ?>)">
                                <span class="material-symbols-outlined fs-5">delete</span>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <span class="material-symbols-outlined fs-1 text-outline-variant mb-3">sentiment_dissatisfied</span>
                            <p class="mb-0 fw-medium text-outline">Không có tài liệu nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: tổng số + phân trang -->
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($documents ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> tài liệu
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>

                <!-- Pages -->
                <?php
                $totalP = $totalPages ?? 1;
                $curP   = $page ?? 1;
                $start  = max(1, $curP - 2);
                $end    = min($totalP, $curP + 2);
                if ($start > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a>
                </li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a>
                </li>
                <?php endif; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/documents?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

</div>

<style>
.hover-bg-surface-low { transition: background-color 0.2s; }
.hover-bg-surface-low:hover { background-color: var(--surface-container) !important; }
.hover-bg-surface:hover { background-color: var(--surface-container-high); }
</style>

<script>
function deleteDocument(id) {
    if (confirm('Bạn chắc chắn muốn xóa tài liệu này?')) {
        fetch('<?= url("admin/documents/delete") ?>/' + id, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: ''
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Lỗi: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Có lỗi xảy ra!');
        });
    }
}
</script>