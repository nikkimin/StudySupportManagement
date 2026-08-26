<?php
/** @var array $overview */
/** @var array $trend */
/** @var array $filters */
$overview = $overview ?? [];
$trend = $trend ?? ['labels' => [], 'values' => []];
$filters = $filters ?? ['date_preset' => '', 'start_date' => '', 'end_date' => ''];
$preset = $filters['date_preset'] ?? '';

$metrics = [
    ['label' => 'Học viên', 'value' => $overview['total_students'] ?? 0, 'icon' => 'school', 'color' => 'var(--primary)', 'link' => url('admin/users/students')],
    ['label' => 'Giáo viên', 'value' => $overview['total_teachers'] ?? 0, 'icon' => 'co_present', 'color' => '#d97706', 'link' => url('admin/users/staff')],
    ['label' => 'Khóa học', 'value' => $overview['total_courses'] ?? 0, 'icon' => 'menu_book', 'color' => '#7c3aed', 'link' => url('admin/courses')],
    ['label' => 'Lớp hoạt động', 'value' => $overview['total_active_classes'] ?? 0, 'icon' => 'meeting_room', 'color' => '#0891b2', 'link' => url('admin/classes')],
    ['label' => 'Lượt ghi danh', 'value' => $overview['total_enrollments'] ?? 0, 'icon' => 'how_to_reg', 'color' => '#059669', 'link' => url('admin/enrollments')],
    ['label' => 'Tài liệu', 'value' => $overview['total_documents'] ?? 0, 'icon' => 'folder_open', 'color' => '#dc2626', 'link' => url('admin/documents')],
    ['label' => 'Tin tức', 'value' => $overview['total_news'] ?? 0, 'icon' => 'article', 'color' => '#2563eb', 'link' => url('admin/news')],
];

$recentStudents = $overview['recent_students'] ?? [];
$activeClasses = $overview['active_classes'] ?? [];
$recentNews = $overview['recent_news'] ?? [];
$recentDocuments = $overview['recent_documents'] ?? [];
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

