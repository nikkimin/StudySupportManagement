<?php
/**
 * views/teacher/lessons/create.php
 * Dùng chung cho tạo mới và chỉnh sửa.
 */
$isEdit   = isset($lesson) && !empty($lesson);//biến này giúp xác định xem đang ở trang tạo mới hay chỉnh sửa, dựa vào việc biến $lesson có tồn tại và không rỗng hay không. Nếu $isEdit là true thì sẽ hiển thị giao diện và xử lý form theo kiểu chỉnh sửa, ngược lại sẽ theo kiểu tạo mới.
$old      = $old    ?? ($lesson ?? []);//biến $old chứa dữ liệu cũ để điền lại vào form khi có lỗi, ưu tiên lấy từ biến $old (dữ liệu đã nhập trước đó), nếu không có thì lấy từ $lesson (dữ liệu của bài học khi chỉnh sửa), nếu cả hai đều không có thì sẽ là mảng rỗng
$errors   = $errors ?? [];
$fileIcons = [
    'application/pdf'  => ['picture_as_pdf', '#E53935'],
    'audio/mpeg'       => ['audio_file',     '#1565C0'],
    'audio/mp3'        => ['audio_file',     '#1565C0'],
    'video/mp4'        => ['videocam',        '#6A1B9A'],
    'image/jpeg'       => ['image',           '#2E7D32'],
    'image/png'        => ['image',           '#2E7D32'],
    'default'          => ['description',     '#E65100'],
];
?>

<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= url('teacher/lessons' . (!empty($lesson['class_id']) ? '?class_id='.$lesson['class_id'] : '')) ?>"
       class="btn p-2 rounded-circle border-0"
       style="background:var(--surface-container-high);">
        <span class="material-symbols-outlined fs-5">arrow_back</span>
    </a>
    <div>
        <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:1.8rem;">
            <?= $isEdit ? 'Chỉnh sửa bài học' : 'Tạo bài học mới' ?>
        </h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.9rem;">
            <?= $isEdit ? 'Cập nhật nội dung và tài liệu.' : 'Thêm buổi học mới vào lớp.' ?>
        </p>
    </div>
</div>

<form action="<?= url($isEdit ? 'teacher/lessons/edit/'.$lesson['id'] : 'teacher/lessons/create') ?>"
      method="POST" enctype="multipart/form-data" id="lessonForm" novalidate>

