<?php
/** @var array $classes */
/** @var int $classId */
/** @var array|null $class */
/** @var array $analytics */

$classes = $classes ?? [];
$classId = $classId ?? 0;
$analytics = $analytics ?? [];
$students = $analytics['students'] ?? [];
$dist = $analytics['distribution'] ?? ['excellent' => 0, 'good' => 0, 'average' => 0, 'weak' => 0, 'not_graded' => 0];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
    <div class="row align-items-center g-3">
        <div class="col-sm-6">
            <h5 class="fw-bolder mb-1 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">military_tech</span>
                Báo cáo phổ điểm & bảng điểm lớp học
            </h5>
            <p class="text-outline mb-0 small">Chọn lớp học để xem thống kê phổ điểm chi tiết.</p>
        </div>
        <div class="col-sm-6">
            <form method="GET" action="" class="d-flex justify-content-sm-end">
                <select name="class_id" class="form-select form-select-sm rounded-pill px-3" style="max-width: 300px;" onchange="this.form.submit()">
                    <option value="">-- Chọn lớp học --</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (int)$c['id'] === $classId ? 'selected' : '' ?>>
                            <?= e($c['name']) ?> (<?= e($c['course_name']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>
    </div>
</div>

<?php if ($class): ?>
<div class="row g-4 mb-4">
    <!-- Phổ điểm Chart.js -->
    <div class="col-12 col-xl-5">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest); height:100%;">
            <h6 class="fw-bold mb-3">Biểu đồ phổ điểm học tập</h6>
            <div style="height: 220px; position: relative;" class="d-flex align-items-center justify-content-center">
                <canvas id="gradeDistChart" style="max-height: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Tóm tắt số liệu -->
    <div class="col-12 col-xl-7">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest); height:100%;">
            <h6 class="fw-bold mb-4">Thống kê xếp loại học tập</h6>
            <div class="row g-3">
                <div class="col-6 col-sm-3">
                    <div class="rounded-3 p-3 text-center" style="background: rgba(46,125,50,.1); color: #2E7D32;">
                        <strong class="fs-4 d-block"><?= (int)$dist['excellent'] ?></strong>
                        <small class="text-outline">Giỏi (>=8.0)</small>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="rounded-3 p-3 text-center" style="background: rgba(2,136,209,.1); color: #0288D1;">
                        <strong class="fs-4 d-block"><?= (int)$dist['good'] ?></strong>
                        <small class="text-outline">Khá (6.5 - 7.9)</small>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="rounded-3 p-3 text-center" style="background: rgba(245,124,0,.1); color: #F57C00;">
                        <strong class="fs-4 d-block"><?= (int)$dist['average'] ?></strong>
                        <small class="text-outline">Trung bình (5.0 - 6.4)</small>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="rounded-3 p-3 text-center" style="background: rgba(198,40,40,.1); color: #C62828;">
                        <strong class="fs-4 d-block"><?= (int)$dist['weak'] ?></strong>
                        <small class="text-outline">Yếu (<5.0)</small>
                    </div>
                </div>
            </div>
            <div class="border-top mt-4 pt-3 text-outline small d-flex justify-content-between">
                <span>Tổng sĩ số: <strong><?= count($students) ?> học viên</strong></span>
                <span>Chưa có điểm: <strong><?= (int)$dist['not_graded'] ?> học viên</strong></span>
            </div>
        </div>
    </div>
</div>

