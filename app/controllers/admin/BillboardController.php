<?php
/**
 * Admin\BillboardController - Quản lý ảnh billboard từ admin
 */
class BillboardController extends Controller
{
    private BillboardModel $billboardModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);
        $this->billboardModel = new BillboardModel();
    }

    // ── Danh sách ────────────────────────────────────────────────
    public function index(): void
    {
        $leftBillboards = $this->billboardModel->getByPosition('left');
        $rightBillboards = $this->billboardModel->getByPosition('right');

        $this->view('admin/billboards/index', [
            'title'           => 'Quản lý Billboard',
            'currentUser'     => $this->session->currentUser(),
            'leftBillboards'  => $leftBillboards,
            'rightBillboards' => $rightBillboards
        ], 'admin');
    }

    // ── Tạo mới ──────────────────────────────────────────────────
    public function create(): void
    {
        $this->view('admin/billboards/create', [
            'title'       => 'Thêm Billboard',
            'currentUser' => $this->session->currentUser(),
            'old'         => $_SESSION['_old_input'] ?? [],
            'errors'      => $_SESSION['_errors'] ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        $title      = trim($this->input('title', ''));
        $sort_order = (int) $this->input('sort_order', 0);
        $position   = $this->input('position', 'left');
        $image_path = '';

        $cropped_image = $this->input('cropped_image', '');

        // Validate bắt buộc phải chọn file ảnh khi thêm mới
        if (empty($_FILES['image_file']['name']) && empty($cropped_image)) {
            $_SESSION['_errors'] = ['image_file' => 'Vui lòng chọn hình ảnh cho Billboard.'];
            $_SESSION['_old_input'] = ['title' => $title, 'sort_order' => $sort_order];
            $this->redirect('admin/billboards/create');
            return;
        }

        // Xử lý upload ảnh
        if (!empty($cropped_image)) {
            $uploadedPath = $this->handleBase64Upload($cropped_image, 'billboards', 'bb_');
            if ($uploadedPath) {
                $image_path = $uploadedPath;
            } else {
                $_SESSION['_errors'] = ['image_file' => 'Lỗi xử lý ảnh cắt. Định dạng không hợp lệ.'];
                $this->redirect('admin/billboards/create');
                return;
            }
        } elseif (!empty($_FILES['image_file']['name'])) {
            $uploadedPath = $this->handleFileUpload($_FILES['image_file'], 'billboards', 'bb_');
            if ($uploadedPath) {
                $image_path = $uploadedPath;
            }
        }

        $this->billboardModel->create([
            'image_path' => $image_path,
            'title'      => $title,
            'position'   => $position,
            'sort_order' => $sort_order,
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->session->flash('success', 'Đã thêm ảnh mới vào Slider thành công!');
        $this->redirect('admin/billboards');
    }

    // ── Chỉnh sửa ────────────────────────────────────────────────
    public function edit(string $id): void
    {
        $billboard = $this->billboardModel->find((int) $id);
        if (!$billboard) {
            $this->session->flash('error', 'Không tìm thấy dữ liệu billboard.');
            $this->redirect('admin/billboards');
            return;
        }

        $this->view('admin/billboards/edit', [
            'title'       => 'Sửa Billboard',
            'currentUser' => $this->session->currentUser(),
            'billboard'   => $billboard,
            'old'         => $_SESSION['_old_input'] ?? $billboard,
            'errors'      => $_SESSION['_errors'] ?? [],
        ], 'admin');
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function update(string $id): void
    {
        $billboard = $this->billboardModel->find((int) $id);
        if (!$billboard) {
            $this->session->flash('error', 'Không tìm thấy dữ liệu billboard.');
            $this->redirect('admin/billboards');
            return;
        }

        $title      = trim($this->input('title', ''));
        $sort_order = (int) $this->input('sort_order', 0);
        $position   = $this->input('position', 'left');
        $image_path = $billboard['image_path']; // Giữ lại ảnh cũ mặc định

        $cropped_image = $this->input('cropped_image', '');

        // Nếu có ảnh cắt mới hoặc file ảnh mới
        if (!empty($cropped_image)) {
            $uploadedPath = $this->handleBase64Upload($cropped_image, 'billboards', 'bb_');
            if ($uploadedPath) {
                $image_path = $uploadedPath;
                // Xóa file cũ
                $oldPhysicalPath = PUBLIC_PATH . '/' . $billboard['image_path'];
                if (file_exists($oldPhysicalPath) && is_file($oldPhysicalPath)) {
                    unlink($oldPhysicalPath);
                }
            }
        } elseif (!empty($_FILES['image_file']['name'])) {
            $uploadedPath = $this->handleFileUpload($_FILES['image_file'], 'billboards', 'bb_');
            if ($uploadedPath) {
                $image_path = $uploadedPath;
                // Tiến hành xóa file vật lý cũ trên server
                $oldPhysicalPath = PUBLIC_PATH . '/' . $billboard['image_path'];
                if (file_exists($oldPhysicalPath) && is_file($oldPhysicalPath)) {
                    unlink($oldPhysicalPath);
                }
            }
        }

        $this->billboardModel->update((int) $id, [
            'image_path' => $image_path,
            'title'      => $title,
            'position'   => $position,
            'sort_order' => $sort_order
        ]);

        $this->session->flash('success', 'Cập nhật ảnh Billboard thành công.');
        $this->redirect('admin/billboards');
    }

    // ── Xóa ──────────────────────────────────────────────────────
    public function destroy(string $id): void
    {
        $billboard = $this->billboardModel->find((int) $id);
        if (!$billboard) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy ảnh billboard.']);
                exit;
            }
            $this->session->flash('error', 'Không tìm thấy ảnh billboard.');
            $this->redirect('admin/billboards');
            return;
        }

        // Xóa file vật lý trước khi xóa bản ghi DB
        $physicalPath = PUBLIC_PATH . '/' . $billboard['image_path'];
        if (file_exists($physicalPath) && is_file($physicalPath)) {
            unlink($physicalPath);
        }

        $this->billboardModel->delete((int) $id);

        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Đã xóa ảnh billboard thành công.']);
            exit;
        }

        $this->session->flash('success', 'Đã xóa ảnh billboard thành công.');
        $this->redirect('admin/billboards');
    }

    // ── File Upload Helper ───────────────────────────────────────
    private function handleFileUpload(array $file, string $subFolder, string $prefix): ?string
    {
        if ($file['error'] !== UPLOAD_ERR_OK) return null;
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        $uploadDir = PUBLIC_PATH . "/uploads/{$subFolder}/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $filename = uniqid($prefix) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
            return "uploads/{$subFolder}/" . $filename; // Trả về text tương đối lưu vào DB
        }
        return null;
    }

    private function handleBase64Upload(string $base64Data, string $subFolder, string $prefix): ?string
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $type)) {
            $base64Data = substr($base64Data, strpos($base64Data, ',') + 1);
            $type = strtolower($type[1]);

            if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                return null;
            }

            $base64Data = str_replace(' ', '+', $base64Data);
            $data = base64_decode($base64Data);

            if ($data === false) {
                return null;
            }

            $uploadDir = PUBLIC_PATH . "/uploads/{$subFolder}/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $filename = uniqid($prefix) . '.' . $type;
            if (file_put_contents($uploadDir . $filename, $data)) {
                return "uploads/{$subFolder}/" . $filename;
            }
        }
        return null;
    }
}