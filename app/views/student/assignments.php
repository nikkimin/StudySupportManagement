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
$type          = $type ?? 'all';
$search        = $search ?? '';
$page          = $page ?? 1;
$perPage       = $perPage ?? 20;
$tabTotal      = $tabTotal ?? count($assignments);
$totalPages    = $totalPages ?? 1;

// Phân loại bài tập theo tab (chỉ khi chưa được phân trang từ controller)
$pendingList   ??= array_values(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'pending'));
$submittedList ??= array_values(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'submitted'));
$gradedList    ??= array_values(array_filter($assignments, fn($a) => ($a['status'] ?? '') === 'graded'));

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

<!-- ═══ Module Header Tabs: Bài tập & Kiểm tra ═══ -->
<div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 mb-4 pb-2 border-bottom">
    <div>
        <h4 class="fw-bold mb-1" style="color:var(--on-surface);">Bài tập &amp; Kiểm tra</h4>
        <p class="text-muted small mb-0">Theo dõi bài tập về nhà được giao và các bài kiểm tra, thi thử trực tuyến</p>
    </div>
    <div class="d-inline-flex p-1 rounded-pill border" style="background:var(--surface-container-low, #f1f5f9);">
        <a href="<?= url('student/assignments') ?>" class="btn btn-sm rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 btn-primary text-white shadow-sm">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">assignment</span>
            <span>Bài tập về nhà</span>
        </a>
        <a href="<?= url('student/quizzes') ?>" class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold d-inline-flex align-items-center gap-1.5 text-secondary border-0">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">quiz</span>
            <span>Bài kiểm tra &amp; Thi thử</span>
        </a>
    </div>
</div>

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
    <a href="?<?= http_build_query(array_merge($_GET, ['tab' => 'pending', 'page' => 1])) ?>"
       class="asgn-tab <?= $activeTab === 'pending' ? 'active' : '' ?>">
        <span class="material-symbols-outlined" style="font-size:1rem;">pending_actions</span>
        Chờ nộp
        <?php if ($pending > 0): ?><span class="badge rounded-pill ms-1 text-white" style="background:var(--error);font-size:.6rem;"><?= $pending ?></span><?php endif; ?>
    </a>
    <a href="?<?= http_build_query(array_merge($_GET, ['tab' => 'submitted', 'page' => 1])) ?>"
       class="asgn-tab <?= $activeTab === 'submitted' ? 'active' : '' ?>">
        <span class="material-symbols-outlined" style="font-size:1rem;">schedule_send</span>
        Đã nộp
    </a>
    <a href="?<?= http_build_query(array_merge($_GET, ['tab' => 'graded', 'page' => 1])) ?>"
       class="asgn-tab <?= $activeTab === 'graded' ? 'active' : '' ?>">
        <span class="material-symbols-outlined" style="font-size:1rem;">task_alt</span>
        Đã chấm
    </a>
</div>

