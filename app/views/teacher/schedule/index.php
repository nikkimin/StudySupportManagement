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

// Lịch sắp tới trong tháng (từ hôm nay trở đi)
$upcomingThisMonth = [];
foreach ($scheduleData as $dateStr => $events) {
    if ($dateStr >= $today) {
        foreach ($events as $ev) {
            $upcomingThisMonth[] = array_merge($ev, ['date' => $dateStr]);
        }
    }
}
usort($upcomingThisMonth, fn($a, $b) => strcmp($a['date'], $b['date']));
$upcomingThisMonth = array_slice($upcomingThisMonth, 0, 5);

// Mock data nếu chưa có DB
if (empty($upcomingThisMonth)) {
    $upcomingThisMonth = [
        [
            'date'    => date('Y-m-d', strtotime('+1 day')),
            'course'  => 'Lớp học sắp tới',
            'time'    => '18:30 - 20:30',
            'room'    => 'Phòng học',
            'teacher' => 'Giáo viên',
            'type'    => 'class',
        ]
    ];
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

.schedule-event-card {
    background: var(--surface-container-lowest);
    border-radius: 8px;
    border: 1px solid rgba(195,201,176,.2);
    padding: 16px 20px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: transform .15s;
    cursor: pointer;
}
.schedule-event-card:hover { transform: translateX(4px); }
.event-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

.detail-card {
    background: var(--surface-container-lowest);
    border-radius: 10px;
    border-top: 6px solid var(--primary);
    padding: 28px;
    box-shadow: 0 8px 30px rgba(26,52,100,.08);
    position: relative;
    overflow: hidden;
}

.progress-bar-custom {
    height: 100%;
    border-radius: 4px 8px 0 0;
    background: rgba(255,255,255,.7);
    transition: height 1s ease;
}
</style>

<!-- Page Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder mb-1" style="font-size:2.5rem;letter-spacing:-1px;color:var(--primary);">Lịch dạy</h2>
    </div>
</div>

<!-- Main Grid -->
<div class="row g-4 align-items-start">

    <!-- ═══ Calendar Main (col-12) ═══ -->
    <div class="col-12 col-lg-12">
        <div class="rounded-4 p-4 p-md-5" style="background:var(--surface-container-lowest);box-shadow:0 4px 20px rgba(25,29,18,.05);">

            <!-- Month Navigation -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bolder mb-0" style="font-size:1.4rem;">
                    <?= $monthNames[$month] ?>, <?= $year ?>
                </h3>
                <div class="d-flex align-items-center gap-1 rounded-pill p-1" style="background:var(--surface-container);">
                    <a href="<?= url("teacher/schedule?month={$prevMonth}&year={$prevYear}") ?>"
                       class="btn rounded-circle d-flex align-items-center justify-content-center p-0 border-0"
                       style="width:36px;height:36px;color:var(--on-surface-variant);"
                       onmouseover="this.style.background='var(--surface-container-high)'"
                       onmouseout="this.style.background=''">
                        <span class="material-symbols-outlined" style="font-size:1.2rem;">chevron_left</span>
                    </a>
                    <a href="<?= url('teacher/schedule') ?>"
                       class="btn px-3 py-1 rounded-pill fw-bolder border-0"
                       style="color:var(--primary);font-size:.85rem;">Hôm nay</a>
                    <a href="<?= url("teacher/schedule?month={$nextMonth}&year={$nextYear}") ?>"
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
                            $cellStyle = $allCompleted
                                ? 'background-color: #E2EFFE !important; border: 1.5px solid var(--primary) !important;'
                                : 'background-color: rgba(244, 152, 25, 0.12) !important; border: 1.5px solid var(--primary-container) !important;';
                            $numColor = $allCompleted ? 'var(--primary)' : '#d87a00';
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
        
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-start mb-3">
          <div class="rounded-3 d-flex align-items-center justify-content-center" 
               style="background-color: var(--primary-container, #F49819); width: 56px; height: 56px; color: white;">
            <span class="material-symbols-outlined" style="font-size: 28px;">school</span>
          </div>
          <span id="modal-status-badge" class="badge rounded-pill px-3 py-2 fw-bold" 
                style="background-color: #E2EFFE; color: #16538E; font-size: 0.8rem;">
            Sắp diễn ra
          </span>
        </div>

        <!-- Class & Course Info -->
        <h4 id="modal-class-title" class="fw-bolder mb-1" style="color: var(--primary); font-size: 1.35rem;">
          PRE-IELTS - Lớp Sáng
        </h4>
        
        <div class="d-flex align-items-center gap-2 mb-4">
          <span id="modal-course-name" class="fw-bold" style="color: var(--on-surface-variant); font-size: 0.9rem;">
            PRE-IELTS
          </span>
          <span id="modal-level-badge" class="badge rounded-pill px-2 py-1" 
                style="background-color: var(--surface-container); color: var(--on-surface-variant); font-size: 0.75rem;">
            N/A
          </span>
        </div>

        <!-- Details Info -->
        <div class="d-flex flex-column gap-3 py-3 mb-4" style="border-top: 1px solid var(--outline-variant); border-bottom: 1px solid var(--outline-variant);">
          <div class="d-flex align-items-center gap-3">
            <span class="material-symbols-outlined text-muted" style="font-size: 1.25rem;">meeting_room</span>
            <div>
              <p class="mb-0 text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Phòng học</p>
              <p id="modal-room-text" class="mb-0 fw-bold" style="font-size: 0.9rem; color: var(--on-surface);"></p>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3">
            <span class="material-symbols-outlined text-muted" style="font-size: 1.25rem;">calendar_today</span>
            <div>
              <p class="mb-0 text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Lịch dạy</p>
              <p id="modal-schedule-text" class="mb-0 fw-bold" style="font-size: 0.9rem; color: var(--on-surface);"></p>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3">
            <span class="material-symbols-outlined text-muted" style="font-size: 1.25rem;">book_5</span>
            <div>
              <p class="mb-0 text-muted text-uppercase fw-semibold" style="font-size: 0.65rem; letter-spacing: 0.5px;">Bài học</p>
              <p id="modal-topic-text" class="mb-0 fw-bold" style="font-size: 0.9rem; color: var(--on-surface);"></p>
            </div>
          </div>
        </div>

        <div id="modal-session-list" class="d-flex flex-column gap-2 mb-4"></div>

        <!-- Action Buttons -->
        <div class="d-flex justify-content-end gap-2">
          <button type="button" class="btn rounded-pill fw-bold px-4 py-2 border-0" 
                  data-bs-dismiss="modal" 
                  style="background-color: var(--surface-container); color: var(--on-surface-variant); font-size: 0.85rem;">
            Đóng
          </button>
          <a id="modal-join-btn" href="#" class="btn rounded-pill fw-bold px-4 py-2 text-white border-0" 
             style="background-color: var(--primary); font-size: 0.85rem;">
            Vào ngay
          </a>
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
            const first = sessions[0] || {};
            const statusLabels = {upcoming: 'Sắp tới', completed: 'Hoàn thành', cancelled: 'Đã hủy'};

            modal.querySelector('#modal-class-title').textContent = `${first.course_name || ''} — ${first.class_name || ''}`;
            modal.querySelector('#modal-course-name').textContent = first.course_name || '';
            modal.querySelector('#modal-level-badge').textContent = first.course_level || 'N/A';
            modal.querySelector('#modal-room-text').textContent = first.room || '';
            modal.querySelector('#modal-schedule-text').textContent = first.class_schedule || '';
            modal.querySelector('#modal-topic-text').textContent = first.topic || '';
            modal.querySelector('#modal-status-badge').textContent = statusLabels[first.status] || 'Sắp tới';
            modal.querySelector('#modal-session-list').innerHTML = sessions.map(session => `
                <a href="<?= url('teacher/attendance/') ?>${Number(session.class_id) || 0}?lesson_id=${Number(session.id) || 0}" class="text-decoration-none p-3 rounded-3" style="background:var(--surface-container-low);border:1px solid var(--outline-variant);color:var(--on-surface);">
                    <div class="d-flex justify-content-between gap-2"><strong>${escapeHtml(session.course_name)} - ${escapeHtml(session.class_name)} (Buổi ${session.session_num || 1})</strong><span class="badge rounded-pill" style="background:var(--primary-container);color:var(--on-primary-container);">${statusLabels[session.status] || 'Sắp tới'}</span></div>
                    <div class="small text-muted mt-2">${escapeHtml(session.shift_label || ((session.start_time || '').slice(0, 5) + ' - ' + (session.end_time || '').slice(0, 5)))} | ${escapeHtml(session.room)}</div>
                </a>`).join('');
            
            // Set badge color depending on status
            const statusBadge = modal.querySelector('#modal-status-badge');
            const status = statusLabels[first.status] || 'Sắp tới';
            if (status === 'Hoàn thành') {
                statusBadge.style.backgroundColor = '#E8F5E9';
                statusBadge.style.color = '#2E7D32';
            } else if (status === 'Đã hủy') {
                statusBadge.style.backgroundColor = '#FFEBEE';
                statusBadge.style.color = '#C62828';
            } else {
                statusBadge.style.backgroundColor = '#FFF3E0';
                statusBadge.style.color = '#E65100';
            }
            modal.querySelector('#modal-join-btn').setAttribute('href', `<?= url('teacher/attendance/') ?>${Number(first.class_id) || 0}?lesson_id=${Number(first.id) || 0}`);
        });
    }
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[character]));
    }
});
</script>