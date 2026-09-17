<?php
$classes = $classes ?? [];
$statusLabel = ['active'=>'Đang mở','inactive'=>'Tạm dừng','completed'=>'Kết thúc'];
$statusStyle = [
    'active'    => ['var(--secondary-container)','var(--on-secondary-container)'],//bảng ánh xạ để xác định màu nền và màu chữ cho các trạng thái lớp học
    'inactive'  => ['var(--tertiary-container)','var(--on-tertiary-container)'],
    'completed' => ['var(--surface-container-high)','var(--outline)'],
];
?>

<div class="d-flex justify-content-end align-items-center mb-4">
    <span class="badge rounded-pill fw-bold px-4 py-2"
          style="background:var(--primary-container);color:var(--on-primary-container);font-size:0.85rem;">
        <?= count($classes) ?> lớp
    </span>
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

                    <!-- Mã lớp trên ảnh -->
                    <span class="badge rounded-pill fw-bold position-absolute bottom-0 start-0 m-3 text-white shadow-sm"
                          style="background: rgba(0, 0, 0, 0.55); font-size: 0.72rem; padding: 4px 10px; backdrop-filter: blur(4px);">
                        <span class="material-symbols-outlined align-middle" style="font-size:0.8rem;">tag</span>
                        LV-<?= str_pad($c['id'], 4, '0', STR_PAD_LEFT) ?>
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

<?php else: ?>
<div class="card-custom border-0 text-center py-5">
    <span class="material-symbols-outlined d-block mb-3" style="font-size:3.5rem;color:var(--outline-variant);">school</span>
    <h4 class="fw-black mb-2">Chưa có lớp học nào</h4>
    <p class="fw-medium mb-0" style="color:var(--outline);font-size:0.9rem;">
        Bạn chưa được phân công dạy lớp nào. Vui lòng liên hệ quản trị viên.
    </p>
</div>
<?php endif; ?>