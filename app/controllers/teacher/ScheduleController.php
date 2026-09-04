<?php
class ScheduleController extends Controller
{
    private ClassSessionModel $sessionModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_TEACHER, ROLE_ADMIN);
        $this->sessionModel = new ClassSessionModel();
    }

    public function index(): void
    {
        $teacherId = (int) $this->session->get('user_id');
        
        // Use the new getByTeacher method (which we need to add to ClassSessionModel if it doesn't exist)
        // Wait, I only added getTodayByTeacher earlier! Let's add getByTeacher to ClassSessionModel.
        $rawSessions = $this->sessionModel->getByTeacher($teacherId);

        // --- Logic ngày tháng cho Custom Calendar ---
        $today = date('Y-m-d');
        $month = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('m');
        $year  = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

        if ($month < 1 || $month > 12) {
            $month = (int)date('m');
            $year = (int)date('Y');
        }

        $prevMonth = $month - 1;//tính tháng trước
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

        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);//lấy số ngày trong tháng
        $startDow = (int)date('N', strtotime(sprintf('%04d-%02d-01', $year, $month)));

        // --- Gom nhóm dữ liệu theo ngày ---
        $scheduleData = [];
        foreach ($rawSessions as $session) {
            $date = $session['session_date'];
            
            $room = $session['room'] ?? '';
            $isOnline = preg_match('/(zoom|meet|teams|online)/i', $room);
            $shiftInfo = ClassSessionModel::getShiftInfo($session['start_time'] ?? '', $session['end_time'] ?? '');
            $sessionNum = (int)($session['session_num'] ?? 1);
            $rawStatus = $session['lesson_status'] === 'taught'
                ? 'completed'
                : ($session['lesson_status'] ?: $session['status']);
            if ($rawStatus === 'taught') {
                $rawStatus = 'completed';
            }
            
            $attCheck = ClassSessionModel::canTakeAttendance($date, $session['start_time'] ?? '');

            $scheduleData[$date][] = [
                'id'                  => $session['id'],
                'class_id'            => $session['class_id'],
                'course_name'         => $session['course_name'],
                'class_name'          => $session['class_name'],
                'course_level'        => (!empty($session['entry_score']) || !empty($session['target_score'])) ? ($session['entry_score'] . ' - ' . $session['target_score']) : 'N/A',
                'class_schedule'      => $session['class_schedule'] ?: 'Chưa xếp lịch',
                'time'                => substr($session['start_time'], 0, 5) . ' - ' . substr($session['end_time'], 0, 5),
                'room'                => $room ?: 'Chưa xếp phòng',
                'teacher'             => 'Lớp của bạn',
                'status'              => $rawStatus,
                'session_num'         => $sessionNum,
                'shift_name'          => $shiftInfo['shift_name'],
                'shift_time'          => $shiftInfo['shift_time'],
                'shift_label'         => $shiftInfo['full_label'],
                'start_time'          => $session['start_time'],
                'topic'               => $session['topic'] ?: 'Chưa có bài học',
                'isOnline'            => $isOnline,
                'can_take_attendance' => $attCheck['allowed'],
                'attendance_message'  => $attCheck['message'],
            ];
        }

        $this->view('teacher/schedule/index', [
            'title'        => 'Lịch dạy của tôi',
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
        ], 'teacher');
    }
}
