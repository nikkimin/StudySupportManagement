<?php
/**
 * StudentController - Dashboard học viên
 */
class StudentController extends Controller
{
    private EnrollmentModel $enrollmentModel;
    private ClassSessionModel $sessionModel;
    private ReportModel     $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
        
        $this->enrollmentModel = new EnrollmentModel();
        $this->sessionModel    = new ClassSessionModel();
        
        require_once __DIR__ . '/../models/ReportModel.php';
        $this->reportModel     = new ReportModel();
    }

    public function dashboard(): void
    {
        $studentId = (int)$this->session->get('user_id');

        $db = Database::getInstance();
        $userRow = $db->queryOne("SELECT created_at FROM users WHERE id = ?", [$studentId]);
        $currentUser = $this->session->currentUser();
        $currentUser['created_at'] = $userRow['created_at'] ?? null;

        $dateFilter = DateFilterHelper::parse($_GET);

        // Lời chào theo thời gian trong ngày
        $hour = (int)date('G');
        if ($hour < 12) {
            $greeting = 'Chào buổi sáng';
        } elseif ($hour < 18) {
            $greeting = 'Chào buổi chiều';
        } else {
            $greeting = 'Chào buổi tối';
        }

        // 1. Thu thập danh sách bài tập & Quiz cần làm kèm đếm ngược deadline
        require_once __DIR__ . '/../models/QuizModel.php';
        $quizModel = new QuizModel();
        $studentQuizzes = $quizModel->getActiveForStudent($studentId);
        
        $pendingTasks = [];
        $now = time();

        foreach ($studentQuizzes as $q) {
            $canTake = (int)$q['attempt_count'] < (int)$q['max_attempts'];
            $dueTs = !empty($q['due_date']) ? strtotime($q['due_date']) : null;
            $isExpired = $dueTs !== null && $dueTs < $now;

            if ($canTake && !$isExpired) {
                $urgency = 'normal';
                if ($dueTs === null) {
                    $dueTs = strtotime('+5 days 23:59:59');
                }
                $diffSec = $dueTs - $now;
                if ($diffSec < 86400) {
                    $hours = max(1, round($diffSec / 3600));
                    $badgeText = "Hết hạn trong {$hours} giờ";
                    $urgency = 'urgent';
                } elseif ($diffSec < 86400 * 3) {
                    $days = ceil($diffSec / 86400);
                    $badgeText = "Còn {$days} ngày";
                    $urgency = 'warning';
                } else {
                    $days = ceil($diffSec / 86400);
                    $badgeText = "Còn {$days} ngày (Hạn: " . date('d/m', $dueTs) . ")";
                    $urgency = 'normal';
                }

                $rawSkill = strtolower($q['skill_type'] ?? '');
                $titleLower = mb_strtolower($q['title'] ?? '', 'UTF-8');
                if (str_contains($titleLower, 'writing') || str_contains($titleLower, 'viết')) {
                    $skill = 'writing';
                } elseif (str_contains($titleLower, 'listening') || str_contains($titleLower, 'nghe')) {
                    $skill = 'listening';
                } elseif (str_contains($titleLower, 'reading') || str_contains($titleLower, 'đọc')) {
                    $skill = 'reading';
                } else {
                    $skill = !empty($rawSkill) && in_array($rawSkill, ['listening', 'reading', 'writing', 'speaking']) ? $rawSkill : 'reading';
                }

                $skillConfig = match($skill) {
                    'listening' => [
                        'skill_key'   => 'listening',
                        'skill_label' => 'Kỹ năng Nghe',
                        'short_label' => 'Nghe',
                        'icon'        => 'headphones',
                        'color'       => '#1565C0',
                        'bg'          => '#E3F2FD',
                        'badge_class' => 'bg-primary-subtle text-primary border border-primary-subtle',
                    ],
                    'writing' => [
                        'skill_key'   => 'writing',
                        'skill_label' => 'Kỹ năng Viết',
                        'short_label' => 'Viết',
                        'icon'        => 'edit_note',
                        'color'       => '#E65100',
                        'bg'          => '#FFF3E0',
                        'badge_class' => 'bg-warning-subtle text-dark border border-warning-subtle',
                    ],
                    default => [
                        'skill_key'   => 'reading',
                        'skill_label' => 'Kỹ năng Đọc',
                        'short_label' => 'Đọc',
                        'icon'        => 'menu_book',
                        'color'       => '#2E7D32',
                        'bg'          => '#E8F5E9',
                        'badge_class' => 'bg-success-subtle text-success border border-success-subtle',
                    ],
                };

                $pendingTasks[] = [
                    'id'            => (int)$q['id'],
                    'type'          => 'quiz',
                    'skill'         => $skillConfig['skill_key'],
                    'type_label'    => $skillConfig['skill_label'],
                    'short_label'   => $skillConfig['short_label'],
                    'badge_class'   => $skillConfig['badge_class'],
                    'icon'          => $skillConfig['icon'],
                    'icon_color'    => $skillConfig['color'],
                    'icon_bg'       => $skillConfig['bg'],
                    'title'         => $q['title'],
                    'class_name'    => $q['class_name'] ?? 'Lớp học',
                    'sub_info'      => ((int)($q['question_count'] ?? 0)) . ' câu hỏi · ' . ((int)($q['duration_minutes'] ?? 30)) . ' phút',
                    'due_date'      => $q['due_date'] ?? null,
                    'due_ts'        => $dueTs,
                    'badge_text'    => $badgeText,
                    'urgency'       => $urgency,
                    'diff_sec'      => $diffSec,
                    'url'           => url('student/quizzes/' . $q['id']),
                ];
            }
        }

        // Lấy thêm bài tập tự luận (Assignments) chưa nộp -> Kỹ năng Viết (Writing)
        $studentAssignments = $db->query(
            "SELECT a.id, a.title, a.due_date, a.max_score, cl.name AS class_name, u.full_name AS teacher_name
             FROM assignments a
             JOIN enrollments e ON e.class_id = a.class_id
             JOIN classes cl ON a.class_id = cl.id
             LEFT JOIN users u ON a.teacher_id = u.id
             WHERE e.student_id = ? AND e.status = 'active'
               AND a.id NOT IN (SELECT assignment_id FROM submissions WHERE student_id = ?)
               AND (a.due_date IS NULL OR a.due_date >= NOW())
             ORDER BY a.due_date ASC",
            [$studentId, $studentId]
        );

        foreach ($studentAssignments as $a) {
            $dueTs = !empty($a['due_date']) ? strtotime($a['due_date']) : strtotime('+5 days 23:59:59');
            $diffSec = $dueTs - $now;
            $urgency = 'normal';
            if ($diffSec < 86400) {
                $hours = max(1, round($diffSec / 3600));
                $badgeText = "Hết hạn trong {$hours} giờ";
                $urgency = 'urgent';
            } elseif ($diffSec < 86400 * 3) {
                $days = ceil($diffSec / 86400);
                $badgeText = "Còn {$days} ngày";
                $urgency = 'warning';
            } else {
                $days = ceil($diffSec / 86400);
                $badgeText = "Còn {$days} ngày (Hạn: " . date('d/m', $dueTs) . ")";
                $urgency = 'normal';
            }

            $pendingTasks[] = [
                'id'            => (int)$a['id'],
                'type'          => 'assignment',
                'skill'         => 'writing',
                'type_label'    => 'Kỹ năng Viết',
                'short_label'   => 'Viết',
                'badge_class'   => 'bg-warning-subtle text-dark border border-warning-subtle',
                'icon'          => 'edit_note',
                'icon_color'    => '#E65100',
                'icon_bg'       => '#FFF3E0',
                'title'         => $a['title'],
                'class_name'    => $a['class_name'] ?? 'Lớp học',
                'sub_info'      => 'GV: ' . ($a['teacher_name'] ?? 'Chưa phân công'),
                'due_date'      => $a['due_date'] ?? null,
                'due_ts'        => $dueTs,
                'badge_text'    => $badgeText,
                'urgency'       => $urgency,
                'diff_sec'      => $diffSec,
                'url'           => url('student/assignments/' . $a['id']),
            ];
        }

        // Sắp xếp bài tập theo độ khẩn cấp (hạn gần nhất lên đầu)
        usort($pendingTasks, function($a, $b) {
            return $a['diff_sec'] <=> $b['diff_sec'];
        });

        $pendingQuizzesCount = count($pendingTasks);
        
        // 2. Buổi học kế tiếp & Lịch 7 ngày tới
        $nextSession = $this->sessionModel->getNextSession($studentId);
        $upcomingSessions = $this->sessionModel->getUpcomingByStudent($studentId, 7);
        $myCourses = $this->enrollmentModel->getCoursesWithClass($studentId);

        // Định dạng lịch trình sắp tới
        $upcomingEvents = array_map(function($s) {
            $sessDate = strtotime($s['session_date']);
            $today = strtotime(date('Y-m-d'));
            $diffDays = (int)round(($sessDate - $today) / 86400);
            
            if ($diffDays === 0) {
                $dayLabel = 'Hôm nay';
            } elseif ($diffDays === 1) {
                $dayLabel = 'Ngày mai';
            } else {
                $dayLabel = date('d/m/Y', $sessDate);
            }

            return [
                'date_label'  => $dayLabel,
                'time'        => date('H:i', strtotime($s['start_time'])) . ' - ' . date('H:i', strtotime($s['end_time'])),
                'title'       => $s['class_name'] . ' · ' . $s['course_name'],
                'room'        => $s['room'] ?? 'Chưa xếp phòng',
                'teacher'     => $s['teacher_name'] ?? '',
                'session_date'=> $s['session_date'],
                'topic'       => $s['topic'] ?? '',
            ];
        }, $upcomingSessions);

        // 3. Chuyên cần & Đánh giá an toàn
        require_once __DIR__ . '/../models/AttendanceModel.php';
        $attModel = new AttendanceModel();
        $attSummary = $attModel->getStudentSummary($studentId);
        $totalAtt = (int)$attSummary['total'];
        $presentAtt = (int)$attSummary['present_count'];
        $absentAtt = (int)($attSummary['absent_count'] ?? 0);
        $lateAtt = (int)($attSummary['late_count'] ?? 0);
        $attendancePct = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100) : 100;

        $attendanceHealth = [
            'status'      => $attendancePct >= 85 ? 'safe' : ($attendancePct >= 75 ? 'warning' : 'danger'),
            'label'       => $attendancePct >= 85 ? 'Đạt chuẩn chuyên cần' : ($attendancePct >= 75 ? 'Cảnh báo vắng sắp chạm 20%' : 'Nguy cơ cấm thi do vắng nhiều'),
            'badge_class' => $attendancePct >= 85 ? 'bg-success text-white' : ($attendancePct >= 75 ? 'bg-warning text-dark' : 'bg-danger text-white'),
        ];

        // 4. Điểm TB tích lũy (GPA quy đổi về thang 9.0 chuẩn)
        $gpaRow = $db->queryOne("
            SELECT AVG(
                CASE 
                    WHEN score > 10.0 THEN (score / 100.0) * 9.0
                    WHEN score > 9.0 THEN (score / 10.0) * 9.0 
                    WHEN score < 0 THEN 0
                    ELSE score 
                END
            ) as avg_score FROM (
                SELECT score FROM submissions WHERE student_id = ? AND score IS NOT NULL
                UNION ALL
                SELECT score FROM quiz_attempts WHERE student_id = ? AND score IS NOT NULL
            ) as scores
        ", [$studentId, $studentId]);
        if ($gpaRow && $gpaRow['avg_score'] !== null) {
            $gpaVal = min(9.0, max(0.0, (float)$gpaRow['avg_score']));
            $gpa = number_format($gpaVal, 1);
        } else {
            $gpa = '—';
        }

        // 5. Phiếu đánh giá định kỳ mới nhất (4 kỹ năng: Listening, Reading, Writing, Speaking)
        $latestAssessment = $db->queryOne(
            "SELECT r.*, c.name AS class_name,
                    COALESCE(u.full_name, r.teacher_name, 'Giáo viên phụ trách') AS teacher_display_name,
                    u.avatar AS teacher_avatar
             FROM assessment_reports r
             JOIN classes c ON r.class_id = c.id
             LEFT JOIN users u ON c.teacher_id = u.id
             WHERE r.student_id = ?
             ORDER BY r.report_date DESC, r.created_at DESC
             LIMIT 1",
            [$studentId]
        );

        // Fallback: Bài nộp tự luận gần nhất nếu chưa có phiếu đánh giá
        $recentFeedbacks = [];
        if (!$latestAssessment) {
            $recentFeedbacks = $db->query(
                "SELECT s.id, s.score, s.feedback, s.graded_at, a.title, a.max_score,
                        'assignment' AS item_type, cl.name AS class_name, u.full_name AS teacher_name, u.avatar AS teacher_avatar
                 FROM submissions s
                 JOIN assignments a ON s.assignment_id = a.id
                 JOIN classes cl ON a.class_id = cl.id
                 LEFT JOIN users u ON a.teacher_id = u.id
                 WHERE s.student_id = ? AND s.score IS NOT NULL AND s.feedback IS NOT NULL AND TRIM(s.feedback) != ''
                 ORDER BY s.graded_at DESC
                 LIMIT 3",
                [$studentId]
            );
        }

        // 6. Lịch sử điểm số & Tiến trình học tập từ ReportModel
        $gradeHistory = $this->reportModel->getStudentGradeHistory($studentId);
        $currentClassId = !empty($myCourses[0]['class_id']) ? (int)$myCourses[0]['class_id'] : null;
        $progressPct = $this->reportModel->getStudentProgressPercentage($studentId, $currentClassId);

        // 7. Thông báo quan trọng & Kết quả phúc khảo điểm
        require_once __DIR__ . '/../models/NotificationModel.php';
        $notifModel = new NotificationModel();
        $unreadNotifications = $notifModel->getUnreadByUser($studentId);

        $this->view('student/dashboard', [
            'title'               => 'Dashboard | Học viên',
            'currentUser'         => $currentUser,
            'greeting'            => $greeting,
            'activeCourses'       => count($myCourses),
            'pendingQuizzes'      => $pendingQuizzesCount,
            'pendingTasks'        => $pendingTasks,
            'nextSession'         => $nextSession,
            'upcomingEvents'      => $upcomingEvents,
            'myCourses'           => $myCourses,
            'enrolledClasses'     => $myCourses,
            'attendance'          => $attendancePct,
            'attendanceStats'     => [
                'total'    => $totalAtt,
                'present'  => $presentAtt,
                'absent'   => $absentAtt,
                'late'     => $lateAtt,
                'pct'      => $attendancePct,
                'health'   => $attendanceHealth,
            ],
            'gpa'                 => $gpa,
            'currentCourse'       => !empty($myCourses) ? reset($myCourses) : null,
            'progress'            => $progressPct,
            'gradeHistory'        => $gradeHistory,
            'latestAssessment'    => $latestAssessment,
            'recentFeedbacks'     => $recentFeedbacks,
            'unreadNotifications' => $unreadNotifications,
            'parsedFilter'        => $dateFilter,
            'filters'             => [
                'date_preset'   => $dateFilter['preset'],
                'start_date'    => $dateFilter['raw_start'],
                'end_date'      => $dateFilter['raw_end'],
                'specific_date' => $dateFilter['specific_date'],
            ],
        ], 'student');
    }

    public function markNotificationRead(string $id): void
    {
        $this->requireRole(ROLE_STUDENT);
        $studentId = (int)$this->session->get('user_id');
        $notificationId = (int)$id;

        require_once __DIR__ . '/../models/NotificationModel.php';
        $notifModel = new NotificationModel();
        $ok = $notifModel->markAsRead($notificationId, $studentId);

        $this->json(['success' => $ok]);
    }

    public function markAllNotificationsRead(): void
    {
        $this->requireRole(ROLE_STUDENT);
        $studentId = (int)$this->session->get('user_id');

        require_once __DIR__ . '/../models/NotificationModel.php';
        $notifModel = new NotificationModel();
        $ok = $notifModel->markAllAsRead($studentId);

        $this->json(['success' => $ok]);
    }

    public function learningPath(): void
    {
        $studentId = (int)$this->session->get('user_id');
        $coursesPaths = $this->reportModel->getStudentAllLearningPaths($studentId);

        require_once __DIR__ . '/../models/AttendanceModel.php';
        $attModel = new AttendanceModel();
        $attendanceLog = $attModel->getByStudent($studentId);
        $attSummary = $attModel->getStudentSummary($studentId);

        $totalAtt = (int)($attSummary['total'] ?? 0);
        $presentAtt = (int)($attSummary['present_count'] ?? 0);
        $absentAtt = (int)($attSummary['absent_count'] ?? 0);
        $lateAtt = (int)($attSummary['late_count'] ?? 0);
        $attendancePct = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100) : 100;

        $attendanceStats = [
            'total'     => $totalAtt,
            'present'   => $presentAtt,
            'absent'    => $absentAtt,
            'late'      => $lateAtt,
            'pct'       => $attendancePct,
        ];

        $this->view('student/reports/learning_path', [
            'title'           => 'Lộ trình học tập & Chuyên cần',
            'currentUser'     => $this->session->currentUser(),
            'coursesPaths'    => $coursesPaths,
            'pathData'        => $coursesPaths[0] ?? [],
            'attendanceLog'   => $attendanceLog,
            'attendanceStats' => $attendanceStats,
        ], 'student');
    }

    public function analytics(): void
    {
        $studentId = (int)$this->session->get('user_id');

        // 1. Phân tích 4 kỹ năng IELTS (Listening, Reading, Writing, Speaking)
        $skillsData = $this->reportModel->getStudentSkillsBreakdown($studentId);

        // 2. Lịch sử điểm số & Tiến trình
        $myCourses = $this->enrollmentModel->getCoursesWithClass($studentId);
        $gradeHistory = $this->reportModel->getStudentGradeHistory($studentId);
        $currentClassId = !empty($myCourses[0]['class_id']) ? (int)$myCourses[0]['class_id'] : null;
        $progressPct = $this->reportModel->getStudentProgressPercentage($studentId, $currentClassId);

        // 3. Phân tích chuyên cần
        require_once __DIR__ . '/../models/AttendanceModel.php';
        $attModel = new AttendanceModel();
        $attSummary = $attModel->getStudentSummary($studentId);
        $attendanceLogs = $attModel->getByStudent($studentId);

        $totalAtt = (int)($attSummary['total'] ?? 0);
        $presentAtt = (int)($attSummary['present_count'] ?? 0);
        $absentAtt = (int)($attSummary['absent_count'] ?? 0);
        $lateAtt = (int)($attSummary['late_count'] ?? 0);
        $attendancePct = $totalAtt > 0 ? round(($presentAtt / $totalAtt) * 100) : 100;

        // 4. Phiếu đánh giá định kỳ (Assessment Reports)
        require_once __DIR__ . '/../models/AssessmentReportModel.php';
        $assModel = new AssessmentReportModel();
        $assessmentReports = $assModel->getFiltered('', $studentId);

        // 5. Thống kê bài nộp & điểm trung bình
        $db = Database::getInstance();
        require_once __DIR__ . '/../models/QuizModel.php';
        $quizModel = new QuizModel();
        $attempts = $quizModel->getStudentAttempts($studentId);
        $assignmentSubs = $db->query(
            "SELECT s.score, a.max_score
             FROM submissions s
             JOIN assignments a ON s.assignment_id = a.id
             WHERE s.student_id = ?",
            [$studentId]
        );

        $gradedScores = [];
        $passCount = 0;
        $totalSubmitted = 0;

        foreach ($attempts as $at) {
            if (!empty($at['submitted_at'])) {
                $totalSubmitted++;
                if ($at['score'] !== null) {
                    $rawScore = (float)$at['score'];
                    // Chuẩn hóa về thang 9.0 nếu điểm trước đây lưu hệ 10
                    $score9 = $rawScore > 9.0 ? round(($rawScore / 10.0) * 9.0, 1) : round($rawScore, 1);
                    $gradedScores[] = $score9;
                    $passScore = isset($at['pass_score']) && (float)$at['pass_score'] > 0 
                        ? ((float)$at['pass_score'] > 9.0 ? ((float)$at['pass_score'] / 10.0) * 9.0 : (float)$at['pass_score'])
                        : 4.5;
                    if ($score9 >= $passScore) {
                        $passCount++;
                    }
                }
            }
        }

        foreach ($assignmentSubs as $sub) {
            $totalSubmitted++;
            if ($sub['score'] !== null) {
                $rawScore = (float)$sub['score'];
                $maxScore = (float)($sub['max_score'] ?? 10.0);
                if ($maxScore > 10.0) {
                    $score9 = round(($rawScore / $maxScore) * 9.0, 1);
                    $passScore = 4.5;
                } elseif ($maxScore > 9.0) {
                    $score9 = round(($rawScore / $maxScore) * 9.0, 1);
                    $passScore = 4.5;
                } else {
                    $score9 = min(9.0, round($rawScore, 1));
                    $passScore = 4.5;
                }
                $gradedScores[] = $score9;
                if ($score9 >= $passScore) {
                    $passCount++;
                }
            }
        }

        $avgScore = !empty($gradedScores) ? round(array_sum($gradedScores) / count($gradedScores), 1) : 0.0;
        $gradesSummary = [
            'total'      => $totalSubmitted,
            'pass_count' => $passCount,
            'avg_score'  => $avgScore,
        ];

        $this->view('student/reports/analytics', [
            'title'             => 'Báo cáo năng lực & Phân tích 4 kỹ năng | Học viên',
            'currentUser'       => $this->session->currentUser(),
            'skillsData'        => $skillsData,
            'gradeHistory'      => $gradeHistory,
            'progress'          => $progressPct,
            'myCourses'         => $myCourses,
            'attendanceSummary' => [
                'total'    => $totalAtt,
                'present'  => $presentAtt,
                'absent'   => $absentAtt,
                'late'     => $lateAtt,
                'pct'      => $attendancePct,
                'is_safe'  => $attendancePct >= 80,
            ],
            'gradesSummary'     => $gradesSummary,
            'attendanceLogs'    => $attendanceLogs,
            'assessmentReports' => $assessmentReports,
        ], 'student');
    }
}
