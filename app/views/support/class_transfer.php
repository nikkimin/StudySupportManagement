<div class="container py-5" style="max-width:760px;">
    <div class="mb-4">
        <h1 class="h3 fw-bold">Yêu cầu chuyển lớp</h1>
        <p class="text-muted mb-0">Chỉ các lớp đang học của bạn mới có thể gửi yêu cầu chuyển.</p>
    </div>
    <form method="post" action="<?= url('student/class-transfer/submit') ?>" class="card border-0 shadow-sm p-4">
        <?= csrfField() ?>
        <div class="mb-3">
            <label class="form-label">Lớp hiện tại</label>
            <select class="form-select" name="current_class_id" required>
                <option value="">Chọn lớp hiện tại</option>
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
            <label class="form-label">Ca học mong muốn</label>
            <select class="form-select" name="requested_schedule">
                <option value="">Không cố định</option>
                <option value="Sáng">Sáng</option>
                <option value="Chiều">Chiều</option>
                <option value="Tối">Tối</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Lý do chuyển lớp</label>
            <textarea class="form-control" name="reason" rows="5" required></textarea>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-2">
            <a class="btn btn-light" href="<?= url('support/requests') ?>">Hủy</a>
            <button class="btn btn-primary" type="submit">Gửi yêu cầu</button>
        </div>
    </form>
</div>
