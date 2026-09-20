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
$baseRole = in_array(currentRole(), ['admin', 'manager'], true) ? currentRole() : 'teacher';
$appealsMap = $appealsMap ?? [];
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
        <div class="d-flex gap-2 flex-wrap">
            <button type="button" onclick="exportGradesToCSV()" class="btn btn-success rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="font-size:0.85rem;" title="Tải về file Excel / CSV danh sách điểm của lớp">
                <span class="material-symbols-outlined fs-5">download</span> Xuất bảng điểm (CSV)
            </button>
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

<style>
    @keyframes rowHighlightPulse {
        0% { background-color: rgba(244, 152, 25, 0.45); box-shadow: 0 0 16px rgba(244, 152, 25, 0.6); }
        50% { background-color: rgba(244, 152, 25, 0.15); box-shadow: 0 0 8px rgba(244, 152, 25, 0.3); }
        100% { background-color: transparent; box-shadow: none; }
    }
    .row-highlight-flash {
        animation: rowHighlightPulse 1.2s ease-in-out 3;
        border-left: 4px solid var(--primary-container, #F49819) !important;
        position: relative;
        z-index: 2;
    }
    .row-highlight-flash td {
        background-color: rgba(244, 152, 25, 0.09) !important;
    }

    @keyframes attemptItemFlash {
        0% { background-color: rgba(244, 152, 25, 0.5); box-shadow: inset 0 0 10px rgba(244, 152, 25, 0.4); }
        50% { background-color: rgba(244, 152, 25, 0.15); box-shadow: none; }
        100% { background-color: transparent; }
    }
    .attempt-item-flash {
        animation: attemptItemFlash 1.2s ease-in-out 3;
        background-color: rgba(244, 152, 25, 0.12) !important;
        border-radius: 6px;
    }
    tr.student-row-hidden { display: none !important; }
</style>

<?php 
$targetStudentId = (int)($_GET['student_id'] ?? 0);
$targetAttemptId = (int)($_GET['attempt_id'] ?? 0);
$targetStudent = null;
if ($targetStudentId > 0) {
    foreach ($students as $st) {
        if ((int)$st['id'] === $targetStudentId) {
            $targetStudent = $st;
            break;
        }
    }
}
?>

<?php if ($targetStudent): ?>
<div class="alert alert-warning border-0 rounded-4 shadow-sm mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 p-3" id="filterStudentBanner" style="background: rgba(244,152,25,0.12); border: 1.5px solid rgba(244,152,25,0.3) !important;">
    <div class="d-flex align-items-center gap-3">
        <span class="material-symbols-outlined text-warning fs-3">filter_alt</span>
        <div>
            <div class="fw-bold text-dark" style="font-size:0.95rem;">
                Đang mở bài làm của học viên: <span class="text-primary"><?= e($targetStudent['full_name']) ?></span> (<?= e($targetStudent['email']) ?>)
            </div>
            <div class="text-secondary small">
                Hệ thống tự động lọc và mở chi tiết bài làm của học viên này theo yêu cầu từ Lịch sử đề bài.
                <?php if ($targetAttemptId > 0): ?>
                    <span class="badge bg-white text-dark border ms-1">Mã lượt thi: #<?= $targetAttemptId ?></span>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 align-self-end align-self-md-center">
        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1.5 fw-bold" id="btnShowAllStudents">
            <span class="material-symbols-outlined fs-6 align-middle">visibility</span> Xem toàn bộ lớp (<?= $totalStudents ?>)
        </button>
    </div>
</div>
<?php endif; ?>

<!-- Quick Filter & Search -->
<div class="card-custom p-0 overflow-hidden border-0 mb-4" style="background:var(--surface-container-lowest,#fff);">
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center">
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold sub-filter-pill btn-primary text-white shadow-sm" data-filter="all">Tất cả học viên</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold sub-filter-pill btn-outline-secondary" data-filter="done">Đã nộp bài</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold sub-filter-pill btn-outline-secondary" data-filter="not_done">Chưa nộp bài</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold sub-filter-pill btn-outline-secondary" data-filter="pass">Đạt chuẩn (&ge; <?= $passScore ?>)</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold sub-filter-pill btn-outline-secondary" data-filter="fail">Chưa đạt (&lt; <?= $passScore ?>)</button>
    </div>
    <div class="px-4 py-3 border-bottom m-0 bg-light-subtle d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <div class="position-relative flex-grow-1" style="max-width:500px;">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" id="subSearchInput" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm kiếm tên học viên, email..." style="background:white;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        </div>
        <div id="subFilterCountInfo" class="badge rounded-pill fw-bold px-3 py-2 bg-primary-subtle text-primary" style="font-size:0.85rem;">
            <?= $totalStudents ?> học viên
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
                    <th class="px-3 py-3 text-center">Thao tác</th>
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
                        $isTarget = ($targetStudentId > 0 && (int)$s['id'] === $targetStudentId);
                        $isHidden = ($targetStudentId > 0 && !$isTarget);
                        $done = $s['attempt_count'] > 0;
                        $passed = $s['best_score'] !== null && (float)$s['best_score'] >= $passScore;
                        $lastAttempt = $done ? $s['attempts'][0] : null;
                        
                        $hasActiveAppeal = false;
                        foreach ($s['attempts'] ?? [] as $a) {
                            if (isset($appealsMap[(int)$a['id']]) && in_array($appealsMap[(int)$a['id']]['status'], ['sent', 'processing', 'pending_approval'], true)) {
                                $hasActiveAppeal = true;
                                break;
                            }
                        }
                    ?>
                    <tr id="student-row-<?= (int)$s['id'] ?>" 
                        data-student-id="<?= (int)$s['id'] ?>" 
                        data-status="<?= $done ? 'done' : 'not_done' ?>"
                        data-eval="<?= $done ? ($passed ? 'pass' : 'fail') : 'not_done' ?>"
                        data-search="<?= strtolower(e($s['full_name'] . ' ' . $s['email'])) ?>"
                        class="student-submission-row <?= $isHidden ? 'student-row-hidden' : '' ?>">
                        <td class="px-4 py-3 text-secondary fw-semibold"><?= $idx + 1 ?></td>
                        <td class="px-3 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <?php if (!empty($s['avatar'])): ?>
                                    <img src="<?= avatar($s['avatar'], 'student') ?>" alt="Avatar" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;">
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
                                        <?= e($initial) ?>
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
                            <?php if ($hasActiveAppeal): ?>
                                <div class="mt-1">
                                    <span class="badge bg-warning text-dark px-2.5 py-1 rounded-pill fw-bold" style="font-size:0.68rem;" title="Học viên đã gửi đơn phúc khảo điểm">
                                        <span class="material-symbols-outlined align-middle" style="font-size:0.8rem;">rate_review</span> Có phúc khảo
                                    </span>
                                </div>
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
                                    <?= e($s['best_score']) ?>
                                </span>
                                <span class="text-secondary small">/9.0</span>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <?php if ($done): ?>
                                <?php if ($lastAttempt && ($lastAttempt['status'] ?? '') === 'disqualified'): ?>
                                    <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold" style="font-size:0.75rem;" title="<?= e($lastAttempt['disqualification_reason'] ?? 'Vi phạm quy chế') ?>">
                                        ⚠️ Bị hủy (Vi phạm)
                                    </span>
                                <?php elseif ($s['best_score'] === null): ?>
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
                                    <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác &amp; Xử lý bài làm">
                                        <span class="material-symbols-outlined fs-5">settings</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="min-width: 250px;">
                                        <?php foreach ($s['attempts'] as $ai => $att): 
                                            $isDisq = ($att['status'] ?? '') === 'disqualified';
                                            $isPractice = !empty($att['is_practice']);
                                            $attemptNum = $s['attempt_count'] - $ai;
                                            $attAppeal = $appealsMap[(int)$att['id']] ?? null;
                                            $isTargetAttempt = ($targetAttemptId > 0 && (int)$att['id'] === $targetAttemptId);
                                        ?>
                                            <li id="attempt-item-<?= (int)$att['id'] ?>" 
                                                data-attempt-id="<?= (int)$att['id'] ?>" 
                                                class="p-2 <?= $ai > 0 ? 'border-top' : '' ?> attempt-item <?= $isTargetAttempt ? 'attempt-item-flash' : '' ?>">
                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                    <span class="fw-bold small"><?= $isPractice ? '🔁 Luyện tập' : 'Lượt ' . $attemptNum ?></span>
                                                    <div>
                                                        <?php if ($attAppeal): ?>
                                                            <?php if ($attAppeal['status'] === 'sent'): ?>
                                                                <span class="badge bg-warning text-dark small me-1" style="font-size:0.65rem;">Phúc khảo mới</span>
                                                            <?php elseif ($attAppeal['status'] === 'processing'): ?>
                                                                <span class="badge bg-info text-dark small me-1" style="font-size:0.65rem;">Đang xử lý</span>
                                                            <?php elseif ($attAppeal['status'] === 'pending_approval'): ?>
                                                                <span class="badge bg-primary text-white small me-1" style="font-size:0.65rem;">Chờ duyệt</span>
                                                            <?php elseif ($attAppeal['status'] === 'completed'): ?>
                                                                <span class="badge bg-success text-white small me-1" style="font-size:0.65rem;">Đã duyệt</span>
                                                            <?php elseif ($attAppeal['status'] === 'rejected'): ?>
                                                                <span class="badge bg-danger text-white small me-1" style="font-size:0.65rem;">Từ chối</span>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                        <?php if ($isDisq): ?>
                                                            <span class="badge bg-danger text-white small" style="font-size:0.65rem;" title="<?= e($att['disqualification_reason'] ?? '') ?>">Bị hủy</span>
                                                        <?php elseif (!empty($att['status']) && $att['status'] === 'archived'): ?>
                                                            <span class="badge bg-secondary text-white small" style="font-size:0.65rem;" title="<?= e($att['disqualification_reason'] ?? '') ?>">Đã reset</span>
                                                        <?php else: ?>
                                                            <span class="fw-bold font-monospace text-primary small">
                                                                <?= $att['score'] !== null ? $att['score'] . '/9.0' : 'Chờ chấm ✍️' ?>
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="d-flex gap-1 mt-1 flex-wrap">
                                                    <a class="btn btn-xs btn-outline-primary py-0.5 px-2 rounded small" style="font-size:0.75rem;" href="<?= url($baseRole . "/quizzes/review/{$att['id']}") ?>">
                                                        <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">visibility</span> Xem
                                                    </a>
                                                    <?php if ($attAppeal && $attAppeal['status'] === 'sent'): ?>
                                                        <form method="POST" action="<?= url($baseRole . "/quizzes/attempts/{$att['id']}/start-appeal") ?>" class="d-inline">
                                                            <?= csrfField() ?>
                                                            <button type="submit" class="btn btn-xs btn-outline-info py-0.5 px-2 rounded small text-dark" style="font-size:0.75rem;" title="Tiếp nhận đơn phúc khảo">
                                                                <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">pending_actions</span> Tiếp nhận
                                                            </button>
                                                        </form>
                                                    <?php endif; ?>
                                                    <?php if ($attAppeal && in_array($attAppeal['status'], ['processing', 'sent'], true)): ?>
                                                        <button type="button" class="btn btn-xs btn-outline-success py-0.5 px-2 rounded small" style="font-size:0.75rem;" onclick="openProposeAppealModal(<?= (int)$att['id'] ?>, <?= htmlspecialchars(json_encode($s['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>, <?= (float)($att['score'] ?? 0) ?>, <?= htmlspecialchars(json_encode($attAppeal['reason'] ?? ''), ENT_QUOTES, 'UTF-8') ?>)">
                                                            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">rate_review</span> Sửa điểm
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if (!$isDisq && ($att['status'] ?? '') !== 'archived'): ?>
                                                        <button type="button" class="btn btn-xs btn-outline-danger py-0.5 px-2 rounded small" style="font-size:0.75rem;" onclick="openDisqualifyModal(<?= (int)$att['id'] ?>, <?= htmlspecialchars(json_encode($s['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>, <?= (int)$attemptNum ?>)">
                                                            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">gavel</span> Hủy
                                                        </button>
                                                    <?php endif; ?>
                                                    <?php if (($att['status'] ?? '') !== 'archived'): ?>
                                                        <button type="button" class="btn btn-xs btn-outline-warning py-0.5 px-2 rounded small text-dark" style="font-size:0.75rem;" onclick="openResetModal(<?= (int)$att['id'] ?>, <?= htmlspecialchars(json_encode($s['full_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>, <?= (int)$attemptNum ?>)">
                                                            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">restart_alt</span> Reset
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                            <form method="POST" action="<?= url($baseRole . "/quizzes/{$quiz['id']}/grant-attempt") ?>" class="form-grant-attempt" data-name="<?= e($s['full_name']) ?>">
                                <?= csrfField() ?>
                                <input type="hidden" name="student_id" value="<?= (int)$s['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-outline-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width:32px;height:32px;padding:0;" title="Cấp thêm 1 lượt làm bài">
                                    <span class="material-symbols-outlined" style="font-size:1.1rem;">add_task</span>
                                </button>
                            </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <!-- Footer phân trang học sinh -->
    <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="subPaginationContainer" style="background:white;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;" id="subPaginationInfo">
            Hiển thị <span class="fw-bold" id="subPageShowingCount">0</span> / <span class="fw-bold" id="subPageTotalCount"><?= $totalStudents ?></span> học viên
        </p>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center" id="subPaginationNav"></ul>
        </nav>
    </div>
</div>

<!-- Modal Hủy Bài Làm Vi Phạm (Disqualify) -->
<div class="modal fade" id="disqualifyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" id="disqualifyForm" action="">
                <?= csrfField() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-danger d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">gavel</span>
                        Hủy Bài Thi Do Vi Phạm Quy Chế
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="text-secondary small mb-3">
                        Bạn đang hủy kết quả bài làm <strong id="disqAttemptLabel"></strong> của học viên <strong id="disqStudentName" class="text-dark"></strong>.
                        Bài thi sẽ bị gán <strong>0.0 điểm</strong> và học viên sẽ nhận được thông báo cảnh báo kỷ luật.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Lý do vi phạm quy chế <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control" rows="3" required placeholder="VD: Nhờ người làm bài hộ, mở tab tra cứu tài liệu trái phép, sử dụng công cụ AI..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold shadow-sm">
                        Xác nhận Hủy bài thi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Đặt Lại Lượt Thi (Reset Attempt) -->
<div class="modal fade" id="resetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" id="resetForm" action="">
                <?= csrfField() ?>
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-warning-emphasis d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">restart_alt</span>
                        Đặt Lại Lượt Thi (Reset Attempt)
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body py-3">
                    <p class="text-secondary small mb-3">
                        Hành động này sẽ xóa dữ liệu lượt làm bài <strong id="resetAttemptLabel"></strong> của học viên <strong id="resetStudentName" class="text-dark"></strong>.
                        Lượt làm bài sẽ được hoàn trả để học viên có thể thi lại từ đầu.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Ghi chú / Lý do cho phép thi lại (Tùy chọn)</label>
                        <input type="text" name="reason" class="form-control" placeholder="VD: Gặp sự cố mất kết nối mạng, cho phép thi lại có giám sát...">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Đóng</button>
                    <button type="submit" class="btn btn-warning rounded-pill px-4 fw-bold shadow-sm text-dark">
                        Xác nhận Đặt lại lượt thi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Đề Xuất Sửa Điểm Phúc Khảo -->
<div class="modal fade" id="proposeAppealModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" id="proposeAppealForm" action="<?= url($baseRole . '/quizzes/appeals/propose') ?>">
                <?= csrfField() ?>
                <input type="hidden" name="attempt_id" id="appealAttemptId" value="0">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-primary d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined">rate_review</span>
                        Đề Xuất Sửa Điểm Phúc Khảo
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="row g-2 small">
                            <div class="col-6"><strong>Học viên:</strong> <span id="appealStudentName"></span></div>
                            <div class="col-6"><strong>Điểm hiện tại:</strong> <span id="appealCurrentScore" class="fw-bold text-primary"></span>/9.0</div>
                            <div class="col-12 mt-2">
                                <strong>Lý do khiếu nại của học viên:</strong>
                                <div id="appealReasonText" class="text-secondary fst-italic mt-1"></div>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Điểm mới đề xuất <span class="text-danger">*</span> (Thang 0.0 - 9.0)</label>
                        <input type="number" step="0.1" min="0" max="9" name="new_score" id="appealNewScore" class="form-control" required placeholder="VD: 7.5">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nhận xét chuyên môn / Ghi chú khảo thí <span class="text-danger">*</span></label>
                        <textarea name="teacher_note" class="form-control" rows="3" required placeholder="VD: Đã chấm lại tiêu chí Task Response và Coherence, học viên đáp ứng đủ ý..."></textarea>
                    </div>
                    <div class="alert alert-info border-0 rounded-3 p-2.5 small mb-0 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined fs-5 text-info">info</span>
                        <span>Đề xuất này sẽ được gửi lên <strong>Quản lý (Manager)</strong> để thẩm định và phê duyệt chính thức.</span>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        Gửi Đề Xuất Lên Manager
                    </button>
                </div>
            </form>
        </div>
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

    // Deep-linking: tự động mở và nháy sáng đúng bài làm của học viên
    const targetStudentId = <?= (int)$targetStudentId ?>;
    const targetAttemptId = <?= (int)$targetAttemptId ?>;

    if (targetStudentId > 0) {
        const studentRow = document.getElementById('student-row-' + targetStudentId);
        if (studentRow) {
            studentRow.scrollIntoView({ behavior: 'smooth', block: 'center' });
            studentRow.classList.add('row-highlight-flash');

            // Chỉ mở dropdown của đúng học viên đó
            const dropdownToggle = studentRow.querySelector('.dropdown-toggle');
            if (dropdownToggle && window.bootstrap && bootstrap.Dropdown) {
                setTimeout(() => {
                    const dd = bootstrap.Dropdown.getOrCreateInstance(dropdownToggle);
                    dd.show();

                    // Nháy sáng lượt làm bài trong dropdown nếu có
                    if (targetAttemptId > 0) {
                        const attemptItem = document.getElementById('attempt-item-' + targetAttemptId);
                        if (attemptItem) {
                            attemptItem.classList.remove('attempt-item-flash');
                            void attemptItem.offsetWidth;
                            attemptItem.classList.add('attempt-item-flash');
                        }
                    }
                }, 300);
            }

            setTimeout(() => {
                studentRow.classList.remove('row-highlight-flash');
            }, 4500);
        }
    }

    // Xử lý nút xem toàn bộ danh sách lớp
    const btnShowAll = document.getElementById('btnShowAllStudents');
    if (btnShowAll) {
        btnShowAll.addEventListener('click', function() {
            document.querySelectorAll('.student-row-hidden').forEach(r => {
                r.classList.remove('student-row-hidden');
            });
            const banner = document.getElementById('filterStudentBanner');
            if (banner) banner.style.display = 'none';
        });
    }
});

