<?php
class EnrollmentController extends Controller
{
    private const PER_PAGE = 20;
    private EnrollmentModel $enrollmentModel;

    public function __construct() {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->enrollmentModel = new EnrollmentModel();
    }

    public function index(): void {
        $keyword       = trim($_GET['keyword'] ?? '');
        $status        = $_GET['status'] ?? [];
        $courseIds     = $_GET['course_ids'] ?? [];
        $classIds      = $_GET['class_ids'] ?? [];
        $datePreset    = trim($_GET['date_preset'] ?? '');
        $fromDate      = trim($_GET['from_date'] ?? '');
        $toDate        = trim($_GET['to_date'] ?? '');
        $recentTime    = (int)($_GET['recent_time'] ?? 0);
        $recentUnit    = $_GET['recent_unit'] ?? 'days';
        $enrolledMonth = trim($_GET['enrolled_month'] ?? '');
        $page          = max(1, (int) ($_GET['page'] ?? 1));

        if ($datePreset === 'today') {
            $fromDate = date('Y-m-d');
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === '7days') {
            $fromDate = date('Y-m-d', strtotime('-7 days'));
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === '30days') {
            $fromDate = date('Y-m-d', strtotime('-30 days'));
            $toDate   = date('Y-m-d');
        } elseif ($datePreset === 'this_month') {
            $fromDate = date('Y-m-01');
            $toDate   = date('Y-m-t');
        } elseif ($datePreset === 'this_year') {
            $fromDate = date('Y-01-01');
            $toDate   = date('Y-12-31');
        }

        $this->enrollmentModel->syncMissingStudentEnrollments();

        $enrollments = $this->enrollmentModel->getFilteredEnrollments(
            $keyword,
            $status,
            $courseIds,
            $classIds,
            $recentTime,
            $recentUnit,
            $enrolledMonth,
            $fromDate,
            $toDate
        );
        $total = count($enrollments);

        $perPage = self::PER_PAGE;
        $enrollments = array_slice($enrollments, ($page - 1) * $perPage, $perPage);

        $courses = (new CourseModel())->all('name', 'ASC');
        $classes = (new ClassModel())->getAllWithStudentCount();

        $this->view('admin/enrollments/index', [
            'title'          => 'Quản lý Đăng ký',
            'currentUser'    => $this->session->currentUser(),
            'enrollments'    => $enrollments,
            'courses'        => $courses,
            'classes'        => $classes,
            'keyword'        => $keyword,
            'status'         => $status,
            'course_ids'     => $courseIds,
            'class_ids'      => $classIds,
            'date_preset'    => $datePreset,
            'from_date'      => $fromDate,
            'to_date'        => $toDate,
            'recentTime'     => $recentTime,
            'recentUnit'     => $recentUnit,
            'enrolled_month' => $enrolledMonth,
            'page'           => $page,
            'perPage'        => $perPage,
            'total'          => $total,
            'totalPages'     => (int) ceil($total / $perPage),
            'pendingEnrollmentCount' => (class_exists('ChangeRequestModel') ? (new ChangeRequestModel())->countPending('enrollment') : 0),
        ], 'admin');
    }

    public function assign(): void {
        $this->requireRole(ROLE_ADMIN);
    }
    
    public function remove(): void {
        $this->requireRole(ROLE_ADMIN);
    }

