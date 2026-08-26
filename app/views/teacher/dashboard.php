<?php
/** @var array $classes */
/** @var array $todayLessons */
/** @var array $pendingAssignments */
/** @var array $attendanceStats */
/** @var array $completionStats */
/** @var array $performance */
/** @var array $filters */

$classes = $classes ?? [];
$todayLessons = $todayLessons ?? [];
$pendingAssignments = $pendingAssignments ?? [];
$attendanceStats = $attendanceStats ?? [];
$completionStats = $completionStats ?? [];
$performance = $performance ?? ['sessions_taught' => 0, 'assignments_graded' => 0];
$filters = $filters ?? ['date_preset' => '', 'start_date' => '', 'end_date' => ''];
$preset = $filters['date_preset'] ?? '';

// Calculate total managed students
$totalStudents = 0;
foreach ($classes as $c) {
    // Sĩ số lớp được truy xuất từ controller
    $totalStudents += (int)($c['student_count'] ?? 0);
}
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Bộ lọc thời gian toàn cục -->
<form method="GET" action="" class="card-custom p-3 mb-4 bg-surface-container-low border-0 shadow-sm rounded-4">
    <div class="row g-3 align-items-center">
        <div class="col-auto">
            <div class="d-flex align-items-center gap-1">
                <span class="material-symbols-outlined text-primary-custom">filter_alt</span>
                <span class="fw-bold text-on-surface">Bộ lọc thời gian:</span>
            </div>
        </div>
        <div class="col-sm-3">
            <select name="date_preset" id="datePresetSelect" class="form-select form-select-sm rounded-pill px-3" onchange="toggleCustomDates(this.value)">
                <option value="" <?= $preset === '' ? 'selected' : '' ?>>Tất cả thời gian</option>
                <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này</option>
                <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Tự chọn khoảng ngày</option>
            </select>
        </div>
        <div class="col-sm-auto d-none" id="customDateInputs">
            <div class="d-flex align-items-center gap-2">
                <input type="date" name="start_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['start_date'] ?? '') ?>">
                <span class="text-outline small">đến</span>
                <input type="date" name="end_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['end_date'] ?? '') ?>">
            </div>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">Áp dụng</button>
        </div>
    </div>
