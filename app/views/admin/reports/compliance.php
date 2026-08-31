<?php
/** @var array $notRecorded */
/** @var array $lateRecorded */
/** @var array $absenceStats */
/** @var array $contentGaps */
/** @var array $filters */
$notRecorded  = $notRecorded ?? [];
$lateRecorded = $lateRecorded ?? [];
$absenceStats = $absenceStats ?? [];
$contentGaps  = $contentGaps ?? [];
$filters      = $filters ?? ['date_preset' => 'month', 'start_date' => '', 'end_date' => ''];
$preset       = $filters['date_preset'] ?? 'month';

$totalAlerts = count($notRecorded) + count($lateRecorded);
$worstAbsence = $absenceStats[0] ?? null;
?>

<!-- KPI tổng quan -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Chưa điểm danh</p>
            <p class="fs-3 fw-bolder mb-0 text-danger"><?= count($notRecorded) ?></p>
            <p class="text-outline small mb-0">buổi đã tới ngày dạy</p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Điểm danh trễ &gt;24h</p>
            <p class="fs-3 fw-bolder mb-0 text-warning"><?= count($lateRecorded) ?></p>
            <p class="text-outline small mb-0">buổi ghi nhận muộn</p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Lớp vắng nhiều nhất</p>
            <p class="fs-5 fw-bolder mb-0 text-primary-custom">
                <?= $worstAbsence ? e($worstAbsence['absent_rate']) . '%' : '—' ?>
            </p>
            <p class="text-outline small mb-0 text-truncate"><?= $worstAbsence ? e($worstAbsence['class_name']) : 'Chưa có dữ liệu' ?></p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 p-3 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.7rem;">Chưa soạn giáo án</p>
            <p class="fs-3 fw-bolder mb-0 text-danger"><?= count($contentGaps) ?></p>
            <p class="text-outline small mb-0">buổi trong 7 ngày tới</p>
        </div>
    </div>
</div>

<!-- ============================================================ -->
<!-- 1. GIÁM SÁT ĐIỂM DANH -->
<!-- ============================================================ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-primary-custom">fact_check</span>
        <h5 class="fw-bold mb-0">Giám sát điểm danh (Attendance Compliance)</h5>
    </div>
    <p class="text-outline small mb-4">
        Buổi học đã tới ngày dạy nhưng <strong>chưa điểm danh</strong>, hoặc thời điểm lưu điểm danh
        (<code>recorded_at</code>) <strong>trễ hơn 24 giờ</strong> so với giờ kết thúc buổi học dự kiến.
    </p>

    <?php if ($totalAlerts === 0): ?>
        <div class="text-center text-outline py-4">
            <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem; opacity:.4;">task_alt</span>
            Không có buổi học nào vi phạm quy định điểm danh.
        </div>
    <?php else: ?>

    <!-- Tab chuyển giữa 2 danh sách -->
    <ul class="nav nav-pills mb-3" id="complianceTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabNotRecorded" type="button">
                Chưa điểm danh <span class="badge bg-danger ms-1"><?= count($notRecorded) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabLate" type="button">
                Điểm danh trễ <span class="badge bg-warning text-dark ms-1"><?= count($lateRecorded) ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Chưa điểm danh -->
        <div class="tab-pane fade show active" id="tabNotRecorded">
            <?php if (empty($notRecorded)): ?>
                <p class="text-outline small text-center py-3 mb-0">Không có buổi nào chưa điểm danh.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-outline text-uppercase" style="font-size:.72rem;">
                            <th>Buổi học</th>
                            <th>Lớp</th>
                            <th>Giáo viên</th>
                            <th>Ngày dạy</th>
                            <th>Số ngày trễ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($notRecorded as $row):
                            $daysOverdue = (int) floor((strtotime('today') - strtotime($row['lesson_date'])) / 86400);
                        ?>
                        <tr>
                            <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                            <td><?= e($row['class_name']) ?></td>
                            <td><?= e($row['teacher_name'] ?? '—') ?></td>
                            <td><?= formatDate($row['lesson_date']) ?></td>
                            <td><span class="badge bg-danger-subtle text-danger fw-bold"><?= $daysOverdue ?> ngày</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>

        <!-- Điểm danh trễ -->
        <div class="tab-pane fade" id="tabLate">
            <?php if (empty($lateRecorded)): ?>
                <p class="text-outline small text-center py-3 mb-0">Không có buổi nào điểm danh trễ.</p>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-outline text-uppercase" style="font-size:.72rem;">
                            <th>Buổi học</th>
                            <th>Lớp</th>
                            <th>Giáo viên</th>
                            <th>Ngày dạy</th>
                            <th>Ghi nhận lúc</th>
                            <th>Trễ</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lateRecorded as $row): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                            <td><?= e($row['class_name']) ?></td>
                            <td><?= e($row['teacher_name'] ?? '—') ?></td>
                            <td><?= formatDate($row['lesson_date']) ?></td>
                            <td><?= formatDateTime($row['last_recorded_at']) ?></td>
                            <td><span class="badge bg-warning-subtle text-warning-emphasis fw-bold"><?= (int) $row['hours_late'] ?>h</span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<!-- ============================================================ -->
