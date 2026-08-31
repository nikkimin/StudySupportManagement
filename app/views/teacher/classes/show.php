<?php
$class    = $class    ?? [];
$students = $students ?? [];
$lessons  = $lessons  ?? [];

$levelLabel  = ['beginner'=>'Sơ cấp','intermediate'=>'Trung cấp','advanced'=>'Nâng cao'];
$statusLabel = ['upcoming'=>'Sắp dạy','taught'=>'Đã dạy','cancelled'=>'Đã hủy'];
$statusStyle = [
    'upcoming'  => ['#E3F2FD','#1565C0'],
    'taught'    => ['var(--secondary-container)','var(--on-secondary-container)'],
    'cancelled' => ['var(--error-container)','#93000a'],
];
$totalStudents = count($students);
$taughtLessons = count(array_filter($lessons, fn($l) => ($l['status']??'')  === 'taught')); //đếm số bài học đã dạy bằng cách lọc mảng $lessons để chỉ lấy những bài học có trạng thái là 'taught' và sau đó đếm số phần tử trong mảng kết quả
?>

<!-- Breadcrumb + Header --> 
<div class="d-flex align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-black mb-0" style="font-size:1.8rem;letter-spacing:-0.02em;color:var(--primary);">
            <?= e($class['name']) ?>
        </h2>
    </div>
</div>



