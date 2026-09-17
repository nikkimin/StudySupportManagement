<?php
$currentUser = $currentUser ?? [];
$courses = $courses ?? [];
$selectedCourseId = (int)($selectedCourseId ?? 0);
$isLoggedIn = Session::isLoggedIn();
?>

<div class="registration-page-container py-4 py-md-5">
    <div class="container" style="max-width: 820px;">
        
        <!-- Flash Message -->
        <div class="mb-3">
            <?= flashMessage() ?>
        </div>

        <!-- Main Card -->
        <div class="card reg-main-card border-0 shadow-lg overflow-hidden">
            <!-- Header Banner -->
            <div class="reg-header-banner p-4 p-md-5 text-center text-white position-relative">
                <div class="reg-header-badge d-inline-flex align-items-center gap-2 px-3 py-1.5 rounded-pill mb-3">
                    <i class="fas fa-graduation-cap text-warning"></i>
                    <span class="small fw-bold">Hệ Thống Đào Tạo IELTS LOGIN</span>
                </div>
                <h1 class="fw-bolder fs-2 mb-2 text-white" style="letter-spacing: -0.5px;">
                    Đăng Ký Tư Vấn & Xếp Lớp
                </h1>
                <p class="text-white-50 mb-0 mx-auto" style="max-width: 600px; font-size: 0.98rem; line-height: 1.6;">
                    Để lại thông tin và mục tiêu điểm số của bạn. Đội ngũ chuyên môn sẽ liên hệ tư vấn lộ trình học tối ưu và kiểm tra đầu vào miễn phí.
                </p>
            </div>

            <!-- Form Body -->
            <div class="card-body p-4 p-md-5">
                <form method="post" action="<?= url($isLoggedIn ? 'student/course-registration/submit' : 'course-registration/submit') ?>">
                    <?= csrfField() ?>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark-emphasis small mb-1">
                                <i class="fas fa-user text-primary me-1.5"></i>Họ và tên <span class="text-danger">*</span>
                            </label>
                            <input class="form-control reg-input" name="name" required 
                                   placeholder="Nhập họ và tên đầy đủ"
                                   value="<?= e($currentUser['full_name'] ?? $currentUser['name'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark-emphasis small mb-1">
                                <i class="fas fa-envelope text-primary me-1.5"></i>Email liên hệ <span class="text-danger">*</span>
                            </label>
                            <input class="form-control reg-input" type="email" name="email" required 
                                   placeholder="example@gmail.com"
                                   value="<?= e($currentUser['email'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark-emphasis small mb-1">
                                <i class="fas fa-phone text-primary me-1.5"></i>Số điện thoại <?= !$isLoggedIn ? '<span class="text-danger">*</span>' : '' ?>
                            </label>
                            <input class="form-control reg-input" name="phone" <?= !$isLoggedIn ? 'required' : '' ?> 
                                   placeholder="09xx xxx xxx"
                                   value="<?= e($currentUser['phone'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold text-dark-emphasis small mb-1">
                                <i class="fas fa-book-bookmark text-primary me-1.5"></i>Khóa học quan tâm <span class="text-danger">*</span>
                            </label>
                            <select class="form-select reg-input" name="course_id" required>
                                <option value="">-- Chọn khóa học --</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?= (int)$course['id'] ?>" <?= $selectedCourseId === (int)$course['id'] ? 'selected' : '' ?>>
                                        <?= e($course['name']) ?> <?= !empty($course['target_score']) ? '(Mục tiêu: ' . e($course['target_score']) . ')' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold text-dark-emphasis small mb-1">
                                <i class="fas fa-clock text-primary me-1.5"></i>Ca học mong muốn
                            </label>
                            <div class="d-flex flex-wrap gap-3">
                                <?php
                                $currentSchedule = $currentUser['requested_schedule'] ?? '';
                                $schedules = [
                                    '' => 'Linh hoạt / Không cố định',
                                    'Sáng' => 'Ca Sáng (08:30 - 11:30)',
                                    'Chiều' => 'Ca Chiều (14:00 - 17:00)',
                                    'Tối' => 'Ca Tối (18:30 - 21:00)'
                                ];
                                foreach ($schedules as $val => $text):
                                ?>
                                <label class="reg-radio-card flex-grow-1">
                                    <input type="radio" name="requested_schedule" value="<?= $val ?>" <?= $currentSchedule === $val ? 'checked' : '' ?>>
                                    <span class="reg-radio-label"><?= $text ?></span>
                                </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold text-dark-emphasis small mb-1">
                                <i class="fas fa-comment-dots text-primary me-1.5"></i>Mục tiêu học tập & Ghi chú thêm
                            </label>
                            <textarea class="form-control reg-input" name="reason" rows="3" 
                                      placeholder="Ví dụ: Cần đạt IELTS 6.5 để du học trong 6 tháng tới, mất gốc ngữ pháp..."><?= e($currentUser['reason'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3 mt-4 pt-3 border-top">
                        <a class="btn btn-outline-secondary rounded-pill px-4 py-2.5 fw-semibold d-inline-flex align-items-center gap-2 w-100 w-sm-auto justify-content-center" href="<?= url('courses') ?>">
                            <i class="fas fa-arrow-left"></i> Xem danh sách khóa học
                        </a>
                        <button class="btn btn-hero-primary rounded-pill px-5 py-2.5 fw-bold d-inline-flex align-items-center gap-2 w-100 w-sm-auto justify-content-center shadow" type="submit">
                            <i class="fas fa-paper-plane"></i> Gửi thông tin tư vấn
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<style>
.reg-main-card {
    border-radius: 24px;
    background: #ffffff;
    box-shadow: 0 15px 35px rgba(22, 83, 142, 0.08);
}

.reg-header-banner {
    background: linear-gradient(135deg, #0d3a66 0%, #16538E 55%, #1698DC 100%);
}

.reg-header-badge {
    background: rgba(255, 255, 255, 0.14);
    backdrop-filter: blur(8px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: #ffffff;
}

.reg-input {
    border-radius: 12px;
    padding: 12px 16px;
    border: 1px solid rgba(22, 83, 142, 0.15);
    background-color: #f8fbff;
    color: #0d1c38;
    font-weight: 500;
    transition: all 0.2s ease;
}

.reg-input:focus {
    background-color: #ffffff;
    border-color: #1698DC;
    box-shadow: 0 0 0 3px rgba(22, 152, 220, 0.2);
}

/* Radio Choice Cards */
.reg-radio-card input {
    display: none;
}

.reg-radio-label {
    display: block;
    padding: 10px 16px;
    background: #f8fbff;
    border: 1px solid rgba(22, 83, 142, 0.15);
    border-radius: 12px;
    font-size: 0.88rem;
    font-weight: 600;
    color: #0d1c38;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.reg-radio-card input:checked + .reg-radio-label {
    background: #16538E;
    border-color: #16538E;
    color: #ffffff;
    box-shadow: 0 4px 12px rgba(22, 83, 142, 0.25);
}

.reg-radio-label:hover {
    border-color: #16538E;
    background: #f0f6fc;
}

/* Dark Mode */
[data-theme="dark"] .reg-main-card {
    background: #101d34;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

[data-theme="dark"] .reg-input {
    background-color: #162846;
    border-color: rgba(255, 255, 255, 0.12);
    color: #f1f5f9;
}

[data-theme="dark"] .reg-input:focus {
    background-color: #1a3055;
    border-color: #7BAEE8;
}

[data-theme="dark"] .reg-radio-label {
    background: #162846;
    border-color: rgba(255, 255, 255, 0.1);
    color: #f1f5f9;
}

[data-theme="dark"] .reg-radio-card input:checked + .reg-radio-label {
    background: #F49819;
    border-color: #F49819;
    color: #0d1c38;
}

[data-theme="dark"] .border-top {
    border-color: rgba(255, 255, 255, 0.1) !important;
}
</style>
