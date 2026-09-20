<?php
/**
 * Student - Kết quả học tập & Bảng điểm
 * Thiết kế chuẩn UI/UX đồng bộ phân loại theo student/quizzes (Listening / Reading / Writing / Test / Exercise)
 * Xem chi tiết bài làm đầy đủ câu hỏi, đáp án đúng và nhận xét bài Writing
 * 
 * @var array  $grades
 * @var float  $avgScore
 * @var int    $passCount
 * @var int    $pendingCount
 * @var int    $totalGrades
 * @var int    $listeningCount
 * @var int    $readingCount
 * @var int    $writingCount
 * @var int    $testCount
 * @var int    $exerciseCount
 */
$grades         = $grades         ?? [];
$avgScore       = $avgScore       ?? 0.0;
$passCount      = $passCount      ?? 0;
$pendingCount   = $pendingCount   ?? 0;
$totalGrades    = $totalGrades    ?? 0;
$listeningCount = $listeningCount ?? 0;
$readingCount   = $readingCount   ?? 0;
$writingCount   = $writingCount   ?? 0;
$testCount      = $testCount      ?? 0;
$exerciseCount  = $exerciseCount  ?? 0;
?>

<style>
/* ── Filter Pills & Categories ── */
.grade-filter-pill {
    padding: 8px 16px;
    border-radius: 50px;
    font-weight: 700;
    font-size: .82rem;
    border: 1px solid transparent;
    cursor: pointer;
    transition: all .2s cubic-bezier(0.4, 0, 0.2, 1);
    color: var(--on-surface-variant);
    background: transparent;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
}
.grade-filter-pill:hover {
    color: var(--primary);
    background: rgba(26,52,100,.05);
}
.grade-filter-pill.active {
    background: var(--surface-container-lowest);
    color: var(--primary);
    box-shadow: 0 2px 8px rgba(25,29,18,.08);
    border-color: rgba(195,201,176,.25);
}

.category-filter-btn {
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 0.76rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s;
    border: 1px solid rgba(195,201,176,0.3);
    background: var(--surface-container-lowest);
    color: var(--outline);
}
.category-filter-btn.active {
    background: var(--primary);
    color: #ffffff;
    border-color: var(--primary);
}

/* ── Grade Table ── */
.grade-table {
    width: 100%;
    table-layout: auto;
    border-collapse: separate;
    border-spacing: 0;
}
.grade-table th {
    font-size: .72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--outline);
    padding: 12px 14px;
    border-bottom: 1.5px solid rgba(195,201,176,.3) !important;
    white-space: nowrap;
    background: var(--surface-container-low);
}
.grade-table td {
    padding: 12px 14px;
    border-bottom: 1px solid rgba(195,201,176,.15) !important;
    vertical-align: middle;
}
.grade-table tbody tr.grade-row-item {
    transition: background-color .15s ease;
}
.grade-table tbody tr.grade-row-item:hover {
    background: rgba(22, 83, 142, 0.04);
}

