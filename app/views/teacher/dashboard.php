<?php
$classes = $classes ?? [];//đảm bảo biến $classes luôn tồn tại để tránh lỗi khi đếm hoặc lặp
$todayLessons = $todayLessons ?? [];
$pendingAssignments = $pendingAssignments ?? [];
?>

<!-- Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size:2.2rem;letter-spacing:-1px;">
            Xin chào, <?= e($currentUser['full_name'] ?? 'Giáo viên') ?>!
        </h2>
        <p class="text-on-surface-variant fw-medium mb-0">
            Hôm nay là <?= date('l, d/m/Y') ?>. Chúc bạn dạy học hiệu quả! 🌿
        </p>
    </div>
    <a href="<?= url('teacher/lessons/create') ?>"
       class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
       style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined fs-5">add_circle</span>Tạo bài học mới
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <?php
    $stats = [
        ['Lớp đang dạy',    count($classes),              'school',      '#1565C0', '#E3F2FD', url('teacher/classes')],
        ['Bài học đã tạo',  $totalLessons ?? 0,           'menu_book',   '#2E7D32', '#E8F5E9', url('teacher/lessons')],
        ['Bài tập đang mở', $openAssignments ?? 0,        'assignment',  '#E65100', '#FFF3E0', url('teacher/assignments')],
        ['Chờ chấm bài',    $pendingGrading ?? 0,         'rate_review', '#6A1B9A', '#F3E5F5', url('teacher/assignments')],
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
    <!-- Lịch dạy hôm nay -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">today</span>
                    Lịch dạy hôm nay
                </h5>
                <span class="badge rounded-pill fw-bold px-3 py-2" style="background:var(--surface-container-high);color:var(--on-surface-variant);font-size:0.75rem;">
                    <?= date('d/m/Y') ?>
                </span>
            </div>
            <?php if (!empty($todayLessons)): ?>
                <?php foreach ($todayLessons as $lesson): ?>
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 mb-3" style="background:var(--surface-container-low);">
                    <div class="rounded-2 d-flex flex-column align-items-center justify-content-center flex-shrink-0 text-white fw-bold"
                         style="width:48px;height:48px;background:var(--primary);font-size:0.7rem;line-height:1.2;">
                        <span style="font-size:0.85rem;"><?= date('H:i', strtotime($lesson['start_time'] ?? '00:00')) ?></span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder" style="font-size:0.9rem;"><?= e($lesson['class_name'] ?? 'Lớp học') ?></p>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.78rem;">
                            <?= e($lesson['room'] ?? 'Chưa có phòng') ?> · <?= e($lesson['lesson_title'] ?? 'Chưa có bài') ?>
                        </p>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-4">
                <span class="material-symbols-outlined d-block mb-2 text-outline-variant" style="font-size:2.5rem;">event_available</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có lịch dạy hôm nay</p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Bài tập chờ chấm -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">rate_review</span>
                    Bài tập chờ chấm
                </h5>
                <?php if (!empty($pendingAssignments)): ?>
                <span class="badge rounded-pill fw-bold px-3 py-2" style="background:#FFEBEE;color:#C62828;font-size:0.75rem;">
                    <?= count($pendingAssignments) ?> bài
                </span>
                <?php endif; ?>
            </div>
            <?php if (!empty($pendingAssignments)): ?>
                <?php foreach (array_slice($pendingAssignments, 0, 4) as $a): ?>
                <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2" style="background:var(--surface-container-low);">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:36px;height:36px;background:#FFEBEE;">
                        <span class="material-symbols-outlined" style="font-size:1rem;color:#C62828;">assignment_late</span>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-0 fw-bolder" style="font-size:0.88rem;"><?= e($a['title'] ?? 'Bài tập') ?></p>
                        <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= e($a['class_name'] ?? '') ?> · <?= $a['pending_count'] ?? 0 ?> bài chưa chấm</p>
                    </div>
                    <a href="<?= url('teacher/assignments/' . ($a['id'] ?? 0) . '/submissions') ?>"
                       class="btn btn-sm fw-bold rounded-pill px-3"
                       style="background:var(--primary);color:white;border:none;font-size:0.78rem;">
                        Chấm
                    </a>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="text-center py-4">
                <span class="material-symbols-outlined d-block mb-2 text-outline-variant" style="font-size:2.5rem;">task_alt</span>
                <p class="fw-medium text-outline mb-0" style="font-size:0.88rem;">Không có bài tập nào chờ chấm</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
