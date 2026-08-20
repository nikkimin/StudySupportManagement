<?php
class DocumentController extends Controller
{
    private DocumentModel $documentModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);
        $this->documentModel = new DocumentModel();
    }

    public function index(): void
    {
        $keyword = $_GET['keyword'] ?? '';
        $category = $_GET['category'] ?? 'all';
        $isInternalOnly = !empty($_GET['is_internal']);
        $canViewInternal = true;

        $documentList = $this->documentModel->getFilteredDocuments($keyword, $category, $isInternalOnly, $canViewInternal);
        
        $selectedCategories = is_array($category) ? $category : (empty($category) || $category === 'all' ? [] : [$category]);

        $this->view('documents/index', [
            'documentList' => $documentList,
            'title' => 'Tài Liệu Học Tập',
            'currentCategory' => $category,
            'isDocumentPage' => true,
            'selectedCategories' => $selectedCategories
        ], 'teacher');
    }
}
