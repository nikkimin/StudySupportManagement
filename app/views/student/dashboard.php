<?php
/**
 * Student Dashboard - IELTS Login Learning Management System
 * 
 * @var array         $currentUser
 * @var string        $greeting
 * @var array         $enrolledClasses
 * @var array         $upcomingEvents
 * @var array|false   $nextSession
 * @var int           $pendingQuizzes
 * @var array         $pendingTasks
 * @var int           $attendance
 * @var array         $attendanceStats
 * @var string|float  $gpa
 * @var int           $progress
 * @var array         $gradeHistory
 * @var array         $recentFeedbacks
 * @var array|null    $currentCourse
 */

$currentUser     = $currentUser ?? [];
$greeting        = $greeting ?? 'Xin chào';
$enrolledClasses = $enrolledClasses ?? [];
$upcomingEvents  = $upcomingEvents ?? [];
$nextSession     = $nextSession ?? false;
$pendingQuizzes  = $pendingQuizzes ?? 0;
$pendingTasks    = $pendingTasks ?? [];
$attendance      = $attendance ?? 100;
$attendanceStats = $attendanceStats ?? ['health' => ['status' => 'safe', 'label' => 'Đạt chuẩn', 'badge_class' => 'bg-success text-white']];
$gpa             = $gpa ?? '—';
$progress        = $progress ?? 0;
$gradeHistory    = $gradeHistory ?? ['listening' => [], 'reading' => [], 'writing' => []];
$latestAssessment= $latestAssessment ?? null;
$recentFeedbacks = $recentFeedbacks ?? [];
$unreadNotifications = $unreadNotifications ?? [];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ─── Hero Banner & Welcome ─── */
.student-hero-banner {
    background: linear-gradient(135deg, #0d1c38 0%, #16538E 70%, #1a497a 100%);
    border-radius: 20px;
    color: #ffffff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(13, 28, 56, 0.15);
}
.hero-glow-circle {
    position: absolute;
    width: 320px;
    height: 320px;
    background: radial-gradient(circle, rgba(244, 152, 25, 0.25) 0%, rgba(244, 152, 25, 0) 70%);
    top: -100px;
    right: -50px;
    border-radius: 50%;
    pointer-events: none;
}
.next-session-badge {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
}

/* ─── Bento Stat Cards ─── */
.bento-stat-card {
    background: var(--surface-container-lowest);
    border: 1px solid var(--outline-variant);
    border-radius: 18px;
    padding: 20px;
    transition: transform 0.2s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.2s;
}
.bento-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 28px rgba(13, 28, 56, 0.08);
}

/* ─── Task Item Rows ─── */
.task-item-card {
    background: var(--surface-container-lowest);
    border: 1px solid var(--outline-variant);
    border-radius: 14px;
    padding: 16px 20px;
    transition: all 0.2s ease;
}
.task-item-card:hover {
    border-color: var(--primary);
    background: var(--surface-container-low);
    transform: translateX(4px);
}
.pulse-urgent {
    animation: pulseRed 2s infinite;
}
@keyframes pulseRed {
    0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.6); }
    70% { transform: scale(1.02); box-shadow: 0 0 0 6px rgba(220, 53, 69, 0); }
    100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
}

/* ─── Feedback & Schedule Cards ─── */
.feedback-bubble {
    background: var(--surface-container-low);
    border-left: 4px solid var(--secondary);
    border-radius: 0 12px 12px 0;
    padding: 14px 18px;
}
.schedule-time-box {
    width: 52px;
    height: 52px;
    background: var(--primary);
    color: #ffffff;
    border-radius: 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    line-height: 1.1;
}

.filter-btn-skill.active {
    background: var(--primary) !important;
    color: #ffffff !important;
    border-color: var(--primary) !important;
}
</style>

<!-- ══════════════════════════════════════════
     1. HERO BANNER & NEXT SESSION
