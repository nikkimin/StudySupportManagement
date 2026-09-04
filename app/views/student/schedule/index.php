<?php
/**
 * Student Schedule View
 * Converted from SCHEDULE.html (Tailwind) → Bootstrap 5 + Custom CSS
 */

$monthNames = [
    1=>'Tháng 1', 2=>'Tháng 2', 3=>'Tháng 3', 4=>'Tháng 4',
    5=>'Tháng 5', 6=>'Tháng 6', 7=>'Tháng 7', 8=>'Tháng 8',
    9=>'Tháng 9', 10=>'Tháng 10', 11=>'Tháng 11', 12=>'Tháng 12',
];
$dayNames = ['T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'CN'];

$todayParts = explode('-', $today);
$todayD = (int)$todayParts[2];
$todayM = (int)$todayParts[1];
$todayY = (int)$todayParts[0];

// Tìm các ngày có lịch học trong tháng này
$scheduledDays = [];
foreach ($scheduleData as $dateStr => $events) {
    [$y, $m, $d] = explode('-', $dateStr);
    if ((int)$m === $month && (int)$y === $year) {
        $scheduledDays[(int)$d] = $events;
    }
}

?>

<style>
/* ── Schedule page styles ── */
.cal-header { font-size: .7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1.5px; color: var(--outline); }
.cal-cell {
    min-height: 110px;
    border-radius: 6px;
    padding: 8px;
    cursor: pointer;
    transition: background .15s;
    position: relative;
    overflow: hidden;
}
.cal-cell:hover { background-color: var(--surface-container-high) !important; }
.cal-cell.today {
    background-color: rgba(26,52,100,.08) !important;
    border: 2px solid rgba(26,52,100,.25) !important;
}
.cal-cell.today .cal-day-num { color: var(--primary); font-weight: 800; }
.cal-cell.faded { background-color: transparent !important; }
.cal-cell.faded .cal-day-num { color: rgba(115,122,100,.3); }
.cal-day-num { font-weight: 600; font-size: .9rem; color: var(--on-surface-variant); }
.cal-event-chip {
    font-size: .6rem;
    font-weight: 700;
    border-radius: 3px;
    padding: 2px 6px;
    margin-top: 4px;
    truncate: true;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    display: block;
}
.cal-event-chip.primary  { background: var(--primary); color: white; }
.cal-event-chip.secondary { background: var(--secondary-container); color: var(--on-secondary-container); }
.cal-event-chip.tertiary  { background: var(--tertiary-container); color: var(--on-tertiary-container); }
.cal-event-chip.exam     { background: var(--error-container); color: var(--on-error-container); }
.cal-event-chip.deadline { background: var(--tertiary-container); color: var(--on-tertiary-container); }

</style>

<!-- Main Grid -->
<div class="row align-items-start">

    <!-- Calendar -->
    <div class="col-12">
        <div class="rounded-4 p-4 p-md-5" style="background:var(--surface-container-lowest);box-shadow:0 4px 20px rgba(25,29,18,.05);">

            <!-- Month Navigation -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bolder mb-0" style="font-size:1.4rem;">
                    <?= $monthNames[$month] ?>, <?= $year ?>
                </h3>
                <div class="d-flex align-items-center gap-1 rounded-pill p-1" style="background:var(--surface-container);">
                    <a href="<?= url("student/schedule?month={$prevMonth}&year={$prevYear}") ?>"
                       class="btn rounded-circle d-flex align-items-center justify-content-center p-0 border-0"
                       style="width:36px;height:36px;color:var(--on-surface-variant);"
                       onmouseover="this.style.background='var(--surface-container-high)'"
                       onmouseout="this.style.background=''">
                        <span class="material-symbols-outlined" style="font-size:1.2rem;">chevron_left</span>
                    </a>
                    <a href="<?= url('student/schedule') ?>"
                       class="btn px-3 py-1 rounded-pill fw-bolder border-0"
                       style="color:var(--primary);font-size:.85rem;">Hôm nay</a>
                    <a href="<?= url("student/schedule?month={$nextMonth}&year={$nextYear}") ?>"
                       class="btn rounded-circle d-flex align-items-center justify-content-center p-0 border-0"
                       style="width:36px;height:36px;color:var(--on-surface-variant);"
                       onmouseover="this.style.background='var(--surface-container-high)'"
                       onmouseout="this.style.background=''">
                        <span class="material-symbols-outlined" style="font-size:1.2rem;">chevron_right</span>
                    </a>
                </div>
            </div>

            <!-- Calendar Table -->
            <table class="table mb-0 w-100" style="table-layout: fixed;">
                <thead>
                    <tr>
                        <?php foreach ($dayNames as $dn): ?>
                        <th class="text-center pb-3 border-0">
                            <span class="cal-header"><?= $dn ?></span>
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
                        <td class="border-0 p-1">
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
                        // Tính màu ô lịch
                        $cellStyle = 'background-color: #ffffff !important; border: 1.5px solid var(--outline-variant) !important;';
                        $numColor = 'var(--on-surface-variant)';
                        if ($isToday) {
                            // xanh lá -> Hôm nay
                            $cellStyle = 'background-color: #e8f5e9 !important; border: 2px solid #2e7d32 !important;';
                            $numColor = '#1b5e20';
                        } elseif (!empty($events)) {
                            $allCompleted = true;
                            foreach ($events as $ev) {
                                if (($ev['status'] ?? '') !== 'completed') {
                                    $allCompleted = false;
                                    break;
                                }
                            }
                            if ($allCompleted) {
                                // xanh biển theo theme -> đã kết thúc
                                $cellStyle = 'background-color: #E2EFFE !important; border: 1.5px solid var(--primary) !important;';
                                $numColor = 'var(--primary)';
                            } else {
                                // vàng cam như theme -> sắp tới
                                $cellStyle = 'background-color: rgba(244, 152, 25, 0.12) !important; border: 1.5px solid var(--primary-container) !important;';
                                $numColor = '#d87a00';
                            }
                        }
                        ?>
                        <?php $eventJson = e(json_encode($events, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)); ?>
                        <td class="border-0 p-1">
                            <div class="cal-cell<?= !empty($events) ? ' has-events' : '' ?> d-flex flex-column" style="<?= $cellStyle ?> min-height: 115px; border-radius: 8px; padding: 6px;"
                                 <?= !empty($events) ? 'role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#sessionDetailModal" data-date="' . e(sprintf('%04d-%02d-%02d', $year, $month, $d)) . '" data-events="' . $eventJson . '"' : '' ?>>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="cal-day-num" style="color: <?= $numColor ?>; font-weight: 800; font-size: 0.85rem;"><?= $d ?></span>
                                    <?php if (!empty($events)): ?>
                                        <span class="badge rounded-pill" style="font-size: 0.6rem; padding: 2px 6px; background: rgba(0,0,0,0.06); color: <?= $numColor ?>;">
                                            <?= count($events) ?> ca
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($events)): ?>
                                    <div class="d-flex flex-column gap-1 overflow-hidden" style="flex-grow: 1;">
                                        <?php 
                                        $shownCount = 0;
                                        $maxVisible = 2;
                                        foreach ($events as $ev): 
                                            $shownCount++;
                                            if ($shownCount > $maxVisible) break;
                                            
                                            $evSt = $ev['status'] ?? 'upcoming';
                                            if ($evSt === 'completed') {
                                                $badgeBg = '#E8F5E9';
                                                $badgeClr = '#1B5E20';
                                                $badgeBorder = '#C8E6C9';
                                            } elseif ($evSt === 'cancelled') {
                                                $badgeBg = '#FFEBEE';
                                                $badgeClr = '#B71C1C';
                                                $badgeBorder = '#FFCDD2';
                                            } else {
                                                $badgeBg = '#FFF8E1';
                                                $badgeClr = '#B26A00';
                                                $badgeBorder = '#FFE082';
                                            }
                                            $shiftLabel = $ev['shift_label'] ?? (!empty($ev['shift_name']) ? ($ev['shift_name'] . ': ' . $ev['time']) : ('Ca: ' . $ev['time']));
                                        ?>
                                            <div class="p-1 rounded text-start" style="background: <?= $badgeBg ?>; color: <?= $badgeClr ?>; border: 1px solid <?= $badgeBorder ?>; font-size: 0.68rem; line-height: 1.25;">
                                                <div class="fw-bold text-truncate" title="Buổi <?= $ev['session_num'] ?? 1 ?> - <?= e($ev['room']) ?>">
                                                    Buổi <?= $ev['session_num'] ?? 1 ?> - <?= e($ev['room']) ?><?= $evSt === 'cancelled' ? ' (Hủy)' : '' ?>
                                                </div>
                                                <div class="text-truncate opacity-75" style="font-size: 0.62rem;" title="<?= e($shiftLabel) ?>">
                                                    <?= e($shiftLabel) ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>

                                        <?php if (count($events) > $maxVisible): ?>
                                            <div class="text-center small text-muted font-monospace" style="font-size: 0.6rem;">
                                                +<?= count($events) - $maxVisible ?> ca nữa...
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </td>
                    <?php endfor; ?>

                    <?php
                    // Ô trống cuối
                    $totalFilled = $emptyStart + $daysInMonth;
                    $remainder   = $totalFilled % 7;
                    $tailCells   = $remainder === 0 ? 0 : (7 - $remainder);
                    for ($i = 1; $i <= $tailCells; $i++):
                    ?>
                        <td class="border-0 p-1">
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

