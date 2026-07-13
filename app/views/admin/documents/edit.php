<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Cập Nhật Tài Liệu</h2>
        <a href="<?php echo url('admin/documents'); ?>" class="btn btn-secondary">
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
        $oldTitle = htmlspecialchars($old['title'] ?? $document['title'], ENT_QUOTES, 'UTF-8');
        $oldSummary = htmlspecialchars($old['summary'] ?? $document['summary'] ?? '', ENT_QUOTES, 'UTF-8');
        $oldContent = $old['content'] ?? $document['content'] ?? '';
        $oldThumbnail = htmlspecialchars($old['thumbnail'] ?? $document['thumbnail'] ?? '', ENT_QUOTES, 'UTF-8');
        $oldCategory = $old['category'] ?? $document['category'] ?? 'tai-lieu';
        $oldStatus = $old['status'] ?? $document['status'] ?? 'draft';
        $oldFilePath = htmlspecialchars($old['file_path'] ?? $document['file_path'] ?? '', ENT_QUOTES, 'UTF-8');
        
        $checkCat = strtolower(str_replace(' ', '-', $oldCategory));
    ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="<?php echo url('admin/documents/update/' . $document['id']); ?>" enctype="multipart/form-data">
                
                <div class="form-group mb-3">
                    <label for="title" class="form-label">Tiêu Đề Tài Liệu <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="title" name="title" required value="<?php echo $oldTitle; ?>">
                </div>

                <div class="row">
                    <div class="form-group col-md-6 mb-3">
                        <label for="category" class="form-label">Danh Mục</label>
                        <select class="form-control" id="category" name="category">
                            <option value="tai-lieu" <?php echo $checkCat === 'tai-lieu' ? 'selected' : ''; ?>>Tài Liệu</option>
                            <option value="video" <?php echo $checkCat === 'video' ? 'selected' : ''; ?>>Video</option>
                            <option value="game" <?php echo $checkCat === 'game' ? 'selected' : ''; ?>>Game</option>
                            <option value="listening-video" <?php echo $checkCat === 'listening-video' ? 'selected' : ''; ?>>Listening video</option>
                            <option value="noi-bo" <?php echo $checkCat === 'noi-bo' ? 'selected' : ''; ?>>Nội bộ</option>
                        </select>
                    </div>
                    <div class="form-group col-md-6 mb-3">
                        <label for="status" class="form-label">Trạng Thái</label>
                        <select class="form-control" id="status" name="status">
                            <option value="draft" <?php echo $oldStatus === 'draft' ? 'selected' : ''; ?>>Nháp</option>
                            <option value="pending" <?php echo $oldStatus === 'pending' ? 'selected' : ''; ?>>Chờ duyệt</option>
                            <option value="published" <?php echo $oldStatus === 'published' ? 'selected' : ''; ?>>Chính thức</option>
                        </select>
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="file_path" class="form-label">Đường dẫn File đính kèm (Nhập link Youtube bình thường, hệ thống tự convert)</label>
                    <input type="text" class="form-control" id="file_path" name="file_path" value="<?php echo $oldFilePath; ?>" placeholder="VD: https://youtu.be/xxx hoặc link Google Drive...">
                </div>

                <div class="form-group mb-3">
                    <label for="summary" class="form-label">Mô Tả Ngắn</label>
                    <textarea class="form-control" id="summary" name="summary" rows="3"><?php echo $oldSummary; ?></textarea>
                </div>

                <div class="form-group mb-3">
                    <div class="d-flex align-items-center flex-wrap gap-3 mb-2">
                        <label for="content" class="form-label mb-0" style="font-weight: bold;">Nội Dung Chi Tiết</label>
                        <div class="btn-group">
                            <button type="button" id="btn-upload-outside" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-images me-1"></i> + Ảnh
                            </button>
                            <button type="button" id="btn-add-youtube" class="btn btn-outline-danger btn-sm">
                                <i class="fab fa-youtube me-1"></i> + Video Youtube
                            </button>
                        </div>
                    </div>

                    <textarea id="content" name="content" class="form-control" rows="15"><?php echo htmlspecialchars($oldContent, ENT_QUOTES, 'UTF-8'); ?></textarea>
                    <small class="form-text text-danger mt-1 d-block"><i>Lưu ý: CKEditor hiển thị khung "IFRAME màu đỏ" đối với video để chống giật lag khi soạn thảo. Khi lưu bài, nội dung vẫn sẽ hiển thị đúng chuẩn.</i></small>
                </div>
                
                <div class="form-group mb-3">
                    <label for="thumbnail" class="form-label">Hình Ảnh Đại Diện</label>
                    <input type="text" class="form-control" id="thumbnail" name="thumbnail" value="<?php echo $oldThumbnail; ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="thumbnail_file" class="form-label">Thay đổi ảnh đại diện</label>
                    <input type="file" class="form-control-file" id="thumbnail_file" name="thumbnail_file" accept="image/*">
                </div>

                <div class="form-group mt-4 mb-0">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-floppy-disk"></i> Cập Nhật
                    </button>
                    <a href="<?php echo url('admin/documents'); ?>" class="btn btn-secondary">
                        <i class="fas fa-xmark"></i> Hủy
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>

<script>
    var editor = CKEDITOR.replace('content', {
        height: 500,
        allowedContent: true,
        extraAllowedContent: 'iframe[*]; div[*]; @*', 
        versionCheck: false,
        toolbarLocation: 'top',
        uiColor: '#f8f9fa',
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

    document.getElementById('file_path').addEventListener('blur', function() {
        var url = this.value.trim();
        if (!url) return;
        if (url.includes('youtube.com/embed/')) return;

        var regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i;
        var match = url.match(regExp);
        if (match && match[1].length === 11) {
            this.value = 'https://www.youtube.com/embed/' + match[1];
        }
    });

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

    function uploadImageOutside(file) {
        var formData = new FormData();
        formData.append('image', file);
        
        fetch('<?php echo url('admin/documents/upload-image'); ?>', {
            method: 'POST',
            body: formData
        })
        .then(function(response) { 
            if (!response.ok) throw new Error('Server trả về lỗi mã: ' + response.status);
            return response.json(); 
        })
        .then(function(result) {
            if (result.success && result.url) {
                var imgHtml = '<img src="' + result.url + '" alt="image" style="max-width:100%; height:auto; display:block; margin:10px 0;" />';
                editor.insertHtml(imgHtml);
            } else {
                alert(result.message || 'Không thể tải ảnh lên.');
            }
        })
        .catch(function(error) {
            console.error('Chi tiết lỗi upload:', error);
            alert('Không thể tải ảnh lên.');
        });
    }

    document.getElementById('btn-add-youtube').addEventListener('click', function() {
        var urlPrompt = prompt("Nhập đường dẫn Video Youtube hoặc mã nhúng:");
        if (!urlPrompt) return;

        var videoId = "";
        var regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i;
        var match = urlPrompt.match(regExp);

        if (match && match[1].length === 11) {
            videoId = match[1];
        }

        if (videoId) {
            var videoHtml = '<div class="video-container" style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; margin:20px 0;">' +
                            '<iframe src="https://www.youtube.com/embed/' + videoId + '" style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;" allowfullscreen></iframe>' +
                            '</div><p></p>';
            editor.insertHtml(videoHtml);
            alert("Đã chèn video thành công!");
        } else {
            alert("Đường dẫn Youtube không hợp lệ. Vui lòng thử lại!");
        }
    });
</script>