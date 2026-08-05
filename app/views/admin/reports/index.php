<?php
/**
 * Admin Reports - Thống kê báo cáo chi tiết (Deep Analytics)
 * @var array $report
 * @var string $enrollmentTrend (JSON 6 months)
 * @var string $enrollmentTrend12 (JSON 12 months)
 */
$report = $report ?? [];
$roles = $report['role_distribution'] ?? ['students' => 0, 'teachers' => 0, 'admins' => 0, 'total' => 0];
$statusDist = $report['status_distribution'] ?? ['active' => 0, 'inactive' => 0];
$passRate = (int)($report['pass_rate'] ?? 0);
$attendanceRate = (int)($report['attendance_rate'] ?? 0);
$passByType = $report['pass_by_type'] ?? [
    'quiz' => ['total' => 0, 'passed' => 0, 'rate' => 0],
    'submission' => ['total' => 0, 'passed' => 0, 'rate' => 0],
];
$att = $report['attendance_breakdown'] ?? [
    'total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0,
    'present_rate' => 100, 'absent_rate' => 0, 'late_rate' => 0,
];
$warnings = $report['warnings'] ?? [];
$topCourses = $report['top_courses'] ?? [];
$avgClassSize = $report['avg_class_size'] ?? 0;
$enrolledStudents = $report['enrolled_students'] ?? [];
$newsByStatus = $report['news_by_status'] ?? ['total' => 0, 'published' => 0, 'draft' => 0];
$docsByCat = $report['documents_by_category'] ?? [];
$docsByStatus = $report['documents_by_status'] ?? ['total' => 0, 'published' => 0, 'draft' => 0];
$growthRate = (float)($report['growth_rate'] ?? 0);
$enrollmentTrend = $enrollmentTrend ?? '{}';
$enrollmentTrend12 = $enrollmentTrend12 ?? '{}';

$categoryLabels = [
    'tai-lieu' => 'Tài liệu',
    'video' => 'Video',
    'game' => 'Game',
    'listening-video' => 'Listening Video',
];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="mb-4">
    <h2 class="fw-bolder mb-1" style="font-size:2rem;letter-spacing:-.5px;">
        <span class="material-symbols-outlined fs-2 text-primary-custom align-middle me-2">analytics</span>
        Thống kê Báo cáo Chi tiết
    </h2>
    <p class="text-outline mb-0">Phân tích chuyên sâu về tuyển sinh, chất lượng học vụ, nhân sự, khóa học, tin tức và tài liệu.</p>
</div>

<!-- 1. Tuyển sinh & Xu hướng ghi danh -->
<div class="card-custom p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h5 class="fw-bolder mb-1">1. Phân tích Tuyển sinh &amp; Ghi danh</h5>
            <p class="text-outline mb-0" style="font-size:0.85rem;">Xu hướng đăng ký học viên theo tháng</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="btn-group btn-group-sm" role="group">
                <button type="button" class="btn fw-bold active" id="btnTrend6" style="background:var(--primary);color:#fff;">6 tháng</button>
                <button type="button" class="btn fw-bold" id="btnTrend12" style="background:var(--surface-container-high);color:var(--outline);">12 tháng</button>
            </div>
            <span class="badge rounded-pill py-2 px-3 fw-bolder"
                  style="background:<?= $growthRate >= 0 ? 'rgba(67,160,71,0.15)' : 'rgba(186,26,26,0.12)' ?>;color:<?= $growthRate >= 0 ? '#2E7D32' : 'var(--error)' ?>;">
                Tăng trưởng: <?= $growthRate >= 0 ? '+' : '' ?><?= $growthRate ?>%
            </span>
        </div>
    </div>
    <div style="position:relative;height:320px;width:100%;">
        <canvas id="enrollmentChart"></canvas>
    </div>
</div>

