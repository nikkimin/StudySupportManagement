<?php
/**
 * Teacher - Danh sách bài kiểm tra (Bảng dữ liệu v2)
 */
$quizzes ??= [];
$classes ??= [];

$classMap = [];
foreach ($classes as $c) {
    $classMap[$c['id']] = $c['name'];
}

// Thống kê
$totalQuizzes = count($quizzes);
$activeCount  = count(array_filter($quizzes, fn($q) => !empty($q['is_active'])));
$hiddenCount  = $totalQuizzes - $activeCount;
$totalQuestions = array_sum(array_map(fn($q) => (int)($q['question_count'] ?? 0), $quizzes));

// Trích xuất bộ lọc
$filterCategory = $filters['category'] ?? '';
$filterSkill    = $filters['skill_type'] ?? '';
$filterStatus   = $filters['status'] ?? '';
?>

<style>
    /* ===== Banner Header ===== */
    .quiz-banner {
        background: linear-gradient(135deg, #16538E 0%, #1698DC 50%, #0d1c38 100%);
        border-radius: 12px;
        padding: 36px 40px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }
    .quiz-banner h2 { color: #fff; font-size: 1.8rem; font-weight: 800; letter-spacing: -0.5px; }
    .quiz-banner p { color: rgba(255,255,255,0.7); font-size: 0.9rem; }
    .quiz-banner .btn-create {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.25);
        color: #fff;
        font-weight: 700;
        border-radius: 50px;
        padding: 10px 24px;
        transition: all 0.3s;
        text-decoration: none;
    }
    .quiz-banner .btn-create:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }
    .quiz-banner .btn-writing {
        background: rgba(255,82,82,0.2);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,82,82,0.35);
        color: #ff8a80;
        font-weight: 700;
        border-radius: 50px;
        padding: 10px 24px;
        transition: all 0.3s;
        text-decoration: none;
    }
    .quiz-banner .btn-writing:hover {
        background: rgba(255,82,82,0.35);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        color: #fff;
    }

    /* Stats bar */
    .stats-bar {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .stat-card {
        background: var(--surface-container-lowest);
        border: 1px solid rgba(195,201,176,0.2);
        border-radius: 8px;
        padding: 16px 20px;
        flex: 1;
        min-width: 140px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.2s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.04); }
    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .stat-value { font-size: 1.4rem; font-weight: 800; color: var(--on-surface); line-height: 1; }
    .stat-label { font-size: 0.7rem; font-weight: 600; color: var(--outline); text-transform: uppercase; letter-spacing: 0.03em; }

    /* Custom Table styling */
    .table-container {
        background: var(--surface-container-lowest);
        border: 1px solid rgba(195,201,176,0.2);
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.02);
    }
    .table-custom th {
        background: var(--surface-container-low);
        color: var(--on-surface-variant);
        font-weight: 700;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 16px;
        border-bottom: 1.5px solid var(--outline-variant);
    }
    .table-custom td {
        padding: 16px;
        vertical-align: middle;
        border-bottom: 1px solid var(--outline-variant);
        font-size: 0.875rem;
    }
    .table-custom tr:last-child td {
        border-bottom: none;
    }
    .table-custom tr:hover td {
        background: var(--surface-container-low);
    }

    /* Access Code element */
    .access-code-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(22, 152, 220, 0.08);
        border: 1.5px dashed rgba(22, 152, 220, 0.3);
        color: #16538E;
        font-family: monospace;
        font-size: 0.9rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 6px;
    }
    .copy-btn {
        border: none;
        background: none;
        padding: 0;
        cursor: pointer;
        color: var(--outline);
        display: inline-flex;
        align-items: center;
        transition: color 0.15s;
    }
    .copy-btn:hover { color: var(--primary); }

    /* Toggle switch styling */
    .status-switch {
        position: relative;
        display: inline-block;
        width: 38px;
        height: 20px;
    }
    .status-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 20px;
    }
    .slider:before {
        position: absolute;
        content: "";
        height: 14px;
        width: 14px;
        left: 3px;
        bottom: 3px;
        background-color: white;
        transition: .4s;
        border-radius: 50%;
    }
    input:checked + .slider {
        background-color: #2E7D32;
    }
    input:checked + .slider:before {
        transform: translateX(18px);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--surface-container-lowest);
        border-radius: 12px;
        border: 2px dashed var(--outline-variant);
    }