<div class="row g-4">

    <!-- CỘT TRÁI: Thông tin lớp -->
    <div class="col-12 col-lg-4">
        <div class="card-custom border-0 mb-4">
            <?php if (!empty($class['missing_lesson_date'])): ?>
            <div class="alert alert-danger p-2 mb-3 fw-bold d-flex align-items-center gap-1" style="font-size:0.75rem; border-radius: 8px;">
                <span class="material-symbols-outlined" style="font-size:1rem;">warning</span>
                Cảnh báo: Chưa cập nhật bài học cho buổi ngày <?= date('d/m/Y', strtotime($class['missing_lesson_date'])) ?>
            </div>
            <?php endif; ?>

            <h6 class="fw-black text-uppercase mb-3" style="font-size:0.7rem;letter-spacing:0.1em;color:var(--outline);">
                Thông tin lớp
            </h6>
            <?php
            $infos = [
                ['meeting_room',   'Phòng học',  $class['room']     ?? 'Chưa xếp phòng'],
                ['calendar_month', 'Lịch học',   $class['schedule'] ?? 'Chưa có lịch'],
                ['person',         'Giáo viên',  $class['teacher_name'] ?? 'Chưa phân công'],
                ['group',          'Sĩ số', $totalStudents . ' học viên (Tối đa: ' . ($class['max_students']??0) . ')'],
            ];
            foreach ($infos as [$icon,$label,$val]):
            ?>
            <div class="d-flex align-items-start gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:34px;height:34px;background:var(--primary-container);">
                    <span class="material-symbols-outlined" style="font-size:0.95rem;color:var(--on-primary-container);"><?= $icon ?></span>
                </div>
                <div>
                    <div class="fw-bold text-uppercase" style="font-size:0.62rem;letter-spacing:0.08em;color:var(--outline);"><?= $label ?></div>
                    <div class="fw-medium" style="font-size:0.875rem;"><?= e($val) ?></div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Thanh tiến độ bài học -->
            <?php
            $totSess = $class['total_sessions'] ?? 0;
            $tauSess = $class['taught_sessions'] ?? 0;
            $progPct = $totSess > 0 ? min(100, round($tauSess / $totSess * 100)) : 0;
            ?>
            <div class="mt-3 pt-3" style="border-top:1px solid var(--surface-container-high);">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--outline);">Tiến độ buổi học đã dạy</span>
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--primary);"><?= $progPct ?>% (<?= $tauSess ?>/<?= $totSess ?> buổi)</span>
                </div>
                <div class="rounded-pill overflow-hidden" style="height:6px;background:var(--surface-container);">
                    <div style="width:<?= $progPct ?>%;height:100%;background:var(--primary);border-radius:999px;"></div>
                </div>
            </div>
        </div>


    </div>

    <!-- CỘT PHẢI: Tabs học viên + bài học -->
    <div class="col-12 col-lg-8">

        <!-- Tab nav -->
        <ul class="nav nav-pills mb-3 gap-2" id="classTab">
            <li class="nav-item">
                <button class="nav-link active fw-bold rounded-pill px-4"
                        style="background:var(--primary);color:white;border:none;font-size:0.875rem;"
                        onclick="showTab('students',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">group</span>
                    Học viên (<?= $totalStudents ?>)
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.875rem;"
                        onclick="showTab('lessons',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">menu_book</span>
                    Bài học (<?= count($lessons) ?>)
                </button>
            </li>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.875rem;"
                        onclick="showTab('materials',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">folder</span>
                    Tài liệu giảng dạy (<?= count($materials ?? []) ?>)
                </button>
            <li class="nav-item">
                <button class="nav-link fw-bold rounded-pill px-4"
                        style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.875rem;"
                        onclick="showTab('quizzes',this)">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">assignment</span>
                    Bài tập (<?= count($quizzes ?? []) ?>)
                </button>
            </li>
        </ul>

        <!-- Tab: Học viên -->
        <div id="tab-students" class="card-custom p-0 overflow-hidden border-0">
            <?php if (!empty($students)): ?>
            <div class="table-responsive">
                <table class="table mb-0 align-middle" style="border-collapse:collapse;">
                    <thead style="background:rgba(237,240,222,0.5);">
                        <tr>
                            <th class="px-4 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">#</th>
                            <th class="px-3 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">Học viên</th>
                            <th class="px-3 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">Liên hệ</th>
                            <th class="px-3 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">Ngày vào lớp</th>
                            <th class="px-3 py-3 fw-black text-uppercase" style="font-size:0.65rem;letter-spacing:0.1em;color:var(--outline);border-bottom:1px solid var(--outline-variant);">Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($students as $i => $s):
                        $colors = ['#16538E','#1698DC','#F49819','#20A4F3','#0d1c38'];
                        $bg     = $colors[crc32($s['full_name']??'') % count($colors)];
                        $init   = mb_strtoupper(mb_substr($s['full_name']??'U', 0, 1));
                        $es = $s['enrollment_status'] ?? 'active';
                        [$esBg,$esTxt] = match($es) {
                            'active'    => ['var(--secondary-container)','var(--on-secondary-container)'],
                            'cancelled' => ['var(--error-container)','#93000a'],
                            default     => ['var(--surface-container-high)','var(--outline)'],
                        };
                    ?>
                    <tr style="border-bottom:1px solid var(--surface-container-high);">
                        <td class="px-4 py-3 fw-bold" style="color:var(--outline);font-size:0.82rem;"><?= $i+1 ?></td>
                        <td class="px-3 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                     style="width:34px;height:34px;background:<?= $bg ?>;font-size:0.72rem;"><?= $init ?></div>
                                <div>
                                    <div class="fw-bold" style="font-size:0.875rem;"><?= e($s['full_name']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-3 py-3">
                            <div class="fw-medium" style="font-size:0.82rem;"><?= e($s['email'] ?? '') ?></div>
                            <?php if (!empty($s['phone'])): ?>
                            <div class="fw-medium" style="font-size:0.75rem;color:var(--outline);"><?= e($s['phone']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-3 py-3 fw-medium" style="font-size:0.82rem;color:var(--outline);">
                            <?= !empty($s['enrolled_at']) ? date('d/m/Y', strtotime($s['enrolled_at'])) : '—' ?>
                        </td>
                        <td class="px-3 py-3">
                            <span class="badge rounded-pill fw-bold"
                                  style="background:<?= $esBg ?>;color:<?= $esTxt ?>;font-size:0.65rem;padding:4px 10px;">
                                <?= $es === 'active' ? 'Đang học' : 'Đã hủy' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">group_off</span>
                <p class="fw-bold mb-0">Chưa có học viên nào trong lớp.</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Tab: Bài học -->
        <div id="tab-lessons" class="card-custom p-0 overflow-hidden border-0" style="display:none;">
            <?php if (!empty($lessons)): ?>
            <div class="d-flex flex-column">
            <?php foreach ($lessons as $i => $l):
                $lst = $l['status'] ?? 'upcoming';
                [$lsBg,$lsClr] = $statusStyle[$lst] ?? $statusStyle['upcoming'];//xác định màu nền và màu chữ cho trạng thái của bài học dựa trên bảng $statusStyle, nếu trạng thái không xác định thì mặc định là 'upcoming'
            ?>
            <div class="d-flex align-items-center gap-3 px-4 py-3"
                 style="border-bottom:1px solid var(--surface-container-high);">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-black text-white flex-shrink-0"
                     style="width:30px;height:30px;font-size:0.72rem;background:<?= $lst==='taught'?'var(--primary)':'var(--outline)' ?>;">
                    <?= $l['order_num'] ?? $i+1 ?>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold" style="font-size:0.875rem;"><?= e($l['title']) ?></div>
                    <?php if (!empty($l['lesson_date'])): ?>
                    <div class="fw-medium" style="font-size:0.75rem;color:var(--outline);">
                        <span class="material-symbols-outlined align-middle" style="font-size:0.8rem;">calendar_today</span>
                        <?= date('d/m/Y', strtotime($l['lesson_date'])) ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge rounded-pill fw-bold"
                          style="background:<?= $lsBg ?>;color:<?= $lsClr ?>;font-size:0.65rem;padding:4px 10px;">
                        <?= $statusLabel[$lst] ?? $lst ?>
                    </span>
                    <?php if ($lst !== 'taught'): ?>
                    <a href="<?= url('teacher/attendance/'.$class['id'].'?lesson_id='.$l['id']) ?>"
                       class="btn btn-sm rounded-pill fw-bold px-3"
                       style="background:var(--secondary-container);color:var(--on-secondary-container);border:none;font-size:0.72rem;">
                        Điểm danh
                    </a>
                    <?php endif; ?>
                    <a href="<?= url('teacher/lessons/edit/'.$l['id']) ?>"
                       class="btn btn-sm rounded-pill fw-bold px-3"
                       style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.72rem;">
                        Sửa
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
            </div>
            <div class="p-3 border-top text-center" style="background:var(--surface-container-low);">
                <a href="<?= url('teacher/lessons/create?class_id='.$class['id']) ?>"
                   class="btn rounded-pill fw-bold px-4 py-2 text-white"
                   style="background:var(--primary);border:none;">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">add</span>
                    Tạo bài học
                </a>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">menu_book</span>
                <p class="fw-bold mb-1">Chưa có bài học nào.</p>
                <a href="<?= url('teacher/lessons/create?class_id='.$class['id']) ?>"
                   class="btn rounded-pill fw-bold px-4 py-2 text-white mt-2"
                   style="background:var(--primary);border:none;">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">add</span>
                    Tạo bài học đầu tiên
                </a>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Tab: Tài liệu giảng dạy -->
        <div id="tab-materials" class="card-custom p-0 overflow-hidden border-0" style="display:none;">
            <?php if (!empty($materials)): ?>
            <div class="d-flex flex-column">
                <?php foreach ($materials as $mat):
                    $icon = "description"; $iconColor = "#E53935";
                    if (str_contains($mat['file_type'], 'pdf')) { $icon = 'picture_as_pdf'; $iconColor = '#d32f2f'; }
                    elseif (str_contains($mat['file_type'], 'word')) { $icon = 'description'; $iconColor = '#1976d2'; }
                    $sizeKB = round(($mat['file_size'] ?? 0) / 1024);
                ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3"
                     style="border-bottom:1px solid var(--surface-container-high);">
                    <span class="material-symbols-outlined" style="color:<?= $iconColor ?>;font-size:1.8rem;flex-shrink:0;"><?= $icon ?></span>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-bold text-truncate" style="font-size:0.875rem;"><?= e($mat['title']) ?></div>
                        <div class="text-outline" style="font-size:0.75rem;"><?= $sizeKB ?> KB</div>
                    </div>
                    <a href="<?= url($mat['file_path']) ?>" target="_blank"
                       class="btn btn-sm rounded-pill fw-bold px-3"
                       style="background:var(--primary-container);color:var(--on-primary-container);border:none;font-size:0.72rem;">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">download</span>
                        Tải xuống
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">folder_off</span>
                <p class="fw-bold mb-1">Chưa có tài liệu nào.</p>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Tab: Bài tập (Quizzes) -->
        <div id="tab-quizzes" class="card-custom p-0 overflow-hidden border-0" style="display:none;">
            <!-- Form Giao bài tập (Searchable Dropdown) -->
            <div class="p-4 border-bottom" style="background:var(--surface-container-low);">
                <h6 class="fw-bold mb-3"><span class="material-symbols-outlined align-middle me-1" style="font-size:1.1rem;">add_task</span> Giao bài tập cho lớp</h6>
                <form action="<?= url('teacher/classes/' . $class['id'] . '/quizzes/add') ?>" method="POST" class="row g-3 align-items-center">
                    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>">
                    <div class="col-12 col-md-8">
                        <div class="input-group mb-2">
                            <span class="input-group-text bg-white" style="border-right:none;border-color:var(--outline-variant);"><span class="material-symbols-outlined fs-6" style="color:var(--outline);">search</span></span>
                            <input type="text" id="quiz_search_input" class="form-control" style="border-left:none;border-color:var(--outline-variant);" placeholder="Nhập để tìm bài tập..." oninput="filterQuizOptions()">
                        </div>
                        <select name="quiz_id" id="searchable_quiz_select" class="form-select" required>
                            <option value="">-- Chọn bài tập cần giao --</option>
                            <?php 
                            $assignedQuizIds = array_column($quizzes ?? [], 'id');
                            foreach ($teacherQuizzes ?? [] as $tq): 
                                if (in_array($tq['id'], $assignedQuizIds)) continue;
                            ?>
                                <option value="<?= $tq['id'] ?>" data-search="<?= e(mb_strtolower($tq['title'])) ?>">
                                    <?= e($tq['title']) ?> (<?= $tq['question_count'] ?> câu hỏi)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <button type="submit" class="btn text-white fw-bold px-4 py-2 w-100" style="background:var(--primary);">
                            Giao bài tập
                        </button>
                    </div>
                </form>
            </div>

            <?php if (!empty($quizzes)): ?>
            <div class="d-flex flex-column">
                <?php foreach ($quizzes as $i => $q): ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3"
                     style="border-bottom:1px solid var(--surface-container-high);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-black text-white flex-shrink-0"
                         style="width:30px;height:30px;font-size:0.72rem;background:var(--primary);">
                        <?= $i + 1 ?>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="fw-bold text-truncate" style="font-size:0.875rem;"><?= e($q['title']) ?></div>
                        <div class="d-flex gap-3 flex-wrap" style="font-size:0.75rem;color:var(--outline);">
                            <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">question_mark</span> <?= $q['question_count'] ?> câu hỏi</span>
                            <?php if (!empty($q['due_date'])): ?>
                                <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">alarm</span> Hạn nộp: <?= date('d/m/Y H:i', strtotime($q['due_date'])) ?></span>
                            <?php endif; ?>
                            <span class="badge rounded-pill" style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:0.65rem;">
                                <?= ($q['is_active'] ?? 0) == 1 ? 'Đang mở' : 'Lưu nháp' ?>
                            </span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <a href="<?= url('teacher/quizzes/edit/' . $q['id']) ?>"
                           class="btn btn-sm rounded-pill fw-bold px-3"
                           style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.72rem;">
                            Sửa bài
                        </a>
                        <form action="<?= url('teacher/classes/' . $class['id'] . '/quizzes/remove') ?>" method="POST" class="m-0" onsubmit="return confirm('Bạn có chắc muốn gỡ bài tập này khỏi lớp không?')">
                            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>">
                            <input type="hidden" name="quiz_id" value="<?= $q['id'] ?>">
                            <button type="submit" class="btn btn-sm text-white rounded-pill fw-bold px-3" style="background:#c62828;border:none;font-size:0.72rem;">
                                Gỡ
                            </button>
                        </form>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">assignment</span>
                <p class="fw-bold mb-1">Chưa có bài tập nào được giao cho lớp.</p>
            </div>
            <?php endif; ?>
        </div>
        
    </div>
</div>

<script>
function showTab(tab, btn) {
    // Ẩn tất cả tab content
    document.querySelectorAll('[id^="tab-"]').forEach(el => el.style.display = 'none');
    // Bỏ active tất cả nav buttons
    document.querySelectorAll('#classTab .nav-link').forEach(b => {
        b.style.background = 'var(--surface-container-high)';
        b.style.color      = 'var(--on-surface)';
    });
    // Hiện tab được chọn
    document.getElementById('tab-' + tab).style.display = 'block';
    btn.style.background = 'var(--primary)';
    btn.style.color      = 'white';
}

const masterQuizzes = [];
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('searchable_quiz_select');
    if (select) {
        for (let i = 1; i < select.options.length; i++) {
            const opt = select.options[i];
            masterQuizzes.push({
                value: opt.value,
                text: opt.text,
                search: opt.getAttribute('data-search') || ''
            });
        }
    }
});

function filterQuizOptions() {
    const query = document.getElementById('quiz_search_input').value.toLowerCase().trim();
    const select = document.getElementById('searchable_quiz_select');
    
    // Xóa và khôi phục lựa chọn đầu
    select.innerHTML = '<option value="">-- Chọn bài tập cần giao --</option>';
    
    masterQuizzes.forEach(item => {
        if (item.search.includes(query) || item.text.toLowerCase().includes(query)) {
            const opt = document.createElement('option');
            opt.value = item.value;
            opt.text = item.text;
            select.appendChild(opt);
        }
    });
}
</script>