<?php
/**
 * Teacher Schedule View
 * Converted from SCHEDULE.html (Tailwind) → Bootstrap 5 + Custom CSS
 */

$monthNames = [
    1=>'Tháng 1', 2=>'Tháng 2', 3=>'Tháng 3', 4=>'Tháng 4',
    5=>'Tháng 5', 6=>'Tháng 6', 7=>'Tháng 7', 8=>'Tháng 8',
    9=>'Tháng 9', 10=>'Tháng 10', 11=>'Tháng 11', 12=>'Tháng 12',
];
$dayNames = [
    ['full' => 'Thứ Hai', 'short' => 'T2'],
    ['full' => 'Thứ Ba', 'short' => 'T3'],
    ['full' => 'Thứ Tư', 'short' => 'T4'],
    ['full' => 'Thứ Năm', 'short' => 'T5'],
    ['full' => 'Thứ Sáu', 'short' => 'T6'],
    ['full' => 'Thứ Bảy', 'short' => 'T7'],
    ['full' => 'Chủ Nhật', 'short' => 'CN'],
];

$todayParts = explode('-', $today);
$todayD = (int)$todayParts[2];
$todayM = (int)$todayParts[1];
$todayY = (int)$todayParts[0];

// Tìm các ngày có lịch dạy trong tháng này & tính thống kê
$scheduledDays = [];
$totalMonthSessions = 0;
$completedCount = 0;
$upcomingCount = 0;
$cancelledCount = 0;

foreach ($scheduleData as $dateStr => $events) {
    [$y, $m, $d] = explode('-', $dateStr);
    if ((int)$m === $month && (int)$y === $year) {
        $scheduledDays[(int)$d] = $events;
        foreach ($events as $ev) {
            $totalMonthSessions++;
            $st = $ev['status'] ?? 'upcoming';
            if ($st === 'completed') {
                $completedCount++;
            } elseif ($st === 'cancelled') {
                $cancelledCount++;
            } else {
                $upcomingCount++;
            }
        }
    }
}
?>

<style>
/* ── Schedule Modern Styling for Teacher ── */
.schedule-container {
    background: #ffffff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
}

.cal-header-cell {
    padding: 12px 6px;
    font-size: 0.76rem;
    font-weight: 700;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #64748b;
    background: #f8fafc;
    border-bottom: 2px solid #e2e8f0;
}

.cal-cell {
    min-height: 122px;
    border-radius: 10px;
    padding: 7px;
    background: #ffffff;
    border: 1px solid #eef2f6;
    transition: all 0.18s ease-in-out;
    position: relative;
    display: flex;
    flex-direction: column;
}

.cal-cell.has-events {
    cursor: pointer;
    background: #ffffff;
}

.cal-cell.has-events:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    box-shadow: 0 4px 14px rgba(22, 83, 142, 0.08);
    transform: translateY(-1px);
}

.cal-cell.faded {
    background-color: #fafbfd !important;
    border: 1px dashed #e9ecef !important;
    opacity: 0.45;
    cursor: default;
}
.cal-cell.faded .cal-day-num {
    color: #94a3b8;
    font-weight: 500;
}

.cal-cell.today-cell {
    border: 2px solid #16538E !important;
    background: #fbfdff !important;
    box-shadow: 0 0 0 1px #16538E inset;
}

.cal-day-num {
    font-weight: 700;
    font-size: 0.88rem;
    color: #334155;
    line-height: 1;
}

.today-num-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background-color: #16538E;
    color: #ffffff !important;
    font-weight: 700;
    font-size: 0.82rem;
}

/* Event Chip inside Cell */
.cal-session-chip {
    padding: 4px 6px;
    border-radius: 6px;
    margin-top: 3px;
    font-size: 0.72rem;
    line-height: 1.25;
    transition: all 0.15s ease;
    border: 1px solid transparent;
    border-left-width: 3.5px !important;
    overflow: hidden;
    text-align: left;
}

.cal-session-chip:hover {
    filter: brightness(0.96);
    transform: translateX(1px);
}

