<?php
$oldTitle = htmlspecialchars($old['title'] ?? $document['title'] ?? '', ENT_QUOTES, 'UTF-8');
$oldSummary = htmlspecialchars($old['summary'] ?? $document['summary'] ?? '', ENT_QUOTES, 'UTF-8');
$oldContent = $old['content'] ?? $document['content'] ?? '';
$oldThumbnail = htmlspecialchars($old['thumbnail'] ?? $document['thumbnail'] ?? '', ENT_QUOTES, 'UTF-8');
$oldCategory = $old['category'] ?? $document['category'] ?? 'tai-lieu';
$oldStatus = $old['status'] ?? $document['status'] ?? 'draft';
$oldFilePath = htmlspecialchars($old['file_path'] ?? $document['file_path'] ?? '', ENT_QUOTES, 'UTF-8');
?>

<!-- Header -->
<div class="mb-4">
    <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:2rem;letter-spacing:-0.5px;">Chỉnh sửa Tài Liệu</h2>
    <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.95rem;">Cập nhật thông tin tài liệu, video học tập.</p>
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

<form action="<?= url('teacher/documents/update/' . $document['id']) ?>" method="POST" id="docForm" enctype="multipart/form-data" novalidate>
    <!-- Quick Sync Banner -->
    <?php if (!empty($quizzes)): ?>
    <div class="mb-4">
        <div class="card p-3 rounded-4 shadow-sm border border-primary border-opacity-25" style="background: linear-gradient(135deg, rgba(13,110,253,0.04) 0%, rgba(13,110,253,0.09) 100%);">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary fs-3">bolt</span>
                    <div>
                        <h6 class="fw-bold text-primary mb-0">Đồng bộ / Nạp dữ liệu từ Bài tập & Đề kiểm tra</h6>
                        <small class="text-muted">Lấy dữ liệu từ đề thi đã chọn để cập nhật lại tiêu đề, file PDF, file audio, thời gian, số câu & đáp án.</small>
                    </div>
                </div>
            </div>
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-8">
                    <select id="quickSyncQuizSelect" class="form-select form-control-custom">
                        <option value="">-- Chọn bài kiểm tra để đồng bộ dữ liệu --</option>
                        <?php foreach ($quizzes as $q): ?>
                            <option value="<?= $q['id'] ?>" <?= (!empty($old['quiz_id']) && (int)$old['quiz_id'] === (int)$q['id']) ? 'selected' : '' ?>>
                                [#<?= $q['id'] ?>] [<?= strtoupper(e($q['skill_type'] ?? 'R')) ?>] <?= e($q['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <button type="button" class="btn btn-primary rounded-pill w-100 fw-bold d-flex align-items-center justify-content-center gap-1 shadow-sm" id="btnQuickSyncQuiz" onclick="applyQuizSync(this)">
                        <span class="material-symbols-outlined fs-5">sync</span> Đồng bộ vào Form
                    </button>
                </div>
            </div>
            <div id="quickSyncQuizAlert" class="mt-2 small d-none"></div>
        </div>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- CỘT TRÁI: Nội dung chính -->
        <div class="col-12 col-lg-8">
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
                            <button type="button" id="btn-upload-outside" class="btn btn-outline-primary btn-sm fw-bold">
                                <i class="fas fa-images me-1"></i> + Ảnh
                            </button>
                            <button type="button" id="btn-add-youtube" class="btn btn-outline-danger btn-sm fw-bold">
                                <i class="fab fa-youtube me-1"></i> + Video Youtube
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
        <div class="col-12 col-lg-4">
            
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">category</span>
                    Phân loại
                </h5>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Danh mục <span class="text-danger">*</span></label>
                    <select class="form-select form-control-custom shadow-sm" name="category" id="docCategorySelect" onchange="handleCategoryChange()">
                        <option value="tai-lieu" <?= ($oldCategory === 'tai-lieu') ? 'selected' : '' ?>>Tài Liệu</option>
                        <option value="bieu-mau" <?= ($oldCategory === 'bieu-mau') ? 'selected' : '' ?>>Biểu Mẫu</option>
                        <optgroup label="Bộ đề tự luyện mô phỏng">
                            <option value="bo-de-r" <?= ($oldCategory === 'bo-de-r') ? 'selected' : '' ?>>Reading (R)</option>
                            <option value="bo-de-l" <?= ($oldCategory === 'bo-de-l') ? 'selected' : '' ?>>Listening (L)</option>
                            <option value="bo-de-w" <?= ($oldCategory === 'bo-de-w') ? 'selected' : '' ?>>Writing (W)</option>
                            <option value="bo-de-s" <?= ($oldCategory === 'bo-de-s') ? 'selected' : '' ?>>Speaking (S)</option>
                        </optgroup>
                        <optgroup label="Khác (Legacy)">
                            <option value="video" <?= ($oldCategory === 'video') ? 'selected' : '' ?>>Video</option>
                            <option value="game" <?= ($oldCategory === 'game') ? 'selected' : '' ?>>Game</option>
                        </optgroup>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Loại tài liệu (Đối tượng xem) <span class="text-danger">*</span></label>
                    <?php 
                        $curAccessType = $old['access_type'] ?? $document['access_type'] ?? (!empty($old['is_internal'] ?? $document['is_internal']) ? 'internal' : 'public');
                        $accessOptions = [
                            'public'   => ['Công khai', 'Tất cả mọi người và khách vãng lai', '#10b981'],
                            'student'  => ['Học viên', 'Chỉ học viên đã đăng nhập tài khoản', '#0284c7'],
                            'internal' => ['Nội bộ', 'Chỉ giáo viên và nhân sự nội bộ trung tâm', '#64748b']
                        ];
                    ?>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($accessOptions as $aKey => [$aLabel, $aDesc, $aColor]): ?>
                            <label class="d-flex align-items-start gap-2 p-2 rounded-3 cursor-pointer hover-bg-surface"
                                   style="border:1.5px solid <?= $curAccessType === $aKey ? $aColor : 'var(--outline-variant)' ?>; background:<?= $curAccessType === $aKey ? 'rgba(0,0,0,0.02)' : 'transparent' ?>; transition: all .2s;"
                                   onclick="document.querySelectorAll('.access-option-card').forEach(el=>el.style.border='1.5px solid var(--outline-variant)'); this.style.border='1.5px solid <?= $aColor ?>'; var rb = this.querySelector('input[type=radio]'); if(rb) rb.checked=true;">
                                <input type="radio" name="access_type" value="<?= $aKey ?>" <?= $curAccessType === $aKey ? 'checked' : '' ?> class="form-check-input access-option-card mt-1" style="border-color:<?= $aColor ?>; accent-color:<?= $aColor ?>;">
                                <div>
                                    <div class="fw-bold" style="font-size:0.88rem; color:<?= $aColor ?>;"><?= $aLabel ?></div>
                                    <div class="text-muted" style="font-size:0.75rem;"><?= $aDesc ?></div>
                                </div>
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
                                   <?= ($val === 'published' && $curStatus !== 'published') ? 'disabled' : '' ?>
                                   class="form-check-input status-option mt-0" style="border-color:<?= $color ?>;accent-color:<?= $color ?>;">
                            <div class="rounded-circle" style="width:8px;height:8px;background:<?= $color ?>;flex-shrink:0;"></div>
                            <span class="fw-bold" style="font-size:0.9rem;color:<?= $color ?>;"><?= $lbl ?></span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Card Cấu hình tự luyện mô phỏng -->
            <?php 
                $oldDuration = $old['duration_minutes'] ?? $document['duration_minutes'] ?? 0;
                $oldTotalQ = $old['total_questions'] ?? $document['total_questions'] ?? 0;
                $oldAudioUrl = $old['audio_url'] ?? $document['audio_url'] ?? '';
                $oldAnswerKeys = $old['answer_keys'] ?? $document['answer_keys'] ?? '';
                $oldWritingGuide = $old['writing_guide'] ?? $document['writing_guide'] ?? '';
                $oldQuizId = $old['quiz_id'] ?? $document['quiz_id'] ?? null;
            ?>
            <div class="card-custom p-4 mb-4 <?= strpos($oldCategory, 'bo-de-') === 0 ? '' : 'd-none' ?>" id="practiceSettingsCard">
                <h5 class="fw-bolder text-on-surface mb-3 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-warning">timer</span>
                    Cấu hình Bộ Đề Tự Luyện
                </h5>
                
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-bold small mb-1">Thời gian (Phút)</label>
                        <input type="number" name="duration_minutes" class="form-control form-control-custom" min="0" max="300" placeholder="VD: 60" value="<?= e($oldDuration) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-bold small mb-1">Số câu hỏi</label>
                        <input type="number" name="total_questions" class="form-control form-control-custom" min="0" max="100" placeholder="VD: 40" value="<?= e($oldTotalQ) ?>">
                    </div>
                </div>

                <div class="mb-3 <?= $oldCategory === 'bo-de-l' ? '' : 'd-none' ?>" id="audioConfigGroup">
                    <label class="form-label fw-bold small mb-1">File Audio Nghe</label>
                    <?php if (!empty($oldAudioUrl)): ?>
                        <div class="small text-truncate mb-1"><i class="fas fa-volume-up text-primary me-1"></i> Audio: <?= e($oldAudioUrl) ?></div>
                    <?php endif; ?>
                    <input type="file" name="audio_file" class="form-control form-control-custom mb-1" accept="audio/*">
                    <input type="text" name="audio_url" class="form-control form-control-custom" placeholder="Hoặc dán URL Audio..." value="<?= e($oldAudioUrl) ?>">
                </div>

                <div class="mb-3 <?= in_array($oldCategory, ['bo-de-r', 'bo-de-l']) ? '' : 'd-none' ?>" id="answerKeysConfigGroup">
                    <label class="form-label fw-bold small mb-1">Đáp án chấm điểm (Answer Keys)</label>
                    <textarea name="answer_keys" rows="4" class="form-control form-control-custom" placeholder="1. A&#10;2. B&#10;3. TRUE/FALSE"><?= e($oldAnswerKeys) ?></textarea>
                    
                    <?php if (!empty($quizzes)): ?>
                    <div class="mt-2">
                        <label class="form-label fw-bold small mb-1">Hoặc Chọn Quiz liên kết</label>
                        <select name="quiz_id" class="form-select form-control-custom">
                            <option value="">-- Không liên kết --</option>
                            <?php foreach ($quizzes as $q): ?>
                                <option value="<?= $q['id'] ?>" <?= (!empty($oldQuizId) && (int)$oldQuizId === (int)$q['id']) ? 'selected' : '' ?>>
                                    [#<?= $q['id'] ?>] <?= e($q['title']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                </div>

                <div class="mb-3 <?= $oldCategory === 'bo-de-w' ? '' : 'd-none' ?>" id="writingGuideConfigGroup">
                    <label class="form-label fw-bold small mb-1">Gợi ý dàn ý & Bài mẫu Band 8.0+</label>
                    <textarea name="writing_guide" rows="5" class="form-control form-control-custom" placeholder="Dàn ý, từ vựng và bài mẫu đối chiếu sau khi nộp bài..."><?= e($oldWritingGuide) ?></textarea>
                </div>
            </div>

            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bolder text-on-surface mb-4 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">attach_file</span>
                    File đính kèm & Hình ảnh
                </h5>
                
                <?php if (!empty($oldFilePath)): ?>
                    <div class="alert alert-light border d-flex align-items-center justify-content-between p-2 mb-3">
                        <span class="text-truncate small"><i class="fas fa-file text-primary me-2"></i><?= e($oldFilePath) ?></span>
                        <a href="<?= asset($oldFilePath) ?>" target="_blank" class="btn btn-xs btn-outline-primary py-1 px-2" style="font-size:0.75rem;">Xem file</a>
                    </div>
                <?php endif; ?>

                <div class="mb-3">
                    <label class="form-label fw-bold mb-1" style="font-size:0.9rem;">Tải lên File đề thi (PDF / DOC)</label>
                    <input type="file" class="form-control form-control-custom shadow-sm" name="attachment_file" accept=".pdf,.doc,.docx,.zip,.rar">
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold mb-1" style="font-size:0.9rem;">Hoặc Đường dẫn File (Link Drive, Youtube...)</label>
                    <input type="text" class="form-control form-control-custom shadow-sm" id="file_path" name="file_path" 
                           placeholder="VD: https://youtu.be/xxx hoặc uploads/..." value="<?= $oldFilePath ?>">
                </div>

                <hr style="border-color:var(--outline-variant);">

                <div class="mb-3">
                    <label class="form-label fw-bold mb-1" style="font-size:0.9rem;">Ảnh đại diện (URL / Nội bộ)</label>
                    <input type="text" class="form-control form-control-custom shadow-sm" name="thumbnail" 
                           placeholder="uploads/documents/..." value="<?= $oldThumbnail ?>">
                </div>
                <div>
                    <label class="form-label fw-bold mb-1" style="font-size:0.9rem;">Hoặc chọn từ máy tính</label>
                    <input type="file" class="form-control form-control-custom shadow-sm" name="thumbnail_file" accept="image/*">
                </div>
            </div>
            </div>
        </div>
    </div>

    <!-- Action buttons -->
    <div class="d-flex gap-3 justify-content-end mt-4 pt-4" style="border-top:1px solid var(--outline-variant);">
        <a href="<?= url('teacher/documents') ?>"
           class="btn px-4 py-2 fw-bold rounded-pill"
           style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;">
            Hủy bỏ
        </a>
        <button type="submit" id="submitBtn"
                class="btn px-5 py-2 fw-bold rounded-pill text-white"
                style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);border:none;">
            <span id="submitText">
                <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                Lưu Thay Đổi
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
        
        fetch('<?= url('teacher/documents/upload-image') ?>', {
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
            alert('Không thể tải ảnh lên. Vui lòng kiểm tra lại Route hoặc quyền ghi thư mục uploads.');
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

    document.getElementById('docForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        const txt = document.getElementById('submitText');
        const spinner = document.getElementById('submitSpinner');
        btn.disabled = true;
        txt.style.opacity = '0.7';
        spinner.classList.remove('d-none');
    });

    function handleCategoryChange() {
        var cat = document.getElementById('docCategorySelect').value;
        var practiceCard = document.getElementById('practiceSettingsCard');
        var audioGroup = document.getElementById('audioConfigGroup');
        var answersGroup = document.getElementById('answerKeysConfigGroup');
        var writingGroup = document.getElementById('writingGuideConfigGroup');

        if (!practiceCard) return;

        if (cat.indexOf('bo-de-') === 0) {
            practiceCard.classList.remove('d-none');
        } else {
            practiceCard.classList.add('d-none');
        }

        if (audioGroup) {
            if (cat === 'bo-de-l') {
                audioGroup.classList.remove('d-none');
            } else {
                audioGroup.classList.add('d-none');
            }
        }

        if (answersGroup) {
            if (cat === 'bo-de-r' || cat === 'bo-de-l') {
                answersGroup.classList.remove('d-none');
            } else {
                answersGroup.classList.add('d-none');
            }
        }

        if (writingGroup) {
            if (cat === 'bo-de-w') {
                writingGroup.classList.remove('d-none');
            } else {
                writingGroup.classList.add('d-none');
            }
        }
    }

    function applyQuizSync(btn) {
        const select = document.getElementById('quickSyncQuizSelect');
        const alertBox = document.getElementById('quickSyncQuizAlert');
        const quizId = select ? select.value : '';

        if (!quizId) {
            if (alertBox) {
                alertBox.className = 'mt-2 small alert alert-warning py-1 px-2';
                alertBox.textContent = 'Vui lòng chọn một bài tập / đề kiểm tra từ danh sách.';
                alertBox.classList.remove('d-none');
            }
            return;
        }

        const origText = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Đang nạp...';

        const apiUrl = '<?= url("teacher/quizzes/api-info/") ?>' + quizId;

        fetch(apiUrl, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.json())
        .then(data => {
            btn.disabled = false;
            btn.innerHTML = origText;

            if (!data.success || !data.quiz) {
                if (alertBox) {
                    alertBox.className = 'mt-2 small alert alert-danger py-1 px-2';
                    alertBox.textContent = data.message || 'Không thể lấy thông tin bài kiểm tra.';
                    alertBox.classList.remove('d-none');
                }
                return;
            }

            const q = data.quiz;

            // 1. Tiêu đề & mô tả
            const titleInput = document.querySelector('input[name="title"]');
            if (titleInput) titleInput.value = q.title;

            const summaryInput = document.querySelector('textarea[name="summary"]');
            if (summaryInput && (!summaryInput.value || summaryInput.value.trim() === '')) {
                summaryInput.value = q.description || ('Bộ đề tự luyện mô phỏng ' + q.title);
            }

            // 2. Danh mục (bo-de-r, bo-de-l, bo-de-w)
            const categorySelect = document.getElementById('docCategorySelect') || document.querySelector('select[name="category"]');
            if (categorySelect) {
                categorySelect.value = q.doc_category;
                if (typeof handleCategoryChange === 'function') {
                    handleCategoryChange();
                }
            }

            // 3. File PDF (file_path)
            const filePathInput = document.getElementById('file_path') || document.querySelector('input[name="file_path"]');
            if (filePathInput && q.pdf_url) {
                filePathInput.value = q.pdf_url;
            }

            // 4. Audio URL (audio_url)
            const audioInput = document.querySelector('input[name="audio_url"]');
            if (audioInput && q.audio_url) {
                audioInput.value = q.audio_url;
            }

            // 5. Thời gian làm bài (duration_minutes)
            const durationInput = document.querySelector('input[name="duration_minutes"]');
            if (durationInput && q.duration_minutes) {
                durationInput.value = q.duration_minutes;
            }

            // 6. Số câu hỏi (total_questions)
            const totalQInput = document.querySelector('input[name="total_questions"]');
            if (totalQInput && q.total_questions) {
                totalQInput.value = q.total_questions;
            }

            // 7. Đáp án (answer_keys)
            const answerKeysInput = document.querySelector('textarea[name="answer_keys"]');
            if (answerKeysInput && q.answer_keys_text) {
                answerKeysInput.value = q.answer_keys_text;
            }

            // 8. Liên kết quiz_id
            const quizIdSelect = document.querySelector('select[name="quiz_id"]');
            if (quizIdSelect) {
                quizIdSelect.value = q.id;
            }

            // 9. Nội dung CKEditor nếu còn trống
            if (typeof CKEDITOR !== 'undefined' && CKEDITOR.instances && CKEDITOR.instances['content']) {
                const curVal = CKEDITOR.instances['content'].getData();
                if (!curVal || curVal.trim() === '') {
                    CKEDITOR.instances['content'].setData('<p>Bộ đề tự luyện mô phỏng kỹ năng ' + (q.skill_type || '').toUpperCase() + ' được đồng bộ từ: <strong>' + q.title + '</strong>.</p>');
                }
            }

            if (alertBox) {
                alertBox.className = 'mt-2 small alert alert-success py-1 px-2';
                alertBox.innerHTML = '<i class="fas fa-check-circle me-1"></i> Đã đồng bộ thành công toàn bộ thông tin đề thi <strong>' + q.title + '</strong> vào form!';
                alertBox.classList.remove('d-none');
            }
        })
        .catch(err => {
            btn.disabled = false;
            btn.innerHTML = origText;
            if (alertBox) {
                alertBox.className = 'mt-2 small alert alert-danger py-1 px-2';
                alertBox.textContent = 'Đã xảy ra lỗi khi kết nối server: ' + err.message;
                alertBox.classList.remove('d-none');
            }
        });
    }
</script>
