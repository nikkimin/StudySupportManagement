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
<!-- VÌ SAO CHỌN CHÚNG TÔI -->
<!-- ============================================================ -->
<section class="mb-5">
    <div class="text-center mb-4">
        <h2 class="fw-bolder text-primary-custom" style="font-size:1.9rem; letter-spacing:-0.5px;">Vì sao chọn <?= e(APP_NAME) ?>?</h2>
        <p class="text-secondary fw-medium mb-0">Hệ sinh thái học tập khép kín, đồng hành cùng học viên từ ngày đầu đến khi đạt mục tiêu.</p>
    </div>
    <div class="row g-4">
        <div class="col-md-6 col-lg-3">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-route"></i></div>
                <h5 class="fw-bold mb-2">Lộ trình rõ ràng</h5>
                <p class="text-secondary small mb-0">8 cấp độ từ mất gốc đến 7.5+, mỗi khóa học có mục tiêu điểm số cụ thể.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-chalkboard-user"></i></div>
                <h5 class="fw-bold mb-2">Giảng viên tận tâm</h5>
                <p class="text-secondary small mb-0">Mô hình 1 giảng viên - tối đa 12 học viên, sát sao hỗ trợ từng bạn.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-chart-line"></i></div>
                <h5 class="fw-bold mb-2">Theo dõi tiến độ</h5>
                <p class="text-secondary small mb-0">Hệ thống quản lý điểm danh, điểm số, bài tập minh bạch theo thời gian thực.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="feature-card h-100 p-4 text-center">
                <div class="feature-icon mx-auto mb-3"><i class="fas fa-file-lines"></i></div>
                <h5 class="fw-bold mb-2">Kho tài liệu phong phú</h5>
                <p class="text-secondary small mb-0">Tài liệu học tập, đề luyện thi được cập nhật thường xuyên, học mọi lúc.</p>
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
                $thumb = asset('default_images/default.jpg');
            } elseif (preg_match('~^(https?://|data:)~i', $thumb)) {
                // giữ nguyên
            } elseif (preg_match('~^([\\/]?storage|[\\/]?uploads?)[\\/].+~i', $thumb)) {
                $thumb = get_image(ltrim($thumb, '/'));
            } else {
                $thumb = get_image('uploads/news/' . ltrim($thumb, '/'));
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
                    <?= renderAvatar($t['avatar'] ?? null, $t['full_name'], 88, '1.4rem', 'mx-auto mb-3') ?>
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

/* Dark mode */
[data-theme="dark"] .feature-card, [data-theme="dark"] .teacher-card,
[data-theme="dark"] .home-news-card, [data-theme="dark"] .home-doc-card {
    background: #161b27;
    border-color: rgba(255,255,255,0.08);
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