/* Status variants */
.cal-session-chip.upcoming {
    background-color: #eff6ff;
    border-color: #dbeafe;
    border-left-color: #2563eb !important;
}
.cal-session-chip.upcoming .chip-title {
    color: #1e3a8a;
    font-weight: 700;
}
.cal-session-chip.upcoming .chip-meta {
    color: #2563eb;
}

.cal-session-chip.completed {
    background-color: #f0fdf4;
    border-color: #dcfce7;
    border-left-color: #16a34a !important;
}
.cal-session-chip.completed .chip-title {
    color: #14532d;
    font-weight: 700;
}
.cal-session-chip.completed .chip-meta {
    color: #16a34a;
}

.cal-session-chip.cancelled {
    background-color: #fef2f2;
    border-color: #fee2e2;
    border-left-color: #dc2626 !important;
}
.cal-session-chip.cancelled .chip-title {
    color: #991b1b;
    font-weight: 700;
    text-decoration: line-through;
}
.cal-session-chip.cancelled .chip-meta {
    color: #dc2626;
}

.chip-title {
    font-size: 0.7rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.chip-meta {
    font-size: 0.63rem;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-top: 2px;
}

.more-chip-badge {
    background: #f1f5f9;
    color: #475569;
    font-size: 0.63rem;
    font-weight: 700;
    padding: 2px 5px;
    border-radius: 4px;
    text-align: center;
    margin-top: 3px;
    border: 1px solid #e2e8f0;
}

/* Legend items */
.legend-dot {
    display: inline-block;
    width: 9px;
    height: 9px;
    border-radius: 50%;
    margin-right: 5px;
}

.nav-month-btn {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #475569;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    transition: all 0.15s;
    text-decoration: none;
}
.nav-month-btn:hover {
    background: #f1f5f9;
    color: #0f172a;
}

[data-theme="dark"] .schedule-container {
    background: var(--surface-container-low) !important;
    border-color: var(--outline-variant) !important;
}
[data-theme="dark"] .cal-header-cell {
    background: var(--surface-container) !important;
    color: var(--outline) !important;
    border-color: var(--outline-variant) !important;
}
[data-theme="dark"] .cal-cell {
    background: var(--surface-container-lowest) !important;
    border-color: var(--outline-variant) !important;
}
[data-theme="dark"] .cal-cell.has-events {
    background: var(--surface-container) !important;
}
[data-theme="dark"] .cal-cell.has-events:hover {
    border-color: var(--primary) !important;
    box-shadow: 0 4px 14px rgba(0,0,0,0.3) !important;
}
[data-theme="dark"] .nav-month-btn {
    background: var(--surface-container) !important;
    border-color: var(--outline-variant) !important;
    color: var(--on-surface) !important;
}
[data-theme="dark"] .modal-session-card {
    background: var(--surface-container-low) !important;
    border-color: var(--outline-variant) !important;
}
[data-theme="dark"] .cal-day-num {
    color: var(--on-surface) !important;
}
[data-theme="dark"] .cal-session-chip.upcoming {
    background-color: rgba(37, 99, 235, 0.18) !important;
    border-color: rgba(37, 99, 235, 0.35) !important;
    border-left-color: #60a5fa !important;
}
[data-theme="dark"] .cal-session-chip.upcoming .chip-title {
    color: #93c5fd !important;
}
[data-theme="dark"] .cal-session-chip.upcoming .chip-meta {
    color: #bfdbfe !important;
}
[data-theme="dark"] .cal-session-chip.completed {
    background-color: rgba(22, 163, 74, 0.18) !important;
    border-color: rgba(22, 163, 74, 0.35) !important;
    border-left-color: #4ade80 !important;
}
[data-theme="dark"] .cal-session-chip.completed .chip-title {
    color: #86efac !important;
}
[data-theme="dark"] .cal-session-chip.completed .chip-meta {
    color: #bbf7d0 !important;
}
[data-theme="dark"] .cal-session-chip.cancelled {
    background-color: rgba(220, 38, 38, 0.18) !important;
    border-color: rgba(220, 38, 38, 0.35) !important;
    border-left-color: #f87171 !important;
}
[data-theme="dark"] .cal-session-chip.cancelled .chip-title {
    color: #fca5a5 !important;
}
[data-theme="dark"] .cal-session-chip.cancelled .chip-meta {
    color: #fecaca !important;
}
[data-theme="dark"] .more-chip-badge {
    background: var(--surface-container-high) !important;
    color: var(--outline) !important;
}
</style>


<!-- Main Grid -->
<div class="row g-4 align-items-start">
    <div class="col-12">
        <div class="schedule-container p-3 p-md-4">

            <!-- Top Header & Navigation -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4 pb-3 border-bottom">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-primary fs-3">calendar_month</span>
                        <h3 class="fw-bolder mb-0 text-dark" style="font-size: 1.45rem; letter-spacing: -0.5px;">
                            <?= $monthNames[$month] ?>, <?= $year ?>
                        </h3>
                    </div>
                </div>

                <!-- Navigation Controls -->
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= url("teacher/schedule?month={$prevMonth}&year={$prevYear}") ?>"
                       class="nav-month-btn" title="Tháng trước">
                        <i class="fa-solid fa-chevron-left" style="font-size: 0.8rem;"></i>
                    </a>
                    <a href="<?= url('teacher/schedule') ?>"
                       class="btn btn-sm px-3 rounded-pill fw-bold border"
                       style="background: #f8fafc; color: #16538E; border-color: #cbd5e1 !important; font-size: 0.82rem;">
                        <i class="fa-regular fa-calendar-check me-1"></i> Hôm nay
                    </a>
                    <a href="<?= url("teacher/schedule?month={$nextMonth}&year={$nextYear}") ?>"
                       class="nav-month-btn" title="Tháng sau">
                        <i class="fa-solid fa-chevron-right" style="font-size: 0.8rem;"></i>
                    </a>
                </div>
            </div>

            <!-- Stats Summary & Legend -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 p-2 rounded-3" style="background: #f8fafc; border: 1px solid #eef2f6;">
                <!-- Summary Chips -->
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: #ffffff; color: #334155; border: 1px solid #e2e8f0; font-size: 0.75rem;">
                        <i class="fa-solid fa-chalkboard-user me-1 text-secondary"></i> Tổng: <strong><?= $totalMonthSessions ?> ca</strong>
                    </span>
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: #eff6ff; color: #1e40af; border: 1px solid #bfdbfe; font-size: 0.75rem;">
                        <i class="fa-regular fa-clock me-1 text-primary"></i> Sắp tới: <strong><?= $upcomingCount ?> ca</strong>
                    </span>
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background: #f0fdf4; color: #166534; border: 1px solid #bbf7d0; font-size: 0.75rem;">
                        <i class="fa-regular fa-circle-check me-1 text-success"></i> Đã dạy: <strong><?= $completedCount ?> ca</strong>
                    </span>
                </div>

                <!-- Color Legend -->
                <div class="d-flex flex-wrap align-items-center gap-3" style="font-size: 0.74rem; color: #64748b;">
                    <div class="d-flex align-items-center">
                        <span class="legend-dot" style="background: #2563eb;"></span> Sắp diễn ra
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="legend-dot" style="background: #16a34a;"></span> Đã hoàn thành
                    </div>
                    <?php if ($cancelledCount > 0): ?>
                    <div class="d-flex align-items-center">
                        <span class="legend-dot" style="background: #dc2626;"></span> Đã hủy
                    </div>
                    <?php endif; ?>
                    <div class="d-flex align-items-center">
                        <span class="badge rounded-pill px-2 py-0 me-1" style="background:#16538E; color:#fff; font-size:0.6rem;">●</span> Hôm nay
                    </div>
                </div>
            </div>

            <!-- Calendar Table Responsive Wrapper -->
            <div class="table-responsive" style="overflow-x: auto;">
                <table class="table mb-0 w-100" style="table-layout: fixed; min-width: 780px; border-collapse: separate; border-spacing: 4px;">
                    <thead>
                        <tr>
                            <?php foreach ($dayNames as $dn): ?>
                            <th class="cal-header-cell text-center rounded-2 border-0">
                                <span class="d-none d-md-inline"><?= $dn['full'] ?></span>
                                <span class="d-md-none"><?= $dn['short'] ?></span>
                            </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $prevMonthDays = cal_days_in_month(CAL_GREGORIAN, $prevMonth, $prevYear);
                        $emptyStart = $startDow - 1;
                        $cellCount  = 0;
                        ?>
                        <tr>
                        <?php
                        // Ô trống từ tháng trước
                        for ($i = $emptyStart; $i > 0; $i--):
                            $dayNum = $prevMonthDays - $i + 1;
                            $cellCount++;
                        ?>
                            <td class="p-0 border-0">
                                <div class="cal-cell faded">
                                    <span class="cal-day-num"><?= $dayNum ?></span>
                                </div>
                            </td>
                        <?php endfor; ?>

                        <?php for ($d = 1; $d <= $daysInMonth; $d++):
                            $isToday = ($d === $todayD && $month === $todayM && $year === $todayY);
                            $events  = $scheduledDays[$d] ?? [];
                            $cellCount++;
                            // Xuống hàng mới mỗi 7 ô
                            if ($cellCount > 1 && ($emptyStart + $d - 1) % 7 === 0):
                        ?>
                        </tr><tr>
                        <?php endif; ?>

                            <?php 
                            $eventJson = e(json_encode($events, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)); 
                            $dateStrFull = sprintf('%04d-%02d-%02d', $year, $month, $d);
                            ?>
                            <td class="p-0 border-0">
                                <div class="cal-cell<?= !empty($events) ? ' has-events' : '' ?><?= $isToday ? ' today-cell' : '' ?>"
                                     <?= !empty($events) ? 'role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#sessionDetailModal" data-date="' . $dateStrFull . '" data-events="' . $eventJson . '"' : '' ?>>
                                    
                                    <!-- Header của ô ngày -->
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <?php if ($isToday): ?>
                                            <div class="d-flex align-items-center gap-1">
                                                <span class="today-num-badge"><?= $d ?></span>
                                                <span class="badge d-none d-xl-inline-block" style="background:#e0edff; color:#16538E; font-size:0.58rem; padding: 2px 4px; font-weight:700;">Hôm nay</span>
                                            </div>
                                        <?php else: ?>
                                            <span class="cal-day-num"><?= $d ?></span>
                                        <?php endif; ?>

                                        <?php if (!empty($events)): ?>
                                            <span class="badge rounded-pill fw-bold" style="font-size: 0.62rem; padding: 2px 6px; background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0;">
                                                <?= count($events) ?> ca
                                            </span>
                                        <?php endif; ?>
                                    </div>

                                    <?php if ($isToday && empty($events)): ?>
                                        <div class="d-flex flex-column align-items-center justify-content-center flex-grow-1 text-center py-2 px-1" style="background: rgba(22, 83, 142, 0.02); border-radius: 6px;">
                                            <span class="material-symbols-outlined fs-5 mb-0.5" style="color: #94a3b8;">event_available</span>
                                            <span class="fw-bold" style="font-size: 0.68rem; color: #64748b; line-height: 1.2;">Không có ca dạy</span>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Danh sách ca dạy bên trong ô -->
                                    <?php if (!empty($events)): ?>
                                        <div class="d-flex flex-column gap-1 overflow-hidden" style="flex-grow: 1;">
                                            <?php 
                                            $shownCount = 0;
                                            $maxVisible = 2;
                                            foreach ($events as $ev): 
                                                $shownCount++;
                                                if ($shownCount > $maxVisible) break;
                                                
                                                $evSt = $ev['status'] ?? 'upcoming';
                                                $courseDisplay = !empty($ev['course_name']) ? $ev['course_name'] : ($ev['class_name'] ?? 'Lớp học');
                                                $timeStr = !empty($ev['time']) ? $ev['time'] : 'Ca dạy';
                                                $roomStr = !empty($ev['room']) ? $ev['room'] : 'Chưa xếp';
                                                $isOnline = !empty($ev['isOnline']);
                                            ?>
                                                <div class="cal-session-chip <?= $evSt ?>" 
                                                     title="<?= e($courseDisplay) ?> (Buổi <?= $ev['session_num'] ?? 1 ?>) - <?= e($timeStr) ?> - <?= e($roomStr) ?>">
                                                    <div class="chip-title">
                                                        <?= e($courseDisplay) ?> <span class="opacity-75">• B.<?= $ev['session_num'] ?? 1 ?></span>
                                                    </div>
                                                    <div class="chip-meta d-flex align-items-center gap-1">
                                                        <span><i class="fa-regular fa-clock" style="font-size:0.6rem;"></i> <?= substr($timeStr, 0, 5) ?></span>
                                                        <span class="opacity-50">•</span>
                                                        <span class="text-truncate">
                                                            <i class="<?= $isOnline ? 'fa-solid fa-video' : 'fa-solid fa-location-dot' ?>" style="font-size:0.6rem;"></i> 
                                                            <?= e($roomStr) ?>
                                                        </span>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>

                                            <?php if (count($events) > $maxVisible): ?>
                                                <div class="more-chip-badge">
                                                    +<?= count($events) - $maxVisible ?> ca nữa...
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </td>
                        <?php endfor; ?>

                        <?php
                        // Ô trống cuối tháng
                        $totalFilled = $emptyStart + $daysInMonth;
                        $remainder   = $totalFilled % 7;
                        $tailCells   = $remainder === 0 ? 0 : (7 - $remainder);
                        for ($i = 1; $i <= $tailCells; $i++):
                        ?>
                            <td class="p-0 border-0">
                                <div class="cal-cell faded">
                                    <span class="cal-day-num"><?= $i ?></span>
                                </div>
                            </td>
                        <?php endfor; ?>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Modal Chi tiết ca dạy trong ngày -->
<div class="modal fade" id="sessionDetailModal" tabindex="-1" aria-labelledby="sessionDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header border-bottom px-4 py-3" style="background: #f8fafc;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="background: #e2effe; width: 44px; height: 44px; color: #16538E;">
                        <span class="material-symbols-outlined" style="font-size: 24px;">school</span>
                    </div>
                    <div>
                        <h5 class="modal-title fw-bolder mb-0 text-dark" id="modal-date-title">Chi tiết lịch dạy</h5>
                        <small class="text-muted" id="modal-date-subtitle">Danh sách các ca giảng dạy trong ngày</small>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4" style="background: var(--surface);">
                <div id="modal-session-list" class="d-flex flex-column gap-3">
                    <!-- Session cards injected via JS -->
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer border-top px-4 py-2" style="background: var(--surface-container-low); border-color: var(--outline-variant) !important;">
                <button type="button" class="btn btn-light rounded-pill fw-bold px-4 border" data-bs-dismiss="modal" style="font-size: 0.85rem;">
                    Đóng
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('sessionDetailModal');
    if (modal) {
        modal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const dateStr = button.getAttribute('data-date') || '';
            const sessions = JSON.parse(button.getAttribute('data-events') || '[]');
            
            // Format tiêu đề ngày
            const dateTitleEl = modal.querySelector('#modal-date-title');
            const dateSubEl = modal.querySelector('#modal-date-subtitle');
            if (dateStr) {
                const parts = dateStr.split('-');
                if (parts.length === 3) {
                    const dObj = new Date(Number(parts[0]), Number(parts[1]) - 1, Number(parts[2]));
                    const dayLabels = ['Chủ Nhật', 'Thứ Hai', 'Thứ Ba', 'Thứ Tư', 'Thứ Năm', 'Thứ Sáu', 'Thứ Bảy'];
                    const dayOfWeek = dayLabels[dObj.getDay()];
                    dateTitleEl.textContent = `${dayOfWeek}, ${parts[2]}/${parts[1]}/${parts[0]}`;
                } else {
                    dateTitleEl.textContent = dateStr;
                }
            }
            dateSubEl.textContent = `Tổng cộng ${sessions.length} ca dạy trong ngày`;

            const statusConfigs = {
                upcoming: { label: 'Sắp diễn ra', bg: '#eff6ff', color: '#1e40af', border: '#bfdbfe', icon: 'fa-regular fa-clock' },
                completed: { label: 'Đã hoàn thành', bg: '#f0fdf4', color: '#166534', border: '#bbf7d0', icon: 'fa-regular fa-circle-check' },
                cancelled: { label: 'Đã hủy', bg: '#fef2f2', color: '#991b1b', border: '#fecaca', icon: 'fa-solid fa-ban' }
            };

            const listEl = modal.querySelector('#modal-session-list');
            listEl.replaceChildren();

            if (sessions.length === 0) {
                const emptyDiv = document.createElement('div');
                emptyDiv.className = 'text-center text-muted py-4';
                emptyDiv.textContent = 'Không có ca dạy nào trong ngày này.';
                listEl.appendChild(emptyDiv);
                return;
            }

            sessions.forEach(session => {
                const stKey = session.status || 'upcoming';
                const st = statusConfigs[stKey] || statusConfigs.upcoming;
                const courseName = session.course_name || session.class_name || 'Khóa học';
                const className = session.class_name || '';
                const sessionNum = session.session_num || 1;
                const timeStr = session.shift_label || session.time || `${(session.start_time || '').slice(0, 5)} - ${(session.end_time || '').slice(0, 5)}`;
                const roomStr = session.room || 'Chưa xếp phòng';
                const topicStr = session.topic || 'Chưa cập nhật nội dung bài học';
                const attendanceUrl = `<?= url('teacher/attendance/') ?>${Number(session.class_id) || 0}?lesson_id=${Number(session.id) || 0}`;

                const card = document.createElement('div');
                card.className = 'card border rounded-3 overflow-hidden shadow-sm modal-session-card';
                card.style.cssText = 'background: var(--surface-container-lowest); border-color: var(--outline-variant) !important;';

                const cardBody = document.createElement('div');
                cardBody.className = 'card-body p-3 p-md-4';

                // Top row
                const topRow = document.createElement('div');
                topRow.className = 'd-flex flex-wrap justify-content-between align-items-start gap-2 mb-3';

                const infoCol = document.createElement('div');
                const titleRow = document.createElement('div');
                titleRow.className = 'd-flex align-items-center gap-2 mb-1';
                const h6 = document.createElement('h6');
                h6.className = 'fw-bolder mb-0';
                h6.style.cssText = 'font-size: 1.05rem; color: var(--on-surface);';
                h6.textContent = courseName;
                const badgeSession = document.createElement('span');
                badgeSession.className = 'badge rounded-pill';
                badgeSession.style.cssText = 'background: var(--surface-container); color: var(--on-surface-variant); font-size: 0.72rem; border: 1px solid var(--outline-variant);';
                badgeSession.textContent = `Buổi ${sessionNum}`;
                titleRow.append(h6, badgeSession);

                const classDiv = document.createElement('div');
                classDiv.className = 'text-muted small fw-medium';
                classDiv.textContent = `Lớp: ${className}`;
                infoCol.append(titleRow, classDiv);

                const statusBadge = document.createElement('span');
                statusBadge.className = 'badge rounded-pill px-3 py-2 fw-bold';
                statusBadge.style.cssText = `background: ${st.bg}; color: ${st.color}; border: 1px solid ${st.border}; font-size: 0.78rem;`;
                const stIcon = document.createElement('i');
                stIcon.className = `${st.icon} me-1`;
                statusBadge.append(stIcon, document.createTextNode(st.label));

                topRow.append(infoCol, statusBadge);

                // Meta row
                const metaRow = document.createElement('div');
                metaRow.className = 'row g-2 pt-2 border-top';
                metaRow.style.cssText = 'font-size: 0.82rem; border-color: var(--outline-variant) !important;';

                // Time
                const colTime = document.createElement('div');
                colTime.className = 'col-sm-6 d-flex align-items-center gap-2 text-secondary';
                const iTime = document.createElement('i');
                iTime.className = 'fa-regular fa-clock text-primary';
                iTime.style.width = '16px';
                const spanTime = document.createElement('span');
                const strongTime = document.createElement('strong');
                strongTime.textContent = 'Thời gian: ';
                spanTime.append(strongTime, document.createTextNode(timeStr));
                colTime.append(iTime, spanTime);

                // Room
                const colRoom = document.createElement('div');
                colRoom.className = 'col-sm-6 d-flex align-items-center gap-2 text-secondary';
                const iRoom = document.createElement('i');
                iRoom.className = 'fa-solid fa-location-dot text-danger';
                iRoom.style.width = '16px';
                const spanRoom = document.createElement('span');
                const strongRoom = document.createElement('strong');
                strongRoom.textContent = 'Phòng: ';
                spanRoom.append(strongRoom, document.createTextNode(roomStr));
                colRoom.append(iRoom, spanRoom);

                // Topic
                const colTopic = document.createElement('div');
                colTopic.className = 'col-sm-12 d-flex align-items-center gap-2 text-secondary';
                const iTopic = document.createElement('i');
                iTopic.className = 'fa-solid fa-book-bookmark text-warning';
                iTopic.style.width = '16px';
                const spanTopic = document.createElement('span');
                spanTopic.className = 'text-truncate';
                const strongTopic = document.createElement('strong');
                strongTopic.textContent = 'Bài học: ';
                spanTopic.append(strongTopic, document.createTextNode(topicStr));
                colTopic.append(iTopic, spanTopic);

                metaRow.append(colTime, colRoom, colTopic);

                // Bottom action
                const bottomRow = document.createElement('div');
                bottomRow.className = 'd-flex justify-content-end mt-3 pt-2 border-top';
                bottomRow.style.cssText = 'border-color: var(--outline-variant) !important;';

                if (session.can_take_attendance !== false) {
                    const btnAtt = document.createElement('a');
                    btnAtt.href = attendanceUrl;
                    btnAtt.className = 'btn btn-sm btn-primary rounded-pill px-3 fw-bold';
                    btnAtt.style.fontSize = '0.78rem';
                    const iconAtt = document.createElement('i');
                    iconAtt.className = 'fa-solid fa-user-check me-1';
                    btnAtt.append(iconAtt, document.createTextNode('Điểm danh ca này'));
                    bottomRow.appendChild(btnAtt);
                } else {
                    const wrapperDiv = document.createElement('div');
                    wrapperDiv.className = 'd-flex align-items-center gap-2';

                    const lockBtn = document.createElement('button');
                    lockBtn.type = 'button';
                    lockBtn.className = 'btn btn-sm btn-light border text-muted rounded-pill px-3 fw-bold';
                    lockBtn.disabled = true;
                    lockBtn.title = session.attendance_message || 'Chưa tới giờ điểm danh';
                    lockBtn.style.cssText = 'font-size: 0.78rem; cursor: not-allowed;';
                    const lockIcon = document.createElement('i');
                    lockIcon.className = 'fa-solid fa-lock me-1';
                    lockBtn.append(lockIcon, document.createTextNode('Chưa đến giờ điểm danh'));

                    const viewBtn = document.createElement('a');
                    viewBtn.href = attendanceUrl;
                    viewBtn.className = 'btn btn-sm btn-outline-secondary rounded-pill px-3 fw-bold';
                    viewBtn.style.fontSize = '0.78rem';
                    const viewIcon = document.createElement('i');
                    viewIcon.className = 'fa-solid fa-eye me-1';
                    viewBtn.append(viewIcon, document.createTextNode('Xem buổi học'));

                    wrapperDiv.append(lockBtn, viewBtn);
                    bottomRow.appendChild(wrapperDiv);
                }

                cardBody.append(topRow, metaRow, bottomRow);
                card.appendChild(cardBody);
                listEl.appendChild(card);
            });
        });
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[character]));
    }
});
</script>