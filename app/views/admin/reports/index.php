<?php
/** @var array $report */
$report = $report ?? [];
$overview = $report['overview'] ?? [];
$trend = $report['enrollment_trend'] ?? ['labels' => [], 'values' => []];
$growth = $report['enrollment_growth'] ?? null;
$roles = $report['role_distribution'] ?? ['student' => 0, 'teacher' => 0, 'admin' => 0];
$statuses = $report['account_status_distribution'] ?? ['active' => 0, 'inactive' => 0];
$academic = $report['academic'] ?? [];
$quiz = $academic['quiz'] ?? ['graded' => 0, 'passed' => 0, 'pass_rate' => 0];
$submission = $academic['submission'] ?? ['graded' => 0, 'passed' => 0, 'pass_rate' => 0];
$attendance = $academic['attendance'] ?? ['present' => 0, 'absent' => 0, 'late' => 0, 'total' => 0, 'rate' => 0];
$courseAnalytics = $report['course_analytics'] ?? [];
$contentAnalytics = $report['content_analytics'] ?? [];
$students = $report['students'] ?? [];
$roleTotal = max(1, array_sum($roles));
$statusTotal = max(1, array_sum($statuses));
$growthText = $growth === null ? 'Chưa đủ dữ liệu' : (($growth > 0 ? '+' : '') . number_format($growth, 1) . '%');
$growthColor = $growth !== null && $growth < 0 ? '#dc2626' : '#059669';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
    <div>
        <p class="text-primary-custom text-uppercase fw-bold mb-1" style="font-size:.75rem;letter-spacing:.08em;">Phân tích chuyên sâu</p>
        <h1 class="fw-bolder mb-1" style="font-size:2rem;letter-spacing:-.04em;">Báo cáo & chỉ số</h1>
        <p class="text-outline mb-0">Theo dõi xu hướng tuyển sinh, chất lượng học tập và vận hành trung tâm.</p>
    </div>
    <a href="<?= url('admin/dashboard') ?>" class="btn btn-outline-secondary rounded-pill px-4 fw-bold">Về tổng quan</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="card-custom h-100 p-3"><p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Học viên</p><p class="fs-3 fw-bolder mb-0"><?= number_format((int)($overview['total_students'] ?? 0)) ?></p></div></div>
    <div class="col-6 col-lg-3"><div class="card-custom h-100 p-3"><p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Ghi danh</p><p class="fs-3 fw-bolder mb-0"><?= number_format((int)($overview['total_enrollments'] ?? 0)) ?></p></div></div>
    <div class="col-6 col-lg-3"><div class="card-custom h-100 p-3"><p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Tỷ lệ đạt</p><p class="fs-3 fw-bolder mb-0"><?= (int)($overview['pass_rate'] ?? 0) ?>%</p></div></div>
    <div class="col-6 col-lg-3"><div class="card-custom h-100 p-3"><p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Chuyên cần</p><p class="fs-3 fw-bolder mb-0"><?= (int)($overview['attendance_rate'] ?? 0) ?>%</p></div></div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-xl-8">
        <section class="card-custom h-100 p-4">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Tuyển sinh & xu hướng ghi danh</h2>
                    <p class="text-outline mb-0 small">Số lượt ghi danh theo tháng trong 6 tháng gần nhất.</p>
                </div>
                <div class="text-end"><strong style="color:<?= $growthColor ?>;"><?= $growthText ?></strong><p class="text-outline mb-0" style="font-size:.72rem;">so với tháng trước</p></div>
            </div>
            <div style="height:310px"><canvas id="enrollmentChart" aria-label="Biểu đồ xu hướng ghi danh"></canvas></div>
        </section>
    </div>
    <div class="col-12 col-xl-4">
        <section class="card-custom h-100 p-4">
            <h2 class="fs-5 fw-bolder mb-1">Cơ cấu tài khoản</h2>
            <p class="text-outline small mb-4">Vai trò và trạng thái hoạt động.</p>
            <?php foreach (['student' => 'Học viên', 'teacher' => 'Giáo viên', 'admin' => 'Quản trị viên'] as $key => $label): ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1"><span class="fw-bold small"><?= $label ?></span><span class="small"><?= (int)($roles[$key] ?? 0) ?></span></div>
                    <div class="progress" style="height:7px;background:var(--surface-container-high);"><div class="progress-bar" style="width:<?= round(((int)($roles[$key] ?? 0) / $roleTotal) * 100) ?>%;background:var(--primary);"></div></div>
                </div>
            <?php endforeach; ?>
            <div class="border-top pt-3 mt-4" style="border-color:var(--outline-variant)!important;">
                <div class="d-flex justify-content-between small mb-2"><span class="text-outline">Tài khoản hoạt động</span><strong><?= (int)($statuses['active'] ?? 0) ?>/<?= array_sum($statuses) ?></strong></div>
                <div class="progress" style="height:7px;background:var(--surface-container-high);"><div class="progress-bar" style="width:<?= round(((int)($statuses['active'] ?? 0) / $statusTotal) * 100) ?>%;background:#059669;"></div></div>
            </div>
        </section>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-xl-7">
        <section class="card-custom h-100 p-4">
            <div class="d-flex align-items-start justify-content-between gap-3 mb-4"><div><h2 class="fs-5 fw-bolder mb-1">Chất lượng học vụ & điểm danh</h2><p class="text-outline small mb-0">Kết quả đã chấm và dữ liệu chuyên cần.</p></div><span class="material-symbols-outlined text-primary-custom">school</span></div>
            <div class="row g-4">
                <div class="col-md-6">
                    <p class="fw-bold mb-2">Bài trắc nghiệm</p>
                    <div class="d-flex justify-content-between small mb-1"><span class="text-outline"><?= (int)$quiz['passed'] ?>/<?= (int)$quiz['graded'] ?> bài đạt</span><strong><?= (int)$quiz['pass_rate'] ?>%</strong></div>
                    <div class="progress mb-1" style="height:8px;background:var(--surface-container-high);"><div class="progress-bar" style="width:<?= (int)$quiz['pass_rate'] ?>%;background:var(--primary);"></div></div>
                    <small class="text-outline">Điểm từ 5.0 trở lên</small>
                </div>
                <div class="col-md-6">
                    <p class="fw-bold mb-2">Bài tập tự luận</p>
                    <div class="d-flex justify-content-between small mb-1"><span class="text-outline"><?= (int)$submission['passed'] ?>/<?= (int)$submission['graded'] ?> bài đạt</span><strong><?= (int)$submission['pass_rate'] ?>%</strong></div>
                    <div class="progress mb-1" style="height:8px;background:var(--surface-container-high);"><div class="progress-bar" style="width:<?= (int)$submission['pass_rate'] ?>%;background:#7c3aed;"></div></div>
                    <small class="text-outline">Điểm từ 5.0 trở lên</small>
                </div>
            </div>
            <div class="border-top mt-4 pt-4" style="border-color:var(--outline-variant)!important;">
                <div class="d-flex justify-content-between align-items-center mb-3"><span class="fw-bold">Tỷ lệ chuyên cần</span><strong style="color:#059669;"><?= (int)$attendance['rate'] ?>%</strong></div>
                <div class="row g-2 text-center">
                    <div class="col-4"><div class="rounded-3 p-2" style="background:rgba(5,150,105,.1);"><strong class="d-block" style="color:#059669;"><?= (int)$attendance['present'] ?></strong><small class="text-outline">Có mặt</small></div></div>
                    <div class="col-4"><div class="rounded-3 p-2" style="background:rgba(220,38,38,.1);"><strong class="d-block" style="color:#dc2626;"><?= (int)$attendance['absent'] ?></strong><small class="text-outline">Vắng</small></div></div>
                    <div class="col-4"><div class="rounded-3 p-2" style="background:rgba(217,119,6,.1);"><strong class="d-block" style="color:#d97706;"><?= (int)$attendance['late'] ?></strong><small class="text-outline">Muộn</small></div></div>
                </div>
            </div>
        </section>
    </div>
    <div class="col-12 col-xl-5">
        <section class="card-custom h-100 p-4">
            <h2 class="fs-5 fw-bolder mb-1">Cảnh báo & khuyến nghị</h2>
            <p class="text-outline small mb-4">Các điểm cần theo dõi từ dữ liệu hiện có.</p>
            <?php foreach (($academic['alerts'] ?? []) as $alert): ?>
                <?php $alertStyle = $alert['type'] === 'warning' ? ['#fff7ed', '#d97706', 'warning'] : ($alert['type'] === 'success' ? ['#ecfdf5', '#059669', 'check_circle'] : ['#eff6ff', '#2563eb', 'info']); ?>
                <div class="d-flex gap-3 p-3 rounded-3 mb-3" style="background:<?= $alertStyle[0] ?>;">
                    <span class="material-symbols-outlined" style="color:<?= $alertStyle[1] ?>;font-size:1.25rem;"><?= $alertStyle[2] ?></span>
                    <p class="mb-0 small" style="color:var(--on-surface-variant);"><?= e($alert['message']) ?></p>
                </div>
            <?php endforeach; ?>
        </section>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-xl-7">
        <section class="card-custom h-100 overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;"><div><h2 class="fs-5 fw-bolder mb-1">Khóa học & lớp học</h2><p class="text-outline small mb-0">Các khóa học có số học viên đang hoạt động cao nhất.</p></div><span class="badge rounded-pill" style="background:var(--primary-container);color:var(--on-primary-container);">TB <?= number_format((float)($courseAnalytics['average_students_per_class'] ?? 0), 1) ?> HV/lớp</span></div>
            <div class="table-responsive"><table class="table table-custom align-middle mb-0"><thead><tr><th class="px-4 py-3">Khóa học</th><th class="px-3 py-3">Giáo viên</th><th class="px-4 py-3 text-end">Học viên</th></tr></thead><tbody>
                <?php foreach (($courseAnalytics['top_courses'] ?? []) as $course): ?><tr><td class="px-4 py-3"><strong><?= e($course['name']) ?></strong><small class="d-block text-outline text-capitalize"><?= e($course['level']) ?></small></td><td class="px-3 py-3 text-outline"><?= e($course['teacher_name'] ?? 'Chưa phân công') ?></td><td class="px-4 py-3 text-end fw-bold"><?= (int)$course['student_count'] ?></td></tr><?php endforeach; ?>
                <?php if (empty($courseAnalytics['top_courses'])): ?><tr><td colspan="3" class="text-center text-outline py-4">Chưa có dữ liệu khóa học.</td></tr><?php endif; ?>
            </tbody></table></div>
        </section>
    </div>
    <div class="col-12 col-xl-5">
        <section class="card-custom h-100 p-4">
            <h2 class="fs-5 fw-bolder mb-1">Tin tức & tài liệu</h2>
            <p class="text-outline small mb-4">Phân bố nội dung theo trạng thái và loại tài liệu.</p>
            <div class="d-flex gap-3 mb-4"><div class="rounded-3 flex-grow-1 p-3" style="background:var(--surface-container);"><span class="text-outline small d-block">Tin đã xuất bản</span><strong class="fs-4"><?= (int)(($contentAnalytics['news_by_status'] ?? [])['published'] ?? 0) ?></strong></div><div class="rounded-3 flex-grow-1 p-3" style="background:var(--surface-container);"><span class="text-outline small d-block">Tin nháp</span><strong class="fs-4"><?= (int)(($contentAnalytics['news_by_status'] ?? [])['draft'] ?? 0) ?></strong></div></div>
            <?php foreach (($contentAnalytics['documents_by_category'] ?? []) as $document): ?><div class="d-flex justify-content-between align-items-center py-2 border-top" style="border-color:var(--outline-variant)!important;"><span class="text-capitalize"><?= e(str_replace('-', ' ', $document['category'])) ?></span><span class="badge rounded-pill" style="background:var(--primary-container);color:var(--on-primary-container);"><?= (int)$document['total'] ?></span></div><?php endforeach; ?>
            <?php if (empty($contentAnalytics['documents_by_category'])): ?><p class="text-outline small mb-0">Chưa có tài liệu để thống kê.</p><?php endif; ?>
        </section>
    </div>
