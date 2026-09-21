<?php
$courses   = $courses ?? [];
$roadmap   = $roadmap ?? [];
$teachers  = $teachers ?? [];
$newsList  = $newsList ?? [];
$documents = $documents ?? [];

// Bảng màu gradient theo tên khóa học (đồng bộ với trang courses/index.php)
if (!function_exists('homeCourseBadge')) {
function homeCourseBadge(string $name): array
{
    $u = mb_strtoupper($name);
    if (str_contains($u, 'BEGINNER'))   return ["BEGINNER\nxây gốc", 'linear-gradient(135deg, #F49819 0%, #F8C377 100%)'];
    if (str_contains($u, 'PRE'))        return ["PRE-IELTS\n0 - 3.0", 'linear-gradient(135deg, #E65C00 0%, #F9D423 100%)'];
    if (str_contains($u, 'FRESHMAN'))   return ["FRESHMAN\n3.0 - 3.5", 'linear-gradient(135deg, #e052a0 0%, #f1a7c4 100%)'];
    if (str_contains($u, 'SOPHOMORE'))  return ["SOPHOMORE\n3.5 - 4.5", 'linear-gradient(135deg, #6B0F1A 0%, #B91372 100%)'];
    if (str_contains($u, 'JUNIOR'))     return ["JUNIOR\n4.5 - 5.5", 'linear-gradient(135deg, #4A00E0 0%, #8E2DE2 100%)'];
    if (str_contains($u, 'SENIOR'))     return ["SENIOR\n5.5 - 6.5", 'linear-gradient(135deg, #0f2027 0%, #203a43 100%, #2c5364 100%)'];
    if (str_contains($u, 'EXPERT'))     return ["EXPERT\n6.5 - 7.0", 'linear-gradient(135deg, #11998e 0%, #38ef7d 100%)'];
    if (str_contains($u, 'MASTER'))     return ["MASTER\n7.0 - 7.5", 'linear-gradient(135deg, #3a7bd5 0%, #3a6073 100%)'];
    return ["IELTS\nCOURSE", 'linear-gradient(135deg, #16538E 0%, #1698DC 100%)'];
}
}
?>

<!-- HOME EDU BACKGROUND CONTAINER (GIỐNG TRANG LOGIN) -->
<div class="home-edu-container position-relative w-100">
    <!-- 1. Ambient Dynamic Glowing Orbs -->
    <div class="home-edu-orb home-edu-orb-1" aria-hidden="true"></div>
    <div class="home-edu-orb home-edu-orb-2" aria-hidden="true"></div>
    <div class="home-edu-orb home-edu-orb-3" aria-hidden="true"></div>
    <div class="home-edu-orb home-edu-orb-4" aria-hidden="true"></div>

    <!-- 2. SVG Background Grid & Geometric Waves -->
    <div class="home-edu-bg-grid" aria-hidden="true">
        <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="homeEduDotsPattern" x="0" y="0" width="36" height="36" patternUnits="userSpaceOnUse">
                    <circle cx="2" cy="2" r="1.5" fill="currentColor" opacity="0.32" />
                </pattern>
                <linearGradient id="homeWaveGrad1" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#16538E" stop-opacity="0.14" />
                    <stop offset="100%" stop-color="#F49819" stop-opacity="0.05" />
                </linearGradient>
            </defs>
            <rect width="100%" height="100%" fill="url(#homeEduDotsPattern)" />
            <!-- Soft Dynamic Curved Waves -->
            <path d="M-100,280 C300,80 600,420 1200,160 C1600,-40 1900,350 2200,240" fill="none" stroke="url(#homeWaveGrad1)" stroke-width="2.5" class="home-wave-line" />
            <path d="M-50,550 C350,260 750,680 1350,340 C1750,120 2050,580 2350,420" fill="none" stroke="url(#homeWaveGrad1)" stroke-width="1.8" stroke-dasharray="6,8" class="home-wave-line-reverse" />
        </svg>
    </div>

    <!-- 3. Floating IELTS Educational Vector Icons (Constellation) -->
    <div class="home-particle-icon h-particle-1" title="IELTS Global"><i class="fas fa-earth-americas"></i></div>
    <div class="home-particle-icon h-particle-2" title="Academic Reading"><i class="fas fa-book-open"></i></div>
    <div class="home-particle-icon h-particle-3" title="Target IELTS 8.0"><i class="fas fa-bullseye"></i></div>
    <div class="home-particle-icon h-particle-4" title="Listening Skills"><i class="fas fa-headphones-simple"></i></div>
    <div class="home-particle-icon h-particle-5" title="Writing Task"><i class="fas fa-feather-pointed"></i></div>
    <div class="home-particle-icon h-particle-6" title="Speaking Fluency"><i class="fas fa-comments"></i></div>
    <div class="home-particle-icon h-particle-7" title="Honor Medal"><i class="fas fa-medal"></i></div>
    <div class="home-particle-icon h-particle-8" title="Graduation Cap"><i class="fas fa-graduation-cap"></i></div>
    <div class="home-particle-icon h-particle-9" title="Academic Idea"><i class="fas fa-lightbulb"></i></div>
    <div class="home-particle-icon h-particle-10" title="IELTS Trophy"><i class="fas fa-trophy"></i></div>
    <div class="home-particle-icon h-particle-11" title="Band Score Growth"><i class="fas fa-chart-line"></i></div>
    <div class="home-particle-icon h-particle-12" title="Course Books"><i class="fas fa-book-bookmark"></i></div>
    <div class="home-particle-icon h-particle-13" title="Star Achiever"><i class="fas fa-star"></i></div>
    <div class="home-particle-icon h-particle-14" title="University Campus"><i class="fas fa-building-columns"></i></div>
    <div class="home-particle-icon h-particle-15" title="Mock Test Timer"><i class="fas fa-stopwatch"></i></div>
    <div class="home-particle-icon h-particle-16" title="Study Rocket"><i class="fas fa-rocket"></i></div>

    <!-- 4. Main Home Page Content Wrapper -->
    <div class="home-content-relative position-relative" style="z-index: 5;">

<!-- ============================================================ -->
<!-- HERO -->
<!-- ============================================================ -->
<section class="hero-section rounded-4 mb-4 overflow-hidden position-relative" id="home-hero">
    <div class="row g-0 align-items-center">
        <div class="col-lg-7 p-4 p-md-5">
            <div class="d-inline-flex align-items-center hero-badge mb-3">
                <i class="fas fa-location-dot text-warning me-2"></i>Trung tâm Anh ngữ tại Hải Phòng
            </div>
            <h1 class="fw-bolder text-white mb-3 hero-main-title">
                Chinh phục IELTS cùng <span class="text-warning"><?= e(APP_NAME) ?></span>
            </h1>
            <p class="text-white-50 fw-normal mb-4 hero-subtitle">
                Lộ trình học rõ ràng từ mất gốc đến 7.5+, đội ngũ giảng viên giàu kinh nghiệm, hệ thống quản lý học tập số hóa giúp bạn theo dõi tiến độ mọi lúc mọi nơi.
            </p>

            <!-- Actions Row -->
            <div class="d-flex flex-wrap gap-2.5 align-items-center mb-4 pb-2">
                <?php if (!Session::isLoggedIn()): ?>
                    <button type="button" class="btn btn-hero-login px-3.5 py-2.5 fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="fas fa-right-to-bracket me-2"></i>Đăng nhập
                    </button>
                    <a href="<?= url('lo-trinh') ?>" class="btn btn-hero-outline px-3.5 py-2.5 fw-bold">
                        <i class="fas fa-route me-2"></i>Xem lộ trình
                    </a>
                    <button type="button" class="btn btn-hero-primary px-3.5 py-2.5 fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">
                        <i class="fas fa-pen-to-square me-2"></i>Đăng ký tư vấn
                    </button>
                <?php else: ?>
                    <?php
                        $userRole = Session::get('user_role');
                        $dashboardUrl = match($userRole) {
                            ROLE_ADMIN   => 'admin/dashboard',
                            ROLE_MANAGER => 'manager/dashboard',
                            ROLE_TEACHER => 'teacher/dashboard',
                            default      => 'student/dashboard',
                        };
                        $dashboardLabel = match($userRole) {
                            ROLE_STUDENT => 'Vào góc học tập',
                            default      => 'Vào bàn làm việc',
                        };
                        $dashboardIcon = match($userRole) {
                            ROLE_STUDENT => 'school',
                            default      => 'dashboard',
                        };
                    ?>
                    <a href="<?= url($dashboardUrl) ?>" class="btn btn-hero-login px-3.5 py-2.5 fw-bold d-inline-flex align-items-center gap-1.5">
                        <span class="material-symbols-outlined fs-5"><?= $dashboardIcon ?></span>
                        <span><?= $dashboardLabel ?></span>
                    </a>
                    <a href="<?= url('lo-trinh') ?>" class="btn btn-hero-outline px-3.5 py-2.5 fw-bold">
                        <i class="fas fa-route me-2"></i>Xem lộ trình
                    </a>
                <?php endif; ?>
            </div>

            <!-- Stats Bar (Gọn gàng trên 1 hàng) -->
            <div class="hero-stats-grid pt-3 border-top border-white border-opacity-10">
                <div class="row g-3">
                    <div class="col-4">
                        <div class="hero-stat-item">
                            <div class="hero-stat-num text-white fw-bolder"><?= count($roadmap) ?: 8 ?>+</div>
                            <div class="hero-stat-label text-white-50">Khóa học IELTS</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="hero-stat-item">
                            <div class="hero-stat-num text-warning fw-bolder">3</div>
                            <div class="hero-stat-label text-white-50">Cơ sở Hải Phòng</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="hero-stat-item">
                            <div class="hero-stat-num text-info fw-bolder">1 : 12</div>
                            <div class="hero-stat-label text-white-50">Mô hình lớp học</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center p-4">
            <div class="hero-visual-card position-relative d-flex align-items-center justify-content-center">
                <div class="hero-visual-ring"></div>
                <div class="hero-visual-glow"></div>
                <img src="<?= url('default_images/mascot.png') ?>" alt="Linh vật <?= e(APP_NAME) ?>" class="hero-visual-img position-relative" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- VERTICAL MILESTONE TRACKER (LEFT RAIL) -->
