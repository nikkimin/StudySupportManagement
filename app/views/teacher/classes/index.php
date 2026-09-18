<?php
$classes = $classes ?? [];
$statusLabel = ['active'=>'Đang mở','inactive'=>'Tạm dừng','completed'=>'Kết thúc'];
$statusStyle = [
    'active'    => ['var(--secondary-container)','var(--on-secondary-container)'],//bảng ánh xạ để xác định màu nền và màu chữ cho các trạng thái lớp học
    'inactive'  => ['var(--tertiary-container)','var(--on-tertiary-container)'],
    'completed' => ['var(--surface-container-high)','var(--outline)'],
];
?>

<!-- Quick Filters & Search -->
<div class="card-custom p-0 overflow-hidden border-0 mb-4" style="background:var(--surface-container-lowest,#fff);">
    <div class="px-4 pt-3 pb-2 border-bottom d-flex flex-wrap gap-2 align-items-center">
        <?php
        $curStatus = $status ?? '';
        $quickOpts = [
            ''          => 'Tất cả lớp học',
            'active'    => 'Đang mở',
            'inactive'  => 'Tạm dừng',
            'completed' => 'Đã kết thúc',
        ];
        foreach ($quickOpts as $optKey => $optLbl):
            $isActive = ($optKey === '' && empty($curStatus)) || ($curStatus === $optKey);
            $targetUrl = ($optKey === '')
                ? url('teacher/classes?' . http_build_query(array_diff_key($_GET, ['status' => ''])))
                : url('teacher/classes?' . http_build_query(array_merge($_GET, ['status' => $optKey, 'page' => 1])));
        ?>
            <a href="<?= $targetUrl ?>" class="btn btn-sm rounded-pill px-3 py-1 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary' ?>" style="font-size:0.8rem;">
                <?= $optLbl ?>
            </a>
        <?php endforeach; ?>
    </div>

    <!-- Search Form -->
    <form method="GET" action="<?= url('teacher/classes') ?>" class="px-4 py-3 border-bottom m-0 bg-light-subtle d-flex flex-column flex-md-row gap-2 justify-content-between align-items-md-center">
        <?php if (!empty($status)): ?>
            <input type="hidden" name="status" value="<?= e($status) ?>">
        <?php endif; ?>
        <div class="position-relative flex-grow-1" style="max-width:500px;">
            <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3 text-muted" style="font-size:1.1rem;pointer-events:none;">search</span>
            <input type="text" name="search" class="form-control rounded-pill border-0 ps-5 pe-3 py-2" placeholder="Tìm kiếm tên lớp, khóa học..." value="<?= e($search ?? '') ?>" style="background:white;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
        </div>
        <div class="d-flex align-items-center gap-2">
            <?php if (!empty($search) || !empty($status)): ?>
                <a href="<?= url('teacher/classes') ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-semibold">Xóa lọc</a>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 py-2 fw-bold">Tìm kiếm</button>
            <span class="badge rounded-pill fw-bold px-3 py-2 ms-auto" style="background:var(--primary-container);color:var(--on-primary-container);font-size:0.85rem;">
                <?= $total ?? count($classes) ?> lớp
            </span>
        </div>
    </form>
</div>

