<?php
$requests     = $requests ?? [];
$activeTab = $_GET['tab'] ?? 'all';
$filteredReqs = $requests;
if ($activeTab === 'pending')   $filteredReqs = array_filter($requests, fn($r) => $r['status'] !== 'completed');
if ($activeTab === 'completed') $filteredReqs = array_filter($requests, fn($r) => $r['status'] === 'completed');

$statusColor = [
    'pending'   => ['bg' => '#fef3c7', 'dot' => '#d97706', 'txt' => '#92400e'],
    'completed' => ['bg' => 'var(--secondary-container)', 'dot' => 'var(--secondary)', 'txt' => 'var(--on-secondary-container)'],
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold d-flex align-items-center gap-2">
        <span class="material-symbols-outlined text-primary fs-3">headset_mic</span>
        Yêu cầu hỗ trợ
    </h4>
</div>

<div class="card-custom p-0 overflow-hidden border-0">
    <!-- Filter -->
    <div class="px-4 py-3 border-bottom m-0 d-flex flex-wrap align-items-center justify-content-between gap-3" style="background-color:var(--surface-container-low);">
        <div class="d-flex gap-2">
            <a href="?sort=<?= urlencode($sort ?? 'desc') ?>&tab=all" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'all' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Tất cả (<?= count($requests) ?>)
            </a>
            <a href="?sort=<?= urlencode($sort ?? 'desc') ?>&tab=pending" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'pending' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Đang xử lý (<?= count(array_filter($requests, fn($r) => $r['status'] !== 'completed')) ?>)
            </a>
            <a href="?sort=<?= urlencode($sort ?? 'desc') ?>&tab=completed" class="btn rounded-pill fw-medium px-3 <?= $activeTab === 'completed' ? 'btn-primary' : 'btn-light border' ?>" style="font-size:0.85rem;">
                Đã hoàn thành (<?= count(array_filter($requests, fn($r) => $r['status'] === 'completed')) ?>)
            </a>
        </div>
        
        <div class="d-flex align-items-center flex-shrink-0">
            <select class="form-select rounded-pill fw-medium" style="background:white;border:1.5px solid var(--outline-variant);font-size:0.85rem;" onchange="window.location.href='?sort='+this.value+'&tab=<?= urlencode($activeTab) ?>'">
                <option value="desc" <?= ($sort ?? 'desc') === 'desc' ? 'selected' : '' ?>>Mới nhất</option>
                <option value="asc"  <?= ($sort ?? 'desc') === 'asc'  ? 'selected' : '' ?>>Cũ nhất</option>
            </select>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-surface-container">
                <tr>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">STT</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Người gửi</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Tiêu đề</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Trạng thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Ngày gửi</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Hành động</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = 1; ?>
                <?php if (empty($filteredReqs)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center">
                                <span class="material-symbols-outlined mb-3" style="font-size:3rem;color:var(--outline-variant);">inbox</span>
                                <span class="text-muted fw-medium">Không có yêu cầu hỗ trợ nào</span>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($filteredReqs as $req):
                        $done = $req['status'] === 'completed';
                        $sc = $done ? $statusColor['completed'] : $statusColor['pending'];
                        $lbl = $done ? 'Đã hoàn thành' : 'Đang xử lý';
                    ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low">
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            <?= $stt++ ?>
                        </td>
                        <td class="px-4 py-3">
                            <div class="fw-bold" style="font-size:0.9rem;color:var(--on-surface);"><?= e($req['full_name']) ?></div>
                            <div class="text-muted small text-capitalize"><?= e($req['role']) ?> &bull; <?= e($req['email']) ?></div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="fw-bold text-dark" style="font-size:0.9rem;max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <?= e($req['title']) ?>
                            </div>
                            <div class="text-muted small" style="max-width:300px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <?= e($req['content']) ?>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            <div class="d-inline-flex align-items-center px-2 py-1 rounded-pill fw-bold"
                                 style="background-color:<?= $sc['bg'] ?>;color:<?= $sc['txt'] ?>;font-size:0.75rem;">
                                <span style="width:6px;height:6px;border-radius:50%;background-color:<?= $sc['dot'] ?>;margin-right:6px;"></span>
                                <?= $lbl ?>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-muted" style="font-size:0.85rem;">
                            <?= !empty($req['created_at']) ? date('H:i d/m/Y', strtotime($req['created_at'])) : '—' ?>
                        </td>
                        <td class="px-4 py-3 text-end">
                            <div class="d-flex justify-content-end gap-2">
                                <button class="btn btn-sm btn-icon" style="color:var(--primary);background:var(--surface-container-high);border-radius:8px;" title="Xem chi tiết" onclick="viewDetails(<?= htmlspecialchars(json_encode($req)) ?>)">
                                    <span class="material-symbols-outlined" style="font-size:1.1rem;">visibility</span>
                                </button>
                                <?php if (!$done): ?>
                                <button class="btn btn-sm btn-icon" style="color:#16a34a;background:#dcfce7;border-radius:8px;" title="Đánh dấu hoàn thành" onclick="markCompleted(<?= $req['id'] ?>)">
                                    <span class="material-symbols-outlined" style="font-size:1.1rem;">check_circle</span>
                                </button>
                                <?php else: ?>
                                <button class="btn btn-sm btn-icon" style="color:#dc2626;background:#fee2e2;border-radius:8px;border:none;" title="Xóa" onclick="deleteRequest(<?= $req['id'] ?>)">
                                    <span class="material-symbols-outlined" style="font-size:1.1rem;">delete</span>
                                </button>
                                <?php endif; ?>
                            <div class="dropdown">
                                <button class="btn btn-link text-muted p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center; border-radius: 50%;">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="min-width: 150px;">
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="viewDetails(<?= htmlspecialchars(json_encode($req)) ?>)">
                                            <span class="material-symbols-outlined fs-6 text-info">visibility</span>
                                            <span style="font-size: 0.85rem;">Xem</span>
                                        </button>
                                    </li>
                                    <?php if (!$done): ?>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2" onclick="markCompleted(<?= $req['id'] ?>)">
                                            <span class="material-symbols-outlined fs-6 text-success">check_circle</span>
                                            <span style="font-size: 0.85rem;">Hoàn thành</span>
                                        </button>
                                    </li>
                                    <?php else: ?>
                                    <li>
                                        <button type="button" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger" onclick="deleteRequest(<?= $req['id'] ?>)">
                                            <span class="material-symbols-outlined fs-6">delete</span>
                                            <span style="font-size: 0.85rem;">Xóa</span>
                                        </button>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content border-0 shadow-lg" style="border-radius:18px;overflow:hidden;">
      <div class="modal-header border-0 pb-0" style="background:var(--surface-container-low);padding:24px 28px 16px;">
        <div class="d-flex align-items-center gap-3">
          <div style="width:42px;height:42px;border-radius:12px;background:var(--primary-container);display:flex;align-items:center;justify-content:center;">
            <span class="material-symbols-outlined text-primary">forum</span>
          </div>
          <div>
            <h5 class="modal-title fw-bold mb-0" id="detailTitle">Chi tiết yêu cầu</h5>
            <div id="detailStatus" class="mt-1"></div>
          </div>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" style="padding:20px 28px;">
        <div class="mb-3 p-3 rounded-3" style="background:var(--surface-container-low);">
          <div class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing:.05em;">Người gửi</div>
          <div class="d-flex align-items-center gap-3">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--primary);display:flex;align-items:center;justify-content:center;">
              <span class="material-symbols-outlined text-white" style="font-size:1.2rem;">person</span>
            </div>
            <div>
              <div class="fw-bold" id="detailSenderName" style="color:var(--on-surface);"></div>
              <div class="text-muted small" id="detailSenderMeta"></div>
            </div>
          </div>
        </div>
        <div class="mb-3">
          <div class="text-muted small fw-bold text-uppercase mb-2" style="letter-spacing:.05em;">Nội dung</div>
          <div class="p-3 rounded-3" id="detailContent" style="background:var(--surface-container-high);white-space:pre-wrap;font-size:0.95rem;line-height:1.6;color:var(--on-surface);min-height:80px;"></div>
        </div>
        <div class="d-flex align-items-center gap-1 text-muted small">
          <span class="material-symbols-outlined" style="font-size:1rem;">schedule</span>
          Gửi lúc: <span id="detailCreatedAt" class="fw-bold text-dark ms-1"></span>
        </div>
      </div>
      <div class="modal-footer border-0" style="padding:16px 28px 24px;background:var(--surface-container-low);">
        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Đóng</button>
      </div>
    </div>
  </div>
</div>

<script>
function viewDetails(req) {
  document.getElementById('detailTitle').textContent = req.title;
  document.getElementById('detailStatus').innerHTML = req.status === 'completed'
    ? '<span class="badge bg-success rounded-pill fw-bold">Đã hoàn thành</span>'
    : '<span class="badge bg-warning text-dark rounded-pill fw-bold">Đang xử lý</span>';
  document.getElementById('detailSenderName').textContent = req.full_name;
  document.getElementById('detailSenderMeta').textContent = req.email + ' · ' + req.role;
  document.getElementById('detailContent').textContent = req.content;
  document.getElementById('detailCreatedAt').textContent = req.created_at || '—';
  new bootstrap.Modal(document.getElementById('detailModal')).show();
}
function markCompleted(id) {
  if (!confirm('Đánh dấu yêu cầu này là Đã hoàn thành?')) return;
  fetch('<?= url('admin/support/complete') ?>', {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'id='+id})
    .then(r=>r.json()).then(d=>{if(d.success)window.location.reload();else alert(d.message||'Lỗi xử lý');});
}
function deleteRequest(id) {
  if (!confirm('Bạn có chắc chắn muốn xóa yêu cầu hỗ trợ này?')) return;
  fetch('<?= url('admin/support/delete') ?>', {method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'id='+id})
    .then(r=>r.json()).then(d=>{if(d.success)window.location.reload();else alert(d.message||'Lỗi xử lý');});
}
</script>