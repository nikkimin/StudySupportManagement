<?php
/** @var array $overview */
$overview = $overview ?? [];
$metrics = [
    ['label' => 'Học viên', 'value' => $overview['total_students'] ?? 0, 'icon' => 'school', 'color' => 'var(--primary)'],
    ['label' => 'Giáo viên', 'value' => $overview['total_teachers'] ?? 0, 'icon' => 'co_present', 'color' => '#d97706'],
    ['label' => 'Khóa học', 'value' => $overview['total_courses'] ?? 0, 'icon' => 'menu_book', 'color' => '#7c3aed'],
    ['label' => 'Lớp đang hoạt động', 'value' => $overview['total_active_classes'] ?? 0, 'icon' => 'meeting_room', 'color' => '#0891b2'],
    ['label' => 'Lượt ghi danh', 'value' => $overview['total_enrollments'] ?? 0, 'icon' => 'how_to_reg', 'color' => '#059669'],
    ['label' => 'Tài liệu', 'value' => $overview['total_documents'] ?? 0, 'icon' => 'folder_open', 'color' => '#dc2626'],
    ['label' => 'Tin tức', 'value' => $overview['total_news'] ?? 0, 'icon' => 'article', 'color' => '#2563eb'],
];
$recentStudents = $overview['recent_students'] ?? [];
$activeClasses = $overview['active_classes'] ?? [];
$recentNews = $overview['recent_news'] ?? [];
$recentDocuments = $overview['recent_documents'] ?? [];
?>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
    <div>
        <p class="text-primary-custom text-uppercase fw-bold mb-1" style="font-size:.75rem;letter-spacing:.08em;">Trung tâm điều hành</p>
        <h1 class="fw-bolder mb-1" style="font-size:2rem;letter-spacing:-.04em;">Tổng quan hoạt động</h1>
        <p class="text-outline mb-0">Theo dõi nhanh nhân sự, đào tạo, nội dung và chất lượng học tập.</p>
    </div>
    <a href="<?= url('admin/reports') ?>" class="btn rounded-pill px-4 fw-bold" style="background:var(--primary);color:var(--on-primary);">
        <span class="material-symbols-outlined align-middle me-1" style="font-size:1.1rem;">analytics</span>
        Xem báo cáo chi tiết
    </a>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($metrics as $metric): ?>
        <div class="col-6 col-md-4 col-xl">
            <div class="card-custom h-100 p-3 position-relative overflow-hidden">
                <div class="d-flex align-items-start justify-content-between gap-2">
                    <div>
                        <p class="text-outline text-uppercase fw-bold mb-2" style="font-size:.68rem;letter-spacing:.04em;"><?= e($metric['label']) ?></p>
                        <p class="fw-bolder mb-0" style="font-size:1.75rem;line-height:1;color:var(--on-surface);"><?= number_format((int)$metric['value']) ?></p>
                    </div>
                    <span class="material-symbols-outlined rounded-3 d-inline-flex align-items-center justify-content-center" style="width:38px;height:38px;background:color-mix(in srgb, <?= $metric['color'] ?> 13%, transparent);color:<?= $metric['color'] ?>;font-size:1.25rem;"><?= $metric['icon'] ?></span>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-lg-7">
        <div class="card-custom h-100 p-4">
            <div class="d-flex justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Chất lượng học tập</h2>
                    <p class="text-outline mb-0 small">Chỉ số tổng hợp trên toàn trung tâm.</p>
                </div>
                <span class="material-symbols-outlined text-primary-custom">monitoring</span>
            </div>
            <div class="row g-4">
                <div class="col-sm-6">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">Tỷ lệ đạt</span>
                        <strong class="text-primary-custom"><?= (int)($overview['pass_rate'] ?? 0) ?>%</strong>
                    </div>
                    <div class="progress" style="height:9px;background:var(--surface-container-high);">
                        <div class="progress-bar" role="progressbar" style="width:<?= min(100, max(0, (int)($overview['pass_rate'] ?? 0))) ?>%;background:var(--primary);"></div>
                    </div>
                    <p class="text-outline mb-0 mt-2" style="font-size:.78rem;">Điểm quiz và bài tập từ 5.0 trở lên.</p>
                </div>
                <div class="col-sm-6">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-bold">Chuyên cần</span>
                        <strong style="color:#059669;"><?= (int)($overview['attendance_rate'] ?? 0) ?>%</strong>
                    </div>
                    <div class="progress" style="height:9px;background:var(--surface-container-high);">
                        <div class="progress-bar" role="progressbar" style="width:<?= min(100, max(0, (int)($overview['attendance_rate'] ?? 0))) ?>%;background:#059669;"></div>
                    </div>
                    <p class="text-outline mb-0 mt-2" style="font-size:.78rem;">Tỷ lệ có mặt trong các lần điểm danh.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <div class="card-custom h-100 p-4" style="background:linear-gradient(135deg,var(--primary-container),var(--surface-container-low));">
            <span class="material-symbols-outlined text-primary-custom mb-3" style="font-size:2rem;">admin_panel_settings</span>
            <h2 class="fs-5 fw-bolder mb-2">Quản trị hệ thống</h2>
            <p class="text-outline mb-3">Có <strong class="text-on-surface"><?= number_format((int)($overview['total_admins'] ?? 0)) ?></strong> quản trị viên và <strong class="text-on-surface"><?= number_format((int)($overview['total_users'] ?? 0)) ?></strong> tài khoản trong hệ thống.</p>
            <a href="<?= url('admin/users') ?>" class="fw-bold text-decoration-none text-primary-custom">Quản lý người dùng <span class="material-symbols-outlined align-middle" style="font-size:1rem;">arrow_forward</span></a>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-12 col-xl-7">
        <div class="card-custom h-100 overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Lớp học đang mở</h2>
                    <p class="text-outline mb-0 small">Lớp có sĩ số cao nhất và giáo viên phụ trách.</p>
                </div>
                <a href="<?= url('admin/classes') ?>" class="text-decoration-none fw-bold text-primary-custom small">Xem tất cả</a>
            </div>
            <div class="p-2">
                <?php if ($activeClasses): ?>
                    <?php foreach ($activeClasses as $class): ?>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center" style="width:42px;height:42px;background:var(--primary-container);color:var(--on-primary-container);">
                                <span class="material-symbols-outlined">groups</span>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <p class="fw-bold mb-0 text-truncate"><?= e($class['name']) ?></p>
                                <p class="text-outline mb-0 small text-truncate"><?= e($class['course_name'] ?? 'Chưa gán khóa học') ?> · <?= e($class['teacher_name'] ?? 'Chưa phân công') ?></p>
                            </div>
                            <div class="text-end">
                                <strong><?= (int)$class['student_count'] ?>/<?= (int)($class['max_students'] ?? 0) ?></strong>
                                <p class="text-outline mb-0" style="font-size:.7rem;">học viên</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-outline py-4 mb-0">Chưa có lớp học nào đang hoạt động.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-5">
        <div class="card-custom h-100 overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <div>
                    <h2 class="fs-5 fw-bolder mb-1">Học viên mới</h2>
                    <p class="text-outline mb-0 small">5 tài khoản học viên mới nhất.</p>
                </div>
                <a href="<?= url('admin/users') ?>" class="text-decoration-none fw-bold text-primary-custom small">Xem tất cả</a>
            </div>
            <div class="p-2">
                <?php if ($recentStudents): ?>
                    <?php foreach ($recentStudents as $student): ?>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3">
                            <?= renderAvatar($student['avatar'] ?? null, $student['full_name'], 40, '.75rem', '', 'student') ?>
                            <div class="flex-grow-1 min-w-0">
                                <p class="fw-bold mb-0 text-truncate"><?= e($student['full_name']) ?></p>
                                <p class="text-outline mb-0 small text-truncate"><?= e($student['email']) ?></p>
                            </div>
                            <small class="text-outline"><?= !empty($student['created_at']) ? date('d/m', strtotime($student['created_at'])) : '—' ?></small>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-outline py-4 mb-0">Chưa có học viên mới.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <h2 class="fs-5 fw-bolder mb-0">Tin tức mới cập nhật</h2>
                <a href="<?= url('admin/news') ?>" class="text-decoration-none fw-bold text-primary-custom small">Quản lý</a>
            </div>
            <div class="p-2">
                <?php foreach ($recentNews as $item): ?>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3">
                        <span class="material-symbols-outlined text-primary-custom">article</span>
                        <div class="flex-grow-1 min-w-0"><p class="fw-bold mb-0 text-truncate"><?= e($item['title']) ?></p><small class="text-outline"><?= e($item['category'] ?? 'Tin tức') ?></small></div>
                        <small class="text-outline"><?= !empty($item['created_at']) ? date('d/m', strtotime($item['created_at'])) : '—' ?></small>
                    </div>
                <?php endforeach; ?>
                <?php if (!$recentNews): ?><p class="text-center text-outline py-4 mb-0">Chưa có tin tức.</p><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="card-custom h-100 overflow-hidden">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
                <h2 class="fs-5 fw-bolder mb-0">Tài liệu mới cập nhật</h2>
                <a href="<?= url('admin/documents') ?>" class="text-decoration-none fw-bold text-primary-custom small">Quản lý</a>
            </div>
            <div class="p-2">
                <?php foreach ($recentDocuments as $item): ?>
                    <div class="d-flex align-items-center gap-3 p-3 rounded-3">
                        <span class="material-symbols-outlined" style="color:#dc2626;">description</span>
                        <div class="flex-grow-1 min-w-0"><p class="fw-bold mb-0 text-truncate"><?= e($item['title']) ?></p><small class="text-outline"><?= e($item['category'] ?? 'Tài liệu') ?></small></div>
                        <small class="text-outline"><?= !empty($item['created_at']) ? date('d/m', strtotime($item['created_at'])) : '—' ?></small>
                    </div>
                <?php endforeach; ?>
                <?php if (!$recentDocuments): ?><p class="text-center text-outline py-4 mb-0">Chưa có tài liệu.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
