<?php
/**
 * ManagerController - Trung tâm Điều hành & Quản lý Học vụ dành cho Giám đốc / Manager (ROLE_MANAGER).
 */
class ManagerController extends Controller
{
    private ReportModel $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_MANAGER);
        $this->reportModel = new ReportModel();
    }

    /**
     * Executive Command & Control Dashboard for Manager.
     */
    public function dashboard(): void
    {
        $preset = $_GET['date_preset'] ?? '';
        $startDate = null;
        $endDate = null;

        if ($preset === 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($preset === 'week') {
            $startDate = date('Y-m-d 00:00:00', strtotime('monday this week'));
            $endDate = date('Y-m-d 23:59:59', strtotime('sunday this week'));
        } elseif ($preset === 'month') {
            $startDate = date('Y-m-01 00:00:00');
            $endDate = date('Y-m-t 23:59:59');
        } elseif ($preset === 'custom') {
            $startInput = $_GET['start_date'] ?? '';
            $endInput = $_GET['end_date'] ?? '';
            if ($startInput && $endInput) {
                $startDate = date('Y-m-d 00:00:00', strtotime($startInput));
                $endDate = date('Y-m-d 23:59:59', strtotime($endInput));
            }
        }

        $currentUser = $this->session->currentUser();

        audit_log(
            'MANAGER_DASHBOARD_VIEW',
            'Manager',
            'Truy cập Trung tâm Điều hành & Quản lý Học vụ',
            'Dashboard',
            null,
            null,
            ['preset' => $preset, 'start_date' => $startDate, 'end_date' => $endDate]
        );

        $approvalStats = ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
        if (class_exists('ChangeRequestModel')) {
            try {
                $approvalStats = (new ChangeRequestModel())->getStats();
            } catch (\Throwable $e) {}
        }

        $chartRange = (int)($_GET['chart_range'] ?? 6);
        if (!in_array($chartRange, [1, 3, 6, 12], true)) {
            $chartRange = 6;
        }

        $allTrends = [
            1  => $this->reportModel->getEnrollmentTrend(1),
            3  => $this->reportModel->getEnrollmentTrend(3),
            6  => $this->reportModel->getEnrollmentTrend(6),
            12 => $this->reportModel->getEnrollmentTrend(12),
        ];

        $this->view('manager/dashboard', [
            'title'         => 'Tổng quan',
            'currentUser'   => $currentUser,
            'overview'      => $this->reportModel->getOverviewStats($startDate, $endDate),
            'trend'         => $allTrends[$chartRange],
            'allTrends'     => $allTrends,
            'chartRange'    => $chartRange,
            'managerData'   => $this->reportModel->getManagerDashboardData($startDate, $endDate),
            'assessments'   => $this->reportModel->getAssessmentReportAnalytics($startDate, $endDate),
            'approvalStats' => $approvalStats,
            'filters'     => [
                'date_preset' => $preset,
                'start_date'  => $_GET['start_date'] ?? '',
                'end_date'    => $_GET['end_date'] ?? '',
            ],
        ], 'admin');
    }
}
