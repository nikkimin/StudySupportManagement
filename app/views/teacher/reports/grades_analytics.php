<?php
/** @var array $classes */
/** @var int $classId */
/** @var array|null $class */
/** @var array $analytics */
/** @var array $skills */

$classes = $classes ?? [];
$classId = $classId ?? 0;
$analytics = $analytics ?? [];
$skills = $skills ?? [
    'listening' => 6.0,
    'reading' => 6.0,
    'writing' => 5.5,
    'speaking' => 5.5,
    'has_real_data' => false,
    'writing_rubrics' => [
        'task_achievement' => 5.5,
        'coherence' => 5.5,
        'lexical' => 5.5,
        'grammar' => 5.5,
    ]
];
$students = $analytics['students'] ?? [];
$dist = $analytics['distribution'] ?? ['excellent' => 0, 'good' => 0, 'average' => 0, 'weak' => 0, 'not_graded' => 0];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
    <div class="row align-items-center g-3">
        <div class="col-sm-6">
            <h5 class="fw-bolder mb-1 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">military_tech</span>
                Báo cáo phổ điểm & Phân tích 4 kỹ năng IELTS
            </h5>
            <p class="text-outline mb-0 small">Theo dõi phổ điểm, năng lực từng kỹ năng và bảng điểm chi tiết của lớp học.</p>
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
                    <button type="button" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-flex align-items-center gap-1" onclick="exportGradeTableToCsv()">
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
<div class="row g-4 mb-4">
    <!-- Phổ điểm Chart.js -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom" style="font-size:1.2rem;">pie_chart</span>
                Phổ điểm học tập
            </h6>
            <div style="height: 220px; position: relative;" class="d-flex align-items-center justify-content-center">
                <canvas id="gradeDistChart" style="max-height: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Biểu đồ Radar 4 kỹ năng IELTS -->
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="fw-bold mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-warning" style="font-size:1.2rem;">radar</span>
                    Năng lực 4 kỹ năng IELTS
                </h6>
                <span class="badge bg-primary-subtle text-primary rounded-pill extra-small">Thang điểm 9.0</span>
            </div>
            <div style="height: 220px; position: relative;" class="d-flex align-items-center justify-content-center">
                <canvas id="skillsRadarChart" style="max-height: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Tóm tắt số liệu & Rubric Kỹ năng -->
    <div class="col-12 col-xl-4">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100 d-flex flex-column justify-content-between" style="background: var(--surface-container-lowest);">
            <div>
                <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-success" style="font-size:1.2rem;">checklist</span>
                    Đánh giá tiêu chí Writing
                </h6>
                <?php $rubrics = $skills['writing_rubrics'] ?? []; ?>
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline">Task Achievement / Response</span>
                        <strong class="text-dark"><?= number_format((float)($rubrics['task_achievement'] ?? 5.5), 1) ?>/9.0</strong>
                    </div>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: <?= (($rubrics['task_achievement'] ?? 5.5) / 9) * 100 ?>%"></div>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline">Coherence & Cohesion</span>
                        <strong class="text-dark"><?= number_format((float)($rubrics['coherence'] ?? 5.5), 1) ?>/9.0</strong>
                    </div>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?= (($rubrics['coherence'] ?? 5.5) / 9) * 100 ?>%"></div>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline">Lexical Resource (Từ vựng)</span>
                        <strong class="text-dark"><?= number_format((float)($rubrics['lexical'] ?? 5.5), 1) ?>/9.0</strong>
                    </div>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: <?= (($rubrics['lexical'] ?? 5.5) / 9) * 100 ?>%"></div>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-outline">Grammar & Accuracy (Ngữ pháp)</span>
                        <strong class="text-dark"><?= number_format((float)($rubrics['grammar'] ?? 5.5), 1) ?>/9.0</strong>
                    </div>
                    <div class="progress" style="height: 5px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: <?= (($rubrics['grammar'] ?? 5.5) / 9) * 100 ?>%"></div>
                    </div>
                </div>
            </div>

            <div class="border-top pt-2.5 mt-3 text-outline extra-small d-flex justify-content-between">
                <span>Tổng sĩ số: <strong class="text-dark"><?= count($students) ?> học viên</strong></span>
                <span>Chưa có điểm: <strong class="text-danger"><?= (int)$dist['not_graded'] ?></strong></span>
            </div>
        </div>
    </div>
</div>

