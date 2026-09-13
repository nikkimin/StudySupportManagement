<?php
/**
 * Teacher - Sổ điểm kết quả bài làm của học sinh
 * @var array $quiz
 * @var string $className
 * @var array $students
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
$passScore = (float)$quiz['pass_score'];
$maxAttempts = (int)($quiz['max_attempts'] ?? 1);
?>

<!-- Header -->
<div class="card-custom mb-4 shadow-sm p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-1 rounded-pill mb-1">
                Lớp học: <?= e($className) ?>
            </span>
            <div class="fw-bold text-dark fs-5 mt-1">
                <?= e($quiz['title']) ?>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}") ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="font-size:0.85rem;">
                <span class="material-symbols-outlined fs-5">visibility</span> Xem chi tiết đề
            </a>
        </div>
    </div>

    <!-- Thống kê tổng quan -->
    <div class="row g-3">
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center bg-light border border-light">
                <div class="fw-bolder text-primary fs-4"><?= $totalStudents ?></div>
                <div class="text-outline text-secondary small" style="font-size:.72rem;font-weight:600;">Tổng học sinh</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:rgba(46,125,50,0.06); border: 1px solid rgba(46,125,50,0.1);">
                <div class="fw-bolder text-success fs-4"><?= $doneCount ?></div>
                <div class="text-outline text-secondary small" style="font-size:.72rem;font-weight:600;">Đã nộp bài</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:rgba(198,40,40,0.05); border: 1px solid rgba(198,40,40,0.1);">
                <div class="fw-bolder text-danger fs-4"><?= $notDone ?></div>
                <div class="text-outline text-secondary small" style="font-size:.72rem;font-weight:600;">Chưa nộp bài</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:rgba(244,152,25,0.06); border: 1px solid rgba(244,152,25,0.1);">
                <div class="fw-bolder text-warning fs-4"><?= $avgScore ?></div>
                <div class="text-outline text-secondary small" style="font-size:.72rem;font-weight:600;">Điểm trung bình</div>
            </div>
        </div>
    </div>
</div>

<!-- Bảng kết quả -->
<div class="card card-body border-0 shadow-sm rounded-4 p-0 overflow-hidden mb-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3" style="width: 5%">STT</th>
                    <th class="px-3 py-3" style="width: 30%">Học viên</th>
                    <th class="px-3 py-3 text-center">Trạng thái</th>
                    <th class="px-3 py-3 text-center">Số lượt làm</th>
                    <th class="px-3 py-3 text-center">Điểm cao nhất</th>
                    <th class="px-3 py-3 text-center">Đánh giá</th>
                    <th class="px-3 py-3">Lần nộp gần nhất</th>
                    <th class="px-3 py-3 text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <span class="material-symbols-outlined fs-1 mb-2 d-block">group_off</span>
                            Chưa có học viên nào trong lớp này.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($students as $idx => $s): 
                        $done = $s['attempt_count'] > 0;
                        $passed = $s['best_score'] !== null && (float)$s['best_score'] >= $passScore;
                        $lastAttempt = $done ? $s['attempts'][0] : null;
                    ?>
                    <tr>
                        <td class="px-4 py-3 text-secondary fw-semibold"><?= $idx + 1 ?></td>
                        <td class="px-3 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($s['avatar'])): ?>
                                    <img src="<?= url($s['avatar']) ?>" alt="Avatar" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;">
                                <?php else: 
                                    $name = $s['full_name'] ?? 'Học viên';
                                    $words = explode(' ', trim($name));
                                    $initial = count($words) >= 2
                                        ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
                                        : mb_strtoupper(mb_substr($name,0,2));
                                    $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                                    $bg = $colors[crc32($name) % count($colors)];
                                ?>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width:36px;height:36px;background:<?= $bg ?>;font-size:.75rem;">
                                        <?= $initial ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="fw-bold text-dark"><?= e($s['full_name']) ?></div>
                                    <div class="text-muted small" style="font-size:0.75rem;"><?= e($s['email']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <?php if ($done): ?>
                                <span class="badge bg-success-container text-success px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;">
                                    ✓ Đã nộp bài
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger-container text-danger px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;">
                                    ✗ Chưa nộp
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3 text-center fw-semibold">
                            <?= $s['attempt_count'] ?> / <?= $maxAttempts === 0 ? 'Tự do' : ($maxAttempts + (int)($s['extra_attempts'] ?? 0)) ?>
                            <?php if (!empty($s['extra_attempts'])): ?>
                                <div class="text-success" style="font-size:0.7rem;font-weight:700;">+<?= (int)$s['extra_attempts'] ?> được cấp</div>
                            <?php endif; ?>
                            <?php if (!empty($s['practice_count'])): ?>
                                <div class="text-warning" style="font-size:0.7rem;font-weight:700;"><?= (int)$s['practice_count'] ?> lượt luyện tập</div>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <?php if ($s['best_score'] !== null): ?>
                                <span class="fw-bold fs-6 <?= $passed ? 'text-success' : 'text-danger' ?>">
                                    <?= $s['best_score'] ?>
                                </span>
                                <span class="text-secondary small">/10</span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <?php if ($done): ?>
                                <?php if ($s['best_score'] === null): ?>
                                    <span class="badge bg-warning-container text-warning px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;">Chờ chấm</span>
                                <?php elseif ($passed): ?>
                                    <span class="badge bg-success-container text-success px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;">Đạt</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-container text-danger px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;">Chưa đạt</span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3 text-secondary small">
                            <?= $lastAttempt && $lastAttempt['submitted_at'] ? date('d/m/Y H:i', strtotime($lastAttempt['submitted_at'])) : '—' ?>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                            <?php if ($done): ?>
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        Xem bài làm
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                        <?php foreach ($s['attempts'] as $ai => $att): ?>
                                            <li>
                                                <a class="dropdown-item rounded-3 d-flex justify-content-between align-items-center gap-3 py-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/review/{$att['id']}") ?>">
                                                    <span><?= !empty($att['is_practice']) ? '🔁 Luyện tập' : 'Lượt ' . ($s['attempt_count'] - $ai) ?></span>
                                                    <span class="fw-bold font-monospace text-primary">
                                                        <?= $att['score'] !== null ? $att['score'] . '/10' : 'Chờ chấm ✍️' ?>
                                                    </span>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                            <?php if (currentRole() !== ROLE_MANAGER): ?>
                                <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}/grant-attempt") ?>" class="form-grant-attempt" data-name="<?= e($s['full_name']) ?>">
                                    <?= csrfField() ?>
                                    <input type="hidden" name="student_id" value="<?= (int)$s['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;padding:0;" title="Cấp thêm 1 lượt làm bài">
                                        <span class="material-symbols-outlined" style="font-size:1.1rem;">add_task</span>
                                    </button>
                                </form>
                            <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.form-grant-attempt').forEach(f => {
        f.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!confirm(`Cấp thêm 1 lượt làm bài cho "${this.dataset.name}"?\nHọc viên sẽ có thêm 1 lượt làm bài chính thức (tính điểm) cho bài kiểm tra này.`)) return;
            this.submit();
        });
    });
});
</script>