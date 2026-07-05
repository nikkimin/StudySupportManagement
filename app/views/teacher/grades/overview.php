<?php
/**
 * Teacher - Sổ điểm tổng quan (Danh sách các lớp)
 * @var array $classes
 */
$classes = $classes ?? [];
?>

<!-- Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
    <div>
        <h2 class="fw-bolder mb-1" style="font-size:1.8rem;letter-spacing:-.5px;">
            <span class="material-symbols-outlined fs-3 text-primary-custom align-middle me-2">grade</span>
            Sổ điểm các lớp
        </h2>
        <p class="text-outline mb-0">Chọn một lớp học để xem báo cáo điểm chi tiết, xếp hạng và tình hình học tập.</p>
    </div>
</div>

<?php if (empty($classes)): ?>
<div class="card-custom text-center py-5">
    <span class="material-symbols-outlined mb-3" style="font-size:3.5rem;color:var(--outline-variant);">school</span>
    <p class="fw-bold mb-1">Bạn chưa phụ trách lớp nào</p>
    <p class="text-outline mb-0">Danh sách các lớp học sẽ hiển thị tại đây.</p>
</div>
<?php else: ?>

<div class="row g-4">
    <?php foreach ($classes as $c): 
        $passRate = $c['pass_rate'];
        $classAvg = $c['class_avg'];
        $gradedCount = $c['graded_count'];
        $studentCount = $c['student_count'];
        
        // Cảnh báo nếu tỷ lệ đạt thấp dưới 50% hoặc điểm trung bình dưới 5.0
        $isWarning = ($gradedCount > 0 && ($passRate < 50 || $classAvg < 5.0));
    ?>
    <div class="col-12 col-md-6 col-lg-4">
        <a href="<?= url('teacher/grades/' . $c['class_id']) ?>" class="text-decoration-none">
            <div class="card-custom h-100 position-relative overflow-hidden" style="transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 24px rgba(26,52,100,0.1)';" onmouseout="this.style.transform='';this.style.boxShadow='';">
                
                <?php if ($isWarning): ?>
                <div class="position-absolute top-0 end-0 p-3">
                    <span class="material-symbols-outlined" style="color:var(--error);font-size:1.5rem;" title="Cần chú ý">warning</span>
                </div>
                <?php endif; ?>

                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:48px;height:48px;background:var(--primary-container);">
                        <span class="material-symbols-outlined" style="color:var(--on-primary-container);">school</span>
                    </div>
                    <div>
                        <h5 class="fw-bolder mb-1" style="color:var(--on-surface);"><?= e($c['class_name']) ?></h5>
                        <p class="fw-medium text-outline mb-0" style="font-size:0.8rem;">
                            <?= e($c['course_name']) ?>
                        </p>
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-2 rounded-3" style="background:var(--surface-container-lowest);border:1px solid rgba(195,201,176,0.3);">
                            <div class="text-outline fw-bolder text-uppercase mb-1" style="font-size:0.65rem;letter-spacing:0.5px;">Điểm trung bình</div>
                            <div class="fw-bolder" style="font-size:1.2rem;color:<?= $isWarning ? 'var(--error)' : 'var(--primary)' ?>;">
                                <?= number_format($classAvg, 1) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded-3" style="background:var(--surface-container-lowest);border:1px solid rgba(195,201,176,0.3);">
                            <div class="text-outline fw-bolder text-uppercase mb-1" style="font-size:0.65rem;letter-spacing:0.5px;">Tỷ lệ đạt (>= 5.0)</div>
                            <div class="fw-bolder" style="font-size:1.2rem;color:<?= $passRate >= 50 ? 'var(--secondary)' : 'var(--error)' ?>;">
                                <?= $passRate ?>%
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-3 border-top" style="border-color:rgba(195,201,176,0.3)!important;">
                    <div class="fw-medium text-outline" style="font-size:0.8rem;">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:1.1rem;">group</span>
                        Sĩ số: <strong><?= $studentCount ?></strong>/<?= $c['max_students'] ?>
                    </div>
                    <div class="fw-medium" style="font-size:0.8rem;color:var(--primary);">
                        Xem chi tiết <span class="material-symbols-outlined align-middle" style="font-size:1.1rem;">arrow_right_alt</span>
                    </div>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<?php endif; ?>
