<?php
/**
 * Teacher - Báo cáo chuyên cần lớp học
 * @var array  $class
 * @var array  $lessons
 * @var array  $summary
 * @var array  $matrix        [student_id][lesson_id] = status
 * @var int    $recordedCount
 * @var int    $atRiskCount
 */
$lessons       ??= [];
$summary       ??= [];
$matrix        ??= [];
$recordedCount ??= 0;
$atRiskCount   ??= 0;

$totalLessons  = count($lessons);
$totalStudents = count($summary);
$avgPct = $totalStudents > 0
    ? round(array_sum(array_column($summary, 'attendance_pct')) / $totalStudents)
    : 0;
?>

<style>
.att-badge-dot {
    display: inline-block;
    width: 10px;
    height: 10px;
    border-radius: 2px;
    margin-right: 4px;
    vertical-align: middle;
}
.att-cell-present {
    background: #C8E6C9;
    color: #1B5E20;
}
.att-cell-late {
    background: #FFECB3;
    color: #E65100;
}
.att-cell-absent {
    background: #FFCDD2;
    color: #B71C1C;
}
.att-cell-none {
    background: var(--surface-container-low);
    color: var(--outline);
}
[data-theme="dark"] .att-cell-present {
    background: rgba(46, 125, 50, 0.28) !important;
    color: #81C784 !important;
}
[data-theme="dark"] .att-cell-late {
    background: rgba(230, 81, 0, 0.28) !important;
    color: #FFB74D !important;
}
[data-theme="dark"] .att-cell-absent {
    background: rgba(198, 40, 40, 0.28) !important;
    color: #E57373 !important;
}
[data-theme="dark"] .att-cell-none {
    background: var(--surface-container) !important;
    color: var(--outline-variant) !important;
}
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill" style="font-size: .85rem;">
            <?= (strpos(mb_strtolower($class['name']), 'lớp') === 0 ? '' : 'Lớp ') . e($class['name']) ?>
        </span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <?php $exportPrefix = ($currentUser['role'] ?? '') === ROLE_MANAGER ? 'manager' : (($currentUser['role'] ?? '') === ROLE_ADMIN ? 'admin' : 'teacher'); ?>
        <a href="<?= url($exportPrefix . '/attendance/' . (int)$class['id'] . '/export') ?>" class="btn btn-sm btn-success rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 shadow-sm text-white" title="Tải báo cáo chuyên cần Excel (CSV)">
            <span class="material-symbols-outlined fs-6">download</span>
            <span>Xuất Excel</span>
        </a>
    </div>
</div>

<!-- Thống kê tổng quan -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder mb-1" style="font-size:2rem;color:var(--primary);"><?= $totalLessons ?></div>
            <div class="text-outline fw-medium" style="font-size:.75rem;">Tổng buổi học</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder mb-1" style="font-size:2rem;color:#2E7D32;"><?= $recordedCount ?></div>
            <div class="text-outline fw-medium" style="font-size:.75rem;">Đã điểm danh</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder mb-1" style="font-size:2rem;color:<?= $avgPct >= 80 ? '#2E7D32' : ($avgPct >= 60 ? '#E65100' : '#C62828') ?>;">
                <?= $avgPct ?>%
            </div>
            <div class="text-outline fw-medium" style="font-size:.75rem;">Chuyên cần trung bình</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder mb-1" style="font-size:2rem;color:<?= $atRiskCount > 0 ? '#C62828' : '#2E7D32' ?>;">
                <?= $atRiskCount ?>
            </div>
            <div class="text-outline fw-medium" style="font-size:.75rem;">Học viên dưới 80%</div>
        </div>
    </div>
</div>

<?php if (empty($summary)): ?>
<div class="card-custom text-center py-5 text-outline">
    <span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem;">group_off</span>
    Lớp chưa có học viên hoặc chưa có dữ liệu điểm danh.
</div>
<?php else: ?>

