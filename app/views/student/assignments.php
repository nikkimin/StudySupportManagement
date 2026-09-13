<?php
/**
 * Student Assignments View
 * Bootstrap 5 + Custom CSS
 */

$typeIcons = [
    'essay'   => 'edit_note',
    'writing' => 'draw',
    'quiz'    => 'quiz',
    'speaking'=> 'mic',
    'project' => 'folder_open',
];
$typeLabels = [
    'essay'   => 'Bài luận',
    'writing' => 'Bài viết',
    'quiz'    => 'Bài kiểm tra',
    'speaking'=> 'Bài nói',
    'project' => 'Dự án',
];

// Khởi tạo an toàn các biến truyền từ controller
$assignments   = $assignments ?? [];
$activeTab     = $activeTab ?? 'pending';
$total         = $total ?? count($assignments);
$pending       = $pending ?? count(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'pending'));
$submitted     = $submitted ?? count(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'submitted'));
$graded        = $graded ?? count(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'graded'));
$avgScore      = $avgScore ?? null;

// Phân loại bài tập theo tab
$pendingList   = array_values(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'pending'));
$submittedList = array_values(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'submitted'));
$gradedList    = array_values(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'graded'));

// Sắp xếp pending theo deadline gần nhất
usort($pendingList, fn($a, $b) => strcmp($a['deadline'], $b['deadline']));

// Hàm tính thời gian còn lại
function timeLeft(string $deadline): string {
    $diff = strtotime($deadline) - time();
    if ($diff < 0) return '<span style="color:var(--error);">Đã quá hạn</span>';
    if ($diff < 3600) return '<span style="color:var(--error);">Còn ' . round($diff/60) . ' phút</span>';
    if ($diff < 86400) return '<span style="color:var(--tertiary);">Còn ' . round($diff/3600) . ' giờ</span>';
    return '<span style="color:var(--on-surface-variant);">Còn ' . round($diff/86400) . ' ngày</span>';
}
?>

<style>
/* ── Assignment page ── */
.asgn-tab {
    padding: 10px 24px;
    border-radius: 50px;
    font-weight: 700;
    font-size: .85rem;
    border: none;
    cursor: pointer;
    transition: all .2s;
    color: var(--on-surface-variant);
    background: transparent;
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}
.asgn-tab.active {
    background: var(--surface-container-lowest);
    color: var(--primary);
    box-shadow: 0 2px 8px rgba(25,29,18,.07);
}
.asgn-tab:hover:not(.active) { color: var(--primary); }

.asgn-card {
    background: var(--surface-container-lowest);
    border-radius: 10px;
    border: 1px solid rgba(195,201,176,.2);
    padding: 24px 28px;
    transition: box-shadow .2s, transform .15s;
    position: relative;
    overflow: hidden;
}
.asgn-card:hover {
    box-shadow: 0 8px 30px rgba(25,29,18,.08);
    transform: translateY(-2px);
}
.asgn-card.urgent {
    border-left: 4px solid var(--error);
}
.asgn-card.soon {
    border-left: 4px solid var(--tertiary-container);
}

.type-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 10px;
    border-radius: 50px;
    font-size: .65rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .5px;
    background: var(--secondary-container);
    color: var(--on-secondary-container);
}

.stat-mini {
    background: var(--surface-container-lowest);
    border-radius: 8px;
    border: 1px solid rgba(195,201,176,.2);
    padding: 20px;
    text-align: center;
}

.score-bar-wrap {
    height: 6px;
    background: rgba(195,201,176,.3);
    border-radius: 50px;
    overflow: hidden;
    margin-top: 8px;
}
.score-bar-fill {
    height: 100%;
    border-radius: 50px;
    background: var(--primary);
    transition: width 1s ease;
}
.score-bar-fill.low { background: var(--error); }
.score-bar-fill.mid { background: var(--tertiary-container); }
</style>


