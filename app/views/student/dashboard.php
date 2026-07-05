<?php
$enrolledClasses = $enrolledClasses ?? [];
$upcomingEvents = $upcomingEvents ?? [];
$pendingQuizzes = $pendingQuizzes ?? 0;
$attendance = $attendance ?? 100;
$gpa = $gpa ?? '—';
?>

<style>
    .card-custom {
        background: var(--surface-container-lowest);
        border-radius: 10px;
        border: 1px solid rgba(195,201,176,.15);
        box-shadow: 0 4px 24px rgba(25,29,18,.05);
        padding: 24px;
    }
</style>

<!-- Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size:2.2rem;letter-spacing:-1px;">
            Xin chào, <?= e($currentUser['full_name'] ?? 'Học viên') ?>!
        </h2>
        <p class="text-on-surface-variant fw-medium mb-0">
            Hôm nay là <?= date('l, d/m/Y') ?>. Chúc bạn học tập hiệu quả! 🌿
        </p>
    </div>
    <a href="<?= url('student/courses') ?>"
       class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
       style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined fs-5">play_circle</span>Vào học ngay
    </a>
</div>

<!-- Stats Bento Row -->
<div class="row g-3 mb-5">
    <?php
    $stats = [
        ['Lớp đang học',      count($enrolledClasses),      'school',          '#1565C0', '#E3F2FD', url('student/courses')],
        ['Bài tập chưa làm',  $pendingQuizzes,              'pending_actions', '#E65100', '#FFF3E0', url('student/quizzes')],
        ['Chuyên cần',        $attendance . '%',            'verified',        '#2E7D32', '#E8F5E9', url('student/schedule')],
        ['Điểm TB tích lũy',  $gpa,                         'star',            '#715C00', '#FEF9E7', url('student/grades')],
    ];
    foreach ($stats as [$lbl, $val, $icon, $color, $bg, $href]): ?>
    <div class="col-6 col-md-3">
        <a href="<?= $href ?>" class="text-decoration-none">
        <div class="card-custom h-100 d-flex align-items-center gap-3" style="transition:transform .15s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:48px;height:48px;background:<?= $bg ?>;">
                <span class="material-symbols-outlined" style="color:<?= $color ?>;font-size:1.4rem;"><?= $icon ?></span>
            </div>
            <div>
                <p class="mb-0 fw-bolder" style="font-size:1.6rem;color:<?= $color ?>;line-height:1.2;"><?= $val ?></p>
                <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;"><?= $lbl ?></p>
            </div>
        </div>
        </a>
    </div>
    <?php endforeach; ?>
</div>

<div class="row g-4">
    <!-- Lịch học sắp tới -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">today</span>
                    Lịch học sắp tới (7 ngày)
                </h5>
                <a href="<?= url('student/schedule') ?>" class="badge rounded-pill fw-bold px-3 py-2 text-decoration-none" style="background:var(--surface-container-high);color:var(--on-surface-variant);font-size:0.75rem;">
                    Xem lịch biểu
                </a>
            </div>
            <?php if (!empty($upcomingEvents)): ?>
                <?php foreach ($upcomingEvents as $event): ?>
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 mb-3" style="background:var(--surface-container-low);">
                    <div class="rounded-2 d-flex flex-column align-items-center justify-content-center flex-shrink-0 text-white fw-bold"
                         style="width:48px;height:48px;background:var(--primary);font-size:0.7rem;line-height:1.2;">
                        <span style="font-size:0.85rem;"><?= e($event['time'] ?? '00:00') ?></span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;"><?= e($event['title'] ?? 'Lớp học') ?></p>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;">
                            <?= e($event['description'] ?? '') ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2 text-outline-variant" style="font-size:2.5rem;">event_available</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có lịch học sắp tới</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Lớp học của tôi -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">school</span>
                    Lớp học của tôi
                </h5>
                <span class="badge rounded-pill fw-bold px-3 py-2" style="background:var(--surface-container-high);color:var(--on-surface-variant);font-size:0.75rem;">
                    <?= count($enrolledClasses) ?> lớp đang học
                </span>
            </div>
            <?php if (!empty($enrolledClasses)): ?>
                <?php foreach ($enrolledClasses as $cls): ?>
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2" style="background:var(--surface-container-low);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:36px;height:36px;background:rgba(26,52,100,0.15);">
                        <span class="material-symbols-outlined" style="font-size:1.1rem;color:var(--primary);">class</span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder" style="font-size:0.88rem;"><?= e($cls['class_name'] ?? 'Lớp học') ?></p>
                        <p class="mb-0 text-outline" style="font-size:0.75rem;">
                            <?= e($cls['course_name'] ?? '') ?> · GV: <?= e($cls['teacher_name'] ?? 'Chưa phân công') ?>
                        </p>
                        <?php if (!empty($cls['schedule'])): ?>
                            <p class="mb-0 text-outline mt-1" style="font-size:0.7rem; color: var(--secondary);">
                                <span class="material-symbols-outlined align-middle" style="font-size:0.8rem;">schedule</span> Lịch: <?= e($cls['schedule']) ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    <a href="<?= url('student/courses/' . ($cls['class_id'] ?? 0)) ?>"
                       class="btn btn-sm fw-bold rounded-pill px-3"
                       style="background:var(--primary);color:white;border:none;font-size:0.78rem;">
                        Vào học
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined d-block mb-2 text-outline-variant" style="font-size:2.5rem;">school</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Bạn chưa đăng ký lớp học nào</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
