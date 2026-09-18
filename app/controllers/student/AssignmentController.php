<?php
/**
 * AssignmentController - Bài tập của học viên
 */
class AssignmentController extends Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
    }

    public function index(?int $targetId = null): void
    {
        $currentUser = $this->session->currentUser();
        $studentId   = (int)($currentUser['id'] ?? 0);

        $db = Database::getInstance();
        $dbRows = $db->query(
            "SELECT a.id, a.title, a.description, a.due_date, a.max_score, a.file_path,
                    cl.name AS course, u.full_name AS teacher,
                    s.id AS submission_id, s.score, s.feedback, s.submitted_at,
                    s.file_path AS submission_file, s.note AS submission_content,
                    CASE 
                        WHEN s.id IS NULL THEN 'pending'
                        WHEN s.score IS NOT NULL THEN 'graded'
                        ELSE 'submitted'
                    END AS status
             FROM assignments a
             JOIN enrollments e ON e.class_id = a.class_id
             JOIN classes cl ON a.class_id = cl.id
             LEFT JOIN users u ON a.teacher_id = u.id
             LEFT JOIN submissions s ON s.assignment_id = a.id AND s.student_id = ?
             WHERE e.student_id = ? AND e.status = 'active'
             ORDER BY a.due_date ASC",
            [$studentId, $studentId]
        );

        $assignments = [];
        if (!empty($dbRows)) {
            foreach ($dbRows as $row) {
                $maxScore = (float)($row['max_score'] ?? 10.0);
                $rawScore = $row['score'] !== null ? (float)$row['score'] : null;
                $score = ($rawScore !== null && $maxScore > 0) ? round(($rawScore / $maxScore) * 9.0, 1) : null;

                $assignments[] = [
                    'id'                 => (int)$row['id'],
                    'submission_id'      => !empty($row['submission_id']) ? (int)$row['submission_id'] : null,
                    'title'              => $row['title'],
                    'course'             => $row['course'] ?? 'Khóa học',
                    'teacher'            => $row['teacher'] ?? 'Giảng viên',
                    'description'        => $row['description'] ?? '',
                    'deadline'           => $row['due_date'] ? date('Y-m-d H:i', strtotime($row['due_date'])) : date('Y-m-d H:i', strtotime('+7 days')),
                    'status'             => $row['status'],
                    'type'               => 'writing',
                    'max_score'          => $maxScore,
                    'score'              => $score,
                    'submitted_at'       => $row['submitted_at'],
                    'feedback'           => $row['feedback'] ?? null,
                    'submission_file'    => $row['submission_file'] ?? null,
                    'submission_content' => $row['submission_content'] ?? null,
                ];
            }
        }

        if (empty($assignments)) {
            $assignments = $this->getMockAssignments();
        }

        // Lọc tab từ query string hoặc từ targetId
        $activeTab = $_GET['tab'] ?? null;
        if ($targetId !== null) {
            foreach ($assignments as $item) {
                if ($item['id'] === $targetId || (!empty($item['submission_id']) && $item['submission_id'] === $targetId)) {
                    $activeTab = $item['status'];
                    break;
                }
            }
        }

        if (!in_array($activeTab, ['pending', 'submitted', 'graded'])) {
            $activeTab = 'pending';
        }

        // Filter by type & search
        $type   = trim($_GET['type'] ?? 'all');
        $search = trim($_GET['q'] ?? '');
        $page   = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;

        // Thống kê tổng quan (trước filter để KPI cards luôn đúng)
        $total     = count($assignments);
        $pending   = count(array_filter($assignments, fn($a) => $a['status'] === 'pending'));
        $submitted = count(array_filter($assignments, fn($a) => $a['status'] === 'submitted'));
        $graded    = count(array_filter($assignments, fn($a) => $a['status'] === 'graded'));

        $gradedItems  = array_filter($assignments, fn($a) => $a['status'] === 'graded' && $a['score'] !== null);
        $avgScore     = count($gradedItems) > 0
            ? round(array_sum(array_column(array_values($gradedItems), 'score')) / count($gradedItems), 1)
            : null;

        // Lọc danh sách theo type và search
        $filteredAssignments = array_filter($assignments, function($a) use ($type, $search) {
            if ($type !== 'all' && ($a['type'] ?? '') !== $type) {
                return false;
            }
            if ($search !== '') {
                $term = mb_strtolower($search, 'UTF-8');
                $title = mb_strtolower($a['title'] ?? '', 'UTF-8');
                $course = mb_strtolower($a['course'] ?? '', 'UTF-8');
                $teacher = mb_strtolower($a['teacher'] ?? '', 'UTF-8');
                if (!str_contains($title, $term) && !str_contains($course, $term) && !str_contains($teacher, $term)) {
                    return false;
                }
            }
            return true;
        });

        // Tách theo tab
        $pendingList   = array_values(array_filter($filteredAssignments, fn($a) => ($a['status'] ?? '') === 'pending'));
        $submittedList = array_values(array_filter($filteredAssignments, fn($a) => ($a['status'] ?? '') === 'submitted'));
        $gradedList    = array_values(array_filter($filteredAssignments, fn($a) => ($a['status'] ?? '') === 'graded'));
        usort($pendingList, fn($a, $b) => strcmp($a['deadline'], $b['deadline']));

        // Phân trang cho tab hiện tại (tối đa 20 items / trang)
        $currentList = match($activeTab) {
            'submitted' => $submittedList,
            'graded'    => $gradedList,
            default     => $pendingList,
        };
        $tabTotal   = count($currentList);
        $totalPages = max(1, (int)ceil($tabTotal / $perPage));
        if ($page > $totalPages) $page = $totalPages;
        $offset     = ($page - 1) * $perPage;
        $pagedList  = array_slice($currentList, $offset, $perPage);

        // Gán lại danh sách đã phân trang cho tab tương ứng
        if ($activeTab === 'pending') {
            $pendingList = $pagedList;
        } elseif ($activeTab === 'submitted') {
            $submittedList = $pagedList;
        } else {
            $gradedList = $pagedList;
        }

        $this->view('student/assignments', [
            'title'         => 'Bài tập | Học viên',
            'currentUser'   => $currentUser,
            'assignments'   => $assignments,
            'pendingList'   => $pendingList,
            'submittedList' => $submittedList,
            'gradedList'    => $gradedList,
            'total'         => $total,
            'pending'       => $pending,
            'submitted'     => $submitted,
            'graded'        => $graded,
            'avgScore'      => $avgScore,
            'activeTab'     => $activeTab,
            'targetId'      => $targetId,
            'type'          => $type,
            'search'        => $search,
            'page'          => $page,
            'perPage'       => $perPage,
            'tabTotal'      => $tabTotal,
            'totalPages'    => $totalPages,
        ], 'student');
    }

    public function show(int $id): void
    {
        $this->index($id);
    }

    public function submit(int $id): void
    {
        if (!$this->isPost()) {
            $this->redirect('student/assignments');
            return;
        }

        $token = $_POST[CSRF_TOKEN_NAME] ?? $_POST['_csrf_token'] ?? '';
        if (!$this->verifyCsrf($token)) {
            $this->session->flash('error', 'Phiên gửi biểu mẫu hết hạn hoặc không hợp lệ. Vui lòng thử lại.');
            $this->redirect('student/assignments');
            return;
        }

        $currentUser = $this->session->currentUser();
        $studentId   = (int)($currentUser['id'] ?? 0);
        $db = Database::getInstance();

        $content = trim($_POST['content'] ?? '');
        $filePath = null;

        if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] === UPLOAD_ERR_OK) {
            $allowedExts = ['pdf', 'doc', 'docx', 'txt', 'zip', 'rar', 'png', 'jpg', 'jpeg'];
            $file = $_FILES['attachment'];
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, $allowedExts)) {
                $this->session->flash('error', 'Định dạng tệp không được hỗ trợ. Chỉ chấp nhận: PDF, Word, TXT, ZIP, ảnh.');
                $this->redirect('student/assignments');
                return;
            }

            if ($file['size'] > 20 * 1024 * 1024) { // 20MB
                $this->session->flash('error', 'Dung lượng tệp vượt quá giới hạn 20MB.');
                $this->redirect('student/assignments');
                return;
            }

            $uploadDir = BASE_PATH . '/public/uploads/assignments';
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0777, true);
            }

            $fileName = 'submission_' . $id . '_' . $studentId . '_' . time() . '.' . $ext;
            $destination = $uploadDir . '/' . $fileName;

            if (move_uploaded_file($file['tmp_name'], $destination)) {
                $filePath = 'uploads/assignments/' . $fileName;
            }
        }

        if (empty($content) && empty($filePath)) {
            $this->session->flash('error', 'Vui lòng nhập bài viết hoặc đính kèm tệp bài làm trước khi nộp.');
            $this->redirect('student/assignments');
            return;
        }

        // Kiểm tra xem đã có bản ghi submission trong DB chưa
        $existing = $db->queryOne(
            "SELECT id FROM submissions WHERE assignment_id = ? AND student_id = ?",
            [$id, $studentId]
        );

        if ($existing) {
            $db->execute(
                "UPDATE submissions SET note = ?, file_path = COALESCE(?, file_path), submitted_at = NOW() WHERE id = ?",
                [$content, $filePath, $existing['id']]
            );
            $submissionId = $existing['id'];
        } else {
            $submissionId = $db->insert('submissions', [
                'assignment_id' => $id,
                'student_id'    => $studentId,
                'note'          => $content,
                'file_path'     => $filePath,
                'submitted_at'  => date('Y-m-d H:i:s'),
            ]);
        }

        audit_log(
            'ASSIGNMENT_SUBMIT',
            'Assignment',
            "Học viên {$currentUser['full_name']} nộp bài tập #{$id}",
            'Submission',
            (string)$submissionId,
            null,
            ['assignment_id' => $id, 'has_file' => !empty($filePath)]
        );

        $this->session->flash('success', 'Nộp bài tập thành công! Bài làm của bạn đã được ghi nhận và đang chờ giáo viên chấm.');
        $this->redirect('student/assignments?tab=submitted');
    }

    private function getMockAssignments(): array
    {
        return [
            // ── Đang chờ nộp (pending) ──
            [
                'id'          => 1,
                'title'       => 'Writing Task 2: Argumentative Essay',
                'course'      => 'IELTS Advanced',
                'teacher'     => 'Ms. Sarah Bennett',
                'description' => 'Viết 1 bài luận argumentative (250-300 từ) về chủ đề: "Technology has made people more isolated than ever before." Discuss both views and give your own opinion.',
                'deadline'    => date('Y-m-d H:i', strtotime('+2 days')),
                'status'      => 'pending',
                'type'        => 'essay',
                'max_score'   => 100,
                'score'       => null,
                'submitted_at'=> null,
                'feedback'    => null,
            ],
            [
                'id'          => 2,
                'title'       => 'Business Email Writing Practice',
                'course'      => 'Business English',
                'teacher'     => 'Mr. David Nguyen',
                'description' => 'Soạn 2 email business: (1) Xin lỗi khách hàng về sự chậm trễ đơn hàng; (2) Đề xuất họp trực tuyến với đối tác nước ngoài. Mỗi email 150-200 từ.',
                'deadline'    => date('Y-m-d H:i', strtotime('+5 days')),
                'status'      => 'pending',
                'type'        => 'writing',
                'max_score'   => 100,
                'score'       => null,
                'submitted_at'=> null,
                'feedback'    => null,
            ],
            [
                'id'          => 3,
                'title'       => 'IELTS Listening Practice Test #3',
                'course'      => 'IELTS Advanced',
                'teacher'     => 'Ms. Sarah Bennett',
                'description' => 'Hoàn thành bài nghe Section 1 & 2 (Cambridge IELTS 15, Test 3). Điền đáp án vào form trực tuyến. Thời gian làm bài tối đa 30 phút.',
                'deadline'    => date('Y-m-d H:i', strtotime('+1 day')),
                'status'      => 'pending',
                'type'        => 'quiz',
                'max_score'   => 100,
                'score'       => null,
                'submitted_at'=> null,
                'feedback'    => null,
            ],
            // ── Đã nộp, chờ chấm (submitted) ──
            [
                'id'          => 4,
                'title'       => 'Reading: True/False/Not Given',
                'course'      => 'IELTS Advanced',
                'teacher'     => 'Ms. Sarah Bennett',
                'description' => 'Đọc passage về "Renewable Energy" và trả lời 13 câu True/False/Not Given.',
                'deadline'    => date('Y-m-d H:i', strtotime('-1 day')),
                'status'      => 'submitted',
                'type'        => 'quiz',
                'max_score'   => 100,
                'score'       => null,
                'submitted_at'=> date('Y-m-d H:i', strtotime('-2 days')),
                'feedback'    => null,
            ],
            [
                'id'          => 5,
                'title'       => 'Business Presentation Outline',
                'course'      => 'Business English',
                'teacher'     => 'Mr. David Nguyen',
                'description' => 'Lập outline và slide cho bài thuyết trình về chiến lược marketing của công ty (tối thiểu 10 slide).',
                'deadline'    => date('Y-m-d H:i', strtotime('-3 days')),
                'status'      => 'submitted',
                'type'        => 'project',
                'max_score'   => 100,
                'score'       => null,
                'submitted_at'=> date('Y-m-d H:i', strtotime('-3 days 1 hour')),
                'feedback'    => null,
            ],
            // ── Đã chấm (graded) ──
            [
                'id'          => 6,
                'title'       => 'IELTS Speaking Part 2 Recording',
                'course'      => 'IELTS Advanced',
                'teacher'     => 'Ms. Sarah Bennett',
                'description' => 'Ghi âm bài nói 2 phút về chủ đề "Describe a book you have read recently". Nộp file MP3/MP4.',
                'deadline'    => date('Y-m-d H:i', strtotime('-7 days')),
                'status'      => 'graded',
                'type'        => 'speaking',
                'max_score'   => 100,
                'score'       => 8.0,
                'submitted_at'=> date('Y-m-d H:i', strtotime('-8 days')),
                'feedback'    => 'Phát âm tốt, cấu trúc câu rõ ràng. Cần cải thiện vocabulary để tự nhiên hơn.',
            ],
            [
                'id'          => 7,
                'title'       => 'Grammar: Conditional Sentences',
                'course'      => 'IELTS Advanced',
                'teacher'     => 'Ms. Sarah Bennett',
                'description' => 'Hoàn thành 30 câu bài tập về các loại câu điều kiện (0, 1, 2, 3 và mixed).',
                'deadline'    => date('Y-m-d H:i', strtotime('-10 days')),
                'status'      => 'graded',
                'type'        => 'quiz',
                'max_score'   => 100,
                'score'       => 7.0,
                'submitted_at'=> date('Y-m-d H:i', strtotime('-11 days')),
                'feedback'    => 'Nắm khá tốt Type 1 và 2. Cần ôn lại Mixed Conditional.',
            ],
            [
                'id'          => 8,
                'title'       => 'Vocabulary: Business Idioms Quiz',
                'course'      => 'Business English',
                'teacher'     => 'Mr. David Nguyen',
                'description' => 'Bài quiz 20 câu về Business Idioms thông dụng trong môi trường văn phòng.',
                'deadline'    => date('Y-m-d H:i', strtotime('-14 days')),
                'status'      => 'graded',
                'type'        => 'quiz',
                'max_score'   => 100,
                'score'       => 8.5,
                'submitted_at'=> date('Y-m-d H:i', strtotime('-14 days 2 hours')),
                'feedback'    => 'Xuất sắc! Nắm vững hầu hết idioms. Tiếp tục duy trì.',
            ],
        ];
    }
}
