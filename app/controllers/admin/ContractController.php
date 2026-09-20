<?php
class ContractController extends Controller
{
    private const PER_PAGE = 20;
    private ContractModel $contractModel;
    private UserModel $userModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->contractModel = new ContractModel();
        $this->userModel = new UserModel();
    }

    public function index(): void
    {
        $keyword = trim($_GET['search'] ?? '');
        $type = trim($_GET['type'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));

        $contracts = $this->contractModel->getAllWithUser($keyword, $type, $status, $page, self::PER_PAGE);
        $total = $this->contractModel->countAllWithUser($keyword, $type, $status);

        $this->view('admin/contracts/index', [
            'title' => 'Quản lý Hợp đồng',
            'currentUser' => $this->session->currentUser(),
            'contracts' => $contracts,
            'search' => $keyword,
            'type' => $type,
            'status' => $status,
            'page' => $page,
            'total' => $total,
            'totalPages' => (int)ceil($total / self::PER_PAGE),
            'pendingContractCount' => (class_exists('ChangeRequestModel') ? (new ChangeRequestModel())->countPending('contract') : 0),
        ], 'admin');
    }

    public function create(): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $users = $this->userModel->all('full_name', 'ASC');
        
        $this->view('admin/contracts/create', [
            'title' => 'Tạo mới Hợp đồng',
            'currentUser' => $this->session->currentUser(),
            'users' => $users,
            'errors' => $_SESSION['_errors'] ?? [],
            'old' => $_SESSION['_old_input'] ?? []
        ], 'admin');
        unset($_SESSION['_errors'], $_SESSION['_old_input']);
    }

    public function store(): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/contracts/create');
            return;
        }
        $content = $_POST['content'] ?? [];
        $contentJson = is_array($content) ? json_encode($content, JSON_UNESCAPED_UNICODE) : trim((string)$content);

        $data = [
            'user_id' => (int)$this->input('user_id'),
            'note' => trim($this->input('note', '')),
            'type' => trim($this->input('type', 'service')),
            'status' => trim($this->input('status', 'draft')),
            'content' => $contentJson,
            'created_at' => date('Y-m-d H:i:s')
        ];

        $errors = [];
        if (!$data['user_id']) $errors['user_id'] = 'Vui lòng chọn người dùng.';
        if (!in_array($data['type'], ['application', 'service', 'labor'])) {
            $errors['type'] = 'Loại hợp đồng không hợp lệ.';
        }

        if (!empty($errors)) {
            $_SESSION['_errors'] = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/contracts/create');
            return;
        }

        $currentUser = $this->session->currentUser();
        $targetUser = $this->userModel->find((int)$data['user_id']);
        $userName = $targetUser['full_name'] ?? ("User #" . $data['user_id']);

        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $changeModel = new ChangeRequestModel();
            $title = "Thêm hợp đồng mới cho {$userName} (Loại: {$data['type']})";
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_CONTRACT,
                ChangeRequestModel::ACTION_CREATE,
                null,
                $title,
                null,
                $data,
                ['user_name' => $userName],
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu tạo hợp đồng mới đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/contracts');
            return;
        }

        $newId = $this->contractModel->create($data);

        audit_log(
            'CONTRACT_CREATE',
            'Contract',
            "Tạo hợp đồng mới cho: " . $userName . " - Loại: {$data['type']}",
            'Contract',
            (string)$newId,
            null,
            $data
        );

        $this->session->flash('success', 'Tạo hợp đồng thành công.');
        $this->redirect('admin/contracts');
    }

    public function edit(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $contract = $this->contractModel->find((int)$id);
        if (!$contract) {
            $this->session->flash('error', 'Không tìm thấy hợp đồng.');
            $this->redirect('admin/contracts');
            return;
        }

        $users = $this->userModel->all('full_name', 'ASC');

        $this->view('admin/contracts/edit', [
            'title' => 'Chỉnh sửa Hợp đồng',
            'currentUser' => $this->session->currentUser(),
            'contract' => $contract,
            'users' => $users,
            'errors' => $_SESSION['_errors'] ?? [],
            'old' => $_SESSION['_old_input'] ?? $contract
        ], 'admin');
        unset($_SESSION['_errors'], $_SESSION['_old_input']);
    }

    public function update(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/contracts/edit/' . $id);
            return;
        }
        $contract = $this->contractModel->find((int)$id);
        if (!$contract) {
            $this->session->flash('error', 'Không tìm thấy hợp đồng.');
            $this->redirect('admin/contracts');
            return;
        }

        $content = $_POST['content'] ?? [];
        $contentJson = is_array($content) ? json_encode($content, JSON_UNESCAPED_UNICODE) : trim((string)$content);

        $data = [
            'user_id' => (int)$this->input('user_id'),
            'note' => trim($this->input('note', '')),
            'type' => trim($this->input('type', 'service')),
            'status' => trim($this->input('status', 'draft')),
            'content' => $contentJson,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $errors = [];
        if (!$data['user_id']) $errors['user_id'] = 'Vui lòng chọn người dùng.';

        if (!empty($errors)) {
            $_SESSION['_errors'] = $errors;
            $_SESSION['_old_input'] = $data;
            $this->redirect('admin/contracts/edit/' . $id);
            return;
        }

        $currentUser = $this->session->currentUser();
        $targetUser = $this->userModel->find((int)$data['user_id']);
        $userName = $targetUser['full_name'] ?? ("User #" . $data['user_id']);

        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $changeModel = new ChangeRequestModel();
            $title = "Cập nhật hợp đồng #{$id} của {$userName}";
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_CONTRACT,
                ChangeRequestModel::ACTION_UPDATE,
                (int)$id,
                $title,
                $contract,
                $data,
                ['user_name' => $userName],
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu cập nhật hợp đồng đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/contracts');
            return;
        }

        $diff = AuditLogger::diff($contract, $data);

        $this->contractModel->update((int)$id, $data);

        audit_log(
            'CONTRACT_UPDATE',
            'Contract',
            "Cập nhật hợp đồng #" . $id . " của: " . $userName . " (Trạng thái: {$data['status']})",
            'Contract',
            (string)$id,
            $diff['old'],
            $diff['new']
        );

        $this->session->flash('success', 'Cập nhật hợp đồng thành công.');
        $this->redirect('admin/contracts');
    }

    public function destroy(string $id): void
    {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/contracts');
            return;
        }
        $contract = $this->contractModel->find((int)$id);
        if (!$contract) {
            $this->session->flash('error', 'Không tìm thấy hợp đồng.');
            $this->redirect('admin/contracts');
            return;
        }

        $currentUser = $this->session->currentUser();
        $targetUser = $this->userModel->find((int)$contract['user_id']);
        $userName = $targetUser['full_name'] ?? ("User #" . $contract['user_id']);

        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $changeModel = new ChangeRequestModel();
            $title = "Xóa hợp đồng #{$id} của {$userName}";
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_CONTRACT,
                ChangeRequestModel::ACTION_DELETE,
                (int)$id,
                $title,
                $contract,
                null,
                ['user_name' => $userName],
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->session->flash('success', 'Yêu cầu xóa hợp đồng đã được gửi và đang chờ Manager phê duyệt.');
            $this->redirect('admin/contracts');
            return;
        }

        audit_log(
            'CONTRACT_DELETE',
            'Contract',
            "Xóa hợp đồng #" . $id . ($contract ? " (User ID: {$contract['user_id']})" : ""),
            'Contract',
            (string)$id,
            $contract ?: null,
            null
        );

        $this->contractModel->delete((int)$id);
        $this->session->flash('success', 'Đã xóa hợp đồng.');
        $this->redirect('admin/contracts');
    }

    public function show(string $id): void
    {
        $contract = $this->contractModel->find((int)$id);
        if (!$contract) {
            die('Không tìm thấy hợp đồng.');
        }
        
        $user = $this->userModel->find($contract['user_id']);
        
        // Render view based on contract type
        $this->view('admin/contracts/show', [
            'title' => 'Xem hợp đồng',
            'contract' => $contract,
            'user' => $user
        ], 'blank'); // Use a blank layout for viewing
    }
}