<!-- Thống kê xếp loại học tập thẻ ngang -->
<div class="row g-3 mb-4">
    <div class="col-6 col-sm-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center cursor-pointer filter-pill hover-elevate" onclick="filterByGrade('excellent'); document.getElementById('gradeTableSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });" style="background: rgba(46,125,50,.08); color: #2E7D32; cursor: pointer;">
            <strong class="fs-4 d-block"><?= (int)$dist['excellent'] ?></strong>
            <small class="fw-bold">Giỏi (&ge; 8.0)</small>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center cursor-pointer filter-pill hover-elevate" onclick="filterByGrade('good'); document.getElementById('gradeTableSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });" style="background: rgba(2,136,209,.08); color: #0288D1; cursor: pointer;">
            <strong class="fs-4 d-block"><?= (int)$dist['good'] ?></strong>
            <small class="fw-bold">Khá (6.5 - 7.9)</small>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center cursor-pointer filter-pill hover-elevate" onclick="filterByGrade('average'); document.getElementById('gradeTableSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });" style="background: rgba(245,124,0,.08); color: #F57C00; cursor: pointer;">
            <strong class="fs-4 d-block"><?= (int)$dist['average'] ?></strong>
            <small class="fw-bold">Trung bình (5.0 - 6.4)</small>
        </div>
    </div>
    <div class="col-6 col-sm-3">
        <div class="card-custom p-3 border-0 shadow-sm rounded-4 text-center cursor-pointer filter-pill hover-elevate" onclick="filterByGrade('weak'); document.getElementById('gradeTableSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });" style="background: rgba(198,40,40,.08); color: #C62828; cursor: pointer;">
            <strong class="fs-4 d-block"><?= (int)$dist['weak'] ?></strong>
            <small class="fw-bold">Yếu (< 5.0)</small>
        </div>
    </div>
</div>

<!-- Bảng điểm chi tiết -->
<div id="gradeTableSection" class="card-custom border-0 shadow-sm rounded-4 overflow-hidden mb-4" style="background: var(--surface-container-lowest);">
    <div class="p-4 border-bottom d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3" style="border-color:var(--outline-variant)!important;">
        <div>
            <h6 class="fw-bold mb-0">Bảng điểm lớp học chi tiết</h6>
            <small class="text-outline">Tổng hợp điểm số và xếp hạng học viên</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold" id="clearFilterBtn" style="display:none;" onclick="clearGradeFilter()">Xóa lọc</button>
            <input type="text" id="gradeSearchInput" class="form-control form-control-sm rounded-pill px-3" placeholder="Tìm tên hoặc email..." style="max-width: 250px;">
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0" id="gradeTable">
            <thead>
                <tr>
                    <th class="px-4 py-3" style="cursor:pointer;" onclick="sortTable(0)">Hạng <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3" style="cursor:pointer;" onclick="sortTable(1)">Học viên <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center" style="cursor:pointer;" onclick="sortTable(2)">Điểm Quiz TB <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center" style="cursor:pointer;" onclick="sortTable(3)">Điểm tự luận TB <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-4 py-3 text-center" style="cursor:pointer;" onclick="sortTable(4)">Tổng điểm <span class="sort-icon small text-muted">↕</span></th>
                    <th class="px-3 py-3 text-center">Xếp loại</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($students as $st): 
                    $avgTotal = $st['avg_total_score'];
                    $gradeGroup = 'not_graded';
                    $gradeLabel = 'Chưa có';
                    $badgeClass = 'bg-secondary';
                    if ($avgTotal !== null) {
                        if ($avgTotal >= 8.0) { $gradeGroup = 'excellent'; $gradeLabel = 'Giỏi'; $badgeClass = 'bg-success'; }
                        elseif ($avgTotal >= 6.5) { $gradeGroup = 'good'; $gradeLabel = 'Khá'; $badgeClass = 'bg-info text-dark'; }
                        elseif ($avgTotal >= 5.0) { $gradeGroup = 'average'; $gradeLabel = 'Trung bình'; $badgeClass = 'bg-warning text-dark'; }
                        else { $gradeGroup = 'weak'; $gradeLabel = 'Yếu'; $badgeClass = 'bg-danger text-white'; }
                    }
                ?>
                    <tr id="student-row-<?= $st['student_id'] ?? $st['id'] ?>" class="clickable-row" data-grade-group="<?= $gradeGroup ?>" style="cursor: pointer;" onclick="window.location.href='<?= url('teacher/grades/' . $classId . '?student_id=' . ($st['student_id'] ?? $st['id'])) ?>#student-row-<?= $st['student_id'] ?? $st['id'] ?>'">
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
                                <span class="badge rounded-pill px-2.5 py-1 <?= $st['avg_total_score'] >= 5.0 ? 'bg-success text-white' : 'bg-danger text-white' ?>" style="font-size:0.85rem;">
                                    <?= number_format((float)$st['avg_total_score'], 1) ?>
                                </span>
                            <?php else: ?>
                                <span class="text-outline">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3 text-center">
                            <span class="badge rounded-pill px-2 py-1 <?= $badgeClass ?>" style="font-size:0.75rem;">
                                <?= $gradeLabel ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($students)): ?>
                    <tr class="no-data"><td colspan="6" class="text-center text-outline py-4">Chưa có học viên nào được ghi danh vào lớp.</td></tr>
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
let currentGradeFilter = '';

function filterByGrade(group) {
    currentGradeFilter = group;
    document.getElementById('clearFilterBtn').style.display = 'inline-block';
    updateTable();
}

function clearGradeFilter() {
    currentGradeFilter = '';
    document.getElementById('clearFilterBtn').style.display = 'none';
    updateTable();
}

function exportGradeTableToCsv() {
    const table = document.getElementById('gradeTable');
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
    link.download = 'Bao_cao_diem_so_lop_<?= e($class['name'] ?? 'class') ?>.csv';
    link.click();
}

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
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                onClick: (evt, elements) => {
                    if (elements && elements.length > 0) {
                        const index = elements[0].index;
                        const groups = ['excellent', 'good', 'average', 'weak', 'not_graded'];
                        if (groups[index]) {
                            filterByGrade(groups[index]);
                            document.getElementById('gradeTableSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        }
                    }
                },
                onHover: (event, chartElement) => {
                    if (event && event.native && event.native.target) {
                        event.native.target.style.cursor = chartElement[0] ? 'pointer' : 'default';
                    }
                },
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: {
                                size: 11,
                                family: "'Plus Jakarta Sans', sans-serif"
                            }
                        }
                    }
                },
                cutout: '60%'
            }
        });
    }

    // 2. Vẽ biểu đồ Radar 4 kỹ năng IELTS
    const radarCtx = document.getElementById('skillsRadarChart');
    if (radarCtx) {
        const skillsData = <?= json_encode($skills) ?>;
        new Chart(radarCtx, {
            type: 'radar',
            data: {
                labels: ['Listening', 'Reading', 'Writing', 'Speaking'],
                datasets: [{
                    label: 'Band điểm TB',
                    data: [
                        parseFloat(skillsData.listening) || 6.0,
                        parseFloat(skillsData.reading) || 6.0,
                        parseFloat(skillsData.writing) || 5.5,
                        parseFloat(skillsData.speaking) || 5.5
                    ],
                    backgroundColor: 'rgba(22, 83, 142, 0.2)',
                    borderColor: '#16538E',
                    pointBackgroundColor: '#F49819',
                    pointBorderColor: '#fff',
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: '#F49819',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    r: {
                        angleLines: { color: 'rgba(0,0,0,0.08)' },
                        grid: { color: 'rgba(0,0,0,0.08)' },
                        suggestedMin: 0,
                        suggestedMax: 9,
                        ticks: {
                            stepSize: 1.5,
                            backdropColor: 'transparent',
                            font: { size: 10 }
                        },
                        pointLabels: {
                            font: {
                                size: 12,
                                weight: 'bold',
                                family: "'Plus Jakarta Sans', sans-serif"
                            }
                        }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    }

    // 3. Phân trang & Tìm kiếm nhanh cho bảng điểm
    const table = document.getElementById('gradeTable');
    const searchInput = document.getElementById('gradeSearchInput');
    const pagination = document.getElementById('gradePagination');
    const info = document.getElementById('gradeTableInfo');
    
    let currentPage = 1;
    const rowsPerPage = 8;

    window.updateTable = function() {
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tbody tr:not(.no-data)'));
        const keyword = searchInput.value.toLowerCase().trim();

        let visibleRows = rows.filter(row => {
            const matchesText = row.textContent.toLowerCase().includes(keyword);
            const matchesGroup = !currentGradeFilter || row.getAttribute('data-grade-group') === currentGradeFilter;
            return matchesText && matchesGroup;
        });

        // Switch to correct page if targeting a specific student
        const hash = window.location.hash;
        const params = new URLSearchParams(window.location.search);
        const highlightId = params.get('highlight') || params.get('student_id') || (hash.startsWith('#student-row-') ? hash.replace('#student-row-', '') : null);
        if (highlightId) {
            const targetIdx = visibleRows.findIndex(r => r.id === 'student-row-' + highlightId);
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
