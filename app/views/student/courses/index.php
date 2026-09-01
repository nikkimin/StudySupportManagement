<?php
/**
 * Student - Khóa học của tôi
 * @var array $myCourses
 * @var array|null $courseDetail
 * @var array $lessons
 * @var array $quizzes
 */
$myCourses ??= [];
$courseDetail ??= null;
$lessons ??= [];
$quizzes ??= [];
?>

<?php if (empty($myCourses)): ?>
<div class="rounded-4 text-center py-5" style="background:var(--surface-container-lowest);border:1px solid rgba(195,201,176,.2);">
    <span class="material-symbols-outlined d-block mb-3" style="font-size:4rem;color:var(--outline-variant);">school</span>
    <h5 class="fw-bold mb-2">Bạn chưa được xếp vào lớp nào</h5>
    <p class="fw-medium mb-0" style="color:var(--outline);">Vui lòng liên hệ trung tâm để được xếp lớp.</p>
</div>

<?php elseif (count($myCourses) === 1 && !empty($courseDetail)): ?>
    <?php
    $level = $courseDetail['level'] ?? '';
    $duration = (int)($courseDetail['duration'] ?? 0);
    // Find matching course from myCourses to get completed_count
    $completed = 0;
    foreach ($myCourses as $mc) {
        if ($mc['class_id'] == $courseDetail['class_id']) {
            $completed = (int)($mc['completed_count'] ?? 0);
            break;
        }
    }
    $progressPct = $duration > 0 ? round(($completed / $duration) * 100) : 0;
    ?>
    <!-- Banner Header -->
    <div class="rounded-4 text-white p-4 p-md-5 mb-4 position-relative overflow-hidden"
         style="background: linear-gradient(135deg, #16538E 0%, #1698DC 100%); box-shadow: 0 8px 32px rgba(22, 83, 142, 0.15);">
        <!-- Trang trí -->
        <div class="position-absolute rounded-circle" style="width: 250px; height: 250px; background: rgba(255, 255, 255, 0.08); top: -80px; right: -50px;"></div>
        <div class="position-absolute rounded-circle" style="width: 150px; height: 150px; background: rgba(255, 255, 255, 0.06); bottom: -50px; left: -20px;"></div>
        
        <div class="row align-items-center position-relative z-1">
            <div class="col-12 col-md-8">
                <div class="d-flex gap-2 mb-2 flex-wrap">
                    <span class="badge rounded-pill px-3 py-1 fw-bold text-uppercase" style="background: rgba(255, 255, 255, 0.2); font-size: 0.75rem; letter-spacing: 0.5px;">
                        Đầu vào: <?= e($courseDetail['entry_score'] ?: '—') ?>
                    </span>
                    <span class="badge rounded-pill px-3 py-1 fw-bold text-uppercase" style="background: var(--primary-container); color: var(--on-primary-container); font-size: 0.75rem; letter-spacing: 0.5px;">
                        Đầu ra: <?= e($courseDetail['target_score'] ?: '—') ?>
                    </span>
                </div>
                <h1 class="fw-black mb-2" style="font-size: 2.2rem; letter-spacing: -0.5px;"><?= e($courseDetail['course_name']) ?></h1>
                <p class="mb-0 fw-medium opacity-90" style="font-size: 1rem;">
                    Lớp: <strong class="text-white"><?= e($courseDetail['class_name']) ?></strong> 
                    <?php if (!empty($courseDetail['schedule'])): ?>
                        · Lịch học: <strong><?= e($courseDetail['schedule']) ?></strong>
                    <?php endif; ?>
                </p>
            </div>
            <div class="col-12 col-md-4 mt-4 mt-md-0">
                <div class="d-flex justify-content-between mb-2">
                    <span class="fw-bold text-white opacity-90" style="font-size: 0.85rem;">Tiến độ học tập</span>
                    <span class="fw-black" style="font-size: 0.9rem; color: var(--primary-container);"><?= $completed ?> / <?= $duration ?> Buổi (<?= $progressPct ?>%)</span>
                </div>
                <div class="progress rounded-pill" style="height: 10px; background: rgba(255,255,255,0.2);">
                    <div class="progress-bar rounded-pill" role="progressbar" 
                         style="width: <?= $progressPct ?>%; background: var(--primary-container); transition: width 0.8s ease;" 
                         aria-valuenow="<?= $progressPct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="row g-4">
        <!-- Cột Trái: Thông tin lớp & Giáo viên -->
        <div class="col-12 col-lg-4">
            
            <!-- Thông tin chi tiết lớp -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4" style="background: var(--surface-container-lowest); border: 1px solid rgba(195,201,176,.2)!important;">
                <h5 class="fw-bold text-primary-custom mb-3 d-flex align-items-center gap-2" style="font-size: 1.05rem;">
                    <span class="material-symbols-outlined fs-5">info</span>
                    Thông tin lớp học
                </h5>
                <div class="d-flex flex-column gap-3">
                    <?php
                    $infos = [
                        ['meeting_room', 'Phòng học',  $courseDetail['room']     ?? '—'],
                        ['schedule',     'Lịch học',   $courseDetail['schedule'] ?? '—'],
                        ['calendar_today','Tham gia lớp',  !empty($courseDetail['enrolled_at']) ? date('d/m/Y', strtotime($courseDetail['enrolled_at'])) : '—'],
                        ['group',        'Sĩ số tối đa',      ($courseDetail['max_students'] ?? 30) . ' học viên'],
                    ];
                    foreach ($infos as [$icon, $label, $value]):
                    ?>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:36px;height:36px;background:var(--secondary-container);">
                            <span class="material-symbols-outlined" style="font-size:1.05rem;color:var(--primary);"><?= $icon ?></span>
                        </div>
                        <div>
                            <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem;"><?= $label ?></p>
                            <p class="mb-0 fw-bold" style="font-size:0.9rem; color: var(--on-surface);"><?= e($value) ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Giáo viên phụ trách -->
            <div class="card border-0 rounded-4 shadow-sm p-4 text-center" style="background: var(--surface-container-lowest); border: 1px solid rgba(195,201,176,.2)!important;">
                <?php
                $tName = $courseDetail['teacher_name'] ?? 'Chưa phân công';
                $colors = ['#16538E','#2196F3','#F49819','#9C27B0'];
                $bg = $colors[crc32($tName) % count($colors)];
                ?>
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder mx-auto mb-3"
                     style="width:64px;height:64px;background:<?= $bg ?>;font-size:1.4rem; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    <?= mb_strtoupper(mb_substr($tName, 0, 1)) ?>
                </div>
                <h5 class="fw-bolder mb-1" style="font-size:1.05rem; color: var(--on-surface);"><?= e($tName) ?></h5>
                <p class="text-outline mb-3" style="font-size:0.8rem;">Giáo viên phụ trách lớp</p>
                <?php if (!empty($courseDetail['teacher_email'])): ?>
                <a href="mailto:<?= e($courseDetail['teacher_email']) ?>"
                   class="btn w-100 fw-bold rounded-pill"
                   style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.85rem; padding: 8px 16px;">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">mail</span>
                    Gửi email liên hệ
                </a>
                <?php endif; ?>
            </div>

        </div>

        <!-- Cột Phải: Danh sách Bài học / Bài tập -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden" style="background: var(--surface-container-lowest); border: 1px solid rgba(195,201,176,.2)!important;">
                
                <!-- Headers Tabs -->
                <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center"
                     style="background:rgba(240,246,252,0.6);border-color:var(--outline-variant)!important;">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <button id="btn-lessons" class="btn btn-sm rounded-pill fw-bold px-3 py-2" 
                                style="background:var(--primary);color:white;border:none;font-size:0.875rem;"
                                onclick="switchView('lessons')">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:0.95rem;">menu_book</span>
                            Nội dung bài học (<?= count($lessons) ?>)
                        </button>
                        <button id="btn-quizzes" class="btn btn-sm rounded-pill fw-bold px-3 py-2" 
                                style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:0.875rem;"
                                onclick="switchView('quizzes')">
                            <span class="material-symbols-outlined align-middle me-1" style="font-size:0.95rem;">assignment</span>
                            Bài tập & Kiểm tra (<?= count($quizzes) ?>)
                        </button>
                    </div>
                </div>

                <!-- TAB 1: Danh sách Bài học -->
                <div id="tab-lessons" class="d-flex flex-column">
                    <?php if (!empty($lessons)): ?>
                        <?php
                        $statusLabel = ['upcoming'=>'Sắp học','taught'=>'Đã dạy','cancelled'=>'Đã hủy'];
                        $statusStyle = [
                            'upcoming'  => ['#16538E','#E2EFFE'],
                            'taught'    => ['#2E7D32','#E8F5E9'],
                            'cancelled' => ['#C62828','#FFEBEE'],
                        ];
                        foreach ($lessons as $i => $l):
                            $st = !empty($l['lesson_status']) ? $l['lesson_status'] : ($l['session_status'] ?? 'upcoming');
                            [$stColor, $stBg] = $statusStyle[$st] ?? ['#16538E','#E2EFFE'];
                            $hasVideo = !empty($l['lesson_video']);
                            $lessonQuizzes = [];
                            if (!empty($l['lesson_id'])) {
                                $lessonQuizzes = array_filter($quizzes ?? [], fn($q) => (int)($q['lesson_id'] ?? 0) === (int)$l['lesson_id']);
                            }
                        ?>
                        <div class="px-4 py-3 hover-row" style="border-bottom:1px solid var(--outline-variant);">
                            <div class="d-flex align-items-center gap-3">
                                <!-- Số thứ tự -->
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bolder text-white flex-shrink-0"
                                     style="width:32px;height:32px;font-size:0.75rem;background:<?= $st === 'taught' ? 'var(--primary)' : 'var(--outline)' ?>;">
                                    <?= $i+1 ?>
                                </div>

                                <!-- Nội dung bài học -->
                                <div class="flex-grow-1 overflow-hidden">
                                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                        <span class="fw-bold" style="font-size:0.9rem; color: var(--on-surface);">Buổi <?= $i+1 ?>: <?= !empty($l['lesson_title']) ? e($l['lesson_title']) : 'Chưa cập nhật bài học' ?></span>
                                        <span class="badge rounded-pill fw-bold"
                                              style="background:<?= $stBg ?>;color:<?= $stColor ?>;font-size:0.65rem;padding:3px 8px;">
                                            <?= $statusLabel[$st] ?? $st ?>
                                        </span>
                                    </div>
                                    <div class="d-flex gap-3 flex-wrap" style="font-size:0.75rem;color:var(--outline);">
                                        <?php if (!empty($l['session_date'])): ?>
                                        <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">calendar_today</span> <?= date('d/m/Y', strtotime($l['session_date'])) ?></span>
                                        <?php endif; ?>
                                        <?php if ($hasVideo): ?>
                                        <span style="color:var(--primary);"><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">smart_display</span> Video bài giảng</span>
                                        <?php endif; ?>
                                        <?php if (!empty($lessonQuizzes)): ?>
                                        <span style="color:var(--primary);"><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">assignment</span> <?= count($lessonQuizzes) ?> bài tập</span>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Nút xem bài học -->
                                <?php if ($st === 'taught' && !empty($l['lesson_id'])): ?>
                                <a href="<?= url('student/lessons/' . $l['lesson_id']) ?>"
                                   class="btn btn-sm fw-bold rounded-pill flex-shrink-0 text-white"
                                   style="background:var(--primary);border:none;font-size:0.78rem;padding:6px 14px; box-shadow: 0 2px 6px rgba(22, 83, 142, 0.15);">
                                    <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">play_arrow</span>
                                    Học bài
                                </a>
                                <?php else: ?>
                                <span class="badge rounded-pill fw-medium flex-shrink-0"
                                      style="background:var(--surface-container-high);color:var(--outline);font-size:0.72rem;padding:6px 12px;">
                                    Chưa mở
                                </span>
                                <?php endif; ?>
                            </div>

                            <!-- Nested Quizzes -->
                            <?php if (!empty($lessonQuizzes)): ?>
                                <div class="mt-3 ps-5 border-start ms-3" style="border-width: 2px !important; border-color: var(--primary-container) !important;">
                                    <div class="d-flex flex-column gap-2">
                                        <?php foreach ($lessonQuizzes as $q): 
                                            $hasSub = !empty($q['submission_id']);
                                            $isOverdue = !empty($q['due_date']) && strtotime($q['due_date']) < time() && !$hasSub;
                                        ?>
                                            <div class="d-flex align-items-center justify-content-between p-2 rounded-2 bg-light border" style="font-size: 0.8rem;">
                                                <div class="d-flex align-items-center gap-2 overflow-hidden">
                                                    <span class="material-symbols-outlined text-primary" style="font-size: 1.1rem;">assignment</span>
                                                    <span class="fw-bold text-truncate"><?= e($q['title']) ?></span>
                                                    <span class="text-outline" style="font-size: 0.72rem;">(<?= $q['question_count'] ?> câu)</span>
                                                    <?php if ($hasSub): ?>
                                                        <span class="badge rounded-pill bg-success-subtle text-success fw-bold px-2 py-0_5" style="font-size: 0.65rem;">Điểm: <?= $q['score'] ?></span>
                                                    <?php elseif ($isOverdue): ?>
                                                        <span class="badge rounded-pill bg-danger-subtle text-danger fw-bold px-2 py-0_5" style="font-size: 0.65rem;">Quá hạn</span>
                                                    <?php else: ?>
                                                        <span class="badge rounded-pill bg-warning-subtle text-warning fw-bold px-2 py-0_5" style="font-size: 0.65rem;">Chưa làm</span>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="ps-3 flex-shrink-0">
                                                    <?php if ($hasSub): ?>
                                                        <a href="<?= url('student/quizzes/result/' . $q['id']) ?>" class="btn btn-xs btn-outline-primary rounded-pill px-2 py-0_5 fw-bold" style="font-size: 0.7rem;">Kết quả</a>
                                                    <?php elseif ($isOverdue): ?>
                                                        <button class="btn btn-xs rounded-pill px-2 py-0_5 disabled" style="font-size: 0.7rem;">Khóa</button>
                                                    <?php else: ?>
                                                        <a href="<?= url('student/quizzes/' . $q['id']) ?>" class="btn btn-xs btn-primary text-white rounded-pill px-3 py-0_5 fw-bold" style="font-size: 0.7rem;">Làm bài</a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <span class="material-symbols-outlined fs-1 d-block mb-2" style="color:var(--outline-variant);">menu_book</span>
                            <p class="fw-bold mb-1">Chưa có bài học nào</p>
                            <p class="text-outline mb-0" style="font-size:0.85rem;">Giáo viên chưa đăng tải nội dung bài học nào.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- TAB 2: Danh sách Bài tập & Kiểm tra -->
                <div id="tab-quizzes" class="d-flex flex-column" style="display:none !important;">
                    <?php if (!empty($quizzes)): ?>
                        <?php foreach ($quizzes as $i => $q): 
                            $hasSub = !empty($q['submission_id']);
                            $isOverdue = !empty($q['due_date']) && strtotime($q['due_date']) < time() && !$hasSub;
                        ?>
                        <div class="d-flex align-items-center gap-3 px-4 py-3 hover-row"
                             style="border-bottom:1px solid var(--outline-variant); transition: background-color 0.15s ease;">

                            <!-- Số thứ tự -->
                            <div class="rounded-circle d-flex align-items-center justify-content-center fw-bolder text-white flex-shrink-0"
                                 style="width:32px;height:32px;font-size:0.75rem;background:<?= $hasSub ? 'var(--primary)' : 'var(--outline)' ?>;">
                                <?= $i+1 ?>
                            </div>

                            <!-- Nội dung bài tập -->
                            <div class="flex-grow-1 overflow-hidden">
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span class="fw-bold" style="font-size:0.9rem; color: var(--on-surface);"><?= e($q['title']) ?></span>
                                    <?php if ($hasSub): ?>
                                        <span class="badge rounded-pill fw-bold" style="background:#E8F5E9;color:#2E7D32;font-size:0.65rem;padding:3px 8px;">
                                            Đã hoàn thành
                                        </span>
                                    <?php elseif ($isOverdue): ?>
                                        <span class="badge rounded-pill fw-bold" style="background:#FFEBEE;color:#C62828;font-size:0.65rem;padding:3px 8px;">
                                            Quá hạn nộp
                                        </span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill fw-bold" style="background:#FFF3E0;color:#E65100;font-size:0.65rem;padding:3px 8px;">
                                            Chưa làm
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex gap-3 flex-wrap" style="font-size:0.75rem;color:var(--outline);">
                                    <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">question_mark</span> <?= $q['question_count'] ?> câu hỏi</span>
                                    <?php if (!empty($q['due_date'])): ?>
                                        <span><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">alarm</span> Hạn nộp: <?= date('d/m/Y H:i', strtotime($q['due_date'])) ?></span>
                                    <?php endif; ?>
                                    <?php if ($hasSub): ?>
                                        <span class="fw-bold" style="color:var(--primary);"><span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">grade</span> Điểm số: <?= $q['score'] ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <!-- Hành động -->
                            <div class="flex-shrink-0">
                                <?php if ($hasSub): ?>
                                    <a href="<?= url('student/quizzes/result/' . $q['id']) ?>"
                                       class="btn btn-sm fw-bold rounded-pill px-3"
                                       style="background:var(--secondary-container);color:var(--on-secondary-container);border:none;font-size:0.78rem;padding:6px 14px;">
                                        Xem kết quả
                                    </a>
                                <?php elseif ($isOverdue): ?>
                                    <button class="btn btn-sm rounded-pill px-3 disabled"
                                            style="background:var(--surface-container-high);color:var(--outline);border:none;font-size:0.78rem;padding:6px 14px;">
                                        Đã khóa
                                    </button>
                                <?php else: ?>
                                    <a href="<?= url('student/quizzes/' . $q['id']) ?>"
                                       class="btn btn-sm fw-bold rounded-pill px-3 text-white"
                                       style="background:var(--primary);border:none;font-size:0.78rem;padding:6px 14px; box-shadow: 0 2px 6px rgba(22, 83, 142, 0.15);">
                                        Làm bài
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <span class="material-symbols-outlined fs-1 d-block mb-2" style="color:var(--outline-variant);">assignment</span>
                            <p class="fw-bold mb-1">Chưa có bài tập nào</p>
                            <p class="text-outline mb-0" style="font-size:0.85rem;">Lớp học chưa có bài tập được giao.</p>
                        </div>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Script Tab Switcher -->
    <script>
    function switchView(viewType) {
        const lessonsDiv = document.getElementById('tab-lessons');
        const quizzesDiv = document.getElementById('tab-quizzes');
        const btnLessons = document.getElementById('btn-lessons');
        const btnQuizzes = document.getElementById('btn-quizzes');
        
        if (viewType === 'lessons') {
            lessonsDiv.setAttribute('style', 'display: flex !important;');
            quizzesDiv.setAttribute('style', 'display: none !important;');
            
            btnLessons.style.background = 'var(--primary)';
            btnLessons.style.color = 'white';
            
            btnQuizzes.style.background = 'var(--surface-container-high)';
            btnQuizzes.style.color = 'var(--on-surface)';
        } else {
            lessonsDiv.setAttribute('style', 'display: none !important;');
            quizzesDiv.setAttribute('style', 'display: flex !important;');
            
            btnQuizzes.style.background = 'var(--primary)';
            btnQuizzes.style.color = 'white';
            
            btnLessons.style.background = 'var(--surface-container-high)';
            btnLessons.style.color = 'var(--on-surface)';
        }
    }
    </script>

<?php else: ?>
<!-- Giao diện fallback khi có nhiều khóa học (dự phòng) -->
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

            <!-- Card header -->
            <div class="text-white text-center py-4 px-3 position-relative overflow-hidden"
                 style="background:linear-gradient(135deg,#16538E 0%,#1698DC 100%);">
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

                <?php if (!empty($course['description'])): ?>
                <p class="fw-medium mb-3" style="font-size:.85rem;color:var(--on-surface-variant);display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">
                    <?= e($course['description']) ?>
                </p>
                <?php endif; ?>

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

            <!-- Footer button -->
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
