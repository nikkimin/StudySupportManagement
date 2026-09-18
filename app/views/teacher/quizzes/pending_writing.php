<?php
/**
 * Teacher - Danh sách bài viết chờ chấm & đã chấm
 * @var array $pending  Từ getPendingWritingByTeacher()
 * @var array $graded   Từ getGradedWritingByTeacher()
 * @var string $currentTab 'pending' | 'graded'
 */
$pending = $pending ?? [];
$graded = $graded ?? [];
$currentTab = $currentTab ?? 'pending';
$baseRole = currentRole() === 'admin' ? 'admin' : 'teacher';
?>

<!-- Switch Tabs Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div class="nav nav-pills bg-light p-1 rounded-pill border d-inline-flex">
        <a href="<?= url($baseRole . '/quizzes/pending-writing?tab=pending') ?>"
           class="nav-link rounded-pill px-4 py-2 fw-bold d-flex align-items-center gap-2 <?= $currentTab === 'pending' ? 'active shadow-sm' : 'text-secondary' ?>">
            <span class="material-symbols-outlined fs-5">pending_actions</span>
            <span>Chờ chấm điểm</span>
            <span class="badge rounded-pill <?= $currentTab === 'pending' ? 'bg-white text-primary' : 'bg-danger text-white' ?> ms-1">
                <?= $allPendingCount ?? count($pending) ?>
            </span>
        </a>
        <a href="<?= url($baseRole . '/quizzes/pending-writing?tab=graded') ?>"
           class="nav-link rounded-pill px-4 py-2 fw-bold d-flex align-items-center gap-2 <?= $currentTab === 'graded' ? 'active shadow-sm' : 'text-secondary' ?>">
            <span class="material-symbols-outlined fs-5">task_alt</span>
            <span>Đã chấm điểm</span>
            <span class="badge rounded-pill <?= $currentTab === 'graded' ? 'bg-white text-primary' : 'bg-success text-white' ?> ms-1">
                <?= $allGradedCount ?? count($graded) ?>
            </span>
        </a>
    </div>

    <div>
        <a href="<?= url($baseRole . '/quizzes') ?>"
           class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold d-inline-flex align-items-center gap-1 shadow-xs" style="font-size:.85rem;">
            <span class="material-symbols-outlined fs-6">arrow_back</span> Về danh sách bài thi
        </a>
    </div>
</div>

<!-- Search Form -->
<form method="GET" action="<?= url($baseRole . '/quizzes/pending-writing') ?>" class="mb-4 d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
    <input type="hidden" name="tab" value="<?= e($currentTab) ?>">
    <div class="position-relative flex-grow-1" style="max-width:500px;">
        <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
        <input type="text" name="search" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm kiếm tên học viên, tiêu đề bài thi..." value="<?= e($search ?? '') ?>" style="background:white;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php if (!empty($search)): ?>
            <a href="<?= url($baseRole . '/quizzes/pending-writing?tab=' . $currentTab) ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-semibold">Xóa tìm kiếm</a>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-bold">Tìm kiếm</button>
    </div>
</form>

