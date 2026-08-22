<?php

class SupportController extends Controller
{
    private SupportRequestModel $supportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole('admin', 'manager');
        $this->supportModel = new SupportRequestModel();
    }

    public function index(): void
    {
        $sort = strtolower(trim($_GET['sort'] ?? 'desc'));
        $requests = $this->supportModel->getAllWithUser($sort);
        
        $this->view('admin/support/index', [
            'title'    => 'Quản lý yêu cầu hỗ trợ',
            'requests' => $requests,
            'sort'     => $sort,
        ], 'admin');
    }

    public function complete(): void
    {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->json(['success' => false, 'message' => 'ID không hợp lệ']);
            return;
        }

        $this->supportModel->markCompleted($id);
        
        $this->json([
            'success' => true,
            'message' => 'Đã đánh dấu hoàn thành'
        ]);
    }

    public function delete(): void
    {
        $this->requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json(['success' => false, 'message' => 'Invalid method'], 405);
            return;
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id <= 0) {
            $this->json(['success' => false, 'message' => 'ID không hợp lệ']);
            return;
        }

        $this->supportModel->deleteRequest($id);
        
        $this->json([
            'success' => true,
            'message' => 'Đã xóa yêu cầu hỗ trợ'
        ]);
    }
}
