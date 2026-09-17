<?php
/**
 * Student - Kết quả bài làm (v2)
 * @var array $attempt
 * @var array $writingSubmissions
 */
$score    = $attempt['score'] !== null ? (float) $attempt['score'] : null;
$total    = (int) $attempt['total_questions'];
$correct  = (int) $attempt['correct_count'];
$passed   = $score !== null && $score >= (float) $attempt['pass_score'];
$pct      = $total > 0 ? round(($correct / $total) * 100) : 0;
$skill    = $attempt['skill_type'] ?? '';
$showResult = (bool)($attempt['show_result'] ?? 0);

$writingTotal = count($writingSubmissions);
$writingGraded = count(array_filter($writingSubmissions, fn($w) => $w['score'] !== null));
$hasPending = $writingTotal > 0 && $writingGraded < $writingTotal;
$isPending = ($skill === 'writing' && $hasPending);
$isDisqualified = ($attempt['status'] ?? '') === 'disqualified';
$latestAppeal = $latestAppeal ?? null;
?>

<style>
    /* Split layout */
    .split-container {
        display: flex;
        gap: 16px;
        height: calc(100vh - 240px);
        min-height: 580px;
    }
    .split-left {
        flex: 1.8;
        background: var(--surface-container-low);
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow-y: auto;
    }
    .split-right {
        flex: 1;
        background: white;
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }
    .embed-box {
        flex: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--outline-variant);
        background: white;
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
<?php if ($isDisqualified): ?>
    <div class="rounded-4 p-4 p-md-5 mb-4 text-center text-white shadow-sm"
         style="background: linear-gradient(135deg, #ba1a1a 0%, #780000 100%);">
        <div class="mb-3">
            <span class="material-symbols-outlined" style="font-size:4.5rem;opacity:.95;">gavel</span>
        </div>
        <h2 class="fw-bolder mb-2" style="font-size:2rem;letter-spacing:-0.5px;">BÀI THI BỊ HỦY DO VI PHẠM QUY CHẾ</h2>
        <p class="mb-3 opacity-90 fw-medium" style="font-size:1rem;">
            <?= e($attempt['quiz_title']) ?>
        </p>
        <div class="d-inline-block bg-black bg-opacity-25 rounded-4 p-3 px-4 mb-4 text-start" style="max-width: 600px;">
            <div class="small text-warning fw-bold text-uppercase mb-1">
                <span class="material-symbols-outlined fs-6 align-middle me-1">warning</span>Lý do kỷ luật:
            </div>
            <div class="text-white fs-6">
                <?= e($attempt['disqualification_reason'] ?? 'Học viên vi phạm quy chế thi cử của trung tâm.') ?>
            </div>
            <div class="small opacity-75 mt-2">
                Thời gian xử lý: <?= !empty($attempt['disqualified_at']) ? date('d/m/Y H:i', strtotime($attempt['disqualified_at'])) : date('d/m/Y H:i') ?>
            </div>
        </div>
        <div class="d-flex justify-content-center gap-4 flex-wrap">
            <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:110px;">
                <div class="fw-bolder" style="font-size:1.8rem;">0.0</div>
                <div class="opacity-75" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Điểm ghi nhận (/9.0)</div>
            </div>
            <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:110px;">
                <div class="fw-bolder" style="font-size:1.8rem;">Vi phạm</div>
                <div class="opacity-75" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Trạng thái kỷ luật</div>
            </div>
        </div>
    </div>
