<?php

class ApprovalController extends Controller
{
    private const PER_PAGE = 20;
    private ChangeRequestModel $changeRequestModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->changeRequestModel = new ChangeRequestModel();
    }

    /**
     * Danh sách các yêu cầu thay đổi (phía Admin theo dõi)
     */
    public function index(): void
    {
        $status     = trim($_GET['status'] ?? '');
        $entityType = trim($_GET['entity_type'] ?? '');
        $actionType = trim($_GET['action_type'] ?? '');
        $keyword    = trim($_GET['search'] ?? '');
        $page       = max(1, (int)($_GET['page'] ?? 1));

        $filters = [
            'status'      => $status,
            'entity_type' => $entityType,
            'action_type' => $actionType,
            'keyword'     => $keyword,
        ];

        $requests   = $this->changeRequestModel->getFilteredRequests($filters, $page, self::PER_PAGE);
        $total      = $this->changeRequestModel->countFilteredRequests($filters);
        $stats      = $this->changeRequestModel->getStats();
        $totalPages = (int) ceil($total / self::PER_PAGE);

        $this->view('admin/approvals/index', [
            'title'       => 'Danh sách Yêu cầu Thay đổi Dữ liệu',
            'currentUser' => $this->session->currentUser(),
            'requests'    => $requests,
            'total'       => $total,
            'page'        => $page,
            'totalPages'  => $totalPages,
            'stats'       => $stats,
            'filters'     => $filters,
        ], 'admin');
    }

    /**
     * Chi tiết yêu cầu phía Admin
     */
    public function show(string $id): void
    {
        $request = $this->changeRequestModel->getDetail((int) $id);
        if (!$request) {
            $this->session->flash('error', 'Không tìm thấy yêu cầu thay đổi.');
            $this->redirect('admin/change-requests');
            return;
        }

        $fieldLabels = ChangeRequestModel::getFieldLabels($request['entity_type']);

        $this->view('admin/approvals/show', [
            'title'       => 'Chi tiết Yêu cầu #' . $request['id'] . ' - ' . $request['title'],
            'currentUser' => $this->session->currentUser(),
            'request'     => $request,
            'fieldLabels' => $fieldLabels,
        ], 'admin');
    }
}