function openDisqualifyModal(attemptId, studentName, attemptNum) {
    document.getElementById('disqStudentName').textContent = studentName;
    document.getElementById('disqAttemptLabel').textContent = 'Lượt ' + attemptNum;
    document.getElementById('disqualifyForm').action = '<?= url($baseRole . '/quizzes/attempts/') ?>' + attemptId + '/disqualify';
    const modalEl = document.getElementById('disqualifyModal');
    if (modalEl && window.bootstrap && bootstrap.Modal) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }
}

function openResetModal(attemptId, studentName, attemptNum) {
    document.getElementById('resetStudentName').textContent = studentName;
    document.getElementById('resetAttemptLabel').textContent = 'Lượt ' + attemptNum;
    document.getElementById('resetForm').action = '<?= url($baseRole . '/quizzes/attempts/') ?>' + attemptId + '/reset';
    const modalEl = document.getElementById('resetModal');
    if (modalEl && window.bootstrap && bootstrap.Modal) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }
}

function openProposeAppealModal(attemptId, studentName, currentScore, reason) {
    document.getElementById('appealAttemptId').value = attemptId;
    document.getElementById('appealStudentName').textContent = studentName;
    document.getElementById('appealCurrentScore').textContent = Number(currentScore).toFixed(1);
    document.getElementById('appealReasonText').textContent = reason || 'Không có lý do chi tiết';
    document.getElementById('appealNewScore').value = Number(currentScore).toFixed(1);
    const modalEl = document.getElementById('proposeAppealModal');
    if (modalEl && window.bootstrap && bootstrap.Modal) {
        const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }
}

