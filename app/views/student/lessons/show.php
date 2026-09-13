<?php
$lesson     = $lesson     ?? [];
$allLessons = $allLessons ?? [];
$materials  = $materials  ?? [];
$class      = $class      ?? [];

$embedSrc   = embedUrl($lesson['video_url'] ?? null);

$statusColor = [
    'upcoming'  => ['#1565C0', '#E3F2FD'],
    'taught'    => ['#2E7D32', '#E8F5E9'],
    'cancelled' => ['#C62828', '#FFEBEE'],
];
$statusLabel = ['upcoming' => 'Sắp dạy', 'taught' => 'Đã dạy', 'cancelled' => 'Đã hủy'];

// Tìm vị trí bài hiện tại trong danh sách
$currentIndex = 0;
foreach ($allLessons as $i => $l) {
    if ((int)$l['id'] === (int)$lesson['id']) { $currentIndex = $i; break; }
}
$prevLesson = $allLessons[$currentIndex - 1] ?? null;
$nextLesson = $allLessons[$currentIndex + 1] ?? null;

// File type icon
$fileIcons = [
    'application/pdf' => ['picture_as_pdf', '#E53935'],
    'audio/mpeg'      => ['audio_file',     '#1565C0'],
    'audio/mp3'       => ['audio_file',     '#1565C0'],
    'video/mp4'       => ['videocam',        '#6A1B9A'],
    'image/jpeg'      => ['image',           '#2E7D32'],
    'image/png'       => ['image',           '#2E7D32'],
    'default'         => ['description',     '#E65100'],
];
?>