<?php elseif ($isPending): ?>
    <div class="rounded-4 p-4 p-md-5 mb-4 text-center text-white shadow-sm"
         style="background: linear-gradient(135deg, #F49819 0%, #D9800A 100%);">
        <div class="mb-3">
            <span class="material-symbols-outlined" style="font-size:4.5rem;opacity:.95;">pending</span>
        </div>
        <h2 class="fw-bolder mb-2" style="font-size:2rem;letter-spacing:-0.5px;">Bài làm đang chờ chấm điểm</h2>
        <p class="mb-4 opacity-75 fw-medium" style="font-size:1rem;">
            <?= e($attempt['quiz_title']) ?>
        </p>
        <div class="d-flex justify-content-center gap-4 flex-wrap">
            <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:120px;">
                <div class="fw-bolder" style="font-size:1.6rem;"><?= $writingGraded ?> / <?= $writingTotal ?></div>
                <div class="opacity-75" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Task đã chấm</div>
            </div>
            <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:120px;">
                <div class="fw-bolder" style="font-size:1.6rem;">Chờ chấm</div>
                <div class="opacity-75" style="font-size:.75rem;font-weight:600;text-transform:uppercase;">Trạng thái</div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="rounded-4 p-4 p-md-5 mb-4 text-center text-white shadow-sm"
         style="background: <?= $passed ? 'linear-gradient(135deg,#16538E,#1698DC)' : 'linear-gradient(135deg,#ba1a1a,#93000a)' ?>;">
        <div class="mb-3">
            <span class="material-symbols-outlined" style="font-size:4.5rem;opacity:.95;">
                <?= $passed ? 'emoji_events' : 'sentiment_dissatisfied' ?>
            </span>
        </div>
        <?php if (!empty($attempt['is_practice'])): ?>
            <span class="badge rounded-pill px-3 py-2 mb-2" style="background:rgba(255,255,255,.2);font-size:0.8rem;">
                <span class="material-symbols-outlined align-middle fs-6 me-1">refresh</span>Bài luyện tập lại — không tính điểm chính thức
            </span>
        <?php endif; ?>
        <h2 class="fw-bolder mb-2" style="font-size:2rem;letter-spacing:-0.5px;"><?= $passed ? 'Chúc mừng! Bạn đã ĐẠT!' : 'Chưa đạt điểm yêu cầu' ?></h2>
        <p class="mb-4 opacity-75 fw-medium" style="font-size:1rem;">
            <?= e($attempt['quiz_title']) ?>
        </p>

        <div class="d-flex justify-content-center gap-4 flex-wrap">
            <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:110px;">
                <div class="fw-bolder" style="font-size:1.8rem;"><?= $score !== null ? $score : '—' ?></div>
                <div class="opacity-75" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Band điểm (/9.0)</div>
            </div>
            
            <?php if ($skill !== 'writing'): ?>
                <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:110px;">
                    <div class="fw-bolder" style="font-size:1.8rem;"><?= $correct ?> / <?= $total ?></div>
                    <div class="opacity-75" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Câu trả lời đúng</div>
                </div>
                <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:110px;">
                    <div class="fw-bolder" style="font-size:1.8rem;"><?= $pct ?>%</div>
                    <div class="opacity-75" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Tỷ lệ đúng</div>
                </div>
            <?php else: ?>
                <div class="rounded-4 p-3 px-4" style="background:rgba(255,255,255,.15);min-width:110px;">
                    <div class="fw-bolder" style="font-size:1.8rem;"><?= $writingGraded ?> / <?= $writingTotal ?></div>
                    <div class="opacity-75" style="font-size:.72rem;font-weight:600;text-transform:uppercase;">Task đã chấm</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<!-- Split View for PDF + Result Sheets -->
