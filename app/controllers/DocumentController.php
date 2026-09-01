<?php

class DocumentController extends Controller
{
    private function getDashboardLayout(): string
    {
        $role = $this->session->get('user_role');
        if ($role === 'teacher') return 'teacher';
        if ($role === 'student') return 'student';
        if ($role === 'admin') return 'admin';
        return 'auth';
    }

    public function __construct()
    {
        parent::__construct();
    }
    public function index()
    {
        $documentModel = new DocumentModel();
        
        $keyword = $_GET['keyword'] ?? '';
        $category = $_GET['category'] ?? 'all';

        $role = $this->session->get('user_role');
        $canViewInternal = in_array($role, ['admin', 'teacher', 'manager']);
        $isInternalOnly = !empty($_GET['is_internal']);

        $documentList = $documentModel->getFilteredDocuments($keyword, $category, $isInternalOnly, $canViewInternal);

        return $this->view('documents/index', [
            'documentList' => $documentList,
            'title' => 'Tài Liệu Học Tập - EduCenter',
            'currentCategory' => $category,
            'isDocumentPage' => true 
        ], $this->getDashboardLayout());
    }

    public function detail($slug)
    {
        $role = $this->session->get('user_role');
        $canViewInternal = in_array($role, ['admin', 'teacher', 'manager']);

        $documentModel = new DocumentModel();
        $document = $documentModel->getBySlug($slug, $canViewInternal);

        if (!$document) {
            $this->abort(404, 'Tài liệu không tồn tại');
        }

        audit_log(
            'DOCUMENT_VIEW',
            'Document',
            "Xem/Tải chi tiết tài liệu: {$document['title']}",
            'Document',
            (string)$document['id'],
            null,
            ['slug' => $slug, 'is_internal' => $document['is_internal']]
        );

        return $this->view('documents/detail', [
            'document' => $document,
            'title' => htmlspecialchars($document['title']) . ' - EduCenter',
            'isDocumentPage' => true
        ], $this->getDashboardLayout());
    }
}