<div class="row g-4">

    <!-- CỘT TRÁI -->
    <div class="col-12 col-lg-8">

        <!-- Thông tin cơ bản -->
        <div class="card-custom p-4 mb-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-4" style="font-size:0.72rem;letter-spacing:1px;">
                Thông tin buổi học
            </h6>

            <!-- Chọn lớp -->
            <?php if (!$isEdit): ?>
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                    Chọn lớp học <span class="text-danger">*</span>
                    <span class="text-outline fw-medium ms-1" style="font-size:0.78rem;">(có thể chọn nhiều lớp)</span>
                </label>
                <?php if (isset($errors['class_ids'])): ?>
                <div class="text-danger mb-2" style="font-size:0.82rem;"><?= e($errors['class_ids']) ?></div>
                <?php endif; ?>
                <?php if (isset($errors['class_id'])): ?>
                <div class="text-danger mb-2" style="font-size:0.82rem;"><?= e($errors['class_id']) ?></div>
                <?php endif; ?>
                <div class="d-flex flex-column gap-2" id="classCheckboxes">
                    <?php
                    // Lấy danh sách class_ids đã chọn (old input hoặc từ query string)
                    $selectedIds = [];
                    if (!empty($old['class_ids']) && is_array($old['class_ids'])) {
                        $selectedIds = array_map('intval', $old['class_ids']);
                    } elseif (!empty($old['class_id'])) {
                        $selectedIds = [(int)$old['class_id']];
                    } elseif (!empty($_GET['class_id'])) {
                        $selectedIds = [(int)$_GET['class_id']];
                    }
                    ?>
                    <?php foreach ($myClasses as $cls): //duyệt qua danh sách lớp của giáo viên để hiển thị checkbox, với mỗi lớp sẽ có một label chứa checkbox và thông tin tên lớp, nếu lớp đó có id nằm trong danh sách $selectedIds thì sẽ được đánh dấu là checked và có style khác để phân biệt
                        $isChecked = in_array((int)$cls['id'], $selectedIds);
                    ?>
                    <label class="d-flex align-items-center gap-3 p-3 rounded-3 class-checkbox-item"
                           style="border:1.5px solid <?= $isChecked ? 'var(--primary)' : 'var(--outline-variant)' ?>;
                                  background:<?= $isChecked ? 'rgba(26,52,100,0.04)' : 'transparent' ?>;
                                  cursor:pointer;transition:all .15s;">
                        <input type="checkbox" name="class_ids[]" value="<?= $cls['id'] ?>"
                               <?= $isChecked ? 'checked' : '' ?>
                               class="form-check-input mt-0 class-check" style="accent-color:var(--primary);width:18px;height:18px;">
                        <span class="material-symbols-outlined" style="color:var(--primary);font-size:1.1rem;">school</span>
                        <div class="flex-grow-1">
                            <span class="fw-bold" style="font-size:0.88rem;"><?= e($cls['name']) ?></span>
                            <?php if (!empty($cls['course_name'])): ?>
                            <span class="text-outline" style="font-size:0.78rem;"> — <?= e($cls['course_name']) ?></span>
                            <?php endif; ?>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
                <?php if (count($myClasses) > 1): ?>
                <button type="button" class="btn btn-sm mt-2 fw-bold rounded-pill px-3"
                        style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;font-size:0.78rem;"
                        onclick="toggleAllClasses()">
                    <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">select_all</span>
                    Chọn / Bỏ chọn tất cả
                </button>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <input type="hidden" name="class_id" value="<?= $lesson['class_id'] ?>">
            <?php endif; ?>

            <!-- Tiêu đề -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                    Tiêu đề buổi học <span class="text-danger">*</span>
                </label>
                <input type="text" name="title"
                       class="form-control form-control-custom shadow-sm <?= isset($errors['title']) ? 'is-invalid' : '' ?>"
                       placeholder="VD: Buổi 1 — Giới thiệu & Phát âm cơ bản"
                       value="<?= e($old['title'] ?? '') ?>"
                       required <?= !$isEdit ? 'autofocus' : '' ?>>
                <?php if (isset($errors['title'])): ?>
                <div class="invalid-feedback"><?= e($errors['title']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Ngày dạy -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Ngày dạy</label>
                <input type="date" name="lesson_date"
                       class="form-control form-control-custom shadow-sm"
                       value="<?= e($old['lesson_date'] ?? '') ?>">
            </div>

            <!-- Nội dung giáo án -->
            <div class="mb-0">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Nội dung / Giáo án</label>
                <textarea name="content" rows="6"
                          class="form-control form-control-custom shadow-sm"
                          placeholder="Mô tả nội dung buổi học, mục tiêu, hoạt động trong lớp..."><?= e($old['content'] ?? '') ?></textarea>
            </div>
        </div>

        <!-- Tài liệu đính kèm -->
        <div class="card-custom p-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Tài liệu đính kèm
            </h6>

            <?php if ($isEdit && !empty($materials)): ?>
            <!-- Tài liệu hiện có -->
            <div class="mb-3">
                <p class="fw-medium mb-2" style="font-size:0.85rem;color:var(--on-surface-variant);">Tài liệu đã tải lên:</p>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($materials as $mat):
                        $mime = $mat['file_type'] ?? 'default';
                        [$icon, $iconColor] = $fileIcons[$mime] ?? $fileIcons['default'];
                        $sizeKB = round(($mat['file_size'] ?? 0) / 1024);
                    ?>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                         style="background:var(--surface-container-low);border:1px solid var(--outline-variant);">
                        <span class="material-symbols-outlined" style="color:<?= $iconColor ?>;font-size:1.4rem;flex-shrink:0;"><?= $icon ?></span>
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="mb-0 fw-medium text-truncate" style="font-size:0.85rem;"><?= e($mat['title']) ?></p>
                            <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= $sizeKB ?>KB</p>
                        </div>
                        <label class="d-flex align-items-center gap-1 text-danger fw-medium" style="font-size:0.78rem;cursor:pointer;">
                            <input type="checkbox" name="delete_material[]" value="<?= $mat['id'] ?>" class="form-check-input mt-0" style="accent-color:#E53935;">
                            Xóa
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
                <hr style="border-color:var(--outline-variant);margin:1rem 0;">
            </div>
            <?php endif; ?>

            <!-- Upload mới -->
            <div class="upload-zone" id="uploadZone"
                 style="border:2px dashed var(--outline-variant);border-radius:6px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;"
                 ondragover="this.style.borderColor='var(--primary)';this.style.background='rgba(26,52,100,0.04)';event.preventDefault();"
                 ondragleave="this.style.borderColor='var(--outline-variant)';this.style.background='';"
                 ondrop="handleDrop(event)"
                 onclick="document.getElementById('fileInput').click()">
                <span class="material-symbols-outlined d-block mb-2" style="font-size:2rem;color:var(--outline);">upload_file</span>
                <p class="fw-bold mb-1" style="font-size:0.9rem;">Kéo thả file vào đây hoặc bấm để chọn</p>
                <p class="text-outline mb-0" style="font-size:0.78rem;">PDF, Word, MP3, MP4, ảnh · Tối đa 20MB/file</p>
                <input type="file" id="fileInput" name="materials[]" multiple accept=".pdf,.doc,.docx,.mp3,.wav,.mp4,.jpg,.jpeg,.png" class="d-none"
                       onchange="previewFiles(this.files)">
            </div>

            <!-- Preview files chọn -->
            <div id="filePreview" class="mt-3 d-flex flex-column gap-2"></div>

            <!-- Link video YouTube -->
            <div class="mt-3">
                <label class="form-label fw-bold mb-2 d-flex align-items-center gap-1" style="font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;color:#E53935;">smart_display</span>
                    Link video bài giảng (YouTube / Google Drive)
                </label>
                <input type="url" name="video_url"
                       class="form-control form-control-custom <?= isset($errors['video_url']) ? 'is-invalid' : '' ?>"
                       placeholder="https://youtube.com/..."
                       value="<?= e($old['video_url'] ?? '') ?>">
                <?php if (isset($errors['video_url'])): ?>
                <div class="invalid-feedback"><?= e($errors['video_url']) ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- CỘT PHẢI -->
    <div class="col-12 col-lg-4">

        <!-- Trạng thái -->
        <div class="card-custom p-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Trạng thái buổi học
            </h6>
            <?php
            $statuses = [
                'upcoming'  => ['Sắp dạy',  '#1565C0', '#E3F2FD', 'schedule'],
                'taught'    => ['Đã dạy',   '#2E7D32', '#E8F5E9', 'check_circle'],
                'cancelled' => ['Đã hủy',   '#C62828', '#FFEBEE', 'cancel'],
            ];
            $curStatus = $old['status'] ?? 'upcoming';
            ?>
            <div class="d-flex flex-column gap-2">
                <?php foreach ($statuses as $val => [$lbl, $color, $bg, $icon]): ?>
                <label class="d-flex align-items-center gap-3 p-3 rounded-3"
                       style="border:1.5px solid <?= $curStatus === $val ? $color : 'var(--outline-variant)' ?>;background:<?= $curStatus === $val ? $bg : 'transparent' ?>;cursor:pointer;transition:all .15s;">
                    <input type="radio" name="status" value="<?= $val ?>"
                           <?= $curStatus === $val ? 'checked' : '' ?>
                           class="form-check-input mt-0" style="accent-color:<?= $color ?>;">
                    <span class="material-symbols-outlined" style="color:<?= $color ?>;font-size:1.1rem;"><?= $icon ?></span>
                    <span class="fw-bold" style="color:<?= $color ?>;font-size:0.88rem;"><?= $lbl ?></span>
                </label>
                <?php endforeach; ?>
            </div>

            <hr style="border-color:var(--outline-variant);margin:1.2rem 0;">

            <!-- Nút submit -->
            <button type="submit" id="submitBtn"
                    class="btn w-100 py-3 fw-bold rounded-pill text-white"
                    style="background:var(--primary);border:none;box-shadow:0 4px 15px rgba(26,52,100,0.2);">
                <span id="submitText">
                    <span class="material-symbols-outlined fs-6 align-middle me-1"><?= $isEdit ? 'save' : 'add_circle' ?></span>
                    <?= $isEdit ? 'Lưu thay đổi' : 'Tạo bài học' ?>
                </span>
                <span id="submitSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
            </button>
            <a href="<?= url('teacher/lessons') ?>"
               class="btn w-100 py-2 fw-bold rounded-pill mt-2"
               style="background:var(--surface-container-high);color:var(--on-surface-variant);border:none;">
                Hủy bỏ
            </a>
        </div>
    </div>
</div>
</form>

<style>
.form-control-custom { border-radius:6px!important;border:1px solid var(--outline-variant)!important;padding:10px 14px!important;transition:border-color .2s,box-shadow .2s!important; }
.form-control-custom:focus { border-color:var(--primary)!important;box-shadow:0 0 0 3px rgba(26,52,100,0.1)!important; }
</style>

<script>
function previewFiles(files) { //hàm này sẽ được gọi khi người dùng chọn file mới để upload, nó sẽ hiển thị preview của các file đó trong phần #filePreview, với mỗi file sẽ có một div chứa icon tương ứng với loại file, tên file và kích thước. Đầu tiên nó sẽ xóa hết nội dung cũ trong #filePreview, sau đó duyệt qua từng file được chọn và tạo một div mới cho mỗi file, cuối cùng thêm div đó vào #filePreview để hiển thị.
    const preview = document.getElementById('filePreview');
    preview.innerHTML = '';
    [...files].forEach(f => {
        const div = document.createElement('div');
        div.className = 'd-flex align-items-center gap-3 p-2 rounded-3';
        div.style.cssText = 'background:var(--surface-container-low);border:1px solid var(--outline-variant);';
        div.innerHTML = `
            <span class="material-symbols-outlined" style="color:var(--primary);font-size:1.3rem;">attach_file</span>
            <div class="flex-grow-1 overflow-hidden">
                <p class="mb-0 fw-medium text-truncate" style="font-size:0.82rem;">${f.name}</p>
                <p class="mb-0 text-outline" style="font-size:0.72rem;">${(f.size/1024).toFixed(0)} KB</p>
            </div>`;
        preview.appendChild(div);
    });
}

function handleDrop(e) { //hàm này sẽ được gọi khi người dùng kéo thả file vào vùng upload, nó sẽ ngăn hành vi mặc định của trình duyệt khi thả file (mở file đó), sau đó thay đổi style của vùng upload để trở về trạng thái bình thường, tiếp theo lấy danh sách file từ sự kiện drop và gán cho input file ẩn để có thể submit cùng form, cuối cùng gọi hàm previewFiles để hiển thị preview của các file vừa thả.
    e.preventDefault(); 
    document.getElementById('uploadZone').style.borderColor = 'var(--outline-variant)';
    document.getElementById('uploadZone').style.background = '';
    const input = document.getElementById('fileInput');
    input.files = e.dataTransfer.files;
    previewFiles(e.dataTransfer.files);
}

document.getElementById('lessonForm').addEventListener('submit', function() { //khi form được submit, sẽ có một số thay đổi về giao diện để phản hồi lại người dùng rằng form đang được xử lý, cụ thể là sẽ disable nút submit để tránh việc bấm nhiều lần, giảm độ nổi của text trong nút submit để tạo hiệu ứng mờ đi, và hiển thị spinner loading bên cạnh text để cho biết đang có tiến trình đang diễn ra.
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    document.getElementById('submitText').style.opacity = '0.7';
    document.getElementById('submitSpinner').classList.remove('d-none');
});

// Toggle chọn/bỏ chọn tất cả lớp
function toggleAllClasses() {
    const checks = document.querySelectorAll('.class-check');
    const allChecked = [...checks].every(c => c.checked);
    checks.forEach(c => {
        c.checked = !allChecked;
        c.dispatchEvent(new Event('change'));
    });
}

// Highlight checkbox item khi check/uncheck
document.querySelectorAll('.class-check').forEach(cb => {
    cb.addEventListener('change', function() {
        const label = this.closest('.class-checkbox-item');
        if (this.checked) {
            label.style.borderColor = 'var(--primary)';
            label.style.background = 'rgba(26,52,100,0.04)';
        } else {
            label.style.borderColor = 'var(--outline-variant)';
            label.style.background = 'transparent';
        }
    });
});
</script>
