<?php
$oldTitle = htmlspecialchars($old['title'] ?? $document['title'] ?? '', ENT_QUOTES, 'UTF-8');
$oldSummary = htmlspecialchars($old['summary'] ?? $document['summary'] ?? '', ENT_QUOTES, 'UTF-8');
$oldContent = $old['content'] ?? $document['content'] ?? '';
$oldThumbnail = htmlspecialchars($old['thumbnail'] ?? $document['thumbnail'] ?? '', ENT_QUOTES, 'UTF-8');
$oldCategory = $old['category'] ?? $document['category'] ?? 'tai-lieu';
$oldStatus = $old['status'] ?? $document['status'] ?? 'draft';
$oldFilePath = htmlspecialchars($old['file_path'] ?? $document['file_path'] ?? '', ENT_QUOTES, 'UTF-8');
$isViewMode = $isViewMode ?? false;
?>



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

<form action="<?= url('admin/documents/update/' . $document['id']) ?>" method="POST" id="docForm" enctype="multipart/form-data" novalidate>
    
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
                <div>
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Ảnh đại diện</label>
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
                        <input class="form-check-input" type="checkbox" role="switch" id="is_internal" name="is_internal" value="1" <?= (!empty($old['is_internal'])) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-bold text-on-surface" for="is_internal" style="font-size:0.9rem;">
                            Tài liệu Nội bộ
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-3" style="font-size:0.9rem;">Người tạo</label>
                    <?php $oldCreatorType = $old['creator_type'] ?? (empty($document['created_by']) ? 'system' : 'admin'); ?>
                    <div class="d-flex flex-column gap-2">
                        <?php 
                        $creatorOptions = [
                            'system' => ['Hệ thống', 'var(--outline)'],
                            'admin'  => ['Admin', 'var(--primary)']
                        ];
                        foreach ($creatorOptions as $cVal => [$cLbl, $cColor]): ?>
                        <label class="d-flex align-items-center gap-3 p-3 rounded-3 cursor-pointer hover-bg-surface"
                               style="border:1.5px solid <?= $oldCreatorType === $cVal ? $cColor : 'var(--outline-variant)' ?>;background:<?= $oldCreatorType === $cVal ? 'rgba(0,0,0,0.03)' : 'transparent' ?>;transition:all .2s;"
                               onclick="document.querySelectorAll('.creator-option').forEach(el=>el.style.border='1.5px solid var(--outline-variant)');this.style.border='1.5px solid <?= $cColor ?>'; var rb = this.querySelector('input[type=radio]'); if(rb) rb.checked=true;">
                            <input type="radio" name="creator_type" value="<?= $cVal ?>"
                                   <?= $oldCreatorType === $cVal ? 'checked' : '' ?>
                                   class="form-check-input creator-option mt-0" style="border-color:<?= $cColor ?>;accent-color:<?= $cColor ?>;">
                            <div class="rounded-circle" style="width:8px;height:8px;background:<?= $cColor ?>;flex-shrink:0;"></div>
                            <span class="fw-bold" style="font-size:0.9rem;color:<?= $cColor ?>;"><?= $cLbl ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-3" style="font-size:0.9rem;">Trạng thái</label>
                    <?php
                    $statuses = [
                        'draft' => ['Nháp', 'var(--outline)'],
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
        </div>
    </div>

    <!-- Action buttons -->
    <div class="position-sticky bottom-0 p-3 d-flex gap-3 justify-content-end mt-4" style="border-top:1px solid var(--outline-variant); z-index: 1000; background: var(--surface, #ffffff); box-shadow: 0 -4px 15px rgba(0,0,0,0.05); margin-left: -1rem; margin-right: -1rem; border-radius: 8px;">
        <a href="<?= url('admin/documents') ?>"
           class="btn px-4 py-2 fw-bold rounded-pill"
           style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;">
            Hủy bỏ
        </a>
        <?php if (!$isViewMode): ?>
        <button type="submit" id="submitBtn"
                class="btn px-5 py-2 fw-bold rounded-pill text-white"
                style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);border:none;">
            <span id="submitText">
                <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                Lưu Thay Đổi
            </span>
            <span id="submitSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
        </button>
        <?php endif; ?>
    </div>
