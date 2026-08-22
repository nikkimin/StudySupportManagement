<?php
/**
 * Teacher - Chi tiết bài học
 * Hiển thị nội dung, video embed, tài liệu đính kèm + nút điểm danh
 */
$lesson    = $lesson    ?? [];
$materials = $materials ?? [];
$class     = $class     ?? [];
$displayClasses = $lesson['display_classes'] ?? [];

$statusLabel = ['upcoming'=>'Sắp dạy','taught'=>'Đã dạy','cancelled'=>'Đã hủy'];
$statusStyle = [
    'upcoming'  => ['bg'=>'#E3F2FD','txt'=>'#1565C0'],
    'taught'    => ['bg'=>'var(--secondary-container)','txt'=>'var(--on-secondary-container)'],
    'cancelled' => ['bg'=>'var(--error-container)','txt'=>'#93000a'],
];
$st    = $lesson['status'] ?? 'upcoming';
$stBg  = $statusStyle[$st]['bg']  ?? $statusStyle['upcoming']['bg'];
$stTxt = $statusStyle[$st]['txt'] ?? $statusStyle['upcoming']['txt'];

$fileIcons = [
    'application/pdf' => ['picture_as_pdf','#E53935'],
    'audio/mpeg'      => ['audio_file','#1565C0'],
    'audio/mp3'       => ['audio_file','#1565C0'],
    'video/mp4'       => ['videocam','#6A1B9A'],
    'image/jpeg'      => ['image','#2E7D32'],
    'image/png'       => ['image','#2E7D32'],
    'default'         => ['description','#E65100'],
];

// Embed video
$embedSrc = null; //biến này sẽ chứa đường dẫn embed của video nếu có thể xác định được từ URL gốc, nếu không sẽ là null. Đoạn code dưới đây sẽ kiểm tra xem URL video có phải là link YouTube hoặc Google Drive hay không, nếu đúng thì sẽ tạo đường dẫn embed tương ứng để hiển thị video trực tiếp trên trang.
if (!empty($lesson['video_url'])) {
    $url = $lesson['video_url'];
    if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
        $embedSrc = 'https://www.youtube.com/embed/' . $m[1] . '?rel=0';
    } elseif (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $m)) {
        $embedSrc = 'https://drive.google.com/file/d/' . $m[1] . '/preview';
    }
}
?>

<!-- Header -->
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons?class_id=' . ($lesson['class_id'] ?? '')) ?>"
       class="btn p-2 rounded-circle border-0" style="background:var(--surface-container-high);" title="Quay lại">
        <span class="material-symbols-outlined fs-5">arrow_back</span>
    </a>
    <div class="flex-grow-1">
        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
            <h2 class="fw-black mb-0" style="font-size:1.6rem;letter-spacing:-.02em;color:var(--on-surface);">
                <?= e($lesson['title']) ?>
            </h2>
            <span class="badge rounded-pill fw-bold"
                  style="background:<?= $stBg ?>;color:<?= $stTxt ?>;font-size:.7rem;padding:4px 12px;">
                <?= $statusLabel[$st] ?>
            </span>
        </div>
        <div class="d-flex gap-3 flex-wrap" style="font-size:.8rem;color:var(--outline);">
            <?php if (!empty($displayClasses)): ?>
                <?php foreach ($displayClasses as $displayClass): ?>
                <span><span class="material-symbols-outlined align-middle" style="font-size:.9rem;">school</span> <?= e($displayClass['class_name'] ?? '') ?><?php if (!empty($displayClass['lesson_date'])): ?> - <?= date('d/m/Y', strtotime($displayClass['lesson_date'])) ?><?php endif; ?><?php if (!empty($displayClass['class_session_start'])): ?> (<?= e(substr($displayClass['class_session_start'], 0, 5)) ?><?php if (!empty($displayClass['class_session_end'])): ?> - <?= e(substr($displayClass['class_session_end'], 0, 5)) ?><?php endif; ?>)<?php endif; ?></span>
                <?php endforeach; ?>
            <?php elseif (!empty($class['name'])): ?>
                <span><span class="material-symbols-outlined align-middle" style="font-size:.9rem;">school</span> <?= e($class['name']) ?></span>
            <?php endif; ?>
            <?php if (!empty($lesson['lesson_date'])): ?>
            <span><span class="material-symbols-outlined align-middle" style="font-size:.9rem;">calendar_today</span> <?= date('d/m/Y', strtotime($lesson['lesson_date'])) ?></span>
            <?php endif; ?>
            <span><span class="material-symbols-outlined align-middle" style="font-size:.9rem;">format_list_numbered</span> Buổi <?= $lesson['order_num'] ?? '?' ?></span>
        </div>
    </div>
    <!-- Action buttons -->
    <div class="d-flex gap-2 flex-shrink-0">
        <?php if ($st !== 'taught'): ?>
        <a href="<?= url('teacher/attendance/' . ($lesson['class_id'] ?? '') . '?lesson_id=' . $lesson['id']) ?>"
           class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1"
           style="background:var(--secondary-container);color:var(--on-secondary-container);border:none;font-size:.82rem;">
            <span class="material-symbols-outlined" style="font-size:.95rem;">how_to_reg</span>
            Điểm danh
        </a>
        <?php endif; ?>
        <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons/edit/' . $lesson['id']) ?>"
           class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1"
           style="background:var(--surface-container-high);color:var(--on-surface);border:none;font-size:.82rem;">
            <span class="material-symbols-outlined" style="font-size:.95rem;">edit</span>
            Sửa bài học
        </a>
    </div>
