<?php
/**
 * Teacher - Chấm bài viết (Writing)
 * @var array $submission  Dữ liệu từ getWritingSubmissionById()
 */
$sub = $submission ?? [];
$imageUrl = (string)($sub['image_url'] ?? '');
$embedImg = $imageUrl !== '' ? (embedUrl($imageUrl) ?? '') : '';
?>
<style>
.writing-panel {
    background: white;
    border: 1.5px solid var(--outline-variant);
    border-radius: 8px;
    padding: 24px;
    height: 100%;
}
.answer-box {
    background: var(--surface-container-low);
    border: 1.5px solid var(--outline-variant);
    border-radius: 6px;
    padding: 16px;
    font-size: .9rem;
    line-height: 1.85;
    white-space: pre-wrap;
    min-height: 200px;
}
.score-btn {
    width: 40px; height: 36px;
    border: 1.5px solid var(--outline-variant);
    border-radius: 4px;
    background: white;
    font-size: .78rem; font-weight: 700;
    cursor: pointer; transition: all .15s;
    color: var(--on-surface-variant);
}
.score-btn:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-container); }
.score-btn.active { border-color: var(--primary); background: var(--primary); color: white; }
</style>

<!-- Breadcrumb -->
<nav class="mb-4">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/pending-writing') ?>"
       class="text-decoration-none fw-medium text-outline d-inline-flex align-items-center gap-1"
       style="font-size:.9rem;">
        <span class="material-symbols-outlined fs-6">arrow_back</span> Danh sách chờ chấm
    </a>
</nav>

<div class="d-flex align-items-start justify-content-between gap-3 mb-4 flex-wrap">
    <div>
        <h2 class="fw-bolder mb-1" style="font-size:1.6rem;letter-spacing:-.5px;">
            <span class="material-symbols-outlined align-middle me-2 text-primary-custom">rate_review</span>
            Chấm bài viết
        </h2>
        <p class="text-outline mb-0" style="font-size:.88rem;">
            <?= e($sub['quiz_title'] ?? '') ?> &nbsp;·&nbsp;
            <span class="fw-bold"><?= e($sub['student_name'] ?? '') ?></span>
        </p>
    </div>
    <?php if ($sub['graded_at'] ?? null): ?>
    <span class="badge rounded-pill px-3 py-2 fw-bold" style="background:rgba(26,52,100,.1);color:var(--primary);font-size:.82rem;">
        <span class="material-symbols-outlined align-middle" style="font-size:.9rem;">check_circle</span>
        Đã chấm — <?= number_format((float)$sub['score'], 1) ?>/10
    </span>
    <?php endif; ?>
</div>

