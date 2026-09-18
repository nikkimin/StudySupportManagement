<?php
/**
 * Teacher\LessonController — Quản lý bài học
 *
 * Routes (đã có trong web.php):
 *  GET  teacher/lessons              → index()
 *  GET  teacher/lessons/create       → create()
 *  POST teacher/lessons/create       → store()
 *  GET  teacher/lessons/edit/{id}    → edit()
 *  POST teacher/lessons/edit/{id}    → update()
 *  POST teacher/lessons/delete/{id}  → destroy()
 */
class LessonController extends Controller
{
    private LessonModel        $lessonModel;
    private ClassModel         $classModel;
    private CourseModel        $courseModel;
    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN, ROLE_MANAGER);
        $this->lessonModel = new LessonModel();
        $this->classModel  = new ClassModel();
        $this->courseModel = new CourseModel();
    }

    // ── Danh sách bài học ─────────────────────────────────────────

    public function index(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        
        // Lấy danh sách lớp của GV để filter
        $myClasses = $this->getAvailableClasses($teacherId);

        // Fetch all lessons for teacher or admin
        $allLessons = $this->isAdmin() ? $this->lessonModel->getAllWithDetails() : $this->lessonModel->getByTeacher($teacherId);

        $classIds = (array)($_GET['class_ids'] ?? []);
        $status = (array)($_GET['status'] ?? []);
        $search = trim($_GET['search'] ?? '');
        $page = max(1, (int)($_GET['page'] ?? 1));
        $perPage = 20;

        if (!empty($classIds) || !empty($status) || $search !== '') {
            $allLessons = array_filter($allLessons, function($l) use ($classIds, $status, $search) {
                $passClass = true;
                if (!empty($classIds)) {
                    $hasEmpty = in_array('empty', $classIds);
                    $cIds = array_filter($classIds, fn($c) => $c !== 'empty');
                    $lessonClassIds = array_map('strval', $l['display_class_ids'] ?? [(int)($l['class_id'] ?? 0)]);
                    $passClass = !empty(array_intersect($lessonClassIds, $cIds))
                        || ($hasEmpty && empty($lessonClassIds));
                }
                $passStatus = true;
                if (!empty($status)) {
                    $hasEmpty = in_array('empty', $status);
                    $sIds = array_filter($status, fn($s) => $s !== 'empty');
                    $lStatus = $l['status'] ?? 'upcoming';
                    $passStatus = in_array($lStatus, $sIds) || ($hasEmpty && empty($l['status']));
                }
                $passSearch = true;
                if ($search !== '') {
                    $kwLower = mb_strtolower($search, 'UTF-8');
                    $passSearch = str_contains(mb_strtolower($l['title'] ?? '', 'UTF-8'), $kwLower)
                        || str_contains(mb_strtolower($l['class_name'] ?? '', 'UTF-8'), $kwLower);
                }
                return $passClass && $passStatus && $passSearch;
            });
        }

        $allLessons = array_values($allLessons);
        $total = count($allLessons);
        $totalPages = (int)ceil($total / $perPage);
        $lessons = array_slice($allLessons, ($page - 1) * $perPage, $perPage);

        $this->view('teacher/lessons/index', [
            'title'        => 'Bài học',
            'currentUser'  => $this->session->currentUser(),
            'lessons'      => $lessons,
            'myClasses'    => $myClasses,
            'page'         => $page,
            'total'        => $total,
            'totalPages'   => $totalPages,
            'search'       => $search,
        ], $this->getLayout());
    }

    // ── Xem chi tiết bài học ─────────────────────────────────────

    public function show(string $id): void
    {
        $lesson = $this->findOr404((int) $id);
        $lessonGroup = $this->lessonModel->getDisplayGroup((int) $id);
        if (!empty($lessonGroup)) {
            $lesson['display_classes'] = $lessonGroup['display_classes'] ?? [];
        }
        $class  = $this->classModel->find((int) $lesson['class_id']);
        $materials = $this->classModel->getMaterials((int) $lesson['class_id']);

        $this->view('teacher/lessons/show', [
            'lesson'     => $lesson,
            'classId'    => $lesson['class_id'],
            'isEdit'     => ($this->session->currentUser()['role'] ?? '') !== ROLE_MANAGER,
            'class'      => $class,
            'materials'  => $materials,
        ], $this->getLayout());
    }

    // ── Tạo bài học mới ──────────────────────────────────────────

    public function create(): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $teacherId = (int) $this->session->currentUser()['id'];
        $myClasses = $this->getAvailableClasses($teacherId);
        $this->view('teacher/lessons/create', [
            'title'          => 'Tạo bài học mới',
            'currentUser'    => $this->session->currentUser(),
            'myClasses'      => $myClasses,
            'courses'        => $this->getAvailableCourses($myClasses),
            'sessionsByClass'=> $this->getSessionsByClasses($myClasses),
            'old'            => $_SESSION['_old_input'] ?? [],
            'errors'         => $_SESSION['_errors']    ?? [],
        ], $this->getLayout());
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    public function store(): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $teacherId = (int) $this->session->currentUser()['id'];
        $data      = $this->collectFormData();
        $errors    = $this->validate($data);

        // Lấy danh sách class_ids từ form multi-checkbox
        $classIds = array_map('intval', $_POST['class_ids'] ?? []);
        $classIds = array_filter($classIds, fn($id) => $id > 0);
        $classIds = array_unique($classIds);

        if (empty($classIds)) {
            $errors['class_ids'] = 'Vui lòng chọn ít nhất một lớp học.';
        }

        // Kiểm tra tất cả lớp thuộc GV này
        $validClasses = [];
        foreach ($classIds as $cid) {
            $class = $this->classModel->find($cid);
            if (!$this->canAccessClass($class, $teacherId)) {
                $errors['class_ids'] = 'Một hoặc nhiều lớp học không hợp lệ.';
                break;
            }
            $validClasses[$cid] = $class;
        }

        $courseIds = array_unique(array_map('intval', array_column($validClasses, 'course_id')));
        if (count($validClasses) > 3) {
            $errors['class_ids'] = 'Chỉ được chọn tối đa 3 lớp học.';
        } elseif (count($courseIds) > 1) {
            $errors['class_ids'] = 'Các lớp được chọn phải thuộc cùng một khóa học.';
        }
        $selectedCourseId = (int)$this->input('course_id', '0');
        if ($selectedCourseId <= 0) {
            $errors['course_id'] = 'Vui lòng chọn khóa học.';
        } elseif (!in_array($selectedCourseId, $courseIds, true)) {
            $errors['course_id'] = 'Khóa học không khớp với các lớp đã chọn.';
        }

        $sessionIndices = array_map('intval', (array)($_POST['session_indices'] ?? []));
        $statusIndices = (array)($_POST['status_indices'] ?? []);
        if (count($validClasses) === 1 && isset($_POST['session_index'])) {
            $sessionIndices[(int) array_key_first($validClasses)] = (int) $_POST['session_index'];
        }
        foreach ($validClasses as $cid => $class) {
            $sessionIndex = $sessionIndices[$cid] ?? -1;
            $sessions = $this->classSessionsForClass($cid);
            if ($sessionIndex < 0 || !isset($sessions[$sessionIndex])) {
                $errors['session_indices'] = 'Vui lòng chọn buổi dạy hợp lệ cho từng lớp.';
                continue;
            }
            if (!in_array($statusIndices[$cid] ?? 'upcoming', ['upcoming', 'taught', 'cancelled'], true)) {
                $errors['status_indices'] = 'Trạng thái buổi dạy không hợp lệ.';
            }
            $existingLesson = \Database::getInstance()->queryOne(
                'SELECT id FROM lessons WHERE class_id = ? AND class_session_id = ? LIMIT 1',
                [$cid, (int) $sessions[$sessionIndex]['id']]
            );
            if ($existingLesson) {
                $errors['session_indices'] = 'Một trong các buổi dạy đã có bài học. Vui lòng chọn buổi khác.';
            }
        }

        if (!empty($errors)) {
            $this->flashErrors($errors);
            $_SESSION['_errors']    = $errors;
            $data['class_ids'] = $classIds;
            $data['session_indices'] = $sessionIndices;
            $data['status_indices'] = $statusIndices;
            $_SESSION['_old_input'] = $data;
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons/create');
            return;
        }

        // Tạo bài học cho từng lớp đã chọn
        $createdCount = 0;
        $firstLessonId = null;
        $firstMaterials = []; // Lưu thông tin file đã upload của lớp đầu tiên

        $db = \Database::getInstance();

        foreach ($validClasses as $cid => $class) {
            $orderNum = $this->lessonModel->nextOrderNum($cid);

            $sessions = $db->query(
                "SELECT id, session_date FROM class_sessions WHERE class_id = ? ORDER BY session_date ASC, start_time ASC",
                [$cid]
            );
            $sessionIndex = $sessionIndices[$cid] ?? -1;
            $session = $sessions[$sessionIndex] ?? null;
            $lessonDate = $session['session_date'] ?? null;

            $lessonId = $this->lessonModel->create([
                'class_id'    => $cid,
                'course_id'   => $class['course_id'],
                'title'       => $data['title'],
                'content'     => $data['content'] ?: null,
                'video_url'   => $data['video_url'] ?: null,
                'order_num'   => $orderNum,
                'lesson_date' => $lessonDate,
                'class_session_id' => $session['id'] ?? null,
                'status'      => $statusIndices[$cid] ?? 'upcoming',
                'is_public'   => 1,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);

            if ($firstLessonId === null) {
                $firstLessonId = $lessonId;
            }



            $createdCount++;
        }

        audit_log(
            'LESSON_CREATE',
            'Lesson',
            "Tạo bài học mới: {$data['title']} (cho {$createdCount} lớp)",
            'Lesson',
            (string)$firstLessonId,
            null,
            $data
        );

        $msg = $createdCount > 1
            ? 'Đã tạo bài học "' . e($data['title']) . '" cho ' . $createdCount . ' lớp thành công!'
            : 'Đã tạo bài học "' . e($data['title']) . '" thành công!';

        $this->session->flash('success', $msg);
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons');
    }

    // ── Sửa bài học ───────────────────────────────────────────────

    public function edit(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $lesson    = $this->findOr404((int) $id);
        $teacherId = (int) $this->session->currentUser()['id'];
        $lessonGroup = $this->lessonModel->getDisplayGroup((int) $id);
        $lessonRecords = $lessonGroup['display_classes'] ?? [[
            'class_id' => $lesson['class_id'],
            'class_session_id' => $lesson['class_session_id'] ?? null,
            'lesson_date' => $lesson['lesson_date'] ?? null,
            'status' => $lesson['status'] ?? 'upcoming',
        ]];

        $db = \Database::getInstance();
        $sessions = $db->query(
            "SELECT id, session_date FROM class_sessions WHERE class_id = ? ORDER BY session_date ASC, start_time ASC",
            [(int)$lesson['class_id']]
        );
        $currentIndex = 0;
        foreach ($sessions as $idx => $s) {
            if (!empty($lesson['class_session_id']) && (int)$s['id'] === (int)$lesson['class_session_id']) {
                $currentIndex = $idx;
                break;
            }
            if (empty($lesson['class_session_id']) && $s['session_date'] === $lesson['lesson_date']) {
                $currentIndex = $idx;
                break;
            }
        }
        $lesson['class_ids'] = array_values(array_filter(array_map(
            fn($record) => (int)($record['class_id'] ?? 0),
            $lessonRecords
        )));
        $lesson['session_indices'] = [];
        $lesson['status_indices'] = [];
        foreach ($lessonRecords as $record) {
            $recordClassId = (int)($record['class_id'] ?? 0);
            if ($recordClassId <= 0) continue;
            $recordSessions = $db->query(
                "SELECT id, session_date FROM class_sessions WHERE class_id = ? ORDER BY session_date ASC, start_time ASC",
                [$recordClassId]
            );
            $recordIndex = 0;
            foreach ($recordSessions as $recordSessionIndex => $recordSession) {
                if (!empty($record['class_session_id']) && (int)$recordSession['id'] === (int)$record['class_session_id']) {
                    $recordIndex = $recordSessionIndex;
                    break;
                }
            }
            $lesson['session_indices'][$recordClassId] = $recordIndex;
            $lesson['status_indices'][$recordClassId] = $record['status'] ?? 'upcoming';
        }

        $this->view('teacher/lessons/edit', [
            'title'          => 'Sửa bài học',
            'currentUser'    => $this->session->currentUser(),
            'lesson'         => $lesson,
            'myClasses'      => $this->getAvailableClasses($teacherId),
            'courses'        => $this->getAvailableCourses($this->getAvailableClasses($teacherId)),
            'sessionsByClass'=> $this->getSessionsByClasses($this->getAvailableClasses($teacherId)),
            'classSessions'  => $sessions,
            'currentIndex'   => $currentIndex,
            'old'            => $_SESSION['_old_input'] ?? $lesson,
            'errors'         => $_SESSION['_errors']    ?? [],
        ], $this->getLayout());
        unset($_SESSION['_old_input'], $_SESSION['_errors']);
    }

    private function getSessionsByClasses(array $classes): array
    {
        $classIdsList = array_values(array_filter(array_map('intval', array_column($classes, 'id')), fn($id) => $id > 0));
        if (empty($classIdsList)) return [];

        $db = \Database::getInstance();
        $placeholders = implode(',', array_fill(0, count($classIdsList), '?'));
        $allSessions = $db->query(
            "SELECT id, class_id, session_date, start_time, end_time, status, topic
             FROM class_sessions
             WHERE class_id IN ($placeholders)
             ORDER BY session_date ASC, start_time ASC",
            $classIdsList
        );

        $sessionsByClass = [];
        foreach ($allSessions as $s) {
            $sessionsByClass[(int)$s['class_id']][] = $s;
        }
        return $sessionsByClass;
    }

    public function update(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $lesson    = $this->findOr404((int) $id);
        $teacherId = (int) $this->session->currentUser()['id'];
        $data      = $this->collectFormData();
        $errors    = $this->validate($data);
        $classIds  = array_values(array_unique(array_filter(
            array_map('intval', $_POST['class_ids'] ?? []),
            fn($classId) => $classId > 0
        )));
        $selectedClasses = [];
        if (empty($classIds)) {
            $errors['class_ids'] = 'Vui lòng chọn ít nhất một lớp học.';
        }
        foreach ($classIds as $classId) {
            $selectedClass = $this->classModel->find($classId);
            if (!$this->canAccessClass($selectedClass, $teacherId)) {
                $errors['class_ids'] = 'Một hoặc nhiều lớp học không hợp lệ.';
                break;
            }
            $selectedClasses[$classId] = $selectedClass;
        }

        $courseIds = array_unique(array_map('intval', array_column($selectedClasses, 'course_id')));
        if (count($selectedClasses) > 3) {
            $errors['class_ids'] = 'Chỉ được chọn tối đa 3 lớp học.';
        } elseif (count($courseIds) > 1) {
            $errors['class_ids'] = 'Các lớp được chọn phải thuộc cùng một khóa học.';
        }
        $selectedCourseId = (int)$this->input('course_id', '0');
        if ($selectedCourseId <= 0) {
            $errors['course_id'] = 'Vui lòng chọn khóa học.';
        } elseif (!in_array($selectedCourseId, $courseIds, true)) {
            $errors['course_id'] = 'Khóa học không khớp với lớp đã chọn.';
        }

        $sessionIndices = array_map('intval', (array)($_POST['session_indices'] ?? []));
        $statusIndices = (array)($_POST['status_indices'] ?? []);

        if (!empty($errors)) {
            $this->flashErrors($errors);
            $_SESSION['_errors']    = $errors;
            $data['class_ids']      = $classIds;
            $data['session_indices'] = $sessionIndices;
            $data['status_indices'] = $statusIndices;
            $_SESSION['_old_input'] = $data;
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons/edit/' . $id);
            return;
        }

        if (count($classIds) === 1 && isset($_POST['session_index'])) {
            $sessionIndices[$classIds[0]] = (int) $_POST['session_index'];
        }
        $db = \Database::getInstance();
        $currentGroup = $this->lessonModel->getDisplayGroup((int) $id);
        $currentLessonIdsByClass = [];
        foreach (($currentGroup['display_classes'] ?? []) as $currentRecord) {
            $currentLessonIdsByClass[(int) $currentRecord['class_id']] = (int) $currentRecord['id'];
        }
        $firstClassId = $classIds[0];
        $firstSessionIndex = $sessionIndices[$firstClassId];
        $sessionsByClass = [];
        foreach ($classIds as $classId) {
            $sessionsByClass[$classId] = $db->query(
                "SELECT id, session_date FROM class_sessions WHERE class_id = ? ORDER BY session_date ASC, start_time ASC",
                [$classId]
            );
            $sessionIndex = $sessionIndices[$classId] ?? -1;
            if (!isset($sessionsByClass[$classId][$sessionIndex])) {
                $this->session->flash('error', 'Vui lòng chọn buổi dạy hợp lệ cho từng lớp.');
                $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons/edit/' . $id);
                return;
            }
            if (!in_array($statusIndices[$classId] ?? 'upcoming', ['upcoming', 'taught', 'cancelled'], true)) {
                $this->session->flash('error', 'Trạng thái buổi dạy không hợp lệ.');
                $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons/edit/' . $id);
                return;
            }
            $existing = $db->queryOne(
                'SELECT id FROM lessons WHERE class_id = ? AND class_session_id = ? LIMIT 1',
                [$classId, (int) $sessionsByClass[$classId][$sessionIndex]['id']]
            );
            if ($existing && !in_array((int)$existing['id'], array_values($currentLessonIdsByClass), true)) {
                $this->session->flash('error', 'Một trong các buổi dạy đã có bài học. Vui lòng chọn buổi khác.');
                $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons/edit/' . $id);
                return;
            }
        }
        $firstSession = $sessionsByClass[$firstClassId][$firstSessionIndex];
        $firstLessonId = $currentLessonIdsByClass[$firstClassId] ?? (int) $id;

        foreach ($currentLessonIdsByClass as $currentClassId => $currentLessonId) {
            if (!in_array($currentClassId, $classIds, true) && $currentLessonId !== $firstLessonId) {
                $this->lessonModel->delete($currentLessonId);
            }
        }

        $lessonData = [
            'class_id'    => $firstClassId,
            'course_id'   => $selectedClasses[$firstClassId]['course_id'],
            'title'       => $data['title'],
            'content'     => $data['content'] ?: null,
            'video_url'   => $data['video_url'] ?: null,
            'lesson_date' => $firstSession['session_date'],
            'class_session_id' => $firstSession['id'],
            'status'      => $statusIndices[$firstClassId] ?? 'upcoming',
            'updated_at'  => date('Y-m-d H:i:s'),
        ];
        $this->lessonModel->update($firstLessonId, $lessonData);

        foreach (array_slice($classIds, 1) as $classId) {
            $session = $sessionsByClass[$classId][$sessionIndices[$classId]];
            $lessonData = [
                'class_id' => $classId,
                'course_id' => $selectedClasses[$classId]['course_id'],
                'title' => $data['title'],
                'content' => $data['content'] ?: null,
                'video_url' => $data['video_url'] ?: null,
                'order_num' => $this->lessonModel->nextOrderNum($classId),
                'lesson_date' => $session['session_date'],
                'class_session_id' => $session['id'],
                'status' => $statusIndices[$classId] ?? 'upcoming',
                'is_public' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ];
            $existingLessonId = $currentLessonIdsByClass[$classId] ?? null;
            if ($existingLessonId) {
                unset($lessonData['created_at']);
                $lessonData['updated_at'] = date('Y-m-d H:i:s');
                $this->lessonModel->update($existingLessonId, $lessonData);
            } else {
                $this->lessonModel->create($lessonData);
            }
        }

        

        

        audit_log(
            'LESSON_UPDATE',
            'Lesson',
            "Cập nhật nội dung bài học: {$data['title']} (ID: {$id})",
            'Lesson',
            (string)$id,
            $lesson,
            $lessonData
        );

        $this->session->flash('success', 'Đã cập nhật bài học "' . e($data['title']) . '".');
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons?class_id=' . $firstClassId);
    }

    // ── Xóa bài học ───────────────────────────────────────────────

    public function destroy(string $id): void
    {
        if (($this->session->currentUser()['role'] ?? '') === ROLE_MANAGER) {
            $this->abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }
        $lesson = $this->findOr404((int) $id);

        audit_log(
            'LESSON_DELETE',
            'Lesson',
            "Xóa bài học: {$lesson['title']} (ID: {$id})",
            'Lesson',
            (string)$id,
            $lesson,
            null
        );

        $this->lessonModel->delete((int) $id);
        $this->session->flash('success', 'Đã xóa bài học "' . e($lesson['title']) . '".');
        $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons?class_id=' . $lesson['class_id']);
    }

    // ── Helpers ───────────────────────────────────────────────────

    private function collectFormData(): array
    {
        return [
            'class_id'    => (int)  $this->input('class_id', '0'),
            'course_id'   => (int)  $this->input('course_id', '0'),
            'title'       => trim(  $this->input('title', '')),
            'content'     => trim(  $this->input('content', '')),
            'video_url'   => trim(  $this->input('video_url', '')),
            'lesson_date' =>        $this->input('lesson_date', ''),
            'status'      =>        $this->input('status', 'upcoming'),
        ];
    }

    private function classSessionsForClass(int $classId): array
    {
        return \Database::getInstance()->query(
            "SELECT id, session_date, start_time, end_time, status, topic
             FROM class_sessions
             WHERE class_id = ?
             ORDER BY session_date ASC, start_time ASC",
            [$classId]
        );
    }

    private function validate(array $data): array
    {
        $errors = [];
        // class_id validation is handled separately in store() (multi) and update() (single)
        if (mb_strlen($data['title']) < 3) {
            $errors['title'] = 'Tiêu đề phải có ít nhất 3 ký tự.';
        }
        if (!in_array($data['status'], ['upcoming', 'taught', 'cancelled'], true)) {
            $errors['status'] = 'Trạng thái không hợp lệ.';
        }
        if ($data['video_url'] && !filter_var($data['video_url'], FILTER_VALIDATE_URL)) {
            $errors['video_url'] = 'Link video không đúng định dạng URL.';
        }
        return $errors;
    }

    private function flashErrors(array $errors): void
    {
        $list = '<ul class="mb-0 ps-3 mt-1">';
        foreach ($errors as $e) $list .= '<li>' . htmlspecialchars($e, ENT_QUOTES, 'UTF-8') . '</li>';
        $list .= '</ul>';
        $this->session->flash('error', 'Vui lòng kiểm tra lại:' . $list);
    }

    private function findOr404(int $id): array
    {
        $lesson    = $this->lessonModel->find($id);
        $teacherId = (int) $this->session->currentUser()['id'];
        if (!$lesson) {
            $this->session->flash('error', 'Bài học không tồn tại.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons');
            exit;
        }
        // Kiểm tra GV có quyền sửa không
        $class = $this->classModel->find($lesson['class_id']);
        if (!$this->canAccessClass($class, $teacherId)) {
            $this->session->flash('error', 'Bạn không có quyền chỉnh sửa bài học này.');
            $this->redirect(($this->isAdmin() ? 'admin' : 'teacher') . '/lessons');
            exit;
        }
        return $lesson;
    }

    private function isAdmin(): bool
    {
        $role = $this->session->currentUser()['role'] ?? '';
        return $role === ROLE_ADMIN || $role === ROLE_MANAGER;
    }

    private function getLayout(): string
    {
        return $this->isAdmin() ? 'admin' : 'teacher';
    }

    private function getAvailableClasses(int $teacherId): array
    {
        return $this->isAdmin() ? $this->classModel->getAllWithCourse() : $this->classModel->getByTeacher($teacherId);
    }

    private function getAvailableCourses(array $classes): array
    {
        if ($this->isAdmin()) {
            return $this->courseModel->getActive();
        }

        $courses = [];
        foreach ($classes as $class) {
            if (!isset($courses[$class['course_id']])) {
                $courses[$class['course_id']] = [
                    'id' => $class['course_id'],
                    'name' => $class['course_name'] ?? ('Khóa học #' . $class['course_id']),
                ];
            }
        }
        return array_values($courses);
    }

    private function canAccessClass(array|false $class, int $teacherId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        return ($class && (int) $class['teacher_id'] === $teacherId);
    }
}