<!-- Bảng điểm chi tiết -->
<div class="card-custom border-0 shadow-sm rounded-4 overflow-hidden" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="border-color:var(--outline-variant)!important;">
        <h6 class="fw-bold mb-0">Bảng điểm lớp học chi tiết</h6>
        <input type="text" id="gradeSearchInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Tìm học viên..." style="max-width: 250px;">
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0" id="gradeTable">
            <thead>
                <tr>
                    <th class="px-4 py-3" style="cursor:pointer;" onclick="sortTable(0)">Hạng <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3" style="cursor:pointer;" onclick="sortTable(1)">Học viên <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center" style="cursor:pointer;" onclick="sortTable(2)">Điểm Quiz trung bình <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center" style="cursor:pointer;" onclick="sortTable(3)">Điểm tự luận trung bình <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-4 py-3 text-center" style="cursor:pointer;" onclick="sortTable(4)">Tổng điểm <span class="sort-icon small text-muted">↕</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $st): ?>
                    <tr>
                        <td class="px-4 py-3 fw-bold text-outline">
                            <?php if ($st['rank'] === 1): ?>
                                <span class="badge rounded-circle p-2 bg-warning text-dark" style="font-size:0.75rem;">🥇</span>
                            <?php elseif ($st['rank'] === 2): ?>
                                <span class="badge rounded-circle p-2 bg-light text-dark" style="font-size:0.75rem;">🥈</span>
                            <?php elseif ($st['rank'] === 3): ?>
                                <span class="badge rounded-circle p-2 bg-light text-dark" style="font-size:0.75rem;">🥉</span>
                            <?php else: ?>
                                <?= $st['rank'] ?>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <?= renderAvatar($st['avatar'] ?? null, $st['full_name'], 30, '0.65rem', '', 'student') ?>
                                <div class="min-w-0">
                                    <span class="fw-bold text-dark d-block text-truncate"><?= e($st['full_name']) ?></span>
                                    <span class="text-outline d-block text-truncate" style="font-size:0.72rem;"><?= e($st['email'] ?? '') ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-center fw-semibold text-outline">
                            <?= $st['avg_quiz_score'] !== null ? number_format((float)$st['avg_quiz_score'], 1) : '—' ?>
                        </td>
                        <td class="px-3 py-3 text-center fw-semibold text-outline">
                            <?= $st['avg_assignment_score'] !== null ? number_format((float)$st['avg_assignment_score'], 1) : '—' ?>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <?php if ($st['avg_total_score'] !== null): ?>
                                <span class="badge rounded-pill px-2 py-1 <?= $st['avg_total_score'] >= 5.0 ? 'bg-success text-white' : 'bg-danger text-white' ?>" style="font-size:0.8rem;">
                                    <?= number_format((float)$st['avg_total_score'], 1) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-outline">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($students)): ?>
                    <tr class="no-data"><td colspan="5" class="text-center text-outline py-4">Chưa có học viên nào được ghi danh vào lớp.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="p-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <span class="small text-outline" id="gradeTableInfo">Đang hiển thị...</span>
        <nav>
            <ul class="pagination pagination-sm mb-0" id="gradePagination"></ul>
        </nav>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Vẽ biểu đồ phổ điểm
    const ctx = document.getElementById('gradeDistChart');
    if (ctx) {
        const dist = <?= json_encode($dist) ?>;
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Giỏi', 'Khá', 'Trung bình', 'Yếu', 'Chưa có điểm'],
                datasets: [{
                    data: [
                        parseInt(dist.excellent),
                        parseInt(dist.good),
                        parseInt(dist.average),
                        parseInt(dist.weak),
                        parseInt(dist.not_graded)
                    ],
                    backgroundColor: ['#2E7D32', '#0288D1', '#F57C00', '#C62828', '#E8ECFA'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    }

    // 2. Phân trang & Tìm kiếm nhanh cho bảng điểm
    const table = document.getElementById('gradeTable');
    const searchInput = document.getElementById('gradeSearchInput');
    const pagination = document.getElementById('gradePagination');
    const info = document.getElementById('gradeTableInfo');
    
    let currentPage = 1;
    const rowsPerPage = 5;

    function updateTable() {
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tbody tr:not(.no-data)'));
        const keyword = searchInput.value.toLowerCase().trim();

        let visibleRows = rows.filter(row => {
            return row.textContent.toLowerCase().includes(keyword);
        });

        const totalRows = visibleRows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;

        rows.forEach(r => r.style.display = 'none');
        visibleRows.forEach((row, index) => {
            const start = (currentPage - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            if (index >= start && index < end) {
                row.style.display = '';
            }
        });

        const startIdx = totalRows > 0 ? (currentPage - 1) * rowsPerPage + 1 : 0;
        const endIdx = Math.min(currentPage * rowsPerPage, totalRows);
        info.textContent = `Hiển thị từ ${startIdx} đến ${endIdx} trong tổng số ${totalRows} dòng`;

        pagination.innerHTML = '';
        if (totalPages > 1) {
            // Prev
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="#">Trước</a>`;
            prevLi.onclick = (e) => { e.preventDefault(); if (currentPage > 1) { currentPage--; updateTable(); } };
            pagination.appendChild(prevLi);

            // Numbers
            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${currentPage === i ? 'active' : ''}`;
                li.innerHTML = `<a class="page-link" href="#">${i}</a>`;
                li.onclick = (e) => { e.preventDefault(); currentPage = i; updateTable(); };
                pagination.appendChild(li);
            }

            // Next
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="#">Sau</a>`;
            nextLi.onclick = (e) => { e.preventDefault(); if (currentPage < totalPages) { currentPage++; updateTable(); } };
            pagination.appendChild(nextLi);
        }
    }

    searchInput.oninput = () => { currentPage = 1; updateTable(); };
    updateTable();

    window.sortTable = function(colIndex) {
        if (!table) return;
        const tbody = table.querySelector('tbody');
        const rows = Array.from(tbody.querySelectorAll('tr:not(.no-data)'));
        const isAsc = table.getAttribute('data-sort-asc') !== 'true';
        table.setAttribute('data-sort-asc', isAsc ? 'true' : 'false');

        rows.sort((a, b) => {
            let cellA = a.cells[colIndex].textContent.trim();
            let cellB = b.cells[colIndex].textContent.trim();

            let numA = parseFloat(cellA.replace(/[^0-9.-]/g, ''));
            let numB = parseFloat(cellB.replace(/[^0-9.-]/g, ''));

            if (!isNaN(numA) && !isNaN(numB)) {
                return isAsc ? numA - numB : numB - numA;
            }
            return isAsc ? cellA.localeCompare(cellB) : cellB.localeCompare(cellA);
        });

        table.querySelectorAll('.sort-icon').forEach(icon => icon.textContent = '↕');
        const currentHeader = table.querySelectorAll('th')[colIndex];
        if (currentHeader) {
            currentHeader.querySelector('.sort-icon').textContent = isAsc ? '↑' : '↓';
        }

        rows.forEach(row => tbody.appendChild(row));
        currentPage = 1;
        updateTable();
    };
});
</script>
<?php else: ?>
    <div class="text-center py-5 card-custom border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
        <span class="material-symbols-outlined text-outline mb-2" style="font-size:3rem;">info</span>
        <p class="text-outline">Vui lòng chọn lớp học để xem báo cáo điểm số.</p>
    </div>
<?php endif; ?>