<?php if ($currentTab === 'pending'): ?>

    <?php if (empty($pending)): ?>
    <!-- Empty state Pending -->
    <div class="card card-body border-0 shadow-sm rounded-4 text-center py-5">
        <span class="material-symbols-outlined d-block mb-3 text-success fs-1">
            task_alt
        </span>
        <h5 class="fw-bold mb-1">Không có bài viết nào chờ chấm</h5>
        <p class="text-muted mb-4 small">Tất cả bài viết của học viên đã được chấm điểm đầy đủ.</p>
        <div class="d-flex justify-content-center gap-2">
            <a href="<?= url($baseRole . '/quizzes/pending-writing?tab=graded') ?>"
               class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
                <span class="material-symbols-outlined fs-6">visibility</span> Xem các bài đã chấm
            </a>
        </div>
    </div>
    <?php else: ?>

    <!-- Nhóm theo bài kiểm tra -->
    <?php
    $grouped = [];
    foreach ($pending as $row) {
        $key = $row['quiz_id'] . '|' . ($row['class_name'] ?: 'Khác');
        $grouped[$key][] = $row;
    }
    ?>

    <?php foreach ($grouped as $groupKey => $rows):
        $first = $rows[0];
    ?>
    <div class="card card-body border-0 shadow-sm rounded-4 mb-4 p-4">
        <!-- Group header -->
        <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge bg-primary-container text-primary rounded-pill px-3 py-2 fw-bold" style="font-size:.75rem;">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">school</span>
                    <?= e($first['class_name']) ?>
                </span>
                <span class="fw-bolder fs-6"><?= e($first['quiz_title']) ?></span>
            </div>
            <span class="badge bg-danger-container text-danger rounded-pill px-3 py-1 fw-bold" style="font-size:.75rem;">
                <?= count($rows) ?> bài viết chờ chấm
            </span>
        </div>

        <!-- Danh sách bài -->
        <div class="d-flex flex-column gap-3">
            <?php foreach ($rows as $sub): ?>
            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 bg-light border border-light flex-wrap gap-3">
                <div class="d-flex align-items-center gap-3">
                    <?php if (!empty($sub['avatar'])): ?>
                        <img src="<?= avatar($sub['avatar'], 'student') ?>" alt="Avatar" class="rounded-circle" style="width:42px;height:42px;object-fit:cover;">
                    <?php else: 
                        $name = $sub['student_name'] ?? 'Học viên';
                        $words = explode(' ', trim($name));
                        $initial = count($words) >= 2
                            ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
                            : mb_strtoupper(mb_substr($name,0,2));
                        $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                        $bg = $colors[crc32($name) % count($colors)];
                    ?>
                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-xs" style="width:42px;height:42px;background:<?= $bg ?>;font-size:.85rem;">
                            <?= $initial ?>
                        </div>
                    <?php endif; ?>

                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <span class="fw-bold text-dark fs-6"><?= e($sub['student_name']) ?></span>
                            <span class="badge bg-secondary text-white px-2 py-0.5 rounded small" style="font-size:0.68rem;">Task <?= $sub['task_num'] ?></span>
                            <span class="text-secondary small fw-medium" style="font-size:0.75rem;">📊 <?= $sub['word_count'] ?> từ</span>
                        </div>
                        <div class="text-secondary small" style="font-size: 0.75rem;">
                            <span class="material-symbols-outlined align-middle fs-6 me-1" style="font-size:0.85rem;">schedule</span>
                            Nộp lúc: <?= date('d/m/Y H:i', strtotime($sub['submitted_at'])) ?>
                        </div>
                    </div>
                </div>

                <!-- Nút chấm -->
                <a href="<?= url($baseRole . '/quizzes/grade-writing/' . $sub['submission_id']) ?>"
                   class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-1 shadow-sm" style="font-size:.82rem;">
                    <span class="material-symbols-outlined fs-5">rate_review</span>
                    Chấm điểm ngay
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endforeach; ?>

    <!-- Phân trang Chờ chấm -->
    <?php if (($totalPages ?? 1) > 1): ?>
    <div class="mt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($pending) ?></span> / <span class="fw-bold"><?= $total ?? count($pending) ?></span> bài chờ chấm
        </p>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                       href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>
                <?php
                $totalP = $totalPages ?? 1;
                $curP   = $page ?? 1;
                $start  = max(1, $curP - 2);
                $end    = min($totalP, $curP + 2);
                if ($start > 1): ?>
                    <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a></li>
                    <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>
                <?php for ($p = $start; $p <= $end; $p++): ?>
                    <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                        <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'text-white' : 'bg-white shadow-xs text-outline' ?>" style="width:32px;height:32px;<?= $p === $curP ? 'background-color:var(--primary);' : '' ?>" href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                            <?= $p ?>
                        </a>
                    </li>
                <?php endfor; ?>
                <?php if ($end < $totalP): ?>
                    <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                    <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a></li>
                <?php endif; ?>
                <li class="page-item <?= ($page ?? 1) >= $totalP ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                       href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>

