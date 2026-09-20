<?php
/**
 * Teacher - Chi tiết sổ điểm của lớp
 * @var array $class
 * @var array $students
 * @var int $gradedCount
 * @var int $passRate
 * @var int $alarmCount
 * @var float $alarmThreshold
 */
$class = $class ?? [];
$students = $students ?? [];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary-subtle text-primary fw-bold px-3 py-2 rounded-pill" style="font-size: .85rem;">
            Lớp <?= e($class['name']) ?>
        </span>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('teacher/grades/' . (int)$class['id'] . '/export') ?>" class="btn btn-sm btn-success rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 shadow-sm text-white" title="Tải bảng điểm Excel (CSV)">
            <span class="material-symbols-outlined fs-6">download</span>
            <span>Xuất Excel (CSV)</span>
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder" style="font-size:1.8rem;color:var(--primary);"><?= count($students) ?></div>
            <div class="text-outline" style="font-size:.75rem;font-weight:600;">Tổng học viên</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder" style="font-size:1.8rem;color:var(--secondary);"><?= $gradedCount ?></div>
            <div class="text-outline" style="font-size:.75rem;font-weight:600;">Đã có điểm</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder" style="font-size:1.8rem;color:<?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>;">
                <?= $passRate ?>%
            </div>
            <div class="text-outline" style="font-size:.75rem;font-weight:600;">Tỷ lệ đạt</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom text-center py-3">
            <div class="fw-bolder" style="font-size:1.8rem;color:<?= $alarmCount > 0 ? 'var(--error)' : 'var(--outline)' ?>;">
                <?= $alarmCount ?>
            </div>
            <div class="text-outline" style="font-size:.75rem;font-weight:600;">Học viên báo động</div>
        </div>
    </div>
</div>

<?php if (empty($students)): ?>
<div class="card-custom text-center py-5">
    <span class="material-symbols-outlined mb-3" style="font-size:3.5rem;color:var(--outline-variant);">group_off</span>
    <p class="fw-bold mb-1">Lớp học chưa có học viên nào</p>
</div>
<?php else: ?>

<!-- Quick Filter & Search -->
<div class="card-custom p-0 overflow-hidden border-0 mb-4" style="background:var(--surface-container-lowest,#fff);">
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center">
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold grade-st-pill btn-primary text-white shadow-sm" data-filter="all">Tất cả học viên</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold grade-st-pill btn-outline-secondary" data-filter="pass">Đạt chuẩn (&ge; 5.0)</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold grade-st-pill btn-outline-secondary" data-filter="alarm">Báo động (&lt; 5.0)</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold grade-st-pill btn-outline-secondary" data-filter="no_score">Chưa có điểm</button>
    </div>
    <div class="px-4 py-3 border-bottom m-0 bg-light-subtle d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <div class="position-relative flex-grow-1" style="max-width:500px;">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" id="gradeStSearchInput" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm kiếm tên học viên, email..." style="background:white;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        </div>
        <div id="gradeStCountInfo" class="badge rounded-pill fw-bold px-3 py-2 bg-primary-subtle text-primary" style="font-size:0.85rem;">
            <?= count($students) ?> học viên
        </div>
    </div>
</div>

