<?php
$classes = $classes ?? [];
$levelLabel = ['beginner'=>'Sơ cấp','intermediate'=>'Trung cấp','advanced'=>'Nâng cao'];//bảng ánh xạ để hiển thị nhãn cho các cấp độ khóa học
$statusLabel = ['active'=>'Đang mở','inactive'=>'Tạm dừng','completed'=>'Kết thúc'];
$statusStyle = [
    'active'    => ['var(--secondary-container)','var(--on-secondary-container)'],//bảng ánh xạ để xác định màu nền và màu chữ cho các trạng thái lớp học
    'inactive'  => ['var(--tertiary-container)','var(--on-tertiary-container)'],
    'completed' => ['var(--surface-container-high)','var(--outline)'],
];
?>

<div class="d-flex justify-content-between align-items-end mb-4 gap-3 flex-wrap">
    <div>
        <h2 class="fw-black mb-0" style="font-size:2rem;letter-spacing:-0.03em;color:var(--primary);">Lớp học của tôi</h2>
    </div>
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
        $cur = (int)($c['student_count'] ?? 0);
    ?>
    <div class="col-12 col-md-6 col-xl-4">
        <a href="<?= url('teacher/classes/' . $c['id']) ?>"
           class="text-decoration-none d-block h-100">
            <div class="card-custom h-100 border-0 d-flex flex-column"
                 style="transition:transform .2s,box-shadow .2s;"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 28px rgba(26,52,100,0.12)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">

                <!-- Header card -->
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center"
                         style="width:48px;height:48px;background:var(--primary-container);flex-shrink:0;">
                        <span class="material-symbols-outlined" style="color:var(--on-primary-container);font-size:1.3rem;">school</span>
                    </div>
                    <span class="badge rounded-pill fw-bold"
                          style="background:<?= $stBg ?>;color:<?= $stColor ?>;font-size:0.65rem;padding:4px 12px;">
                        <?= $statusLabel[$st] ?? $st ?>
                    </span>
                </div>

                <!-- Tên lớp + khóa học -->
                <h4 class="fw-black mb-1" style="font-size:1.05rem;color:var(--on-surface);"><?= e($c['name']) ?></h4>
                <p class="fw-medium mb-3" style="font-size:0.82rem;color:var(--on-surface-variant);">
                    <?= e($c['course_name'] ?? '—') ?>
                    <?php if (!empty($c['course_level'])): ?>
                    <span class="badge rounded-pill ms-1"
                          style="background:var(--surface-container);color:var(--outline);font-size:0.6rem;padding:2px 8px;font-weight:700;">
                        <?= $levelLabel[$c['course_level']] ?? '' ?>
                    </span>
                    <?php endif; ?>
                </p>

                <!-- Info pills --> 
                <div class="d-flex flex-wrap gap-2 mb-3"> 
                    <?php if (!empty($c['room'])): ?>
                    <span class="d-flex align-items-center gap-1 fw-medium"
                          style="font-size:0.78rem;color:var(--outline);">
                        <span class="material-symbols-outlined" style="font-size:0.9rem;">meeting_room</span>
                        <?= e($c['room']) ?>
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($c['schedule'])): ?>
                    <span class="d-flex align-items-center gap-1 fw-medium"
                          style="font-size:0.78rem;color:var(--outline);">
                        <span class="material-symbols-outlined" style="font-size:0.9rem;">schedule</span>
                        <?= e($c['schedule']) ?>
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Cảnh báo chưa cập nhật bài học -->
                <?php if (!empty($c['missing_lesson_date'])): ?>
                <div class="alert alert-danger p-2 mb-3 fw-bold d-flex align-items-center gap-1" style="font-size:0.75rem; border-radius: 8px;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">warning</span>
                    Cảnh báo: Chưa cập nhật bài học cho buổi ngày <?= date('d/m/Y', strtotime($c['missing_lesson_date'])) ?>
                </div>
                <?php endif; ?>

                <!-- Stats row -->
                <div class="d-flex gap-3 mb-3 mt-auto">
                    <div class="text-center flex-fill p-2 rounded-3"
                         style="background:var(--surface-container-low);">
                        <div class="fw-black" style="font-size:1.2rem;color:var(--primary);"><?= $cur ?>/<?= $max ?></div>
                        <div class="fw-bold text-uppercase" style="font-size:0.6rem;letter-spacing:0.08em;color:var(--outline);">Sĩ số</div>
                    </div>
                    <div class="text-center flex-fill p-2 rounded-3"
                         style="background:var(--surface-container-low);">
                        <div class="fw-black" style="font-size:1.2rem;color:var(--primary);"><?= $c['lesson_count'] ?? 0 ?></div>
                        <div class="fw-bold text-uppercase" style="font-size:0.6rem;letter-spacing:0.08em;color:var(--outline);">Bài học</div>
                    </div>
                </div>

                <!-- Thanh tiến độ bài học -->
                <?php
                $totSess = $c['total_sessions'] ?? 0;
                $tauSess = $c['taught_sessions'] ?? 0;
                $progPct = $totSess > 0 ? min(100, round($tauSess / $totSess * 100)) : 0;
                ?>
                <div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold" style="font-size:0.72rem;color:var(--outline);">Tiến độ buổi học đã dạy</span>
                        <span class="fw-bold" style="font-size:0.72rem;color:var(--primary);">
                            <?= $progPct ?>% (<?= $tauSess ?>/<?= $totSess ?> buổi)
                        </span>
                    </div>
                    <div class="rounded-pill overflow-hidden" style="height:5px;background:var(--surface-container);">
                        <div style="width:<?= $progPct ?>%;height:100%;background:var(--primary);border-radius:999px;transition:width .4s;"></div>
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