<!-- ═══ Stat Mini Cards ═══ -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <span class="material-symbols-outlined d-block mb-1" style="font-size:1.6rem;color:var(--primary);">assignment</span>
            <div class="fw-bolder" style="font-size:1.6rem;color:var(--primary);"><?= $total ?></div>
            <div class="fw-medium" style="font-size:.75rem;color:var(--outline);">Tổng bài tập</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <span class="material-symbols-outlined d-block mb-1" style="font-size:1.6rem;color:var(--error);">pending_actions</span>
            <div class="fw-bolder" style="font-size:1.6rem;color:var(--error);"><?= $pending ?></div>
            <div class="fw-medium" style="font-size:.75rem;color:var(--outline);">Cần nộp</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <span class="material-symbols-outlined d-block mb-1" style="font-size:1.6rem;color:var(--tertiary);">schedule_send</span>
            <div class="fw-bolder" style="font-size:1.6rem;color:var(--tertiary);"><?= $submitted ?></div>
            <div class="fw-medium" style="font-size:.75rem;color:var(--outline);">Đã nộp</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <span class="material-symbols-outlined d-block mb-1" style="font-size:1.6rem;color:var(--secondary);">task_alt</span>
            <div class="fw-bolder" style="font-size:1.6rem;color:var(--secondary);"><?= $avgScore !== null ? $avgScore . '/9.0' : '—' ?></div>
            <div class="fw-medium" style="font-size:.75rem;color:var(--outline);">Điểm TB bài đã chấm</div>
        </div>
    </div>
</div>

<!-- ═══ Tabs ═══ -->
<div class="d-flex gap-1 mb-4 p-1 rounded-pill d-inline-flex flex-wrap" style="background:var(--surface-container-low);">
    <a href="<?= url('student/assignments?tab=pending') ?>"
       class="asgn-tab <?= $activeTab === 'pending' ? 'active' : '' ?>">
        <span class="material-symbols-outlined" style="font-size:1rem;">pending_actions</span>
        Chờ nộp
        <?php if ($pending > 0): ?><span class="badge rounded-pill ms-1 text-white" style="background:var(--error);font-size:.6rem;"><?= $pending ?></span><?php endif; ?>
    </a>
    <a href="<?= url('student/assignments?tab=submitted') ?>"
       class="asgn-tab <?= $activeTab === 'submitted' ? 'active' : '' ?>">
        <span class="material-symbols-outlined" style="font-size:1rem;">schedule_send</span>
        Đã nộp
    </a>
    <a href="<?= url('student/assignments?tab=graded') ?>"
       class="asgn-tab <?= $activeTab === 'graded' ? 'active' : '' ?>">
        <span class="material-symbols-outlined" style="font-size:1rem;">task_alt</span>
        Đã chấm
    </a>
</div>