<div class="row g-4">

    <!-- ═══ CỘT TRÁI: Nội dung bài học ═══ -->
    <div class="col-12 col-lg-8">

        <!-- Video Player -->
        <?php if ($embedSrc): ?>
        <div class="mb-4 rounded-4 overflow-hidden shadow-sm"
             style="background:#000;position:relative;padding-top:56.25%;">
            <iframe src="<?= e($embedSrc) ?>"
                    style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;"
                    allowfullscreen
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    loading="lazy">
            </iframe>
        </div>
        <?php elseif (!empty($lesson['video_url'])): ?>
        <!-- Link không phải YouTube/Drive → hiện nút mở tab mới -->
        <div class="mb-4 rounded-4 d-flex flex-column align-items-center justify-content-center gap-3 p-5"
             style="background:var(--surface-container-low);border:2px dashed var(--outline-variant);">
            <span class="material-symbols-outlined" style="font-size:3rem;color:var(--outline);">play_circle</span>
            <p class="fw-medium text-outline mb-0">Video không thể nhúng trực tiếp.</p>
            <a href="<?= e($lesson['video_url']) ?>" target="_blank" rel="noopener"
               class="btn fw-bold rounded-pill px-4 py-2 text-white"
               style="background:var(--primary);border:none;">
                <span class="material-symbols-outlined fs-6 align-middle me-1">open_in_new</span>
                Mở video
            </a>
        </div>
        <?php endif; ?>

        <!-- Tiêu đề + meta -->
        <div class="mb-4">
            <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-2">
                <h2 class="fw-bolder mb-0" style="font-size:1.5rem;letter-spacing:-0.5px;">
                    <?= e($lesson['title']) ?>
                </h2>
                <?php
                $st = $lesson['status'] ?? 'upcoming';
                [$stColor, $stBg] = $statusColor[$st] ?? ['#1565C0','#E3F2FD'];
                ?>
                <span class="badge rounded-pill fw-bold flex-shrink-0"
                      style="background:<?= $stBg ?>;color:<?= $stColor ?>;font-size:0.72rem;padding:5px 12px;">
                    <?= $statusLabel[$st] ?? $st ?>
                </span>
            </div>
            <div class="d-flex gap-3 flex-wrap" style="font-size:0.82rem;color:var(--outline);">
                <?php if (!empty($class['name'])): ?>
                <span class="d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined" style="font-size:0.95rem;">school</span>
                    <?= e($class['name']) ?>
                </span>
                <?php endif; ?>
                <?php if (!empty($lesson['lesson_date'])): ?>
                <span class="d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined" style="font-size:0.95rem;">calendar_today</span>
                    <?= date('d/m/Y', strtotime($lesson['lesson_date'])) ?>
                </span>
                <?php endif; ?>
                <span class="d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined" style="font-size:0.95rem;">format_list_numbered</span>
                    Buổi <?= $lesson['order_num'] ?? ($currentIndex + 1) ?>
                </span>
            </div>
        </div>

        <!-- Nội dung giáo án -->
        <?php if (!empty($lesson['content'])): ?>
        <div class="card-custom p-4 mb-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">subject</span>
                Nội dung buổi học
            </h6>
            <div class="fw-medium lh-lg" style="font-size:0.9rem;color:var(--on-surface);white-space:pre-wrap;"><?= e($lesson['content']) ?></div>
        </div>
        <?php endif; ?>

        <!-- Tài liệu đính kèm -->
        <?php if (!empty($materials)): ?>
        <div class="card-custom p-4 mb-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">attach_file</span>
                Tài liệu đính kèm
            </h6>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($materials as $mat):
                    $mime = $mat['file_type'] ?? 'default';
                    [$icon, $iconColor] = $fileIcons[$mime] ?? $fileIcons['default'];
                    $sizeKB = round(($mat['file_size'] ?? 0) / 1024);
                ?>
                <a href="<?= url($mat['file_path']) ?>" target="_blank" rel="noopener"
                   class="d-flex align-items-center gap-3 p-3 rounded-3 text-decoration-none"
                   style="background:var(--surface-container-low);border:1px solid var(--outline-variant);transition:all .15s;"
                   onmouseover="this.style.background='rgba(26,52,100,0.05)';this.style.borderColor='var(--primary)';"
                   onmouseout="this.style.background='var(--surface-container-low)';this.style.borderColor='var(--outline-variant)';">
                    <span class="material-symbols-outlined flex-shrink-0" style="color:<?= $iconColor ?>;font-size:1.6rem;"><?= $icon ?></span>
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="mb-0 fw-bold text-truncate" style="font-size:0.88rem;color:var(--on-surface);"><?= e($mat['title']) ?></p>
                        <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= $sizeKB ?> KB</p>
                    </div>
                    <span class="material-symbols-outlined flex-shrink-0" style="color:var(--primary);font-size:1.1rem;">download</span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- ═══ BÀI TẬP & BÀI KIỂM TRA CỦA BUỔI HỌC ═══ -->
        <div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <h6 class="fw-bolder text-primary-custom mb-1 d-flex align-items-center gap-2" style="font-size: 1rem;">
                        <span class="material-symbols-outlined fs-5">assignment</span>
                        Bài tập & Kiểm tra của buổi học
                    </h6>
                    <p class="text-outline mb-0" style="font-size: 0.8rem;">Hoàn thành các bài tập dưới đây để củng cố kiến thức và ghi nhận kết quả học tập.</p>
                </div>
                <?php if (!empty($quizzes)): ?>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 fw-bold small">
                        <?= count($quizzes) ?> bài tập
                    </span>
                <?php endif; ?>
            </div>

            <?php if (!empty($quizzes)): ?>
                <div class="d-flex flex-column gap-3">
                    <?php foreach ($quizzes as $i => $q): 
                        $hasSub = !empty($q['submission_id']);
                        $isOverdue = !empty($q['due_date']) && strtotime($q['due_date']) < time() && !$hasSub;
                        $skill = strtolower($q['skill_type'] ?? 'reading');
                        $skillIcon = match($skill) {
                            'listening' => ['headphones', '#1565C0', '#E3F2FD', 'Nghe'],
                            'writing'   => ['edit_note',   '#E65100', '#FFF3E0', 'Viết'],
                            default     => ['menu_book',   '#2E7D32', '#E8F5E9', 'Đọc'],
                        };
                    ?>
                    <div class="p-3 rounded-3 border d-flex align-items-center justify-content-between flex-wrap gap-3" 
                         style="background: var(--surface-container-low); border-color: var(--outline-variant) !important; transition: all 0.2s ease;">
                        
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 42px; height: 42px; background: <?= $skillIcon[2] ?>; color: <?= $skillIcon[1] ?>;">
                                <span class="material-symbols-outlined fs-5"><?= $skillIcon[0] ?></span>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <h6 class="fw-bold mb-0 text-dark" style="font-size: 0.92rem;"><?= e($q['title']) ?></h6>
                                    <span class="badge rounded-pill fw-bold" style="background: <?= $skillIcon[2] ?>; color: <?= $skillIcon[1] ?>; font-size: 0.65rem; padding: 3px 8px;">
                                        <?= $skillIcon[3] ?>
                                    </span>
                                    <?php if ($hasSub): ?>
                                        <span class="badge rounded-pill bg-success-subtle text-success fw-bold px-2 py-0_5" style="font-size: 0.65rem;">
                                            Hoàn thành · <?= number_format((float)$q['score'], 1) ?>/9.0
                                        </span>
                                    <?php elseif ($isOverdue): ?>
                                        <span class="badge rounded-pill bg-danger-subtle text-danger fw-bold px-2 py-0_5" style="font-size: 0.65rem;">Quá hạn nộp</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis fw-bold px-2 py-0_5" style="font-size: 0.65rem;">Chưa làm</span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex gap-3 flex-wrap text-outline" style="font-size: 0.75rem;">
                                    <span><span class="material-symbols-outlined align-middle" style="font-size: 0.85rem;">help_outline</span> <?= (int)($q['question_count'] ?? 0) ?> câu hỏi</span>
                                    <?php if (!empty($q['duration_minutes'])): ?>
                                        <span><span class="material-symbols-outlined align-middle" style="font-size: 0.85rem;">timer</span> <?= (int)$q['duration_minutes'] ?> phút</span>
                                    <?php endif; ?>
                                    <?php if (!empty($q['due_date'])): ?>
                                        <span><span class="material-symbols-outlined align-middle" style="font-size: 0.85rem;">event</span> Hạn: <?= date('d/m/Y H:i', strtotime($q['due_date'])) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                        <div class="flex-shrink-0">
                            <?php if ($hasSub): ?>
                                <a href="<?= url('student/quizzes/result/' . $q['id']) ?>" 
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1_5 fw-bold" style="font-size: 0.8rem;">
                                    <span class="material-symbols-outlined fs-6 align-middle me-1">visibility</span>
                                    Xem kết quả
                                </a>
                            <?php elseif ($isOverdue): ?>
                                <button class="btn btn-sm rounded-pill px-3 py-1_5 disabled" 
                                        style="background: var(--surface-container-high); color: var(--outline); font-size: 0.8rem;">
                                    Đã khóa
                                </button>
                            <?php else: ?>
                                <a href="<?= url('student/quizzes/' . $q['id']) ?>" 
                                   class="btn btn-sm btn-primary text-white rounded-pill px-4 py-1_5 fw-bold shadow-sm" style="font-size: 0.8rem;">
                                    <span class="material-symbols-outlined fs-6 align-middle me-1">edit</span>
                                    Làm bài ngay
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-4 rounded-3" style="background: var(--surface-container-low);">
                    <span class="material-symbols-outlined text-outline fs-2 mb-2 d-block">task_alt</span>
                    <p class="fw-semibold text-dark mb-1" style="font-size: 0.88rem;">Buổi học này chưa có bài tập bắt buộc</p>
                    <p class="text-outline mb-0 small">Hãy xem lại video bài giảng và tài liệu đính kèm để nắm vững kiến thức.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Điều hướng Prev / Next -->
        <div class="d-flex gap-3 justify-content-between mt-2">
            <?php if ($prevLesson): ?>
            <a href="<?= url('student/lessons/' . $prevLesson['id']) ?>"
               class="btn fw-bold rounded-pill px-4 py-2 d-flex align-items-center gap-2"
               style="background:var(--surface-container-high);color:var(--on-surface);border:none;max-width:48%;">
                <span class="material-symbols-outlined">arrow_back</span>
                <span class="text-truncate" style="font-size:0.85rem;"><?= e($prevLesson['title']) ?></span>
            </a>
            <?php else: ?>
            <div></div>
            <?php endif; ?>

            <?php if ($nextLesson): ?>
            <a href="<?= url('student/lessons/' . $nextLesson['id']) ?>"
               class="btn fw-bold rounded-pill px-4 py-2 d-flex align-items-center gap-2 ms-auto"
               style="background:var(--primary);color:white;border:none;max-width:48%;">
                <span class="text-truncate" style="font-size:0.85rem;"><?= e($nextLesson['title']) ?></span>
                <span class="material-symbols-outlined">arrow_forward</span>
            </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- ═══ CỘT PHẢI: Danh sách bài học ═══ -->
    <div class="col-12 col-lg-4">
        <div class="card-custom p-0 overflow-hidden" style="position:sticky;top:80px;">
            <div class="px-4 py-3 border-bottom" style="background:rgba(242,245,227,0.4);border-color:var(--outline-variant)!important;">
                <h6 class="fw-bolder mb-1" style="font-size:0.9rem;">
                    <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;color:var(--primary);">list</span>
                    Danh sách buổi học
                </h6>
                <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;">
                    <?= e($class['name'] ?? '') ?> · <?= count($allLessons) ?> buổi
                </p>
            </div>

            <div style="max-height:70vh;overflow-y:auto;">
                <?php foreach ($allLessons as $i => $l):
                    $isCurrent = (int)$l['id'] === (int)$lesson['id'];
                    $lst = $l['status'] ?? 'upcoming';
                    [$lColor] = $statusColor[$lst] ?? ['#1565C0'];
                ?>
                <a href="<?= url('student/lessons/' . $l['id']) ?>"
                   class="d-flex align-items-center gap-3 px-4 py-3 text-decoration-none"
                   style="border-bottom:1px solid var(--outline-variant);background:<?= $isCurrent ? 'rgba(26,52,100,0.06)' : 'transparent' ?>;transition:background .15s;"
                   onmouseover="if(!<?= $isCurrent ? 'true' : 'false' ?>) this.style.background='rgba(242,245,227,0.5)';"
                   onmouseout="if(!<?= $isCurrent ? 'true' : 'false' ?>) this.style.background='transparent';">

                    <!-- Số buổi -->
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bolder flex-shrink-0 text-white"
                         style="width:28px;height:28px;font-size:0.72rem;background:<?= $isCurrent ? 'var(--primary)' : ($lst === 'taught' ? '#2E7D32' : 'var(--outline)') ?>;">
                        <?= $l['order_num'] ?? $i+1 ?>
                    </div>

                    <div class="flex-grow-1 overflow-hidden">
                        <p class="mb-0 fw-bold text-truncate" style="font-size:0.85rem;color:<?= $isCurrent ? 'var(--primary)' : 'var(--on-surface)' ?>;">
                            <?= e($l['title']) ?>
                        </p>
                        <p class="mb-0 text-outline" style="font-size:0.72rem;">
                            <?= !empty($l['lesson_date']) ? date('d/m/Y', strtotime($l['lesson_date'])) : '—' ?>
                            <?php if (!empty($l['material_count'])): ?>
                            · <span style="color:var(--primary);"><?= $l['material_count'] ?> tài liệu</span>
                            <?php endif; ?>
                        </p>
                    </div>

                    <?php if ($isCurrent): ?>
                    <span class="material-symbols-outlined flex-shrink-0" style="color:var(--primary);font-size:1rem;">play_arrow</span>
                    <?php elseif (!empty($l['video_url'])): ?>
                    <span class="material-symbols-outlined flex-shrink-0 text-outline" style="font-size:1rem;">smart_display</span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>

                <?php if (empty($allLessons)): ?>
                <div class="text-center py-4">
                    <p class="text-outline fw-medium mb-0" style="font-size:0.85rem;">Chưa có buổi học nào.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>