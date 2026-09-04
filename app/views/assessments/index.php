<!-- Header -->
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:1.8rem;">Phiếu Đánh Giá Kết Quả</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.9rem;">
            Quản lý và xem kết quả đánh giá giữa khóa của học viên
        </p>
    </div>
    <?php if ($role === 'admin' || $role === 'teacher'): ?>
    <a href="<?= url('assessments/create') ?>"
       class="btn rounded-pill px-4 py-2 text-white fw-bold d-inline-flex align-items-center gap-2"
       style="background:var(--primary);box-shadow:0 4px 12px rgba(26,52,100,0.25);">
        <span class="material-symbols-outlined fs-6">add</span> Tạo đánh giá mới
    </a>
    <?php endif; ?>
</div>

<!-- Bộ lọc tìm kiếm -->
<div class="card-custom p-3 mb-4">
    <form action="<?= url('assessments') ?>" method="GET" class="row g-3 align-items-center">
        <div class="col-12 col-md-8 col-lg-9">
            <div class="input-group">
                <span class="input-group-text" style="background:transparent;border-right:none;border-color:var(--outline-variant);">
                    <span class="material-symbols-outlined fs-5" style="color:var(--outline);">search</span>
                </span>
                <input type="text" name="keyword" class="form-control" 
                       placeholder="Tìm theo tên học viên hoặc lớp học..." 
                       value="<?= e($keyword) ?>"
                       style="border-left:none;border-color:var(--outline-variant);font-size:0.9rem;">
            </div>
        </div>
        <div class="col-12 col-md-4 col-lg-3 d-flex gap-2">
            <button type="submit" class="btn text-white fw-bold px-4 py-2 w-100" style="background:var(--primary);">
                Tìm kiếm
            </button>
            <?php if (!empty($keyword)): ?>
            <a href="<?= url('assessments') ?>" class="btn rounded border fw-bold px-3 py-2" style="background:var(--surface-container-high);color:var(--on-surface);">
                Reset
            </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Bảng hiển thị danh sách -->
<div class="card-custom p-0 overflow-hidden border-0 shadow-sm">
    <?php if (!empty($reports)): ?>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead style="background:rgba(242,245,227,0.5);">
                <tr>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Học viên</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Lớp học</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Overall Band</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Xếp loại</th>
                    <th class="px-3 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Ngày đánh giá</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-end" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);min-width:140px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $r): 
                    $isPass = ($r['rating_result'] ?? 'Pass') === 'Pass';
                ?>
                <tr id="assessment-row-<?= $r['id'] ?>" class="clickable-row" style="border-bottom:1px solid var(--outline-variant); cursor: pointer;" onclick="window.location.href='<?= url('assessments/show/' . $r['id']) ?>'">
                    <td class="px-4 py-3">
                        <div class="fw-bold" style="font-size:0.875rem;"><?= e($r['student_name']) ?></div>
                        <div class="text-outline" style="font-size:0.75rem;"><?= e($r['student_email']) ?></div>
                    </td>
                    <td class="px-3 py-3 fw-medium" style="font-size:0.85rem;color:var(--on-surface);">
                        <?= e($r['class_name']) ?>
                    </td>
                    <td class="px-3 py-3 text-center fw-bold" style="font-size:0.9rem;color:var(--primary);">
                        <?= e($r['overall_band'] ?? '—') ?>
                    </td>
                    <td class="px-3 py-3 text-center">
                        <span class="badge rounded-pill fw-bold" 
                              style="background:<?= $isPass ? '#E8F5E9' : '#FFEBEE' ?>;color:<?= $isPass ? '#2E7D32' : '#C62828' ?>;font-size:0.7rem;padding:4px 12px;">
                            <?= $isPass ? 'ĐẠT' : 'CHƯA ĐẠT' ?>
                        </span>
                    </td>
                    <td class="px-3 py-3 text-center text-outline fw-medium" style="font-size:0.82rem;">
                        <?= !empty($r['report_date']) ? date('d/m/Y', strtotime($r['report_date'])) : '—' ?>
                    </td>
                    <td class="px-4 py-3 text-end" onclick="event.stopPropagation();">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="<?= url('assessments/show/' . $r['id']) ?>" 
                               class="btn btn-sm rounded-pill fw-bold px-3 py-1"
                               style="background:var(--primary-container);color:var(--on-primary-container);border:none;font-size:0.75rem;">
                                Xem chi tiết
                            </a>
                            <?php if (($role === 'admin' || $role === 'teacher') && ($role === 'admin' || (int)$r['created_by'] === (int)$currentUser['id'])): ?>
                            <a href="<?= url('assessments/edit/' . $r['id']) ?>" 
                               class="btn btn-sm rounded-pill fw-bold px-3 py-1"
                               style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.75rem;">
                                Sửa
                            </a>
                            <button type="button" onclick="confirmDelete(<?= $r['id'] ?>)" 
                                    class="btn btn-sm rounded-pill fw-bold text-white px-3 py-1"
                                    style="background:#C62828;border:none;font-size:0.75rem;">
                                Xóa
                            </button>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <span class="material-symbols-outlined fs-1 d-block mb-3" style="color:var(--outline);">assignment_late</span>
        <p class="fw-bolder mb-1" style="font-size:1rem;">Không tìm thấy phiếu đánh giá nào</p>
        <p class="text-outline mb-0" style="font-size:0.85rem;">Hệ thống chưa ghi nhận phiếu đánh giá kết quả nào phù hợp.</p>
    </div>
    <?php endif; ?>
</div>

<script>
function confirmDelete(id) {
    if (confirm('Bạn có chắc chắn muốn xóa phiếu đánh giá kết quả này không? Thao tác này không thể hoàn tác.')) {
        const formData = new FormData();
        formData.append('<?= CSRF_TOKEN_NAME ?>', '<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>');
        
        fetch('<?= url("assessments/delete/") ?>' + id, {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                window.location.reload();
            } else {
                alert('Lỗi: ' + data.message);
            }
        })
        .catch(err => {
            alert('Có lỗi hệ thống xảy ra.');
            console.error(err);
        });
    }
}
</script>
