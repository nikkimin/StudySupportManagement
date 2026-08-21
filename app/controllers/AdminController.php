<?php
/** Admin command-centre controller. */
class AdminController extends Controller
{
    private ReportModel $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->reportModel = new ReportModel();
    }

    public function dashboard(): void
    {
        $this->view('admin/dashboard', [
            'title' => 'Tổng quan | Admin',
            'currentUser' => $this->session->currentUser(),
            'overview' => $this->reportModel->getOverviewStats(),
        ], 'admin');
    }
}
