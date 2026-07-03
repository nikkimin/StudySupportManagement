<?php
$classes      = $classes      ?? [];
$stats        = $stats        ?? [];
$courses      = $courses      ?? [];
$keyword      = $keyword      ?? '';
$filterStatus = $filterStatus ?? '';
$courseId     = $courseId     ?? 0;

$levelLabel = ['beginner'=>'Sơ cấp','intermediate'=>'Trung cấp','advanced'=>'Nâng cao'];
?>

<!-- Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size: 2.5rem; letter-spacing: -1px;">Quản lý Lớp học</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size: 1.1rem;">Quản lý lộ trình học tập và tổ chức lớp học chuyên sâu.</p>
    </div>
    <a href="<?= url('admin/classes/create') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2" style="background: linear-gradient(135deg, #1A3464, #1565C0); box-shadow: 0 4px 15px rgba(26,52,100,0.3);">
        <span class="material-symbols-outlined fs-5">add_circle</span> Thêm lớp học
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
<?php
$statItems = [
    ['Tổng lớp học',   $stats['total']??0,     'class',        'var(--primary-container)',   'var(--on-primary-container)',   'Tháng này', null],
    ['Đang hoạt động', $stats['active']??0,     'rocket_launch','var(--secondary-container)', 'var(--on-secondary-container)', null, ($stats['total']??0)>0 ? round((($stats['active']??0)/($stats['total']??1))*100).'%' : '0%'],
    ['Tạm dừng',       $stats['inactive']??0,   'pause_circle', 'var(--tertiary-container)',  'var(--on-tertiary-container)',  null, null],
    ['Đã kết thúc',    $stats['completed']??0,  'check_circle', 'var(--surface-container-high)','var(--outline)',              null, null],
];
foreach ($statItems as [$lbl,$val,$icon,$bg,$clr,$note,$pct]):
?>
<div class="col-6 col-xl-3">
    <div class="card-custom h-100 d-flex flex-column justify-content-between border-0"
         style="transition:transform .2s,box-shadow .2s;"
         onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(26,52,100,0.12)'"
         onmouseout="this.style.transform='';this.style.boxShadow=''">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:48px;height:48px;background:<?= $bg ?>;color:<?= $clr ?>;">
                <span class="material-symbols-outlined"><?= $icon ?></span>
            </div>
            <?php if ($note): ?>
            <span class="badge rounded-pill fw-bold" style="background:var(--surface-container-high);color:var(--outline);font-size:0.65rem;padding:4px 10px;"><?= $note ?></span>
            <?php elseif ($pct): ?>
            <span class="fw-bold" style="color:var(--secondary);font-size:0.82rem;"><?= $pct ?></span>
            <?php endif; ?>
        </div>
        <div>
            <div class="fw-black mb-1" style="font-size:2.2rem;line-height:1;color:var(--on-surface);"><?= $val ?></div>
            <div class="fw-bold text-uppercase" style="font-size:0.7rem;letter-spacing:0.08em;color:var(--outline);"><?= $lbl ?></div>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>