<!-- Bảng xếp hạng và điểm số -->
<div class="card-custom p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th class="px-4 py-3 text-center">Xếp hạng</th>
                    <th class="px-3 py-3">Học viên</th>
                    <th class="px-3 py-3 text-center">Nghe (L)</th>
                    <th class="px-3 py-3 text-center">Đọc (R)</th>
                    <th class="px-3 py-3 text-center">Viết (W)</th>
                    <th class="px-3 py-3 text-center">Điểm Tổng hợp</th>
                    <th class="px-4 py-3 text-center">Tình trạng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $st): 
                    $avgTotal = $st['avg_total_score'];
                    $rank = $st['rank'];
                    $isAlarm = $avgTotal !== null && $avgTotal < $alarmThreshold;

                    $name   = $st['full_name'] ?? 'Học viên';
                    $words  = explode(' ', trim($name));
                    $init   = count($words) >= 2
                        ? mb_strtoupper(mb_substr($words[0],0,1) . mb_substr(end($words),0,1))
                        : mb_strtoupper(mb_substr($name,0,2));
                    $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                    $bg     = $colors[crc32($name) % count($colors)];
                ?>
                <tr class="grade-st-row"
                    data-status="<?= $avgTotal === null ? 'no_score' : ($isAlarm ? 'alarm' : 'pass') ?>"
                    data-search="<?= strtolower(e($name . ' ' . ($st['email'] ?? ''))) ?>"
                    style="<?= $isAlarm ? 'background-color: rgba(186,26,26,0.03);' : '' ?>">
                    <td class="px-4 py-3 text-center align-middle">
                        <?php if ($rank === 1): ?>
                            <span class="badge rounded-pill fw-bold" style="background:#FFD700;color:#B8860B;font-size:0.8rem;padding:5px 10px;">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">trophy</span> #1
                            </span>
                        <?php elseif ($rank === 2): ?>
                            <span class="badge rounded-pill fw-bold" style="background:#E0E0E0;color:#757575;font-size:0.8rem;padding:5px 10px;">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">military_tech</span> #2
                            </span>
                        <?php elseif ($rank === 3): ?>
                            <span class="badge rounded-pill fw-bold" style="background:#FFDAB9;color:#CD853F;font-size:0.8rem;padding:5px 10px;">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">military_tech</span> #3
                            </span>
                        <?php elseif ($rank !== '-'): ?>
                            <span class="fw-bold text-outline">#<?= $rank ?></span>
                        <?php else: ?>
                            <span class="text-outline">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 align-middle">
                        <div class="d-flex align-items-center gap-2">
                            <?= renderAvatar($st['avatar'] ?? null, $name, 36, '0.7rem', '', 'student') ?>
                            <div>
                                <div class="fw-bold" style="font-size:.9rem;"><?= e($name) ?></div>
                                <div class="text-outline" style="font-size:.75rem;"><?= e($st['email'] ?? '') ?></div>
                            </div>
                        </div>
                    </td>
                    <td class="px-3 py-3 text-center align-middle">
                        <?php if ($st['avg_listening'] !== null): ?>
                            <span class="fw-semibold" style="font-size:0.9rem;"><?= number_format($st['avg_listening'], 1) ?></span>
                        <?php else: ?>
                            <span class="text-outline" style="font-size:0.85rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 text-center align-middle">
                        <?php if ($st['avg_reading'] !== null): ?>
                            <span class="fw-semibold" style="font-size:0.9rem;"><?= number_format($st['avg_reading'], 1) ?></span>
                        <?php else: ?>
                            <span class="text-outline" style="font-size:0.85rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 text-center align-middle">
                        <?php if ($st['avg_writing'] !== null): ?>
                            <span class="fw-semibold" style="font-size:0.9rem;"><?= number_format($st['avg_writing'], 1) ?></span>
                        <?php else: ?>
                            <span class="text-outline" style="font-size:0.85rem;">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-3 py-3 text-center align-middle">
                        <?php if ($avgTotal !== null): ?>
                            <span class="fw-bolder" style="font-size:1.15rem;color:<?= $isAlarm ? 'var(--error)' : 'var(--primary)' ?>;">
                                <?= number_format($avgTotal, 1) ?>
                            </span>
                        <?php else: ?>
                            <span class="text-outline">—</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3 text-center align-middle">
                        <?php if ($avgTotal === null): ?>
                            <span class="badge rounded-pill fw-bold" style="background:var(--surface-container-high);color:var(--outline);font-size:0.75rem;">
                                Chưa có điểm
                            </span>
                        <?php elseif ($isAlarm): ?>
                            <span class="badge rounded-pill fw-bold" style="background:rgba(186,26,26,0.1);color:var(--error);font-size:0.75rem;">
                                <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">warning</span> Báo động
                            </span>
                        <?php elseif ($avgTotal >= 8.0): ?>
                            <span class="badge rounded-pill fw-bold" style="background:rgba(60,105,52,0.1);color:var(--secondary);font-size:0.75rem;">
                                Tốt
                            </span>
                        <?php else: ?>
                            <span class="badge rounded-pill fw-bold" style="background:rgba(155,211,44,0.2);color:var(--primary);font-size:0.75rem;">
                                Khá
                            </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer phân trang học sinh -->
    <div class="px-4 py-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="gradeStPaginationContainer" style="background:white;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;" id="gradeStPaginationInfo">
            Hiển thị <span class="fw-bold" id="gradeStShowingCount">0</span> / <span class="fw-bold" id="gradeStTotalCount"><?= count($students) ?></span> học viên
        </p>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1 align-items-center" id="gradeStPaginationNav"></ul>
        </nav>
    </div>
</div>