<!-- ============================================================ -->
<aside class="home-milestone-rail" id="homeMilestoneNav" aria-label="Cột mốc nội dung Trang chủ">
    <div class="milestone-track-container">
        <!-- Connecting Spine Lines -->
        <div class="milestone-spine-bg" aria-hidden="true"></div>
        <div class="milestone-spine-progress" id="milestoneProgressLine" aria-hidden="true"></div>

        <ul class="milestone-list list-unstyled mb-0">
            <!-- 01: Hero / Trang chủ -->
            <li class="milestone-item">
                <a href="#home-hero" class="milestone-link active" data-target="home-hero" title="01. Trang chủ">
                    <span class="milestone-node">
                        <i class="fas fa-house"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">01</span>
                        <span class="milestone-title">Trang chủ</span>
                    </span>
                </a>
            </li>

            <!-- 02: Về chúng tôi -->
            <li class="milestone-item">
                <a href="#section-about" class="milestone-link" data-target="section-about" title="02. Về chúng tôi">
                    <span class="milestone-node">
                        <i class="fas fa-building-columns"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">02</span>
                        <span class="milestone-title">Về chúng tôi</span>
                    </span>
                </a>
            </li>

            <!-- 03: Lộ trình & Khóa học -->
            <li class="milestone-item">
                <a href="#section-roadmap" class="milestone-link" data-target="section-roadmap" title="03. Lộ trình & Khóa học">
                    <span class="milestone-node">
                        <i class="fas fa-graduation-cap"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">03</span>
                        <span class="milestone-title">Lộ trình &amp; Khóa học</span>
                    </span>
                </a>
            </li>

            <!-- 04: Tin tức -->
            <li class="milestone-item">
                <a href="#section-news" class="milestone-link" data-target="section-news" title="04. Tin tức & Sự kiện">
                    <span class="milestone-node">
                        <i class="fas fa-newspaper"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">04</span>
                        <span class="milestone-title">Tin tức &amp; Sự kiện</span>
                    </span>
                </a>
            </li>

            <!-- 05: Tài liệu -->
            <li class="milestone-item">
                <a href="#section-documents" class="milestone-link" data-target="section-documents" title="05. Tài liệu & Đề thi">
                    <span class="milestone-node">
                        <i class="fas fa-book-open"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">05</span>
                        <span class="milestone-title">Tài liệu &amp; Đề thi</span>
                    </span>
                </a>
            </li>

            <!-- 06: Giảng viên -->
            <li class="milestone-item">
                <a href="#section-teachers" class="milestone-link" data-target="section-teachers" title="06. Đội ngũ giảng viên">
                    <span class="milestone-node">
                        <i class="fas fa-chalkboard-user"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">06</span>
                        <span class="milestone-title">Giảng viên</span>
                    </span>
                </a>
            </li>

            <!-- 07: Thành tích -->
            <li class="milestone-item">
                <a href="#section-achievements" class="milestone-link" data-target="section-achievements" title="07. Thành tích & Cảm nhận">
                    <span class="milestone-node">
                        <i class="fas fa-trophy"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">07</span>
                        <span class="milestone-title">Thành tích học viên</span>
                    </span>
                </a>
            </li>

            <!-- 08: Cơ sở -->
            <li class="milestone-item">
                <a href="#section-campuses" class="milestone-link" data-target="section-campuses" title="08. Cơ sở đào tạo">
                    <span class="milestone-node">
                        <i class="fas fa-location-dot"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">08</span>
                        <span class="milestone-title">Cơ sở Hải Phòng</span>
                    </span>
                </a>
            </li>

            <!-- 09: Đăng ký tư vấn -->
            <li class="milestone-item">
                <a href="#" class="milestone-link milestone-link-cta" data-bs-toggle="modal" data-bs-target="#registerModal" title="09. Đăng ký học">
                    <span class="milestone-node">
                        <i class="fas fa-pen-to-square"></i>
                    </span>
                    <span class="milestone-label">
                        <span class="milestone-step">09</span>
                        <span class="milestone-title">Đăng ký tư vấn</span>
                    </span>
                </a>
            </li>
        </ul>
    </div>
</aside>

<!-- Backdrop overlay for mobile drawer -->
<div class="milestone-mobile-backdrop d-xl-none" id="milestoneMobileBackdrop"></div>

<!-- Mobile Floating Trigger Button -->
<button class="milestone-mobile-trigger d-xl-none" id="milestoneMobileTrigger" aria-label="Mục lục các phần trang chủ" title="Mục lục các phần">
    <i class="fas fa-route"></i>
    <span>Mục lục</span>
</button>

<!-- ============================================================ -->
<!-- VỀ CHÚNG TÔI: LOGIN LANGUAGE - UNLOCK YOUR SUCCESS -->
<!-- ============================================================ -->
<section class="about-intro-section rounded-4 p-4 p-md-5 mb-5 position-relative" id="section-about">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge about-intro-badge mb-3">
                <i class="fas fa-building-columns me-1"></i> Về chúng tôi
            </span>
            <h2 class="fw-bolder text-primary-custom mb-3" style="font-size: clamp(1.6rem, 3.5vw, 2.3rem); letter-spacing:-0.5px; line-height:1.25;">
                LOGIN LANGUAGE – <span class="text-gradient-orange">UNLOCK YOUR SUCCESS</span>
            </h2>
            <p class="text-secondary fw-medium mb-3" style="font-size:1.02rem; text-align: justify;">
                <strong>IELTS LOGIN</strong> là thương hiệu trực thuộc <strong>Công ty Cổ phần Giáo Dục LOGIN LANGUAGE</strong> – đơn vị đào tạo tiếng Anh toàn diện 4 kỹ năng <em>Nghe - Nói - Đọc - Viết</em> và luyện thi IELTS chuẩn quốc tế uy tín hàng đầu tại Hải Phòng, đồng thời mở rộng mô hình đào tạo trực tuyến tương tác cao cho học viên trên toàn quốc.
            </p>
            <p class="text-secondary small mb-4" style="text-align: justify;">
                Với phương châm đặt học viên làm trung tâm, trung tâm chuyên cung cấp các chương trình đào tạo từ xây gốc căn bản đến IELTS chuyên sâu 7.5+ cho học sinh THCS, THPT, sinh viên và người đi làm. Đặc biệt, tất cả các khóa học đều có <strong>cam kết chuẩn đầu ra bằng văn bản pháp lý</strong>, kết hợp cùng hệ thống quản lý học tập số hóa theo thời gian thực.
            </p>
            <div class="d-flex flex-wrap gap-3 align-items-center mb-2">
                <a href="<?= url('gioi-thieu') ?>" class="btn btn-outline-primary-custom fw-bold px-4 py-2">
                    <i class="fas fa-circle-info me-2"></i>Tìm hiểu thêm về chúng tôi
                </a>
                <button type="button" class="btn btn-hero-primary px-4 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">
                    <i class="fas fa-file-signature me-2"></i>Đăng ký tư vấn lộ trình
                </button>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="about-stats-grid">
                <div class="about-value-box p-3 rounded-4 mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="value-icon-circle bg-orange me-3"><i class="fas fa-heart"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Thấu hiểu (Understanding)</h6>
                            <span class="text-muted small">Kiểm tra đầu vào đa kỹ năng, thấu hiểu điểm nghẽn</span>
                        </div>
                    </div>
                    <p class="text-secondary small mb-0">Thiết kế lộ trình học cá nhân hóa theo đúng năng lực và mục tiêu từng học viên.</p>
                </div>
                <div class="about-value-box p-3 rounded-4 mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="value-icon-circle bg-blue me-3"><i class="fas fa-award"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Xuất sắc (Excellence)</h6>
                            <span class="text-muted small">Chất lượng học thuật chuẩn Cambridge & Oxford</span>
                        </div>
                    </div>
                    <p class="text-secondary small mb-0">100% giáo viên đạt 7.5 - 8.5+ IELTS, có chứng chỉ sư phạm và bằng cấp quốc tế.</p>
                </div>
                <div class="about-value-box p-3 rounded-4 mb-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="value-icon-circle bg-green me-3"><i class="fas fa-handshake-angle"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Đồng hành (Mentorship)</h6>
                            <span class="text-muted small">Sĩ số tinh gọn 1-12, kèm 1:1 miễn phí</span>
                        </div>
                    </div>
                    <p class="text-secondary small mb-0">Giảng viên và trợ giảng hỗ trợ chữa bài chi tiết, bổ trợ kiến thức hàng tuần.</p>
                </div>
                <div class="about-value-box p-3 rounded-4">
                    <div class="d-flex align-items-center mb-2">
                        <div class="value-icon-circle bg-purple me-3"><i class="fas fa-shield-halved"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Tin cậy (Reliability)</h6>
                            <span class="text-muted small">Minh bạch số hóa & Hợp đồng pháp lý</span>
                        </div>
                    </div>
                    <p class="text-secondary small mb-0">Hệ thống theo dõi điểm danh, điểm số minh bạch; cam kết đầu ra bằng văn bản.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- PHƯƠNG PHÁP ĐỘC QUYỀN: STUDENT-CENTERED LEARNING (SCL) -->