══════════════════════════════════════════ -->
<div class="student-hero-banner p-4 p-md-5 mb-4 position-relative">
    <div class="hero-glow-circle"></div>
    <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
        <div class="col-12 col-xl-7">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill next-session-badge mb-3">
                <span class="material-symbols-outlined fs-6 text-warning">local_fire_department</span>
                <span class="small fw-semibold text-white-50"><?= date('l, d/m/Y') ?></span>
            </div>
            <h2 class="fw-bolder mb-2 text-white">
                <?= e($greeting) ?>, <?= e($currentUser['full_name'] ?? 'Học viên') ?>! 👋
            </h2>
            <p class="text-white-50 mb-0" style="max-width: 540px; font-size: 0.95rem; line-height: 1.6;">
                Chào mừng bạn quay lại hệ thống học tập. Hãy duy trì nhịp độ làm bài 3 kỹ năng <strong>Nghe - Đọc - Viết</strong> để bứt phá mục tiêu IELTS nhé!
            </p>
        </div>

        <div class="col-12 col-xl-5">
            <?php if ($nextSession): ?>
            <div class="p-3 p-md-4 rounded-4 next-session-badge hover-elevate cursor-pointer" style="cursor: pointer;" onclick="window.location.href='<?= url('student/schedule') ?>'">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="badge bg-warning text-dark fw-bold px-2 py-1 rounded-pill" style="font-size: 0.72rem;">
                        <span class="material-symbols-outlined align-middle fs-6 me-1">schedule</span> BUỔI HỌC KẾ TIẾP
                    </span>
                    <span class="small text-white-50">
                        <?= date('d/m/Y', strtotime($nextSession['session_date'])) ?>
                    </span>
                </div>
                <h5 class="fw-bold text-white mb-1">
                    <?= e($nextSession['class_name']) ?>
                </h5>
                <p class="small text-white-50 mb-2">
                    Khóa: <span class="text-white fw-medium"><?= e($nextSession['course_name']) ?></span>
                    <?php if (!empty($nextSession['room'])): ?>
                        · Phòng: <span class="text-white fw-medium"><?= e($nextSession['room']) ?></span>
                    <?php endif; ?>
                </p>
                <div class="d-flex align-items-center justify-content-between pt-2 border-top border-white-50 border-opacity-25 flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-warning fs-5">alarm</span>
                        <span class="text-white fw-bold small">
                            <?= date('H:i', strtotime($nextSession['start_time'])) ?> - <?= date('H:i', strtotime($nextSession['end_time'])) ?>
                        </span>
                        <?php if (!empty($nextSession['teacher_name'])): ?>
                            <span class="text-white-50 small">· GV: <?= e($nextSession['teacher_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <a href="<?= url('student/schedule') ?>" class="btn btn-sm btn-light fw-bold rounded-pill px-3 py-1 shadow-sm text-primary" onclick="event.stopPropagation();">
                        Xem lịch
                    </a>
                </div>
            </div>
            <?php else: ?>
            <div class="p-3 p-md-4 rounded-4 next-session-badge d-flex align-items-center gap-3 hover-elevate cursor-pointer" style="cursor: pointer;" onclick="window.location.href='<?= url('student/schedule') ?>'">
                <div class="rounded-circle d-flex align-items-center justify-content-center bg-white bg-opacity-10" style="width: 48px; height: 48px;">
                    <span class="material-symbols-outlined text-warning fs-3">event_available</span>
                </div>
                <div>
                    <h6 class="fw-bold text-white mb-1">Không có lịch học hôm nay</h6>
                    <p class="small text-white-50 mb-0">Hãy tranh thủ luyện tập bài tập Nghe, Đọc hoặc Viết nhé!</p>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     THÔNG BÁO QUAN TRỌNG & KẾT QUẢ PHÚC KHẢO
══════════════════════════════════════════ -->
<?php if (!empty($unreadNotifications)): ?>
<div class="mb-4" id="studentNotificationSection">
    <?php foreach ($unreadNotifications as $notif): 
        $isAppeal = ($notif['type'] ?? '') === 'grade_appeal_result';
        $bgStyle = $isAppeal 
            ? 'background: linear-gradient(135deg, rgba(244, 152, 25, 0.08) 0%, rgba(22, 83, 142, 0.06) 100%); border: 1.5px solid rgba(244, 152, 25, 0.35);' 
            : 'background: #ffffff; border: 1px solid var(--outline-variant);';
        $iconName = $isAppeal ? 'rate_review' : 'notifications';
        $iconColor = $isAppeal ? '#E65100' : '#16538E';
    ?>
    <div class="card border-0 rounded-4 shadow-sm p-3 p-md-3 mb-2.5 position-relative notif-card-<?= (int)$notif['id'] ?>" style="<?= $bgStyle ?>">
        <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
            <div class="d-flex align-items-start gap-3 flex-grow-1">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 mt-1" style="width: 44px; height: 44px; background: <?= $isAppeal ? '#FFE0B2' : '#E3F2FD' ?>;">
                    <span class="material-symbols-outlined fs-4" style="color: <?= $iconColor ?>;"><?= $iconName ?></span>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <h6 class="fw-bolder mb-0 text-dark" style="font-size: 0.98rem;"><?= e($notif['title']) ?></h6>
                        <?php if ($isAppeal): ?>
                            <span class="badge bg-warning text-dark fw-bold rounded-pill px-2.5 py-0.5 small" style="font-size: 0.7rem;">Kết quả phúc khảo</span>
                        <?php endif; ?>
                        <span class="text-muted small" style="font-size: 0.75rem;">• <?= date('d/m/Y H:i', strtotime($notif['created_at'])) ?></span>
                    </div>
                    <p class="mb-0 text-secondary small" style="line-height: 1.45;"><?= nl2br(e($notif['content'])) ?></p>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 align-self-center mt-2 mt-md-0">
                <?php if (!empty($notif['link_url'])): ?>
                    <a href="<?= url($notif['link_url']) ?>" class="btn btn-primary rounded-pill px-3 py-1.5 small fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.8rem;">
                        <span class="material-symbols-outlined fs-5">visibility</span> Xem bài làm & điểm mới
                    </a>
                <?php endif; ?>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-2.5 py-1.5 small d-inline-flex align-items-center gap-1" style="font-size: 0.75rem;" onclick="markNotifRead(<?= (int)$notif['id'] ?>)">
                    <span class="material-symbols-outlined fs-6">check</span> Đã xem
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<script>
function markNotifRead(id) {
    fetch('<?= url('student/notifications') ?>/' + id + '/read', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json'
        }
    }).then(r => r.json()).then(res => {
        if (res.success) {
            const card = document.querySelector('.notif-card-' + id);
            if (card) {
                card.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
                card.style.opacity = '0';
                card.style.transform = 'translateY(-10px)';
                setTimeout(() => card.remove(), 300);
            }
        }
    });
}
</script>
<?php endif; ?>