<div class="split-container">
    
    <!-- Left column: PDF đề thi -->
    <div class="split-left shadow-2xs">
        <h6 class="fw-bold m-0 d-flex align-items-center gap-2 border-bottom pb-2">
            <span class="material-symbols-outlined text-primary">picture_as_pdf</span> Tài liệu đề thi
        </h6>
        <?php $resultPdf = !empty($attempt['pdf_url']) ? $attempt['pdf_url'] : ($quiz['pdf_url'] ?? ''); ?>
        <?php if (has_valid_pdf($resultPdf)): ?>
            <div class="embed-box">
                <iframe src="<?= url($resultPdf) ?>#toolbar=1" width="100%" height="100%" style="border:none;"></iframe>
            </div>
        <?php else: ?>
            <div class="border border-dashed rounded-4 p-4 text-center bg-light my-auto">
                <span class="material-symbols-outlined text-warning mb-2" style="font-size: 2.5rem;">file_present</span>
                <h6 class="fw-bold text-dark mb-1">Chưa có file đề thi PDF</h6>
                <p class="text-muted small mb-0">Tài liệu đề thi chưa được tải lên hoặc file không còn tồn tại trên hệ thống.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Right column: Correct Answers or Essays -->
    <div class="split-right shadow-2xs">
        
        <?php if ($skill === 'writing'): ?>
            <!-- Writing Tasks & Rubric scores -->
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined text-secondary">edit_note</span> Kết quả bài viết của bạn
            </h6>

            <?php foreach ($writingSubmissions as $ws): 
                $graded = $ws['graded_at'] !== null;
            ?>
                <div class="card p-3 mb-3 bg-light border-light shadow-2xs">
                    <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-2">
                        <span class="fw-bold text-primary">Task <?= $ws['task_num'] ?></span>
                        <span class="text-secondary small fw-semibold">📊 Số từ: <?= $ws['word_count'] ?> từ</span>
                    </div>
                    
                    <div class="p-3 bg-white border rounded-3 mb-3" style="white-space: pre-wrap; font-size: 0.9rem; line-height: 1.6; max-height: 150px; overflow-y: auto;">
                        <?= e($ws['answer_text']) ?>
                    </div>

                    <?php if ($graded): ?>
                        <div class="bg-success-container text-success p-3 rounded-3 border border-success-subtle">
                            <div class="row g-2 text-center mb-3">
                                <div class="col-6 col-sm-3 border-end">
                                    <div class="small fw-semibold" style="font-size:0.7rem;">Task Achievement</div>
                                    <div class="fw-bold text-dark fs-6"><?= $ws['score_task_achievement'] ?></div>
                                </div>
                                <div class="col-6 col-sm-3 border-end">
                                    <div class="small fw-semibold" style="font-size:0.7rem;">Coherence & Cohesion</div>
                                    <div class="fw-bold text-dark fs-6"><?= $ws['score_coherence'] ?></div>
                                </div>
                                <div class="col-6 col-sm-3 border-end">
                                    <div class="small fw-semibold" style="font-size:0.7rem;">Lexical Resource</div>
                                    <div class="fw-bold text-dark fs-6"><?= $ws['score_lexical'] ?></div>
                                </div>
                                <div class="col-6 col-sm-3">
                                    <div class="small fw-semibold" style="font-size:0.7rem;">Grammatical Range</div>
                                    <div class="fw-bold text-dark fs-6"><?= $ws['score_grammar'] ?></div>
                                </div>
                            </div>
                            <div class="border-top pt-2">
                                <div class="fw-bold small mb-1 text-dark">Nhận xét của giáo viên:</div>
                                <p class="mb-0 text-secondary small" style="white-space: pre-wrap;"><?= e($ws['feedback'] ?: 'Không có nhận xét.') ?></p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="bg-warning-container text-warning p-2 rounded-3 border border-warning-subtle text-center small fw-bold">
                            <span class="material-symbols-outlined fs-5 align-middle me-1">schedule</span>
                            Đang chờ giáo viên chấm bài...
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <!-- Listening / Reading Answers -->
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined text-success">task_alt</span> Chi tiết bài làm
            </h6>

            <?php if (!$showResult): ?>
                <div class="text-center py-5 text-muted">
                    <span class="material-symbols-outlined fs-1 mb-2">visibility_off</span>
                    <p class="mb-1 fw-bold">Không hiển thị đáp án chi tiết</p>
                    <p class="small px-3">Giáo viên đã tắt chức năng xem lại đáp án đúng/sai cho bài làm này.</p>
                </div>
            <?php else: ?>
                <?php if (empty($attempt['answers'])): ?>
                    <div class="text-center py-5 text-muted">Chưa có câu trả lời nào được lưu.</div>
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
                                                    <span class="badge rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center fw-bold" style="width:22px;height:22px;font-size:0.65rem;"><?= $globalNum ?></span>
                                                    <span class="small">
                                                        Bạn chọn: 
                                                        <strong class="<?= $isCorrect ? 'text-success' : 'text-danger' ?>">
                                                            <?= $ans['student_answer'] ? e($ans['student_answer']) : 'Bỏ trống' ?>
                                                        </strong>
                                                    </span>
                                                </div>
                                                
                                                <div class="d-flex align-items-center gap-3">
                                                    <?php if (!$isCorrect): ?>
                                                        <span class="small text-muted">Đáp án đúng: <strong class="text-success"><?= e($ans['correct_answer'] ?? 'N/A') ?></strong></span>
                                                    <?php endif; ?>
                                                    <span class="material-symbols-outlined" style="color:<?= $isCorrect ? '#2E7D32' : '#C62828' ?>; font-size: 1.1rem;">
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
        <?php endif; ?>
    </div>
