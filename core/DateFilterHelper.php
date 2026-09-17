<?php
/**
 * core/DateFilterHelper.php
 * Tiện ích phân tích và chuẩn hóa bộ lọc thời gian đa mốc linh hoạt (Time Travel Filter Engine).
 */
class DateFilterHelper
{
    /**
     * Danh sách các preset hỗ trợ và nhãn hiển thị.
     */
    public const PRESETS = [
        ''           => 'Toàn bộ thời gian',
        'today'      => 'Hôm nay',
        'yesterday'  => 'Hôm qua (1 ngày trước)',
        '7days'      => '7 ngày qua',
        'week'       => 'Tuần này',
        'last_week'  => 'Tuần trước (1 tuần trước)',
        'month'      => 'Tháng này',
        'last_month' => 'Tháng trước (1 tháng trước)',
        '3months'    => '3 tháng qua (1 quý)',
        '6months'    => '6 tháng qua',
        'year'       => 'Năm nay',
        'last_year'  => 'Năm trước (1 năm trước)',
        'single_date'=> '1 ngày cụ thể trong năm',
        'custom'     => 'Tùy chọn khoảng ngày',
    ];

    /**
     * Phân tích query params ($_GET) và trả về start_date, end_date cùng metadata.
     *
     * @param array $params Mảng dữ liệu ($_GET hoặc mảng tùy chỉnh)
     * @return array [
     *    'start_date'    => ?string 'Y-m-d H:i:s',
     *    'end_date'      => ?string 'Y-m-d H:i:s',
     *    'preset'        => string,
     *    'label'         => string,
     *    'specific_date' => string 'Y-m-d',
     *    'raw_start'     => string 'Y-m-d',
     *    'raw_end'       => string 'Y-m-d',
     *    'has_filter'    => bool
     * ]
     */
    public static function parse(array $params): array
    {
        $preset       = trim($params['date_preset'] ?? '');
        $specificDate = trim($params['specific_date'] ?? '');
        $rawStart     = trim($params['start_date'] ?? $params['from_date'] ?? '');
        $rawEnd       = trim($params['end_date'] ?? $params['to_date'] ?? '');

        $startDate = null;
        $endDate   = null;
        $label     = self::PRESETS[''];
        $hasFilter = false;

        // Tự động nhận diện nếu người dùng chỉ nhập specific_date
        if (!empty($specificDate) && empty($preset)) {
            $preset = 'single_date';
        }

        // Tự động nhận diện nếu người dùng nhập raw_start và raw_end mà không set preset
        if (!empty($rawStart) && !empty($rawEnd) && empty($preset)) {
            $preset = 'custom';
        }

        switch ($preset) {
            case 'today':
                $startDate = date('Y-m-d 00:00:00');
                $endDate   = date('Y-m-d 23:59:59');
                $label     = 'Hôm nay (' . date('d/m/Y') . ')';
                $hasFilter = true;
                break;

            case 'yesterday':
                $yesterday = date('Y-m-d', strtotime('-1 day'));
                $startDate = $yesterday . ' 00:00:00';
                $endDate   = $yesterday . ' 23:59:59';
                $label     = 'Hôm qua (' . date('d/m/Y', strtotime($yesterday)) . ')';
                $hasFilter = true;
                break;

            case '7days':
                $startDate = date('Y-m-d 00:00:00', strtotime('-6 days'));
                $endDate   = date('Y-m-d 23:59:59');
                $label     = '7 ngày qua (' . date('d/m', strtotime('-6 days')) . ' - ' . date('d/m/Y') . ')';
                $hasFilter = true;
                break;

            case 'week':
                $startDate = date('Y-m-d 00:00:00', strtotime('monday this week'));
                $endDate   = date('Y-m-d 23:59:59', strtotime('sunday this week'));
                $label     = 'Tuần này (' . date('d/m', strtotime('monday this week')) . ' - ' . date('d/m/Y', strtotime('sunday this week')) . ')';
                $hasFilter = true;
                break;

            case 'last_week':
                $startDate = date('Y-m-d 00:00:00', strtotime('monday last week'));
                $endDate   = date('Y-m-d 23:59:59', strtotime('sunday last week'));
                $label     = 'Tuần trước (' . date('d/m', strtotime('monday last week')) . ' - ' . date('d/m/Y', strtotime('sunday last week')) . ')';
                $hasFilter = true;
                break;

            case 'month':
                $startDate = date('Y-m-01 00:00:00');
                $endDate   = date('Y-m-t 23:59:59');
                $label     = 'Tháng này (' . date('m/Y') . ')';
                $hasFilter = true;
                break;

            case 'last_month':
                $startDate = date('Y-m-01 00:00:00', strtotime('first day of last month'));
                $endDate   = date('Y-m-t 23:59:59', strtotime('last day of last month'));
                $label     = 'Tháng trước (' . date('m/Y', strtotime('first day of last month')) . ')';
                $hasFilter = true;
                break;

            case '3months':
                $startDate = date('Y-m-d 00:00:00', strtotime('-90 days'));
                $endDate   = date('Y-m-d 23:59:59');
                $label     = '3 tháng qua (90 ngày)';
                $hasFilter = true;
                break;

            case '6months':
                $startDate = date('Y-m-d 00:00:00', strtotime('-180 days'));
                $endDate   = date('Y-m-d 23:59:59');
                $label     = '6 tháng qua (180 ngày)';
                $hasFilter = true;
                break;

            case 'year':
                $startDate = date('Y-01-01 00:00:00');
                $endDate   = date('Y-12-31 23:59:59');
                $label     = 'Năm nay (' . date('Y') . ')';
                $hasFilter = true;
                break;

            case 'last_year':
                $lastYear  = (int)date('Y') - 1;
                $startDate = $lastYear . '-01-01 00:00:00';
                $endDate   = $lastYear . '-12-31 23:59:59';
                $label     = 'Năm trước (' . $lastYear . ')';
                $hasFilter = true;
                break;

            case 'single_date':
                if (!empty($specificDate)) {
                    $ts = strtotime($specificDate);
                    if ($ts !== false) {
                        $cleanDate = date('Y-m-d', $ts);
                        $startDate = $cleanDate . ' 00:00:00';
                        $endDate   = $cleanDate . ' 23:59:59';
                        $label     = 'Ngày ' . date('d/m/Y', $ts);
                        $hasFilter = true;
                    }
                }
                break;

            case 'custom':
                if (!empty($rawStart) && !empty($rawEnd)) {
                    $sTs = strtotime($rawStart);
                    $eTs = strtotime($rawEnd);
                    if ($sTs !== false && $eTs !== false) {
                        if ($sTs > $eTs) {
                            $tmp = $sTs; $sTs = $eTs; $eTs = $tmp;
                            $tmpDate = $rawStart; $rawStart = $rawEnd; $rawEnd = $tmpDate;
                        }
                        $startDate = date('Y-m-d 00:00:00', $sTs);
                        $endDate   = date('Y-m-d 23:59:59', $eTs);
                        $label     = 'Từ ' . date('d/m/Y', $sTs) . ' đến ' . date('d/m/Y', $eTs);
                        $hasFilter = true;
                    }
                } elseif (!empty($rawStart)) {
                    $sTs = strtotime($rawStart);
                    $startDate = date('Y-m-d 00:00:00', $sTs);
                    $label     = 'Từ ngày ' . date('d/m/Y', $sTs);
                    $hasFilter = true;
                } elseif (!empty($rawEnd)) {
                    $eTs = strtotime($rawEnd);
                    $endDate   = date('Y-m-d 23:59:59', $eTs);
                    $label     = 'Đến ngày ' . date('d/m/Y', $eTs);
                    $hasFilter = true;
                }
                break;

            default:
                $preset    = '';
                $label     = 'Toàn bộ thời gian';
                $hasFilter = false;
                break;
        }

        return [
            'start_date'    => $startDate,
            'end_date'      => $endDate,
            'preset'        => $preset,
            'label'         => $label,
            'specific_date' => $specificDate,
            'raw_start'     => $rawStart,
            'raw_end'       => $rawEnd,
            'has_filter'    => $hasFilter,
        ];
    }
}
