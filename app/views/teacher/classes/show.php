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
    <a href="<?= url('teacher/classes') ?>"
       class="btn p-2 rounded-circle border-0"
       style="background:var(--surface-container-high);" title="Quay lại">
        <span class="material-symbols-outlined fs-5">arrow_back</span> <!-- Nút quay lại danh sách lớp -->
    </a>
    <div>
        <h2 class="fw-black mb-0" style="font-size:1.8rem;letter-spacing:-0.02em;color:var(--primary);">
            <?= e($class['name']) ?>
        </h2>
        <p class="mb-0 fw-medium" style="font-size:0.9rem;color:var(--on-surface-variant);">
            <?= e($class['course_name'] ?? '—') ?>
            <?php if (!empty($class['course_level'])): ?>
            · <span class="fw-bold"><?= $levelLabel[$class['course_level']] ?? '' ?></span>
            <?php endif; ?>
        </p>
    </div>
</div>

<!-- Stats nhanh -->
<div class="row g-3 mb-4">
    <?php
    $quickStats = [
        ['groups',    $totalStudents,    'Học viên',         'var(--primary-container)',   'var(--on-primary-container)'],
        ['menu_book', count($lessons),   'Tổng buổi học',    'var(--secondary-container)', 'var(--on-secondary-container)'],
        ['check_circle', $taughtLessons, 'Buổi đã dạy',      'var(--tertiary-container)',  'var(--on-tertiary-container)'],
        ['schedule',  count($lessons)-$taughtLessons, 'Buổi còn lại', 'var(--surface-container-high)','var(--outline)'],
    ];
    foreach ($quickStats as [$icon,$val,$lbl,$bg,$clr]): //Hiển thị các chỉ số nhanh về lớp học như số lượng học viên, tổng buổi học, buổi đã dạy và buổi còn lại
    ?>
    <div class="col-6 col-md-3">
        <div class="card-custom border-0 text-center py-3 px-2">
            <div class="rounded-circle d-flex align-items-center justify-content-center mx-auto mb-2"
                 style="width:42px;height:42px;background:<?= $bg ?>;color:<?= $clr ?>;">
                <span class="material-symbols-outlined" style="font-size:1.1rem;"><?= $icon ?></span>
            </div>
            <div class="fw-black" style="font-size:1.6rem;line-height:1;color:var(--on-surface);"><?= $val ?></div>
            <div class="fw-bold text-uppercase mt-1" style="font-size:0.6rem;letter-spacing:0.08em;color:var(--outline);"><?= $lbl ?></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">

    <!-- CỘT TRÁI: Thông tin lớp -->
    <div class="col-12 col-lg-4">
        <div class="card-custom border-0 mb-4">
            <h6 class="fw-black text-uppercase mb-3" style="font-size:0.7rem;letter-spacing:0.1em;color:var(--outline);">
                Thông tin lớp
            </h6>
            <?php
            $infos = [
                ['meeting_room',   'Phòng học',  $class['room']     ?? 'Chưa xếp phòng'],
                ['calendar_month', 'Lịch học',   $class['schedule'] ?? 'Chưa có lịch'],
                ['person',         'Giáo viên',  $class['teacher_name'] ?? 'Chưa phân công'],
                ['group',          'Sĩ số tối đa', ($class['max_students']??0) . ' học viên'],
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

            <!-- Thanh sĩ số -->
            <?php
            $pct = ($class['max_students']??0)>0
                    ? min(100,round($totalStudents/($class['max_students']??1)*100)) : 0;
            ?>
            <div class="mt-3 pt-3" style="border-top:1px solid var(--surface-container-high);">
                <div class="d-flex justify-content-between mb-1">
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--outline);">Sĩ số hiện tại</span>
                    <span class="fw-bold" style="font-size:0.72rem;color:var(--primary);"><?= $totalStudents ?>/<?= $class['max_students']??0 ?></span>
                </div>
                <div class="rounded-pill overflow-hidden" style="height:6px;background:var(--surface-container);">
                    <div style="width:<?= $pct ?>%;height:100%;background:var(--primary);border-radius:999px;"></div>
                </div>
            </div>
        </div>

        <!-- Nút nhanh cho GV -->
        <div class="card-custom border-0">
            <h6 class="fw-black text-uppercase mb-3" style="font-size:0.7rem;letter-spacing:0.1em;color:var(--outline);">
                Thao tác nhanh
            </h6>
            <div class="d-flex flex-column gap-2">
                <?php
                $actions = [
                    ['teacher/lessons?class_id='.$class['id'], 'menu_book',  'Quản lý bài học',  'var(--primary-container)',   'var(--on-primary-container)'],
                    ['teacher/attendance/'.$class['id'],       'how_to_reg', 'Điểm danh',         'var(--secondary-container)', 'var(--on-secondary-container)'],
                ];
                foreach ($actions as [$path,$icon,$label,$hBg,$hClr]):
                ?>
                <a href="<?= url($path) ?>"
                   class="btn rounded-pill fw-bold d-flex align-items-center gap-2 px-4 py-2 border-0 text-start"
                   style="background:var(--surface-container-low);color:var(--on-surface);font-size:0.875rem;transition:all .15s;"
                   onmouseover="this.style.background='<?= $hBg ?>';this.style.color='<?= $hClr ?>'"
                   onmouseout="this.style.background='var(--surface-container-low)';this.style.color='var(--on-surface)'">
                    <span class="material-symbols-outlined" style="font-size:1rem;"><?= $icon ?></span>
                    <?= $label ?>
                </a>
                <?php endforeach; ?>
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
                            <div class="fw-medium" style="font-size:0.82rem;"><?= e($s['email']) ?></div>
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
</script>