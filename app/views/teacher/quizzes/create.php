<?php
/**
 * Teacher - Form tạo bài tập / kiểm tra mới (Wizard v2)
 */
$classes ??= [];
$errors ??= [];
$old ??= [];

$oldCategory        = $old['category'] ?? 'exercise';
$oldSkill           = $old['skill_type'] ?? 'reading';
$oldTitle           = $old['title'] ?? '';
$oldClassIds        = array_map('intval', (array) ($old['class_ids'] ?? []));
if (empty($oldClassIds) && !empty($_GET['class_id'])) {
    $oldClassIds = [(int)$_GET['class_id']];
}
$oldDescription     = $old['description'] ?? '';
$oldMaxAttempts     = $old['max_attempts'] ?? '1';
$oldPassScore       = $old['pass_score'] ?? '5.0';
$oldDueDate         = $old['due_date'] ?? '';
$oldShowResult      = isset($old['show_result']) ? (bool)$old['show_result'] : true;
$oldDuration        = $old['duration_minutes'] ?? '45';
$oldAccessCode      = $old['access_code'] ?? '';
$oldAudioMaxPlays   = $old['audio_max_plays'] ?? '0';
$oldPublishToDoc    = !empty($old['publish_to_document']);
$oldDocAccessType   = $old['document_access_type'] ?? 'public';
$oldDocDuration     = $old['document_duration_minutes'] ?? '60';
$oldDocWritingGuide = $old['document_writing_guide'] ?? '';
?>

