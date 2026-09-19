<?php
/**
 * views/admin/courses/create.php
 * Dùng chung cho cả tạo mới và chỉnh sửa.
 * Khi sửa: $course có giá trị, $old = $course.
 * Khi tạo: $course = null, $old = [] hoặc giá trị cũ khi có lỗi.
 */
$isEdit   = isset($course) && !empty($course);
$old      = $old ?? ($course ?? []);
$errors   = $errors ?? [];
$isViewMode = $isViewMode ?? false;


$formAction = $isEdit
    ? url('admin/courses/edit/' . ($course['id'] ?? ''))
    : url('admin/courses/create');
?>



<form action="<?= $formAction ?>" method="POST" id="courseForm" enctype="multipart/form-data" novalidate>
<?= csrfField() ?>

    <div class="row g-4">

        <!-- CỘT TRÁI: Thông tin chính -->
        <div class="col-12 col-lg-8">
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">menu_book</span>
                    Thông tin khóa học
                </h5>

                <!-- Tên khóa học -->
                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                        Tên khóa học <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="name"
                           class="form-control form-control-custom shadow-sm <?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                           placeholder="VD: Tiếng Anh giao tiếp B2"
                           value="<?= e($old['name'] ?? '') ?>"
                           required>
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?= e($errors['name']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Mô tả -->
                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Mô tả khóa học</label>
                                        <textarea name="description" id="descriptionEditor" rows="4"
                              class="form-control form-control-custom shadow-sm"
                              placeholder="Mô tả nội dung, mục tiêu và đối tượng học viên..."><?= htmlspecialchars($old['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                </div>

                <!-- Điểm đầu vào + Điểm mục tiêu -->
                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                            Điểm đầu vào
                        </label>
                        <input type="number" step="0.5" min="0" max="1000" name="entry_score"
                               class="form-control form-control-custom shadow-sm"
                               placeholder="VD: 4.5"
                               value="<?= e($old['entry_score'] ?? '') ?>">
                    </div>

                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                            Điểm mục tiêu
                        </label>
                        <input type="number" step="0.5" min="0" max="1000" name="target_score"
                               class="form-control form-control-custom shadow-sm"
                               placeholder="VD: 6.0"
                               value="<?= e($old['target_score'] ?? '') ?>">
                    </div>
                </div>

                <!-- Số buổi học -->
                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Số buổi học</label>
                    <div class="input-group">
                        <input type="number" name="duration" min="0"
                               class="form-control form-control-custom shadow-sm <?= isset($errors['duration']) ? 'is-invalid' : '' ?>"
                               placeholder="VD: 24"
                               value="<?= e($old['duration'] ?? '') ?>">
                        <span class="input-group-text" style="background:var(--surface-container-high);border-color:var(--outline-variant);font-size:0.85rem;">buổi</span>
                    </div>
                    <?php if (isset($errors['duration'])): ?>
                        <div class="invalid-feedback d-block"><?= e($errors['duration']) ?></div>
                    <?php endif; ?>
                </div>


            </div>
        </div>

        <!-- CỘT PHẢI: Cài đặt -->
        <div class="col-12 col-lg-4">

            <!-- Trạng thái -->
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">toggle_on</span>
                    Trạng thái
                </h5>
                <?php
                $statuses = ['draft' => ['Nháp', 'var(--outline)'], 'active' => ['Đang mở', 'var(--secondary)'], 'inactive' => ['Tạm đóng', 'var(--error)']];
                $curStatus = $old['status'] ?? 'draft';
                ?>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($statuses as $val => [$lbl, $color]): ?>
                    <label class="d-flex align-items-center gap-3 p-3 rounded-3 cursor-pointer"
                           style="border:1.5px solid <?= $curStatus === $val ? $color : 'var(--outline-variant)' ?>;background:<?= $curStatus === $val ? 'rgba(0,0,0,0.03)' : 'transparent' ?>;cursor:pointer;transition:all .2s;"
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

            <!-- Ảnh đại diện khóa học -->
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-3 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">image</span>
                    Ảnh đại diện
                </h5>

                <!-- Hidden inputs để truyền giá trị ảnh -->
                <input type="hidden" name="thumbnail_preset" id="courseThumbnailPreset" value="<?= e($old['thumbnail'] ?? '') ?>">
                <input type="file" name="thumbnail_file" id="courseThumbnailFile" accept="image/jpeg,image/png,image/gif,image/webp" class="d-none">

                <!-- Preview thumbnail -->
                <?php
                $thumbSrc = !empty($old['thumbnail']) ? get_image($old['thumbnail']) : default_course_image();
                ?>
                <div class="rounded-3 overflow-hidden mb-3" style="height: 160px; background: var(--surface-container-high);">
                    <img id="courseThumbnailPreview" src="<?= $thumbSrc ?>" alt="Ảnh khóa học"
                         class="w-100 h-100 object-fit-cover"
                         style="display: block;">
                </div>

                <!-- Buttons -->
                <?php if (!($isViewMode ?? false)): ?>
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 fw-bold"
                            onclick="ImagePicker.open({
                                category: 'courses',
                                lockCategory: true,
                                targetPresetInput: '#courseThumbnailPreset',
                                targetFileInput: '#courseThumbnailFile',
                                targetPreview: '#courseThumbnailPreview',
                                onSelect: function(item) {
                                    document.getElementById('courseThumbnailPreview').src = item.url;
                                }
                            })">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">photo_library</span>
                        Chọn ảnh
                    </button>
                    <?php if (!empty($old['thumbnail'])): ?>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold px-3"
                            onclick="ImagePicker.clear('#courseThumbnailPreview','#courseThumbnailPreset','#courseThumbnailFile','<?= default_course_image() ?>')"
                            title="Xóa ảnh, trở về mặc định">
                        <span class="material-symbols-outlined fs-6">delete</span>
                    </button>
                    <?php endif; ?>
                </div>
                <p class="text-outline fw-medium mt-2 mb-0" style="font-size: 0.78rem;">
                    Chọn ảnh từ thư viện hệ thống hoặc tải lên từ máy tính. Khuyến nghị tỷ lệ 16:9.
                </p>
                <?php endif; ?>
            </div>

            

            <!-- Học phí -->
            <div class="card-custom p-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">payments</span>
                    Học phí
                </h5>
                <div class="input-group">
                    <input type="number" name="price" min="0" step="50000"
                           class="form-control form-control-custom shadow-sm <?= isset($errors['price']) ? 'is-invalid' : '' ?>"
                           placeholder="0"
                           value="<?= e($old['price'] ?? '0') ?>">
                    <span class="input-group-text" style="background:var(--surface-container-high);border-color:var(--outline-variant);font-size:0.85rem;">VNĐ</span>
                </div>
                <?php if (isset($errors['price'])): ?>
                    <div class="text-danger mt-1" style="font-size:0.82rem;"><?= e($errors['price']) ?></div>
                <?php endif; ?>
                <p class="text-outline fw-medium mt-2 mb-0" style="font-size:0.8rem;">Nhập 0 nếu miễn phí.</p>
            </div>
        </div>
    </div>

    <!-- Action buttons -->
    <div class="position-sticky bottom-0 p-3 d-flex gap-3 justify-content-end mt-4" style="border-top:1px solid var(--outline-variant); z-index: 1000; background: var(--surface, #ffffff); box-shadow: 0 -4px 15px rgba(0,0,0,0.05); margin-left: -1rem; margin-right: -1rem; border-radius: 8px;">
        <a href="<?= url('admin/courses') ?>"
           class="btn px-4 py-2 fw-bold rounded-pill"
           style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;">
            Hủy bỏ
        </a>
        <?php if (!$isViewMode): ?>
        <button type="submit" id="submitBtn"
                class="btn px-5 py-2 fw-bold rounded-pill text-white"
                style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);border:none;">
            <span id="submitText">
                <span class="material-symbols-outlined fs-6 align-middle me-1"><?= $isEdit ? 'save' : 'add_circle' ?></span>
                <?= $isEdit ? 'Lưu thay đổi' : 'Tạo khóa học' ?>
            </span>
            <span id="submitSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
        </button>
        <?php endif; ?>
    </div>