<!-- ═══ Tab: PENDING ═══ -->
<?php if ($activeTab === 'pending'): ?>
<div class="d-flex flex-column gap-3">
    <?php if (empty($pendingList)): ?>
    <div class="text-center py-5 rounded-4 border border-dashed" style="border-color:rgba(195,201,176,.5)!important;background:rgba(242,245,227,.4);">
        <span class="material-symbols-outlined mb-2" style="font-size:3rem;color:var(--outline);">check_circle</span>
        <p class="fw-bolder mb-1" style="color:var(--on-surface);">Tuyệt vời! Không còn bài tập nào chờ nộp.</p>
        <p class="mb-0" style="color:var(--outline);font-size:.875rem;">Tất cả bài tập đã được nộp đúng hạn.</p>
    </div>
    <?php else: ?>
    <?php foreach ($pendingList as $a):
        $diffSecs = strtotime($a['deadline']) - time();
        $urgentClass = $diffSecs < 86400 ? 'urgent' : ($diffSecs < 3 * 86400 ? 'soon' : '');
        $icon = $typeIcons[$a['type']] ?? 'assignment';
        $label = $typeLabels[$a['type']] ?? 'Bài tập';
    ?>
    <div id="asgn-<?= $a['id'] ?>" data-highlight-id="asgn-<?= $a['id'] ?>" class="asgn-card <?= $urgentClass ?>">
        <div class="row align-items-start g-3">
            <!-- Icon + Info -->
            <div class="col-12 col-md-8">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:48px;height:48px;background:rgba(26,52,100,.1);">
                        <span class="material-symbols-outlined" style="color:var(--primary);font-size:1.4rem;"><?= $icon ?></span>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <span class="type-badge">
                                <span class="material-symbols-outlined" style="font-size:.7rem;"><?= $icon ?></span>
                                <?= $label ?>
                            </span>
                            <span class="fw-medium" style="font-size:.75rem;color:var(--outline);"><?= e($a['course']) ?></span>
                        </div>
                        <h5 class="fw-bolder mb-1" style="font-size:1rem;"><?= e($a['title']) ?></h5>
                        <p class="mb-0 fw-medium" style="font-size:.82rem;color:var(--on-surface-variant);line-height:1.5;"><?= e($a['description']) ?></p>
                    </div>
                </div>
            </div>
            <!-- Deadline + Action -->
            <div class="col-12 col-md-4 d-flex flex-column align-items-md-end gap-2">
                <div class="text-md-end">
                    <p class="mb-0 fw-bolder text-uppercase" style="font-size:.6rem;letter-spacing:1px;color:var(--outline);">Hạn nộp</p>
                    <p class="mb-0 fw-bold" style="font-size:.88rem;"><?= date('d/m/Y H:i', strtotime($a['deadline'])) ?></p>
                    <p class="mb-0" style="font-size:.82rem;"><?= timeLeft($a['deadline']) ?></p>
                </div>
                <div class="d-flex gap-2 flex-wrap justify-content-md-end">
                    <button class="btn rounded-pill fw-bold px-4 py-2 text-white"
                            style="background:var(--primary);font-size:.82rem;">
                        <span class="material-symbols-outlined" style="font-size:.9rem;vertical-align:-.1em;">upload</span>
                        Nộp bài
                    </button>
                    <button class="btn rounded-pill fw-bold px-3 py-2"
                            style="background:var(--surface-container);color:var(--on-surface-variant);font-size:.82rem;">
                        Chi tiết
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ═══ Tab: SUBMITTED ═══ -->
<?php if ($activeTab === 'submitted'): ?>
<div class="d-flex flex-column gap-3">
    <?php if (empty($submittedList)): ?>
    <div class="text-center py-5 rounded-4" style="background:rgba(242,245,227,.4);">
        <p class="mb-0 fw-medium" style="color:var(--outline);">Chưa có bài nào đang chờ chấm.</p>
    </div>
    <?php else: ?>
    <?php foreach ($submittedList as $a):
        $icon = $typeIcons[$a['type']] ?? 'assignment';
        $label = $typeLabels[$a['type']] ?? 'Bài tập';
    ?>
    <div id="asgn-<?= $a['id'] ?>" data-highlight-id="asgn-<?= $a['id'] ?>" class="asgn-card">
        <div class="row align-items-center g-3">
            <div class="col-12 col-md-8">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:48px;height:48px;background:rgba(113,92,0,.1);">
                        <span class="material-symbols-outlined" style="color:var(--tertiary);font-size:1.4rem;"><?= $icon ?></span>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <span class="type-badge" style="background:rgba(226,191,52,.2);color:var(--tertiary);">
                                <?= $label ?>
                            </span>
                            <span class="fw-medium" style="font-size:.75rem;color:var(--outline);"><?= e($a['course']) ?></span>
                        </div>
                        <h5 class="fw-bolder mb-1" style="font-size:1rem;"><?= e($a['title']) ?></h5>
                        <p class="mb-0" style="font-size:.78rem;color:var(--outline);">
                            Đã nộp lúc: <strong><?= date('d/m/Y H:i', strtotime($a['submitted_at'])) ?></strong>
                            &bull; GV: <?= e($a['teacher']) ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4 d-flex flex-column align-items-md-end gap-2">
                <span class="badge rounded-pill px-3 py-2 fw-bold"
                      style="background:rgba(226,191,52,.2);color:var(--tertiary);font-size:.72rem;">
                    <span class="material-symbols-outlined" style="font-size:.9rem;vertical-align:-.1em;">hourglass_top</span>
                    Đang chờ chấm
                </span>
                <button class="btn rounded-pill fw-bold px-3 py-2"
                        style="background:var(--surface-container);color:var(--on-surface-variant);font-size:.82rem;">
                    Xem bài đã nộp
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ═══ Tab: GRADED ═══ -->
<?php if ($activeTab === 'graded'): ?>
<div class="d-flex flex-column gap-3">
    <?php if (empty($gradedList)): ?>
    <div class="text-center py-5 rounded-4" style="background:rgba(242,245,227,.4);">
        <p class="mb-0 fw-medium" style="color:var(--outline);">Chưa có bài nào được chấm điểm.</p>
    </div>
    <?php else: ?>
    <?php foreach ($gradedList as $a):
        $icon = $typeIcons[$a['type']] ?? 'assignment';
        $label = $typeLabels[$a['type']] ?? 'Bài tập';
        $scorePct = $a['score'] ?? 0;
        $scoreClass = $scorePct >= 80 ? '' : ($scorePct >= 60 ? 'mid' : 'low');
        $scoreColor = $scorePct >= 80 ? 'var(--primary)' : ($scorePct >= 60 ? 'var(--tertiary)' : 'var(--error)');
        $score90 = round(($scorePct / 100) * 9.0, 1);
    ?>
    <div id="asgn-<?= $a['id'] ?>" data-highlight-id="asgn-<?= $a['id'] ?>" class="asgn-card">
        <div class="row align-items-start g-3">
            <div class="col-12 col-md-7">
                <div class="d-flex align-items-start gap-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:48px;height:48px;background:rgba(60,105,52,.1);">
                        <span class="material-symbols-outlined" style="color:var(--secondary);font-size:1.4rem;"><?= $icon ?></span>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <span class="type-badge" style="background:var(--secondary-container);color:var(--on-secondary-container);">
                                <?= $label ?>
                            </span>
                            <span class="fw-medium" style="font-size:.75rem;color:var(--outline);"><?= e($a['course']) ?></span>
                        </div>
                        <h5 class="fw-bolder mb-2" style="font-size:1rem;"><?= e($a['title']) ?></h5>
                        <?php if ($a['feedback']): ?>
                        <div class="rounded-3 p-3" style="background:var(--surface-container-low);">
                            <p class="mb-0 fw-bolder text-uppercase" style="font-size:.6rem;letter-spacing:1px;color:var(--outline);">Nhận xét giáo viên</p>
                            <p class="mb-0 fst-italic fw-medium mt-1" style="font-size:.82rem;color:var(--on-surface-variant);">
                                "<?= e($a['feedback']) ?>"
                            </p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-5">
                <div class="d-flex flex-column align-items-md-end gap-3">
                    <!-- Score display -->
                    <div class="text-md-end">
                        <p class="mb-0 fw-bolder text-uppercase" style="font-size:.6rem;letter-spacing:1px;color:var(--outline);">Điểm số</p>
                        <span class="fw-bolder" style="font-size:2rem;color:<?= $scoreColor ?>;line-height:1;"><?= $score90 ?></span>
                        <span class="fw-bold" style="font-size:1rem;color:var(--outline);">/9.0</span>
                        <div class="score-bar-wrap" style="width:120px;<?= $scoreClass !== '' ? '' : '' ?>">
                            <div class="score-bar-fill <?= $scoreClass ?>" style="width:<?= $scorePct ?>%;"></div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge rounded-pill px-3 py-2 fw-bold"
                              style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:.72rem;">
                            <span class="material-symbols-outlined" style="font-size:.9rem;vertical-align:-.1em;">check_circle</span>
                            Đã chấm
                        </span>
                        <button class="btn rounded-pill fw-bold px-3 py-2"
                                style="background:var(--surface-container);color:var(--on-surface-variant);font-size:.82rem;">
                            Xem chi tiết
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php endif; ?>
