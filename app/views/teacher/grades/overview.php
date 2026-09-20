<?php
/**
 * Teacher - Sổ điểm tổng quan (Danh sách các lớp)
 * @var array $classes
 */
$classes = $classes ?? [];
?>

<!-- Header -->

<!-- Quick Filter & Search -->
<?php if (!empty($classes)): ?>
<div class="card-custom p-0 overflow-hidden border-0 mb-4" style="background:var(--surface-container-lowest,#fff);">
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center">
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold grade-ov-pill btn-primary text-white shadow-sm" data-filter="all">Tất cả lớp học</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold grade-ov-pill btn-outline-secondary" data-filter="normal">Tiến độ bình thường</button>
        <button type="button" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold grade-ov-pill btn-outline-secondary" data-filter="warning">Cần chú ý / Báo động</button>
    </div>
    <div class="px-4 py-3 border-bottom m-0 bg-light-subtle d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <div class="position-relative flex-grow-1" style="max-width:500px;">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" id="gradeOvSearchInput" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm kiếm tên lớp, khóa học..." style="background:white;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        </div>
        <div id="gradeOvCountInfo" class="badge rounded-pill fw-bold px-3 py-2 bg-primary-subtle text-primary" style="font-size:0.85rem;">
            <?= count($classes) ?> lớp học
        </div>
    </div>
</div>
<?php endif; ?>

<?php if (empty($classes)): ?>
<div class="card-custom text-center py-5">
    <span class="material-symbols-outlined mb-3" style="font-size:3.5rem;color:var(--outline-variant);">school</span>
    <p class="fw-bold mb-1">Bạn chưa phụ trách lớp nào</p>
    <p class="text-outline mb-0">Danh sách các lớp học sẽ hiển thị tại đây.</p>
</div>
<?php else: ?>

<div class="row g-4" id="gradeOvCardsContainer">
    <?php foreach ($classes as $c): 
        $passRate = $c['pass_rate'];
        $classAvg = $c['class_avg'];
        $gradedCount = $c['graded_count'];
        $studentCount = $c['student_count'];
        
        // Cảnh báo nếu tỷ lệ đạt thấp dưới 50% hoặc điểm trung bình dưới 5.0
        $isWarning = ($gradedCount > 0 && ($passRate < 50 || $classAvg < 5.0));
    ?>
    <div class="col-12 col-md-6 col-lg-4 grade-ov-card-col" 
         data-warning="<?= $isWarning ? '1' : '0' ?>"
         data-search="<?= strtolower(e($c['class_name'] . ' ' . $c['course_name'])) ?>">
        <a href="<?= url('teacher/grades/' . (int)$c['class_id']) ?>" class="text-decoration-none">
            <div class="card h-100 border-0 shadow-xs rounded-4 transition-all hover-translate-y" style="border: 1px solid var(--outline-variant) !important;">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge rounded-pill px-3 py-1.5 fw-bold" style="font-size:0.75rem;background-color:rgba(22,83,142,0.08);color:var(--primary);">
                                <span class="material-symbols-outlined align-middle fs-6 me-1">school</span>
                                <?= e($c['class_code'] ?? 'CLASS') ?>
                            </span>
                            <?php if ($isWarning): ?>
                                <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1 fw-bold" style="font-size:0.72rem;">
                                    <span class="material-symbols-outlined align-middle fs-6 me-0.5">warning</span> Cảnh báo
                                </span>
                            <?php endif; ?>
                        </div>

                        <h5 class="fw-bolder mb-1" style="color:var(--on-surface);"><?= e($c['class_name']) ?></h5>
                        <div class="text-outline small mb-4" style="font-size:0.85rem;">
                            <?= e($c['course_name']) ?>
                        </div>

                        <div class="row g-2 text-center p-3 rounded-3 mb-3" style="background-color:var(--surface-container-low);">
                            <div class="col-6 border-end">
                                <div class="text-outline small mb-1" style="font-size:0.75rem;">Điểm TB lớp</div>
                                <div class="fw-bolder" style="font-size:1.2rem;color:<?= $isWarning ? 'var(--error)' : 'var(--primary)' ?>;">
                                    <?= number_format($classAvg, 1) ?>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-outline small mb-1" style="font-size:0.75rem;">Tỷ lệ Đạt</div>
                                <div class="fw-bolder" style="font-size:1.2rem;color:<?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>;">
                                    <?= $passRate ?>%
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="font-size:0.85rem;color:var(--outline);">
                        <span>
                            <span class="material-symbols-outlined align-middle fs-6 me-1">group</span>
                            Sĩ số: <strong><?= (int)$studentCount ?></strong>/<?= (int)$c['max_students'] ?>
                        </span>
                        <div class="fw-medium" style="font-size:0.8rem;color:var(--primary);">
                            Xem chi tiết <span class="material-symbols-outlined align-middle" style="font-size:1.1rem;">arrow_right_alt</span>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- Phân trang lớp học -->
<div class="mt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2" id="gradeOvPaginationContainer">
    <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;" id="gradeOvPaginationInfo">
        Hiển thị <span class="fw-bold" id="gradeOvShowingCount">0</span> / <span class="fw-bold" id="gradeOvTotalCount"><?= count($classes) ?></span> lớp học
    </p>
    <nav>
        <ul class="pagination pagination-sm mb-0 gap-1 align-items-center" id="gradeOvPaginationNav"></ul>
    </nav>
</div>

<script>
(function() {
    let currentFilter = 'all';
    let currentKeyword = '';
    let currentPage = 1;
    const perPage = 20;

    const cards = Array.from(document.querySelectorAll('.grade-ov-card-col'));
    const searchInput = document.getElementById('gradeOvSearchInput');
    const filterPills = document.querySelectorAll('.grade-ov-pill');
    const countBadge = document.getElementById('gradeOvCountInfo');
    const showingSpan = document.getElementById('gradeOvShowingCount');
    const totalSpan = document.getElementById('gradeOvTotalCount');
    const paginationNav = document.getElementById('gradeOvPaginationNav');

    function applyFilterAndPagination() {
        let matched = [];
        cards.forEach(c => {
            const isWarn = c.dataset.warning === '1';
            const search = (c.dataset.search || '').toLowerCase();

            let matchesFilter = true;
            if (currentFilter === 'normal' && isWarn) matchesFilter = false;
            else if (currentFilter === 'warning' && !isWarn) matchesFilter = false;

            let matchesSearch = true;
            if (currentKeyword && !search.includes(currentKeyword)) matchesSearch = false;

            if (matchesFilter && matchesSearch) {
                matched.push(c);
            }
        });

        const total = matched.length;
        const totalPages = Math.ceil(total / perPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        const startIdx = (currentPage - 1) * perPage;
        const endIdx = startIdx + perPage;

        cards.forEach(c => c.style.display = 'none');
        matched.slice(startIdx, endIdx).forEach(c => c.style.display = '');

        if (countBadge) countBadge.textContent = total + ' lớp học';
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