<!-- ============================================================ -->
<section class="scl-section rounded-4 p-4 p-md-5 mb-5 text-white position-relative overflow-hidden">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="badge hero-badge mb-3">
                <i class="fas fa-lightbulb me-1"></i> Phương pháp độc quyền
            </span>
            <h2 class="fw-bolder text-white mb-3" style="font-size: clamp(1.6rem, 3.5vw, 2.2rem); letter-spacing:-0.5px;">
                Lấy Học Sinh Làm Trung Tâm<br>(Student-Centered Learning)
            </h2>
            <p class="text-white-50 mb-4 pe-lg-4" style="text-align: justify; font-size:1.02rem;">
                Tại <strong><?= e(APP_NAME) ?></strong>, chúng tôi áp dụng triết lý <strong>Student-Centered Learning (SCL)</strong> hiện đại: người học không chỉ tiếp thu thụ động mà trở thành <strong>người đồng sáng tạo</strong> ra nội dung học tập cho chính mình. Thay vì áp đặt một khuôn mẫu giảng dạy cứng nhắc, giảng viên thiết kế bài giảng bám sát năng lực thực tế, sở thích và tốc độ tiếp thu của từng bạn.
            </p>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="scl-pill p-3 rounded-3 text-center">
                        <div class="scl-pill-icon mb-2"><i class="fas fa-book-open-reader"></i></div>
                        <h6 class="fw-bold mb-1 text-white">Từ vựng thực chiến</h6>
                        <span class="small text-white-50">Vocabulary in Use theo chủ điểm đề thi thật</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="scl-pill p-3 rounded-3 text-center">
                        <div class="scl-pill-icon mb-2"><i class="fas fa-microphone-lines"></i></div>
                        <h6 class="fw-bold mb-1 text-white">Chuẩn hóa ngữ âm</h6>
                        <span class="small text-white-50">Làm chủ 44 âm IPA, nối âm và ngữ điệu tự nhiên</span>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="scl-pill p-3 rounded-3 text-center">
                        <div class="scl-pill-icon mb-2"><i class="fas fa-pen-nib"></i></div>
                        <h6 class="fw-bold mb-1 text-white">Ngữ pháp ứng dụng</h6>
                        <span class="small text-white-50">Ứng dụng trực tiếp vào 4 kỹ năng Nghe - Nói - Đọc - Viết</span>
                    </div>
                </div>
            </div>
            <p class="text-white-50 small mb-0">
                <i class="fas fa-check-circle text-warning me-2"></i>Giúp học viên phát triển toàn diện 4 kỹ năng cốt lõi của công dân toàn cầu: <strong>Tự định hướng, Tư duy phản biện, Sáng tạo và Hợp tác</strong>.
            </p>
        </div>
        <div class="col-lg-5 text-center">
            <div class="scl-badge-card p-4 rounded-4 text-center">
                <div class="scl-badge-icon mx-auto mb-3">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h4 class="fw-bolder text-white mb-2">Đồng Sáng Tạo Tri Thức</h4>
                <p class="text-white-50 small mb-4">Chủ động quyết định: Học Cái gì (What) - Khi nào (When) - Học như thế nào (How) để tối ưu thời gian bứt phá band điểm.</p>
                <div class="d-flex justify-content-center gap-3">
                    <div class="scl-metric text-center">
                        <span class="fw-bolder text-warning d-block" style="font-size: 1.6rem;">1 : 12</span>
                        <span class="small text-white-50">Sĩ số tối đa</span>
                    </div>
                    <div class="border-end border-white-50 opacity-25"></div>
                    <div class="scl-metric text-center">
                        <span class="fw-bolder text-warning d-block" style="font-size: 1.6rem;">100%</span>
                        <span class="small text-white-50">Cam kết đầu ra</span>
                    </div>
                    <div class="border-end border-white-50 opacity-25"></div>
                    <div class="scl-metric text-center">
                        <span class="fw-bolder text-warning d-block" style="font-size: 1.6rem;">1:1</span>
                        <span class="small text-white-50">Bổ trợ miễn phí</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- 5 LỢI THẾ VƯỢT TRỘI KHI CHỌN LOGIN LANGUAGE -->
<!-- ============================================================ -->
<section class="mb-5">
    <div class="text-center mb-4">
        <span class="badge about-intro-badge mb-2">Lợi thế cạnh tranh</span>
        <h2 class="fw-bolder text-primary-custom" style="font-size:1.9rem; letter-spacing:-0.5px;">Tại sao bạn nên chọn <?= e(APP_NAME) ?>?</h2>
        <p class="text-secondary fw-medium mb-0">Hệ sinh thái đào tạo toàn diện, đồng hành cùng học viên từ ngày đầu đến khi cầm chứng chỉ IELTS trên tay.</p>
    </div>
    <div class="row g-4 justify-content-center">
        <div class="col-md-6 col-lg-4">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-layer-group"></i></div>
                <h5 class="fw-bold mb-2">1. Phân lớp chuẩn xác</h5>
                <p class="text-secondary small mb-0">Quy trình kiểm tra đầu vào chuyên sâu cả 4 kỹ năng có sự đánh giá của chuyên gia, đảm bảo bạn được xếp đúng lớp, học đúng trình độ.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-people-roof"></i></div>
                <h5 class="fw-bold mb-2">2. Mô hình lớp tinh gọn</h5>
                <p class="text-secondary small mb-0">Mô hình ưu việt 1-1, 1-3, 1-6 đến tối đa 12 học viên/lớp. Giảng viên tương tác trực tiếp và sửa chi tiết từng lỗi phát âm, bài viết.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-route"></i></div>
                <h5 class="fw-bold mb-2">3. Lộ trình chiều sâu & Cam kết</h5>
                <p class="text-secondary small mb-0">Lộ trình học 8 cấp độ từ Beginner (mất gốc) đến Master 7.5+. Có hợp đồng cam kết đầu ra bằng văn bản pháp lý cho từng khóa học.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-book-bookmark"></i></div>
                <h5 class="fw-bold mb-2">4. Học IELTS bài bản chuẩn quốc tế</h5>
                <p class="text-secondary small mb-0">Chương trình học được tối ưu trên giáo trình cập nhật liên tục từ các nhà xuất bản hàng đầu thế giới: Cambridge, Macmillan, Oxford.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-4">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-laptop-file"></i></div>
                <h5 class="fw-bold mb-2">5. Học linh động Offline & Online</h5>
                <p class="text-secondary small mb-0">Linh hoạt lựa chọn học trực tiếp tại 3 cơ sở tiện nghi ở Hải Phòng hoặc học trực tuyến tương tác cao, thuận tiện cho học viên ở xa.</p>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- LỘ TRÌNH HỌC & KHÓA HỌC (TEASER) -->
<!-- ============================================================ -->
<section class="mb-5" id="section-roadmap">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <h2 class="fw-bolder text-primary-custom mb-1" style="font-size:1.9rem; letter-spacing:-0.5px;">Lộ trình học IELTS</h2>
            <p class="text-secondary fw-medium mb-0">Từ mất gốc đến 7.5+ IELTS, mỗi bước đi đều có mục tiêu rõ ràng.</p>
        </div>
        <a href="<?= url('lo-trinh') ?>" class="btn btn-outline-primary-custom fw-bold px-4">
            Xem lộ trình đầy đủ <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-3 justify-content-center" id="section-courses">
        <?php foreach ($courses as $course): [$badgeText, $gradient] = homeCourseBadge($course['name']); ?>
            <div class="col-6 col-sm-6 col-md-4 col-lg-3 d-flex">
                <div class="card course-public-card text-dark w-100 shadow-sm border-0 overflow-hidden d-flex flex-column transition-all">
                    <a href="<?= url('lo-trinh?course_id=' . (int)$course['id']) ?>" class="position-relative overflow-hidden d-block text-decoration-none" style="height: 135px; background: #e8eef8;">
                        <img src="<?= course_image($course['thumbnail'] ?? null) ?>" 
                             alt="<?= e($course['name']) ?>" 
                             class="w-100 h-100 object-fit-cover transition-transform" 
                             onerror="this.onerror=null;this.src='<?= default_course_image() ?>';">
                        <span class="badge position-absolute top-0 start-0 m-2 shadow-sm fw-bold" 
                              style="background: <?= $gradient ?>; color: #fff; font-size: 0.72rem; padding: 4px 8px; border-radius: 6px;">
                            <?= e(explode("\n", $badgeText)[0]) ?>
                        </span>
                        <?php if (!empty($course['target_score'])): ?>
                        <span class="badge position-absolute bottom-0 end-0 m-2 shadow-sm fw-bold" 
                              style="background: rgba(0,0,0,0.68); color: #fff; font-size: 0.7rem; backdrop-filter: blur(4px);">
                            Target: <?= e($course['target_score']) ?>
                        </span>
                        <?php endif; ?>
                    </a>
                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between text-center">
                        <a href="<?= url('lo-trinh?course_id=' . (int)$course['id']) ?>" class="text-decoration-none">
                            <h6 class="course-card-title fw-bold text-uppercase mb-2 text-dark" style="font-size: 0.88rem;">
                                <?= e($course['name']) ?>
                            </h6>
                        </a>
                        <div class="d-flex flex-column gap-1.5 pt-1">
                            <a href="<?= url('lo-trinh?course_id=' . (int)$course['id']) ?>" class="btn btn-sm btn-primary-custom text-white fw-bold py-1.5 px-2 rounded-pill text-nowrap shadow-sm" style="font-size: 0.78rem;">
                                <i class="fas fa-route me-1"></i>Xem lộ trình chi tiết
                            </a>
                            <a href="<?= url('courses/' . (int)$course['id']) ?>" class="text-muted small text-decoration-none pt-1" style="font-size: 0.75rem;">
                                Thông tin khóa học <i class="fas fa-chevron-right ms-0.5" style="font-size: 0.65rem;"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============================================================ -->