</style>

<?php if (currentRole() !== ROLE_MANAGER): ?>
<div class="d-flex justify-content-end align-items-center gap-2 mb-4">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/pending-writing') ?>" class="btn btn-outline-danger rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="font-size: 0.88rem;">
        <span class="material-symbols-outlined fs-5">rate_review</span> Chấm bài viết
    </a>
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/create') ?>" class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" style="font-size: 0.88rem;">
        <span class="material-symbols-outlined fs-5">add_circle</span> Tạo bài mới
    </a>
</div>
<?php endif; ?>

<!-- ===== Switch Tabs: Hiện hành / Lịch sử ===== -->
<style>
    .quiz-tab-switch {
        display: inline-flex;
        background: var(--surface-container-low);
        border-radius: 50px;
        padding: 4px;
        margin-bottom: 20px;
        gap: 4px;
    }
    .quiz-tab-btn {
        border: none;
        background: transparent;
        color: var(--on-surface-variant);
        font-weight: 700;
        font-size: 0.85rem;
        padding: 9px 20px;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all .2s;
        cursor: pointer;
    }
    .quiz-tab-btn.active {
        background: var(--primary);
        color: #fff;
        box-shadow: 0 3px 10px rgba(22,83,142,0.25);
    }
    tr.quiz-row-hidden { display: none !important; }
</style>
<div class="quiz-tab-switch" id="quizTabSwitch">
    <button type="button" class="quiz-tab-btn active" data-tab="current">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">play_circle</span>
        Bài tập & Đề thi hiện hành
    </button>
    <button type="button" class="quiz-tab-btn" data-tab="history">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">history</span>
        Lịch sử đề bài & Kho lưu trữ
    </button>
</div>

