<?php
$classes = $classes ?? [];//đảm bảo biến $classes luôn tồn tại để tránh lỗi khi đếm hoặc lặp
$todayLessons = $todayLessons ?? [];
$pendingAssignments = $pendingAssignments ?? [];
?>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['Lớp đang dạy',    count($classes),              'school',      '#1565C0', '#E3F2FD', url('teacher/classes')],
        ['Bài học đã tạo',  $totalLessons ?? 0,           'menu_book',   '#2E7D32', '#E8F5E9', url('teacher/lessons')],
        ['Bài tập đang mở', $openAssignments ?? 0,        'assignment',  '#E65100', '#FFF3E0', url('teacher/assignments')],
        ['Chờ chấm bài',    $pendingGrading ?? 0,         'rate_review', '#6A1B9A', '#F3E5F5', url('teacher/assignments')],
    ];
    foreach ($stats as [$lbl, $val, $icon, $color, $bg, $href]): ?>
    <div class="col-6 col-md-3">
        <a href="<?= $href ?>" class="text-decoration-none">
        <div class="card-custom h-100 d-flex align-items-center gap-3" style="transition:transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:48px;height:48px;background:<?= $bg ?>;">
                <span class="material-symbols-outlined" style="color:<?= $color ?>;font-size:1.4rem;"><?= $icon ?></span>
            </div>
            <div>
                <p class="mb-0 fw-bolder" style="font-size:1.6rem;color:<?= $color ?>;line-height:1.2;"><?= $val ?></p>
                <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;"><?= $lbl ?></p>
            </div>
        </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Lịch dạy hôm nay -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">today</span>
                    Lịch dạy hôm nay
                </h5>
                <span class="badge rounded-pill fw-bold px-3 py-2" style="background:var(--surface-container-high);color:var(--on-surface-variant);font-size:0.75rem;">
                    <?= date('d/m/Y') ?>
                </span>
            </div>
            <?php if (!empty($todayLessons)): ?>
                <?php foreach ($todayLessons as $lesson): ?>
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 mb-3" style="background:var(--surface-container-low);">
                    <div class="rounded-2 d-flex flex-column align-items-center justify-content-center flex-shrink-0 text-white fw-bold"
                         style="width:48px;height:48px;background:var(--primary);font-size:0.7rem;line-height:1.2;">
                        <span style="font-size:0.85rem;"><?= date('H:i', strtotime($lesson['start_time'] ?? '00:00')) ?></span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;"><?= e($lesson['class_name'] ?? 'Lớp học') ?></p>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;">
                            <?= e($lesson['room'] ?? 'Chưa có phòng') ?> · <?= e($lesson['lesson_title'] ?? 'Chưa có bài') ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-4">
                <span class="material-symbols-outlined d-block mb-2 text-outline-variant" style="font-size:2.5rem;">event_available</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có lịch dạy hôm nay</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bài tập chờ chấm -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">rate_review</span>
                    Bài tập chờ chấm
                </h5>
                <?php if (!empty($pendingAssignments)): ?>
                <span class="badge rounded-pill fw-bold px-3 py-2" style="background:#FFEBEE;color:#C62828;font-size:0.75rem;">
                    <?= count($pendingAssignments) ?> bài
                </span>
                <?php endif; ?>
            </div>
            <?php if (!empty($pendingAssignments)): ?>
                <?php foreach (array_slice($pendingAssignments, 0, 4) as $a): ?>
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2" style="background:var(--surface-container-low);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:36px;height:36px;background:#FFEBEE;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:#C62828;">assignment_late</span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder" style="font-size:0.88rem;"><?= e($a['title'] ?? 'Bài tập') ?></p>
                        <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= e($a['class_name'] ?? '') ?> · <?= $a['pending_count'] ?? 0 ?> bài chưa chấm</p>
                    </div>
                    <a href="<?= url('teacher/assignments/' . ($a['id'] ?? 0) . '/submissions') ?>"
                       class="btn btn-sm fw-bold rounded-pill px-3"
                       style="background:var(--primary);color:white;border:none;font-size:0.78rem;">
                        Chấm
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-4">
                <span class="material-symbols-outlined d-block mb-2 text-outline-variant" style="font-size:2.5rem;">task_alt</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có bài tập nào chờ chấm</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php
$studentsPerClass = $studentsPerClass ?? [];
$attendanceStats = $attendanceStats ?? [];
$avgScores = $avgScores ?? [];

// Calculate total attendance to get percentages
$totalAttendance = 0;
foreach ($attendanceStats as $stat) {
    $totalAttendance += $stat['count'];
}

