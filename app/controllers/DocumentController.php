<?php

class DocumentController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireLogin();
    }
    public function index()
    {
        $documentModel = new DocumentModel();
        
        $keyword = $_GET['keyword'] ?? '';
        $category = $_GET['category'] ?? 'all';

        $role = $this->session->get('user_role');
        $excludeNoiBo = !in_array($role, [ROLE_ADMIN, 'teacher']);

        $documentList = $documentModel->getFilteredDocuments($keyword, $category, $excludeNoiBo);

        return $this->view('documents/index', [
            'documentList' => $documentList,
            'title' => 'Tài Liệu Học Tập - EduCenter',
            'currentCategory' => $category,
            'isDocumentPage' => true 
        ], 'auth');
    }

    public function detail($slug)
    {
        $role = $this->session->get('user_role');
        $excludeNoiBo = !in_array($role, [ROLE_ADMIN, 'teacher']);

        $documentModel = new DocumentModel();
        $document = $documentModel->getBySlug($slug, $excludeNoiBo);

        if (!$document) {
            $this->abort(404, 'Tài liệu không tồn tại');
        }

        return $this->view('documents/detail', [
            'document' => $document,
            'title' => htmlspecialchars($document['title']) . ' - EduCenter',
            'isDocumentPage' => true
        ], 'auth');
    }
}