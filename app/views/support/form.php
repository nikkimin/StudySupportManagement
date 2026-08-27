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

<div class="container py-5" style="max-width:820px;">
    <div class="mb-4">
        <h1 class="h3 fw-bold"><?= $isEdit ? 'Chỉnh sửa yêu cầu hỗ trợ' : 'Tạo yêu cầu hỗ trợ' ?></h1>
        <p class="text-muted mb-0">Vui lòng điền đầy đủ thông tin để trung tâm hỗ trợ bạn tốt nhất.</p>
    </div>
    
    <form method="post" action="<?= $isEdit ? url('support/edit') : url('support/create') ?>" enctype="multipart/form-data" class="card border-0 shadow-sm p-4">
        <?= csrfField() ?>
        
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= (int)$request['id'] ?>">
        <?php endif; ?>
        
        <div class="row g-3">
            <!-- 1. Loại yêu cầu -->
            <div class="col-12">
                <label class="form-label fw-semibold">Loại yêu cầu <span class="text-danger">*</span></label>
                <select class="form-select" id="supportType" name="request_type" required <?= $isEdit ? 'disabled' : '' ?>>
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
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Họ và tên <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="name" required placeholder="Nguyễn Văn A" value="<?= e($request['guest_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" name="email" required placeholder="email@example.com" value="<?= e($request['guest_email'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" id="guestPhoneLabel">Số điện thoại</label>
                            <input type="text" class="form-control" name="phone" id="guestPhoneInput" placeholder="0987xxxxxx" value="<?= e($request['guest_phone'] ?? '') ?>">
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- 3. Tiêu đề động (Chỉ xuất hiện khi chọn Góp ý hoặc Khác) -->
            <div class="col-12" id="titleField" hidden>
                <label class="form-label fw-semibold">Tiêu đề yêu cầu <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="title" id="titleInput" placeholder="Nhập tiêu đề tóm tắt yêu cầu..." value="<?= e($request['title'] ?? '') ?>">
            </div>

            <!-- 4. Form động cho Đăng ký học (course_registration) -->
            <div class="col-12" id="courseRegistrationFields" hidden>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Khóa học đăng ký <span class="text-danger">*</span></label>
                        <select class="form-select" name="course_id" id="courseSelect">
                            <option value="">Chọn khóa học...</option>
                            <?php foreach ($courses as $course): ?>
                                <option value="<?= (int)$course['id'] ?>" <?= (int)($request['course_id'] ?? 0) === (int)$course['id'] ? 'selected' : '' ?>><?= e($course['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Ca học mong muốn</label>
                        <select class="form-select" name="requested_schedule" id="regScheduleSelect">
                            <option value="">Không cố định</option>
                            <option value="Sáng" <?= ($request['requested_schedule'] ?? '') === 'Sáng' ? 'selected' : '' ?>>Sáng</option>
                            <option value="Chiều" <?= ($request['requested_schedule'] ?? '') === 'Chiều' ? 'selected' : '' ?>>Chiều</option>
                            <option value="Tối" <?= ($request['requested_schedule'] ?? '') === 'Tối' ? 'selected' : '' ?>>Tối</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 5. Form động cho Chuyển lớp (class_transfer) & Xin nghỉ học (leave_request) -->
            <div class="col-12" id="classTransferFields" hidden>
                <div class="row g-3">
                    <div class="col-md-6" id="classSelectCol">
                        <label class="form-label fw-semibold" id="classSelectLabel">Lớp học hiện tại <span class="text-danger">*</span></label>
                        <select class="form-select" name="current_class_id" id="classSelect">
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
                    <div class="col-md-6" id="transferScheduleCol">
                        <label class="form-label fw-semibold">Ca học mong muốn</label>
                        <select class="form-select" name="requested_schedule" id="transferScheduleSelect">
                            <option value="">Không cố định</option>
                            <option value="Sáng" <?= ($request['requested_schedule'] ?? '') === 'Sáng' ? 'selected' : '' ?>>Sáng</option>
                            <option value="Chiều" <?= ($request['requested_schedule'] ?? '') === 'Chiều' ? 'selected' : '' ?>>Chiều</option>
                            <option value="Tối" <?= ($request['requested_schedule'] ?? '') === 'Tối' ? 'selected' : '' ?>>Tối</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- 6. Trường dành riêng cho Hỗ trợ hợp đồng -->
            <div class="col-12" id="contractFields" hidden>
                <label class="form-label fw-semibold">Mã hợp đồng <span class="text-danger">*</span></label>
                <input class="form-control" name="contract_reference" id="contractInput" placeholder="Nhập mã hợp đồng liên quan" value="<?= e($request['contract_reference'] ?? '') ?>">
            </div>

            <!-- 7. Các trường dành riêng cho Báo lỗi -->
            <div class="col-md-6" id="pageUrlField" hidden>
                <label class="form-label fw-semibold">Trang gặp lỗi</label>
                <input class="form-control" name="page_url" placeholder="https://..." value="<?= e($request['page_url'] ?? '') ?>">
            </div>
            <div class="col-md-6" id="deviceField" hidden>
                <label class="form-label fw-semibold">Thiết bị / Trình duyệt</label>
                <input class="form-control" name="device_info" placeholder="Ví dụ: Chrome trên Windows, Safari trên iPhone..." value="<?= e($request['device_info'] ?? '') ?>">
            </div>

            <!-- 8. Nội dung chi tiết -->
            <div class="col-12">
                <label class="form-label fw-semibold" id="contentLabel">Nội dung chi tiết <span class="text-danger">*</span></label>
                <textarea class="form-control" name="content" rows="6" required placeholder="Mô tả cụ thể yêu cầu hoặc vấn đề bạn đang gặp phải..."><?= e($request['content'] ?? '') ?></textarea>
            </div>

            <!-- 9. File đính kèm cũ & mới -->
            <div class="col-12">
                <?php if ($isEdit && !empty($request['attachments'])): 
                    $existingFiles = json_decode($request['attachments'], true) ?: [];
                    if (!empty($existingFiles)):
                ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold text-muted">File đã đính kèm cũ:</label>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($existingFiles as $path): ?>
                                <span class="badge bg-secondary p-2 d-inline-flex align-items-center gap-1">
                                    <span class="material-symbols-outlined fs-6">insert_drive_file</span>
                                    <?= e(basename($path)) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; endif; ?>
                
                <label class="form-label fw-semibold">Tải lên file đính kèm <?= $isEdit ? 'mới (nếu muốn thêm)' : '' ?> <span class="text-muted fw-normal">(Tối đa 5 file, 10MB/file)</span></label>
                <input class="form-control" type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a class="btn btn-light" href="<?= $isGuest ? url('auth/login') : url('support/requests') ?>">Hủy</a>
            <button class="btn btn-primary px-4" type="submit"><?= $isEdit ? 'Lưu thay đổi' : 'Gửi yêu cầu' ?></button>
        </div>
    </form>
</div>

<script>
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
    titleField.hidden = true;
    courseRegistrationFields.hidden = true;
    classTransferFields.hidden = true;
    contractFields.hidden = true;
    pageUrlField.hidden = true;
    deviceField.hidden = true;
    
    // Tắt required mặc định
    titleInput.required = false;
    if (courseSelect) courseSelect.required = false;
    if (classSelect) classSelect.required = false;
    contractInput.required = false;
    contentLabel.innerHTML = 'Nội dung chi tiết <span class="text-danger">*</span>';
    
    if (guestPhoneInput && guestPhoneLabel) {
        guestPhoneInput.required = false;
        guestPhoneLabel.innerHTML = 'Số điện thoại';
    }

    if (classSelectCol) classSelectCol.className = 'col-md-6';
    if (transferScheduleCol) transferScheduleCol.hidden = false;
    if (classSelectLabel) classSelectLabel.innerHTML = 'Lớp học hiện tại <span class="text-danger">*</span>';

    // Hiển thị động theo loại
    if (selectedType === 'feedback' || selectedType === 'other') {
        titleField.hidden = false;
        titleInput.required = true;
    } else if (selectedType === 'course_registration') {
        courseRegistrationFields.hidden = false;
        if (courseSelect) courseSelect.required = true;
        contentLabel.innerHTML = 'Ghi chú / Mục tiêu học tập';
        if (guestPhoneInput && guestPhoneLabel) {
            guestPhoneInput.required = true;
            guestPhoneLabel.innerHTML = 'Số điện thoại <span class="text-danger">*</span>';
        }
    } else if (selectedType === 'class_transfer') {
        classTransferFields.hidden = false;
        if (classSelect) classSelect.required = true;
        contentLabel.innerHTML = 'Lý do xin chuyển lớp <span class="text-danger">*</span>';
    } else if (selectedType === 'leave_request') {
        classTransferFields.hidden = false;
        if (classSelect) classSelect.required = true;
        if (classSelectLabel) classSelectLabel.innerHTML = 'Lớp học muốn xin nghỉ <span class="text-danger">*</span>';
        if (classSelectCol) classSelectCol.className = 'col-12';
        if (transferScheduleCol) transferScheduleCol.hidden = true;
        contentLabel.innerHTML = 'Lý do xin nghỉ học & Buổi xin nghỉ (Ngày/Ca) <span class="text-danger">*</span>';
    } else if (selectedType === 'contract_support') {
        contractFields.hidden = false;
        contractInput.required = true;
    } else if (selectedType === 'error_report') {
        pageUrlField.hidden = false;
        deviceField.hidden = false;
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
