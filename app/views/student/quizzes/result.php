<?php
/**
 * Student - Kết quả bài kiểm tra trắc nghiệm
 */
$score    = (float) $attempt['score'];
$total    = (int) $attempt['total_questions'];
$correct  = (int) $attempt['correct_count'];
$passed   = $score >= (float) $attempt['pass_score'];
$pct      = $total > 0 ? round(($correct / $total) * 100) : 0;
$labels             = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
$writingSubmissions = $writingSubmissions ?? [];

// Trạng thái writing
$writingTotal   = count($writingSubmissions);
$writingGraded  = count(array_filter($writingSubmissions, fn($w) => $w['score'] !== null));
$isPureWriting  = $total === 0 && $writingTotal > 0;
$hasPending     = $writingTotal > 0 && $writingGraded < $writingTotal;

// Với quiz thuần writing chưa chấm hết: không hiện pass/fail
$isPending = $hasPending;

// Nếu thuần writing và đã chấm hết: lấy điểm từ attempt (đã được cập nhật bởi checkAndUpdateAttemptScore)
// score trong $attempt đã là điểm thực sau khi gradeWriting cập nhật
if ($isPureWriting && !$hasPending) {
    $passed = $score >= (float)$attempt['pass_score'];
} elseif ($isPureWriting && $hasPending) {
    $passed = false; // không dùng, sẽ hiện pending
}
?>

<nav class="mb-4">
    <a href="<?= url('student/quizzes') ?>" class="text-decoration-none fw-medium d-inline-flex align-items-center gap-1" style="font-size:.9rem;color:var(--outline);">
        <span class="material-symbols-outlined fs-6">arrow_back</span> Quay lại danh sách
    </a>
</nav>

<!-- Header kết quả -->
<?php if ($isPending): ?>
<div class="rounded-4 p-4 p-md-5 mb-4 text-center text-white"
     style="background:linear-gradient(135deg,#715c00,#8a7300);">
    <div class="mb-3">
        <span class="material-symbols-outlined" style="font-size:4rem;opacity:.9;">pending</span>
    </div>
    <h2 class="fw-bolder mb-2" style="font-size:2rem;">Đã nộp — Chờ giáo viên chấm</h2>
    <p class="mb-4 opacity-75 fw-medium" style="font-size:1rem;">
        <?= e($attempt['quiz_title']) ?>
    </p>
    <div class="d-flex justify-content-center gap-4 flex-wrap">
        <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:120px;">
            <div class="fw-bolder" style="font-size:1.5rem;"><?= $writingGraded ?>/<?= $writingTotal ?></div>
            <div class="opacity-75" style="font-size:.75rem;font-weight:600;">Bài đã chấm</div>
        </div>
        <?php if ($total > 0): ?>
        <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:120px;">
            <div class="fw-bolder" style="font-size:1.5rem;"><?= $score ?></div>
            <div class="opacity-75" style="font-size:.75rem;font-weight:600;">Điểm MCQ /10</div>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php else: ?>
<div class="rounded-4 p-4 p-md-5 mb-4 text-center text-white"
     style="background:<?= $passed ? 'linear-gradient(135deg,#F5C800,#3c6934)' : 'linear-gradient(135deg,#ba1a1a,#93000a)' ?>;">
    <div class="mb-3">
        <span class="material-symbols-outlined" style="font-size:4rem;opacity:.9;"><?= $passed ? 'emoji_events' : 'sentiment_dissatisfied' ?></span>
    </div>
    <h2 class="fw-bolder mb-2" style="font-size:2rem;"><?= $passed ? 'Chúc mừng! Bạn đã đạt!' : 'Chưa đạt yêu cầu' ?></h2>
    <p class="mb-4 opacity-75 fw-medium" style="font-size:1rem;">
        <?= e($attempt['quiz_title']) ?>
    </p>

    <div class="d-flex justify-content-center gap-4 flex-wrap">
        <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:100px;">
            <div class="fw-bolder" style="font-size:2rem;"><?= $score ?></div>
            <div class="opacity-75" style="font-size:.75rem;font-weight:600;">/10 điểm</div>
        </div>
        <?php if ($total > 0): ?>
        <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:100px;">
            <div class="fw-bolder" style="font-size:2rem;"><?= $correct ?>/<?= $total ?></div>
            <div class="opacity-75" style="font-size:.75rem;font-weight:600;">Câu MCQ đúng</div>
        </div>
        <?php endif; ?>
        <?php if ($writingTotal > 0): ?>
        <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:100px;">
            <div class="fw-bolder" style="font-size:2rem;"><?= $writingGraded ?>/<?= $writingTotal ?></div>
            <div class="opacity-75" style="font-size:.75rem;font-weight:600;">Bài viết</div>
        </div>
        <?php else: ?>
        <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:100px;">
            <div class="fw-bolder" style="font-size:2rem;"><?= $pct ?>%</div>
            <div class="opacity-75" style="font-size:.75rem;font-weight:600;">Tỷ lệ</div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<!-- Chi tiết từng câu - chỉ hiện khi giáo viên cho phép -->
