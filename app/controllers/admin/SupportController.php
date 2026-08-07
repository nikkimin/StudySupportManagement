<?php

class SupportController extends Controller
{
    private SupportRequestModel $supportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole('admin');
        $this->supportModel = new SupportRequestModel();
    }

    public function index(): void
    {
        $requests = $this->supportModel->getAllWithUser();
        
        $this->view('admin/support/index', [
            'title' => 'Quản lý yêu cầu hỗ trợ',
            'requests' => $requests
        ], 'admin');
    }

    public function complete(): void
    {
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
}