<?php else: ?>
    <!-- ═══ TAB: ĐÃ CHẤM (GRADED SUBMISSIONS) ═══ -->
    <?php if (empty($graded)): ?>
    <div class="card card-body border-0 shadow-sm rounded-4 text-center py-5">
        <span class="material-symbols-outlined d-block mb-3 text-secondary fs-1">
            inventory_2
        </span>
        <h5 class="fw-bold mb-1">Chưa có bài viết nào được chấm</h5>
        <p class="text-muted mb-4 small">Khi bạn hoàn thành chấm bài, danh sách bài đã chấm và nút sửa điểm sẽ hiển thị tại đây.</p>
        <a href="<?= url($baseRole . '/quizzes/pending-writing?tab=pending') ?>"
           class="btn btn-primary rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined fs-6">rate_review</span> Chuyển sang chấm bài
        </a>
    </div>
    <?php else: ?>

    <div class="card card-body border-0 shadow-sm rounded-4 p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" style="font-size: 0.88rem;">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4 py-3" style="width: 25%;">Học viên &amp; Lớp</th>
                        <th class="py-3" style="width: 22%;">Bài thi &amp; Task</th>
                        <th class="py-3 text-center" style="width: 20%;">4 Tiêu chí IELTS</th>
                        <th class="py-3 text-center" style="width: 10%;">Band Score</th>
                        <th class="py-3" style="width: 13%;">Ngày chấm</th>
                        <th class="pe-4 py-3 text-end" style="width: 10%;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($graded as $g): ?>
                    <tr>
                        <!-- Học viên -->
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-2.5">
                                <?php if (!empty($g['avatar'])): ?>
                                    <img src="<?= avatar($g['avatar'], 'student') ?>" alt="Avatar" class="rounded-circle" style="width:36px;height:36px;object-fit:cover;">
                                <?php else: 
                                    $name = $g['student_name'] ?? 'Học viên';
                                    $words = explode(' ', trim($name));
                                    $initial = count($words) >= 2
                                        ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
                                        : mb_strtoupper(mb_substr($name,0,2));
                                    $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                                    $bg = $colors[crc32($name) % count($colors)];
                                ?>
                                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold" style="width:36px;height:36px;background:<?= $bg ?>;font-size:.75rem;">
                                        <?= $initial ?>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="fw-bold text-dark"><?= e($g['student_name']) ?></div>
                                    <div class="text-secondary small" style="font-size:0.72rem;">
                                        <?= e($g['class_name'] ?: 'Lớp học') ?>
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Bài thi -->
                        <td class="py-3">
                            <div class="fw-semibold text-dark text-truncate" style="max-width: 220px;" title="<?= e($g['quiz_title']) ?>">
                                <?= e($g['quiz_title']) ?>
                            </div>
                            <div class="d-flex align-items-center gap-2 mt-0.5">
                                <span class="badge bg-secondary-subtle text-secondary border px-1.5 py-0.5 rounded" style="font-size: 0.68rem;">Task <?= $g['task_num'] ?></span>
                                <span class="text-muted small" style="font-size: 0.72rem;"><?= (int)$g['word_count'] ?> từ</span>
                            </div>
                        </td>

                        <!-- 4 tiêu chí -->
                        <td class="py-3 text-center">
                            <div class="d-flex justify-content-center gap-1 flex-wrap">
                                <span class="badge bg-light text-dark border px-2 py-1" title="Task Achievement">TA: <b><?= $g['score_task_achievement'] ?? '-' ?></b></span>
                                <span class="badge bg-light text-dark border px-2 py-1" title="Coherence & Cohesion">CC: <b><?= $g['score_coherence'] ?? '-' ?></b></span>
                                <span class="badge bg-light text-dark border px-2 py-1" title="Lexical Resource">LR: <b><?= $g['score_lexical'] ?? '-' ?></b></span>
                                <span class="badge bg-light text-dark border px-2 py-1" title="Grammatical Range & Accuracy">GRA: <b><?= $g['score_grammar'] ?? '-' ?></b></span>
                            </div>
                        </td>

                        <!-- Band score -->
                        <td class="py-3 text-center">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-bold fs-6">
                                <?= $g['score'] !== null ? number_format((float)$g['score'], 1) : '—' ?>
                            </span>
                        </td>

                        <!-- Ngày chấm -->
                        <td class="py-3 text-secondary small">
                            <?= !empty($g['graded_at']) ? date('d/m/Y H:i', strtotime($g['graded_at'])) : '—' ?>
                        </td>

                        <!-- Action: Sửa điểm -->
                        <td class="pe-4 py-3 text-end">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                    <li>
                                        <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url($baseRole . '/quizzes/grade-writing/' . $g['submission_id']) ?>">
                                            <span class="material-symbols-outlined text-warning fs-5">edit</span> Chỉnh sửa điểm &amp; nhận xét
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Phân trang Đã chấm -->
    <?php if (($totalPages ?? 1) > 1): ?>
    <div class="mt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($graded) ?></span> / <span class="fw-bold"><?= $total ?? count($graded) ?></span> bài đã chấm
        </p>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                       href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>
                <?php
                $totalP = $totalPages ?? 1;
                $curP   = $page ?? 1;
                $start  = max(1, $curP - 2);
                $end    = min($totalP, $curP + 2);
                if ($start > 1): ?>
                    <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a></li>
                    <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>
                <?php for ($p = $start; $p <= $end; $p++): ?>
                    <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                        <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'text-white' : 'bg-white shadow-xs text-outline' ?>" style="width:32px;height:32px;<?= $p === $curP ? 'background-color:var(--primary);' : '' ?>" href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                            <?= $p ?>
                        </a>
                    </li>
                <?php endfor; ?>
                <?php if ($end < $totalP): ?>
                    <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                    <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a></li>
                <?php endif; ?>
                <li class="page-item <?= ($page ?? 1) >= $totalP ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                       href="<?= url($baseRole . '/quizzes/pending-writing?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
    <?php endif; ?>
    <?php endif; ?>

<?php endif; ?>
