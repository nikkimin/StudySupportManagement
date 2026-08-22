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



<?php
// Tự động load danh sách ca học của các lớp để tính buổi dạy
$db = \Database::getInstance();
$classIdsList = array_column($myClasses, 'id');
$allSessions = [];
if (!empty($classIdsList)) {
    $placeholders = implode(',', array_fill(0, count($classIdsList), '?'));
    $allSessions = $db->query(
        "SELECT id, class_id, session_date, start_time, end_time, status, topic
         FROM class_sessions
         WHERE class_id IN ($placeholders)
         ORDER BY session_date ASC, start_time ASC",
        $classIdsList
    );
}

$sessionsByClass = [];
foreach ($allSessions as $s) {
    $sessionsByClass[(int)$s['class_id']][] = $s;
}
?>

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

            <?php $selectedCourseId = (int)($old['course_id'] ?? ($lesson['course_id'] ?? 0)); ?>
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                    Khóa học <span class="text-danger">*</span>
                </label>
                <?php if (isset($errors['course_id'])): ?>
                <div class="text-danger mb-2" style="font-size:0.82rem;"><?= e($errors['course_id']) ?></div>
                <?php endif; ?>
                <select name="course_id" id="courseSelect" class="form-select form-control-custom shadow-sm" required>
                    <option value="">Chọn khóa học...</option>
                    <?php foreach (($courses ?? []) as $course): ?>
                    <option value="<?= (int)$course['id'] ?>" <?= $selectedCourseId === (int)$course['id'] ? 'selected' : '' ?>>
                        <?= e($course['name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Chọn lớp -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">
                    Chọn lớp học <span class="text-muted fw-normal" style="font-size:0.78rem;">(tối đa 3 lớp trong cùng khóa học)</span> <span class="text-danger">*</span>
                </label>
                <?php if (isset($errors['class_ids'])): ?>
                <div class="text-danger mb-2" style="font-size:0.82rem;"><?= e($errors['class_ids']) ?></div>
                <?php endif; ?>
                <?php if (isset($errors['class_id'])): ?>
                <div class="text-danger mb-2" style="font-size:0.82rem;"><?= e($errors['class_id']) ?></div>
                <?php endif; ?>
                
                <?php
                // Lấy danh sách class_ids đã chọn
                $selectedIds = [];
                if (!empty($old['class_ids']) && is_array($old['class_ids'])) {
                    $selectedIds = array_map('intval', $old['class_ids']);
                } elseif (!empty($old['class_id'])) {
                    $selectedIds = [(int)$old['class_id']];
                } elseif (!empty($_GET['class_id'])) {
                    $selectedIds = [(int)$_GET['class_id']];
                }
                ?>
                <div class="dropdown" id="classDropdownWrapper">
                        <button class="btn form-control form-control-custom text-start d-flex justify-content-between align-items-center shadow-sm"
                            type="button" id="classDropdownBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" style="border-radius: 8px; border-color: var(--outline-variant); font-size: 0.88rem; padding: 10px 16px;">
                        <span id="selectedClassesText" style="max-width: 90%;white-space:pre-line;overflow-wrap:anywhere;line-height:1.4;">Chọn lớp học...</span>
                        <span class="material-symbols-outlined fs-6">arrow_drop_down</span>
                    </button>
                    <div class="dropdown-menu p-3 shadow-lg rounded-3 w-100" aria-labelledby="classDropdownBtn" style="max-height: 300px; overflow-y: auto; border: 1px solid var(--outline-variant);">
                        <!-- Search input -->
                        <div class="input-group input-group-sm mb-3">
                            <span class="input-group-text" style="background:transparent; border-right:none;"><span class="material-symbols-outlined" style="font-size:1.1rem;">search</span></span>
                            <input type="text" id="classSearchInput" class="form-control" placeholder="Tìm kiếm lớp..." style="border-left:none;">
                        </div>
                        
                        <div id="classCheckboxList" class="d-flex flex-column gap-1">
                            <?php foreach ($myClasses as $cls):
                                $isChecked = in_array((int)$cls['id'], $selectedIds);
                            ?>
                            <div class="form-check py-1 class-option-item rounded px-2" data-name="<?= e(strtolower($cls['name'])) ?>" data-course-id="<?= (int)$cls['course_id'] ?>" style="transition: background 0.15s;">
                                <input type="checkbox" name="class_ids[]" value="<?= $cls['id'] ?>"
                                       <?= $isChecked ? 'checked' : '' ?>
                                       class="form-check-input class-check-dropdown" id="cls-check-<?= $cls['id'] ?>" style="width: 16px; height: 16px; accent-color: var(--primary);">
                                <label class="form-check-label fw-bold cursor-pointer w-100 ps-1" for="cls-check-<?= $cls['id'] ?>" style="font-size:0.85rem; color: var(--on-surface);">
                                    <?= e($cls['name']) ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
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

            <!-- Buổi dạy -->
            <div class="mb-4">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Chọn buổi dạy <span class="text-danger">*</span></label>
                <div id="sessionSelectsContainer" class="d-flex flex-column gap-3">
                    <div class="text-muted" style="font-size:0.85rem;">Vui lòng chọn lớp học trước...</div>
                </div>
                <?php if (isset($errors['session_index']) || isset($errors['session_indices'])): ?>
                <div class="text-danger mt-2" style="font-size:0.82rem;"><?= e($errors['session_index'] ?? $errors['session_indices']) ?></div>
                <?php endif; ?>
            </div>

            <!-- Nội dung giáo án -->
            <div class="mb-0">
                <label class="form-label fw-bold mb-2" style="font-size:0.9rem;">Nội dung / Giáo án</label>
                <textarea name="content" rows="6"
                          class="form-control form-control-custom shadow-sm"
                          placeholder="Mô tả nội dung buổi học, mục tiêu, hoạt động trong lớp..."><?= e($old['content'] ?? '') ?></textarea>
            </div>
        </div>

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

    <!-- CỘT PHẢI -->
    <div class="col-12 col-lg-4">

        <!-- Trạng thái theo buổi dạy -->
        <div class="card-custom p-4">
            <h6 class="fw-bolder text-outline text-uppercase mb-3" style="font-size:0.72rem;letter-spacing:1px;">
                Trạng thái theo buổi dạy
            </h6>
            <p class="text-muted mb-3" style="font-size:0.78rem;">Mỗi lớp và ca học có thể có trạng thái riêng.</p>
            <div id="statusSelectsContainer" class="d-flex flex-column gap-3">
                <div class="text-muted" style="font-size:0.85rem;">Vui lòng chọn lớp học trước...</div>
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
            <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/lessons') ?>"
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

const sessionsByClass = <?= json_encode($sessionsByClass ?? []) ?>;
const initialSessionIndices = <?= json_encode($old['session_indices'] ?? []) ?>;
const initialStatusIndices = <?= json_encode($old['status_indices'] ?? []) ?>;

function filterClassesByCourse() {
    const courseSelect = document.getElementById('courseSelect');
    const courseId = courseSelect ? courseSelect.value : '';
    document.querySelectorAll('.class-option-item').forEach(item => {
        const matches = !courseId || item.dataset.courseId === courseId;
        item.style.setProperty('display', matches ? 'block' : 'none', 'important');
        if (!matches) {
            const checkbox = item.querySelector('.class-check-dropdown');
            if (checkbox) checkbox.checked = false;
        }
    });
    updateSessionDropdown();
}

function updateSessionDropdown() {
    const container = document.getElementById('sessionSelectsContainer');
    if (!container) return;

    const checkedBoxes = document.querySelectorAll('.class-check-dropdown:checked');
    const selectedIds = Array.from(checkedBoxes).map(cb => parseInt(cb.value));

    if (selectedIds.length > 3) {
        checkedBoxes[selectedIds.length - 1].checked = false;
        return updateSessionDropdown();
    }

    container.innerHTML = '';

    const statusContainer = document.getElementById('statusSelectsContainer');
    if (statusContainer) statusContainer.innerHTML = '';

    if (selectedIds.length === 0) {
        const empty = document.createElement('div');
        empty.className = 'text-muted';
        empty.style.fontSize = '0.85rem';
        empty.textContent = 'Vui lòng chọn lớp học trước...';
        container.appendChild(empty);
        if (statusContainer) statusContainer.innerHTML = '<div class="text-muted" style="font-size:0.85rem;">Vui lòng chọn lớp học trước...</div>';
        
        const selectedTextEl = document.getElementById('selectedClassesText');
        if (selectedTextEl) selectedTextEl.textContent = 'Chọn lớp học...';
        return;
    }

    // Update selected text
    const names = Array.from(checkedBoxes).map(cb => cb.closest('.class-option-item').querySelector('label').textContent.trim());
    const selectedTextEl = document.getElementById('selectedClassesText');
    if (selectedTextEl) selectedTextEl.textContent = names.join('\n');

    selectedIds.forEach(cid => {
        const sessions = sessionsByClass[cid] || [];
        const select = document.createElement('select');
        select.name = `session_indices[${cid}]`;
        select.className = 'form-select form-control-custom shadow-sm';
        select.required = true;
        const classItem = document.querySelector(`.class-check-dropdown[value="${cid}"]`).closest('.class-option-item');
        const label = document.createElement('label');
        label.className = 'form-label fw-bold mb-1';
        label.style.fontSize = '0.82rem';
        label.textContent = classItem.querySelector('label').textContent.trim();
        const wrapper = document.createElement('div');
        wrapper.appendChild(label);
        wrapper.appendChild(select);
        container.appendChild(wrapper);

        if (statusContainer) {
            const statusWrapper = document.createElement('div');
            const statusLabel = document.createElement('label');
            statusLabel.className = 'form-label fw-bold mb-1';
            statusLabel.style.fontSize = '0.82rem';
            statusLabel.textContent = label.textContent;
            const statusSelect = document.createElement('select');
            statusSelect.name = `status_indices[${cid}]`;
            statusSelect.className = 'form-select form-control-custom shadow-sm';
            statusSelect.required = true;
            [['upcoming', 'Sắp dạy'], ['taught', 'Đã dạy'], ['cancelled', 'Đã hủy']].forEach(([value, text]) => {
                const option = document.createElement('option');
                option.value = value;
                option.textContent = text;
                statusSelect.appendChild(option);
            });
            statusSelect.value = initialStatusIndices[cid] || 'upcoming';
            statusWrapper.appendChild(statusLabel);
            statusWrapper.appendChild(statusSelect);
            statusContainer.appendChild(statusWrapper);
        }
        if (sessions.length === 0) {
            const opt = document.createElement('option');
            opt.value = '';
            opt.textContent = 'Lớp này chưa có lịch học nào.';
            select.appendChild(opt);
        } else {
            sessions.forEach((s, idx) => {
                const opt = document.createElement('option');
                opt.value = idx;
                const d = new Date(`${s.session_date}T00:00:00`);
                const dateStr = `${String(d.getDate()).padStart(2, '0')}/${String(d.getMonth() + 1).padStart(2, '0')}/${d.getFullYear()}`;
                opt.textContent = `Buổi ${idx + 1} (${dateStr})`;
                select.appendChild(opt);
            });
            const initialIndex = Number(initialSessionIndices[cid] ?? -1);
            if (initialIndex >= 0 && sessions[initialIndex]) select.value = String(initialIndex);
        }
    });
}

// Bind search input filtering
const searchInput = document.getElementById('classSearchInput');
if (searchInput) {
    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        document.querySelectorAll('.class-option-item').forEach(item => {
            const name = item.getAttribute('data-name');
            if (name.includes(q)) {
                item.style.setProperty('display', 'block', 'important');
            } else {
                item.style.setProperty('display', 'none', 'important');
            }
        });
    });
}

const courseSelect = document.getElementById('courseSelect');
if (courseSelect) courseSelect.addEventListener('change', filterClassesByCourse);

// Bind dropdown checkbox change
document.querySelectorAll('.class-check-dropdown').forEach(cb => {
    cb.addEventListener('change', function() {
        const item = this.closest('.class-option-item');
        if (this.checked) {
            item.style.backgroundColor = 'rgba(26,52,100,0.06)';
        } else {
            item.style.backgroundColor = 'transparent';
        }
        updateSessionDropdown();
    });
});

// Run initial loading
document.addEventListener('DOMContentLoaded', function () {
    // Style checked items initially
    document.querySelectorAll('.class-check-dropdown:checked').forEach(cb => {
        const item = cb.closest('.class-option-item');
        if (item) item.style.backgroundColor = 'rgba(26,52,100,0.06)';
    });
    updateSessionDropdown();
    filterClassesByCourse();
});
</script>