$attendanceColorMap = [
    'present' => '#4CAF50', // Green
    'absent'  => '#F44336', // Red
    'late'    => '#FFC107', // Amber
    'excused' => '#2196F3'  // Blue
];

$attendanceLabelMap = [
    'present' => 'Có mặt',
    'absent'  => 'Vắng',
    'late'    => 'Đi trễ',
    'excused' => 'Có phép'
];

?>

<!-- Báo cáo thống kê bổ sung -->
<div class="row g-4 mt-1">
    <!-- Phân bổ học viên theo lớp -->
    <div class="col-12 col-lg-4">
        <div class="card-custom h-100">
            <h5 class="fw-bolder mb-4 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">groups</span>
                Sĩ số lớp (Top 5)
            </h5>
            <?php if (!empty($studentsPerClass)): ?>
                <?php 
                $maxStudentCount = 0;
                foreach ($studentsPerClass as $spc) {
                    if ($spc['student_count'] > $maxStudentCount) {
                        $maxStudentCount = $spc['student_count'];
                    }
                }
                ?>
                <?php foreach ($studentsPerClass as $spc): 
                    $percent = $maxStudentCount > 0 ? round(($spc['student_count'] / $maxStudentCount) * 100) : 0;
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem;">
                        <span class="fw-bold"><?= e($spc['name']) ?></span>
                        <span class="fw-bold" style="color:var(--primary);"><?= $spc['student_count'] ?> HV</span>
                    </div>
                    <div class="progress" style="height:8px; border-radius:4px; background:var(--surface-container-high);">
                        <div class="progress-bar rounded-pill" role="progressbar" style="width: <?= $percent ?>%; background:var(--primary);" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-outline text-center py-3" style="font-size:0.85rem;">Không có dữ liệu sĩ số</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Phổ điểm trung bình -->
    <div class="col-12 col-lg-4">
        <div class="card-custom h-100">
            <h5 class="fw-bolder mb-4 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">monitoring</span>
                Điểm trung bình (Top 5 lớp)
            </h5>
            <?php if (!empty($avgScores)): ?>
                <?php foreach ($avgScores as $avg): 
                    $score = number_format($avg['avg_score'], 1);
                    $percent = round(($avg['avg_score'] / 10) * 100);
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1" style="font-size:0.85rem;">
                        <span class="fw-bold"><?= e($avg['name']) ?></span>
                        <span class="fw-bold" style="color:#E65100;"><?= $score ?>/10</span>
                    </div>
                    <div class="progress" style="height:8px; border-radius:4px; background:var(--surface-container-high);">
                        <div class="progress-bar rounded-pill" role="progressbar" style="width: <?= $percent ?>%; background:#FF9800;" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-outline text-center py-3" style="font-size:0.85rem;">Chưa có dữ liệu điểm</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Thống kê chuyên cần -->
    <div class="col-12 col-lg-4">
        <div class="card-custom h-100">
            <h5 class="fw-bolder mb-4 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">fact_check</span>
                Tổng quan chuyên cần
            </h5>
            <?php if (!empty($attendanceStats) && $totalAttendance > 0): ?>
                <!-- Progress bar gộp -->
                <div class="progress mb-4" style="height: 24px; border-radius: 12px; background:var(--surface-container-high);">
                    <?php foreach ($attendanceStats as $stat): 
                        $pct = round(($stat['count'] / $totalAttendance) * 100);
                        $color = $attendanceColorMap[$stat['status']] ?? '#9E9E9E';
                    ?>
                    <div class="progress-bar fw-bold" role="progressbar" style="width: <?= $pct ?>%; background-color: <?= $color ?>;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                        <?php if($pct >= 10) echo $pct . '%'; ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Chú thích -->
                <div class="row g-2">
                    <?php foreach ($attendanceStats as $stat): 
                        $label = $attendanceLabelMap[$stat['status']] ?? ucfirst($stat['status']);
                        $color = $attendanceColorMap[$stat['status']] ?? '#9E9E9E';
                        $pct = round(($stat['count'] / $totalAttendance) * 100, 1);
                    ?>
                    <div class="col-6">
                        <div class="d-flex align-items-center gap-2" style="font-size:0.85rem;">
                            <span style="display:inline-block; width:12px; height:12px; border-radius:3px; background:<?= $color ?>;"></span>
                            <span class="fw-bold"><?= $label ?></span>
                            <span class="text-outline ms-auto"><?= $pct ?>%</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-outline text-center py-3" style="font-size:0.85rem;">Chưa có dữ liệu điểm danh</p>
            <?php endif; ?>
        </div>
    </div>
</div>
