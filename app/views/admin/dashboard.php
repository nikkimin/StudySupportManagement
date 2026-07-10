<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size: 2.5rem; letter-spacing: -1px;">Tổng quan hệ thống</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size: 1.1rem;">Chào mừng trở lại, <span class="fw-bold"><?= e($currentUser['full_name'] ?? $currentUser['name'] ?? 'Admin') ?></span>. Dưới đây là các chỉ số hoạt động.</p>
    </div>
    <div class="d-inline-flex align-items-center gap-2 px-4 py-2 rounded-pill fw-bold" style="background: linear-gradient(135deg, #F5C800, #D4A800); color: #0d1c38; box-shadow: 0 4px 15px rgba(245,200,0,0.35);">
        <span class="material-symbols-outlined">calendar_today</span>
        Hôm nay, <?= date('d/m/Y') ?>
    </div>
</div>

<!-- Stats Bento Row -->
<div class="row g-4 mb-5">
    <!-- Học viên -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card-custom h-100 d-flex flex-column justify-content-between border-0 position-relative overflow-hidden" style="transition: transform 0.2s, box-shadow 0.2s;">
            <div class="d-flex justify-content-between align-items-center mb-4 position-relative" style="z-index: 10;">
                <div class="bg-primary-custom rounded-4 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; box-shadow: 0 8px 20px rgba(26,52,100,0.3);">
                    <span class="material-symbols-outlined fs-2 text-white">diversity_3</span>
                </div>
                <span class="badge rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1" style="background: linear-gradient(135deg,#F5C800,#D4A800); color:#0d1c38; font-size:0.75rem;"><i class="fas fa-arrow-up"></i> 12%</span>
            </div>
            <div class="position-relative" style="z-index: 10;">
                <h3 class="fw-bolder mb-1" style="font-size: 2.2rem;"><?= $stats['total_students'] ?? 0 ?></h3>
                <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Tổng số học viên</p>
            </div>
        </div>
    </div>

    <!-- Giáo viên -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card-custom h-100 d-flex flex-column justify-content-between border-0 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-center mb-4 position-relative" style="z-index: 10;">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: linear-gradient(135deg, #1565C0, #1A3464); box-shadow: 0 8px 20px rgba(26,52,100,0.3);">
                    <span class="material-symbols-outlined fs-2 text-white">local_library</span>
                </div>
                <span class="badge rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1" style="background: linear-gradient(135deg,#F5C800,#D4A800); color:#0d1c38; font-size:0.75rem;"><i class="fas fa-arrow-up"></i> 0%</span>
            </div>
            <div class="position-relative" style="z-index: 10;">
                <h3 class="fw-bolder mb-1" style="font-size: 2.2rem;"><?= $stats['total_teachers'] ?? 0 ?></h3>
                <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Tổng số giáo viên</p>
            </div>
        </div>
    </div>

    <!-- Khóa học -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card-custom h-100 d-flex flex-column justify-content-between border-0 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-center mb-4 position-relative" style="z-index: 10;">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: linear-gradient(135deg, #F5C800, #D4A800); box-shadow: 0 8px 20px rgba(245,200,0,0.35);">
                    <span class="material-symbols-outlined fs-2" style="color:#0d1c38;">auto_stories</span>
                </div>
                <span class="badge rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1" style="background: linear-gradient(135deg,#F5C800,#D4A800); color:#0d1c38; font-size:0.75rem;"><i class="fas fa-arrow-up"></i> 0%</span>
            </div>
            <div class="position-relative" style="z-index: 10;">
                <h3 class="fw-bolder mb-1" style="font-size: 2.2rem;"><?= $stats['total_courses'] ?? 0 ?></h3>
                <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Tổng số chương trình học</p>
            </div>
        </div>
    </div>

    <!-- Lớp học -->
    <div class="col-12 col-md-6 col-lg-3">
        <div class="card-custom h-100 d-flex flex-column justify-content-between border-0 position-relative overflow-hidden">
            <div class="d-flex justify-content-between align-items-center mb-4 position-relative" style="z-index: 10;">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width: 55px; height: 55px; background: var(--error); box-shadow: 0 8px 15px rgba(186,26,26,0.25);">
                    <span class="material-symbols-outlined fs-2 text-white">co_present</span>
                </div>
                <span class="badge rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1" style="background: linear-gradient(135deg,#F5C800,#D4A800); color:#0d1c38; font-size:0.75rem;"><i class="fas fa-arrow-up"></i> 0%</span>
            </div>
            <div class="position-relative" style="z-index: 10;">
                <h3 class="fw-bolder mb-1" style="font-size: 2.2rem;"><?= $stats['total_classes'] ?? 0 ?></h3>
                <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px;">Tổng số buổi học</p>
            </div>
        </div>
    </div>
</div>

