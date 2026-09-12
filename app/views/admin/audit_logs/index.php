<?php
/**
 * View: Quản lý & Tra cứu Nhật ký hệ thống (System Activity Logs)
 * Thân thiện với người dùng và vai trò Manager (Không chuyên code)
 */
$currentUser = $currentUser ?? [];
$filters     = $filters ?? [];
$logs        = $logs ?? [];
$stats       = $stats ?? [];
$pagination  = $pagination ?? [];
$modules     = $modules ?? [];
$actions     = $actions ?? [];
$roles       = $roles ?? [];

// Bản đồ dịch Phân hệ (Module) sang tiếng Việt kèm Icon
$moduleLabels = [
    'Auth'       => ['label' => 'Đăng nhập & Tài khoản', 'icon' => 'lock', 'color' => 'secondary'],
    'auth'       => ['label' => 'Đăng nhập & Tài khoản', 'icon' => 'lock', 'color' => 'secondary'],
    'User'       => ['label' => 'Người dùng & Nhân sự',  'icon' => 'group', 'color' => 'primary'],
    'Course'     => ['label' => 'Khóa học',             'icon' => 'auto_stories', 'color' => 'info'],
    'Class'      => ['label' => 'Lớp học',              'icon' => 'meeting_room', 'color' => 'success'],
    'Attendance' => ['label' => 'Điểm danh chuyên cần', 'icon' => 'co_present', 'color' => 'warning'],
    'Lesson'     => ['label' => 'Bài học & Buổi dạy',   'icon' => 'menu_book', 'color' => 'info'],
    'Quiz'       => ['label' => 'Đề thi & Bài tập',     'icon' => 'quiz', 'color' => 'danger'],
    'Grade'      => ['label' => 'Điểm số & Chấm bài',   'icon' => 'grade', 'color' => 'warning'],
    'Assessment' => ['label' => 'Đánh giá học viên',    'icon' => 'fact_check', 'color' => 'success'],
    'Support'    => ['label' => 'Đơn từ & Hỗ trợ',      'icon' => 'contact_support', 'color' => 'primary'],
    'Contract'   => ['label' => 'Hợp đồng & Học phí',   'icon' => 'description', 'color' => 'info'],
    'Enrollment' => ['label' => 'Ghi danh & Xếp lớp',   'icon' => 'how_to_reg', 'color' => 'success'],
    'Document'   => ['label' => 'Tài liệu học tập',     'icon' => 'folder_open', 'color' => 'secondary'],
    'News'       => ['label' => 'Tin tức & Thông báo',  'icon' => 'newspaper', 'color' => 'primary'],
    'Report'     => ['label' => 'Báo cáo thống kê',     'icon' => 'query_stats', 'color' => 'info'],
    'Profile'    => ['label' => 'Hồ sơ cá nhân',        'icon' => 'person', 'color' => 'secondary'],
    'System'     => ['label' => 'Hệ thống',             'icon' => 'settings', 'color' => 'secondary'],
];

