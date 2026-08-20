<?php
$oldTitle = htmlspecialchars($old['title'] ?? '', ENT_QUOTES, 'UTF-8');
$oldSummary = htmlspecialchars($old['summary'] ?? '', ENT_QUOTES, 'UTF-8');
$oldContent = $old['content'] ?? '';
$oldThumbnail = htmlspecialchars($old['thumbnail'] ?? '', ENT_QUOTES, 'UTF-8');
$oldCategory = $old['category'] ?? 'tai-lieu';
$oldStatus = $old['status'] ?? 'draft';
$oldFilePath = htmlspecialchars($old['file_path'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<!-- Header -->
<div class="d-flex align-items-center gap-3 mb-5">
    <a href="<?= url('admin/documents') ?>"
       class="btn p-2 rounded-circle hover-bg-surface text-on-surface-variant border-0"
       style="background:var(--surface-container-high);" title="Quay lại">
        <span class="material-symbols-outlined fs-5">arrow_back</span>
    </a>
    <div>
        <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:2rem;letter-spacing:-0.5px;">Thêm Tài Liệu Mới</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.95rem;">Upload và chia sẻ tài liệu học tập, video, game cho học viên.</p>
    </div>
</div>

<?php if (Session::hasFlash('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo Session::getFlash('error'); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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

<form action="<?= url('admin/documents/store') ?>" method="POST" id="docForm" enctype="multipart/form-data" novalidate>
    
    <!-- Switcher -->
    <div class="d-flex justify-content-center mb-4">
        <div class="btn-group" role="group" style="box-shadow: 0 4px 12px rgba(26,52,100,0.15); border-radius: 8px;">
            <input type="radio" class="btn-check" name="view_mode" id="mode_content" autocomplete="off" checked onchange="toggleViewMode()">
            <label class="btn btn-outline-primary px-5 py-2 fw-bold" for="mode_content" style="border-top-left-radius:8px; border-bottom-left-radius:8px;">Nội dung</label>

            <input type="radio" class="btn-check" name="view_mode" id="mode_settings" autocomplete="off" onchange="toggleViewMode()">
            <label class="btn btn-outline-primary px-5 py-2 fw-bold" for="mode_settings" style="border-top-right-radius:8px; border-bottom-right-radius:8px;">Cài đặt</label>
        </div>
    </div>
    <div class="row g-4 justify-content-center" style="max-width: 1100px; margin: 0 auto;">

        <!-- CỘT TRÁI: Nội dung chính -->
        <div class="col-12" id="section_content">
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">description</span>
                    Nội dung tài liệu
                </h5>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                        Tiêu đề tài liệu <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title"
                           class="form-control form-control-custom shadow-sm"
                           placeholder="Nhập tiêu đề tài liệu học tập..."
                           value="<?= $oldTitle ?>" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Mô tả ngắn / Tóm tắt</label>
                    <textarea name="summary" rows="3"
                              class="form-control form-control-custom shadow-sm"
                              placeholder="Mô tả ngắn gọn về tài liệu này..."><?= $oldSummary ?></textarea>
                </div>

                <div class="mb-4">
                    
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <label class="form-label fw-bold mb-0" style="font-size:0.9rem;">Nội dung chi tiết</label>
                        <div class="btn-group">
                            <button type="button" id="btn-add-image" class="btn btn-outline-primary btn-sm fw-bold">
                                <i class="fas fa-images me-1"></i> + Ảnh
                            </button>
                            <button type="button" id="btn-add-youtube" class="btn btn-outline-danger btn-sm fw-bold">
                                <i class="fab fa-youtube me-1"></i> + Video Youtube
                            </button>
                            <button type="button" id="btn-add-pdf" class="btn btn-outline-success btn-sm fw-bold">
                                <i class="fas fa-file-pdf me-1"></i> + File PDF/DOC
                            </button>
                        </div>
                    </div>
                    </div>
                    <textarea id="content" name="content" class="form-control" rows="15"><?= htmlspecialchars($oldContent, ENT_QUOTES, 'UTF-8') ?></textarea>
                    <p class="text-danger fw-medium mt-2 mb-0" style="font-size:0.8rem;">
                        <i>Lưu ý: CKEditor hiển thị khung "IFRAME màu đỏ" đối với video để chống giật lag khi soạn thảo. Khi lưu bài, nội dung vẫn sẽ hiển thị đúng chuẩn ngoài Client.</i>
                    </p>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI: Phân loại & File -->
        <div class="col-12 d-none" id="section_settings">

            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">image</span>
                    Hình ảnh đại diện
                </h5>
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Ảnh đại diện (URL / Nội bộ)</label>
                    <input type="text" class="form-control form-control-custom shadow-sm" name="thumbnail" 
                           placeholder="uploads/documents/..." value="<?= $oldThumbnail ?>">
                </div>
                <div>
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Hoặc chọn từ máy tính</label>
                    <input type="file" class="form-control form-control-custom shadow-sm" name="thumbnail_file" accept="image/*">
                </div>
            </div>

            
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">category</span>
                    Phân loại
                </h5>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Danh mục</label>
                    <select class="form-select form-control-custom shadow-sm" name="category">
                        <option value="tai-lieu" <?= (strtolower(str_replace(' ', '-', $oldCategory)) === 'tai-lieu') ? 'selected' : '' ?>>Tài Liệu</option>
                        <option value="video" <?= (strtolower(str_replace(' ', '-', $oldCategory)) === 'video') ? 'selected' : '' ?>>Video</option>
                        <option value="game" <?= (strtolower(str_replace(' ', '-', $oldCategory)) === 'game') ? 'selected' : '' ?>>Game</option>
                    </select>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch custom-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_internal" name="is_internal" value="1" <?= (!empty($oldInput['is_internal'])) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold text-on-surface" for="is_internal" style="font-size:0.9rem;">
                            Tài liệu Nội bộ
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-3" style="font-size:0.9rem;">Trạng thái</label>
                    <?php
                    $statuses = [
                        'draft' => ['Nháp', 'var(--outline)'], 
                        'pending' => ['Chờ duyệt', '#F49819'], 
                        'published' => ['Chính thức', 'var(--secondary)']
                    ];
                    $curStatus = $oldStatus;
                    ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($statuses as $val => [$lbl, $color]): ?>
                        <label class="d-flex align-items-center gap-3 p-3 rounded-3 cursor-pointer hover-bg-surface"
                               style="border:1.5px solid <?= $curStatus === $val ? $color : 'var(--outline-variant)' ?>;background:<?= $curStatus === $val ? 'rgba(0,0,0,0.03)' : 'transparent' ?>;transition:all .2s;"
                               onclick="document.querySelectorAll('.status-option').forEach(el=>el.style.border='1.5px solid var(--outline-variant)');this.style.border='1.5px solid <?= $color ?>'; var rb = this.querySelector('input[type=radio]'); if(rb) rb.checked=true;">
                            <input type="radio" name="status" value="<?= $val ?>"
                                   <?= $curStatus === $val ? 'checked' : '' ?>
                                   class="form-check-input status-option mt-0" style="border-color:<?= $color ?>;accent-color:<?= $color ?>;">
                            <div class="rounded-circle" style="width:8px;height:8px;background:<?= $color ?>;flex-shrink:0;"></div>
                            <span class="fw-bold" style="font-size:0.9rem;color:<?= $color ?>;"><?= $lbl ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">attach_file</span>
                    Đường dẫn File (Tuỳ chọn)
                </h5>
                
                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Đường dẫn File (Link Drive, Youtube...)</label>
                    <input type="text" class="form-control form-control-custom shadow-sm" id="file_path" name="file_path" 
                           placeholder="VD: https://youtu.be/xxx" value="<?= $oldFilePath ?>">
                    <p class="text-outline fw-medium mt-1 mb-0" style="font-size:0.8rem;">Hệ thống sẽ tự động convert link Youtube.</p>
                </div>

                
        </div>
    </div>

    <!-- Action buttons -->
    <div class="position-sticky bottom-0 p-3 d-flex gap-3 justify-content-end mt-4" style="border-top:1px solid var(--outline-variant); z-index: 1000; background: var(--surface, #ffffff); box-shadow: 0 -4px 15px rgba(0,0,0,0.05); margin-left: -1rem; margin-right: -1rem; border-radius: 8px;">
        <a href="<?= url('admin/documents') ?>"
           class="btn px-4 py-2 fw-bold rounded-pill"
           style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;">
            Hủy bỏ
        </a>
        <button type="submit" id="submitBtn"
                class="btn px-5 py-2 fw-bold rounded-pill text-white"
                style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);border:none;">
            <span id="submitText">
                <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                Lưu Tài Liệu
            </span>
            <span id="submitSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
        </button>
    </div>
</form>


<!-- Modal Chèn Nội Dung CKEditor -->
<div class="modal fade" id="insertMediaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="insertMediaTitle">Chèn Nội Dung</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="insertMediaForm">
            <input type="hidden" id="insertMediaType" value="">
            
            <div class="mb-3">
                <label class="form-label fw-bold" style="font-size:0.9rem;">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-custom shadow-sm" id="insertMediaTitleInput" placeholder="Nhập tiêu đề..." required>
            </div>

            <div class="mb-3" id="insertMediaFileGroup">
                <label class="form-label fw-bold" style="font-size:0.9rem;" id="insertMediaFileLabel">Chọn File</label>
                <input type="file" class="form-control form-control-custom shadow-sm" id="insertMediaFileInput">
            </div>

            <div class="mb-3 d-none" id="insertMediaLinkGroup">
                <label class="form-label fw-bold" style="font-size:0.9rem;">Đường dẫn Video Youtube</label>
                <input type="text" class="form-control form-control-custom shadow-sm" id="insertMediaLinkInput" placeholder="https://youtu.be/...">
            </div>
        </form>
      </div>
      <div class="modal-footer border-top-0 pt-0">
        <button type="button" class="btn btn-light rounded-pill fw-bold" data-bs-dismiss="modal">Hủy</button>
        <button type="button" class="btn btn-primary rounded-pill fw-bold px-4" id="btnConfirmInsertMedia">
            Chèn vào bài viết
        </button>
      </div>
    </div>
  </div>
</div>

<style>
.form-control-custom, .form-select {
    border-radius: 6px !important;
    border: 1px solid var(--outline-variant) !important;
    padding: 10px 14px !important;
    transition: border-color .2s, box-shadow .2s !important;
}
.form-control-custom:focus, .form-select:focus {
    border-color: var(--primary) !important;
    box-shadow: 0 0 0 3px rgba(26,52,100,0.1) !important;
}
.hover-bg-surface:hover { background-color: var(--surface-container-high); }
</style>

<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
    var editor = CKEDITOR.replace('content', {
        height: 500,
        allowedContent: true,
        extraAllowedContent: 'iframe[*]; div[*]; @*',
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

    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'data-theme') {
                applyEditorTheme();
            }
        });
    });
    observer.observe(document.documentElement, { attributes: true });

    editor.on('contentPreview', function(evt) {
        var htmlData = evt.data.dataValue;
        var tempDiv = document.createElement('div');
        tempDiv.innerHTML = htmlData;

        var iframes = tempDiv.querySelectorAll('iframe');
        iframes.forEach(function(iframe) {
            var src = iframe.getAttribute('src');
            if (src && (src.includes('youtube.com') || src.includes('youtu.be'))) {
                var videoId = '';
                if (src.includes('watch?v=')) {
                    var urlParams = new URLSearchParams(src.split('?')[1]);
                    videoId = urlParams.get('v');
                } else if (src.includes('youtu.be/')) {
                    videoId = src.split('youtu.be/')[1].split('?')[0];
                } else if (src.includes('youtube.com/embed/')) {
                    videoId = src.split('youtube.com/embed/')[1].split('?')[0];
                }

                if (videoId) {
                    iframe.setAttribute('src', 'https://www.youtube-nocookie.com/embed/' + videoId + '?rel=0');
                }
            }
        });

        evt.data.dataValue = tempDiv.innerHTML;
    });

    document.getElementById('file_path').addEventListener('blur', function() {
        var url = this.value.trim();
        if (!url) return;
        if (url.includes('youtube.com/embed/')) return;

        var regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i;
        var match = url.match(regExp);
                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Danh mục</label>
                    <select class="form-select form-control-custom shadow-sm" name="category">
                        <option value="tai-lieu" <?= (strtolower(str_replace(' ', '-', $oldCategory)) === 'tai-lieu') ? 'selected' : '' ?>>Tài Liệu</option>
                        <option value="video" <?= (strtolower(str_replace(' ', '-', $oldCategory)) === 'video') ? 'selected' : '' ?>>Video</option>
                        <option value="game" <?= (strtolower(str_replace(' ', '-', $oldCategory)) === 'game') ? 'selected' : '' ?>>Game</option>
                    </select>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch custom-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_internal" name="is_internal" value="1" <?= (!empty($oldInput['is_internal'])) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold text-on-surface" for="is_internal" style="font-size:0.9rem;">
                            Tài liệu Nội bộ
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-3" style="font-size:0.9rem;">Trạng thái</label>
                    <?php
                    $statuses = [
                        'draft' => ['Nháp', 'var(--outline)'], 
                        'pending' => ['Chờ duyệt', '#F49819'], 
                        'published' => ['Chính thức', 'var(--secondary)']
                    ];
                    $curStatus = $oldStatus;
                    ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($statuses as $val => [$lbl, $color]): ?>
                        <label class="d-flex align-items-center gap-3 p-3 rounded-3 cursor-pointer hover-bg-surface"
                               style="border:1.5px solid <?= $curStatus === $val ? $color : 'var(--outline-variant)' ?>;background:<?= $curStatus === $val ? 'rgba(0,0,0,0.03)' : 'transparent' ?>;transition:all .2s;"
                               onclick="document.querySelectorAll('.status-option').forEach(el=>el.style.border='1.5px solid var(--outline-variant)');this.style.border='1.5px solid <?= $color ?>'; var rb = this.querySelector('input[type=radio]'); if(rb) rb.checked=true;">
                            <input type="radio" name="status" value="<?= $val ?>"
                                   <?= $curStatus === $val ? 'checked' : '' ?>
                                   class="form-check-input status-option mt-0" style="border-color:<?= $color ?>;accent-color:<?= $color ?>;">
                            <div class="rounded-circle" style="width:8px;height:8px;background:<?= $color ?>;flex-shrink:0;"></div>
                            <span class="fw-bold" style="font-size:0.9rem;color:<?= $color ?>;"><?= $lbl ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">attach_file</span>
                    Đường dẫn File (Tuỳ chọn)
                </h5>
                
                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Đường dẫn File (Link Drive, Youtube...)</label>
                    <input type="text" class="form-control form-control-custom shadow-sm" id="file_path" name="file_path" 
                           placeholder="VD: https://youtu.be/xxx" value="<?= $oldFilePath ?>">
                    <p class="text-outline fw-medium mt-1 mb-0" style="font-size:0.8rem;">Hệ thống sẽ tự động convert link Youtube.</p>
                </div>

                
        </div>
    </div>

    <!-- Action buttons -->
    <div class="position-sticky bottom-0 p-3 d-flex gap-3 justify-content-end mt-4" style="border-top:1px solid var(--outline-variant); z-index: 1000; background: var(--surface, #ffffff); box-shadow: 0 -4px 15px rgba(0,0,0,0.05); margin-left: -1rem; margin-right: -1rem; border-radius: 8px;">
        <a href="<?= url('admin/documents') ?>"
           class="btn px-4 py-2 fw-bold rounded-pill"
           style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;">
            Hủy bỏ
        </a>
        <button type="submit" id="submitBtn"
                class="btn px-5 py-2 fw-bold rounded-pill text-white"
                style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);border:none;">
            <span id="submitText">
                <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                Lưu Tài Liệu
            </span>
            <span id="submitSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
        </button>
    </div>
</form>


<!-- Modal Chèn Nội Dung CKEditor -->
<div class="modal fade" id="insertMediaModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header border-bottom-0 pb-0">
        <h5 class="modal-title fw-bold" id="insertMediaTitle">Chèn Nội Dung</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="insertMediaForm">
            <input type="hidden" id="insertMediaType" value="">
            
            <div class="mb-3">
                <label class="form-label fw-bold" style="font-size:0.9rem;">Tiêu đề <span class="text-danger">*</span></label>
                <input type="text" class="form-control form-control-custom shadow-sm" id="insertMediaTitleInput" placeholder="Nhập tiêu đề..." required>
            </div>

            <div class="mb-3" id="insertMediaFileGroup">
                <label class="form-label fw-bold" style="font-size:0.9rem;" id="insertMediaFileLabel">Chọn File</label>
                <input type="file" class="form-control form-control-custom shadow-sm" id="insertMediaFileInput">
            </div>

            <div class="mb-3 d-none" id="insertMediaLinkGroup">
                <label class="form-label fw-bold" style="font-size:0.9rem;">Đường dẫn Video Youtube</label>
                <input type="text" class="form-control form-control-custom shadow-sm" id="insertMediaLinkInput" placeholder="https://youtu.be/...">
            </div>
        </form>
      </div>
      <div class="modal-footer border-top-0 pt-0">
        <button type="button" class="btn btn-light rounded-pill fw-bold" data-bs-dismiss="modal">Hủy</button>
        <button type="button" class="btn btn-primary rounded-pill fw-bold px-4" id="btnConfirmInsertMedia">
            Chèn vào bài viết
        </button>
      </div>
    </div>
  </div>
</div>

<style>
.form-control-custom, .form-select {
    border-radius: 6px !important;
    border: 1px solid var(--outline-variant) !important;
    padding: 10px 14px !important;
    transition: border-color .2s, box-shadow .2s !important;
}
.form-control-custom:focus, .form-select:focus {
    border-color: var(--primary) !important;
    box-shadow: 0 0 0 3px rgba(26,52,100,0.1) !important;
}
.hover-bg-surface:hover { background-color: var(--surface-container-high); }
</style>

<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
    var editor = CKEDITOR.replace('content', {
        height: 500,
        allowedContent: true,
        extraAllowedContent: 'iframe[*]; div[*]; @*',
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

    var observer = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.attributeName === 'data-theme') {
                applyEditorTheme();
            }
        });
    });
    observer.observe(document.documentElement, { attributes: true });

    editor.on('contentPreview', function(evt) {
        var htmlData = evt.data.dataValue;
        var tempDiv = document.createElement('div');
        tempDiv.innerHTML = htmlData;

        var iframes = tempDiv.querySelectorAll('iframe');
        iframes.forEach(function(iframe) {
            var src = iframe.getAttribute('src');
            if (src && (src.includes('youtube.com') || src.includes('youtu.be'))) {
                var videoId = '';
                if (src.includes('watch?v=')) {
                    var urlParams = new URLSearchParams(src.split('?')[1]);
                    videoId = urlParams.get('v');
                } else if (src.includes('youtu.be/')) {
                    videoId = src.split('youtu.be/')[1].split('?')[0];
                } else if (src.includes('youtube.com/embed/')) {
                    videoId = src.split('youtube.com/embed/')[1].split('?')[0];
                }

                if (videoId) {
                    iframe.setAttribute('src', 'https://www.youtube-nocookie.com/embed/' + videoId + '?rel=0');
                }
            }
        });

        evt.data.dataValue = tempDiv.innerHTML;
    });

    
    // 2. Các nút chèn nội dung có Title (Sử dụng Modal)
    document.getElementById('btn-add-image')?.addEventListener('click', function() {
        openInsertModal('image', 'Chèn Ảnh', 'image/*');
    });

    document.getElementById('btn-add-youtube')?.addEventListener('click', function() {
        openInsertModal('youtube', 'Chèn Video Youtube', '');
    });

    document.getElementById('btn-add-pdf')?.addEventListener('click', function() {
        openInsertModal('file', 'Chèn File PDF/DOC', '.pdf,.doc,.docx');
    });

    const insertMediaModalEl = document.getElementById('insertMediaModal');
    let insertMediaModal;
    if (insertMediaModalEl) {
        insertMediaModal = new bootstrap.Modal(insertMediaModalEl);
    }

    const insertMediaType = document.getElementById('insertMediaType');
    const insertMediaTitleInput = document.getElementById('insertMediaTitleInput');
    const insertMediaFileGroup = document.getElementById('insertMediaFileGroup');
    const insertMediaFileInput = document.getElementById('insertMediaFileInput');
    const insertMediaLinkGroup = document.getElementById('insertMediaLinkGroup');
    const insertMediaLinkInput = document.getElementById('insertMediaLinkInput');
    const btnConfirmInsertMedia = document.getElementById('btnConfirmInsertMedia');

    function openInsertModal(type, title, accept) {
        if(!insertMediaModal) return;
        document.getElementById('insertMediaTitle').textContent = title;
        insertMediaType.value = type;
        insertMediaTitleInput.value = '';
        insertMediaFileInput.value = '';
        insertMediaLinkInput.value = '';

        if (type === 'youtube') {
            insertMediaFileGroup.classList.add('d-none');
            insertMediaLinkGroup.classList.remove('d-none');
        } else {
            insertMediaFileGroup.classList.remove('d-none');
            insertMediaLinkGroup.classList.add('d-none');
            insertMediaFileInput.setAttribute('accept', accept);
        }
        
        insertMediaModal.show();
    }

    if (btnConfirmInsertMedia) {
        btnConfirmInsertMedia.addEventListener('click', function() {
            const type = insertMediaType.value;
            const title = insertMediaTitleInput.value.trim();
            
            if (!title) {
                alert('Vui lòng nhập tiêu đề!');
                insertMediaTitleInput.focus();
                return;
            }

            if (type === 'youtube') {
                const urlPrompt = insertMediaLinkInput.value.trim();
                if (!urlPrompt) {
                    alert('Vui lòng nhập link Youtube!');
                    insertMediaLinkInput.focus();
                    return;
                }

                let videoId = '';
                const regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i;
                const match = urlPrompt.match(regExp);
                if (match && match[1].length === 11) {
                    videoId = match[1];
                }

                if (videoId) {
                    const videoHtml = '<div style="margin:20px 0; text-align:center;"><h4 style="margin-bottom:10px;">' + title + '</h4>' +
                                    '<div class="video-container" style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; max-width:800px; margin:0 auto;">' +
                                    '<iframe src="https://www.youtube.com/embed/' + videoId + '" style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;" allowfullscreen></iframe>' +
                                    '</div></div><p></p>';
                    editor.insertHtml(videoHtml);
                    insertMediaModal.hide();
                } else {
                    alert('Đường dẫn Youtube không hợp lệ. Vui lòng thử lại!');
                }
            } else {
                const file = insertMediaFileInput.files[0];
                if (!file) {
                    alert('Vui lòng chọn file!');
                    return;
                }
                
                btnConfirmInsertMedia.disabled = true;
                btnConfirmInsertMedia.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Đang tải...';

                let uploadUrl = (type === 'image') ? '<?= url("admin/documents/upload-image") ?>' : '<?= url("admin/documents/upload-file") ?>';
                
                const formData = new FormData();
                formData.append(type === 'image' ? 'image' : 'file', file);
                
                fetch(uploadUrl, {
                    method: 'POST',
                    body: formData
                })
                .then(response => { 
                    if (!response.ok) throw new Error('Server error: ' + response.status);
                    return response.json(); 
                })
                .then(result => {
                    if (result.success && result.url) {
                        let html = '';
                        if (type === 'image') {
                            html = '<div style="margin:20px 0; text-align:center;"><h4 style="margin-bottom:10px;">' + title + '</h4><img src="' + result.url + '" alt="' + title + '" style="max-width:100%; height:auto; display:inline-block;" /></div><p></p>';
                        } else {
                            html = '<div style="margin:15px 0; padding:15px; background:#f0f4f8; border-left:4px solid #1976d2;"><h4 style="margin:0 0 5px 0;">' + title + '</h4><a href="' + result.url + '" target="_blank" style="text-decoration:none; font-weight:bold; color:#1976d2;">📄 Xem / Tải file</a></div><p></p>';
                        }
                        editor.insertHtml(html);
                        insertMediaModal.hide();
                    } else {
                        alert(result.message || 'Không thể tải lên.');
                    }
                })
                .catch(error => {
                    console.error('Upload error:', error);
                    alert('Lỗi tải lên. Vui lòng kiểm tra lại.');
                })
                .finally(() => {
                    btnConfirmInsertMedia.disabled = false;
                    btnConfirmInsertMedia.innerHTML = 'Chèn vào bài viết';
                });
            }
        });
    }


    // Submit handler
    document.getElementById('docForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        const txt = document.getElementById('submitText');
        const spinner = document.getElementById('submitSpinner');
        btn.disabled = true;
        txt.style.opacity = '0.7';
        spinner.classList.remove('d-none');
    });

    function toggleViewMode() {
        if (document.getElementById('mode_content').checked) {
            document.getElementById('section_content').classList.remove('d-none');
            document.getElementById('section_settings').classList.add('d-none');
        } else {
            document.getElementById('section_content').classList.add('d-none');
            document.getElementById('section_settings').classList.remove('d-none');
        }
    }
</script>
