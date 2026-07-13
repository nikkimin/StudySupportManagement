<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size: 2.5rem; letter-spacing: -1px;">Quản lý Đăng ký Học</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size: 1.1rem;">Danh sách học viên đăng ký khóa học.</p>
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
    <form method="GET" action="<?= url('admin/enrollments') ?>" class="px-4 py-3 border-bottom m-0" style="background-color: var(--surface-container-low);">
        <div class="row g-3 align-items-center">
            <div class="col-12 col-md-4 col-lg-4">
                <div class="input-group shadow-sm rounded-pill overflow-hidden" style="border: 1px solid var(--outline-variant); background: white;">
                    <span class="input-group-text bg-white border-0" style="padding-left: 20px;"><i class="fas fa-magnifying-glass text-outline"></i></span>
                    <input type="text" name="keyword" class="form-control border-0 fw-medium shadow-none px-2"
                           placeholder="Tên, Email hoặc Khóa học..." value="<?= e($keyword ?? '') ?>" style="background: transparent;">
                </div>
            </div>
            
            <div class="col-12 col-md-3 col-lg-3">
                <select name="status" class="form-select form-control-custom rounded-pill shadow-sm" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" <?= ($status ?? '') == 'active' ? 'selected' : '' ?>>Đang hoạt động (Active)</option>
                    <option value="completed" <?= ($status ?? '') == 'completed' ? 'selected' : '' ?>>Đã hoàn thành</option>
                    <option value="dropped" <?= ($status ?? '') == 'dropped' ? 'selected' : '' ?>>Đã hủy (Dropped)</option>
                </select>
            </div>

            <div class="col-12 col-md-2 col-lg-3 d-flex justify-content-md-end gap-2">
                <button type="submit" class="btn btn-outline-success rounded-pill fw-bold px-3 d-none">Lọc</button>
                <a href="<?= url('admin/enrollments') ?>" class="btn rounded-pill fw-bold d-flex align-items-center justify-content-center px-4" style="background-color: var(--surface-container-high); color: var(--on-surface-variant); border: 1px solid var(--outline-variant);">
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
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Học viên</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Khóa học</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Lớp học</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Trạng Thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Ngày Đăng Ký</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem; letter-spacing:1px; border-color:var(--outline-variant);">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($enrollments)): ?>
                    <?php foreach ($enrollments as $en): ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low">
                        <td class="px-4 py-3 text-on-surface">
                            <div class="fw-bolder"><?= e($en['student_name'] ?? 'N/A') ?></div>
                            <div class="text-outline" style="font-size:0.8rem;"><?= e($en['student_email'] ?? '') ?></div>
                        </td>
                        <td class="px-4 py-3 fw-medium text-primary-custom" style="font-size:0.9rem;">
                            <?= e($en['course_name'] ?? 'N/A') ?>
                        </td>
                        <td class="px-4 py-3 text-outline" style="font-size:0.9rem;">
                            <?= $en['class_id'] ? e($en['class_name']) : '<span class="text-warning">Chưa xếp lớp</span>' ?>
                        </td>
                        <td class="px-4 py-3">
                            <?php if ($en['status'] === 'active'): ?>
                                <span class="badge bg-success px-2 py-1 rounded-pill">Active</span>
                            <?php elseif ($en['status'] === 'completed'): ?>
                                <span class="badge bg-primary px-2 py-1 rounded-pill">Completed</span>
                            <?php else: ?>
                                <span class="badge bg-secondary px-2 py-1 rounded-pill">Dropped</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3 text-outline" style="font-size:0.85rem;">
                            <?= date('d/m/Y', strtotime($en['enrolled_at'])) ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <button type="button" class="btn btn-link text-danger p-2 rounded-circle hover-bg-surface text-decoration-none" title="Xóa" onclick="deleteEnrollment(<?= $en['id'] ?>)">
                                <span class="material-symbols-outlined fs-5">delete</span>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <span class="material-symbols-outlined fs-1 text-outline-variant mb-3">sentiment_dissatisfied</span>
                            <p class="mb-0 fw-medium text-outline">Không có dữ liệu đăng ký nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Phân trang -->
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($enrollments ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> bản ghi
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/enrollments?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <li class="page-item <?= $p === ($page ?? 1) ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === ($page ?? 1) ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/enrollments?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/enrollments?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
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
function deleteEnrollment(id) {
    if (confirm('Bạn chắc chắn muốn xóa đăng ký này?')) {
        fetch('<?= url("admin/enrollments/delete") ?>/' + id, {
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
