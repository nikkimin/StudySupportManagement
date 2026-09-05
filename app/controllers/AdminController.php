<?php
/** Admin command-centre controller. */
class AdminController extends Controller
{
    private ReportModel $reportModel;

    public function __construct()
    {
        parent::__construct();
        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_MANAGER) {
            $this->redirect('manager/dashboard');
        }
        $this->requireRole(ROLE_ADMIN);
        $this->reportModel = new ReportModel();
    }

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
            'ADMIN_DASHBOARD_VIEW',
            'Admin',
            'Truy cập Bảng điều khiển Quản trị Hệ thống',
            'Dashboard',
            null,
            null,
            ['preset' => $preset, 'start_date' => $startDate, 'end_date' => $endDate]
        );

        $approvalStats = ['total' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
        $myRequests = [];
        $pendingMyRequestsCount = 0;
        $rejectedMyRequestsCount = 0;
        $adminId = (int) ($currentUser['id'] ?? 0);

        if (class_exists('ChangeRequestModel')) {
            try {
                $crModel = new ChangeRequestModel();
                $approvalStats = $crModel->getStats();
                if ($adminId > 0) {
                    $myRequests = $crModel->getMyRequests($adminId, 20);
                    $pendingMyRequestsCount = $crModel->countPendingForAdmin($adminId);
                    $rejectedMyRequestsCount = $crModel->countRejectedForAdmin($adminId);
                }
            } catch (\Throwable $e) {}
        }

        $quizStats = ['total' => 0, 'active' => 0, 'hidden' => 0, 'questions' => 0];
        if (class_exists('QuizModel')) {
            try {
                $quizModel = new QuizModel();
                $allQuizzes = $quizModel->getAllWithDetails();
                $totalQ = count($allQuizzes);
                $activeQ = count(array_filter($allQuizzes, fn($q) => !empty($q['is_active'])));
                $quizStats = [
                    'total'     => $totalQ,
                    'active'    => $activeQ,
                    'hidden'    => $totalQ - $activeQ,
                    'questions' => (int)array_sum(array_map(fn($q) => (int)($q['question_count'] ?? 0), $allQuizzes)),
                    'skills'    => [
                        'listening' => count(array_filter($allQuizzes, fn($q) => ($q['skill_type'] ?? '') === 'listening')),
                        'reading'   => count(array_filter($allQuizzes, fn($q) => ($q['skill_type'] ?? '') === 'reading')),
                        'writing'   => count(array_filter($allQuizzes, fn($q) => ($q['skill_type'] ?? '') === 'writing')),
                    ]
                ];
            } catch (\Throwable $e) {}
        }

        $this->view('admin/dashboard', [
            'title'                   => 'Bảng Điều Khiển Quản Trị Hệ Thống',
            'currentUser'             => $currentUser,
            'overview'                => $this->reportModel->getOverviewStats($startDate, $endDate),
            'trend'                   => $this->reportModel->getEnrollmentTrend(6),
            'managerData'             => $this->reportModel->getManagerDashboardData($startDate, $endDate),
            'approvalStats'           => $approvalStats,
            'myRequests'              => $myRequests,
            'pendingMyRequestsCount'  => $pendingMyRequestsCount,
            'rejectedMyRequestsCount' => $rejectedMyRequestsCount,
            'quizStats'               => $quizStats,
            'filters'     => [

                'date_preset' => $preset,
                'start_date'  => $_GET['start_date'] ?? '',
                'end_date'    => $_GET['end_date'] ?? '',
            ]
        ], 'admin');
    }
}