</div>

<!-- Appeal Status Banner (nếu có) -->
<?php 
$activeAppeal = $supportAppeal ?? ($latestAppeal ? [
    'status' => $latestAppeal['status'] === 'approved' ? 'completed' : ($latestAppeal['status'] === 'pending' ? 'pending_approval' : 'rejected'),
    'created_at' => $latestAppeal['created_at'],
    'reason' => $latestAppeal['description'] ?? '',
    'admin_note' => $latestAppeal['review_note'] ?? '',
    'rejection_reason' => $latestAppeal['review_note'] ?? '',
] : null);
?>
<?php if ($activeAppeal): ?>
    <div class="mt-4">
        <?php if ($activeAppeal['status'] === 'sent'): ?>
            <div class="alert alert-warning border-0 rounded-4 shadow-sm p-3.5 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-warning bg-opacity-25 p-2 d-flex align-items-center justify-content-center text-warning-emphasis">
                        <span class="material-symbols-outlined fs-4">send</span>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">Đã gửi đơn phúc khảo</div>
                        <div class="small text-secondary">
                            Đơn gửi lúc <strong><?= date('d/m/Y H:i', strtotime($activeAppeal['created_at'])) ?></strong>.
                            Đang chờ Giáo viên bộ môn hoặc Quản trị viên tiếp nhận bài thi.
                            <?= !empty($activeAppeal['reason']) ? '<br>Lý do: <em>"' . e($activeAppeal['reason']) . '"</em>' : '' ?>
                        </div>
                    </div>
                </div>
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold">Chờ tiếp nhận</span>
            </div>
        <?php elseif ($activeAppeal['status'] === 'processing'): ?>
            <div class="alert alert-info border-0 rounded-4 shadow-sm p-3.5 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-info bg-opacity-25 p-2 d-flex align-items-center justify-content-center text-info-emphasis">
                        <span class="material-symbols-outlined fs-4">pending</span>
                    </div>
                    <div>
                        <div class="fw-bold text-dark">Đơn phúc khảo đã được tiếp nhận</div>
                        <div class="small text-secondary">
                            Giáo viên / Quản trị viên đang thẩm định và chấm lại bài làm của bạn.
                        </div>
                    </div>
                </div>
                <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-bold">Đang xử lý</span>
            </div>
        <?php elseif ($activeAppeal['status'] === 'pending_approval'): ?>
            <div class="alert alert-primary border-0 rounded-4 shadow-sm p-3.5 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-primary bg-opacity-25 p-2 d-flex align-items-center justify-content-center text-primary">
                        <span class="material-symbols-outlined fs-4">hourglass_top</span>
                    </div>
                    <div>
                        <div class="fw-bold text-primary-emphasis">Đã có đề xuất điểm mới - Chờ duyệt</div>
                        <div class="small text-secondary">
                            Giáo viên/Admin đã đề xuất điều chỉnh điểm và gửi lên Quản lý (Manager) phê duyệt chính thức.
                        </div>
                    </div>
                </div>
                <span class="badge bg-primary text-white px-3 py-2 rounded-pill fw-bold">Chờ Manager duyệt</span>
            </div>
        <?php elseif ($activeAppeal['status'] === 'completed'): ?>
            <div class="alert alert-success border-0 rounded-4 shadow-sm p-3.5 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success bg-opacity-25 p-2 d-flex align-items-center justify-content-center text-success">
                        <span class="material-symbols-outlined fs-4">verified</span>
                    </div>
                    <div>
                        <div class="fw-bold text-success-emphasis">Đơn phúc khảo đã được phê duyệt!</div>
                        <div class="small text-secondary">
                            Điểm số đã được điều chỉnh cập nhật chính thức trên hệ thống.
                            <?= !empty($activeAppeal['admin_note']) ? '<br>Ghi chú: <em>"' . e($activeAppeal['admin_note']) . '"</em>' : '' ?>
                        </div>
                    </div>
                </div>
                <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-bold">Đã duyệt & đổi điểm</span>
            </div>
        <?php elseif ($activeAppeal['status'] === 'rejected'): ?>
            <div class="alert alert-danger border-0 rounded-4 shadow-sm p-3.5 d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger bg-opacity-25 p-2 d-flex align-items-center justify-content-center text-danger">
                        <span class="material-symbols-outlined fs-4">cancel</span>
                    </div>
                    <div>
                        <div class="fw-bold text-danger-emphasis">Đơn phúc khảo không được chấp thuận</div>
                        <div class="small text-secondary">
                            Điểm số ban đầu của bài thi được giữ nguyên.
                            <?= !empty($activeAppeal['rejection_reason']) ? '<br>Lý do: <em>"' . e($activeAppeal['rejection_reason']) . '"</em>' : '' ?>
                        </div>
                    </div>
                </div>
                <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-bold">Từ chối</span>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Navigation & Action buttons -->
