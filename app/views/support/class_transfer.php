<div class="container py-4" style="max-width:760px;">
    <div class="card card-custom border-0 shadow-sm p-4 p-md-5" style="border-radius: 20px;">
        <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
            <div class="rounded-circle d-flex align-items-center justify-content-center text-white flex-shrink-0" 
                 style="width: 52px; height: 52px; background: linear-gradient(135deg, var(--primary, #16538E), #1698DC);">
                <span class="material-symbols-outlined fs-4">swap_horiz</span>
            </div>
            <div>
                <h4 class="fw-bolder mb-1 text-primary-custom" style="font-size: 1.35rem; letter-spacing: -0.3px;">
                    Đơn Đề Nghị Chuyển Lớp
                </h4>
                <p class="text-on-surface-variant small mb-0">
                    Vui lòng chọn lớp học đang theo học và cung cấp lý do để bộ phận giáo vụ xem xét và xếp lịch phù hợp.
                </p>
            </div>
        </div>

        <form method="post" action="<?= url('student/class-transfer/submit') ?>">
            <?= csrfField() ?>
            <div class="mb-3">
                <label class="form-label fw-bold small text-dark-emphasis">
                    <i class="fas fa-chalkboard-user text-primary me-1.5"></i>Lớp học hiện tại <span class="text-danger">*</span>
                </label>
                <select class="form-select form-control-custom" name="current_class_id" required style="border-radius: 10px;">
                    <option value="">-- Chọn lớp hiện tại --</option>
                    <?php foreach (($enrollments ?? []) as $enrollment): ?>
                        <?php if (!empty($enrollment['class_id'])): ?>
                            <option value="<?= (int)$enrollment['class_id'] ?>">
                                <?= e($enrollment['class_name']) ?> - <?= e($enrollment['course_name']) ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold small text-dark-emphasis">
                    <i class="fas fa-clock text-primary me-1.5"></i>Ca học mong muốn chuyển sang
                </label>
                <select class="form-select form-control-custom" name="requested_schedule" style="border-radius: 10px;">
                    <option value="">Linh hoạt / Không cố định</option>
                    <option value="Sáng">Ca Sáng (08:30 - 11:30)</option>
                    <option value="Chiều">Ca Chiều (14:00 - 17:00)</option>
                    <option value="Tối">Ca Tối (18:30 - 21:00)</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold small text-dark-emphasis">
                    <i class="fas fa-pen-to-square text-primary me-1.5"></i>Lý do xin chuyển lớp <span class="text-danger">*</span>
                </label>
                <textarea class="form-control form-control-custom" name="reason" rows="4" required 
                          style="border-radius: 12px;"
                          placeholder="Trình bày lý do chi tiết (ví dụ: trùng lịch học tại trường, thay đổi ca làm việc...)"></textarea>
            </div>

            <div class="d-flex justify-content-end align-items-center gap-2 pt-3 border-top">
                <a class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold" href="<?= url('support/requests') ?>">
                    Hủy bỏ
                </a>
                <button class="btn btn-primary rounded-pill px-4 py-2 fw-bold text-white shadow-sm" 
                        style="background: var(--primary, #16538E); border: none;" type="submit">
                    <span class="material-symbols-outlined align-middle fs-6 me-1">send</span>
                    Gửi yêu cầu
                </button>
            </div>
        </form>
    </div>
</div>
