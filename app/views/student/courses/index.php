<?php
/**
 * Student - Danh sách lớp học của tôi (Card View)
 * @var array $myCourses
 */
$myCourses ??= [];
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h3 class="fw-black mb-1" style="color:var(--on-surface, #1e293b); letter-spacing:-0.5px;">
            Lớp học của tôi
        </h3>
        <p class="text-muted mb-0" style="font-size:0.88rem;">
            Theo dõi tiến độ, bài học và lịch học của các lớp bạn đang tham gia
        </p>
    </div>
    <div>
        <span class="badge rounded-pill fw-bold px-3 py-2 shadow-sm"
              style="background:var(--primary-container, #dbeafe); color:var(--on-primary-container, #1e40af); font-size:0.85rem;">
            <?= count($myCourses) ?> lớp đang tham gia
        </span>
    </div>
</div>

<?php if (empty($myCourses)): ?>
<div class="rounded-4 text-center py-5 shadow-sm p-4" style="background:var(--surface-container-lowest, #ffffff); border:1px solid rgba(195,201,176,.25);">
    <div class="rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3" style="background:var(--surface-container-high, #f1f5f9); color:var(--outline, #64748b);">
        <span class="material-symbols-outlined" style="font-size:3.5rem;">school</span>
    </div>
    <h5 class="fw-bold mb-2" style="color:var(--on-surface, #1e293b);">Bạn chưa được xếp vào lớp nào</h5>
    <p class="fw-medium mb-0 text-muted" style="font-size:0.9rem;">Vui lòng liên hệ trung tâm hoặc đợi xếp lớp để bắt đầu học tập.</p>
</div>

