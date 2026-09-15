<?php
/**
 * Teacher - Chi tiết bài kiểm tra (v2)
 * @var array  $quiz
 * @var string $className
 */
$quiz      = $quiz      ?? [];
$className = $className ?? '';
$skill     = $quiz['skill_type'] ?? '';
$isTest    = ($quiz['category'] ?? '') === 'test';
?>

<!-- Header -->
<div class="card-custom mb-4 shadow-sm p-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                <span class="badge rounded-pill px-3 py-1" style="font-size:.7rem;font-weight:700;background:<?= $quiz['is_active'] ? 'rgba(46,125,50,0.1)' : 'rgba(198,40,40,0.1)' ?>;color:<?= $quiz['is_active'] ? '#2E7D32' : '#C62828' ?>;">
                    <?= $quiz['is_active'] ? '● Đang mở' : '● Tạm ẩn' ?>
                </span>
                
                <?php if ($isTest): ?>
                    <span class="badge bg-danger rounded-pill px-3 py-1 text-white fw-bold" style="font-size:.7rem;">Kiểm tra</span>
                    <?php if (!empty($quiz['access_code'])): ?>
                        <span class="badge bg-dark rounded-pill px-3 py-1 text-white fw-bold" style="font-size:.7rem;font-family:monospace;letter-spacing:1px;">Mã: <?= e($quiz['access_code']) ?></span>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="badge bg-success rounded-pill px-3 py-1 text-white fw-bold" style="font-size:.7rem;">Bài tập</span>
                <?php endif; ?>

                <span class="badge rounded-pill bg-light text-secondary border px-3 py-1 font-semibold" style="font-size:.7rem;">
                    <?php if ($skill === 'listening'): ?>🎧 Listening
                    <?php elseif ($skill === 'reading'): ?>📖 Reading
                    <?php else: ?>✍️ Writing<?php endif; ?>
                </span>

                <span class="text-secondary small fw-semibold ms-1">
                    Phạm vi: <?= e($className ?: 'Dùng chung') ?>
                </span>
            </div>
            
            <h2 class="fw-bolder mb-2" style="font-size:1.6rem;letter-spacing:-.5px;"><?= e($quiz['title']) ?></h2>
            <?php if (!empty($quiz['description'])): ?>
                <p class="text-muted mb-0" style="font-size:.9rem;"><?= e($quiz['description']) ?></p>
            <?php endif; ?>
        </div>
        
        <div class="d-flex gap-2 flex-shrink-0 flex-wrap">
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}/submissions") ?>" class="btn btn-primary rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="font-size:.82rem;">
                <span class="material-symbols-outlined fs-5">assessment</span> Kết quả HS
            </a>
            <?php if ($skill === 'writing'): ?>
                <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/pending-writing') ?>" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="font-size:.82rem;">
                    <span class="material-symbols-outlined fs-5">rate_review</span> Chấm bài
                </a>
            <?php endif; ?>
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/edit/{$quiz['id']}") ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="font-size:.82rem;">
                <span class="material-symbols-outlined fs-5">edit</span> Sửa
            </a>
            <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/toggle/{$quiz['id']}") ?>" class="m-0">
                <?= csrfField() ?>
                <button class="btn btn-outline-dark rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1" style="font-size:.82rem;" type="submit">
                    <span class="material-symbols-outlined fs-5"><?= $quiz['is_active'] ? 'visibility_off' : 'visibility' ?></span>
                    <?= $quiz['is_active'] ? 'Tạm ẩn' : 'Kích hoạt' ?>
                </button>
            </form>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-3 mt-3 border-top pt-3">
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-2 text-center bg-light">
                <div class="fw-bolder fs-5 text-primary">
                    <?php if ($skill === 'writing'): ?>
                        <?= (int)($quiz['writing_task_count'] ?? 1) ?> Tasks
                    <?php else: ?>
                        <?= (int)($quiz['total_questions'] ?? 0) ?> Câu
                    <?php endif; ?>
                </div>
                <div class="text-muted small" style="font-size:.7rem;font-weight:600;">Số câu hỏi</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-2 text-center bg-light">
                <div class="fw-bolder fs-5">
                    <?= $isTest ? (int)($quiz['duration_minutes'] ?? 0) . ' phút' : 'Không giới hạn' ?>
                </div>
                <div class="text-muted small" style="font-size:.7rem;font-weight:600;">Thời gian</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-2 text-center bg-light">
                <div class="fw-bolder fs-5"><?= $quiz['pass_score'] ?> / 10</div>
                <div class="text-muted small" style="font-size:.7rem;font-weight:600;">Điểm đạt</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="rounded-3 p-2 text-center bg-light">
                <div class="fw-bolder fs-5"><?= (int)$quiz['max_attempts'] === 0 ? 'Tự do' : $quiz['max_attempts'] . ' lần' ?></div>
                <div class="text-muted small" style="font-size:.7rem;font-weight:600;">Số lượt làm</div>
            </div>
        </div>
    </div>
