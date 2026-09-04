<?php
/**
 * Teacher\DocumentController — Quản lý kho tài liệu dành cho Giảng viên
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
        $qs = !empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '';
        $this->redirect('tai-lieu' . $qs);
    }

    public function create(): void
    {
        $this->redirect('tai-lieu');
    }

    public function store(): void
    {
        $this->redirect('tai-lieu');
    }

    public function edit(string|int $id = 0): void
    {
        $this->redirect('tai-lieu');
    }

    public function update(string|int $id = 0): void
    {
        $this->redirect('tai-lieu');
    }

    public function destroy(string|int $id = 0): void
    {
        $this->redirect('tai-lieu');
    }

    public function uploadImage(): void
    {
        $this->redirect('tai-lieu');
    }
}