// Bản đồ dịch Hành động (Action) sang tiếng Việt thân thiện
$actionLabels = [
    'LOGIN_SUCCESS'          => ['text' => 'Đăng nhập thành công', 'type' => 'success'],
    'LOGIN'                  => ['text' => 'Đăng nhập', 'type' => 'info'],
    'LOGIN_FAILED'           => ['text' => 'Đăng nhập thất bại', 'type' => 'danger'],
    'LOGIN_BLOCKED'          => ['text' => 'Tài khoản bị khóa', 'type' => 'danger'],
    'LOGOUT'                 => ['text' => 'Đăng xuất', 'type' => 'secondary'],
    'CHANGE_PASSWORD'        => ['text' => 'Đổi mật khẩu', 'type' => 'warning'],
    'FORGOT_PASSWORD_REQUEST'=> ['text' => 'Yêu cầu quên mật khẩu', 'type' => 'info'],
    'VIEW_PROFILE'           => ['text' => 'Xem hồ sơ cá nhân', 'type' => 'info'],
    'UPDATE_PROFILE'         => ['text' => 'Cập nhật thông tin cá nhân', 'type' => 'warning'],
    'UPDATE_AVATAR'          => ['text' => 'Thay đổi ảnh đại diện', 'type' => 'info'],
    
    'USER_CREATE'            => ['text' => 'Thêm tài khoản mới', 'type' => 'success'],
    'USER_UPDATE'            => ['text' => 'Cập nhật tài khoản', 'type' => 'warning'],
    'USER_TOGGLE_STATUS'     => ['text' => 'Khóa / Mở tài khoản', 'type' => 'warning'],
    'USER_DELETE'            => ['text' => 'Xóa tài khoản', 'type' => 'danger'],
    
    'COURSE_CREATE'          => ['text' => 'Thêm khóa học mới', 'type' => 'success'],
    'COURSE_UPDATE'          => ['text' => 'Cập nhật khóa học', 'type' => 'warning'],
    'COURSE_DELETE'          => ['text' => 'Xóa khóa học', 'type' => 'danger'],
    
    'CLASS_CREATE'           => ['text' => 'Tạo lớp học mới', 'type' => 'success'],
    'CLASS_UPDATE'           => ['text' => 'Cập nhật lớp học', 'type' => 'warning'],
    'CLASS_DELETE'           => ['text' => 'Xóa lớp học', 'type' => 'danger'],
    'CLASS_ADD_STUDENT'      => ['text' => 'Thêm học viên vào lớp', 'type' => 'success'],
    'CLASS_REMOVE_STUDENT'   => ['text' => 'Xóa học viên khỏi lớp', 'type' => 'danger'],
    
    'ATTENDANCE_RECORD'      => ['text' => 'Điểm danh buổi học', 'type' => 'success'],
    'ATTENDANCE_UPDATE'      => ['text' => 'Sửa kết quả điểm danh', 'type' => 'warning'],
    
    'LESSON_CREATE'          => ['text' => 'Tạo bài học mới', 'type' => 'success'],
    'LESSON_UPDATE'          => ['text' => 'Cập nhật bài học', 'type' => 'warning'],
    'LESSON_DELETE'          => ['text' => 'Xóa bài học', 'type' => 'danger'],
    
    'QUIZ_CREATE'            => ['text' => 'Tạo đề thi / Bài tập', 'type' => 'success'],
    'QUIZ_UPDATE'            => ['text' => 'Cập nhật đề thi', 'type' => 'warning'],
    'QUIZ_TOGGLE_STATUS'     => ['text' => 'Đóng / Mở đề thi', 'type' => 'warning'],
    'QUIZ_DELETE'            => ['text' => 'Xóa đề thi', 'type' => 'danger'],
    'QUIZ_START'             => ['text' => 'Bắt đầu làm bài thi', 'type' => 'info'],
    'QUIZ_SUBMIT'            => ['text' => 'Nộp bài thi trắc nghiệm', 'type' => 'success'],
    'WRITING_SUBMIT'         => ['text' => 'Nộp bài viết tự luận', 'type' => 'success'],
    'WRITING_GRADE'          => ['text' => 'Chấm bài viết tự luận', 'type' => 'success'],
    
    'ASSESSMENT_CREATE'      => ['text' => 'Tạo phiếu đánh giá', 'type' => 'success'],
    'ASSESSMENT_UPDATE'      => ['text' => 'Cập nhật phiếu đánh giá', 'type' => 'warning'],
    'ASSESSMENT_DELETE'      => ['text' => 'Xóa phiếu đánh giá', 'type' => 'danger'],
    
    'SUPPORT_CREATE'         => ['text' => 'Gửi đơn hỗ trợ mới', 'type' => 'info'],
    'SUPPORT_APPROVE'        => ['text' => 'Phê duyệt đơn hỗ trợ', 'type' => 'success'],
    'SUPPORT_REJECT'         => ['text' => 'Từ chối đơn hỗ trợ', 'type' => 'danger'],
    'SUPPORT_PROCESS_START'  => ['text' => 'Tiếp nhận xử lý đơn', 'type' => 'info'],
    
    'CONTRACT_CREATE'        => ['text' => 'Tạo hợp đồng học phí', 'type' => 'success'],
    'CONTRACT_UPDATE'        => ['text' => 'Cập nhật hợp đồng', 'type' => 'warning'],
    'CONTRACT_DELETE'        => ['text' => 'Xóa hợp đồng', 'type' => 'danger'],
    
    'ENROLLMENT_UPDATE'      => ['text' => 'Chuyển lớp / Ghi danh', 'type' => 'warning'],
    'ENROLLMENT_DELETE'      => ['text' => 'Hủy ghi danh', 'type' => 'danger'],
    
    'DOCUMENT_CREATE'        => ['text' => 'Thêm tài liệu mới', 'type' => 'success'],
    'DOCUMENT_UPDATE'        => ['text' => 'Sửa tài liệu', 'type' => 'warning'],
    'DOCUMENT_DELETE'        => ['text' => 'Xóa tài liệu', 'type' => 'danger'],
    'DOCUMENT_VIEW'          => ['text' => 'Xem / Tải tài liệu', 'type' => 'info'],
    
    'NEWS_CREATE'            => ['text' => 'Đăng tin tức mới', 'type' => 'success'],
    'NEWS_UPDATE'            => ['text' => 'Cập nhật tin tức', 'type' => 'warning'],
    'NEWS_DELETE'            => ['text' => 'Xóa tin tức', 'type' => 'danger'],
    
    'REPORT_VIEW'            => ['text' => 'Xem báo cáo thống kê', 'type' => 'info'],
    'COMPLIANCE_AUDIT_VIEW'  => ['text' => 'Xem giám sát tuân thủ', 'type' => 'info'],
    'GRADE_VIEW'             => ['text' => 'Xem kết quả học tập', 'type' => 'info'],
];

// Helper hiển thị vai trò người dùng đẹp mắt
$renderRoleBadge = function(?string $role) {
    return match($role) {
        'admin'   => '<span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 rounded-pill"><span class="material-symbols-outlined fs-6 align-middle me-1">admin_panel_settings</span>Quản trị viên</span>',
        'manager' => '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1 rounded-pill"><span class="material-symbols-outlined fs-6 align-middle me-1">manage_accounts</span>Quản lý</span>',
        'teacher' => '<span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1 rounded-pill"><span class="material-symbols-outlined fs-6 align-middle me-1">school</span>Giảng viên</span>',
        'student' => '<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 rounded-pill"><span class="material-symbols-outlined fs-6 align-middle me-1">person</span>Học viên</span>',
        default   => '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-2 py-1 rounded-pill"><span class="material-symbols-outlined fs-6 align-middle me-1">person_outline</span>Khách</span>',
    };
};

// Helper hiển thị hành động thân thiện
$renderActionBadge = function(string $action) use ($actionLabels) {
    $info = $actionLabels[$action] ?? null;
    $text = $info['text'] ?? $action;
    $type = $info['type'] ?? 'primary';

    $bgClass = match($type) {
        'success' => 'bg-success-subtle text-success border-success-subtle',
        'warning' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
        'danger'  => 'bg-danger-subtle text-danger border-danger-subtle',
        'info'    => 'bg-info-subtle text-info-emphasis border-info-subtle',
        default   => 'bg-primary-subtle text-primary border-primary-subtle',
    };

    return '<span class="badge ' . $bgClass . ' border fw-semibold px-2.5 py-1 rounded-pill">' . e($text) . '</span>';
};
?>

