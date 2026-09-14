<?php
/**
 * Teacher - Chi tiết sổ điểm của lớp
 * @var array $class
 * @var array $students
 * @var int $gradedCount
 * @var int $passRate
 * @var int $alarmCount
 * @var float $alarmThreshold
 */
$class = $class ?? [];
$students = $students ?? [];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill" style="font-size: .85rem;">
            Lớp <?= e($class['name']) ?>
        </span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('teacher/grades/' . (int)$class['id'] . '/export') ?>" class="btn btn-sm btn-success rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 shadow-sm text-white" title="Tải bảng điểm Excel (CSV)">
            <span class="material-symbols-outlined fs-6">download</span>
            <span>Xuất Excel (CSV)</span>
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder" style="font-size:1.8rem;color:var(--primary);"><?= count($students) ?></div>
            <div class="text-outline" style="font-size:.75rem;font-weight:600;">Tổng học viên</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder" style="font-size:1.8rem;color:var(--secondary);"><?= $gradedCount ?></div>
            <div class="text-outline" style="font-size:.75rem;font-weight:600;">Đã có điểm</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder" style="font-size:1.8rem;color:<?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>;">
                <?= $passRate ?>%
            </div>
            <div class="text-outline" style="font-size:.75rem;font-weight:600;">Tỷ lệ đạt</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder" style="font-size:1.8rem;color:<?= $alarmCount > 0 ? 'var(--error)' : 'var(--outline)' ?>;">
                <?= $alarmCount ?>
            </div>
            <div class="text-outline" style="font-size:.75rem;font-weight:600;">Học viên báo động</div>
        </div>
    </div>
</div>

<?php if (empty($students)): ?>
<div class="card-custom text-center py-5">
    <span class="material-symbols-outlined mb-3" style="font-size:3.5rem;color:var(--outline-variant);">group_off</span>
    <p class="fw-bold mb-1">Lớp học chưa có học viên nào</p>
</div>
<?php else: ?>

<!-- Bảng xếp hạng và điểm số -->
<div class="card-custom p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-center">Xếp hạng</th>
                    <th class="px-3 py-3">Học viên</th>
                    <th class="px-3 py-3 text-center">Nghe (L)</th>
                    <th class="px-3 py-3 text-center">Đọc (R)</th>
                    <th class="px-3 py-3 text-center">Viết (W)</th>
                    <th class="px-3 py-3 text-center">Điểm Tổng hợp</th>
                    <th class="px-4 py-3 text-center">Tình trạng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $st): 
                    $avgTotal = $st['avg_total_score'];
                    $rank = $st['rank'];
                    $isAlarm = $avgTotal !== null && $avgTotal < $alarmThreshold;

                    $name   = $st['full_name'] ?? 'Học viên';
                    $words  = explode(' ', trim($name));
                    $init   = count($words) >= 2
                        ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
                        : mb_strtoupper(mb_substr($name,0,2));
                    $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                    $bg     = $colors[crc32($name) % count($colors)];
                ?>
                <tr style="<?= $isAlarm ? 'background-color: rgba(186,26,26,0.03);' : '' ?>">
                    <td class="px-4 py-3 text-center align-middle">
                        <?php if ($rank === 1): ?>
                            <span class="badge rounded-pill fw-bold" style="background:#FFD700;color:#B8860B;font-size:0.8rem;padding:5px 10px;">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">trophy</span> #1
                            </span>
                        <?php elseif ($rank === 2): ?>
                            <span class="badge rounded-pill fw-bold" style="background:#E0E0E0;color:#757575;font-size:0.8rem;padding:5px 10px;">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">military_tech</span> #2
                            </span>
                        <?php elseif ($rank === 3): ?>
                            <span class="badge rounded-pill fw-bold" style="background:#FFDAB9;color:#CD853F;font-size:0.8rem;padding:5px 10px;">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">military_tech</span> #3
                            </span>
                        <?php elseif ($rank !== '-'): ?>
                            <span class="fw-bold text-outline">#<?= $rank ?></span>
                        <?php else: ?>
                            <span class="text-outline">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 align-middle">
                        <div class="d-flex align-items-center gap-2">
                            <?= renderAvatar($st['avatar'] ?? null, $name, 36, '0.7rem', '', 'student') ?>
                            <div>
                                <div class="fw-bold" style="font-size:.9rem;"><?= e($name) ?></div>
                                <div class="text-outline" style="font-size:.75rem;"><?= e($st['email'] ?? '') ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-3 text-center align-middle">
                        <?php if ($st['avg_listening'] !== null): ?>
                            <span class="fw-semibold" style="font-size:0.9rem;"><?= number_format($st['avg_listening'], 1) ?></span>
                        <?php else: ?>
                            <span class="text-outline" style="font-size:0.85rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 text-center align-middle">
                        <?php if ($st['avg_reading'] !== null): ?>
                            <span class="fw-semibold" style="font-size:0.9rem;"><?= number_format($st['avg_reading'], 1) ?></span>
                        <?php else: ?>
                            <span class="text-outline" style="font-size:0.85rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 text-center align-middle">
                        <?php if ($st['avg_writing'] !== null): ?>
                            <span class="fw-semibold" style="font-size:0.9rem;"><?= number_format($st['avg_writing'], 1) ?></span>
                        <?php else: ?>
                            <span class="text-outline" style="font-size:0.85rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 text-center align-middle">
                        <?php if ($avgTotal !== null): ?>
                            <span class="fw-bolder" style="font-size:1.15rem;color:<?= $isAlarm ? 'var(--error)' : 'var(--primary)' ?>;">
                                <?= number_format($avgTotal, 1) ?>
                            </span>
                        <?php else: ?>
                            <span class="text-outline">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-center align-middle">
                        <?php if ($avgTotal === null): ?>
                            <span class="badge rounded-pill fw-bold" style="background:var(--surface-container-high);color:var(--outline);font-size:0.75rem;">
                                Chưa có điểm
                            </span>
                        <?php elseif ($isAlarm): ?>
                            <span class="badge rounded-pill fw-bold" style="background:rgba(186,26,26,0.1);color:var(--error);font-size:0.75rem;">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">warning</span> Báo động
                            </span>
                        <?php elseif ($avgTotal >= 8.0): ?>
                            <span class="badge rounded-pill fw-bold" style="background:rgba(60,105,52,0.1);color:var(--secondary);font-size:0.75rem;">
                                Tốt
                            </span>
                        <?php else: ?>
                            <span class="badge rounded-pill fw-bold" style="background:rgba(155,211,44,0.2);color:var(--primary);font-size:0.75rem;">
                                Khá
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php endif; ?>