<script>
(function() {
    let currentFilter = 'all';
    let currentKeyword = '';
    let currentPage = 1;
    const perPage = 20;

    const rows = Array.from(document.querySelectorAll('.grade-st-row'));
    const searchInput = document.getElementById('gradeStSearchInput');
    const filterPills = document.querySelectorAll('.grade-st-pill');
    const countBadge = document.getElementById('gradeStCountInfo');
    const showingSpan = document.getElementById('gradeStShowingCount');
    const totalSpan = document.getElementById('gradeStTotalCount');
    const paginationNav = document.getElementById('gradeStPaginationNav');

    function applyFilterAndPagination() {
        let matched = [];
        rows.forEach(r => {
            const status = r.dataset.status || '';
            const search = (r.dataset.search || '').toLowerCase();

            let matchesFilter = true;
            if (currentFilter === 'pass' && status !== 'pass') matchesFilter = false;
            else if (currentFilter === 'alarm' && status !== 'alarm') matchesFilter = false;
            else if (currentFilter === 'no_score' && status !== 'no_score') matchesFilter = false;

            let matchesSearch = true;
            if (currentKeyword && !search.includes(currentKeyword)) matchesSearch = false;

            if (matchesFilter && matchesSearch) {
                matched.push(r);
            }
        });

        const total = matched.length;
        const totalPages = Math.ceil(total / perPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * perPage;
        const endIdx = startIdx + perPage;

        rows.forEach(r => r.style.display = 'none');
        matched.slice(startIdx, endIdx).forEach(r => r.style.display = '');

        if (countBadge) countBadge.textContent = total + ' học viên';
        if (showingSpan) showingSpan.textContent = Math.min(total, endIdx - startIdx);
        if (totalSpan) totalSpan.textContent = total;

        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        if (!paginationNav) return;
        paginationNav.textContent = '';
        if (totalPages <= 1) return;

        // Prev
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage <= 1 ? 'disabled' : ''}`;
        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center';
        prevBtn.style.width = '32px';
        prevBtn.style.height = '32px';
        const prevIcon = document.createElement('span');
        prevIcon.className = 'material-symbols-outlined fs-6';
        prevIcon.textContent = 'chevron_left';
        prevBtn.appendChild(prevIcon);
        prevLi.appendChild(prevBtn);
        if (currentPage > 1) {
            prevLi.onclick = () => { currentPage--; applyFilterAndPagination(); };
        }
        paginationNav.appendChild(prevLi);

        const start = Math.max(1, currentPage - 2);
        const end = Math.min(totalPages, currentPage + 2);

        if (start > 1) {
            addPageBtn(1);
            if (start > 2) addEllipsis();
        }

        for (let p = start; p <= end; p++) {
            addPageBtn(p);
        }

        if (end < totalPages) {
            if (end < totalPages - 1) addEllipsis();
            addPageBtn(totalPages);
        }

        // Next
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage >= totalPages ? 'disabled' : ''}`;
        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center';
        nextBtn.style.width = '32px';
        nextBtn.style.height = '32px';
        const nextIcon = document.createElement('span');
        nextIcon.className = 'material-symbols-outlined fs-6';
        nextIcon.textContent = 'chevron_right';
        nextBtn.appendChild(nextIcon);
        nextLi.appendChild(nextBtn);
        if (currentPage < totalPages) {
            nextLi.onclick = () => { currentPage++; applyFilterAndPagination(); };
        }
        paginationNav.appendChild(nextLi);
    }

    function addPageBtn(p) {
        const li = document.createElement('li');
        const isActive = (p === currentPage);
        li.className = `page-item ${isActive ? 'active' : ''}`;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = `page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center ${isActive ? 'text-white' : 'bg-white shadow-xs text-outline'}`;
        btn.style.width = '32px';
        btn.style.height = '32px';
        if (isActive) btn.style.backgroundColor = 'var(--primary)';
        btn.textContent = p;
        li.appendChild(btn);
        li.onclick = () => { currentPage = p; applyFilterAndPagination(); };
        paginationNav.appendChild(li);
    }

    function addEllipsis() {
        const li = document.createElement('li');
        li.className = 'page-item disabled';
        const span = document.createElement('span');
        span.className = 'page-link border-0 bg-transparent text-outline';
        span.style.width = '32px';
        span.style.height = '32px';
        span.textContent = '…';
        li.appendChild(span);
        paginationNav.appendChild(li);
    }

    if (searchInput) {
        searchInput.addEventListener('input', function() {
            currentKeyword = this.value.trim().toLowerCase();
            currentPage = 1;
            applyFilterAndPagination();
        });
    }

    filterPills.forEach(btn => {
        btn.addEventListener('click', function() {
            filterPills.forEach(b => {
                b.classList.remove('btn-primary', 'text-white', 'shadow-sm');
                b.classList.add('btn-outline-secondary');
            });
            this.classList.remove('btn-outline-secondary');
            this.classList.add('btn-primary', 'text-white', 'shadow-sm');
            currentFilter = this.dataset.filter || 'all';
            currentPage = 1;
            applyFilterAndPagination();
        });
    });

    applyFilterAndPagination();
})();
</script>

<?php endif; ?>