</div><!-- /row -->

<!-- Modal -->
<div class="modal fade" id="sessionDetailModal" tabindex="-1" aria-labelledby="sessionDetailModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow" style="overflow: hidden; background: var(--surface-container-lowest, #ffffff);">
      <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <p class="mb-1 text-muted text-uppercase fw-semibold" style="font-size:.65rem;letter-spacing:1px;">Lịch học ngày</p>
                        <h4 id="modal-date-title" class="fw-bolder mb-0" style="color:var(--primary);font-size:1.35rem;"></h4>
                    </div>
                    <span class="material-symbols-outlined" style="font-size:2rem;color:var(--primary);">school</span>
                </div>
                <div id="modal-session-list" class="d-flex flex-column gap-2"></div>
                <div class="d-flex justify-content-end mt-4">
                    <button type="button" class="btn rounded-pill fw-bold px-4 py-2 border-0" data-bs-dismiss="modal" style="background:var(--surface-container);color:var(--on-surface-variant);font-size:.85rem;">Đóng</button>
                </div>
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
            const sessions = JSON.parse(button.getAttribute('data-events') || '[]');
            const statusLabels = {upcoming: 'Sắp tới', completed: 'Hoàn thành', cancelled: 'Đã hủy'};
            modal.querySelector('#modal-date-title').textContent = button.getAttribute('data-date');
            modal.querySelector('#modal-session-list').innerHTML = sessions.map(session => `
                <a href="${session.class_id ? '<?= url('student/courses/') ?>' + Number(session.class_id) : '#'}" class="text-decoration-none p-3 rounded-3" style="background:var(--surface-container-low);border:1px solid var(--outline-variant);color:var(--on-surface);">
                    <div class="d-flex justify-content-between gap-2"><strong>${escapeHtml(session.course_name)} - ${escapeHtml(session.class_name)} (Buổi ${session.session_num || 1})</strong><span class="badge rounded-pill" style="background:var(--primary-container);color:var(--on-primary-container);">${statusLabels[session.status] || 'Sắp tới'}</span></div>
                    <div class="small text-muted mt-2">${escapeHtml(session.shift_label || ((session.start_time || '').slice(0, 5) + ' - ' + (session.end_time || '').slice(0, 5)))} | ${escapeHtml(session.room)}</div>
                </a>`).join('');
        });
    }
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[character]));
    }
});
</script>