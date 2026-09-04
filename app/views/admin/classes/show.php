<?php
$levelLabel = ['beginner' => 'Sơ cấp', 'intermediate' => 'Trung cấp', 'advanced' => 'Nâng cao'];
$statusLabel = ['active' => 'Đang mở', 'inactive' => 'Tạm đóng', 'completed' => 'Hoàn thành'];
$statusColor = [
    'active'    => ['dot' => '#2E7D32', 'txt' => '#2E7D32', 'bg' => '#E8F5E9'],
    'inactive'  => ['dot' => '#E65100', 'txt' => '#E65100', 'bg' => '#FFF3E0'],
    'completed' => ['dot' => '#1565C0', 'txt' => '#1565C0', 'bg' => '#E3F2FD'],
];
$enrollColors = [
    'active'    => ['bg' => '#E8F5E9', 'txt' => '#2E7D32'],
    'pending'   => ['bg' => '#FFF8E1', 'txt' => '#F57F17'],
    'cancelled' => ['bg' => '#FFEBEE', 'txt' => '#C62828'],
];
$st  = $class['status'] ?? 'active';
$sc  = $statusColor[$st] ?? $statusColor['active'];
$studentCount = count($students ?? []);
$maxStudents  = (int) ($class['max_students'] ?? 30);
$pctFull      = $maxStudents > 0 ? min(100, round($studentCount / $maxStudents * 100)) : 0;
?>

<!-- Header -->
<div class="d-flex align-items-center gap-3 mb-4">
    
    <div class="flex-grow-1">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:1.8rem;letter-spacing:-0.5px;">
                <?= e($class['name']) ?>
            </h2>
            <span class="badge rounded-pill fw-bold border"
                  style="background:<?= $sc['bg'] ?>;color:<?= $sc['txt'] ?>;border-color:<?= $sc['dot'] ?>20;font-size:0.75rem;padding:5px 14px;">
                <span class="rounded-circle d-inline-block me-1" style="width:7px;height:7px;background:<?= $sc['dot'] ?>;"></span>
                <?= $statusLabel[$st] ?>
            </span>
        </div>
        <p class="text-on-surface-variant fw-medium mb-0 mt-1" style="font-size:0.9rem;">
            <?= e($class['course_name'] ?? 'Chưa rõ khóa học') ?>
            <?php if (!empty($class['course_level'])): ?>
            · <span class="fw-bold"><?= $levelLabel[$class['course_level']] ?? '' ?></span>
            <?php endif; ?>
        </p>
    </div>
    <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
    <a href="<?= url('admin/classes/edit/' . $class['id']) ?>"
       class="btn px-4 py-2 fw-bold rounded-pill d-flex align-items-center gap-2"
       style="background:var(--surface-container-high);color:var(--on-surface);border:none;">
        <span class="material-symbols-outlined fs-6">edit</span> Sửa lớp
    </a>
    <?php endif; ?>
</div>