<!-- TIN TỨC MỚI NHẤT -->
<!-- ============================================================ -->
<?php if (!empty($newsList)): ?>
<section class="mb-5" id="section-news">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <h2 class="fw-bolder text-primary-custom mb-1" style="font-size:1.9rem; letter-spacing:-0.5px;">Tin tức &amp; sự kiện</h2>
            <p class="text-secondary fw-medium mb-0">Cập nhật mới nhất từ <?= e(APP_NAME) ?>.</p>
        </div>
        <a href="<?= url('tin-tuc') ?>" class="btn btn-outline-primary-custom fw-bold px-4">
            Xem tất cả tin tức <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-4">
        <?php foreach ($newsList as $news): ?>
            <div class="col-md-4">
                <a href="<?= url('news/' . $news['slug']) ?>" class="text-decoration-none">
                    <div class="home-news-card h-100">
                        <img src="<?= news_image($news['thumbnail'] ?? null) ?>" 
                             class="home-news-thumb" 
                             alt="<?= e($news['title']) ?>"
                             onerror="this.onerror=null;this.src='<?= default_news_image() ?>';">
                        <div class="p-4">
                            <span class="text-muted small"><i class="far fa-clock me-1"></i><?= formatDate($news['created_at']) ?></span>
                            <h6 class="fw-bold mt-2 mb-2 text-dark"><?= e($news['title']) ?></h6>
                            <p class="text-secondary small mb-0"><?= e(truncate(strip_tags($news['summary'] ?? ''), 90)) ?></p>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================ -->
<!-- KHO TÀI LIỆU MẪU -->
<!-- ============================================================ -->
<?php if (!empty($documents)): ?>
<section class="mb-5" id="section-documents">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <h2 class="fw-bolder text-primary-custom mb-1" style="font-size:1.9rem; letter-spacing:-0.5px;">Kho tài liệu học tập</h2>
            <p class="text-secondary fw-medium mb-0">Một số tài liệu mẫu để bạn tham khảo trước khi đăng ký.</p>
        </div>
        <a href="<?= url('tai-lieu') ?>" class="btn btn-outline-primary-custom fw-bold px-4">
            Xem toàn bộ tài liệu <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-3">
        <?php foreach ($documents as $doc): ?>
            <div class="col-6 col-md-3">
                <a href="<?= url('tai-lieu/' . $doc['slug']) ?>" class="text-decoration-none">
                    <div class="home-doc-card h-100 p-3 text-center">
                        <div class="home-doc-icon mx-auto mb-2">
                            <i class="fas <?= $doc['category'] === 'video' || $doc['category'] === 'listening-video' ? 'fa-circle-play' : ($doc['category'] === 'game' ? 'fa-gamepad' : 'fa-file-lines') ?>"></i>
                        </div>
                        <h6 class="fw-bold small mb-0 text-dark"><?= e(truncate($doc['title'], 44)) ?></h6>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================ -->
<!-- GIẢNG VIÊN (TEASER) -->
<!-- ============================================================ -->
<?php if (!empty($teachers)): ?>
<section class="mb-5" id="section-teachers">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <h2 class="fw-bolder text-primary-custom mb-1" style="font-size:1.9rem; letter-spacing:-0.5px;">Đội ngũ giảng viên</h2>
            <p class="text-secondary fw-medium mb-0">Giàu kinh nghiệm, đồng hành cùng học viên trên từng chặng đường.</p>
        </div>
        <a href="<?= url('giao-vien') ?>" class="btn btn-outline-primary-custom fw-bold px-4">
            Xem tất cả giảng viên <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="row g-4">
        <?php foreach ($teachers as $t): ?>
            <div class="col-6 col-md-3">
                <div class="teacher-card h-100 p-4 text-center">
                    <?= renderAvatar($t['avatar'] ?? null, $t['full_name'], 88, '1.4rem', 'mx-auto mb-3', 'teacher') ?>
                    <h6 class="fw-bold mb-1"><?= e($t['full_name']) ?></h6>
                    <p class="text-secondary small mb-0"><?= e($t['specialization'] ?: 'Giảng viên IELTS') ?></p>
                    <?php if (!empty($t['experience_years'])): ?>
                        <span class="badge teacher-exp-badge mt-2"><?= (int)$t['experience_years'] ?> năm kinh nghiệm</span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- ============================================================ -->
<!-- BẢNG VÀNG THÀNH TÍCH & CẢM NHẬN HỌC VIÊN -->
<!-- ============================================================ -->
<section class="mb-5" id="section-achievements">
    <div class="text-center mb-4">
        <span class="badge about-intro-badge mb-2"><i class="fas fa-trophy me-1"></i> Minh chứng chất lượng</span>
        <h2 class="fw-bolder text-primary-custom" style="font-size:1.9rem; letter-spacing:-0.5px;">Bảng vàng thành tích &amp; Cảm nhận học viên</h2>
        <p class="text-secondary fw-medium mb-0">Hàng nghìn học viên tại Hải Phòng đã bứt phá band điểm và tự tin chinh phục mục tiêu cùng <?= e(APP_NAME) ?>.</p>
    </div>

    <!-- Stat Highlights -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="proof-stat-card p-3 rounded-4 text-center">
                <div class="fw-bolder text-primary-custom proof-stat-number">98%</div>
                <div class="text-secondary small fw-medium">Học viên đạt &amp; vượt target cam kết</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="proof-stat-card p-3 rounded-4 text-center">
                <div class="fw-bolder text-primary-custom proof-stat-number">1.000+</div>
                <div class="text-secondary small fw-medium">Chứng chỉ IELTS 6.5 - 8.0+ đã trao</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="proof-stat-card p-3 rounded-4 text-center">
                <div class="fw-bolder text-primary-custom proof-stat-number">100%</div>
                <div class="text-secondary small fw-medium">Giảng viên đạt IELTS 7.5 - 8.5+</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="proof-stat-card p-3 rounded-4 text-center">
                <div class="fw-bolder text-primary-custom proof-stat-number">1 : 1</div>
                <div class="text-secondary small fw-medium">Bổ trợ &amp; chấm chữa bài chi tiết</div>
            </div>
        </div>
    </div>

    <!-- Student Score Highlights (Hall of Fame) -->
    <div class="row g-3 mb-4">
        <!-- Student 1 -->
        <div class="col-md-4 col-sm-6">
            <div class="achievement-card p-3 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-2 py-1"><i class="fas fa-medal me-1"></i>IELTS 8.0 Overall</span>
                        <span class="text-muted small">R: 8.5 | L: 8.5</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <img src="<?= asset('uploads/avatars/student_fame_1.jpg') ?>" alt="Phạm Thị Thanh Hương" class="rounded-circle object-fit-cover me-3 border border-2 border-warning flex-shrink-0 shadow-sm" style="width: 54px; height: 54px;" />
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Phạm Thị Thanh Hương</h6>
                            <p class="text-secondary small mb-0"><i class="fas fa-school me-1 text-primary-custom"></i>Cựu HS THPT Chuyên Trần Phú</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student 2 -->
        <div class="col-md-4 col-sm-6">
            <div class="achievement-card p-3 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-2 py-1"><i class="fas fa-medal me-1"></i>IELTS 7.5 Overall</span>
                        <span class="text-muted small">S: 7.5 | W: 7.0</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <img src="<?= asset('uploads/avatars/student_fame_2.jpg') ?>" alt="Phạm Kiều Linh" class="rounded-circle object-fit-cover me-3 border border-2 border-warning flex-shrink-0 shadow-sm" style="width: 54px; height: 54px;" />
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Phạm Kiều Linh</h6>
                            <p class="text-secondary small mb-0"><i class="fas fa-building-columns me-1 text-primary-custom"></i>Sinh viên ĐH Ngoại Thương</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student 3 -->
        <div class="col-md-4 col-sm-6">
            <div class="achievement-card p-3 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-2 py-1"><i class="fas fa-medal me-1"></i>IELTS 7.5 Overall</span>
                        <span class="text-muted small text-success fw-semibold"><i class="fas fa-bullseye me-1"></i>Reading 9.0 tuyệt đối</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <img src="<?= asset('uploads/avatars/student_fame_3.jpg') ?>" alt="Vũ Văn Hùng Thắng" class="rounded-circle object-fit-cover me-3 border border-2 border-warning flex-shrink-0 shadow-sm" style="width: 54px; height: 54px;" />
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Vũ Văn Hùng Thắng</h6>
                            <p class="text-secondary small mb-0"><i class="fas fa-chalkboard-user me-1 text-primary-custom"></i>Học viên &amp; Giảng viên Login</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student 4 -->
        <div class="col-md-4 col-sm-6">
            <div class="achievement-card p-3 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-info text-dark fw-bold px-2 py-1"><i class="fas fa-star me-1"></i>IELTS 7.0 Overall</span>
                        <span class="text-muted small">Listening 8.0</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <img src="<?= asset('uploads/avatars/student_fame_4.jpg') ?>" alt="Phạm Thanh Tùng" class="rounded-circle object-fit-cover me-3 border border-2 border-info flex-shrink-0 shadow-sm" style="width: 54px; height: 54px;" />
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Phạm Thanh Tùng</h6>
                            <p class="text-secondary small mb-0"><i class="fas fa-school me-1 text-primary-custom"></i>Cựu học sinh THPT Ngô Quyền</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student 5 -->
        <div class="col-md-4 col-sm-6">
            <div class="achievement-card p-3 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-info text-dark fw-bold px-2 py-1"><i class="fas fa-star me-1"></i>IELTS 6.5 Overall</span>
                        <span class="text-muted small text-primary-custom fw-semibold">Bứt phá từ mất gốc</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <img src="<?= asset('uploads/avatars/student_fame_5.jpg') ?>" alt="Nguyễn Phương Thảo" class="rounded-circle object-fit-cover me-3 border border-2 border-info flex-shrink-0 shadow-sm" style="width: 54px; height: 54px;" />
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Nguyễn Phương Thảo</h6>
                            <p class="text-secondary small mb-0"><i class="fas fa-anchor me-1 text-primary-custom"></i>Sinh viên ĐH Hàng Hải VN</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Student 6 -->
        <div class="col-md-4 col-sm-6">
            <div class="achievement-card p-3 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-2 py-1"><i class="fas fa-medal me-1"></i>IELTS 7.5 Overall</span>
                        <span class="text-muted small">W: 7.5 | S: 7.0</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <img src="<?= asset('uploads/avatars/student_fame_6.jpg') ?>" alt="Trần Minh Hoàng" class="rounded-circle object-fit-cover me-3 border border-2 border-warning flex-shrink-0 shadow-sm" style="width: 54px; height: 54px;" />
                        <div>
                            <h6 class="fw-bold mb-1 text-dark">Trần Minh Hoàng</h6>
                            <p class="text-secondary small mb-0"><i class="fas fa-school me-1 text-primary-custom"></i>Cựu học sinh THPT Thái Phiên</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Testimonials Cards -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="testimonial-card p-4 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="text-warning mb-2">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-secondary small mb-3 fst-italic">
                        "Tôi thật sự rất cảm kích vì đã tham gia khóa học IELTS tại Login Language. Nhờ phương pháp Student-Centered Learning và sự kèm cặp sát sao của thầy cô, tôi từ mất gốc đã tự tin đạt 6.5 IELTS chỉ sau 2 khóa học."
                    </p>
                </div>
                <div class="d-flex align-items-center pt-3 border-top">
                    <img src="<?= asset('uploads/avatars/student_testimonial_1.jpg') ?>" alt="Nguyễn Minh Anh" class="rounded-circle object-fit-cover me-3 border border-2 border-primary border-opacity-25 flex-shrink-0 shadow-sm" style="width: 50px; height: 50px;" />
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Nguyễn Minh Anh</h6>
                        <span class="text-muted small">Học viên khóa Pre &amp; Junior (Target 6.5)</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimonial-card p-4 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="text-warning mb-2">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-secondary small mb-3 fst-italic">
                        "Khóa học IELTS ở đây là một trải nghiệm tuyệt vời. Sĩ số lớp chỉ 10 bạn nên được giáo viên sửa phát âm và chấm bài viết Task 1, Task 2 cực kỳ tỉ mỉ. Tài liệu học bám sát format đề thi thật giúp tôi tự tin bước vào phòng thi."
                    </p>
                </div>
                <div class="d-flex align-items-center pt-3 border-top">
                    <img src="<?= asset('uploads/avatars/student_testimonial_2.jpg') ?>" alt="Đặng Thị Thanh Hà" class="rounded-circle object-fit-cover me-3 border border-2 border-primary border-opacity-25 flex-shrink-0 shadow-sm" style="width: 50px; height: 50px;" />
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Đặng Thị Thanh Hà</h6>
                        <span class="text-muted small">Học viên khóa Senior &amp; Expert (IELTS 7.5)</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="testimonial-card p-4 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="text-warning mb-2">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                    </div>
                    <p class="text-secondary small mb-3 fst-italic">
                        "Môi trường học tập rất năng động và truyền cảm hứng. Các buổi bổ trợ 1:1 hàng tuần giúp tôi bù đắp ngay những phần kiến thức chưa vững. Hệ thống quản lý điểm thi, bài tập trên web rất tiện lợi để theo dõi tiến độ."
                    </p>
                </div>
                <div class="d-flex align-items-center pt-3 border-top">
                    <img src="<?= asset('uploads/avatars/student_testimonial_3.jpg') ?>" alt="Nguyễn Thanh Nhung" class="rounded-circle object-fit-cover me-3 border border-2 border-primary border-opacity-25 flex-shrink-0 shadow-sm" style="width: 50px; height: 50px;" />
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">Nguyễn Thanh Nhung</h6>
                        <span class="text-muted small">Học viên khóa Sophomore &amp; Senior (IELTS 7.0)</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- HỆ THỐNG 3 CƠ SỞ ĐÀO TẠO TẠI HẢI PHÒNG -->
