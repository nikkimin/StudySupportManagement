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
        $dateFilter = DateFilterHelper::parse($_GET);
        $startDate  = $dateFilter['start_date'];
        $endDate    = $dateFilter['end_date'];
        $preset     = $dateFilter['preset'];

        $currentUser = $this->session->currentUser();

        audit_log(
            'ADMIN_DASHBOARD_VIEW',
            'Admin',
            'Truy cập Bảng điều khiển Quản trị Hệ thống',
            'Dashboard',
            null,
            null,
            ['preset' => $preset, 'start_date' => $startDate, 'end_date' => $endDate, 'label' => $dateFilter['label']]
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

        $this->view('admin/dashboard', [
            'title'                   => 'Bảng Điều Khiển Quản Trị Hệ Thống',
            'currentUser'             => $currentUser,
            'overview'                => $this->reportModel->getOverviewStats($startDate, $endDate),
            'trend'                   => $allTrends[$chartRange],
            'allTrends'               => $allTrends,
            'allGradeDist'            => $allGradeDist,
            'chartRange'              => $chartRange,
            'managerData'             => $this->reportModel->getManagerDashboardData($startDate, $endDate),
            'approvalStats'           => $approvalStats,
            'myRequests'              => $myRequests,
            'pendingMyRequestsCount'  => $pendingMyRequestsCount,
            'rejectedMyRequestsCount' => $rejectedMyRequestsCount,
            'quizStats'               => $quizStats,
            'parsedFilter'            => $dateFilter,
            'filters'     => [
                'date_preset' => $preset,
                'start_date'  => $dateFilter['raw_start'],
                'end_date'    => $dateFilter['raw_end'],
                'specific_date' => $dateFilter['specific_date'],
            ]
        ], 'admin');
    }
}