<!-- Table Section -->
<div class="row g-4">
    <!-- Học viên mới -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-0 overflow-hidden d-flex flex-column border-0">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, var(--surface-container-low), var(--surface-container)); border-color: var(--outline-variant) !important;">
                <h3 class="fs-6 fw-bolder mb-0 d-flex align-items-center gap-2"><span class="material-symbols-outlined text-primary-custom" style="font-size: 1.2rem;">person_add</span> Học viên mới đăng ký</h3>
                <a href="<?= url('admin/users') ?>" class="text-decoration-none fw-bold small text-primary-custom">Tất cả</a>
            </div>
            <div class="p-4 d-flex flex-column gap-3 flex-grow-1 bg-white">
                <?php if (!empty($recentStudents)): ?>
                    <?php foreach ($recentStudents as $s): ?>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-4 border" style="border-color: rgba(195,201,176,0.2); transition: background 0.2s;">
                            <?= renderAvatar($s['avatar'] ?? null, $s['full_name'], 48, '0.9rem', '', 'student') ?>
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bolder text-on-surface" style="font-size: 0.9rem;"><?= e($s['full_name']) ?></p>
                                <p class="mb-0 text-outline fw-medium" style="font-size: 0.8rem;"><?= e($s['email']) ?></p>
                            </div>
                            <div class="text-end">
                                <span class="badge rounded-pill" style="background-color: var(--surface-container-high); color: var(--on-surface-variant); font-size: 0.65rem; padding: 5px 10px; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase;">Mới nhất</span>
                                <p class="mb-0 mt-1 fw-bold text-outline" style="font-size: 0.7rem;"><?= date('d/m', strtotime($s['created_at'] ?? 'now')) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 rounded-4 border border-dashed" style="background: var(--surface-container); border-color: var(--outline-variant) !important;">
                        <span class="material-symbols-outlined fs-1 text-outline-variant mb-2">sentiment_dissatisfied</span>
                        <p class="mb-0 fw-medium text-outline">Chưa có dữ liệu học viên mới.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Khóa học đang mở -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-0 overflow-hidden d-flex flex-column border-0">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, var(--surface-container-low), var(--surface-container)); border-color: var(--outline-variant) !important;">
                <h3 class="fs-6 fw-bolder mb-0 d-flex align-items-center gap-2"><span class="material-symbols-outlined text-primary-custom" style="font-size: 1.2rem;">menu_book</span> Khóa học đang mở</h3>
                <a href="<?= url('admin/courses') ?>" class="text-decoration-none fw-bold small text-primary-custom">Tất cả khóa học</a>
            </div>
            <div class="p-4 d-flex flex-column gap-3 flex-grow-1 bg-white">
                <?php if (!empty($activeCourses)): ?>
                    <?php foreach ($activeCourses as $c): ?>
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-4 border" style="border-color: rgba(195,201,176,0.2) !important; transition: all 0.2s;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px; background: var(--primary-container); color: var(--on-primary-container);">
                                    <span class="material-symbols-outlined" style="font-size: 1.1rem;">class</span>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bolder text-on-surface" style="font-size: 0.95rem;"><?= e($c['name']) ?></p>
                                    <p class="mb-0 mt-1 text-outline fw-medium" style="font-size: 0.8rem;">Giảng dạy: <?= e($c['teacher_name'] ?? 'Chưa phân công') ?></p>
                                </div>
                            </div>
                            <span class="badge rounded-pill py-2 px-3 fw-bolder" style="background: var(--primary-container); color: var(--on-primary-container); font-size: 0.75rem;">
                                Sĩ số: <?= $c['student_count'] ?? 0 ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 rounded-4 border border-dashed" style="background: var(--surface-container); border-color: var(--outline-variant) !important;">
                        <span class="material-symbols-outlined fs-1 text-outline-variant mb-2">dvr</span>
                        <p class="mb-0 fw-medium text-outline">Chưa có khóa học nào đang mở.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<div class="position-relative p-4 p-md-5 mt-5 rounded-4 overflow-hidden shadow-lg" style="background: linear-gradient(135deg, #0d1c38 0%, #1A3464 50%, #1e3a6e 100%);">
    <div class="position-relative z-1 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
        <div>
            <h4 class="fw-bolder text-white mb-2" style="font-size: 1.5rem; letter-spacing: -0.5px;">Cần quản lý website?</h4>
            <p class="text-white opacity-75 fw-medium mb-0">Truy cập bộ tài liệu Hướng dẫn quản lý website.</p>
        </div>
        <button class="btn rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2" style="background: linear-gradient(135deg, #F5C800, #D4A800); color: #0d1c38; border: none; box-shadow: 0 4px 15px rgba(245,200,0,0.4); white-space: nowrap;">
            <span class="material-symbols-outlined fs-5">description</span> Xem tài liệu
        </button>
    </div>
    
    <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: rgba(245,200,0,0.08); filter: blur(50px); top: -100px; right: -50px;"></div>
    <div class="position-absolute rounded-circle" style="width: 300px; height: 300px; background: rgba(255,255,255,0.04); filter: blur(40px); bottom: -100px; left: -50px;"></div>
</div>