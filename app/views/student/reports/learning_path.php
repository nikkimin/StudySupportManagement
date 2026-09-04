<?php
/** @var array $pathData */
$pathData = $pathData ?? [];
$className = $pathData['class_name'] ?? 'Lớp học';
$courseName = $pathData['course_name'] ?? 'Khóa học';
$lessons = $pathData['lessons'] ?? [];
?>

<div class="card-custom p-4 mb-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
    <h5 class="fw-bolder mb-1 d-flex align-items-center gap-2">
        <span class="material-symbols-outlined text-primary-custom">route</span>
        Bản đồ học tập (Learning Path)
    </h5>
    <p class="text-outline mb-0 small">
        Lộ trình học tập của bạn tại lớp: <strong class="text-dark"><?= e($className) ?></strong> (Khóa học: <?= e($courseName) ?>)
    </p>
</div>

<div class="card-custom p-4 border-0 shadow-sm rounded-4" style="background: var(--surface-container-lowest);">
    <h6 class="fw-bold mb-4">Danh sách các bài giảng đã hoàn thành</h6>

    <?php if (!empty($lessons)): ?>
        <div class="timeline-container position-relative ps-4" style="border-left: 2px solid var(--outline-variant);">
            <?php foreach ($lessons as $index => $lesson): ?>
                <div class="timeline-item mb-4 position-relative">
                    <!-- Marker icon (Checkmark) -->
                    <div class="timeline-marker rounded-circle d-flex align-items-center justify-content-center bg-success text-white position-absolute" 
                         style="width: 24px; height: 24px; left: -37px; top: 0; box-shadow: 0 0 0 4px var(--surface-container-lowest);">
                        <span class="material-symbols-outlined" style="font-size: 0.9rem; font-weight: bold;">check</span>
                    </div>
                    
                    <div id="lesson-step-<?= $lesson['id'] ?>" class="timeline-content p-3 rounded-3 border clickable-row hover-elevate cursor-pointer" style="background: var(--surface-container-lowest); border-color: var(--outline-variant) !important; cursor: pointer;" onclick="window.location.href='<?= url('student/courses') ?>'">
                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                            <div>
                                <span class="badge bg-success text-white mb-2" style="font-size: 0.7rem;">Bài <?= $index + 1 ?> · Đã hoàn thành</span>
                                <h5 class="fw-bold mb-1 fs-6 text-dark"><?= e($lesson['title']) ?></h5>
                                <?php if (!empty($lesson['content'])): ?>
                                    <p class="text-outline mb-2 small"><?= e(mb_strimwidth(strip_tags(html_entity_decode(html_entity_decode($lesson['content'], ENT_QUOTES, 'UTF-8'), ENT_QUOTES, 'UTF-8')), 0, 150, '...')) ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="text-sm-end text-outline small">
                                <div class="d-flex align-items-center justify-content-sm-end gap-1 mb-1">
                                    <span class="material-symbols-outlined" style="font-size: 1rem;">calendar_month</span>
                                    <span><?= !empty($lesson['lesson_date']) ? date('d/m/Y', strtotime($lesson['lesson_date'])) : '—' ?></span>
                                </div>
                                <?php if (!empty($lesson['start_time']) && !empty($lesson['end_time'])): ?>
                                    <div class="d-flex align-items-center justify-content-sm-end gap-1 mb-1">
                                        <span class="material-symbols-outlined" style="font-size: 1rem;">schedule</span>
                                        <span><?= date('H:i', strtotime($lesson['start_time'])) ?> - <?= date('H:i', strtotime($lesson['end_time'])) ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($lesson['room'])): ?>
                                    <div class="d-flex align-items-center justify-content-sm-end gap-1">
                                        <span class="material-symbols-outlined" style="font-size: 1rem;">meeting_room</span>
                                        <span>Phòng: <?= e($lesson['room']) ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <span class="material-symbols-outlined text-outline d-block mb-2" style="font-size: 3rem;">route</span>
            <p class="text-outline mb-0">Chưa có bài học nào được hoàn thành hoặc lớp chưa bắt đầu dạy.</p>
        </div>
    <?php endif; ?>
</div>
