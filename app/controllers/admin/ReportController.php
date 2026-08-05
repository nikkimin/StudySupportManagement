<?php
class ReportController extends Controller
{
    private ReportModel $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);
        $this->reportModel = new ReportModel();
    }

    public function index(): void
    {
        $report = $this->reportModel->getDetailedReportStats();

        $this->view('admin/reports/index', [
            'title'           => 'Thống kê báo cáo',
            'currentUser'     => $this->session->currentUser(),
            'report'          => $report,
            'enrollmentTrend' => json_encode($report['enrollment_trend_6']),
            'enrollmentTrend12' => json_encode($report['enrollment_trend_12']),
        ], 'admin');
    }

    public function revenue(): void { }
    public function students(): void { }
}
