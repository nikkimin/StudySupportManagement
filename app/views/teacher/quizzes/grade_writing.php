<?php
/**
 * Teacher - Chấm bài viết (Writing v2) với Rubric IELTS 4 tiêu chí
 * @var array $submission  Dữ liệu từ getWritingSubmissionById()
 */
$sub = $submission ?? [];
$pdfUrl = $sub['pdf_url'] ?? '';
?>

<style>
    .writing-panel {
        background: white;
        border: 1.5px solid var(--outline-variant);
        border-radius: 12px;
        padding: 24px;
        height: 100%;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    .answer-box {
        background: var(--surface-container-low);
        border: 1.5px solid var(--outline-variant);
        border-radius: 8px;
        padding: 16px;
        font-size: .95rem;
        line-height: 1.8;
        white-space: pre-wrap;
        min-height: 250px;
    }
    .embed-box {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--outline-variant);
        height: 350px;
    }
    /* Band scores buttons group */
    .band-btn-group {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        margin-top: 6px;
    }
    .band-btn {
        padding: 4px 8px;
        font-size: 0.72rem;
        font-weight: 700;
        border: 1px solid var(--outline-variant);
        background: white;
        color: var(--on-surface-variant);
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.15s;
    }
    .band-btn:hover {
        border-color: var(--primary);
        background-color: var(--primary-container);
    }
    .band-btn.active {
        background-color: var(--primary);
        border-color: var(--primary);
        color: white;
    }
</style>



<?php if (!empty($isEdit)): ?>
    <div class="alert alert-warning border-0 rounded-4 shadow-sm p-3 mb-4 d-flex align-items-center gap-3">
        <span class="material-symbols-outlined text-warning fs-3">history_edu</span>
        <div>
            <div class="fw-bold text-dark">Chế độ: Chỉnh sửa điểm bài viết đã chấm</div>
            <div class="small text-secondary">
                Bài viết này đã được chấm vào lúc <strong><?= !empty($sub['graded_at']) ? date('d/m/Y H:i', strtotime($sub['graded_at'])) : '—' ?></strong>.
                Band điểm hiện tại: <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-0.5"><?= $sub['score'] ?? '-' ?> / 9.0</span>.
                Mọi thay đổi sẽ được cập nhật lại vào điểm thi của học viên và ghi vết kiểm toán.
            </div>
        </div>
    </div>
<?php endif; ?>

<div class="mb-4">
    <p class="text-secondary mb-0" style="font-size:.88rem;">
        Đề: <span class="fw-bold"><?= e($sub['quiz_title'] ?? '') ?></span> &nbsp;&bull;&nbsp;
        Học viên: <span class="fw-bold text-dark"><?= e($sub['student_name'] ?? '') ?></span> &nbsp;&bull;&nbsp;
        Task: <span class="badge bg-secondary">Task <?= $sub['task_num'] ?></span>
    </p>
</div>

