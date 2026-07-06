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
            <form action="<?= url('admin/billboards/update/' . $billboard['id']) ?>" method="POST" enctype="multipart/form-data">
                <?= csrfField() ?>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Hình ảnh hiện tại</label>
                        <div class="mb-3">
                            <img src="<?= get_image($billboard['image_path']) ?>" class="img-thumbnail" style="max-height: 200px;">
                        </div>
                        
                        <label class="form-label fw-bold">Thay đổi ảnh (Bỏ trống nếu muốn giữ nguyên)</label>
                        <input type="file" name="image_file" class="form-control" accept="image/*">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tiêu đề (Thẻ Alt)</label>
                        <input type="text" name="title" class="form-control" value="<?= e($billboard['title']) ?>">
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Vị trí hiển thị (Trang đăng nhập)</label>
                        <select name="position" class="form-select">
                            <option value="left" <?= $billboard['position'] === 'left' ? 'selected' : '' ?>>Bên trái (Left Billboard)</option>
                            <option value="right" <?= $billboard['position'] === 'right' ? 'selected' : '' ?>>Bên phải (Right Billboard)</option>
                        </select>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-2">
                        <label class="form-label fw-bold">Thứ tự hiển thị</label>
                        <input type="number" name="sort_order" class="form-control" value="<?= $billboard['sort_order'] ?>">
                    </div>
                </div>

                <hr class="text-muted">
                
                <button type="submit" class="btn btn-success px-4">
                    <i class="fas fa-sync-alt me-1"></i> Cập nhật dữ liệu
                </button>
            </form>
        </div>
    </div>
</div>
