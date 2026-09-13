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

<!-- ============================================================ -->
<!-- HERO -->
<!-- ============================================================ -->
<section class="hero-section rounded-4 mb-5 overflow-hidden position-relative">
    <div class="row g-0 align-items-center">
        <div class="col-lg-7 px-4 px-md-5 py-5">
            <span class="badge hero-badge mb-3">Trung tâm Anh ngữ tại Hải Phòng</span>
            <h1 class="fw-bolder text-white mb-3" style="font-size: clamp(1.8rem, 4vw, 2.9rem); letter-spacing:-1px; line-height:1.2;">
                Chinh phục IELTS<br>cùng <?= e(APP_NAME) ?>
            </h1>
            <p class="text-white-50 fw-medium mb-4 pe-lg-5" style="font-size:1.05rem;">
                Lộ trình học rõ ràng từ mất gốc đến 7.5+, đội ngũ giảng viên giàu kinh nghiệm,
                hệ thống quản lý học tập giúp bạn theo dõi tiến độ mọi lúc mọi nơi.
            </p>
            <div class="d-flex flex-wrap gap-3 align-items-center">
                <?php if (!Session::isLoggedIn()): ?>
                    <button type="button" class="btn btn-hero-login px-4 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#loginModal">
                        <i class="fas fa-right-to-bracket me-2"></i>Đăng nhập
                    </button>
                    <a href="<?= url('lo-trinh') ?>" class="btn btn-hero-outline px-4 py-3 fw-bold">
                        <i class="fas fa-route me-2"></i>Xem lộ trình học
                    </a>
                    <button type="button" class="btn btn-hero-primary px-4 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">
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
                    ?>
                    <a href="<?= url($dashboardUrl) ?>" class="btn btn-hero-login px-4 py-3 fw-bold">
                        <i class="fas fa-gauge-high me-2"></i>Vào trang quản lý
                    </a>
                    <a href="<?= url('lo-trinh') ?>" class="btn btn-hero-outline px-4 py-3 fw-bold">
                        <i class="fas fa-route me-2"></i>Xem lộ trình học
                    </a>
                <?php endif; ?>
            </div>

            <div class="d-flex flex-wrap gap-4 gap-md-5 mt-5">
                <div>
                    <div class="fw-bolder text-white" style="font-size:1.8rem;"><?= count($roadmap) ?: 8 ?>+</div>
                    <div class="text-white-50 small fw-medium">Khóa học từ Beginner đến Master</div>
                </div>
                <div>
                    <div class="fw-bolder text-white" style="font-size:1.8rem;">3</div>
                    <div class="text-white-50 small fw-medium">Cơ sở tại Hải Phòng</div>
                </div>
                <div>
                    <div class="fw-bolder text-white" style="font-size:1.8rem;">1 - 12</div>
                    <div class="text-white-50 small fw-medium">Mô hình lớp học (1 GV - tối đa 12 HV)</div>
                </div>
            </div>
        </div>
        <div class="col-lg-5 d-none d-lg-flex align-items-center justify-content-center h-100 py-5">
            <div class="hero-visual d-flex align-items-center justify-content-center">
                <i class="fas fa-graduation-cap"></i>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================ -->
