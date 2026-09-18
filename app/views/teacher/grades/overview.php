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
        <span class="text-outline small fw-bold me-1"><i class="fas fa-bolt text-warning me-1"></i>Lọc nhanh:</span>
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
        <a href="<?= url('teacher/grades/' . $c['class_id']) ?>" class="text-decoration-none">
            <div class="card-custom h-100 position-relative overflow-hidden" style="transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 24px rgba(26,52,100,0.1)';" onmouseout="this.style.transform='';this.style.boxShadow='';">
                
                <?php if ($isWarning): ?>
                <div class="position-absolute top-0 end-0 p-3">
                    <span class="material-symbols-outlined" style="color:var(--error);font-size:1.5rem;" title="Cần chú ý">warning</span>
                </div>
                <?php endif; ?>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:48px;height:48px;background:var(--primary-container);">
                        <span class="material-symbols-outlined" style="color:var(--on-primary-container);">school</span>
                    </div>
                    <div>
                        <h5 class="fw-bolder mb-1" style="color:var(--on-surface);"><?= e($c['class_name']) ?></h5>
                        <p class="fw-medium text-outline mb-0" style="font-size:0.8rem;">
                            <?= e($c['course_name']) ?>
                        </p>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-2 rounded-3" style="background:var(--surface-container-lowest);border:1px solid rgba(195,201,176,0.3);">
                            <div class="text-outline fw-bolder text-uppercase mb-1" style="font-size:0.65rem;letter-spacing:0.5px;">Điểm trung bình</div>
                            <div class="fw-bolder" style="font-size:1.2rem;color:<?= $isWarning ? 'var(--error)' : 'var(--primary)' ?>;">
                                <?= number_format($classAvg, 1) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-3" style="background:var(--surface-container-lowest);border:1px solid rgba(195,201,176,0.3);">
                            <div class="text-outline fw-bolder text-uppercase mb-1" style="font-size:0.65rem;letter-spacing:0.5px;">Tỷ lệ đạt (>= 5.0)</div>
                            <div class="fw-bolder" style="font-size:1.2rem;color:<?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>;">
                                <?= $passRate ?>%
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="border-color:rgba(195,201,176,0.3)!important;">
                    <div class="fw-medium text-outline" style="font-size:0.8rem;">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:1.1rem;">group</span>
                        Sĩ số: <strong><?= $studentCount ?></strong>/<?= $c['max_students'] ?>
                    </div>
                    <div class="fw-medium" style="font-size:0.8rem;color:var(--primary);">
                        Xem chi tiết <span class="material-symbols-outlined align-middle" style="font-size:1.1rem;">arrow_right_alt</span>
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
        paginationNav.innerHTML = '';
        if (totalPages <= 1) return;

        // Prev
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage <= 1 ? 'disabled' : ''}`;
        prevLi.innerHTML = `<button type="button" class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"><span class="material-symbols-outlined fs-6">chevron_left</span></button>`;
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
        nextLi.innerHTML = `<button type="button" class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"><span class="material-symbols-outlined fs-6">chevron_right</span></button>`;
        if (currentPage < totalPages) {
            nextLi.onclick = () => { currentPage++; applyFilterAndPagination(); };
        }
        paginationNav.appendChild(nextLi);
    }

    function addPageBtn(p) {
        const li = document.createElement('li');
        const isActive = (p === currentPage);
        li.className = `page-item ${isActive ? 'active' : ''}`;
        li.innerHTML = `<button type="button" class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center ${isActive ? 'text-white' : 'bg-white shadow-xs text-outline'}" style="width:32px;height:32px;${isActive ? 'background-color:var(--primary);' : ''}">${p}</button>`;
        li.onclick = () => { currentPage = p; applyFilterAndPagination(); };
        paginationNav.appendChild(li);
    }

    function addEllipsis() {
        const li = document.createElement('li');
        li.className = 'page-item disabled';
        li.innerHTML = `<span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span>`;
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
