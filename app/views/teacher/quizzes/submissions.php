<?php
/**
 * Teacher - Xem kết quả bài làm của học sinh
 * Hiển thị: ai đã làm, ai chưa, điểm số, link xem chi tiết
 */
$totalStudents = count($students);
$doneCount = 0;
$totalScore = 0;
$scoreCount = 0;
foreach ($students as $s) {
    if ($s['attempt_count'] > 0) {
        $doneCount++;
        if ($s['best_score'] !== null) {
            $totalScore += (float)$s['best_score'];
            $scoreCount++;
        }
    }
}
$avgScore = $scoreCount > 0 ? round($totalScore / $scoreCount, 1) : 0;
$notDone = $totalStudents - $doneCount;
$passScore = (float) $quiz['pass_score'];
?>



<!-- Header -->
<div class="card-custom mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="text-outline fw-medium" style="font-size:.85rem;">
                <span class="material-symbols-outlined fs-6 align-middle">school</span> <?= e($className) ?>
            </span>
            <h2 class="fw-bolder mb-0 mt-1" style="font-size:1.6rem;letter-spacing:-.5px;">
                <span class="material-symbols-outlined fs-4 text-primary-custom align-middle me-1">assignment_turned_in</span>
                Kết quả: <?= e($quiz['title']) ?>
            </h2>
        </div>
        <div class="flex-shrink-0">
            <button class="btn btn-toggle-columns rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1"
                    type="button" id="toggleAllColumnsBtn"
                    style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                <span class="material-symbols-outlined" style="font-size:1rem;">view_column</span>
                Hiển thị tất cả cột
            </button>
        </div>
    </div>

    <!-- Thống kê tổng quan -->
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:1.4rem;color:var(--primary);"><?= $totalStudents ?></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Tổng học sinh</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:rgba(60,105,52,.08);">
                <div class="fw-bolder" style="font-size:1.4rem;color:var(--secondary);"><?= $doneCount ?></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Đã làm</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:rgba(186,26,26,.06);">
                <div class="fw-bolder" style="font-size:1.4rem;color:var(--error);"><?= $notDone ?></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Chưa làm</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:rgba(113,92,0,.06);">
                <div class="fw-bolder" style="font-size:1.4rem;color:var(--tertiary);"><?= $avgScore ?></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Điểm TB</div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng danh sách chi tiết -->
<div class="card-custom p-0 overflow-hidden">
    <table class="table table-custom mb-0">
        <thead>
            <tr>
                <th class="px-4 py-3" style="width:40px;">#</th>
                <th class="px-3 py-3">Học sinh</th>
                <th class="px-3 py-3 text-center">Trạng thái</th>
                <th class="column-extra px-3 py-3 text-center">Số lần làm</th>
                <th class="px-3 py-3 text-center">Điểm cao nhất</th>
                <th class="px-3 py-3 text-center">Kết quả</th>
                <th class="column-extra px-3 py-3">Lần làm gần nhất</th>
                <th class="px-3 py-3 text-center">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($students as $i => $s):
                $done = $s['attempt_count'] > 0;
                $passed = $s['best_score'] !== null && (float)$s['best_score'] >= $passScore;
                $lastAttempt = $done ? $s['attempts'][0] : null;
            ?>
            <tr>
                <td class="px-4 py-3 fw-bold text-outline"><?= $i + 1 ?></td>
                <td class="px-3 py-3">
                    <div class="d-flex align-items-center gap-3">
                        <?php
                        $name = $s['full_name'] ?? 'Học viên';
                        $words = explode(' ', trim($name));
                        $initial = count($words) >= 2
                            ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
                            : mb_strtoupper(mb_substr($name,0,2));
                        $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                        $bg = $colors[crc32($name) % count($colors)];
                        ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0" style="width:36px;height:36px;background:<?= $bg ?>;font-size:.7rem;">
                            <?= $initial ?>
                        </div>
                        <div>
                            <div class="fw-bold" style="font-size:.9rem;"><?= e($name) ?></div>
                            <div class="text-outline" style="font-size:.72rem;"><?= e($s['email'] ?? '') ?></div>
                        </div>
                    </div>
                </td>
                <td class="px-3 py-3 text-center">
                    <span class="badge rounded-pill px-2 py-1" style="font-size:.65rem;font-weight:700;background:<?= $done ? 'rgba(60,105,52,.1)' : 'rgba(186,26,26,.08)' ?>;color:<?= $done ? 'var(--secondary)' : 'var(--error)' ?>;">
                        <?= $done ? '✓ Đã làm' : '✗ Chưa làm' ?>
                    </span>
                </td>
                <td class="column-extra px-3 py-3 text-center fw-bold"><?= $s['attempt_count'] ?>/<?= (int)$quiz['max_attempts'] ?></td>
                <td class="px-3 py-3 text-center">
                    <?php if ($s['best_score'] !== null): ?>
                        <span class="fw-bolder" style="font-size:1.15rem;color:<?= $passed ? 'var(--secondary)' : 'var(--error)' ?>;">
                            <?= $s['best_score'] ?>
                        </span>
                        <span class="text-outline" style="font-size:.7rem;">/10</span>
                    <?php else: ?>
                        <span class="text-outline">--</span>
                    <?php endif; ?>
                </td>
                <td class="px-3 py-3 text-center">
                    <?php if ($done): ?>
                        <span class="badge rounded-pill px-2 py-1" style="font-size:.65rem;font-weight:700;background:<?= $passed ? 'rgba(60,105,52,.1)' : 'rgba(186,26,26,.08)' ?>;color:<?= $passed ? 'var(--secondary)' : 'var(--error)' ?>;">
                            <?= $passed ? 'Đạt' : 'Chưa đạt' ?>
                        </span>
                    <?php else: ?>
                        <span class="text-outline" style="font-size:.8rem;">--</span>
                    <?php endif; ?>
                </td>
                <td class="column-extra px-3 py-3" style="font-size:.82rem;color:var(--outline);">
                    <?= $lastAttempt && $lastAttempt['submitted_at'] ? date('d/m/Y H:i', strtotime($lastAttempt['submitted_at'])) : '--' ?>
                </td>
                <td class="px-3 py-3 text-center">
                    <?php if ($done): ?>
                        <div class="dropdown">
                            <button class="btn btn-sm rounded-pill px-3 fw-bold dropdown-toggle" style="background:rgba(26,52,100,.08);color:var(--primary);font-size:.78rem;" data-bs-toggle="dropdown">
                                Xem bài
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm rounded-3" style="font-size:.85rem;">
                                <?php foreach ($s['attempts'] as $ai => $att): ?>
                                <li>
                                    <a class="dropdown-item d-flex justify-content-between align-items-center gap-3 py-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/review/{$att['id']}") ?>">
                                        <span>Lần <?= $ai + 1 ?></span>
                                        <span class="fw-bold" style="color:<?= $att['score'] !== null && (float)$att['score'] >= $passScore ? 'var(--secondary)' : 'var(--error)' ?>;">
                                            <?= $att['score'] !== null ? $att['score'] . '/10' : 'Đang làm' ?>
                                        </span>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php else: ?>
                        <span class="text-outline" style="font-size:.8rem;">--</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if ($totalStudents === 0): ?>
<div class="text-center py-5 mt-3">
    <span class="material-symbols-outlined mb-2" style="font-size:3rem;color:var(--outline-variant);">group_off</span>
    <p class="text-outline fw-medium">Chưa có học sinh nào đăng ký trong lớp này.</p>
</div>
<?php endif; ?>
