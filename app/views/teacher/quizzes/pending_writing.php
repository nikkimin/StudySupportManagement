<?php
/**
 * Teacher - Danh sách bài viết chờ chấm
 * @var array $pending  Từ getPendingWritingByTeacher()
 */
$pending = $pending ?? [];
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h2 class="fw-bolder mb-1" style="font-size:1.6rem;letter-spacing:-.5px;">
            <span class="material-symbols-outlined align-middle me-2 text-primary-custom">rate_review</span>
            Bài viết chờ chấm
        </h2>
        <p class="text-outline mb-0" style="font-size:.88rem;">
            Danh sách bài viết (Writing) học sinh đã nộp, chưa được chấm điểm.
        </p>
    </div>
    <?php if (!empty($pending)): ?>
    <span class="badge rounded-pill px-3 py-2 fw-bold"
          style="background:rgba(186,26,26,.1);color:var(--error);font-size:.85rem;">
        <?= count($pending) ?> bài chờ chấm
    </span>
    <?php endif; ?>
</div>

<?php if (empty($pending)): ?>
<!-- Empty state -->
<div class="card-custom text-center py-5">
    <span class="material-symbols-outlined d-block mb-3"
          style="font-size:3rem;color:var(--primary);opacity:.5;">
        task_alt
    </span>
    <p class="fw-bold mb-1" style="font-size:1rem;">Không có bài viết nào chờ chấm</p>
    <p class="text-outline mb-4" style="font-size:.88rem;">Tất cả bài viết đã được chấm điểm.</p>
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>"
       class="btn rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2"
       style="background:var(--primary);color:white;">
        <span class="material-symbols-outlined fs-6">arrow_back</span> Về danh sách bài kiểm tra
    </a>
</div>

<?php else: ?>

<!-- Nhóm theo bài kiểm tra -->
<?php
$grouped = [];
foreach ($pending as $row) {
    $key = $row['quiz_id'] . '|' . $row['class_name'];
    $grouped[$key][] = $row;
}
?>

<?php foreach ($grouped as $groupKey => $rows):
    $first = $rows[0];
?>
<div class="card-custom mb-4">
    <!-- Group header -->
    <div class="d-flex align-items-center justify-content-between mb-3 pb-3"
         style="border-bottom:1px solid var(--outline-variant);">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge rounded-pill px-3 py-1 fw-bold"
                  style="background:var(--primary-container);color:var(--on-primary-container);font-size:.75rem;">
                <span class="material-symbols-outlined align-middle" style="font-size:.8rem;">school</span>
                <?= e($first['class_name']) ?>
            </span>
            <span class="fw-bolder" style="font-size:1rem;"><?= e($first['quiz_title']) ?></span>
        </div>
        <span class="badge rounded-pill px-2 py-1 fw-bold"
              style="background:rgba(186,26,26,.08);color:var(--error);font-size:.75rem;">
            <?= count($rows) ?> bài
        </span>
    </div>

    <!-- Danh sách bài -->
    <?php foreach ($rows as $sub): ?>
    <div class="d-flex align-items-start gap-3 py-3"
         style="border-bottom:1px solid rgba(195,201,176,.2);">
        <!-- Avatar -->
        <?= renderAvatar($sub['avatar'] ?? null, $sub['student_name'], 40, '0.85rem', '', 'student') ?>

        <!-- Nội dung -->
        <div class="flex-grow-1 min-width-0">
            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                <span class="fw-bold" style="font-size:.95rem;"><?= e($sub['student_name']) ?></span>
                <?php $minW = (int)($sub['min_words'] ?? 0); $wc = (int)$sub['word_count']; ?>
                <?php if ($minW > 0): ?>
                <span class="badge rounded-pill px-2 fw-bold"
                      style="font-size:.7rem;background:<?= $wc >= $minW ? 'rgba(26,52,100,.1)' : 'rgba(186,26,26,.1)' ?>;color:<?= $wc >= $minW ? 'var(--primary)' : 'var(--error)' ?>;">
                    <?= $wc ?>/<?= $minW ?> từ
                </span>
                <?php else: ?>
                <span class="text-outline" style="font-size:.78rem;"><?= $wc ?> từ</span>
                <?php endif; ?>
                <span class="text-outline" style="font-size:.75rem;">
                    <span class="material-symbols-outlined align-middle" style="font-size:.8rem;">schedule</span>
                    <?= date('d/m H:i', strtotime($sub['submitted_at'])) ?>
                </span>
            </div>
            <!-- Đoạn preview đề bài -->
            <p class="mb-0 text-outline" style="font-size:.82rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:520px;">
                <?= e(mb_substr($sub['question_text'], 0, 90)) ?><?= mb_strlen($sub['question_text']) > 90 ? '…' : '' ?>
            </p>
        </div>

        <!-- Nút chấm -->
        <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/grade-writing/' . $sub['submission_id']) ?>"
           class="btn rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1 flex-shrink-0"
           style="background:var(--primary);color:white;font-size:.82rem;box-shadow:0 4px 10px rgba(26,52,100,.2);">
            <span class="material-symbols-outlined fs-6">rate_review</span>
            Chấm
        </a>
    </div>
    <?php endforeach; ?>
</div>
<?php endforeach; ?>

<?php endif; ?>