<!-- 2. Chất lượng Học vụ -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card-custom h-100 p-4">
            <h5 class="fw-bolder mb-4">2. Phân tích Chất lượng Học vụ</h5>

            <div class="mb-4">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-bold" style="font-size:0.9rem;">Tỷ lệ đạt tổng hợp (&gt;= 5.0)</span>
                    <span class="fw-bolder" style="color:<?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>;"><?= $passRate ?>%</span>
                </div>
                <div class="progress mb-2" style="height:8px;border-radius:2px;background:var(--surface-container-high);">
                    <div class="progress-bar" style="width:<?= $passRate ?>%;background:<?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>;"></div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background:var(--surface-container-low);">
                        <p class="mb-1 fw-bold text-outline text-uppercase" style="font-size:0.7rem;">Bài trắc nghiệm (Quiz)</p>
                        <div class="d-flex justify-content-between align-items-end">
                            <h4 class="fw-bolder mb-0"><?= $passByType['quiz']['rate'] ?>%</h4>
                            <span class="text-outline" style="font-size:0.8rem;"><?= $passByType['quiz']['passed'] ?>/<?= $passByType['quiz']['total'] ?> đạt</span>
                        </div>
                        <div class="progress mt-2" style="height:6px;border-radius:2px;background:var(--surface-container-high);">
                            <div class="progress-bar" style="width:<?= $passByType['quiz']['rate'] ?>%;background:var(--primary);"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3" style="background:var(--surface-container-low);">
                        <p class="mb-1 fw-bold text-outline text-uppercase" style="font-size:0.7rem;">Bài nộp tự luận</p>
                        <div class="d-flex justify-content-between align-items-end">
                            <h4 class="fw-bolder mb-0"><?= $passByType['submission']['rate'] ?>%</h4>
                            <span class="text-outline" style="font-size:0.8rem;"><?= $passByType['submission']['passed'] ?>/<?= $passByType['submission']['total'] ?> đạt</span>
                        </div>
                        <div class="progress mt-2" style="height:6px;border-radius:2px;background:var(--surface-container-high);">
                            <div class="progress-bar" style="width:<?= $passByType['submission']['rate'] ?>%;background:#F57C00;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <h6 class="fw-bolder mb-3">Điểm danh (Có mặt / Vắng / Muộn)</h6>
            <div class="row g-2 mb-3">
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:rgba(67,160,71,0.12);">
                        <div class="fw-bolder" style="font-size:1.3rem;color:#2E7D32;"><?= $att['present_rate'] ?>%</div>
                        <div class="text-outline fw-bold" style="font-size:0.7rem;">Có mặt (<?= $att['present'] ?>)</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:rgba(186,26,26,0.1);">
                        <div class="fw-bolder" style="font-size:1.3rem;color:var(--error);"><?= $att['absent_rate'] ?>%</div>
                        <div class="text-outline fw-bold" style="font-size:0.7rem;">Vắng (<?= $att['absent'] ?>)</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:rgba(244,152,25,0.15);">
                        <div class="fw-bolder" style="font-size:1.3rem;color:#D9800A;"><?= $att['late_rate'] ?>%</div>
                        <div class="text-outline fw-bold" style="font-size:0.7rem;">Muộn (<?= $att['late'] ?>)</div>
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between mb-1">
                <span class="fw-bold" style="font-size:0.9rem;">Tỷ lệ chuyên cần tổng</span>
                <span class="fw-bolder" style="color:var(--primary);"><?= $attendanceRate ?>%</span>
            </div>
            <div class="progress" style="height:8px;border-radius:2px;background:var(--surface-container-high);">
                <div class="progress-bar" style="width:<?= $attendanceRate ?>%;background:var(--primary);"></div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card-custom h-100 p-4">
            <h5 class="fw-bolder mb-4">Cảnh báo học vụ &amp; Khuyến nghị</h5>
            <div class="d-flex flex-column gap-3">
                <?php foreach ($warnings as $w):
                    $bg = match ($w['level'] ?? 'info') {
                        'danger'  => 'rgba(186,26,26,0.08)',
                        'warning' => 'rgba(244,152,25,0.12)',
                        'success' => 'rgba(67,160,71,0.1)',
                        default   => 'var(--surface-container-low)',
                    };
                    $border = match ($w['level'] ?? 'info') {
                        'danger'  => 'var(--error)',
                        'warning' => '#F49819',
                        'success' => '#43A047',
                        default   => 'var(--outline-variant)',
                    };
                    $icon = match ($w['level'] ?? 'info') {
                        'danger'  => 'error',
                        'warning' => 'warning',
                        'success' => 'check_circle',
                        default   => 'info',
                    };
                ?>
                    <div class="p-3 rounded-3" style="background:<?= $bg ?>;border-left:4px solid <?= $border ?>;">
                        <div class="d-flex gap-2 align-items-start">
                            <span class="material-symbols-outlined" style="color:<?= $border ?>;font-size:1.3rem;"><?= $icon ?></span>
                            <div>
                                <p class="mb-1 fw-bolder" style="font-size:0.9rem;"><?= e($w['title']) ?></p>
                                <p class="mb-0 text-outline" style="font-size:0.8rem;"><?= e($w['message']) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- 3. Nhân sự -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-4">
        <div class="card-custom h-100 p-4">
            <h5 class="fw-bolder mb-4">3. Phân tích Nhân sự &amp; Tài khoản</h5>
            <p class="fw-bold text-outline text-uppercase mb-2" style="font-size:0.7rem;">Cơ cấu vai trò</p>
            <div class="d-flex flex-column gap-2 mb-4">
                <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background:var(--surface-container-low);">
                    <span class="fw-bold">Học viên</span>
                    <span class="fw-bolder"><?= number_format($roles['students']) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background:var(--surface-container-low);">
                    <span class="fw-bold">Giáo viên</span>
                    <span class="fw-bolder"><?= number_format($roles['teachers']) ?></span>
                </div>
                <div class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background:var(--surface-container-low);">
                    <span class="fw-bold">Quản trị viên</span>
                    <span class="fw-bolder"><?= number_format($roles['admins']) ?></span>
                </div>
            </div>
            <p class="fw-bold text-outline text-uppercase mb-2" style="font-size:0.7rem;">Trạng thái tài khoản</p>
            <div class="row g-2">
                <div class="col-6">
                    <div class="text-center p-3 rounded-3" style="background:rgba(67,160,71,0.12);">
                        <div class="fw-bolder" style="font-size:1.5rem;color:#2E7D32;"><?= number_format($statusDist['active']) ?></div>
                        <div class="text-outline fw-bold" style="font-size:0.7rem;">Active</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="text-center p-3 rounded-3" style="background:rgba(186,26,26,0.1);">
                        <div class="fw-bolder" style="font-size:1.5rem;color:var(--error);"><?= number_format($statusDist['inactive']) ?></div>
                        <div class="text-outline fw-bold" style="font-size:0.7rem;">Inactive</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card-custom h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bolder mb-0">Danh sách học viên chi tiết</h5>
                <a href="<?= url('admin/users') ?>" class="btn btn-sm rounded-pill fw-bold" style="background:var(--primary-container);color:var(--on-primary-container);">Xem tất cả</a>
            </div>
            <div class="table-responsive" style="max-height:360px;overflow-y:auto;">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-3 py-3">Học viên</th>
                            <th class="px-3 py-3">Email</th>
                            <th class="px-3 py-3">Số điện thoại</th>
                            <th class="px-3 py-3 text-center">Ghi danh</th>
                            <th class="px-3 py-3 text-center">Ngày tạo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($enrolledStudents)): ?>
                            <tr><td colspan="5" class="text-center text-outline py-4">Chưa có học viên nào</td></tr>
                        <?php else: ?>
                            <?php foreach ($enrolledStudents as $u): ?>
                                <tr>
                                    <td class="px-3 py-3">
                                        <div class="d-flex align-items-center gap-2">
                                            <?= renderAvatar($u['avatar'] ?? null, $u['full_name'] ?? 'HV', 36, '0.8rem', '', 'student') ?>
                                            <span class="fw-bold"><?= e($u['full_name']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-3 py-3 text-outline"><?= e($u['email']) ?></td>
                                    <td class="px-3 py-3 text-outline"><?= e($u['phone'] ?? '—') ?></td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="badge rounded-pill" style="background:var(--primary-container);color:var(--on-primary-container);"><?= (int)($u['enrollment_count'] ?? 0) ?></span>
                                    </td>
                                    <td class="px-3 py-3 text-center text-outline"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- 4. Khóa học, Lớp học, Tin tức & Tài liệu -->
<div class="row g-4 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card-custom h-100 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bolder mb-1">4. Phân tích Khóa học &amp; Lớp học</h5>
                    <p class="text-outline mb-0" style="font-size:0.85rem;">
                        Sĩ số trung bình/lớp: <strong><?= $avgClassSize ?></strong>
                        · Lớp đang mở: <strong><?= (int)($report['total_active_classes'] ?? 0) ?></strong>
                        · Tổng khóa học: <strong><?= (int)($report['total_courses'] ?? 0) ?></strong>
                    </p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-custom align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-3 py-3">#</th>
                            <th class="px-3 py-3">Khóa học</th>
                            <th class="px-3 py-3">Giáo viên</th>
                            <th class="px-3 py-3 text-center">Sĩ số</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($topCourses)): ?>
                            <tr><td colspan="4" class="text-center text-outline py-4">Chưa có dữ liệu khóa học</td></tr>
                        <?php else: ?>
                            <?php foreach ($topCourses as $i => $c): ?>
                                <tr>
                                    <td class="px-3 py-3 fw-bolder text-outline"><?= $i + 1 ?></td>
                                    <td class="px-3 py-3">
                                        <div class="fw-bold"><?= e($c['name']) ?></div>
                                        <div class="text-outline" style="font-size:0.75rem;"><?= e($c['level'] ?? '') ?></div>
                                    </td>
                                    <td class="px-3 py-3 text-outline"><?= e($c['teacher_name'] ?? 'Chưa phân công') ?></td>
                                    <td class="px-3 py-3 text-center">
                                        <span class="badge rounded-pill py-2 px-3 fw-bolder" style="background:var(--primary-container);color:var(--on-primary-container);">
                                            <?= (int)$c['student_count'] ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-5">
        <div class="card-custom h-100 p-4">
            <h5 class="fw-bolder mb-4">Phân tích Tin tức &amp; Tài liệu</h5>

            <p class="fw-bold text-outline text-uppercase mb-2" style="font-size:0.7rem;">Tin tức theo trạng thái</p>
            <div class="row g-2 mb-4">
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:var(--surface-container-low);">
                        <div class="fw-bolder"><?= $newsByStatus['total'] ?></div>
                        <div class="text-outline" style="font-size:0.7rem;">Tổng</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:rgba(67,160,71,0.12);">
                        <div class="fw-bolder" style="color:#2E7D32;"><?= $newsByStatus['published'] ?></div>
                        <div class="text-outline" style="font-size:0.7rem;">Đã xuất bản</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:var(--surface-container-high);">
                        <div class="fw-bolder"><?= $newsByStatus['draft'] ?></div>
                        <div class="text-outline" style="font-size:0.7rem;">Nháp</div>
                    </div>
                </div>
            </div>

            <p class="fw-bold text-outline text-uppercase mb-2" style="font-size:0.7rem;">Tài liệu theo trạng thái</p>
            <div class="row g-2 mb-4">
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:var(--surface-container-low);">
                        <div class="fw-bolder"><?= $docsByStatus['total'] ?></div>
                        <div class="text-outline" style="font-size:0.7rem;">Tổng</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:rgba(67,160,71,0.12);">
                        <div class="fw-bolder" style="color:#2E7D32;"><?= $docsByStatus['published'] ?></div>
                        <div class="text-outline" style="font-size:0.7rem;">Đã xuất bản</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="text-center p-2 rounded-3" style="background:var(--surface-container-high);">
                        <div class="fw-bolder"><?= $docsByStatus['draft'] ?></div>
                        <div class="text-outline" style="font-size:0.7rem;">Nháp</div>
                    </div>
                </div>
            </div>

            <p class="fw-bold text-outline text-uppercase mb-2" style="font-size:0.7rem;">Thống kê loại tài liệu</p>
            <?php if (empty($docsByCat)): ?>
                <p class="text-outline mb-0">Chưa có tài liệu.</p>
            <?php else: ?>
                <div class="d-flex flex-column gap-2">
                    <?php
                    $maxDoc = max(array_map(fn($r) => (int)$r['total'], $docsByCat)) ?: 1;
                    foreach ($docsByCat as $row):
                        $pct = (int)round(((int)$row['total'] / $maxDoc) * 100);
                        $label = $categoryLabels[$row['category']] ?? $row['category'];
                    ?>
                        <div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold" style="font-size:0.85rem;"><?= e($label) ?></span>
                                <span class="text-outline fw-bold" style="font-size:0.85rem;"><?= (int)$row['total'] ?></span>
                            </div>
                            <div class="progress" style="height:6px;border-radius:2px;background:var(--surface-container-high);">
                                <div class="progress-bar" style="width:<?= $pct ?>%;background:#1698DC;"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const trend6 = <?= $enrollmentTrend ?>;
    const trend12 = <?= $enrollmentTrend12 ?>;
    const ctx = document.getElementById('enrollmentChart').getContext('2d');
    const style = getComputedStyle(document.body);
    const primaryColor = style.getPropertyValue('--primary').trim() || '#16538E';
    const primaryContainer = style.getPropertyValue('--primary-container').trim() || '#1698DC';

    const fallbackLabels = ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6'];
    const fallbackValues = [0, 0, 0, 0, 0, 0];

    function buildData(trend) {
        return {
            labels: (trend.labels && trend.labels.length) ? trend.labels : fallbackLabels,
            values: (trend.values && trend.values.length) ? trend.values : fallbackValues
        };
    }

    let current = buildData(trend6);

    const chart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: current.labels,
            datasets: [{
                label: 'Số lượng ghi danh',
                data: current.values,
                backgroundColor: primaryContainer,
                borderColor: primaryColor,
                borderWidth: 1,
                borderRadius: 4,
                barPercentage: 0.6
            }, {
                label: 'Xu hướng',
                type: 'line',
                data: current.values,
                borderColor: '#F57C00',
                borderWidth: 2,
                tension: 0.4,
                fill: false,
                pointBackgroundColor: '#F57C00'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { font: { family: "'Plus Jakarta Sans', sans-serif", weight: '600' } }
                },
                tooltip: {
                    backgroundColor: 'rgba(0,0,0,0.8)',
                    padding: 12,
                    displayColors: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { stepSize: 1 },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    function switchTrend(months) {
        const data = buildData(months === 12 ? trend12 : trend6);
        chart.data.labels = data.labels;
        chart.data.datasets[0].data = data.values;
        chart.data.datasets[1].data = data.values;
        chart.update();

        const btn6 = document.getElementById('btnTrend6');
        const btn12 = document.getElementById('btnTrend12');
        if (months === 6) {
            btn6.style.background = 'var(--primary)';
            btn6.style.color = '#fff';
            btn12.style.background = 'var(--surface-container-high)';
            btn12.style.color = 'var(--outline)';
            btn6.classList.add('active');
            btn12.classList.remove('active');
        } else {
            btn12.style.background = 'var(--primary)';
            btn12.style.color = '#fff';
            btn6.style.background = 'var(--surface-container-high)';
            btn6.style.color = 'var(--outline)';
            btn12.classList.add('active');
            btn6.classList.remove('active');
        }
    }

    document.getElementById('btnTrend6').addEventListener('click', () => switchTrend(6));
    document.getElementById('btnTrend12').addEventListener('click', () => switchTrend(12));
});
</script>