</div>

<section class="card-custom overflow-hidden">
    <div class="p-4 border-bottom d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2" style="border-color:var(--outline-variant)!important;"><div><h2 class="fs-5 fw-bolder mb-1">Danh sách học viên</h2><p class="text-outline small mb-0">Thông tin chi tiết các tài khoản học viên đã đăng ký.</p></div><a class="text-decoration-none fw-bold text-primary-custom" href="<?= url('admin/users') ?>">Quản lý người dùng</a></div>
    <div class="table-responsive"><table class="table table-custom align-middle mb-0"><thead><tr><th class="px-4 py-3">Học viên</th><th class="px-3 py-3">Email</th><th class="px-3 py-3">Số điện thoại</th><th class="px-3 py-3">Trạng thái</th><th class="px-4 py-3 text-end">Ngày tạo</th></tr></thead><tbody>
        <?php foreach ($students as $student): ?><tr><td class="px-4 py-3"><div class="d-flex align-items-center gap-2"><?= renderAvatar($student['avatar'] ?? null, $student['full_name'], 34, '.7rem', '', 'student') ?><strong><?= e($student['full_name']) ?></strong></div></td><td class="px-3 py-3 text-outline"><?= e($student['email']) ?></td><td class="px-3 py-3 text-outline"><?= e($student['phone'] ?: '—') ?></td><td class="px-3 py-3"><span class="badge rounded-pill" style="background:<?= ($student['status'] ?? '') === 'active' ? '#dcfce7' : '#f1f5f9' ?>;color:<?= ($student['status'] ?? '') === 'active' ? '#15803d' : '#64748b' ?>;"><?= ($student['status'] ?? '') === 'active' ? 'Hoạt động' : 'Ngừng hoạt động' ?></span></td><td class="px-4 py-3 text-end text-outline"><?= !empty($student['created_at']) ? date('d/m/Y', strtotime($student['created_at'])) : '—' ?></td></tr><?php endforeach; ?>
        <?php if (!$students): ?><tr><td colspan="5" class="text-center text-outline py-4">Chưa có học viên để hiển thị.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('enrollmentChart');
    if (!canvas || typeof Chart === 'undefined') return;
    const trend = <?= json_encode($trend, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const styles = getComputedStyle(document.body);
    const primary = styles.getPropertyValue('--primary').trim() || '#16538e';
    new Chart(canvas, {
        data: {
            labels: trend.labels,
            datasets: [
                { type: 'bar', label: 'Lượt ghi danh', data: trend.values, backgroundColor: primary + 'B3', borderColor: primary, borderWidth: 1, borderRadius: 6, barPercentage: .6 },
                { type: 'line', label: 'Xu hướng', data: trend.values, borderColor: '#d97706', backgroundColor: '#d97706', borderWidth: 2.5, tension: .35, pointRadius: 3, pointHoverRadius: 5 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false }, plugins: { legend: { position: 'top' } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } }, x: { grid: { display: false } } } }
    });
});
</script>
