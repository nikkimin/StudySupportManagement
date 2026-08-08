<?php 
// Xác định layout dựa trên role
$role = $_SESSION['user_role'] ?? '';
if ($role === 'teacher') {
    $layout = 'layouts/teacher.php';
} else {
    $layout = 'layouts/student.php';
}
ob_start();
?>
<div class="container-fluid p-4">
    <div class="d-flex align-items-center mb-4">
        <a href="<?= url() ?>" class="btn btn-icon btn-light rounded-circle me-3" title="Quay lại">
            <span class="material-symbols-outlined">arrow_back</span>
        </a>
        <h4 class="mb-0">Chi tiết yêu cầu hỗ trợ</h4>
    </div>

    <div class="card border-0 shadow-sm" style="max-width: 800px;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <h5 class="card-title fw-bold text-primary mb-0"><?= e($request['title']) ?></h5>
                <span class="badge rounded-pill <?= $request['status'] === 'completed' ? 'bg-success' : 'bg-warning text-dark' ?>">
                    <?= $request['status'] === 'completed' ? 'Đã hoàn thành' : 'Đang xử lý' ?>
                </span>
            </div>
            <p class="text-muted small mb-4">
                <span class="material-symbols-outlined align-middle fs-6 me-1">schedule</span>
                Gửi lúc: <?= date('H:i d/m/Y', strtotime($request['created_at'])) ?>
            </p>
            
            <div class="p-3 bg-light rounded" style="white-space: pre-wrap; font-size: 0.95rem;">
<?= e($request['content']) ?>
            </div>
        </div>
    </div>
</div>
<?php 
$content = ob_get_clean();
require_once "app/views/{$layout}";
?>