function exportGradesToCSV() {
    const studentsData = <?= json_encode(array_values(array_map(function($s) use ($passScore) {
        $done = $s['attempt_count'] > 0;
        $passed = $s['best_score'] !== null && (float)$s['best_score'] >= $passScore;
        $eval = !$done ? 'Chưa nộp' : ($passed ? 'Đạt' : 'Chưa đạt');
        $lastAttemptDate = !empty($s['attempts'][0]['created_at']) ? date('d/m/Y H:i', strtotime($s['attempts'][0]['created_at'])) : '—';
        return [
            'name' => $s['full_name'] ?? '',
            'email' => $s['email'] ?? '',
            'status' => $done ? 'Đã nộp bài' : 'Chưa nộp',
            'attempts' => (int)($s['attempt_count'] ?? 0),
            'best_score' => $s['best_score'] !== null ? (string)$s['best_score'] : '—',
            'evaluation' => $eval,
            'last_submitted' => $lastAttemptDate
        ];
    }, $students)), JSON_UNESCAPED_UNICODE) ?>;

    let csvContent = "\uFEFF"; // UTF-8 BOM for Microsoft Excel Vietnamese support
    csvContent += "STT,Họ và tên,Email,Trạng thái,Số lượt làm,Điểm cao nhất,Đánh giá,Lần nộp gần nhất\r\n";

    studentsData.forEach((st, idx) => {
        const row = [
            idx + 1,
            `"${(st.name || '').replace(/"/g, '""')}"`,
            `"${(st.email || '').replace(/"/g, '""')}"`,
            `"${st.status}"`,
            st.attempts,
            `"${st.best_score}"`,
            `"${st.evaluation}"`,
            `"${st.last_submitted}"`
        ];
        csvContent += row.join(",") + "\r\n";
    });

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement("a");
    const url = URL.createObjectURL(blob);
    const quizTitle = <?= json_encode(preg_replace('/[^a-zA-Z0-9_\-]/u', '_', $quiz['title'] ?? 'Quiz')) ?>;
    const now = new Date();
    const dateStr = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0') + '-' + String(now.getDate()).padStart(2, '0');
    link.setAttribute("href", url);
    link.setAttribute("download", "Bang_diem_" + quizTitle + "_" + dateStr + ".csv");
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}

