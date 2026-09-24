<?php
/**
 * Teacher\GradeController - Sổ điểm tổng hợp
 */
class GradeController extends Controller
{
    private GradeModel $gradeModel;
    private ClassModel $classModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN, ROLE_MANAGER);
        $this->gradeModel = new GradeModel();
        $this->classModel = new ClassModel();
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

    private function getRolePrefix(): string
    {
        $role = $this->session->currentUser()['role'] ?? '';
        if ($role === ROLE_ADMIN) return 'admin';
        if ($role === ROLE_MANAGER) return 'manager';
        return 'teacher';
    }

    // GET teacher/grades — Sổ điểm tổng quan (Danh sách các lớp)
    public function overview(): void
    {
        $teacherId = (int) $this->session->currentUser()['id'];
        
        $classesOverview = $this->isAdmin()
            ? $this->gradeModel->getTeacherClassesOverview(null)
            : $this->gradeModel->getTeacherClassesOverview($teacherId);

        $this->view('teacher/grades/overview', [
            'title'       => 'Sổ điểm | Lớp học',
            'currentUser' => $this->session->currentUser(),
            'classes'     => $classesOverview,
            'rolePrefix'  => $this->getRolePrefix(),
        ], $this->getLayout());
    }

    // GET teacher/grades/{classId} — Chi tiết sổ điểm của lớp
    public function index(string $classId): void
    {
        $classId = (int)$classId;
        $class = $this->classModel->find($classId);
        $role = $this->session->get('user_role');
        $isAdminOrManager = in_array($role, [ROLE_ADMIN, ROLE_MANAGER], true);
        
        if (!$class || (!$isAdminOrManager && (int)$class['teacher_id'] !== (int)$this->session->currentUser()['id'])) {
            $this->redirect(($this->isAdmin() ? $this->getRolePrefix() : 'teacher') . '/grades');
            return;
        }

        $studentsData = $this->gradeModel->getClassGradesSummary($classId);
        
        // Thống kê
        $alarmThreshold = 5.0;
        $alarmCount = 0;
        $gradedCount = 0;
        $passCount = 0;

        foreach ($studentsData as $st) {
            if ($st['avg_total_score'] !== null) {
                $gradedCount++;
                if ($st['avg_total_score'] >= $alarmThreshold) {
                    $passCount++;
                } else {
                    $alarmCount++;
                }
            }
        }

        $passRate = $gradedCount > 0 ? round(($passCount / $gradedCount) * 100) : 0;

        $this->view('teacher/grades/index', [
            'title'       => 'Sổ điểm chi tiết | ' . e($class['name']),
            'currentUser' => $this->session->currentUser(),
            'class'       => $class,
            'students'    => $studentsData,
            'gradedCount' => $gradedCount,
            'passRate'    => $passRate,
            'alarmCount'  => $alarmCount,
            'alarmThreshold' => $alarmThreshold,
            'rolePrefix'  => $this->getRolePrefix(),
        ], $this->getLayout());
    }

    /**
     * GET teacher/grades/{classId}/export
     * Xuất danh sách bảng điểm chi tiết của lớp ra file CSV (UTF-8 BOM cho Excel)
     */
    public function export(string $classId): void
    {
        $classId = (int)$classId;
        $class = $this->classModel->find($classId);
        $user = $this->session->currentUser();
        $isTeacher = ($user['role'] ?? '') === ROLE_TEACHER;
        
        if (!$class || ($isTeacher && (int)$class['teacher_id'] !== (int)$user['id'])) {
            $this->redirect(($this->isAdmin() ? $this->getRolePrefix() : 'teacher') . '/grades');
            return;
        }

        $studentsData = $this->gradeModel->getClassGradesSummary($classId);
        $classNameClean = preg_replace('/[^a-zA-Z0-9_-]/', '_', $class['name'] ?? 'lop');
        $filename = 'Bang_diem_' . $classNameClean . '_' . date('Ymd_His') . '.csv';

        if (!headers_sent()) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Expires: 0');
        }

        $out = fopen('php://output', 'w');
        // Ghi UTF-8 BOM để Excel hiển thị đúng tiếng Việt
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        // Tiêu đề bảng điểm
        fputcsv($out, ['BẢNG ĐIỂM CHI TIẾT - ' . ($class['name'] ?? '')]);
        fputcsv($out, ['Thời gian xuất:', date('d/m/Y H:i:s')]);
        fputcsv($out, ['Tổng số học viên:', count($studentsData)]);
        fputcsv($out, []); // Dòng trống

        // Headers
        fputcsv($out, [
            'STT',
            'Mã học viên',
            'Họ và tên',
            'Email',
            'Điểm Nghe (Listening)',
            'Điểm Đọc (Reading)',
            'Điểm Viết (Writing)',
            'Điểm Trung bình',
            'Xếp loại / Đánh giá'
        ]);

        $stt = 1;
        foreach ($studentsData as $st) {
            $avgTotal = $st['avg_total_score'] !== null ? round((float)$st['avg_total_score'], 1) : null;
            $rating = 'Chưa có điểm';
            if ($avgTotal !== null) {
                if ($avgTotal < 5.0) {
                    $rating = 'Báo động (< 5.0)';
                } elseif ($avgTotal >= 8.0) {
                    $rating = 'Giỏi (>= 8.0)';
                } elseif ($avgTotal >= 6.5) {
                    $rating = 'Khá (6.5 - 7.9)';
                } else {
                    $rating = 'Trung bình (5.0 - 6.4)';
                }
            }

            fputcsv($out, [
                $stt++,
                'HV' . str_pad((string)($st['student_id'] ?? $st['id']), 4, '0', STR_PAD_LEFT),
                $st['full_name'] ?? $st['name'] ?? '',
                $st['email'] ?? '',
                $st['avg_listening'] !== null ? number_format((float)$st['avg_listening'], 1) : '—',
                $st['avg_reading'] !== null ? number_format((float)$st['avg_reading'], 1) : '—',
                $st['avg_writing'] !== null ? number_format((float)$st['avg_writing'], 1) : '—',
                $avgTotal !== null ? number_format($avgTotal, 1) : '—',
                $rating
            ]);
        }

        fclose($out);
        if (php_sapi_name() !== 'cli') {
            exit;
        }
    }

    // POST teacher/grades/save — (placeholder)
    public function save(): void
    {
        $this->redirect('teacher/grades');
    }
}
