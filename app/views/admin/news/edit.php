<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Sửa Tin Tức</h2>
        <a href="<?php echo url('admin/news'); ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left-long"></i> Quay lại
        </a>
    </div>

    <?php if (Session::hasFlash('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo Session::getFlash('error'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <?php
        $oldTitle = htmlspecialchars($old['title'] ?? $article['title'] ?? '', ENT_QUOTES, 'UTF-8');
        $oldSummary = htmlspecialchars($old['summary'] ?? $article['summary'] ?? '', ENT_QUOTES, 'UTF-8');
        $oldContent = $old['content'] ?? $article['content'] ?? '';
        $oldThumbnail = htmlspecialchars($old['thumbnail'] ?? $article['thumbnail'] ?? '', ENT_QUOTES, 'UTF-8');
        $oldCategory = $old['category'] ?? $article['category'] ?? 'Tin tức';
        $oldStatus = $old['status'] ?? $article['status'] ?? 'draft';
    ?>

    <div class="card shadow-sm">
        <div class="card-body"> <form method="POST" action="<?php echo url('admin/news/update/' . $article['id']); ?>" enctype="multipart/form-data">
                
                <div class="form-group mb-3">
                    <label for="title" class="form-label">Tiêu Đề <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" required value="<?php echo $oldTitle; ?>">
                </div>

                <div class="row"> <div class="form-group col-md-6 mb-3">
                        <label for="category" class="form-label">Danh Mục</label>
                        <select class="form-control" id="category" name="category">
                            <option value="Tin tức" <?php echo $oldCategory === 'Tin tức' ? 'selected' : ''; ?>>Tin tức</option>
                            <option value="IELTS" <?php echo $oldCategory === 'IELTS' ? 'selected' : ''; ?>>IELTS</option>
                            <option value="Sự kiện" <?php echo $oldCategory === 'Sự kiện' ? 'selected' : ''; ?>>Sự kiện</option>
                            <option value="Khác" <?php echo $oldCategory === 'Khác' ? 'selected' : ''; ?>>Khác</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label for="status" class="form-label">Trạng Thái</label>
                        <select class="form-control" id="status" name="status">
                            <option value="draft" <?php echo $oldStatus === 'draft' ? 'selected' : ''; ?>>Nháp</option>
                            <option value="published" <?php echo $oldStatus === 'published' ? 'selected' : ''; ?>>Chính thức</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="summary" class="form-label">Tóm Tắt</label>
                    <textarea class="form-control" id="summary" name="summary" rows="3"><?php echo $oldSummary; ?></textarea>
                </div>

                <div class="form-group mb-3">
                    <div class="d-flex align-items-center gap-3 mb-2">
                        <label for="content" class="form-label mb-0" style="font-weight: bold;">Nội Dung Chi Tiết</label>
                        <button type="button" id="btn-upload-outside" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-images me-1"></i> Thêm ảnh
                        </button>
                    </div>

                    <textarea id="content" name="content" class="form-control" rows="15"><?php echo htmlspecialchars($oldContent, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    
                    <small class="form-text text-muted mt-1 d-block">Ảnh chèn trong nội dung sẽ được tải lên server, không lưu dưới dạng base64.</small>
                </div>

                <div class="form-group mb-3">
                    <label for="thumbnail" class="form-label">Hình Ảnh Đại Diện (URL hoặc đường dẫn nội bộ)</label>
                    <input type="text" class="form-control" id="thumbnail" name="thumbnail" value="<?php echo $oldThumbnail; ?>">
                    <small class="form-text text-muted">Bạn có thể nhập URL hoặc đường dẫn nội bộ như uploads/news/...</small>
                </div>

                <div class="form-group mb-3">
                    <label for="thumbnail_file" class="form-label">Chọn ảnh từ máy tính</label>
                    <input type="file" class="form-control-file" id="thumbnail_file" name="thumbnail_file" accept="image/*">
                </div>

                <div class="form-group mb-0 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-floppy-disk"></i> Cập Nhật
                    </button>
                    <a href="<?php echo url('admin/news'); ?>" class="btn btn-secondary">
                        <i class="fas fa-xmark"></i> Hủy
                    </a>
                </div>
            </form>
        </div> </div>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

<script>
    // 1. Khởi tạo CKEditor 4
    var editor = CKEDITOR.replace('content', {
        height: 500,
        allowedContent: true,
        versionCheck: false,
        toolbarLocation: 'top',
        
        toolbar: [
            { name: 'mode', items: [ 'Source', '-', 'Preview' ] },
            { name: 'clipboard', items: [ 'Cut', 'Copy', 'Paste', 'PasteText', '-', 'Undo', 'Redo' ] },
            { name: 'basicstyles', items: [ 'Bold', 'Italic', 'Underline', 'Strike', '-', 'RemoveFormat' ] },
            { name: 'paragraph', items: [ 'NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock' ] },
            { name: 'links', items: [ 'Link', 'Unlink' ] },
            { name: 'insert', items: [ 'Table', 'HorizontalRule', 'SpecialChar' ] },
            '/',
            { name: 'styles', items: [ 'Format', 'Font', 'FontSize' ] },
            { name: 'colors', items: [ 'TextColor', 'BGColor' ] },
            { name: 'tools', items: [ 'Maximize' ] }
        ]
    });

    // Cập nhật giao diện CKEditor theo theme (Light/Dark)
    function applyEditorTheme() {
        var theme = document.documentElement.getAttribute('data-theme') || 'light';
        var uiColor = (theme === 'dark') ? '#1e2433' : '#f8f9fa';
        var bgColor = (theme === 'dark') ? '#161b27' : '#ffffff';
        var textColor = (theme === 'dark') ? '#e2e8f0' : '#212529';
        
        try {
            editor.setUiColor(uiColor);
            var iframeDoc = editor.document;
            if (iframeDoc) {
                var body = iframeDoc.getBody();
                if (body) {
                    body.setStyle('background-color', bgColor);
                    body.setStyle('color', textColor);
                }
            }
        } catch(e) {}
    }

    editor.on('instanceReady', function() {
        applyEditorTheme();
    });

    // Theo dõi sự thay đổi của attribute data-theme trên thẻ html
    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'data-theme') {
                applyEditorTheme();
            }
        });
    });
    observer.observe(document.documentElement, { attributes: true });

    // 2. Click nút "Thêm ảnh" bên ngoài
    document.getElementById('btn-upload-outside').addEventListener('click', function() {
        var input = document.createElement('input');
        input.setAttribute('type', 'file');
        input.setAttribute('accept', 'image/*');
        input.setAttribute('multiple', 'multiple');
        input.click();

        input.onchange = function() {
            if (!input.files || input.files.length === 0) return;
            
            for (var i = 0; i < input.files.length; i++) {
                var file = input.files[i];
                if (!file.type.startsWith('image/')) {
                    alert('File "' + file.name + '" không phải là ảnh hợp lệ.');
                    continue;
                }
                uploadImageOutside(file);
            }
        };
    });

    // 3. Hàm upload qua Ajax và đẩy ảnh thẳng vào trình soạn thảo trực quan
    function uploadImageOutside(file) {
        var formData = new FormData();
        formData.append('image', file);

        fetch('<?php echo url('admin/news/upload-image'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(function(response) { return response.json(); })
        .then(function(result) {
            if (result.success && result.url) {
                var imgHtml = '<img src="' + result.url + '" alt="image" style="max-width:100%; height:auto; display:block; margin:10px 0;" />';
                editor.insertHtml(imgHtml);
            } else {
                alert(result.message || 'Không thể tải ảnh lên.');
            }
        })
        .catch(function() {
            alert('Không thể tải ảnh lên. Vui lòng thử lại.');
        });
    }
</script>