</form>

<?php if ($isViewMode): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('#courseForm input, #courseForm select, #courseForm textarea, #courseForm button:not([data-bs-dismiss])').forEach(function (element) {
        element.disabled = true;
    });
    if (typeof editor !== 'undefined') {
        editor.on('instanceReady', function () { editor.setReadOnly(true); });
        if (editor.status === 'ready') editor.setReadOnly(true);
    }
});
</script>
<?php endif; ?>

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
.form-control-custom.is-invalid { border-color: #dc3545 !important; }
.hover-bg-surface:hover { background-color: rgba(231,234,216,0.5); }
</style>

<script>
document.getElementById('courseForm').addEventListener('submit', function () {
    const btn     = document.getElementById('submitBtn');
    const txt     = document.getElementById('submitText');
    const spinner = document.getElementById('submitSpinner');
    btn.disabled  = true;
    txt.style.opacity = '0.7';
    spinner.classList.remove('d-none');
});


</script>
<script src="https://cdn.ckeditor.com/4.22.1/full/ckeditor.js"></script>
<script>
    var editor = CKEDITOR.replace('descriptionEditor', {
        height: 500,
        allowedContent: true,
        versionCheck: false,
        toolbarLocation: 'top',
        entities: false,
        basicEntities: false,
        entities_latin: false,
        entities_greek: false,
        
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
    
    document.addEventListener('themeChanged', applyEditorTheme);
    editor.on('instanceReady', applyEditorTheme);
</script>