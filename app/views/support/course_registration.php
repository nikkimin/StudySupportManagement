<?php
$currentUser = $currentUser ?? [];
$courses = $courses ?? [];
$selectedCourseId = (int)($selectedCourseId ?? 0);
?>
<div class="container py-5" style="max-width:760px;">
    <div class="mb-4">
        <h1 class="h3 fw-bold">Đăng ký học</h1>
        <p class="text-muted mb-0">Gửi thông tin để trung tâm tư vấn và xếp lớp phù hợp.</p>
    </div>
    <form method="post" action="<?= url(Session::isLoggedIn() ? 'student/course-registration/submit' : 'course-registration/submit') ?>" class="card border-0 shadow-sm p-4">
        <?= csrfField() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Họ và tên <span class="text-danger">*</span></label>
                <input class="form-control" name="name" required value="<?= e($currentUser['full_name'] ?? $currentUser['name'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input class="form-control" type="email" name="email" required value="<?= e($currentUser['email'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <?php $isLoggedIn = Session::isLoggedIn(); ?>
                <label class="form-label">Số điện thoại <?= !$isLoggedIn ? '<span class="text-danger">*</span>' : '' ?></label>
                <input class="form-control" name="phone" <?= !$isLoggedIn ? 'required' : '' ?> value="<?= e($currentUser['phone'] ?? '') ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Khóa học <span class="text-danger">*</span></label>
                <select class="form-select" name="course_id" required>
                    <option value="">Chọn khóa học</option>
                    <?php foreach ($courses as $course): ?>
                        <option value="<?= (int)$course['id'] ?>" <?= $selectedCourseId === (int)$course['id'] ? 'selected' : '' ?>><?= e($course['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Ca học mong muốn</label>
                <select class="form-select" name="requested_schedule">
                    <option value="">Không cố định</option>
                    <option value="Sáng" <?= ($currentUser['requested_schedule'] ?? '') === 'Sáng' ? 'selected' : '' ?>>Sáng</option>
                    <option value="Chiều" <?= ($currentUser['requested_schedule'] ?? '') === 'Chiều' ? 'selected' : '' ?>>Chiều</option>
                    <option value="Tối" <?= ($currentUser['requested_schedule'] ?? '') === 'Tối' ? 'selected' : '' ?>>Tối</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Ghi chú / mục tiêu học</label>
                <textarea class="form-control" name="reason" rows="4"><?= e($currentUser['reason'] ?? '') ?></textarea>
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a class="btn btn-light" href="<?= url() ?>">Hủy</a>
            <button class="btn btn-primary" type="submit">Gửi yêu cầu</button>
        </div>
    </form>
</div>
