<?php

class ManagerApprovalController extends Controller
{
    private const PER_PAGE = 20;
    private ChangeRequestModel $changeRequestModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_MANAGER);
        $this->changeRequestModel = new ChangeRequestModel();
    }

    /**
     * Danh sách các yêu cầu thay đổi dữ liệu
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

        $this->view('manager/approvals/index', [
            'title'       => 'Phê duyệt Thay đổi Dữ liệu',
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
     * Chi tiết yêu cầu với bảng So sánh Toàn diện Trước & Sau (Diff View)
     */
    public function show(string $id): void
    {
        $request = $this->changeRequestModel->getDetail((int) $id);
        if (!$request) {
            $this->session->flash('error', 'Không tìm thấy yêu cầu thay đổi.');
            $this->redirect('manager/change-requests');
            return;
        }

        $fieldLabels = ChangeRequestModel::getFieldLabels($request['entity_type']);

        $this->view('manager/approvals/show', [
            'title'       => 'Chi tiết Yêu cầu #' . $request['id'] . ' - ' . $request['title'],
            'currentUser' => $this->session->currentUser(),
            'request'     => $request,
            'fieldLabels' => $fieldLabels,
        ], 'admin');
    }

    /**
     * Xử lý phê duyệt và thực thi thay đổi
     */
    public function approve(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('manager/change-requests/show/' . $id);
            return;
        }

        $currentUser = $this->session->currentUser();
        $note = trim($this->input('note', ''));

        $overrideAfter = null;
        if (isset($_POST['approved_score']) && is_numeric($_POST['approved_score'])) {
            $overrideAfter = ['score' => (float)$_POST['approved_score']];
        }

        $res = $this->changeRequestModel->executeApprovedAction(
            (int) $id,
            (int) ($currentUser['id'] ?? 0),
            $currentUser['full_name'] ?? 'Manager',
            $note ?: null,
            $overrideAfter
        );

        if ($this->isAjaxRequest()) {
            $this->json($res);
            return;
        }

        if ($res['success']) {
            $this->session->flash('success', $res['message']);
        } else {
            $this->session->flash('error', $res['message']);
        }

        $this->redirect('manager/change-requests/show/' . $id);
    }

    /**
     * Xử lý từ chối yêu cầu kèm lý do
     */
    public function reject(string $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('manager/change-requests/show/' . $id);
            return;
        }

        $currentUser = $this->session->currentUser();
        $reason = trim($this->input('reason', ''));

        if ($reason === '') {
            $msg = 'Vui lòng cung cấp lý do từ chối để Admin nắm bắt thông tin.';
            if ($this->isAjaxRequest()) {
                $this->json(['success' => false, 'message' => $msg], 422);
                return;
            }
            $this->session->flash('error', $msg);
            $this->redirect('manager/change-requests/show/' . $id);
            return;
        }

        $res = $this->changeRequestModel->rejectRequest(
            (int) $id,
            (int) ($currentUser['id'] ?? 0),
            $currentUser['full_name'] ?? 'Manager',
            $reason
        );

        if ($this->isAjaxRequest()) {
            $this->json($res);
            return;
        }

        if ($res['success']) {
            $this->session->flash('success', $res['message']);
        } else {
            $this->session->flash('error', $res['message']);
        }

        $this->redirect('manager/change-requests/show/' . $id);
    }

    /**
     * API trả về số lượng yêu cầu pending
     */
    public function countPending(): void
    {
        $count = $this->changeRequestModel->countPending();
        $this->json(['success' => true, 'count' => $count]);
    }
}
