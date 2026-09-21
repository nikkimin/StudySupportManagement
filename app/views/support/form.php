<?php
/**
 * View: Tạo / Chỉnh sửa yêu cầu hỗ trợ (Student / Teacher / Guest / Admin / Manager)
 * Biến nhận từ Controller:
 *  - $allowedTypes: Danh sách các loại yêu cầu được phép tạo
 *  - $role: Vai trò hiện tại ('guest', 'student', 'teacher', 'admin', 'manager')
 *  - $courses: Danh sách khóa học đang hoạt động
 *  - $enrollments: Danh sách lớp học hiện tại của học viên (nếu là student)
 *  - $request: Dữ liệu đơn cũ nếu ở chế độ sửa
 *  - $isEdit: flag xác định chế độ chỉnh sửa
 */
$allowedTypes = $allowedTypes ?? [];
$role = $role ?? 'guest';
$courses = $courses ?? [];
$enrollments = $enrollments ?? [];
$isEdit = $isEdit ?? false;
$request = $request ?? [];

$isGuest = ($role === 'guest');
$currentType = $request['request_type'] ?? '';
?>

<style>
    .form-container-card {
        background: var(--surface-container-lowest, #ffffff);
        border-radius: 16px;
        border: 1px solid rgba(195,201,176,.15);
        box-shadow: 0 4px 30px rgba(25,29,18,.05);
    }
    .file-upload-zone {
        border: 2px dashed var(--outline-variant, #C3C9B0);
        border-radius: 12px;
        padding: 24px;
        text-align: center;
        background-color: var(--surface-container-low, #F5F7FF);
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .file-upload-zone:hover {
        border-color: var(--primary, #16538E);
        background-color: rgba(22, 83, 142, 0.02);
    }
    .preview-thumbnail {
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 6px;
        border: 1px solid var(--outline-variant, #C3C9B0);
    }
    .preview-item {
        background: var(--surface-container-lowest, #ffffff);
        border: 1px solid var(--outline-variant, rgba(195,201,176,.3));
        border-radius: 10px;
        transition: background-color 0.15s;
    }
    .preview-item:hover {
        background-color: var(--surface-container-low, #F5F7FF);
    }
    
    /* Dark Mode */
    [data-theme="dark"] .form-container-card {
        background: #111c30 !important;
        border-color: rgba(255, 255, 255, 0.08) !important;
        color: #f1f5f9;
    }
    [data-theme="dark"] .file-upload-zone {
        background-color: #162846 !important;
        border-color: rgba(255, 255, 255, 0.15) !important;
    }
    [data-theme="dark"] .preview-item {
        background-color: #162846 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #f1f5f9;
    }
    [data-theme="dark"] .form-container-card .form-control,
    [data-theme="dark"] .form-container-card .form-select {
        background-color: #182641;
        border-color: #2b3d5d;
        color: #f1f5f9;
    }
    
    /* Fade-in transitions for form fields */
    .fade-in-field {
        animation: fadeIn 0.35s cubic-bezier(0.4, 0, 0.2, 1) forwards;
    }
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-8px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="container py-4" style="max-width:960px;">
    <form method="post" action="<?= $isEdit ? url('support/edit') : url('support/create') ?>" enctype="multipart/form-data" class="form-container-card p-4">
        <?= csrfField() ?>
        
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int)$request['id'] ?>">
        <?php endif; ?>
        
        <div class="row g-4">
            <!-- CỘT 1: THÔNG TIN LOẠI YÊU CẦU & THAM SỐ ĐỘNG -->
            <div class="col-12 col-lg-6 border-end-lg pe-lg-4">
                <div class="row g-3">
                    <!-- 1. Loại yêu cầu -->
                    <div class="col-12">
                        <label class="form-label fw-semibold">Loại yêu cầu <span class="text-danger">*</span></label>
                        <select class="form-select rounded-pill" id="supportType" name="request_type" required <?= $isEdit ? 'disabled' : '' ?> style="padding: 10px 16px;">
                            <option value="">Chọn loại yêu cầu...</option>
                            <?php foreach ($allowedTypes as $value => $label): ?>
                                <option value="<?= e($value) ?>" <?= $currentType === $value ? 'selected' : '' ?>><?= e($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($isEdit): ?>
                            <!-- Gửi kèm giá trị nếu disabled -->
                            <input type="hidden" name="request_type" value="<?= e($currentType) ?>">
                        <?php endif; ?>
                    </div>

                    <!-- 2. Thông tin liên hệ cho Khách (Chỉ hiển thị nếu là Khách) -->
                    <?php if ($isGuest): ?>
                        <div class="col-12" id="guestContactFields">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control rounded-pill" name="name" required placeholder="Nguyễn Văn A" value="<?= e($request['guest_name'] ?? '') ?>" style="padding: 10px 16px;">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control rounded-pill" name="email" required placeholder="email@example.com" value="<?= e($request['guest_email'] ?? '') ?>" style="padding: 10px 16px;">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold" id="guestPhoneLabel">Số điện thoại</label>
                                    <input type="text" class="form-control rounded-pill" name="phone" id="guestPhoneInput" placeholder="0987xxxxxx" value="<?= e($request['guest_phone'] ?? '') ?>" style="padding: 10px 16px;">
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- 3. Form động cho Đăng ký học (course_registration) -->
                    <div class="col-12 d-none" id="courseRegistrationFields">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Khóa học đăng ký <span class="text-danger">*</span></label>
                                <select class="form-select rounded-pill" name="course_id" id="courseSelect" style="padding: 10px 16px;">
                                    <option value="">Chọn khóa học...</option>
                                    <?php foreach ($courses as $course): ?>
                                        <option value="<?= (int)$course['id'] ?>" <?= (int)($request['course_id'] ?? 0) === (int)$course['id'] ? 'selected' : '' ?>><?= e($course['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Ca học mong muốn</label>
                                <select class="form-select rounded-pill" name="requested_schedule" id="regScheduleSelect" style="padding: 10px 16px;">
                                    <option value="">Không cố định</option>
                                    <option value="Sáng" <?= ($request['requested_schedule'] ?? '') === 'Sáng' ? 'selected' : '' ?>>Sáng</option>
                                    <option value="Chiều" <?= ($request['requested_schedule'] ?? '') === 'Chiều' ? 'selected' : '' ?>>Chiều</option>
                                    <option value="Tối" <?= ($request['requested_schedule'] ?? '') === 'Tối' ? 'selected' : '' ?>>Tối</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 4. Form động cho Chuyển lớp (class_transfer) & Xin nghỉ học (leave_request) -->
                    <div class="col-12 d-none" id="classTransferFields">
                        <div class="row g-3">
                            <div class="col-12" id="classSelectCol">
                                <label class="form-label fw-semibold" id="classSelectLabel">Lớp học hiện tại <span class="text-danger">*</span></label>
                                <select class="form-select rounded-pill" name="current_class_id" id="classSelect" style="padding: 10px 16px;">
                                    <option value="">Chọn lớp học...</option>
                                    <?php foreach ($enrollments as $enrollment): ?>
                                        <?php if (!empty($enrollment['class_id'])): ?>
                                            <option value="<?= (int)$enrollment['class_id'] ?>" <?= (int)($request['current_class_id'] ?? 0) === (int)$enrollment['class_id'] ? 'selected' : '' ?>>
                                                <?= e($enrollment['class_name']) ?> - <?= e($enrollment['course_name']) ?>
                                            </option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12" id="transferScheduleCol">
                                <label class="form-label fw-semibold">Ca học mong muốn</label>
                                <select class="form-select rounded-pill" name="requested_schedule" id="transferScheduleSelect" style="padding: 10px 16px;">
                                    <option value="">Không cố định</option>
                                    <option value="Sáng" <?= ($request['requested_schedule'] ?? '') === 'Sáng' ? 'selected' : '' ?>>Sáng</option>
                                    <option value="Chiều" <?= ($request['requested_schedule'] ?? '') === 'Chiều' ? 'selected' : '' ?>>Chiều</option>
                                    <option value="Tối" <?= ($request['requested_schedule'] ?? '') === 'Tối' ? 'selected' : '' ?>>Tối</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- 5. Trường dành riêng cho Hỗ trợ hợp đồng -->
                    <div class="col-12 d-none" id="contractFields">
                        <label class="form-label fw-semibold">Mã hợp đồng <span class="text-danger">*</span></label>
                        <input class="form-control rounded-pill" name="contract_reference" id="contractInput" placeholder="Nhập mã hợp đồng liên quan" value="<?= e($request['contract_reference'] ?? '') ?>" style="padding: 10px 16px;">
                    </div>

                    <!-- 6. Các trường dành riêng cho Báo lỗi -->
                    <div class="col-12 d-none" id="pageUrlField">
                        <label class="form-label fw-semibold">Trang gặp lỗi</label>
                        <input class="form-control rounded-pill" name="page_url" placeholder="https://..." value="<?= e($request['page_url'] ?? '') ?>" style="padding: 10px 16px;">
                    </div>
                    <div class="col-12 d-none" id="deviceField">
                        <label class="form-label fw-semibold">Thiết bị / Trình duyệt</label>
                        <input class="form-control rounded-pill" name="device_info" placeholder="Chrome trên Windows, Safari trên iPhone..." value="<?= e($request['device_info'] ?? '') ?>" style="padding: 10px 16px;">
                    </div>
                </div>
            </div>

            <!-- CỘT 2: TIÊU ĐỀ, NỘI DUNG CHI TIẾT & FILE ĐÍNH KÈM -->
            <div class="col-12 col-lg-6 ps-lg-4">
                <div class="row g-3">
                    <!-- Tiêu đề động (Chỉ xuất hiện khi chọn Góp ý hoặc Khác) -->
                    <div class="col-12 d-none" id="titleField">
                        <label class="form-label fw-semibold">Tiêu đề yêu cầu <span class="text-danger">*</span></label>
                        <input type="text" class="form-control rounded-pill" name="title" id="titleInput" placeholder="Nhập tiêu đề tóm tắt..." value="<?= e($request['title'] ?? '') ?>" style="padding: 10px 16px;">
                    </div>

                    <!-- Nội dung chi tiết -->
                    <div class="col-12">
                        <label class="form-label fw-semibold" id="contentLabel">Nội dung chi tiết <span class="text-danger">*</span></label>
                        <textarea class="form-control" name="content" rows="5" required placeholder="Mô tả cụ thể yêu cầu hoặc vấn đề..." style="border-radius: 12px; padding: 12px; resize: none;"><?= e($request['content'] ?? '') ?></textarea>
                    </div>

                    <!-- File đính kèm cũ & mới -->
                    <div class="col-12">
                        <?php if ($isEdit && !empty($request['attachments'])): 
                            $existingFiles = json_decode($request['attachments'], true) ?: [];
                            if (!empty($existingFiles)):
                        ?>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-muted small">File đã đính kèm cũ:</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($existingFiles as $path): ?>
                                        <span class="badge bg-secondary p-2 d-inline-flex align-items-center gap-1 rounded-pill">
                                            <span class="material-symbols-outlined fs-6">insert_drive_file</span>
                                            <?= e(basename($path)) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; endif; ?>
                        
                        <label class="form-label fw-semibold">Tải lên file đính kèm <?= $isEdit ? 'mới' : '' ?> <span class="text-muted fw-normal small">(Tối đa 5 file, 10MB/file)</span></label>
                        
                        <!-- Drag & Drop Zone -->
                        <div class="file-upload-zone" id="dropzone" onclick="document.getElementById('attachmentsInput').click()">
                            <span class="material-symbols-outlined text-primary fs-2 mb-2">cloud_upload</span>
                            <p class="mb-1 fw-bold text-dark" style="font-size:0.88rem;">Nhấp để tải lên hoặc kéo thả file vào đây</p>
                            <p class="text-muted small mb-0">Hỗ trợ các file định dạng ảnh, PDF, DOC, DOCX</p>
                            <input class="d-none" type="file" id="attachmentsInput" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
                        </div>

                        <!-- File Previews Container -->
                        <div id="filePreviewContainer" class="d-flex flex-column gap-2 mt-3"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a class="btn btn-light rounded-pill px-4" href="<?= $isGuest ? url('auth/login') : url('support/requests') ?>">Hủy</a>
            <button class="btn btn-primary rounded-pill px-4 shadow-sm" type="submit" id="submitBtn"><?= $isEdit ? 'Lưu thay đổi' : 'Gửi yêu cầu' ?></button>
        </div>
    </form>
</div>

<script>
// Quản lý file đính kèm với DataTransfer trong JS để hỗ trợ xóa riêng lẻ
let selectedFilesList = [];
const attachmentsInput = document.getElementById('attachmentsInput');
const filePreviewContainer = document.getElementById('filePreviewContainer');
const dropzone = document.getElementById('dropzone');

// Xử lý xem trước file đính kèm
function updatePreviews() {
    filePreviewContainer.replaceChildren();
    
    // Đồng bộ lại danh sách files vào input element
    const dataTransfer = new DataTransfer();
    selectedFilesList.forEach(file => dataTransfer.items.add(file));
    attachmentsInput.files = dataTransfer.files;

    selectedFilesList.forEach((file, index) => {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'preview-item p-2 d-flex align-items-center justify-content-between gap-3 fade-in-field';
        
        // Cột trái: Thumbnail hoặc Icon + Tên file, kích thước
        const fileInfo = document.createElement('div');
        fileInfo.className = 'd-flex align-items-center gap-2 overflow-hidden';
        
        const sizeKB = (file.size / 1024).toFixed(1);
        const sizeStr = sizeKB > 1024 ? (sizeKB / 1024).toFixed(1) + ' MB' : sizeKB + ' KB';
        
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'preview-thumbnail';
            img.onload = () => URL.revokeObjectURL(img.src);
            fileInfo.appendChild(img);
        } else {
            const iconWrap = document.createElement('div');
            iconWrap.className = 'rounded bg-light d-flex align-items-center justify-content-center border';
            iconWrap.style.width = '48px';
            iconWrap.style.height = '48px';
            const iconSpan = document.createElement('span');
            iconSpan.className = 'material-symbols-outlined text-secondary fs-4';
            iconSpan.textContent = 'insert_drive_file';
            iconWrap.appendChild(iconSpan);
            fileInfo.appendChild(iconWrap);
        }
        
        const textContainer = document.createElement('div');
        textContainer.className = 'overflow-hidden';
        const nameDiv = document.createElement('div');
        nameDiv.className = 'fw-bold text-dark text-truncate small';
        nameDiv.style.maxWidth = '250px';
        nameDiv.textContent = file.name;
        const sizeDiv = document.createElement('div');
        sizeDiv.className = 'text-muted small';
        sizeDiv.textContent = sizeStr;
        textContainer.appendChild(nameDiv);
        textContainer.appendChild(sizeDiv);
        fileInfo.appendChild(textContainer);
        itemDiv.appendChild(fileInfo);
        
        // Cột phải: Nút xóa
        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-link text-danger p-1 d-inline-flex align-items-center border-0 bg-transparent';
        const delSpan = document.createElement('span');
        delSpan.className = 'material-symbols-outlined';
        delSpan.textContent = 'delete';
        removeBtn.appendChild(delSpan);
        removeBtn.addEventListener('click', () => {
            selectedFilesList.splice(index, 1);
            updatePreviews();
        });
        itemDiv.appendChild(removeBtn);
        
        filePreviewContainer.appendChild(itemDiv);
    });
}

// Bắt sự kiện file selection
attachmentsInput.addEventListener('change', function(e) {
    const files = Array.from(this.files);
    
    // Validate file count (Tối đa 5 file)
    if (selectedFilesList.length + files.length > 5) {
        alert('Bạn chỉ được đính kèm tối đa 5 file.');
        return;
    }
    
    // Validate dung lượng (Tối đa 10MB/file)
    for(let file of files) {
        if (file.size > 10 * 1024 * 1024) {
            alert(`File "${file.name}" vượt quá kích thước cho phép (10MB).`);
            return;
        }
    }
    
    selectedFilesList = selectedFilesList.concat(files);
    updatePreviews();
});

// Drag & drop logic
dropzone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropzone.style.borderColor = 'var(--primary, #16538E)';
    dropzone.style.backgroundColor = 'rgba(22, 83, 142, 0.04)';
});

dropzone.addEventListener('dragleave', () => {
    dropzone.style.borderColor = 'var(--outline-variant, #C3C9B0)';
    dropzone.style.backgroundColor = 'var(--surface-container-low, #F5F7FF)';
});

dropzone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropzone.style.borderColor = 'var(--outline-variant, #C3C9B0)';
    dropzone.style.backgroundColor = 'var(--surface-container-low, #F5F7FF)';
    
    const files = Array.from(e.dataTransfer.files);
    
    // Filter by allowed mime types / extensions
    const allowedExtensions = ['.jpg', '.jpeg', '.png', '.webp', '.pdf', '.doc', '.docx'];
    const filteredFiles = files.filter(file => {
        const ext = file.name.substring(file.name.lastIndexOf('.')).toLowerCase();
        return allowedExtensions.includes(ext);
    });
    
    if (filteredFiles.length !== files.length) {
        alert('Một số file không đúng định dạng cho phép.');
    }
    
    if (selectedFilesList.length + filteredFiles.length > 5) {
        alert('Bạn chỉ được đính kèm tối đa 5 file.');
        return;
    }
    
    for(let file of filteredFiles) {
        if (file.size > 10 * 1024 * 1024) {
            alert(`File "${file.name}" vượt quá kích thước cho phép (10MB).`);
            return;
        }
    }
    
    selectedFilesList = selectedFilesList.concat(filteredFiles);
    updatePreviews();
});

// Hiển thị động theo loại với transition mượt
function showField(el) {
    if (!el) return;
    el.classList.remove('d-none');
    el.classList.add('fade-in-field');
}

function hideField(el) {
    if (!el) return;
    el.classList.add('d-none');
    el.classList.remove('fade-in-field');
}

function handleTypeChange(selectedType) {
    // Các phần tử giao diện
    const titleField = document.getElementById('titleField');
    const courseRegistrationFields = document.getElementById('courseRegistrationFields');
    const classTransferFields = document.getElementById('classTransferFields');
    const contractFields = document.getElementById('contractFields');
    const pageUrlField = document.getElementById('pageUrlField');
    const deviceField = document.getElementById('deviceField');
    
    const titleInput = document.getElementById('titleInput');
    const courseSelect = document.getElementById('courseSelect');
    const classSelect = document.getElementById('classSelect');
    const contractInput = document.getElementById('contractInput');
    const contentLabel = document.getElementById('contentLabel');
    
    const guestPhoneInput = document.getElementById('guestPhoneInput');
    const guestPhoneLabel = document.getElementById('guestPhoneLabel');

    const classSelectCol = document.getElementById('classSelectCol');
    const transferScheduleCol = document.getElementById('transferScheduleCol');
    const classSelectLabel = document.getElementById('classSelectLabel');

    // Ẩn tất cả mặc định
    hideField(titleField);
    hideField(courseRegistrationFields);
    hideField(classTransferFields);
    hideField(contractFields);
    hideField(pageUrlField);
    hideField(deviceField);
    
    function setLabel(labelEl, text, isRequired = false) {
        if (!labelEl) return;
        labelEl.replaceChildren();
        labelEl.append(document.createTextNode(text));
        if (isRequired) {
            const star = document.createElement('span');
            star.className = 'text-danger';
            star.textContent = ' *';
            labelEl.append(star);
        }
    }

    // Tắt required mặc định
    titleInput.required = false;
    if (courseSelect) courseSelect.required = false;
    if (classSelect) classSelect.required = false;
    contractInput.required = false;
    setLabel(contentLabel, 'Nội dung chi tiết', true);
    
    if (guestPhoneInput && guestPhoneLabel) {
        guestPhoneInput.required = false;
        setLabel(guestPhoneLabel, 'Số điện thoại', false);
    }

    if (classSelectCol) classSelectCol.className = 'col-12';
    if (transferScheduleCol) transferScheduleCol.hidden = false;
    if (classSelectLabel) setLabel(classSelectLabel, 'Lớp học hiện tại', true);

    // Hiển thị động theo loại
    if (selectedType === 'feedback' || selectedType === 'other') {
        showField(titleField);
        titleInput.required = true;
    } else if (selectedType === 'course_registration') {
        showField(courseRegistrationFields);
        if (courseSelect) courseSelect.required = true;
        setLabel(contentLabel, 'Ghi chú / Mục tiêu học tập', false);
        if (guestPhoneInput && guestPhoneLabel) {
            guestPhoneInput.required = true;
            setLabel(guestPhoneLabel, 'Số điện thoại', true);
        }
    } else if (selectedType === 'class_transfer') {
        showField(classTransferFields);
        if (classSelect) classSelect.required = true;
        if (classSelectCol) classSelectCol.className = 'col-md-6';
        setLabel(contentLabel, 'Lý do xin chuyển lớp', true);
    } else if (selectedType === 'leave_request') {
        showField(classTransferFields);
        if (classSelect) classSelect.required = true;
        if (classSelectLabel) setLabel(classSelectLabel, 'Lớp học muốn xin nghỉ', true);
        if (classSelectCol) classSelectCol.className = 'col-12';
        if (transferScheduleCol) transferScheduleCol.hidden = true;
        setLabel(contentLabel, 'Lý do xin nghỉ học & Buổi xin nghỉ (Ngày/Ca)', true);
    } else if (selectedType === 'contract_support') {
        showField(contractFields);
        contractInput.required = true;
    } else if (selectedType === 'error_report') {
        showField(pageUrlField);
        showField(deviceField);
    }
}

// Bắt sự kiện thay đổi loại yêu cầu
document.getElementById('supportType').addEventListener('change', function() {
    handleTypeChange(this.value);
});

// Chạy xử lý ban đầu khi load trang (đặc biệt hữu ích khi ở chế độ Edit)
document.addEventListener('DOMContentLoaded', function() {
    const selectedType = document.getElementById('supportType').value;
    if (selectedType) {
        handleTypeChange(selectedType);
    }
});
</script>
