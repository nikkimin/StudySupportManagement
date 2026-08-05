<?php
/**
 * Admin Dashboard - Thống kê tổng quan (Command Center)
 * @var array $stats
 */
$stats = $stats ?? [];
$recentStudents  = $stats['recent_students'] ?? [];
$activeClasses   = $stats['active_classes'] ?? [];
$recentNews      = $stats['recent_news'] ?? [];
$recentDocuments = $stats['recent_documents'] ?? [];
?>

<div class="mb-4">
    <h2 class="fw-bolder mb-1" style="font-size:2rem;letter-spacing:-.5px;">
        <span class="material-symbols-outlined fs-2 text-primary-custom align-middle me-2">dashboard</span>
        Tổng quan hệ thống
    </h2>
    <p class="text-outline mb-0">Bức tranh toàn cảnh về nhân sự, đào tạo, ghi danh và chất lượng học vụ.</p>
</div>

<!-- KPI: Nhân sự -->
<div class="mb-2">
    <p class="text-outline fw-bolder text-uppercase mb-2" style="font-size:0.7rem;letter-spacing:1px;">Nhân sự</p>
</div>
<div class="row g-3 mb-4">
    <div class="col-12 col-md-4">
        <div class="card-custom h-100 d-flex flex-column justify-content-between border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="bg-primary-custom rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;box-shadow:0 8px 20px rgba(26,52,100,0.25);">
                    <span class="material-symbols-outlined text-white">diversity_3</span>
                </div>
            </div>
            <div>
                <h3 class="fw-bolder mb-1" style="font-size:2rem;"><?= number_format($stats['total_students'] ?? 0) ?></h3>
                <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;letter-spacing:0.5px;">Tổng học viên</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card-custom h-100 d-flex flex-column justify-content-between border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,#1565C0,#1A3464);box-shadow:0 8px 20px rgba(26,52,100,0.25);">
                    <span class="material-symbols-outlined text-white">local_library</span>
                </div>
            </div>
            <div>
                <h3 class="fw-bolder mb-1" style="font-size:2rem;"><?= number_format($stats['total_teachers'] ?? 0) ?></h3>
                <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;letter-spacing:0.5px;">Tổng giáo viên</p>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card-custom h-100 d-flex flex-column justify-content-between border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,#0d1c38,#16538E);box-shadow:0 8px 20px rgba(13,28,56,0.3);">
                    <span class="material-symbols-outlined text-white">admin_panel_settings</span>
                </div>
            </div>
            <div>
                <h3 class="fw-bolder mb-1" style="font-size:2rem;"><?= number_format($stats['total_admins'] ?? 0) ?></h3>
                <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;letter-spacing:0.5px;">Tổng quản trị viên</p>
            </div>
        </div>
    </div>
</div>

<!-- KPI: Đào tạo & Ghi danh -->
<div class="mb-2">
    <p class="text-outline fw-bolder text-uppercase mb-2" style="font-size:0.7rem;letter-spacing:1px;">Đào tạo &amp; Ghi danh</p>
</div>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-4">
        <div class="card-custom h-100 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,#F49819,#D9800A);box-shadow:0 8px 20px rgba(244,152,25,0.3);">
                    <span class="material-symbols-outlined text-white">auto_stories</span>
                </div>
            </div>
            <h3 class="fw-bolder mb-1" style="font-size:1.8rem;"><?= number_format($stats['total_courses'] ?? 0) ?></h3>
            <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;">Tổng khóa học</p>
        </div>
    </div>
    <div class="col-6 col-lg-4">
        <div class="card-custom h-100 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:var(--error);box-shadow:0 8px 15px rgba(186,26,26,0.25);">
                    <span class="material-symbols-outlined text-white">co_present</span>
                </div>
            </div>
            <h3 class="fw-bolder mb-1" style="font-size:1.8rem;"><?= number_format($stats['total_active_classes'] ?? 0) ?></h3>
            <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;">Lớp đang hoạt động</p>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="card-custom h-100 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,#1698DC,#16538E);box-shadow:0 8px 20px rgba(22,152,220,0.3);">
                    <span class="material-symbols-outlined text-white">how_to_reg</span>
                </div>
            </div>
            <h3 class="fw-bolder mb-1" style="font-size:1.8rem;"><?= number_format($stats['total_enrollments'] ?? 0) ?></h3>
            <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;">Tổng lượt ghi danh</p>
        </div>
    </div>
</div>

<!-- KPI: Truyền thông & Chất lượng -->
<div class="mb-2">
    <p class="text-outline fw-bolder text-uppercase mb-2" style="font-size:0.7rem;letter-spacing:1px;">Truyền thông, Tài nguyên &amp; Chất lượng</p>
