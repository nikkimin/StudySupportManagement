<?php
$old = $old ?? [];
$errors = $errors ?? [];
$users = $users ?? [];
$contract = $contract ?? [];

// Helper để lấy content cũ
$oldContent = isset($old['content']) ? (is_array($old['content']) ? $old['content'] : json_decode($old['content'], true)) : [];
?>
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= url('admin/contracts') ?>" class="btn btn-light rounded-circle p-2"><span class="material-symbols-outlined">arrow_back</span></a>
    <h2 class="fw-bolder mb-0">Chỉnh sửa Hợp đồng / Đơn</h2>
</div>

<div class="card p-4">
    <form action="<?= url('admin/contracts/edit/' . $contract['id']) ?>" method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-bold">Người dùng <span class="text-danger">*</span></label>
                <select name="user_id" class="form-select <?= isset($errors['user_id']) ? 'is-invalid' : '' ?>" required>
                    <option value="">-- Chọn người dùng --</option>
                    <?php foreach ($users as $u): ?>
                        <option value="<?= $u['id'] ?>" <?= ($old['user_id'] ?? '') == $u['id'] ? 'selected' : '' ?>>
                            <?= e($u['full_name']) ?> (<?= $u['role'] ?>) - <?= e($u['email']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['user_id'])): ?><div class="invalid-feedback"><?= $errors['user_id'] ?></div><?php endif; ?>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold">Loại hợp đồng <span class="text-danger">*</span></label>
                <select name="type" class="form-select <?= isset($errors['type']) ? 'is-invalid' : '' ?>" required>
                    <option value="" disabled selected>-- Chọn loại --</option>
                    <option value="service" <?= ($old['type'] ?? '') == 'service' ? 'selected' : '' ?>>Hợp đồng dịch vụ</option>
                    <option value="labor" <?= ($old['type'] ?? '') == 'labor' ? 'selected' : '' ?>>Hợp đồng lao động</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label fw-bold">Ghi chú</label>
                <textarea name="note" class="form-control form-control-custom <?= isset($errors['note']) ? 'is-invalid' : '' ?>" rows="3" placeholder="Nhập ghi chú..."><?= e($old['note'] ?? '') ?></textarea>
                <?php if (isset($errors['note'])): ?>
                    <div class="invalid-feedback"><?= e($errors['note']) ?></div>
                <?php endif; ?>
            </div>
            <div class="col-md-12">
                <label class="form-label fw-bold">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="draft" <?= ($old['status'] ?? '') == 'draft' ? 'selected' : '' ?>>Bản nháp</option>
                    <option value="signed" <?= ($old['status'] ?? '') == 'signed' ? 'selected' : '' ?>>Đã ký</option>
                    <option value="terminated" <?= ($old['status'] ?? '') == 'terminated' ? 'selected' : '' ?>>Đã chấm dứt</option>
                </select>
            </div>

            <!-- Trường dành cho hợp đồng dịch vụ -->
            <div class="col-md-12" id="service_fields" style="display: none;">
                <div class="card bg-light mt-3 border-0">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 text-primary">Thông tin Hợp đồng Dịch vụ</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Tên chương trình đào tạo</label>
                                <input type="text" name="content[training_program]" class="form-control" value="<?= e($oldContent['training_program'] ?? '') ?>" placeholder="VD: IELTS 6.5+, Giao tiếp cơ bản...">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Hình thức đào tạo</label>
                                <input type="text" name="content[training_form]" class="form-control" value="<?= e($oldContent['training_form'] ?? 'Tập trung hoặc không tập trung (offline hoặc online)') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số buổi học (tối thiểu)</label>
                                <input type="number" name="content[total_sessions]" class="form-control" value="<?= e($oldContent['total_sessions'] ?? '') ?>" placeholder="VD: 40">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mục tiêu đầu ra</label>
                                <input type="text" name="content[study_goal]" class="form-control" value="<?= e($oldContent['study_goal'] ?? '') ?>" placeholder="VD: IELTS 6.5, TOEIC 700...">
                            </div>
                            
                            <h6 class="fw-bold mt-4 mb-2 text-primary">Thanh toán</h6>
                            <div class="col-md-6">
                                <label class="form-label">Tổng giá trị HĐ (VNĐ)</label>
                                <input type="text" name="content[contract_value]" class="form-control" value="<?= e($oldContent['contract_value'] ?? '') ?>" placeholder="VD: 15.000.000">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tổng giá trị HĐ (Bằng chữ)</label>
                                <input type="text" name="content[contract_value_words]" class="form-control" value="<?= e($oldContent['contract_value_words'] ?? '') ?>" placeholder="VD: Mười lăm triệu đồng chẵn">
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">Lần 1: Số tiền (VNĐ)</label>
                                <input type="text" name="content[payment_1_amount]" class="form-control" value="<?= e($oldContent['payment_1_amount'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lần 1: Bằng chữ</label>
                                <input type="text" name="content[payment_1_words]" class="form-control" value="<?= e($oldContent['payment_1_words'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lần 1: Ngày (VD: 01/01/2026)</label>
                                <input type="text" name="content[payment_1_date]" class="form-control" value="<?= e($oldContent['payment_1_date'] ?? '') ?>">
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label">Lần 2: Số tiền (VNĐ)</label>
                                <input type="text" name="content[payment_2_amount]" class="form-control" value="<?= e($oldContent['payment_2_amount'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lần 2: Bằng chữ</label>
                                <input type="text" name="content[payment_2_words]" class="form-control" value="<?= e($oldContent['payment_2_words'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Lần 2: Ngày (VD: 01/02/2026)</label>
                                <input type="text" name="content[payment_2_date]" class="form-control" value="<?= e($oldContent['payment_2_date'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trường dành cho hợp đồng lao động -->
            <div class="col-md-12" id="labor_fields" style="display: none;">
                <div class="card bg-light mt-3 border-0">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3 text-primary">Thông tin Hợp đồng Lao động</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Loại hợp đồng lao động</label>
                                <input type="text" name="content[labor_type]" class="form-control" value="<?= e($oldContent['labor_type'] ?? 'Có thời hạn') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Chức danh chuyên môn</label>
                                <input type="text" name="content[professional_title]" class="form-control" value="<?= e($oldContent['professional_title'] ?? '') ?>" placeholder="VD: Cử nhân Sư phạm Tiếng Anh">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Chức vụ / Vị trí</label>
                                <input type="text" name="content[job_position]" class="form-control" value="<?= e($oldContent['job_position'] ?? 'Giáo viên/Trợ giảng') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Trách nhiệm công tác</label>
                                <input type="text" name="content[responsibilities]" class="form-control" value="<?= e($oldContent['responsibilities'] ?? 'Các hoạt động dự giờ, đào tạo, giảng dạy và các hoạt động ngoại khóa theo sự phân công của Trung tâm.') ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Thời giờ làm việc</label>
                                <input type="text" name="content[working_hours]" class="form-control" value="<?= e($oldContent['working_hours'] ?? 'Theo yêu cầu công việc và sự thỏa thuận giữa hai bên.') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Hiệu lực từ ngày (VD: 01/08/2025)</label>
                                <input type="text" name="content[effective_date]" class="form-control" value="<?= e($oldContent['effective_date'] ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Ngày ký (VD: 01/08/2025)</label>
                                <input type="text" name="content[signing_date]" class="form-control" value="<?= e($oldContent['signing_date'] ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 text-end">
                <button type="submit" class="btn btn-primary px-4 fw-bold">Cập nhật</button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const typeSelect = document.querySelector('select[name="type"]');
    const serviceFields = document.getElementById('service_fields');
    const laborFields = document.getElementById('labor_fields');

    function toggleFields() {
        if (typeSelect.value === 'service') {
            serviceFields.style.display = 'block';
            laborFields.style.display = 'none';
        } else if (typeSelect.value === 'labor') {
            serviceFields.style.display = 'none';
            laborFields.style.display = 'block';
        } else {
            serviceFields.style.display = 'none';
            laborFields.style.display = 'none';
        }
    }

    typeSelect.addEventListener('change', toggleFields);
    toggleFields();
});
</script>