<?php if (!empty($classes)): ?>
<div class="row g-4">
    <?php foreach ($classes as $c):
        $st = $c['status'] ?? 'active';
        [$stBg, $stColor] = $statusStyle[$st] ?? $statusStyle['active'];
        $max = (int)($c['max_students'] ?? 1);
        $cur = (int)($c['student_count'] ?? 0);
        $totSess = $c['total_sessions'] ?? 0;
        $tauSess = $c['taught_sessions'] ?? 0;
        $progPct = $totSess > 0 ? min(100, round($tauSess / $totSess * 100)) : 0;
        $classImg = class_image($c['image'] ?? null);
    ?>
    <div class="col-12 col-md-6 col-xl-4">
        <a href="<?= url('teacher/classes/' . $c['id']) ?>"
           class="text-decoration-none d-block h-100">
            <div class="card border-0 rounded-4 shadow-sm h-100 d-flex flex-column overflow-hidden"
                 style="background:var(--surface-container-lowest, #ffffff); border:1px solid rgba(195,201,176,.25)!important; transition:transform .2s ease, box-shadow .2s ease;"
                 onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 10px 28px rgba(26,52,100,0.12)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">

                <!-- Ảnh bìa lớp học -->
                <div class="position-relative overflow-hidden" style="height: 145px; background: var(--surface-container-high, #e2e8f0);">
                    <img src="<?= $classImg ?>" alt="<?= e($c['name']) ?>"
                         class="w-100 h-100 object-fit-cover"
                         style="display:block; transition:transform 0.3s ease;"
                         onmouseover="this.style.transform='scale(1.05)'"
                         onmouseout="this.style.transform='scale(1)'"
                         loading="lazy">
                    <div class="position-absolute top-0 start-0 end-0 bottom-0"
                         style="background: linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.45) 100%); pointer-events:none;"></div>
                    
                    <!-- Badge trạng thái -->
                    <span class="badge rounded-pill fw-bold position-absolute top-0 end-0 m-3 shadow-sm"
                          style="background:<?= $stBg ?>;color:<?= $stColor ?>;font-size:0.7rem;padding:5px 12px;backdrop-filter:blur(4px);">
                        <?= $statusLabel[$st] ?? $st ?>
                    </span>

                    <!-- Tên khóa học trên ảnh -->
                    <span class="badge rounded-pill fw-bold position-absolute bottom-0 start-0 m-3 text-white shadow-sm text-truncate"
                          style="background: rgba(0, 0, 0, 0.55); font-size: 0.72rem; padding: 4px 10px; backdrop-filter: blur(4px); max-width: 180px;"
                          title="<?= e($c['course_name'] ?? 'Khóa học') ?>">
                        <span class="material-symbols-outlined align-middle me-0.5" style="font-size:0.85rem;">school</span>
                        <?= e($c['course_name'] ?? 'Khóa học') ?>
                    </span>
                </div>

                <!-- Thân card -->
                <div class="p-4 d-flex flex-column flex-grow-1">
                    <!-- Tên lớp + khóa học -->
                    <h4 class="fw-black mb-1 text-truncate" style="font-size:1.1rem;color:var(--on-surface);" title="<?= e($c['name']) ?>">
                        <?= e($c['name']) ?>
                    </h4>
                    <p class="fw-medium mb-3 text-truncate d-flex align-items-center gap-1" style="font-size:0.82rem;color:var(--primary);" title="<?= e($c['course_name'] ?? '—') ?>">
                        <span class="material-symbols-outlined fs-6 flex-shrink-0">school</span>
                        <?= e($c['course_name'] ?? 'Chưa rõ khóa học') ?>
                    </p>

                    <!-- Info pills --> 
                    <div class="d-flex flex-wrap gap-2 mb-3"> 
                        <?php if (!empty($c['room'])): ?>
                        <span class="d-flex align-items-center gap-1 fw-medium px-2.5 py-1 rounded-pill"
                              style="font-size:0.76rem;background:var(--surface-container-high, #f1f5f9);color:var(--outline);">
                            <span class="material-symbols-outlined" style="font-size:0.88rem;">meeting_room</span>
                            <?= e($c['room']) ?>
                        </span>
                        <?php endif; ?>
                        <?php if (!empty($c['schedule'])): ?>
                        <span class="d-flex align-items-center gap-1 fw-medium px-2.5 py-1 rounded-pill"
                              style="font-size:0.76rem;background:var(--surface-container-high, #f1f5f9);color:var(--outline);">
                            <span class="material-symbols-outlined" style="font-size:0.88rem;">schedule</span>
                            <?= e($c['schedule']) ?>
                        </span>
                        <?php endif; ?>
                    </div>

                    <!-- Cảnh báo chưa cập nhật bài học -->
                    <?php if (!empty($c['missing_lesson_date'])): ?>
                    <div class="alert alert-danger p-2 mb-3 fw-bold d-flex align-items-center gap-1 shadow-none" style="font-size:0.75rem; border-radius: 8px;">
                        <span class="material-symbols-outlined" style="font-size:1rem;">warning</span>
                        Chưa cập nhật bài buổi <?= date('d/m/Y', strtotime($c['missing_lesson_date'])) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Stats row -->
                    <div class="d-flex gap-2 mb-3 mt-auto">
                        <div class="text-center flex-fill p-2 rounded-3"
                             style="background:var(--surface-container-low, #f8fafc); border: 1px solid var(--outline-variant, #e2e8f0);">
                            <div class="fw-black" style="font-size:1.15rem;color:var(--primary);"><?= $cur ?>/<?= $max ?></div>
                            <div class="fw-bold text-uppercase" style="font-size:0.6rem;letter-spacing:0.08em;color:var(--outline);">Sĩ số</div>
                        </div>
                        <div class="text-center flex-fill p-2 rounded-3"
                             style="background:var(--surface-container-low, #f8fafc); border: 1px solid var(--outline-variant, #e2e8f0);">
                            <div class="fw-black" style="font-size:1.15rem;color:var(--primary);"><?= $c['lesson_count'] ?? 0 ?></div>
                            <div class="fw-bold text-uppercase" style="font-size:0.6rem;letter-spacing:0.08em;color:var(--outline);">Bài học</div>
                        </div>
                    </div>

                    <!-- Thanh tiến độ bài học -->
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold" style="font-size:0.72rem;color:var(--outline);">Tiến độ đã dạy</span>
                            <span class="fw-bold" style="font-size:0.72rem;color:var(--primary);">
                                <?= $progPct ?>% (<?= $tauSess ?>/<?= $totSess ?> buổi)
                            </span>
                        </div>
                        <div class="rounded-pill overflow-hidden" style="height:6px;background:var(--surface-container, #e2e8f0);">
                            <div style="width:<?= $progPct ?>%;height:100%;background:var(--primary);border-radius:999px;transition:width .4s;"></div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<!-- Phân trang -->