<!-- Filter -->
<form method="GET" action="<?= url('admin/classes') ?>" id="filterForm">
    <input type="hidden" name="status"    id="hStatus"   value="<?= e($filterStatus) ?>">
    <input type="hidden" name="course_id" id="hCourseId" value="<?= e($courseId) ?>">

    <div class="p-4 mb-4 rounded-4" style="background:var(--surface-container-low);">

        <!-- Search -->
        <div class="position-relative mb-3">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3"
                  style="color:var(--outline);font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" name="q" value="<?= e($keyword) ?>"
                   class="form-control rounded-pill border-0 fw-medium w-100"
                   style="background:white;padding:10px 16px 10px 44px;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);"
                   placeholder="Tìm tên lớp, giáo viên, khóa học...">
        </div>

        <!-- Row 2: Status pills + Course pills + Sort -->
        <div class="d-flex flex-wrap align-items-center gap-2 justify-content-between">

            <!-- Left: Status + Course pills -->
            <div class="d-flex flex-wrap align-items-center gap-2">
                <!-- Status pills -->
                <?php
                $statusOpts = ['' => 'Tất cả', 'active' => 'Đang mở', 'inactive' => 'Tạm dừng', 'completed' => 'Kết thúc'];
                foreach ($statusOpts as $val => $lbl):
                    $isActive = $filterStatus === $val;
                ?>
                <button type="button"
                        onclick="document.getElementById('hStatus').value='<?= $val ?>'; document.getElementById('filterForm').submit();"
                        class="btn rounded-pill fw-bold px-3 py-2"
                        style="font-size:0.8rem;
                               background:<?= $isActive ? 'var(--primary)' : 'white' ?>;
                               color:<?= $isActive ? 'white' : 'var(--on-surface-variant)' ?>;
                               border:1.5px solid <?= $isActive ? 'var(--primary)' : 'var(--outline-variant)' ?>;
                               transition:all .15s;">
                    <?= $lbl ?>
                </button>
                <?php endforeach; ?>

                <!-- Divider -->
                <div style="width:1px;height:24px;background:var(--outline-variant);margin:0 4px;"></div>

                <!-- Course pills (chỉ hiển thị nếu ít khóa, nếu nhiều dùng dropdown) -->
                <?php if (count($courses) <= 5): ?>
                    <button type="button"
                            onclick="document.getElementById('hCourseId').value=''; document.getElementById('filterForm').submit();"
                            class="btn rounded-pill fw-bold px-3 py-2"
                            style="font-size:0.8rem;
                                   background:<?= !$courseId ? 'var(--secondary)' : 'white' ?>;
                                   color:<?= !$courseId ? 'white' : 'var(--on-surface-variant)' ?>;
                                   border:1.5px solid <?= !$courseId ? 'var(--secondary)' : 'var(--outline-variant)' ?>;
                                   transition:all .15s;">
                        Tất cả khóa
                    </button>
                    <?php foreach ($courses as $co):
                        $isC = (int)$courseId === (int)$co['id'];
                    ?>
                    <button type="button"
                            onclick="document.getElementById('hCourseId').value='<?= $co['id'] ?>'; document.getElementById('filterForm').submit();"
                            class="btn rounded-pill fw-bold px-3 py-2"
                            style="font-size:0.8rem;
                                   background:<?= $isC ? 'var(--secondary)' : 'white' ?>;
                                   color:<?= $isC ? 'white' : 'var(--on-surface-variant)' ?>;
                                   border:1.5px solid <?= $isC ? 'var(--secondary)' : 'var(--outline-variant)' ?>;
                                   transition:all .15s;">
                        <?= e($co['name']) ?>
                    </button>
                    <?php endforeach; ?>
                <?php else: ?>
                <!-- Dropdown nếu nhiều khóa -->
                <select onchange="document.getElementById('hCourseId').value=this.value; document.getElementById('filterForm').submit();"
                        class="form-select rounded-pill border-0 fw-bold"
                        style="background:white;padding:8px 16px;width:auto;min-width:160px;font-size:0.8rem;color:var(--on-surface-variant);border:1.5px solid var(--outline-variant)!important;">
                    <option value="">Tất cả khóa học</option>
                    <?php foreach ($courses as $co): ?>
                    <option value="<?= $co['id'] ?>" <?= (int)$courseId===(int)$co['id']?'selected':'' ?>><?= e($co['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php endif; ?>
            </div>

            <!-- Right: Sort dropdown + Reset -->
            <div class="d-flex align-items-center gap-2">
                <?php if ($keyword || $filterStatus || $courseId): ?>
                <a href="<?= url('admin/classes') ?>"
                   class="btn rounded-pill fw-bold px-3 py-2"
                   style="background:var(--error-container);color:#93000a;border:none;font-size:0.8rem;">
                    <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">close</span>
                    Xóa lọc
                </a>
                <?php endif; ?>
                <div class="dropdown">
                    <button class="btn rounded-pill fw-bold dropdown-toggle px-3 py-2 d-flex align-items-center gap-1"
                            type="button" data-bs-toggle="dropdown"
                            style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.8rem;">
                        <span class="material-symbols-outlined" style="font-size:0.9rem;">sort</span>
                        <?php
                        $sortMap = ['newest'=>'Mới nhất','oldest'=>'Cũ nhất','name_asc'=>'Tên A–Z','name_desc'=>'Tên Z–A'];
                        echo $sortMap[$sort ?? 'newest'] ?? 'Mới nhất';
                        ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 p-2 mt-2" style="min-width:160px;">
                        <?php foreach ($sortMap as $val => $lbl): ?>
                        <li>
                            <a class="dropdown-item rounded-3 fw-bold py-2 px-3 mb-1 <?= ($sort??'newest')===$val ? 'active' : '' ?>"
                               href="<?= url('admin/classes?'.http_build_query(array_merge($_GET,['sort'=>$val]))) ?>"
                               style="font-size:0.85rem;<?= ($sort??'newest')===$val ? 'background:var(--primary-container);color:var(--on-primary-container);' : '' ?>">
                                <?= $lbl ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Table -->
<div class="card-custom p-0 overflow-hidden border-0 mb-5">
    <div class="table-responsive">
        <table class="table mb-0 align-middle" style="border-collapse:collapse;">
            <thead style="background: linear-gradient(135deg, #F0F3FC, #E8ECFA);">
                <tr>
                    <?php foreach (['ID','Lớp học & Khóa học','Giáo viên','Phòng / Lịch học','Sĩ số','Trạng thái',''] as $i => $th): ?>
                    <th class="py-4 fw-black text-uppercase <?= $i===5?'text-center':($i===6?'text-end':'') ?>"
                        style="padding-left:<?= $i===0||$i===6?'1.5rem':'0.875rem' ?>;padding-right:<?= $i===6?'1.5rem':'0.875rem' ?>;
                               font-size:0.65rem;letter-spacing:0.12em;color:var(--outline);
                               border-bottom:1px solid var(--outline-variant);white-space:nowrap;">
                        <?= $th ?>
                    </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($classes)): ?>
                <?php foreach ($classes as $c):
                    $st  = $c['status'] ?? 'active';
                    $max = (int)($c['max_students'] ?? 1);
                    $cur = (int)($c['student_count'] ?? 0);
                    $pct = $max > 0 ? min(100, round($cur/$max*100)) : 0;
                    $full= $pct >= 100;
                    [$stBg,$stColor,$stText] = match($st) {
                        'active'    => ['var(--secondary-container)','var(--on-secondary-container)','Active'],
                        'inactive'  => ['var(--tertiary-container)','var(--on-tertiary-container)','Paused'],
                        'completed' => ['var(--surface-container-high)','var(--outline)','Finished'],
                        default     => ['var(--surface-container-high)','var(--outline)',$st],
                    };
                    $tName  = $c['teacher_name'] ?? '';
                    $tWords = explode(' ', trim($tName));
                    $tInit  = $tName ? (count($tWords)>=2 ? mb_strtoupper(mb_substr($tWords[0],0,1).mb_substr(end($tWords),0,1)) : mb_strtoupper(mb_substr($tName,0,2))) : '?';
                    $tColors= ['#1A3464','#1565C0','#D4A800','#7B1FA2','#0277BD'];
                    $tBg    = $tName ? $tColors[crc32($tName)%count($tColors)] : '#aaa';
                ?>
                <tr style="border-bottom:1px solid var(--surface-container-high);transition:background .15s;"
                    onmouseover="this.style.background='rgba(240,243,252,0.5)'"
                    onmouseout="this.style.background=''">

                    <td class="py-4 fw-bold" style="padding-left:1.5rem;color:var(--outline);font-size:0.82rem;">
                        LV-<?= str_pad($c['id'],4,'0',STR_PAD_LEFT) ?>
                    </td>

                    <td class="px-3 py-4">
                        <a href="<?= url('admin/classes/'.$c['id']) ?>"
                           class="fw-bold d-block text-decoration-none mb-1"
                           style="color:var(--on-surface);font-size:0.9rem;transition:color .15s;"
                           onmouseover="this.style.color='var(--primary)'"
                           onmouseout="this.style.color='var(--on-surface)'">
                            <?= e($c['name']) ?>
                        </a>
                        <span class="fw-medium" style="font-size:0.78rem;color:var(--on-surface-variant);">
                            <?= e($c['course_name'] ?? '—') ?>
                            <?php if (!empty($c['course_level'])): ?>
                            <span class="badge rounded-pill ms-1 fw-bold"
                                  style="background:var(--surface-container);color:var(--on-surface-variant);font-size:0.6rem;padding:2px 8px;">
                                <?= $levelLabel[$c['course_level']] ?? $c['course_level'] ?>
                            </span>
                            <?php endif; ?>
                        </span>
                    </td>

                    <td class="px-3 py-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bold flex-shrink-0"
                                 style="width:32px;height:32px;background:<?= $tBg ?>;font-size:0.68rem;"><?= $tInit ?></div>
                            <span class="fw-semibold" style="font-size:0.875rem;color:var(--on-surface);">
                                <?= $tName ? e($tName) : '<span style="color:var(--outline);font-size:0.82rem;">Chưa phân công</span>' ?>
                            </span>
                        </div>
                    </td>

                    <td class="px-3 py-4">
                        <p class="mb-0 fw-medium" style="font-size:0.875rem;"><?= $c['room'] ? e($c['room']) : '<span style="color:var(--outline)">—</span>' ?></p>
                        <?php if (!empty($c['schedule'])): ?>
                        <p class="mb-0" style="font-size:0.75rem;color:var(--outline);"><?= e($c['schedule']) ?></p>
                        <?php endif; ?>
                    </td>

                    <td class="px-3 py-4" style="min-width:130px;">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold" style="font-size:0.78rem;"><?= $cur ?>/<?= $max ?></span>
                            <span class="fw-bold" style="font-size:0.78rem;color:<?= $full?'var(--error)':'var(--primary)' ?>;"><?= $full?'Full':$pct.'%' ?></span>
                        </div>
                        <div class="rounded-pill overflow-hidden" style="height:5px;background:var(--surface-container);">
                            <div style="width:<?= $pct ?>%;height:100%;background:<?= $full?'var(--error)':'var(--primary)' ?>;border-radius:999px;transition:width .4s;"></div>
                        </div>
                    </td>

                    <td class="px-3 py-4 text-center">
                        <span class="badge rounded-pill fw-bold text-uppercase"
                              style="background:<?= $stBg ?>;color:<?= $stColor ?>;font-size:0.65rem;padding:5px 12px;letter-spacing:0.06em;">
                            <?= $stText ?>
                        </span>
                    </td>

                    <td class="py-4 text-end" style="padding-right:1.5rem;">
                        <div class="d-flex justify-content-end gap-1">
                            <a href="<?= url('admin/classes/'.$c['id']) ?>"
                               class="rounded-circle d-flex align-items-center justify-content-center border-0 text-decoration-none"
                               style="width:34px;height:34px;background:transparent;color:var(--outline);transition:all .15s;cursor:pointer;"
                               onmouseover="this.style.background='var(--primary-container)';this.style.color='var(--on-primary-container)'"
                               onmouseout="this.style.background='transparent';this.style.color='var(--outline)'"
                               title="Chi tiết">
                                <span class="material-symbols-outlined" style="font-size:1.05rem;">visibility</span>
                            </a>
                            <a href="<?= url('admin/classes/edit/'.$c['id']) ?>"
                               class="rounded-circle d-flex align-items-center justify-content-center border-0 text-decoration-none"
                               style="width:34px;height:34px;background:transparent;color:var(--outline);transition:all .15s;"
                               onmouseover="this.style.background='var(--primary-container)';this.style.color='var(--on-primary-container)'"
                               onmouseout="this.style.background='transparent';this.style.color='var(--outline)'"
                               title="Sửa">
                                <span class="material-symbols-outlined" style="font-size:1.05rem;">edit_note</span>
                            </a>
                            <?php if ($cur === 0): ?>
                            <form action="<?= url('admin/classes/delete/'.$c['id']) ?>" method="POST"
                                  class="d-inline form-del" data-name="<?= e($c['name']) ?>">
                                <button type="submit"
                                        class="rounded-circle d-flex align-items-center justify-content-center border-0"
                                        style="width:34px;height:34px;background:transparent;color:var(--outline);transition:all .15s;cursor:pointer;"
                                        onmouseover="this.style.background='var(--error-container)';this.style.color='#93000a'"
                                        onmouseout="this.style.background='transparent';this.style.color='var(--outline)'"
                                        title="Xóa">
                                    <span class="material-symbols-outlined" style="font-size:1.05rem;">delete_sweep</span>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <span class="material-symbols-outlined d-block mb-2" style="font-size:3rem;color:var(--outline-variant);">class</span>
                        <p class="fw-bold mb-1">Chưa có lớp học nào</p>
                        <p class="fw-medium mb-3" style="font-size:0.875rem;color:var(--outline);">
                            <?= ($keyword||$filterStatus) ? 'Không tìm thấy kết quả phù hợp.' : 'Bắt đầu bằng cách tạo lớp học đầu tiên.' ?>
                        </p>
                        <?php if (!$keyword && !$filterStatus): ?>
                        <a href="<?= url('admin/classes/create') ?>"
                           class="btn rounded-pill fw-bold px-4 py-2 text-white"
                           style="background:var(--primary);border:none;">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">add</span>Tạo lớp học
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="px-4 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2"
         style="border-top:1px solid var(--surface-container-high);background:var(--surface-container-low);">
        <p class="mb-0 fw-bold" style="font-size:0.75rem;color:var(--outline);">
            Hiển thị <strong><?= count($classes ?? []) ?></strong> / <strong><?= $total ?? 0 ?></strong> lớp học
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>

                <!-- Pages -->
                <?php
                $totalP = $totalPages ?? 1;
                $curP   = $page ?? 1;
                $start  = max(1, $curP - 2);
                $end    = min($totalP, $curP + 2);
                if ($start > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a>
                </li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a>
                </li>
                <?php endif; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/classes?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php else: ?>
        <a href="<?= url('admin/classes/create') ?>"
           class="btn btn-sm rounded-pill fw-bold d-inline-flex align-items-center gap-1"
           style="background:var(--primary-container);color:var(--on-primary-container);border:none;font-size:0.78rem;">
            <span class="material-symbols-outlined" style="font-size:0.9rem;">add</span>Thêm lớp mới
        </a>
        <?php endif; ?>
    </div>
</div>


<!-- Bento Bottom -->
<div class="row g-4">
    <div class="col-12 col-md-8">
        <div class="rounded-4 overflow-hidden position-relative p-5"
             style="background: linear-gradient(135deg, #0d1c38 0%, #1A3464 55%, #1e3a6e 100%); min-height:210px;">
            <div class="position-absolute rounded-circle"
                 style="width:280px;height:280px;background:rgba(245,200,0,0.08);filter:blur(50px);top:-80px;right:-40px;"></div>
            <div class="position-absolute rounded-circle"
                 style="width:200px;height:200px;background:rgba(255,255,255,0.04);filter:blur(40px);bottom:-60px;left:-30px;"></div>
            <div class="position-relative" style="z-index:1;">
                <span class="badge rounded-pill fw-bold mb-3 d-inline-block"
                      style="background:rgba(255,255,255,0.2);color:white;font-size:0.65rem;padding:5px 12px;letter-spacing:0.1em;">
                    THỐNG KÊ ĐÀO TẠO
                </span>
                <h3 class="fw-black text-white mb-2" style="font-size:1.5rem;max-width:440px;line-height:1.3;">
                    Tổng cộng <span style="color:#F5C800;"><?= $stats['total']??0 ?> lớp học</span>
                    đang được vận hành tại trung tâm.
                </h3>
                <p class="fw-medium mb-4" style="color:rgba(255,255,255,0.75);font-size:0.875rem;">
                    <?= $stats['active']??0 ?> đang mở &nbsp;·&nbsp;
                    <?= $stats['inactive']??0 ?> tạm dừng &nbsp;·&nbsp;
                    <?= $stats['completed']??0 ?> đã kết thúc
                </p>
                <a href="<?= url('admin/reports') ?>"
                   class="btn rounded-pill fw-bold px-4 py-2 d-inline-flex align-items-center gap-2"
                   style="background: linear-gradient(135deg,#F5C800,#D4A800); color:#0d1c38; border:none; font-size:0.875rem; box-shadow: 0 4px 12px rgba(245,200,0,0.3);">
                    Xem báo cáo chi tiết
                    <span class="material-symbols-outlined" style="font-size:1rem;">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card-custom h-100 border-0">
            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="rounded-circle d-flex align-items-center justify-content-center"
                     style="width:42px;height:42px;background: linear-gradient(135deg,#F5C800,#D4A800);color:#0d1c38;box-shadow:0 2px 8px rgba(245,200,0,0.3);">
                    <span class="material-symbols-outlined">bolt</span>
                </div>
                <h4 class="fw-black mb-0" style="font-size:1rem;">Thao tác nhanh</h4>
            </div>
            <?php
            $quickLinks = [
                ['admin/classes/create',  'add_circle',  'Tạo lớp học mới',    'var(--primary-container)',   'var(--on-primary-container)'],
                ['admin/enrollments',      'person_add',  'Ghi danh học viên',  'var(--secondary-container)', 'var(--on-secondary-container)'],
                ['admin/courses',          'menu_book',   'Quản lý khóa học',   'var(--surface-container-high)','var(--on-surface)'],
            ];
            ?>
            <div class="d-flex flex-column gap-2">
            <?php foreach ($quickLinks as [$path,$icon,$label,$hoverBg,$hoverClr]): ?>
                <a href="<?= url($path) ?>"
                   class="btn rounded-pill fw-bold d-flex align-items-center gap-3 text-start px-4 py-3 border-0"
                   style="background:var(--surface-container-low);color:var(--on-surface);font-size:0.875rem;transition:all .15s;"
                   onmouseover="this.style.background='<?= $hoverBg ?>';this.style.color='<?= $hoverClr ?>'"
                   onmouseout="this.style.background='var(--surface-container-low)';this.style.color='var(--on-surface)'">
                    <span class="material-symbols-outlined"><?= $icon ?></span><?= $label ?>
                </a>
            <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.form-del').forEach(f => {
    f.addEventListener('submit', e => {
        e.preventDefault();
        if (confirm('Xóa lớp "' + f.dataset.name + '"?\nHành động này không thể hoàn tác.')) f.submit();
    });
});
</script>