</div>

<!-- Video Player -->
<?php if ($embedSrc): ?>
<div class="mb-4 rounded-4 overflow-hidden shadow-sm"
     style="position:relative;padding-top:56.25%;background:#000;">
    <iframe src="<?= e($embedSrc) ?>"
            style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;"
            allowfullscreen allow="accelerometer;autoplay;clipboard-write;encrypted-media" loading="lazy">
    </iframe>
</div>
<?php elseif (!empty($lesson['video_url'])): ?>
<div class="mb-4 rounded-4 d-flex align-items-center justify-content-center gap-3 p-4"
     style="background:var(--surface-container-low);border:2px dashed var(--outline-variant);">
    <span class="material-symbols-outlined" style="font-size:2rem;color:var(--outline);">play_circle</span>
    <div>
        <p class="fw-bold mb-1">Link video ngoài</p>
        <a href="<?= e($lesson['video_url']) ?>" target="_blank" rel="noopener"
           class="btn btn-sm rounded-pill fw-bold px-3"
           style="background:var(--primary);color:white;border:none;font-size:.8rem;">
            <span class="material-symbols-outlined align-middle" style="font-size:.85rem;">open_in_new</span>
            Mở video
        </a>
    </div>
</div>
<?php endif; ?>

<div class="row g-4">
    <!-- Nội dung bài học -->
    <div class="col-12 col-lg-8">
        <?php if (!empty($lesson['content'])): ?>
        <div class="card-custom border-0 mb-4">
            <h6 class="fw-black text-uppercase mb-3" style="font-size:.7rem;letter-spacing:.1em;color:var(--outline);">
                <span class="material-symbols-outlined align-middle me-1" style="font-size:.95rem;">subject</span>
                Nội dung / Giáo án
            </h6>
            <div class="lh-lg" style="font-size:.9rem;white-space:pre-wrap;"><?= e($lesson['content']) ?></div>
        </div>
        <?php endif; ?>

        <!-- Tài liệu đính kèm -->
        <?php if (!empty($materials)): ?>
        <div class="card-custom border-0">
            <h6 class="fw-black text-uppercase mb-3" style="font-size:.7rem;letter-spacing:.1em;color:var(--outline);">
                <span class="material-symbols-outlined align-middle me-1" style="font-size:.95rem;">attach_file</span>
                Tài liệu đính kèm (<?= count($materials) ?>)
            </h6>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($materials as $mat):
                    $mime = $mat['file_type'] ?? 'default';
                    [$icon,$iconColor] = $fileIcons[$mime] ?? $fileIcons['default'];
                    $sizeKB = round(($mat['file_size'] ?? 0) / 1024);
                ?>
                <a href="<?= url($mat['file_path']) ?>" target="_blank" rel="noopener"
                   class="d-flex align-items-center gap-3 p-3 rounded-3 text-decoration-none"
                   style="background:var(--surface-container-low);border:1px solid var(--outline-variant);transition:all .15s;"
                   onmouseover="this.style.borderColor='var(--primary)';this.style.background='rgba(26,52,100,.04)'"
                   onmouseout="this.style.borderColor='var(--outline-variant)';this.style.background='var(--surface-container-low)'">
                    <span class="material-symbols-outlined flex-shrink-0" style="color:<?= $iconColor ?>;font-size:1.5rem;"><?= $icon ?></span>
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="mb-0 fw-bold text-truncate" style="font-size:.875rem;color:var(--on-surface);"><?= e($mat['title']) ?></p>
                        <p class="mb-0" style="font-size:.72rem;color:var(--outline);"><?= $sizeKB ?> KB</p>
                    </div>
                    <span class="material-symbols-outlined flex-shrink-0" style="color:var(--primary);font-size:1rem;">download</span>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Panel bên phải -->
    <div class="col-12 col-lg-4">
        <!-- Thông tin nhanh -->
        <div class="card-custom border-0">
            <h6 class="fw-black text-uppercase mb-3" style="font-size:.7rem;letter-spacing:.1em;color:var(--outline);">Thông tin buổi học</h6>
            <?php
            $infos = [
                ['school',         'Lớp học',   !empty($displayClasses) ? implode(', ', array_column($displayClasses, 'class_name')) : ($class['name'] ?? '—')],
                ['calendar_today', 'Ngày dạy',  !empty($lesson['lesson_date']) ? date('d/m/Y', strtotime($lesson['lesson_date'])) : '—'],
                ['format_list_numbered','Thứ tự','Buổi ' . ($lesson['order_num'] ?? '?')],
                ['attach_file',    'Tài liệu',  count($materials) . ' file đính kèm'],
            ];
            foreach ($infos as [$icon,$lbl,$val]):
            ?>
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:32px;height:32px;background:var(--primary-container);">
                    <span class="material-symbols-outlined" style="font-size:.85rem;color:var(--on-primary-container);"><?= $icon ?></span>
                </div>
                <div>
                    <div class="fw-bold text-uppercase" style="font-size:.6rem;letter-spacing:.08em;color:var(--outline);"><?= $lbl ?></div>
                    <div class="fw-medium" style="font-size:.875rem;"><?= e($val) ?></div>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- Thao tác nhanh -->
            <div class="mt-3 pt-3 d-flex flex-column gap-2" style="border-top:1px solid var(--surface-container-high);">
                <?php if ($st !== 'taught'): ?>
                <a href="<?= url('teacher/attendance/' . ($lesson['class_id'] ?? '') . '?lesson_id=' . $lesson['id']) ?>"
                   class="btn rounded-pill fw-bold d-flex align-items-center gap-2 px-3 py-2 border-0 text-start"
                   style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:.82rem;">
                    <span class="material-symbols-outlined" style="font-size:.95rem;">how_to_reg</span>
                    Điểm danh buổi này
                </a>
                <?php endif; ?>
                <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons/edit/' . $lesson['id']) ?>"
                   class="btn rounded-pill fw-bold d-flex align-items-center gap-2 px-3 py-2 border-0 text-start"
                   style="background:var(--surface-container-low);color:var(--on-surface);font-size:.82rem;transition:background .15s;"
                   onmouseover="this.style.background='var(--primary-container)';this.style.color='var(--on-primary-container)'"
                   onmouseout="this.style.background='var(--surface-container-low)';this.style.color='var(--on-surface)'">
                    <span class="material-symbols-outlined" style="font-size:.95rem;">edit_note</span>
                    Chỉnh sửa bài học
                </a>
                <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons?class_id=' . ($lesson['class_id'] ?? '')) ?>"
                   class="btn rounded-pill fw-bold d-flex align-items-center gap-2 px-3 py-2 border-0 text-start"
                   style="background:var(--surface-container-low);color:var(--on-surface);font-size:.82rem;transition:background .15s;"
                   onmouseover="this.style.background='var(--surface-container-high)'"
                   onmouseout="this.style.background='var(--surface-container-low)'">
                    <span class="material-symbols-outlined" style="font-size:.95rem;">list</span>
                    Danh sách bài học
                </a>
            </div>
        </div>
    </div>
</div>