<div class="row g-4">

    <!-- CỘT TRÁI: Thông tin lớp -->
    <div class="col-12 col-lg-4">

        <!-- Thông tin nhanh -->
        <div class="card-custom p-4 mb-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Thông tin lớp
            </h6>

            <div class="d-flex flex-column gap-3">
                <!-- Giáo viên -->
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:36px;height:36px;background:var(--primary-container);flex-shrink:0;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">person</span>
                    </div>
                    <div>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;">Giáo viên</p>
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;">
                            <?= !empty($class['teacher_name']) ? e($class['teacher_name']) : '<span class="text-outline fw-normal">Chưa phân công</span>' ?>
                        </p>
                        <?php if (!empty($class['teacher_phone'])): ?>
                        <p class="mb-0 text-outline" style="font-size:0.78rem;"><?= e($class['teacher_phone']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>

                <hr class="my-0" style="border-color:var(--outline-variant);opacity:0.5;">

                <!-- Phòng học -->
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:36px;height:36px;background:var(--primary-container);flex-shrink:0;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">meeting_room</span>
                    </div>
                    <div>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;">Phòng học</p>
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;">
                            <?= !empty($class['room']) ? e($class['room']) : '<span class="text-outline fw-normal">Chưa xếp phòng</span>' ?>
                        </p>
                    </div>
                </div>

                <hr class="my-0" style="border-color:var(--outline-variant);opacity:0.5;">

                <!-- Lịch học -->
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:36px;height:36px;background:var(--primary-container);flex-shrink:0;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">calendar_month</span>
                    </div>
                    <div>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;">Lịch học</p>
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;">
                            <?= !empty($class['schedule']) ? e($class['schedule']) : '<span class="text-outline fw-normal">Chưa có lịch</span>' ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sĩ số -->
        <div class="card-custom p-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Sĩ số
            </h6>
            <div class="d-flex align-items-end gap-2 mb-2">
                <span class="fw-bolder" style="font-size:2rem;line-height:1;color:var(--primary);"><?= $studentCount ?></span>
                <span class="text-outline fw-medium pb-1" style="font-size:0.9rem;">/ <?= $maxStudents ?> học viên</span>
            </div>
            <div class="progress mb-2" style="height:8px;border-radius:2px;background:var(--surface-container-high);">
                <div class="progress-bar" style="width:<?= $pctFull ?>%;background:<?= $pctFull >= 90 ? '#E65100' : 'var(--primary)' ?>;border-radius:2px;transition:width .5s;"></div>
            </div>
            <p class="mb-0 fw-medium" style="font-size:0.78rem;color:<?= $pctFull >= 90 ? '#E65100' : 'var(--on-surface-variant)' ?>;">
                <?php if ($pctFull >= 100): ?>
                    <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">warning</span> Lớp đã đầy
                <?php elseif ($pctFull >= 90): ?>
                    <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">warning</span> Gần đủ sĩ số
                <?php else: ?>
                    Còn <?= $maxStudents - $studentCount ?> chỗ trống
                <?php endif; ?>
            </p>
        </div>
    </div>

    <!-- CỘT PHẢI: Danh sách học viên -->
    <div class="col-12 col-lg-8">
        <div class="card-custom p-0 overflow-hidden border-0">

            <!-- Header bảng -->
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center"
                 style="background:rgba(242,245,227,0.4);border-color:rgba(195,201,176,0.3)!important;">
                <div>
                    <h6 class="fw-bolder mb-0" style="font-size:1rem;">
                        <span class="material-symbols-outlined align-middle fs-5 me-1" style="color:var(--primary);">group</span>
                        Danh sách học viên
                    </h6>
                    <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;"><?= $studentCount ?> học viên đang theo học</p>
                </div>

                <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                    <?php if ($studentCount < $maxStudents): ?>
                    <!-- Nút thêm học viên -->
                    <button type="button"
                            class="btn px-3 py-2 fw-bold rounded-pill d-flex align-items-center gap-2"
                            style="background:var(--primary);color:white;border:none;font-size:0.85rem;"
                            data-bs-toggle="modal" data-bs-target="#addStudentModal">
                        <span class="material-symbols-outlined" style="font-size:1rem;">person_add</span>
                        Thêm học viên
                    </button>
                    <?php else: ?>
                    <span class="badge rounded-pill fw-bold px-3 py-2" style="background:#FFEBEE;color:#C62828;font-size:0.78rem;">
                        Lớp đã đủ sĩ số
                    </span>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <!-- Bảng học viên -->
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead style="background:rgba(242,245,227,0.5);">
                        <tr>
                            <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:rgba(195,201,176,0.3);">Học viên</th>
                            <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:rgba(195,201,176,0.3);">Liên hệ</th>
                            <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:rgba(195,201,176,0.3);">Ngày vào lớp</th>
                            <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:rgba(195,201,176,0.3);">Trạng thái</th>
                            <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                            <th class="px-4 py-3 text-end" style="border-color:rgba(195,201,176,0.3);"></th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($students)): ?>
                            <?php foreach ($students as $s):
                                $es = $s['enrollment_status'] ?? 'active';
                                $ec = $enrollColors[$es] ?? $enrollColors['active'];
                            ?>
                            <tr style="border-color:rgba(195,201,176,0.2);" class="hover-row">
                                <!-- Học viên -->
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <?php
                                        $colors = ['#4CAF50','#2196F3','#FF9800','#9C27B0','#F44336','#009688'];
                                        $bg = $colors[crc32($s['full_name'] ?? '') % count($colors)];
                                        $initial = mb_strtoupper(mb_substr($s['full_name'] ?? 'U', 0, 1));
                                        ?>
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder"
                                             style="width:38px;height:38px;background:<?= $bg ?>;font-size:0.85rem;flex-shrink:0;">
                                            <?= $initial ?>
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-bolder" style="font-size:0.9rem;"><?= e($s['full_name']) ?></p>
                                            <p class="mb-0 text-outline" style="font-size:0.78rem;">#ID-<?= str_pad($s['id'], 4, '0', STR_PAD_LEFT) ?></p>
                                        </div>
                                    </div>
                                </td>
                                <!-- Liên hệ -->
                                <td class="px-4 py-3">
                                    <p class="mb-0 fw-medium" style="font-size:0.82rem;"><?= e($s['email']) ?></p>
                                    <?php if (!empty($s['phone'])): ?>
                                    <p class="mb-0 text-outline" style="font-size:0.78rem;"><?= e($s['phone']) ?></p>
                                    <?php endif; ?>
                                </td>
                                <!-- Ngày vào lớp -->
                                <td class="px-4 py-3">
                                    <p class="mb-0 fw-medium" style="font-size:0.82rem;">
                                        <?= date('d/m/Y', strtotime($s['enrolled_at'])) ?>
                                    </p>
                                    <p class="mb-0 text-outline" style="font-size:0.75rem;">
                                        <?= date('H:i', strtotime($s['enrolled_at'])) ?>
                                    </p>
                                </td>
                                <!-- Trạng thái -->
                                <td class="px-4 py-3">
                                    <?php
                                    $duration = (int)($s['course_duration'] ?? 0);
                                    $completed = (int)($s['completed_count'] ?? 0);
                                    $isCompleted = ($duration > 0 && $completed >= $duration);
                                    if ($isCompleted):
                                    ?>
                                    <span class="badge rounded-pill fw-bold"
                                          style="background:rgba(40,167,69,0.1);color:#2e7d32;font-size:0.72rem;padding:4px 12px;">
                                        Đã xong
                                    </span>
                                    <?php else: ?>
                                    <span class="badge rounded-pill fw-bold"
                                          style="background:<?= $ec['bg'] ?>;color:<?= $ec['txt'] ?>;font-size:0.72rem;padding:4px 12px;">
                                        <?= ['active' => 'Đang học', 'pending' => 'Chờ duyệt', 'cancelled' => 'Đã hủy'][$es] ?? $es ?>
                                    </span>
                                    <?php endif; ?>
                                </td>
                                <!-- Xóa -->
                                <?php if (($currentUser['role'] ?? '') !== ROLE_MANAGER): ?>
                                <td class="px-4 py-3 text-end">
                                    <form action="<?= url('admin/classes/' . $class['id'] . '/students/remove') ?>"
                                          method="POST" class="d-inline form-remove-student"
                                          data-name="<?= e($s['full_name']) ?>">
                                        <?= csrfField() ?>
                                        <input type="hidden" name="enrollment_id" value="<?= $s['enrollment_id'] ?>">
                                        <button type="submit"
                                                class="btn btn-link text-danger p-2 rounded-circle text-decoration-none"
                                                style="background:transparent;" title="Xóa khỏi lớp">
                                            <span class="material-symbols-outlined fs-5">person_remove</span>
                                        </button>
                                    </form>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <span class="material-symbols-outlined fs-1 d-block mb-2 text-outline-variant">group_off</span>
                                    <p class="mb-1 fw-bolder text-on-surface">Chưa có học viên nào</p>
                                    <p class="mb-3 text-outline fw-medium" style="font-size:0.85rem;">Bấm "Thêm học viên" để xếp học viên vào lớp này.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal thêm học viên -->
