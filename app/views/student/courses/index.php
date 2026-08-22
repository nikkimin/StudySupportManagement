<?php
/**
 * Student - Lớp học của tôi
 * @var array $myCourses
 */
$myCourses ??= [];
?>

<?php if (empty($myCourses)): ?>
<div class="rounded-4 text-center py-5" style="background:var(--surface-container-lowest);border:1px solid rgba(195,201,176,.2);">
    <span class="material-symbols-outlined d-block mb-3" style="font-size:4rem;color:var(--outline-variant);">school</span>
    <h5 class="fw-bold mb-2">Bạn chưa được xếp vào lớp nào</h5>
    <p class="fw-medium mb-0" style="color:var(--outline);">Vui lòng liên hệ trung tâm để được xếp lớp.</p>
</div>

<?php else: ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-black mb-0" style="font-size:2rem;letter-spacing:-0.03em;color:var(--primary);">Khóa học của tôi</h2>
    <span class="badge rounded-pill fw-bold px-4 py-2"
          style="background:var(--primary-container);color:var(--on-primary-container);font-size:0.85rem;">
        <?= count($myCourses) ?> khóa học
    </span>
</div>

<div class="row g-4">
    <?php foreach ($myCourses as $course): ?>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="rounded-4 h-100 d-flex flex-column overflow-hidden"
             style="background:var(--surface-container-lowest);border:1px solid rgba(195,201,176,.2);box-shadow:0 4px 20px rgba(25,29,18,.05);transition:transform .15s;"
             onmouseover="this.style.transform='translateY(-4px)'"
             onmouseout="this.style.transform=''">

            <!-- Card header Oceanic Blue / Cyan -->
            <div class="text-white text-center py-4 px-3 position-relative overflow-hidden"
                 style="background:linear-gradient(135deg,#16538E 0%,#1698DC 100%);">
                <!-- Vòng trang trí -->
                <div class="position-absolute rounded-circle"
                     style="width:120px;height:120px;background:rgba(255,255,255,.15);top:-30px;right:-30px;"></div>
                <div class="position-absolute rounded-circle"
                     style="width:80px;height:80px;background:rgba(255,255,255,.12);bottom:-20px;left:-10px;"></div>
                <span class="material-symbols-outlined d-block mb-2 position-relative"
                      style="font-size:2.8rem;opacity:.9;font-variation-settings:'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;">
                    school
                </span>
                <h5 class="fw-bolder mb-0 position-relative" style="font-size:1.05rem;letter-spacing:-.3px;">
                    <?= e($course['course_name']) ?>
                </h5>
            </div>

            <!-- Body -->
            <div class="p-4 flex-grow-1 d-flex flex-column">
                <!-- Status + lớp -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <?php
                    $duration = (int)($course['duration'] ?? 0);
                    $completed = (int)($course['completed_count'] ?? 0);
                    $isCompleted = ($duration > 0 && $completed >= $duration);
                    if ($isCompleted):
                    ?>
                    <span class="badge rounded-pill px-3 py-1 fw-bold"
                          style="font-size:.7rem;background:rgba(40,167,69,0.1);color:#2e7d32;">
                        <span class="material-symbols-outlined align-middle" style="font-size:.8rem;">check_circle</span>
                        Đã xong
                    </span>
                    <?php else: ?>
                    <span class="badge rounded-pill px-3 py-1 fw-bold"
                          style="font-size:.7rem;background:rgba(26,52,100,.1);color:var(--primary);">
                        <span class="material-symbols-outlined align-middle" style="font-size:.8rem;">check_circle</span>
                        Đang học
                    </span>
                    <?php endif; ?>
                    <span class="fw-bold" style="font-size:.8rem;color:var(--outline);">
                        <span class="material-symbols-outlined align-middle" style="font-size:.9rem;">layers</span>
                        <?= e($course['class_name']) ?>
                    </span>
                </div>

                <!-- Mô tả -->
                <?php if (!empty($course['description'])): ?>
                <p class="fw-medium mb-3" style="font-size:.85rem;color:var(--on-surface-variant);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    <?= e($course['description']) ?>
                </p>
                <?php endif; ?>

                <!-- Thông tin chi tiết -->
                <ul class="list-unstyled mb-0 mt-auto d-flex flex-column gap-2" style="font-size:.84rem;">
                    <li class="d-flex align-items-center gap-2" style="color:var(--on-surface-variant);">
                        <span class="material-symbols-outlined flex-shrink-0" style="font-size:1rem;color:var(--primary);">person</span>
                        GV: <strong><?= e($course['teacher_name']) ?></strong>
                    </li>
                    <li class="d-flex align-items-center gap-2" style="color:var(--on-surface-variant);">
                        <span class="material-symbols-outlined flex-shrink-0" style="font-size:1rem;color:var(--tertiary);">schedule</span>
                        Thời lượng: <strong><?= $duration ?> buổi</strong> (Đã học <?= $completed ?>/<?= $duration ?>)
                    </li>
                    <li class="d-flex align-items-center gap-2" style="color:var(--on-surface-variant);">
                        <span class="material-symbols-outlined flex-shrink-0" style="font-size:1rem;color:var(--secondary);">meeting_room</span>
                        P. <?= e($course['room']) ?> (<?= e($course['schedule']) ?>)
                    </li>
                </ul>
            </div>

            <!-- Footer nút -->
            <div class="px-4 pb-4">
                <a href="<?= url('student/courses/' . $course['class_id']) ?>"
                   class="btn w-100 rounded-pill fw-bold py-2 d-flex align-items-center justify-content-center gap-2 text-white"
                   style="background:var(--primary);box-shadow:0 4px 12px rgba(26,52,100,.2);">
                    Vào lớp học
                    <span class="material-symbols-outlined fs-6">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