</div>

<!-- Split view of PDF & Questions -->
<div class="row g-4">
    <!-- Left column: PDF and Audio -->
    <div class="col-12 col-lg-7">
        <div class="card card-body shadow-sm rounded-4 mb-4">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary">picture_as_pdf</span> Tài liệu đề bài đính kèm
            </h6>
            
            <?php if ($skill === 'listening' && !empty($quiz['audio_url'])): ?>
                <div class="mb-3 p-3 bg-light rounded border">
                    <label class="form-label fw-bold small text-warning d-block mb-2">🔊 File nghe Listening:</label>
                    <audio src="<?= url($quiz['audio_url']) ?>" controls class="w-100"></audio>
                    <?php if (!empty($quiz['audio_max_plays'])): ?>
                        <small class="text-muted d-block mt-1">Giới hạn số lần nghe: <strong><?= $quiz['audio_max_plays'] ?> lần</strong></small>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (has_valid_pdf($quiz['pdf_url'] ?? '')): ?>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Xem trực tiếp tài liệu đề bài hoặc tải về máy.</span>
                    <a href="<?= url($quiz['pdf_url']) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6">open_in_new</span> Mở tab mới
                    </a>
                </div>
                <div class="ratio ratio-4x3 border rounded-3 overflow-hidden shadow-sm" style="min-height: 550px;">
                    <iframe src="<?= url($quiz['pdf_url']) ?>#toolbar=1" width="100%" height="100%" style="border:none;"></iframe>
                </div>
            <?php else: ?>
                <div class="border border-dashed rounded-4 p-5 text-center bg-light">
                    <span class="material-symbols-outlined text-warning mb-2" style="font-size: 3rem;">file_present</span>
                    <h6 class="fw-bold text-dark mb-1">Chưa có file PDF đề bài đính kèm</h6>
                    <p class="text-muted small mb-3">Tài liệu PDF đề bài chưa được tải lên hoặc tệp tin không còn tồn tại trên hệ thống.</p>
                    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/edit/' . (int)$quiz['id']) ?>" class="btn btn-sm btn-primary rounded-pill px-3 d-inline-flex align-items-center gap-1 shadow-sm">
                        <span class="material-symbols-outlined fs-6">upload_file</span> Cập nhật / Đính kèm file PDF
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right column: Correct Answers -->
    <div class="col-12 col-lg-5">
        <div class="card card-body shadow-sm rounded-4 h-100" style="max-height: 600px; overflow-y: auto;">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined text-success">task_alt</span> Đáp án đúng
            </h6>

            <?php if ($skill === 'writing'): ?>
                <div class="text-center py-5 text-muted">
                    <span class="material-symbols-outlined fs-1 mb-2">edit_note</span>
                    <p class="mb-1 fw-bold">Kỹ năng Writing</p>
                    <p class="small mb-0 px-3">Bài kiểm tra viết tự luận. Học sinh viết bài trực tiếp dựa vào đề bài trong PDF, giáo viên chấm điểm thủ công bằng rubric IELTS.</p>
                </div>
            <?php else: ?>
                <?php if (empty($quiz['parts'])): ?>
                    <div class="text-center py-5 text-muted">Chưa cấu hình câu hỏi & đáp án.</div>
                <?php else: ?>
                    <?php 
                    $globalQuestionNumber = 0;
                    foreach ($quiz['parts'] as $part): ?>
                        <div class="mb-4">
                            <h6 class="fw-bold text-primary mb-2 d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined fs-5">layers</span> <?= e($part['title']) ?>
                            </h6>
                            
                            <?php foreach ($part['sections'] as $section): ?>
                                <div class="bg-light p-3 rounded-3 border mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2 border-bottom pb-1">
                                        <span class="fw-bold text-dark small"><?= e($section['title']) ?></span>
                                        <span class="badge bg-secondary rounded-pill small" style="font-size:0.65rem;">
                                            <?= e(strtoupper(str_replace('_', ' ', $section['question_type']))) ?>
                                        </span>
                                    </div>
                                    
                                    <div class="row g-2">
                                        <?php foreach ($section['answers'] as $ans): 
                                            $globalQuestionNumber++;
                                        ?>
                                            <div class="col-6 col-sm-4">
                                                <div class="d-flex align-items-center justify-content-between p-2 bg-white rounded border border-light shadow-2xs">
                                                    <span class="fw-bold small text-secondary">Câu <?= $globalQuestionNumber ?>:</span>
                                                    <span class="badge bg-success-container text-success fw-bold font-monospace"><?= e($ans['answer_text'] ?: '—') ?></span>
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
</div>