<!-- VỀ CHÚNG TÔI: LOGIN LANGUAGE - UNLOCK YOUR SUCCESS -->
<!-- ============================================================ -->
<section class="about-intro-section rounded-4 p-4 p-md-5 mb-5 position-relative">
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
<!-- LỘ TRÌNH HỌC (TEASER) -->
<!-- ============================================================ -->
<section class="mb-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-4 gap-2">
        <div>
            <h2 class="fw-bolder text-primary-custom mb-1" style="font-size:1.9rem; letter-spacing:-0.5px;">Lộ trình học IELTS</h2>
            <p class="text-secondary fw-medium mb-0">Từ mất gốc đến 7.5+ IELTS, mỗi bước đi đều có mục tiêu rõ ràng.</p>
        </div>
        <a href="<?= url('lo-trinh') ?>" class="btn btn-outline-primary-custom fw-bold px-4">
            Xem lộ trình đầy đủ <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="row g-3 justify-content-center">
        <?php foreach ($courses as $course): [$badgeText, $gradient] = homeCourseBadge($course['name']); ?>
            <div class="col-6 col-sm-4 col-md-3 col-lg-auto d-flex">
                <a href="<?= url('courses/' . $course['id']) ?>" class="card course-public-card text-decoration-none text-dark w-100 shadow-sm border-0 p-3 text-center">
                    <div class="course-circle-badge mx-auto my-2 d-flex align-items-center justify-content-center text-white fw-bold shadow"
                         style="background: <?= $gradient ?>; width: 96px; height: 96px; border-radius: 50%; white-space: pre-line; line-height: 1.2; font-size: 0.68rem;">
                        <?= $badgeText ?>
                    </div>
                    <h6 class="course-card-title fw-bold text-uppercase mb-0 mt-1 text-dark" style="font-size: 0.78rem;">
                        <?= e($course['name']) ?>
                    </h6>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ============================================================ -->
<!-- TIN TỨC MỚI NHẤT -->
<!-- ============================================================ -->
<?php if (!empty($newsList)): ?>
<section class="mb-5">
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
        <?php foreach ($newsList as $news):
            $thumb = !empty($news['thumbnail']) ? trim($news['thumbnail']) : '';
            if ($thumb === '' || strtolower($thumb) === 'null') {
                $thumb = default_news_image();
            } elseif (preg_match('~^(https?://|data:)~i', $thumb)) {
                // giữ nguyên
            } elseif (preg_match('~^([\\/]?storage|[\\/]?uploads?)[\\/].+~i', $thumb)) {
                $thumb = get_image(ltrim($thumb, '/'), 'default_images/news-default.jpg');
            } else {
                $thumb = get_image('uploads/news/' . ltrim($thumb, '/'), 'default_images/news-default.jpg');
            }
        ?>
            <div class="col-md-4">
                <a href="<?= url('news/' . $news['slug']) ?>" class="text-decoration-none">
                    <div class="home-news-card h-100">
                        <img src="<?= $thumb ?>" class="home-news-thumb" alt="<?= e($news['title']) ?>">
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
<section class="mb-5">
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
<section class="mb-5">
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
<section class="mb-5">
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
<section class="campus-section rounded-4 p-4 p-md-5 mb-5 text-white position-relative">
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

<style>
.hero-section {
    background: linear-gradient(135deg, #0d3a66 0%, #16538E 55%, #1698DC 100%);
    box-shadow: 0 24px 48px rgba(13, 58, 102, 0.25);
}
.hero-badge {
    background: rgba(255,255,255,0.15);
    color: #fff;
    font-weight: 600;
    font-size: 0.8rem;
    padding: 8px 16px;
    border-radius: 50px;
    border: 1px solid rgba(255,255,255,0.25);
}
.btn-hero-login {
    background: #ffffff;
    color: #16538E;
    border: 2px solid #ffffff;
    border-radius: 50px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.btn-hero-login:hover {
    background: #16538E;
    color: #ffffff;
    border-color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
}
.btn-hero-primary {
    background: #F49819;
    color: #fff;
    border: 2px solid #F49819;
    border-radius: 50px;
    box-shadow: 0 8px 20px rgba(244,152,25,0.35);
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.btn-hero-primary:hover { background: #d9840f; border-color: #d9840f; color: #fff; transform: translateY(-2px); }
.btn-hero-outline {
    background: transparent;
    color: #fff;
    border: 2px solid rgba(255,255,255,0.7);
    border-radius: 50px;
    transition: all 0.25s ease;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.btn-hero-outline:hover { background: rgba(255,255,255,0.15); color: #fff; border-color: #fff; transform: translateY(-2px); }

.hero-visual {
    width: 260px;
    height: 260px;
    border-radius: 50%;
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
}
.hero-visual i { font-size: 7rem; color: rgba(255,255,255,0.85); }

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
</style>
