<?php
/**
 * Xem kết quả làm bài tự luyện mô phỏng (R, L, W)
 * @var array $document
 * @var array $attempt
 * @var array $details
 * @var string $title
 */

$category = $document['category'] ?? 'bo-de-r';
$isWriting = ($category === 'bo-de-w');
$isListening = ($category === 'bo-de-l');
$isReading = ($category === 'bo-de-r');

$score = $attempt['score'] !== null ? (float)$attempt['score'] : null;
$correctCount = (int)($attempt['correct_count'] ?? 0);
$totalQuestions = (int)($attempt['total_questions'] ?? 0);
$accuracy = $totalQuestions > 0 ? round(($correctCount / $totalQuestions) * 100) : 0;
$candidateName = !empty($attempt['guest_name']) ? $attempt['guest_name'] : (!empty($attempt['user_id']) ? 'Học viên' : 'Thí sinh');
$writingContent = trim($attempt['writing_content'] ?? '');
$wordCount = !empty($writingContent) ? str_word_count(strip_tags($writingContent)) : 0;
$writingGuide = trim($document['writing_guide'] ?? '');
?>

<style>
    .result-container {
        max-width: 1100px;
        margin: 0 auto;
        padding: 30px 15px 60px;
    }

    .hero-card {
        background: linear-gradient(135deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
        color: #ffffff;
        border-radius: 16px;
        padding: 36px 30px;
        box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.25);
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .hero-score-badge {
        width: 130px;
        height: 130px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(8px);
        border: 3px solid rgba(255, 255, 255, 0.35);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }
    .hero-score-val {
        font-size: 2.8rem;
        font-weight: 800;
        line-height: 1;
        color: #facc15;
    }
    .hero-score-scale {
        font-size: 0.85rem;
        font-weight: 600;
        opacity: 0.85;
    }

    .stat-pill {
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 12px;
        padding: 12px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .q-result-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        transition: transform 0.15s, box-shadow 0.15s;
    }
    .q-result-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.06);
    }
    .q-result-card.is-correct {
        border-left: 5px solid #10b981;
    }
    .q-result-card.is-wrong {
        border-left: 5px solid #ef4444;
    }
    .q-result-card.is-skipped {
        border-left: 5px solid #94a3b8;
    }

    .badge-ans {
        font-family: monospace;
        font-size: 0.95rem;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
    }
    .badge-ans-user-correct { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
    .badge-ans-user-wrong { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
    .badge-ans-key { background: #e0e7ff; color: #3730a3; border: 1px solid #c7d2fe; }

    .writing-preview-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 24px;
        font-size: 1.05rem;
        line-height: 1.8;
        color: #1e293b;
        white-space: pre-wrap;
        box-shadow: 0 2px 8px rgba(0,0,0,0.03);
    }

    .writing-guide-box {
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 24px;
        font-size: 1.02rem;
        line-height: 1.8;
    }

    /* Dark Mode */
    [data-theme="dark"] .q-result-card {
        background: #1e2433;
        border-color: #334155;
    }
    [data-theme="dark"] .writing-preview-box {
        background: #1e2433;
        border-color: #334155;
        color: #f1f5f9;
    }
    [data-theme="dark"] .writing-guide-box {
        background: #0f172a;
        border-color: #334155;
        color: #e2e8f0;
    }
    [data-theme="dark"] .result-container .card.bg-light {
        background-color: #1e2433 !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #f1f5f9 !important;
    }
    [data-theme="dark"] .result-container .card.bg-light h5 {
        color: #f1f5f9 !important;
    }
</style>

<div class="result-container">
    
    <!-- Top Action Breadcrumbs -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <a href="<?= url('tai-lieu/' . $document['slug']) ?>" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
            <i class="fas fa-arrow-left"></i> Quay lại chi tiết đề
        </a>
        <div class="d-flex gap-2">
            <a href="<?= url('tai-lieu/' . $document['slug'] . '/lam-bai') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="fas fa-redo"></i> Làm lại bài
            </a>
            <a href="<?= url('tai-lieu') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <i class="fas fa-book"></i> Kho tài liệu & đề thi
            </a>
        </div>
    </div>

    <!-- Flash message -->
    <?php if (Session::hasFlash('success')): ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?= Session::getFlash('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if ($isWriting): ?>
        <!-- ==================== WRITING RESULT ==================== -->
        <div class="hero-card">
            <div class="row align-items-center g-4">
                <div class="col-12 col-md-8">
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-2">
                        <i class="fas fa-pen-nib me-1"></i> TỰ LUYỆN WRITING (KHÔNG CHẤM ĐIỂM)
                    </span>
                    <h2 class="fw-bold text-white mb-2"><?= e($document['title']) ?></h2>
                    <p class="mb-3 text-light" style="opacity: 0.9;">
                        <i class="fas fa-user me-1"></i> Thí sinh: <strong><?= e($candidateName) ?></strong> 
                        &nbsp;|&nbsp; 
                        <i class="fas fa-clock me-1"></i> Nộp lúc: <?= date('H:i - d/m/Y', strtotime($attempt['created_at'])) ?>
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="stat-pill">
                            <i class="fas fa-spell-check fs-4 text-warning"></i>
                            <div>
                                <div class="small text-light" style="opacity:0.8;">Số lượng từ đã viết</div>
                                <div class="fs-5 fw-bold"><?= $wordCount ?> từ</div>
                            </div>
                        </div>
                        <div class="stat-pill">
                            <i class="fas fa-tasks fs-4 text-info"></i>
                            <div>
                                <div class="small text-light" style="opacity:0.8;">Trạng thái bài làm</div>
                                <div class="fs-5 fw-bold">Đã lưu trữ</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 text-center">
                    <div class="hero-score-badge mx-auto">
                        <i class="fas fa-check-double text-warning fs-1 mb-1"></i>
                        <span class="small fw-bold">HOÀN THÀNH</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-info border-0 rounded-4 shadow-sm p-4 mb-4">
            <h5 class="fw-bold text-dark d-flex align-items-center gap-2 mb-2">
                <i class="fas fa-lightbulb text-warning"></i> Hướng dẫn đối chiếu và tự đánh giá bài viết
            </h5>
            <p class="mb-0" style="font-size: 0.95rem; line-height: 1.7;">
                Writing là kỹ năng mở cần đánh giá dựa trên 4 tiêu chí cốt lõi của IELTS: 
                <strong>Task Achievement / Response</strong> (Đáp ứng yêu cầu đề), 
                <strong>Coherence & Cohesion</strong> (Tính liên kết mạch lạc), 
                <strong>Lexical Resource</strong> (Vốn từ vựng học thuật phong phú), và 
                <strong>Grammatical Range & Accuracy</strong> (Độ chính xác ngữ pháp). 
                Dưới đây là bài viết của bạn được đặt cạnh <strong>Gợi ý dàn ý & Bài viết mẫu Band 8.0+</strong> để bạn tự so sánh, phát hiện điểm cần nâng cấp.
            </p>
        </div>

        <div class="row g-4">
            <!-- Left: Your essay -->
            <div class="col-12 col-lg-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                        <i class="fas fa-pencil-alt text-primary"></i> Bài viết của bạn
                    </h5>
                    <span class="badge bg-secondary rounded-pill px-3 py-2"><?= $wordCount ?> từ</span>
                </div>
                <div class="writing-preview-box">
                    <?= !empty($writingContent) ? nl2br(htmlspecialchars($writingContent)) : '<em class="text-muted">Bạn chưa nhập nội dung nào cho bài viết này.</em>' ?>
                </div>
            </div>

            <!-- Right: Sample Answer & Writing Guide -->
            <div class="col-12 col-lg-6">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-success m-0 d-flex align-items-center gap-2">
                        <i class="fas fa-graduation-cap"></i> Gợi ý làm bài & Bài mẫu Band 8.0+
                    </h5>
                    <span class="badge bg-success rounded-pill px-3 py-2">Gợi ý chuẩn</span>
                </div>
                <div class="writing-guide-box shadow-sm">
                    <?php if (!empty($writingGuide)): ?>
                        <?= nl2br(htmlspecialchars($writingGuide)) ?>
                    <?php elseif (!empty($document['content'])): ?>
                        <?= $document['content'] ?>
                    <?php else: ?>
                        <div class="text-center py-5 text-muted">
                            <i class="fas fa-info-circle fs-3 mb-2"></i>
                            <div>Đề bài này chưa được cập nhật bài mẫu hoặc dàn ý chi tiết từ giảng viên.</div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    <?php else: ?>
        <!-- ==================== READING & LISTENING RESULT ==================== -->
        <div class="hero-card">
            <div class="row align-items-center g-4">
                <div class="col-12 col-md-8">
                    <span class="badge <?= $isReading ? 'bg-info text-dark' : 'bg-warning text-dark' ?> px-3 py-2 rounded-pill fw-bold mb-2">
                        <i class="<?= $isReading ? 'fas fa-book-open' : 'fas fa-headphones' ?> me-1"></i>
                        <?= $isReading ? 'BỘ ĐỀ READING' : 'BỘ ĐỀ LISTENING' ?>
                    </span>
                    <h2 class="fw-bold text-white mb-2"><?= e($document['title']) ?></h2>
                    <p class="mb-3 text-light" style="opacity: 0.9;">
                        <i class="fas fa-user me-1"></i> Thí sinh: <strong><?= e($candidateName) ?></strong> 
                        &nbsp;|&nbsp; 
                        <i class="fas fa-clock me-1"></i> Nộp lúc: <?= date('H:i - d/m/Y', strtotime($attempt['created_at'])) ?>
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <div class="stat-pill">
                            <i class="fas fa-check-circle fs-4 text-success"></i>
                            <div>
                                <div class="small text-light" style="opacity:0.8;">Số câu đúng</div>
                                <div class="fs-5 fw-bold"><?= $correctCount ?> / <?= $totalQuestions ?> câu</div>
                            </div>
                        </div>
                        <div class="stat-pill">
                            <i class="fas fa-bullseye fs-4 text-warning"></i>
                            <div>
                                <div class="small text-light" style="opacity:0.8;">Độ chính xác</div>
                                <div class="fs-5 fw-bold"><?= $accuracy ?>%</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4 text-center">
                    <div class="hero-score-badge mx-auto">
                        <span class="hero-score-val"><?= $score !== null ? number_format($score, 1) : '0.0' ?></span>
                        <span class="hero-score-scale">/ 10 ĐIỂM</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter bar for questions -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <h5 class="fw-bold text-dark m-0 d-flex align-items-center gap-2">
                <i class="fas fa-list-check text-primary"></i> Chi tiết bài làm từng câu hỏi
            </h5>
            <div class="btn-group" role="group">
                <button type="button" class="btn btn-outline-secondary btn-sm active" onclick="filterQuestions('all', this)">Tất cả (<?= count($details) ?>)</button>
                <button type="button" class="btn btn-outline-success btn-sm" onclick="filterQuestions('correct', this)">Đúng (<?= $correctCount ?>)</button>
                <button type="button" class="btn btn-outline-danger btn-sm" onclick="filterQuestions('wrong', this)">Sai (<?= count($details) - $correctCount ?>)</button>
            </div>
        </div>

        <!-- Questions Grid -->
        <div class="row g-3" id="questionsGrid">
            <?php foreach ($details as $qNum => $item): 
                $isCorrect = !empty($item['is_correct']);
                $userAns = trim((string)($item['user_answer'] ?? ''));
                $correctAns = trim((string)($item['correct_answer'] ?? ''));
                $isSkipped = ($userAns === '');
                $cardClass = $isCorrect ? 'is-correct' : ($isSkipped ? 'is-skipped' : 'is-wrong');
                $filterType = $isCorrect ? 'correct' : 'wrong';
            ?>
                <div class="col-12 col-md-6 col-lg-4 q-item" data-type="<?= $filterType ?>">
                    <div class="q-result-card <?= $cardClass ?> h-100">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-dark fs-6">Câu <?= $qNum ?>:</span>
                            <?php if ($isCorrect): ?>
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1">
                                    <i class="fas fa-check me-1"></i> Chính xác
                                </span>
                            <?php elseif ($isSkipped): ?>
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1">
                                    <i class="fas fa-minus me-1"></i> Bỏ qua
                                </span>
                            <?php else: ?>
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-3 py-1">
                                    <i class="fas fa-times me-1"></i> Sai
                                </span>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex flex-column gap-2 mt-2" style="font-size: 0.9rem;">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="text-muted">Bạn chọn:</span>
                                <span class="badge-ans <?= $isCorrect ? 'badge-ans-user-correct' : ($isSkipped ? 'text-muted' : 'badge-ans-user-wrong') ?>">
                                    <?= $userAns !== '' ? e($userAns) : '(Chưa điền)' ?>
                                </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between border-top pt-2">
                                <span class="text-muted">Đáp án đúng:</span>
                                <span class="badge-ans badge-ans-key">
                                    <?= $correctAns !== '' ? e($correctAns) : 'Chưa có key' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

    <!-- Bottom Actions CTA -->
    <div class="card bg-light border-0 rounded-4 shadow-sm p-4 mt-5 text-center">
        <h5 class="fw-bold text-dark mb-2">Bạn muốn cải thiện thêm kỹ năng này?</h5>
        <p class="text-muted mb-3">Luyện tập thường xuyên giúp củng cố phản xạ ngôn ngữ và nâng cao band điểm nhanh chóng.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="<?= url('tai-lieu/' . $document['slug'] . '/lam-bai') ?>" class="btn btn-warning rounded-pill px-4 py-2 fw-bold text-dark">
                <i class="fas fa-redo me-1"></i> Làm lại lần nữa
            </a>
            <a href="<?= url('tai-lieu') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold text-white">
                <i class="fas fa-search me-1"></i> Khám phá thêm bộ đề khác
            </a>
        </div>
    </div>
</div>

<script>
    function filterQuestions(type, btn) {
        document.querySelectorAll('.btn-group button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const items = document.querySelectorAll('.q-item');
        items.forEach(item => {
            if (type === 'all') {
                item.classList.remove('d-none');
            } else {
                if (item.getAttribute('data-type') === type) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            }
        });
    }
</script>