<div class="row g-4 align-items-start">

    <!-- ── Cột trái: đề bài + bài viết ── -->
    <div class="col-12 col-lg-7">
        <div class="writing-panel">

            <!-- Đề bài -->
            <h6 class="fw-bolder mb-3 d-flex align-items-center gap-2" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.06em;color:var(--outline);">
                <span class="material-symbols-outlined" style="font-size:1rem;">help</span>
                Đề bài
            </h6>
            <p class="fw-bold mb-3" style="font-size:1rem;line-height:1.6;"><?= e($sub['question_text'] ?? '') ?></p>

            <!-- Hình ảnh đề bài (nếu có) -->
            <?php if ($imageUrl !== ''): ?>
            <?php
            $isFrame = $embedImg !== '' && (str_contains($embedImg, 'drive.google.com') || str_contains($embedImg, 'youtube'));
            $imgSrc  = $isFrame ? $embedImg : (str_starts_with($imageUrl, 'http') ? $imageUrl : url($imageUrl));
            ?>
            <div class="mb-3 rounded-3 overflow-hidden" style="border:1px solid var(--outline-variant);">
                <?php if ($isFrame): ?>
                <div style="position:relative;padding-top:56.25%;">
                    <iframe src="<?= e($imgSrc) ?>"
                            style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;"
                            allowfullscreen loading="lazy"></iframe>
                </div>
                <?php else: ?>
                <img src="<?= e($imgSrc) ?>" alt="Hình ảnh đề bài" class="img-fluid w-100"
                     style="object-fit:contain;max-height:320px;">
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <?php if ((int)($sub['min_words'] ?? 0) > 0): ?>
            <p class="fw-medium mb-3" style="font-size:.78rem;color:var(--outline);">
                <span class="material-symbols-outlined align-middle" style="font-size:.9rem;">info</span>
                Yêu cầu tối thiểu: <strong><?= (int)$sub['min_words'] ?> từ</strong>
            </p>
            <?php endif; ?>

            <hr style="border-color:var(--outline-variant);">

            <!-- Bài viết của học sinh -->
            <h6 class="fw-bolder mb-2 d-flex align-items-center gap-2" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.06em;color:var(--outline);">
                <span class="material-symbols-outlined" style="font-size:1rem;">edit_note</span>
                Bài viết của học sinh
            </h6>

            <div class="d-flex gap-3 mb-2 flex-wrap" style="font-size:.78rem;color:var(--outline);">
                <span>
                    <span class="material-symbols-outlined align-middle" style="font-size:.85rem;">format_list_numbered</span>
                    <strong><?= (int)$sub['word_count'] ?></strong> từ
                    <?php $minW = (int)($sub['min_words'] ?? 0); if ($minW > 0): ?>
                    <?php $wordOk = (int)$sub['word_count'] >= $minW; ?>
                    <span class="ms-1 badge rounded-pill" style="font-size:.7rem;background:<?= $wordOk ? 'rgba(26,52,100,.1)' : 'rgba(186,26,26,.1)' ?>;color:<?= $wordOk ? 'var(--primary)' : 'var(--error)' ?>;">
                        <?= $wordOk ? '✓ Đủ từ' : '✗ Thiếu từ' ?>
                    </span>
                    <?php endif; ?>
                </span>
                <span>
                    <span class="material-symbols-outlined align-middle" style="font-size:.85rem;">schedule</span>
                    Nộp lúc: <?= date('d/m/Y H:i', strtotime($sub['submitted_at'])) ?>
                </span>
            </div>

            <div class="answer-box"><?= e($sub['answer_text'] ?? '') ?></div>
        </div>
    </div>

    <!-- ── Cột phải: form chấm điểm ── -->
    <div class="col-12 col-lg-5">
        <div class="writing-panel" style="position:sticky;top:80px;">
            <h6 class="fw-bolder mb-3 d-flex align-items-center gap-2" style="font-size:.85rem;text-transform:uppercase;letter-spacing:.06em;color:var(--outline);">
                <span class="material-symbols-outlined" style="font-size:1rem;">grade</span>
                Chấm điểm
            </h6>

            <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/grade-writing') ?>">
                <input type="hidden" name="submission_id" value="<?= (int)$sub['id'] ?>">

                <!-- Điểm nhanh -->
                <div class="mb-3">
                    <label class="form-label fw-bold mb-2" style="font-size:.85rem;">Điểm <span class="text-danger">*</span> (thang 10)</label>
                    <div class="d-flex flex-wrap gap-1 mb-2">
                        <?php for ($s = 0; $s <= 10; $s += 0.5): ?>
                        <button type="button" class="score-btn <?= (float)($sub['score'] ?? -1) === $s ? 'active' : '' ?>"
                                onclick="setScore(<?= $s ?>)">
                            <?= $s == (int)$s ? $s : $s ?>
                        </button>
                        <?php endfor; ?>
                    </div>
                    <input type="number" name="score" id="scoreInput"
                           class="form-control form-control-custom"
                           min="0" max="10" step="0.5" required
                           value="<?= e((string)($sub['score'] ?? '')) ?>"
                           placeholder="Nhập điểm 0–10">
                </div>

                <!-- Nhận xét -->
                <div class="mb-4">
                    <label class="form-label fw-bold mb-2" style="font-size:.85rem;">
                        Nhận xét / Phản hồi
                    </label>
                    <textarea name="feedback" class="form-control form-control-custom" rows="6"
                              placeholder="Nhận xét về nội dung, ngữ pháp, từ vựng..."
                              style="resize:vertical;"><?= e($sub['feedback'] ?? '') ?></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit"
                            class="btn rounded-pill fw-bold py-2 text-white d-flex align-items-center justify-content-center gap-2"
                            style="background:var(--primary);box-shadow:0 4px 12px rgba(26,52,100,.25);">
                        <span class="material-symbols-outlined fs-6">save</span> Lưu điểm
                    </button>
                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/pending-writing') ?>"
                       class="btn rounded-pill fw-bold py-2 d-flex align-items-center justify-content-center gap-2"
                       style="background:var(--surface-container-high);color:var(--on-surface-variant);">
                        Bỏ qua
                    </a>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function setScore(val) {
    document.getElementById('scoreInput').value = val;
    document.querySelectorAll('.score-btn').forEach(btn => {
        btn.classList.toggle('active', parseFloat(btn.textContent) === val);
    });
}
// Sync quick-buttons when user types manually
document.getElementById('scoreInput').addEventListener('input', function() {
    const v = parseFloat(this.value);
    document.querySelectorAll('.score-btn').forEach(btn => {
        btn.classList.toggle('active', parseFloat(btn.textContent) === v);
    });
});
</script>