<?php
$showResult = (bool)($attempt['show_result'] ?? 0);
?>

<?php if ($showResult): ?>
<h4 class="fw-bolder mb-3 d-flex align-items-center gap-2" style="font-size:1.15rem;">
    <span class="material-symbols-outlined text-primary fs-5">checklist</span> Chi tiết câu trả lời
</h4>

<?php foreach ($attempt['answers'] as $ai => $ans):
    $isCorrect = (int) ($ans['selected_is_correct'] ?? 0);
    $hasAnswer = $ans['selected_option_id'] !== null;
?>
<div class="rounded-4 p-4 mb-3" style="background:var(--surface-container-lowest);border:2px solid <?= $isCorrect ? 'rgba(60,105,52,.25)' : 'rgba(186,26,26,.2)' ?>;">
    <div class="d-flex align-items-start gap-3">
        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-bold" style="width:30px;height:30px;font-size:.7rem;background:<?= $isCorrect ? 'var(--secondary)' : 'var(--error)' ?>;">
            <?= $ai + 1 ?>
        </span>
        <div class="flex-grow-1">
            <p class="fw-bold mb-2" style="font-size:.95rem;"><?= e($ans['question_text']) ?></p>

            <div class="d-flex flex-column gap-2">
                <!-- Câu trả lời đã chọn -->
                <div class="d-flex align-items-center gap-2 rounded-3 px-3 py-2" style="background:<?= $isCorrect ? 'rgba(60,105,52,.08)' : 'rgba(186,26,26,.06)' ?>;">
                    <span class="material-symbols-outlined" style="font-size:1.1rem;color:<?= $isCorrect ? 'var(--secondary)' : 'var(--error)' ?>;">
                        <?= $isCorrect ? 'check_circle' : 'cancel' ?>
                    </span>
                    <span style="font-size:.85rem;">
                        <strong>Bạn chọn:</strong>
                        <?= $hasAnswer ? e($ans['selected_text']) : '<em class="text-muted">Không trả lời</em>' ?>
                    </span>
                </div>
                <!-- Đáp án đúng (nếu sai) -->
                <?php if (!$isCorrect): ?>
                <div class="d-flex align-items-center gap-2 rounded-3 px-3 py-2" style="background:rgba(60,105,52,.06);">
                    <span class="material-symbols-outlined" style="font-size:1.1rem;color:var(--secondary);">check_circle</span>
                    <span style="font-size:.85rem;">
                        <strong>Đáp án đúng:</strong> <?= e($ans['correct_text'] ?? 'N/A') ?>
                    </span>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php else: ?>
<!-- Thông báo khi GV không cho xem đáp án -->
<div class="rounded-4 p-4 d-flex align-items-center gap-3 mt-2"
     style="background:var(--surface-container-low);border:1.5px solid var(--outline-variant);">
    <span class="material-symbols-outlined flex-shrink-0" style="font-size:2rem;color:var(--outline);">visibility_off</span>
    <div>
        <p class="fw-bold mb-0" style="font-size:.95rem;">Đáp án không được hiển thị</p>
        <p class="mb-0 fw-medium" style="font-size:.82rem;color:var(--outline);">
            Giáo viên đã tắt chức năng xem lại đáp án cho bài kiểm tra này.
        </p>
    </div>