<!-- Two-tier Filter Bar -->
<div class="card border-0 rounded-4 shadow-sm mb-4 p-0 overflow-hidden" style="background:var(--surface-container-lowest, #ffffff); border:1px solid rgba(195,201,176,.25)!important;">
    <!-- Quick Filter Pills -->
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center">
        <span class="text-outline small fw-bold me-1"><i class="fas fa-bolt text-warning me-1"></i>Lọc loại bài:</span>
        <a href="?<?= http_build_query(array_merge($_GET, ['type' => 'all', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $type === 'all' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            Tất cả
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['type' => 'writing', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $type === 'writing' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">draw</span> Bài viết
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['type' => 'essay', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $type === 'essay' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">edit_note</span> Bài luận
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['type' => 'quiz', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $type === 'quiz' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">quiz</span> Trắc nghiệm
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['type' => 'speaking', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $type === 'speaking' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">mic</span> Bài nói
        </a>
        <a href="?<?= http_build_query(array_merge($_GET, ['type' => 'project', 'page' => 1])) ?>"
           class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $type === 'project' ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>">
            <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">folder_open</span> Dự án
        </a>
    </div>

    <!-- Search input -->
    <form method="GET" action="<?= url('student/assignments') ?>" class="px-4 py-3 m-0 bg-light-subtle d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <input type="hidden" name="tab" value="<?= e($activeTab) ?>">
        <input type="hidden" name="type" value="<?= e($type) ?>">
        <div class="position-relative flex-grow-1" style="max-width:500px;">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" name="q" value="<?= e($search) ?>" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm kiếm theo tên bài tập, khóa học, giảng viên..." style="background:white;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        </div>
        <div class="d-flex gap-2 align-items-center">
            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 py-2 fw-semibold shadow-sm">
                <i class="fas fa-search me-1"></i>Tìm kiếm
            </button>
            <?php if (!empty($search) || $type !== 'all'): ?>
            <a href="<?= url('student/assignments?tab=' . $activeTab) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-2 fw-semibold">
                <i class="fas fa-undo me-1"></i>Xóa lọc
            </a>
            <?php endif; ?>
        </div>
    </form>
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
                    <button type="button" class="btn rounded-pill fw-bold px-4 py-2 text-white"
                            style="background:var(--primary);font-size:.82rem;"
                            onclick='openSubmitAssignmentModal(<?= htmlspecialchars(json_encode($a), ENT_QUOTES, "UTF-8") ?>)'>
                        <span class="material-symbols-outlined" style="font-size:.9rem;vertical-align:-.1em;">upload</span>
                        Nộp bài
                    </button>
                    <button type="button" class="btn rounded-pill fw-bold px-3 py-2"
                            style="background:var(--surface-container);color:var(--on-surface-variant);font-size:.82rem;"
                            onclick='openViewAssignmentModal(<?= htmlspecialchars(json_encode($a), ENT_QUOTES, "UTF-8") ?>)'>
                        Chi tiết
                    </button>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
    <?php if ($totalPages > 1): ?>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 pt-2 border-top">
        <p class="text-muted small mb-0">Hiển thị trang <?= $page ?> / <?= $totalPages ?> (Tổng <?= $tabTotal ?> bài tập)</p>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                        <i class="fas fa-chevron-left" style="font-size:0.75rem;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <?php if ($p == 1 || $p == $totalPages || ($p >= $page - 2 && $p <= $page + 2)): ?>
                    <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                        <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;font-size:0.85rem;" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                    <?php elseif ($p == $page - 3 || $p == $page + 3): ?>
                    <li class="page-item disabled"><span class="page-link border-0 bg-transparent" style="width:28px;height:34px;line-height:34px;padding:0;text-align:center;">...</span></li>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                        <i class="fas fa-chevron-right" style="font-size:0.75rem;"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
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
                <button type="button" class="btn rounded-pill fw-bold px-3 py-2"
                        style="background:var(--surface-container);color:var(--on-surface-variant);font-size:.82rem;"
                        onclick='openViewAssignmentModal(<?= htmlspecialchars(json_encode($a), ENT_QUOTES, "UTF-8") ?>)'>
                    Xem bài đã nộp
                </button>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
    <?php if ($totalPages > 1): ?>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 pt-2 border-top">
        <p class="text-muted small mb-0">Hiển thị trang <?= $page ?> / <?= $totalPages ?> (Tổng <?= $tabTotal ?> bài tập)</p>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                        <i class="fas fa-chevron-left" style="font-size:0.75rem;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <?php if ($p == 1 || $p == $totalPages || ($p >= $page - 2 && $p <= $page + 2)): ?>
                    <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                        <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;font-size:0.85rem;" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                    <?php elseif ($p == $page - 3 || $p == $page + 3): ?>
                    <li class="page-item disabled"><span class="page-link border-0 bg-transparent" style="width:28px;height:34px;line-height:34px;padding:0;text-align:center;">...</span></li>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                        <i class="fas fa-chevron-right" style="font-size:0.75rem;"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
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
        $scoreVal = $a['score'] ?? 0;
        $score90 = ($scoreVal > 10) ? round(($scoreVal / 100) * 9.0, 1) : (float)$scoreVal;
        $scorePct = ($score90 / 9.0) * 100;
        $scoreClass = $score90 >= 7.0 ? '' : ($score90 >= 5.0 ? 'mid' : 'low');
        $scoreColor = $score90 >= 7.0 ? 'var(--primary)' : ($score90 >= 5.0 ? 'var(--tertiary)' : 'var(--error)');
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
                        <div class="score-bar-wrap" style="width:120px;">
                            <div class="score-bar-fill <?= $scoreClass ?>" style="width:<?= $scorePct ?>%;"></div>
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge rounded-pill px-3 py-2 fw-bold"
                              style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:.72rem;">
                            <span class="material-symbols-outlined" style="font-size:.9rem;vertical-align:-.1em;">check_circle</span>
                            Đã chấm
                        </span>
                        <button type="button" class="btn rounded-pill fw-bold px-3 py-2"
                                style="background:var(--surface-container);color:var(--on-surface-variant);font-size:.82rem;"
                                onclick='openViewAssignmentModal(<?= htmlspecialchars(json_encode($a), ENT_QUOTES, "UTF-8") ?>)'>
                            Xem chi tiết
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
    <?php if ($totalPages > 1): ?>
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2 pt-2 border-top">
        <p class="text-muted small mb-0">Hiển thị trang <?= $page ?> / <?= $totalPages ?> (Tổng <?= $tabTotal ?> bài tập)</p>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;" href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>">
                        <i class="fas fa-chevron-left" style="font-size:0.75rem;"></i>
                    </a>
                </li>
                <?php endif; ?>
                <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                    <?php if ($p == 1 || $p == $totalPages || ($p >= $page - 2 && $p <= $page + 2)): ?>
                    <li class="page-item <?= $p == $page ? 'active' : '' ?>">
                        <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;font-size:0.85rem;" href="?<?= http_build_query(array_merge($_GET, ['page' => $p])) ?>"><?= $p ?></a>
                    </li>
                    <?php elseif ($p == $page - 3 || $p == $page + 3): ?>
                    <li class="page-item disabled"><span class="page-link border-0 bg-transparent" style="width:28px;height:34px;line-height:34px;padding:0;text-align:center;">...</span></li>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($page < $totalPages): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle d-flex align-items-center justify-content-center" style="width:34px;height:34px;padding:0;" href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>">
                        <i class="fas fa-chevron-right" style="font-size:0.75rem;"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- ════════════════════════════════════════════════════════════ -->
<!-- MODAL 1: NỘP BÀI TẬP (SUBMIT ASSIGNMENT)                     -->
<!-- ════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="submitAssignmentModal" tabindex="-1" aria-labelledby="submitAssignmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold text-primary" id="submitAssignmentModalLabel">
                        <span class="material-symbols-outlined align-middle me-1">upload_file</span>
                        Nộp bài tập
                    </h5>
                    <p class="text-secondary small mb-0" id="submitModalCourseInfo">Khóa học / Lớp học</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <form id="submitAssignmentForm" action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= e($_SESSION[CSRF_TOKEN_NAME] ?? '') ?>">
                <div class="modal-body px-4 py-3">
                    <!-- Assignment Info Card -->
                    <div class="rounded-3 p-3 mb-3" style="background:var(--surface-container-low); border: 1px solid var(--outline-variant);">
                        <h6 class="fw-bold mb-1" id="submitModalTitle">Tên bài tập</h6>
                        <p class="small text-secondary mb-2" id="submitModalDesc" style="white-space: pre-line; line-height: 1.5;"></p>
                        <div class="d-flex align-items-center gap-3 flex-wrap small text-outline">
                            <div><i class="fa-regular fa-clock me-1 text-warning"></i>Hạn nộp: <strong id="submitModalDeadline" class="text-dark"></strong></div>
                            <div><i class="fa-solid fa-chalkboard-user me-1 text-primary"></i>GV: <span id="submitModalTeacher"></span></div>
                        </div>
                    </div>

                    <!-- Text Content Area -->
                    <div class="mb-3">
                        <label class="form-label fw-bold small">
                            Nội dung bài làm / Bài viết trực tiếp
                        </label>
                        <textarea name="content" id="submitModalContent" class="form-control" rows="6"
                                  placeholder="Nhập nội dung bài luận, lời giải hoặc ghi chú cho giáo viên..."
                                  style="border-radius:10px; font-size:0.9rem; line-height:1.6;"></textarea>
                    </div>

                    <!-- File Attachment -->
                    <div class="mb-2">
                        <label class="form-label fw-bold small">
                            Đính kèm tệp bài làm (nếu có)
                        </label>
                        <input type="file" name="attachment" id="submitModalFile" class="form-control"
                               accept=".pdf,.doc,.docx,.txt,.zip,.rar,.png,.jpg,.jpeg"
                               style="border-radius:10px;">
                        <div class="form-text small" style="font-size:0.75rem;">
                            Chấp nhận định dạng: PDF, Word (.doc, .docx), TXT, ZIP, RAR, ảnh PNG/JPG. Dung lượng tối đa: 20MB.
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4 pt-1 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold text-white shadow-sm" style="background:var(--primary); border:none;">
                        <span class="material-symbols-outlined align-middle fs-6 me-1">send</span>
                        Gửi bài nộp
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ════════════════════════════════════════════════════════════ -->
<!-- MODAL 2: XEM CHI TIẾT BÀI TẬP / BÀI ĐÃ NỘP                  -->
<!-- ════════════════════════════════════════════════════════════ -->
<div class="modal fade" id="viewAssignmentModal" tabindex="-1" aria-labelledby="viewAssignmentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;">
            <div class="modal-header border-bottom-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="modal-title fw-bold text-primary" id="viewAssignmentModalLabel">
                        <span class="material-symbols-outlined align-middle me-1">assignment</span>
                        Chi tiết bài tập
                    </h5>
                    <p class="text-secondary small mb-0" id="viewModalCourse">Khóa học / Lớp học</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            <div class="modal-body px-4 py-3">
                <!-- Info Section -->
                <div class="rounded-3 p-3 mb-3" style="background:var(--surface-container-low); border: 1px solid var(--outline-variant);">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <h6 class="fw-bold mb-0 fs-6" id="viewModalTitle">Tiêu đề bài tập</h6>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold" id="viewModalStatusBadge"></span>
                    </div>
                    <p class="small text-secondary mb-2" id="viewModalDesc" style="white-space: pre-line; line-height: 1.5;"></p>
                    <div class="d-flex align-items-center gap-3 flex-wrap small text-outline">
                        <div><i class="fa-regular fa-clock me-1 text-warning"></i>Hạn nộp: <strong id="viewModalDeadline" class="text-dark"></strong></div>
                        <div><i class="fa-solid fa-chalkboard-user me-1 text-primary"></i>Giáo viên: <span id="viewModalTeacher"></span></div>
                    </div>
                </div>

                <!-- Submission Content (if submitted or graded) -->
                <div id="viewModalSubmittedSection" style="display:none;" class="mb-3">
                    <h6 class="fw-bold small text-uppercase mb-2 text-primary">
                        <span class="material-symbols-outlined align-middle fs-6 me-1">history_edu</span>
                        Bài làm bạn đã nộp
                    </h6>
                    <div class="p-3 bg-white rounded-3 border mb-2" id="viewModalSubmittedContent" style="font-size:0.88rem; line-height:1.6; max-height:200px; overflow-y:auto; white-space:pre-line;">
                    </div>
                    <div id="viewModalFileBox" style="display:none;" class="d-flex align-items-center gap-2 p-2.5 rounded-3 bg-light border small">
                        <span class="material-symbols-outlined text-primary fs-5">attachment</span>
                        <span class="text-truncate flex-grow-1" id="viewModalFileName">Tệp đính kèm</span>
                        <a href="#" id="viewModalFileDownload" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-bold">
                            Tải về
                        </a>
                    </div>
                    <div class="small text-muted mt-1" id="viewModalSubmittedAt"></div>
                </div>

                <!-- Teacher Feedback (if graded) -->
                <div id="viewModalFeedbackSection" style="display:none;" class="p-3 rounded-3 mb-2" style="background:#E8F5E9; border:1px solid #C8E6C9;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="fw-bold small text-uppercase mb-0 text-success">
                            <span class="material-symbols-outlined align-middle fs-6 me-1">verified</span>
                            Đánh giá từ giáo viên
                        </h6>
                        <span class="fw-black fs-5 text-success" id="viewModalScore"></span>
                    </div>
                    <p class="small text-dark fst-italic mb-0 mt-1" id="viewModalFeedbackText" style="line-height:1.5;"></p>
                </div>
            </div>
            <div class="modal-footer border-top-0 px-4 pb-4 pt-1 gap-2">
                <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Đóng</button>
                <button type="button" id="viewModalBtnSwitchToSubmit" class="btn btn-primary rounded-pill px-4 fw-bold text-white shadow-sm" style="display:none; background:var(--primary); border:none;">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">upload</span>
                    Nộp bài này ngay
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let currentSelectedAssignment = null;

function openSubmitAssignmentModal(a) {
    currentSelectedAssignment = a;
    const form = document.getElementById('submitAssignmentForm');
    if (form) {
        form.action = '<?= url("student/assignments/") ?>' + a.id + '/submit';
    }
    document.getElementById('submitModalTitle').textContent = a.title || 'Bài tập';
    document.getElementById('submitModalCourseInfo').textContent = (a.course || 'Khóa học') + ' · GV: ' + (a.teacher || '');
    document.getElementById('submitModalDesc').textContent = a.description || 'Không có mô tả chi tiết.';
    document.getElementById('submitModalDeadline').textContent = a.deadline || '';
    document.getElementById('submitModalTeacher').textContent = a.teacher || '';
    document.getElementById('submitModalContent').value = a.submission_content || '';
    document.getElementById('submitModalFile').value = '';

    const modalEl = document.getElementById('submitAssignmentModal');
    if (modalEl && window.bootstrap) {
        const viewModal = bootstrap.Modal.getInstance(document.getElementById('viewAssignmentModal'));
        if (viewModal) viewModal.hide();
        new bootstrap.Modal(modalEl).show();
    }
}

function openViewAssignmentModal(a) {
    currentSelectedAssignment = a;
    document.getElementById('viewModalTitle').textContent = a.title || 'Bài tập';
    document.getElementById('viewModalCourse').textContent = (a.course || 'Khóa học') + ' · GV: ' + (a.teacher || '');
    document.getElementById('viewModalDesc').textContent = a.description || 'Không có mô tả chi tiết.';
    document.getElementById('viewModalDeadline').textContent = a.deadline || '';
    document.getElementById('viewModalTeacher').textContent = a.teacher || '';

    const badge = document.getElementById('viewModalStatusBadge');
    const switchBtn = document.getElementById('viewModalBtnSwitchToSubmit');
    const submittedSec = document.getElementById('viewModalSubmittedSection');
    const feedbackSec = document.getElementById('viewModalFeedbackSection');
    const fileBox = document.getElementById('viewModalFileBox');

    if (a.status === 'pending') {
        badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-warning-subtle text-dark border border-warning-subtle';
        badge.textContent = 'Chưa nộp';
        switchBtn.style.display = 'inline-flex';
        submittedSec.style.display = 'none';
        feedbackSec.style.display = 'none';
    } else if (a.status === 'submitted') {
        badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-info-subtle text-info-emphasis border border-info-subtle';
        badge.textContent = 'Đã nộp · Chờ chấm';
        switchBtn.style.display = 'none';
        submittedSec.style.display = 'block';
        feedbackSec.style.display = 'none';
    } else if (a.status === 'graded') {
        badge.className = 'badge rounded-pill px-3 py-1.5 fw-bold bg-success-subtle text-success border border-success-subtle';
        badge.textContent = 'Đã chấm điểm';
        switchBtn.style.display = 'none';
        submittedSec.style.display = 'block';
        feedbackSec.style.display = 'block';
    }

    // Submitted content
    const contentEl = document.getElementById('viewModalSubmittedContent');
    if (a.submission_content) {
        contentEl.textContent = a.submission_content;
        contentEl.style.display = 'block';
    } else {
        contentEl.textContent = '(Không có văn bản bài làm trực tiếp)';
    }

    if (a.submitted_at) {
        document.getElementById('viewModalSubmittedAt').textContent = 'Đã nộp vào lúc: ' + a.submitted_at;
    } else {
        document.getElementById('viewModalSubmittedAt').textContent = '';
    }

    // File download
    if (a.submission_file) {
        fileBox.style.display = 'flex';
        document.getElementById('viewModalFileName').textContent = a.submission_file.split('/').pop();
        document.getElementById('viewModalFileDownload').href = '<?= url("") ?>' + '/' + a.submission_file;
    } else {
        fileBox.style.display = 'none';
    }

    // Feedback
    if (a.feedback) {
        document.getElementById('viewModalFeedbackText').textContent = '"' + a.feedback + '"';
    } else {
        document.getElementById('viewModalFeedbackText').textContent = 'Chưa có nhận xét chi tiết.';
    }

    if (a.score !== null && a.score !== undefined) {
        const sc = ((a.score / 100) * 9.0).toFixed(1);
        document.getElementById('viewModalScore').textContent = sc + ' / 9.0';
    } else {
        document.getElementById('viewModalScore').textContent = '';
    }

    const modalEl = document.getElementById('viewAssignmentModal');
    if (modalEl && window.bootstrap) {
        new bootstrap.Modal(modalEl).show();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const switchBtn = document.getElementById('viewModalBtnSwitchToSubmit');
    if (switchBtn) {
        switchBtn.addEventListener('click', function() {
            if (currentSelectedAssignment) {
                openSubmitAssignmentModal(currentSelectedAssignment);
            }
        });
    }
});
</script>
