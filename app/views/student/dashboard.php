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

$studentPeriodLabel = match($filters['date_preset'] ?? '') {
    'today' => '/ngày',
    'this_week', 'last_week', 'week' => '/tuần',
    'this_quarter' => '/kỳ',
    'this_year' => '/năm',
    default => '/tháng'
};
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

<!-- ═══════════════════════════════════════════════════════════════════
     2. BENTO STATS CARDS (STUDENT V5 - PRIORITIZED & ACTIONABLE)
     ═══════════════════════════════════════════════════════════════════ -->
<div class="row g-3 mb-4" id="studentUnifiedBentoRow">
    <!-- Bento 1 (Ưu tiên #1): Bài tập cần làm -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-student-quizzes">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('student/quizzes') ?>'" title="Bấm để mở danh sách Bài tập & Kiểm tra">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Bài tập cần làm</span>
                    <span class="bento-value mono-num"><?= $pendingQuizzes ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Nhiệm vụ <?= $studentPeriodLabel ?></span>
                    <span class="fw-semibold <?= $pendingQuizzes > 0 ? 'text-danger' : 'text-success' ?>">
                        <?= $pendingQuizzes > 0 ? $pendingQuizzes . ' bài chờ nộp' : 'Đã nộp đủ 100%' ?>
                    </span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= $pendingQuizzes > 0 ? min(100, max(20, $pendingQuizzes * 25)) : 100 ?>%; background-color: <?= $pendingQuizzes > 0 ? 'var(--dashboard-danger)' : 'var(--dashboard-success)' ?>;"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if ($pendingQuizzes > 0): ?>
                    <button type="button" class="bento-action-pill pill-action-danger border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-student-tasks', this);" title="Xổ danh sách bài tập cần nộp gấp">
                        <span class="bento-status-dot dot-danger"></span>Nộp bài tập ngay <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <button type="button" class="bento-action-pill pill-action-success border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-student-tasks', this);" title="Xổ danh mục luyện tập">
                        <span class="bento-status-dot dot-success"></span>Luyện tập thêm <span class="action-arrow">&darr;</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 2 (Ưu tiên #2): Lớp đang học -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-student-classes">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('student/courses') ?>'" title="Bấm để mở danh sách Khóa học của tôi">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Lớp đang học</span>
                    <span class="bento-value mono-num"><?= count($enrolledClasses) ?></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Khóa theo học <?= $studentPeriodLabel ?></span>
                    <span class="fw-semibold text-dark"><?= count($enrolledClasses) ?> lớp đang mở</span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, max(25, count($enrolledClasses) * 35)) ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <?php if ($nextSession): ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-student-schedule', this);" title="Xổ thông tin ca học hôm nay">
                        <span class="bento-status-dot dot-primary"></span>Vào lớp ca <?= date('H:i', strtotime($nextSession['start_time'])) ?> <span class="action-arrow">&darr;</span>
                    </button>
                <?php else: ?>
                    <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-student-schedule', this);" title="Xổ danh sách lớp học">
                        <span class="bento-status-dot dot-primary"></span>Xem khóa học <span class="action-arrow">&darr;</span>
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Bento 3 (Ưu tiên #3): Tỷ lệ chuyên cần -->
    <div class="col-12 col-sm-6 col-xl-3" id="bento-student-attendance">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('student/reports/learning-path') ?>'" title="Bấm để mở Lộ trình học tập & Chuyên cần">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Tỷ lệ chuyên cần</span>
                    <span class="bento-value mono-num"><?= (int)$attendance ?>%</span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Chuyên cần <?= $studentPeriodLabel ?></span>
                    <span class="fw-medium <?= (int)$attendance >= 80 ? 'text-primary' : 'text-danger' ?>">Chuẩn thi 80%</span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= min(100, max(0, (int)$attendance)) ?>%; background-color: <?= (int)$attendance >= 80 ? 'var(--dashboard-success)' : 'var(--dashboard-danger)' ?>;"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <button type="button" class="bento-action-pill pill-action-<?= (int)$attendance >= 80 ? 'success' : 'danger' ?> border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-student-attendance', this);" title="Xổ bảng đối chiếu điều kiện dự thi">
                    <span class="bento-status-dot dot-<?= (int)$attendance >= 80 ? 'success' : 'danger' ?>"></span>Xem điều kiện thi <span class="action-arrow">&darr;</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Bento 4 (Ưu tiên #4): Band điểm hiện tại -->
    <?php
        $gpaNum = is_numeric($gpa) ? (float)$gpa : 0;
        $targetScore = 7.0;
        $targetPct = $targetScore > 0 ? min(100, round(($gpaNum / $targetScore) * 100)) : 0;
        if ($targetPct === 0 && $gpaNum > 0) $targetPct = 95;
    ?>
    <div class="col-12 col-sm-6 col-xl-3" id="bento-student-grades">
        <div class="bento-stat-card clickable h-100" onclick="window.location.href='<?= url('student/reports/analytics') ?>'" title="Bấm để mở Báo cáo Phân tích điểm & Kỹ năng">
            <div>
                <div class="bento-header">
                    <span class="bento-title">Band điểm hiện tại</span>
                    <span class="bento-value mono-num"><?= is_numeric($gpa) ? number_format((float)$gpa, 1) : e($gpa) ?><span style="font-size: 0.82rem; font-weight: 500; color: var(--dashboard-text-muted);">/9.0</span></span>
                </div>
                <div class="d-flex justify-content-between bento-desc mb-2">
                    <span>Đánh giá gần nhất</span>
                    <span class="fw-semibold text-primary">Mục tiêu <?= number_format($targetScore, 1) ?> (<?= $targetPct ?>%)</span>
                </div>
                <div class="bento-progress-track">
                    <div class="bento-progress-fill" style="width: <?= $targetPct ?>%"></div>
                </div>
            </div>
            <div class="bento-footer justify-content-start">
                <button type="button" class="bento-action-pill pill-action-primary border-0" onclick="event.stopPropagation(); toggleBentoActionDrawer('drawer-student-grades', this);" title="Xổ tiến trình nâng band và đăng ký thi thử">
                    <span class="bento-status-dot dot-primary"></span>Đăng ký thi thử <span class="action-arrow">&darr;</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ═══ BENTO INLINE ACTION DRAWER (NGĂN KÉO XỔ XUỐNG DƯỚI HÀNG BENTO) ═══ -->
<div id="bentoActionDrawer" class="bento-action-drawer collapse mb-4">
    <div class="drawer-card rounded-4 p-3.5 p-md-4">
        <!-- Header của Drawer -->
        <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-2.5">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-5">tune</span>
                <span class="drawer-header-title" id="bentoDrawerHeading">Chi tiết xử lý nhanh</span>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 extra-small fw-bold" onclick="closeBentoDrawer()">
                <i class="fa-solid fa-xmark me-1"></i> Thu gọn
            </button>
        </div>

        <!-- Pane 1: Nhiệm vụ bài tập cần nộp gấp -->
        <div class="drawer-pane d-none" id="drawer-student-tasks">
            <?php if (!empty($pendingTasks)): ?>
                <div class="row g-2">
                    <?php foreach (array_slice($pendingTasks, 0, 4) as $task): ?>
                    <div class="col-12 col-md-6">
                        <div class="drawer-item d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 overflow-hidden">
                                <span class="material-symbols-outlined text-danger fs-5 flex-shrink-0">edit_note</span>
                                <div class="overflow-hidden">
                                    <p class="mb-0 fw-bold text-dark text-truncate small"><?= e($task['title'] ?? 'Bài tập') ?></p>
                                    <p class="mb-0 text-muted extra-small text-truncate">Lớp: <?= e($task['class_name'] ?? '—') ?> · <?= e($task['badge_text'] ?? 'Chờ nộp') ?></p>
                                </div>
                            </div>
                            <a href="<?= e($task['url']) ?>" class="btn btn-sm btn-danger rounded-pill px-3 py-1 extra-small fw-bold flex-shrink-0">
                                Làm bài
                            </a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-end mt-2">
                    <a href="<?= url('student/quizzes') ?>" class="small fw-bold text-primary text-decoration-none">
                        Xem toàn bộ bài tập &rarr;
                    </a>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-circle-check text-success me-1"></i> Bạn đã nộp đầy đủ tất cả bài tập. Hãy luyện tập thêm kỹ năng!</p>
            <?php endif; ?>
        </div>

        <!-- Pane 2: Thông tin buổi học hôm nay -->
        <div class="drawer-pane d-none" id="drawer-student-schedule">
            <?php if ($nextSession): ?>
                <div class="p-3 rounded-3 bg-light border d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <span class="badge bg-primary rounded-pill px-2.5 py-0.5 extra-small">Buổi học kế tiếp</span>
                            <strong class="text-dark small"><?= date('d/m/Y', strtotime($nextSession['session_date'])) ?></strong>
                        </div>
                        <h6 class="fw-bold mb-1 text-dark"><?= e($nextSession['class_name']) ?></h6>
                        <p class="text-muted small mb-0">
                            Ca: <strong><?= date('H:i', strtotime($nextSession['start_time'])) ?> - <?= date('H:i', strtotime($nextSession['end_time'])) ?></strong>
                            <?php if (!empty($nextSession['room'])): ?> · Phòng: <strong><?= e($nextSession['room']) ?></strong><?php endif; ?>
                            <?php if (!empty($nextSession['teacher_name'])): ?> · GV: <?= e($nextSession['teacher_name']) ?><?php endif; ?>
                        </p>
                    </div>
                    <a href="<?= url('student/schedule') ?>" class="btn btn-primary btn-sm rounded-pill px-3 py-1.5 fw-bold">
                        Vào lịch học &rarr;
                    </a>
                </div>
            <?php else: ?>
                <p class="text-muted small mb-0 py-2"><i class="fa-solid fa-calendar-day text-primary me-1"></i> Bạn không có buổi học nào diễn ra trong hôm nay.</p>
            <?php endif; ?>
        </div>

        <!-- Pane 3: Điều kiện dự thi kết khóa -->
        <div class="drawer-pane d-none" id="drawer-student-attendance">
            <div class="p-2">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <span class="fw-bold text-dark">Kiểm tra điều kiện dự thi kết thúc khóa</span>
                    <span class="badge bg-<?= (int)$attendance >= 80 ? 'success' : 'danger' ?>-subtle text-<?= (int)$attendance >= 80 ? 'success' : 'danger' ?> rounded-pill px-3 py-1 fw-bold">
                        Chuyên cần: <?= (int)$attendance ?>% (<?= (int)$attendance >= 80 ? 'Đủ điều kiện' : 'Nguy cơ cấm thi' ?>)
                    </span>
                </div>
                <p class="text-secondary small mb-2">Quy chế trung tâm yêu cầu học viên tham dự tối thiểu <strong>80%</strong> số buổi học của khóa để đủ điều kiện tham gia kỳ thi cuối khóa.</p>
                <div class="d-flex gap-2">
                    <a href="<?= url('student/reports/learning-path') ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1 fw-bold">
                        Xem chi tiết các buổi điểm danh &rarr;
                    </a>
                </div>
            </div>
        </div>

        <!-- Pane 4: Mục tiêu & Đăng ký thi thử -->
        <div class="drawer-pane d-none" id="drawer-student-grades">
            <div class="p-2">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <span class="fw-bold text-dark">Lộ trình nâng Band & Thi thử Mock Test</span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold">
                        Hiện tại: <?= is_numeric($gpa) ? number_format((float)$gpa, 1) : e($gpa) ?> / Mục tiêu: <?= number_format($targetScore, 1) ?>
                    </span>
                </div>
                <p class="text-secondary small mb-3">Tham gia các kỳ thi thử mô phỏng 100% đề thi thật để đánh giá chính xác sự tiến bộ kỹ năng Nghe, Đọc, Viết.</p>
                <div class="d-flex gap-2">
                    <a href="<?= url('student/reports/analytics') ?>" class="btn btn-sm btn-primary rounded-pill px-3 py-1.5 fw-bold">
                        Xem phân tích điểm năng lực &rarr;
                    </a>
                    <a href="<?= url('student/quizzes') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1.5 fw-bold">
                        Bộ đề luyện tập
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleBentoActionDrawer(targetPaneId, pillBtn) {
    const drawer = document.getElementById('bentoActionDrawer');
    if (!drawer) return;

    const isOpen = drawer.classList.contains('show');
    const isCurrentActive = pillBtn && pillBtn.classList.contains('active');

    document.querySelectorAll('.bento-action-pill').forEach(p => p.classList.remove('active'));

    if (isOpen && isCurrentActive) {
        closeBentoDrawer();
        return;
    }

    if (pillBtn) pillBtn.classList.add('active');

    drawer.querySelectorAll('.drawer-pane').forEach(pane => {
        pane.classList.add('d-none');
    });

    const targetPane = document.getElementById(targetPaneId);
    if (targetPane) {
        targetPane.classList.remove('d-none');
    }

    const headerTitle = document.getElementById('bentoDrawerHeading');
    if (headerTitle && pillBtn) {
        headerTitle.textContent = pillBtn.innerText.replace(/[↓→]/g, '').trim();
    }

    if (!isOpen) {
        drawer.classList.remove('collapse');
        drawer.classList.add('show');
    }
    drawer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function closeBentoDrawer() {
    const drawer = document.getElementById('bentoActionDrawer');
    if (!drawer) return;
    drawer.classList.remove('show');
    drawer.classList.add('collapse');
    document.querySelectorAll('.bento-action-pill').forEach(p => p.classList.remove('active'));
}
</script>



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
        return (!isNaN(val) && val >= 1.0) ? val : null;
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
                    spanGaps: true,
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
                    spanGaps: true,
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
                    spanGaps: true,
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

