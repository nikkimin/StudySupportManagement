<?php
/**
 * app/views/partials/date_filter_bar.php
 * Thanh điều khiển bộ lọc thời gian đa mốc linh hoạt (Time Travel Filter Engine)
 *
 * @var array  $parsedFilter [start_date, end_date, preset, label, specific_date, raw_start, raw_end, has_filter]
 * @var string $filterAction (Optional: URL action của form, default "")
 * @var string $extraClass   (Optional: CSS classes)
 */
$filterAction = $filterAction ?? '';
$extraClass   = $extraClass ?? 'mb-4';
$preset       = $parsedFilter['preset'] ?? '';
$specificDate = $parsedFilter['specific_date'] ?? '';
$rawStart     = $parsedFilter['raw_start'] ?? '';
$rawEnd       = $parsedFilter['raw_end'] ?? '';
$filterLabel  = $parsedFilter['label'] ?? 'Toàn bộ thời gian';
$hasFilter    = !empty($parsedFilter['has_filter']);
?>

<form method="GET" action="<?= e(explode('?', $filterAction)[0]) ?>" class="card-custom p-3 bg-surface-container-low border-0 shadow-sm rounded-4 no-print <?= e($extraClass) ?>" id="globalTimeFilterForm">
    <?php foreach ($_GET as $key => $val): ?>
        <?php if (!in_array($key, ['date_preset', 'specific_date', 'start_date', 'end_date']) && is_scalar($val)): ?>
            <input type="hidden" name="<?= e($key) ?>" value="<?= e((string)$val) ?>">
        <?php endif; ?>
    <?php endforeach; ?>
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2.5">
        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Icon & Label -->
            <div class="d-flex align-items-center gap-1.5 text-primary-custom me-1">
                <span class="material-symbols-outlined fs-5">history_toggle_off</span>
                <span class="fw-bold small text-on-surface text-nowrap">Khung thời gian:</span>
            </div>

            <!-- Dropdown Mốc thời gian -->
            <select name="date_preset" id="timeFilterPresetSelect" class="form-select form-select-sm w-auto rounded-pill px-3 fw-semibold border-0 shadow-xs" style="width: auto; min-width: 180px; max-width: 260px; background-color: var(--surface-container-lowest);" onchange="onTimeFilterPresetChange(this.value)">
                <option value="" <?= empty($preset) ? 'selected' : '' ?>>Toàn bộ thời gian</option>
                <optgroup label="⏱️ Gần đây">
                    <option value="today" <?= $preset === 'today' ? 'selected' : '' ?>>Hôm nay</option>
                    <option value="yesterday" <?= $preset === 'yesterday' ? 'selected' : '' ?>>Hôm qua (1 ngày trước)</option>
                    <option value="7days" <?= $preset === '7days' ? 'selected' : '' ?>>7 ngày qua</option>
                    <option value="week" <?= $preset === 'week' ? 'selected' : '' ?>>Tuần này</option>
                    <option value="last_week" <?= $preset === 'last_week' ? 'selected' : '' ?>>Tuần trước (1 tuần trước)</option>
                </optgroup>
                <optgroup label="📅 Theo tháng / Quý">
                    <option value="month" <?= $preset === 'month' ? 'selected' : '' ?>>Tháng này</option>
                    <option value="last_month" <?= $preset === 'last_month' ? 'selected' : '' ?>>Tháng trước (1 tháng trước)</option>
                    <option value="3months" <?= $preset === '3months' ? 'selected' : '' ?>>3 tháng qua (1 quý)</option>
                    <option value="6months" <?= $preset === '6months' ? 'selected' : '' ?>>6 tháng qua</option>
                </optgroup>
                <optgroup label="📆 Theo năm">
                    <option value="year" <?= $preset === 'year' ? 'selected' : '' ?>>Năm nay (<?= date('Y') ?>)</option>
                    <option value="last_year" <?= $preset === 'last_year' ? 'selected' : '' ?>>Năm trước (<?= (int)date('Y') - 1 ?>)</option>
                </optgroup>
                <optgroup label="🎯 Tùy chọn linh hoạt">
                    <option value="single_date" <?= $preset === 'single_date' ? 'selected' : '' ?>>Chọn 1 ngày cụ thể trong năm</option>
                    <option value="custom" <?= $preset === 'custom' ? 'selected' : '' ?>>Khoảng ngày tùy chọn (Từ - Đến)</option>
                </optgroup>
            </select>

            <!-- Input: 1 ngày cụ thể -->
            <div id="filterSingleDateWrapper" class="<?= $preset === 'single_date' ? 'd-flex' : 'd-none' ?> align-items-center gap-1.5">
                <input type="date" name="specific_date" id="filterSpecificDateInput" class="form-control form-control-sm rounded-pill px-3 border-0 shadow-xs" style="background-color: var(--surface-container-lowest); max-width: 160px;" value="<?= e($specificDate) ?>" title="Chọn 1 ngày cụ thể trong năm">
            </div>

            <!-- Input: Khoảng ngày tùy chọn -->
            <div id="filterCustomRangeWrapper" class="<?= $preset === 'custom' ? 'd-flex' : 'd-none' ?> align-items-center gap-1.5">
                <input type="date" name="start_date" id="filterStartDateInput" class="form-control form-control-sm rounded-pill px-2.5 border-0 shadow-xs" style="background-color: var(--surface-container-lowest); max-width: 140px;" value="<?= e($rawStart) ?>" placeholder="Từ ngày">
                <span class="text-outline extra-small">đến</span>
                <input type="date" name="end_date" id="filterEndDateInput" class="form-control form-control-sm rounded-pill px-2.5 border-0 shadow-xs" style="background-color: var(--surface-container-lowest); max-width: 140px;" value="<?= e($rawEnd) ?>" placeholder="Đến ngày">
            </div>

            <!-- Nút Áp dụng -->
            <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3.5 fw-bold shadow-xs d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">filter_alt</span>
                <span>Lọc</span>
            </button>
        </div>

        <!-- Nhãn trạng thái & Đặt lại -->
        <div class="d-flex align-items-center gap-2 ms-auto ms-sm-0">
            <span class="badge bg-surface-container-high text-on-surface rounded-pill px-3 py-1.5 extra-small fw-semibold d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6 text-primary">calendar_month</span>
                <span><?= e($filterLabel) ?></span>
            </span>

            <?php if ($hasFilter): ?>
                <?php
                $resetParams = $_GET;
                unset($resetParams['date_preset'], $resetParams['specific_date'], $resetParams['start_date'], $resetParams['end_date']);
                $resetUrl = explode('?', $_SERVER['REQUEST_URI'] ?? '')[0] . (!empty($resetParams) ? '?' . http_build_query($resetParams) : '');
                ?>
                <a href="<?= e($resetUrl) ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-2.5 py-1 extra-small fw-semibold d-inline-flex align-items-center gap-1" title="Xóa bộ lọc để xem toàn thời gian">
                    <span class="material-symbols-outlined fs-6">restart_alt</span>
                    <span class="d-none d-md-inline">Đặt lại</span>
                </a>
            <?php endif; ?>
        </div>
    </div>
</form>

<script>
function onTimeFilterPresetChange(val) {
    const singleWrap = document.getElementById('filterSingleDateWrapper');
    const customWrap = document.getElementById('filterCustomRangeWrapper');
    
    if (singleWrap) {
        if (val === 'single_date') {
            singleWrap.classList.remove('d-none');
            singleWrap.classList.add('d-flex');
            const inp = document.getElementById('filterSpecificDateInput');
            if (inp && !inp.value) {
                inp.value = new Date().toISOString().split('T')[0];
            }
        } else {
            singleWrap.classList.add('d-none');
            singleWrap.classList.remove('d-flex');
        }
    }

    if (customWrap) {
        if (val === 'custom') {
            customWrap.classList.remove('d-none');
            customWrap.classList.add('d-flex');
        } else {
            customWrap.classList.add('d-none');
            customWrap.classList.remove('d-flex');
        }
    }

    // Nếu chọn các preset nhanh (hôm nay, hôm qua, tháng trước...), tự submit form luôn
    if (val !== 'single_date' && val !== 'custom') {
        const form = document.getElementById('globalTimeFilterForm');
        if (form) form.submit();
    }
}
</script>