</form>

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

    document.getElementById('btn-add-image')?.addEventListener('click', function() {
        openInsertModal('image', 'content');
    });

    document.getElementById('btn-add-youtube')?.addEventListener('click', function() {
        openInsertModal('video', 'content');
    });

    document.getElementById('btn-add-pdf')?.addEventListener('click', function() {
        openInsertModal('pdf', 'content');
    });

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
<?php if ($isViewMode): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#docForm input, #docForm select, #docForm textarea, #docForm button:not([data-bs-dismiss])').forEach(function (element) {
        element.disabled = true;
    });
    document.querySelectorAll('#docForm #btn-add-image, #docForm #btn-add-youtube, #docForm #btn-add-pdf, #docForm .btn-group[role="group"]').forEach(function (element) {
        element.style.display = 'none';
    });
    if (typeof editor !== 'undefined') {
        editor.on('instanceReady', function () { editor.setReadOnly(true); });
        if (editor.status === 'ready') editor.setReadOnly(true);
    }
});
</script>
<?php endif; ?>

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

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalEl = document.getElementById('insertMediaModal');
    if (!modalEl) return;
    var insertModal = new bootstrap.Modal(modalEl);

    var currentEditorId = null;
    var currentType = null;

    function openInsertModal(type, editorId) {
        currentType = type;
        currentEditorId = editorId;
        document.getElementById('insertMediaTitleInput').value = '';
        document.getElementById('insertMediaType').value = type;
        document.getElementById('insertMediaFileInput').value = '';
        document.getElementById('insertMediaLinkInput').value = '';

        var fileGroup = document.getElementById('insertMediaFileGroup');
        var linkGroup = document.getElementById('insertMediaLinkGroup');
        var fileLabel = document.getElementById('insertMediaFileLabel');
        var title = document.getElementById('insertMediaTitle');

        if (type === 'image') {
            title.textContent = 'Chèn Hình Ảnh';
            fileLabel.textContent = 'Chọn file ảnh';
            fileGroup.classList.remove('d-none');
            linkGroup.classList.add('d-none');
            document.getElementById('insertMediaFileInput').accept = 'image/*';
        } else if (type === 'video') {
            title.textContent = 'Chèn Video Youtube';
            fileGroup.classList.add('d-none');
            linkGroup.classList.remove('d-none');
        } else if (type === 'pdf') {
            title.textContent = 'Chèn File PDF/DOC';
            fileLabel.textContent = 'Chọn file PDF/DOC';
            fileGroup.classList.remove('d-none');
            linkGroup.classList.add('d-none');
            document.getElementById('insertMediaFileInput').accept = '.pdf,.doc,.docx';
        }

        insertModal.show();
    }

    // Make openInsertModal globally accessible
    window.openInsertModal = openInsertModal;

    document.getElementById('btnConfirmInsertMedia').addEventListener('click', function () {
        var titleVal = document.getElementById('insertMediaTitleInput').value.trim();
        if (!titleVal) {
            document.getElementById('insertMediaTitleInput').focus();
            return;
        }

        var ckEditor = (typeof CKEDITOR !== 'undefined' && currentEditorId) ? CKEDITOR.instances[currentEditorId] : null;
        if (!ckEditor) return;

        if (currentType === 'image') {
            var file = document.getElementById('insertMediaFileInput').files[0];
            if (!file) return;
            var fd = new FormData();
            fd.append('image', file);
            fetch('<?= url("admin/documents/upload-image") ?>', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.url) {
                        ckEditor.insertHtml('<div style="margin:20px 0; text-align:center;"><h4 style="margin-bottom:10px;">' + titleVal + '</h4><img src="' + data.url + '" alt="' + titleVal + '" style="max-width:100%; height:auto; display:inline-block;" /></div><p></p>');
                    } else {
                        alert(data.message || 'Không thể tải ảnh lên.');
                    }
                    insertModal.hide();
                })
                .catch(() => { insertModal.hide(); });
        } else if (currentType === 'video') {
            var link = document.getElementById('insertMediaLinkInput').value.trim();
            if (!link) return;
            var videoId = '';
            var regExp = /(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i;
            var match = link.match(regExp);
            if (match && match[1].length === 11) {
                videoId = match[1];
            }
            if (videoId) {
                var videoHtml = '<div style="margin:20px 0; text-align:center;"><h4 style="margin-bottom:10px;">' + titleVal + '</h4>' +
                    '<div class="video-container" style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; max-width:800px; margin:0 auto;">' +
                    '<iframe src="https://www.youtube.com/embed/' + videoId + '" style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;" allowfullscreen></iframe>' +
                    '</div></div><p></p>';
                ckEditor.insertHtml(videoHtml);
                insertModal.hide();
            } else {
                alert('Đường dẫn Youtube không hợp lệ. Vui lòng thử lại!');
            }
        } else if (currentType === 'pdf') {
            var pdfFile = document.getElementById('insertMediaFileInput').files[0];
            if (!pdfFile) return;
            var fd2 = new FormData();
            fd2.append('file', pdfFile);
            fetch('<?= url("admin/documents/upload-file") ?>', { method: 'POST', body: fd2 })
                .then(r => r.json())
                .then(data => {
                    if (data.success && data.url) {
                        ckEditor.insertHtml('<div style="margin:15px 0; padding:15px; background:#f0f4f8; border-left:4px solid #1976d2;"><h4 style="margin:0 0 5px 0;">' + titleVal + '</h4><a href="' + data.url + '" target="_blank" style="text-decoration:none; font-weight:bold; color:#1976d2;">📄 Xem / Tải file</a></div><p></p>');
                    } else {
                        alert(data.message || 'Không thể tải file lên.');
                    }
                    insertModal.hide();
                })
                .catch(() => { insertModal.hide(); });
        }
    });
});
</script>
<!--
< ? p h p   i f   ( i s s e t ( \ [ ' v i e w ' ] )   & &   \ [ ' v i e w ' ]   = =   1 ) :   ? > 
 < s c r i p t > 
 d o c u m e n t . a d d E v e n t L i s t e n e r ( ' D O M C o n t e n t L o a d e d ' ,   f u n c t i o n ( )   { 
         c o n s t   i n p u t s   =   d o c u m e n t . q u e r y S e l e c t o r A l l ( ' i n p u t ,   s e l e c t ,   t e x t a r e a ,   b u t t o n : n o t ( [ d a t a - b s - d i s m i s s ] ) ' ) ; 
         i n p u t s . f o r E a c h ( i   = >   i . d i s a b l e d   =   t r u e ) ; 
         i f   ( t y p e o f   C K E D I T O R   ! = =   ' u n d e f i n e d ' )   { 
                 C K E D I T O R . o n ( ' i n s t a n c e R e a d y ' ,   f u n c t i o n   ( e v )   { 
                         e v . e d i t o r . s e t R e a d O n l y ( t r u e ) ; 
                 } ) ; 
         } 
 } ) ; 
 < / s c r i p t > 
 < ? p h p   e n d i f ;   ? > 
 
 