<!-- ============================================================ -->
<section class="campus-section rounded-4 p-4 p-md-5 mb-5 text-white position-relative" id="section-campuses">
    <div class="text-center mb-4">
        <span class="badge hero-badge mb-2"><i class="fas fa-location-dot me-1"></i> Cơ sở đào tạo</span>
        <h2 class="fw-bolder text-white" style="font-size:1.9rem; letter-spacing:-0.5px;">Hệ thống cơ sở đào tạo tại Hải Phòng</h2>
        <p class="text-white-50 fw-medium mb-0">Cơ sở vật chất hiện đại chuẩn quốc tế, trang bị bảng tương tác, màn hình LED sẵn sàng đón tiếp học viên.</p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="campus-card p-4 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1">Cơ sở 1 (Trụ sở chính)</span>
                        <i class="fas fa-building text-warning fs-5"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Cơ sở Lê Chân</h5>
                    <p class="text-white-50 small mb-3">
                        <i class="fas fa-map-pin text-warning me-2"></i>Số 92 Nguyễn Đức Cảnh, phường An Biên, quận Lê Chân, Hải Phòng
                    </p>
                    <p class="text-white-50 small mb-0">
                        <i class="fas fa-circle-check text-success me-2"></i>Trung tâm điều hành, phòng thi thử Mock Test và khu vực tư vấn chuyên sâu.
                    </p>
                </div>
                <div class="pt-3 mt-3 border-top border-white-50 border-opacity-25">
                    <a href="tel:0358648248" class="text-warning text-decoration-none fw-bold small">
                        <i class="fas fa-phone me-1"></i> 0358.648.248
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="campus-card p-4 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1">Cơ sở 2</span>
                        <i class="fas fa-building text-warning fs-5"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Cơ sở Kiến An</h5>
                    <p class="text-white-50 small mb-3">
                        <i class="fas fa-map-pin text-warning me-2"></i>Số 59 Trần Thành Ngọ, phường Phù Liễn, quận Kiến An, Hải Phòng
                    </p>
                    <p class="text-white-50 small mb-0">
                        <i class="fas fa-circle-check text-success me-2"></i>Không gian học tập trẻ trung, phòng học nhóm mở và thư viện tài liệu phong phú.
                    </p>
                </div>
                <div class="pt-3 mt-3 border-top border-white-50 border-opacity-25">
                    <a href="tel:0369396566" class="text-warning text-decoration-none fw-bold small">
                        <i class="fas fa-phone me-1"></i> 036.939.6566
                    </a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="campus-card p-4 rounded-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-1">Cơ sở 3</span>
                        <i class="fas fa-building text-warning fs-5"></i>
                    </div>
                    <h5 class="fw-bold text-white mb-2">Cơ sở An Dương</h5>
                    <p class="text-white-50 small mb-3">
                        <i class="fas fa-map-pin text-warning me-2"></i>Số 205 đường tỉnh 351, thị trấn An Dương, huyện An Dương, Hải Phòng
                    </p>
                    <p class="text-white-50 small mb-0">
                        <i class="fas fa-circle-check text-success me-2"></i>Trang bị máy chiếu, điều hòa và hệ thống âm thanh tiêu chuẩn cho luyện nghe IELTS.
                    </p>
                </div>
                <div class="pt-3 mt-3 border-top border-white-50 border-opacity-25">
                    <a href="tel:0345684858" class="text-warning text-decoration-none fw-bold small">
                        <i class="fas fa-phone me-1"></i> 0345.684.858
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="d-flex flex-wrap justify-content-center align-items-center gap-4 text-center pt-2">
        <span class="small text-white-50"><i class="fas fa-envelope text-warning me-1"></i> ieltslogin.haiphong@gmail.com</span>
        <span class="small text-white-50"><i class="fas fa-clock text-warning me-1"></i> Giờ làm việc: 08:00 - 21:30 (Thứ 2 - Chủ Nhật)</span>
        <button type="button" class="btn btn-hero-primary btn-sm px-3 py-2 fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">
            <i class="fas fa-calendar-check me-1"></i> Đặt lịch hẹn tham quan cơ sở
        </button>
    </div>
</section>

<!-- ============================================================ -->
<!-- CTA CUỐI TRANG -->
<!-- ============================================================ -->
<section class="cta-banner rounded-4 text-center px-4 py-5 mb-3">
    <h2 class="fw-bolder text-white mb-2" style="font-size:1.8rem;">Sẵn sàng bắt đầu hành trình IELTS của bạn?</h2>
    <p class="text-white-50 mb-4">Để lại thông tin, đội ngũ tư vấn sẽ liên hệ và xếp lớp phù hợp với trình độ của bạn.</p>
    <button type="button" class="btn btn-hero-primary px-5 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">
        <i class="fas fa-pen-to-square me-2"></i>Đăng ký tư vấn ngay
    </button>
</section>

    </div> <!-- /.home-content-relative -->
</div> <!-- /.home-edu-container -->

