<?php
/**
 * Student - Kết quả học tập (dữ liệu thực từ DB)
 * @var array  $grades
 * @var array  $attendanceLog
 * @var float  $avgScore
 * @var int    $passCount
 * @var int    $totalGrades
 * @var int    $attendancePct
 * @var int    $presentCount
 * @var int    $absentCount
 * @var int    $lateCount
 */
$grades        = $grades        ?? [];
$attendanceLog = $attendanceLog ?? [];
$avgScore      = $avgScore      ?? 0;
$passCount     = $passCount     ?? 0;
$totalGrades   = $totalGrades   ?? 0;
$attendancePct = $attendancePct ?? 0;
$presentCount  = $presentCount  ?? 0;
$absentCount   = $absentCount   ?? 0;
$lateCount     = $lateCount     ?? 0;

$circumference = 2 * M_PI * 40;
$offset        = $circumference - ($avgScore / 10) * $circumference;
?>

<style>
.grade-tab {
    padding: 10px 24px; border-radius: 50px; font-weight: 700;
    font-size: .85rem; border: none; cursor: pointer; transition: all .2s;
    color: var(--on-surface-variant); background: transparent;
    display: flex; align-items: center; gap: 8px;
}
.grade-tab.active {
    background: var(--surface-container-lowest);
    color: var(--primary);
    box-shadow: 0 2px 8px rgba(25,29,18,.06);
}
.grade-tab:hover:not(.active) { color: var(--primary); }
.tab-pane-grade { display: none; }
.tab-pane-grade.active { display: block; }
.grade-table th {
    font-size: .68rem; font-weight: 800; text-transform: uppercase;
    letter-spacing: 1.5px; color: var(--outline);
    padding: 0 16px 16px; border: none; white-space: nowrap;
}
.grade-table td {
    padding: 16px; border-color: rgba(195,201,176,.2) !important;
    vertical-align: middle;
}
.grade-table tbody tr:hover { background: rgba(242,245,227,.5); }
.stat-mini {
    background: var(--surface-container-lowest);
    border: 1px solid rgba(195,201,176,.2);
    border-radius: 8px; padding: 20px; text-align: center;
}
.att-dot { width:8px; height:8px; border-radius:50%; flex-shrink:0; }
</style>



<!-- Tabs -->
<div class="d-flex gap-1 mb-4 p-1 rounded-pill d-inline-flex" style="background:var(--surface-container-low);">
    <button class="grade-tab active" id="tabGrades" onclick="switchTab('grades')">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">fact_check</span> Bảng điểm
    </button>
    <button class="grade-tab" id="tabAttendance" onclick="switchTab('attendance')">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">calendar_today</span> Điểm danh
    </button>
</div>

