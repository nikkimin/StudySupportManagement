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
        $dateFilter = DateFilterHelper::parse($_GET);
        $startDate  = $dateFilter['start_date'];
        $endDate    = $dateFilter['end_date'];
        $preset     = $dateFilter['preset'];

        $currentUser = $this->session->currentUser();

        audit_log(
            'MANAGER_DASHBOARD_VIEW',
            'Manager',
            'Truy cập Trung tâm Điều hành & Quản lý Học vụ',
            'Dashboard',
            null,
            null,
            ['preset' => $preset, 'start_date' => $startDate, 'end_date' => $endDate, 'label' => $dateFilter['label']]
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

        $allGradeDist = [
            1  => $this->reportModel->getGradeDistributionByRange(1),
            3  => $this->reportModel->getGradeDistributionByRange(3),
            6  => $this->reportModel->getGradeDistributionByRange(6),
            12 => $this->reportModel->getGradeDistributionByRange(12),
        ];

        $this->view('manager/dashboard', [
            'title'         => 'Tổng quan',
            'currentUser'   => $currentUser,
            'overview'      => $this->reportModel->getOverviewStats($startDate, $endDate),
            'trend'         => $allTrends[$chartRange],
            'allTrends'     => $allTrends,
            'allGradeDist'  => $allGradeDist,
            'chartRange'    => $chartRange,
            'managerData'   => $this->reportModel->getManagerDashboardData($startDate, $endDate),
            'assessments'   => $this->reportModel->getAssessmentReportAnalytics($startDate, $endDate),
            'approvalStats' => $approvalStats,
            'parsedFilter'  => $dateFilter,
            'filters'     => [
                'date_preset'   => $preset,
                'start_date'    => $dateFilter['raw_start'],
                'end_date'      => $dateFilter['raw_end'],
                'specific_date' => $dateFilter['specific_date'],
            ],
        ], 'admin');
    }
}