<div class="d-flex flex-wrap justify-content-center gap-3 mt-4 pt-3 border-top">
    <a href="<?= url('student/quizzes') ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
        <span class="material-symbols-outlined fs-5">arrow_back</span> Về danh sách
    </a>
    
    <?php 
    $canAppeal = !$isDisqualified && !$isPending && (!$activeAppeal || in_array($activeAppeal['status'], ['rejected'], true));
    if ($canAppeal): ?>
        <button type="button" class="btn btn-outline-warning rounded-pill px-4 py-2 fw-bold text-dark d-inline-flex align-items-center gap-2 shadow-xs" data-bs-toggle="modal" data-bs-target="#appealModal">
            <span class="material-symbols-outlined fs-5">rate_review</span> Gửi đơn phúc khảo điểm
        </button>
    <?php endif; ?>

    <a href="<?= url('student/grades') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold text-white d-inline-flex align-items-center gap-2">
        <span class="material-symbols-outlined fs-5">grade</span> Bảng kết quả học tập
    </a>
</div>

<!-- Modal Gửi Đơn Phúc Khảo -->
<div class="modal fade" id="appealModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?= url('student/quizzes/appeal') ?>">
                <?= csrfField() ?>
                <input type="hidden" name="attempt_id" value="<?= (int)$attempt['id'] ?>">

                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-warning">rate_review</span>
                        Gửi Đơn Phúc Khảo Điểm Thi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="d-flex justify-content-between small text-secondary mb-1">
                            <span>Bài thi:</span>
                            <strong class="text-dark"><?= e($attempt['quiz_title']) ?></strong>
                        </div>
                        <div class="d-flex justify-content-between small text-secondary">
                            <span>Điểm hiện tại:</span>
                            <strong class="text-primary fs-6"><?= $score !== null ? $score : '—' ?> / 9.0</strong>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Band điểm mong muốn xem lại (Tùy chọn)</label>
                        <input type="number" step="0.5" min="0" max="9" name="desired_score" class="form-control rounded-3" placeholder="VD: 7.0">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Lý do phúc khảo cụ thể <span class="text-danger">*</span></label>
                        <textarea name="reason" class="form-control rounded-3" rows="4" required placeholder="Nêu rõ câu hỏi hoặc tiêu chí bạn cảm thấy cần được chấm phúc khảo lại..."></textarea>
                    </div>

                    <div class="alert alert-info border-0 rounded-3 small p-2.5 mb-0 d-flex align-items-start gap-2">
                        <span class="material-symbols-outlined fs-6 mt-0.5">info</span>
                        <div>Đơn khiếu nại sẽ được chuyển trực tiếp tới Ban Quản lý và Tổ trưởng chuyên môn thẩm định độc lập.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Hủy</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                        Gửi đơn phúc khảo
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>