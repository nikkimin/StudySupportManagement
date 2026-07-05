<?php $classes ??= []; ?>
<!-- app/views/teacher/attendance/select.php — Chọn lớp để điểm danh -->
<div class="d-flex justify-content-between align-items-end mb-4">
    <div>
        <h2 class="fw-black mb-1" style="font-size:1.8rem;letter-spacing:-.02em;color:var(--primary);">Điểm danh</h2>
        <p class="mb-0 fw-medium" style="color:var(--on-surface-variant);">Chọn lớp học để bắt đầu điểm danh.</p>
    </div>
</div>

<?php if (!empty($classes)): ?>
<div class="row g-3">
    <?php foreach ($classes as $c):
        $cur = (int)($c['student_count'] ?? 0);
        $max = (int)($c['max_students'] ?? 1);
        $pct = $max > 0 ? min(100, round($cur/$max*100)) : 0;
    ?>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="<?= url('teacher/attendance/' . $c['id']) ?>" class="text-decoration-none d-block h-100">
            <div class="card-custom h-100 border-0 d-flex flex-column"
                 style="transition:transform .18s,box-shadow .18s;"
                 onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 24px rgba(26,52,100,0.12)'"
                 onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:44px;height:44px;background:var(--primary-container);">
                        <span class="material-symbols-outlined" style="color:var(--on-primary-container);font-size:1.2rem;">how_to_reg</span>
                    </div>
                    <div>
                        <h5 class="fw-black mb-0" style="font-size:.95rem;color:var(--on-surface);"><?= e($c['name']) ?></h5>
                        <p class="mb-0 fw-medium" style="font-size:.78rem;color:var(--outline);"><?= e($c['course_name'] ?? '—') ?></p>
                    </div>
                </div>
                <div class="d-flex gap-2 mb-3 flex-wrap" style="font-size:.75rem;color:var(--outline);">
                    <?php if (!empty($c['schedule'])): ?>
                    <span><span class="material-symbols-outlined align-middle" style="font-size:.85rem;">schedule</span> <?= e($c['schedule']) ?></span>
                    <?php endif; ?>
                    <?php if (!empty($c['room'])): ?>
                    <span><span class="material-symbols-outlined align-middle" style="font-size:.85rem;">meeting_room</span> <?= e($c['room']) ?></span>
                    <?php endif; ?>
                </div>
                <div class="mt-auto">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-bold" style="font-size:.72rem;color:var(--outline);">Sĩ số</span>
                        <span class="fw-bold" style="font-size:.72rem;color:var(--primary);"><?= $cur ?>/<?= $max ?></span>
                    </div>
                    <div class="rounded-pill overflow-hidden" style="height:4px;background:var(--surface-container);">
                        <div style="width:<?= $pct ?>%;height:100%;background:var(--primary);border-radius:999px;"></div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="card-custom border-0 text-center py-5">
    <span class="material-symbols-outlined d-block mb-3" style="font-size:3rem;color:var(--outline-variant);">school</span>
    <h4 class="fw-black mb-1">Chưa có lớp nào</h4>
    <p class="mb-0 fw-medium" style="color:var(--outline);">Bạn chưa được phân công dạy lớp nào.</p>
</div>
<?php endif; ?>