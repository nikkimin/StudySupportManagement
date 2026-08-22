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
        <h2 class="fw-bolder mb-1" style="font-size:2.5rem;letter-spacing:-1px;color:var(--primary);">Lịch học</h2>
        <p class="fw-medium mb-0" style="color:var(--on-surface-variant);font-size:1.05rem;">
            Quản lý hành trình học tập và các mốc sắp tới của bạn.
        </p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn rounded-pill fw-bold px-4 py-2 d-flex align-items-center gap-2"
                style="background:var(--secondary-container);color:var(--on-secondary-container);">
            <span class="material-symbols-outlined fs-6">file_download</span> Xuất lịch
        </button>
    </div>
</div>

<!-- Main Grid -->
<div class="row g-4 align-items-start">

    <!-- ═══ Calendar Main (col-8) ═══ -->
    <div class="col-12 col-lg-8">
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
                            <div class="cal-cell<?= !empty($events) ? ' has-events' : '' ?>" style="<?= $cellStyle ?> min-height: 110px; border-radius: 8px; padding: 8px;"
                                 <?= !empty($events) ? 'role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#sessionDetailModal" data-date="' . e(sprintf('%04d-%02d-%02d', $year, $month, $d)) . '" data-events="' . $eventJson . '"' : '' ?>>
                                <span class="cal-day-num" style="color: <?= $numColor ?>; font-weight: bold;"><?= $d ?></span>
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

    <!-- ═══ Right Panel (col-4) ═══ -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-4">

        <!-- Detail Card -->
        <div class="detail-card">
            <div class="position-absolute top-0 end-0 p-3 opacity-10">
                <span class="material-symbols-outlined" style="font-size:5rem;">school</span>
            </div>
            <div class="position-relative" style="z-index:1;">
                <div class="d-flex justify-content-between align-items-start mb-4">
                    <div>
                        <span class="badge rounded-pill fw-bolder text-uppercase px-3 py-2" style="background:var(--primary-container);color:var(--on-primary-container);font-size:.65rem;letter-spacing:1px;">
                            Sắp tới
                        </span>
                        <h4 class="fw-bolder mt-2 mb-0" style="font-size:1.4rem;">
                            <?= e($upcomingThisMonth[0]['course'] ?? 'Chưa có lịch học') ?>
                        </h4>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:44px;height:44px;background:var(--surface-container);">
                        <span class="material-symbols-outlined" style="color:var(--primary);">book</span>
                    </div>
                </div>

                <div class="d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:40px;height:40px;background:var(--surface-container-low);">
                            <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">schedule</span>
                        </div>
                        <div>
                            <p class="mb-0 fw-bolder text-uppercase" style="font-size:.62rem;letter-spacing:1px;color:var(--outline);">Giờ học</p>
                            <p class="mb-0 fw-bold" style="font-size:.95rem;">
                                <?= e($upcomingThisMonth[0]['time'] ?? '18:30 - 20:30') ?>
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:40px;height:40px;background:var(--surface-container-low);">
                            <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">location_on</span>
                        </div>
                        <div>
                            <p class="mb-0 fw-bolder text-uppercase" style="font-size:.62rem;letter-spacing:1px;color:var(--outline);">Phòng học</p>
                            <p class="mb-0 fw-bold" style="font-size:.95rem;">
                                <?= e($upcomingThisMonth[0]['room'] ?? 'Phòng học') ?>
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width:40px;height:40px;background:var(--surface-container-low);">
                            <span class="material-symbols-outlined" style="font-size:1rem;color:var(--primary);">person</span>
                        </div>
                        <div>
                            <p class="mb-0 fw-bolder text-uppercase" style="font-size:.62rem;letter-spacing:1px;color:var(--outline);">Giáo viên</p>
                            <p class="mb-0 fw-bold" style="font-size:.95rem;">
                                <?= e($upcomingThisMonth[0]['teacher'] ?? 'Chưa phân công') ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="pt-3" style="border-top: 1px solid rgba(195,201,176,.3);">
                    <a href="<?= url('student/courses') ?>"
                       class="btn w-100 rounded-pill fw-bolder py-3 d-flex align-items-center justify-content-center gap-2 text-white"
                       style="background:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,.25);">
                        <span class="material-symbols-outlined fs-6">videocam</span>
                        Vào lớp học
                    </a>
                    <p class="text-center fw-medium mt-2 mb-0" style="font-size:.75rem;color:var(--outline);">
                        Link phòng học sẽ hiển thị trước 5 phút.
                    </p>
                </div>
            </div>
        </div>

        <!-- Monthly Progress Card -->
        <div class="rounded-4 p-4 position-relative overflow-hidden" style="background:var(--primary);">
            <div class="position-relative" style="z-index:1;">
                <h5 class="fw-bolder text-white mb-1" style="font-size:1.1rem;">Tiến độ tháng này</h5>
                <p class="opacity-75 fw-medium mb-4" style="font-size:.85rem;color:rgba(255,255,255,.8);">
                    Tiếp tục duy trì phong độ học tập tốt!
                </p>
                <!-- Mini Bar Chart -->
                <div class="d-flex align-items-end gap-1" style="height:72px;">
                    <?php
                    $bars = [30, 50, 20, 80, 40, 100, 60];
                    foreach ($bars as $h):
                    ?>
                    <div class="flex-fill rounded-top-3" style="height:<?= $h ?>%;background:rgba(255,255,255,<?= $h/100 * .8 + .1 ?>);"></div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="position-absolute rounded-circle" style="width:120px;height:120px;background:rgba(255,255,255,.05);filter:blur(20px);bottom:-30px;right:-20px;"></div>
        </div>

        <!-- Upcoming Events List -->
        <div>
            <h5 class="fw-bolder mb-3 d-flex align-items-center gap-2" style="font-size:1rem;">
                <span class="rounded-pill d-inline-block" style="width:5px;height:22px;background:var(--tertiary-container);"></span>
                Lịch sắp tới
            </h5>
            <div class="d-flex flex-column gap-2">
                <?php if (!empty($upcomingThisMonth)): ?>
                    <?php foreach($upcomingThisMonth as $evt): ?>
                    <div class="schedule-event-card">
                        <div class="event-dot" style="background:var(--primary);"></div>
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="fw-bolder mb-0 text-truncate" style="font-size:.9rem;"><?= e($evt['course']) ?></p>
                            <p class="mb-0 fw-medium" style="font-size:.78rem;color:var(--outline);">
                                <?= date('d/m', strtotime($evt['date'])) ?> &bull; <?= e($evt['time'] ?? '') ?>
                            </p>
                        </div>
                        <span class="material-symbols-outlined flex-shrink-0" style="font-size:1.1rem;color:var(--outline);">chevron_right</span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center py-4 rounded-4 border border-dashed" style="border-color:rgba(195,201,176,.5)!important;background:rgba(242,245,227,.5);">
                        <span class="material-symbols-outlined mb-2" style="font-size:2rem;color:var(--outline);">event_upcoming</span>
                        <p class="mb-0 fw-medium" style="color:var(--outline);font-size:.85rem;">Không có lịch học sắp tới.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div><!-- /col-4 -->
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
                    <div class="d-flex justify-content-between gap-2"><strong>${escapeHtml(session.course_name)} - ${escapeHtml(session.class_name)}</strong><span class="badge rounded-pill" style="background:var(--primary-container);color:var(--on-primary-container);">${statusLabels[session.status] || 'Sắp tới'}</span></div>
                    <div class="small text-muted mt-2">${escapeHtml((session.start_time || '').slice(0, 5))} - ${escapeHtml((session.end_time || '').slice(0, 5))} | ${escapeHtml(session.room)}</div>
                </a>`).join('');
        });
    }
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>'"]/g, character => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[character]));
    }
});
</script>