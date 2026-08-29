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
            <span class="material-symbols-outlined align-middle me-2 text-primary">rate_review</span>
            Bài viết chờ chấm
        </h2>
        <p class="text-muted mb-0" style="font-size:.88rem;">
            Danh sách bài viết (Writing) học sinh đã nộp, chưa được chấm điểm.
        </p>
    </div>
    <?php if (!empty($pending)): ?>
    <span class="badge rounded-pill px-3 py-2 fw-bold bg-danger-container text-danger" style="font-size:.85rem;">
        <?= count($pending) ?> bài chờ chấm
    </span>
    <?php endif; ?>
</div>

<?php if (empty($pending)): ?>
<!-- Empty state -->
<div class="card card-body border-0 shadow-sm rounded-4 text-center py-5">
    <span class="material-symbols-outlined d-block mb-3 text-success fs-1">
        task_alt
    </span>
    <p class="fw-bold mb-1" style="font-size:1rem;">Không có bài viết nào chờ chấm</p>
    <p class="text-muted mb-4 small">Tất cả bài viết đã được chấm điểm.</p>
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>"
       class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
        <span class="material-symbols-outlined fs-6">arrow_back</span> Về danh sách bài làm
    </a>
</div>

<?php else: ?>

<!-- Nhóm theo bài kiểm tra -->
<?php
$grouped = [];
foreach ($pending as $row) {
    $key = $row['quiz_id'] . '|' . ($row['class_name'] ?: 'Khác');
    $grouped[$key][] = $row;
}
?>

<?php foreach ($grouped as $groupKey => $rows):
    $first = $rows[0];
?>
<div class="card card-body border-0 shadow-sm rounded-4 mb-4 p-4">
    <!-- Group header -->
    <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-primary-container text-primary rounded-pill px-3 py-2 fw-bold" style="font-size:.75rem;">
                <span class="material-symbols-outlined align-middle fs-6 me-1">school</span>
                <?= e($first['class_name']) ?>
            </span>
            <span class="fw-bolder fs-6"><?= e($first['quiz_title']) ?></span>
        </div>
        <span class="badge bg-danger-container text-danger rounded-pill px-3 py-1 fw-bold" style="font-size:.75rem;">
            <?= count($rows) ?> bài viết
        </span>
    </div>

    <!-- Danh sách bài -->
    <div class="d-flex flex-column gap-3">
        <?php foreach ($rows as $sub): ?>
        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light border border-light">
            <div class="d-flex align-items-center gap-3">
                <!-- Avatar / Initials -->
                <?php if (!empty($sub['avatar'])): ?>
                    <img src="<?= url($sub['avatar']) ?>" alt="Avatar" class="rounded-circle" style="width:40px;height:40px;object-fit:cover;">
                <?php else: 
                    $name = $sub['student_name'] ?? 'Học viên';
                    $words = explode(' ', trim($name));
                    $initial = count($words) >= 2
                        ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
                        : mb_strtoupper(mb_substr($name,0,2));
                    $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                    $bg = $colors[crc32($name) % count($colors)];
                ?>
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width:40px;height:40px;background:<?= $bg ?>;font-size:.8rem;">
                        <?= $initial ?>
                    </div>
                <?php endif; ?>

                <!-- Nội dung -->
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <span class="fw-bold text-dark"><?= e($sub['student_name']) ?></span>
                        <span class="badge bg-secondary text-white px-2 py-1 rounded small" style="font-size:0.65rem;">Task <?= $sub['task_num'] ?></span>
                        <span class="text-secondary small fw-medium" style="font-size:0.75rem;">📊 <?= $sub['word_count'] ?> từ</span>
                    </div>
                    <div class="text-secondary small" style="font-size: 0.72rem;">
                        <span class="material-symbols-outlined align-middle fs-6 me-1" style="font-size:0.8rem;">schedule</span>
                        Nộp lúc: <?= date('d/m/Y H:i', strtotime($sub['submitted_at'])) ?>
                    </div>
                </div>
            </div>

            <!-- Nút chấm -->
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/grade-writing/' . $sub['submission_id']) ?>"
               class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="font-size:.82rem;">
                <span class="material-symbols-outlined fs-5">rate_review</span>
                Chấm điểm
            </a>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endforeach; ?>

<?php endif; ?>
