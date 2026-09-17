<?php
/**
 * AuditLogController — Phân hệ Quản lý & Thống kê Nhật ký hệ thống (System Activity Logs)
 */
class AuditLogController extends Controller
{
    private AuditLogModel $auditLogModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->auditLogModel = new AuditLogModel();
    }

    /**
     * Màn hình danh sách & tra cứu nhật ký hệ thống
     */
    public function index(): void
    {
        $page       = max(1, (int) ($_GET['page'] ?? 1));
        $fromDate   = trim($_GET['from_date'] ?? '');
        $toDate     = trim($_GET['to_date'] ?? '');
        $role       = trim($_GET['role'] ?? '');
        $module     = trim($_GET['module'] ?? '');
        $action     = trim($_GET['action'] ?? '');
        $search      = trim($_GET['search'] ?? '');
        $datePreset  = trim($_GET['date_preset'] ?? '');
        $quickFilter = trim($_GET['quick_filter'] ?? '');

        // Xử lý preset ngày
        if ($datePreset === 'today') {
            $fromDate = date('Y-m-d');
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === '7days') {
            $fromDate = date('Y-m-d', strtotime('-7 days'));
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === '30days') {
            $fromDate = date('Y-m-d', strtotime('-30 days'));
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === 'this_month') {
            $fromDate = date('Y-m-01');
            $toDate   = date('Y-m-t');
        }

        $filters = [
            'from_date'    => $fromDate,
            'to_date'      => $toDate,
            'role'         => $role,
            'module'       => $module,
            'action'       => $action,
            'search'       => $search,
            'date_preset'  => $datePreset,
            'quick_filter' => $quickFilter,
        ];

        $pagination  = $this->auditLogModel->paginate($filters, $page, 20);
        $stats       = $this->auditLogModel->getStats();
        $modules     = $this->auditLogModel->getDistinctModules();
        $actions     = $this->auditLogModel->getDistinctActions();
        $roles       = $this->auditLogModel->getDistinctRoles();
        $oldLogsCount = $this->auditLogModel->countOldLogs(90);

        $this->view('admin/audit_logs/index', [
            'title'        => 'Nhật ký hệ thống',
            'currentUser'  => $this->session->currentUser(),
            'logs'         => $pagination['data'],
            'pagination'   => $pagination,
            'stats'        => $stats,
            'modules'      => $modules,
            'actions'      => $actions,
            'roles'        => $roles,
            'filters'      => $filters,
            'oldLogsCount' => $oldLogsCount,
        ], 'admin');
    }

    /**
     * API xem chi tiết một bản ghi log (kèm Diff old & new thân thiện)
     */
    public function detail(string $id): void
    {
        $log = $this->auditLogModel->find((int) $id);
        if (!$log) {
            $this->json(['success' => false, 'message' => 'Không tìm thấy bản ghi nhật ký.'], 404);
            return;
        }

        $oldData = $log['old_data'] ? json_decode($log['old_data'], true) : null;
        $newData = $log['new_data'] ? json_decode($log['new_data'], true) : null;

        $targetType = strtolower(trim((string)($log['target_type'] ?? '')));
        $module     = strtolower(trim((string)($log['module'] ?? '')));
        $actionRaw  = strtoupper(trim((string)($log['action'] ?? '')));

        // Map sang entityType tương thích
        $entityType = 'course';
        if (str_contains($targetType, 'course') || str_contains($module, 'course')) {
            $entityType = 'course';
        } elseif (str_contains($targetType, 'class') || str_contains($module, 'class')) {
            $entityType = 'class';
        } elseif (str_contains($targetType, 'contract') || str_contains($module, 'contract')) {
            $entityType = 'contract';
        } elseif (str_contains($targetType, 'enrollment') || str_contains($module, 'enrollment')) {
            $entityType = 'enrollment';
        } elseif (str_contains($targetType, 'assessment') || str_contains($module, 'assessment')) {
            $entityType = 'assessment';
        } elseif (str_contains($targetType, 'appeal') || str_contains($actionRaw, 'APPEAL')) {
            $entityType = 'grade_appeal';
        } elseif (str_contains($targetType, 'user') || str_contains($module, 'user') || str_contains($module, 'student') || str_contains($module, 'teacher')) {
            $entityType = 'user';
        } else {
            $entityType = $targetType ?: ($module ?: 'general');
        }

        // Map sang actionType tương thích
        $actionType = 'update';
        if (str_ends_with($actionRaw, '_CREATE') || str_starts_with($actionRaw, 'CREATE_')) {
            $actionType = 'create';
        } elseif (str_ends_with($actionRaw, '_DELETE') || str_starts_with($actionRaw, 'DELETE_')) {
            $actionType = 'delete';
        } elseif (str_contains($actionRaw, 'ADD_STUDENT')) {
            $actionType = 'add_student';
        } elseif (str_contains($actionRaw, 'REMOVE_STUDENT')) {
            $actionType = 'remove_student';
        }

        $diffSummary = [];
        if (!empty($oldData) || !empty($newData)) {
            require_once __DIR__ . '/../../models/ChangeRequestModel.php';
            $diffSummary = ChangeRequestModel::getHumanReadableDiffSummary(
                $oldData ?: [],
                $newData ?: [],
                $actionType,
                $entityType
            );
        }

        $this->json([
            'success' => true,
            'data'    => [
                'id'           => $log['id'],
                'user_id'      => $log['user_id'],
                'user_name'    => $log['user_name'] ?? 'Khách / Hệ thống',
                'user_role'    => $log['user_role'] ?? 'guest',
                'action'       => $log['action'],
                'module'       => $log['module'],
                'description'  => $log['description'],
                'target_type'  => $log['target_type'],
                'target_id'    => $log['target_id'],
                'old_data'     => $oldData,
                'new_data'     => $newData,
                'diff_summary' => $diffSummary,
                'ip_address'   => $log['ip_address'],
                'user_agent'   => $log['user_agent'],
                'device'       => $log['device'] ?? 'Máy tính bàn (Desktop)',
                'created_at'   => formatDateTime($log['created_at']),
                'raw_created'  => $log['created_at'],
            ]
        ]);
    }

    /**
     * Xuất dữ liệu nhật ký hệ thống lọc được ra file CSV (UTF-8 BOM)
     */
    public function export(): void
    {
        $fromDate   = trim($_GET['from_date'] ?? '');
        $toDate     = trim($_GET['to_date'] ?? '');
        $role       = trim($_GET['role'] ?? '');
        $module     = trim($_GET['module'] ?? '');
        $action     = trim($_GET['action'] ?? '');
        $search     = trim($_GET['search'] ?? '');
        $datePreset = trim($_GET['date_preset'] ?? '');

        if ($datePreset === 'today') {
            $fromDate = date('Y-m-d');
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === '7days') {
            $fromDate = date('Y-m-d', strtotime('-7 days'));
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === '30days') {
            $fromDate = date('Y-m-d', strtotime('-30 days'));
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === 'this_month') {
            $fromDate = date('Y-m-01');
            $toDate   = date('Y-m-t');
        }

        $filters = [
            'from_date' => $fromDate,
            'to_date'   => $toDate,
            'role'      => $role,
            'module'    => $module,
            'action'    => $action,
            'search'    => $search,
        ];

        $rows = $this->auditLogModel->exportRows($filters);

        $filename = 'nhat_ky_he_thong_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // Ghi UTF-8 BOM để Excel hiển thị đúng tiếng Việt
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        // Header CSV tiếng Việt thân thiện
        fputcsv($out, [
            'Mã bản ghi (ID)',
            'Thời gian thực hiện',
            'Người thực hiện',
            'Vai trò',
            'Phân hệ',
            'Mã hành động',
            'Mô tả chi tiết hoạt động',
            'Loại đối tượng',
            'Mã đối tượng'
        ]);

        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'],
                $r['created_at'],
                $r['user_name'] ?? 'Khách / Hệ thống',
                $r['user_role'] ?? 'guest',
                $r['module'],
                $r['action'],
                $r['description'],
                $r['target_type'] ?? '',
                $r['target_id'] ?? ''
            ]);
        }

        fclose($out);
        exit;
    }

    /**
     * Dọn dẹp nhật ký cũ hơn 90 ngày (Chỉ Admin chủ động kích hoạt)
     */
    public function prune(): void
    {
        $this->requireRole(ROLE_ADMIN);

        if (!$this->verifyCsrf()) {
            $this->session->setFlash('error', 'Yêu cầu bảo mật không hợp lệ (CSRF). Vui lòng thử lại.');
            $this->redirect('admin/audit-logs');
            return;
        }

        $days = 90;
        $deletedCount = $this->auditLogModel->pruneOldLogs($days);

        if ($deletedCount > 0) {
            $this->session->setFlash('success', "Đã dọn dẹp thành công {$deletedCount} bản ghi nhật ký cũ hơn {$days} ngày.");
        } else {
            $this->session->setFlash('info', "Không có bản ghi nhật ký nào cũ hơn {$days} ngày để dọn dẹp.");
        }

        $this->redirect('admin/audit-logs');
    }
}