</div>
<div class="row g-3 mb-5">
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,#20A4F3,#1565C0);">
                    <span class="material-symbols-outlined text-white">newspaper</span>
                </div>
            </div>
            <h3 class="fw-bolder mb-1" style="font-size:1.8rem;"><?= number_format($stats['total_news'] ?? 0) ?></h3>
            <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;">Bài viết tin tức</p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,#5C6BC0,#3949AB);">
                    <span class="material-symbols-outlined text-white">folder_open</span>
                </div>
            </div>
            <h3 class="fw-bolder mb-1" style="font-size:1.8rem;"><?= number_format($stats['total_documents'] ?? 0) ?></h3>
            <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;">Tài liệu học tập</p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,#43A047,#2E7D32);">
                    <span class="material-symbols-outlined text-white">fact_check</span>
                </div>
            </div>
            <h3 class="fw-bolder mb-1" style="font-size:1.8rem;"><?= (int)($stats['pass_rate'] ?? 0) ?>%</h3>
            <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;">Tỷ lệ đạt (&gt;= 5.0)</p>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card-custom h-100 border-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center" style="width:48px;height:48px;background:linear-gradient(135deg,#00897B,#00695C);">
                    <span class="material-symbols-outlined text-white">event_available</span>
                </div>
            </div>
            <h3 class="fw-bolder mb-1" style="font-size:1.8rem;"><?= (int)($stats['attendance_rate'] ?? 0) ?>%</h3>
            <p class="mb-0 text-outline fw-bold text-uppercase" style="font-size:0.7rem;">Tỷ lệ chuyên cần</p>
        </div>
    </div>
</div>

<!-- Danh sách tóm tắt -->
<div class="row g-4 mb-4">
    <!-- Học viên mới -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-0 overflow-hidden d-flex flex-column border-0">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="background:linear-gradient(135deg,var(--surface-container-low),var(--surface-container));border-color:var(--outline-variant)!important;">
                <h3 class="fs-6 fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom" style="font-size:1.2rem;">person_add</span>
                    Học viên mới đăng ký
                </h3>
                <a href="<?= url('admin/users') ?>" class="text-decoration-none fw-bold small text-primary-custom">Tất cả</a>
            </div>
            <div class="p-4 d-flex flex-column gap-3 flex-grow-1 bg-white">
                <?php if (!empty($recentStudents)): ?>
                    <?php foreach ($recentStudents as $s): ?>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-4 border" style="border-color:rgba(195,201,176,0.2);">
                            <?= renderAvatar($s['avatar'] ?? null, $s['full_name'], 48, '0.9rem', '', 'student') ?>
                            <div class="flex-grow-1">
                                <p class="mb-0 fw-bolder text-on-surface" style="font-size:0.9rem;"><?= e($s['full_name']) ?></p>
                                <p class="mb-0 text-outline fw-medium" style="font-size:0.8rem;"><?= e($s['email']) ?></p>
                            </div>
                            <div class="text-end">
                                <span class="badge rounded-pill" style="background-color:var(--surface-container-high);color:var(--on-surface-variant);font-size:0.65rem;padding:5px 10px;font-weight:800;letter-spacing:0.5px;text-transform:uppercase;">Mới</span>
                                <p class="mb-0 mt-1 fw-bold text-outline" style="font-size:0.7rem;"><?= date('d/m/Y', strtotime($s['created_at'] ?? 'now')) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 rounded-4 border border-dashed" style="background:var(--surface-container);border-color:var(--outline-variant)!important;">
                        <span class="material-symbols-outlined fs-1 text-outline-variant mb-2">sentiment_dissatisfied</span>
                        <p class="mb-0 fw-medium text-outline">Chưa có dữ liệu học viên mới.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Lớp học đang mở -->
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-0 overflow-hidden d-flex flex-column border-0">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="background:linear-gradient(135deg,var(--surface-container-low),var(--surface-container));border-color:var(--outline-variant)!important;">
                <h3 class="fs-6 fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom" style="font-size:1.2rem;">menu_book</span>
                    Lớp học đang mở nổi bật
                </h3>
                <a href="<?= url('admin/classes') ?>" class="text-decoration-none fw-bold small text-primary-custom">Tất cả lớp</a>
            </div>
            <div class="p-4 d-flex flex-column gap-3 flex-grow-1 bg-white">
                <?php if (!empty($activeClasses)): ?>
                    <?php foreach ($activeClasses as $c): ?>
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-4 border" style="border-color:rgba(195,201,176,0.2)!important;">
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width:45px;height:45px;background:var(--primary-container);color:var(--on-primary-container);">
                                    <span class="material-symbols-outlined" style="font-size:1.1rem;">class</span>
                                </div>
                                <div>
                                    <p class="mb-0 fw-bolder text-on-surface" style="font-size:0.95rem;"><?= e($c['name']) ?></p>
                                    <p class="mb-0 mt-1 text-outline fw-medium" style="font-size:0.8rem;">
                                        <?= e($c['course_name'] ?? '—') ?> · GV: <?= e($c['teacher_name'] ?? 'Chưa phân công') ?>
                                    </p>
                                </div>
                            </div>
                            <span class="badge rounded-pill py-2 px-3 fw-bolder" style="background:var(--primary-container);color:var(--on-primary-container);font-size:0.75rem;">
                                Sĩ số: <?= (int)($c['student_count'] ?? 0) ?>/<?= (int)($c['max_students'] ?? 0) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 rounded-4 border border-dashed" style="background:var(--surface-container);border-color:var(--outline-variant)!important;">
                        <span class="material-symbols-outlined fs-1 text-outline-variant mb-2">dvr</span>
                        <p class="mb-0 fw-medium text-outline">Chưa có lớp học nào đang mở.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Tin tức & Tài liệu mới -->