<!-- ===== Filters ===== -->
<form method="GET" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>" class="card card-body border-0 shadow-sm rounded-4 mb-4" style="background:var(--surface-container-lowest);">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold m-0" style="color:var(--on-surface);">Bộ lọc tìm kiếm</h6>
        <?php 
            $hasFilters = (!empty($_GET['class_ids']) || !empty($_GET['category']) || !empty($_GET['skill_type']) || !empty($_GET['status']));
            $filterCount = count((array)($_GET['class_ids'] ?? [])) + ($filterCategory ? 1 : 0) + ($filterSkill ? 1 : 0) + ($filterStatus ? 1 : 0);
        ?>
        <button class="btn rounded-pill fw-bold px-3 py-1 d-flex align-items-center gap-1"
                type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
            <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
            <?= $hasFilters ? 'Thu gọn' : 'Mở rộng bộ lọc' ?>
            <?php if ($filterCount > 0) echo "<span class='badge bg-primary rounded-circle ms-1'>{$filterCount}</span>"; ?>
        </button>
    </div>
    
    <div class="collapse <?= $hasFilters ? 'show' : '' ?>" id="filterCollapse">
        <div class="row g-3">
            <div class="col-12 col-md-3">
                <label class="form-label fw-bold small text-outline">Lớp học</label>
                <div class="dropdown">
                    <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                            type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                            style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                        <span class="text-truncate filter-dropdown-text" data-default="Tất cả lớp">
                            <?php 
                            $selectedClasses = (array)($_GET['class_ids'] ?? []);
                            $selectedClassNames = [];
                            foreach ($selectedClasses as $sc) {
                                if (isset($classMap[$sc])) $selectedClassNames[] = $classMap[$sc];
                            }
                            if (empty($selectedClassNames)) {
                                echo '<span class="text-muted">Tất cả lớp</span>';
                            } elseif (count($selectedClassNames) === 1) {
                                echo e($selectedClassNames[0]);
                            } else {
                                echo 'Đã chọn (' . count($selectedClassNames) . ')';
                            }
                            ?>
                        </span>
                        <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                    </button>
                    <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($classMap as $val => $lbl):
                                $isChecked = in_array((string)$val, $selectedClasses); ?>
                            <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                <input type="checkbox" name="class_ids[]" value="<?= e($val) ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                <span><?= e($lbl) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label fw-bold small text-outline">Loại bài</label>
                <select name="category" class="form-select form-control-custom" style="min-height: 38px; font-size:0.85rem;">
                    <option value="">Tất cả loại bài</option>
                    <option value="exercise" <?= ($_GET['category'] ?? '') === 'exercise' ? 'selected' : '' ?>>Bài tập</option>
                    <option value="test" <?= ($_GET['category'] ?? '') === 'test' ? 'selected' : '' ?>>Bài kiểm tra</option>
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label fw-bold small text-outline">Kỹ năng</label>
                <select name="skill_type" class="form-select form-control-custom" style="min-height: 38px; font-size:0.85rem;">
                    <option value="">Tất cả kỹ năng</option>
                    <option value="listening" <?= ($_GET['skill_type'] ?? '') === 'listening' ? 'selected' : '' ?>>Listening 🎧</option>
                    <option value="reading" <?= ($_GET['skill_type'] ?? '') === 'reading' ? 'selected' : '' ?>>Reading 📖</option>
                    <option value="writing" <?= ($_GET['skill_type'] ?? '') === 'writing' ? 'selected' : '' ?>>Writing ✍️</option>
                </select>
            </div>
            
            <div class="col-12 col-md-3">
                <label class="form-label fw-bold small text-outline">Trạng thái</label>
                <select name="status" class="form-select form-control-custom" style="min-height: 38px; font-size:0.85rem;">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active" <?= ($_GET['status'] ?? '') === 'active' ? 'selected' : '' ?>>Đang mở</option>
                    <option value="inactive" <?= ($_GET['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Tạm ẩn</option>
                </select>
            </div>
        </div>
        
        <div class="d-flex justify-content-end gap-2 mt-3 pt-3 border-top">
            <?php if ($hasFilters): ?>
                <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa bộ lọc</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Áp dụng</button>
        </div>
    </div>
</form>

<?php if (!empty($quizzes)): ?>
    <!-- ===== Quiz Table View ===== -->
    <div class="table-container shadow-sm">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th style="width: 30%">Tiêu đề</th>
                        <th>Loại bài</th>
                        <th>Kỹ năng</th>
                        <th>Mã làm bài</th>
                        <th>Số câu/Tasks</th>
                        <th>Hạn nộp</th>
                        <th>Trạng thái</th>
                        <th style="width: 15%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($quizzes as $quiz): 
                        $isTest = ($quiz['category'] ?? '') === 'test';
                        $skill = $quiz['skill_type'] ?? '';
                        $isExpired = !empty($quiz['due_date']) && strtotime($quiz['due_date']) < time();
                    ?>
                    <tr data-active="<?= !empty($quiz['is_active']) ? '1' : '0' ?>">
                        <td>
                            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}") ?>" class="fw-bold text-decoration-none text-dark">
                                <?= e($quiz['title']) ?>
                            </a>
                            <?php if (!empty($quiz['document_slug'])): ?>
                                <div class="mt-1 d-flex align-items-center gap-1">
                                    <a href="<?= url('tai-lieu/' . $quiz['document_slug']) ?>" target="_blank" class="badge rounded-pill text-decoration-none" style="background: rgba(13,110,253,0.1); color: #0d6efd; font-size: 0.68rem; font-weight: 700;">
                                        <span class="material-symbols-outlined align-middle" style="font-size: 0.8rem;">menu_book</span> Kho tài liệu
                                    </a>
                                    <a href="<?= url('tai-lieu/' . $quiz['document_slug'] . '/lam-bai') ?>" target="_blank" class="badge rounded-pill text-decoration-none" style="background: rgba(46,125,50,0.1); color: #2e7d32; font-size: 0.68rem; font-weight: 700;">
                                        <span class="material-symbols-outlined align-middle" style="font-size: 0.8rem;">play_arrow</span> Tự luyện
                                    </a>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isTest): ?>
                                <span class="badge px-3 py-2 rounded-pill bg-danger text-white">Kiểm tra</span>
                            <?php else: ?>
                                <span class="badge px-3 py-2 rounded-pill bg-success text-white">Bài tập</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($skill === 'listening'): ?>
                                <span class="badge px-3 py-2 rounded-pill bg-warning text-dark"><span class="material-symbols-outlined align-middle fs-6 me-1">headphones</span>Listening</span>
                            <?php elseif ($skill === 'reading'): ?>
                                <span class="badge px-3 py-2 rounded-pill bg-primary text-white"><span class="material-symbols-outlined align-middle fs-6 me-1">auto_stories</span>Reading</span>
                            <?php else: ?>
                                <span class="badge px-3 py-2 rounded-pill bg-secondary text-white"><span class="material-symbols-outlined align-middle fs-6 me-1">edit_note</span>Writing</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($isTest && !empty($quiz['access_code'])): ?>
                                <div class="access-code-badge">
                                    <span><?= e($quiz['access_code']) ?></span>
                                    <button type="button" class="copy-btn" onclick="copyCode('<?= e($quiz['access_code']) ?>', this)" title="Copy mã">
                                        <span class="material-symbols-outlined" style="font-size:1.1rem;">content_copy</span>
                                    </button>
                                </div>
                            <?php else: ?>
                                <span class="text-muted">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-center fw-bold">
                            <?php if ($skill === 'writing'): ?>
                                <?= (int)($quiz['writing_task_count'] ?? 1) ?> Tasks
                            <?php else: ?>
                                <?= (int)($quiz['question_count'] ?? 0) ?> Câu
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (!empty($quiz['due_date'])): ?>
                                <span class="<?= $isExpired ? 'text-danger' : 'text-warning' ?> fw-semibold" style="font-size:0.8rem;">
                                    <?= date('d/m/Y H:i', strtotime($quiz['due_date'])) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-muted">Không giới hạn</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if (currentRole() === ROLE_MANAGER): ?>
                                <span class="badge rounded-pill <?= $quiz['is_active'] ? 'bg-success' : 'bg-secondary' ?>" style="font-size:0.75rem;">
                                    <?= $quiz['is_active'] ? 'Đang mở' : 'Tạm ẩn' ?>
                                </span>
                            <?php else: ?>
                            <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/toggle/{$quiz['id']}") ?>" id="toggleForm_<?= $quiz['id'] ?>">
                                <?= csrfField() ?>
                                <label class="status-switch">
                                    <input type="checkbox" <?= $quiz['is_active'] ? 'checked' : '' ?> onchange="document.getElementById('toggleForm_<?= $quiz['id'] ?>').submit()">
                                    <span class="slider"></span>
                                </label>
                            </form>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-secondary dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                    Quản lý
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                    <li>
                                        <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}") ?>">
                                            <span class="material-symbols-outlined text-primary">visibility</span> Xem chi tiết
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/{$quiz['id']}/submissions") ?>">
                                            <span class="material-symbols-outlined text-success">assessment</span> Sổ điểm kết quả
                                        </a>
                                    </li>
                                    <?php if (!empty($quiz['document_slug'])): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-primary" href="<?= url('tai-lieu/' . $quiz['document_slug']) ?>" target="_blank">
                                            <span class="material-symbols-outlined">menu_book</span> Xem trong Kho tài liệu
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-success" href="<?= url('tai-lieu/' . $quiz['document_slug'] . '/lam-bai') ?>" target="_blank">
                                            <span class="material-symbols-outlined">play_arrow</span> Làm thử bài tự luyện
                                        </a>
                                    </li>
                                    <li>
                                        <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/publish-to-document/{$quiz['id']}") ?>" class="m-0">
                                            <?= csrfField() ?>
                                            <button type="submit" class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-info border-0 bg-transparent w-100 text-start">
                                                <span class="material-symbols-outlined">sync</span> Đồng bộ lại Kho tài liệu
                                            </button>
                                        </form>
                                    </li>
                                    <?php elseif (currentRole() !== ROLE_MANAGER): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <button type="button" class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2 text-primary border-0 bg-transparent w-100 text-start" onclick="openPublishModal(<?= $quiz['id'] ?>, <?= htmlspecialchars(json_encode($quiz['title'])) ?>, '<?= e($quiz['skill_type']) ?>', <?= (int)($quiz['duration_minutes'] ?: 60) ?>)">
                                            <span class="material-symbols-outlined">library_add</span> Đưa vào Kho tài liệu
                                        </button>
                                    </li>
                                    <?php endif; ?>
                                    <?php if (currentRole() !== ROLE_MANAGER): ?>
                                    <li>
                                        <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/edit/{$quiz['id']}") ?>">
                                            <span class="material-symbols-outlined text-warning">edit</span> Chỉnh sửa
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . "/quizzes/delete/{$quiz['id']}") ?>" class="form-delete-quiz" data-title="<?= e($quiz['title']) ?>">
                                            <?= csrfField() ?>
                                            <button type="submit" class="dropdown-item rounded-3 text-danger d-flex align-items-center gap-2 py-2 w-100 text-start border-0 bg-transparent">
                                                <span class="material-symbols-outlined">delete</span> Xóa bài
                                            </button>
                                        </form>
                                    </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php else: ?>
    <!-- ===== Empty State ===== -->
    <div class="empty-state">
        <div class="empty-state-icon">
            <span class="material-symbols-outlined" style="font-size:2.5rem;color:var(--outline-variant);">quiz</span>
        </div>
        <h5 class="fw-bold mb-2" style="color:var(--on-surface);">Chưa có bài kiểm tra nào</h5>
        <p class="text-outline fw-medium mb-4" style="font-size:0.9rem;max-width:400px;margin:0 auto;">
            Tạo bài tập hoặc bài kiểm tra trắc nghiệm đầu tiên cho lớp học của bạn.
        </p>
        <?php if (currentRole() !== ROLE_MANAGER): ?>
        <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/create') ?>"
           class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
           style="background:var(--primary);border:none;box-shadow:0 4px 15px rgba(26,52,100,0.2);">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">add_circle</span> Tạo bài kiểm tra đầu tiên
        </a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Xử lý nút xóa bài
    document.querySelectorAll('.form-delete-quiz').forEach(f => {
        f.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!confirm(`Xóa bài kiểm tra "${this.dataset.title}"?\nTất cả kết quả làm bài của học sinh cũng sẽ bị xóa vĩnh viễn và không thể khôi phục!`)) return;
            this.submit();
        });
    });

    // ===== Switch Tabs: Hiện hành / Lịch sử =====
    const tabSwitch = document.getElementById('quizTabSwitch');
    if (tabSwitch) {
        const tabBtns = tabSwitch.querySelectorAll('.quiz-tab-btn');
        const rows = document.querySelectorAll('table.table-custom tbody tr[data-active]');

        function applyTab(tab) {
            rows.forEach(row => {
                if (tab === 'current') {
                    row.classList.toggle('quiz-row-hidden', row.dataset.active !== '1');
                } else {
                    row.classList.remove('quiz-row-hidden'); // Lịch sử: hiện tất cả (kể cả đã tắt)
                }
            });
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                applyTab(this.dataset.tab);
            });
        });

        applyTab('current'); // Mặc định mở tab "Hiện hành"
    }

    // Multi-select dropdown label update
    const items = document.querySelectorAll('.filter-checkbox-item');
    items.forEach(item => {
        item.addEventListener('change', function() {
            const textSpan = this.closest('.dropdown').querySelector('.filter-dropdown-text');
            const checked = this.closest('.dropdown-menu').querySelectorAll('input:checked');
            
            if (checked.length === 0) {
                textSpan.innerHTML = '<span class="text-muted">' + textSpan.dataset.default + '</span>';
            } else if (checked.length === 1) {
                textSpan.textContent = checked[0].nextElementSibling.textContent;
            } else {
                textSpan.textContent = 'Đã chọn (' + checked.length + ')';
            }
        });
    });
});

