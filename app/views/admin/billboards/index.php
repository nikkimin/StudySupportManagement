<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0"><?= e($title) ?></h3>
        <a href="<?= url('admin/billboards/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus-circle me-1"></i> Thêm ảnh mới
        </a>
    </div>

    <?= flashMessage() ?>

    <div class="row">
        <!-- Left Billboard -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold m-0 text-primary">Billboard Trái</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 120px;">Hình ảnh</th>
                                    <th>Tiêu đề / Alt</th>
                                    <th class="text-center">Thứ tự</th>
                                    <th class="text-center" style="width: 100px;">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($leftBillboards)): ?>
                                    <?php foreach($leftBillboards as $bb): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= get_image($bb['image_path']) ?>" alt="Billboard" class="rounded" style="width: 100px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td class="fw-medium"><?= e($bb['title']) ?></td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary rounded-pill px-2"><?= $bb['sort_order'] ?></span>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= url('admin/billboards/edit/' . $bb['id']) ?>" class="btn btn-sm btn-warning mb-1">
                                                    <i class="fas fa-pen-to-square"></i>
                                                </a>
                                                <form action="<?= url('admin/billboards/delete/' . $bb['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh này?')">
                                                    <?= csrfField() ?>
                                                    <button type="submit" class="btn btn-sm btn-danger mb-1">
                                                        <i class="fas fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Chưa có dữ liệu bên trái.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Billboard -->
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold m-0 text-success">Billboard Phải</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 120px;">Hình ảnh</th>
                                    <th>Tiêu đề / Alt</th>
                                    <th class="text-center">Thứ tự</th>
                                    <th class="text-center" style="width: 100px;">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($rightBillboards)): ?>
                                    <?php foreach($rightBillboards as $bb): ?>
                                        <tr>
                                            <td>
                                                <img src="<?= get_image($bb['image_path']) ?>" alt="Billboard" class="rounded" style="width: 100px; height: 60px; object-fit: cover;">
                                            </td>
                                            <td class="fw-medium"><?= e($bb['title']) ?></td>
                                            <td class="text-center">
                                                <span class="badge bg-secondary rounded-pill px-2"><?= $bb['sort_order'] ?></span>
                                            </td>
                                            <td class="text-center">
                                                <a href="<?= url('admin/billboards/edit/' . $bb['id']) ?>" class="btn btn-sm btn-warning mb-1">
                                                    <i class="fas fa-pen-to-square"></i>
                                                </a>
                                                <form action="<?= url('admin/billboards/delete/' . $bb['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh này?')">
                                                    <?= csrfField() ?>
                                                    <button type="submit" class="btn btn-sm btn-danger mb-1">
                                                        <i class="fas fa-trash-can"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Chưa có dữ liệu bên phải.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
