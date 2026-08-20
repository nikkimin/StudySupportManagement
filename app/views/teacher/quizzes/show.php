<?php
/**
 * Teacher - Chi tiết bài kiểm tra trắc nghiệm
 * @var array  $quiz
 * @var string $className
 */
$quiz      = $quiz      ?? [];
$className = $className ?? '';
?>
<!-- Breadcrumb -->
<nav class="mb-4">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>" class="text-decoration-none fw-medium text-outline d-inline-flex align-items-center gap-1" style="font-size:.9rem;">
        <span class="material-symbols-outlined fs-6">arrow_back</span> Quay lại danh sách
    </a>
</nav>

<!-- Header -->
<div class="card-custom mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge rounded-pill px-3 py-1" style="font-size:.7rem;font-weight:700;background:<?= $quiz['is_active'] ? 'rgba(26,52,100,.1)' : 'rgba(186,26,26,.1)' ?>;color:<?= $quiz['is_active'] ? 'var(--primary)' : 'var(--error)' ?>;">
                    <?= $quiz['is_active'] ? '● Đang mở' : '● Tạm ẩn' ?>
                </span>
                <span class="text-outline" style="font-size:.8rem;">
                    <span class="material-symbols-outlined fs-6 align-middle">school</span>
                    <?= e($className) ?>
                </span>
            </div>
            <h2 class="fw-bolder mb-1" style="font-size:1.6rem;letter-spacing:-.5px;"><?= e($quiz['title']) ?></h2>
            <?php if ($quiz['description']): ?>
                <p class="text-outline mb-0" style="font-size:.9rem;"><?= e($quiz['description']) ?></p>
            <?php endif; ?>
        </div>
        <div class="d-flex gap-2 flex-shrink-0 flex-wrap">
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}/submissions") ?>" class="btn rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1 text-white" style="background:var(--primary);font-size:.85rem;box-shadow:0 4px 12px rgba(26,52,100,.2);">
                <span class="material-symbols-outlined fs-6">assignment_turned_in</span> Xem kết quả HS
            </a>
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/pending-writing') ?>" class="btn rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="background:rgba(186,26,26,.1);color:var(--error);font-size:.85rem;">
                <span class="material-symbols-outlined fs-6">rate_review</span> Chấm bài viết
            </a>
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/edit/{$quiz['id']}") ?>" class="btn rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:.85rem;">
                <span class="material-symbols-outlined fs-6">edit</span> Sửa
            </a>
            <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/toggle/{$quiz['id']}") ?>">
                <button class="btn rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="background:var(--surface-container-high);font-size:.85rem;" type="submit">
                    <span class="material-symbols-outlined fs-6"><?= $quiz['is_active'] ? 'visibility_off' : 'visibility' ?></span>
                    <?= $quiz['is_active'] ? 'Tạm ẩn' : 'Kích hoạt' ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mt-3">
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:1.3rem;color:var(--primary);"><?= count($quiz['all_questions'] ?? []) ?></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Câu hỏi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:1.3rem;"><?= (int)($quiz['duration_minutes'] ?? $quiz['time_limit'] ?? 0) ?> phút</div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Thời gian</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:1.3rem;"><?= $quiz['pass_score'] ?></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Điểm đạt</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-3 text-center" style="background:var(--surface-container-low);">
                <div class="fw-bolder" style="font-size:1.3rem;"><?= (int)$quiz['max_attempts'] ?></div>
                <div class="text-outline" style="font-size:.72rem;font-weight:600;">Lần làm tối đa</div>
            </div>
        </div>
    </div>
</div>

<!-- Danh sách câu hỏi -->
<h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
    <span class="material-symbols-outlined text-primary-custom fs-5">help</span>
    Nội dung câu hỏi
</h5>

<?php
$labels  = ['A','B','C','D','E','F','G','H'];
$globalN = 0;

// Helper render 1 câu hỏi
function renderQuestion(array $q, int $num, array $labels): void { ?>
<div class="card-custom mb-3">
    <div class="d-flex align-items-start gap-3">
        <span class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 text-white fw-bold"
              style="width:32px;height:32px;background:var(--primary);font-size:.75rem;"><?= $num ?></span>
        <div class="flex-grow-1">
            <p class="fw-bold mb-3" style="font-size:1rem;"><?= e($q['question_text']) ?></p>
            <?php foreach ($q['options'] as $oi => $opt):
                $isCorrect = (int)$opt['is_correct'];
            ?>
            <div class="d-flex align-items-center gap-2 mb-2 rounded-3 px-3 py-2"
                 style="background:<?= $isCorrect ? 'rgba(60,105,52,.1)' : 'var(--surface-container-low)' ?>;border:1px solid <?= $isCorrect ? 'rgba(60,105,52,.3)' : 'transparent' ?>;">
                <span class="fw-bold" style="font-size:.8rem;color:var(--outline);min-width:22px;"><?= $labels[$oi] ?? ($oi+1) ?>.</span>
                <span class="flex-grow-1" style="font-size:.9rem;"><?= e($opt['option_text']) ?></span>
                <?php if ($isCorrect): ?>
                    <span class="material-symbols-outlined" style="color:var(--secondary);font-size:1.1rem;" title="Đáp án đúng">check_circle</span>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php }

// Sections + câu hỏi trong section
foreach ($quiz['sections'] ?? [] as $sec):
    $contentType = $sec['content_type'] ?? 'none';
    $secTitle    = $sec['title'] ?? '';
    $secInstr    = $sec['instruction'] ?? '';
?>
<div class="card-custom mb-4" style="border-left:4px solid var(--primary);">
    <div class="d-flex align-items-center gap-2 mb-3">
        <span class="material-symbols-outlined" style="color:var(--primary);font-size:1.1rem;">
            <?= $contentType === 'audio' ? 'headphones' : ($contentType === 'text' ? 'menu_book' : 'segment') ?>
        </span>
        <span class="fw-bold" style="font-size:.95rem;"><?= $secTitle ? e($secTitle) : 'Section' ?></span>
        <?php if ($secInstr): ?>
        <span class="text-outline" style="font-size:.8rem;"><?= e($secInstr) ?></span>
        <?php endif; ?>
    </div>

    <?php if ($contentType === 'audio' && !empty($sec['audio_url'])):
        $embedSrc = embedUrl($sec['audio_url']);
    ?>
    <div class="mb-3 rounded-3 overflow-hidden" style="background:#000;position:relative;padding-top:40%;">
        <iframe src="<?= e($embedSrc) ?>"
                style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;"
                allowfullscreen allow="autoplay; encrypted-media" loading="lazy"></iframe>
    </div>
    <?php elseif ($contentType === 'text' && !empty($sec['content_text'])): ?>
    <div class="p-3 rounded-3 mb-3" style="background:var(--surface-container-low);font-size:.9rem;line-height:1.8;white-space:pre-wrap;"><?= e($sec['content_text']) ?></div>
    <?php endif; ?>

    <?php foreach ($sec['questions'] ?? [] as $q):
        $globalN++;
        renderQuestion($q, $globalN, $labels);
    endforeach; ?>
</div>
<?php endforeach;

// Câu hỏi không thuộc section
foreach ($quiz['questions'] ?? [] as $q):
    $globalN++;
    renderQuestion($q, $globalN, $labels);
endforeach;

if ($globalN === 0): ?>
<div class="card-custom text-center py-5 text-outline">
    <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem;">help_outline</span>
    Chưa có câu hỏi nào.
</div>
<?php endif; ?>