// Client-side Filter and Pagination (20 items per page)
(function() {
    let currentFilter = 'all';
    let currentKeyword = '';
    let currentPage = 1;
    const perPage = 20;

    const rows = Array.from(document.querySelectorAll('.student-submission-row'));
    const searchInput = document.getElementById('subSearchInput');
    const filterPills = document.querySelectorAll('.sub-filter-pill');
    const countBadge = document.getElementById('subFilterCountInfo');
    const pageShowingCount = document.getElementById('subPageShowingCount');
    const pageTotalCount = document.getElementById('subPageTotalCount');
    const paginationNav = document.getElementById('subPaginationNav');

    function applyFilterAndPagination() {
        let matched = [];
        rows.forEach(r => {
            const status = r.dataset.status || '';
            const ev = r.dataset.eval || '';
            const search = (r.dataset.search || '').toLowerCase();

            let matchesFilter = true;
            if (currentFilter === 'done' && status !== 'done') matchesFilter = false;
            else if (currentFilter === 'not_done' && status !== 'not_done') matchesFilter = false;
            else if (currentFilter === 'pass' && ev !== 'pass') matchesFilter = false;
            else if (currentFilter === 'fail' && ev !== 'fail') matchesFilter = false;

            let matchesSearch = true;
            if (currentKeyword && !search.includes(currentKeyword)) matchesSearch = false;

            if (matchesFilter && matchesSearch) {
                matched.push(r);
            }
        });

        const total = matched.length;
        const totalPages = Math.ceil(total / perPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * perPage;
        const endIdx = startIdx + perPage;

        rows.forEach(r => r.style.display = 'none');
        matched.slice(startIdx, endIdx).forEach(r => r.style.display = '');

        if (countBadge) countBadge.textContent = total + ' học viên';
        if (pageShowingCount) pageShowingCount.textContent = Math.min(total, endIdx - startIdx);
        if (pageTotalCount) pageTotalCount.textContent = total;

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        if (!paginationNav) return;
        paginationNav.replaceChildren();
        if (totalPages <= 1) return;

        // Prev
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage <= 1 ? 'disabled' : ''}`;
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center';
        prevBtn.style.cssText = 'width:32px;height:32px;';
        const prevIcon = document.createElement('span');
        prevIcon.className = 'material-symbols-outlined fs-6';
        prevIcon.textContent = 'chevron_left';
        prevBtn.appendChild(prevIcon);
        prevLi.appendChild(prevBtn);
        if (currentPage > 1) {
            prevLi.onclick = () => { currentPage--; applyFilterAndPagination(); };
        }
        paginationNav.appendChild(prevLi);

        // Page buttons
        const start = Math.max(1, currentPage - 2);
        const end = Math.min(totalPages, currentPage + 2);

        if (start > 1) {
            addPageBtn(1);
            if (start > 2) addEllipsis();
        }

        for (let p = start; p <= end; p++) {
            addPageBtn(p);
        }

        if (end < totalPages) {
            if (end < totalPages - 1) addEllipsis();
            addPageBtn(totalPages);
        }

        // Next
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage >= totalPages ? 'disabled' : ''}`;
        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center';
        nextBtn.style.cssText = 'width:32px;height:32px;';
        const nextIcon = document.createElement('span');
        nextIcon.className = 'material-symbols-outlined fs-6';
        nextIcon.textContent = 'chevron_right';
        nextBtn.appendChild(nextIcon);
        nextLi.appendChild(nextBtn);
        if (currentPage < totalPages) {
            nextLi.onclick = () => { currentPage++; applyFilterAndPagination(); };
        }
        paginationNav.appendChild(nextLi);
    }

    function addPageBtn(p) {
        const li = document.createElement('li');
        const isActive = (p === currentPage);
        li.className = `page-item ${isActive ? 'active' : ''}`;
        const pageBtn = document.createElement('button');
        pageBtn.type = 'button';
        pageBtn.className = `page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center ${isActive ? 'text-white' : 'bg-white shadow-xs text-outline'}`;
        pageBtn.style.cssText = `width:32px;height:32px;${isActive ? 'background-color:var(--primary);' : ''}`;
        pageBtn.textContent = String(p);
        li.appendChild(pageBtn);
        li.onclick = () => { currentPage = p; applyFilterAndPagination(); };
        paginationNav.appendChild(li);
    }

    function addEllipsis() {
        const li = document.createElement('li');
        li.className = 'page-item disabled';
        const span = document.createElement('span');
        span.className = 'page-link border-0 bg-transparent text-outline';
        span.style.cssText = 'width:32px;height:32px;';
        span.textContent = '…';
        li.appendChild(span);
        paginationNav.appendChild(li);
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            currentKeyword = this.value.trim().toLowerCase();
            currentPage = 1;
            applyFilterAndPagination();
        });
    }

    filterPills.forEach(btn => {
        btn.addEventListener('click', function() {
            filterPills.forEach(b => {
                b.classList.remove('btn-primary', 'text-white', 'shadow-sm');
                b.classList.add('btn-outline-secondary');
            });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-primary', 'text-white', 'shadow-sm');
            currentFilter = this.dataset.filter || 'all';
            currentPage = 1;
            applyFilterAndPagination();
        });
    });

    applyFilterAndPagination();
})();
</script>
