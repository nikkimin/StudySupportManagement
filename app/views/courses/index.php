<div class="container py-5">
    <div class="text-center mb-5">
        <a href="<?= url('lo-trinh') ?>" class="badge courses-page-badge mb-3 text-decoration-none" title="Xem chi tiết Góc lộ trình">
            <i class="fas fa-route me-1.5 text-warning"></i> Khám phá Lộ trình đào tạo chi tiết <i class="fas fa-arrow-right ms-1 small"></i>
        </a>
        <h1 class="fw-bolder text-primary-custom mb-3" style="font-size: clamp(1.8rem, 4vw, 2.5rem); letter-spacing: -1px;">
            CHƯƠNG TRÌNH ĐÀO TẠO IELTS
        </h1>
        <p class="text-secondary fw-medium mx-auto" style="max-width: 650px; font-size: 1.05rem;">
            Hệ thống 8 cấp độ IELTS chuẩn đầu ra từ mất gốc đến Master 7.5+, được thiết kế tinh gọn theo phương pháp SCL giúp học viên bứt phá điểm số tối đa.
        </p>
    </div>

    <!-- Bộ lọc 2 tầng: Lọc nhanh & Lọc nâng cao -->
    <div class="mb-4">
        <form method="GET" action="<?= url('courses') ?>" id="coursesFilterForm">
            <!-- 1. Lọc nhanh (Quick Filter Pills) -->
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <?php
                    $curLevel = $level ?? 'all';
                    $levelOptions = [
                        'all'       => 'Tất cả cấp độ',
                        'beginner'  => 'Beginner (Xây gốc)',
                        'pre'       => 'Pre-IELTS (0 - 3.0)',
                        'freshman'  => 'Freshman (3.0 - 3.5)',
                        'sophomore' => 'Sophomore (3.5 - 4.5)',
                        'junior'    => 'Junior (4.5 - 5.5)',
                        'senior'    => 'Senior (5.5 - 6.5)',
                        'expert'    => 'Expert & Master (6.5 - 7.5+)'
                    ];
                    foreach ($levelOptions as $lvlKey => $lvlLabel):
                        $isActive = ($curLevel === $lvlKey);
                    ?>
                        <a href="<?= url('courses?' . http_build_query(array_merge($_GET, ['level' => $lvlKey, 'page' => 1]))) ?>"
                           class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary bg-white' ?>"
                           style="font-size: 0.82rem;">
                            <?= $lvlLabel ?>
                        </a>
                    <?php endforeach; ?>
                </div>

                <!-- Nút toggle Lọc nâng cao -->
                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 ms-auto"
                        type="button" data-bs-toggle="collapse" data-bs-target="#advancedCourseFilter" aria-expanded="<?= (!empty($keyword) || !empty($priceRange)) ? 'true' : 'false' ?>">
                    <i class="fas fa-sliders"></i>
                    <span>Lọc nâng cao</span>
                    <?php if (!empty($keyword) || !empty($priceRange)): ?>
                        <span class="badge bg-danger rounded-pill ms-1">!</span>
                    <?php endif; ?>
                </button>
            </div>

            <!-- 2. Lọc nâng cao xổ xuống (Advanced Filter Panel) -->
            <div class="collapse <?= (!empty($keyword) || !empty($priceRange)) ? 'show' : '' ?> mb-4" id="advancedCourseFilter">
                <div class="card card-body border-0 shadow-sm rounded-4 p-4" style="background: #f8fafc; border: 1px solid rgba(22,83,142,0.1) !important;">
                    <div class="row g-3 align-items-end">
                        <div class="col-12 col-md-6 col-lg-5">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fas fa-search me-1"></i>Từ khóa tìm kiếm
                            </label>
                            <input type="text" name="search" class="form-control rounded-pill px-3 py-2" style="font-size: 0.88rem;"
                                   placeholder="Nhập tên khóa học hoặc mô tả..." value="<?= htmlspecialchars($keyword ?? '') ?>">
                        </div>
                        <div class="col-12 col-md-6 col-lg-4">
                            <label class="form-label small fw-bold text-secondary mb-1">
                                <i class="fas fa-coins me-1"></i>Khoảng học phí
                            </label>
                            <select name="price_range" class="form-select rounded-pill px-3 py-2" style="font-size: 0.88rem;">
                                <option value="">Tất cả mức học phí</option>
                                <option value="under_500" <?= ($priceRange ?? '') === 'under_500' ? 'selected' : '' ?>>Dưới 500.000đ</option>
                                <option value="500_1000" <?= ($priceRange ?? '') === '500_1000' ? 'selected' : '' ?>>500.000đ - 1.000.000đ</option>
                                <option value="over_1000" <?= ($priceRange ?? '') === 'over_1000' ? 'selected' : '' ?>>Trên 1.000.000đ</option>
                            </select>
                        </div>
                        <div class="col-12 col-lg-3 d-flex gap-2">
                            <input type="hidden" name="level" value="<?= htmlspecialchars($curLevel) ?>">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold w-100 shadow-sm" style="font-size: 0.88rem;">
                                <i class="fas fa-filter me-1"></i>Áp dụng
                            </button>
                            <?php if (!empty($keyword) || !empty($priceRange) || $curLevel !== 'all'): ?>
                                <a href="<?= url('courses') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-bold text-nowrap" style="font-size: 0.88rem;">
                                    Đặt lại
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Danh sách khóa học -->
    <?php if (empty($courses)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center my-4">
            <div class="mb-3">
                <i class="fas fa-graduation-cap fa-3x text-muted opacity-50"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Không tìm thấy khóa học phù hợp</h5>
            <p class="text-secondary small mb-3">Vui lòng thử từ khóa khác hoặc điều chỉnh lại bộ lọc.</p>
            <div>
                <a href="<?= url('courses') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold" style="font-size: 0.88rem;">
                    <i class="fas fa-rotate-left me-1"></i>Xem tất cả khóa học
                </a>
            </div>
        </div>
    <?php else: ?>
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
                    <a href="<?= url('courses/' . $course['id']) ?>" class="card course-public-card text-decoration-none text-dark w-100 shadow-sm border-0 overflow-hidden rounded-4 transition-all h-100 d-flex flex-column">
                        <div class="position-relative overflow-hidden" style="height: 160px; background: <?= $gradient ?>;">
                            <img src="<?= course_image($course['thumbnail'] ?? '') ?>" 
                                 alt="<?= e($course['name']) ?>" 
                                 class="w-100 h-100 object-fit-cover transition-all"
                                 onerror="this.onerror=null;this.src='<?= default_course_image() ?>';"
                                 style="object-position: center;">
                            <div class="position-absolute top-0 start-0 m-2">
                                <span class="badge text-white shadow-sm" style="background: rgba(0,0,0,0.55); backdrop-filter: blur(4px); font-size: 0.72rem; letter-spacing: 0.5px;">
                                    <?= explode("\n", $badgeText)[0] ?>
                                </span>
                            </div>
                            <div class="position-absolute bottom-0 end-0 m-2">
                                <span class="badge bg-primary text-white shadow-sm" style="font-size: 0.72rem;">
                                    <?= explode("\n", $badgeText)[1] ?? 'IELTS' ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="card-body p-3 d-flex flex-column justify-content-between flex-grow-1">
                            <div>
                                <h5 class="course-card-title fw-bold text-uppercase mb-2 text-dark" style="font-size: 0.95rem; line-height: 1.35;">
                                    <?= e($course['name']) ?>
                                </h5>
                                <?php if (!empty($course['target_score'])): ?>
                                    <div class="text-secondary small mb-2">
                                        <i class="fas fa-bullseye text-warning me-1"></i>Mục tiêu: <strong class="text-dark"><?= e($course['target_score']) ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="pt-2 border-top d-flex align-items-center justify-content-between">
                                <span class="text-primary fw-bold small">
                                    <?= !empty($course['price']) ? number_format($course['price']) . ' đ' : 'Liên hệ' ?>
                                </span>
                                <span class="text-muted small">
                                    Chi tiết <i class="fas fa-arrow-right ms-1 text-primary"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Phân trang tối đa 20 khóa học / trang -->
        <?php 
            $totP = $totalPages ?? 1;
            $curP = $page ?? 1;
            $totItems = $total ?? count($courses);
        ?>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-5 pt-3 border-top">
            <p class="text-secondary small mb-0">
                Hiển thị <strong><?= min($totItems, ($curP - 1) * ($perPage ?? 20) + 1) ?> - <?= min($totItems, $curP * ($perPage ?? 20)) ?></strong> trong tổng số <strong><?= $totItems ?></strong> khóa học
            </p>

            <?php if ($totP > 1): ?>
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm mb-0 gap-1">
                        <li class="page-item <?= $curP <= 1 ? 'disabled' : '' ?>">
                            <a class="page-link rounded-pill px-3 py-1.5 <?= $curP <= 1 ? 'text-muted' : 'text-primary' ?>"
                               href="<?= $curP <= 1 ? 'javascript:void(0)' : url('courses?' . http_build_query(array_merge($_GET, ['page' => $curP - 1]))) ?>">
                                <i class="fas fa-chevron-left me-1"></i>Trước
                            </a>
                        </li>
                        <?php 
                            $startP = max(1, $curP - 2);
                            $endP   = min($totP, $curP + 2);
                            if ($startP > 1):
                        ?>
                            <li class="page-item"><a class="page-link rounded-circle text-center" style="width:34px;height:34px;line-height:20px;" href="<?= url('courses?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a></li>
                            <?php if ($startP > 2): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                        <?php endif; ?>

                        <?php for ($p = $startP; $p <= $endP; $p++): ?>
                            <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                                <a class="page-link rounded-circle text-center fw-bold <?= $p === $curP ? 'bg-primary text-white border-primary shadow-sm' : 'text-dark' ?>"
                                   style="width:34px;height:34px;line-height:20px;"
                                   href="<?= url('courses?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                                    <?= $p ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($endP < $totP): ?>
                            <?php if ($endP < $totP - 1): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                            <li class="page-item"><a class="page-link rounded-circle text-center" style="width:34px;height:34px;line-height:20px;" href="<?= url('courses?' . http_build_query(array_merge($_GET, ['page' => $totP]))) ?>"><?= $totP ?></a></li>
                        <?php endif; ?>

                        <li class="page-item <?= $curP >= $totP ? 'disabled' : '' ?>">
                            <a class="page-link rounded-pill px-3 py-1.5 <?= $curP >= $totP ? 'text-muted' : 'text-primary' ?>"
                               href="<?= $curP >= $totP ? 'javascript:void(0)' : url('courses?' . http_build_query(array_merge($_GET, ['page' => $curP + 1]))) ?>">
                                Sau<i class="fas fa-chevron-right ms-1"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>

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
