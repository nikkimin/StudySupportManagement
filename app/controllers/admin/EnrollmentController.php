<?php
class EnrollmentController extends Controller
{
    public function __construct() { parent::__construct(); $this->requireRole(ROLE_ADMIN); }
    public function index(): void {
        $this->view('admin/enrollments/index', ['title'=>'Quản lý đăng ký học','currentUser'=>$this->session->currentUser()], 'admin');
    }
    public function assign(): void { }
    public function remove(): void { }
}
