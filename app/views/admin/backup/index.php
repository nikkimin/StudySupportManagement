<?php
/**
 * Admin Database Backup View
 * @var array $backups
 * @var int $tableCount
 * @var string $dbSizeFormatted
 * @var string $dbName
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('admin') ?>" class="text-decoration-none">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active" aria-current="page">Sao lưu CSDL</li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary fs-3">database</span>
            Trung Tâm Sao Lưu & Phục Hồi Cơ Sở Dữ Liệu
        </h4>
    </div>
    <div>
        <form method="POST" action="<?= url('admin/backup/create') ?>" class="d-inline">
            <?= csrfField() ?>
            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm">
                <span class="material-symbols-outlined fs-5">backup</span>
                Tạo Bản Sao Lưu CSDL Ngay
            </button>
        </form>
    </div>
</div>

<!-- STATS OVERVIEW -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary-subtle text-primary p-2.5 d-flex align-items-center justify-content-center">
                    <span class="material-symbols-outlined fs-4">dns</span>
                </div>
                <div>
                    <div class="text-secondary small fw-medium">Tên CSDL</div>
                    <div class="fw-bold text-dark fs-6 text-truncate" title="<?= e($dbName) ?>"><?= e($dbName) ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success-subtle text-success p-2.5 d-flex align-items-center justify-content-center">
                    <span class="material-symbols-outlined fs-4">table_view</span>
                </div>
                <div>
                    <div class="text-secondary small fw-medium">Số lượng bảng</div>
                    <div class="fw-bold text-dark fs-6"><?= $tableCount ?> bảng</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-info-subtle text-info p-2.5 d-flex align-items-center justify-content-center">
                    <span class="material-symbols-outlined fs-4">data_usage</span>
                </div>
                <div>
                    <div class="text-secondary small fw-medium">Dung lượng dữ liệu</div>
                    <div class="fw-bold text-dark fs-6"><?= $dbSizeFormatted ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning-subtle text-warning p-2.5 d-flex align-items-center justify-content-center">
                    <span class="material-symbols-outlined fs-4">description</span>
                </div>
                <div>
                    <div class="text-secondary small fw-medium">Bản sao lưu có sẵn</div>
                    <div class="fw-bold text-dark fs-6"><?= count($backups) ?> file</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ACTIONS & RESTORE SECTION -->
<div class="row g-4 mb-4">
    <!-- Phục hồi từ file trên máy -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark d-flex align-items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-success">upload_file</span>
                    Khôi phục CSDL từ máy tính
                </h6>
                <p class="text-secondary small mb-3">
                    Chọn tệp tin sao lưu (<code>.sql</code>) từ máy tính của bạn để phục hồi toàn bộ dữ liệu vào hệ thống.
                </p>
                <form method="POST" action="<?= url('admin/backup/restore') ?>" enctype="multipart/form-data" onsubmit="return confirmRestore(event, 'tệp tải lên');">
                    <?= csrfField() ?>
                    <div class="mb-3">
                        <input class="form-control form-control-sm rounded-3" type="file" name="backup_file" id="backupFile" accept=".sql" required>
                    </div>
                    <button type="submit" class="btn btn-outline-success rounded-pill px-4 py-1.5 fw-bold btn-sm d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6">settings_backup_restore</span>
                        Tải lên & Khôi phục ngay
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Hướng dẫn & An toàn dữ liệu -->
    <div class="col-12 col-lg-6">
        <div class="card border-0 shadow-sm rounded-4 h-100 bg-white border-start border-4 border-warning">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark d-flex align-items-center gap-2 mb-2">
                    <span class="material-symbols-outlined text-warning">verified_user</span>
                    Chính sách an toàn dữ liệu
                </h6>
                <ul class="text-secondary small mb-0 ps-3 space-y-1" style="line-height: 1.6;">
                    <li>Các bản sao lưu được lưu trữ dưới dạng <strong>tệp Script SQL thuần (.sql)</strong>, dễ dàng kiểm tra hoặc nhập trực tiếp qua phpMyAdmin / MySQL.</li>
                    <li>Khi tạo sao lưu, hệ thống chỉ tạo <strong>1 file .sql duy nhất</strong> chứa toàn bộ cấu trúc và dữ liệu mới nhất.</li>
                    <li>Sau khi khôi phục, toàn bộ cấu trúc và dữ liệu hiện tại sẽ được thay thế bằng dữ liệu trong bản sao lưu.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- BACKUP LIST TABLE -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
        <h6 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary">history</span>
            Danh Sách Bản Sao Lưu Đã Lưu Trữ
        </h6>
        <span class="badge bg-light text-secondary border rounded-pill px-3 py-1"><?= count($backups) ?> tệp</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($backups)): ?>
            <div class="text-center py-5 text-muted">
                <span class="material-symbols-outlined text-secondary" style="font-size: 54px;">folder_off</span>
                <h6 class="fw-bold mt-2 text-dark">Chưa có bản sao lưu nào</h6>
                <p class="small text-secondary mb-3">Nhấn nút "Tạo Bản Sao Lưu CSDL Ngay" phía trên để tạo bản lưu trữ đầu tiên.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light text-secondary small text-uppercase fw-bold">
                        <tr>
                            <th class="ps-4" style="width: 50px;">STT</th>
                            <th>Tên tệp sao lưu</th>
                            <th>Dung lượng</th>
                            <th>Thời gian tạo</th>
                            <th class="text-end pe-4" style="width: 280px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($backups as $idx => $b): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-secondary"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-primary fs-5">description</span>
                                        <div>
                                            <div class="fw-bold text-dark font-monospace" style="font-size: 0.9rem;"><?= e($b['filename']) ?></div>
                                            <div class="text-muted small">Định dạng file SQL (.sql)</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-primary border rounded-pill px-2.5 py-1 fw-bold"><?= $b['size_fmt'] ?></span>
                                </td>
                                <td>
                                    <div class="text-secondary small">
                                        <i class="fa-regular fa-calendar-check me-1"></i><?= $b['created'] ?>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <!-- Tải về -->
                                        <a href="<?= url('admin/backup/download/' . urlencode($b['filename'])) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1" title="Tải về máy tính">
                                            <span class="material-symbols-outlined fs-6">download</span> Tải về
                                        </a>

                                        <!-- Phục hồi từ bản này -->
                                        <form method="POST" action="<?= url('admin/backup/restore') ?>" class="d-inline" onsubmit="return confirmRestore(event, '<?= e(addslashes($b['filename'])) ?>');">
                                            <?= csrfField() ?>
                                            <input type="hidden" name="selected_file" value="<?= e($b['filename']) ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-2.5 fw-bold" title="Khôi phục lại CSDL từ bản này">
                                                <span class="material-symbols-outlined fs-6">settings_backup_restore</span>
                                            </button>
                                        </form>

                                        <!-- Xóa bản này -->
                                        <form method="POST" action="<?= url('admin/backup/delete/' . urlencode($b['filename'])) ?>" class="d-inline" onsubmit="return confirmDelete(event, '<?= e(addslashes($b['filename'])) ?>');">
                                            <?= csrfField() ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 fw-bold" title="Xóa bản sao lưu">
                                                <span class="material-symbols-outlined fs-6">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function confirmRestore(e, sourceName) {
    if (!confirm('CẢNH BÁO QUAN TRỌNG VỀ PHỤC HỒI DỮ LIỆU!\n\nBạn đang chuẩn bị khôi phục cơ sở dữ liệu từ [' + sourceName + '].\nToàn bộ dữ liệu hiện tại trong CSDL sẽ được ghi đè bằng dữ liệu trong bản sao lưu này.\n\nBạn có chắc chắn muốn tiếp tục?')) {
        e.preventDefault();
        return false;
    }
    return true;
}

function confirmDelete(e, filename) {
    if (!confirm('Bạn có chắc chắn muốn xóa bản sao lưu [' + filename + ']?')) {
        e.preventDefault();
        return false;
    }
    return true;
}
</script>