<!-- 2. THỐNG KÊ CHUYÊN CẦN -->
<!-- ============================================================ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom">groups</span>
            <h5 class="fw-bold mb-0">Thống kê chuyên cần theo lớp/giáo viên</h5>
        </div>

        <form method="GET" action="<?= url('admin/reports/compliance') ?>" class="d-flex align-items-center gap-2">
            <select name="date_preset" id="absenceDatePreset" class="form-select form-select-sm rounded-pill px-3" onchange="toggleAbsenceCustomDates(this.value)">
                <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này</option>
                <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Tự chọn</option>
            </select>
            <div id="absenceCustomDates" class="d-flex align-items-center gap-2 <?= $preset === 'custom' ? '' : 'd-none' ?>">
                <input type="date" name="start_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['start_date'] ?? '') ?>">
                <span class="text-outline small">đến</span>
                <input type="date" name="end_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['end_date'] ?? '') ?>">
            </div>
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold">Lọc</button>
        </form>
    </div>

    <?php if (empty($absenceStats)): ?>
        <p class="text-outline small text-center py-3 mb-0">Chưa có dữ liệu điểm danh trong khoảng thời gian này.</p>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-outline text-uppercase" style="font-size:.72rem;">
                    <th>Lớp</th>
                    <th>Giáo viên</th>
                    <th class="text-center">Có mặt</th>
                    <th class="text-center">Muộn</th>
                    <th class="text-center">Vắng</th>
                    <th>Tỷ lệ vắng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($absenceStats as $s):
                    $rate = (float) $s['absent_rate'];
                    $barColor = $rate >= 25 ? '#dc2626' : ($rate >= 10 ? '#d97706' : '#059669');
                ?>
                <tr>
                    <td class="fw-semibold"><?= e($s['class_name']) ?></td>
                    <td><?= e($s['teacher_name'] ?? '—') ?></td>
                    <td class="text-center"><?= (int) $s['present_count'] ?></td>
                    <td class="text-center"><?= (int) $s['late_count'] ?></td>
                    <td class="text-center fw-bold" style="color:<?= $barColor ?>;"><?= (int) $s['absent_count'] ?></td>
                    <td style="min-width:160px;">
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:8px; border-radius:8px;">
                                <div class="progress-bar" style="width:<?= min(100, $rate) ?>%; background-color:<?= $barColor ?>;"></div>
                            </div>
                            <span class="fw-bold small" style="color:<?= $barColor ?>; min-width:42px;"><?= $rate ?>%</span>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- ============================================================ -->
<!-- 3. CẢNH BÁO GIÁO ÁN -->
<!-- ============================================================ -->
<div class="card-custom p-4 border-0 shadow-sm rounded-4 mb-3" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="material-symbols-outlined text-primary-custom">warning</span>
        <h5 class="fw-bold mb-0">Cảnh báo giáo án chưa cập nhật</h5>
    </div>
    <p class="text-outline small mb-4">
        Buổi học trong <strong>7 ngày tới</strong> mà giáo viên chưa soạn nội dung bài giảng (content) và
        chưa gắn video/tài liệu (video_url).
    </p>

    <?php if (empty($contentGaps)): ?>
        <div class="text-center text-outline py-4">
            <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem; opacity:.4;">task_alt</span>
            Tất cả giáo viên đã chuẩn bị đầy đủ giáo án cho các buổi học sắp tới.
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr class="text-outline text-uppercase" style="font-size:.72rem;">
                    <th>Buổi học</th>
                    <th>Lớp</th>
                    <th>Giáo viên</th>
                    <th>Ngày dạy</th>
                    <th>Còn lại</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contentGaps as $row):
                    $daysUntil = (int) $row['days_until'];
                    $urgencyClass = $daysUntil <= 1 ? 'bg-danger-subtle text-danger' : ($daysUntil <= 3 ? 'bg-warning-subtle text-warning-emphasis' : 'bg-secondary-subtle text-secondary');
                    $urgencyText  = $daysUntil < 0 ? abs($daysUntil) . ' ngày đã qua' : ($daysUntil === 0 ? 'Hôm nay' : $daysUntil . ' ngày nữa');
                ?>
                <tr>
                    <td class="fw-semibold"><?= e($row['lesson_title']) ?></td>
                    <td><?= e($row['class_name']) ?></td>
                    <td><?= e($row['teacher_name'] ?? '—') ?></td>
                    <td><?= formatDate($row['lesson_date']) ?></td>
                    <td><span class="badge <?= $urgencyClass ?> fw-bold"><?= $urgencyText ?></span></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<script>
function toggleAbsenceCustomDates(value) {
    document.getElementById('absenceCustomDates').classList.toggle('d-none', value !== 'custom');
}
</script>