<div class="modal fade" id="addStudentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius:10px;overflow:hidden;">
            <div class="modal-header border-0 pb-0 px-4 pt-4">
                <div>
                    <h5 class="fw-bolder mb-0">Thêm học viên vào lớp</h5>
                    <p class="text-outline fw-medium mb-0" style="font-size:0.85rem;">
                        <?= (strpos(mb_strtolower($class['name']), 'lớp') === 0 ? '' : 'Lớp ') ?><strong><?= e($class['name']) ?></strong> · Còn <?= $maxStudents - $studentCount ?> chỗ trống
                    </p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= url('admin/classes/' . $class['id'] . '/students/add') ?>" method="POST" id="addStudentForm">
                <?= csrfField() ?>
                <div class="modal-body px-4 py-3">
                    <?php if (!empty($availableStudents)): ?>

                    <!-- Thanh chọn tất cả + tìm kiếm -->
                    <div class="d-flex align-items-center justify-content-between mb-2 gap-2">
                        <label class="d-flex align-items-center gap-2 fw-bold" style="font-size:0.85rem;cursor:pointer;">
                            <input type="checkbox" id="selectAll" class="form-check-input mt-0" style="accent-color:var(--primary);">
                            Chọn tất cả (<span id="selectedCount">0</span> đã chọn)
                        </label>
                        <span class="text-outline fw-medium" style="font-size:0.78rem;"><?= count($availableStudents) ?> học viên</span>
                    </div>

                    <input type="text" id="studentSearch"
                           class="form-control mb-2"
                           placeholder="Tìm tên hoặc email..."
                           style="border-radius:5px;border-color:var(--outline-variant);"
                           oninput="filterStudents(this.value)">

                    <div id="studentList" style="max-height:300px;overflow-y:auto;border:1px solid var(--outline-variant);border-radius:6px;">
                        <?php foreach ($availableStudents as $s): ?>
                        <?php
                        $colors = ['#4CAF50','#2196F3','#FF9800','#9C27B0','#F44336'];
                        $bg = $colors[crc32($s['full_name'] ?? '') % count($colors)];
                        ?>
                        <label class="d-flex align-items-center gap-3 px-3 py-2 student-option"
                               style="cursor:pointer;border-bottom:0.5px solid var(--outline-variant);transition:background .15s;"
                               data-search="<?= strtolower(e($s['full_name']) . ' ' . e($s['email'])) ?>">
                            <input type="checkbox" name="student_ids[]" value="<?= $s['id'] ?>"
                                   class="form-check-input student-checkbox mt-0" style="accent-color:var(--primary);"
                                   onchange="updateCount()">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder"
                                 style="width:34px;height:34px;background:<?= $bg ?>;font-size:0.8rem;flex-shrink:0;">
                                <?= mb_strtoupper(mb_substr($s['full_name'], 0, 1)) ?>
                            </div>
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bolder" style="font-size:0.88rem;"><?= e($s['full_name']) ?></p>
                                <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= e($s['email']) ?></p>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <?php else: ?>
                    <div class="text-center py-4">
                        <span class="material-symbols-outlined fs-1 text-outline-variant d-block mb-2">group_off</span>
                        <p class="fw-bold mb-1">Không còn học viên để thêm</p>
                        <p class="text-outline fw-medium mb-0" style="font-size:0.85rem;">
                            Tất cả học viên đã có trong lớp hoặc chưa có học viên nào.
                        </p>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-2 gap-2">
                    <button type="button" class="btn fw-bold rounded-pill px-4"
                            style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;"
                            data-bs-dismiss="modal">Hủy</button>
                    <?php if (!empty($availableStudents)): ?>
                    <button type="submit" id="addBtn"
                            class="btn fw-bold rounded-pill px-4 text-white"
                            style="background:var(--primary);border:none;" disabled>
                        <span class="material-symbols-outlined fs-6 align-middle me-1">person_add</span>
                        Thêm vào lớp
                    </button>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.hover-row { transition:background-color .15s; }
