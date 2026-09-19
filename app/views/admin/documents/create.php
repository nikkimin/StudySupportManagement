<?php
$oldTitle = htmlspecialchars($old['title'] ?? '', ENT_QUOTES, 'UTF-8');
$oldSummary = htmlspecialchars($old['summary'] ?? '', ENT_QUOTES, 'UTF-8');
$oldContent = $old['content'] ?? '';
$oldThumbnail = htmlspecialchars($old['thumbnail'] ?? '', ENT_QUOTES, 'UTF-8');
$oldCategory = $old['category'] ?? 'tai-lieu';
$oldStatus = $old['status'] ?? 'draft';
$oldFilePath = htmlspecialchars($old['file_path'] ?? '', ENT_QUOTES, 'UTF-8');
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

<form action="<?= url('admin/documents/store') ?>" method="POST" id="docForm" enctype="multipart/form-data" novalidate>
    <?= csrfField() ?>
    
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
                        Danh mục <span class="text-danger">*</span>
                    </label>
                    <select class="form-select form-control-custom shadow-sm" name="category" id="docCategorySelect" onchange="handleCategoryChange()">
                        <option value="tai-lieu" <?= ($oldCategory === 'tai-lieu') ? 'selected' : '' ?>>Tài Liệu</option>
                        <option value="bieu-mau" <?= ($oldCategory === 'bieu-mau') ? 'selected' : '' ?>>Biểu Mẫu</option>
                        <optgroup label="Bộ đề tự luyện mô phỏng">
                            <option value="bo-de-r" <?= ($oldCategory === 'bo-de-r') ? 'selected' : '' ?>>Reading (R)</option>
                            <option value="bo-de-l" <?= ($oldCategory === 'bo-de-l') ? 'selected' : '' ?>>Listening (L)</option>
                            <option value="bo-de-w" <?= ($oldCategory === 'bo-de-w') ? 'selected' : '' ?>>Writing (W)</option>
                            <option value="bo-de-s" <?= ($oldCategory === 'bo-de-s') ? 'selected' : '' ?>>Speaking (S)</option>
                        </optgroup>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                        Tiêu đề tài liệu <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="title"
                           class="form-control form-control-custom shadow-sm"
                           placeholder="Nhập tiêu đề tài liệu học tập..."
                           value="<?= $oldTitle ?>" required>
                </div>

                <div class="mb-4" id="summaryFieldBlock">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Mô tả ngắn / Tóm tắt</label>
                    <textarea name="summary" rows="3"
                              class="form-control form-control-custom shadow-sm"
                              placeholder="Mô tả ngắn gọn về tài liệu này..."><?= $oldSummary ?></textarea>
                </div>

                <?php if (!empty($quizzes)): ?>
                <div class="mb-4 d-none" id="quizSyncBlock">
                    <div class="card p-3 rounded-4 border border-primary border-opacity-25" style="background:linear-gradient(135deg, rgba(13,110,253,0.04), rgba(13,110,253,0.09));">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined text-primary fs-3">sync</span>
                            <div>
                                <h6 class="fw-bold text-primary mb-0">Đồng bộ đề mô phỏng</h6>
                                <small class="text-muted">Chọn đề thi để tự động nạp dữ liệu vào tài liệu.</small>
                            </div>
                        </div>
                        <div class="row g-2">
                            <div class="col-12 col-md-8">
                                <select id="quickSyncQuizSelect" class="form-select form-control-custom">
                                    <option value="">-- Chọn đề để đồng bộ --</option>
                                    <?php foreach ($quizzes as $q): ?>
                                        <option value="<?= (int)$q['id'] ?>" <?= (!empty($old['quiz_id']) && (int)$old['quiz_id'] === (int)$q['id']) ? 'selected' : '' ?>>
                                            [#<?= (int)$q['id'] ?>] [<?= strtoupper(e($q['skill_type'] ?? 'R')) ?>] <?= e($q['title']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <button type="button" class="btn btn-primary rounded-pill w-100 fw-bold" id="btnQuickSyncQuiz" onclick="applyQuizSync(this)">
                                    <span class="material-symbols-outlined fs-5 align-middle">sync</span> Chọn đề để đồng bộ
                                </button>
                            </div>
                        </div>
                        <div id="quickSyncQuizAlert" class="mt-2 small d-none"></div>
                    </div>
                </div>
                <?php endif; ?>

                <input type="hidden" name="quiz_id" id="selectedQuizId" value="<?= (int)($old['quiz_id'] ?? 0) ?>">
                <!-- Editor Nội dung chi tiết (Hiển thị khi danh mục là Tài liệu, Biểu mẫu,...) -->
                <div class="mb-4" id="editorContentBlock" style="<?= in_array($oldCategory, ['bo-de-r', 'bo-de-l', 'bo-de-w'], true) ? 'display:none;' : '' ?>">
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

                <!-- Cấu hình tài liệu Speaking -->
                <div class="card p-4 mb-4 rounded-4 shadow-sm <?= in_array($oldCategory, ['bo-de-r', 'bo-de-l', 'bo-de-w'], true) ? '' : 'd-none' ?>" id="practiceSettingsCard" style="border: 1.5px solid rgba(244,152,25,0.4); background: #fffcf8;">
                    <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2" style="color: #b45309;">
                            <span class="material-symbols-outlined text-warning fs-3">timer</span>
                            Cấu hình Bộ Đề Tự Luyện Mô Phỏng
                        </h5>
                        <span class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold" style="font-size:0.75rem;">
                            <i class="fas fa-bolt me-1"></i>Thay thế trình soạn thảo văn bản
                        </span>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small mb-1">Thời gian làm bài (Phút)</label>
                            <input type="number" name="duration_minutes" class="form-control form-control-custom" min="0" max="300" placeholder="VD: 60" value="<?= e($old['duration_minutes'] ?? 0) ?>">
                            <small class="text-muted">Nhập 0 nếu không giới hạn thời gian.</small>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small mb-1">Tổng số câu hỏi</label>
                            <input type="number" name="total_questions" class="form-control form-control-custom" min="0" max="100" placeholder="VD: 40" value="<?= e($old['total_questions'] ?? 0) ?>">
                            <small class="text-muted">Áp dụng cho Reading / Listening.</small>
                        </div>
                    </div>

                    <div class="mb-3 d-none" id="audioConfigGroup">
                        <label class="form-label fw-bold small mb-1">File Audio Nghe</label>
                        <input type="file" name="audio_file" class="form-control form-control-custom mb-2" accept="audio/*">
                        <input type="text" name="audio_url" class="form-control form-control-custom" placeholder="Hoặc dán URL Audio trực tiếp (VD: uploads/... hoặc https://...)" value="<?= e($old['audio_url'] ?? '') ?>">
                    </div>

                    <div class="mb-3 d-none" id="answerKeysConfigGroup">
                        <label class="form-label fw-bold small mb-1">Đáp án chấm điểm tự động</label>
                        <textarea name="answer_keys" rows="5" class="form-control form-control-custom" placeholder="Nhập đáp án từng dòng theo mẫu:
1. A
2. B
3. TRUE / FALSE / NOT GIVEN
4. 150 / one hundred and fifty
hoặc dạng JSON: {&quot;1&quot;:&quot;A&quot;, &quot;2&quot;:&quot;B&quot;}"><?= e($old['answer_keys'] ?? '') ?></textarea>
                        <small class="text-muted">Áp dụng cho Reading / Listening.</small>
                    </div>

                    <div class="mb-3 d-none" id="writingGuideConfigGroup">
                        <label class="form-label fw-bold small mb-1">Gợi ý & Bài viết mẫu (Band 8.0+)</label>
                        <textarea name="writing_guide" rows="6" class="form-control form-control-custom" placeholder="Nhập dàn ý phân tích đề, các cấu trúc câu đắt giá, tiêu chí chấm và bài viết mẫu hoàn chỉnh..."><?= e($old['writing_guide'] ?? '') ?></textarea>
                        <small class="text-success"><i class="fas fa-info-circle me-1"></i>Bài tự luyện Writing không chấm điểm; học viên xem được gợi ý sau khi nộp bài.</small>
                    </div>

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
                    
                    <input type="hidden" name="thumbnail" id="docThumbnailPreset" value="<?= $oldThumbnail ?>">
                    <input type="file" class="d-none" id="docThumbnailFile" name="thumbnail_file" accept="image/*">

                    <?php
                    $docThumbSrc = !empty($oldThumbnail) ? get_image($oldThumbnail, 'default_images/document-default.jpg') : default_document_image();
                    ?>
                    <div class="rounded-3 overflow-hidden mb-3 border position-relative d-flex align-items-center justify-content-center" style="height: 180px; background: #f8fafc;">
                        <img id="docThumbnailPreview" src="<?= $docThumbSrc ?>" alt="Ảnh tài liệu"
                             class="w-100 h-100 object-fit-contain" style="display: block;">
                        <a href="<?= $docThumbSrc ?>" target="_blank" id="docThumbnailZoom" class="btn btn-sm btn-light position-absolute bottom-0 end-0 m-2 rounded-circle shadow-sm p-1 d-flex align-items-center justify-content-center" title="Xem ảnh gốc" style="width: 28px; height: 28px;">
                            <span class="material-symbols-outlined" style="font-size: 1rem;">zoom_in</span>
                        </a>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 fw-bold"
                                onclick="ImagePicker.open({
                                    category: 'documents',
                                    allowedCategories: ['documents', 'work_sheet_image'],
                                    targetPresetInput: '#docThumbnailPreset',
                                    targetFileInput: '#docThumbnailFile',
                                    targetPreview: '#docThumbnailPreview',
                                    onSelect: function(item) {
                                        document.getElementById('docThumbnailPreview').src = item.url;
                                        const zoom = document.getElementById('docThumbnailZoom');
                                        if (zoom) zoom.href = item.url;
                                    }
                                })">
                            <span class="material-symbols-outlined fs-6 align-middle me-1">photo_library</span>
                            Chọn từ thư viện / Tải lên
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold px-3"
                                onclick="ImagePicker.clear('#docThumbnailPreview','#docThumbnailPreset','#docThumbnailFile','<?= default_document_image() ?>'); const z = document.getElementById('docThumbnailZoom'); if (z) z.href = '<?= default_document_image() ?>';"
                                title="Xóa ảnh, trở về mặc định">
                            <span class="material-symbols-outlined fs-6">delete</span>
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-custom p-4 mb-4" id="fileAttachmentCard">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">attach_file</span>
                    File tài liệu / Đề thi đính kèm
                </h5>
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Tải lên File đề thi (PDF / DOC / ZIP)</label>
                    <input type="file" class="form-control form-control-custom shadow-sm" name="attachment_file" accept=".pdf,.doc,.docx,.zip,.rar">
                </div>
                <div>
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Hoặc Đường dẫn URL file bên ngoài</label>
                    <input type="text" class="form-control form-control-custom shadow-sm" name="file_path" placeholder="https://... hoặc uploads/..." value="<?= $oldFilePath ?>">
                </div>
            </div>

            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">visibility</span>
                    Loại tài liệu & Đối tượng xem
                </h5>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Loại tài liệu (Đối tượng xem) <span class="text-danger">*</span></label>
                    <?php 
                        $curAccessType = $old['access_type'] ?? (!empty($old['is_internal']) ? 'internal' : 'public');
                        $accessOptions = [
                            'public'   => ['Công khai', 'Tất cả mọi người và khách vãng lai đều xem/làm bài được', '#10b981'],
                            'student'  => ['Học viên', 'Chỉ học viên đã đăng nhập tài khoản trung tâm', '#0284c7'],
                            'internal' => ['Nội bộ', 'Chỉ giáo viên và nhân sự nội bộ trung tâm', '#64748b']
                        ];
                    ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($accessOptions as $aKey => [$aLabel, $aDesc, $aColor]): ?>
                            <label class="d-flex align-items-start gap-3 p-3 rounded-3 cursor-pointer hover-bg-surface"
                                   style="border:1.5px solid <?= $curAccessType === $aKey ? $aColor : 'var(--outline-variant)' ?>; background:<?= $curAccessType === $aKey ? 'rgba(0,0,0,0.02)' : 'transparent' ?>; transition: all .2s;"
                                   onclick="document.querySelectorAll('.access-option-card').forEach(el=>el.style.border='1.5px solid var(--outline-variant)'); this.style.border='1.5px solid <?= $aColor ?>'; var rb = this.querySelector('input[type=radio]'); if(rb) rb.checked=true;">
                                <input type="radio" name="access_type" value="<?= $aKey ?>" <?= $curAccessType === $aKey ? 'checked' : '' ?> class="form-check-input access-option-card mt-1" style="border-color:<?= $aColor ?>; accent-color:<?= $aColor ?>;">
                                <div>
                                    <div class="fw-bold" style="font-size:0.9rem; color:<?= $aColor ?>;"><?= $aLabel ?></div>
                                    <div class="text-muted small"><?= $aDesc ?></div>
                                </div>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-3" style="font-size:0.9rem;">Người tạo</label>
                    <?php $oldCreatorType = $old['creator_type'] ?? 'system'; ?>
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

    handleCategoryChange();

    const docForm = document.getElementById('docForm');
    if (docForm) {
        docForm.addEventListener('submit', function() {
            var catEl = document.getElementById('docCategorySelect');
            if (catEl && catEl.value === 'bo-de-s') {
                var spk = document.getElementById('speaking_guide_input');
                var contentEl = document.getElementById('content');
                if (spk && contentEl) {
                    contentEl.value = spk.value;
                    if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances['content']) {
                        CKEDITOR.instances['content'].setData(spk.value);
                    }
                }
            }
        });
    }
});