<style>
    /* Wizard steps progress bar */
    .wizard-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        max-width: 500px;
        margin: 0 auto 30px;
        position: relative;
    }
    .wizard-steps::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 0;
        right: 0;
        height: 2.5px;
        background-color: var(--outline-variant);
        z-index: 1;
        transform: translateY(-50%);
    }
    .wizard-step {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: var(--surface-container-high);
        border: 2px solid var(--outline-variant);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: var(--outline);
        z-index: 2;
        position: relative;
        transition: all 0.2s;
        cursor: pointer;
        user-select: none;
    }
    .wizard-step:hover {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(22, 83, 142, 0.18);
    }
    .wizard-step.active {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
    }
    .wizard-step.completed {
        background-color: #2E7D32;
        border-color: #2E7D32;
        color: white;
    }
    .wizard-step-label {
        position: absolute;
        top: 42px;
        white-space: nowrap;
        font-size: 0.75rem;
        font-weight: 600;
        color: var(--outline);
        cursor: pointer;
    }
    .wizard-step.active .wizard-step-label {
        color: var(--primary);
        font-weight: 700;
    }

    /* Category & Skill option cards */
    .option-card-group {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 16px;
    }
    .option-card {
        border: 2px solid var(--outline-variant);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
        background: white;
    }
    .option-card:hover {
        border-color: var(--primary);
        transform: translateY(-2px);
    }
    .option-card.selected {
        border-color: var(--primary);
        background-color: var(--primary-container);
        color: var(--on-primary-container);
        box-shadow: 0 4px 12px rgba(26,52,100,0.1);
    }
    .option-card .icon {
        font-size: 2.2rem;
        margin-bottom: 10px;
        display: block;
    }
    .option-card .title {
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 4px;
        display: block;
    }
    .option-card .desc {
        font-size: 0.75rem;
        color: var(--outline);
        display: block;
    }
    .option-card.selected .desc {
        color: var(--on-primary-container);
        opacity: 0.8;
    }

    /* Dropdown Tickbox for Classes */
    .quiz-class-option-item {
        transition: background-color 0.15s ease;
    }
    .quiz-class-option-item:hover {
        background-color: var(--surface-container-high) !important;
    }
    .quiz-class-check-dropdown:checked + label {
        color: var(--primary) !important;
        font-weight: 700 !important;
    }

    /* Split layout */
    .split-container {
        display: flex;
        gap: 24px;
        height: calc(100vh - 180px);
        min-height: 550px;
    }
    .split-left {
        flex: 1.2;
        background: var(--surface-container-low);
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        overflow-y: auto;
    }
    .split-right {
        flex: 1;
        background: white;
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    /* PDF preview wrapper */
    .preview-box {
        flex: 1;
        min-height: 440px;
        border: 2px dashed var(--outline-variant);
        border-radius: 8px;
        background: var(--surface-container-lowest);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--outline);
        overflow: hidden;
        position: relative;
    }
    .preview-box iframe, .preview-box embed {
        width: 100%;
        height: 100%;
        min-height: 440px;
        border: none;
    }

    /* Builder elements */
    .part-card {
        border: 1.5px solid var(--outline-variant);
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 20px;
        background: var(--surface-container-lowest);
        position: relative;
    }
    .part-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid var(--outline-variant);
    }
    .section-box {
        background: var(--surface-container-low);
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        padding: 14px;
        margin-bottom: 14px;
        position: relative;
    }
    .answers-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(130px, 1fr));
        gap: 12px;
        margin-top: 10px;
    }
    .answer-item {
        background: white;
        border: 1px solid var(--outline-variant);
        border-radius: 6px;
        padding: 6px 10px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .answer-item label {
        font-size: 0.72rem;
        font-weight: 700;
        color: var(--outline);
    }
    .answer-item input, .answer-item select {
        border: 1px solid var(--outline-variant);
        border-radius: 4px;
        padding: 4px 6px;
        font-size: 0.8rem;
        width: 100%;
    }
    .answer-item input:focus, .answer-item select:focus {
        border-color: var(--primary);
        outline: none;
    }

    /* MCQ multi checkboxes */
    .mcq-multi-opts {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }
    .mcq-multi-opt {
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 6px;
        border: 1px solid var(--outline-variant);
        border-radius: 4px;
        cursor: pointer;
        user-select: none;
    }
    .mcq-multi-opt.selected {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    .remove-btn {
        background: none;
        border: none;
        color: var(--error);
        cursor: pointer;
        padding: 2px;
        display: inline-flex;
        align-items: center;
        border-radius: 50%;
        transition: background 0.15s;
    }
    .remove-btn:hover { background: rgba(186,26,26,0.1); }
</style>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger rounded-3 mb-4 shadow-sm">
    <h6 class="fw-bold mb-2">Đã xảy ra lỗi:</h6>
    <ul class="mb-0 ps-3">
        <?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?>
    </ul>
</div>
<?php endif; ?>

<!-- Wizard Progress -->
<div class="wizard-steps">
    <div class="wizard-step active" id="stepIndicator_1" onclick="goToStep(1)" title="Bước 1: Thông tin chung">
        1
        <span class="wizard-step-label">Thông tin chung</span>
    </div>
    <div class="wizard-step" id="stepIndicator_2" onclick="goToStep(2)" title="Bước 2: Nội dung đề bài">
        2
        <span class="wizard-step-label">Nội dung đề bài</span>
    </div>
</div>

<form id="quizForm" method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/create') ?>" enctype="multipart/form-data" novalidate>
    <?= csrfField() ?>
    
    <!-- ========================================== -->
    <!-- STEP 1: GENERAL INFO                       -->
    <!-- ========================================== -->
    <div id="step_1" class="wizard-content">
        <div class="card-custom mb-4 p-4 shadow-sm">
            <h5 class="fw-bold mb-4 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-4">settings</span> Cấu hình cơ bản
            </h5>
            
            <div class="row g-4">
                <!-- Category -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold mb-2">Loại bài tập <span class="text-danger">*</span></label>
                    <div class="option-card-group">
                        <div class="option-card <?= $oldCategory === 'exercise' ? 'selected' : '' ?>" id="optCategory_exercise" onclick="selectCategory('exercise')">
                            <span class="icon material-symbols-outlined text-success">menu_book</span>
                            <span class="title">Bài tập (Exercise)</span>
                            <span class="desc">Luyện tập, không giới hạn thời gian làm bài</span>
                        </div>
                        <div class="option-card <?= $oldCategory === 'test' ? 'selected' : '' ?>" id="optCategory_test" onclick="selectCategory('test')">
                            <span class="icon material-symbols-outlined text-danger">alarm_on</span>
                            <span class="title">Bài kiểm tra (Test)</span>
                            <span class="desc">Có tính thời gian, cần mã 5 số để mở đề</span>
                        </div>
                    </div>
                    <input type="hidden" name="category" id="inputCategory" value="<?= e($oldCategory) ?>">
                </div>

                <!-- Skill Type -->
                <div class="col-12 col-md-6">
                    <label class="form-label fw-bold mb-2">Kỹ năng <span class="text-danger">*</span></label>
                    <div class="option-card-group">
                        <div class="option-card <?= $oldSkill === 'reading' ? 'selected' : '' ?>" id="optSkill_reading" onclick="selectSkill('reading')">
                            <span class="icon material-symbols-outlined text-primary">auto_stories</span>
                            <span class="title">Reading</span>
                            <span class="desc">Luyện đọc hiểu đề bài PDF</span>
                        </div>
                        <div class="option-card <?= $oldSkill === 'listening' ? 'selected' : '' ?>" id="optSkill_listening" onclick="selectSkill('listening')">
                            <span class="icon material-symbols-outlined text-warning">headphones</span>
                            <span class="title">Listening</span>
                            <span class="desc">Nghe file âm thanh và trả lời</span>
                        </div>
                        <div class="option-card <?= $oldSkill === 'writing' ? 'selected' : '' ?>" id="optSkill_writing" onclick="selectSkill('writing')">
                            <span class="icon material-symbols-outlined text-secondary">edit_note</span>
                            <span class="title">Writing</span>
                            <span class="desc">Viết bài luận tự luận</span>
                        </div>
                    </div>
                    <input type="hidden" name="skill_type" id="inputSkillType" value="<?= e($oldSkill) ?>">
                </div>

                <!-- Title -->
                <div class="col-12">
                    <label class="form-label fw-bold">Tiêu đề bài làm <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="quizTitle" class="form-control form-control-custom" placeholder="Ví dụ: IELTS Mock Test Reading Passage 1 - A2 Level" value="<?= e($oldTitle) ?>" required>
                </div>

                <!-- Classes (Dropdown Tickbox) -->
                <div class="col-12">
                    <label class="form-label fw-bold mb-2">Giao cho các lớp <span class="text-muted fw-normal">(Tùy chọn)</span></label>
                    <div class="form-text mb-2">Không chọn lớp để tạo đề thi/bài tập dùng chung cho tất cả học viên đang học.</div>
                    <div class="dropdown" id="quizClassDropdownWrapper">
                        <button class="btn form-control form-control-custom text-start d-flex justify-content-between align-items-center shadow-sm"
                                type="button" id="quizClassDropdownBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                style="border-radius: 8px; border-color: var(--outline-variant); font-size: 0.88rem; padding: 10px 16px; min-height: 44px; background: white;">
                            <span id="selectedClassesText" class="text-truncate" style="max-width: 90%; line-height: 1.4;">Không chọn lớp (dùng chung)...</span>
                            <span class="material-symbols-outlined fs-5" style="color: var(--outline);">arrow_drop_down</span>
                        </button>
                        <div class="dropdown-menu p-3 shadow-lg rounded-3 w-100" aria-labelledby="quizClassDropdownBtn"
                             style="max-height: 320px; overflow-y: auto; border: 1px solid var(--outline-variant); z-index: 1050; background: var(--surface-container-lowest);">
                            
                            <!-- Search & Action Bar -->
                            <div class="d-flex flex-column gap-2 mb-2 pb-2 border-bottom" style="border-color: var(--outline-variant) !important;">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-transparent border-end-0 text-muted">
                                        <span class="material-symbols-outlined fs-6">search</span>
                                    </span>
                                    <input type="text" id="quizClassSearchInput" class="form-control border-start-0" placeholder="Tìm kiếm lớp..." style="font-size: 0.85rem;">
                                </div>
                                <div class="d-flex justify-content-between align-items-center px-1">
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-bold text-primary" style="font-size: 0.78rem;" onclick="toggleAllQuizClasses(true)">
                                        Chọn tất cả
                                    </button>
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-muted" style="font-size: 0.78rem;" onclick="toggleAllQuizClasses(false)">
                                        Bỏ chọn tất cả
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Checkbox List -->
                            <div id="quizClassCheckboxList" class="d-flex flex-column gap-1">
                                <?php if (empty($classes)): ?>
                                    <span class="text-muted small py-2 px-1">Bạn chưa phụ trách lớp nào.</span>
                                <?php else: ?>
                                    <?php foreach ($classes as $c): ?>
                                        <?php $isClassChecked = in_array((int)$c['id'], $oldClassIds, true); ?>
                                        <div class="form-check py-1 px-2 rounded quiz-class-option-item d-flex align-items-center gap-2" data-name="<?= e(mb_strtolower($c['name'])) ?>" style="cursor: pointer;">
                                            <input type="checkbox" name="class_ids[]" value="<?= (int)$c['id'] ?>"
                                                   class="form-check-input quiz-class-check-dropdown mt-0" id="quiz-cls-check-<?= (int)$c['id'] ?>"
                                                   <?= $isClassChecked ? 'checked' : '' ?>
                                                   style="width: 16px; height: 16px; accent-color: var(--primary); cursor: pointer;"
                                                   onchange="updateQuizClassDropdownText()">
                                            <label class="form-check-label fw-semibold cursor-pointer w-100 ps-1" for="quiz-cls-check-<?= (int)$c['id'] ?>" style="font-size: 0.85rem; color: var(--on-surface); cursor: pointer;">
                                                <?= e($c['name']) ?>
                                            </label>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if (isset($errors['class_ids'])): ?>
                        <div class="text-danger small mt-1"><?= e($errors['class_ids']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label class="form-label fw-bold">Hướng dẫn làm bài (Tùy chọn)</label>
                    <textarea name="description" class="form-control form-control-custom" rows="2" placeholder="Nhập ghi chú hoặc hướng dẫn cho học sinh..."><?= e($oldDescription) ?></textarea>
                </div>

                <!-- Max Attempts -->
                <div class="col-6 col-md-3">
                    <label class="form-label fw-bold">Lượt làm bài tối đa</label>
                    <input type="number" name="max_attempts" class="form-control form-control-custom" value="<?= e($oldMaxAttempts) ?>" min="0" placeholder="0 = Không giới hạn">
                    <small class="text-muted" style="font-size:0.75rem;">Nhập 0 nếu cho làm lại tự do.</small>
                </div>

                <!-- Pass Score -->
                <div class="col-6 col-md-3">
                    <label class="form-label fw-bold">Điểm đạt (Thang 10)</label>
                    <input type="number" step="0.5" name="pass_score" class="form-control form-control-custom" value="<?= e($oldPassScore) ?>" min="0" max="10">
                </div>

                <!-- Due date -->
                <div class="col-6 col-md-3">
                    <label class="form-label fw-bold">Hạn chót nộp bài</label>
                    <input type="datetime-local" name="due_date" class="form-control form-control-custom" value="<?= e($oldDueDate) ?>">
                </div>

                <!-- Show Result Switch -->
                <div class="col-6 col-md-3 d-flex flex-column justify-content-end pb-1">
                    <div class="form-check form-switch mb-2">
                        <input class="form-check-input" type="checkbox" name="show_result" id="showResultSwitch" value="1" <?= $oldShowResult ? 'checked' : '' ?> style="width: 2.2rem; height: 1.1rem; cursor: pointer;">
                        <label class="form-check-label fw-bold small ms-2" for="showResultSwitch" style="cursor: pointer;">Cho học sinh xem đáp án ngay</label>
                    </div>
                    <small class="text-muted" style="font-size:0.72rem; line-height: 1.2;">Cho xem chi tiết đáp án đúng/sai sau khi nộp bài.</small>
                </div>
            </div>
        </div>

        <!-- Cấu hình bài kiểm tra & Nghe -->
        <div class="card-custom mb-4 p-4 shadow-sm <?= $oldCategory === 'test' ? '' : 'd-none' ?>" id="testConfigCard">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2 text-danger">
                <span class="material-symbols-outlined">alarm</span> Cấu hình bài kiểm tra
            </h5>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold">Thời gian làm bài (Phút) <span class="text-danger">*</span></label>
                    <input type="number" name="duration_minutes" id="durationMinutes" class="form-control form-control-custom" value="<?= e($oldDuration) ?>" min="5" max="180">
                </div>
                <div class="col-12 col-md-8">
                    <label class="form-label fw-bold">Mã truy cập làm bài (5 số) <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <input type="text" name="access_code" id="accessCode" class="form-control form-control-custom" maxlength="5" value="<?= e($oldAccessCode) ?>" style="font-family: monospace; letter-spacing: 2px; font-weight: 800; font-size: 1.1rem;">
                        <button type="button" class="btn btn-outline-secondary d-flex align-items-center" onclick="regenerateCode()">
                            <span class="material-symbols-outlined">sync</span> Tạo mã ngẫu nhiên
                        </button>
                    </div>
                    <small class="text-muted d-block mt-1">Mã 5 số. Học sinh bắt buộc phải nhập đúng mã để mở bài kiểm tra.</small>
                </div>
            </div>
        </div>

        <div class="card-custom mb-4 p-4 shadow-sm <?= $oldSkill === 'listening' ? '' : 'd-none' ?>" id="listeningConfigCard">
            <h5 class="fw-bold mb-3 d-flex align-items-center gap-2 text-warning">
                <span class="material-symbols-outlined">headphones</span> Cấu hình Listening
            </h5>
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label fw-bold">Giới hạn số lần nghe audio</label>
                    <input type="number" name="audio_max_plays" class="form-control form-control-custom" value="<?= e($oldAudioMaxPlays) ?>" min="0">
                    <small class="text-muted">Nhập 0 nếu không giới hạn lượt nghe.</small>
                </div>
            </div>
        </div>

        <!-- Cấu hình Liên kết Kho tài liệu (Bộ đề tự luyện mô phỏng) -->
        <div class="card-custom mb-4 p-4 shadow-sm" style="border: 1.5px dashed var(--primary); background: rgba(26,52,100,0.02);">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary fs-3">library_books</span>
                    <div>
                        <h5 class="fw-bold mb-0 text-primary">Xuất bản vào Kho tài liệu (Bộ đề tự luyện mô phỏng)</h5>
                        <small class="text-muted">Đồng thời tạo một đề thi mô phỏng trong Kho tài liệu để học viên hoặc khách tự do làm bài luyện tập.</small>
                    </div>
                </div>
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input" type="checkbox" name="publish_to_document" id="publishToDocSwitch" value="1" <?= !empty($old['publish_to_document']) ? 'checked' : '' ?> style="width: 2.4rem; height: 1.2rem; cursor: pointer;" onchange="document.getElementById('docPublishOptions').classList.toggle('d-none', !this.checked)">
                    <label class="form-check-label fw-bold small ms-2" for="publishToDocSwitch" style="cursor: pointer;">Kích hoạt</label>
                </div>
            </div>

            <div id="docPublishOptions" class="<?= !empty($old['publish_to_document']) ? '' : 'd-none' ?>">
                <div class="row g-3 pt-3 border-top">
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold small">Đối tượng truy cập (Access Type)</label>
                        <select name="document_access_type" class="form-select form-control-custom">
                            <option value="public" <?= (($old['document_access_type'] ?? '') === 'public') ? 'selected' : '' ?>>🌐 Công khai (Tất cả mọi người)</option>
                            <option value="student" <?= (($old['document_access_type'] ?? '') === 'student') ? 'selected' : '' ?>>🎓 Học viên (Yêu cầu đăng nhập)</option>
                            <option value="internal" <?= (($old['document_access_type'] ?? '') === 'internal') ? 'selected' : '' ?>>🔒 Nội bộ (Giáo viên / Admin)</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold small">Thời gian tự luyện (Phút)</label>
                        <input type="number" name="document_duration_minutes" class="form-control form-control-custom" value="<?= e($old['document_duration_minutes'] ?? '60') ?>" min="5" max="180">
                        <small class="text-muted">Mặc định 60 phút cho Reading/Writing, 40 phút cho Listening.</small>
                    </div>
                    <div class="col-12 col-md-4 d-flex align-items-center">
                        <div class="text-muted small">
                            <i class="fas fa-magic text-primary me-1"></i> Hệ thống tự động liên kết file PDF, Audio và toàn bộ đáp án sang Kho tài liệu.
                        </div>
                    </div>
                    <!-- Gợi ý writing nếu chọn Writing -->
                    <div class="col-12 d-none" id="docWritingGuideGroup">
                        <label class="form-label fw-bold small">Gợi ý dàn ý & Bài viết mẫu Band 8.0+ (Cho Writing tự luyện)</label>
                        <textarea name="document_writing_guide" rows="4" class="form-control form-control-custom" placeholder="Nhập gợi ý, tiêu chí chấm và bài viết mẫu hoàn chỉnh để người học đối chiếu sau khi nộp bài..."><?= e($old['document_writing_guide'] ?? '') ?></textarea>
                        <small class="text-success"><i class="fas fa-info-circle me-1"></i>Bài tự luyện Writing không chấm điểm, người học sẽ được xem ngay gợi ý này sau khi nộp.</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="d-flex justify-content-end mt-4">
            <button type="button" class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" onclick="goToStep(2)">
                Tiếp tục (Nội dung) <span class="material-symbols-outlined fs-5">arrow_forward</span>
            </button>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- STEP 2: CONTENT & SPLIT LAYOUT             -->
    <!-- ========================================== -->
    <div id="step_2" class="wizard-content d-none">
        <div class="split-container">
            
            <!-- Left Side: PDF and Audio upload -->
            <div class="split-left">
                <h6 class="fw-bold m-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">upload_file</span> Đính kèm tài liệu đề thi
                </h6>

                <!-- PDF File Upload -->
                <div>
                    <label class="form-label fw-bold small">Đề bài PDF <span class="text-danger">*</span></label>
                    <input type="file" name="pdf_file" id="pdfFileInput" class="form-control form-control-custom" accept="application/pdf" onchange="previewPdfFile(this)" required>
                </div>

                <!-- Audio File Upload (Listening Only) -->
                <div id="audioUploadField" class="d-none">
                    <label class="form-label fw-bold small">File âm thanh Listening (MP3/WAV) <span class="text-danger">*</span></label>
                    <input type="file" name="audio_file" id="audioFileInput" class="form-control form-control-custom" accept="audio/mpeg,audio/wav" onchange="previewAudioFile(this)">
                    <div id="audioPreviewBox" class="mt-2 d-none">
                        <audio id="audioElement" controls class="w-100"></audio>
                    </div>
                </div>

                <!-- PDF Preview Box -->
                <div class="preview-box" id="pdfPreviewBox">
                    <div class="text-center p-3" id="pdfPlaceholder">
                        <span class="material-symbols-outlined fs-1 mb-2">picture_as_pdf</span>
                        <p class="mb-0 fw-medium text-muted small">Hãy chọn file PDF để xem trước tại đây.</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Answers builder -->
            <div class="split-right">
                
                <!-- If Listening / Reading -->
                <div id="answersBuilderSection" class="w-100 d-flex flex-column h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold m-0 d-flex align-items-center gap-2">
                            <span class="material-symbols-outlined text-primary">border_color</span> Bảng nhập đáp án
                        </h6>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-success rounded-pill fw-bold d-flex align-items-center gap-1 shadow-sm px-3" onclick="openQuickImportModal()">
                                <span class="material-symbols-outlined fs-6">bolt</span> Nhập đáp án nhanh
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill fw-bold d-flex align-items-center gap-1" onclick="addPart()">
                                <span class="material-symbols-outlined fs-6">add</span> Thêm Part
                            </button>
                        </div>
                    </div>

                    <!-- Part cards container -->
                    <div id="partsContainer" class="flex-grow-1 overflow-auto pe-1"></div>

                    <!-- Total count summary -->
                    <div class="mt-3 p-3 rounded bg-light border d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="font-size:0.9rem;">Tổng số câu hỏi:</span>
                        <span class="badge bg-primary rounded-pill fw-bold fs-6" id="totalQuestionsCount">0 / 40 câu</span>
                    </div>
                </div>

                <!-- If Writing -->
                <div id="writingBuilderSection" class="w-100 d-none h-100">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-secondary">edit_note</span> Cấu hình Task viết bài luận
                    </h6>
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Số lượng đề thi viết luận</label>
                        <select name="writing_task_count" id="writingTaskCount" class="form-select form-control-custom" onchange="renderWritingTasks()">
                            <option value="1">1 Task (Viết 1 bài)</option>
                            <option value="2">2 Tasks (Viết 2 bài)</option>
                        </select>
                    </div>

                    <div id="writingTasksContainer"></div>
                </div>
            </div>
        </div>

        <!-- Step 2 Actions -->
        <div class="d-flex justify-content-between mt-4 pt-3 border-top">
            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold d-flex align-items-center gap-1" onclick="goToStep(1)">
                <span class="material-symbols-outlined fs-5">arrow_back</span> Bước trước
            </button>
            <button type="submit" class="btn btn-success rounded-pill px-5 py-2 fw-bold d-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-5">save</span> Lưu đề bài
            </button>
        </div>
    </div>
</form>

<!-- ========================================== -->
<!-- QUICK IMPORT MODAL (WORD / LIST NUMBERING) -->
<!-- ========================================== -->
<div class="modal fade" id="quickImportModal" tabindex="-1" aria-labelledby="quickImportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold mb-0" id="quickImportModalLabel">Nhập đáp án nhanh</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <!-- CỘT TRÁI: Dán văn bản & Chọn file Word -->
                    <div class="col-12 col-lg-6 d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <label class="form-label fw-bold mb-0">Danh sách đáp án</label>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2.5 py-1" style="font-size:0.75rem;" onclick="loadQuickImportSample('listening')">
                                    Mẫu Listening (40)
                                </button>
                                <button type="button" class="btn btn-xs btn-outline-secondary rounded-pill px-2.5 py-1" style="font-size:0.75rem;" onclick="loadQuickImportSample('reading')">
                                    Mẫu Reading (40)
                                </button>
                                <button type="button" class="btn btn-xs btn-light text-danger rounded-pill px-2 py-1" style="font-size:0.75rem;" onclick="clearQuickImport()">
                                    Xóa
                                </button>
                            </div>
                        </div>

                        <!-- Upload file -->
                        <div class="p-2 px-3 border rounded-3 bg-light d-flex align-items-center justify-content-between" id="wordDropZone" style="border-style: dashed !important; cursor: pointer;" onclick="document.getElementById('wordFileInput').click()">
                            <input type="file" id="wordFileInput" class="d-none" accept=".docx,.txt" onchange="handleWordFileInput(this)">
                            <span class="small text-secondary">Tải tệp Word (.docx) hoặc Text (.txt)</span>
                            <span class="btn btn-xs btn-outline-primary rounded-pill px-2.5 py-0.5 fw-semibold" style="font-size: 0.75rem;">Chọn tệp</span>
                        </div>

                        <div class="position-relative flex-grow-1">
                            <textarea id="quickImportRawText" class="form-control font-monospace shadow-none" rows="13" 
                                      placeholder="1. A&#10;2. B&#10;3. TRUE&#10;4. NOT GIVEN&#10;..."
                                      style="font-size: 0.85rem; line-height: 1.6; resize: vertical; border-radius: 8px;"
                                      oninput="triggerQuickImportParse()"></textarea>
                        </div>
                    </div>

                    <!-- CỘT PHẢI: Chia Part, Section & Xem trước -->
                    <div class="col-12 col-lg-6 d-flex flex-column gap-3">
                        <div>
                            <label class="form-label fw-bold mb-2 d-block">Phân chia Part & Section</label>
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="btn btn-sm btn-primary rounded-pill quick-preset-btn active" id="btnPreset_listening" onclick="setSplitPreset('listening')">
                                    IELTS Listening (4 Parts)
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill quick-preset-btn" id="btnPreset_reading" onclick="setSplitPreset('reading')">
                                    IELTS Reading (3 Passages)
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill quick-preset-btn" id="btnPreset_auto" onclick="setSplitPreset('auto')">
                                    Tự động theo dạng câu
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill quick-preset-btn" id="btnPreset_single" onclick="setSplitPreset('single')">
                                    1 Part duy nhất
                                </button>
                            </div>
                        </div>

                        <!-- Bảng xem trước phân tích -->
                        <div class="d-flex flex-column flex-grow-1 border rounded-3 p-3 bg-white shadow-2xs">
                            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                                <span class="fw-bold small text-dark">Kết quả nhận diện</span>
                                <div class="d-flex gap-2 align-items-center">
                                    <span class="badge rounded-pill fw-medium bg-primary-subtle text-primary border border-primary-subtle" id="badgeTotalParsed">0 câu</span>
                                    <span class="badge rounded-pill fw-medium bg-secondary-subtle text-secondary border border-secondary-subtle" id="badgeTotalParts">0 Part</span>
                                    <span class="badge rounded-pill fw-medium bg-secondary-subtle text-secondary border border-secondary-subtle" id="badgeTotalSections">0 Section</span>
                                </div>
                            </div>

                            <div class="table-responsive flex-grow-1" style="max-height: 290px; overflow-y: auto;">
                                <table class="table table-sm table-hover align-middle mb-0" style="font-size: 0.78rem;">
                                    <thead class="sticky-top bg-light">
                                        <tr>
                                            <th style="width: 50px;" class="text-center">Câu</th>
                                            <th>Đáp án</th>
                                            <th>Dạng câu hỏi</th>
                                            <th>Phân bổ</th>
                                        </tr>
                                    </thead>
                                    <tbody id="quickImportPreviewBody">
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Chưa có dữ liệu</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top py-3 px-4 bg-light d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Hủy bỏ</button>
                <button type="button" class="btn btn-success rounded-pill px-4 fw-semibold shadow-sm" onclick="applyQuickImportToQuiz()">
                    Áp dụng vào đề thi
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Mammoth.js for reading docx in browser -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.6.0/mammoth.browser.min.js"></script>

<script>
    let partCounter = 0;
    let sectionCounter = 0;

    // Cấu hình question type options
    const questionTypes = {
        'mcq_single': 'Trắc nghiệm (1 đáp án)',
        'mcq_multiple': 'Trắc nghiệm (Nhiều đáp án)',
        'fill_in': 'Điền vào chỗ trống',
        'true_false_ng': 'True / False / Not Given',
        'yes_no_ng': 'Yes / No / Not Given',
        'matching': 'Nối cột (Matching)',
        'short_answer': 'Trả lời ngắn',
        'map_labeling': 'Điền sơ đồ / bản đồ'
    };

    function selectCategory(cat) {
        document.getElementById('inputCategory').value = cat;
        document.querySelectorAll('#optCategory_exercise, #optCategory_test').forEach(card => card.classList.remove('selected'));
        document.getElementById('optCategory_' + cat).classList.add('selected');

        if (cat === 'test') {
            document.getElementById('testConfigCard').classList.remove('d-none');
            // Tạo mã ngẫu nhiên nếu trống
            if (!document.getElementById('accessCode').value) {
                regenerateCode();
            }
        } else {
            document.getElementById('testConfigCard').classList.add('d-none');
        }
    }

    function selectSkill(skill) {
        document.getElementById('inputSkillType').value = skill;
        document.querySelectorAll('#optSkill_reading, #optSkill_listening, #optSkill_writing').forEach(card => card.classList.remove('selected'));
        document.getElementById('optSkill_' + skill).classList.add('selected');

        if (skill === 'listening') {
            document.getElementById('listeningConfigCard').classList.remove('d-none');
            document.getElementById('audioUploadField').classList.remove('d-none');
            document.getElementById('audioFileInput').required = true;
        } else {
            document.getElementById('listeningConfigCard').classList.add('d-none');
            document.getElementById('audioUploadField').classList.add('d-none');
            document.getElementById('audioFileInput').required = false;
        }

        if (skill === 'writing') {
            document.getElementById('answersBuilderSection').classList.add('d-none');
            document.getElementById('writingBuilderSection').classList.remove('d-none');
            document.querySelectorAll('#answersBuilderSection input, #answersBuilderSection select, #answersBuilderSection textarea').forEach(el => {
                el.disabled = true;
            });
            renderWritingTasks();
        } else {
            document.getElementById('answersBuilderSection').classList.remove('d-none');
            document.getElementById('writingBuilderSection').classList.add('d-none');
            document.querySelectorAll('#answersBuilderSection input, #answersBuilderSection select, #answersBuilderSection textarea').forEach(el => {
                el.disabled = false;
            });
        }

        const docWritingGuide = document.getElementById('docWritingGuideGroup');
        if (docWritingGuide) {
            docWritingGuide.classList.toggle('d-none', skill !== 'writing');
        }
    }

    function updateQuizClassDropdownText() {
        const checked = document.querySelectorAll('.quiz-class-check-dropdown:checked');
        const label = document.getElementById('selectedClassesText');
        if (!label) return;

        if (checked.length === 0) {
            label.textContent = 'Không chọn lớp (dùng chung)...';
            label.style.color = 'var(--outline)';
            label.style.fontWeight = 'normal';
        } else {
            const names = Array.from(checked).map(c => c.closest('.quiz-class-option-item').querySelector('label').textContent.trim());
            label.style.color = 'var(--on-surface)';
            label.style.fontWeight = '600';
            if (checked.length === 1) {
                label.textContent = names[0];
            } else {
                label.textContent = `Đã chọn (${checked.length} lớp): ` + names.join(', ');
            }
        }

        document.querySelectorAll('.quiz-class-option-item').forEach(item => {
            const cb = item.querySelector('.quiz-class-check-dropdown');
            if (cb && cb.checked) {
                item.style.backgroundColor = 'rgba(26,52,100,0.06)';
            } else {
                item.style.backgroundColor = 'transparent';
            }
        });
    }

    function toggleAllQuizClasses(select) {
        document.querySelectorAll('.quiz-class-option-item').forEach(item => {
            if (item.style.display !== 'none') {
                const cb = item.querySelector('.quiz-class-check-dropdown');
                if (cb) cb.checked = select;
            }
        });
        updateQuizClassDropdownText();
    }

    function regenerateCode() {
        const code = Math.floor(10000 + Math.random() * 90000).toString();
        document.getElementById('accessCode').value = code;
    }

    function goToStep(step) {
        if (step === 2) {
            // Validation step 1
            const title = document.getElementById('quizTitle').value.trim();
            const checkedClasses = document.querySelectorAll('input[name="class_ids[]"]:checked').length;
            
            if (!title) {
                alert('Vui lòng nhập tiêu đề bài làm.');
                return;
            }
            if (document.getElementById('inputCategory').value === 'test') {
                const duration = parseInt(document.getElementById('durationMinutes').value);
                const code = document.getElementById('accessCode').value.trim();
                if (isNaN(duration) || duration <= 0) {
                    alert('Vui lòng nhập thời gian làm bài hợp lệ.');
                    return;
                }
                if (code.length !== 5 || isNaN(parseInt(code))) {
                    alert('Mã truy cập làm bài phải chứa đúng 5 chữ số.');
                    return;
                }
            }

            document.getElementById('step_1').classList.add('d-none');
            document.getElementById('step_2').classList.remove('d-none');
            document.getElementById('stepIndicator_1').classList.remove('active');
            document.getElementById('stepIndicator_1').classList.add('completed');
            document.getElementById('stepIndicator_2').classList.add('active');

            // Render sample Part if L/R builder is empty
            if (document.getElementById('inputSkillType').value !== 'writing' && document.getElementById('partsContainer').children.length === 0) {
                const pId = addPart();
                addSection(pId);
            }
            reindexAllQuestions();
        } else {
            document.getElementById('step_2').classList.add('d-none');
            document.getElementById('step_1').classList.remove('d-none');
            document.getElementById('stepIndicator_2').classList.remove('active');
            document.getElementById('stepIndicator_1').classList.remove('completed');
            document.getElementById('stepIndicator_1').classList.add('active');
        }
    }

    // PDF & Image Preview
    function previewPdfFile(input) {
        const file = input.files ? input.files[0] : null;
        const previewBox = document.getElementById('pdfPreviewBox');
        if (!previewBox || !file) return;
        const fileURL = URL.createObjectURL(file);
        if (file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf')) {
            const iframe = document.createElement('iframe');
            iframe.src = `${fileURL}#toolbar=1`;
            iframe.width = '100%';
            iframe.height = '100%';
            iframe.style.cssText = 'border:none;min-height:440px;';
            previewBox.replaceChildren(iframe);
        } else if (file.type.startsWith('image/')) {
            const wrap = document.createElement('div');
            wrap.className = 'p-3 text-center w-100';
            const img = document.createElement('img');
            img.src = fileURL;
            img.className = 'img-fluid rounded shadow-sm';
            img.style.cssText = 'max-height:420px;object-fit:contain;';
            img.alt = 'Preview';
            wrap.appendChild(img);
            previewBox.replaceChildren(wrap);
        } else {
            const wrap = document.createElement('div');
            wrap.className = 'text-center p-3';
            wrap.id = 'pdfPlaceholder';
            const icon = document.createElement('span');
            icon.className = 'material-symbols-outlined fs-1 mb-2 text-danger';
            icon.textContent = 'error';
            const p = document.createElement('p');
            p.className = 'mb-0 fw-medium text-muted small';
            p.textContent = 'Định dạng không hỗ trợ. Vui lòng chọn file PDF hoặc hình ảnh đề bài.';
            wrap.append(icon, p);
            previewBox.replaceChildren(wrap);
        }
    }

    // Audio Preview
    function previewAudioFile(input) {
        const file = input.files[0];
        const previewBox = document.getElementById('audioPreviewBox');
        const audioElement = document.getElementById('audioElement');
        if (file) {
            const fileURL = URL.createObjectURL(file);
            audioElement.src = fileURL;
            previewBox.classList.remove('d-none');
        } else {
            previewBox.classList.add('d-none');
        }
    }

    // Writing rendering
    function renderWritingTasks() {
        const container = document.getElementById('writingTasksContainer');
        const count = parseInt(document.getElementById('writingTaskCount').value);
        container.replaceChildren();

        for (let i = 1; i <= count; i++) {
            const card = document.createElement('div');
            card.className = 'card card-body border p-3 mb-3 bg-light';

            const h6 = document.createElement('h6');
            h6.className = 'fw-bold mb-2 text-secondary';
            h6.textContent = `Task ${i}`;

            const desc = document.createElement('div');
            desc.className = 'text-muted small';
            const icon = document.createElement('span');
            icon.className = 'material-symbols-outlined align-middle fs-6 me-1';
            icon.textContent = 'info';
            desc.append(icon, document.createTextNode(' Học sinh sẽ xem đề bài (yêu cầu cụ thể) trực tiếp từ file PDF đính kèm bên trái và soạn thảo bài viết ở khung bên phải khi làm bài.'));

            card.append(h6, desc);
            container.appendChild(card);
        }
    }

    // Parts & Sections builder for Listening/Reading
    function addPart(title = null) {
        partCounter++;
        const partsContainer = document.getElementById('partsContainer');
        const partDiv = document.createElement('div');
        partDiv.className = 'part-card';
        partDiv.id = `partCard_${partCounter}`;
        partDiv.dataset.partId = partCounter;
        
        const partTitle = title || `Part ${partCounter}`;
        const partHeader = document.createElement('div');
        partHeader.className = 'part-card-header';

        const titleInput = document.createElement('input');
        titleInput.type = 'text';
        titleInput.name = `parts[${partCounter}][title]`;
        titleInput.value = partTitle;
        titleInput.className = 'form-control form-control-sm fw-bold border-0 bg-transparent p-0 text-primary fs-6';
        titleInput.style.width = 'auto';
        titleInput.required = true;

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'remove-btn';
        removeBtn.title = 'Xóa Part';
        const currentPartId = partCounter;
        removeBtn.onclick = () => removePart(currentPartId);
        const delIcon = document.createElement('span');
        delIcon.className = 'material-symbols-outlined';
        delIcon.textContent = 'delete';
        removeBtn.appendChild(delIcon);

        partHeader.append(titleInput, removeBtn);

        const secContainer = document.createElement('div');
        secContainer.className = 'sections-container';
        secContainer.id = `sectionsContainer_${partCounter}`;

        const addSecBtn = document.createElement('button');
        addSecBtn.type = 'button';
        addSecBtn.className = 'btn btn-xs btn-secondary rounded-pill fw-bold d-flex align-items-center gap-1 mx-auto mt-2';
        addSecBtn.style.fontSize = '0.75rem';
        addSecBtn.onclick = () => addSection(currentPartId);
        const addIcon = document.createElement('span');
        addIcon.className = 'material-symbols-outlined fs-6';
        addIcon.textContent = 'add';
        addSecBtn.append(addIcon, document.createTextNode(' Thêm Section'));

        partDiv.append(partHeader, secContainer, addSecBtn);
        partsContainer.appendChild(partDiv);
        reindexAllQuestions();
        return partCounter;
    }

    function removePart(partId) {
        if (confirm('Xóa Part này sẽ xóa toàn bộ sections và đáp án bên trong?')) {
            const el = document.getElementById(`partCard_${partId}`);
            if (el) {
                el.remove();
                reindexAllQuestions();
            }
        }
    }

    function addSection(partId, title = null, type = 'mcq_single', qCount = 5, optCount = 4, savedAnswers = null) {
        sectionCounter++;
        const container = document.getElementById(`sectionsContainer_${partId}`);
        const secDiv = document.createElement('div');
        secDiv.className = 'section-box';
        secDiv.id = `sectionBox_${sectionCounter}`;
        secDiv.dataset.sectionId = sectionCounter;

        const secTitle = escapeHtml(title || `Section ${container.children.length + 1}`);

        let typesHtml = '';
        for (const [key, val] of Object.entries(questionTypes)) {
            const sel = (key === type) ? 'selected' : '';
            typesHtml += `<option value="${key}" ${sel}>${val}</option>`;
        }

        const secDoc = new DOMParser().parseFromString(`
            <div class="d-flex justify-content-between align-items-center mb-2">
                <input type="text" name="parts[${partId}][sections][${sectionCounter}][title]" value="${secTitle}" class="form-control form-control-sm fw-bold border-0 bg-transparent p-0 text-dark small" style="width: auto;" required>
                <button type="button" class="remove-btn" onclick="removeSection(${sectionCounter})" title="Xóa Section">
                    <span class="material-symbols-outlined fs-6">delete</span>
                </button>
            </div>
            <div class="row g-2 mb-2">
                <div class="col-7">
                    <label class="form-label fw-bold text-muted" style="font-size: 0.65rem;">Dạng câu hỏi</label>
                    <select name="parts[${partId}][sections][${sectionCounter}][question_type]" class="form-select form-select-sm" onchange="changeQuestionType(${sectionCounter}, this.value)" required>
                        ${typesHtml}
                    </select>
                </div>
                <div class="col-5">
                    <label class="form-label fw-bold text-muted" style="font-size: 0.65rem;">Số câu hỏi</label>
                    <input type="number" name="parts[${partId}][sections][${sectionCounter}][question_count]" value="${qCount}" min="1" max="40" class="form-control form-control-sm" onchange="changeQuestionCount(${partId}, ${sectionCounter})" onkeyup="changeQuestionCount(${partId}, ${sectionCounter})">
                </div>
            </div>
            <div class="row g-2 mb-2 ${(type === 'mcq_single' || type === 'mcq_multiple') ? '' : 'd-none'}" id="optionCountWrapper_${sectionCounter}">
                <div class="col-12">
                    <label class="form-label fw-bold text-muted" style="font-size: 0.65rem;">Số lượng phương án lựa chọn (A-D, A-F...)</label>
                    <select name="parts[${partId}][sections][${sectionCounter}][option_count]" class="form-select form-select-sm" onchange="changeQuestionCount(${partId}, ${sectionCounter})">
                        <option value="4" ${optCount == 4 ? 'selected' : ''}>4 lựa chọn (A-D)</option>
                        <option value="5" ${optCount == 5 ? 'selected' : ''}>5 lựa chọn (A-E)</option>
                        <option value="6" ${optCount == 6 ? 'selected' : ''}>6 lựa chọn (A-F)</option>
                        <option value="8" ${optCount == 8 ? 'selected' : ''}>8 lựa chọn (A-H)</option>
                    </select>
                </div>
            </div>

            <!-- Khung đáp án -->
            <div class="answers-grid" id="answersGrid_${sectionCounter}"></div>
        `, 'text/html');
        secDiv.replaceChildren(...secDoc.body.childNodes);
        container.appendChild(secDiv);
        renderSectionAnswers(partId, sectionCounter, type, qCount, optCount, savedAnswers);
        return sectionCounter;
    }

    function removeSection(secId) {
        const el = document.getElementById(`sectionBox_${secId}`);
        if (el) {
            el.remove();
            reindexAllQuestions();
        }
    }

    function changeQuestionType(secId, type) {
        const optCountWrapper = document.getElementById(`optionCountWrapper_${secId}`);
        if (type === 'mcq_single' || type === 'mcq_multiple') {
            optCountWrapper.classList.remove('d-none');
        } else {
            optCountWrapper.classList.add('d-none');
        }
        
        // Cập nhật lại list đáp án
        const box = document.getElementById(`sectionBox_${secId}`);
        const partId = box.closest('.part-card').dataset.partId;
        changeQuestionCount(partId, secId);
    }

    function changeQuestionCount(partId, secId) {
        const sectionBox = document.getElementById(`sectionBox_${secId}`);
        const countInput = sectionBox.querySelector('input[type="number"]');
        let count = parseInt(countInput.value) || 0;
        
        if (count > 40) {
            count = 40;
            countInput.value = 40;
        }

        const type = sectionBox.querySelector('select[name*="[question_type]"]').value;
        const optSelect = sectionBox.querySelector('select[name*="[option_count]"]');
        const optCount = optSelect ? parseInt(optSelect.value) : 4;

        renderSectionAnswers(partId, secId, type, count, optCount, null);
    }

    function renderSectionAnswers(partId, secId, type, count, optCount, savedAnswers) {
        const grid = document.getElementById(`answersGrid_${secId}`);
        grid.replaceChildren();

        if (type === 'mcq_multiple') {
            const div = document.createElement('div');
            div.className = 'answer-item shadow-2xs w-100';
            
            let selectedList = [];
            if (savedAnswers && Array.isArray(savedAnswers)) {
                selectedList = savedAnswers.map(ans => (typeof ans === 'object' ? (ans.answer_text || '') : ans).trim()).filter(val => val !== '');
            }
            
            const lbl = document.createElement('label');
            lbl.className = 'd-block mb-1';
            lbl.textContent = `Đáp án nhóm câu (Chọn đúng ${count} đáp án):`;

            const multiOpts = document.createElement('div');
            multiOpts.className = 'mcq-multi-opts';
            multiOpts.id = `mcqMulti_${secId}`;

            for (let i = 0; i < optCount; i++) {
                const char = String.fromCharCode(65 + i);
                const isSel = selectedList.includes(char);
                const optSpan = document.createElement('span');
                optSpan.className = `mcq-multi-opt ${isSel ? 'selected' : ''}`.trim();
                optSpan.textContent = char;
                optSpan.onclick = function() { toggleTeacherMultiOpt(this, char, secId, count); };
                multiOpts.appendChild(optSpan);
            }

            const hiddenWrap = document.createElement('div');
            hiddenWrap.id = `hiddenInputs_${secId}`;

            div.append(lbl, multiOpts, hiddenWrap);
            grid.appendChild(div);
            
            syncTeacherMultiHidden(secId, count, partId);
        } else {
            for (let q = 1; q <= count; q++) {
                const div = document.createElement('div');
                div.className = 'answer-item shadow-2xs';
                
                let oldVal = '';
                if (savedAnswers && savedAnswers[q - 1]) {
                    oldVal = typeof savedAnswers[q - 1] === 'object' ? (savedAnswers[q - 1].answer_text || '') : savedAnswers[q - 1];
                }
                const oldValUpper = String(oldVal || '').trim().toUpperCase();

                const qLabel = document.createElement('label');
                qLabel.textContent = `Câu hỏi ${q}`;
                div.appendChild(qLabel);

                if (type === 'mcq_single') {
                    const sel = document.createElement('select');
                    sel.name = `parts[${partId}][sections][${secId}][answers][${q}]`;
                    sel.className = 'form-select form-select-sm';
                    const defOpt = document.createElement('option');
                    defOpt.value = '';
                    defOpt.textContent = '-- Chọn đáp án --';
                    sel.appendChild(defOpt);
                    for (let i = 0; i < optCount; i++) {
                        const char = String.fromCharCode(65 + i);
                        const opt = document.createElement('option');
                        opt.value = char;
                        opt.textContent = char;
                        if (char === oldValUpper) opt.selected = true;
                        sel.appendChild(opt);
                    }
                    div.appendChild(sel);
                } else if (type === 'true_false_ng') {
                    const sel = document.createElement('select');
                    sel.name = `parts[${partId}][sections][${secId}][answers][${q}]`;
                    sel.className = 'form-select form-select-sm';
                    const defOpt = document.createElement('option');
                    defOpt.value = '';
                    defOpt.textContent = '-- Chọn đáp án --';
                    sel.appendChild(defOpt);
                    [
                        { val: 'TRUE', label: 'True' },
                        { val: 'FALSE', label: 'False' },
                        { val: 'NOT GIVEN', label: 'Not Given' }
                    ].forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.val;
                        opt.textContent = item.label;
                        if (oldValUpper === item.val) opt.selected = true;
                        sel.appendChild(opt);
                    });
                    div.appendChild(sel);
                } else if (type === 'yes_no_ng') {
                    const sel = document.createElement('select');
                    sel.name = `parts[${partId}][sections][${secId}][answers][${q}]`;
                    sel.className = 'form-select form-select-sm';
                    const defOpt = document.createElement('option');
                    defOpt.value = '';
                    defOpt.textContent = '-- Chọn đáp án --';
                    sel.appendChild(defOpt);
                    [
                        { val: 'YES', label: 'Yes' },
                        { val: 'NO', label: 'No' },
                        { val: 'NOT GIVEN', label: 'Not Given' }
                    ].forEach(item => {
                        const opt = document.createElement('option');
                        opt.value = item.val;
                        opt.textContent = item.label;
                        if (oldValUpper === item.val) opt.selected = true;
                        sel.appendChild(opt);
                    });
                    div.appendChild(sel);
                } else {
                    const inp = document.createElement('input');
                    inp.type = 'text';
                    inp.name = `parts[${partId}][sections][${secId}][answers][${q}]`;
                    inp.className = 'form-control form-control-sm';
                    inp.placeholder = 'Nhập đáp án...';
                    inp.value = oldVal;
                    div.appendChild(inp);
                }

                grid.appendChild(div);
            }
        }

        reindexAllQuestions();
    }

    function toggleTeacherMultiOpt(element, char, secId, count) {
        const parent = element.parentElement;
        const selectedCount = parent.querySelectorAll('.mcq-multi-opt.selected').length;
        
        if (!element.classList.contains('selected') && selectedCount >= count) {
            alert(`Bạn chỉ được chọn đúng ${count} đáp án.`);
            return;
        }
        
        element.classList.toggle('selected');
        
        const box = document.getElementById(`sectionBox_${secId}`);
        const partId = box.closest('.part-card').dataset.partId;
        
        syncTeacherMultiHidden(secId, count, partId);
    }

    function syncTeacherMultiHidden(secId, count, partId) {
        const parent = document.getElementById(`mcqMulti_${secId}`);
        if (!parent) return;
        const container = document.getElementById(`hiddenInputs_${secId}`);
        container.replaceChildren();
        
        const selected = Array.from(parent.querySelectorAll('.mcq-multi-opt.selected')).map(el => el.textContent);
        
        for (let q = 1; q <= count; q++) {
            const val = selected[q - 1] || '';
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = `parts[${partId}][sections][${secId}][answers][${q}]`;
            hidden.value = val;
            container.appendChild(hidden);
        }
    }

    function reindexAllQuestions() {
        if (document.getElementById('inputSkillType').value === 'writing') return;

        let globalQ = 1;
        const partCards = document.querySelectorAll('#partsContainer .part-card');

        partCards.forEach((partCard) => {
            const sectionBoxes = partCard.querySelectorAll('.section-box');
            sectionBoxes.forEach((secBox) => {
                const type = secBox.querySelector('select[name*="[question_type]"]')?.value || 'mcq_single';
                const countInput = secBox.querySelector('input[name*="[question_count]"]');
                const count = parseInt(countInput?.value) || 0;

                if (type === 'mcq_multiple') {
                    const multiLabel = secBox.querySelector('.answer-item label');
                    if (multiLabel) {
                        const startQ = globalQ;
                        const endQ = globalQ + count - 1;
                        const rangeText = (count > 1) ? `(Câu ${startQ} - ${endQ})` : `(Câu ${startQ})`;
                        multiLabel.textContent = `Đáp án nhóm câu ${rangeText} - Chọn đúng ${count} đáp án:`;
                    }
                    globalQ += count;
                } else {
                    const answerItems = secBox.querySelectorAll('.answer-item');
                    answerItems.forEach(item => {
                        const label = item.querySelector('label');
                        if (label) {
                            label.textContent = `Câu hỏi ${globalQ}`;
                        }
                        globalQ++;
                    });
                }
            });
        });

        const total = globalQ - 1;
        const badge = document.getElementById('totalQuestionsCount');
        if (badge) {
            badge.textContent = `${total} / 40 câu`;
            if (total > 40) {
                badge.className = 'badge bg-danger rounded-pill fw-bold fs-6';
            } else {
                badge.className = 'badge bg-primary rounded-pill fw-bold fs-6';
            }
        }
    }

    function updateTotalQuestionCount() {
        reindexAllQuestions();
    }

    // ==========================================
    // QUICK IMPORT ENGINE & LOGIC
    // ==========================================
    let currentQuickPreset = 'listening';
    let quickImportParsedQuestions = [];
    let quickImportStructuredParts = [];

    function openQuickImportModal() {
        const skill = document.getElementById('inputSkillType').value;
        if (skill === 'reading') {
            setSplitPreset('reading');
        } else {
            setSplitPreset('listening');
        }
        const modalEl = document.getElementById('quickImportModal');
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    function handleWordFileInput(input) {
        const file = input.files[0];
        if (!file) return;

        if (file.name.endsWith('.docx')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const arrayBuffer = e.target.result;
                if (window.mammoth) {
                    mammoth.extractRawText({ arrayBuffer: arrayBuffer })
                        .then(function(result) {
                            document.getElementById('quickImportRawText').value = result.value;
                            triggerQuickImportParse();
                        })
                        .catch(function(err) {
                            alert('Không thể đọc file Word: ' + err.message);
                        });
                } else {
                    alert('Đang tải thư viện xử lý Word, vui lòng thử lại sau vài giây hoặc dán nội dung trực tiếp.');
                }
            };
            reader.readAsArrayBuffer(file);
        } else if (file.name.endsWith('.txt')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('quickImportRawText').value = e.target.result;
                triggerQuickImportParse();
            };
            reader.readAsText(file);
        } else {
            alert('Chỉ hỗ trợ file Word (.docx) hoặc file văn bản (.txt).');
        }
    }

    function setSplitPreset(preset) {
        currentQuickPreset = preset;
        document.querySelectorAll('.quick-preset-btn').forEach(btn => {
            btn.classList.remove('active', 'btn-primary');
            btn.classList.add('btn-outline-primary');
        });
        const activeBtn = document.getElementById('btnPreset_' + preset);
        if (activeBtn) {
            activeBtn.classList.add('active', 'btn-primary');
            activeBtn.classList.remove('btn-outline-primary');
        }
        triggerQuickImportParse();
    }

    function clearQuickImport() {
        document.getElementById('quickImportRawText').value = '';
        triggerQuickImportParse();
    }

    function loadQuickImportSample(type) {
        if (type === 'listening') {
            setSplitPreset('listening');
            document.getElementById('quickImportRawText').value = [
                "1. international airport", "2. 0903123456", "3. 250 dollars", "4. central park", "5. green street",
                "6. morning", "7. swimming", "8. passport", "9. coffee", "10. library",
                "11. A", "12. C", "13. B", "14. D", "15. A", "16. TRUE", "17. FALSE", "18. NOT GIVEN", "19. TRUE", "20. TRUE",
                "21. solar energy", "22. 15 percent", "23. water pollution", "24. atmosphere", "25. 2025",
                "26. temperature", "27. carbon dioxide", "28. ice sheet", "29. global warming", "30. ecosystems",
                "31. A", "32. B", "33. C", "34. A", "35. D", "36. FALSE", "37. TRUE", "38. NOT GIVEN", "39. TRUE", "40. FALSE"
            ].join('\n');
        } else {
            setSplitPreset('reading');
            document.getElementById('quickImportRawText').value = [
                "1. TRUE", "2. FALSE", "3. NOT GIVEN", "4. TRUE", "5. FALSE",
                "6. A", "7. B", "8. D", "9. C", "10. transport",
                "11. government", "12. investment", "13. economy",
                "14. YES", "15. NO", "16. NOT GIVEN", "17. YES", "18. NO",
                "19. A", "20. C", "21. B", "22. artificial intelligence",
                "23. healthcare", "24. diagnostic", "25. treatment", "26. security",
                "27. A", "28. D", "29. C", "30. B", "31. TRUE",
                "32. FALSE", "33. NOT GIVEN", "34. TRUE", "35. NOT GIVEN",
                "36. neural network", "37. database", "38. algorithms", "39. automation", "40. future"
            ].join('\n');
        }
        triggerQuickImportParse();
    }

    function triggerQuickImportParse() {
        const text = document.getElementById('quickImportRawText').value;
        quickImportParsedQuestions = parseNumberedList(text);
        quickImportStructuredParts = structureQuestionsByPreset(quickImportParsedQuestions, currentQuickPreset);
        renderQuickImportPreview(quickImportStructuredParts, quickImportParsedQuestions.length);
    }

    function parseNumberedList(text) {
        if (!text || !text.trim()) return [];

        const lines = text.split(/\r?\n/);
        const questions = [];
        let autoNum = 1;

        for (let rawLine of lines) {
            const line = rawLine.trim();
            if (!line) continue;

            // Kiểm tra nhiều câu trên 1 dòng: "1. A, 2. B, 3. C"
            const itemRegex = /(?:(?:Question|Câu|Q)?\s*(\d+)[\.\:\)\-–\s]\s*|\b(\d+)[\.\:\)\-–]\s*)([^\d,;]+(?:\d+%)?)(?:[,;\n]|$)/gi;
            let match;
            const lineMatches = [];
            while ((match = itemRegex.exec(line)) !== null) {
                const num = parseInt(match[1] || match[2]);
                const ans = (match[3] || '').trim();
                if (ans) {
                    lineMatches.push({ num: num, rawAns: ans });
                }
            }

            if (lineMatches.length > 1) {
                for (let item of lineMatches) {
                    questions.push(buildParsedQuestion(item.num || autoNum++, item.rawAns));
                }
            } else {
                // Đơn dòng
                const singleMatch = line.match(/^(?:(?:Question|Câu|Q)?\s*(\d+)[\.\:\)\-–\s]\s*|\b(\d+)[\.\:\)\-–\s]\s*)(.*)$/i);
                if (singleMatch) {
                    const num = parseInt(singleMatch[1] || singleMatch[2]);
                    const ans = (singleMatch[3] || '').trim();
                    if (ans) {
                        questions.push(buildParsedQuestion(num || autoNum++, ans));
                    }
                } else {
                    questions.push(buildParsedQuestion(autoNum++, line));
                }
            }
        }

        // Sắp xếp tăng dần theo số câu
        questions.sort((a, b) => a.num - b.num);
        return questions;
    }

    function buildParsedQuestion(num, rawAns) {
        let clean = rawAns.trim().replace(/[,;]+$/, '').trim();
        let type = 'fill_in';
        let stdAns = clean;
        const upper = clean.toUpperCase();

        if (/^(TRUE|FALSE|NOT GIVEN|T|F|NG)$/i.test(upper)) {
            type = 'true_false_ng';
            if (upper === 'T' || upper === 'TRUE') stdAns = 'TRUE';
            else if (upper === 'F' || upper === 'FALSE') stdAns = 'FALSE';
            else stdAns = 'NOT GIVEN';
        } else if (/^(YES|NO|Y|N)$/i.test(upper)) {
            type = 'yes_no_ng';
            if (upper === 'Y' || upper === 'YES') stdAns = 'YES';
            else if (upper === 'N' || upper === 'NO') stdAns = 'NO';
        } else if (/^[A-H]([\s,\/&]+[A-H])+$/i.test(upper) || /^[A-H]{2,3}$/i.test(upper)) {
            type = 'mcq_multiple';
            stdAns = upper.replace(/[^A-H]/gi, '').split('').join(', ');
        } else if (/^[A-H]$/i.test(upper)) {
            type = 'mcq_single';
            stdAns = upper;
        } else {
            type = 'fill_in';
            stdAns = clean;
        }

        return {
            num: num,
            rawAns: clean,
            val: stdAns,
            type: type,
            overrideType: null
        };
    }

    function structureQuestionsByPreset(questions, preset) {
        if (!questions || questions.length === 0) return [];
        const total = questions.length;
        const parts = [];

        if (preset === 'listening') {
            const partRanges = [
                { title: 'Part 1', start: 1, end: 10 },
                { title: 'Part 2', start: 11, end: 20 },
                { title: 'Part 3', start: 21, end: 30 },
                { title: 'Part 4', start: 31, end: Math.max(40, total) }
            ];
            for (let pr of partRanges) {
                const partQs = questions.filter(q => q.num >= pr.start && q.num <= pr.end);
                if (partQs.length > 0) {
                    parts.push({
                        title: pr.title,
                        sections: groupQuestionsIntoSections(partQs)
                    });
                }
            }
        } else if (preset === 'reading') {
            const passageRanges = [
                { title: 'Passage 1', start: 1, end: 13 },
                { title: 'Passage 2', start: 14, end: 26 },
                { title: 'Passage 3', start: 27, end: Math.max(40, total) }
            ];
            for (let pr of passageRanges) {
                const partQs = questions.filter(q => q.num >= pr.start && q.num <= pr.end);
                if (partQs.length > 0) {
                    parts.push({
                        title: pr.title,
                        sections: groupQuestionsIntoSections(partQs)
                    });
                }
            }
        } else if (preset === 'single') {
            parts.push({
                title: 'Part 1',
                sections: groupQuestionsIntoSections(questions)
            });
        } else {
            // 'auto'
            if (total <= 20) {
                parts.push({
                    title: 'Part 1',
                    sections: groupQuestionsIntoSections(questions)
                });
            } else {
                const half = Math.ceil(total / 2);
                parts.push({
                    title: 'Part 1',
                    sections: groupQuestionsIntoSections(questions.slice(0, half))
                });
                parts.push({
                    title: 'Part 2',
                    sections: groupQuestionsIntoSections(questions.slice(half))
                });
            }
        }

        return parts;
    }

    function groupQuestionsIntoSections(questions) {
        if (!questions || questions.length === 0) return [];
        const sections = [];
        let currentSec = null;

        for (let q of questions) {
            const qType = q.overrideType || q.type || 'mcq_single';
            if (!currentSec || currentSec.type !== qType) {
                if (currentSec) sections.push(finalizeSection(currentSec));
                currentSec = {
                    title: getDefaultSectionTitle(qType, sections.length + 1),
                    type: qType,
                    questions: [q]
                };
            } else {
                currentSec.questions.push(q);
            }
        }
        if (currentSec) sections.push(finalizeSection(currentSec));
        return sections;
    }

    function getDefaultSectionTitle(type, orderNum) {
        const names = {
            'mcq_single': 'Trắc nghiệm',
            'mcq_multiple': 'Chọn nhiều đáp án',
            'fill_in': 'Điền vào chỗ trống',
            'true_false_ng': 'True / False / Not Given',
            'yes_no_ng': 'Yes / No / Not Given',
            'matching': 'Nối cột',
            'short_answer': 'Trả lời ngắn'
        };
        return names[type] ? `Section ${orderNum}: ${names[type]}` : `Section ${orderNum}`;
    }

    function finalizeSection(sec) {
        let maxLetter = 'D';
        if (sec.type === 'mcq_single' || sec.type === 'mcq_multiple') {
            for (let q of sec.questions) {
                const val = (q.val || '').toUpperCase();
                for (let ch of val) {
                    if (ch >= 'A' && ch <= 'H' && ch > maxLetter) {
                        maxLetter = ch;
                    }
                }
            }
        }
        const optMap = { 'D': 4, 'E': 5, 'F': 6, 'G': 7, 'H': 8 };
        const optCount = optMap[maxLetter] || 4;

        return {
            title: sec.title,
            type: sec.type,
            count: sec.questions.length,
            optCount: optCount,
            questions: sec.questions,
            answers: sec.questions.map(q => q.val)
        };
    }

    function renderQuickImportPreview(structuredParts, totalQuestions) {
        const tbody = document.getElementById('quickImportPreviewBody');
        const badgeParsed = document.getElementById('badgeTotalParsed');
        const badgeParts = document.getElementById('badgeTotalParts');
        const badgeSecs = document.getElementById('badgeTotalSections');

        badgeParsed.textContent = `${totalQuestions} câu`;
        badgeParsed.className = (totalQuestions > 40) 
            ? 'badge rounded-pill fw-bold bg-danger text-white' 
            : 'badge rounded-pill fw-medium bg-primary-subtle text-primary border border-primary-subtle';

        badgeParts.textContent = `${structuredParts.length} Part`;
        
        let totalSecs = 0;
        structuredParts.forEach(p => totalSecs += p.sections.length);
        badgeSecs.textContent = `${totalSecs} Section`;

        if (!structuredParts || structuredParts.length === 0) {
            tbody.replaceChildren();
            const tr = document.createElement('tr');
            const td = document.createElement('td');
            td.colSpan = 4;
            td.className = 'text-center text-muted py-4';
            td.textContent = 'Chưa có dữ liệu';
            tr.appendChild(td);
            tbody.appendChild(tr);
            return;
        }

        let html = '';
        structuredParts.forEach((p, pIdx) => {
            p.sections.forEach((s, sIdx) => {
                s.questions.forEach(q => {
                    const curType = q.overrideType || q.type;
                    let typeSelectHtml = `<select class="form-select form-select-sm py-0 px-2 fw-semibold" style="font-size:0.75rem;" onchange="changePreviewQuestionType(${q.num}, this.value)">`;
                    for (const [tKey, tVal] of Object.entries(questionTypes)) {
                        const isSel = (tKey === curType) ? 'selected' : '';
                        typeSelectHtml += `<option value="${tKey}" ${isSel}>${tVal}</option>`;
                    }
                    typeSelectHtml += `</select>`;

                    html += `
                        <tr>
                            <td class="fw-bold text-center text-muted">${q.num}</td>
                            <td class="fw-bold text-primary font-monospace">${escapeHtml(q.val)}</td>
                            <td>${typeSelectHtml}</td>
                            <td>
                                <span class="badge bg-light text-secondary border extra-small">${escapeHtml(p.title)} &rsaquo; ${escapeHtml(s.title)}</span>
                            </td>
                        </tr>
                    `;
                });
            });
        });

        const parsedTbody = new DOMParser().parseFromString(`<table><tbody>${html}</tbody></table>`, 'text/html');
        tbody.replaceChildren(...parsedTbody.querySelector('tbody').childNodes);
    }

    function changePreviewQuestionType(qNum, newType) {
        const targetQ = quickImportParsedQuestions.find(q => q.num === qNum);
        if (targetQ) {
            targetQ.overrideType = newType;
            quickImportStructuredParts = structureQuestionsByPreset(quickImportParsedQuestions, currentQuickPreset);
            renderQuickImportPreview(quickImportStructuredParts, quickImportParsedQuestions.length);
        }
    }

    function applyQuickImportToQuiz() {
        if (!quickImportStructuredParts || quickImportStructuredParts.length === 0) {
            alert('Chưa có câu hỏi nào để áp dụng. Vui lòng dán danh sách đáp án trước.');
            return;
        }

        let totalQ = 0;
        quickImportStructuredParts.forEach(p => {
            p.sections.forEach(s => {
                totalQ += s.count;
            });
        });

        if (totalQ > 40) {
            alert('Tổng số câu hỏi không được vượt quá 40 câu (hiện tại: ' + totalQ + ' câu). Vui lòng giảm bớt câu hỏi.');
            return;
        }

        // Clear existing parts
        const partsContainer = document.getElementById('partsContainer');
        partsContainer.replaceChildren();
        partCounter = 0;
        sectionCounter = 0;

        // Build DOM
        for (let p of quickImportStructuredParts) {
            const partId = addPart(p.title);
            for (let s of p.sections) {
                const savedAnswers = s.answers.map(ans => ({ answer_text: ans }));
                addSection(partId, s.title, s.type, s.count, s.optCount, savedAnswers);
            }
        }

        updateTotalQuestionCount();

        // Close modal
        const modalEl = document.getElementById('quickImportModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        alert(`Đã áp dụng thành công ${totalQ} câu hỏi vào đề thi!`);
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#039;");
    }

    // Submit form validation
    document.getElementById('quizForm').addEventListener('submit', function(e) {
        // 1. Tiêu đề
        const titleInput = document.getElementById('quizTitle');
        const title = (titleInput?.value || '').trim();
        if (!title) {
            e.preventDefault();
            alert('Vui lòng nhập tiêu đề bài làm.');
            goToStep(1);
            titleInput?.focus();
            return;
        }

        // 2. Test config
        if (document.getElementById('inputCategory').value === 'test') {
            const duration = parseInt(document.getElementById('durationMinutes')?.value);
            const code = (document.getElementById('accessCode')?.value || '').trim();
            if (isNaN(duration) || duration <= 0) {
                e.preventDefault();
                alert('Vui lòng nhập thời gian làm bài hợp lệ (lớn hơn 0 phút).');
                goToStep(1);
                document.getElementById('durationMinutes')?.focus();
                return;
            }
            if (code.length !== 5 || isNaN(parseInt(code))) {
                e.preventDefault();
                alert('Mã truy cập bài kiểm tra phải chứa đúng 5 chữ số.');
                goToStep(1);
                document.getElementById('accessCode')?.focus();
                return;
            }
        }

        // 4. File PDF đề bài
        const pdfInput = document.getElementById('pdfFileInput');
        if (!pdfInput || !pdfInput.files || pdfInput.files.length === 0) {
            e.preventDefault();
            alert('Vui lòng chọn file PDF đề bài trước khi lưu.');
            goToStep(2);
            pdfInput?.focus();
            return;
        }

        const skill = document.getElementById('inputSkillType').value;

        // 5. File Audio nếu là bài Listening
        if (skill === 'listening') {
            const audioInput = document.getElementById('audioFileInput');
            if (!audioInput || !audioInput.files || audioInput.files.length === 0) {
                e.preventDefault();
                alert('Bài kiểm tra kỹ năng Listening cần tải lên file âm thanh (Audio MP3/WAV).');
                goToStep(2);
                audioInput?.focus();
                return;
            }
        }

        // 6. Số lượng câu hỏi (Reading / Listening)
        if (skill !== 'writing') {
            let total = 0;
            const countInputs = document.querySelectorAll('#answersBuilderSection input[name*="[question_count]"]');
            countInputs.forEach(input => {
                total += parseInt(input.value) || 0;
            });
            if (total === 0) {
                e.preventDefault();
                alert('Vui lòng thêm ít nhất 1 câu hỏi cho đề thi.');
                goToStep(2);
                return;
            }
            if (total > 40) {
                e.preventDefault();
                alert('Tổng số câu hỏi không được vượt quá 40 câu (hiện tại: ' + total + ' câu). Vui lòng giảm bớt câu hỏi.');
                goToStep(2);
                return;
            }

            // Verify MCQ Multiple values
            let mcqMultipleValid = true;
            document.querySelectorAll('#answersBuilderSection .section-box').forEach(box => {
                const type = box.querySelector('select[name*="[question_type]"]')?.value;
                if (type === 'mcq_multiple') {
                    const count = parseInt(box.querySelector('input[type="number"]')?.value) || 0;
                    const secId = box.dataset.sectionId;
                    const selectedCount = box.querySelectorAll(`#mcqMulti_${secId} .mcq-multi-opt.selected`).length;
                    if (selectedCount !== count) {
                        mcqMultipleValid = false;
                        const secTitle = box.querySelector('input[name*="[title]"]')?.value || 'Nhóm câu hỏi';
                        alert(`Vui lòng chọn đúng ${count} đáp án cho nhóm câu hỏi: "${secTitle}" (hiện tại đang chọn ${selectedCount}).`);
                    }
                }
            });
            if (!mcqMultipleValid) {
                e.preventDefault();
                return;
            }
        }
    });

    // Khởi động với giá trị cũ hoặc mặc định
    selectCategory('<?= e($oldCategory) ?>');
    selectSkill('<?= e($oldSkill) ?>');

    // Khởi tạo trạng thái dropdown chọn lớp
    const quizSearchInput = document.getElementById('quizClassSearchInput');
    if (quizSearchInput) {
        quizSearchInput.addEventListener('input', function() {
            const term = this.value.trim().toLowerCase();
            document.querySelectorAll('.quiz-class-option-item').forEach(item => {
                const name = item.dataset.name || '';
                if (!term || name.includes(term)) {
                    item.style.setProperty('display', 'flex', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });
        });
    }
    updateQuizClassDropdownText();

    // Khôi phục Parts & Sections cũ nếu có
    const oldPartsData = <?= !empty($old['parts']) ? json_encode($old['parts'], JSON_UNESCAPED_UNICODE) : 'null' ?>;
    if (oldPartsData && Object.keys(oldPartsData).length > 0 && document.getElementById('inputSkillType').value !== 'writing') {
        const partsCont = document.getElementById('partsContainer');
        if (partsCont) {
            partsCont.replaceChildren();
            partCounter = 0;
            sectionCounter = 0;
            for (const [pKey, pVal] of Object.entries(oldPartsData)) {
                const pId = addPart(pVal.title || null);
                if (pVal.sections) {
                    for (const [sKey, sVal] of Object.entries(pVal.sections)) {
                        const qCount = parseInt(sVal.question_count) || 5;
                        const optCount = parseInt(sVal.option_count) || 4;
                        const savedAnswers = [];
                        if (sVal.answers) {
                            for (let q = 1; q <= qCount; q++) {
                                savedAnswers.push({ answer_text: sVal.answers[q] || sVal.answers[q - 1] || '' });
                            }
                        }
                        addSection(pId, sVal.title || null, sVal.question_type || 'mcq_single', qCount, optCount, savedAnswers);
                    }
                }
            }
            reindexAllQuestions();
        }
    }
</script>