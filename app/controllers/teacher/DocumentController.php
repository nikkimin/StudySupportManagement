<?php
/**
 * Teacher\DocumentController — Giảng viên xem kho tài liệu (không có quyền tạo/sửa/xóa)
 */
class DocumentController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);
    }

    public function index(): void
    {
        $this->redirect('tai-lieu');
    }

    public function create(): void
    {
        $this->session->flash('error', 'Giảng viên chỉ có quyền xem tài liệu.');
        $this->redirect('tai-lieu');
    }

    public function store(): void
    {
        $this->session->flash('error', 'Giảng viên chỉ có quyền xem tài liệu.');
        $this->redirect('tai-lieu');
    }

    public function edit(string|int $id = 0): void
    {
        $this->session->flash('error', 'Giảng viên chỉ có quyền xem tài liệu.');
        $this->redirect('tai-lieu');
    }

    public function update(string|int $id = 0): void
    {
        $this->session->flash('error', 'Giảng viên chỉ có quyền xem tài liệu.');
        $this->redirect('tai-lieu');
    }

    public function destroy(string|int $id = 0): void
    {
        if ($this->isAjaxRequest()) {
            $this->json(['success' => false, 'message' => 'Giảng viên chỉ có quyền xem tài liệu.'], 403);
            return;
        }
        $this->session->flash('error', 'Giảng viên chỉ có quyền xem tài liệu.');
        $this->redirect('tai-lieu');
    }

    public function uploadImage(): void
    {
        $this->json(['success' => false, 'message' => 'Giảng viên chỉ có quyền xem tài liệu.'], 403);
    }
}
