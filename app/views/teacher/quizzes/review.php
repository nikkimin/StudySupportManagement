<?php
/**
 * Teacher - Xem chi tiết bài làm của 1 học sinh
 */
$score   = (float) $attempt['score'];
$total   = (int) $attempt['total_questions'];
$correct = (int) $attempt['correct_count'];
$passed  = $score >= (float) $attempt['pass_score'];
$pct     = $total > 0 ? round(($correct / $total) * 100) : 0;
?>

<!-- Breadcrumb -->
<nav class="mb-4">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$attempt['quiz_id']}/submissions") ?>" class="text-decoration-none fw-medium text-outline d-inline-flex align-items-center gap-1" style="font-size:.9rem;">
        <span class="material-symbols-outlined fs-6">arrow_back</span> Quay lại danh sách kết quả
    </a>
</nav>

<!-- Header kết quả -->
<div class="card-custom mb-4" style="border-left:6px solid <?= $passed ? 'var(--secondary)' : 'var(--error)' ?>;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="text-outline fw-medium" style="font-size:.82rem;"><?= e($className) ?> &bull; <?= e($attempt['quiz_title']) ?></span>
            <h3 class="fw-bolder mb-0 mt-1" style="font-size:1.4rem;">
                <span class="material-symbols-outlined fs-4 align-middle me-1" style="color:<?= $passed ? 'var(--secondary)' : 'var(--error)' ?>;">
                    <?= $passed ? 'check_circle' : 'cancel' ?>
                </span>
                Bài làm của: <?= e($studentName) ?>
            </h3>
        </div>
        <span class="badge rounded-pill px-3 py-2 fs-6 fw-bolder" style="background:<?= $passed ? 'rgba(60,105,52,.1)' : 'rgba(186,26,26,.08)' ?>;color:<?= $passed ? 'var(--secondary)' : 'var(--error)' ?>;">
            <?= $passed ? 'ĐẠT' : 'CHƯA ĐẠT' ?>
        </span>
    </div>

    <!-- Stats -->
    <div class="row g-3 mt-3">
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:1.5rem;color:<?= $passed ? 'var(--secondary)' : 'var(--error)' ?>;"><?= $score ?><span class="text-outline" style="font-size:.8rem;">/10</span></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Điểm số</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:1.5rem;"><?= $correct ?><span class="text-outline" style="font-size:.8rem;">/<?= $total ?></span></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Câu đúng</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:1.5rem;"><?= $pct ?>%</div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Tỷ lệ đúng</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:.95rem;"><?= $attempt['submitted_at'] ? date('d/m H:i', strtotime($attempt['submitted_at'])) : '--' ?></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Thời gian nộp</div>
            </div>
        </div>
    </div>
</div>

<!-- Chi tiết từng câu -->
<h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
    <span class="material-symbols-outlined text-primary-custom fs-5">checklist</span> Chi tiết từng câu trả lời
</h5>

<?php foreach ($attempt['answers'] as $ai => $ans):
    $isCorrect = (int) ($ans['selected_is_correct'] ?? 0);
    $hasAnswer = $ans['selected_option_id'] !== null;
?>
<div class="card-custom mb-3 p-3" style="border-left:4px solid <?= $isCorrect ? 'var(--secondary)' : 'var(--error)' ?>;">
    <div class="d-flex align-items-start gap-3">
        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-bold" style="width:28px;height:28px;font-size:.68rem;background:<?= $isCorrect ? 'var(--secondary)' : 'var(--error)' ?>;">
            <?= $ai + 1 ?>
        </span>
        <div class="flex-grow-1">
            <p class="fw-bold mb-2" style="font-size:.92rem;"><?= e($ans['question_text']) ?></p>

            <!-- Câu trả lời -->
            <div class="d-flex align-items-center gap-2 rounded-3 px-3 py-2 mb-1" style="background:<?= $isCorrect ? 'rgba(60,105,52,.06)' : 'rgba(186,26,26,.05)' ?>;">
                <span class="material-symbols-outlined" style="font-size:1rem;color:<?= $isCorrect ? 'var(--secondary)' : 'var(--error)' ?>;">
                    <?= $isCorrect ? 'check_circle' : 'cancel' ?>
                </span>
                <span style="font-size:.85rem;">
                    <strong>HS chọn:</strong>
                    <?= $hasAnswer ? e($ans['selected_text']) : '<em class="text-muted">Bỏ trống</em>' ?>
                </span>
            </div>

            <?php if (!$isCorrect): ?>
            <div class="d-flex align-items-center gap-2 rounded-3 px-3 py-2" style="background:rgba(60,105,52,.05);">
                <span class="material-symbols-outlined" style="font-size:1rem;color:var(--secondary);">check_circle</span>
                <span style="font-size:.85rem;">
                    <strong>Đáp án đúng:</strong> <?= e($ans['correct_text'] ?? 'N/A') ?>
                </span>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>