.hover-row:hover { background-color:rgba(242,245,227,0.8)!important; }
</style>

<script>
// Xác nhận xóa học viên
document.querySelectorAll('.form-remove-student').forEach(form => {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!confirm(`Xóa "${this.dataset.name}" khỏi lớp?`)) return;
        this.submit();
    });
});

// Tìm kiếm trong modal
function filterStudents(q) {
    q = q.toLowerCase();
    document.querySelectorAll('.student-option').forEach(el => {
        el.style.display = el.dataset.search.includes(q) ? '' : 'none';
    });
    updateCount();
}

// Đếm học viên đã chọn
function updateCount() {
    const checked = document.querySelectorAll('.student-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = checked;
    const addBtn = document.getElementById('addBtn');
    if (addBtn) addBtn.disabled = checked === 0;
    // Sync selectAll state
    const total = document.querySelectorAll('.student-checkbox:not([style*="display: none"])').length;
    const sa = document.getElementById('selectAll');
    if (sa) sa.indeterminate = checked > 0 && checked < total;
    if (sa) sa.checked = checked > 0 && checked === total;
}

// Chọn tất cả
document.getElementById('selectAll')?.addEventListener('change', function() {
    document.querySelectorAll('.student-option').forEach(opt => {
        if (opt.style.display !== 'none') {
            const cb = opt.querySelector('.student-checkbox');
            if (cb) cb.checked = this.checked;
        }
    });
    updateCount();
});

// Reset modal khi đóng
document.getElementById('addStudentModal')?.addEventListener('hidden.bs.modal', function() {
    document.querySelectorAll('.student-checkbox').forEach(cb => cb.checked = false);
    const sa = document.getElementById('selectAll');
    if (sa) { sa.checked = false; sa.indeterminate = false; }
    document.getElementById('studentSearch').value = '';
    filterStudents('');
    updateCount();
});

// Validate trước khi submit
document.getElementById('addStudentForm')?.addEventListener('submit', function(e) {
    const checked = document.querySelectorAll('.student-checkbox:checked').length;
    if (checked === 0) { e.preventDefault(); alert('Vui lòng chọn ít nhất 1 học viên.'); }
});
</script>