</form>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-4 col-xl">
        <a href="<?= url('teacher/classes') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest); transition: transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#E3F2FD;">
                        <span class="material-symbols-outlined" style="color:#1565C0;font-size:1.4rem;">school</span>
                    </div>
                    <div>
                        <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= count($classes) ?></p>
                        <p class="mb-0 text-outline small">Lớp đang dạy</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#E8F5E9;">
                    <span class="material-symbols-outlined" style="color:#2E7D32;font-size:1.4rem;">groups</span>
                </div>
                <div>
                    <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= $totalStudents ?></p>
                    <p class="mb-0 text-outline small">Học viên quản lý</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-4 col-xl">
        <a href="<?= url('teacher/quizzes/pending-writing') ?>" class="text-decoration-none">
            <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest); transition: transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#FFF3E0;">
                        <span class="material-symbols-outlined" style="color:#E65100;font-size:1.4rem;">rate_review</span>
                    </div>
                    <div>
                        <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= $pendingGrading ?></p>
                        <p class="mb-0 text-outline small">Bài tập chờ chấm</p>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#F3E5F5;">
                    <span class="material-symbols-outlined" style="color:#6A1B9A;font-size:1.4rem;">calendar_month</span>
                </div>
                <div>
                    <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= (int)$performance['sessions_taught'] ?></p>
                    <p class="mb-0 text-outline small">Buổi đã dạy (lọc)</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-6 col-xl">
        <div class="card-custom h-100 p-3 position-relative border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:#E3F2FD;">
                    <span class="material-symbols-outlined" style="color:#0288D1;font-size:1.4rem;">fact_check</span>
                </div>
                <div>
                    <p class="mb-0 fw-bolder text-dark" style="font-size:1.5rem;line-height:1.2;"><?= (int)$performance['assignments_graded'] ?></p>
                    <p class="mb-0 text-outline small">Bài viết đã chấm (lọc)</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Biểu đồ chuyên cần -->
    <div class="col-12 col-md-6">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <h5 class="fw-bolder mb-3 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">pie_chart</span>
                Tỷ lệ chuyên cần học viên
            </h5>
            <div style="height: 220px; position: relative;" class="d-flex align-items-center justify-content-center">
                <canvas id="attendancePieChart" style="max-height: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Tỷ lệ hoàn thành bài tập của các lớp -->
    <div class="col-12 col-md-6">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <h5 class="fw-bolder mb-3 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">bar_chart</span>
                Tỷ lệ nộp bài của các lớp (%)
            </h5>
            <div style="height: 220px;">
                <canvas id="completionBarChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Lịch dạy hôm nay -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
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
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 mb-3 shadow-none border" style="background:var(--surface-container-lowest); border-color: var(--outline-variant) !important;">
                    <div class="rounded-2 d-flex flex-column align-items-center justify-content-center flex-shrink-0 text-white fw-bold"
                         style="width:48px;height:48px;background:var(--primary);font-size:0.7rem;line-height:1.2;">
                        <span style="font-size:0.85rem;"><?= date('H:i', strtotime($lesson['start_time'] ?? '00:00')) ?></span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem; color:var(--on-surface);"><?= e($lesson['class_name'] ?? 'Lớp học') ?></p>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;">
                            Phòng: <?= e($lesson['room'] ?? 'Chưa có phòng') ?> · Chủ đề: <?= e($lesson['lesson_title'] ?? 'Chưa có chủ đề') ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2 text-outline" style="font-size:2.5rem;">event_available</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có lịch dạy hôm nay</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bài tập chờ chấm -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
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
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2 border" style="background:var(--surface-container-lowest); border-color: var(--outline-variant) !important;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:36px;height:36px;background:#FFEBEE;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:#C62828;">assignment_late</span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder text-dark" style="font-size:0.88rem;"><?= e($a['title'] ?? 'Bài tập') ?></p>
                        <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= e($a['class_name'] ?? '') ?> · <?= $a['pending_count'] ?? 0 ?> bài chưa chấm</p>
                    </div>
                    <a href="<?= url('teacher/assignments/' . ($a['id'] ?? 0) . '/submissions') ?>"
                       class="btn btn-sm fw-bold rounded-pill px-3 text-white"
                       style="background:var(--primary);border:none;font-size:0.78rem;">
                        Chấm điểm
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2 text-outline" style="font-size:2.5rem;">task_alt</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có bài tập nào chờ chấm</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function toggleCustomDates(val) {
    const customDiv = document.getElementById('customDateInputs');
    if (val === 'custom') {
        customDiv.classList.remove('d-none');
    } else {
        customDiv.classList.add('d-none');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    toggleCustomDates(document.getElementById('datePresetSelect').value);

    // 1. Biểu đồ chuyên cần
    const attCanvas = document.getElementById('attendancePieChart');
    if (attCanvas) {
        const stats = <?= json_encode($attendanceStats) ?>;
        const labels = [];
        const values = [];
        const colors = [];
        
        const colorMap = {
            'present': '#2E7D32',
            'absent': '#C62828',
            'late': '#F57C00'
        };
        const labelMap = {
            'present': 'Có mặt',
            'absent': 'Vắng',
            'late': 'Muộn'
        };

        stats.forEach(item => {
            labels.push(labelMap[item.status] || item.status);
            values.push(parseInt(item.count));
            colors.push(colorMap[item.status] || '#888');
        });

        if (values.length === 0) {
            labels.push('Không có dữ liệu');
            values.push(1);
            colors.push('#E8ECFA');
        }

        new Chart(attCanvas, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    }

    // 2. Biểu đồ tỷ lệ hoàn thành bài tập các lớp
    const compCanvas = document.getElementById('completionBarChart');
    if (compCanvas) {
        const compData = <?= json_encode($completionStats) ?>;
        const classNames = [];
        const completionRates = [];

        compData.forEach(item => {
            classNames.push(item.class_name);
            const expected = parseInt(item.total_expected) || 0;
            const submitted = parseInt(item.submitted_count) || 0;
            const rate = expected > 0 ? Math.round((submitted / expected) * 100) : 0;
            completionRates.push(rate);
        });

        const styles = getComputedStyle(document.body);
        const primaryColor = styles.getPropertyValue('--primary').trim() || '#16538e';

        new Chart(compCanvas, {
            type: 'bar',
            data: {
                labels: classNames,
                datasets: [{
                    label: 'Tỷ lệ nộp bài (%)',
                    data: completionRates,
                    backgroundColor: primaryColor + 'D0',
                    borderColor: primaryColor,
                    borderWidth: 1,
                    borderRadius: 4,
                    barPercentage: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: value => value + '%'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
});
</script>
