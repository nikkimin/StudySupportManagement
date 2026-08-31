<?php
$students        ??= [];
$lessons         ??= [];
$recordMap       ??= [];
$recordedLessons ??= [];
$summary         ??= [];
$isRecorded      ??= false;
$statusOpts = ['present' => ['Có mặt','#2E7D32','#E8F5E9'], 'late' => ['Muộn','#E65100','#FFF3E0'], 'absent' => ['Vắng','#C62828','#FFEBEE']];
?>

<!-- Header -->
<div class="d-flex align-items-center gap-3 mb-4">
    <div class="flex-grow-1">
        <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:1.8rem;">Điểm danh</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.9rem;">
            <strong><?= (strpos(mb_strtolower($class['name']), 'lớp') === 0 ? '' : 'Lớp ') . e($class['name']) ?></strong>
        </p>
    </div>
    <a href="<?= url('teacher/attendance/' . $class['id'] . '/report') ?>"
       class="btn rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2 flex-shrink-0"
       style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:.85rem;">
        <span class="material-symbols-outlined fs-6">bar_chart</span> Xem báo cáo
    </a>
</div>

<div class="row g-4">

    <!-- CỘT TRÁI: Chọn buổi + Thống kê chuyên cần -->
    <div class="col-12 col-lg-4">

        <!-- Danh sách buổi học -->
        <div class="card-custom p-4 mb-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Chọn buổi học
            </h6>
            <?php if (!empty($lessons)): ?>
            <div class="d-flex flex-column gap-2" style="max-height:320px;overflow-y:auto;">
                <?php foreach ($lessons as $l):
                    $recorded = $recordedLessons[(int) $l['id']] ?? false;
                    $isActive = (int) $lessonId === (int) $l['id'];
                ?>
                <a href="<?= url('teacher/attendance/' . $class['id'] . '?lesson_id=' . $l['id']) ?>"
                   class="d-flex align-items-center gap-3 p-3 rounded-3 text-decoration-none"
                   style="border:1.5px solid <?= $isActive ? 'var(--primary)' : 'var(--outline-variant)' ?>;background:<?= $isActive ? 'rgba(26,52,100,0.05)' : 'transparent' ?>;transition:all .15s;">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bolder text-white flex-shrink-0"
                         style="width:28px;height:28px;background:<?= $recorded ? '#2E7D32' : ($isActive ? 'var(--primary)' : 'var(--outline)') ?>;font-size:0.72rem;">
                        <?= $l['order_num'] ?? '?' ?>
                    </div>
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="mb-0 fw-bold text-truncate" style="font-size:0.85rem;color:<?= $isActive ? 'var(--primary)' : 'var(--on-surface)' ?>;">
                            <?= e($l['title']) ?>
                        </p>
                        <p class="mb-0" style="font-size:0.72rem;color:var(--outline);">
                            <?= !empty($l['lesson_date']) ? date('d/m/Y', strtotime($l['lesson_date'])) : 'Chưa có ngày' ?>
                            <?php if ($recorded): ?>
                            · <span style="color:#2E7D32;">Đã điểm danh</span>
                            <?php endif; ?>
                        </p>
                    </div>
                </a>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <p class="text-outline fw-medium text-center mb-0" style="font-size:0.85rem;">Chưa có buổi học nào.</p>
            <?php endif; ?>
        </div>

        <!-- Thống kê chuyên cần -->
        <?php if (!empty($summary)): ?>
        <div class="card-custom p-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Tổng kết chuyên cần
            </h6>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($summary as $s):
                    $pct = (int) ($s['attendance_pct'] ?? 0);
                    $color = $pct >= 80 ? '#2E7D32' : ($pct >= 60 ? '#E65100' : '#C62828');
                ?>
                <div class="d-flex align-items-center gap-3 py-2" style="border-bottom:1px solid var(--outline-variant);">
                    <?php
                    $colors = ['#4CAF50','#2196F3','#FF9800','#9C27B0','#F44336'];
                    $bg = $colors[crc32($s['full_name']) % count($colors)];
                    ?>
                    <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder flex-shrink-0"
                         style="width:30px;height:30px;background:<?= $bg ?>;font-size:0.72rem;">
                        <?= mb_strtoupper(mb_substr($s['full_name'], 0, 1)) ?>
                    </div>
                    <div class="flex-grow-1">
                        <p class="mb-1 fw-medium" style="font-size:0.82rem;"><?= e($s['full_name']) ?></p>
                        <div class="progress" style="height:4px;border-radius:1px;">
                            <div class="progress-bar" style="width:<?= $pct ?>%;background:<?= $color ?>;border-radius:1px;"></div>
                        </div>
                    </div>
                    <span class="fw-bolder" style="font-size:0.82rem;color:<?= $color ?>;min-width:36px;text-align:right;">
                        <?= $pct ?>%
                    </span>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- CỘT PHẢI: Form điểm danh -->
    <div class="col-12 col-lg-8">
        <?php if ($currentLesson): ?>
        <div class="card-custom p-0 overflow-hidden">

            <!-- Header -->
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center"
                 style="background:rgba(242,245,227,0.4);border-color:var(--outline-variant)!important;">
                <div>
                    <h5 class="fw-bolder mb-0"><?= e($currentLesson['title']) ?></h5>
                    <p class="text-outline fw-medium mb-0" style="font-size:0.8rem;">
                        <?= !empty($currentLesson['lesson_date']) ? date('d/m/Y', strtotime($currentLesson['lesson_date'])) : '' ?>
                        · <?= count($students) ?> học viên
                        <?php if ($isRecorded): ?>
                        · <span style="color:#2E7D32;"><span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">check_circle</span> Đã điểm danh</span>
                        <?php endif; ?>
                    </p>
                </div>
                <!-- Nút chọn nhanh -->
                <div class="d-flex gap-2">
                    <button type="button" onclick="markAll('present')"
                            class="btn btn-sm fw-bold rounded-pill"
                            style="background:#E8F5E9;color:#2E7D32;border:none;font-size:0.75rem;">
                        ✓ Có mặt hết
                    </button>
                    <button type="button" onclick="markAll('absent')"
                            class="btn btn-sm fw-bold rounded-pill"
                            style="background:#FFEBEE;color:#C62828;border:none;font-size:0.75rem;">
                        ✗ Vắng hết
                    </button>
                </div>
            </div>

            <?php if (!empty($students)): ?>
            <form action="<?= url('teacher/attendance/save') ?>" method="POST">
                <input type="hidden" name="class_id"  value="<?= $class['id'] ?>">
                <input type="hidden" name="lesson_id" value="<?= $currentLesson['id'] ?>">

                <!-- Form nhập thông tin bài học -->
                <div class="px-4 py-3 border-bottom bg-light">
                    <h6 class="fw-bolder text-primary mb-3" style="font-size:0.85rem;letter-spacing:0.5px;">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">auto_stories</span>
                        Thông tin bài học & giáo án
                    </h6>
                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <label class="form-label fw-bold mb-1" style="font-size:0.8rem;color:var(--on-surface-variant);">Tiêu đề bài học <span class="text-danger">*</span></label>
                            <input type="text" name="lesson_title" class="form-control rounded-2" 
                                   value="<?= e($currentLesson['title']) ?>" required 
                                   placeholder="Ví dụ: Lesson 1: Introduction to IELTS Listening" style="font-size:0.85rem;padding:8px 12px;border-color:var(--outline-variant);">
                        </div>
                        <div class="col-12 col-md-7">
                            <label class="form-label fw-bold mb-1" style="font-size:0.8rem;color:var(--on-surface-variant);">Link video bài giảng (nếu có)</label>
                            <input type="url" name="lesson_video_url" class="form-control rounded-2" 
                                   value="<?= e($currentLesson['video_url'] ?? '') ?>" 
                                   placeholder="https://youtube.com/watch?v=..." style="font-size:0.85rem;padding:8px 12px;border-color:var(--outline-variant);">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold mb-1" style="font-size:0.8rem;color:var(--on-surface-variant);">Tóm tắt nội dung bài học</label>
                            <textarea name="lesson_content" class="form-control rounded-2" rows="2" 
                                      placeholder="Mô tả tóm tắt nội dung chính đã dạy trong buổi học..." style="font-size:0.85rem;padding:8px 12px;border-color:var(--outline-variant);"><?= e($currentLesson['content'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>

                <!-- Danh sách học viên -->
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead style="background:rgba(242,245,227,0.5);">
                            <tr>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">#</th>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Học viên</th>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Trạng thái</th>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Ghi chú</th>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder text-center" style="font-size:0.7rem;letter-spacing:1px;border-color:var(--outline-variant);">Hoàn thành buổi học</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $i => $s):
                                $existing = $recordMap[$s['id']] ?? null;
                                $curStatus = $existing['status'] ?? 'present';
                                $colors = ['#4CAF50','#2196F3','#FF9800','#9C27B0','#F44336'];
                                $bg = $colors[crc32($s['full_name'] ?? '') % count($colors)];
                            ?>
                            <tr style="border-color:var(--outline-variant);" class="student-row" id="row-<?= $s['id'] ?>">
                                <td class="px-4 py-3 text-outline fw-bold" style="font-size:0.82rem;"><?= $i+1 ?></td>

                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-bolder flex-shrink-0"
                                             style="width:36px;height:36px;background:<?= $bg ?>;font-size:0.82rem;">
                                            <?= mb_strtoupper(mb_substr($s['full_name'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <p class="mb-0 fw-bolder" style="font-size:0.9rem;"><?= e($s['full_name']) ?></p>
                                            <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= e($s['email'] ?? '') ?></p>
                                        </div>
                                    </div>
                                </td>

                                <!-- Nút chọn trạng thái -->
                                <td class="px-4 py-3">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <?php foreach ($statusOpts as $val => [$lbl, $color, $bg_btn]): ?>
                                        <label class="status-btn d-flex align-items-center justify-content-center fw-bold rounded-pill px-3 py-2"
                                               style="font-size:0.72rem;cursor:pointer;border:1.5px solid <?= $curStatus === $val ? $color : 'var(--outline-variant)' ?>;background:<?= $curStatus === $val ? $bg_btn : 'transparent' ?>;color:<?= $curStatus === $val ? $color : 'var(--outline)' ?>;transition:all .15s;min-width:72px;">
                                            <input type="radio" name="status[<?= $s['id'] ?>]" value="<?= $val ?>"
                                                   <?= $curStatus === $val ? 'checked' : '' ?>
                                                   class="d-none status-radio"
                                                   data-color="<?= $color ?>"
                                                   data-bg="<?= $bg_btn ?>"
                                                   data-student="<?= $s['id'] ?>"
                                                   onchange="updateStatusBtn(this)">
                                            <?= $lbl ?>
                                        </label>
                                        <?php endforeach; ?>
                                    </div>
                                </td>

                                <!-- Ghi chú -->
                                <td class="px-4 py-3">
                                    <select name="note[<?= $s['id'] ?>]"
                                            class="form-select"
                                            style="border-radius:4px;border-color:var(--outline-variant);font-size:0.82rem;padding:6px 10px;">
                                        <option value="" <?= empty($existing['note']) ? 'selected' : '' ?>>-- Ghi chú --</option>
                                        <?php
                                        $fixedNotes = ['Có phép', 'Không phép', 'Phụ đạo'];
                                        $currentNote = $existing['note'] ?? '';
                                        ?>
                                        <?php foreach ($fixedNotes as $opt): ?>
                                            <option value="<?= $opt ?>" <?= $currentNote === $opt ? 'selected' : '' ?>><?= $opt ?></option>
                                        <?php endforeach; ?>
                                        <?php if (!empty($currentNote) && !in_array($currentNote, $fixedNotes)): ?>
                                            <option value="<?= e($currentNote) ?>" selected><?= e($currentNote) ?> (Cũ)</option>
                                        <?php endif; ?>
                                    </select>
                                </td>

                                <!-- Hoàn thành buổi học -->
                                <td class="px-4 py-3 text-center">
                                    <input type="checkbox" name="is_completed[<?= $s['id'] ?>]" value="1"
                                           <?= !empty($existing['is_completed']) ? 'checked' : '' ?>
                                           class="form-check-input" style="width:18px;height:18px;accent-color:var(--primary);">
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Nút lưu -->
                <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center"
                     style="border-color:var(--outline-variant)!important;">
                    <p class="mb-0 text-outline fw-medium" style="font-size:0.82rem;">
                        <span id="presentCount">0</span> có mặt /
                        <span id="absentCount">0</span> vắng /
                        <span id="lateCount">0</span> muộn
                    </p>
                    <button type="submit"
                            class="btn px-5 py-2 fw-bold rounded-pill text-white"
                            style="background:var(--primary);border:none;box-shadow:0 4px 15px rgba(26,52,100,0.2);">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">save</span>
                        <?= $isRecorded ? 'Cập nhật điểm danh' : 'Lưu điểm danh' ?>
                    </button>
                </div>
            </form>

            <?php else: ?>
            <div class="text-center py-5">
                <span class="material-symbols-outlined fs-1 d-block mb-2" style="color:var(--outline-variant);">group_off</span>
                <p class="fw-bold mb-0">Lớp chưa có học viên nào.</p>
            </div>
            <?php endif; ?>
        </div>

        <?php else: ?>
        <div class="card-custom text-center py-5">
            <span class="material-symbols-outlined fs-1 d-block mb-3" style="color:var(--outline-variant);">how_to_reg</span>
            <p class="fw-bolder mb-1">Chọn buổi học để điểm danh</p>
            <p class="text-outline fw-medium mb-0" style="font-size:0.9rem;">Bấm vào một buổi học ở cột bên trái để bắt đầu.</p>
        </div>
        <?php endif; ?>
    </div>
</div>

<script>
function updateStatusBtn(radio) {
    const studentId = radio.dataset.student;
    const row = document.getElementById('row-' + studentId);
    row.querySelectorAll('.status-btn').forEach(btn => {
        const r = btn.querySelector('.status-radio');
        if (r.checked) {
            btn.style.borderColor = r.dataset.color;
            btn.style.background  = r.dataset.bg;
            btn.style.color       = r.dataset.color;
        } else {
            btn.style.borderColor = 'var(--outline-variant)';
            btn.style.background  = 'transparent';
            btn.style.color       = 'var(--outline)';
        }
    });
    updateCounts();
}

function markAll(status) {
    document.querySelectorAll(`.status-radio[value="${status}"]`).forEach(r => {
        r.checked = true;
        updateStatusBtn(r);
    });
}

function updateCounts() {
    const p = document.querySelectorAll('.status-radio[value="present"]:checked').length;
    const a = document.querySelectorAll('.status-radio[value="absent"]:checked').length;
    const l = document.querySelectorAll('.status-radio[value="late"]:checked').length;
    document.getElementById('presentCount').textContent = p;
    document.getElementById('absentCount').textContent  = a;
    document.getElementById('lateCount').textContent    = l;
}

document.addEventListener('DOMContentLoaded', updateCounts);
</script>