/* ── KPI Stat Cards ── */
.kpi-grade-card {
    background: var(--surface-container-lowest);
    border-radius: 16px;
    padding: 18px 20px;
    border: 1px solid rgba(195,201,176,.2);
    box-shadow: 0 2px 10px rgba(25,29,18,.03);
    transition: transform .2s ease;
}
.kpi-grade-card:hover {
    transform: translateY(-2px);
}
.kpi-icon-box {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
</style>

<!-- ══════════════════════════════════════════
     0. UNIFIED TAB NAVIGATION (HỒ SƠ HỌC TẬP)
══════════════════════════════════════════ -->
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4 no-print">
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('student/grades') ?>" class="btn btn-primary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">military_tech</span>
            <span>Bảng điểm chi tiết</span>
        </a>
        <a href="<?= url('student/reports/analytics') ?>" class="btn btn-outline-secondary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">radar</span>
            <span>Năng lực 4 kỹ năng</span>
        </a>
        <a href="<?= url('student/reports/learning-path') ?>" class="btn btn-outline-secondary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">route</span>
            <span>Lộ trình &amp; Chuyên cần</span>
        </a>
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary fw-bold rounded-pill px-3 py-1.5 shadow-xs d-inline-flex align-items-center gap-1">
            <span class="material-symbols-outlined fs-6">print</span>
            <span>In / Xuất PDF</span>
        </button>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     1. KPI OVERVIEW HEADER (Điểm TB Band 9.0, Đã hoàn thành, Đạt chuẩn, Đang chấm)
════════════════════════════════════════════════════════ -->
<div class="row g-3 mb-4">
    <!-- Card 1: Điểm trung bình Band 9.0 -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="kpi-grade-card card-custom h-100 d-flex align-items-center gap-3">
            <div class="kpi-icon-box" style="background: rgba(22,83,142,.1); color: var(--primary);">
                <span class="material-symbols-outlined fs-4">school</span>
            </div>
            <div>
                <div class="d-flex align-items-baseline gap-1">
                    <h3 class="mb-0 fw-bolder" style="font-size: 1.6rem; line-height: 1.1; color: var(--on-surface);">
                        <?= format_ielts_score($avgScore ?? 0) ?>
                    </h3>
                    <span class="text-outline fw-bold small">/9.0</span>
                </div>
                <p class="mb-0 text-outline small fw-semibold">Điểm TB Band 9.0</p>
            </div>
        </div>
    </div>

    <!-- Card 2: Tổng bài đã nộp -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="kpi-grade-card card-custom h-100 d-flex align-items-center gap-3">
            <div class="kpi-icon-box" style="background: rgba(46,125,80,.1); color: #2E7D32;">
                <span class="material-symbols-outlined fs-4">task_alt</span>
            </div>
            <div>
                <h3 class="mb-0 fw-bolder text-dark" style="font-size: 1.6rem; line-height: 1.1;">
                    <?= $totalGrades ?>
                </h3>
                <p class="mb-0 text-outline small fw-semibold">Lượt làm bài đã nộp</p>
            </div>
        </div>
    </div>

    <!-- Card 3: Đạt chuẩn (Pass) -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="kpi-grade-card card-custom h-100 d-flex align-items-center gap-3">
            <div class="kpi-icon-box" style="background: rgba(60,105,52,.1); color: var(--secondary);">
                <span class="material-symbols-outlined fs-4">verified</span>
            </div>
            <div>
                <h3 class="mb-0 fw-bolder text-dark" style="font-size: 1.6rem; line-height: 1.1;">
                    <?= $passCount ?>
                </h3>
                <p class="mb-0 text-outline small fw-semibold">Bài đạt yêu cầu (Pass)</p>
            </div>
        </div>
    </div>

    <!-- Card 4: Writing đang chờ chấm -->
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="kpi-grade-card card-custom h-100 d-flex align-items-center gap-3">
            <div class="kpi-icon-box" style="background: rgba(245,124,0,.1); color: #F57C00;">
                <span class="material-symbols-outlined fs-4">pending_actions</span>
            </div>
            <div>
                <h3 class="mb-0 fw-bolder text-dark" style="font-size: 1.6rem; line-height: 1.1;">
                    <?= $pendingCount ?>
                </h3>
                <p class="mb-0 text-outline small fw-semibold">Writing đang chờ chấm</p>
            </div>
        </div>
    </div>
</div>

<!-- ═══════════════════════════════════════════════════════
     2. BẢNG ĐIỂM CHI TIẾT & BỘ LỌC ĐỒNG BỘ THEO STUDENT/QUIZZES
════════════════════════════════════════════════════════ -->
<div id="paneGrades" class="rounded-4 overflow-hidden border-0"
     style="background: var(--surface-container-lowest); box-shadow: 0 4px 20px rgba(25,29,18,.05);">

    <!-- Header bar & Filter controls -->
    <div class="p-4 pb-3 border-bottom">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="material-symbols-outlined text-primary fs-4">fact_check</span>
                    <h4 class="fw-bolder mb-0 text-dark" style="font-size: 1.25rem;">Kết quả làm bài kiểm tra & bài tập</h4>
                </div>
                <p class="mb-0 text-outline small fw-medium">
                    Theo dõi điểm số chuẩn IELTS và lịch sử làm bài kiểm tra, bài tập.
                </p>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-1">
            <!-- 1. Bộ lọc Kỹ năng (Skill Type) -->
            <div class="d-inline-flex flex-wrap gap-1 p-1 rounded-pill" style="background: var(--surface-container-low);">
                <button type="button" class="grade-filter-pill active" data-skill="all" onclick="filterGradesSkill('all', this)">
                    <span class="material-symbols-outlined" style="font-size: 1rem;">view_list</span>
                    <span>Tất cả</span>
                    <span class="badge rounded-pill bg-light text-dark fw-bold border ms-1" style="font-size: .68rem;"><?= $totalGrades ?></span>
                </button>
                <button type="button" class="grade-filter-pill" data-skill="listening" onclick="filterGradesSkill('listening', this)">
                    <span class="material-symbols-outlined" style="font-size: 1rem; color: #D9800A;">headphones</span>
                    <span>Listening</span>
                    <span class="badge rounded-pill bg-light text-dark fw-bold border ms-1" style="font-size: .68rem;"><?= $listeningCount ?></span>
                </button>
                <button type="button" class="grade-filter-pill" data-skill="reading" onclick="filterGradesSkill('reading', this)">
                    <span class="material-symbols-outlined" style="font-size: 1rem; color: #16538E;">auto_stories</span>
                    <span>Reading</span>
                    <span class="badge rounded-pill bg-light text-dark fw-bold border ms-1" style="font-size: .68rem;"><?= $readingCount ?></span>
                </button>
                <button type="button" class="grade-filter-pill" data-skill="writing" onclick="filterGradesSkill('writing', this)">
                    <span class="material-symbols-outlined" style="font-size: 1rem; color: #455A64;">edit_note</span>
                    <span>Writing</span>
                    <span class="badge rounded-pill bg-light text-dark fw-bold border ms-1" style="font-size: .68rem;"><?= $writingCount ?></span>
                </button>
            </div>

            <!-- 2. Bộ lọc Phân loại (Category: Test vs Exercise) -->
            <div class="d-inline-flex flex-wrap gap-1">
                <button type="button" class="category-filter-btn active" data-cat="all" onclick="filterGradesCat('all', this)">
                    Tất cả loại
                </button>
                <button type="button" class="category-filter-btn" data-cat="test" onclick="filterGradesCat('test', this)">
                    Kiểm tra (<?= $testCount ?>)
                </button>
                <button type="button" class="category-filter-btn" data-cat="exercise" onclick="filterGradesCat('exercise', this)">
                    Bài tập (<?= $exerciseCount ?>)
                </button>
            </div>
        </div>

        <!-- 3. Search box & filter count -->
        <div class="mt-3 pt-3 border-top d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
            <div class="position-relative flex-grow-1" style="max-width: 480px;">
                <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size: 1.1rem; pointer-events: none;">search</span>
                <input type="text" id="gradeSearchInput" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm theo tên bài kiểm tra, lớp học..." style="background: var(--surface-container-low); font-size: 0.875rem;">
            </div>
            <div class="d-flex align-items-center gap-2">
                <span id="gradeFilterCount" class="badge rounded-pill fw-bold px-3 py-2 bg-primary-subtle text-primary" style="font-size: 0.85rem;">
                    Hiển thị: <?= $totalGrades ?> bài
                </span>
            </div>
        </div>
    </div>

    <!-- Table content -->
    <?php if (empty($grades)): ?>
        <div class="text-center py-5 px-4">
            <span class="material-symbols-outlined d-block mb-3 text-outline" style="font-size: 3.5rem;">assignment_late</span>
            <h6 class="fw-bold text-dark mb-1">Chưa có kết quả làm bài nào</h6>
            <p class="text-outline small mb-3">Bạn chưa hoàn thành bài kiểm tra hoặc bài tập nào trong hệ thống.</p>
            <a href="<?= url('student/quizzes') ?>" class="btn btn-primary rounded-pill px-4 fw-bold">
                Làm bài ngay
            </a>
        </div>
    <?php else: ?>
        <div class="table-responsive px-2 pb-3">
            <table class="table grade-table mb-0 align-middle">
                <thead>
                    <tr>
                        <th style="width: 25%; min-width: 230px;">Bài kiểm tra / Bài tập</th>
                        <th style="width: 11%; min-width: 105px;">Kỹ năng</th>
                        <th style="width: 9%; min-width: 95px;">Phân loại</th>
                        <th style="width: 18%; min-width: 160px;">Lớp học & Buổi</th>
                        <th style="width: 13%; min-width: 130px;">Điểm số (Band 9.0)</th>
                        <th style="width: 11%; min-width: 115px;">Kết quả</th>
                        <th style="width: 11%; min-width: 115px;">Ngày nộp</th>
                        <th class="text-end pe-3" style="width: 12%; min-width: 120px;">Chi tiết</th>
                    </tr>
                </thead>
                <tbody id="gradesTableBody">
                <?php foreach ($grades as $g): 
                    $skill = $g['skill_type'];
                    $isTest = ($g['category'] === 'test');
                    $resultUrl = url('student/quizzes/result/' . $g['attempt_id']);

                    // Config badge theo kỹ năng (đồng bộ student/quizzes)
                    $skillBadge = match($skill) {
                        'listening' => ['icon' => 'headphones', 'bg' => 'rgba(244,152,25,.12)', 'color' => '#D9800A', 'label' => 'Listening'],
                        'reading'   => ['icon' => 'auto_stories', 'bg' => 'rgba(22,83,142,.12)', 'color' => '#16538E', 'label' => 'Reading'],
                        default     => ['icon' => 'edit_note', 'bg' => 'rgba(69,90,100,.12)', 'color' => '#455A64', 'label' => 'Writing'],
                    };
                ?>
                    <tr id="grade-row-<?= (int)$g['id'] ?>" 
                        data-highlight-id="grade-row-<?= (int)$g['id'] ?>"
                        class="grade-row-item clickable-row"
                        data-skill="<?= e($g['skill_type']) ?>"
                        data-cat="<?= e($g['category']) ?>"
                        data-search="<?= strtolower(e($g['title'] . ' ' . ($g['class_name'] ?? ''))) ?>"
                        style="cursor: pointer;"
                        onclick="window.location.href='<?= e($resultUrl) ?>'"
                    >
                        <!-- Bài tập & icon -->
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                     style="width: 40px; height: 40px; background: <?= $skillBadge['bg'] ?>; color: <?= $skillBadge['color'] ?>;">
                                    <span class="material-symbols-outlined fs-5"><?= $skillBadge['icon'] ?></span>
                                </div>
                                <div class="overflow-hidden">
                                    <h6 class="mb-0 fw-bold text-dark text-truncate" style="font-size: .92rem; max-width: 280px;" title="<?= e($g['title']) ?>">
                                        <?= e($g['title']) ?>
                                    </h6>
                                    <span class="text-outline small" style="font-size: .75rem;">
                                        <?php if ($skill === 'writing'): ?>
                                            <?= $g['writing_task_count'] ?> Writing Task
                                        <?php else: ?>
                                            <?= $g['total_questions'] ?> câu hỏi trắc nghiệm
                                        <?php endif; ?>
                                    </span>
                                </div>
                            </div>
                        </td>

                        <!-- Kỹ năng (Skill Badge) -->
                        <td>
                            <span class="badge rounded-pill px-2 py-1 fw-bold d-inline-flex align-items-center gap-1"
                                  style="background: <?= $skillBadge['bg'] ?>; color: <?= $skillBadge['color'] ?>; font-size: .72rem;">
                                <span class="material-symbols-outlined" style="font-size: .8rem;"><?= $skillBadge['icon'] ?></span>
                                <?= $skillBadge['label'] ?>
                            </span>
                        </td>

                        <!-- Phân loại (Test vs Exercise) -->
                        <td>
                            <?php if ($isTest): ?>
                                <span class="badge bg-danger text-white rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">
                                    Kiểm tra
                                </span>
                            <?php else: ?>
                                <span class="badge bg-success text-white rounded-pill px-2 py-1 fw-bold" style="font-size: 0.68rem;">
                                    Bài tập
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Lớp học & Buổi học -->
                        <td>
                            <div class="d-flex flex-column">
                                <span class="fw-medium small d-inline-flex align-items-center gap-1 text-dark">
                                    <span class="material-symbols-outlined align-middle fs-6 text-outline">school</span>
                                    <?= e($g['class_name']) ?>
                                </span>
                                <?php if (!empty($g['lesson_order_num']) || !empty($g['lesson_title'])): ?>
                                    <span class="text-outline small mt-1" style="font-size: .72rem;">
                                        Buổi <?= $g['lesson_order_num'] ?? '—' ?><?= !empty($g['lesson_title']) ? ': ' . e($g['lesson_title']) : '' ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>

                        <!-- Điểm số Band 9.0 & Chi tiết câu đúng -->
                        <td>
                            <?php if ($g['score'] !== null): 
                                $scoreVal = (float)$g['score'];
                                $scoreColor = ($g['status'] === 'pass') ? 'var(--primary)' : (($g['status'] === 'pending') ? 'var(--tertiary)' : 'var(--error)');
                                $barPercent = min(100, max(0, ($scoreVal / 9.0) * 100));
                            ?>
                                <div>
                                    <div class="d-flex align-items-baseline gap-1">
                                        <span class="fw-bolder" style="font-size: 1.15rem; color: <?= $scoreColor ?>;">
                                            <?= format_ielts_score($scoreVal) ?>
                                        </span>
                                        <span class="text-outline" style="font-size: .75rem;">/ 9.0</span>
                                    </div>
                                    <?php if ($skill !== 'writing' && $g['total_questions'] > 0): ?>
                                        <div class="text-muted" style="font-size: .72rem;"><?= $g['correct_count'] ?>/<?= $g['total_questions'] ?> câu đúng</div>
                                    <?php endif; ?>
                                    <div class="rounded-pill mt-1" style="height: 5px; background: rgba(195,201,176,.3); width: 88px; overflow: hidden;">
                                        <div class="rounded-pill h-100" style="width: <?= $barPercent ?>%; background: <?= $scoreColor ?>;"></div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <span class="fw-medium text-outline small">—</span>
                            <?php endif; ?>
                        </td>

                        <!-- Trạng thái (Pass / Fail / Pending / Doing) -->
                        <td>
                            <?php
                            $badgeStyle = match($g['status']) {
                                'pass'         => 'background:rgba(60,105,52,.12);color:var(--secondary)',
                                'fail'         => 'background:rgba(186,26,26,.12);color:var(--error)',
                                'pending'      => 'background:rgba(245,124,0,.12);color:#E65100',
                                'disqualified' => 'background:rgba(186,26,26,.2);color:#ba1a1a',
                                default        => 'background:var(--surface-container-high);color:var(--outline)',
                            };
                            $badgeText = match($g['status']) {
                                'pass'         => 'Đạt yêu cầu',
                                'fail'         => 'Chưa đạt',
                                'pending'      => 'Chờ GV chấm',
                                'disqualified' => 'Bị hủy (Vi phạm)',
                                default        => 'Đang làm',
                            };
                            $badgeIcon = match($g['status']) {
                                'pass'         => 'check_circle',
                                'fail'         => 'cancel',
                                'pending'      => 'schedule',
                                'disqualified' => 'gavel',
                                default        => 'edit',
                            };
                            ?>
                            <span class="badge rounded-pill px-2 py-1 fw-bold d-inline-flex align-items-center gap-1"
                                  style="font-size: .72rem; <?= $badgeStyle ?>" <?= !empty($g['disqualification_reason']) ? 'title="' . e($g['disqualification_reason']) . '"' : '' ?>>
                                <span class="material-symbols-outlined" style="font-size: .82rem;"><?= $badgeIcon ?></span>
                                <?= $badgeText ?>
                            </span>
                        </td>

                        <!-- Ngày nộp -->
                        <td style="font-size: .82rem; color: var(--on-surface-variant); white-space: nowrap;">
                            <?= !empty($g['date']) ? date('d/m/Y H:i', strtotime($g['date'])) : '—' ?>
                        </td>

                        <!-- Nút hành động xem chi tiết đáp án & nhận xét -->
                        <td class="text-end pe-3">
                            <a href="<?= e($resultUrl) ?>" 
                               class="btn btn-sm rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1 shadow-2xs"
                               style="background: rgba(22,83,142,.08); color: var(--primary); font-size: .78rem;"
                               onclick="event.stopPropagation();">
                                <span>Xem bài làm</span>
                                <span class="material-symbols-outlined fs-6">arrow_forward</span>
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <!-- Pagination Footer -->
        <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="gradePaginationContainer" style="background:white;">
            <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;" id="gradePaginationInfo">
                Hiển thị <span class="fw-bold" id="gradeShowingCount">0</span> / <span class="fw-bold" id="gradeTotalCount"><?= count($grades) ?></span> bài làm
            </p>
            <nav><ul class="pagination pagination-sm mb-0 gap-1 align-items-center" id="gradePaginationNav"></ul></nav>
        </div>
    <?php endif; ?>
</div>

<script>
// ── Biến lưu trạng thái lọc & phân trang (tối đa 20 / trang) ──
const PER_PAGE = 20;
let currentSkillFilter = 'all';
let currentCatFilter = 'all';
let currentSearch = '';
let currentPage = 1;

function applyFilters() {
    const rows = Array.from(document.querySelectorAll('#gradesTableBody tr.grade-row-item'));
    const filteredRows = rows.filter(row => {
        const rowSkill  = row.getAttribute('data-skill');
        const rowCat    = row.getAttribute('data-cat');
        const rowSearch = row.getAttribute('data-search') || '';

        const matchSkill  = (currentSkillFilter === 'all' || rowSkill === currentSkillFilter);
        const matchCat    = (currentCatFilter === 'all' || rowCat === currentCatFilter);
        const matchSearch = (!currentSearch || rowSearch.includes(currentSearch));

        return matchSkill && matchCat && matchSearch;
    });

    const totalFiltered = filteredRows.length;
    const totalPages = Math.ceil(totalFiltered / PER_PAGE) || 1;
    if (currentPage > totalPages) currentPage = totalPages;
    if (currentPage < 1) currentPage = 1;

    // Ẩn tất cả các dòng
    rows.forEach(r => r.style.display = 'none');

    // Hiển thị các dòng của trang hiện tại (tối đa 20)
    const start = (currentPage - 1) * PER_PAGE;
    const end = start + PER_PAGE;
    const pageRows = filteredRows.slice(start, end);
    pageRows.forEach(r => r.style.display = '');

    // Cập nhật số liệu hiển thị
    const countBadge = document.getElementById('gradeFilterCount');
    if (countBadge) countBadge.textContent = 'Hiển thị: ' + totalFiltered + ' bài';
    const showingCount = document.getElementById('gradeShowingCount');
    if (showingCount) showingCount.textContent = pageRows.length;
    const totalCount = document.getElementById('gradeTotalCount');
    if (totalCount) totalCount.textContent = totalFiltered;

    // Xây dựng điều hướng phân trang
    const paginationContainer = document.getElementById('gradePaginationContainer');
    const paginationNav = document.getElementById('gradePaginationNav');
    if (paginationNav) {
        paginationNav.replaceChildren();
        if (totalPages <= 1) {
            if (paginationContainer) paginationContainer.style.display = totalFiltered > 0 ? 'flex' : 'none';
            return;
        }
        if (paginationContainer) paginationContainer.style.display = 'flex';

        // Nút Trước
        const prevLi = document.createElement('li');
        prevLi.className = 'page-item' + (currentPage === 1 ? ' disabled' : '');
        const prevBtn = document.createElement('button');
        prevBtn.className = 'page-link rounded-circle d-flex align-items-center justify-content-center';
        prevBtn.style.cssText = 'width:34px;height:34px;padding:0;';
        const prevIcon = document.createElement('i');
        prevIcon.className = 'fas fa-chevron-left';
        prevIcon.style.fontSize = '0.75rem';
        prevBtn.appendChild(prevIcon);
        prevLi.appendChild(prevBtn);
        prevLi.onclick = () => { if (currentPage > 1) { currentPage--; applyFilters(); } };
        paginationNav.appendChild(prevLi);

        // Các nút số trang
        for (let p = 1; p <= totalPages; p++) {
            if (p === 1 || p === totalPages || (p >= currentPage - 2 && p <= currentPage + 2)) {
                const li = document.createElement('li');
                li.className = 'page-item' + (p === currentPage ? ' active' : '');
                const pBtn = document.createElement('button');
                pBtn.className = 'page-link rounded-circle d-flex align-items-center justify-content-center';
                pBtn.style.cssText = 'width:34px;height:34px;padding:0;font-size:0.85rem;';
                pBtn.textContent = String(p);
                li.appendChild(pBtn);
                li.onclick = () => { currentPage = p; applyFilters(); };
                paginationNav.appendChild(li);
            } else if (p === currentPage - 3 || p === currentPage + 3) {
                const li = document.createElement('li');
                li.className = 'page-item disabled';
                const pSpan = document.createElement('span');
                pSpan.className = 'page-link border-0 bg-transparent';
                pSpan.style.cssText = 'width:28px;height:34px;line-height:34px;padding:0;text-align:center;';
                pSpan.textContent = '...';
                li.appendChild(pSpan);
                paginationNav.appendChild(li);
            }
        }

        // Nút Sau
        const nextLi = document.createElement('li');
        nextLi.className = 'page-item' + (currentPage === totalPages ? ' disabled' : '');
        const nextBtn = document.createElement('button');
        nextBtn.className = 'page-link rounded-circle d-flex align-items-center justify-content-center';
        nextBtn.style.cssText = 'width:34px;height:34px;padding:0;';
        const nextIcon = document.createElement('i');
        nextIcon.className = 'fas fa-chevron-right';
        nextIcon.style.fontSize = '0.75rem';
        nextBtn.appendChild(nextIcon);
        nextLi.appendChild(nextBtn);
        nextLi.onclick = () => { if (currentPage < totalPages) { currentPage++; applyFilters(); } };
        paginationNav.appendChild(nextLi);
    }
}

function filterGradesSkill(skill, btnEl) {
    document.querySelectorAll('.grade-filter-pill').forEach(el => el.classList.remove('active'));
    if (btnEl) btnEl.classList.add('active');
    currentSkillFilter = skill;
    currentPage = 1;
    applyFilters();
}
window.filterGradesSkill = filterGradesSkill;

function filterGradesCat(cat, btnEl) {
    document.querySelectorAll('.category-filter-btn').forEach(el => el.classList.remove('active'));
    if (btnEl) btnEl.classList.add('active');
    currentCatFilter = cat;
    currentPage = 1;
    applyFilters();
}
window.filterGradesCat = filterGradesCat;

// ── Xử lý tìm kiếm ──
const searchInput = document.getElementById('gradeSearchInput');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        currentSearch = this.value.trim().toLowerCase();
        currentPage = 1;
        applyFilters();
    });
}

// ── Xử lý hash URL khi deep-link ──
function handleHashTab() {
    const hash = window.location.hash;
    if (hash === '#paneAttendance' || hash === '#tabAttendance') {
        window.location.href = '<?= url("student/reports/learning-path") ?>#paneAttendance';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    handleHashTab();
    applyFilters();
});
window.addEventListener('hashchange', handleHashTab);
</script>