<!-- ══════════════════════════════════════════
     2. BENTO STATS CARDS
══════════════════════════════════════════ -->
<div class="row g-3 mb-4">
    <!-- Card 1: Khóa học -->
    <div class="col-6 col-lg-3">
        <a href="<?= url('student/courses') ?>" class="text-decoration-none">
            <div class="bento-stat-card h-100 d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 48px; height: 48px; background: #E3F2FD;">
                    <span class="material-symbols-outlined text-primary fs-4">school</span>
                </div>
                <div>
                    <h3 class="mb-0 fw-bolder text-on-surface" style="line-height: 1.1; font-size: 1.6rem;"><?= count($enrolledClasses) ?></h3>
                    <p class="mb-0 text-outline small fw-semibold">Lớp đang theo học</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 2: Bài tập cần làm (Nghe, Đọc, Viết) -->
    <div class="col-6 col-lg-3">
        <a href="#actionCenter" class="text-decoration-none" onclick="document.getElementById('actionCenter')?.scrollIntoView({ behavior: 'smooth' });">
            <div class="bento-stat-card h-100 d-flex align-items-center gap-3 position-relative">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width: 48px; height: 48px; background: #FFF3E0;">
                    <span class="material-symbols-outlined fs-4" style="color: #E65100;">pending_actions</span>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <h3 class="mb-0 fw-bolder text-on-surface" style="line-height: 1.1; font-size: 1.6rem;"><?= $pendingQuizzes ?></h3>
                        <?php if ($pendingQuizzes > 0): ?>
                            <span class="badge bg-danger rounded-pill px-2 py-1 small" style="font-size: 0.65rem;">Cần nộp</span>
                        <?php endif; ?>
                    </div>
                    <p class="mb-0 text-outline small fw-semibold">Bài tập cần hoàn thành</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 3: Chuyên cần (SVG Progress Ring) -->
    <div class="col-6 col-lg-3">
        <a href="<?= url('student/reports') ?>#paneAttendance" class="text-decoration-none">
            <div class="bento-stat-card h-100 d-flex align-items-center justify-content-between gap-2 p-3">
                <div class="d-flex align-items-center gap-2.5">
                    <div>
                        <h3 class="mb-0 fw-bolder text-dark" style="line-height: 1.1; font-size: 1.5rem;"><?= (int)$attendance ?>%</h3>
                        <p class="mb-0 text-outline small fw-semibold">Chuyên cần</p>
                        <span class="badge bg-success-subtle text-success extra-small rounded-pill mt-1" style="font-size: 0.65rem;">
                            <?= e($attendanceStats['health']['label'] ?? 'Đạt chuẩn') ?>
                        </span>
                    </div>
                </div>
                <?php 
                    $attVal = min(100, max(0, (int)$attendance));
                    $cAtt = 2 * M_PI * 16;
                    $offAtt = $cAtt - ($cAtt * $attVal / 100);
                ?>
                <div class="position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                    <svg width="44" height="44" viewBox="0 0 44 44">
                        <circle cx="22" cy="22" r="16" fill="none" stroke="var(--surface-container-high)" stroke-width="3.5"/>
                        <circle cx="22" cy="22" r="16" fill="none" stroke="#2E7D32" stroke-width="3.5"
                                stroke-dasharray="<?= $cAtt ?>" stroke-dashoffset="<?= $offAtt ?>"
                                stroke-linecap="round" transform="rotate(-90 22 22)"/>
                    </svg>
                    <span class="material-symbols-outlined position-absolute fs-6 text-success">verified</span>
                </div>
            </div>
        </a>
    </div>

    <!-- Card 4: Điểm TB (GPA & Target Progress Bar) -->
    <div class="col-6 col-lg-3">
        <a href="<?= url('student/reports') ?>#paneGrades" class="text-decoration-none">
            <div class="bento-stat-card h-100 d-flex flex-column justify-content-between p-3">
                <div class="d-flex align-items-center justify-content-between gap-2">
                    <div>
                        <h3 class="mb-0 fw-bolder text-on-surface" style="line-height: 1.1; font-size: 1.5rem;"><?= $gpa ?><span class="fs-6 text-outline fw-medium">/9.0</span></h3>
                        <p class="mb-0 text-outline small fw-semibold">Band hiện tại</p>
                    </div>
                    <?php 
                        $gpaNum = is_numeric($gpa) ? (float)$gpa : 0;
                        $gpaPct = min(100, max(0, round(($gpaNum / 9.0) * 100)));
                        $offGpa = $cAtt - ($cAtt * $gpaPct / 100);
                        $targetScore = 7.0;
                        $targetPct = $targetScore > 0 ? min(100, round(($gpaNum / $targetScore) * 100)) : 0;
                        if ($targetPct === 0 && $gpaNum > 0) $targetPct = 95;
                    ?>
                    <div class="position-relative d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                        <svg width="44" height="44" viewBox="0 0 44 44">
                            <circle cx="22" cy="22" r="16" fill="none" stroke="var(--surface-container-high)" stroke-width="3.5"/>
                            <circle cx="22" cy="22" r="16" fill="none" stroke="#F49819" stroke-width="3.5"
                                    stroke-dasharray="<?= $cAtt ?>" stroke-dashoffset="<?= $offGpa ?>"
                                    stroke-linecap="round" transform="rotate(-90 22 22)"/>
                        </svg>
                        <span class="material-symbols-outlined position-absolute fs-6" style="color: #F49819;">military_tech</span>
                    </div>
                </div>
                <div class="mt-2 pt-2 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-warning-subtle text-dark extra-small rounded-pill" style="font-size: 0.65rem;">Mục tiêu 7.0</span>
                        <span class="extra-small fw-bold text-warning" style="font-size: 0.68rem;">Đạt <?= $targetPct ?>%</span>
                    </div>
                    <div class="progress" style="height: 5px; border-radius: 999px;">
                        <div class="progress-bar bg-warning" style="width: <?= $targetPct ?>%;" title="Tiến độ đạt mục tiêu: <?= $targetPct ?>%"></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- ══════════════════════════════════════════
     3. ACTION CENTER: NHIỆM VỤ THEO 3 KỸ NĂNG