function handleCategoryChange() {
    var catEl = document.getElementById('docCategorySelect');
    if (!catEl) return;
    var cat = catEl.value;
    var editorBlock = document.getElementById('editorContentBlock');
    var summaryBlock = document.getElementById('summaryFieldBlock');
    var fileAttachmentCard = document.getElementById('fileAttachmentCard');
    var quizSyncBlock = document.getElementById('quizSyncBlock');
    var practiceCard = document.getElementById('practiceSettingsCard');
    var audioGroup = document.getElementById('audioConfigGroup');
    var answersGroup = document.getElementById('answerKeysConfigGroup');
    var writingGroup = document.getElementById('writingGuideConfigGroup');
    var isSimulation = ['bo-de-r', 'bo-de-l', 'bo-de-w'].indexOf(cat) !== -1;
    var isQuizSimulation = ['bo-de-r', 'bo-de-l', 'bo-de-w'].indexOf(cat) !== -1;

    if (isSimulation) {
        if (editorBlock) editorBlock.style.display = 'none';
        if (practiceCard) practiceCard.classList.remove('d-none');
    } else {
        if (editorBlock) editorBlock.style.display = '';
        if (practiceCard) practiceCard.classList.add('d-none');
    }

    if (summaryBlock) summaryBlock.classList.toggle('d-none', isQuizSimulation);
    if (fileAttachmentCard) fileAttachmentCard.classList.toggle('d-none', isQuizSimulation);
    if (quizSyncBlock) quizSyncBlock.classList.toggle('d-none', !isQuizSimulation);
    if (audioGroup) audioGroup.classList.toggle('d-none', cat !== 'bo-de-l');
    if (answersGroup) answersGroup.classList.toggle('d-none', !['bo-de-r', 'bo-de-l'].includes(cat));
    if (writingGroup) writingGroup.classList.toggle('d-none', cat !== 'bo-de-w');

    if (speakingGroup) speakingGroup.classList.add('d-none');
}