<?php if (($totalPages ?? 1) > 1): ?>
<div class="mt-4 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
    <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
        Hiển thị <span class="fw-bold"><?= count($classes) ?></span> / <span class="fw-bold"><?= $total ?? count($classes) ?></span> lớp học
    </p>
    <nav>
        <ul class="pagination pagination-sm mb-0 gap-1 align-items-center">
            <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                   href="<?= url('teacher/classes?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                    <span class="material-symbols-outlined fs-6">chevron_left</span>
                </a>
            </li>
            <?php
            $totalP = $totalPages ?? 1;
            $curP   = $page ?? 1;
            $start  = max(1, $curP - 2);
            $end    = min($totalP, $curP + 2);
            if ($start > 1): ?>
                <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= url('teacher/classes?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a></li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
            <?php endif; ?>
            <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'text-white' : 'bg-white shadow-xs text-outline' ?>" style="width:32px;height:32px;<?= $p === $curP ? 'background-color:var(--primary);' : '' ?>" href="<?= url('teacher/classes?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                </li>
            <?php endfor; ?>
            <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item"><a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-white shadow-xs text-outline" style="width:32px;height:32px;" href="<?= url('teacher/classes?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a></li>
            <?php endif; ?>
            <li class="page-item <?= ($page ?? 1) >= $totalP ? 'disabled' : '' ?>">
                <a class="page-link rounded-circle border-0 text-outline bg-white shadow-xs d-flex align-items-center justify-content-center" style="width:32px;height:32px;"
                   href="<?= url('teacher/classes?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                    <span class="material-symbols-outlined fs-6">chevron_right</span>
                </a>
            </li>
        </ul>
    </nav>
</div>
<?php endif; ?>

<?php else: ?>
<div class="card-custom border-0 text-center py-5">
    <span class="material-symbols-outlined d-block mb-3" style="font-size:3.5rem;color:var(--outline-variant);">school</span>
    <h4 class="fw-black mb-2">Chưa có lớp học nào</h4>
    <p class="fw-medium mb-0" style="color:var(--outline);font-size:0.9rem;">
        Bạn chưa được phân công dạy lớp nào. Vui lòng liên hệ quản trị viên.
    </p>
</div>
<?php endif; ?>