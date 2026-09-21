<div class="container py-5">
    <!-- Nút quay lại -->
    <div class="mb-4 d-flex flex-wrap align-items-center gap-2">
        <a href="<?= url('courses') ?>" class="btn btn-outline-secondary rounded-pill px-4 btn-sm">
            <i class="fa-solid fa-arrow-left me-2"></i> Quay lại danh sách
        </a>
        <a href="<?= url() ?>#section-courses" class="btn btn-outline-warning text-dark rounded-pill px-3 btn-sm text-decoration-none fw-semibold">
            <i class="fas fa-house text-warning me-1.5"></i> Về mục Khóa học trang chủ
        </a>
    </div>

    <div class="row g-4">
        <!-- Cột trái: Chi tiết nội dung -->
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 16px;">
                <div class="mb-4 overflow-hidden rounded-4 shadow-sm" style="max-height: 280px;">
                    <img src="<?= course_image($course['thumbnail'] ?? null) ?>" 
                         alt="<?= e($course['name']) ?>" 
                         class="w-100 object-fit-cover" 
                         style="height: 240px; display: block;"
                         onerror="this.onerror=null;this.src='<?= default_course_image() ?>';">
                </div>

                <span class="badge bg-primary-custom text-white align-self-start px-3 py-2 rounded-pill mb-3 text-uppercase fw-bold" style="font-size:0.75rem;">
                    Khóa học <?= e($course['level'] ?? 'IELTS') ?>
                </span>
                
                <h1 class="fw-bold text-dark mb-4 text-uppercase fs-2 fs-md-1" style="letter-spacing: -0.5px;">
                    <?= e($course['name']) ?>
                </h1>

                <div class="course-description text-secondary lh-lg" style="font-size: 1rem;">
                    <?= $course['description'] ?? '<p>Chưa có thông tin giới thiệu chi tiết cho khóa học này.</p>' ?>
                </div>
            </div>
        </div>

        <!-- Cột phải: Thông số chi tiết & CTA bên lề -->
        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm p-4 sticky-lg-top" style="border-radius: 16px; top: 100px; z-index: 10;">
                <h5 class="fw-bold text-dark mb-4 pb-2 border-bottom">Thông tin lớp học</h5>

                <div class="mb-3">
                    <span class="text-muted d-block small">Đầu vào yêu cầu</span>
                    <strong class="text-dark fs-5"><?= e($course['entry_score'] ?? 'Không yêu cầu') ?></strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted d-block small">Mục tiêu đầu ra</span>
                    <strong class="text-orange fs-5 fw-bold"><?= e($course['target_score'] ?? 'Chuẩn IELTS') ?></strong>
                </div>

                <div class="mb-3">
                    <span class="text-muted d-block small">Thời lượng học</span>
                    <strong class="text-dark fs-5"><?= e($course['duration'] ?? 'Chưa cập nhật') . ' buổi' ?></strong>
                </div>

                <div class="mb-4">
                    <span class="text-muted d-block small">Học phí trọn gói</span>
                    <strong class="text-primary-custom fs-4 fw-black">
                        <?= number_format($course['price'] ?? 0) ?> VNĐ
                    </strong>
                </div>

                <!-- Nút xem lộ trình chi tiết -->
                <a href="<?= url('lo-trinh?course_id=' . (int)$course['id']) ?>" class="btn btn-outline-secondary w-100 py-2.5 rounded-pill fw-bold text-uppercase d-inline-flex align-items-center justify-content-center gap-2 mb-2 shadow-sm" style="border-color: #16538E; color: #16538E;">
                    <i class="fas fa-route text-warning"></i> Xem lộ trình 4 chặng chi tiết
                </a>

                <!-- Nút CTA đăng ký -->
                <a href="<?= url('course-registration?course_id=' . (int)$course['id']) ?>" class="btn btn-hero-primary w-100 py-3 rounded-pill fw-bold text-uppercase shadow d-inline-flex align-items-center justify-content-center gap-2">
                    <i class="fas fa-pen-to-square"></i> Đăng ký tư vấn ngay
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.bg-primary-custom {
    background-color: #16538E !important;
}
.text-primary-custom {
    color: #16538E !important;
}
.text-orange {
    color: #F49819 !important;
}
.btn-hero-primary {
    background: linear-gradient(135deg, #F49819 0%, #e65c00 100%);
    color: #fff !important;
    border: 1px solid #F49819;
    border-radius: 50px;
    box-shadow: 0 4px 16px rgba(244, 152, 25, 0.35);
    transition: all 0.25s ease;
    text-decoration: none;
    font-size: 0.95rem;
}
.btn-hero-primary:hover {
    background: linear-gradient(135deg, #d9840f 0%, #cf5200 100%);
    color: #fff !important;
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(244, 152, 25, 0.45);
}
.course-description h4 {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--bs-secondary);
    margin-top: 1.5rem;
    margin-bottom: 1rem;
    border-bottom: 1px solid var(--bs-border-color);
    padding-bottom: 0.5rem;
}
.course-description ul {
    padding-left: 1.2rem;
}
[data-theme="dark"] .card {
    background: #161b27 !important;
    border: 1px solid rgba(255,255,255,0.05) !important;
}
[data-theme="dark"] .text-dark,
[data-theme="dark"] h1,
[data-theme="dark"] h4,
[data-theme="dark"] h5,
[data-theme="dark"] h6,
[data-theme="dark"] strong,
[data-theme="dark"] table th,
[data-theme="dark"] table td {
    color: #f1f5f9 !important;
}
[data-theme="dark"] .text-secondary {
    color: #cbd5e1 !important;
}
[data-theme="dark"] .text-primary-custom {
    color: #F49819 !important;
}
[data-theme="dark"] .table-light {
    background-color: #1e2433 !important;
}
[data-theme="dark"] .bg-light {
    background-color: #1e2433 !important;
}
</style>