function applyQuizSync(btn) {
    var select = document.getElementById('quickSyncQuizSelect');
    var alertBox = document.getElementById('quickSyncQuizAlert');
    var quizId = select ? select.value : '';

    if (!quizId) {
        if (alertBox) {
            alertBox.className = 'mt-2 small alert alert-warning py-1 px-2';
            alertBox.textContent = 'Vui lòng chọn một bài tập / đề kiểm tra từ danh sách.';
            alertBox.classList.remove('d-none');
        }
        return;
    }

    var originalText = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang nạp...';

    fetch('<?= url("admin/quizzes/api-info/") ?>' + quizId, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(function (response) { return response.json(); })
    .then(function (data) {
        btn.disabled = false;
        btn.innerHTML = originalText;

        if (!data.success || !data.quiz) {
            if (alertBox) {
                alertBox.className = 'mt-2 small alert alert-danger py-1 px-2';
                alertBox.textContent = data.message || 'Không thể lấy thông tin bài kiểm tra.';
                alertBox.classList.remove('d-none');
            }
            return;
        }

        var quiz = data.quiz;
        var titleInput = document.querySelector('input[name="title"]');
        if (titleInput) titleInput.value = quiz.title;

        var categorySelect = document.getElementById('docCategorySelect');
        if (categorySelect) {
            categorySelect.value = quiz.doc_category;
        }

        var fieldValues = {
            quiz_id: quiz.id,
            duration_minutes: quiz.duration_minutes || 60,
            total_questions: quiz.total_questions || 0,
            audio_url: quiz.audio_url || '',
            answer_keys: quiz.answer_keys_text || ''
        };
        Object.keys(fieldValues).forEach(function (name) {
            var field = document.querySelector('[name="' + name + '"]');
            if (field) field.value = fieldValues[name];
        });

        var filePathInput = document.querySelector('input[name="file_path"]');
        if (filePathInput) filePathInput.value = quiz.pdf_url || '';

        handleCategoryChange();
        if (alertBox) {
            alertBox.className = 'mt-2 small alert alert-success py-1 px-2';
            alertBox.innerHTML = '<i class="fas fa-check-circle me-1"></i> Đã nạp đề <strong>' + quiz.title + '</strong> vào form.';
            alertBox.classList.remove('d-none');
        }
    })
    .catch(function (error) {
        btn.disabled = false;
        btn.innerHTML = originalText;
        if (alertBox) {
            alertBox.className = 'mt-2 small alert alert-danger py-1 px-2';
            alertBox.textContent = 'Đã xảy ra lỗi khi kết nối server: ' + error.message;
            alertBox.classList.remove('d-none');
        }
    });
}

</script>