<!-- Quick Filter & Search -->
<div class="card-custom p-0 overflow-hidden border-0 mb-4" style="background:var(--surface-container-lowest,#fff);">
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center">
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold att-rep-pill btn-primary text-white shadow-sm" data-filter="all">Tất cả học viên</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold att-rep-pill btn-outline-secondary" data-filter="pass">Đạt chuyên cần (&ge; 80%)</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold att-rep-pill btn-outline-secondary" data-filter="risk">Có nguy cơ / Rủi ro (&lt; 80%)</button>
    </div>
    <div class="px-4 py-3 border-bottom m-0 bg-light-subtle d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <div class="position-relative flex-grow-1" style="max-width:500px;">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" id="attRepSearchInput" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm kiếm tên học viên..." style="background:white;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        </div>
        <div id="attRepCountInfo" class="badge rounded-pill fw-bold px-3 py-2 bg-primary-subtle text-primary" style="font-size:0.85rem;">
            <?= count($summary) ?> học viên
        </div>
    </div>
</div>

<!-- Bảng chuyên cần từng học sinh -->
<div class="card-custom mb-4 p-0 overflow-hidden">
    <div class="px-4 py-3 border-bottom" style="background:var(--surface-container);border-color:var(--outline-variant)!important;">
        <h6 class="fw-bolder mb-0 d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom" style="font-size:1.1rem;">bar_chart</span>
            Tổng hợp chuyên cần từng học viên
        </h6>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead style="background:var(--surface-container);">
                <tr>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:.7rem;letter-spacing:1px;">#</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:.7rem;letter-spacing:1px;">Học viên</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:.7rem;letter-spacing:1px;">Có mặt</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:.7rem;letter-spacing:1px;">Vắng</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:.7rem;letter-spacing:1px;">Muộn</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:.7rem;letter-spacing:1px;min-width:140px;">Chuyên cần</th>
                    <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:.7rem;letter-spacing:1px;">Trạng thái</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($summary as $i => $s):
                $pct     = (int) ($s['attendance_pct'] ?? 0);
                $present = (int) ($s['present_count']  ?? 0);
                $absent  = (int) ($s['absent_count']   ?? 0);
                $late    = (int) ($s['late_count']      ?? 0);
                $isRisk  = $pct < 80;
                $barColor = $pct >= 80 ? '#2E7D32' : ($pct >= 60 ? '#E65100' : '#C62828');
                $avatarColors = ['#4CAF50','#2196F3','#FF9800','#9C27B0','#F44336'];
                $bg = $avatarColors[crc32($s['full_name']) % count($avatarColors)];
            ?>
            <tr class="att-student-row" data-status="<?= $isRisk ? 'risk' : 'pass' ?>" data-search="<?= strtolower(e($s['full_name'])) ?>" style="border-color:var(--outline-variant);<?= $isRisk ? 'background:rgba(198,40,40,.03);' : '' ?>">
                <td class="px-4 py-3 text-outline fw-bold" style="font-size:.82rem;"><?= $i + 1 ?></td>
                <td class="px-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <?= renderAvatar($s['avatar'] ?? null, $s['full_name'], 32, '0.75rem', '', 'student') ?>
                        <span class="fw-bold" style="font-size:.88rem;"><?= e($s['full_name']) ?></span>
                    </div>
                </td>
                <td class="px-4 py-3 text-center fw-bolder" style="color:#2E7D32;font-size:.9rem;"><?= $present ?></td>
                <td class="px-4 py-3 text-center fw-bolder" style="color:#C62828;font-size:.9rem;"><?= $absent ?></td>
                <td class="px-4 py-3 text-center fw-bolder" style="color:#E65100;font-size:.9rem;"><?= $late ?></td>
                <td class="px-4 py-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="flex-grow-1 rounded-pill overflow-hidden" style="height:6px;background:var(--surface-container);">
                            <div style="width:<?= $pct ?>%;height:100%;background:<?= $barColor ?>;border-radius:999px;transition:width .4s;"></div>
                        </div>
                        <span class="fw-bolder" style="font-size:.82rem;color:<?= $barColor ?>;min-width:36px;"><?= $pct ?>%</span>
                    </div>
                </td>
                <td class="px-4 py-3 text-center">
                    <?php if ($isRisk): ?>
                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background:rgba(198,40,40,.12);color:#C62828;font-size:.7rem;">
                        <span class="material-symbols-outlined align-middle" style="font-size:.75rem;">warning</span> Rủi ro
                    </span>
                    <?php else: ?>
                    <span class="badge rounded-pill px-3 py-1 fw-bold" style="background:rgba(46,125,50,.12);color:#2E7D32;font-size:.7rem;">
                        <span class="material-symbols-outlined align-middle" style="font-size:.75rem;">check_circle</span> Đạt
                    </span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <!-- Pagination Footer -->
    <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="attRepPaginationContainer" style="background:white;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;" id="attRepPaginationInfo">
            Hiển thị <span class="fw-bold" id="attRepShowingCount">0</span> / <span class="fw-bold" id="attRepTotalCount"><?= count($summary) ?></span> học viên
        </p>
        <nav><ul class="pagination pagination-sm mb-0 gap-1 align-items-center" id="attRepPaginationNav"></ul></nav>
    </div>