// Copy access code function
function copyCode(code, btnElement) {
    navigator.clipboard.writeText(code).then(() => {
        const icon = btnElement.querySelector('.material-symbols-outlined');
        icon.textContent = 'check';
        btnElement.style.color = '#2E7D32';
        setTimeout(() => {
            icon.textContent = 'content_copy';
            btnElement.style.color = '';
        }, 1500);
    }).catch(err => {
        console.error('Không thể copy mã: ', err);
    });
}

function openPublishModal(quizId, title, skillType, duration) {
    const modalEl = document.getElementById('publishToDocModal');
    const form = document.getElementById('formPublishToDoc');
    const rolePrefix = '<?= currentRole() === "admin" ? "admin" : "teacher" ?>';
    form.action = '<?= url("") ?>' + '/' + rolePrefix + '/quizzes/publish-to-document/' + quizId;
    document.getElementById('modalQuizTitle').textContent = title;
    document.getElementById('modalDuration').value = duration || 60;
    
    const writingBox = document.getElementById('modalWritingGuideBox');
    if (writingBox) {
        writingBox.classList.toggle('d-none', skillType !== 'writing');
    }
    
    const modal = new bootstrap.Modal(modalEl);
    modal.show();
}
</script>

<!-- Modal Đưa vào Kho tài liệu -->
<div class="modal fade" id="publishToDocModal" tabindex="-1" aria-labelledby="publishToDocModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formPublishToDoc" class="modal-content rounded-4 border-0 shadow-lg">
            <?= csrfField() ?>
            <div class="modal-header border-bottom py-3 px-4" style="background: var(--surface-container-low);">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary fs-4">library_add</span>
                    <h5 class="modal-title fw-bold mb-0" id="publishToDocModalLabel">Đưa vào Kho tài liệu</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold small text-muted text-uppercase">Tên bài kiểm tra</label>
                    <div id="modalQuizTitle" class="fw-bold fs-6 text-dark p-2 rounded bg-light border"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Đối tượng được phép truy cập (Loại)</label>
                    <select name="access_type" class="form-select form-control-custom">
                        <option value="public">🌐 Công khai (Tất cả mọi người & Khách vãng lai)</option>
                        <option value="student">🎓 Học viên (Yêu cầu đăng nhập tài khoản học viên)</option>
                        <option value="internal">🔒 Nội bộ (Chỉ giáo viên & Admin trung tâm)</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small">Thời gian làm bài tự luyện (Phút)</label>
                    <input type="number" name="duration_minutes" id="modalDuration" class="form-control form-control-custom" min="5" max="180" value="60">
                    <small class="text-muted">Người làm bài sẽ có đồng hồ đếm ngược theo số phút này.</small>
                </div>

                <div class="mb-3 d-none" id="modalWritingGuideBox">
                    <label class="form-label fw-bold small">Gợi ý & Bài viết mẫu (Band 8.0+)</label>
                    <textarea name="writing_guide" rows="4" class="form-control form-control-custom" placeholder="Nhập gợi ý, tiêu chí chấm và bài mẫu hoàn chỉnh cho bài thi Writing này..."></textarea>
                    <small class="text-success"><i class="fas fa-info-circle me-1"></i>Bài tự luyện Writing không chấm điểm, người học sẽ xem được gợi ý này sau khi nộp bài.</small>
                </div>

                <div class="p-3 rounded-3 bg-light border text-muted small">
                    <i class="fas fa-info-circle text-primary me-1"></i>
                    Toàn bộ file đề PDF, file âm thanh Audio và danh sách đáp án sẽ tự động được liên kết và thiết lập chấm điểm tự động.
                </div>
            </div>
            <div class="modal-footer border-top p-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" data-bs-dismiss="modal">Hủy</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4 fw-bold d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-5">publish</span> Xuất bản ngay
                </button>
            </div>
        </form>
    </div>
</div>
