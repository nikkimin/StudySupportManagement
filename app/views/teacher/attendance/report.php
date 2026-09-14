<?php
/**
 * Teacher - Báo cáo chuyên cần lớp học
 * @var array  $class
 * @var array  $lessons
 * @var array  $summary
 * @var array  $matrix        [student_id][lesson_id] = status
 * @var int    $recordedCount
 * @var int    $atRiskCount
 */
$lessons       ??= [];
$summary       ??= [];
$matrix        ??= [];
$recordedCount ??= 0;
$atRiskCount   ??= 0;

$totalLessons  = count($lessons);
$totalStudents = count($summary);
$avgPct = $totalStudents > 0
    ? round(array_sum(array_column($summary, 'attendance_pct')) / $totalStudents)
    : 0;
?>

<style>
.att-badge-dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 2px;
    margin-right: 4px;
    vertical-align: middle;
}
.att-cell-present {
    background: #C8E6C9;
    color: #1B5E20;
}
.att-cell-late {
    background: #FFECB3;
    color: #E65100;
}
.att-cell-absent {
    background: #FFCDD2;
    color: #B71C1C;
}
.att-cell-none {
    background: var(--surface-container-low);
    color: var(--outline);
}
[data-theme="dark"] .att-cell-present {
    background: rgba(46, 125, 50, 0.28) !important;
    color: #81C784 !important;
}
[data-theme="dark"] .att-cell-late {
    background: rgba(230, 81, 0, 0.28) !important;
    color: #FFB74D !important;
}
[data-theme="dark"] .att-cell-absent {
    background: rgba(198, 40, 40, 0.28) !important;
    color: #E57373 !important;
}
[data-theme="dark"] .att-cell-none {
    background: var(--surface-container) !important;
    color: var(--outline-variant) !important;
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill" style="font-size: .85rem;">
            <?= (strpos(mb_strtolower($class['name']), 'lớp') === 0 ? '' : 'Lớp ') . e($class['name']) ?>
        </span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('teacher/attendance/' . (int)$class['id'] . '/export') ?>" class="btn btn-sm btn-success rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 shadow-sm text-white" title="Tải báo cáo chuyên cần Excel (CSV)">
            <span class="material-symbols-outlined fs-6">download</span>
            <span>Xuất Excel (CSV)</span>
        </a>
    </div>
</div>

<!-- Thống kê tổng quan -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder mb-1" style="font-size:2rem;color:var(--primary);"><?= $totalLessons ?></div>
            <div class="text-outline fw-medium" style="font-size:.75rem;">Tổng buổi học</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder mb-1" style="font-size:2rem;color:#2E7D32;"><?= $recordedCount ?></div>
            <div class="text-outline fw-medium" style="font-size:.75rem;">Đã điểm danh</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder mb-1" style="font-size:2rem;color:<?= $avgPct >= 80 ? '#2E7D32' : ($avgPct >= 60 ? '#E65100' : '#C62828') ?>;">
                <?= $avgPct ?>%
            </div>
            <div class="text-outline fw-medium" style="font-size:.75rem;">Chuyên cần trung bình</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder mb-1" style="font-size:2rem;color:<?= $atRiskCount > 0 ? '#C62828' : '#2E7D32' ?>;">
                <?= $atRiskCount ?>
            </div>
            <div class="text-outline fw-medium" style="font-size:.75rem;">Học viên dưới 80%</div>
        </div>
    </div>
</div>

<?php if (empty($summary)): ?>
<div class="card-custom text-center py-5 text-outline">
    <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem;">group_off</span>
    Lớp chưa có học viên hoặc chưa có dữ liệu điểm danh.
</div>
<?php else: ?>

<!-- Bảng chuyên cần từng học sinh -->
<div class="card-custom mb-4 p-0 overflow-hidden">
    <div class="px-4 py-3 border-bottom" style="background:var(--surface-container);border-color:var(--outline-variant)!important;">
        <h6 class="fw-bolder mb-0 d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom" style="font-size:1.1rem;">bar_chart</span>
            Tổng hợp chuyên cần từng học viên
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead style="background:var(--surface-container);">
                <tr>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:.7rem;letter-spacing:1px;">#</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:.7rem;letter-spacing:1px;">Học viên</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:.7rem;letter-spacing:1px;">Có mặt</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:.7rem;letter-spacing:1px;">Vắng</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:.7rem;letter-spacing:1px;">Muộn</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:.7rem;letter-spacing:1px;min-width:140px;">Chuyên cần</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:.7rem;letter-spacing:1px;">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($summary as $i => $s):
                $pct     = (int) ($s['attendance_pct'] ?? 0);
                $present = (int) ($s['present_count']  ?? 0);
                $absent  = (int) ($s['absent_count']   ?? 0);
                $late    = (int) ($s['late_count']      ?? 0);
                $isRisk  = $pct < 80;
                $barColor = $pct >= 80 ? '#2E7D32' : ($pct >= 60 ? '#E65100' : '#C62828');
                $avatarColors = ['#4CAF50','#2196F3','#FF9800','#9C27B0','#F44336'];
                $bg = $avatarColors[crc32($s['full_name']) % count($avatarColors)];
            ?>
            <tr style="border-color:var(--outline-variant);<?= $isRisk ? 'background:rgba(198,40,40,.03);' : '' ?>">
                <td class="px-4 py-3 text-outline fw-bold" style="font-size:.82rem;"><?= $i + 1 ?></td>
                <td class="px-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <?= renderAvatar($s['avatar'] ?? null, $s['full_name'], 32, '0.75rem', '', 'student') ?>
                        <span class="fw-bold" style="font-size:.88rem;"><?= e($s['full_name']) ?></span>
                    </div>
                </td>
                <td class="px-4 py-3 text-center fw-bolder" style="color:#2E7D32;font-size:.9rem;"><?= $present ?></td>
                <td class="px-4 py-3 text-center fw-bolder" style="color:#C62828;font-size:.9rem;"><?= $absent ?></td>
                <td class="px-4 py-3 text-center fw-bolder" style="color:#E65100;font-size:.9rem;"><?= $late ?></td>
                <td class="px-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="flex-grow-1 rounded-pill overflow-hidden" style="height:6px;background:var(--surface-container);">
                            <div style="width:<?= $pct ?>%;height:100%;background:<?= $barColor ?>;border-radius:999px;transition:width .4s;"></div>
                        </div>
                        <span class="fw-bolder" style="font-size:.82rem;color:<?= $barColor ?>;min-width:36px;"><?= $pct ?>%</span>
                    </div>
                </td>
                <td class="px-4 py-3 text-center">
                    <?php if ($isRisk): ?>
                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background:rgba(198,40,40,.12);color:#C62828;font-size:.7rem;">
                        <span class="material-symbols-outlined align-middle" style="font-size:.75rem;">warning</span> Rủi ro
                    </span>
                    <?php else: ?>
                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background:rgba(46,125,50,.12);color:#2E7D32;font-size:.7rem;">
                        <span class="material-symbols-outlined align-middle" style="font-size:.75rem;">check_circle</span> Đạt
                    </span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if (!empty($lessons) && $recordedCount > 0): ?>
<!-- Ma trận điểm danh -->
<div class="card-custom p-0 overflow-hidden">
    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="background:rgba(242,245,227,.4);">
        <h6 class="fw-bolder mb-0 d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom" style="font-size:1.1rem;">grid_on</span>
            Ma trận điểm danh
        </h6>
        <div class="d-flex gap-3" style="font-size:.72rem;font-weight:700;">
            <span><span class="att-badge-dot att-cell-present"></span>Có mặt</span>
            <span><span class="att-badge-dot att-cell-late"></span>Muộn</span>
            <span><span class="att-badge-dot att-cell-absent"></span>Vắng</span>
            <span><span class="att-badge-dot att-cell-none"></span>Chưa ghi</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 table-bordered" style="border-color:var(--outline-variant)!important;">
            <thead style="background:rgba(242,245,227,.5);">
                <tr>
                    <th class="px-3 py-2 fw-bolder text-outline" style="font-size:.7rem;min-width:160px;">Học viên</th>
                    <?php foreach ($lessons as $li => $l): ?>
                    <th class="py-2 text-center fw-bolder text-outline" style="font-size:.68rem;min-width:44px;max-width:44px;"
                        title="<?= e($l['title']) ?><?= !empty($l['lesson_date']) ? ' (' . date('d/m', strtotime($l['lesson_date'])) . ')' : '' ?>">
                        B<?= ($l['order_num'] ?? $li + 1) ?>
                    </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($summary as $s):
                $sid = (int) $s['student_id'];
            ?>
            <tr style="border-color:var(--outline-variant);">
                <td class="px-3 py-2 fw-bold" style="font-size:.82rem;"><?= e($s['full_name']) ?></td>
                <?php foreach ($lessons as $l):
                    $lid    = (int) $l['id'];
                    $status = $matrix[$sid][$lid] ?? null;
                    [$cell, $cellClass, $title] = match($status) {
                        'present' => ['P', 'att-cell-present', 'Có mặt'],
                        'late'    => ['M', 'att-cell-late', 'Muộn'],
                        'absent'  => ['V', 'att-cell-absent', 'Vắng'],
                        default   => ['—', 'att-cell-none', 'Chưa ghi'],
                    };
                ?>
                <td class="text-center py-2 <?= $cellClass ?>" style="font-size:.7rem;font-weight:800;" title="<?= $title ?>">
                    <?= $cell ?>
                </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php endif; ?>