<div class="row g-4 align-items-start">

    <!-- LEFT col -->
    <div class="col-12 col-lg-8">

        <!-- TAB: Bảng điểm -->
        <div id="paneGrades" class="tab-pane-grade active rounded-4 overflow-hidden"
             style="background:var(--surface-container-lowest);box-shadow:0 4px 20px rgba(25,29,18,.05);">
            <div class="p-4 pb-0">
                <h3 class="fw-bolder mb-1" style="font-size:1.2rem;">Bài tập đã nộp</h3>
                <p class="mb-4 fw-medium" style="color:var(--outline);font-size:.85rem;">Lịch sử làm bài và kết quả</p>
            </div>

            <?php if (empty($grades)): ?>
            <div class="text-center py-5 px-4">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">quiz</span>
                <p class="fw-medium" style="color:var(--outline);">Bạn chưa nộp bài tập nào.</p>
            </div>
            <?php else: ?>
            <div class="table-responsive px-2 pb-4">
                <table class="table grade-table mb-0">
                    <thead>
                        <tr>
                            <th>Bài tập</th>
                            <th>Lớp</th>
                            <th>Điểm</th>
                            <th>Kết quả</th>
                            <th>Ngày nộp</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($grades as $g): ?>
                    <tr id="grade-row-<?= $g['id'] ?>" class="clickable-row" style="cursor: pointer;" <?= $g['has_result'] ? 'onclick="window.location.href=\'' . url('student/quizzes/result/' . $g['id']) . '\'"' : '' ?>>
                        <td>
                            <p class="fw-bolder mb-0" style="font-size:.9rem;"><?= e($g['title']) ?></p>
                        </td>
                        <td>
                            <span class="fw-medium" style="font-size:.82rem;color:var(--outline);">
                                <span class="material-symbols-outlined align-middle" style="font-size:.9rem;">school</span>
                                <?= e($g['class_name']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($g['score'] !== null): ?>
                            <div>
                                <span class="fw-bolder" style="font-size:1.1rem;color:<?= $g['status'] === 'pass' ? 'var(--primary)' : ($g['status'] === 'pending' ? 'var(--tertiary)' : 'var(--error)') ?>;">
                                    <?= number_format((float)$g['score'], 1) ?>
                                </span>
                                <span style="font-size:.75rem;color:var(--outline);">/10</span>
                                <div class="rounded-pill mt-1" style="height:4px;background:rgba(195,201,176,.3);width:72px;">
                                    <div class="rounded-pill h-100"
                                         style="width:<?= min(100, $g['score'] * 10) ?>%;background:<?= $g['status'] === 'pass' ? 'var(--primary)' : ($g['status'] === 'pending' ? 'var(--tertiary)' : 'var(--error)') ?>;"></div>
                                </div>
                            </div>
                            <?php else: ?>
                            <span class="fw-medium" style="font-size:.82rem;color:var(--outline);">—</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                            $badgeStyle = match($g['status']) {
                                'pass'    => 'background:rgba(60,105,52,.1);color:var(--secondary)',
                                'fail'    => 'background:rgba(186,26,26,.1);color:var(--error)',
                                'pending' => 'background:rgba(113,92,0,.1);color:var(--tertiary)',
                                default   => 'background:var(--surface-container-high);color:var(--outline)',
                            };
                            $badgeText = match($g['status']) {
                                'pass'    => 'Đạt',
                                'fail'    => 'Chưa đạt',
                                'pending' => 'Chờ chấm',
                                default   => 'Đang làm',
                            };
                            $badgeIcon = match($g['status']) {
                                'pass'    => 'check_circle',
                                'fail'    => 'cancel',
                                'pending' => 'pending',
                                default   => 'edit',
                            };
                            ?>
                            <span class="badge rounded-pill px-2 py-1 fw-bold d-inline-flex align-items-center gap-1"
                                  style="font-size:.7rem;<?= $badgeStyle ?>">
                                <span class="material-symbols-outlined" style="font-size:.8rem;"><?= $badgeIcon ?></span>
                                <?= $badgeText ?>
                            </span>
                        </td>
                        <td style="font-size:.82rem;color:var(--on-surface-variant);">
                            <?= $g['date'] ? date('d/m/Y H:i', strtotime($g['date'])) : '—' ?>
                        </td>
                        <td>
                            <?php if ($g['has_result']): ?>
                            <a href="<?= url('student/quizzes/result/' . $g['id']) ?>"
                               class="btn btn-sm rounded-pill px-3 fw-bold"
                               style="background:rgba(26,52,100,.08);color:var(--primary);font-size:.75rem;"
                               onclick="event.stopPropagation();">
                                Xem
                            </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- TAB: Điểm danh -->
        <div id="paneAttendance" class="tab-pane-grade rounded-4 overflow-hidden"
             style="background:var(--surface-container-lowest);box-shadow:0 4px 20px rgba(25,29,18,.05);">
            <div class="p-4 pb-3">
                <h3 class="fw-bolder mb-1" style="font-size:1.2rem;">Lịch sử điểm danh</h3>
                <p class="mb-4 fw-medium" style="color:var(--outline);font-size:.85rem;">Tổng hợp các buổi học đã tham gia</p>

                <?php if (empty($attendanceLog)): ?>
                <div class="text-center py-4">
                    <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">calendar_today</span>
                    <p class="fw-medium" style="color:var(--outline);">Chưa có dữ liệu điểm danh.</p>
                </div>
                <?php else: ?>
                <table class="table grade-table mb-0">
                    <thead>
                        <tr>
                            <th>Ngày học</th>
                            <th>Lớp</th>
                            <th>Buổi học</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($attendanceLog as $a):
                        $attStyle = match($a['status']) {
                            'present' => 'background:rgba(60,105,52,.1);color:var(--secondary)',
                            'absent'  => 'background:rgba(186,26,26,.1);color:var(--error)',
                            'late'    => 'background:rgba(113,92,0,.1);color:var(--tertiary)',
                            default   => 'background:var(--surface-container-high);color:var(--outline)',
                        };
                        $attText = match($a['status']) {
                            'present' => 'Có mặt',
                            'absent'  => 'Vắng mặt',
                            'late'    => 'Đi muộn',
                            default   => $a['status'],
                        };
                    ?>
                    <tr>
                        <td class="fw-medium" style="font-size:.88rem;">
                            <?= $a['lesson_date'] ? date('d/m/Y', strtotime($a['lesson_date'])) : e($a['recorded_at'] ?? '—') ?>
                        </td>
                        <td style="font-size:.85rem;color:var(--outline);"><?= e($a['class_name']) ?></td>
                        <td style="font-size:.82rem;color:var(--on-surface-variant);"><?= e($a['lesson_title'] ?? '—') ?></td>
                        <td>
                            <span class="badge rounded-pill px-3 py-1 fw-bold" style="font-size:.7rem;<?= $attStyle ?>">
                                <?= $attText ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- RIGHT col: Stats -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-3">

        <!-- Chuyên cần card -->
        <div class="rounded-4 p-4 position-relative overflow-hidden text-white hover-elevate cursor-pointer"
             style="background:linear-gradient(135deg,#16538E,#1698DC); cursor: pointer;"
             onclick="switchTab('attendance'); document.getElementById('paneAttendance')?.scrollIntoView({ behavior: 'smooth' });">
            <div class="position-absolute rounded-circle"
                 style="width:120px;height:120px;background:rgba(255,255,255,.15);top:-30px;right:-30px;"></div>
            <h5 class="fw-bolder mb-3 position-relative" style="font-size:1rem;">Chuyên cần</h5>
            <div class="d-flex align-items-baseline gap-2 mb-3 position-relative">
                <span class="fw-bolder" style="font-size:3rem;line-height:1;letter-spacing:-2px;"><?= $attendancePct ?></span>
                <span class="fw-bold opacity-70" style="font-size:1.2rem;">%</span>
                <span class="fw-bold opacity-80 ms-1" style="font-size:.85rem;">
                    <?= $attendancePct >= 90 ? 'Xuất sắc!' : ($attendancePct >= 75 ? 'Tốt' : 'Cần cải thiện') ?>
                </span>
            </div>
            <div class="d-flex gap-3 position-relative" style="font-size:.78rem;">
                <div class="text-center">
                    <div class="fw-bolder" style="font-size:1.2rem;"><?= $presentCount ?></div>
                    <div class="opacity-70">Có mặt</div>
                </div>
                <div class="text-center">
                    <div class="fw-bolder" style="font-size:1.2rem;"><?= $absentCount ?></div>
                    <div class="opacity-70">Vắng</div>
                </div>
                <div class="text-center">
                    <div class="fw-bolder" style="font-size:1.2rem;"><?= $lateCount ?></div>
                    <div class="opacity-70">Muộn</div>
                </div>
            </div>
        </div>

        <!-- Stats mini -->
        <div class="row g-3">
            <div class="col-6">
                <div class="stat-mini hover-elevate cursor-pointer" style="cursor: pointer;" onclick="switchTab('grades'); document.getElementById('paneGrades')?.scrollIntoView({ behavior: 'smooth' });">
                    <span class="material-symbols-outlined d-block mb-1" style="font-size:1.8rem;color:var(--primary);">check_circle</span>
                    <h3 class="fw-bolder mb-0" style="font-size:1.8rem;color:var(--primary);"><?= $passCount ?>/<?= $totalGrades ?></h3>
                    <p class="mb-0 fw-medium" style="font-size:.75rem;color:var(--outline);">Bài đạt</p>
                </div>
            </div>
            <div class="col-6">
                <div class="stat-mini hover-elevate cursor-pointer" style="cursor: pointer;" onclick="switchTab('grades'); document.getElementById('paneGrades')?.scrollIntoView({ behavior: 'smooth' });">
                    <span class="material-symbols-outlined d-block mb-1" style="font-size:1.8rem;color:var(--tertiary);">star</span>
                    <h3 class="fw-bolder mb-0" style="font-size:1.8rem;color:var(--tertiary);"><?= $avgScore ?></h3>
                    <p class="mb-0 fw-medium" style="font-size:.75rem;color:var(--outline);">Điểm TB / 10</p>
                </div>
            </div>
        </div>



    </div>
</div>

<script>
function switchTab(tab) {
    document.getElementById('tabGrades')?.classList.toggle('active', tab === 'grades');
    document.getElementById('tabAttendance')?.classList.toggle('active', tab === 'attendance');
    document.getElementById('paneGrades')?.classList.toggle('active', tab === 'grades');
    document.getElementById('paneAttendance')?.classList.toggle('active', tab === 'attendance');
}

function handleHashTab() {
    const hash = window.location.hash;
    if (hash === '#paneAttendance' || hash === '#tabAttendance') {
        switchTab('attendance');
    } else if (hash === '#paneGrades' || hash === '#tabGrades') {
        switchTab('grades');
    }
}

document.addEventListener('DOMContentLoaded', handleHashTab);
window.addEventListener('hashchange', handleHashTab);
</script>
