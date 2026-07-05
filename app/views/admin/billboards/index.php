<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold m-0"><?= e($title) ?></h3>
        <a href="<?= url('admin/billboards/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Thêm ảnh mới
        </a>
    </div>

    <?= flashMessage() ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center" style="width: 50px;">ID</th>
                            <th style="width: 150px;">Hình ảnh</th>
                            <th>Tiêu đề / Alt</th>
                            <th class="text-center">Thứ tự</th>
                            <th class="text-center" style="width: 150px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(!empty($billboards)): ?>
                            <?php foreach($billboards as $bb): ?>
                                <tr>
                                    <td class="text-center"><?= $bb['id'] ?></td>
                                    <td>
                                        <img src="<?= get_image($bb['image_path']) ?>" alt="Billboard" class="rounded" style="width: 120px; height: 70px; object-fit: cover;">
                                    </td>
                                    <td class="fw-medium"><?= e($bb['title']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary rounded-pill px-3"><?= $bb['sort_order'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <a href="<?= url('admin/billboards/edit/' . $bb['id']) ?>" class="btn btn-sm btn-warning me-1">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <form action="<?= url('admin/billboards/delete/' . $bb['id']) ?>" 
                                              method="POST" 
                                              class="d-inline" 
                                              onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh này? Hành động này không thể hoàn tác!')">
                                            <?= csrfField() ?>
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Chưa có dữ liệu. Hãy thêm ảnh mới!</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