<div class="row g-4 align-items-start">
    
    <!-- Left Column: PDF prompt + Student Answer -->
    <div class="col-12 col-lg-7">
        <div class="writing-panel shadow-sm">
            
            <!-- Đề bài PDF -->
            <h6 class="fw-bold mb-2 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined">description</span> Đề bài đính kèm
            </h6>
            <?php if (has_valid_pdf($pdfUrl)): ?>
                <div class="embed-box mb-3">
                    <iframe src="<?= url($pdfUrl) ?>#toolbar=1" width="100%" height="100%" style="border:none;"></iframe>
                </div>
            <?php else: ?>
                <div class="border border-dashed rounded-4 p-3 text-center bg-light mb-3">
                    <span class="material-symbols-outlined text-warning mb-1" style="font-size: 2rem;">file_present</span>
                    <div class="fw-bold text-dark small">Không tìm thấy file đề bài PDF</div>
                    <div class="text-muted" style="font-size: 0.78rem;">Đề bài chưa có file PDF đính kèm hoặc file không còn tồn tại trên hệ thống.</div>
                </div>
            <?php endif; ?>

            <!-- Bài viết của học sinh -->
            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mt-2">
                <h6 class="fw-bold m-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined">edit_note</span> Bài làm của học viên
                </h6>
                <span class="text-secondary small fw-bold">📊 Số từ: <strong class="text-dark fs-6"><?= (int)$sub['word_count'] ?></strong> từ</span>
            </div>
            
            <div class="answer-box shadow-3xs"><?= e($sub['answer_text'] ?? '') ?></div>
        </div>
    </div>

    <!-- Right Column: Rubric Grading Form -->
    <div class="col-12 col-lg-5">
        <div class="writing-panel shadow-sm" style="position:sticky;top:80px;">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined text-success">fact_check</span> Rubric chấm điểm IELTS
            </h6>

            <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/grade-writing') ?>" id="gradingForm">
                <?= csrfField() ?>
                <input type="hidden" name="submission_id" value="<?= (int)$sub['id'] ?>">

                <!-- 1. Task Achievement / Response -->
                <div class="mb-3">
                    <label class="form-label fw-bold small mb-1">1. Task Achievement (TA) / Task Response (TR)</label>
                    <input type="number" step="0.5" min="0" max="9" name="score_task_achievement" id="score_ta" class="form-control form-control-sm mb-1" placeholder="Band score (e.g. 7.0)" required value="<?= e($sub['score_task_achievement'] ?? '') ?>" onchange="calculateOverallScore()">
                    <div class="band-btn-group" data-target="score_ta">
                        <?php for ($b = 0; $b <= 9; $b += 0.5): ?>
                            <button type="button" class="band-btn <?= ($sub['score_task_achievement'] ?? -1) == $b ? 'active' : '' ?>" onclick="setBand('score_ta', <?= $b ?>)"><?= $b ?></button>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- 2. Coherence & Cohesion -->
                <div class="mb-3">
                    <label class="form-label fw-bold small mb-1">2. Coherence & Cohesion (CC)</label>
                    <input type="number" step="0.5" min="0" max="9" name="score_coherence" id="score_cc" class="form-control form-control-sm mb-1" placeholder="Band score (e.g. 6.5)" required value="<?= e($sub['score_coherence'] ?? '') ?>" onchange="calculateOverallScore()">
                    <div class="band-btn-group" data-target="score_cc">
                        <?php for ($b = 0; $b <= 9; $b += 0.5): ?>
                            <button type="button" class="band-btn <?= ($sub['score_coherence'] ?? -1) == $b ? 'active' : '' ?>" onclick="setBand('score_cc', <?= $b ?>)"><?= $b ?></button>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- 3. Lexical Resource -->
                <div class="mb-3">
                    <label class="form-label fw-bold small mb-1">3. Lexical Resource (LR)</label>
                    <input type="number" step="0.5" min="0" max="9" name="score_lexical" id="score_lr" class="form-control form-control-sm mb-1" placeholder="Band score (e.g. 7.0)" required value="<?= e($sub['score_lexical'] ?? '') ?>" onchange="calculateOverallScore()">
                    <div class="band-btn-group" data-target="score_lr">
                        <?php for ($b = 0; $b <= 9; $b += 0.5): ?>
                            <button type="button" class="band-btn <?= ($sub['score_lexical'] ?? -1) == $b ? 'active' : '' ?>" onclick="setBand('score_lr', <?= $b ?>)"><?= $b ?></button>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- 4. Grammatical Range & Accuracy -->
                <div class="mb-3">
                    <label class="form-label fw-bold small mb-1">4. Grammatical Range & Accuracy (GRA)</label>
                    <input type="number" step="0.5" min="0" max="9" name="score_grammar" id="score_gra" class="form-control form-control-sm mb-1" placeholder="Band score (e.g. 6.0)" required value="<?= e($sub['score_grammar'] ?? '') ?>" onchange="calculateOverallScore()">
                    <div class="band-btn-group" data-target="score_gra">
                        <?php for ($b = 0; $b <= 9; $b += 0.5): ?>
                            <button type="button" class="band-btn <?= ($sub['score_grammar'] ?? -1) == $b ? 'active' : '' ?>" onclick="setBand('score_gra', <?= $b ?>)"><?= $b ?></button>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Overall score display -->
                <div class="my-4 p-3 bg-light rounded-3 border d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-dark">Điểm tổng kết ước tính:</span>
                    <span class="fs-5 fw-extrabold text-success" id="overallDisplay"><?= isset($sub['score']) ? $sub['score'] . ' / 9' : '— / 9' ?></span>
                </div>

                <!-- Feedback -->
                <div class="mb-4">
                    <label class="form-label fw-bold small">Nhận xét chi tiết & Phản hồi</label>
                    <textarea name="feedback" class="form-control form-control-custom" rows="4" placeholder="Viết nhận xét về ngữ pháp, từ vựng, cách triển khai ý..."><?= e($sub['feedback'] ?? '') ?></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success rounded-pill fw-bold py-2 shadow-sm d-flex align-items-center justify-content-center gap-1">
                        <span class="material-symbols-outlined fs-5"><?= !empty($isEdit) ? 'published_with_changes' : 'save' ?></span>
                        <?= !empty($isEdit) ? 'Cập nhật kết quả chấm' : 'Lưu kết quả chấm' ?>
                    </button>
                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/pending-writing' . (!empty($isEdit) ? '?tab=graded' : '')) ?>" class="btn btn-light rounded-pill fw-bold py-2 border">
                        Hủy bỏ
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function setBand(inputId, val) {
        document.getElementById(inputId).value = val;
        
        // Cập nhật active style cho các nút
        const btnGroup = document.querySelector(`.band-btn-group[data-target="${inputId}"]`);
        btnGroup.querySelectorAll('.band-btn').forEach(btn => {
            btn.classList.toggle('active', parseFloat(btn.textContent) === val);
        });

        calculateOverallScore();
    }

    function calculateOverallScore() {
        const ta = parseFloat(document.getElementById('score_ta').value) || 0;
        const cc = parseFloat(document.getElementById('score_cc').value) || 0;
        const lr = parseFloat(document.getElementById('score_lr').value) || 0;
        const gra = parseFloat(document.getElementById('score_gra').value) || 0;

        if (ta > 0 && cc > 0 && lr > 0 && gra > 0) {
            const avg = (ta + cc + lr + gra) / 4;
            // Làm tròn theo tiêu chuẩn IELTS: ví dụ 6.25 -> 6.5, 6.125 -> 6.0, 6.75 -> 7.0
            const fractionalPart = avg - Math.floor(avg);
            let rounded = Math.floor(avg);
            if (fractionalPart >= 0.75) {
                rounded += 1.0;
            } else if (fractionalPart >= 0.25) {
                rounded += 0.5;
            }
            document.getElementById('overallDisplay').textContent = rounded.toFixed(1) + ' / 9';
        } else {
            document.getElementById('overallDisplay').textContent = '— / 9';
        }
    }

    // Sync input updates to buttons
    document.querySelectorAll('input[id^="score_"]').forEach(input => {
        input.addEventListener('input', function() {
            const val = parseFloat(this.value);
            const targetId = this.id;
            const btnGroup = document.querySelector(`.band-btn-group[data-target="${targetId}"]`);
            if (btnGroup) {
                btnGroup.querySelectorAll('.band-btn').forEach(btn => {
                    btn.classList.toggle('active', parseFloat(btn.textContent) === val);
                });
            }
            calculateOverallScore();
        });
    });
</script>
