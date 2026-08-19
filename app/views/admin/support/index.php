
<div class="container-fluid p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Quản lý yêu cầu hỗ trợ</h4>
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-toggle-columns btn-sm rounded fw-bold px-3 py-1 d-flex align-items-center gap-1 flex-shrink-0"
                    type="button" id="toggleAllColumnsBtn"
                    style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);">
                <span class="material-symbols-outlined" style="font-size:1rem;">view_column</span>
                Hiển thị tất cả cột
            </button>
            <label for="sortSelect" class="form-label fw-medium mb-0 text-secondary small">Sắp xếp:</label>
            <select id="sortSelect" class="form-select form-select-sm" style="width: auto;" onchange="window.location.href='?sort=' + this.value">
                <option value="desc" <?= ($sort ?? 'desc') === 'desc' ? 'selected' : '' ?>>Mới nhất</option>
                <option value="asc"  <?= ($sort ?? 'desc') === 'asc'  ? 'selected' : '' ?>>Cũ nhất</option>
            </select>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">STT</th>
                    <th class="column-extra ps-4">ID</th>
                            <th>Người gửi</th>
                            <th>Tiêu đề</th>
                            <th>Nội dung</th>
                            <th>Trạng thái</th>
                            <th class="column-extra">Ngày gửi</th>
                            <th class="column-extra">Cập nhật</th>
                            <th class="text-end pe-4">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                <?php $stt = isset($page, $limit) ? ($page - 1) * $limit + 1 : (isset($stt) ? $stt : 1); ?>
                        <?php if (empty($requests)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                            <span class="fw-bold text-outline"><?= $stt++ ?></span>
                        </td>
                        <td colspan="8" class="column-extra text-center py-5 text-muted">
                                    <span class="material-symbols-outlined fs-1 d-block mb-2">inbox</span>
                                    Chưa có yêu cầu hỗ trợ nào
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($requests as $req): ?>
                                <tr>
                                    <td class="ps-4">
                            <span class="fw-bold text-outline"><?= $stt++ ?></span>
                        </td>
                        <td class="column-extra ps-4">#<?= $req['id'] ?></td>
                                    <td>
                                        <div class="fw-medium"><?= e($req['full_name']) ?></div>
                                        <div class="text-muted small"><?= e($req['email']) ?> - <?= e($req['role']) ?></div>
                                    </td>
                                    <td class="fw-medium"><?= e($req['title']) ?></td>
                                    <td>
                                        <div style="max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= e($req['content']) ?>">
                                            <?= e($req['content']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($req['status'] === 'completed'): ?>
                                            <span class="badge bg-success rounded-pill">Đã hoàn thành</span>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark rounded-pill">Đang xử lý</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="column-extra"><?= !empty($req['created_at']) ? date('d/m/Y H:i', strtotime($req['created_at'])) : '<span class="text-muted fst-italic">Chưa có</span>' ?></td>
                                    <td class="column-extra"><?= !empty($req['updated_at']) ? date('d/m/Y H:i', strtotime($req['updated_at'])) : '<span class="text-muted fst-italic">Chưa có</span>' ?></td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-sm btn-light btn-icon" title="Xem chi tiết" onclick="viewDetails(<?= htmlspecialchars(json_encode($req)) ?>)">
                                            <span class="material-symbols-outlined fs-6">visibility</span>
                                        </button>
                                        <?php if ($req['status'] !== 'completed'): ?>
                                            <button class="btn btn-sm btn-success btn-icon ms-1" title="Đánh dấu hoàn thành" onclick="markCompleted(<?= $req['id'] ?>)">
                                                <span class="material-symbols-outlined fs-6">check_circle</span>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-danger btn-icon ms-1" title="Xóa yêu cầu" onclick="deleteRequest(<?= $req['id'] ?>)">
                                                <span class="material-symbols-outlined fs-6">delete</span>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal xem chi tiết -->
<div class="modal fade" id="detailModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailTitle">Chi tiết báo lỗi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="fw-bold text-muted small text-uppercase">Người gửi</label>
                    <div id="detailSender"></div>
                </div>
                <div class="mb-3">
                    <label class="fw-bold text-muted small text-uppercase">Nội dung</label>
                    <div class="p-3 bg-light rounded" id="detailContent" style="white-space: pre-wrap;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
function viewDetails(req) {
    document.getElementById('detailTitle').textContent = req.title;
    document.getElementById('detailSender').innerHTML = `<strong>${req.full_name}</strong> (${req.email}) - ${req.role}`;
    document.getElementById('detailContent').textContent = req.content;
    new bootstrap.Modal(document.getElementById('detailModal')).show();
}

function markCompleted(id) {
    if (!confirm('Bạn có chắc chắn muốn đánh dấu yêu cầu này là Đã hoàn thành?')) return;
    
    fetch('<?= url('admin/support/complete') ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + id
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Lỗi xử lý');
        }
    });
}

function deleteRequest(id) {
    if (!confirm('Bạn có chắc chắn muốn xóa yêu cầu hỗ trợ này? Hành động này không thể hoàn tác.')) return;
    
    fetch('<?= url('admin/support/delete') ?>', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + id
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            window.location.reload();
        } else {
            alert(data.message || 'Lỗi xử lý');
        }
    });
}
</script>