<!-- KPIs Grid -->
<div class="row g-3 mb-4">
    <?php foreach ($metrics as $metric): ?>
        <div class="col-6 col-sm-4 col-md-3 col-xl">
            <a href="<?= e($metric['link']) ?>" class="text-decoration-none">
                <div class="card-custom h-100 p-3 position-relative overflow-hidden border-0 shadow-sm rounded-4" style="transition:transform .15s, box-shadow .15s; background: var(--surface-container-lowest);" onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 8px 24px rgba(0,0,0,0.08)';" onmouseout="this.style.transform=''; this.style.boxShadow='';">
                    <div class="d-flex align-items-start justify-content-between gap-2">
                        <div>
                            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.68rem;letter-spacing:.04em;"><?= e($metric['label']) ?></p>
                            <p class="fw-bolder mb-0" style="font-size:1.6rem;line-height:1;color:var(--on-surface);"><?= number_format((int)$metric['value']) ?></p>
                        </div>
                        <span class="material-symbols-outlined rounded-3 d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;background:color-mix(in srgb, <?= $metric['color'] ?> 13%, transparent);color:<?= $metric['color'] ?>;font-size:1.25rem;"><?= $metric['icon'] ?></span>
                    </div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4 mb-4">
    <!-- Chất lượng học tập & Chuyên cần -->
    <div class="col-12 col-xl-4">
        <a href="<?= url('admin/reports') ?>" class="text-decoration-none text-body">
            <div class="card-custom h-100 p-4 border-0 shadow-sm rounded-4" style="transition:transform .15s; background: var(--surface-container-lowest);" onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform=''">
                <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h2 class="fs-5 fw-bolder mb-1">Chất lượng học vụ</h2>
                        <p class="text-outline mb-0 small">Xem thống kê học vụ chuyên sâu.</p>
                    </div>
                    <span class="material-symbols-outlined text-primary-custom">monitoring</span>
                </div>
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small">Tỷ lệ đạt bài kiểm tra</span>
                        <strong class="text-primary-custom"><?= (int)($overview['pass_rate'] ?? 0) ?>%</strong>
                    </div>
                    <div class="progress" style="height:8px;background:var(--surface-container-high); border-radius: 5px;">
                        <div class="progress-bar" role="progressbar" style="width:<?= min(100, max(0, (int)($overview['pass_rate'] ?? 0))) ?>%;background:var(--primary); border-radius: 5px;"></div>
                    </div>
                </div>
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold small">Tỷ lệ chuyên cần</span>
                        <strong style="color:#059669;"><?= (int)($overview['attendance_rate'] ?? 0) ?>%</strong>
                    </div>
                    <div class="progress" style="height:8px;background:var(--surface-container-high); border-radius: 5px;">
                        <div class="progress-bar" role="progressbar" style="width:<?= min(100, max(0, (int)($overview['attendance_rate'] ?? 0))) ?>%;background:#059669; border-radius: 5px;"></div>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <!-- Biểu đồ Xu hướng Tuyển sinh (Quick Access khi click) -->
    <div class="col-12 col-xl-8">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest); height:100%;">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-3">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Xu hướng ghi danh mới</h2>
                    <p class="text-outline mb-0 small">Click vào các cột hoặc đường xu hướng để xem chi tiết danh sách học viên.</p>
                </div>
                <span class="material-symbols-outlined text-outline">trending_up</span>
            </div>
            <div style="height: 180px;">
                <canvas id="enrollmentChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <!-- Lớp học đang mở -->
    <div class="col-12 col-xl-7">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Lớp học đang hoạt động</h2>
                    <p class="text-outline mb-0 small">Danh sách các lớp có sĩ số đông nhất.</p>
                </div>
                <a href="<?= url('admin/classes') ?>" class="text-decoration-none fw-bold text-primary-custom small">Xem tất cả</a>
            </div>
            <div class="p-2">
                <?php if ($activeClasses): ?>
                    <?php foreach ($activeClasses as $class): ?>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="cursor: pointer;" onclick="window.location.href='<?= url('admin/classes/' . $class['id']) ?>'">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;background:var(--primary-container);color:var(--on-primary-container);">
                                <span class="material-symbols-outlined">groups</span>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <p class="fw-bold mb-0 text-truncate"><?= e($class['name']) ?></p>
                                <p class="text-outline mb-0 small text-truncate"><?= e($class['course_name'] ?? 'Chưa gán khóa học') ?> · Giáo viên: <?= e($class['teacher_name'] ?? 'Chưa phân công') ?></p>
                            </div>
                            <div class="text-end">
                                <strong><?= (int)$class['student_count'] ?>/<?= (int)($class['max_students'] ?? 0) ?></strong>
                                <p class="text-outline mb-0" style="font-size:.7rem;">học viên</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-outline py-4 mb-0">Chưa có lớp học nào đang hoạt động.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Học viên mới đăng ký -->
    <div class="col-12 col-xl-5">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Học viên mới</h2>
                    <p class="text-outline mb-0 small">5 tài khoản học viên mới nhất.</p>
                </div>
                <a href="<?= url('admin/users/students') ?>" class="text-decoration-none fw-bold text-primary-custom small">Xem tất cả</a>
            </div>
            <div class="p-2">
                <?php if ($recentStudents): ?>
                    <?php foreach ($recentStudents as $student): ?>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="cursor:pointer;" onclick="window.location.href='<?= url('admin/users/edit/' . $student['id']) ?>'">
                            <?= renderAvatar($student['avatar'] ?? null, $student['full_name'], 40, '.75rem', '', 'student') ?>
                            <div class="flex-grow-1 min-w-0">
                                <p class="fw-bold mb-0 text-truncate"><?= e($student['full_name']) ?></p>
                                <p class="text-outline mb-0 small text-truncate"><?= e($student['email']) ?></p>
                            </div>
                            <small class="text-outline"><?= !empty($student['created_at']) ? date('d/m', strtotime($student['created_at'])) : '—' ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-outline py-4 mb-0">Chưa có học viên mới.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Tin tức mới cập nhật -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <h2 class="fs-5 fw-bolder mb-0">Tin tức mới cập nhật</h2>
                <a href="<?= url('admin/news') ?>" class="text-decoration-none fw-bold text-primary-custom small">Quản lý</a>
            </div>
            <div class="p-2">
                <?php foreach ($recentNews as $item): ?>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="cursor: pointer;" onclick="window.location.href='<?= url('admin/news/edit/' . $item['id']) ?>'">
                        <span class="material-symbols-outlined text-primary-custom">article</span>
                        <div class="flex-grow-1 min-w-0">
                            <p class="fw-bold mb-0 text-truncate"><?= e($item['title']) ?></p>
                            <small class="text-outline"><?= e($item['category'] ?? 'Tin tức') ?></small>
                        </div>
                        <small class="text-outline"><?= !empty($item['created_at']) ? date('d/m', strtotime($item['created_at'])) : '—' ?></small>
                    </div>
                <?php endforeach; ?>
                <?php if (!$recentNews): ?><p class="text-center text-outline py-4 mb-0">Chưa có tin tức.</p><?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Tài liệu mới cập nhật -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 overflow-hidden border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <h2 class="fs-5 fw-bolder mb-0">Tài liệu mới cập nhật</h2>
                <a href="<?= url('admin/documents') ?>" class="text-decoration-none fw-bold text-primary-custom small">Quản lý</a>
            </div>
            <div class="p-2">
                <?php foreach ($recentDocuments as $item): ?>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3" style="cursor: pointer;" onclick="window.location.href='<?= url('admin/documents/edit/' . $item['id']) ?>'">
                        <span class="material-symbols-outlined" style="color:#dc2626;">description</span>
                        <div class="flex-grow-1 min-w-0">
                            <p class="fw-bold mb-0 text-truncate"><?= e($item['title']) ?></p>
                            <small class="text-outline"><?= e($item['category'] ?? 'Tài liệu') ?></small>
                        </div>
                        <small class="text-outline"><?= !empty($item['created_at']) ? date('d/m', strtotime($item['created_at'])) : '—' ?></small>
                    </div>
                <?php endforeach; ?>
                <?php if (!$recentDocuments): ?><p class="text-center text-outline py-4 mb-0">Chưa có tài liệu.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Scripts xử lý sự kiện biểu đồ Chart.js -->