    public function update(string $id): void {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            $this->sendResponse(false, 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            return;
        }
        $id = (int) $id;
        $enrollment = $this->enrollmentModel->find($id);
        if (!$enrollment) {
            $this->sendResponse(false, 'Không tìm thấy đăng ký học.');
            return;
        }

        $courseId = (int) ($_POST['course_id'] ?? 0);
        $classId  = (int) ($_POST['class_id'] ?? 0);
        $studentId = (int) $enrollment['student_id'];

        $status = trim($_POST['status'] ?? '');
        $course = null;
        if ($courseId <= 0) {
            $newData = [
                'course_id' => null,
                'class_id'  => null,
            ];
            if (in_array($status, ['active', 'pending', 'cancelled'], true)) {
                $newData['status'] = $status;
            }
        } else {
            $courseModel = new CourseModel();
            $course = $courseModel->find($courseId);
            if (!$course) {
                $this->sendResponse(false, 'Khóa học không tồn tại.');
                return;
            }

            // Kiểm tra trùng khóa học: mỗi học viên chỉ được học 1 lớp trong mỗi khóa học
            if ($this->enrollmentModel->checkCourseConflict($studentId, $courseId, $id)) {
                $this->sendResponse(false, 'Lỗi: Học viên đã có một đăng ký đang học ở khóa học này rồi! Trong mỗi khóa học chỉ được đăng ký một lớp.');
                return;
            }

            $classModel = new ClassModel();
            if ($classId > 0) {
                $class = $classModel->find($classId);
                if (!$class || (int)$class['course_id'] !== $courseId) {
                    $this->sendResponse(false, 'Lớp học không hợp lệ hoặc không thuộc khóa học đã chọn.');
                    return;
                }

                // Kiểm tra trùng lớp học
                if ($this->enrollmentModel->checkClassConflict($studentId, $classId, $id)) {
                    $this->sendResponse(false, 'Lỗi: Học viên đã được đăng ký/đang học lớp này ở một đăng ký khác!');
                    return;
                }

                // Kiểm tra sĩ số lớp học (nếu chuyển sang lớp mới)
                if ($classId !== (int)($enrollment['class_id'] ?? 0)) {
                    $currentCount = $classModel->countStudents($classId);
                    if ($currentCount >= (int)($class['max_students'] ?? 30)) {
                        $this->sendResponse(false, 'Lỗi: Lớp học đã đạt sĩ số tối đa (' . ($class['max_students'] ?? 30) . ' học viên)!');
                        return;
                    }
                }

                $validationError = $this->enrollmentModel->validateEnrollment($studentId, $courseId, $classId, $id);
                if ($validationError) {
                    $this->sendResponse(false, $validationError);
                    return;
                }
            }

            $newData = [
                'course_id' => $courseId,
                'class_id'  => ($classId > 0) ? $classId : null
            ];

            if (in_array($status, ['active', 'pending', 'cancelled'], true)) {
                $newData['status'] = $status;
            } elseif ($classId > 0 || ($enrollment['status'] ?? '') !== 'active') {
                $newData['status'] = 'active';
            }
        }

        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $userModel = new UserModel();
            $student = $userModel->find($studentId);
            $studentName = $student['full_name'] ?? ("Học viên #" . $studentId);
            $oldCourse = !empty($enrollment['course_id']) ? (new CourseModel())->find((int)$enrollment['course_id']) : null;
            $oldClass = !empty($enrollment['class_id']) ? (new ClassModel())->find((int)$enrollment['class_id']) : null;
            $newClass = ($courseId > 0 && $classId > 0) ? (new ClassModel())->find($classId) : null;

            $extra = [
                'student_name'    => $studentName,
                'course_name'     => $course['name'] ?? 'Chưa xếp khóa học',
                'class_name'      => $newClass['name'] ?? 'Chưa xếp lớp',
                'old_course_name' => $oldCourse['name'] ?? 'Chưa xếp khóa học',
                'old_class_name'  => $oldClass['name'] ?? 'Chưa xếp lớp',
                'status'          => $newData['status'] ?? ($enrollment['status'] ?? 'active'),
            ];

            $changeModel = new ChangeRequestModel();
            $title = "Cập nhật đăng ký học #" . $id . " của " . $studentName;
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_ENROLLMENT,
                ChangeRequestModel::ACTION_UPDATE,
                (int)$id,
                $title,
                $enrollment,
                $newData,
                $extra,
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->sendResponse(true, 'Yêu cầu cập nhật đăng ký học đã được gửi và đang chờ Manager phê duyệt.');
            return;
        }

        $diff = AuditLogger::diff($enrollment, $newData);

        $this->enrollmentModel->update($id, $newData);

        audit_log(
            'ENROLLMENT_UPDATE',
            'Enrollment',
            "Cập nhật thông tin đăng ký học #" . $id . " (Học viên ID: {$studentId})",
            'Enrollment',
            (string)$id,
            $diff['old'],
            $diff['new']
        );

        $this->sendResponse(true, 'Cập nhật đăng ký thành công!');
    }

    private function sendResponse(bool $success, string $message): void {
        if ($this->isAjaxRequest()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => $success, 'message' => $message], JSON_UNESCAPED_UNICODE);
            exit;
        }

        if ($success) {
            $this->session->flash('success', $message);
        } else {
            $this->session->flash('error', $message);
        }
        $this->redirect('admin/enrollments');
    }

    public function delete(string $id): void {
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        if (!$this->verifyCsrf()) {
            if ($this->isAjaxRequest()) {
                header('Content-Type: application/json');
                http_response_code(419);
                echo json_encode(['success' => false, 'message' => 'Phiên làm việc hết hạn.']);
                exit;
            }
            $this->session->flash('error', 'Phiên làm việc hết hạn hoặc yêu cầu không hợp lệ.');
            $this->redirect('admin/enrollments');
            return;
        }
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

        $currentUser = $this->session->currentUser();
        if (($currentUser['role'] ?? '') === ROLE_ADMIN) {
            $student = (new UserModel())->find((int)($enrollment['student_id'] ?? 0));
            $studentName = $student['full_name'] ?? ("Học viên #" . ($enrollment['student_id'] ?? ''));
            $course = (new CourseModel())->find((int)($enrollment['course_id'] ?? 0));
            $class = !empty($enrollment['class_id']) ? (new ClassModel())->find((int)$enrollment['class_id']) : null;

            $extra = [
                'student_name' => $studentName,
                'course_name'  => $course['name'] ?? null,
                'class_name'   => $class['name'] ?? null,
            ];

            $changeModel = new ChangeRequestModel();
            $title = "Hủy/xóa đăng ký học #" . $id . " của " . $studentName;
            $changeModel->createRequest(
                ChangeRequestModel::ENTITY_ENROLLMENT,
                ChangeRequestModel::ACTION_DELETE,
                (int)$id,
                $title,
                $enrollment,
                null,
                $extra,
                (int)$currentUser['id'],
                $currentUser['full_name'] ?? 'Admin'
            );
            $this->sendResponse(true, 'Yêu cầu hủy/xóa đăng ký học đã được gửi và đang chờ Manager phê duyệt.');
            return;
        }

        audit_log(
            'ENROLLMENT_DELETE',
            'Enrollment',
            "Hủy/xóa đăng ký học #" . $id . " (Học viên ID: " . ($enrollment['student_id'] ?? '') . ")",
            'Enrollment',
            (string)$id,
            $enrollment,
            null
        );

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
