<?php
/**
 * View: support/thank_you.php
 * Trang Cảm ơn chuyên biệt sau khi đăng ký tư vấn / đăng ký khóa học
 *
 * @var string $courseName
 * @var string $guestName
 * @var string $phone
 * @var string $email
 */
$guestName  = !empty($guestName) ? $guestName : 'bạn';
$courseName = !empty($courseName) ? $courseName : 'Khóa học tiếng Anh';
?>

<style>
    [data-theme="dark"] .thank-you-card {
        background: #111c30 !important;
        border: 1px solid rgba(255, 255, 255, 0.08) !important;
        color: #f1f5f9;
    }
    [data-theme="dark"] .thank-you-card .alert-light {
        background: #182641 !important;
        color: #cbd5e1;
    }
    [data-theme="dark"] .thank-you-card .bg-white {
        background-color: #182641 !important;
        border-color: rgba(255, 255, 255, 0.1) !important;
        color: #cbd5e1;
    }
    [data-theme="dark"] .thank-you-card .text-dark {
        color: #f8fafc !important;
    }
    [data-theme="dark"] .thank-you-card .text-secondary {
        color: #94a3b8 !important;
    }
    [data-theme="dark"] .thank-you-urgent-box {
        background: #252417 !important;
        border-color: #715518 !important;
    }
</style>

<div class="py-5" style="background: radial-gradient(circle at top right, rgba(22,83,142,0.06), transparent 70%);">
    <div class="container" style="max-width: 760px;">
        <!-- Card Chính -->
        <div class="card thank-you-card border-0 shadow-lg overflow-hidden" style="border-radius: 24px;">
            <!-- Header Banner -->
            <div class="p-4 p-md-5 text-center text-white lumina-gradient position-relative">
                <div class="mb-3">
                    <span class="d-inline-flex align-items-center justify-content-center bg-white text-success rounded-circle shadow-sm" style="width: 84px; height: 84px;">
                        <i class="fas fa-circle-check fa-3x" style="color: #22c55e;"></i>
                    </span>
                </div>
                <h2 class="fw-bold fs-3 mb-2">Đăng Ký Tư Vấn Thành Công!</h2>
                <p class="mb-0 text-white-50" style="font-size: 1.05rem;">
                    Cảm ơn <strong><?= e($guestName) ?></strong> đã quan tâm đến chương trình đào tạo tại <?= e(APP_NAME) ?>.
                </p>
            </div>

            <!-- Nội dung chi tiết tiếp nhận -->
            <div class="card-body p-4 p-md-5">
                <div class="alert alert-light border-0 shadow-sm p-4 mb-4 rounded-4" style="background: var(--surface-container-low, #f8fafc);">
                    <div class="d-flex align-items-start gap-3">
                        <div class="bg-primary text-white rounded-circle p-2 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; min-width: 42px;">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-1 text-primary-custom" style="font-size: 1.05rem;">Thông tin tiếp nhận yêu cầu</h5>
                            <p class="text-secondary small mb-2">Hệ thống đã chuyển thông tin của bạn đến bộ phận chuyên trách đào tạo & xếp lớp.</p>
                            
                            <ul class="list-unstyled mb-0 small text-secondary">
                                <li class="py-1">
                                    <strong class="text-dark">Khóa học quan tâm:</strong> 
                                    <span class="badge bg-primary-subtle text-primary fw-bold px-2 py-1 ms-1"><?= e($courseName) ?></span>
                                </li>
                                <?php if (!empty($phone)): ?>
                                <li class="py-1">
                                    <strong class="text-dark">Số điện thoại:</strong> 
                                    <span class="text-dark"><?= e($phone) ?></span>
                                </li>
                                <?php endif; ?>
                                <?php if (!empty($email)): ?>
                                <li class="py-1">
                                    <strong class="text-dark">Email liên hệ:</strong> 
                                    <span class="text-dark"><?= e($email) ?></span>
                                </li>
                                <?php endif; ?>
                                <li class="py-1">
                                    <strong class="text-dark">Thời gian phản hồi dự kiến:</strong> 
                                    <span class="text-success fw-bold"><i class="fas fa-clock me-1"></i>Trong vòng 24 giờ làm việc</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Quy trình tiếp theo -->
                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-3">
                        <i class="fas fa-list-check text-primary me-2"></i>Quy trình tư vấn & nhập học:
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 h-100 bg-white">
                                <div class="text-primary fw-bold mb-1"><span class="badge bg-primary rounded-circle me-1">1</span> Gọi điện tư vấn</div>
                                <p class="text-secondary small mb-0">Tư vấn viên liên hệ giải đáp lộ trình, mục tiêu và học phí ưu đãi.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 h-100 bg-white">
                                <div class="text-primary fw-bold mb-1"><span class="badge bg-primary rounded-circle me-1">2</span> Test trình độ</div>
                                <p class="text-secondary small mb-0">Học viên tham gia kiểm tra 4 kỹ năng miễn phí để xác định lớp.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded-3 h-100 bg-white">
                                <div class="text-primary fw-bold mb-1"><span class="badge bg-primary rounded-circle me-1">3</span> Xếp lớp học ngay</div>
                                <p class="text-secondary small mb-0">Nhận tài khoản học viên và thời khóa biểu ca học phù hợp.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hỗ trợ trực tiếp từ Phòng Học Vụ -->
                <div class="p-4 rounded-4 mb-4 thank-you-urgent-box" style="background: #FFF8E1; border: 1px solid #FFE082;">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                        <div>
                            <h6 class="fw-bold text-dark mb-1">
                                <i class="fas fa-headset text-warning me-2"></i>Cần hỗ trợ tư vấn gấp ngay bây giờ?
                            </h6>
                            <p class="text-secondary small mb-0">
                                Phòng Học vụ trực tuyến từ <strong>08:00 - 21:00</strong> tất cả các ngày trong tuần.
                            </p>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="tel:0358648258" class="btn btn-warning fw-bold px-3 py-2 text-dark shadow-sm text-nowrap">
                                <i class="fas fa-phone me-1"></i>0358 648 258
                            </a>
                            <a href="https://zalo.me/0358648258" target="_blank" rel="noopener noreferrer" class="btn btn-primary fw-bold px-3 py-2 shadow-sm text-nowrap" style="background-color: #0068FF; border:none;">
                                <i class="fas fa-comment-dots me-1"></i>Chat Zalo
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Nút điều hướng -->
                <div class="d-flex flex-wrap justify-content-center gap-3 pt-2">
                    <a href="<?= url('courses') ?>" class="btn btn-outline-primary px-4 py-2.5 rounded-pill fw-bold">
                        <i class="fas fa-book-open me-2"></i>Khám phá khóa học khác
                    </a>
                    <a href="<?= url('tai-lieu') ?>" class="btn btn-outline-secondary px-4 py-2.5 rounded-pill fw-bold">
                        <i class="fas fa-pen-ruler me-2"></i>Làm bài thi thử miễn phí
                    </a>
                    <a href="<?= url('home') ?>" class="btn btn-hero-primary px-4 py-2.5 rounded-pill fw-bold shadow">
                        <i class="fas fa-house me-2"></i>Về trang chủ
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
