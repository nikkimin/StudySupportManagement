<div class="container py-5">
    <div class="text-center mb-5">
        <h2 class="fw-bolder text-primary-custom" style="font-size: 2.2rem; letter-spacing: -1px;">
            CHƯƠNG TRÌNH ĐÀO TẠO IELTS
        </h2>
        <p class="text-secondary fw-medium max-w-2xl mx-auto">
            Hệ thống khóa học IELTS chuẩn đầu ra từ mất gốc đến Master, được thiết kế tinh gọn giúp học viên bứt phá điểm số tối đa.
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
                        <p class="course-card-desc text-secondary mb-0" style="font-size: 0.85rem; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 4; -webkit-box-orient: vertical; overflow: hidden; height: 5.1em;">
                            <?= e($course['description'] ?? 'Chưa có mô tả ngắn về khóa học.') ?>
                        </p>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<style>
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
