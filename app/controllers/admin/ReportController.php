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
        $dateFilter = DateFilterHelper::parse($_GET);
        $startDate  = $dateFilter['start_date'];
        $endDate    = $dateFilter['end_date'];
        $preset     = $dateFilter['preset'];

        audit_log(
            'REPORT_VIEW',
            'Report',
            "Xem báo cáo thống kê chỉ số hoạt động trung tâm (" . ($dateFilter['label'] ?: 'toàn thời gian') . ")",
            'Report',
            null,
            null,
            ['preset' => $preset, 'start_date' => $startDate, 'end_date' => $endDate, 'label' => $dateFilter['label']]
        );

        // Chuẩn bị dữ liệu tuân thủ (để phục vụ việc gộp Tab Tuân thủ trong Hub Báo cáo)
        $attendanceModel = new AttendanceModel();
        $lessonModel     = new LessonModel();
        $complianceAudit = $attendanceModel->getComplianceAudit();
        $notRecorded     = array_values(array_filter($complianceAudit, fn($r) => (int) $r['attendance_count'] === 0));
        $lateRecorded    = array_values(array_filter($complianceAudit, fn($r) => (int) $r['attendance_count'] > 0));
        $absenceStats    = $attendanceModel->getAbsenceStatsByClass($startDate, $endDate);
        $contentGaps     = $lessonModel->getContentGapAlerts(7);
        $todayMonitor    = $attendanceModel->getTodayAttendanceMonitor();

        $this->view('admin/reports/index', [
            'title'        => 'Trung Tâm Báo Cáo & Thống Kê Học Vụ',
            'currentUser'  => $this->session->currentUser(),
            'report'       => $this->reportModel->getDetailedReportStats($startDate, $endDate),
            'overview'     => $this->reportModel->getOverviewStats($startDate, $endDate),
            'parsedFilter' => $dateFilter,
            'compliance'   => [
                'notRecorded'  => $notRecorded,
                'lateRecorded' => $lateRecorded,
                'absenceStats' => $absenceStats,
                'contentGaps'  => $contentGaps,
                'todayMonitor' => $todayMonitor,
            ],
            'filters'      => [
                'date_preset'   => $preset,
                'start_date'    => $dateFilter['raw_start'],
                'end_date'      => $dateFilter['raw_end'],
                'specific_date' => $dateFilter['specific_date'],
            ]
        ], 'admin');
    }

    public function revenue(): void
    {
        $prefix = hasRole(ROLE_MANAGER) ? 'manager' : 'admin';
        $this->redirect($prefix . '/reports');
    }

    public function students(): void
    {
        $prefix = hasRole(ROLE_MANAGER) ? 'manager' : 'admin';
        $this->redirect($prefix . '/reports#academicResultsSection');
    }

    public function getChartDataApi(): void
    {
        $metric = $_GET['metric'] ?? 'students';
        $range = $_GET['range'] ?? '1M';

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->reportModel->getDynamicChartData((string) $metric, (string) $range), JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── GET admin/reports/compliance — Giám sát tuân thủ giảng viên (Redirect sang Hub hoặc view) ──
    public function compliance(): void
    {
        $dateFilter = DateFilterHelper::parse($_GET);
        $startDate  = $dateFilter['start_date'];
        $endDate    = $dateFilter['end_date'];
        $preset     = $dateFilter['preset'];

        $attendanceModel = new AttendanceModel();
        $lessonModel     = new LessonModel();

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
            'parsedFilter'  => $dateFilter,
            'filters'       => [
                'date_preset'   => $preset,
                'start_date'    => $dateFilter['raw_start'],
                'end_date'      => $dateFilter['raw_end'],
                'specific_date' => $dateFilter['specific_date'],
            ],
        ], 'admin');
    }

    /**
     * GET admin/reports/export hoặc manager/reports/export
     * Xuất dữ liệu báo cáo thống kê chỉ số trung tâm ra file CSV (UTF-8 BOM)
     */
    public function export(): void
    {
        $dateFilter = DateFilterHelper::parse($_GET);
        $startDate  = $dateFilter['start_date'];
        $endDate    = $dateFilter['end_date'];
        $preset     = $dateFilter['preset'];

        $report = $this->reportModel->getDetailedReportStats($startDate, $endDate);

        audit_log(
            'REPORT_EXPORT',
            'Report',
            "Xuất báo cáo thống kê chỉ số hoạt động trung tâm ra file CSV (" . ($preset ?: 'toàn thời gian') . ")",
            'Report',
            null,
            null,
            ['preset' => $preset, 'start_date' => $startDate, 'end_date' => $endDate]
        );

        $filename = 'Bao_cao_trung_tam_' . date('Ymd_His') . '.csv';

        if (!headers_sent()) {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $filename . '"');
            header('Pragma: no-cache');
            header('Expires: 0');
        }

        $out = fopen('php://output', 'w');
        // Ghi UTF-8 BOM
        fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));

        fputcsv($out, ['BÁO CÁO THỐNG KÊ HOẠT ĐỘNG & CHỈ SỐ HỌC VỤ TRUNG TÂM']);
        fputcsv($out, ['Thời gian xuất:', date('d/m/Y H:i:s')]);
        fputcsv($out, ['Kỳ báo cáo:', $preset ? $preset : 'Toàn thời gian']);
        if ($startDate && $endDate) {
            fputcsv($out, ['Khoảng ngày:', date('d/m/Y', strtotime($startDate)) . ' - ' . date('d/m/Y', strtotime($endDate))]);
        }
        fputcsv($out, []); // Blank

        // 1. Chỉ số tổng quan
        fputcsv($out, ['1. CHỈ SỐ TỔNG QUAN HỆ THỐNG']);
        fputcsv($out, ['Chỉ số', 'Giá trị']);
        $overview = $report['overview'] ?? [];
        fputcsv($out, ['Tổng số người dùng', $overview['total_users'] ?? 0]);
        fputcsv($out, ['Tổng số học viên', $overview['total_students'] ?? 0]);
        fputcsv($out, ['Tổng số giảng viên', $overview['total_teachers'] ?? 0]);
        fputcsv($out, ['Tổng số lớp đang mở', $overview['total_active_classes'] ?? 0]);
        fputcsv($out, ['Tổng lượt ghi danh (Enrollments)', $overview['total_enrollments'] ?? 0]);
        fputcsv($out, ['Tỷ lệ đạt trung bình (Pass Rate)', ($overview['pass_rate'] ?? 0) . '%']);
        fputcsv($out, ['Tỷ lệ chuyên cần trung bình (Attendance Rate)', ($overview['attendance_rate'] ?? 0) . '%']);
        fputcsv($out, []);

        // 2. Chuyên cần
        fputcsv($out, ['2. THỐNG KÊ ĐIỂM DANH CHUYÊN CẦN']);
        fputcsv($out, ['Trạng thái', 'Số lượt', 'Tỷ lệ']);
        $academic = $report['academic'] ?? [];
        $att = $academic['attendance'] ?? [];
        $totalAtt = max(1, $att['total'] ?? 0);
        fputcsv($out, ['Có mặt (Present)', $att['present'] ?? 0, round((($att['present'] ?? 0) / $totalAtt) * 100, 1) . '%']);
        fputcsv($out, ['Đi học muộn (Late)', $att['late'] ?? 0, round((($att['late'] ?? 0) / $totalAtt) * 100, 1) . '%']);
        fputcsv($out, ['Vắng mặt (Absent)', $att['absent'] ?? 0, round((($att['absent'] ?? 0) / $totalAtt) * 100, 1) . '%']);
        fputcsv($out, ['Tổng số lượt điểm danh', $att['total'] ?? 0, '100%']);
        fputcsv($out, []);

        // 3. Khóa học
        fputcsv($out, ['3. PHÂN TÍCH KHÓA HỌC']);
        fputcsv($out, ['Mã khóa', 'Tên khóa học', 'Số lớp', 'Học viên']);
        foreach (($report['course_analytics'] ?? []) as $ca) {
            fputcsv($out, [
                $ca['id'] ?? '',
                $ca['name'] ?? '',
                $ca['class_count'] ?? 0,
                $ca['student_count'] ?? 0
            ]);
        }

        fclose($out);
        if (php_sapi_name() !== 'cli') {
            exit;
        }
    }
}