<style>
.hero-section {
    background: linear-gradient(135deg, #0d3a66 0%, #16538E 55%, #1698DC 100%);
    box-shadow: 0 20px 45px rgba(13, 58, 102, 0.22);
    border: 1px solid rgba(255, 255, 255, 0.12);
}
.hero-main-title {
    font-size: clamp(1.85rem, 3.8vw, 2.75rem);
    letter-spacing: -0.5px;
    line-height: 1.25;
}
.hero-subtitle {
    font-size: 0.98rem;
    line-height: 1.65;
    max-width: 580px;
}
.hero-badge {
    background: rgba(255, 255, 255, 0.12);
    color: #ffffff;
    font-weight: 600;
    font-size: 0.78rem;
    padding: 6px 14px;
    border-radius: 50px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(6px);
}

.btn-hero-login {
    background: #ffffff;
    color: #16538E;
    border: 1px solid #ffffff;
    border-radius: 50px;
    box-shadow: 0 4px 14px rgba(0, 0, 0, 0.15);
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.92rem;
}
.btn-hero-login:hover {
    background: #16538E;
    color: #ffffff;
    border-color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.22);
}
.btn-hero-primary {
    background: linear-gradient(135deg, #F49819 0%, #e65c00 100%);
    color: #fff;
    border: 1px solid #F49819;
    border-radius: 50px;
    box-shadow: 0 4px 16px rgba(244, 152, 25, 0.35);
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.92rem;
}
.btn-hero-primary:hover {
    background: linear-gradient(135deg, #d9840f 0%, #cf5200 100%);
    color: #fff;
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(244, 152, 25, 0.45);
}
.btn-hero-outline {
    background: rgba(255, 255, 255, 0.08);
    color: #fff;
    border: 1px solid rgba(255, 255, 255, 0.4);
    border-radius: 50px;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.92rem;
    backdrop-filter: blur(4px);
}
.btn-hero-outline:hover {
    background: rgba(255, 255, 255, 0.2);
    color: #fff;
    border-color: #fff;
    transform: translateY(-2px);
}

/* Hero Stats */
.hero-stat-item {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 12px;
    padding: 10px 14px;
    backdrop-filter: blur(6px);
    transition: transform 0.2s ease;
}
.hero-stat-item:hover {
    transform: translateY(-2px);
    background: rgba(255, 255, 255, 0.1);
}
.hero-stat-num {
    font-size: 1.5rem;
    line-height: 1.1;
    margin-bottom: 2px;
}
.hero-stat-label {
    font-size: 0.76rem;
    white-space: nowrap;
    text-overflow: ellipsis;
    overflow: hidden;
}

/* Hero Visual Graphic */
.hero-visual-card {
    width: 280px;
    height: 280px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0.03) 70%);
    border: 1px solid rgba(255, 255, 255, 0.25);
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.2);
    backdrop-filter: blur(10px);
}
.hero-visual-ring {
    position: absolute;
    inset: -14px;
    border-radius: 50%;
    border: 2px dashed rgba(244, 152, 25, 0.4);
    animation: rotateRing 30s linear infinite;
}
.hero-visual-glow {
    position: absolute;
    width: 160px;
    height: 160px;
    border-radius: 50%;
    background: radial-gradient(circle, rgba(22, 152, 220, 0.35) 0%, transparent 70%);
    filter: blur(25px);
}
.hero-visual-img {
    width: 256px;
    height: 256px;
    border-radius: 50%;
    object-fit: cover;
    z-index: 2;
    box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
    border: 3px solid rgba(255, 255, 255, 0.4);
    transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.hero-visual-card:hover .hero-visual-img {
    transform: scale(1.04);
}
.hero-visual-icon {
    font-size: 6.5rem;
    color: #ffffff;
    filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.25));
}
@keyframes rotateRing {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}

.home-news-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 16px rgba(22,83,142,0.06);
    transition: all 0.25s ease;
}
.home-news-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(22,83,142,0.12); }
.home-news-thumb { width: 100%; height: 170px; object-fit: cover; background: #e8eef8; display: block; }

.home-doc-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 16px rgba(22,83,142,0.06);
    transition: all 0.25s ease;
}
.home-doc-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(22,83,142,0.12); }
.home-doc-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    background: rgba(22,83,142,0.08);
    color: #16538E;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
}

