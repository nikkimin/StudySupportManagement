<div class="container py-5">
    <div class="text-center mb-5">
        <span class="badge courses-page-badge mb-3">
            <i class="fas fa-graduation-cap me-1.5 text-warning"></i> Lộ trình đào tạo chuẩn quốc tế
        </span>
        <h1 class="fw-bolder text-primary-custom mb-3" style="font-size: clamp(1.8rem, 4vw, 2.5rem); letter-spacing: -1px;">
            CHƯƠNG TRÌNH ĐÀO TẠO IELTS
        </h1>
        <p class="text-secondary fw-medium mx-auto" style="max-width: 650px; font-size: 1.05rem;">
            Hệ thống 8 cấp độ IELTS chuẩn đầu ra từ mất gốc đến Master 7.5+, được thiết kế tinh gọn theo phương pháp SCL giúp học viên bứt phá điểm số tối đa.
        </p>
    </div>

    <div class="row g-4 justify-content-center">
        <?php foreach ($courses as $course): ?>
            <?php 
                // Xác định màu sắc gradient và viết tắt cấp độ cho vòng tròn dựa trên tên hoặc cấp độ của khóa học
                $nameUpper = mb_strtoupper($course['name']);
                $badgeText = '';
                $gradient = 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)'; // Mặc định xanh

                if (strpos($nameUpper, 'BEGINNER') !== false) {
                    $badgeText = "BEGINNER\nxây gốc";
                    $gradient = 'linear-gradient(135deg, #F49819 0%, #F8C377 100%)'; // Cam
                } elseif (strpos($nameUpper, 'PRE') !== false) {
                    $badgeText = "PRE-IELTS\n0 - 3.0";
                    $gradient = 'linear-gradient(135deg, #E65C00 0%, #F9D423 100%)'; // Đỏ cam
                } elseif (strpos($nameUpper, 'FRESHMAN') !== false) {
                    $badgeText = "FRESHMAN\n3.0 - 3.5";
                    $gradient = 'linear-gradient(135deg, #e052a0 0%, #f1a7c4 100%)'; // Hồng
                } elseif (strpos($nameUpper, 'SOPHOMORE') !== false) {
                    $badgeText = "SOPHOMORE\n3.5 - 4.5";
                    $gradient = 'linear-gradient(135deg, #6B0F1A 0%, #B91372 100%)'; // Tím đậm
                } elseif (strpos($nameUpper, 'JUNIOR') !== false) {
                    $badgeText = "JUNIOR\n4.5 - 5.5";
                    $gradient = 'linear-gradient(135deg, #4A00E0 0%, #8E2DE2 100%)'; // Tím violet
                } elseif (strpos($nameUpper, 'SENIOR') !== false) {
                    $badgeText = "SENIOR\n5.5 - 6.5";
                    $gradient = 'linear-gradient(135deg, #0f2027 0%, #203a43 100%, #2c5364 100%)'; // Xanh đen
                } elseif (strpos($nameUpper, 'EXPERT') !== false) {
                    $badgeText = "EXPERT\n6.5 - 7.0";
                    $gradient = 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)'; // Xanh lục
                } elseif (strpos($nameUpper, 'MASTER') !== false) {
                    $badgeText = "MASTER\n7.0 - 7.5";
                    $gradient = 'linear-gradient(135deg, #3a7bd5 0%, #3a6073 100%)'; // Xanh dương khói
                } else {
                    $badgeText = "IELTS\nCOURSE";
                }
            ?>
            <div class="col-12 col-sm-6 col-md-4 col-lg-3 d-flex">
                <a href="<?= url('courses/' . $course['id']) ?>" class="card course-public-card text-decoration-none text-dark w-100 shadow-sm border-0 p-3 text-center transition-all">
                    <!-- Hình tròn mô phỏng giống ảnh mẫu -->
                    <div class="course-circle-badge mx-auto my-3 d-flex align-items-center justify-content-center text-white fw-bold shadow" 
                         style="background: <?= $gradient ?>; width: 140px; height: 140px; border-radius: 50%; white-space: pre-line; line-height: 1.2; font-size: 0.85rem;">
                        <?= $badgeText ?>
                    </div>
                    
                    <div class="card-body px-0 pt-2 pb-0">
                        <h5 class="course-card-title fw-bold text-uppercase mb-2 text-dark" style="font-size: 1rem;">
                            <?= e($course['name']) ?>
                        </h5>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- CTA Section -->
    <div class="text-center mt-5 pt-4">
        <div class="p-4 p-md-5 rounded-4 text-white shadow-lg mx-auto" 
             style="background: linear-gradient(135deg, #0d3a66 0%, #16538E 55%, #1698DC 100%); max-width: 900px; border-radius: 24px !important;">
            <h3 class="fw-bolder mb-2 text-white" style="font-size: 1.6rem;">Bạn chưa rõ trình độ tiếng Anh hiện tại?</h3>
            <p class="text-white-50 mb-4 mx-auto" style="max-width: 600px; font-size: 0.95rem;">
                Đăng ký ngay để được giảng viên kiểm tra 4 kỹ năng miễn phí và nhận lộ trình học cá nhân hóa chinh phục mục tiêu IELTS.
            </p>
            <a href="<?= url('course-registration') ?>" class="btn btn-hero-primary px-5 py-3 fw-bold rounded-pill shadow d-inline-flex align-items-center gap-2">
                <i class="fas fa-pen-to-square"></i> Đăng ký kiểm tra & Tư vấn miễn phí
            </a>
        </div>
    </div>
</div>

<style>
.courses-page-badge {
    background: rgba(22, 83, 142, 0.08);
    color: #16538E;
    font-weight: 700;
    font-size: 0.82rem;
    padding: 8px 18px;
    border-radius: 50px;
    border: 1px solid rgba(22, 83, 142, 0.15);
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
.course-public-card {
    border-radius: 16px;
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.05) !important;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}
.course-public-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 24px rgba(22, 83, 142, 0.15) !important;
    border-color: rgba(22, 83, 142, 0.2) !important;
}
.course-public-card:hover .course-card-title {
    color: #16538E !important;
}
[data-theme="dark"] .courses-page-badge {
    background: rgba(244, 152, 25, 0.12);
    color: #F49819;
    border-color: rgba(244, 152, 25, 0.2);
}
[data-theme="dark"] .course-public-card {
    background: #161b27;
    border-color: rgba(255,255,255,0.08) !important;
}
[data-theme="dark"] .course-public-card:hover {
    box-shadow: 0 12px 24px rgba(0,0,0,0.4) !important;
    border-color: #F49819 !important;
}
[data-theme="dark"] .course-public-card:hover .course-card-title {
    color: #F49819 !important;
}
[data-theme="dark"] .course-card-title {
    color: #f1f5f9 !important;
}
[data-theme="dark"] .course-card-desc {
    color: #cbd5e1 !important;
}
</style>
