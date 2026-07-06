<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="<?= url('admin/billboards') ?>" class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left me-1"></i> Quay lại danh sách
        </a>
        <h3 class="fw-bold mt-2"><?= e($title) ?></h3>
    </div>

    <?= flashMessage() ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="<?= url('admin/billboards/store') ?>" method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">File hình ảnh <span class="text-danger">*</span></label>
                        <input type="file" name="image_file" class="form-control" accept="image/*" required>
                        <div class="form-text">Tỷ lệ khuyến nghị: Ảnh dọc (dành cho nửa màn hình)</div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tiêu đề (Thẻ Alt)</label>
                        <input type="text" name="title" class="form-control" placeholder="Nhập tiêu đề ảnh nếu có...">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Vị trí hiển thị (Trang đăng nhập)</label>
                        <select name="position" class="form-select">
                            <option value="left">Bên trái (Left Billboard)</option>
                            <option value="right">Bên phải (Right Billboard)</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Thứ tự hiển thị</label>
                        <input type="number" name="sort_order" class="form-control" value="0">
                        <div class="form-text">Số nhỏ hiện trước</div>
                    </div>
                </div>

                <hr class="text-muted">
                
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Lưu dữ liệu
                </button>
            </form>
        </div>
    </div>
</div>
