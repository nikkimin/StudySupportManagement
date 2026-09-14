<?php
/**
 * Giao diện làm bài tự luyện mô phỏng (R, L, W)
 * Chuẩn hóa giao diện giống với học viên làm bài thi (student/quizzes/take)
 *
 * @var array $document
 * @var array|null $linkedQuiz
 * @var int $totalQuestions
 * @var array|null $currentUser
 * @var string $title
 */

$category = $document['category'] ?? 'bo-de-r';
$isWriting = ($category === 'bo-de-w');
$isListening = ($category === 'bo-de-l');
$isReading = ($category === 'bo-de-r');
$duration = (int)($document['duration_minutes'] ?? 0);
$pdfUrl = trim($document['file_path'] ?? '');
$audioUrl = trim($document['audio_url'] ?? '');
$isLoggedIn = !empty($currentUser);

// Kỹ năng chuẩn hóa
$skillType = $isListening ? 'listening' : ($isReading ? 'reading' : 'writing');

// Xử lý các Phần thi (Parts): Nếu có linkedQuiz thì lấy parts từ quiz, nếu không tự động chia thành 4 Part
$parts = [];
if (!empty($linkedQuiz['parts'])) {
    $parts = $linkedQuiz['parts'];
} elseif (!$isWriting) {
    // Tự động chia $totalQuestions thành các phần hợp lý (thông thường 4 Parts cho IELTS)
    $partCount = ($totalQuestions >= 20) ? 4 : max(1, (int)ceil($totalQuestions / 10));
    $perPart = (int)ceil($totalQuestions / $partCount);
    for ($p = 1; $p <= $partCount; $p++) {
        $start = ($p - 1) * $perPart + 1;
        $end = min($p * $perPart, $totalQuestions);
        if ($start > $totalQuestions) break;
        $parts[] = [
            'id' => $p,
            'title' => "Part {$p}",
            'range' => "Câu {$start} - {$end}",
            'start_q' => $start,
            'end_q' => $end,
        ];
    }
}
?>