<?php else: ?>
<div class="row g-4">
    <?php foreach ($myCourses as $course):
        $duration   = (int)($course['duration'] ?? 0);
        $completed  = (int)($course['completed_count'] ?? 0);
        $progPct    = $duration > 0 ? min(100, round(($completed / $duration) * 100)) : 0;
        $isDone     = ($duration > 0 && $completed >= $duration);
        
        $classImg   = class_image($course['class_image'] ?? null);
        $courseThumb= course_image($course['course_thumbnail'] ?? null);
    ?>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card border-0 rounded-4 shadow-sm h-100 d-flex flex-column overflow-hidden"
             style="background:var(--surface-container-lowest, #ffffff); border:1px solid rgba(195,201,176,.25)!important; transition:transform .2s ease, box-shadow .2s ease;"
             onmouseover="this.style.transform='translateY(-4px)';this.style.boxShadow='0 12px 32px rgba(26,52,100,0.12)'"
             onmouseout="this.style.transform='';this.style.boxShadow=''">

            <!-- Header Ảnh bìa lớp học -->
            <div class="position-relative overflow-hidden" style="height: 160px; background: var(--surface-container-high, #e2e8f0);">
                <img src="<?= $classImg ?>" alt="<?= e($course['class_name']) ?>"
                     class="w-100 h-100 object-fit-cover"
                     style="display:block; transition:transform 0.3s ease;"
                     onmouseover="this.style.transform='scale(1.05)'"
                     onmouseout="this.style.transform='scale(1)'"
                     loading="lazy">
                <div class="position-absolute top-0 start-0 end-0 bottom-0"
                     style="background: linear-gradient(180deg, rgba(0,0,0,0.15) 0%, rgba(0,0,0,0.65) 100%); pointer-events:none;"></div>

                <!-- Thumbnail khóa học (Avatar thu nhỏ góc trên trái) -->
                <div class="position-absolute top-0 start-0 m-3 d-flex align-items-center gap-2">
                    <img src="<?= $courseThumb ?>" alt="<?= e($course['course_name']) ?>"
                         class="rounded-3 shadow-sm border border-2 border-white object-fit-cover"
                         style="width:38px; height:38px; background:#fff;"
                         title="Khóa học: <?= e($course['course_name']) ?>">
                    <span class="badge rounded-pill fw-bold text-white shadow-sm"
                          style="background: rgba(0,0,0,0.55); font-size:0.72rem; padding:4px 10px; backdrop-filter: blur(4px);">
                        LV-<?= str_pad($course['class_id'], 4, '0', STR_PAD_LEFT) ?>
                    </span>
                </div>

                <!-- Badge trạng thái học tập góc trên phải -->
                <div class="position-absolute top-0 end-0 m-3">
                    <?php if ($isDone): ?>
                    <span class="badge rounded-pill fw-bold shadow-sm"
                          style="background: #e8f5e9; color: #2e7d32; font-size:0.72rem; padding:5px 12px; backdrop-filter: blur(4px);">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:0.85rem;">check_circle</span>Đã hoàn thành
                    </span>
                    <?php else: ?>
                    <span class="badge rounded-pill fw-bold shadow-sm text-white"
                          style="background: var(--primary, #1a3464); font-size:0.72rem; padding:5px 12px; backdrop-filter: blur(4px);">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:0.85rem;">play_circle</span>Đang học
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Tên lớp học nổi bật dưới đáy banner ảnh -->
                <div class="position-absolute bottom-0 start-0 end-0 p-3 text-white">
                    <h5 class="fw-black mb-0 text-truncate" title="<?= e($course['class_name']) ?>" style="letter-spacing:-0.3px;">
                        <?= e($course['class_name']) ?>
                    </h5>
                </div>
            </div>

            <!-- Thân Card -->
            <div class="p-4 d-flex flex-column flex-grow-1">

                <!-- Khóa học chủ quản -->
                <div class="mb-3">
                    <small class="text-muted fw-bold d-block text-uppercase" style="font-size:0.68rem; letter-spacing:0.05em;">Khóa học đào tạo</small>
                    <div class="fw-bold text-truncate" style="font-size:0.95rem; color:var(--primary, #1a3464);" title="<?= e($course['course_name']) ?>">
                        <?= e($course['course_name']) ?>
                    </div>
                </div>

                <!-- Các thông số chi tiết -->
                <div class="d-flex flex-column gap-2 mb-3">
                    <!-- Giáo viên -->
                    <div class="d-flex align-items-center gap-2 text-muted" style="font-size:0.82rem;">
                        <span class="material-symbols-outlined fs-6" style="color:var(--primary);">person</span>
                        <span>Giáo viên: <strong class="text-dark"><?= e($course['teacher_name'] ?? 'Chưa phân công') ?></strong></span>
                    </div>

                    <!-- Phòng học -->
                    <?php if (!empty($course['room'])): ?>
                    <div class="d-flex align-items-center gap-2 text-muted" style="font-size:0.82rem;">
                        <span class="material-symbols-outlined fs-6" style="color:var(--secondary, #0284c7);">meeting_room</span>
                        <span>Phòng: <strong class="text-dark"><?= e($course['room']) ?></strong></span>
                    </div>
                    <?php endif; ?>

                    <!-- Lịch học -->
                    <?php if (!empty($course['schedule'])): ?>
                    <div class="d-flex align-items-center gap-2 text-muted" style="font-size:0.82rem;">
                        <span class="material-symbols-outlined fs-6" style="color:var(--tertiary, #f59e0b);">schedule</span>
                        <span>Lịch học: <strong class="text-dark"><?= e($course['schedule']) ?></strong></span>
                    </div>
                    <?php endif; ?>
                </div>

                <!-- Thanh tiến độ buổi học -->
                <div class="mt-auto pt-3 border-top" style="border-color: var(--outline-variant, #e2e8f0)!important;">
                    <div class="d-flex justify-content-between align-items-center mb-1.5">
                        <span class="fw-bold text-muted" style="font-size:0.75rem;">Tiến độ hoàn thành</span>
                        <span class="fw-black" style="font-size:0.82rem; color:var(--primary, #1a3464);">
                            <?= $completed ?> / <?= $duration ?> Buổi (<?= $progPct ?>%)
                        </span>
                    </div>
                    <div class="rounded-pill overflow-hidden" style="height:7px; background:var(--surface-container-high, #e2e8f0);">
                        <div style="width:<?= $progPct ?>%; height:100%; background:var(--primary, #1a3464); border-radius:999px; transition:width .5s ease;"></div>
                    </div>
                </div>

                <!-- Nút Vào lớp học -->
                <div class="mt-3 pt-2">
                    <a href="<?= url('student/courses/' . $course['class_id']) ?>"
                       class="btn btn-primary w-100 rounded-pill fw-bold py-2 d-flex align-items-center justify-content-center gap-2 text-white shadow-sm"
                       style="font-size:0.88rem;">
                        <span>Vào lớp học</span>
                        <span class="material-symbols-outlined fs-6">arrow_forward</span>
                    </a>
                </div>

            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