<div class="container-fluid py-4 px-4">
    <!-- Actions bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-secondary-subtle text-secondary border px-3 py-2 rounded-pill fw-semibold d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">policy</span>
                <span>Chính sách lưu trữ: 90 ngày</span>
            </span>
            <?php if (($currentUser['role'] ?? '') === ROLE_ADMIN): ?>
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1 shadow-xs" data-bs-toggle="modal" data-bs-target="#pruneLogsModal">
                    <span class="material-symbols-outlined fs-6">auto_delete</span>
                    <span>Dọn dẹp nhật ký cũ (> 90 ngày)</span>
                    <?php if (!empty($oldLogsCount) && $oldLogsCount > 0): ?>
                        <span class="badge bg-danger text-white rounded-pill px-2 py-0.5 ms-1" style="font-size:0.75rem;"><?= number_format($oldLogsCount) ?></span>
                    <?php endif; ?>
                </button>
            <?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?= url('admin/audit-logs/export?' . http_build_query($_GET)) ?>" class="btn btn-outline-success d-inline-flex align-items-center gap-2 shadow-sm rounded-pill px-3">
                <span class="material-symbols-outlined fs-5">file_download</span>
                <span>Xuất báo cáo (CSV / Excel)</span>
            </a>
            <a href="<?= url('admin/audit-logs') ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-1 shadow-sm rounded-pill" title="Tải lại danh sách">
                <span class="material-symbols-outlined fs-5">refresh</span>
            </a>
        </div>
    </div>

    <!-- ═══ 4 BENTO KPI CARDS (INTERACTIVE QUICK FILTERS) ═══ -->
    <div class="row g-3 mb-4">
        <!-- KPI 1: Tổng số hoạt động -->
        <?php $isAllActive = empty($filters['date_preset']) && empty($filters['quick_filter']) && empty($filters['from_date']) && empty($filters['module']) && empty($filters['role']); ?>
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('admin/audit-logs') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 hover-elevate <?= $isAllActive ? 'border border-primary border-2 shadow' : '' ?>" style="background: var(--surface-container-lowest);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 p-2.5 bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <span class="material-symbols-outlined fs-4">history</span>
                        </div>
                        <span class="badge <?= $isAllActive ? 'bg-primary text-white' : 'bg-light text-secondary border' ?> rounded-pill px-2.5 py-1 extra-small">
                            <?= $isAllActive ? 'Đang xem' : 'Tất cả' ?>
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-dark mb-0"><?= number_format($stats['total'] ?? 0) ?></div>
                    <div class="text-muted extra-small d-flex align-items-center justify-content-between mt-1">
                        <span>Tổng hoạt động ghi nhận</span>
                        <span class="material-symbols-outlined fs-6 text-primary">arrow_forward</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- KPI 2: Hoạt động hôm nay -->
        <?php $isTodayActive = ($filters['date_preset'] ?? '') === 'today'; ?>
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('admin/audit-logs?date_preset=today') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 hover-elevate <?= $isTodayActive ? 'border border-success border-2 shadow' : '' ?>" style="background: var(--surface-container-lowest);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 p-2.5 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <span class="material-symbols-outlined fs-4">today</span>
                        </div>
                        <span class="badge <?= $isTodayActive ? 'bg-success text-white' : 'bg-success-subtle text-success border border-success-subtle' ?> rounded-pill px-2.5 py-1 extra-small">
                            Hôm nay
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-success mb-0"><?= number_format($stats['today'] ?? 0) ?></div>
                    <div class="text-muted extra-small d-flex align-items-center justify-content-between mt-1">
                        <span>Phát sinh trong 24h qua</span>
                        <span class="material-symbols-outlined fs-6 text-success">arrow_forward</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- KPI 3: Cảnh báo đăng nhập sai -->
        <?php 
        $isFailedActive = ($filters['quick_filter'] ?? '') === 'failed_logins'; 
        $failedCount = (int)($stats['failed_logins'] ?? 0);
        ?>
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('admin/audit-logs?quick_filter=failed_logins') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 hover-elevate <?= $isFailedActive ? 'border border-danger border-2 shadow' : '' ?>" style="background: var(--surface-container-lowest);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 p-2.5 bg-danger-subtle text-danger d-flex align-items-center justify-content-center position-relative" style="width: 44px; height: 44px;">
                            <span class="material-symbols-outlined fs-4">gpp_maybe</span>
                            <?php if ($failedCount > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle p-1.5 bg-danger border border-light rounded-circle"></span>
                            <?php endif; ?>
                        </div>
                        <span class="badge <?= $isFailedActive ? 'bg-danger text-white' : 'bg-danger-subtle text-danger border border-danger-subtle' ?> rounded-pill px-2.5 py-1 extra-small">
                            An ninh mạng
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-danger mb-0"><?= number_format($failedCount) ?></div>
                    <div class="text-muted extra-small d-flex align-items-center justify-content-between mt-1">
                        <span>Đăng nhập sai / Nghi vấn</span>
                        <span class="material-symbols-outlined fs-6 text-danger">arrow_forward</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- KPI 4: Can thiệp dữ liệu quan trọng -->
        <?php 
        $isCriticalActive = ($filters['quick_filter'] ?? '') === 'critical'; 
        $criticalCount = (int)($stats['critical'] ?? 0);
        ?>
        <div class="col-12 col-sm-6 col-xl-3">
            <a href="<?= url('admin/audit-logs?quick_filter=critical') ?>" class="text-decoration-none">
                <div class="card border-0 shadow-sm rounded-4 h-100 p-3 hover-elevate <?= $isCriticalActive ? 'border border-warning border-2 shadow' : '' ?>" style="background: var(--surface-container-lowest);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <div class="rounded-3 p-2.5 bg-warning-subtle text-warning-emphasis d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                            <span class="material-symbols-outlined fs-4">security_update_warning</span>
                        </div>
                        <span class="badge <?= $isCriticalActive ? 'bg-warning text-dark' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' ?> rounded-pill px-2.5 py-1 extra-small">
                            Can thiệp CSDL
                        </span>
                    </div>
                    <div class="fs-3 fw-bold text-warning-emphasis mb-0"><?= number_format($criticalCount) ?></div>
                    <div class="text-muted extra-small d-flex align-items-center justify-content-between mt-1">
                        <span>Sửa điểm / Phân quyền / Xóa</span>
                        <span class="material-symbols-outlined fs-6 text-warning-emphasis">arrow_forward</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- ═══ BỘ LỌC TÌM KIẾM THÔNG MINH (SMART FILTERS) ═══ -->
    <div class="card border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
        <div class="card-body p-4">
            <!-- Dải chip lọc nhanh theo kịch bản -->
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3 pb-3 border-bottom">
                <span class="text-muted extra-small fw-bold text-uppercase me-1 d-inline-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-6">filter_alt</span> Bộ lọc nhanh:
                </span>
                <a href="<?= url('admin/audit-logs') ?>" 
                   class="btn btn-sm rounded-pill px-3 fw-semibold <?= $isAllActive ? 'btn-primary shadow-xs' : 'btn-outline-secondary' ?>">
                   Tất cả
                </a>
                <a href="<?= url('admin/audit-logs?date_preset=today') ?>" 
                   class="btn btn-sm rounded-pill px-3 fw-semibold <?= $isTodayActive ? 'btn-primary shadow-xs' : 'btn-outline-secondary' ?>">
                   Hôm nay
                </a>
                <a href="<?= url('admin/audit-logs?date_preset=7days') ?>" 
                   class="btn btn-sm rounded-pill px-3 fw-semibold <?= ($filters['date_preset'] ?? '') === '7days' ? 'btn-primary shadow-xs' : 'btn-outline-secondary' ?>">
                   7 ngày qua
                </a>
                <a href="<?= url('admin/audit-logs?date_preset=30days') ?>" 
                   class="btn btn-sm rounded-pill px-3 fw-semibold <?= ($filters['date_preset'] ?? '') === '30days' ? 'btn-primary shadow-xs' : 'btn-outline-secondary' ?>">
                   30 ngày qua
                </a>
                <a href="<?= url('admin/audit-logs?quick_filter=failed_logins') ?>" 
                   class="btn btn-sm rounded-pill px-3 fw-semibold <?= $isFailedActive ? 'btn-danger shadow-xs' : 'btn-outline-danger' ?>">
                   <span class="material-symbols-outlined fs-6 align-middle me-1">gpp_maybe</span>Đăng nhập sai / Lỗi
                </a>
                <a href="<?= url('admin/audit-logs?quick_filter=critical') ?>" 
                   class="btn btn-sm rounded-pill px-3 fw-semibold <?= $isCriticalActive ? 'btn-warning shadow-xs text-dark' : 'btn-outline-warning text-dark' ?>">
                   <span class="material-symbols-outlined fs-6 align-middle me-1">edit_attributes</span>Can thiệp dữ liệu CSDL
                </a>
                <?php if (!empty($filters['role']) || !empty($filters['module']) || !empty($filters['search']) || !empty($filters['from_date']) || !empty($filters['to_date']) || !empty($filters['quick_filter'])): ?>
                    <a href="<?= url('admin/audit-logs') ?>" class="btn btn-sm btn-link text-danger text-decoration-none extra-small ms-auto d-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6">clear_all</span> Xóa tất cả bộ lọc
                    </a>
                <?php endif; ?>
            </div>

            <form action="<?= url('admin/audit-logs') ?>" method="GET" id="filterForm">
                <input type="hidden" name="quick_filter" value="<?= e($filters['quick_filter'] ?? '') ?>">
                <div class="row g-3 align-items-end">
                    <!-- Từ ngày -->
                    <div class="col-12 col-sm-6 col-md-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Từ ngày</label>
                        <input type="date" name="from_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['from_date'] ?? '') ?>">
                    </div>

                    <!-- Đến ngày -->
                    <div class="col-12 col-sm-6 col-md-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Đến ngày</label>
                        <input type="date" name="to_date" class="form-control form-control-sm rounded-pill px-3" value="<?= e($filters['to_date'] ?? '') ?>">
                    </div>

                    <!-- Vai trò người dùng -->
                    <div class="col-12 col-sm-6 col-md-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Vai trò thực hiện</label>
                        <select name="role" class="form-select form-select-sm rounded-pill px-3">
                            <option value="">-- Tất cả vai trò --</option>
                            <option value="admin" <?= ($filters['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Quản trị viên (Admin)</option>
                            <option value="manager" <?= ($filters['role'] ?? '') === 'manager' ? 'selected' : '' ?>>Quản lý (Manager)</option>
                            <option value="teacher" <?= ($filters['role'] ?? '') === 'teacher' ? 'selected' : '' ?>>Giảng viên (Teacher)</option>
                            <option value="student" <?= ($filters['role'] ?? '') === 'student' ? 'selected' : '' ?>>Học viên (Student)</option>
                            <option value="guest" <?= ($filters['role'] ?? '') === 'guest' ? 'selected' : '' ?>>Khách vãng lai</option>
                        </select>
                    </div>

                    <!-- Phân hệ nghiệp vụ -->
                    <div class="col-12 col-sm-6 col-md-2">
                        <label class="form-label small fw-semibold text-muted mb-1">Phân hệ nghiệp vụ</label>
                        <select name="module" class="form-select form-select-sm rounded-pill px-3">
                            <option value="">-- Tất cả phân hệ --</option>
                            <?php foreach ($modules as $m): ?>
                                <?php $mInfo = $moduleLabels[$m] ?? ['label' => $m, 'icon' => 'folder']; ?>
                                <option value="<?= e($m) ?>" <?= ($filters['module'] ?? '') === $m ? 'selected' : '' ?>>
                                    <?= e($mInfo['label']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Ô tìm kiếm từ khóa -->
                    <div class="col-12 col-sm-6 col-md-3">
                        <label class="form-label small fw-semibold text-muted mb-1">Tìm kiếm từ khóa</label>
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light border-end-0 rounded-start-pill ps-3"><span class="material-symbols-outlined fs-6 text-muted">search</span></span>
                            <input type="text" name="search" class="form-control rounded-end-pill border-start-0 pe-3" placeholder="Tên, Email, IP, Hành động..." value="<?= e($filters['search'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Nút lọc -->
                    <div class="col-12 col-sm-6 col-md-1 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary w-100 rounded-pill d-flex align-items-center justify-content-center py-2 fw-semibold shadow-xs" title="Áp dụng bộ lọc">
                            <span class="material-symbols-outlined fs-6 me-1">filter_alt</span> Lọc
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách Nhật ký -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-body">
        <div class="card-header bg-body border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
            <div class="fw-semibold d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary fs-5">format_list_bulleted</span>
                <span>Danh sách hoạt động hệ thống</span>
                <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1"><?= number_format($pagination['total'] ?? 0) ?> bản ghi</span>
            </div>
            <div class="small text-muted">
                Đang xem <?= $pagination['from'] ?? 0 ?> - <?= $pagination['to'] ?? 0 ?> trong tổng số <?= $pagination['total'] ?? 0 ?>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4" style="width: 140px;">Thời gian</th>
                        <th style="width: 200px;">Người thực hiện</th>
                        <th style="width: 170px;">Phân hệ</th>
                        <th style="width: 190px;">Hành động</th>
                        <th>Nội dung hoạt động</th>
                        <th class="pe-4 text-end" style="width: 120px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <span class="material-symbols-outlined fs-1 d-block mb-2 text-secondary opacity-50">search_off</span>
                                <div class="fw-semibold">Không tìm thấy hoạt động nào phù hợp</div>
                                <div class="small mt-1">Hãy thử thay đổi khoảng ngày hoặc điều kiện tìm kiếm.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <?php 
                            $modInfo = $moduleLabels[$log['module']] ?? ['label' => $log['module'], 'icon' => 'folder']; 
                            ?>
                            <tr id="log-<?= $log['id'] ?>" class="clickable-row">
                                <!-- Thời gian -->
                                <td class="ps-4">
                                    <div class="small fw-bold text-body"><?= date('H:i:s', strtotime($log['created_at'])) ?></div>
                                    <div class="text-muted" style="font-size: 0.8rem;">
                                        <?= date('d/m/Y', strtotime($log['created_at'])) ?>
                                    </div>
                                </td>

                                <!-- Người thực hiện -->
                                <td>
                                    <?php
                                    $roleColor = match($log['user_role'] ?? 'guest') {
                                        'admin'   => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        'manager' => 'bg-info-subtle text-info border border-info-subtle',
                                        'teacher' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                        'student' => 'bg-success-subtle text-success border border-success-subtle',
                                        default   => 'bg-secondary-subtle text-secondary border border-secondary-subtle',
                                    };
                                    ?>
                                    <div class="d-flex align-items-center gap-2.5">
                                        <div class="rounded-circle <?= $roleColor ?> fw-bold d-flex align-items-center justify-content-center text-uppercase flex-shrink-0 shadow-xs" style="width: 36px; height: 36px; font-size: 0.85rem;">
                                            <?= mb_substr($log['user_name'] ?? 'K', 0, 1) ?>
                                        </div>
                                        <div class="overflow-hidden">
                                            <div class="fw-semibold text-body text-truncate" style="max-width: 160px;" title="<?= e($log['user_name'] ?? 'Khách') ?>">
                                                <?= e($log['user_name'] ?? 'Khách / Hệ thống') ?>
                                            </div>
                                            <div class="mt-0.5">
                                                <?= $renderRoleBadge($log['user_role'] ?? null) ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- Phân hệ -->
                                <td>
                                    <span class="badge bg-light text-dark border px-2.5 py-1 rounded-pill fw-medium d-inline-flex align-items-center gap-1.5 shadow-xs">
                                        <span class="material-symbols-outlined fs-6 text-primary"><?= $modInfo['icon'] ?></span>
                                        <span><?= e($modInfo['label']) ?></span>
                                    </span>
                                </td>

                                <!-- Hành động -->
                                <td>
                                    <?= $renderActionBadge($log['action']) ?>
                                </td>

                                <!-- Nội dung hoạt động -->
                                <td>
                                    <div class="text-body fw-normal" style="max-width: 500px; line-height: 1.45;">
                                        <?= e($log['description']) ?>
                                    </div>
                                    <?php if (!empty($log['target_type'])): ?>
                                        <div class="text-muted small mt-1" style="font-size: 0.78rem;">
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">Đối tượng: <?= e($log['target_type']) ?><?= !empty($log['target_id']) ? " #{$log['target_id']}" : '' ?></span>
                                        </div>
                                    <?php endif; ?>
                                </td>

                                <!-- Thao tác -->
                                <td class="pe-4 text-end">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1 shadow-xs fw-semibold"
                                            onclick="viewLogDetail(<?= (int)$log['id'] ?>)">
                                        <span class="material-symbols-outlined fs-6">visibility</span>
                                        <span>Chi tiết</span>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Phân trang (Pagination) -->
        <?php if (($pagination['last_page'] ?? 1) > 1): ?>
            <div class="card-footer bg-body border-top py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div class="text-muted small">
                    Trang <?= $pagination['current_page'] ?> / <?= $pagination['last_page'] ?>
                </div>
                <nav>
                    <ul class="pagination pagination-sm mb-0">
                        <?php if ($pagination['current_page'] > 1): ?>
                            <li class="page-item">
                                <a class="page-link rounded-start-3" href="<?= url('admin/audit-logs?' . http_build_query(array_merge($filters, ['page' => $pagination['current_page'] - 1]))) ?>">
                                    <span class="material-symbols-outlined fs-6 align-middle">chevron_left</span>
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php for ($p = max(1, $pagination['current_page'] - 2); $p <= min($pagination['last_page'], $pagination['current_page'] + 2); $p++): ?>
                            <li class="page-item <?= $p === $pagination['current_page'] ? 'active' : '' ?>">
                                <a class="page-link" href="<?= url('admin/audit-logs?' . http_build_query(array_merge($filters, ['page' => $p]))) ?>">
                                    <?= $p ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($pagination['current_page'] < $pagination['last_page']): ?>
                            <li class="page-item">
                                <a class="page-link rounded-end-3" href="<?= url('admin/audit-logs?' . http_build_query(array_merge($filters, ['page' => $pagination['current_page'] + 1]))) ?>">
                                    <span class="material-symbols-outlined fs-6 align-middle">chevron_right</span>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Chi Tiết Thân Thiện (Dành cho Manager & Quản trị viên) -->
<div class="modal fade" id="logDetailModal" tabindex="-1" aria-labelledby="logDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom py-3 px-4 bg-body">
                <div class="d-flex align-items-center gap-2">
                    <div class="p-2 rounded-3 bg-primary-subtle text-primary d-flex">
                        <span class="material-symbols-outlined fs-4">manage_search</span>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="logDetailModalLabel">Chi tiết Hoạt động</h5>
                        <div class="small text-muted">Xem thông tin và so sánh thay đổi dữ liệu</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Đóng"></button>
            </div>
            
            <div class="modal-body p-4 bg-body" id="logDetailContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Đang tải dữ liệu...</span>
                    </div>
                    <div class="small text-muted mt-2">Đang tải thông tin chi tiết...</div>
                </div>
            </div>

            <div class="modal-footer border-top py-2 px-4 bg-body">
                <button type="button" class="btn btn-secondary rounded-3 px-4" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Xác nhận Dọn dẹp Nhật ký cũ (> 90 ngày) -->
<div class="modal fade" id="pruneLogsModal" tabindex="-1" aria-labelledby="pruneLogsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <form method="POST" action="<?= url('admin/audit-logs/prune') ?>">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4 bg-danger text-white rounded-top-4">
                    <h5 class="modal-title d-flex align-items-center gap-2 fw-bold" id="pruneLogsModalLabel">
                        <span class="material-symbols-outlined">auto_delete</span>
                        Dọn dẹp Nhật ký Cũ (> 90 ngày)
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <div class="p-3 bg-danger-subtle text-danger rounded-circle flex-shrink-0">
                            <span class="material-symbols-outlined fs-2">warning</span>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">Xác nhận dọn dẹp nhật ký kiểm toán</h6>
                            <p class="text-muted small mb-0">
                                Theo chính sách lưu trữ hệ thống (90 ngày), các bản ghi nhật ký hoạt động có thời gian tạo trước ngày <strong><?= date('d/m/Y', strtotime('-90 days')) ?></strong> sẽ được dọn dẹp để tối ưu hóa hiệu năng cơ sở dữ liệu.
                            </p>
                        </div>
                    </div>

                    <div class="alert alert-secondary border d-flex align-items-center justify-content-between p-3 rounded-3 mb-0">
                        <span class="small fw-semibold text-secondary">Số bản ghi cũ đang chờ dọn dẹp:</span>
                        <span class="fs-5 fw-bold text-danger"><?= number_format($oldLogsCount ?? 0) ?> bản ghi</span>
                    </div>

                    <p class="small text-muted mt-3 mb-0 fst-italic">
                        <i class="fa-solid fa-circle-info me-1"></i> Thao tác này KHÔNG tự động thực hiện ngầm và chỉ diễn ra khi Quản trị viên chủ động xác nhận. Dữ liệu sau khi xóa sẽ không thể phục hồi.
                    </p>
                </div>
                <div class="modal-footer border-top py-2 px-4 bg-light rounded-bottom-4">
                    <button type="button" class="btn btn-secondary rounded-3 px-3" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="submit" class="btn btn-danger rounded-3 px-4 fw-bold shadow-sm" <?= empty($oldLogsCount) ? 'disabled' : '' ?>>
                        <span class="material-symbols-outlined fs-6 align-middle me-1">delete_sweep</span>
                        Xác nhận Dọn dẹp
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Từ điển dịch tên trường dữ liệu sang tiếng Việt thân thiện
const fieldDictionary = {
    'full_name': 'Họ và tên',
    'email': 'Địa chỉ Email',
    'phone': 'Số điện thoại',
    'role': 'Vai trò người dùng',
    'status': 'Trạng thái hoạt động',
    'title': 'Tiêu đề',
    'name': 'Tên gọi',
    'code': 'Mã định danh',
    'price': 'Học phí (VNĐ)',
    'original_price': 'Học phí gốc (VNĐ)',
    'description': 'Mô tả tóm tắt',
    'content': 'Nội dung chi tiết',
    'reason': 'Lý do thực hiện',
    'reject_reason': 'Lý do từ chối',
    'is_active': 'Trạng thái kích hoạt',
    'is_public': 'Chế độ công khai',
    'is_internal': 'Tài liệu nội bộ',
    'teacher_id': 'Giảng viên phụ trách',
    'course_id': 'Khóa học',
    'class_id': 'Lớp học',
    'start_date': 'Ngày bắt đầu',
    'end_date': 'Ngày kết thúc',
    'duration_minutes': 'Thời gian làm bài (phút)',
    'pass_score': 'Điểm chuẩn đạt',
    'max_attempts': 'Số lần làm bài tối đa',
    'score': 'Điểm số',
    'avg_score': 'Điểm trung bình',
    'feedback': 'Nhận xét / Đánh giá',
    'comment': 'Ghi chú',
    'present': 'Số học viên có mặt',
    'absent': 'Số học viên vắng',
    'late': 'Số học viên đi trễ',
    'total': 'Tổng số',
    'address': 'Địa chỉ',
    'gender': 'Giới tính',
    'birthday': 'Ngày sinh',
    'avatar': 'Ảnh đại diện',
    'type': 'Phân loại',
    'discount': 'Mức giảm giá (%)',
    'paid_amount': 'Số tiền đã thanh toán (VNĐ)',
    'payment_method': 'Phương thức thanh toán',
    'student_id': 'Mã học viên',
    'task_count': 'Số lượng phần thi (Tasks)',
    'correct': 'Số câu trả lời đúng',
    'lesson_date': 'Ngày diễn ra buổi học',
    'video_url': 'Link video bài giảng',
    'preset': 'Bộ lọc thời gian',
    'not_recorded_count': 'Số lớp chưa điểm danh',
    'late_recorded_count': 'Số lớp điểm danh muộn',
    'target_id': 'Mã đối tượng',
    'target_type': 'Loại đối tượng',
    'user_id': 'Mã người dùng',
    'class_name': 'Tên lớp học',
    'course_name': 'Tên khóa học',
    'teacher_name': 'Tên giảng viên',
    'student_name': 'Tên học viên',
    'room': 'Phòng học',
    'schedule': 'Lịch học trong tuần',
    'max_students': 'Sĩ số tối đa',
    'enrolled_at': 'Thời gian ghi danh',
    'start_time': 'Giờ bắt đầu',
    'end_time': 'Giờ kết thúc'
};

// Từ điển dịch giá trị sang tiếng Việt
function formatFriendlyValue(val, key) {
    if (val === null || val === undefined || val === '') {
        return '<span class="text-muted fst-italic">(Để trống)</span>';
    }
    if (typeof val === 'boolean') {
        return val ? '<span class="badge bg-success-subtle text-success">Bật / Có</span>' : '<span class="badge bg-secondary-subtle text-secondary">Tắt / Không</span>';
    }
    if (typeof val === 'number') {
        if (key && (key.includes('price') || key.includes('amount'))) {
            return '<strong>' + new Intl.NumberFormat('vi-VN').format(val) + ' đ</strong>';
        }
        return val.toString();
    }
    if (typeof val === 'object') {
        return '<pre class="mb-0 small bg-light p-2 rounded">' + JSON.stringify(val, null, 2) + '</pre>';
    }

    const str = String(val);
    const valueMap = {
        'active': '<span class="badge bg-success-subtle text-success border border-success-subtle">Đang hoạt động / Mở</span>',
        'inactive': '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Đã khóa / Tạm dừng</span>',
        'locked': '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Đã khóa tài khoản</span>',
        'draft': '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Bản nháp</span>',
        'approved': '<span class="badge bg-success-subtle text-success border border-success-subtle">Đã phê duyệt</span>',
        'rejected': '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Đã từ chối</span>',
        'pending': '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Đang chờ duyệt</span>',
        'pending_approval': '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Đang chờ phê duyệt</span>',
        'in_progress': '<span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">Đang xử lý</span>',
        'completed': '<span class="badge bg-success-subtle text-success border border-success-subtle">Đã hoàn thành</span>',
        'present': '<span class="badge bg-success-subtle text-success border border-success-subtle">Có mặt</span>',
        'absent': '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Vắng mặt</span>',
        'late': '<span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Đi trễ</span>',
        'admin': 'Quản trị viên',
        'manager': 'Quản lý',
        'teacher': 'Giảng viên',
        'student': 'Học viên',
        'guest': 'Khách',
        'upcoming': 'Sắp diễn ra',
        'taught': 'Đã giảng dạy',
        'cancelled': 'Đã hủy'
    };

    return valueMap[str] || '<strong>' + escapeHtml(str) + '</strong>';
}

function escapeHtml(text) {
    if (!text) return '';
    return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
}

let modalShowingAll = false;
window.toggleModalDiffRows = function() {
    modalShowingAll = !modalShowingAll;
    const unchanged = document.querySelectorAll('.modal-diff-row.is-unchanged');
    const btn = document.getElementById('btnToggleModalDiff');
    unchanged.forEach(r => r.classList.toggle('d-none', !modalShowingAll));
    if (btn) {
        btn.textContent = modalShowingAll ? `Chỉ xem thay đổi (${window.modalChangedCount})` : `Xem tất cả thuộc tính (${window.modalAllKeysCount})`;
    }
};

function viewLogDetail(id) {
    const modalEl = document.getElementById('logDetailModal');
    const modal = new bootstrap.Modal(modalEl);
    const contentEl = document.getElementById('logDetailContent');
    
    contentEl.innerHTML = `
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status"></div>
            <div class="small text-muted mt-2">Đang tải chi tiết hoạt động...</div>
        </div>
    `;
    modal.show();
    modalShowingAll = false;

    fetch('<?= url("admin/audit-logs/detail/") ?>' + id)
        .then(res => res.json())
        .then(res => {
            if (!res.success) {
                contentEl.innerHTML = `<div class="alert alert-danger mb-0">${res.message || 'Không thể tải thông tin.'}</div>`;
                return;
            }

            const data = res.data;
            const oldData = data.old_data || {};
            const newData = data.new_data || {};

            // Bỏ qua các trường kỹ thuật không cần thiết
            const techIgnored = ['password', 'created_at', 'updated_at', 'deleted_at', 'remember_token', 'token', 'email_verified_at', 'enrolled_month'];
            const allKeys = Array.from(new Set([...Object.keys(oldData), ...Object.keys(newData)])).filter(k => !techIgnored.includes(k));

            let diffSection = '';

            if (allKeys.length > 0) {
                let diffRows = '';
                let changedCount = 0;
                allKeys.forEach(key => {
                    const label = fieldDictionary[key] || (key.startsWith('student_') ? `Học viên #${key.replace('student_', '')}` : key.replace(/_/g, ' '));
                    const oldValHtml = oldData[key] !== undefined ? formatFriendlyValue(oldData[key], key) : '<span class="text-muted fst-italic">(Chưa có dữ liệu)</span>';
                    const newValHtml = newData[key] !== undefined ? formatFriendlyValue(newData[key], key) : '<span class="text-muted fst-italic">(Đã xóa)</span>';
                    
                    const isChanged = JSON.stringify(oldData[key]) !== JSON.stringify(newData[key]);
                    if (isChanged) changedCount++;

                    diffRows += `
                        <tr class="modal-diff-row ${isChanged ? 'is-changed' : 'is-unchanged d-none'}">
                            <td class="fw-semibold text-body" style="width: 28%;">
                                <div class="d-flex align-items-center gap-1.5">
                                    <span class="material-symbols-outlined fs-6 text-primary">label</span>
                                    <span>${escapeHtml(label)}</span>
                                </div>
                            </td>
                            <td style="width: 36%;">
                                <div class="p-2.5 rounded-3 border" style="background-color: #FEF2F2; border-color: #FECACA !important;">
                                    <div class="extra-small text-danger fw-bold mb-1 d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6">remove_circle_outline</span>
                                        <span>Trước khi sửa:</span>
                                    </div>
                                    <div class="${isChanged ? 'text-decoration-line-through text-danger-emphasis' : 'text-muted'} small">${oldValHtml}</div>
                                </div>
                            </td>
                            <td style="width: 36%;">
                                <div class="p-2.5 rounded-3 border" style="background-color: #F0FDF4; border-color: #BBF7D0 !important;">
                                    <div class="extra-small text-success fw-bold mb-1 d-flex align-items-center gap-1">
                                        <span class="material-symbols-outlined fs-6">add_circle_outline</span>
                                        <span>Sau khi sửa:</span>
                                    </div>
                                    <div class="${isChanged ? 'fw-bold text-success-emphasis' : 'text-muted'} small">${newValHtml}</div>
                                </div>
                            </td>
                        </tr>
                    `;
                });

                window.modalAllKeysCount = allKeys.length;
                window.modalChangedCount = changedCount;

                diffSection = `
                    <div class="mt-4">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <h6 class="fw-bold mb-0 d-flex align-items-center gap-2 text-primary">
                                <span class="material-symbols-outlined fs-5">compare_arrows</span>
                                <span>Bảng so sánh thông tin thay đổi (Visual Diff)</span>
                            </h6>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">${changedCount} trường thay đổi</span>
                                ${allKeys.length > changedCount ? `
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 py-1 extra-small fw-bold" id="btnToggleModalDiff" onclick="toggleModalDiffRows()">
                                    Xem tất cả thuộc tính (${allKeys.length})
                                </button>` : ''}
                            </div>
                        </div>
                        <div class="table-responsive rounded-3 border">
                            <table class="table table-bordered align-middle mb-0">
                                <thead class="table-light small text-uppercase">
                                    <tr>
                                        <th>Thuộc tính</th>
                                        <th>Dữ liệu cũ (Trước khi sửa)</th>
                                        <th>Dữ liệu mới (Sau khi sửa)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${changedCount === 0 ? '<tr><td colspan="3" class="text-center py-3 text-muted">Không có trường dữ liệu nào bị thay đổi.</td></tr>' : ''}
                                    ${diffRows}
                                </tbody>
                            </table>
                        </div>
                    </div>
                `;
            }

            contentEl.innerHTML = `
                <!-- Thông tin tóm tắt thân thiện -->
                <div class="card border-0 bg-light rounded-3 p-3 mb-3">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Người thực hiện:</div>
                            <div class="fw-bold text-body fs-6 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-primary fs-5">account_circle</span>
                                <span>${escapeHtml(data.user_name)}</span>
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">${escapeHtml(data.user_role)}</span>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="text-muted small mb-1">Thời gian thực hiện:</div>
                            <div class="fw-bold text-body fs-6 d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined text-success fs-5">schedule</span>
                                <span>${data.created_at}</span>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-muted small mb-1">Mô tả hành động:</div>
                            <div class="p-2 rounded-2 bg-white border text-body fw-medium">
                                ${escapeHtml(data.description)}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bảng chi tiết thông tin cơ bản -->
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle small mb-0">
                        <tbody>
                            <tr>
                                <th class="table-light" style="width: 20%;">Phân hệ</th>
                                <td style="width: 30%;"><span class="badge bg-light text-dark border">${escapeHtml(data.module)}</span></td>
                                <th class="table-light" style="width: 20%;">Hành động</th>
                                <td style="width: 30%;"><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">${escapeHtml(data.action)}</span></td>
                            </tr>
                            <tr>
                                <th class="table-light">Đối tượng tác động</th>
                                <td colspan="3">${data.target_type ? `<strong>${escapeHtml(data.target_type)}</strong> ${data.target_id ? '#' + data.target_id : ''}` : '<span class="text-muted">Không áp dụng</span>'}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Bảng So Sánh Thay Đổi (Diff) -->
                ${diffSection}

                <!-- Tab phụ: Dữ liệu thô (JSON) dành cho kỹ thuật -->
                <div class="mt-4 pt-3 border-top">
                    <button class="btn btn-sm btn-link text-decoration-none text-muted p-0 d-flex align-items-center gap-1" type="button" data-bs-toggle="collapse" data-bs-target="#rawJsonCollapse" aria-expanded="false">
                        <span class="material-symbols-outlined fs-6">code</span>
                        <span>Xem chi tiết chuỗi kỹ thuật (Raw JSON)</span>
                        <span class="material-symbols-outlined fs-6">expand_more</span>
                    </button>
                    <div class="collapse mt-2" id="rawJsonCollapse">
                        <div class="p-3 bg-dark text-light rounded-3 font-monospace small" style="max-height: 200px; overflow-y: auto; white-space: pre-wrap; font-size: 0.75rem;">
                            ${JSON.stringify({
                                id: data.id,
                                user_name: data.user_name,
                                user_role: data.user_role,
                                module: data.module,
                                action: data.action,
                                description: data.description,
                                target_type: data.target_type,
                                target_id: data.target_id,
                                old_data: data.old_data,
                                new_data: data.new_data,
                                created_at: data.created_at
                            }, null, 2)}
                        </div>
                    </div>
                </div>
            `;
        })
        .catch(err => {
            contentEl.innerHTML = `<div class="alert alert-danger mb-0">Lỗi khi tải chi tiết: ${err.message}</div>`;
        });
}
</script>

<style>
.hover-elevate {
    transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
}
.hover-elevate:hover {
    transform: translateY(-2px);
    box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.08) !important;
}
.clickable-row {
    transition: background-color 0.15s ease;
}
.clickable-row:hover {
    background-color: rgba(var(--bs-primary-rgb), 0.03) !important;
}
</style>