<script>
function toggleCustomDates(val) {
    const customDiv = document.getElementById('customDateInputs');
    if (val === 'custom') {
        customDiv.classList.remove('d-none');
    } else {
        customDiv.classList.add('d-none');
    }
}

document.addEventListener('DOMContentLoaded', function () {
    toggleCustomDates(document.getElementById('datePresetSelect').value);

    const canvas = document.getElementById('enrollmentChart');
    if (!canvas || typeof Chart === 'undefined') return;

    const trend = <?= json_encode($trend, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const styles = getComputedStyle(document.body);
    const primaryColor = styles.getPropertyValue('--primary').trim() || '#16538e';

    const chartInstance = new Chart(canvas, {
        data: {
            labels: trend.labels,
            datasets: [
                {
                    type: 'bar',
                    label: 'Lượt ghi danh',
                    data: trend.values,
                    backgroundColor: primaryColor + 'B3', // 70% opacity
                    borderColor: primaryColor,
                    borderWidth: 1,
                    borderRadius: 4,
                    barPercentage: 0.5
                },
                {
                    type: 'line',
                    label: 'Xu hướng',
                    data: trend.values,
                    borderColor: '#d97706',
                    backgroundColor: 'transparent',
                    borderWidth: 2,
                    tension: 0.35,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0,
                        color: styles.getPropertyValue('--outline').trim() || '#888'
                    },
                    grid: {
                        color: styles.getPropertyValue('--outline-variant').trim() || 'rgba(0,0,0,0.05)'
                    }
                },
                x: {
                    ticks: {
                        color: styles.getPropertyValue('--outline').trim() || '#888'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Quick Access khi click vào cột biểu đồ
    canvas.onclick = function(evt) {
        const activePoints = chartInstance.getElementsAtEventForMode(evt, 'nearest', { intersect: true }, true);
        if (activePoints.length > 0) {
            const firstPoint = activePoints[0];
            const label = chartInstance.data.labels[firstPoint.index]; // Định dạng: "MM/YYYY"
            const parts = label.split('/');
            if (parts.length === 2) {
                const formattedMonth = parts[1] + '-' + parts[0]; // Chuyển đổi thành YYYY-MM
                window.location.href = '<?= url("admin/enrollments") ?>?enrolled_month=' + formattedMonth;
            }
        }
    };
});
</script>
