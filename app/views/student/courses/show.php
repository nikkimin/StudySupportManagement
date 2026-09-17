<?php
$courseDetail = $courseDetail ?? [];
$lessons      = $lessons      ?? [];
?>

<!-- Header & Back Button -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
    <div>
        <a href="<?= url('student/courses') ?>" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold mb-2 d-inline-flex align-items-center gap-1">
            <span class="material-symbols-outlined fs-6">arrow_back</span>
            <span>Tất cả lớp học</span>
        </a>
        <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:1.8rem;letter-spacing:-0.5px;">
            <?= e($courseDetail['class_name'] ?? 'Chi tiết lớp học') ?>
        </h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.9rem;">
            <?= e($courseDetail['course_name'] ?? '') ?>
            · <span class="fw-bold" style="color:var(--primary);">Đầu vào: <?= e($courseDetail['entry_score'] ?: '—') ?></span>
            · <span class="fw-bold" style="color:var(--primary);">Đầu ra: <?= e($courseDetail['target_score'] ?: '—') ?></span>
        </p>
    </div>
</div>

<div class="row g-4">

    <!-- CỘT TRÁI: Thông tin lớp -->
    <div class="col-12 col-lg-4">
        <!-- Ảnh bìa lớp học -->
        <div class="rounded-4 overflow-hidden mb-4 shadow-sm" style="height: 160px; background: var(--surface-container-high);">
            <img src="<?= class_image($courseDetail['class_image'] ?? null) ?>" alt="<?= e($courseDetail['class_name'] ?? '') ?>" class="w-100 h-100 object-fit-cover">
        </div>

        <!-- Giáo viên -->
        <div class="card-custom p-4 mb-4 text-center">
            <?php
            $tName = $courseDetail['teacher_name'] ?? 'Chưa phân công';
            $colors = ['#4CAF50','#2196F3','#FF9800','#9C27B0'];
            $bg = $colors[crc32($tName) % count($colors)];
            ?>
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder mx-auto mb-3"
                 style="width:64px;height:64px;background:<?= $bg ?>;font-size:1.4rem;">
                <?= mb_strtoupper(mb_substr($tName, 0, 1)) ?>
            </div>
            <h5 class="fw-bolder mb-1" style="font-size:1rem;"><?= e($tName) ?></h5>
            <p class="text-outline mb-3" style="font-size:0.82rem;">Giáo viên phụ trách</p>
            <?php if (!empty($courseDetail['teacher_email'])): ?>
            <a href="mailto:<?= e($courseDetail['teacher_email']) ?>"
               class="btn btn-sm fw-bold rounded-pill px-3 py-1"
               style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.8rem;">
                <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">mail</span>
                Liên hệ
            </a>
            <?php endif; ?>
        </div>

        <!-- Thông tin lớp -->
        <div class="card-custom p-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">Thông tin lớp</h6>
            <div class="d-flex flex-column gap-3">
                <?php
                $infos = [
                    ['meeting_room', 'Phòng học',  $courseDetail['room']     ?? '—'],
                    ['schedule',     'Lịch học',   $courseDetail['schedule'] ?? '—'],
                    ['calendar_today','Tham gia',  !empty($courseDetail['enrolled_at']) ? date('d/m/Y', strtotime($courseDetail['enrolled_at'])) : '—'],
                    ['group',        'Sĩ số',      ($courseDetail['max_students'] ?? 30) . ' học viên'],
                ];
                foreach ($infos as [$icon, $label, $value]):
                ?>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px;background:var(--primary-container);">
                        <span class="material-symbols-outlined" style="font-size:0.95rem;color:var(--primary);"><?= $icon ?></span>
                    </div>
                    <div>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.72rem;"><?= $label ?></p>
                        <p class="mb-0 fw-bold" style="font-size:0.88rem;"><?= e($value) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- CỘT PHẢI: Danh sách Bài học / Bài tập (Dropdown) -->
    <div class="col-12 col-lg-8">
        <div class="card-custom p-0 overflow-hidden mb-4">

            <!-- Header với Nút chuyển đổi riêng biệt -->
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center"
                 style="background:rgba(242,245,227,0.4);border-color:var(--outline-variant)!important;">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button id="btn-lessons" class="btn btn-sm rounded-pill fw-bold px-3 py-1_5" 
                            style="background:var(--primary);color:white;border:none;font-size:0.875rem;"
                            onclick="switchView('lessons')">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:0.95rem;">menu_book</span>
                        Bài học của lớp
                    </button>
                    <button id="btn-quizzes" class="btn btn-sm rounded-pill fw-bold px-3 py-1_5" 
                            style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.875rem;"
                            onclick="switchView('quizzes')">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:0.95rem;">assignment</span>
                        Bài tập & Kiểm tra
                    </button>
                </div>
            </div>

            <!-- TAB 1: Danh sách Bài học -->
            <div id="tab-lessons" class="d-flex flex-column">
                <?php if (!empty($lessons)): ?>
                    <?php
                    $statusLabel = ['upcoming'=>'Sắp học','taught'=>'Đã dạy','cancelled'=>'Đã hủy'];
                    $statusStyle = [
                        'upcoming'  => ['#1565C0','#E3F2FD'],
                        'taught'    => ['#2E7D32','#E8F5E9'],
                        'cancelled' => ['#C62828','#FFEBEE'],
                    ];
                    foreach ($lessons as $i => $l):
                        $st = !empty($l['lesson_status']) ? $l['lesson_status'] : ($l['session_status'] ?? 'upcoming');
                        [$stColor, $stBg] = $statusStyle[$st] ?? ['#1565C0','#E3F2FD'];
                        $hasVideo = !empty($l['lesson_video']);
                        $lessonQuizzes = [];
                        if (!empty($l['lesson_id'])) {
                            $lessonQuizzes = array_filter($quizzes ?? [], fn($q) => (int)($q['lesson_id'] ?? 0) === (int)$l['lesson_id']);
                        }
                    ?>
                    <div id="session-<?= $l['id'] ?>" data-session-id="<?= $l['id'] ?>" class="px-4 py-3 hover-row session-item-row" style="border-bottom:1px solid var(--outline-variant); transition: all 0.3s ease;">
                        <div class="d-flex align-items-center gap-3">
                            <!-- Số thứ tự -->
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bolder text-white flex-shrink-0"
                                 style="width:32px;height:32px;font-size:0.75rem;background:<?= $st === 'taught' ? 'var(--primary)' : 'var(--outline)' ?>;">
                                <?= $i+1 ?>
                            </div>

                            <!-- Nội dung -->
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span class="fw-bold" style="font-size:0.9rem;">Buổi <?= $i+1 ?>: <?= !empty($l['lesson_title']) ? e($l['lesson_title']) : 'Chưa cập nhật bài học' ?></span>
                                    <span class="badge rounded-pill fw-bold"
                                          style="background:<?= $stBg ?>;color:<?= $stColor ?>;font-size:0.65rem;padding:3px 8px;">
                                        <?= $statusLabel[$st] ?? $st ?>
                                    </span>
                                </div>
                                <div class="d-flex gap-3 flex-wrap" style="font-size:0.75rem;color:var(--outline);">
                                    <?php if (!empty($l['session_date'])): ?>
                                    <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">calendar_today</span> <?= date('d/m/Y', strtotime($l['session_date'])) ?></span>
                                    <?php endif; ?>
                                    <?php if ($hasVideo): ?>
                                    <span style="color:var(--primary);"><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">smart_display</span> Video bài giảng</span>
                                    <?php endif; ?>
                                    <?php if (!empty($lessonQuizzes)): ?>
                                    <span style="color:var(--secondary);"><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">assignment</span> <?= count($lessonQuizzes) ?> bài tập</span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Nút xem chi tiết buổi học -->
                            <?php if (!empty($l['lesson_id'])): ?>
                            <a href="<?= url('student/lessons/' . $l['lesson_id']) ?>"
                               class="btn btn-sm fw-bold rounded-pill flex-shrink-0 d-inline-flex align-items-center gap-1"
                               style="background:var(--primary);color:white;border:none;font-size:0.78rem;padding:6px 14px;box-shadow: 0 2px 6px rgba(22, 83, 142, 0.15);">
                                <span class="material-symbols-outlined" style="font-size:0.95rem;">play_arrow</span>
                                Vào học & Làm bài
                            </a>
                            <?php else: ?>
                            <span class="badge rounded-pill fw-medium flex-shrink-0"
                                  style="background:var(--surface-container-high);color:var(--outline);font-size:0.72rem;padding:6px 12px;">
                                Chưa mở
                            </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <span class="material-symbols-outlined fs-1 d-block mb-2" style="color:var(--outline-variant);">menu_book</span>
                        <p class="fw-bold mb-1">Chưa có bài học nào</p>
                        <p class="text-outline mb-0" style="font-size:0.85rem;">Giáo viên chưa tạo bài học cho lớp này.</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TAB 2: Danh sách Bài tập (Mới bổ sung) -->
            <div id="tab-quizzes" class="d-flex flex-column" style="display:none !important;">
                <?php if (!empty($quizzes)): ?>
                    <?php foreach ($quizzes as $i => $q): 
                        $hasSub = !empty($q['submission_id']);
                        $isOverdue = !empty($q['due_date']) && strtotime($q['due_date']) < time() && !$hasSub;
                    ?>
                    <div class="d-flex align-items-center gap-3 px-4 py-3 hover-row"
                         style="border-bottom:1px solid var(--outline-variant);">

                        <!-- Số thứ tự -->
                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bolder text-white flex-shrink-0"
                             style="width:32px;height:32px;font-size:0.75rem;background:<?= $hasSub ? 'var(--primary)' : 'var(--outline)' ?>;">
                            <?= $i+1 ?>
                        </div>

                        <!-- Nội dung bài tập -->
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span class="fw-bold" style="font-size:0.9rem;"><?= e($q['title']) ?></span>
                                <?php if (!empty($q['lesson_order_num']) || !empty($q['lesson_title'])): ?>
                                    <span class="badge rounded-pill bg-primary-subtle text-primary fw-bold" style="font-size:0.7rem;padding:3px 10px;">
                                        <span class="material-symbols-outlined align-middle" style="font-size:0.8rem;">event_available</span>
                                        Buổi <?= $q['lesson_order_num'] ?? '—' ?><?= !empty($q['lesson_title']) ? ': ' . e($q['lesson_title']) : '' ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary fw-bold" style="font-size:0.7rem;padding:3px 10px;">
                                        Toàn khóa học
                                    </span>
                                <?php endif; ?>
                                <?php if ($hasSub): ?>
                                    <span class="badge rounded-pill fw-bold" style="background:#E8F5E9;color:#2E7D32;font-size:0.65rem;padding:3px 8px;">
                                        Hoàn thành
                                    </span>
                                <?php elseif ($isOverdue): ?>
                                    <span class="badge rounded-pill fw-bold" style="background:#FFEBEE;color:#C62828;font-size:0.65rem;padding:3px 8px;">
                                        Đã quá hạn
                                    </span>
                                <?php else: ?>
                                    <span class="badge rounded-pill fw-bold" style="background:#FFF3E0;color:#E65100;font-size:0.65rem;padding:3px 8px;">
                                        Chưa làm
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex gap-3 flex-wrap" style="font-size:0.75rem;color:var(--outline);">
                                <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">question_mark</span> <?= $q['question_count'] ?> câu hỏi</span>
                                <?php if (!empty($q['due_date'])): ?>
                                    <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">alarm</span> Hạn nộp: <?= date('d/m/Y H:i', strtotime($q['due_date'])) ?></span>
                                <?php endif; ?>
                                <?php if ($hasSub): ?>
                                    <span class="fw-bold" style="color:var(--primary);"><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">grade</span> Điểm: <?= number_format((float)$q['score'], 1) ?>/9.0</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Nút hành động -->
                        <?php if ($hasSub): ?>
                            <a href="<?= url('student/quizzes/result/' . $q['id']) ?>"
                               class="btn btn-sm fw-bold rounded-pill flex-shrink-0"
                               style="background:var(--primary-container);color:var(--on-primary-container);border:none;font-size:0.78rem;padding:6px 14px;">
                                Kết quả
                            </a>
                        <?php elseif ($isOverdue): ?>
                            <button class="btn btn-sm rounded-pill flex-shrink-0 disabled"
                                    style="background:var(--surface-container-high);color:var(--outline);border:none;font-size:0.78rem;padding:6px 14px;">
                                Khóa
                            </button>
                        <?php else: ?>
                            <a href="<?= url('student/quizzes/' . $q['id']) ?>"
                               class="btn btn-sm fw-bold rounded-pill flex-shrink-0 text-white"
                               style="background:var(--primary);border:none;font-size:0.78rem;padding:6px 14px;">
                                Làm bài
                            </a>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5">
                        <span class="material-symbols-outlined fs-1 d-block mb-2" style="color:var(--outline-variant);">assignment</span>
                        <p class="fw-bold mb-1">Chưa có bài tập nào</p>
                        <p class="text-outline mb-0" style="font-size:0.85rem;">Lớp học chưa được giao bài tập nào.</p>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<style>