.feature-card, .teacher-card {
    background: #fff;
    border-radius: 18px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 16px rgba(22,83,142,0.06);
    transition: all 0.25s ease;
}
.feature-card:hover, .teacher-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(22,83,142,0.12);
}
.feature-icon {
    width: 56px; height: 56px;
    border-radius: 16px;
    background: linear-gradient(135deg, #16538E 0%, #1698DC 100%);
    color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
}
.teacher-exp-badge {
    background: rgba(244,152,25,0.12);
    color: #F49819;
    font-weight: 600;
    font-size: 0.72rem;
    padding: 5px 10px;
    border-radius: 50px;
}

.btn-outline-primary-custom {
    border: 2px solid #16538E;
    color: #16538E;
    border-radius: 50px;
    background: transparent;
    transition: all 0.25s ease;
    white-space: nowrap;
}
.btn-outline-primary-custom:hover { background: #16538E; color: #fff; }

.course-public-card {
    border-radius: 16px;
    background: #ffffff;
    border: 1px solid rgba(0,0,0,0.05) !important;
    transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
}
.course-public-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 24px rgba(22, 83, 142, 0.15) !important;
    border-color: rgba(22, 83, 142, 0.2) !important;
}
.course-public-card:hover .course-card-title { color: #16538E !important; }

.cta-banner {
    background: linear-gradient(135deg, #16538E 0%, #0d3a66 100%);
    box-shadow: 0 16px 32px rgba(13,58,102,0.2);
}

/* CSS Bổ sung: About, SCL, Testimonials, Achievements, Campus */
.about-intro-section {
    background: #ffffff;
    border: 1px solid rgba(22, 83, 142, 0.08);
    box-shadow: 0 10px 30px rgba(22, 83, 142, 0.06);
}
.about-intro-badge {
    background: rgba(22, 83, 142, 0.08);
    color: #16538E;
    font-weight: 700;
    font-size: 0.8rem;
    padding: 6px 14px;
    border-radius: 50px;
    display: inline-block;
}
.text-gradient-orange {
    background: linear-gradient(135deg, #F49819 0%, #E65C00 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.about-value-box {
    background: #f8fbff;
    border: 1px solid rgba(22, 83, 142, 0.08);
    transition: all 0.25s ease;
}
.about-value-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(22, 83, 142, 0.1);
}
.value-icon-circle {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.1rem;
    flex-shrink: 0;
}
.value-icon-circle.bg-orange { background: linear-gradient(135deg, #F49819, #E65C00); }
.value-icon-circle.bg-blue   { background: linear-gradient(135deg, #16538E, #1698DC); }
.value-icon-circle.bg-green  { background: linear-gradient(135deg, #11998e, #38ef7d); }
.value-icon-circle.bg-purple { background: linear-gradient(135deg, #6B0F1A, #B91372); }

.scl-section {
    background: linear-gradient(135deg, #0d3a66 0%, #16538E 60%, #1e70be 100%);
    box-shadow: 0 20px 40px rgba(13, 58, 102, 0.2);
}
.scl-pill {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.15);
    transition: all 0.25s ease;
}
.scl-pill:hover {
    background: rgba(255, 255, 255, 0.15);
    transform: translateY(-3px);
}
.scl-pill-icon {
    font-size: 1.5rem;
    color: #F49819;
}
.scl-badge-card {
    background: rgba(255, 255, 255, 0.08);
    border: 2px solid rgba(244, 152, 25, 0.3);
    backdrop-filter: blur(10px);
}
.scl-badge-icon {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: rgba(244, 152, 25, 0.15);
    border: 2px solid #F49819;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #F49819;
    font-size: 2.2rem;
}

.proof-stat-card {
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.05);
    box-shadow: 0 4px 16px rgba(22, 83, 142, 0.06);
    transition: all 0.25s ease;
}
.proof-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(22, 83, 142, 0.12);
}
.proof-stat-number {
    font-size: 2rem;
    line-height: 1.2;
}

.achievement-card {
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.06);
    box-shadow: 0 4px 16px rgba(22, 83, 142, 0.05);
    transition: all 0.25s ease;
}
.achievement-card:hover {
    transform: translateY(-3px);
    border-color: rgba(244, 152, 25, 0.4);
    box-shadow: 0 10px 20px rgba(22, 83, 142, 0.1);
}

.testimonial-card {
    background: #ffffff;
    border: 1px solid rgba(0, 0, 0, 0.05);
    box-shadow: 0 4px 16px rgba(22, 83, 142, 0.06);
    transition: all 0.25s ease;
}
.testimonial-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(22, 83, 142, 0.12);
}
.testimonial-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: rgba(22, 83, 142, 0.1);
    color: #16538E;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
}

.campus-section {
    background: linear-gradient(135deg, #16538E 0%, #0d3a66 100%);
    box-shadow: 0 20px 40px rgba(13, 58, 102, 0.2);
}
.campus-card {
    background: rgba(255, 255, 255, 0.07);
    border: 1px solid rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(5px);
    transition: all 0.3s ease;
}
.campus-card:hover {
    background: rgba(255, 255, 255, 0.12);
    border-color: #F49819;
    transform: translateY(-4px);
}

/* Dark mode */
[data-theme="dark"] .feature-card, 
[data-theme="dark"] .teacher-card,
[data-theme="dark"] .home-news-card, 
[data-theme="dark"] .home-doc-card,
[data-theme="dark"] .about-intro-section,
[data-theme="dark"] .proof-stat-card,
[data-theme="dark"] .achievement-card,
[data-theme="dark"] .testimonial-card {
    background: #161b27;
    border-color: rgba(255,255,255,0.08);
}
[data-theme="dark"] .about-value-box {
    background: rgba(255, 255, 255, 0.03);
    border-color: rgba(255, 255, 255, 0.08);
}
[data-theme="dark"] .about-value-box h6,
[data-theme="dark"] .achievement-card h6,
[data-theme="dark"] .testimonial-card h6 {
    color: #f1f5f9 !important;
}
[data-theme="dark"] .testimonial-avatar {
    background: rgba(244, 152, 25, 0.15);
    color: #F49819;
}
[data-theme="dark"] .about-intro-badge {
    background: rgba(244, 152, 25, 0.12);
    color: #F49819;
}
[data-theme="dark"] .home-news-card h6, [data-theme="dark"] .home-doc-card h6 { color: #f1f5f9 !important; }
[data-theme="dark"] .home-doc-icon { background: rgba(244,152,25,0.12); color: #F49819; }
[data-theme="dark"] .course-public-card {
    background: #161b27;
    border-color: rgba(255,255,255,0.08) !important;
}
[data-theme="dark"] .course-public-card:hover { border-color: #F49819 !important; }
[data-theme="dark"] .course-public-card:hover .course-card-title { color: #F49819 !important; }
[data-theme="dark"] .course-card-title { color: #f1f5f9 !important; }
[data-theme="dark"] .btn-outline-primary-custom { border-color: #F49819; color: #F49819; }
[data-theme="dark"] .btn-outline-primary-custom:hover { background: #F49819; color: #fff; }
[data-theme="dark"] .btn-hero-login {
    background: #F49819;
    color: #ffffff;
    border-color: #F49819;
    box-shadow: 0 8px 20px rgba(244, 152, 25, 0.35);
}
[data-theme="dark"] .btn-hero-login:hover {
    background: #16538E;
    border-color: #16538E;
    color: #ffffff;
}

/* ============================================================
   HOME EDU BACKGROUND SYSTEM (TƯƠNG ĐỒNG TRANG LOGIN)
   ============================================================ */
.home-edu-container {
    position: relative;
    overflow: hidden;
    width: 100vw;
    margin-left: calc(-50vw + 50%);
    margin-right: calc(-50vw + 50%);
    background: radial-gradient(circle at 10% 12%, rgba(22, 152, 220, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 90% 35%, rgba(244, 152, 25, 0.12) 0%, transparent 40%),
                radial-gradient(circle at 15% 65%, rgba(22, 83, 142, 0.08) 0%, transparent 45%),
                radial-gradient(circle at 85% 88%, rgba(244, 152, 25, 0.10) 0%, transparent 40%),
                #f3f8fd;
    border-radius: 0 !important;
    padding: 24px 0 !important;
    transition: background 0.4s ease;
}

@media (min-width: 768px) {
    .home-edu-container {
        padding: 32px 0 !important;
    }
}

.home-content-relative {
    max-width: 1320px;
    margin-left: auto;
    margin-right: auto;
    padding-left: 20px;
    padding-right: 20px;
}

@media (min-width: 1200px) {
    .home-content-relative {
        padding-left: 32px;
        padding-right: 32px;
    }
}

/* 1. Glowing Dynamic Ambient Orbs */
.home-edu-orb {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
    z-index: 1;
    transform: translateZ(0);
    will-change: transform;
    backface-visibility: hidden;
}
.home-edu-orb-1 {
    width: 420px;
    height: 420px;
    top: -40px;
    left: -60px;
    background: radial-gradient(circle, rgba(22, 152, 220, 0.28) 0%, rgba(22, 152, 220, 0) 70%);
    filter: blur(48px);
    animation: hFloatOrb1 20s ease-in-out infinite alternate;
}
.home-edu-orb-2 {
    width: 400px;
    height: 400px;
    top: 28%;
    right: -50px;
    background: radial-gradient(circle, rgba(244, 152, 25, 0.26) 0%, rgba(244, 152, 25, 0) 70%);
    filter: blur(50px);
    animation: hFloatOrb2 24s ease-in-out infinite alternate;
}
.home-edu-orb-3 {
    width: 380px;
    height: 380px;
    top: 60%;
    left: -50px;
    background: radial-gradient(circle, rgba(22, 83, 142, 0.22) 0%, rgba(22, 83, 142, 0) 70%);
    filter: blur(46px);
    animation: hFloatOrb3 18s ease-in-out infinite alternate;
}
.home-edu-orb-4 {
    width: 400px;
    height: 400px;
    bottom: -50px;
    right: 5%;
    background: radial-gradient(circle, rgba(244, 152, 25, 0.24) 0%, rgba(244, 152, 25, 0) 70%);
    filter: blur(52px);
    animation: hFloatOrb1 22s ease-in-out 2s infinite alternate;
}

@keyframes hFloatOrb1 {
    0%   { transform: translate3d(0, 0, 0) scale(1); }
    50%  { transform: translate3d(40px, 45px, 0) scale(1.08); }
    100% { transform: translate3d(-30px, 60px, 0) scale(0.96); }
}
@keyframes hFloatOrb2 {
    0%   { transform: translate3d(0, 0, 0) scale(1); }
    50%  { transform: translate3d(-45px, -40px, 0) scale(1.1); }
    100% { transform: translate3d(30px, -50px, 0) scale(0.94); }
}
@keyframes hFloatOrb3 {
    0%   { transform: translate3d(0, 0, 0) scale(0.96); }
    100% { transform: translate3d(50px, -30px, 0) scale(1.12); }
}

/* 2. Grid and Curved Waves */
.home-edu-bg-grid {
    position: absolute;
    inset: 0;
    pointer-events: none;
    z-index: 2;
    color: #16538E;
    transform: translateZ(0);
}
.home-wave-line {
    animation: hWaveDrift 20s ease-in-out infinite alternate;
    will-change: transform;
}
.home-wave-line-reverse {
    animation: hWaveDriftRev 24s ease-in-out infinite alternate;
    will-change: transform;
}
@keyframes hWaveDrift {
    0%   { transform: translate3d(-40px, 0, 0); }
    100% { transform: translate3d(60px, 25px, 0); }
}
@keyframes hWaveDriftRev {
    0%   { transform: translate3d(50px, 0, 0); }
    100% { transform: translate3d(-50px, -20px, 0); }
}

/* 3. Floating IELTS Particles */
.home-particle-icon {
    position: absolute;
    color: #16538E;
    opacity: 0.32;
    pointer-events: none;
    z-index: 3;
    transition: opacity 0.25s ease;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.1));
    transform: translateZ(0);
    will-change: transform;
    backface-visibility: hidden;
}

.h-particle-1  { top: 4%; left: 3%; font-size: 2.3rem; color: #38bdf8; animation: hpFloat1 9s ease-in-out infinite alternate; }
.h-particle-2  { top: 12%; right: 4%; font-size: 2.1rem; color: #fbbf24; animation: hpFloat2 11s ease-in-out 1s infinite alternate; }
.h-particle-3  { top: 22%; left: 2%; font-size: 2.0rem; color: #818cf8; animation: hpFloat3 8.5s ease-in-out 0.5s infinite alternate; }
.h-particle-4  { top: 32%; right: 3%; font-size: 2.2rem; color: #f97316; animation: hpFloat1 10s ease-in-out 2s infinite alternate; }
.h-particle-5  { top: 44%; left: 3%; font-size: 2.1rem; color: #14b8a6; animation: hpFloat2 12s ease-in-out 1.5s infinite alternate; }
.h-particle-6  { top: 54%; right: 2%; font-size: 2.0rem; color: #3b82f6; animation: hpFloat3 9.5s ease-in-out infinite alternate; }
.h-particle-7  { top: 64%; left: 2%; font-size: 2.2rem; color: #eab308; animation: hpFloat1 13s ease-in-out 2.5s infinite alternate; }
.h-particle-8  { top: 74%; right: 3%; font-size: 2.4rem; color: #0ea5e9; animation: hpFloat2 10.5s ease-in-out 0.8s infinite alternate; }
.h-particle-9  { top: 84%; left: 4%; font-size: 2.0rem; color: #a855f7; animation: hpFloat3 12.5s ease-in-out 1.2s infinite alternate; }
.h-particle-10 { top: 92%; right: 4%; font-size: 2.3rem; color: #f59e0b; animation: hpFloat1 11.5s ease-in-out 1.8s infinite alternate; }
.h-particle-11 { top: 18%; left: 95%; font-size: 1.8rem; color: #10b981; animation: hpFloat2 9s ease-in-out 0.4s infinite alternate; }
.h-particle-12 { top: 38%; left: 4%; font-size: 1.9rem; color: #3b82f6; animation: hpFloat1 11.5s ease-in-out 1.6s infinite alternate; }
.h-particle-13 { top: 48%; right: 5%; font-size: 2.1rem; color: #f59e0b; animation: hpFloat3 8.5s ease-in-out 0.7s infinite alternate; }
.h-particle-14 { top: 68%; right: 4%; font-size: 2.2rem; color: #06b6d4; animation: hpFloat1 10s ease-in-out 2.2s infinite alternate; }
.h-particle-15 { top: 78%; left: 3%; font-size: 2.0rem; color: #8b5cf6; animation: hpFloat2 12s ease-in-out 1.3s infinite alternate; }
.h-particle-16 { top: 96%; left: 6%; font-size: 2.1rem; color: #ea580c; animation: hpFloat1 13s ease-in-out 2s infinite alternate; }

@keyframes hpFloat1 {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg) scale(1); }
    50%  { transform: translate3d(0, -16px, 0) rotate(10deg) scale(1.08); }
    100% { transform: translate3d(0, 10px, 0) rotate(-8deg) scale(0.95); }
}
@keyframes hpFloat2 {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg) scale(1); }
    50%  { transform: translate3d(0, 14px, 0) rotate(-12deg) scale(0.94); }
    100% { transform: translate3d(0, -10px, 0) rotate(6deg) scale(1.06); }
}
@keyframes hpFloat3 {
    0%   { transform: translate3d(0, 0, 0) rotate(0deg) scale(0.96); }
    50%  { transform: translate3d(0, -18px, 0) rotate(8deg) scale(1.08); }
    100% { transform: translate3d(0, 6px, 0) rotate(-5deg) scale(1); }
}

/* Dark mode for Home Edu Background */
[data-theme="dark"] .home-edu-container {
    background: radial-gradient(circle at 10% 12%, rgba(22, 152, 220, 0.16) 0%, transparent 40%),
                radial-gradient(circle at 90% 35%, rgba(244, 152, 25, 0.16) 0%, transparent 40%),
                radial-gradient(circle at 15% 65%, rgba(13, 27, 52, 0.8) 0%, transparent 45%),
                radial-gradient(circle at 85% 88%, rgba(244, 152, 25, 0.14) 0%, transparent 40%),
                #060c18 !important;
    border-color: rgba(255, 255, 255, 0.08);
}
[data-theme="dark"] .home-edu-bg-grid {
    color: #94a3b8;
}
[data-theme="dark"] .home-particle-icon {
    opacity: 0.5;
    filter: drop-shadow(0 2px 8px rgba(0, 0, 0, 0.4));
}

/* ============================================================ */
/* VERTICAL MILESTONE TRACKER (LEFT RAIL) */
/* ============================================================ */
.home-milestone-rail {
    position: fixed;
    left: 18px;
    top: 50%;
    transform: translateY(-50%);
    z-index: 1025;
    pointer-events: none;
    transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
}

.milestone-track-container {
    position: relative;
    pointer-events: auto;
    padding: 10px 0;
}

/* Background spine line */
.milestone-spine-bg {
    position: absolute;
    left: 18px;
    top: 20px;
    bottom: 20px;
    width: 3px;
    background: rgba(22, 83, 142, 0.12);
    border-radius: 4px;
    z-index: 1;
}

/* Filled progress line */
.milestone-spine-progress {
    position: absolute;
    left: 18px;
    top: 20px;
    height: 0;
    width: 3px;
    background: linear-gradient(180deg, #F49819 0%, #e65c00 100%);
    border-radius: 4px;
    box-shadow: 0 0 10px rgba(244, 152, 25, 0.5);
    z-index: 1;
    transition: height 0.25s ease;
}

.milestone-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    position: relative;
    z-index: 2;
}

.milestone-item {
    position: relative;
}

.milestone-link {
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    cursor: pointer;
    user-select: none;
    position: relative;
}

/* Circular node icon */
.milestone-node {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #ffffff;
    border: 2px solid rgba(22, 83, 142, 0.18);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.92rem;
    color: #16538E;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
    position: relative;
    z-index: 3;
    flex-shrink: 0;
}

/* Label Pill alongside (Chỉ hiện khi hover qua) */
.milestone-label {
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%) translateX(-8px);
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(22, 83, 142, 0.15);
    border-radius: 50px;
    padding: 6px 14px;
    margin-left: 10px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.12);
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s ease;
    z-index: 10;
}

.milestone-step {
    font-size: 0.72rem;
    font-weight: 800;
    color: #F49819;
    letter-spacing: 0.5px;
}

.milestone-title {
    font-size: 0.83rem;
    font-weight: 600;
    color: #0d1c38;
}

/* Hover effects: CHỈ HIỂN THỊ TÊN MỤC KHI HOVER QUA */
.milestone-link:hover .milestone-node {
    transform: scale(1.12);
    border-color: #F49819;
    color: #F49819;
    box-shadow: 0 4px 16px rgba(244, 152, 25, 0.35);
}

.milestone-link:hover .milestone-label {
    opacity: 1 !important;
    visibility: visible !important;
    pointer-events: auto !important;
    transform: translateY(-50%) translateX(0) !important;
}

/* Active State (Node sáng rực, label chỉ hiện khi hover) */
.milestone-link.active .milestone-node {
    background: #F49819 !important;
    color: #ffffff !important;
    border-color: #ffffff !important;
    transform: scale(1.16);
    box-shadow: 0 0 0 4px rgba(244, 152, 25, 0.25), 0 6px 20px rgba(244, 152, 25, 0.5) !important;
}

.milestone-link.active:hover .milestone-label {
    background: #16538E !important;
    border-color: #16538E !important;
    box-shadow: 0 6px 20px rgba(22, 83, 142, 0.3) !important;
}

.milestone-link.active:hover .milestone-step {
    color: #F49819;
}

.milestone-link.active:hover .milestone-title {
    color: #ffffff !important;
    font-weight: 700;
}

/* Call To Action milestone link */
.milestone-link-cta .milestone-node {
    border-color: #F49819;
    color: #F49819;
}

/* Dark Mode */
[data-theme="dark"] .milestone-spine-bg {
    background: rgba(255, 255, 255, 0.1);
}

[data-theme="dark"] .milestone-node {
    background: #121929;
    border-color: rgba(255, 255, 255, 0.15);
    color: #cbd5e1;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
}

[data-theme="dark"] .milestone-label {
    background: rgba(18, 25, 41, 0.95);
    border-color: rgba(255, 255, 255, 0.12);
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.5);
}

[data-theme="dark"] .milestone-title {
    color: #f1f5f9;
}

[data-theme="dark"] .milestone-link.active .milestone-node {
    background: #F49819 !important;
    color: #0c1524 !important;
    border-color: #F49819 !important;
    box-shadow: 0 0 0 4px rgba(244, 152, 25, 0.25), 0 0 24px rgba(244, 152, 25, 0.7) !important;
}

[data-theme="dark"] .milestone-link.active:hover .milestone-label {
    background: #0f2444 !important;
    border-color: #F49819 !important;
}

/* Responsive & Mobile Drawer */
.milestone-mobile-trigger {
    position: fixed;
    bottom: 24px;
    left: 20px;
    z-index: 1030;
    background: linear-gradient(135deg, #F49819 0%, #e65c00 100%);
    color: #ffffff !important;
    border: 2px solid #ffffff;
    border-radius: 50px;
    padding: 9px 18px;
    font-size: 0.88rem;
    font-weight: 700;
    box-shadow: 0 6px 20px rgba(244, 152, 25, 0.45);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    transition: all 0.25s ease;
}

.milestone-mobile-trigger:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(244, 152, 25, 0.6);
}

.milestone-mobile-backdrop {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 1024;
    transition: opacity 0.3s ease;
}

.milestone-mobile-backdrop.show {
    display: block;
}

@media (max-width: 1199.98px) {
    .home-milestone-rail {
        left: -320px;
        top: 0;
        bottom: 0;
        transform: none;
        height: 100vh;
        background: rgba(255, 255, 255, 0.98);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
        padding: 80px 24px 30px;
        overflow-y: auto;
        pointer-events: auto;
        border-right: 1px solid rgba(0, 0, 0, 0.08);
    }

    [data-theme="dark"] .home-milestone-rail {
        background: rgba(15, 23, 42, 0.98);
        border-color: rgba(255, 255, 255, 0.1);
    }

    .home-milestone-rail.open {
        left: 0 !important;
    }

    .milestone-label {
        opacity: 1 !important;
        pointer-events: auto !important;
        transform: none !important;
    }
}

/* Offset for sections when scrolled to */
#home-hero,
#section-about,
#section-courses,
#section-roadmap,
#section-news,
#section-documents,
#section-teachers,
#section-achievements,
#section-campuses {
    scroll-margin-top: 90px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const milestoneLinks = document.querySelectorAll('.milestone-link[data-target]');
    const progressLine = document.getElementById('milestoneProgressLine');
    const mobileTrigger = document.getElementById('milestoneMobileTrigger');
    const mobileBackdrop = document.getElementById('milestoneMobileBackdrop');
    const milestoneRail = document.getElementById('homeMilestoneNav');

    // Smooth scroll on milestone click
    milestoneLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const targetId = this.getAttribute('data-target');
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                e.preventDefault();
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                // Close mobile drawer if open
                if (milestoneRail && milestoneRail.classList.contains('open')) {
                    milestoneRail.classList.remove('open');
                    if (mobileBackdrop) mobileBackdrop.classList.remove('show');
                }
            }
        });
    });

    // Mobile drawer toggle
    if (mobileTrigger && milestoneRail) {
        mobileTrigger.addEventListener('click', function() {
            milestoneRail.classList.toggle('open');
            if (mobileBackdrop) mobileBackdrop.classList.toggle('show');
        });
    }

    if (mobileBackdrop && milestoneRail) {
        mobileBackdrop.addEventListener('click', function() {
            milestoneRail.classList.remove('open');
            mobileBackdrop.classList.remove('show');
        });
    }

    // ScrollSpy & Progress Spine calculation
    const targets = Array.from(milestoneLinks).map(link => {
        const id = link.getAttribute('data-target');
        return {
            id: id,
            link: link,
            node: link.querySelector('.milestone-node'),
            el: document.getElementById(id)
        };
    }).filter(item => item.el !== null);

    function updateMilestone() {
        const scrollPos = window.scrollY + 160;
        let activeIdx = 0;

        for (let i = 0; i < targets.length; i++) {
            const top = targets[i].el.offsetTop;
            if (scrollPos >= top) {
                activeIdx = i;
            }
        }

        targets.forEach((item, idx) => {
            if (idx === activeIdx) {
                item.link.classList.add('active');
            } else {
                item.link.classList.remove('active');
            }
        });

        // Update progress spine height
        if (progressLine && targets.length > 1 && targets[activeIdx].node) {
            const firstNode = targets[0].node;
            const activeNode = targets[activeIdx].node;
            const firstTop = firstNode.offsetTop + firstNode.offsetHeight / 2;
            const activeTop = activeNode.offsetTop + activeNode.offsetHeight / 2;
            const height = Math.max(0, activeTop - firstTop);
            progressLine.style.height = height + 'px';
        }
    }

    let ticking = false;
    window.addEventListener('scroll', function() {
        if (!ticking) {
            window.requestAnimationFrame(function() {
                updateMilestone();
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });

    window.addEventListener('resize', updateMilestone);
    updateMilestone();

    // 1. Ghi nhớ vị trí mốc khi người dùng nhấp vào xem chi tiết bài viết, khóa học, tài liệu...
    document.addEventListener('click', function(e) {
        const link = e.target.closest('a');
        if (!link) return;
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;

        // Tìm section cha gần nhất có ID để lưu vết
        const parentSection = link.closest('section[id], div[id^="section-"]');
        if (parentSection && parentSection.id) {
            sessionStorage.setItem('home_return_target', parentSection.id);
        }
    });

    // 2. Tự động cuộn về đúng vị trí mốc khi quay lại trang chủ (qua Back button, Logo hoặc Hash)
    function restoreScrollPosition() {
        let targetId = null;

        if (window.location.hash && window.location.hash.length > 1) {
            targetId = window.location.hash.substring(1);
        } else {
            const savedId = sessionStorage.getItem('home_return_target');
            if (savedId) {
                targetId = savedId;
                sessionStorage.removeItem('home_return_target');
            }
        }

        if (targetId) {
            const targetEl = document.getElementById(targetId);
            if (targetEl) {
                setTimeout(function() {
                    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    updateMilestone();
                }, 250);
            }
        }
    }

    restoreScrollPosition();
});
</script>
