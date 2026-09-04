<?php
/** @var array $classes */
/** @var int $classId */
/** @var array|null $class */
/** @var array $lessons */
/** @var array $summary */
/** @var array $matrix */
/** @var int $recordedCount */
/** @var int $atRiskCount */

$classes = $classes ?? [];
$classId = $classId ?? 0;
$lessons = $lessons ?? [];
$summary = $summary ?? [];
$matrix = $matrix ?? [];
$recordedCount = $recordedCount ?? 0;
$atRiskCount = $atRiskCount ?? 0;
?>

<div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
    <div class="row align-items-center g-3">
        <div class="col-sm-6">
            <h5 class="fw-bolder mb-1 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">calendar_month</span>
                Báo cáo chuyên cần & Ma trận điểm danh
            </h5>
            <p class="text-outline mb-0 small">Theo dõi chi tiết mức độ chuyên cần từng buổi học của học viên theo lớp.</p>
        </div>
        <div class="col-sm-6">
            <form method="GET" action="" class="d-flex justify-content-sm-end gap-2">
                <select name="class_id" class="form-select form-select-sm rounded-pill px-3" style="max-width: 300px;" onchange="this.form.submit()">
                    <option value="">-- Chọn lớp học --</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= (int)$c['id'] === $classId ? 'selected' : '' ?>>
                            <?= e($c['name']) ?> (<?= e($c['course_name']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($class): ?>
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportAttendanceTableToCsv()">
                        <span class="material-symbols-outlined" style="font-size: 1.1rem;">download</span> Xuất CSV
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="window.print()">
                        <span class="material-symbols-outlined" style="font-size: 1.1rem;">print</span> In
                    </button>
                <?php endif; ?>
            </form>
        </div>
    </div>
</div>

<?php if ($class): ?>
<!-- Stats Grid -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="<?= url('teacher/classes/' . $class['id']) ?>" class="text-decoration-none">
            <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center hover-elevate" style="background: var(--surface-container-lowest); cursor: pointer;">
                <p class="text-outline text-uppercase fw-bold mb-1" style="font-size:.65rem;">Lớp học</p>
                <p class="fw-bolder mb-0 text-truncate text-dark" style="font-size:1.1rem;"><?= e($class['name']) ?></p>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center hover-elevate cursor-pointer" onclick="setAttRiskFilter(false); document.getElementById('attTableSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });" style="background: var(--surface-container-lowest); cursor: pointer;">
            <p class="text-outline text-uppercase fw-bold mb-1" style="font-size:.65rem;">Sĩ số học viên</p>
            <p class="fs-4 fw-bolder mb-0 text-primary-custom"><?= count($summary) ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center hover-elevate cursor-pointer" onclick="document.getElementById('attTableSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });" style="background: var(--surface-container-lowest); cursor: pointer;">
            <p class="text-outline text-uppercase fw-bold mb-1" style="font-size:.65rem;">Buổi đã điểm danh</p>
            <p class="fs-4 fw-bolder mb-0 text-success"><?= $recordedCount ?>/<?= count($lessons) ?></p>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center cursor-pointer hover-elevate" onclick="toggleAtRiskFilter(); document.getElementById('attTableSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });" style="background: rgba(220, 38, 38, 0.06); cursor: pointer;">
            <p class="text-danger text-uppercase fw-bold mb-1" style="font-size:.65rem;">Nguy cơ vắng &ge; 20%</p>
            <p class="fs-4 fw-bolder mb-0 text-danger"><?= $atRiskCount ?></p>
        </div>
    </div>
</div>

<!-- Lưới Chuyên cần -->
<div id="attTableSection" class="card-custom border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="border-color:var(--outline-variant)!important;">
        <div class="d-flex align-items-center gap-2">
            <h6 class="fw-bold mb-0">Ma trận điểm danh học viên</h6>
            <div class="btn-group btn-group-sm rounded-pill border p-0.5 ms-2" role="group">
                <button type="button" class="btn btn-sm rounded-pill fw-bold active" id="btnFilterAll" onclick="setAttRiskFilter(false)">Tất cả (<?= count($summary) ?>)</button>
                <button type="button" class="btn btn-sm rounded-pill fw-bold text-danger" id="btnFilterRisk" onclick="setAttRiskFilter(true)">Cần chú ý (<?= $atRiskCount ?>)</button>
            </div>
        </div>
        <input type="text" id="attSearchInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Tìm học viên..." style="max-width: 250px;">
    </div>
    
    <div class="table-responsive">
        <table class="table table-bordered table-custom align-middle mb-0" id="attTable" style="border-color: var(--outline-variant)!important;">
            <thead>
                <tr class="table-light">
                    <th class="px-4 py-3" style="cursor: pointer; min-width: 200px;" onclick="sortTable(0)">Học viên <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center" style="cursor: pointer;" onclick="sortTable(1)">Tỷ lệ có mặt <span class="sort-icon small text-muted">↕</span></th>
                    <?php foreach ($lessons as $index => $l): ?>
                        <th class="px-2 py-3 text-center cursor-pointer hover-elevate" style="font-size: 0.72rem; min-width: 70px; cursor: pointer;" title="Điểm danh buổi này: <?= e($l['title']) ?>" onclick="window.location.href='<?= url('teacher/attendance/' . $classId . '?lesson_id=' . $l['id']) ?>'">
                            Buổi <?= $index + 1 ?><br>
                            <small class="text-outline"><?= !empty($l['lesson_date']) ? date('d/m', strtotime($l['lesson_date'])) : '' ?></small>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($summary as $s): 
                    $studentId = (int)$s['student_id'];
                    $attPct = (int)($s['attendance_pct'] ?? 100);
                    $isAtRisk = ($attPct < 80);
                ?>
                    <tr id="att-student-<?= $studentId ?>" class="clickable-row" data-at-risk="<?= $isAtRisk ? '1' : '0' ?>" data-highlight-id="<?= $studentId ?>" style="cursor: pointer; <?= $isAtRisk ? 'background-color: rgba(254, 242, 242, 0.5);' : '' ?>" onclick="window.location.href='<?= url('teacher/attendance/' . $classId . '?student_id=' . $studentId) ?>#att-student-<?= $studentId ?>'">
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <?= renderAvatar($s['avatar'] ?? null, $s['full_name'], 30, '0.65rem', '', 'student') ?>
                                <div class="min-w-0">
                                    <div class="d-flex align-items-center gap-1.5">
                                        <span class="fw-bold text-dark d-block text-truncate" style="font-size:0.85rem;"><?= e($s['full_name']) ?></span>
                                        <?php if ($isAtRisk): ?>
                                            <span class="badge bg-danger-subtle text-danger extra-small py-0 px-1.5 rounded-pill" style="font-size:0.65rem;">Cảnh báo</span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="text-outline d-block text-truncate" style="font-size:0.7rem;"><?= e($s['email'] ?? '') ?></span>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="badge rounded-pill px-2.5 py-1 <?= $attPct >= 80 ? 'bg-success text-white' : ($attPct >= 65 ? 'bg-warning text-dark' : 'bg-danger text-white') ?>" style="font-size:0.75rem;">
                                <?= $attPct ?>%
                            </span>
                        </td>
                        <?php foreach ($lessons as $l): 
                            $lessonId = (int)$l['id'];
                            $status = $matrix[$studentId][$lessonId] ?? null;
                        ?>
                            <td class="px-2 py-3 text-center">
                                <?php if ($status === 'present'): ?>
                                    <span class="badge bg-success text-white p-1 rounded-circle" style="font-size:0.65rem; display:inline-flex; width:20px; height:20px; align-items:center; justify-content:center;">✓</span>
                                <?php elseif ($status === 'absent'): ?>
                                    <span class="badge bg-danger text-white p-1 rounded-circle" style="font-size:0.65rem; display:inline-flex; width:20px; height:20px; align-items:center; justify-content:center;">✗</span>
                                <?php elseif ($status === 'late'): ?>
                                    <span class="badge bg-warning text-dark p-1 rounded-circle" style="font-size:0.65rem; display:inline-flex; width:20px; height:20px; align-items:center; justify-content:center;">L</span>
                                <?php else: ?>
                                    <span class="text-outline small">—</span>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($summary)): ?>
                    <tr class="no-data"><td colspan="<?= 2 + count($lessons) ?>" class="text-center text-outline py-4">Chưa có học viên nào trong lớp.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="p-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <span class="small text-outline" id="attTableInfo">Đang hiển thị...</span>
        <nav>
            <ul class="pagination pagination-sm mb-0" id="attPagination"></ul>
        </nav>
    </div>
</div>

<!-- Chú thích lưới -->
<div class="card-custom p-3 border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center gap-4 flex-wrap small text-outline">
        <span class="fw-bold text-dark">Ký hiệu chuyên cần:</span>
        <span class="d-flex align-items-center gap-1"><span class="badge bg-success text-white p-1 rounded-circle" style="font-size:0.6rem; display:inline-flex; width:18px; height:18px; align-items:center; justify-content:center;">✓</span> Có mặt</span>
        <span class="d-flex align-items-center gap-1"><span class="badge bg-danger text-white p-1 rounded-circle" style="font-size:0.6rem; display:inline-flex; width:18px; height:18px; align-items:center; justify-content:center;">✗</span> Vắng mặt (Nghỉ học)</span>
        <span class="d-flex align-items-center gap-1"><span class="badge bg-warning text-dark p-1 rounded-circle" style="font-size:0.6rem; display:inline-flex; width:18px; height:18px; align-items:center; justify-content:center;">L</span> Đi muộn</span>
        <span class="d-flex align-items-center gap-1"><span>—</span> Chưa điểm danh / Chưa diễn ra</span>
    </div>
</div>

<script>
let onlyRiskFilter = false;

function setAttRiskFilter(isRiskOnly) {
    onlyRiskFilter = isRiskOnly;
    const btnAll = document.getElementById('btnFilterAll');
    const btnRisk = document.getElementById('btnFilterRisk');
    if (isRiskOnly) {
        btnRisk.classList.add('active', 'bg-danger', 'text-white');
        btnRisk.classList.remove('text-danger');
        btnAll.classList.remove('active');
    } else {
        btnAll.classList.add('active');
        btnRisk.classList.remove('active', 'bg-danger', 'text-white');
        btnRisk.classList.add('text-danger');
    }
    updateTable();
}

function toggleAtRiskFilter() {
    setAttRiskFilter(!onlyRiskFilter);
}

function exportAttendanceTableToCsv() {
    const table = document.getElementById('attTable');
    if (!table) return;
    let csv = [];
    const rows = table.querySelectorAll('tr');
    
    for (let i = 0; i < rows.length; i++) {
        let row = [], cols = rows[i].querySelectorAll('td, th');
        for (let j = 0; j < cols.length; j++) {
            let data = cols[j].innerText.replace(/(\r\n|\n|\r)/gm, '').replace(/(\s\s+)/gm, ' ');
            data = data.replace(/"/g, '""');
            row.push('"' + data + '"');
        }
        csv.push(row.join(','));
    }
    const csvString = "\uFEFF" + csv.join('\n');
    const blob = new Blob([csvString], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'Bao_cao_chuyen_can_lop_<?= e($class['name'] ?? 'class') ?>.csv';
    link.click();
}

document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('attTable');
    const searchInput = document.getElementById('attSearchInput');
    const pagination = document.getElementById('attPagination');
    const info = document.getElementById('attTableInfo');
    
    let currentPage = 1;
    const rowsPerPage = 8;

    window.updateTable = function() {
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tbody tr:not(.no-data)'));
        const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';

        let visibleRows = rows.filter(row => {
            const matchesText = row.cells[0].textContent.toLowerCase().includes(keyword);
            const matchesRisk = !onlyRiskFilter || row.getAttribute('data-at-risk') === '1';
            return matchesText && matchesRisk;
        });

        // Switch to correct page if targeting a specific student
        const hash = window.location.hash || '';
        const params = new URLSearchParams(window.location.search);
        const rawTarget = params.get('highlight') || params.get('student_id') || hash;
        const cleanId = rawTarget ? rawTarget.replace('#', '').replace('att-student-', '').trim() : '';
        if (cleanId) {
            const targetIdx = visibleRows.findIndex(r => r.id === 'att-student-' + cleanId || r.getAttribute('data-highlight-id') === cleanId);
            if (targetIdx !== -1) {
                currentPage = Math.floor(targetIdx / rowsPerPage) + 1;
            }
        }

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
        info.textContent = `Hiển thị từ ${startIdx} đến ${endIdx} trong tổng số ${totalRows} học viên`;

        pagination.innerHTML = '';
        if (totalPages > 1) {
            // Prev
            const prevLi = document.createElement('li');
            prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
            prevLi.innerHTML = `<a class="page-link" href="javascript:void(0)">Trước</a>`;
            prevLi.onclick = (e) => { e.preventDefault(); if (currentPage > 1) { currentPage--; updateTable(); } };
            pagination.appendChild(prevLi);

            // Numbers
            for (let i = 1; i <= totalPages; i++) {
                const li = document.createElement('li');
                li.className = `page-item ${currentPage === i ? 'active' : ''}`;
                li.innerHTML = `<a class="page-link" href="javascript:void(0)">${i}</a>`;
                li.onclick = (e) => { e.preventDefault(); currentPage = i; updateTable(); };
                pagination.appendChild(li);
            }

            // Next
            const nextLi = document.createElement('li');
            nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
            nextLi.innerHTML = `<a class="page-link" href="javascript:void(0)">Sau</a>`;
            nextLi.onclick = (e) => { e.preventDefault(); if (currentPage < totalPages) { currentPage++; updateTable(); } };
            pagination.appendChild(nextLi);
        }
    };

    if (searchInput) {
        searchInput.oninput = () => { currentPage = 1; updateTable(); };
    }
    updateTable();

    // Trigger scroll and flash highlight if target student specified
    const urlParams = new URLSearchParams(window.location.search);
    const targetStudent = urlParams.get('highlight') || urlParams.get('student_id') || window.location.hash;
    if (targetStudent) {
        const cleanStudentId = targetStudent.replace('#', '').replace('att-student-', '').trim();
        if (cleanStudentId && typeof window.scrollToAndHighlight === 'function') {
            setTimeout(() => {
                window.scrollToAndHighlight('att-student-' + cleanStudentId);
            }, 200);
        }
    }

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

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #adminMainWrapper, #adminMainWrapper * {
        visibility: visible;
    }
    #adminMainWrapper {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    header, aside, footer, form, .pagination, #attSearchInput, button {
        display: none !important;
    }
    .table-responsive {
        overflow: visible !important;
    }
    table {
        width: 100% !important;
        border-collapse: collapse !important;
    }
}
</style>
<?php else: ?>
    <div class="text-center py-5 card-custom border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
        <span class="material-symbols-outlined text-outline mb-2" style="font-size:3rem;">info</span>
        <p class="text-outline">Vui lòng chọn lớp học để xem báo cáo chuyên cần.</p>
    </div>
<?php endif; ?>