<style>
    :root {
        --primary: #16538E;
        --on-primary: #ffffff;
        --primary-container: #DCEEFE;
        --on-primary-container: #0d1c38;
        --surface: #f8fafc;
        --surface-container-low: #f1f5f9;
        --surface-container-high: #e2e8f0;
        --surface-container-lowest: #ffffff;
        --outline: #74777f;
        --outline-variant: #cbd5e1;
        --error: #ba1a1a;
    }

    /* Ẩn header, footer và sidebar mặc định để vào chế độ làm bài tập trung */
    .header-custom, .footer-custom, footer, header, #studentSidebar, .student-sidebar, .topbar-toggle-btn, .sidebar-collapse-btn {
        display: none !important;
    }
    
    body, html {
        background-color: #f1f5f9 !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        width: 100% !important;
        height: 100% !important;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    main, .container, .container-fluid {
        padding: 0 !important;
        margin: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        height: 100% !important;
    }

    /* Toàn màn hình viewport */
    .take-viewport {
        display: flex;
        flex-direction: column;
        height: 100vh;
        width: 100vw;
        padding: 12px 16px;
        box-sizing: border-box;
        overflow: hidden;
        background: #f8fafc;
    }

    /* Sticky Topbar */
    .take-topbar {
        background: #ffffff;
        padding: 8px 16px;
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        margin-bottom: 12px;
        flex-shrink: 0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    /* Khung chia 2 cột Full-height */
    .take-container {
        display: flex;
        gap: 16px;
        flex: 1;
        min-height: 0; /* Quan trọng để cuộn độc lập */
        overflow: hidden;
    }

    .take-left {
        flex: 1.45;
        background: var(--surface-container-low);
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 10px;
        overflow: hidden;
    }

    .take-right {
        flex: 1.05;
        background: #ffffff;
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        min-height: 0;
    }

    .embed-box {
        flex: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--outline-variant);
        background: #475569;
        height: 100%;
    }

    /* Tabs Parts / Tasks */
    .nav-pills-custom {
        display: flex;
        gap: 8px;
        border-bottom: 2px solid var(--outline-variant);
        padding-bottom: 10px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }
    .nav-pills-custom .nav-link {
        border-radius: 50px;
        padding: 6px 18px;
        font-weight: 700;
        font-size: 0.82rem;
        background: var(--surface-container-high);
        color: var(--outline);
        border: 1px solid var(--outline-variant);
        transition: all 0.2s;
        cursor: pointer;
        user-select: none;
    }
    .nav-pills-custom .nav-link.active {
        background: var(--primary);
        color: #ffffff;
        border-color: var(--primary);
    }

    /* Section & Question Card */
    .section-card {
        background: var(--surface-container-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        padding: 14px;
        margin-bottom: 14px;
    }
    .q-card {
        background: #ffffff;
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 10px;
        transition: background-color 0.3s ease;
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
        color: #ffffff;
        font-weight: 700;
        font-size: 0.72rem;
        margin-right: 8px;
    }

    /* Question Inputs option label */
    .opt-label {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        border-radius: 6px;
        border: 1.5px solid var(--outline-variant);
        cursor: pointer;
        transition: all 0.15s;
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 0;
        user-select: none;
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
        width: 15px;
        height: 15px;
        cursor: pointer;
        margin: 0;
    }

    /* Timer styles */
    .timer-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: monospace;
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--primary);
        padding: 6px 14px;
        border-radius: 50px;
        background: var(--primary-container);
        border: 1px solid var(--primary);
    }
    .timer-badge.warning {
        color: var(--error);
        background: rgba(186,26,26,0.1);
        border-color: var(--error);
        animation: pulse 1s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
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
        font-size: 0.82rem;
        font-weight: 700;
        color: var(--outline);
    }

    /* Timer animations */
    .timer-badge.warning {
        color: #d97706 !important;
        background: rgba(245, 158, 11, 0.15) !important;
        border-color: #d97706 !important;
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

    /* Dark Mode support */
    [data-theme="dark"] .take-viewport { background: #0b1120; }
    [data-theme="dark"] .take-topbar { background: #0f172a; border-color: #1e293b; color: #f8fafc; }
    [data-theme="dark"] .take-left { background: #0f172a; border-color: #1e293b; }
    [data-theme="dark"] .take-right { background: #0f172a; border-color: #1e293b; }
    [data-theme="dark"] .section-card, [data-theme="dark"] .q-card { background: #1e293b; border-color: #334155; }
    [data-theme="dark"] .writing-area { background: #0b1120; border-color: #334155; color: #f8fafc; }
    [data-theme="dark"] .opt-label { background: #0f172a; border-color: #334155; color: #cbd5e1; }
    [data-theme="dark"] .opt-label:hover { border-color: #38bdf8; background: rgba(56, 189, 248, 0.08); color: #fff; }
    [data-theme="dark"] .opt-label.selected { border-color: #38bdf8; background-color: rgba(14, 165, 233, 0.25); color: #38bdf8; }
    [data-theme="dark"] .form-control, [data-theme="dark"] .form-select { background-color: #0b1120; border-color: #334155; color: #f8fafc; }
    [data-theme="dark"] .dropdown-menu { background: #1e293b; border-color: #334155; color: #f8fafc; }
    [data-theme="dark"] .text-dark { color: #f1f5f9 !important; }
    [data-theme="dark"] .text-secondary, [data-theme="dark"] .text-muted { color: #94a3b8 !important; }

    /* ─── MOBILE RESPONSIVE TABS & CONTAINER ─── */
    .take-mobile-nav {
        display: none;
    }
    @media (max-width: 991.98px) {
        body, html { overflow: auto !important; height: auto !important; }
        .take-viewport { height: auto; min-height: 100vh; overflow: visible; padding: 8px; }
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
            gap: 12px;
        }
        .take-left, .take-right {
            width: 100% !important;
            height: calc(100vh - 210px) !important;
            min-height: 480px !important;
        }
        .take-left.mobile-hidden, .take-right.mobile-hidden {
            display: none !important;
        }
    }
</style>

<!-- SweetAlert2 for modern alerts -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="take-viewport">
    
    <!-- Offline Alert Banner -->
    <div id="practiceOfflineBanner" class="alert alert-danger d-none align-items-center gap-2 rounded-3 border-0 shadow mb-2 py-2 px-3" style="background:#dc2626; color:#ffffff;">
        <span class="material-symbols-outlined fs-5">wifi_off</span>
        <div class="small fw-semibold flex-grow-1">
            <strong>Mất kết nối Internet!</strong> Bài luyện thi của bạn đang được tự động lưu an toàn trên máy tính này. Vui lòng kiểm tra lại đường truyền và không tải lại trang!
        </div>
        <span class="badge bg-white text-danger fw-bold px-2 py-1">OFFLINE</span>
    </div>

    <!-- Topbar chuẩn học viên -->
    <div class="take-topbar d-flex justify-content-between align-items-center gap-2 flex-wrap">
        <div class="d-flex align-items-center gap-2">
            <a href="<?= url('tai-lieu/' . $document['slug']) ?>" id="btnExitPractice" class="btn btn-outline-secondary rounded-pill px-3 py-1 fw-bold d-flex align-items-center gap-1 shadow-sm" style="font-size: 0.85rem;" title="Thoát phòng thi">
                <span class="material-symbols-outlined fs-6">arrow_back</span> Thoát
            </a>
            <div>
                <h5 class="fw-bold text-dark m-0 d-flex align-items-center gap-2 flex-wrap">
                    <?php if ($isListening): ?>
                        <span class="badge bg-warning text-dark rounded-pill px-2 py-1" style="font-size:0.75rem;">🎧 Listening</span>
                    <?php elseif ($isReading): ?>
                        <span class="badge bg-info text-dark rounded-pill px-2 py-1" style="font-size:0.75rem;">📖 Reading</span>
                    <?php else: ?>
                        <span class="badge bg-purple text-white rounded-pill px-2 py-1" style="background:#8b5cf6; font-size:0.75rem;">✍️ Writing</span>
                    <?php endif; ?>
                    <span class="text-truncate" style="max-width: 350px;" title="<?= e($document['title']) ?>">
                        <?= e($document['title']) ?>
                    </span>
                </h5>
                <div class="text-secondary small mt-0.5 d-flex align-items-center gap-2">
                    <span>
                        <i class="fas fa-list-check me-1"></i>
                        <?= $isWriting ? '2 Tasks Writing' : "{$totalQuestions} Câu hỏi" ?>
                    </span>
                    <?php if (!$isWriting): ?>
                        <span class="text-muted">•</span>
                        <div class="d-inline-flex align-items-center gap-1">
                            <div class="progress" style="width: 70px; height: 6px; border-radius: 99px; background: rgba(0,0,0,0.08);">
                                <div id="practiceProgressBar" class="progress-bar bg-success" role="progressbar" style="width: 0%; border-radius: 99px; transition: width 0.3s ease;"></div>
                            </div>
                            <span id="practiceProgressPercent" class="fw-bold text-success" style="font-size: 0.72rem;">0%</span>
                        </div>
                    <?php endif; ?>
                    <?php if ($isLoggedIn): ?>
                        <span class="badge bg-light text-primary border rounded-pill px-2 py-0 d-none d-sm-inline">
                            <?= e($currentUser['full_name'] ?? $currentUser['username'] ?? 'Học viên') ?>
                        </span>
                    <?php else: ?>
                        <span class="badge bg-warning-subtle text-dark border border-warning rounded-pill px-2 py-0 d-none d-sm-inline">
                            Khách tự luyện
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="d-flex align-items-center gap-2 flex-wrap ms-auto">
            <!-- Network status badge -->
            <div id="practiceNetworkBadge" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 d-flex align-items-center gap-1" title="Trạng thái kết nối mạng">
                <span id="practiceNetworkDot" class="spinner-grow spinner-grow-sm text-success" style="width: 7px; height: 7px;" role="status"></span>
                <span id="practiceNetworkText" class="small fw-bold">Online</span>
            </div>

            <!-- Timer Badge -->
            <div class="timer-badge" id="timerContainer" title="Thời gian làm bài">
                <span class="material-symbols-outlined align-middle fs-5">schedule</span>
                <span id="timerText">--:--</span>
            </div>

            <?php if (!$isWriting): ?>
                <!-- Progress Navigator Dropdown -->
                <div class="dropdown" id="progressDropdownWrapper">
                    <button class="btn btn-outline-primary dropdown-toggle rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-sm" type="button" id="progressDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside" style="font-size: 0.85rem;">
                        <span class="material-symbols-outlined fs-5">assignment_turned_in</span>
                        <span class="d-none d-sm-inline">Tiến trình: </span><span id="progressCompletedCount">0</span>/<span id="progressTotalCount"><?= $totalQuestions ?></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-3 shadow" aria-labelledby="progressDropdownBtn" style="width: 310px; max-height: 420px; overflow-y: auto; border-radius: 12px; border-color: var(--outline-variant);">
                        <h6 class="fw-bold mb-3 pb-2 border-bottom text-dark d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined text-primary fs-5">fact_check</span>
                            Tiến trình làm bài
                        </h6>
                        <div class="d-flex flex-wrap gap-2" id="progressGrid">
                            <!-- JS tự động tạo các ô số câu hỏi ở đây -->
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <button type="button" onclick="confirmPracticeSubmit()" class="btn btn-success rounded-pill px-3 py-1.5 fw-bold d-flex align-items-center gap-1 shadow-sm" style="font-size: 0.88rem;">
                <span class="material-symbols-outlined fs-5">send</span> Nộp bài
            </button>
        </div>
    </div>

    <!-- Mobile Tab Switcher (Visible on screens < 992px) -->
    <div class="take-mobile-nav w-100">
        <div class="btn-group w-100 shadow-sm rounded-pill p-1 bg-white border" id="practiceMobileTabGroup" style="border-radius: 50px;">
            <button type="button" class="btn btn-sm rounded-pill fw-bold active btn-primary" id="btnPracticePaneLeft" onclick="switchPracticeMobilePane('left')">
                <span class="material-symbols-outlined align-middle fs-6 me-1">menu_book</span> Đề bài & Audio
            </button>
            <button type="button" class="btn btn-sm rounded-pill fw-bold text-secondary" id="btnPracticePaneRight" onclick="switchPracticeMobilePane('right')">
                <span class="material-symbols-outlined align-middle fs-6 me-1">edit_note</span> Phiếu làm bài (<span id="practiceMobileAnsweredCount">0</span>)
            </button>
        </div>
    </div>

    <!-- Main Workspace Form -->
    <form id="practiceExamForm" method="POST" action="<?= url('tai-lieu/' . $document['slug'] . '/nop-bai') ?>" class="take-container m-0">
        <?= csrfField() ?>
        
        <!-- Cột Trái: Đề bài PDF & Audio -->
        <div class="take-left shadow-sm">
            <h6 class="fw-bold m-0 d-flex align-items-center justify-content-between border-bottom pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary">picture_as_pdf</span> Tài liệu đề thi
                </div>
                <?php if (has_valid_pdf($pdfUrl ?? '')): ?>
                    <a href="<?= asset($pdfUrl) ?>" target="_blank" class="btn btn-xs btn-outline-primary rounded-pill px-3 py-1 fw-bold" style="font-size:0.75rem;">
                        <span class="material-symbols-outlined align-middle fs-6 me-1">open_in_new</span> Mở tab mới
                    </a>
                <?php endif; ?>
            </h6>

            <div class="embed-box">
                <?php if (has_valid_pdf($pdfUrl ?? '')): ?>
                    <iframe src="<?= asset($pdfUrl) ?>#toolbar=1" width="100%" height="100%" style="border:none;"></iframe>
                <?php else: ?>
                    <div class="p-4 text-white overflow-auto h-100">
                        <div class="card bg-dark text-white p-4 border-0">
                            <h5>Nội dung đề thi:</h5>
                            <div class="mt-3">
                                <?= !empty($document['content']) ? $document['content'] : 'Chưa có file PDF đính kèm cho đề thi này.' ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Cột Phải: Phiếu làm bài -->
        <div class="take-right shadow-sm" id="rightPane">
            
            <!-- Audio Player (Listening) -->
            <?php if ($isListening): ?>
                <div class="bg-light p-3 rounded-3 border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fw-bold small text-primary d-flex align-items-center gap-1 mb-0">
                            <span class="material-symbols-outlined fs-5">volume_up</span> File nghe Audio (Listening Track):
                        </label>
                    </div>
                    <?php if (!empty($audioUrl)): ?>
                        <audio id="listeningAudio" src="<?= asset($audioUrl) ?>" controls class="w-100"></audio>
                    <?php else: ?>
                        <div class="text-muted small italic">Chưa gắn file audio cho đề thi này.</div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Thông tin khách vãng lai nếu chưa đăng nhập -->
            <?php if (!$isLoggedIn): ?>
                <div class="card p-3 mb-3 border rounded-3 bg-light shadow-sm" style="border-left: 4px solid var(--primary) !important;">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h6 class="fw-bold text-primary mb-0 d-flex align-items-center gap-2" style="font-size: 0.88rem;">
                            <span class="material-symbols-outlined fs-5">badge</span> Thông tin người làm bài
                        </h6>
                        <span class="badge bg-warning text-dark px-2 py-1 rounded-pill" style="font-size: 0.7rem;">Khách tự luyện</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-12 col-md-5">
                            <input type="text" name="guest_name" id="guest_name" class="form-control form-control-sm rounded-2" placeholder="Họ và tên *" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <input type="tel" name="guest_phone" id="guest_phone" class="form-control form-control-sm rounded-2" placeholder="Số điện thoại *" required>
                        </div>
                        <div class="col-12 col-md-3">
                            <input type="email" name="guest_email" id="guest_email" class="form-control form-control-sm rounded-2" placeholder="Email (tùy chọn)">
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($isWriting): ?>
                <!-- WRITING TASKS -->
                <div class="alert alert-info border-0 rounded-3 p-3 mb-3 d-flex align-items-start gap-3">
                    <span class="material-symbols-outlined text-primary fs-5 mt-1">lightbulb</span>
                    <div style="font-size: 0.88rem;">
                        <strong>Cơ chế tự luyện Writing:</strong> Bài viết Writing không chấm điểm tự động. Sau khi nộp bài, hệ thống sẽ mở đối chiếu bài làm cùng <strong>dàn ý chi tiết và bài viết mẫu Band 8.0+</strong> để bạn tự đánh giá và rút kinh nghiệm!
                    </div>
                </div>

                <?php 
                $taskCount = (int)($linkedQuiz['writing_task_count'] ?? 1);
                ?>
                <div class="nav-pills-custom">
                    <?php for ($t = 1; $t <= $taskCount; $t++): ?>
                        <div class="nav-link <?= $t === 1 ? 'active' : '' ?>" id="tabBtn_task_<?= $t ?>" onclick="switchTab('task', <?= $t ?>, <?= $taskCount ?>)">
                            Task <?= $t ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="flex-grow-1 overflow-auto pe-1">
                    <?php for ($t = 1; $t <= $taskCount; $t++): ?>
                        <div class="tab-content-panel <?= $t === 1 ? '' : 'd-none' ?>" id="tabContent_task_<?= $t ?>">
                            <h6 class="fw-bold text-dark mb-2 d-flex justify-content-between align-items-center">
                                <span>Bài làm Task <?= $t ?>:</span>
                                <span class="text-muted small fw-normal">Thời gian khuyến nghị: <?= $duration > 0 ? $duration . ' phút' : 'Tự do' ?></span>
                            </h6>
                            <textarea name="writing[<?= $t ?>]" id="writingArea_<?= $t ?>" class="writing-area mb-2" placeholder="Type your essay / writing task response here..." oninput="updateWordCount(<?= $t ?>)"></textarea>
                            <div class="word-count-bar">
                                <span class="material-symbols-outlined align-middle fs-6 me-1">format_list_numbered</span>
                                Số lượng từ: <strong id="wordCountText_<?= $t ?>">0</strong> từ
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

            <?php else: ?>
                <!-- READING & LISTENING ANSWER SHEETS -->
                <div class="nav-pills-custom">
                    <?php foreach ($parts as $pi => $part): ?>
                        <div class="nav-link <?= $pi === 0 ? 'active' : '' ?>" id="tabBtn_part_<?= $part['id'] ?>" onclick="switchTab('part', <?= $part['id'] ?>, null)">
                            <?= e($part['title']) ?> <?= !empty($part['range']) ? '(' . e($part['range']) . ')' : '' ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex-grow-1 overflow-auto pe-1" id="answersFormContainer">
                    <?php 
                    $globalQuestionNumber = 0;
                    foreach ($parts as $pi => $part): ?>
                        <div class="tab-content-panel <?= $pi === 0 ? '' : 'd-none' ?>" id="tabContent_part_<?= $part['id'] ?>">
                            
                            <?php if (!empty($part['sections'])): ?>
                                <!-- Cấu trúc Sections từ đề thi Quiz gốc -->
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
                                                            <input type="hidden" data-qnum="<?= $startQ + $i ?>" name="answers[<?= $startQ + $i ?>]" id="hiddenMcq_<?= $section['id'] ?>_<?= $startQ + $i ?>" class="hidden-mcq-multi" data-index="<?= $i ?>">
                                                        <?php endfor; ?>
                                                    </div>
                                                </div>
                                            <?php else: ?>
                                                <?php for ($q = 1; $q <= $qCount; $q++): 
                                                    $globalQuestionNumber++;
                                                ?>
                                                    <div class="q-card d-flex align-items-center justify-content-between gap-3 py-2 px-3 border rounded-3 bg-white mb-2 flex-wrap" id="questionCard_<?= $globalQuestionNumber ?>">
                                                        <div class="d-flex align-items-center gap-2">
                                                            <span class="q-number-badge m-0" style="width: 24px; height: 24px; font-size: 0.72rem;"><?= $globalQuestionNumber ?></span>
                                                            <span class="fw-bold text-secondary small">Câu <?= $globalQuestionNumber ?></span>
                                                        </div>

                                                        <?php if ($type === 'mcq_single'): ?>
                                                            <div class="d-flex flex-wrap gap-2">
                                                                <?php for ($o = 0; $o < $optCount; $o++): 
                                                                    $char = chr(65 + $o);
                                                                ?>
                                                                    <label class="opt-label m-0 py-1 px-3" style="font-size: 0.8rem;" onclick="selectRadio(this)">
                                                                        <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $globalQuestionNumber ?>]" value="<?= $char ?>">
                                                                        <?= $char ?>
                                                                    </label>
                                                                <?php endfor; ?>
                                                            </div>

                                                        <?php elseif ($type === 'true_false_ng'): ?>
                                                            <div class="d-flex flex-wrap gap-2">
                                                                <?php foreach (['TRUE', 'FALSE', 'NOT GIVEN'] as $opt): ?>
                                                                    <label class="opt-label m-0 py-1 px-2" style="font-size: 0.75rem;" onclick="selectRadio(this)">
                                                                        <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $globalQuestionNumber ?>]" value="<?= $opt ?>">
                                                                        <?= e(ucfirst(strtolower($opt))) ?>
                                                                    </label>
                                                                <?php endforeach; ?>
                                                            </div>

                                                        <?php elseif ($type === 'yes_no_ng'): ?>
                                                            <div class="d-flex flex-wrap gap-2">
                                                                <?php foreach (['YES', 'NO', 'NOT GIVEN'] as $opt): ?>
                                                                    <label class="opt-label m-0 py-1 px-2" style="font-size: 0.75rem;" onclick="selectRadio(this)">
                                                                        <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $globalQuestionNumber ?>]" value="<?= $opt ?>">
                                                                        <?= e(ucfirst(strtolower($opt))) ?>
                                                                    </label>
                                                                <?php endforeach; ?>
                                                            </div>

                                                        <?php else: ?>
                                                            <div class="flex-grow-1" style="max-width: 260px;">
                                                                <input type="text" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $globalQuestionNumber ?>]" class="form-control form-control-sm border-0 border-bottom bg-transparent rounded-0 shadow-none px-2" placeholder="Gõ câu trả lời của bạn..." oninput="updateProgress()" style="border-bottom: 1.5px solid var(--outline-variant) !important; font-size: 0.85rem;">
                                                            </div>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php endfor; ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>

                            <?php else: ?>
                                <!-- Danh sách câu hỏi tự động theo Part (1-10, 11-20, ...) -->
                                <div class="section-card p-3 mb-3 border rounded-3 bg-white">
                                    <div class="d-flex flex-column gap-2">
                                        <?php 
                                        $startQ = $part['start_q'] ?? 1;
                                        $endQ = $part['end_q'] ?? $totalQuestions;
                                        for ($q = $startQ; $q <= $endQ; $q++):
                                        ?>
                                            <div class="q-card d-flex align-items-center justify-content-between gap-3 py-2 px-3 border rounded-3 bg-white mb-2 flex-wrap" id="questionCard_<?= $q ?>">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="q-number-badge m-0" style="width: 24px; height: 24px; font-size: 0.72rem;"><?= $q ?></span>
                                                    <span class="fw-bold text-secondary small">Câu <?= $q ?>:</span>
                                                </div>

                                                <!-- Option pills A, B, C, D -->
                                                <div class="d-flex flex-wrap gap-2">
                                                    <?php foreach (['A', 'B', 'C', 'D'] as $opt): ?>
                                                        <label class="opt-label m-0 py-1 px-3" style="font-size: 0.8rem;" onclick="selectRadioWithSync(this, <?= $q ?>)">
                                                            <input type="radio" data-qnum="<?= $q ?>" name="radio_opt_<?= $q ?>" value="<?= $opt ?>">
                                                            <?= $opt ?>
                                                        </label>
                                                    <?php endforeach; ?>
                                                </div>

                                                <!-- Input nhập text (cho fill-in-blank hoặc câu tự điền) -->
                                                <div class="d-flex align-items-center gap-2 flex-grow-1 justify-content-end" style="max-width: 220px;">
                                                    <input 
                                                        type="text" 
                                                        data-qnum="<?= $q ?>" 
                                                        name="answers[<?= $q ?>]" 
                                                        id="inputAnswer_<?= $q ?>" 
                                                        class="form-control form-control-sm text-center fw-bold border-0 border-bottom bg-transparent rounded-0 shadow-none px-2" 
                                                        placeholder="Đáp án..." 
                                                        maxlength="60"
                                                        oninput="handleAnswerInput(<?= $q ?>)"
                                                        style="border-bottom: 1.5px solid var(--outline-variant) !important; font-size: 0.85rem;"
                                                    >
                                                    <button type="button" class="btn btn-sm btn-link text-muted p-0" title="Xóa đáp án" onclick="clearAnswer(<?= $q ?>)">
                                                        <span class="material-symbols-outlined fs-6">close</span>
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Thanh tổng kết tiến trình dưới đáy cột phải -->
                <div class="mt-3 p-3 rounded bg-light border d-flex justify-content-between align-items-center">
                    <span class="fw-bold small">Tiến trình làm bài:</span>
                    <span class="badge bg-secondary rounded-pill fw-bold" id="quizAnswersProgress">Đã trả lời: 0 / <?= $totalQuestions ?> câu</span>
                </div>

            <?php endif; ?>

        </div>
    </form>
</div>

<!-- Modal xác nhận nộp bài -->
<div class="modal fade" id="submitConfirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow border-0">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-success fs-4">check_circle</span>
                    Xác nhận nộp bài
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <p id="confirmSummaryText" class="mb-3">Bạn có chắc chắn muốn nộp bài làm này để hệ thống tổng kết điểm?</p>
                <div id="unansweredWarning" class="alert alert-warning border-0 small d-none">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">warning</span>
                    Bạn vẫn còn <strong id="unansweredCount">0</strong> câu chưa điền đáp án!
                </div>
                <?php if (!$isLoggedIn): ?>
                    <div id="guestMissingWarning" class="alert alert-danger border-0 small d-none">
                        <span class="material-symbols-outlined align-middle fs-6 me-1">error</span>
                        Vui lòng nhập <strong>Họ tên</strong> và <strong>Số điện thoại</strong> ở đầu phiếu làm bài để lưu kết quả.
                    </div>
                <?php endif; ?>
                <div class="text-muted small">
                    Sau khi nộp bài, hệ thống sẽ tự động đối soát đáp án chi tiết và lưu kết quả tự luyện vào kho của bạn.
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Làm tiếp</button>
                <button type="button" onclick="executeSubmit()" class="btn btn-success rounded-pill px-4 fw-bold">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">send</span> Đồng ý nộp
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const TOTAL_QUESTIONS = <?= (int)$totalQuestions ?>;
    const DURATION_MINUTES = <?= (int)$duration ?>;
    const IS_WRITING = <?= $isWriting ? 'true' : 'false' ?>;
    const IS_LOGGED_IN = <?= $isLoggedIn ? 'true' : 'false' ?>;
    const SKILL_TYPE = '<?= $skillType ?>';
    
    // ═══════════════════════════════════════════════════════════
    // 1. CHUYỂN TABS (PARTS / TASKS)
    // ═══════════════════════════════════════════════════════════
    function switchTab(type, id, total) {
        if (type === 'task') {
            for (let i = 1; i <= total; i++) {
                const btn = document.getElementById(`tabBtn_task_${i}`);
                const panel = document.getElementById(`tabContent_task_${i}`);
                if (btn) btn.classList.toggle('active', i === id);
                if (panel) panel.classList.toggle('d-none', i !== id);
            }
        } else {
            // Part tabs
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

    // ═══════════════════════════════════════════════════════════
    // 2. RADIO BUTTON & CHECKBOX STYLING
    // ═══════════════════════════════════════════════════════════
    function selectRadio(label) {
        const input = label.querySelector('input[type="radio"]');
        if (!input) return;
        const name = input.name;
        
        // Bỏ chọn các option khác cùng tên
        document.querySelectorAll(`input[name="${name}"]`).forEach(inp => {
            const parent = inp.closest('.opt-label');
            if (parent) parent.classList.remove('selected');
        });

        label.classList.add('selected');
        input.checked = true;
        updateProgress();
    }

    // Dành cho dạng standalone: đồng bộ radio A,B,C,D vào text input
    function selectRadioWithSync(label, qNum) {
        selectRadio(label);
        const input = label.querySelector('input[type="radio"]');
        const textInp = document.getElementById(`inputAnswer_${qNum}`);
        if (input && textInp) {
            textInp.value = input.value;
        }
        updateProgress();
    }

    function handleAnswerInput(qNum) {
        const input = document.getElementById(`inputAnswer_${qNum}`);
        if (!input) return;
        const val = input.value.trim().toUpperCase();

        // Đồng bộ ngược lại radio pills
        document.querySelectorAll(`input[name="radio_opt_${qNum}"]`).forEach(radio => {
            const label = radio.closest('.opt-label');
            if (radio.value === val) {
                radio.checked = true;
                if (label) label.classList.add('selected');
            } else {
                radio.checked = false;
                if (label) label.classList.remove('selected');
            }
        });

        updateProgress();
    }

    function clearAnswer(qNum) {
        const input = document.getElementById(`inputAnswer_${qNum}`);
        if (input) input.value = '';

        document.querySelectorAll(`input[name="radio_opt_${qNum}"]`).forEach(radio => {
            radio.checked = false;
            const label = radio.closest('.opt-label');
            if (label) label.classList.remove('selected');
        });

        updateProgress();
    }

    // Checkbox styling cho câu hỏi nhiều đáp án (MCQ multiple)
    function toggleCheckbox(event, label) {
        const input = label.querySelector('input[type="checkbox"]');
        const container = label.closest('.mcq-multi-opts-container');
        if (!container || !input) return;
        const limit = parseInt(container.dataset.limit) || 2;

        if (event.target.tagName === 'INPUT') {
            const checkedCount = container.querySelectorAll('input[type="checkbox"]:checked').length;
            if (checkedCount > limit) {
                input.checked = false;
                alert(`Bạn chỉ được phép chọn tối đa ${limit} đáp án.`);
                event.stopPropagation();
                return;
            }
            label.classList.toggle('selected', input.checked);
            updateMultiChoiceHidden(input);
            return;
        }

        const checkedCount = container.querySelectorAll('input[type="checkbox"]:checked').length;
        if (!input.checked && checkedCount >= limit) {
            alert(`Bạn chỉ được phép chọn tối đa ${limit} đáp án.`);
            return;
        }

        input.checked = !input.checked;
        label.classList.toggle('selected', input.checked);
        updateMultiChoiceHidden(input);
    }

    function updateMultiChoiceHidden(checkbox) {
        const container = checkbox.closest('.mcq-multi-opts-container');
        const sectionId = container.dataset.section;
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

    // ═══════════════════════════════════════════════════════════
    // 3. ĐẾM TỪ WRITING
    // ═══════════════════════════════════════════════════════════
    function updateWordCount(taskId) {
        const textarea = document.getElementById(`writingArea_${taskId}`);
        const wordsText = document.getElementById(`wordCountText_${taskId}`);
        if (!textarea || !wordsText) return;
        
        const text = textarea.value.trim();
        if (text === '') {
            wordsText.textContent = '0';
            return;
        }
        const count = text.split(/\s+/).filter(word => word.length > 0).length;
        wordsText.textContent = count;
    }

    // ═══════════════════════════════════════════════════════════
    // 4. TIẾN TRÌNH & PROGRESS DROPDOWN GRID
    // ═══════════════════════════════════════════════════════════
    function initProgressGrid() {
        const grid = document.getElementById('progressGrid');
        if (!grid || TOTAL_QUESTIONS === 0 || IS_WRITING) return;

        grid.innerHTML = '';
        for (let i = 1; i <= TOTAL_QUESTIONS; i++) {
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

    function jumpToQuestion(qNum) {
        // Tìm element input tương ứng với câu hỏi
        let el = document.querySelector(`[data-qnum="${qNum}"]`);
        if (!el) {
            el = document.getElementById(`questionCard_${qNum}`);
        }
        if (el) {
            // Tự động chuyển tab Part nếu đang ở tab khác
            const tabContent = el.closest('.tab-content-panel');
            if (tabContent && tabContent.classList.contains('d-none')) {
                const match = tabContent.id.match(/tabContent_part_(\d+)/);
                if (match) {
                    const partId = parseInt(match[1]);
                    switchTab('part', partId, null);
                }
            }

            const parent = el.closest('.q-card') || el.closest('.section-card') || el;
            parent.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            if (el.type === 'text') {
                el.focus();
            } else {
                parent.style.backgroundColor = 'rgba(26, 52, 100, 0.1)';
                setTimeout(() => {
                    parent.style.backgroundColor = '';
                }, 1400);
            }
        }
    }

    function updateProgress() {
        if (IS_WRITING) return;
        const answeredMap = {};

        // 1. Text inputs
        document.querySelectorAll('#answersFormContainer input[type="text"][data-qnum]').forEach(input => {
            const qNum = parseInt(input.getAttribute('data-qnum'));
            if (input.value.trim() !== '') {
                answeredMap[qNum] = true;
            }
        });

        // 2. Radio inputs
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

        let answeredCount = 0;
        for (let i = 1; i <= TOTAL_QUESTIONS; i++) {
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

        const badgeSpan = document.getElementById('progressCompletedCount');
        if (badgeSpan) badgeSpan.textContent = answeredCount;

        const mobileBadge = document.getElementById('practiceMobileAnsweredCount');
        if (mobileBadge) mobileBadge.textContent = `${answeredCount}/${TOTAL_QUESTIONS}`;

        const progressPercent = TOTAL_QUESTIONS > 0 ? Math.round((answeredCount / TOTAL_QUESTIONS) * 100) : 0;
        const progressBar = document.getElementById('practiceProgressBar');
        if (progressBar) progressBar.style.width = `${progressPercent}%`;
        const percentText = document.getElementById('practiceProgressPercent');
        if (percentText) percentText.textContent = `${progressPercent}%`;

        const progressBadge = document.getElementById('quizAnswersProgress');
        if (progressBadge) {
            progressBadge.textContent = `Đã trả lời: ${answeredCount} / ${TOTAL_QUESTIONS} câu (${progressPercent}%)`;
        }
    }

    // ─── AUTO-SAVE SYSTEM (localStorage) ───
    const DOC_STORAGE_KEY = `doc_autosave_<?= $document['id'] ?>_<?= Session::get('user_id') ?? 'guest' ?>`;
    let isPracticeSubmitting = false;

    function savePracticeAnswers() {
        if (isPracticeSubmitting) return;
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
            localStorage.setItem(DOC_STORAGE_KEY, JSON.stringify(data));
        } catch(e) {
            console.warn('Không thể lưu vào localStorage', e);
        }
    }

    function restorePracticeAnswers() {
        try {
            const raw = localStorage.getItem(DOC_STORAGE_KEY);
            if (!raw) return;
            const data = JSON.parse(raw);
            if (!data) return;

            let restored = 0;
            if (data.radios) {
                Object.keys(data.radios).forEach(name => {
                    const val = data.radios[name];
                    const rad = document.querySelector(`input[type="radio"][name="${CSS.escape(name)}"][value="${CSS.escape(val)}"]`);
                    if (rad) {
                        rad.checked = true;
                        rad.dispatchEvent(new Event('change'));
                        restored++;
                    }
                });
            }

            if (data.inputs) {
                Object.keys(data.inputs).forEach(name => {
                    const val = data.inputs[name];
                    const inp = document.querySelector(`input[type="text"][name="${CSS.escape(name)}"]`);
                    if (inp && val) {
                        inp.value = val;
                        inp.dispatchEvent(new Event('input'));
                        restored++;
                    }
                });
            }

            if (data.textareas) {
                Object.keys(data.textareas).forEach(name => {
                    const val = data.textareas[name];
                    const ta = document.querySelector(`textarea[name="${CSS.escape(name)}"]`);
                    if (ta && val) {
                        ta.value = val;
                        ta.dispatchEvent(new Event('input'));
                        restored++;
                    }
                });
            }

            if (restored > 0 && typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'info',
                    title: 'Đã khôi phục bài làm từ phiên trước',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
        } catch(e) {
            console.warn('Lỗi khi khôi phục bài làm', e);
        }
    }

    // ─── MOBILE PANE SWITCHER ───
    function switchPracticeMobilePane(pane) {
        const left = document.querySelector('.take-left');
        const right = document.querySelector('.take-right');
        const btnLeft = document.getElementById('btnPracticePaneLeft');
        const btnRight = document.getElementById('btnPracticePaneRight');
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

    // ═══════════════════════════════════════════════════════════
    // 5. ĐỒNG HỒ ĐẾM GIỜ (TIMER)
    // ═══════════════════════════════════════════════════════════
    let remainingSeconds = DURATION_MINUTES > 0 ? DURATION_MINUTES * 60 : 0;
    let elapsedSeconds = 0;
    let timerInterval = null;

    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return (mins < 10 ? '0' : '') + mins + ':' + (secs < 10 ? '0' : '') + secs;
    }

    function initTimer() {
        const timerText = document.getElementById('timerText');
        const timerContainer = document.getElementById('timerContainer');
        if (!timerText) return;

        if (DURATION_MINUTES > 0) {
            timerText.textContent = formatTime(remainingSeconds);
            timerInterval = setInterval(() => {
                remainingSeconds--;
                timerText.textContent = formatTime(remainingSeconds);

                if (timerContainer) {
                    if (remainingSeconds <= 60) {
                        timerContainer.classList.remove('warning');
                        timerContainer.classList.add('danger');
                    } else if (remainingSeconds <= 300) {
                        timerContainer.classList.add('warning');
                        timerContainer.classList.remove('danger');
                    }
                }

                if (remainingSeconds <= 0) {
                    clearInterval(timerInterval);
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Hết giờ làm bài!',
                            text: 'Thời gian làm bài đã kết thúc. Đang tự động nộp bài làm của bạn...',
                            icon: 'info',
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            executeSubmit(true);
                        });
                    } else {
                        alert('Thời gian làm bài đã kết thúc! Hệ thống sẽ tự động nộp bài làm của bạn.');
                        executeSubmit(true);
                    }
                }
            }, 1000);
        } else {
            // Đếm xuôi thời gian tự do
            timerText.textContent = "00:00";
            timerInterval = setInterval(() => {
                elapsedSeconds++;
                timerText.textContent = formatTime(elapsedSeconds);
            }, 1000);
        }
    }

    // ═══════════════════════════════════════════════════════════
    // 6. XÁC NHẬN NỘP BÀI & THU BÀI
    // ═══════════════════════════════════════════════════════════
    function confirmPracticeSubmit() {
        // Kiểm tra kết nối mạng trước khi nộp
        if (!navigator.onLine) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Không thể nộp bài!',
                    text: 'Thiết bị của bạn hiện đang mất kết nối Internet. Bài luyện thi đã được lưu an toàn trên máy. Vui lòng kết nối lại mạng trước khi nộp bài để không bị mất dữ liệu!',
                    icon: 'error',
                    confirmButtonColor: '#16538E',
                    confirmButtonText: 'Đã hiểu'
                });
            } else {
                alert('Không thể nộp bài do mất kết nối mạng! Vui lòng kết nối lại Internet trước khi nộp bài.');
            }
            return;
        }

        // Kiểm tra thông tin khách nếu chưa đăng nhập
        if (!IS_LOGGED_IN) {
            const guestName = document.getElementById('guest_name');
            const guestPhone = document.getElementById('guest_phone');
            if (guestName && !guestName.value.trim()) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Thông tin bắt buộc', 'Vui lòng điền Họ và tên của bạn trước khi nộp bài.', 'warning');
                } else {
                    alert('Vui lòng điền Họ và tên của bạn trước khi nộp bài.');
                }
                guestName.focus();
                return;
            }
            if (guestPhone && !guestPhone.value.trim()) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Thông tin bắt buộc', 'Vui lòng điền Số điện thoại để lưu trữ kết quả.', 'warning');
                } else {
                    alert('Vui lòng điền Số điện thoại để lưu trữ kết quả.');
                }
                guestPhone.focus();
                return;
            }
        }

        if (IS_WRITING) {
            let hasContent = false;
            document.querySelectorAll('.writing-area').forEach(ta => {
                if (ta.value.trim() !== '') hasContent = true;
            });
            if (!hasContent) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Bài viết trống',
                        text: 'Bài viết của bạn đang để trống. Bạn vẫn muốn nộp bài chứ?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Vẫn nộp',
                        cancelButtonText: 'Viết tiếp'
                    }).then((res) => { if (res.isConfirmed) executeSubmit(); });
                } else {
                    if (confirm('Bài viết của bạn đang để trống. Bạn vẫn muốn nộp bài?')) executeSubmit();
                }
                return;
            } else {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Xác nhận nộp bài?',
                        text: 'Hoàn tất và nộp bài viết tự luyện của bạn?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#198754',
                        confirmButtonText: 'Nộp bài ngay',
                        cancelButtonText: 'Kiểm tra lại'
                    }).then((res) => { if (res.isConfirmed) executeSubmit(); });
                } else {
                    if (confirm('Xác nhận hoàn tất và nộp bài viết tự luyện?')) executeSubmit();
                }
                return;
            }
        }

        // Đếm số câu chưa làm
        let unanswered = 0;
        const total = TOTAL_QUESTIONS;
        let answered = 0;

        const answeredMap = {};
        document.querySelectorAll('#answersFormContainer input[type="text"][data-qnum]').forEach(input => {
            if (input.value.trim() !== '') answeredMap[input.getAttribute('data-qnum')] = true;
        });
        document.querySelectorAll('#answersFormContainer input[type="radio"][data-qnum]:checked').forEach(radio => {
            answeredMap[radio.getAttribute('data-qnum')] = true;
        });
        document.querySelectorAll('input[id^="hiddenMcq_"][data-qnum]').forEach(hidden => {
            if (hidden.value !== '') answeredMap[hidden.getAttribute('data-qnum')] = true;
        });

        answered = Object.keys(answeredMap).length;
        unanswered = Math.max(0, total - answered);

        const warningBox = document.getElementById('unansweredWarning');
        const unansweredText = document.getElementById('unansweredCount');
        if (unansweredText) unansweredText.textContent = unanswered;

        if (unanswered > 0) {
            if (warningBox) warningBox.classList.remove('d-none');
        } else {
            if (warningBox) warningBox.classList.add('d-none');
        }

        const modal = new bootstrap.Modal(document.getElementById('submitConfirmModal'));
        modal.show();
    }

    function executeSubmit(isAuto = false) {
        isPracticeSubmitting = true;
        try { localStorage.removeItem(DOC_STORAGE_KEY); } catch(e) {}
        
        if (!IS_LOGGED_IN && isAuto) {
            const guestName = document.getElementById('guest_name');
            if (guestName && !guestName.value.trim()) {
                guestName.value = 'Khách tự luyện';
            }
            const guestPhone = document.getElementById('guest_phone');
            if (guestPhone && !guestPhone.value.trim()) {
                guestPhone.value = '0900000000';
            }
        }
        document.getElementById('practiceExamForm').submit();
    }

    // Khởi tạo khi DOM sẵn sàng
    document.addEventListener('DOMContentLoaded', () => {
        initTimer();
        initProgressGrid();
        restorePracticeAnswers();

        // Gắn listener lắng nghe thay đổi input và auto-save
        document.querySelectorAll('#answersFormContainer input[type="text"]').forEach(inp => {
            inp.addEventListener('input', () => {
                updateProgress();
                savePracticeAnswers();
            });
        });
        document.querySelectorAll('#answersFormContainer input[type="radio"]').forEach(rad => {
            rad.addEventListener('change', () => {
                updateProgress();
                savePracticeAnswers();
            });
        });
        document.querySelectorAll('.writing-area').forEach(ta => {
            ta.addEventListener('input', savePracticeAnswers);
        });

        // ─── NETWORK CONNECTIVITY MONITOR & PERIODIC AUTOSAVE ───
        function updatePracticeNetworkStatus() {
            const isOnline = navigator.onLine;
            const badge = document.getElementById('practiceNetworkBadge');
            const dot = document.getElementById('practiceNetworkDot');
            const text = document.getElementById('practiceNetworkText');
            const banner = document.getElementById('practiceOfflineBanner');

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
            updatePracticeNetworkStatus();
            savePracticeAnswers();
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
            updatePracticeNetworkStatus();
            savePracticeAnswers();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Mất kết nối Internet!',
                    text: 'Bài luyện thi của bạn đang được tự động lưu an toàn trên máy tính này. Vui lòng kiểm tra lại đường truyền và không tải lại trang!',
                    icon: 'warning',
                    confirmButtonColor: '#16538E',
                    confirmButtonText: 'Đã hiểu'
                });
            }
        });
        updatePracticeNetworkStatus();

        // Tự động lưu định kỳ mỗi 15 giây
        setInterval(savePracticeAnswers, 15000);

        updateProgress();

        // Responsive initial state on mobile
        if (window.innerWidth < 992) {
            const right = document.querySelector('.take-right');
            if (right) right.classList.add('mobile-hidden');
        }

        // Prevent accidental tab closing
        window.addEventListener('beforeunload', (e) => {
            if (!isPracticeSubmitting) {
                e.preventDefault();
                e.returnValue = 'Bạn đang làm bài thi. Dữ liệu có thể chưa được gửi đi!';
            }
        });

        // Intercept exit link
        const exitBtn = document.getElementById('btnExitPractice');
        if (exitBtn) {
            exitBtn.addEventListener('click', (e) => {
                e.preventDefault();
                const targetUrl = exitBtn.getAttribute('href');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Thoát phòng luyện thi?',
                        text: 'Bạn có chắc muốn thoát? Đáp án chưa nộp vẫn sẽ được tạm lưu trên trình duyệt này.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Đồng ý thoát',
                        cancelButtonText: 'Ở lại làm bài'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            isPracticeSubmitting = true;
                            window.location.href = targetUrl;
                        }
                    });
                } else {
                    if (confirm('Bạn có chắc chắn muốn thoát phòng luyện thi?')) {
                        isPracticeSubmitting = true;
                        window.location.href = targetUrl;
                    }
                }
            });
        }
    });
</script>
