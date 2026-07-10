<div class="container-fluid py-4">
    <div class="mb-4">
        <a href="<?= url('admin/billboards') ?>" class="text-decoration-none text-muted">
            <i class="fas fa-arrow-left-long me-1"></i> Quay lại danh sách
        </a>
        <h3 class="fw-bold mt-2"><?= e($title) ?></h3>
    </div>

    <?= flashMessage() ?>

    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <form action="<?= url('admin/billboards/store') ?>" method="POST" enctype="multipart/form-data" id="billboardForm">
                <?= csrfField() ?>
                <input type="hidden" name="cropped_image" id="cropped_image">
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">File hình ảnh <span class="text-danger">*</span></label>
                        <input type="file" name="image_file" id="imageFileInput" class="form-control" accept="image/*" required>
                        <div class="form-text">Tỷ lệ khuyến nghị: Ảnh dọc (dành cho nửa màn hình)</div>
                        <img id="croppedPreview" src="" class="img-thumbnail mt-3" style="max-height: 200px; display: none;">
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
                    <i class="fas fa-floppy-disk me-1"></i> Lưu dữ liệu
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Cropper -->
<div class="modal fade" id="cropModal" tabindex="-1" aria-labelledby="cropModalLabel" aria-hidden="true" data-bs-backdrop="static">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cropModalLabel">Cắt hình ảnh</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-0">
        <div style="height: 60vh; width: 100%; display: flex; justify-content: center; background-color: #f8f9fa;">
            <img id="imageToCrop" src="" style="max-width: 100%; display: block;">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Hủy</button>
        <button type="button" class="btn btn-primary" id="btnCrop">Cắt & Áp dụng</button>
      </div>
    </div>
  </div>
</div>

<link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let cropper;
    const imageToCrop = document.getElementById('imageToCrop');
    const imageFileInput = document.getElementById('imageFileInput');
    const cropModalElement = document.getElementById('cropModal');
    const cropModal = new bootstrap.Modal(cropModalElement);

    imageFileInput.addEventListener('change', function(e) {
        const files = e.target.files;
        if (files && files.length > 0) {
            const file = files[0];
            if (!file.type.startsWith('image/')) {
                alert('Vui lòng chọn file hình ảnh.');
                imageFileInput.value = '';
                return;
            }
            
            const reader = new FileReader();
            reader.onload = function(event) {
                imageToCrop.src = event.target.result;
                cropModal.show();
            };
            reader.readAsDataURL(file);
        }
    });

    cropModalElement.addEventListener('shown.bs.modal', function () {
        if (cropper) {
            cropper.destroy();
        }
        cropper = new Cropper(imageToCrop, {
            aspectRatio: NaN, // Free ratio
            viewMode: 1, 
            autoCropArea: 0.9,
        });
    });

    cropModalElement.addEventListener('hidden.bs.modal', function () {
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        // Nếu người dùng đóng modal mà chưa crop, ta có thể clear input file nếu muốn bắt buộc crop.
        // Ở đây ta cứ giữ nguyên, nếu không có cropped_image thì dùng ảnh gốc.
    });

    document.getElementById('btnCrop').addEventListener('click', function() {
        if (!cropper) return;
        
        const canvas = cropper.getCroppedCanvas({
            maxWidth: 1920,
            maxHeight: 1920
        });
        
        if (canvas) {
            const base64Image = canvas.toDataURL('image/jpeg', 0.9);
            document.getElementById('cropped_image').value = base64Image;
            
            const preview = document.getElementById('croppedPreview');
            preview.src = base64Image;
            preview.style.display = 'block';
            
            // Xoá validation HTML5 yêu cầu file gốc nếu đã có ảnh crop
            imageFileInput.removeAttribute('required');
        }
        
        cropModal.hide();
    });
});
</script>
