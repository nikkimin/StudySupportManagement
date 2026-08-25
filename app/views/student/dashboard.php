<?php
/** @var array $enrolledClasses */
/** @var array $upcomingEvents */
/** @var int $pendingQuizzes */
/** @var int $attendance */
/** @var string|float $gpa */
/** @var int $progress */
/** @var array $gradeHistory */

$enrolledClasses = $enrolledClasses ?? [];
$upcomingEvents = $upcomingEvents ?? [];
$pendingQuizzes = $pendingQuizzes ?? 0;
$attendance = $attendance ?? 100;
$gpa = $gpa ?? '—';
$progress = $progress ?? 0;
$gradeHistory = $gradeHistory ?? ['quizzes' => [], 'assignments' => []];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Stats Bento Row -->
<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['Lớp đang học',      count($enrolledClasses),      'school',          '#1565C0', '#E3F2FD', url('student/courses')],
        ['Bài tập chưa làm',  $pendingQuizzes,              'pending_actions', '#E65100', '#FFF3E0', url('student/quizzes')],
        ['Chuyên cần',        $attendance . '%',            'verified',        '#2E7D32', '#E8F5E9', url('student/attendance')],
        ['Điểm TB tích lũy',  $gpa,                         'star',            '#715C00', '#FEF9E7', url('student/grades')],
    ];
    foreach ($stats as [$lbl, $val, $icon, $color, $bg, $href]): ?>
    <div class="col-6 col-md-3">
        <a href="<?= $href ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 d-flex align-items-center gap-3 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest); transition:transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:48px;height:48px;background:<?= $bg ?>;">
                    <span class="material-symbols-outlined" style="color:<?= $color ?>;font-size:1.4rem;"><?= $icon ?></span>
                </div>
                <div>
                    <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= $val ?></p>
                    <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;"><?= $lbl ?></p>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4 mb-4">
    <!-- Tiến trình học tập -->
    <div class="col-12 col-xl-4">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">stairs</span>
                    Tiến độ hoàn thành
                </h5>
                <a href="<?= url('student/reports/learning-path') ?>" class="text-decoration-none fw-bold text-primary-custom small">Bản đồ học tập</a>
            </div>
            
            <div class="text-center py-3 mb-3">
                <div class="fs-1 fw-bold text-primary-custom"><?= $progress ?>%</div>
                <p class="text-outline small mb-0">Hoàn thành số bài giảng khóa học</p>
            </div>
            
            <div class="progress" style="height: 12px; border-radius: 6px; background:var(--surface-container-high);">
                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: <?= $progress ?>%; background: var(--primary); border-radius: 6px;" aria-valuenow="<?= $progress ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ lịch sử điểm số -->
    <div class="col-12 col-xl-8">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <h5 class="fw-bolder mb-3 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">timeline</span>
                Lịch sử kết quả học tập
            </h5>
            <div style="height: 190px;">
                <canvas id="studentGradeHistoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Lịch học sắp tới -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">today</span>
                    Lịch học sắp tới (7 ngày)
                </h5>
                <a href="<?= url('student/schedule') ?>" class="badge rounded-pill fw-bold px-3 py-2 text-decoration-none" style="background:var(--surface-container-high);color:var(--on-surface-variant);font-size:0.75rem;">
                    Xem lịch biểu
                </a>
            </div>
            <?php if (!empty($upcomingEvents)): ?>
                <?php foreach ($upcomingEvents as $event): ?>
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 mb-3 border" style="background:var(--surface-container-lowest); border-color: var(--outline-variant)!important;">
                    <div class="rounded-2 d-flex flex-column align-items-center justify-content-center flex-shrink-0 text-white fw-bold"
                         style="width:48px;height:48px;background:var(--primary);font-size:0.7rem;line-height:1.2;">
                        <span style="font-size:0.85rem;"><?= e($event['time'] ?? '00:00') ?></span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder text-dark" style="font-size:0.9rem;"><?= e($event['title'] ?? 'Lớp học') ?></p>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;">
                            <?= e($event['description'] ?? '') ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2 text-outline" style="font-size:2.5rem;">event_available</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có lịch học sắp tới</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Lớp học của tôi -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">school</span>
                    Lớp học của tôi
                </h5>
                <span class="badge rounded-pill fw-bold px-3 py-2" style="background:var(--surface-container-high);color:var(--on-surface-variant);font-size:0.75rem;">
                    <?= count($enrolledClasses) ?> lớp đang học
                </span>
            </div>
            <?php if (!empty($enrolledClasses)): ?>
                <?php foreach ($enrolledClasses as $cls): ?>
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2 border" style="background:var(--surface-container-lowest); border-color: var(--outline-variant)!important;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:36px;height:36px;background:rgba(26,52,100,0.15);">
                        <span class="material-symbols-outlined" style="font-size:1.1rem;color:var(--primary);">class</span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder text-dark" style="font-size:0.88rem;"><?= e($cls['class_name'] ?? 'Lớp học') ?></p>
                        <p class="mb-0 text-outline" style="font-size:0.75rem;">
                            <?= e($cls['course_name'] ?? '') ?> · GV: <?= e($cls['teacher_name'] ?? 'Chưa phân công') ?>
                        </p>
                        <?php if (!empty($cls['schedule'])): ?>
                            <p class="mb-0 text-outline mt-1" style="font-size:0.7rem; color: var(--secondary);">
                                <span class="material-symbols-outlined align-middle" style="font-size:0.8rem;">schedule</span> Lịch: <?= e($cls['schedule']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <a href="<?= url('student/courses/' . ($cls['class_id'] ?? 0)) ?>"
                       class="btn btn-sm fw-bold rounded-pill px-3 text-white"
                       style="background:var(--primary);border:none;font-size:0.78rem;">
                        Vào học
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2 text-outline" style="font-size:2.5rem;">school</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Bạn chưa đăng ký lớp học nào</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('studentGradeHistoryChart');
    if (!canvas || typeof Chart === 'undefined') return;

    const history = <?= json_encode($gradeHistory) ?>;
    const labels = [];
    const quizScores = [];
    const assScores = [];

    // Lọc quiz scores
    history.quizzes.forEach((item, index) => {
        labels.push('Lần ' + (index + 1));
        quizScores.push(parseFloat(item.score));
    });

    // Lọc assignment scores
    history.assignments.forEach((item, index) => {
        // Đảm bảo nhãn không bị trùng
        if (labels.length <= index) {
            labels.push('Lần ' + (index + 1));
        }
        assScores.push(parseFloat(item.score));
    });

    // Nếu rỗng
    if (labels.length === 0) {
        labels.push('Chưa có điểm');
    }

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Điểm trắc nghiệm',
                    data: quizScores,
                    borderColor: '#1565C0',
                    backgroundColor: 'rgba(21,101,192,0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 4
                },
                {
                    label: 'Điểm tự luận',
                    data: assScores,
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124,58,237,0.1)',
                    borderWidth: 2,
                    tension: 0.3,
                    pointRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    ticks: {
                        precision: 1
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
});
</script>
