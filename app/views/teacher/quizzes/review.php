<?php
/**
 * Teacher - Xem chi tiết bài làm của học sinh (v2)
 * @var array $attempt
 * @var array $quiz
 * @var string $studentName
 * @var string $className
 * @var array $writingSubmissions
 */
$className = $className ?? 'Chung / Tự do';
$score   = (float) ($attempt['score'] ?? 0);
$total   = (int) ($attempt['total_questions'] ?? 0);
$correct = (int) ($attempt['correct_count'] ?? 0);
$passed  = $score >= (float) ($attempt['pass_score'] ?? 5.0);
$pct     = $total > 0 ? round(($correct / $total) * 100) : 0;
$skill   = $quiz['skill_type'] ?? '';
?>

<style>
    /* Split layout */
    .split-container {
        display: flex;
        gap: 24px;
        height: calc(100vh - 240px);
        min-height: 550px;
    }
    .split-left {
        flex: 1.2;
        background: var(--surface-container-low);
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        gap: 16px;
        overflow-y: auto;
    }
    .split-right {
        flex: 1;
        background: white;
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 20px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }
    .embed-box {
        flex: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--outline-variant);
    }
    .answer-card {
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        padding: 12px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .answer-card.correct {
        border-left: 4px solid #2E7D32;
        background-color: rgba(46, 125, 80, 0.03);
    }
    .answer-card.incorrect {
        border-left: 4px solid #C62828;
        background-color: rgba(198, 40, 40, 0.03);
    }
</style>

<!-- Header kết quả -->
<div class="card-custom mb-4 shadow-sm p-4" style="border-left:6px solid <?= $passed ? '#2E7D32' : '#C62828' ?>;">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <span class="text-secondary small fw-semibold"><?= e($className) ?> &bull; <?= e($attempt['quiz_title']) ?></span>
            <div class="fw-bold fs-5 text-dark mt-1 d-flex align-items-center">
                <span class="material-symbols-outlined fs-4 align-middle me-1" style="color:<?= $passed ? '#2E7D32' : '#C62828' ?>;">
                    <?= $passed ? 'check_circle' : 'cancel' ?>
                </span>
                Học viên: <?= e($studentName) ?>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill px-3 py-2 fs-6 fw-bolder" style="background:<?= $passed ? 'rgba(46,125,50,0.1)' : 'rgba(198,40,40,0.1)' ?>;color:<?= $passed ? '#2E7D32' : '#C62828' ?>;">
                <?= $passed ? 'ĐẠT' : 'CHƯA ĐẠT' ?>
            </span>
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}/submissions") ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 0.8rem;">
                <span class="material-symbols-outlined fs-5">assignment_turned_in</span> Sổ điểm
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mt-3 border-top pt-3">
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-2 text-center bg-light border border-light">
                <div class="fw-bolder fs-4" style="color:<?= $passed ? '#2E7D32' : '#C62828' ?>;">
                    <?= $score !== null ? $score : 'Chờ chấm' ?>
                    <span class="text-secondary small" style="font-size:.8rem;">/9.0</span>
                </div>
                <div class="text-muted small" style="font-size:.72rem;font-weight:600;">Điểm tổng kết</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-2 text-center bg-light border border-light">
                <?php if ($skill === 'writing'): ?>
                    <div class="fw-bolder fs-4">—</div>
                <?php else: ?>
                    <div class="fw-bolder fs-4"><?= $correct ?><span class="text-secondary small" style="font-size:.8rem;">/<?= $total ?></span></div>
                <?php endif; ?>
                <div class="text-muted small" style="font-size:.72rem;font-weight:600;">Số câu đúng</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-2 text-center bg-light border border-light">
                <?php if ($skill === 'writing'): ?>
                    <div class="fw-bolder fs-4">—</div>
                <?php else: ?>
                    <div class="fw-bolder fs-4"><?= $pct ?>%</div>
                <?php endif; ?>
                <div class="text-muted small" style="font-size:.72rem;font-weight:600;">Tỷ lệ câu đúng</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-2 text-center bg-light border border-light">
                <div class="fw-bolder fs-5 text-dark" style="padding: 2px 0;"><?= $attempt['submitted_at'] ? date('d/m/Y H:i', strtotime($attempt['submitted_at'])) : '—' ?></div>
                <div class="text-muted small" style="font-size:.72rem;font-weight:600;">Thời gian nộp</div>
            </div>
        </div>
    </div>
</div>

