<?php
/**
 * Student - Làm bài kiểm tra (v2)
 * @var array $quiz
 * @var int $attemptCount
 */
$quiz = $quiz ?? [];
$skill = $quiz['skill_type'] ?? '';
$isTest = ($quiz['category'] ?? '') === 'test';
$duration = (int)($quiz['duration_minutes'] ?? 0);
$maxPlays = (int)($quiz['audio_max_plays'] ?? 0);
$isPracticeMode = $isPracticeMode ?? false;
?>

<!-- SweetAlert2 for modern alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* Hide student dashboard layout elements on take quiz page to enter focus mode */
    #studentSidebar, .student-sidebar, .student-topbar, .topbar-toggle-btn, .sidebar-collapse-btn, .student-footer, .footer-custom {
        display: none !important;
    }
    
    /* Expand main wrapper to full width and height */
    #studentMainWrapper, .student-main-wrapper {
        margin-left: 0 !important;
        padding-left: 16px !important;
        padding-right: 16px !important;
        padding-top: 16px !important;
        padding-bottom: 12px !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    /* Maximize container height by stripping outer layout padding/margin */
    .container, .container-fluid, main, .content, .py-4, .my-4 {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }

    /* Sticky Topbar */
    .take-topbar {
        position: sticky;
        top: 0;
        z-index: 1020;
        background: var(--surface);
        padding-top: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--outline-variant);
        margin-bottom: 14px !important;
        backdrop-filter: blur(8px);
    }

    /* Full height split screen layout */
    .take-container {
        display: flex;
        gap: 16px;
        height: calc(100vh - 125px);
        min-height: 650px;
        transition: all 0.2s ease;
    }
    .take-left {
        flex: 1.8;
        background: var(--surface-container-low);
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow-y: auto;
    }
    .take-right {
        flex: 1;
        background: white;
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }
    .embed-box {
        flex: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--outline-variant);
        background: white;
    }
    
    /* Tabs styling for Parts/Tasks */
    .nav-pills-custom {
        display: flex;
        gap: 8px;
        border-bottom: 2px solid var(--outline-variant);
        padding-bottom: 10px;
        margin-bottom: 16px;
    }
    .nav-pills-custom .nav-link {
        border-radius: 50px;
        padding: 6px 18px;
        font-weight: 700;
        font-size: 0.82rem;
        background: var(--surface-container-high);
        color: var(--on-surface-variant);
        border: 1px solid var(--outline-variant);
        transition: all 0.2s;
        cursor: pointer;
    }
    .nav-pills-custom .nav-link.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    /* Section & Question Card */
    .section-card {
        background: var(--surface-container-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
    }
    .q-card {
        background: white;
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 12px;
    }
    .q-number-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 24px;
        border-radius: 50px;
        padding: 0 8px;
        background-color: var(--primary);
        color: white;
        font-weight: 700;
        font-size: 0.72rem;
        margin-right: 8px;
    }

    /* Question Inputs option label */
    .opt-label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 14px;
        border-radius: 6px;
        border: 1.5px solid var(--outline-variant);
        cursor: pointer;
        transition: all 0.15s;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .opt-label:hover {
        border-color: var(--primary);
        background: rgba(26,52,100,0.03);
    }
    .opt-label.selected {
        border-color: var(--primary);
        background-color: var(--primary-container);
        color: var(--on-primary-container);
    }
    .opt-label input {
        accent-color: var(--primary);
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    /* Timer styles */
    .timer-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--primary);
        padding: 6px 14px;
        border-radius: 50px;
        background: var(--primary-container);
        border: 1.5px solid var(--primary);
        transition: all 0.3s ease;
    }
    .timer-badge.warning {
        color: #d97706;
        background: rgba(245, 158, 11, 0.15);
        border-color: #d97706;
    }
    .timer-badge.danger {
        color: #dc2626 !important;
        background: rgba(239, 68, 68, 0.15) !important;
        border-color: #dc2626 !important;
        animation: timerPulse 1s infinite alternate;
    }
    @keyframes timerPulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.4); }
        100% { transform: scale(1.04); box-shadow: 0 0 12px 2px rgba(220, 38, 38, 0.3); }
    }

    /* Writing Textarea */
    .writing-area {
        width: 100%;
        min-height: 380px;
        border: 1.5px solid var(--outline-variant);
        border-radius: 8px;
        padding: 16px;
        font-size: 0.95rem;
        line-height: 1.7;
        resize: vertical;
    }
    .writing-area:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(26,52,100,0.08);
    }
    .word-count-bar {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--outline);
    }

    /* ─── DARK MODE FULL SUPPORT ─── */
    [data-theme="dark"] body {
        background-color: #0b1120 !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] .take-topbar {
        background: #0f172a !important;
        border-color: #1e293b !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] .take-left {
        background: #0f172a !important;
        border-color: #1e293b !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .take-right {
        background: #0f172a !important;
        border-color: #1e293b !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .embed-box {
        background: #0b1120 !important;
        border-color: #334155 !important;
    }
    [data-theme="dark"] .section-card {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .q-card {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .opt-label {
        background: #0f172a !important;
        border-color: #334155 !important;
        color: #cbd5e1 !important;
    }
    [data-theme="dark"] .opt-label:hover {
        border-color: #38bdf8 !important;
        background: rgba(56, 189, 248, 0.08) !important;
        color: #ffffff !important;
    }
    [data-theme="dark"] .opt-label.selected {
        border-color: #38bdf8 !important;
        background-color: rgba(14, 165, 233, 0.25) !important;
        color: #38bdf8 !important;
    }
    [data-theme="dark"] .writing-area {
        background: #0b1120 !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] .dropdown-menu {
        background: #1e293b !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }
    [data-theme="dark"] .timer-badge {
        background: rgba(14, 165, 233, 0.15) !important;
        border-color: #0284c7 !important;
        color: #38bdf8 !important;
    }
    [data-theme="dark"] .timer-badge.warning {
        color: #fbbf24 !important;
        background: rgba(245, 158, 11, 0.2) !important;
        border-color: #f59e0b !important;
    }
    [data-theme="dark"] .timer-badge.danger {
        color: #f87171 !important;
        background: rgba(239, 68, 68, 0.25) !important;
        border-color: #ef4444 !important;
    }
    [data-theme="dark"] .bg-light {
        background-color: #1e293b !important;
        border-color: #334155 !important;
        color: #e2e8f0 !important;
    }
    [data-theme="dark"] .text-dark {
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .text-secondary, [data-theme="dark"] .text-muted {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .form-control, [data-theme="dark"] .form-select {
        background-color: #0b1120 !important;
        border-color: #334155 !important;
        color: #f8fafc !important;
    }

    /* ─── MOBILE RESPONSIVE TABS & CONTAINER ─── */
    .take-mobile-nav {
        display: none;
    }
    @media (max-width: 991.98px) {
        .take-mobile-nav {
            display: flex !important;
            margin-bottom: 12px;
            position: sticky;
            top: 60px;
            z-index: 1015;
        }
        .take-container {
            flex-direction: column !important;
            height: auto !important;
            min-height: auto !important;
            gap: 12px;
        }
        .take-left, .take-right {
            width: 100% !important;
            height: calc(100vh - 210px) !important;
            min-height: 460px !important;
            border-radius: 12px;
        }
        .take-left.mobile-hidden, .take-right.mobile-hidden {
            display: none !important;
        }
        .take-topbar {
            padding: 8px 0;
            gap: 8px !important;
        }
    }
</style>

<?php if ($isPracticeMode): ?>
<div class="alert alert-warning d-flex align-items-center gap-2 rounded-4 border-0 shadow-sm mb-3" style="background:#FFF3E0;color:#8a5a00;">
    <span class="material-symbols-outlined">info</span>
    <div>
        <strong>Chế độ Luyện tập lại.</strong> Bạn đã dùng hết lượt làm chính thức của bài này.
        Bạn vẫn có thể xem lại đề và luyện tập tự do — điểm lần này <u>sẽ không</u> tính vào kết quả/điểm chính thức của lớp.
    </div>
</div>
<?php endif; ?>

<!-- Offline Alert Banner -->
<div id="offlineNoticeBanner" class="alert alert-danger d-none align-items-center gap-2 rounded-3 border-0 shadow mb-2 py-2 px-3" style="background:#dc2626; color:#ffffff;">
    <span class="material-symbols-outlined fs-5">wifi_off</span>
    <div class="small fw-semibold flex-grow-1">
        <strong>Mất kết nối Internet!</strong> Bài làm của bạn đang được tự động lưu an toàn trên máy tính này. Vui lòng kiểm tra lại đường truyền và tuyệt đối không tải lại trang!
    </div>
    <span class="badge bg-white text-danger fw-bold px-2 py-1">OFFLINE</span>
</div>

<!-- Sticky Top bar -->
<div class="take-topbar d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('student/quizzes') ?>" id="btnExitQuiz" class="btn btn-outline-secondary rounded-pill px-3 py-1 fw-bold d-flex align-items-center gap-1 shadow-sm" style="font-size: 0.85rem;" title="Rời phòng thi">
            <span class="material-symbols-outlined fs-6">arrow_back</span> Thoát
        </a>
        <div>
            <h5 class="fw-bold text-dark m-0 d-flex align-items-center gap-2 flex-wrap">
                <?php if ($skill === 'listening'): ?>🎧 Listening
                <?php elseif ($skill === 'reading'): ?>📖 Reading
                <?php else: ?>✍️ Writing<?php endif; ?>
                : <span class="d-inline-block text-truncate" style="max-width: 320px;"><?= e($quiz['title']) ?></span>
            </h5>
            <div class="text-secondary small mt-0.5 d-flex align-items-center gap-2">
                <span><i class="fas fa-list-check me-1"></i><?= $skill === 'writing' ? (int)($quiz['writing_task_count'] ?? 1) . ' Tasks' : (int)($quiz['total_questions'] ?? 0) . ' Câu' ?></span>
                <?php if ($skill !== 'writing'): ?>
                    <span class="text-muted">•</span>
                    <div class="d-inline-flex align-items-center gap-1">
                        <div class="progress" style="width: 70px; height: 6px; border-radius: 99px; background: rgba(0,0,0,0.08);">
                            <div id="quizProgressBar" class="progress-bar bg-success" role="progressbar" style="width: 0%; border-radius: 99px; transition: width 0.3s ease;"></div>
                        </div>
                        <span id="quizProgressPercent" class="fw-bold text-success" style="font-size: 0.72rem;">0%</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="d-flex align-items-center gap-2 flex-wrap ms-auto">
        <!-- Network connectivity status badge -->
        <div id="networkStatusBadge" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 d-flex align-items-center gap-1" title="Trạng thái kết nối mạng">
            <span id="networkStatusDot" class="spinner-grow spinner-grow-sm text-success" style="width: 7px; height: 7px;" role="status"></span>
            <span id="networkStatusText" class="small fw-bold">Online</span>
        </div>

        <?php if ($isTest && $duration > 0): ?>
            <div class="timer-badge" id="timerContainer" title="Thời gian còn lại">
                <span class="material-symbols-outlined align-middle fs-5">schedule</span>
                <span id="timerText">--:--</span>
            </div>
        <?php endif; ?>

        <?php if ($skill !== 'writing'): ?>
            <!-- Progress Navigator Dropdown -->
            <div class="dropdown" id="progressDropdownWrapper">
                <button class="btn btn-outline-primary dropdown-toggle rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-sm" type="button" id="progressDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside" style="font-size: 0.85rem;">
                    <span class="material-symbols-outlined fs-5">assignment_turned_in</span>
                    <span class="d-none d-sm-inline">Tiến trình: </span><span id="progressCompletedCount">0</span>/<span id="progressTotalCount">0</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-3 shadow" aria-labelledby="progressDropdownBtn" style="width: 290px; max-height: 400px; overflow-y: auto; border-radius: 12px; border-color: var(--outline-variant);">
                    <h6 class="fw-bold mb-3 pb-2 border-bottom text-dark d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined text-primary fs-5">fact_check</span>
                        Tiến trình làm bài
                    </h6>
                    <div class="d-flex flex-wrap gap-2" id="progressGrid">
                        <!-- Javascript will dynamically populate question buttons here -->
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <button type="button" onclick="confirmQuizSubmit()" class="btn btn-success rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-sm" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-5">send</span> Nộp bài
        </button>
    </div>
</div>

<!-- Mobile Tab Switcher (Visible on screens < 992px) -->
<div class="take-mobile-nav w-100">
    <div class="btn-group w-100 shadow-sm rounded-pill p-1 bg-white border" id="takeMobileTabGroup" style="border-radius: 50px;">
        <button type="button" class="btn btn-sm rounded-pill fw-bold active btn-primary" id="btnMobilePaneLeft" onclick="switchMobilePane('left')">
            <span class="material-symbols-outlined align-middle fs-6 me-1">menu_book</span> Đề bài & Audio
        </button>
        <button type="button" class="btn btn-sm rounded-pill fw-bold text-secondary" id="btnMobilePaneRight" onclick="switchMobilePane('right')">
            <span class="material-symbols-outlined align-middle fs-6 me-1">edit_note</span> Phiếu làm bài (<span id="mobileAnsweredCount">0</span>)
        </button>
    </div>
</div>

<form id="takeQuizForm" method="POST" action="<?= url('student/quizzes/' . $quiz['id'] . '/submit') ?>">
    <?= csrfField() ?>
    <div class="take-container">
        
        <!-- Left Pane: PDF Exam paper & Audio -->
        <div class="take-left shadow-sm">
            <h6 class="fw-bold m-0 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined text-primary">picture_as_pdf</span> Tài liệu đề thi
            </h6>

            <?php if (has_valid_pdf($quiz['pdf_url'] ?? '')): ?>
                <div class="embed-box">
                    <iframe src="<?= url($quiz['pdf_url']) ?>#toolbar=1" width="100%" height="100%" style="border:none;"></iframe>
                </div>
            <?php else: ?>
                <div class="border border-dashed rounded-4 p-4 text-center bg-light my-auto">
                    <span class="material-symbols-outlined text-warning mb-2" style="font-size: 2.5rem;">file_present</span>
                    <h6 class="fw-bold text-dark mb-1">Chưa có file đề thi PDF</h6>
                    <p class="text-muted small mb-0">Tài liệu đề thi chưa được tải lên hoặc file không khả dụng. Vui lòng liên hệ giáo viên bộ môn để được hỗ trợ cập nhật đề bài.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Pane: Answer forms -->
        <div class="take-right shadow-sm">
            
            <?php if ($skill === 'listening' && !empty($quiz['audio_url'])): ?>
                <div class="bg-light p-3 rounded-3 border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fw-bold small text-warning">🔊 Audio Player:</label>
                        <?php if ($maxPlays > 0): ?>
                            <span class="badge bg-secondary rounded-pill small" id="audioPlaysBadge">Số lần phát: 0 / <?= $maxPlays ?></span>
                        <?php endif; ?>
                    </div>
                    <audio id="listeningAudio" src="<?= url($quiz['audio_url']) ?>" controls class="w-100"></audio>
                </div>
            <?php endif; ?>
            
            <?php if ($skill === 'writing'): ?>
                <!-- Writing Tasks Sheets -->
                <div class="nav-pills-custom">
                    <?php 
                    $taskCount = (int)($quiz['writing_task_count'] ?? 1);
                    for ($t = 1; $t <= $taskCount; $t++): ?>
                        <div class="nav-link <?= $t === 1 ? 'active' : '' ?>" id="tabBtn_task_<?= $t ?>" onclick="switchTab('task', <?= $t ?>, <?= $taskCount ?>)">
                            Task <?= $t ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="flex-grow-1 overflow-auto pe-1">
                    <?php for ($t = 1; $t <= $taskCount; $t++): ?>
                        <div class="tab-content-panel <?= $t === 1 ? '' : 'd-none' ?>" id="tabContent_task_<?= $t ?>">
                            <h6 class="fw-bold text-dark mb-2">Bài làm Task <?= $t ?>:</h6>
                            <textarea name="writing[<?= $t ?>]" id="writingArea_<?= $t ?>" class="writing-area mb-2" placeholder="Viết câu trả lời của bạn tại đây..." oninput="updateWordCount(<?= $t ?>)"></textarea>
                            <div class="word-count-bar">
                                <span class="material-symbols-outlined align-middle fs-6 me-1">format_list_numbered</span>
                                Số lượng từ: <strong id="wordCountText_<?= $t ?>">0</strong> từ
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

            <?php else: ?>
                <!-- Listening / Reading Answer Sheet -->
                <div class="nav-pills-custom">
                    <?php 
                    $parts = $quiz['parts'] ?? [];
                    foreach ($parts as $pi => $part): ?>
                        <div class="nav-link <?= $pi === 0 ? 'active' : '' ?>" id="tabBtn_part_<?= $part['id'] ?>" onclick="switchTab('part', <?= $part['id'] ?>, null)">
                            Part <?= $pi + 1 ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex-grow-1 overflow-auto pe-1" id="answersFormContainer">
                    <?php 
                    $globalQuestionNumber = 0;
                    foreach ($parts as $pi => $part): ?>
                        <div class="tab-content-panel <?= $pi === 0 ? '' : 'd-none' ?>" id="tabContent_part_<?= $part['id'] ?>">
                            <?php foreach ($part['sections'] as $section): ?>
                                <div class="section-card p-3 mb-3 border rounded-3 bg-white">
                                    <div class="fw-bold text-dark border-bottom pb-1 mb-3" style="font-size: 0.95rem;">
                                        <?= e($section['title']) ?>
                                    </div>
                                    
                                    <div class="d-flex flex-column gap-2">
                                        <?php 
                                        $qCount = (int)$section['question_count'];
                                        $type = $section['question_type'];
                                        $optCount = (int)($section['option_count'] ?? 4);

                                        if ($type === 'mcq_multiple'): 
                                            $startQ = $globalQuestionNumber + 1;
                                            $endQ = $globalQuestionNumber + $qCount;
                                            $globalQuestionNumber += $qCount;
                                        ?>
                                            <div class="q-card p-3 border rounded-3 bg-light mb-2">
                                                <div class="fw-bold text-dark mb-2" style="font-size: 0.85rem;">
                                                    <span class="q-number-badge m-0 me-1" style="min-width: 22px; height: 22px; border-radius: 50px; padding: 0 6px; font-size: 0.7rem;"><?= $startQ ?>-<?= $endQ ?></span>
                                                    Chọn đúng <?= $qCount ?> đáp án cho các câu <?= $startQ ?> - <?= $endQ ?>:
                                                </div>
                                                
                                                <div class="mcq-multi-opts-container d-flex flex-wrap gap-2" data-section="<?= $section['id'] ?>" data-start="<?= $startQ ?>" data-limit="<?= $qCount ?>">
                                                    <?php for ($o = 0; $o < $optCount; $o++): 
                                                        $char = chr(65 + $o);
                                                    ?>
                                                        <label class="opt-label m-0 py-1 px-3" style="font-size: 0.8rem;" onclick="toggleCheckbox(event, this)">
                                                            <input type="checkbox" value="<?= $char ?>">
                                                            <?= $char ?>
                                                        </label>
                                                    <?php endfor; ?>
                                                </div>
                                                
                                                <div class="hidden-mcq-group-inputs" id="mcqGroupInputs_<?= $section['id'] ?>">
                                                    <?php for ($i = 0; $i < $qCount; $i++): ?>
                                                        <input type="hidden" data-qnum="<?= $startQ + $i ?>" name="answers[<?= $section['id'] ?>][<?= $startQ + $i ?>]" id="hiddenMcq_<?= $section['id'] ?>_<?= $startQ + $i ?>" class="hidden-mcq-multi" data-index="<?= $i ?>">
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <?php 
                                            for ($q = 1; $q <= $qCount; $q++): 
                                                $globalQuestionNumber++;
                                            ?>
                                                <div class="d-flex align-items-center justify-content-between gap-3 py-2 border-bottom flex-wrap" style="border-bottom-style: dashed !important; border-bottom-color: rgba(0,0,0,0.08) !important;">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="q-number-badge m-0" style="width: 22px; height: 22px; font-size: 0.7rem;"><?= $globalQuestionNumber ?></span>
                                                        <span class="fw-bold text-secondary small">Câu <?= $globalQuestionNumber ?></span>
                                                    </div>

                                                    <?php if ($type === 'mcq_single'): ?>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <?php for ($o = 0; $o < $optCount; $o++): 
                                                                $char = chr(65 + $o);
                                                            ?>
                                                                <label class="opt-label m-0 py-1 px-3" style="font-size: 0.8rem;" onclick="selectRadio(this)">
                                                                    <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $section['id'] ?>][<?= $q ?>]" value="<?= $char ?>">
                                                                    <?= $char ?>
                                                                </label>
                                                            <?php endfor; ?>
                                                        </div>

                                                    <?php elseif ($type === 'true_false_ng'): ?>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <?php foreach (['TRUE', 'FALSE', 'NOT GIVEN'] as $opt): ?>
                                                                <label class="opt-label m-0 py-1 px-2" style="font-size: 0.75rem;" onclick="selectRadio(this)">
                                                                    <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $section['id'] ?>][<?= $q ?>]" value="<?= $opt ?>">
                                                                    <?= e(ucfirst(strtolower($opt))) ?>
                                                                </label>
                                                            <?php endforeach; ?>
                                                        </div>

                                                    <?php elseif ($type === 'yes_no_ng'): ?>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <?php foreach (['YES', 'NO', 'NOT GIVEN'] as $opt): ?>
                                                                <label class="opt-label m-0 py-1 px-2" style="font-size: 0.75rem;" onclick="selectRadio(this)">
                                                                    <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $section['id'] ?>][<?= $q ?>]" value="<?= $opt ?>">
                                                                    <?= e(ucfirst(strtolower($opt))) ?>
                                                                </label>
                                                            <?php endforeach; ?>
                                                        </div>

                                                    <?php else: ?>
                                                        <div class="flex-grow-1" style="max-width: 250px;">
                                                            <input type="text" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $section['id'] ?>][<?= $q ?>]" class="form-control form-control-sm border-0 border-bottom bg-transparent rounded-0 shadow-none px-2" placeholder="Gõ câu trả lời của bạn..." oninput="updateProgress()" style="border-bottom: 1.5px solid var(--outline-variant) !important; font-size: 0.85rem;">
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endfor; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Progress summary -->
            <?php if ($skill !== 'writing'): ?>
                <div class="mt-3 p-3 rounded bg-light border d-flex justify-content-between align-items-center">
                    <span class="fw-bold small">Tiến trình làm bài:</span>
                    <span class="badge bg-secondary rounded-pill fw-bold" id="quizAnswersProgress">Đã trả lời: 0 / <?= (int)$quiz['total_questions'] ?> câu</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>

<script>
    // Tab switching
    function switchTab(type, id, total) {
        if (type === 'task') {
            for (let i = 1; i <= total; i++) {
                document.getElementById(`tabBtn_task_${i}`).classList.toggle('active', i === id);
                document.getElementById(`tabContent_task_${i}`).classList.toggle('d-none', i !== id);
            }
        } else {
            // Part tab
            document.querySelectorAll('.nav-pills-custom .nav-link').forEach(btn => {
                const btnId = btn.id.replace('tabBtn_part_', '');
                btn.classList.toggle('active', parseInt(btnId) === id);
            });
            document.querySelectorAll('[id^="tabContent_part_"]').forEach(pane => {
                const paneId = pane.id.replace('tabContent_part_', '');
                pane.classList.toggle('d-none', parseInt(paneId) !== id);
            });
        }
    }

    // Radio button styling toggle
    function selectRadio(label) {
        const input = label.querySelector('input[type="radio"]');
        const name = input.name;
        
        // Unselect others with same name
        document.querySelectorAll(`input[name="${name}"]`).forEach(inp => {
            inp.closest('.opt-label').classList.remove('selected');
        });

        label.classList.add('selected');
        input.checked = true;
        updateProgress();
    }

    // Checkbox styling toggle
    function toggleCheckbox(event, label) {
        const input = label.querySelector('input[type="checkbox"]');
        const container = label.closest('.mcq-multi-opts-container');
        const limit = parseInt(container.dataset.limit) || 2;

        if (event.target.tagName === 'INPUT') {
            // Clicked directly on the checkbox - browser already toggled input.checked
            const checkedCount = container.querySelectorAll('input[type="checkbox"]:checked').length;
            if (checkedCount > limit) {
                // Exceeded limit - undo the browser toggle
                input.checked = false;
                alert(`Bạn chỉ được phép chọn tối đa ${limit} đáp án.`);
                event.stopPropagation();
                return;
            }
            label.classList.toggle('selected', input.checked);
            updateMultiChoiceHidden(input);
            return;
        }

        // Clicked on label body - toggle manually
        const checkedCount = container.querySelectorAll('input[type="checkbox"]:checked').length;
        if (!input.checked && checkedCount >= limit) {
            alert(`Bạn chỉ được phép chọn tối đa ${limit} đáp án.`);
            return;
        }

        input.checked = !input.checked;
        label.classList.toggle('selected', input.checked);
        updateMultiChoiceHidden(input);
    }

    // MCQ Multiple hidden sync
    function updateMultiChoiceHidden(checkbox) {
        const container = checkbox.closest('.mcq-multi-opts-container');
        const sectionId = container.dataset.section;
        const limit = parseInt(container.dataset.limit) || 2;

        const selectedVals = Array.from(container.querySelectorAll('input[type="checkbox"]:checked')).map(cb => cb.value);
        
        const groupContainer = document.getElementById(`mcqGroupInputs_${sectionId}`);
        if (groupContainer) {
            const hiddenInputs = groupContainer.querySelectorAll('.hidden-mcq-multi');
            hiddenInputs.forEach((hiddenInput, index) => {
                hiddenInput.value = selectedVals[index] || '';
            });
        }
        
        updateProgress();
    }

    // Audio player plays count tracker and test mode controls
    let playsCount = 0;
    const maxAudioPlays = <?= $maxPlays ?>;
    const audioEl = document.getElementById('listeningAudio');

    if (audioEl) {
        const isTestMode = <?= $isTest ? 'true' : 'false' ?>;
        
        if (isTestMode) {
            // Auto play on load or gesture
            const startPlaying = () => {
                if (audioEl.src !== '') {
                    audioEl.play().catch(err => {
                        console.log("Autoplay waiting for user gesture...");
                    });
                }
            };
            startPlaying();
            document.addEventListener('click', startPlaying, { once: true });
            document.addEventListener('keydown', startPlaying, { once: true });

            // Prevent pausing
            audioEl.addEventListener('pause', function(e) {
                if (audioEl.currentTime < audioEl.duration && audioEl.src !== '') {
                    audioEl.play();
                }
            });

            // Prevent seeking (rewind/fast-forward)
            let lastTime = 0;
            audioEl.addEventListener('timeupdate', function() {
                if (!audioEl.seeking) {
                    lastTime = audioEl.currentTime;
                }
            });
            audioEl.addEventListener('seeking', function() {
                const delta = audioEl.currentTime - lastTime;
                if (Math.abs(delta) > 1.5) {
                    audioEl.currentTime = lastTime;
                }
            });
        }

        if (maxAudioPlays > 0) {
            audioEl.addEventListener('ended', function() {
                playsCount++;
                const badge = document.getElementById('audioPlaysBadge');
                if (badge) {
                    badge.textContent = `Số lần phát: ${playsCount} / ${maxAudioPlays}`;
                }

                if (playsCount >= maxAudioPlays) {
                    audioEl.pause();
                    audioEl.src = '';
                    audioEl.load();
                    
                    if (badge) {
                        badge.className = 'badge bg-danger rounded-pill small';
                        badge.textContent = 'Đã hết lượt nghe';
                    }
                }
            });
        }
    }

    // Word counter for Writing Tasks
    function updateWordCount(taskId) {
        const textarea = document.getElementById(`writingArea_${taskId}`);
        const wordsText = document.getElementById(`wordCountText_${taskId}`);
        const text = textarea.value.trim();
        
        if (text === '') {
            wordsText.textContent = '0';
            return;
        }

        const count = text.split(/\s+/).filter(word => word.length > 0).length;
        wordsText.textContent = count;
    }

    // Initialize Progress Navigator Dropdown Grid
    function initProgressGrid() {
        const totalQ = <?= (int)($quiz['total_questions'] ?? 0) ?>;
        const grid = document.getElementById('progressGrid');
        if (!grid || totalQ === 0) return;

        grid.innerHTML = '';
        for (let i = 1; i <= totalQ; i++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.id = `progressBtn_${i}`;
            btn.className = 'btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center fw-bold';
            btn.style.width = '38px';
            btn.style.height = '38px';
            btn.style.fontSize = '0.85rem';
            btn.style.borderRadius = '8px';
            btn.textContent = i;
            btn.onclick = function() {
                jumpToQuestion(i);
            };
            grid.appendChild(btn);
        }
    }

    // Scroll to the specific question
    function jumpToQuestion(qNum) {
        // Find input with data-qnum
        const el = document.querySelector(`[data-qnum="${qNum}"]`);
        if (el) {
            // Find parent tab content panel (Part tab) to auto switch if it's hidden
            const tabContent = el.closest('.tab-content-panel');
            if (tabContent && tabContent.classList.contains('d-none')) {
                const match = tabContent.id.match(/tabContent_part_(\d+)/);
                if (match) {
                    const partId = parseInt(match[1]);
                    switchTab('part', partId, null);
                }
            }

            // Find closest parent wrapper to highlight or scroll to
            const parent = el.closest('.py-2') || el.closest('.q-card') || el;
            parent.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Focus if it's text input
            if (el.type === 'text') {
                el.focus();
            } else {
                // Highlight the group visually for a brief moment
                parent.style.backgroundColor = 'rgba(22, 83, 142, 0.1)';
                parent.style.transition = 'background-color 0.3s ease';
                setTimeout(() => {
                    parent.style.backgroundColor = '';
                }, 1500);
            }
        }
    }

    // Answer sheet progress count & dropdown coloring
    function updateProgress() {
        const totalQ = <?= (int)($quiz['total_questions'] ?? 0) ?>;
        if (totalQ === 0) return;

        // Store which question numbers are answered
        const answeredMap = {};

        // 1. Text inputs
        document.querySelectorAll('#answersFormContainer input[type="text"][data-qnum]').forEach(input => {
            const qNum = parseInt(input.getAttribute('data-qnum'));
            if (input.value.trim() !== '') {
                answeredMap[qNum] = true;
            }
        });

        // 2. Checked radio inputs
        document.querySelectorAll('#answersFormContainer input[type="radio"][data-qnum]:checked').forEach(radio => {
            const qNum = parseInt(radio.getAttribute('data-qnum'));
            answeredMap[qNum] = true;
        });

        // 3. Hidden MCQ Multi inputs
        document.querySelectorAll('input[id^="hiddenMcq_"][data-qnum]').forEach(hidden => {
            const qNum = parseInt(hidden.getAttribute('data-qnum'));
            if (hidden.value !== '') {
                answeredMap[qNum] = true;
            }
        });

        // Update counts & progress bar
        let answeredCount = 0;
        for (let i = 1; i <= totalQ; i++) {
            const btn = document.getElementById(`progressBtn_${i}`);
            if (btn) {
                if (answeredMap[i]) {
                    answeredCount++;
                    btn.classList.remove('btn-outline-secondary');
                    btn.classList.add('btn-success', 'text-white');
                } else {
                    btn.classList.remove('btn-success', 'text-white');
                    btn.classList.add('btn-outline-secondary');
                }
            }
        }

        // Update badges & progress bar
        const badgeSpan = document.getElementById('progressCompletedCount');
        if (badgeSpan) badgeSpan.textContent = answeredCount;
        
        const badgeSpanTotal = document.getElementById('progressTotalCount');
        if (badgeSpanTotal) badgeSpanTotal.textContent = totalQ;

        const mobileBadge = document.getElementById('mobileAnsweredCount');
        if (mobileBadge) mobileBadge.textContent = `${answeredCount}/${totalQ}`;

        const progressPercent = totalQ > 0 ? Math.round((answeredCount / totalQ) * 100) : 0;
        const progressBar = document.getElementById('quizProgressBar');
        if (progressBar) progressBar.style.width = `${progressPercent}%`;
        const percentText = document.getElementById('quizProgressPercent');
        if (percentText) percentText.textContent = `${progressPercent}%`;

        const progressBadge = document.getElementById('quizAnswersProgress');
        if (progressBadge) {
            progressBadge.textContent = `Đã trả lời: ${answeredCount} / ${totalQ} câu (${progressPercent}%)`;
        }
    }

    // ─── AUTO-SAVE SYSTEM (localStorage) ───
    const QUIZ_STORAGE_KEY = `quiz_autosave_<?= $quiz['id'] ?>_<?= Session::get('user_id') ?? '0' ?>`;
    let isSubmitting = false;

    function saveAnswers() {
        if (isSubmitting) return;
        const data = {
            inputs: {},
            radios: {},
            textareas: {},
            savedAt: Date.now()
        };

        // Text inputs
        document.querySelectorAll('#answersFormContainer input[type="text"]').forEach(inp => {
            if (inp.name) data.inputs[inp.name] = inp.value;
        });

        // Radio inputs
        document.querySelectorAll('#answersFormContainer input[type="radio"]:checked').forEach(rad => {
            if (rad.name) data.radios[rad.name] = rad.value;
        });

        // Writing textarea
        document.querySelectorAll('.writing-area').forEach(ta => {
            if (ta.name) data.textareas[ta.name] = ta.value;
        });

        try {
            localStorage.setItem(QUIZ_STORAGE_KEY, JSON.stringify(data));
        } catch (e) {
            console.warn('Không thể lưu tự động vào localStorage', e);
        }
    }

    function restoreAnswers() {
        try {
            const raw = localStorage.getItem(QUIZ_STORAGE_KEY);
            if (!raw) return;
            const data = JSON.parse(raw);
            if (!data) return;

            let restoredCount = 0;

            // Restore radios
            if (data.radios) {
                Object.keys(data.radios).forEach(name => {
                    const val = data.radios[name];
                    const radio = document.querySelector(`input[type="radio"][name="${CSS.escape(name)}"][value="${CSS.escape(val)}"]`);
                    if (radio) {
                        radio.checked = true;
                        radio.dispatchEvent(new Event('change'));
                        restoredCount++;
                    }
                });
            }

            // Restore text inputs
            if (data.inputs) {
                Object.keys(data.inputs).forEach(name => {
                    const val = data.inputs[name];
                    const inp = document.querySelector(`input[type="text"][name="${CSS.escape(name)}"]`);
                    if (inp && val) {
                        inp.value = val;
                        inp.dispatchEvent(new Event('input'));
                        restoredCount++;
                    }
                });
            }

            // Restore textareas
            if (data.textareas) {
                Object.keys(data.textareas).forEach(name => {
                    const val = data.textareas[name];
                    const ta = document.querySelector(`textarea[name="${CSS.escape(name)}"]`);
                    if (ta && val) {
                        ta.value = val;
                        ta.dispatchEvent(new Event('input'));
                        restoredCount++;
                    }
                });
            }

            if (restoredCount > 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'info',
                        title: 'Đã tự động khôi phục bài làm từ phiên trước',
                        showConfirmButton: false,
                        timer: 3000
                    });
                }
            }
        } catch (e) {
            console.warn('Lỗi khi khôi phục bài làm từ localStorage', e);
        }
    }

    // ─── MOBILE PANE SWITCHER ───
    function switchMobilePane(pane) {
        const left = document.querySelector('.take-left');
        const right = document.querySelector('.take-right');
        const btnLeft = document.getElementById('btnMobilePaneLeft');
        const btnRight = document.getElementById('btnMobilePaneRight');
        if (!left || !right) return;

        if (pane === 'left') {
            left.classList.remove('mobile-hidden');
            right.classList.add('mobile-hidden');
            btnLeft.classList.add('active', 'btn-primary');
            btnLeft.classList.remove('text-secondary');
            btnRight.classList.remove('active', 'btn-primary');
            btnRight.classList.add('text-secondary');
        } else {
            left.classList.add('mobile-hidden');
            right.classList.remove('mobile-hidden');
            btnRight.classList.add('active', 'btn-primary');
            btnRight.classList.remove('text-secondary');
            btnLeft.classList.remove('active', 'btn-primary');
            btnLeft.classList.add('text-secondary');
        }
    }

    // Call init on DOM load & attach change listeners
    document.addEventListener('DOMContentLoaded', () => {
        initProgressGrid();
        
        // Restore saved answers from previous session if any
        restoreAnswers();

        // Listen to all text input events
        document.querySelectorAll('#answersFormContainer input[type="text"]').forEach(input => {
            input.addEventListener('input', () => {
                updateProgress();
                saveAnswers();
            });
        });

        // Listen to all radio changes
        document.querySelectorAll('#answersFormContainer input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', () => {
                updateProgress();
                saveAnswers();
            });
        });

        // Listen to all checkbox changes (MCQ multiple)
        document.querySelectorAll('.mcq-multi-opts-container input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                updateProgress();
                saveAnswers();
            });
        });

        // Listen to writing textarea changes
        document.querySelectorAll('.writing-area').forEach(ta => {
            ta.addEventListener('input', saveAnswers);
        });

        // ─── NETWORK CONNECTIVITY MONITOR & PERIODIC AUTOSAVE ───
        function updateNetworkStatus() {
            const isOnline = navigator.onLine;
            const badge = document.getElementById('networkStatusBadge');
            const dot = document.getElementById('networkStatusDot');
            const text = document.getElementById('networkStatusText');
            const banner = document.getElementById('offlineNoticeBanner');

            if (isOnline) {
                if (badge) {
                    badge.className = 'badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 d-flex align-items-center gap-1';
                }
                if (dot) dot.className = 'spinner-grow spinner-grow-sm text-success';
                if (text) text.textContent = 'Online';
                if (banner) banner.classList.add('d-none');
            } else {
                if (badge) {
                    badge.className = 'badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2.5 py-1 d-flex align-items-center gap-1 animate-pulse';
                }
                if (dot) dot.className = 'spinner-grow spinner-grow-sm text-danger';
                if (text) text.textContent = 'Mất mạng!';
                if (banner) {
                    banner.classList.remove('d-none');
                    banner.classList.add('d-flex');
                }
            }
        }
        window.addEventListener('online', () => {
            updateNetworkStatus();
            saveAnswers();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Đã khôi phục kết nối mạng!',
                    showConfirmButton: false,
                    timer: 2500
                });
            }
        });
        window.addEventListener('offline', () => {
            updateNetworkStatus();
            saveAnswers();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Mất kết nối Internet!',
                    text: 'Bài làm của bạn đang được tự động lưu an toàn trên máy tính này. Vui lòng kiểm tra lại đường truyền và không tải lại trang!',
                    icon: 'warning',
                    confirmButtonColor: '#16538E',
                    confirmButtonText: 'Đã hiểu'
                });
            }
        });
        updateNetworkStatus();

        // Định kỳ lưu bài làm mỗi 15 giây
        setInterval(saveAnswers, 15000);

        updateProgress();

        // Responsive initial state on mobile
        if (window.innerWidth < 992) {
            const right = document.querySelector('.take-right');
            if (right) right.classList.add('mobile-hidden');
        }

        // Prevent accidental tab closing
        window.addEventListener('beforeunload', (e) => {
            if (!isSubmitting) {
                e.preventDefault();
                e.returnValue = 'Bạn đang làm bài thi. Dữ liệu có thể chưa được gửi đi!';
            }
        });

        // Intercept exit link with SweetAlert2
        const exitBtn = document.getElementById('btnExitQuiz');
        if (exitBtn) {
            exitBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const targetUrl = exitBtn.getAttribute('href');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Rời phòng thi?',
                        text: 'Bạn đang trong thời gian làm bài. Kết quả chưa nộp sẽ không được chấm điểm. Bạn có chắc chắn muốn rời đi?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Đồng ý, rời đi',
                        cancelButtonText: 'Ở lại làm tiếp'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            isSubmitting = true;
                            window.location.href = targetUrl;
                        }
                    });
                } else {
                    if (confirm('Bạn đang trong thời gian làm bài. Bạn có chắc chắn muốn rời đi?')) {
                        isSubmitting = true;
                        window.location.href = targetUrl;
                    }
                }
            });
        }
    });

    // Countdown Timer for Test
    const isTestMode = <?= $isTest ? 'true' : 'false' ?>;
    const durationMinutes = <?= $duration ?>;

    if (isTestMode && durationMinutes > 0) {
        const endTimeKey = `quiz_end_time_<?= $quiz['id'] ?>`;
        let endTime = sessionStorage.getItem(endTimeKey);
        
        if (!endTime) {
            endTime = Date.now() + durationMinutes * 60 * 1000;
            sessionStorage.setItem(endTimeKey, endTime);
        } else {
            endTime = parseInt(endTime);
        }

        const timerText = document.getElementById('timerText');
        const timerContainer = document.getElementById('timerContainer');

        const timerInterval = setInterval(function() {
            const remaining = endTime - Date.now();
            
            if (remaining <= 0) {
                clearInterval(timerInterval);
                sessionStorage.removeItem(endTimeKey);
                try { localStorage.removeItem(QUIZ_STORAGE_KEY); } catch(e) {}
                isSubmitting = true;
                
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Hết giờ làm bài!',
                        text: 'Thời gian thi đã kết thúc. Hệ thống đang tự động gửi bài làm của bạn...',
                        icon: 'info',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        document.getElementById('takeQuizForm').submit();
                    });
                } else {
                    alert('Thời gian làm bài đã kết thúc! Hệ thống tự động nộp bài.');
                    document.getElementById('takeQuizForm').submit();
                }
                return;
            }

            const totalSeconds = Math.floor(remaining / 1000);
            const m = Math.floor(totalSeconds / 60);
            const s = totalSeconds % 60;
            
            if (timerText) {
                timerText.textContent = `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
            }

            // Progressive visual urgency
            if (timerContainer) {
                if (totalSeconds <= 60) {
                    timerContainer.classList.remove('warning');
                    timerContainer.classList.add('danger');
                } else if (totalSeconds <= 300) {
                    timerContainer.classList.add('warning');
                    timerContainer.classList.remove('danger');
                }
            }
        }, 1000);
    }

    // Confirm Submission
    function confirmQuizSubmit() {
        // Kiểm tra kết nối mạng trước khi gửi
        if (!navigator.onLine) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Không thể nộp bài!',
                    text: 'Thiết bị của bạn hiện đang mất kết nối Internet. Bài làm đã được bảo vệ trên máy. Vui lòng kết nối lại mạng trước khi nộp bài để không bị mất dữ liệu!',
                    icon: 'error',
                    confirmButtonColor: '#16538E',
                    confirmButtonText: 'Đã hiểu'
                });
            } else {
                alert('Không thể nộp bài do mất kết nối mạng! Vui lòng kết nối lại Internet trước khi nộp bài.');
            }
            return;
        }

        const skill = '<?= $skill ?>';
        let total = <?= (int)($quiz['total_questions'] ?? 0) ?>;
        let answered = 0;
        
        if (skill !== 'writing') {
            document.querySelectorAll('#answersFormContainer select').forEach(select => {
                if (select.value) answered++;
            });
            document.querySelectorAll('#answersFormContainer input[type="text"]').forEach(input => {
                if (input.value.trim() !== '') answered++;
            });
            const radioGroups = {};
            document.querySelectorAll('#answersFormContainer input[type="radio"]:checked').forEach(radio => {
                radioGroups[radio.name] = true;
            });
            answered += Object.keys(radioGroups).length;
            document.querySelectorAll('input[id^="hiddenMcq_"]').forEach(hidden => {
                if (hidden.value !== '') answered++;
            });

            const uncompleted = Math.max(0, total - answered);

            if (typeof Swal !== 'undefined') {
                if (uncompleted > 0) {
                    Swal.fire({
                        title: 'Xác nhận nộp bài?',
                        html: `Bạn vẫn còn <strong>${uncompleted} câu hỏi chưa trả lời</strong>.<br>Bạn có chắc chắn muốn nộp bài ngay lúc này?`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#16538E',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Vẫn nộp bài',
                        cancelButtonText: 'Tiếp tục làm bài'
                    }).then((result) => {
                        if (result.isConfirmed) doSubmit();
                    });
                } else {
                    Swal.fire({
                        title: 'Tuyệt vời!',
                        text: 'Bạn đã hoàn thành tất cả câu hỏi. Xác nhận nộp bài thi?',
                        icon: 'success',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: 'Xác nhận nộp bài',
                        cancelButtonText: 'Kiểm tra lại'
                    }).then((result) => {
                        if (result.isConfirmed) doSubmit();
                    });
                }
            } else {
                if (uncompleted > 0) {
                    if (!confirm(`Bạn còn bỏ sót ${uncompleted} câu hỏi chưa trả lời. Vẫn muốn nộp bài chứ?`)) return;
                } else {
                    if (!confirm('Bạn đã hoàn thành toàn bộ bài làm. Xác nhận nộp bài?')) return;
                }
                doSubmit();
            }
        } else {
            // Writing confirmation
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Nộp bài viết luận?',
                    text: 'Sau khi nộp, giáo viên sẽ chấm điểm và gửi nhận xét chi tiết cho bạn.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#198754',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Xác nhận nộp bài',
                    cancelButtonText: 'Viết tiếp'
                }).then((result) => {
                    if (result.isConfirmed) doSubmit();
                });
            } else {
                if (!confirm('Xác nhận hoàn tất và nộp bài viết luận?')) return;
                doSubmit();
            }
        }

        function doSubmit() {
            isSubmitting = true;
            sessionStorage.removeItem(`quiz_end_time_<?= $quiz['id'] ?>`);
            try { localStorage.removeItem(QUIZ_STORAGE_KEY); } catch(e) {}
            document.getElementById('takeQuizForm').submit();
        }
    }
</script>