</div>
<?php endif; ?>

<!-- Bài viết (Writing submissions) -->
<?php if (!empty($writingSubmissions)): ?>
<h4 class="fw-bolder mb-3 mt-4 d-flex align-items-center gap-2" style="font-size:1.15rem;">
    <span class="material-symbols-outlined text-primary-custom fs-5">edit_note</span>
    Bài viết tự luận
</h4>
<?php foreach ($writingSubmissions as $wi => $ws): ?>
<div class="rounded-4 p-4 mb-3" style="background:var(--surface-container-lowest);border:2px solid var(--outline-variant);">
    <div class="d-flex align-items-start justify-content-between gap-3 mb-3 flex-wrap">
        <div class="d-flex align-items-center gap-2">
            <span class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                  style="width:28px;height:28px;font-size:.7rem;background:var(--secondary);">
                <?= $wi + 1 ?>
            </span>
            <p class="fw-bold mb-0" style="font-size:.95rem;"><?= e($ws['question_text']) ?></p>
        </div>
        <?php if ($ws['score'] !== null): ?>
        <span class="badge rounded-pill px-3 py-2 fw-bolder flex-shrink-0"
              style="font-size:.9rem;background:<?= (float)$ws['score'] >= 5 ? 'rgba(26,52,100,.1)' : 'rgba(186,26,26,.1)' ?>;color:<?= (float)$ws['score'] >= 5 ? 'var(--primary)' : 'var(--error)' ?>;">
            <?= number_format((float)$ws['score'], 1) ?>/10
        </span>
        <?php else: ?>
        <span class="badge rounded-pill px-3 py-1 fw-bold flex-shrink-0"
              style="font-size:.78rem;background:rgba(208,128,0,.1);color:#d08000;">
            <span class="material-symbols-outlined align-middle" style="font-size:.85rem;">schedule</span>
            Chờ chấm
        </span>
        <?php endif; ?>
    </div>

    <!-- Bài viết -->
    <div class="rounded-3 p-3 mb-2" style="background:var(--surface-container-low);font-size:.88rem;line-height:1.8;white-space:pre-wrap;max-height:240px;overflow-y:auto;">
        <?= e($ws['answer_text']) ?>
    </div>
    <div class="d-flex gap-3 flex-wrap" style="font-size:.75rem;color:var(--outline);">
        <span>
            <span class="material-symbols-outlined align-middle" style="font-size:.85rem;">format_list_numbered</span>
            <?= (int)$ws['word_count'] ?> từ
        </span>
        <?php if ($ws['feedback']): ?>
        <span class="text-primary-custom fw-bold">
            <span class="material-symbols-outlined align-middle" style="font-size:.85rem;">comment</span>
            Có nhận xét của giáo viên
        </span>
        <?php endif; ?>
    </div>

    <?php if ($ws['feedback']): ?>
    <div class="mt-3 p-3 rounded-3 d-flex gap-2"
         style="background:rgba(26,52,100,.04);border-left:3px solid var(--primary);">
        <span class="material-symbols-outlined flex-shrink-0" style="font-size:1rem;color:var(--primary);margin-top:2px;">chat</span>
        <div>
            <p class="fw-bold mb-1" style="font-size:.8rem;color:var(--primary);">Nhận xét của giáo viên:</p>
            <p class="mb-0" style="font-size:.88rem;line-height:1.7;"><?= e($ws['feedback']) ?></p>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php endforeach; ?>
<?php endif; ?>

<!-- Nút điều hướng -->
<div class="d-flex justify-content-center gap-3 mt-4">
    <a href="<?= url('student/quizzes') ?>" class="btn rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2" style="background:var(--surface-container-high);color:var(--on-surface-variant);">
        <span class="material-symbols-outlined fs-6">arrow_back</span> Về danh sách
    </a>
    <a href="<?= url('student/grades') ?>" class="btn rounded-pill px-4 py-2 fw-bold text-white d-inline-flex align-items-center gap-2" style="background:var(--primary);">
        <span class="material-symbols-outlined fs-6">grade</span> Xem kết quả học tập
    </a>
</div>