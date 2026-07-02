<?php
class ScheduleController extends Controller
{
    private ClassSessionModel $sessionModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_STUDENT, ROLE_ADMIN);
        $this->sessionModel = new ClassSessionModel();
    }

    public function index(): void
    {
        $studentId = $this->session->get('user_id');
        $rawSessions = $this->sessionModel->getByStudent($studentId);

        // --- Logic ngày tháng cho Custom Calendar ---
        $today = date('Y-m-d');
        $month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
        $year  = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

        if ($month < 1 || $month > 12) {
            $month = (int)date('m');
            $year = (int)date('Y');
        }

        $prevMonth = $month - 1;
        $prevYear  = $year;
        if ($prevMonth < 1) {
            $prevMonth = 12;
            $prevYear--;
        }

        $nextMonth = $month + 1;
        $nextYear  = $year;
        if ($nextMonth > 12) {
            $nextMonth = 1;
            $nextYear++;
        }

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        // Ngày đầu tiên của tháng là thứ mấy (1: Thứ 2, 7: Chủ Nhật)
        $startDow = (int)date('N', strtotime(sprintf('%04d-%02d-01', $year, $month)));

        // --- Gom nhóm dữ liệu theo ngày ---
        $scheduleData = [];
        foreach ($rawSessions as $session) {
            $date = $session['session_date'];
            
            $room = $session['room'] ?? '';
            $isOnline = preg_match('/(zoom|meet|teams|online)/i', $room);
            
            $scheduleData[$date][] = [
                'id'      => $session['id'],
                'course'  => $session['course_name'] . ' (' . $session['class_name'] . ')',
                'time'    => substr($session['start_time'], 0, 5) . ' - ' . substr($session['end_time'], 0, 5),
                'room'    => $room ?: 'Chưa xếp phòng',
                'teacher' => $session['teacher_name'] ?: 'Chưa phân công',
                'type'    => 'class', // Có thể mở rộng để chứa type 'exam', 'deadline'
                'status'  => $session['status'],
                'isOnline'=> $isOnline
            ];
        }

        $this->view('student/schedule/index', [
            'title'        => 'Lịch học của tôi',
            'currentUser'  => $this->session->currentUser(),
            'today'        => $today,
            'month'        => $month,
            'year'         => $year,
            'prevMonth'    => $prevMonth,
            'prevYear'     => $prevYear,
            'nextMonth'    => $nextMonth,
            'nextYear'     => $nextYear,
            'daysInMonth'  => $daysInMonth,
            'startDow'     => $startDow,
            'scheduleData' => $scheduleData
        ], 'student');
    }
}