</div>

<?php if (!empty($lessons) && $recordedCount > 0): ?>
<!-- Ma trận điểm danh -->
<div class="card-custom p-0 overflow-hidden">
    <div class="px-4 py-3 border-bottom d-flex align-items-center justify-content-between" style="background:rgba(242,245,227,.4);">
        <h6 class="fw-bolder mb-0 d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-primary-custom" style="font-size:1.1rem;">grid_on</span>
            Ma trận điểm danh
        </h6>
        <div class="d-flex gap-3" style="font-size:.72rem;font-weight:700;">
            <span><span class="att-badge-dot att-cell-present"></span>Có mặt</span>
            <span><span class="att-badge-dot att-cell-late"></span>Muộn</span>
            <span><span class="att-badge-dot att-cell-absent"></span>Vắng</span>
            <span><span class="att-badge-dot att-cell-none"></span>Chưa ghi</span>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mb-0 table-bordered" style="border-color:var(--outline-variant)!important;">
            <thead style="background:rgba(242,245,227,.5);">
                <tr>
                    <th class="px-3 py-2 fw-bolder text-outline" style="font-size:.7rem;min-width:160px;">Học viên</th>
                    <?php foreach ($lessons as $li => $l): ?>
                    <th class="py-2 text-center fw-bolder text-outline" style="font-size:.68rem;min-width:44px;max-width:44px;"
                        title="<?= e($l['title']) ?><?= !empty($l['lesson_date']) ? ' (' . date('d/m', strtotime($l['lesson_date'])) . ')' : '' ?>">
                        B<?= ($l['order_num'] ?? $li + 1) ?>
                    </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($summary as $s):
                $sid = (int) $s['student_id'];
            ?>
            <tr style="border-color:var(--outline-variant);">
                <td class="px-3 py-2 fw-bold" style="font-size:.82rem;"><?= e($s['full_name']) ?></td>
                <?php foreach ($lessons as $l):
                    $lid    = (int) $l['id'];
                    $status = $matrix[$sid][$lid] ?? null;
                    [$cell, $cellClass, $title] = match($status) {
                        'present' => ['P', 'att-cell-present', 'Có mặt'],
                        'late'    => ['M', 'att-cell-late', 'Muộn'],
                        'absent'  => ['V', 'att-cell-absent', 'Vắng'],
                        default   => ['—', 'att-cell-none', 'Chưa ghi'],
                    };
                ?>
                <td class="text-center py-2 <?= $cellClass ?>" style="font-size:.7rem;font-weight:800;" title="<?= $title ?>">
                    <?= $cell ?>
                </td>
                <?php endforeach; ?>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const rows = Array.from(document.querySelectorAll('.att-student-row'));
    const pills = document.querySelectorAll('.att-rep-pill');
    const searchInput = document.getElementById('attRepSearchInput');
    const countInfo = document.getElementById('attRepCountInfo');
    const paginationNav = document.getElementById('attRepPaginationNav');
    const showingCount = document.getElementById('attRepShowingCount');
    const totalCount = document.getElementById('attRepTotalCount');
    const paginationContainer = document.getElementById('attRepPaginationContainer');

    const PER_PAGE = 20;
    let currentFilter = 'all';
    let searchQuery = '';
    let currentPage = 1;

    function applyFilterAndPagination() {
        const filteredRows = rows.filter(row => {
            const status = row.getAttribute('data-status');
            const search = row.getAttribute('data-search') || '';
            const matchFilter = currentFilter === 'all' || status === currentFilter;
            const matchSearch = !searchQuery || search.includes(searchQuery);
            return matchFilter && matchSearch;
        });

        const totalFiltered = filteredRows.length;
        const totalPages = Math.ceil(totalFiltered / PER_PAGE) || 1;
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        // Hide all rows first
        rows.forEach(r => r.style.display = 'none');

        // Show rows for current page
        const start = (currentPage - 1) * PER_PAGE;
        const end = start + PER_PAGE;
        const pageRows = filteredRows.slice(start, end);
        pageRows.forEach(r => r.style.display = '');

        // Update counts
        if (countInfo) countInfo.textContent = totalFiltered + ' học viên';
        if (showingCount) showingCount.textContent = pageRows.length;
        if (totalCount) totalCount.textContent = totalFiltered;

        // Build pagination
        if (paginationNav) {
            paginationNav.textContent = '';
            if (totalPages <= 1) {
                if (paginationContainer) paginationContainer.style.display = totalFiltered > 0 ? 'flex' : 'none';
                return;
            }
            if (paginationContainer) paginationContainer.style.display = 'flex';

            // Prev button
            const prevLi = document.createElement('li');
            prevLi.className = 'page-item' + (currentPage === 1 ? ' disabled' : '');
            const prevBtn = document.createElement('button');
            prevBtn.type = 'button';
            prevBtn.className = 'page-link rounded-circle d-flex align-items-center justify-content-center';
            prevBtn.style.width = '34px';
            prevBtn.style.height = '34px';
            prevBtn.style.padding = '0';
            const prevIcon = document.createElement('i');
            prevIcon.className = 'fas fa-chevron-left';
            prevIcon.style.fontSize = '0.75rem';
            prevBtn.appendChild(prevIcon);
            prevLi.appendChild(prevBtn);
            prevLi.onclick = () => { if (currentPage > 1) { currentPage--; applyFilterAndPagination(); } };
            paginationNav.appendChild(prevLi);

            // Page numbers
            for (let p = 1; p <= totalPages; p++) {
                if (p === 1 || p === totalPages || (p >= currentPage - 2 && p <= currentPage + 2)) {
                    const li = document.createElement('li');
                    li.className = 'page-item' + (p === currentPage ? ' active' : '');
                    const pBtn = document.createElement('button');
                    pBtn.type = 'button';
                    pBtn.className = 'page-link rounded-circle d-flex align-items-center justify-content-center';
                    pBtn.style.width = '34px';
                    pBtn.style.height = '34px';
                    pBtn.style.padding = '0';
                    pBtn.style.fontSize = '0.85rem';
                    pBtn.textContent = p;
                    li.appendChild(pBtn);
                    li.onclick = () => { currentPage = p; applyFilterAndPagination(); };
                    paginationNav.appendChild(li);
                } else if (p === currentPage - 3 || p === currentPage + 3) {
                    const li = document.createElement('li');
                    li.className = 'page-item disabled';
                    const span = document.createElement('span');
                    span.className = 'page-link border-0 bg-transparent';
                    span.style.width = '28px';
                    span.style.height = '34px';
                    span.style.lineHeight = '34px';
                    span.style.padding = '0';
                    span.style.textAlign = 'center';
                    span.textContent = '...';
                    li.appendChild(span);
                    paginationNav.appendChild(li);
                }
            }

            // Next button
            const nextLi = document.createElement('li');
            nextLi.className = 'page-item' + (currentPage === totalPages ? ' disabled' : '');
            const nextBtn = document.createElement('button');
            nextBtn.type = 'button';
            nextBtn.className = 'page-link rounded-circle d-flex align-items-center justify-content-center';
            nextBtn.style.width = '34px';
            nextBtn.style.height = '34px';
            nextBtn.style.padding = '0';
            const nextIcon = document.createElement('i');
            nextIcon.className = 'fas fa-chevron-right';
            nextIcon.style.fontSize = '0.75rem';
            nextBtn.appendChild(nextIcon);
            nextLi.appendChild(nextBtn);
            nextLi.onclick = () => { if (currentPage < totalPages) { currentPage++; applyFilterAndPagination(); } };
            paginationNav.appendChild(nextLi);
        }
    }

    pills.forEach(pill => {
        pill.addEventListener('click', function() {
            pills.forEach(p => {
                p.classList.remove('btn-primary', 'text-white', 'shadow-sm');
                p.classList.add('btn-outline-secondary');
            });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-primary', 'text-white', 'shadow-sm');
            currentFilter = this.getAttribute('data-filter');
            currentPage = 1;
            applyFilterAndPagination();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            searchQuery = this.value.trim().toLowerCase();
            currentPage = 1;
            applyFilterAndPagination();
        });
    }

    applyFilterAndPagination();
});
</script>
