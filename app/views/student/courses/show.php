<?php
$courseDetail = $courseDetail ?? [];
$lessons      = $lessons      ?? [];

$levelLabel = ['beginner'=>'Sơ cấp','intermediate'=>'Trung cấp','advanced'=>'Nâng cao'];
$level = $courseDetail['level'] ?? '';
?>

<!-- Header -->
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= url('student/courses') ?>"
       class="btn p-2 rounded-circle border-0"
       style="background:var(--surface-container-high);">
        <span class="material-symbols-outlined fs-5">arrow_back</span>
    </a>
    <div>
        <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:1.8rem;letter-spacing:-0.5px;">
            <?= e($courseDetail['class_name'] ?? 'Chi tiết lớp học') ?>
        </h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.9rem;">
            <?= e($courseDetail['course_name'] ?? '') ?>
            <?php if ($level): ?>
            · <span class="fw-bold" style="color:var(--primary);"><?= $levelLabel[$level] ?? $level ?></span>
            <?php endif; ?>
        </p>
    </div>
</div>

<div class="row g-4">

    <!-- CỘT TRÁI: Thông tin lớp -->
    <div class="col-12 col-lg-4">

        <!-- Giáo viên -->
        <div class="card-custom p-4 mb-4 text-center">
            <?php
            $tName = $courseDetail['teacher_name'] ?? 'Chưa phân công';
            $colors = ['#4CAF50','#2196F3','#FF9800','#9C27B0'];
            $bg = $colors[crc32($tName) % count($colors)];
            ?>
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder mx-auto mb-3"
                 style="width:64px;height:64px;background:<?= $bg ?>;font-size:1.4rem;">
                <?= mb_strtoupper(mb_substr($tName, 0, 1)) ?>
            </div>
            <h5 class="fw-bolder mb-1" style="font-size:1rem;"><?= e($tName) ?></h5>
            <p class="text-outline mb-3" style="font-size:0.82rem;">Giáo viên phụ trách</p>
            <?php if (!empty($courseDetail['teacher_email'])): ?>
            <a href="mailto:<?= e($courseDetail['teacher_email']) ?>"
               class="btn btn-sm fw-bold rounded-pill px-3 py-1"
               style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.8rem;">
                <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">mail</span>
                Liên hệ
            </a>
            <?php endif; ?>
        </div>

        <!-- Thông tin lớp -->
        <div class="card-custom p-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">Thông tin lớp</h6>
            <div class="d-flex flex-column gap-3">
                <?php
                $infos = [
                    ['meeting_room', 'Phòng học',  $courseDetail['room']     ?? '—'],
                    ['schedule',     'Lịch học',   $courseDetail['schedule'] ?? '—'],
                    ['calendar_today','Tham gia',  !empty($courseDetail['enrolled_at']) ? date('d/m/Y', strtotime($courseDetail['enrolled_at'])) : '—'],
                    ['group',        'Sĩ số',      ($courseDetail['max_students'] ?? 30) . ' học viên'],
                ];
                foreach ($infos as [$icon, $label, $value]):
                ?>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:34px;height:34px;background:var(--primary-container);">
                        <span class="material-symbols-outlined" style="font-size:0.95rem;color:var(--primary);"><?= $icon ?></span>
                    </div>
                    <div>
                        <p class="mb-0 text-outline fw-medium" style="font-size:0.72rem;"><?= $label ?></p>
                        <p class="mb-0 fw-bold" style="font-size:0.88rem;"><?= e($value) ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- CỘT PHẢI: Danh sách bài học -->
    <div class="col-12 col-lg-8">
        <div class="card-custom p-0 overflow-hidden">

            <!-- Header -->
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center"
                 style="background:rgba(242,245,227,0.4);border-color:var(--outline-variant)!important;">
                <div>
                    <h6 class="fw-bolder mb-0">
                        <span class="material-symbols-outlined align-middle me-1" style="color:var(--primary);font-size:1.1rem;">menu_book</span>
                        Bài học của lớp
                    </h6>
                    <p class="text-outline fw-medium mb-0" style="font-size:0.75rem;">
                        <?= count($lessons) ?> buổi học
                    </p>
                </div>
            </div>

            <?php if (!empty($lessons)): ?>
            <div class="d-flex flex-column">
                <?php
                $statusLabel = ['upcoming'=>'Sắp dạy','taught'=>'Đã dạy','cancelled'=>'Đã hủy'];
                $statusStyle = [
                    'upcoming'  => ['#1565C0','#E3F2FD'],
                    'taught'    => ['#2E7D32','#E8F5E9'],
                    'cancelled' => ['#C62828','#FFEBEE'],
                ];
                foreach ($lessons as $i => $l):
                    $st = $l['status'] ?? 'upcoming';
                    [$stColor, $stBg] = $statusStyle[$st] ?? ['#1565C0','#E3F2FD'];
                    $hasVideo = !empty($l['video_url']);
                    $hasMat   = !empty($l['material_count']);
                ?>
                <div class="d-flex align-items-center gap-3 px-4 py-3 hover-row"
                     style="border-bottom:1px solid var(--outline-variant);">

                    <!-- Số thứ tự -->
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bolder text-white flex-shrink-0"
                         style="width:32px;height:32px;font-size:0.75rem;background:<?= $st === 'taught' ? 'var(--primary)' : 'var(--outline)' ?>;">
                        <?= $l['order_num'] ?? $i+1 ?>
                    </div>

                    <!-- Nội dung -->
                    <div class="flex-grow-1 overflow-hidden">
                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                            <span class="fw-bold" style="font-size:0.9rem;"><?= e($l['title']) ?></span>
                            <span class="badge rounded-pill fw-bold"
                                  style="background:<?= $stBg ?>;color:<?= $stColor ?>;font-size:0.65rem;padding:3px 8px;">
                                <?= $statusLabel[$st] ?>
                            </span>
                        </div>
                        <div class="d-flex gap-3 flex-wrap" style="font-size:0.75rem;color:var(--outline);">
                            <?php if (!empty($l['lesson_date'])): ?>
                            <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">calendar_today</span> <?= date('d/m/Y', strtotime($l['lesson_date'])) ?></span>
                            <?php endif; ?>
                            <?php if ($hasVideo): ?>
                            <span style="color:var(--primary);"><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">smart_display</span> Video</span>
                            <?php endif; ?>
                            <?php if ($hasMat): ?>
                            <span style="color:var(--primary);"><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">attach_file</span> <?= $l['material_count'] ?> tài liệu</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Nút xem -->
                    <?php if ($st === 'taught' || $hasVideo || $hasMat): ?>
                    <a href="<?= url('student/lessons/' . $l['id']) ?>"
                       class="btn btn-sm fw-bold rounded-pill flex-shrink-0"
                       style="background:var(--primary);color:white;border:none;font-size:0.78rem;padding:6px 14px;">
                        <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">play_arrow</span>
                        Xem
                    </a>
                    <?php else: ?>
                    <span class="badge rounded-pill fw-medium flex-shrink-0"
                          style="background:var(--surface-container-high);color:var(--outline);font-size:0.72rem;padding:6px 12px;">
                        Chưa mở
                    </span>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>

            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined fs-1 d-block mb-2" style="color:var(--outline-variant);">menu_book</span>
                <p class="fw-bold mb-1">Chưa có bài học nào</p>
                <p class="text-outline mb-0" style="font-size:0.85rem;">Giáo viên chưa tạo bài học cho lớp này.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>