<?php
class ReportController extends Controller
{
    private ReportModel $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->reportModel = new ReportModel();
    }

    public function index(): void
    {
        $this->view('admin/reports/index', [
            'title' => 'Thống kê báo cáo',
            'currentUser' => $this->session->currentUser(),
            'report' => $this->reportModel->getDetailedReportStats(),
        ], 'admin');
    }

    public function revenue(): void {}
    public function students(): void {}
}