@keyframes sessionGlowPulse {
    0% {
        box-shadow: 0 0 0 0 rgba(22, 152, 220, 0.8);
        background-color: #FFF9C4 !important;
        border-left: 5px solid #F49819 !important;
    }
    30% {
        box-shadow: 0 0 0 10px rgba(22, 152, 220, 0.35);
        background-color: #E2EFFE !important;
        border-left: 5px solid #1698DC !important;
    }
    60% {
        box-shadow: 0 0 0 16px rgba(22, 152, 220, 0.15);
        background-color: #FFF9C4 !important;
        border-left: 5px solid #F49819 !important;
    }
    100% {
        box-shadow: none;
        background-color: transparent;
        border-left: 1px solid var(--outline-variant);
    }
}
.session-highlight-glow {
    animation: sessionGlowPulse 3.5s ease-in-out forwards !important;
}
</style>

<script>
function switchView(viewType) {
    const lessonsDiv = document.getElementById('tab-lessons');
    const quizzesDiv = document.getElementById('tab-quizzes');
    const btnLessons = document.getElementById('btn-lessons');
    const btnQuizzes = document.getElementById('btn-quizzes');
    
    if (viewType === 'lessons') {
        lessonsDiv.setAttribute('style', 'display: flex !important;');
        quizzesDiv.setAttribute('style', 'display: none !important;');
        
        btnLessons.style.background = 'var(--primary)';
        btnLessons.style.color = 'white';
        
        btnQuizzes.style.background = 'var(--surface-container-high)';
        btnQuizzes.style.color = 'var(--on-surface)';
    } else {
        lessonsDiv.setAttribute('style', 'display: none !important;');
        quizzesDiv.setAttribute('style', 'display: flex !important;');
        
        btnQuizzes.style.background = 'var(--primary)';
        btnQuizzes.style.color = 'white';
        
        btnLessons.style.background = 'var(--surface-container-high)';
        btnLessons.style.color = 'var(--on-surface)';
    }
}

document.addEventListener('DOMContentLoaded', function() {
    function checkAndHighlight() {
        const hash = window.location.hash;
        let targetId = null;
        if (hash && hash.startsWith('#session-')) {
            targetId = hash.substring(1);
        } else {
            const urlParams = new URLSearchParams(window.location.search);
            const hl = urlParams.get('highlight_session');
            if (hl) targetId = 'session-' + hl;
        }

        if (targetId) {
            switchView('lessons');
            setTimeout(() => {
                const el = document.getElementById(targetId);
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    el.classList.add('session-highlight-glow');
                }
            }, 250);
        }
    }
    checkAndHighlight();
    window.addEventListener('hashchange', checkAndHighlight);
});
</script>