<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-0 overflow-hidden d-flex flex-column border-0">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="background:linear-gradient(135deg,var(--surface-container-low),var(--surface-container));border-color:var(--outline-variant)!important;">
                <h3 class="fs-6 fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom" style="font-size:1.2rem;">newspaper</span>
                    Tin tức mới cập nhật
                </h3>
                <a href="<?= url('admin/news') ?>" class="text-decoration-none fw-bold small text-primary-custom">Tất cả</a>
            </div>
            <div class="p-4 d-flex flex-column gap-3 flex-grow-1 bg-white">
                <?php if (!empty($recentNews)): ?>
                    <?php foreach ($recentNews as $n): ?>
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-4 border" style="border-color:rgba(195,201,176,0.2);">
                            <div class="flex-grow-1 pe-3">
                                <p class="mb-0 fw-bolder text-on-surface" style="font-size:0.9rem;"><?= e($n['title']) ?></p>
                                <p class="mb-0 mt-1 text-outline" style="font-size:0.75rem;"><?= e($n['category'] ?? 'Tin tức') ?> · <?= date('d/m/Y', strtotime($n['created_at'] ?? 'now')) ?></p>
                            </div>
                            <?php $isPublished = ($n['status'] ?? '') === 'published'; ?>
                            <span class="badge rounded-pill py-2 px-3 fw-bolder" style="background:<?= $isPublished ? 'rgba(67,160,71,0.15)' : 'var(--surface-container-high)' ?>;color:<?= $isPublished ? '#2E7D32' : 'var(--outline)' ?>;font-size:0.7rem;">
                                <?= $isPublished ? 'Đã xuất bản' : 'Nháp' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-outline">Chưa có tin tức.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 p-0 overflow-hidden d-flex flex-column border-0">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center" style="background:linear-gradient(135deg,var(--surface-container-low),var(--surface-container));border-color:var(--outline-variant)!important;">
                <h3 class="fs-6 fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom" style="font-size:1.2rem;">folder_open</span>
                    Tài liệu mới cập nhật
                </h3>
                <a href="<?= url('admin/documents') ?>" class="text-decoration-none fw-bold small text-primary-custom">Tất cả</a>
            </div>
            <div class="p-4 d-flex flex-column gap-3 flex-grow-1 bg-white">
                <?php if (!empty($recentDocuments)): ?>
                    <?php foreach ($recentDocuments as $d): ?>
                        <div class="d-flex align-items-center justify-content-between p-3 rounded-4 border" style="border-color:rgba(195,201,176,0.2);">
                            <div class="flex-grow-1 pe-3">
                                <p class="mb-0 fw-bolder text-on-surface" style="font-size:0.9rem;"><?= e($d['title']) ?></p>
                                <p class="mb-0 mt-1 text-outline" style="font-size:0.75rem;"><?= e($d['category'] ?? 'tai-lieu') ?> · <?= date('d/m/Y', strtotime($d['created_at'] ?? 'now')) ?></p>
                            </div>
                            <?php $isPublished = ($d['status'] ?? '') === 'published'; ?>
                            <span class="badge rounded-pill py-2 px-3 fw-bolder" style="background:<?= $isPublished ? 'rgba(67,160,71,0.15)' : 'var(--surface-container-high)' ?>;color:<?= $isPublished ? '#2E7D32' : 'var(--outline)' ?>;font-size:0.7rem;">
                                <?= $isPublished ? 'Đã xuất bản' : 'Nháp' ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-5 text-outline">Chưa có tài liệu.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
