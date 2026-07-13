<?php
class EnrollmentController extends Controller
{
    private const PER_PAGE = 15;
    private EnrollmentModel $enrollmentModel;

    public function __construct() {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN);
        $this->enrollmentModel = new EnrollmentModel();
    }

    public function index(): void {
        $keyword  = trim($_GET['keyword'] ?? '');
        $status   = $_GET['status'] ?? '';
        $page     = max(1, (int) ($_GET['page'] ?? 1));

        $enrollments = $this->enrollmentModel->getFilteredEnrollments($keyword, $status);
        $total = count($enrollments);

        $perPage = self::PER_PAGE;
        $enrollments = array_slice($enrollments, ($page - 1) * $perPage, $perPage);

        $this->view('admin/enrollments/index', [
            'title'       => 'Quản lý Đăng ký',
            'currentUser' => $this->session->currentUser(),
            'enrollments' => $enrollments,
            'keyword'     => $keyword,
            'status'      => $status,
            'page'        => $page,
            'perPage'     => $perPage,
            'total'       => $total,
            'totalPages'  => (int) ceil($total / $perPage),
        ], 'admin');
    }

    public function assign(): void { }
    
    public function remove(): void { }

    public function delete(string $id): void {
        $enrollment = $this->enrollmentModel->find((int) $id);
        if (!$enrollment) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                http_response_code(404);
                echo json_encode(['success' => false, 'message' => 'Không tìm thấy đăng ký.']);
                exit;
            }
            $this->session->flash('error', 'Không tìm thấy đăng ký.');
            $this->redirect('admin/enrollments');
            return;
        }

        $this->enrollmentModel->delete((int) $id);
        
        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Đã xóa đăng ký thành công.']);
            exit;
        }
        
        $this->session->flash('success', 'Đã xóa đăng ký thành công.');
        $this->redirect('admin/enrollments');
    }
}
