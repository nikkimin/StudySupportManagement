<?php
$contracts = $contracts ?? [];
$typeNames = [
    'application' => 'Đơn xin học',
    'service' => 'Hợp đồng dịch vụ',
    'labor' => 'Hợp đồng lao động'
];
$statusColors = [
    'draft' => 'secondary',
    'signed' => 'success',
    'terminated' => 'danger'
];
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bolder">Quản lý Hợp đồng & Đơn từ</h2>
    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
    <a href="<?= url('admin/contracts/create') ?>" class="btn btn-primary fw-bold">
        <span class="material-symbols-outlined align-middle me-1">add</span> Tạo mới
    </a>
    <?php endif; ?>
</div>

<?php if (isset($_SESSION['_flash_success'])): ?>
    <div class="alert alert-success"><?= e($_SESSION['_flash_success']) ?></div>
<?php endif; ?>

<div class="card p-4">
    <form action="<?= url('admin/contracts') ?>" method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Tìm kiếm theo tiêu đề, tên người dùng..." value="<?= e($search ?? '') ?>">
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">-- Tất cả loại --</option>
                <option value="application" <?= ($type ?? '') === 'application' ? 'selected' : '' ?>>Đơn xin học</option>
                <option value="service" <?= ($type ?? '') === 'service' ? 'selected' : '' ?>>Hợp đồng dịch vụ</option>
                <option value="labor" <?= ($type ?? '') === 'labor' ? 'selected' : '' ?>>Hợp đồng lao động</option>
            </select>
        </div>
        <div class="col-md-5 d-flex gap-2">
            <button type="submit" class="btn btn-secondary">Lọc</button>
            <button class="btn btn-outline-primary fw-bold px-3 d-flex align-items-center gap-1" type="button" id="toggleAllColumnsBtn">
                <span class="material-symbols-outlined" style="font-size:1rem;">view_column</span> Hiển thị tất cả cột
            </button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>STT</th>
                    <th class="column-extra">ID</th>
                    <th>Học viên/Giáo viên</th>
                    <th>Loại</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th class="column-extra">Ngày cập nhật</th>
                    <th>Ghi chú</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php $stt = isset($page, $limit) ? ($page - 1) * $limit + 1 : (isset($stt) ? $stt : 1); ?>
                <?php if (empty($contracts)): ?>
                    <tr><td colspan="100" class=" text-center text-muted py-3">Không có dữ liệu</td></tr>
                <?php else: ?>
                    <?php foreach ($contracts as $c): ?>
                    <tr>
                        <td>
                            <span class="fw-bold text-outline"><?= $stt++ ?></span>
                        </td>
                        <td class="column-extra">#<?= $c['id'] ?></td>
                        <td><?= e($c['user_name']) ?> <br><small class="text-muted"><?= e($c['user_role']) ?></small></td>
                        <td>
                            <?php
                            $typeText = ['service'=>'Hợp đồng dịch vụ', 'labor'=>'Hợp đồng lao động'];
                            echo $typeText[$c['type']] ?? 'Khác';
                            ?>
                        </td>
                        <td><span class="badge bg-<?= $statusColors[$c['status']] ?? 'primary' ?>"><?= ucfirst($c['status']) ?></span></td>
                        <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
                        <td class="column-extra"><?= !empty($c['updated_at']) ? date('d/m/Y H:i', strtotime($c['updated_at'])) : '<span class="text-muted fst-italic">Chưa cập nhật</span>' ?></td>
                        <td>
                            <?php if (!empty($c['note'])): ?>
                                <span class="d-inline-block text-truncate" style="max-width: 150px;" title="<?= e($c['note']) ?>">
                                    <?= e($c['note']) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted fst-italic">Không có</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <a href="<?= url('admin/contracts/show/' . $c['id']) ?>" target="_blank" class="btn btn-sm btn-info text-white" title="Xem">
                                <span class="material-symbols-outlined fs-6">visibility</span>
                            </a>
                            <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                            <a href="<?= url('admin/contracts/edit/' . $c['id']) ?>" class="btn btn-sm btn-warning" title="Sửa">
                                <span class="material-symbols-outlined fs-6">edit</span>
                            </a>
                            <a href="<?= url('admin/contracts/destroy/' . $c['id']) ?>" class="btn btn-sm btn-danger" title="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                <span class="material-symbols-outlined fs-6">delete</span>
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