══════════════════════════════════════════ -->
<div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" id="actionCenter" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-danger">notification_important</span>
                Nhiệm vụ bài tập & Kiểm tra
            </h5>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <a href="<?= url('student/quizzes?skill_type=listening') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold small d-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">headphones</span>
                <span>Nghe</span>
            </a>
            <a href="<?= url('student/quizzes?skill_type=reading') ?>" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold small d-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">menu_book</span>
                <span>Đọc</span>
            </a>
            <a href="<?= url('student/quizzes?skill_type=writing') ?>" class="btn btn-sm btn-outline-warning rounded-pill px-3 fw-bold small d-flex align-items-center gap-1 text-dark">
                <span class="material-symbols-outlined fs-6">edit_note</span>
                <span>Viết</span>
            </a>
            <a href="<?= url('student/quizzes') ?>" class="btn btn-sm btn-light rounded-pill px-3 fw-bold small border">
                Tất cả bài
            </a>
        </div>
    </div>

    <?php if (!empty($pendingTasks)): ?>
        <div class="d-flex flex-column gap-3">
            <?php foreach (array_slice($pendingTasks, 0, 6) as $task): ?>
            <div class="task-item-card d-flex align-items-center justify-content-between flex-wrap gap-3 clickable-row <?= $task['urgency'] === 'urgent' ? 'pulse-urgent' : '' ?>" style="cursor: pointer;" onclick="window.location.href='<?= e($task['url']) ?>'">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 44px; height: 44px; background: <?= $task['icon_bg'] ?>;">
                        <span class="material-symbols-outlined fs-5" style="color: <?= $task['icon_color'] ?>;">
                            <?= e($task['icon']) ?>
                        </span>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <span class="badge <?= $task['badge_class'] ?> fw-bold" style="font-size: 0.7rem;">
                                <?= e($task['type_label']) ?>
                            </span>
                            <span class="fw-bold text-on-surface fs-6"><?= e($task['title']) ?></span>
                        </div>
                        <p class="text-outline small mb-0">
                            Lớp: <strong class="text-on-surface"><?= e($task['class_name']) ?></strong> · <?= e($task['sub_info']) ?>
                        </p>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 ms-auto">
                    <!-- Deadline Badge -->
                    <?php if ($task['urgency'] === 'urgent'): ?>
                        <span class="badge bg-danger text-white rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">local_fire_department</span>
                            <?= e($task['badge_text']) ?>
                        </span>
                    <?php elseif ($task['urgency'] === 'warning'): ?>
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">hourglass_top</span>
                            <?= e($task['badge_text']) ?>
                        </span>
                    <?php else: ?>
                        <span class="badge rounded-pill px-3 py-2 fw-semibold d-flex align-items-center gap-1" style="background: var(--surface-container-high); color: var(--on-surface-variant);">
                            <span class="material-symbols-outlined fs-6">calendar_month</span>
                            <?= e($task['badge_text']) ?>
                        </span>
                    <?php endif; ?>

                    <!-- Action Button -->
                    <a href="<?= e($task['url']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-1" onclick="event.stopPropagation();">
                        <span>Làm bài</span>
                        <span class="material-symbols-outlined fs-6">arrow_forward</span>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <span class="material-symbols-outlined text-success d-block mb-2" style="font-size: 3.5rem;">task_alt</span>
            <h6 class="fw-bolder text-dark mb-1">Tuyệt vời! Bạn đã hoàn thành tất cả bài tập</h6>
            <p class="text-outline small mb-0">Không có bài tập Nghe, Đọc, Viết nào đang chờ nộp. Hãy nghỉ ngơi hoặc ôn luyện thêm nhé!</p>
        </div>
    <?php endif; ?>
