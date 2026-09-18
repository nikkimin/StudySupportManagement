<?php
/**
 * Student Reports - 4 Skills Analytics & Competency Report (Listening, Reading, Writing, Speaking)
 * 
 * @var array $currentUser
 * @var array $skillsData
 * @var array $gradeHistory
 * @var int   $progress
 * @var array $myCourses
 * @var array $attendanceSummary
 * @var array $attendanceLogs
 * @var array $assessmentReports
 */

$currentUser       = $currentUser ?? [];
$skillsData        = $skillsData ?? ['target_band' => 6.5, 'overall_band' => 6.0, 'skills' => []];
$targetBand        = $skillsData['target_band'] ?? 6.5;
$overallBand       = $skillsData['overall_band'] ?? 6.0;
$skills            = $skillsData['skills'] ?? [];
$courseInfo        = $skillsData['course'] ?? [];
$gradeHistory      = $gradeHistory ?? ['listening' => [], 'reading' => [], 'writing' => [], 'speaking' => []];
$progress          = $progress ?? 0;
$myCourses         = $myCourses ?? [];
$attendanceSummary = $attendanceSummary ?? ['total' => 0, 'present' => 0, 'absent' => 0, 'late' => 0, 'pct' => 100, 'is_safe' => true];
$attendanceLogs    = $attendanceLogs ?? [];
$assessmentReports = $assessmentReports ?? [];
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
/* ─── Print / Export Styles ─── */
@media print {
    .student-sidebar, .student-topbar, .student-footer, .no-print {
        display: none !important;
    }
    .student-main-wrapper {
        margin-left: 0 !important;
        padding: 0 !important;
    }
    .card-custom {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}

.report-hero-card {
    background: linear-gradient(135deg, #0d1c38 0%, #16538E 60%, #1a497a 100%);
    border-radius: 20px;
    color: #ffffff;
    padding: 30px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(13, 28, 56, 0.15);
}
.report-hero-glow {
    position: absolute;
    width: 280px;
    height: 280px;
    background: radial-gradient(circle, rgba(244, 152, 25, 0.3) 0%, rgba(244, 152, 25, 0) 70%);
    top: -80px;
    right: -40px;
    border-radius: 50%;
    pointer-events: none;
}

.skill-mini-card {
    background: var(--surface-container-lowest);
    border: 1px solid var(--outline-variant);
    border-radius: 16px;
    padding: 20px;
    transition: transform 0.2s, border-color 0.2s;
}
.skill-mini-card:hover {
    transform: translateY(-3px);
    border-color: var(--primary);
}

.score-badge-circle {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    line-height: 1;
}

.attendance-gauge-box {
    border-radius: 16px;
    background: var(--surface-container-low);
    padding: 20px;
}
</style>

<!-- ══════════════════════════════════════════
     0. UNIFIED TAB NAVIGATION (HỒ SƠ HỌC TẬP)
══════════════════════════════════════════ -->
<div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3 no-print">
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('student/reports/analytics') ?>" class="btn btn-primary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">radar</span>
            <span>Năng lực 4 kỹ năng</span>
        </a>
        <a href="<?= url('student/reports/learning-path') ?>" class="btn btn-outline-secondary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">route</span>
            <span>Lộ trình &amp; Chuyên cần</span>
        </a>
        <a href="<?= url('student/grades') ?>" class="btn btn-outline-secondary rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" style="font-size: 0.88rem;">
            <span class="material-symbols-outlined fs-6">military_tech</span>
            <span>Bảng điểm chi tiết</span>
        </a>
    </div>
    <div>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary fw-bold rounded-pill px-3 py-1.5 shadow-xs d-inline-flex align-items-center gap-1">
            <span class="material-symbols-outlined fs-6">print</span>
            <span>In / Xuất PDF</span>
        </button>
    </div>
</div>

<!-- Bộ lọc thời gian Time Travel -->
<?php
$parsedFilter = $parsedFilter ?? DateFilterHelper::parse($_GET);
require BASE_PATH . '/app/views/partials/date_filter_bar.php';
?>

<!-- ══════════════════════════════════════════
     1. REPORT HEADER & HERO
══════════════════════════════════════════ -->
<div class="report-hero-card mb-4 position-relative">
    <div class="report-hero-glow"></div>
    <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
        <div class="col-12 col-lg-8">
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-white bg-opacity-10 mb-3 border border-white border-opacity-20">
                <span class="material-symbols-outlined text-warning fs-6">radar</span>
                <span class="small fw-semibold text-white-50">BÁO CÁO NĂNG LỰC HỌC TẬP</span>
            </div>
            <p class="text-white-50 mb-0" style="max-width: 620px; line-height: 1.6; font-size: 0.95rem;">
                Học viên: <strong class="text-white"><?= e($currentUser['full_name'] ?? 'Học viên') ?></strong> 
                <?php if (!empty($courseInfo['name'])): ?>
                    · Khóa: <span class="text-white"><?= e($courseInfo['name']) ?></span>
                <?php endif; ?>
                <?php if (!empty($skillsData['has_assessment'])): ?>
                    · <span class="badge bg-warning-subtle text-dark border border-warning-subtle small fw-bold">Điểm 4 kỹ năng lấy từ Phiếu đánh giá mới nhất (<?= !empty($skillsData['latest_assessment']['report_date']) ? date('d/m/Y', strtotime($skillsData['latest_assessment']['report_date'])) : date('d/m/Y', strtotime($skillsData['latest_assessment']['created_at'])) ?>)</span>
                <?php else: ?>
                    · <span class="badge bg-info-subtle text-dark border border-info-subtle small fw-bold">Điểm 4 kỹ năng tổng hợp từ bài tập & bài kiểm tra</span>
                <?php endif; ?>
            </p>
        </div>

        <div class="col-12 col-lg-4 text-lg-end d-flex flex-column align-items-lg-end gap-2">
            <div class="d-flex align-items-center gap-3 bg-white bg-opacity-10 p-3 rounded-4 border border-white border-opacity-20">
                <div>
                    <span class="small text-white-50 d-block">Target Band</span>
                    <span class="fw-bold fs-4 text-warning"><?= format_ielts_score($targetBand) ?></span>
                </div>
                <div class="border-start border-white border-opacity-25 ps-3">
                    <span class="small text-white-50 d-block">Overall Ước tính</span>
                    <span class="fw-bold fs-4 text-white"><?= format_ielts_score($overallBand) ?></span>
                </div>
            </div>
            <button onclick="window.print()" class="btn btn-sm btn-light fw-bold rounded-pill px-3 py-2 shadow-sm text-primary no-print d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">print</span>
                <span>In / Xuất báo cáo</span>
            </button>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     2. 4 SKILLS RADAR & BREAKDOWN
══════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Cột 1: Radar Chart 4 Kỹ Năng -->
    <div class="col-12 col-xl-5">
        <div class="card-custom p-4 border-0 shadow-sm rounded-4 h-100 d-flex flex-column justify-content-between" style="background: var(--surface-container-lowest);">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary-custom">radar</span>
                        Biểu đồ Radar 4 Kỹ năng
                    </h5>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-1 small fw-bold">
                        IELTS Band 0 - 9.0
                    </span>
                </div>
                
                <div style="height: 280px;" class="d-flex align-items-center justify-content-center">
                    <canvas id="skillsRadarChart"></canvas>
                </div>
            </div>

            <div class="pt-3 border-top mt-3 d-flex align-items-center justify-content-around text-center">
                <div>
                    <span class="small text-outline d-block">Điểm mạnh nhất</span>
                    <strong class="text-success fs-6">
                        <?php
                        $maxSkill = 'Listening';
                        $maxVal = -1;
                        foreach ($skills as $k => $s) {
                            if ($s['band'] > $maxVal) {
                                $maxVal = $s['band'];
                                $maxSkill = $k;
                            }
                        }
                        echo e($skills[$maxSkill]['name'] ?? $maxSkill) . " (" . format_ielts_score($maxVal) . ")";
                        ?>
                    </strong>
                </div>
                <div class="border-start ps-3">
                    <span class="small text-outline d-block">Cần bứt phá</span>
                    <strong class="text-danger fs-6">
                        <?php
                        $minSkill = 'Writing';
                        $minVal = 99;
                        foreach ($skills as $k => $s) {
                            if ($s['band'] < $minVal) {
                                $minVal = $s['band'];
                                $minSkill = $k;
                            }
                        }
                        echo e($skills[$minSkill]['name'] ?? $minSkill) . " (" . format_ielts_score($minVal) . ")";
                        ?>
                    </strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Cột 2: Chi tiết 4 Kỹ Năng -->
    <div class="col-12 col-xl-7">
        <div class="d-flex flex-column gap-3">
            <?php 
            $skillIcons = [
                'Listening' => ['icon' => 'headphones', 'color' => '#1565C0', 'bg' => '#E3F2FD', 'source' => 'Bài tập & Quiz Nghe', 'link' => url('student/quizzes?skill_type=listening')],
                'Reading'   => ['icon' => 'menu_book',   'color' => '#2E7D32', 'bg' => '#E8F5E9', 'source' => 'Bài tập & Test Đọc', 'link' => url('student/quizzes?skill_type=reading')],
                'Writing'   => ['icon' => 'edit_note',   'color' => '#E65100', 'bg' => '#FFF3E0', 'source' => 'Bài viết & Tự luận', 'link' => url('student/quizzes?skill_type=writing')],
                'Speaking'  => ['icon' => 'record_voice_over', 'color' => '#7B1FA2', 'bg' => '#F3E5F5', 'source' => 'Phiếu đánh giá định kỳ GV', 'link' => '#assessmentReportsSection'],
            ];
            foreach ($skills as $key => $s): 
                $cfg = $skillIcons[$key] ?? ['icon' => 'star', 'color' => '#1565C0', 'bg' => '#E3F2FD', 'source' => '', 'link' => '#'];
                $isTargetAchieved = $s['band'] >= $s['target'];
                $sourceLabel = $s['source'] ?? $cfg['source'];
                $isAssessment = str_contains($sourceLabel, 'đánh giá');
                $cardLink = $isAssessment ? '#assessmentReportsSection' : ($cfg['link'] ?? '#');
            ?>
            <div class="skill-mini-card hover-elevate cursor-pointer" style="cursor: pointer;" onclick="if('<?= $cardLink ?>'.startsWith('#')) { document.querySelector('<?= $cardLink ?>')?.scrollIntoView({ behavior: 'smooth' }); } else { window.location.href='<?= $cardLink ?>'; }">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="score-badge-circle flex-shrink-0" style="background: <?= $cfg['bg'] ?>; color: <?= $cfg['color'] ?>;">
                            <span class="material-symbols-outlined fs-5"><?= $cfg['icon'] ?></span>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h6 class="fw-bold text-dark mb-0 fs-6"><?= e($s['name']) ?></h6>
                                <span class="badge bg-light text-secondary border px-2 py-0.5" style="font-size: 0.68rem; font-weight: 600;">
                                    <?= e($sourceLabel) ?>
                                </span>
                            </div>
                            <span class="small text-outline">Đã thực hiện: <?= (int)$s['test_count'] ?> <?= $isAssessment ? 'phiếu đánh giá' : 'bài / lần đánh giá' ?></span>
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end">
                            <span class="small text-outline d-block"><?= $isAssessment ? 'Band đánh giá' : 'Band ước tính' ?></span>
                            <span class="fw-bolder fs-5 <?= $isTargetAchieved ? 'text-success' : 'text-primary' ?>">
                                <?= format_ielts_score($s['band']) ?>
                            </span>
                            <span class="small text-outline">/ Target <?= format_ielts_score($s['target']) ?></span>
                        </div>
                        <span class="badge <?= $isTargetAchieved ? 'bg-success text-white' : 'bg-warning text-dark' ?> rounded-pill px-3 py-2 fw-bold" style="font-size: 0.72rem;">
                            <?= e($s['evaluation']) ?>
                        </span>
                    </div>
                </div>

                <div class="p-2 px-3 rounded-3 bg-body-tertiary mt-2 small text-outline border-start border-3" style="border-color: <?= $cfg['color'] ?> !important;">
                    <span class="fw-semibold text-dark">Gợi ý lộ trình:</span> <?= e($s['suggestion']) ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     3. SCORE EVOLUTION & ATTENDANCE
══════════════════════════════════════════ -->
<div class="row g-4 mb-4">
    <!-- Cột 1: Lịch sử điểm số 4 kỹ năng theo thời gian -->
    <div class="col-12 col-xl-7">
        <div id="scoreEvolutionSection" class="card-custom p-4 border-0 shadow-sm rounded-4 h-100" style="background: var(--surface-container-lowest);">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary-custom">timeline</span>
                    Xu hướng tiến bộ qua các kỳ kiểm tra & Đánh giá
                </h5>
                <a href="<?= url('student/grades') ?>" class="text-decoration-none fw-bold text-primary-custom small">
                    Xem tất cả bài nộp
                </a>
            </div>
            <div style="height: 220px;">
                <canvas id="scoreEvolutionChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Cột 2: Báo cáo Chuyên cần & Kết quả Học tập (Bento Hero & KPI Mini Cards) -->
    <div class="col-12 col-xl-5">
        <div id="attendanceSection" class="card-custom p-4 border-0 shadow-sm rounded-4 h-100 d-flex flex-column justify-content-between" style="background: var(--surface-container-lowest);">
            <div>
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="fw-bolder mb-0 d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary-custom">how_to_reg</span>
                        Ý thức & Năng lực Học tập
                    </h5>
                    <span class="badge <?= $attendanceSummary['is_safe'] ? 'bg-success text-white' : 'bg-danger text-white' ?> rounded-pill px-3 py-1 fw-bold small">
                        <?= $attendanceSummary['is_safe'] ? 'Đạt chuẩn dự thi' : 'Cảnh báo vắng' ?>
                    </span>
                </div>
                <p class="text-outline small mb-3">Quy chuẩn xét duyệt: Tham gia tối thiểu <strong>80%</strong> số ca học và hoàn thành bài tập định kỳ.</p>

                <!-- Bento Hero Card Chuyên Cần -->
                <div class="p-3 rounded-4 mb-3 text-white position-relative overflow-hidden shadow-sm" style="background: linear-gradient(135deg, #1565C0 0%, #0D47A1 100%);">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="text-white-50 small fw-bold text-uppercase" style="letter-spacing: .05em; font-size: 0.72rem;">Chuyên cần toàn khóa</span>
                        <span class="badge bg-white text-primary rounded-pill px-2 py-0 fw-bold small">
                            <?= $attendanceSummary['pct'] >= 80 ? 'Tốt' : 'Cần chú ý' ?>
                        </span>
                    </div>
                    <div class="d-flex align-items-baseline gap-2 mb-2">
                        <h2 class="display-6 fw-extrabold mb-0 text-white"><?= $attendanceSummary['pct'] ?>%</h2>
                        <span class="text-white-50 small">tỷ lệ hiện diện</span>
                    </div>
                    <div class="progress mb-3" style="height: 6px; background: rgba(255,255,255,0.25); border-radius: 4px;">
                        <div class="progress-bar bg-white" style="width: <?= min(100, $attendanceSummary['pct']) ?>%;"></div>
                    </div>
                    <div class="d-flex justify-content-between text-center pt-2 border-top border-white border-opacity-10 small">
                        <div>
                            <div class="text-white-50 extra-small">Có mặt</div>
                            <div class="fw-bold text-white fs-6"><?= (int)$attendanceSummary['present'] ?></div>
                        </div>
                        <div class="border-start border-white border-opacity-10"></div>
                        <div>
                            <div class="text-white-50 extra-small">Đi muộn</div>
                            <div class="fw-bold text-warning fs-6"><?= (int)$attendanceSummary['late'] ?></div>
                        </div>
                        <div class="border-start border-white border-opacity-10"></div>
                        <div>
                            <div class="text-white-50 extra-small">Vắng mặt</div>
                            <div class="fw-bold text-white-50 fs-6"><?= (int)$attendanceSummary['absent'] ?></div>
                        </div>
                    </div>
                </div>

                <!-- Bento 2 Mini Cards: Bài đạt & Điểm trung bình -->
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="p-3 rounded-3 border-start border-4 border-success h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                            <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Bài đạt chuẩn</span>
                            <div class="h4 mb-0 fw-extrabold text-success mt-1">
                                <?= (int)($gradesSummary['pass_count'] ?? 0) ?><small class="fs-6 fw-normal text-outline">/<?= (int)($gradesSummary['total'] ?? 0) ?></small>
                            </div>
                            <span class="extra-small text-outline" style="font-size: .7rem;">(≥ 4.5 hoặc Đạt)</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 rounded-3 border-start border-4 border-warning h-100 hover-elevate transition-all" style="background: var(--surface-container-low);">
                            <span class="text-outline text-uppercase fw-bold" style="font-size: .68rem;">Điểm TB tích lũy</span>
                            <div class="h4 mb-0 fw-extrabold text-warning-emphasis mt-1">
                                <?= number_format((float)($gradesSummary['avg_score'] ?? 0), 1) ?><small class="fs-6 fw-normal text-outline">/9.0</small>
                            </div>
                            <span class="extra-small text-outline" style="font-size: .7rem;">Thang điểm Band 9.0</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-top mt-2">
                <a href="<?= url('student/reports/learning-path') ?>#paneAttendance" class="btn btn-sm btn-light w-100 rounded-pill fw-bold text-primary py-2 d-flex align-items-center justify-content-center gap-1">
                    <span>Xem chuyên cần chi tiết</span>
                    <span class="material-symbols-outlined fs-6">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════
     4. PHIẾU ĐÁNH GIÁ ĐỊNH KỲ (ASSESSMENTS)
══════════════════════════════════════════ -->
<div id="assessmentReportsSection" class="card-custom p-4 border-0 shadow-sm rounded-4 mb-4" style="background: var(--surface-container-lowest);">
    <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
        <div>
            <h5 class="fw-bolder mb-1 d-flex align-items-center gap-2">
                <span class="material-symbols-outlined text-primary-custom">fact_check</span>
                Phiếu Đánh Giá Kết Quả Định Kỳ & Điểm Speaking
            </h5>
        </div>
    </div>

    <?php if (!empty($assessmentReports)): ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light text-uppercase small text-outline">
                    <tr>
                        <th style="border: none;">Kỳ đánh giá</th>
                        <th style="border: none;">Lớp học</th>
                        <th style="border: none;">Listening</th>
                        <th style="border: none;">Reading</th>
                        <th style="border: none;">Writing</th>
                        <th style="border: none;">Speaking</th>
                        <th style="border: none;">Overall</th>
                        <th style="border: none;">Ngày lập</th>
                        <th style="border: none; width: 80px;" class="text-end">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assessmentReports as $report): ?>
                    <tr id="assessment-report-<?= $report['id'] ?>" class="clickable-row" style="cursor: pointer;" onclick="window.location.href='<?= url('assessments/show/' . $report['id']) ?>'">
                        <td class="fw-bold text-dark">
                            <?= e($report['title'] ?? 'Phiếu đánh giá định kỳ') ?>
                        </td>
                        <td><?= e($report['class_name'] ?? 'Lớp học') ?></td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary fw-semibold">
                                <?= !empty($report['listening_ielts']) ? e($report['listening_ielts']) : (!empty($report['listening_score']) ? e($report['listening_score']) : '—') ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-success-subtle text-success fw-semibold">
                                <?= !empty($report['reading_ielts']) ? e($report['reading_ielts']) : (!empty($report['reading_score']) ? e($report['reading_score']) : '—') ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-warning-subtle text-dark fw-semibold">
                                <?= !empty($report['writing_ielts']) ? e($report['writing_ielts']) : (!empty($report['writing_score']) ? e($report['writing_score']) : '—') ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-purple-subtle text-secondary fw-bold">
                                <?= !empty($report['speaking_ielts']) ? e($report['speaking_ielts']) : (!empty($report['speaking_score']) ? e($report['speaking_score']) : '—') ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary text-white fw-bold">
                                <?= !empty($report['overall_band']) ? e($report['overall_band']) : (!empty($report['overall_score']) ? e($report['overall_score']) : '—') ?>
                            </span>
                        </td>
                        <td class="small text-outline">
                            <?= !empty($report['created_at']) ? date('d/m/Y', strtotime($report['created_at'])) : '—' ?>
                        </td>
                        <td class="text-end" onclick="event.stopPropagation();">
                            <div class="dropdown">
                                <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                    <span class="material-symbols-outlined fs-5">settings</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2 small fw-semibold py-2 text-primary" href="<?= url('assessments/show/' . $report['id']) ?>">
                                            <span class="material-symbols-outlined fs-6 text-primary">visibility</span>
                                            <span>Xem chi tiết phiếu</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <span class="material-symbols-outlined text-outline d-block mb-2" style="font-size: 3rem;">description</span>
            <p class="fw-medium text-outline mb-0 small">Chưa có phiếu đánh giá định kỳ nào được ban hành.</p>
            <p class="text-outline small">Giáo viên sẽ gửi phiếu nhận xét và điểm Speaking vào giữa kỳ và cuối khóa học.</p>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Radar Chart 4 Kỹ Năng (Listening, Reading, Writing, Speaking)
    const radarCanvas = document.getElementById('skillsRadarChart');
    if (radarCanvas && typeof Chart !== 'undefined') {
        const skillsData = <?= json_encode($skills) ?>;
        const target = <?= json_encode((float)$targetBand) ?>;

        const labels = ['Nghe (Listening)', 'Đọc (Reading)', 'Viết (Writing)', 'Nói (Speaking)'];
        const actualScores = [
            skillsData.Listening ? parseFloat(skillsData.Listening.band) : 5.0,
            skillsData.Reading   ? parseFloat(skillsData.Reading.band)   : 5.0,
            skillsData.Writing   ? parseFloat(skillsData.Writing.band)   : 5.0,
            skillsData.Speaking  ? parseFloat(skillsData.Speaking.band)  : 5.0,
        ];
        const targetScores = [target, target, target, target];

        new Chart(radarCanvas, {
            type: 'radar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Năng lực thực tế (Actual Band)',
                        data: actualScores,
                        borderColor: '#16538E',
                        backgroundColor: 'rgba(22, 83, 142, 0.25)',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#16538E',
                        pointRadius: 5
                    },
                    {
                        label: 'Mục tiêu (Target Band)',
                        data: targetScores,
                        borderColor: '#F49819',
                        backgroundColor: 'rgba(244, 152, 25, 0.1)',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointBackgroundColor: '#F49819',
                        pointRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                layout: {
                    padding: { top: 12, bottom: 12, left: 16, right: 16 }
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' }
                        }
                    }
                },
                scales: {
                    r: {
                        angleLines: { color: 'rgba(0,0,0,0.08)' },
                        grid: { color: 'rgba(0,0,0,0.08)' },
                        suggestedMin: 0,
                        suggestedMax: 9.5,
                        ticks: {
                            stepSize: 2,
                            backdropColor: 'transparent',
                            font: { size: 10 }
                        },
                        pointLabels: {
                            font: { family: 'Plus Jakarta Sans', size: 12, weight: '700' },
                            color: '#16538E',
                            padding: 16
                        }
                    }
                }
            }
        });
    }

    // 2. Line Chart Score Evolution (4 Kỹ năng: Nghe, Đọc, Viết, Nói)
    const scoreCanvas = document.getElementById('scoreEvolutionChart');
    if (scoreCanvas && typeof Chart !== 'undefined') {
        const history = <?= json_encode($gradeHistory) ?>;
        const sanitizeScore = item => {
            const val = parseFloat(item.score);
            return (isNaN(val) || val <= 0) ? null : val;
        };
        const listeningScores = (history.listening || []).map(sanitizeScore);
        const readingScores   = (history.reading || []).map(sanitizeScore);
        const writingScores   = (history.writing || []).map(sanitizeScore);
        const speakingScores  = (history.speaking || []).map(sanitizeScore);

        const maxLen = Math.max(listeningScores.length, readingScores.length, writingScores.length, speakingScores.length, 1);
        const labels = [];
        for (let i = 1; i <= maxLen; i++) {
            labels.push('Lần ' + i);
        }

        new Chart(scoreCanvas, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Kỹ năng Nghe (Listening)',
                        data: listeningScores,
                        borderColor: '#1565C0',
                        backgroundColor: 'rgba(21, 101, 192, 0.08)',
                        borderWidth: 2.5,
                        fill: false,
                        tension: 0.35,
                        pointRadius: 4,
                        spanGaps: true
                    },
                    {
                        label: 'Kỹ năng Đọc (Reading)',
                        data: readingScores,
                        borderColor: '#2E7D32',
                        backgroundColor: 'rgba(46, 125, 50, 0.08)',
                        borderWidth: 2.5,
                        fill: false,
                        tension: 0.35,
                        pointRadius: 4,
                        spanGaps: true
                    },
                    {
                        label: 'Kỹ năng Viết (Writing)',
                        data: writingScores,
                        borderColor: '#E65100',
                        backgroundColor: 'rgba(230, 81, 0, 0.08)',
                        borderWidth: 2.5,
                        fill: false,
                        tension: 0.35,
                        pointRadius: 4,
                        spanGaps: true
                    },
                    {
                        label: 'Kỹ năng Nói (Speaking - GV)',
                        data: speakingScores,
                        borderColor: '#7B1FA2',
                        backgroundColor: 'rgba(123, 31, 162, 0.08)',
                        borderWidth: 2.5,
                        fill: false,
                        tension: 0.35,
                        pointRadius: 4,
                        spanGaps: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            font: { family: 'Plus Jakarta Sans', size: 11, weight: '600' }
                        }
                    }
                },
                scales: {
                    y: {
                        suggestedMin: 3.0,
                        max: 9.0,
                        ticks: { stepSize: 1.5, font: { size: 10 } },
                        grid: { color: 'rgba(0,0,0,0.05)' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    }
});
</script>
