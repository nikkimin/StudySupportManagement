<?php
class ReportController extends Controller
{
    private ReportModel $reportModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireRole(ROLE_ADMIN, ROLE_MANAGER);
        $this->reportModel = new ReportModel();
    }

    public function index(): void
    {
        $preset = $_GET['date_preset'] ?? '';
        $startDate = null;
        $endDate = null;

        if ($preset === 'today') {
            $startDate = date('Y-m-d 00:00:00');
            $endDate = date('Y-m-d 23:59:59');
        } elseif ($preset === 'week') {
            $startDate = date('Y-m-d 00:00:00', strtotime('monday this week'));
            $endDate = date('Y-m-d 23:59:59', strtotime('sunday this week'));
        } elseif ($preset === 'month') {
            $startDate = date('Y-m-01 00:00:00');
            $endDate = date('Y-m-t 23:59:59');
        } elseif ($preset === 'custom') {
            $startInput = $_GET['start_date'] ?? '';
            $endInput = $_GET['end_date'] ?? '';
            if ($startInput && $endInput) {
                $startDate = date('Y-m-d 00:00:00', strtotime($startInput));
                $endDate = date('Y-m-d 23:59:59', strtotime($endInput));
            }
        }

        audit_log(
            'REPORT_VIEW',
            'Report',
            "Xem báo cáo thống kê chỉ số hoạt động trung tâm (" . ($preset ?: 'toàn thời gian') . ")",
            'Report',
            null,
            null,
            ['preset' => $preset, 'start_date' => $startDate, 'end_date' => $endDate]
        );

        $this->view('admin/reports/index', [
            'title' => 'Thống kê báo cáo',
            'currentUser' => $this->session->currentUser(),
            'report' => $this->reportModel->getDetailedReportStats($startDate, $endDate),
            'filters' => [
                'date_preset' => $preset,
                'start_date' => $_GET['start_date'] ?? '',
                'end_date' => $_GET['end_date'] ?? '',
            ]
        ], 'admin');
    }

    public function revenue(): void
    {
        $this->redirect('admin/reports');
    }

    public function students(): void
    {
        $this->redirect('admin/reports');
    }

    // ── GET admin/reports/compliance — Giám sát tuân thủ giảng viên ──
    public function compliance(): void
    {
        $attendanceModel = new AttendanceModel();
        $lessonModel     = new LessonModel();

        // Bộ lọc khoảng thời gian cho phần "Thống kê chuyên cần"
        $preset = $_GET['date_preset'] ?? 'month';
        $startDate = null;
        $endDate   = null;

        if ($preset === 'today') {
            $startDate = date('Y-m-d');
            $endDate   = date('Y-m-d');
        } elseif ($preset === 'week') {
            $startDate = date('Y-m-d', strtotime('monday this week'));
            $endDate   = date('Y-m-d', strtotime('sunday this week'));
        } elseif ($preset === 'month') {
            $startDate = date('Y-m-01');
            $endDate   = date('Y-m-t');
        } elseif ($preset === 'custom') {
            $startInput = $_GET['start_date'] ?? '';
            $endInput   = $_GET['end_date'] ?? '';
            if ($startInput && $endInput) {
                $startDate = date('Y-m-d', strtotime($startInput));
                $endDate   = date('Y-m-d', strtotime($endInput));
            }
        }

        $complianceAudit = $attendanceModel->getComplianceAudit();
        $notRecorded = array_values(array_filter($complianceAudit, fn($r) => (int) $r['attendance_count'] === 0));
        $lateRecorded = array_values(array_filter($complianceAudit, fn($r) => (int) $r['attendance_count'] > 0));

        $absenceStats = $attendanceModel->getAbsenceStatsByClass($startDate, $endDate);
        $contentGaps  = $lessonModel->getContentGapAlerts(7);
        $todayMonitor = $attendanceModel->getTodayAttendanceMonitor();

        audit_log(
            'COMPLIANCE_AUDIT_VIEW',
            'Report',
            "Xem báo cáo giám sát tuân thủ giảng viên",
            'Report',
            null,
            null,
            ['not_recorded_count' => count($notRecorded), 'late_recorded_count' => count($lateRecorded)]
        );

        $this->view('admin/reports/compliance', [
            'title'         => 'Giám sát tuân thủ giảng viên',
            'currentUser'   => $this->session->currentUser(),
            'notRecorded'   => $notRecorded,
            'lateRecorded'  => $lateRecorded,
            'absenceStats'  => $absenceStats,
            'contentGaps'   => $contentGaps,
            'todayMonitor'  => $todayMonitor,
            'filters'       => [
                'date_preset' => $preset,
                'start_date'  => $_GET['start_date'] ?? '',
                'end_date'    => $_GET['end_date'] ?? '',
            ],
        ], 'admin');
    }
}
