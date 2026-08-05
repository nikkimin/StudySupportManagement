<?php
/**
 * AdminController - Trang tổng quan quản trị
 */
class AdminController extends Controller
{
    private ReportModel $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);
        $this->reportModel = new ReportModel();
    }

    public function dashboard(): void
    {
        $overview = $this->reportModel->getOverviewStats();

        $this->view('admin/dashboard', [
            'title'       => 'Tổng quan | Admin',
            'currentUser' => $this->session->currentUser(),
            'stats'       => $overview,
        ], 'admin');
    }
}