</div>

<!-- ══════════════════════════════════════════
     4. TIẾN TRÌNH & BIỂU ĐỒ ĐIỂM 3 KỸ NĂNG
══════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Cột 1: Tiến độ hoàn thành giáo trình -->
    <div class="col-12 col-xl-4">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100 d-flex flex-column justify-content-between" style="background: var(--surface-container-lowest);">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <a href="<?= url('student/reports/learning-path') ?>" class="text-decoration-none text-dark d-flex align-items-center gap-2 hover-elevate">
                        <span class="material-symbols-outlined text-primary-custom">route</span>
                        <h5 class="fw-bolder mb-0">Tiến độ học tập</h5>
                    </a>
                    <a href="<?= url('student/reports/learning-path') ?>" class="text-decoration-none fw-bold text-primary-custom small">
                        Xem chi tiết
                    </a>
                </div>
                
                <div class="text-center py-3 mb-3">
                    <div class="display-5 fw-bold text-primary mb-1"><?= $progress ?>%</div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold small">
                        <?= !empty($currentCourse['course_name']) ? e($currentCourse['course_name']) : 'Khóa học' ?>
                    </span>
                </div>

                <div class="progress mb-2" style="height: 12px; border-radius: 6px; background: var(--surface-container-high);">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" 
                         style="width: <?= $progress ?>%; background: var(--primary); border-radius: 6px;" 
                         aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>

            <div class="pt-3 border-top mt-3">
                <a href="<?= url('student/reports/learning-path') ?>" class="btn btn-sm btn-light w-100 rounded-pill fw-bold text-primary d-flex align-items-center justify-content-center gap-2 py-2">
                    <span class="material-symbols-outlined fs-6">timeline</span>
                    <span>Mở Bản đồ học tập</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Cột 2: Lịch sử điểm số 3 Kỹ Năng -->
    <div class="col-12 col-xl-8">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="<?= url('student/reports/analytics') ?>#scoreEvolutionSection" class="text-decoration-none text-dark d-flex align-items-center gap-2 hover-elevate">
                    <span class="material-symbols-outlined text-primary-custom">monitoring</span>
                    <h5 class="fw-bolder mb-0">Lịch sử điểm số 3 Kỹ năng</h5>
                </a>
                <a href="<?= url('student/reports/analytics') ?>#scoreEvolutionSection" class="badge rounded-pill fw-bold px-3 py-2 text-decoration-none" style="background: var(--surface-container-high); color: var(--on-surface-variant); font-size: 0.75rem;">
                    Báo cáo năng lực chi tiết
                </a>
            </div>
            <div style="height: 200px; cursor: pointer;" onclick="window.location.href='<?= url('student/reports/analytics') ?>#scoreEvolutionSection'">
                <canvas id="studentGradeHistoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     5. LỊCH HỌC 7 NGÀY & PHẢN HỒI GIÁO VIÊN