<!-- Split View container -->
<div class="split-container">
    
    <!-- Left column: PDF & Audio -->
    <div class="split-left">
        <h6 class="fw-bold m-0 d-flex align-items-center gap-2 border-bottom pb-2">
            <span class="material-symbols-outlined text-primary">picture_as_pdf</span> Tài liệu đề thi
        </h6>
        
        <?php if ($skill === 'listening' && !empty($quiz['audio_url'])): ?>
            <div class="p-2 bg-white rounded border">
                <audio src="<?= url($quiz['audio_url']) ?>" controls class="w-100"></audio>
            </div>
        <?php endif; ?>

        <?php $reviewPdf = !empty($attempt['pdf_url']) ? $attempt['pdf_url'] : ($quiz['pdf_url'] ?? ''); ?>
        <?php if (has_valid_pdf($reviewPdf)): ?>
            <div class="embed-box">
                <iframe src="<?= url($reviewPdf) ?>#toolbar=1" width="100%" height="100%" style="border:none;"></iframe>
            </div>
        <?php else: ?>
            <div class="border border-dashed rounded-4 p-4 text-center bg-light my-auto">
                <span class="material-symbols-outlined text-warning mb-2" style="font-size: 2.5rem;">file_present</span>
                <h6 class="fw-bold text-dark mb-1">Chưa có file đề thi PDF</h6>
                <p class="text-muted small mb-0">Tài liệu đề thi chưa được tải lên hoặc file không còn tồn tại trên hệ thống.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Right column: Answers Review -->
    <div class="split-right">
        
        <?php if ($skill === 'writing'): ?>
            <!-- Writing Tasks Review -->
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined text-secondary">edit_note</span> Nội dung bài viết học sinh
            </h6>
            
            <?php if (empty($writingSubmissions)): ?>
                <div class="text-center py-5 text-muted">
                    Học sinh chưa nộp bài viết nào.
                </div>
            <?php else: ?>
                <?php foreach ($writingSubmissions as $ws): 
                    $graded = $ws['graded_at'] !== null;
                ?>
                    <div class="card p-3 mb-4 bg-light border-light shadow-2xs">
                        <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                            <span class="fw-bold text-primary">Task <?= $ws['task_num'] ?></span>
                            <span class="text-secondary small fw-medium">📊 Số từ: <strong><?= $ws['word_count'] ?> từ</strong></span>
                        </div>
                        
                        <div class="p-3 bg-white border rounded-3 mb-3" style="white-space: pre-wrap; font-size: 0.9rem; line-height: 1.6;">
                            <?= e($ws['answer_text']) ?>
                        </div>

                        <?php if ($graded): ?>
                            <div class="bg-success-container text-success p-3 rounded-3 border border-success-subtle mb-1">
                                <div class="row g-2 text-center mb-3">
                                    <div class="col-6 col-sm-3 border-end">
                                        <div class="small fw-semibold">Task Achievement</div>
                                        <div class="fw-bold text-dark fs-5"><?= $ws['score_task_achievement'] ?></div>
                                    </div>
                                    <div class="col-6 col-sm-3 border-end">
                                        <div class="small fw-semibold">Coherence & Cohesion</div>
                                        <div class="fw-bold text-dark fs-5"><?= $ws['score_coherence'] ?></div>
                                    </div>
                                    <div class="col-6 col-sm-3 border-end">
                                        <div class="small fw-semibold">Lexical Resource</div>
                                        <div class="fw-bold text-dark fs-5"><?= $ws['score_lexical'] ?></div>
                                    </div>
                                    <div class="col-6 col-sm-3">
                                        <div class="small fw-semibold">Grammatical Range</div>
                                        <div class="fw-bold text-dark fs-5"><?= $ws['score_grammar'] ?></div>
                                    </div>
                                </div>
                                <div class="border-top pt-2">
                                    <div class="fw-bold small mb-1 text-dark">Nhận xét của giáo viên:</div>
                                    <p class="mb-0 text-secondary small" style="white-space: pre-wrap;"><?= e($ws['feedback'] ?: 'Không có nhận xét.') ?></p>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="bg-warning-container text-warning p-3 rounded-3 border border-warning-subtle text-center">
                                <span class="material-symbols-outlined fs-5 align-middle me-1">rate_review</span>
                                <span class="fw-bold small">Đang chờ chấm bài.</span>
                                <div class="mt-2">
                                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/grade-writing/{$ws['id']}") ?>" class="btn btn-sm btn-warning fw-bold rounded-pill px-3">
                                        Chấm điểm ngay
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>

        <?php else: ?>
            <!-- Listening / Reading Answers Review -->
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined text-success">task_alt</span> Chi tiết bài làm
            </h6>

            <?php if (empty($attempt['answers'])): ?>
                <div class="text-center py-5 text-muted">Chưa có câu trả lời nào được ghi lại.</div>
            <?php else: ?>
                <?php 
                // Group answers by Part
                $partsGrouped = [];
                foreach ($attempt['answers'] as $ans) {
                    $pTitle = $ans['part_title'] ?: 'Part ' . ($ans['part_order'] ?? 1);
                    $partsGrouped[$pTitle][$ans['section_title']][] = $ans;
                }

                $globalNum = 0;
                foreach ($partsGrouped as $pTitle => $sections): ?>
                    <div class="mb-4">
                        <h6 class="fw-bold text-primary mb-2 d-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-5">layers</span> <?= e($pTitle) ?>
                        </h6>
                        
                        <?php foreach ($sections as $sTitle => $answersList): ?>
                            <div class="bg-light p-3 rounded-3 border mb-3">
                                <div class="fw-bold text-dark small mb-2 border-bottom pb-1"><?= e($sTitle) ?></div>
                                
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($answersList as $ans): 
                                        $globalNum++;
                                        $isCorrect = (int)($ans['is_correct'] ?? 0);
                                    ?>
                                        <div class="answer-card m-0 <?= $isCorrect ? 'correct' : 'incorrect' ?>">
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center fw-bold" style="width:24px;height:24px;font-size:0.7rem;"><?= $globalNum ?></span>
                                                <span class="small">
                                                    Học sinh chọn: 
                                                    <strong class="<?= $isCorrect ? 'text-success' : 'text-danger' ?>">
                                                        <?= $ans['student_answer'] ? e($ans['student_answer']) : 'Bỏ trống' ?>
                                                    </strong>
                                                </span>
                                            </div>
                                            
                                            <div class="d-flex align-items-center gap-3">
                                                <?php if (!$isCorrect): ?>
                                                    <span class="small text-muted">Đáp án đúng: <strong class="text-success"><?= e($ans['correct_answer'] ?? 'N/A') ?></strong></span>
                                                <?php endif; ?>
                                                <span class="material-symbols-outlined" style="color:<?= $isCorrect ? '#2E7D32' : '#C62828' ?>; font-size: 1.2rem;">
                                                    <?= $isCorrect ? 'check_circle' : 'cancel' ?>
                                                </span>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