══════════════════════════════════════════ -->
<div class="row g-4">
    <!-- Cột 1: Lịch học 7 ngày tới -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <a href="<?= url('student/schedule') ?>#today" class="text-decoration-none text-dark d-flex align-items-center gap-2 hover-elevate">
                    <span class="material-symbols-outlined text-primary-custom">today</span>
                    <h5 class="fw-bolder mb-0">Lịch học sắp tới</h5>
                </a>
                <a href="<?= url('student/schedule') ?>#today" class="badge rounded-pill fw-bold px-3 py-2 text-decoration-none" style="background: var(--surface-container-high); color: var(--on-surface-variant); font-size: 0.75rem;">
                    Xem lịch biểu
                </a>
            </div>
            
            <?php if (!empty($upcomingEvents)): ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach (array_slice($upcomingEvents, 0, 4) as $event): 
                        $sessDate = !empty($event['session_date']) ? $event['session_date'] : null;
                        $sessUrl = url('student/schedule') . '#today';
                        if ($sessDate) {
                            $sMonth = (int)date('n', strtotime($sessDate));
                            $sYear  = (int)date('Y', strtotime($sessDate));
                            $sessUrl = url("student/schedule?month={$sMonth}&year={$sYear}") . '#day-' . $sessDate;
                        }
                    ?>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3 border clickable-row hover-elevate" style="background: var(--surface-container-lowest); border-color: var(--outline-variant) !important; cursor: pointer;" onclick="window.location.href='<?= $sessUrl ?>'">
                        <div class="schedule-time-box flex-shrink-0">
                            <span style="font-size: 0.68rem; opacity: 0.85;"><?= e($event['date_label'] ?? 'Lịch') ?></span>
                            <span style="font-size: 0.85rem; font-weight: 800;"><?= explode(' - ', $event['time'])[0] ?? '' ?></span>
                        </div>
                        <div class="flex-grow-1 overflow-hidden" style="min-width: 0;">
                            <h6 class="mb-1 fw-bold text-on-surface text-truncate" style="font-size: 0.9rem;"><?= e($event['title']) ?></h6>
                            <p class="mb-0 text-outline small">
                                <span class="material-symbols-outlined align-middle fs-6">schedule</span> <?= e($event['time']) ?>
                                <?php if (!empty($event['room'])): ?>
                                    · <span class="material-symbols-outlined align-middle fs-6">meeting_room</span> Phòng: <?= e($event['room']) ?>
                                <?php endif; ?>
                            </p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <span class="material-symbols-outlined text-outline d-block mb-2" style="font-size: 3rem;">event_available</span>
                    <p class="fw-medium text-outline mb-0 small">Không có lịch học nào trong 7 ngày tới</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Cột 2: Đánh giá định kỳ 4 kỹ năng từ Giáo viên -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4 d-flex flex-column justify-content-between" style="background: var(--surface-container-lowest);">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                    <a href="<?= url('student/reports/analytics') ?>#assessmentReportsSection" class="text-decoration-none text-dark d-flex align-items-center gap-2 hover-elevate">
                        <span class="material-symbols-outlined text-primary-custom">fact_check</span>
                        <h5 class="fw-bolder mb-0">Đánh giá 4 kỹ năng từ Giáo viên</h5>
                    </a>
                    <a href="<?= url('student/reports/analytics') ?>#assessmentReportsSection" class="badge rounded-pill fw-bold px-3 py-2 text-decoration-none" style="background: var(--surface-container-high); color: var(--on-surface-variant); font-size: 0.75rem;">
                        Tất cả phiếu đánh giá
                    </a>
                </div>

                <?php if (!empty($latestAssessment)): ?>
                    <!-- Thông tin phiếu đánh giá mới nhất -->
                    <div class="p-3 rounded-3 mb-3 d-flex align-items-center justify-content-between flex-wrap gap-2 border" 
                         style="background: var(--surface-container-low); border-color: rgba(195,201,176,.25) !important;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center"
                                 style="width: 36px; height: 36px; background: rgba(26,52,100,.1); color: var(--primary);">
                                <span class="material-symbols-outlined fs-5">assignment_turned_in</span>
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.88rem;">
                                    <?= e($latestAssessment['class_name'] ?? 'Lớp học') ?>
                                    <?php if (!empty($latestAssessment['level'])): ?>
                                        <span class="badge bg-light text-dark border ms-1" style="font-size: .68rem;"><?= e($latestAssessment['level']) ?></span>
                                    <?php endif; ?>
                                </h6>
                                <p class="mb-0 text-outline small" style="font-size: 0.75rem;">
                                    GV: <span class="fw-semibold text-dark"><?= e($latestAssessment['teacher_display_name'] ?? 'Giáo viên phụ trách') ?></span>
                                    · Ngày: <?= !empty($latestAssessment['report_date']) ? date('d/m/Y', strtotime($latestAssessment['report_date'])) : date('d/m/Y', strtotime($latestAssessment['created_at'])) ?>
                                </p>
                            </div>
                        </div>
                        <?php if (!empty($latestAssessment['overall_band'])): ?>
                            <span class="badge rounded-pill px-3 py-1 fw-bold text-white shadow-sm" style="background: var(--primary); font-size: 0.82rem;">
                                Overall <?= e($latestAssessment['overall_band']) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Lưới nhận xét 4 kỹ năng -->
                    <div class="row g-2 mb-3">
                        <!-- 1. Listening -->
                        <div class="col-12 col-sm-6">
                            <div class="p-2 px-3 rounded-3 h-100 border" style="background: rgba(26,52,100,.02); border-color: rgba(26,52,100,.12) !important;">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6 text-primary">headphones</span>
                                        <span class="fw-bold small text-dark">Listening</span>
                                    </div>
                                    <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-0" style="font-size: .72rem;">
                                        <?= !empty($latestAssessment['listening_ielts']) ? 'Band ' . e($latestAssessment['listening_ielts']) : (!empty($latestAssessment['listening_score']) ? e($latestAssessment['listening_score']) : '—') ?>
                                    </span>
                                </div>
                                <p class="mb-0 text-outline small fst-italic text-truncate" style="font-size: .78rem;" title="<?= e($latestAssessment['listening_comment'] ?? 'Chưa có nhận xét') ?>">
                                    "<?= !empty($latestAssessment['listening_comment']) ? e(mb_strimwidth($latestAssessment['listening_comment'], 0, 75, '...')) : 'Chưa có nhận xét' ?>"
                                </p>
                            </div>
                        </div>

                        <!-- 2. Reading -->
                        <div class="col-12 col-sm-6">
                            <div class="p-2 px-3 rounded-3 h-100 border" style="background: rgba(46,125,80,.02); border-color: rgba(46,125,80,.15) !important;">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6 text-success">menu_book</span>
                                        <span class="fw-bold small text-dark">Reading</span>
                                    </div>
                                    <span class="badge bg-success-subtle text-success fw-bold px-2 py-0" style="font-size: .72rem;">
                                        <?= !empty($latestAssessment['reading_ielts']) ? 'Band ' . e($latestAssessment['reading_ielts']) : (!empty($latestAssessment['reading_score']) ? e($latestAssessment['reading_score']) : '—') ?>
                                    </span>
                                </div>
                                <p class="mb-0 text-outline small fst-italic text-truncate" style="font-size: .78rem;" title="<?= e($latestAssessment['reading_comment'] ?? 'Chưa có nhận xét') ?>">
                                    "<?= !empty($latestAssessment['reading_comment']) ? e(mb_strimwidth($latestAssessment['reading_comment'], 0, 75, '...')) : 'Chưa có nhận xét' ?>"
                                </p>
                            </div>
                        </div>

                        <!-- 3. Writing -->
                        <div class="col-12 col-sm-6">
                            <div class="p-2 px-3 rounded-3 h-100 border" style="background: rgba(245,124,0,.02); border-color: rgba(245,124,0,.15) !important;">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6" style="color: #F57C00;">draw</span>
                                        <span class="fw-bold small text-dark">Writing</span>
                                    </div>
                                    <span class="badge bg-warning-subtle text-dark fw-bold px-2 py-0" style="font-size: .72rem;">
                                        <?= !empty($latestAssessment['writing_ielts']) ? 'Band ' . e($latestAssessment['writing_ielts']) : (!empty($latestAssessment['writing_score']) ? e($latestAssessment['writing_score']) : '—') ?>
                                    </span>
                                </div>
                                <p class="mb-0 text-outline small fst-italic text-truncate" style="font-size: .78rem;" title="<?= e($latestAssessment['writing_comment'] ?? 'Chưa có nhận xét') ?>">
                                    "<?= !empty($latestAssessment['writing_comment']) ? e(mb_strimwidth($latestAssessment['writing_comment'], 0, 75, '...')) : 'Chưa có nhận xét' ?>"
                                </p>
                            </div>
                        </div>

                        <!-- 4. Speaking -->
                        <div class="col-12 col-sm-6">
                            <div class="p-2 px-3 rounded-3 h-100 border" style="background: rgba(142,36,170,.02); border-color: rgba(142,36,170,.15) !important;">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6" style="color: #8E24AA;">record_voice_over</span>
                                        <span class="fw-bold small text-dark">Speaking</span>
                                    </div>
                                    <span class="badge bg-purple-subtle text-secondary fw-bold px-2 py-0" style="font-size: .72rem;">
                                        <?= !empty($latestAssessment['speaking_ielts']) ? 'Band ' . e($latestAssessment['speaking_ielts']) : (!empty($latestAssessment['speaking_score']) ? e($latestAssessment['speaking_score']) : '—') ?>
                                    </span>
                                </div>
                                <p class="mb-0 text-outline small fst-italic text-truncate" style="font-size: .78rem;" title="<?= e($latestAssessment['speaking_comment'] ?? 'Chưa có nhận xét') ?>">
                                    "<?= !empty($latestAssessment['speaking_comment']) ? e(mb_strimwidth($latestAssessment['speaking_comment'], 0, 75, '...')) : 'Chưa có nhận xét' ?>"
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Action Button -->
                    <div class="pt-2">
                        <a href="<?= url('assessments/show/' . $latestAssessment['id']) ?>" 
                           class="btn btn-sm btn-light w-100 rounded-pill fw-bold text-primary py-2 d-flex align-items-center justify-content-center gap-1 border">
                            <span class="material-symbols-outlined fs-6">visibility</span>
                            <span>Xem chi tiết phiếu đánh giá & lời khuyên chi tiết</span>
                            <span class="material-symbols-outlined fs-6">arrow_forward</span>
                        </a>
                    </div>

                <?php elseif (!empty($recentFeedbacks)): ?>
                    <!-- Fallback: Hiển thị nhận xét từ bài nộp tự luận nếu chưa có phiếu định kỳ -->
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($recentFeedbacks as $fb): ?>
                        <div class="feedback-bubble clickable-row hover-elevate" style="cursor: pointer;" onclick="window.location.href='<?= url('student/grades') ?>#grade-row-sub_<?= $fb['id'] ?>'">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="material-symbols-outlined text-primary fs-5">account_circle</span>
                                    <span class="fw-bold text-on-surface small"><?= e($fb['teacher_name'] ?? 'Giáo viên') ?></span>
                                    <span class="text-outline small">· <?= e($fb['class_name'] ?? '') ?></span>
                                </div>
                                <?php
                                $fbMax = (float)($fb['max_score'] ?? 10);
                                $fbScore = (float)$fb['score'];
                                $fbBand = $fbMax > 0 ? round(($fbScore / $fbMax) * 9.0, 1) : $fbScore;
                                ?>
                                <span class="badge bg-success rounded-pill px-2 py-1 fw-bold" style="font-size: 0.75rem;">
                                    Band <?= $fbBand ?>/9.0
                                </span>
                            </div>
                            <h6 class="fw-bold text-on-surface small mb-1"><?= e($fb['title']) ?></h6>
                            <p class="text-outline small mb-0 fst-italic">
                                "<?= e(mb_strimwidth($fb['feedback'], 0, 160, '...')) ?>"
                            </p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-5">
                        <span class="material-symbols-outlined text-outline d-block mb-2" style="font-size: 3rem;">rate_review</span>
                        <p class="fw-medium text-outline mb-0 small">Chưa có phiếu đánh giá hoặc phản hồi mới từ giáo viên</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('studentGradeHistoryChart');
    if (!canvas || typeof Chart === 'undefined') return;

    const history = <?= json_encode($gradeHistory) ?>;
    const mapScore = (item) => {
        if (!item || item.score === null || item.score === undefined || item.score === '') return null;
        const val = parseFloat(item.score);
        return (!isNaN(val) && val > 0) ? val : null;
    };
    const listeningScores = (history.listening || []).map(mapScore);
    const readingScores   = (history.reading || []).map(mapScore);
    const writingScores   = (history.writing || []).map(mapScore);

    const maxLen = Math.max(listeningScores.length, readingScores.length, writingScores.length, 1);
    const labels = [];
    for (let i = 1; i <= maxLen; i++) {
        labels.push('Bài ' + i);
    }

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Kỹ năng Nghe (Listening)',
                    data: listeningScores,
                    borderColor: '#1565C0',
                    backgroundColor: 'rgba(21, 101, 192, 0.08)',
                    borderWidth: 2.5,
                    fill: false,
                    tension: 0.35,
                    spanGaps: false,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                },
                {
                    label: 'Kỹ năng Đọc (Reading)',
                    data: readingScores,
                    borderColor: '#2E7D32',
                    backgroundColor: 'rgba(46, 125, 50, 0.08)',
                    borderWidth: 2.5,
                    fill: false,
                    tension: 0.35,
                    spanGaps: false,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                },
                {
                    label: 'Kỹ năng Viết (Writing)',
                    data: writingScores,
                    borderColor: '#F49819',
                    backgroundColor: 'rgba(244, 152, 25, 0.08)',
                    borderWidth: 2.5,
                    fill: false,
                    tension: 0.35,
                    spanGaps: false,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        boxWidth: 12,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 11,
                            weight: '600'
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 9.0,
                    ticks: {
                        stepSize: 1.5,
                        font: { family: 'Plus Jakarta Sans', size: 10 }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: { family: 'Plus Jakarta Sans', size: 10 }
                    }
                }
            }
        }
    });

    window.addEventListener('siteThemeChanged', function() {
        const freshStyles = getComputedStyle(document.body);
        const newOutline = freshStyles.getPropertyValue('--outline').trim() || '#888888';
        const newOnSurface = freshStyles.getPropertyValue('--on-surface').trim() || '#0d1c38';
        const newGrid = freshStyles.getPropertyValue('--outline-variant').trim() || 'rgba(0,0,0,0.06)';

        const chart = Chart.getChart(canvas);
        if (chart) {
            if (chart.options.plugins?.legend?.labels) {
                chart.options.plugins.legend.labels.color = newOnSurface;
            }
            if (chart.options.scales?.y?.ticks) chart.options.scales.y.ticks.color = newOutline;
            if (chart.options.scales?.y?.grid) chart.options.scales.y.grid.color = newGrid;
            if (chart.options.scales?.x?.ticks) chart.options.scales.x.ticks.color = newOutline;
            chart.update();
        }
    });
});
</script>

