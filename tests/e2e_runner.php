<?php
/**
 * e2e_runner.php — Bộ Điều Khiển Chạy Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm
 * 
 * Cách dùng qua PowerShell / Command Line:
 *   & "D:\xampp\php\php.exe" tests/e2e_runner.php
 *   & "D:\xampp\php\php.exe" tests/e2e_runner.php --role=admin
 *   & "D:\xampp\php\php.exe" tests/e2e_runner.php --role=teacher
 *   & "D:\xampp\php\php.exe" tests/e2e_runner.php --role=student
 *   & "D:\xampp\php\php.exe" tests/e2e_runner.php --role=manager
 *   & "D:\xampp\php\php.exe" tests/e2e_runner.php --role=guest
 */

require_once __DIR__ . '/e2e/RoleButtonTester.php';

// Cấu hình mã màu ANSI cho Terminal
define('ANSI_RESET', "\033[0m");
define('ANSI_BOLD', "\033[1m");
define('ANSI_GREEN', "\033[32m");
define('ANSI_RED', "\033[31m");
define('ANSI_YELLOW', "\033[33m");
define('ANSI_BLUE', "\033[34m");
define('ANSI_MAGENTA', "\033[35m");
define('ANSI_CYAN', "\033[36m");
define('ANSI_WHITE', "\033[37m");
define('ANSI_BG_RED', "\033[41m");
define('ANSI_BG_GREEN', "\033[42m");

// Phân tích tham số dòng lệnh
$options = getopt('', ['role:', 'url:', 'safe:']);
$targetRole = $options['role'] ?? 'all';
$baseUrl = $options['url'] ?? 'http://localhost/EnglishDoAn';
$safeMode = !isset($options['safe']) || filter_var($options['safe'], FILTER_VALIDATE_BOOLEAN);

echo "\n" . ANSI_BOLD . ANSI_CYAN . "╔════════════════════════════════════════════════════════════════════════════╗" . ANSI_RESET . "\n";
echo ANSI_BOLD . ANSI_CYAN . "║     EnglishDoAn - Multi-Role E2E UI Crawler & Button Error Scanner         ║" . ANSI_RESET . "\n";
echo ANSI_BOLD . ANSI_CYAN . "╚════════════════════════════════════════════════════════════════════════════╝" . ANSI_RESET . "\n\n";

echo ANSI_BOLD . "📍 Cấu hình kiểm thử:" . ANSI_RESET . "\n";
echo "  • Base URL    : " . ANSI_YELLOW . $baseUrl . ANSI_RESET . "\n";
echo "  • Vai trò     : " . ANSI_GREEN . strtoupper($targetRole) . ANSI_RESET . "\n";
echo "  • Safe Mode   : " . ($safeMode ? ANSI_GREEN . "BẬT (Tránh bấm nhầm các nút xóa dữ liệu)" . ANSI_RESET : ANSI_RED . "TẮT" . ANSI_RESET) . "\n";
echo "  • Thời gian   : " . date('Y-m-d H:i:s') . "\n\n";

$tester = new RoleButtonTester($baseUrl, $safeMode);
$rolesToRun = ($targetRole === 'all') ? ['guest', 'student', 'teacher', 'manager', 'admin'] : [strtolower($targetRole)];

$allResults = [];
$totalStart = microtime(true);

$progressCallback = function ($event, $role, $data, $context) {
    if ($event === 'login_success') {
        echo "  " . ANSI_GREEN . "✔ [AUTH]" . ANSI_RESET . " $data\n";
    } elseif ($event === 'login_failed') {
        echo "  " . ANSI_RED . "✖ [AUTH FAILED]" . ANSI_RESET . " $data\n";
    } elseif ($event === 'page_visited') {
        $rec = $context['page_record'];
        $statusStr = $rec['status_code'] === 200 
            ? ANSI_GREEN . "HTTP 200" . ANSI_RESET 
            : ANSI_RED . "HTTP " . $rec['status_code'] . ANSI_RESET;
        
        $duration = str_pad($rec['duration_ms'] . 'ms', 8, ' ', STR_PAD_LEFT);
        $elementsCount = "Btns: " . str_pad($rec['buttons_count'], 2, ' ') . " | Links: " . str_pad($rec['links_count'], 2, ' ');
        
        $errBadge = !empty($rec['errors']) ? ANSI_BG_RED . ANSI_WHITE . " ERR: " . count($rec['errors']) . " " . ANSI_RESET . " " : "";
        $warnBadge = !empty($rec['warnings']) ? ANSI_YELLOW . "[WARN: " . count($rec['warnings']) . "]" . ANSI_RESET . " " : "";

        $displayUrl = parse_url($rec['url'], PHP_URL_PATH) . (parse_url($rec['url'], PHP_URL_QUERY) ? '?' . parse_url($rec['url'], PHP_URL_QUERY) : '');
        if (empty($displayUrl)) $displayUrl = '/';

        echo sprintf("    ├── %s [%s] (%s) %s %s%s\n", 
            $statusStr, 
            $duration, 
            $elementsCount, 
            $displayUrl,
            $errBadge,
            $warnBadge
        );

        if (!empty($rec['errors'])) {
            foreach ($rec['errors'] as $e) {
                echo "    │   " . ANSI_RED . "✖ [LỖI]: " . $e['message'] . ANSI_RESET . "\n";
            }
        }
    }
};

foreach ($rolesToRun as $role) {
    echo ANSI_BOLD . ANSI_MAGENTA . "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" . ANSI_RESET . "\n";
    echo ANSI_BOLD . ANSI_MAGENTA . "▶ ĐANG KIỂM THỬ PHÂN QUYỀN: " . strtoupper($role) . ANSI_RESET . "\n";
    echo ANSI_BOLD . ANSI_MAGENTA . "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━" . ANSI_RESET . "\n";

    $result = $tester->testRole($role, $progressCallback);
    $allResults[$role] = $result;

    echo "\n";
}

$totalDuration = round((microtime(true) - $totalStart) * 1000, 2);

// ==========================================
// TỔNG KẾT KẾT QUẢ TRÊN TERMINAL
// ==========================================
echo ANSI_BOLD . ANSI_CYAN . "================================================================================" . ANSI_RESET . "\n";
echo ANSI_BOLD . ANSI_CYAN . "                     BẢNG TỔNG KẾT KIỂM THỬ TỰ ĐỘNG (SUMMARY)                  " . ANSI_RESET . "\n";
echo ANSI_BOLD . ANSI_CYAN . "================================================================================" . ANSI_RESET . "\n";

printf(
    ANSI_BOLD . "%-10s | %-12s | %-8s | %-8s | %-8s | %-8s | %-10s" . ANSI_RESET . "\n",
    "Vai trò", "Đăng nhập", "Số trang", "Nút bấm", "Liên kết", "Lỗi (Err)", "Thời gian"
);
echo "--------------------------------------------------------------------------------\n";

$grandTotalPages = 0;
$grandTotalButtons = 0;
$grandTotalLinks = 0;
$grandTotalErrors = 0;
$grandTotalWarnings = 0;

foreach ($allResults as $role => $r) {
    $errCount = count($r['errors']);
    $warnCount = count($r['warnings']);

    $grandTotalPages += $r['pages_checked'];
    $grandTotalButtons += $r['buttons_tested'];
    $grandTotalLinks += $r['links_clicked'];
    $grandTotalErrors += $errCount;
    $grandTotalWarnings += $warnCount;

    $loginDisplay = $r['login_success'] 
        ? ANSI_GREEN . "✔ THÀNH CÔNG" . ANSI_RESET 
        : ANSI_RED . "✖ THẤT BẠI" . ANSI_RESET;
    
    $errDisplay = $errCount > 0 
        ? ANSI_RED . ANSI_BOLD . $errCount . ANSI_RESET 
        : ANSI_GREEN . "0" . ANSI_RESET;

    printf(
        "%-10s | %-22s | %-8d | %-8d | %-8d | %-17s | %-10s\n",
        strtoupper($role),
        $loginDisplay,
        $r['pages_checked'],
        $r['buttons_tested'],
        $r['links_clicked'],
        $errDisplay,
        round($r['duration_ms']) . " ms"
    );
}

echo "--------------------------------------------------------------------------------\n";
printf(
    ANSI_BOLD . "%-10s | %-12s | %-8d | %-8d | %-8d | %-8s | %-10s" . ANSI_RESET . "\n",
    "TỔNG CỘNG",
    "",
    $grandTotalPages,
    $grandTotalButtons,
    $grandTotalLinks,
    $grandTotalErrors > 0 ? ANSI_RED . "$grandTotalErrors lỗi" . ANSI_RESET : ANSI_GREEN . "0 lỗi" . ANSI_RESET,
    round($totalDuration) . " ms"
);
echo ANSI_BOLD . ANSI_CYAN . "================================================================================" . ANSI_RESET . "\n\n";

// ==========================================
// XUẤT BÁO CÁO HTML & MARKDOWN & JSON
// ==========================================
$reportDir = __DIR__ . '/reports';
if (!is_dir($reportDir)) {
    mkdir($reportDir, 0777, true);
}

// 1. Xuất file JSON
$jsonPath = $reportDir . '/e2e_button_test_report.json';
file_put_contents($jsonPath, json_encode([
    'timestamp'       => date('c'),
    'base_url'        => $baseUrl,
    'total_duration'  => $totalDuration,
    'grand_totals'    => [
        'pages'    => $grandTotalPages,
        'buttons'  => $grandTotalButtons,
        'links'    => $grandTotalLinks,
        'errors'   => $grandTotalErrors,
        'warnings' => $grandTotalWarnings,
    ],
    'results'         => $allResults,
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

// 2. Xuất file Markdown
$mdPath = $reportDir . '/e2e_button_test_report.md';
$mdContent = "# 📊 Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Quét Lỗi Nút Bấm\n\n";
$mdContent .= "- **Thời gian thực hiện**: `" . date('Y-m-d H:i:s') . "`\n";
$mdContent .= "- **Mục tiêu**: `" . $baseUrl . "`\n";
$mdContent .= "- **Tổng thời gian chạy**: `" . round($totalDuration / 1000, 2) . " giây`\n";
$mdContent .= "- **Tổng trang đã quét**: `{$grandTotalPages}` trang\n";
$mdContent .= "- **Tổng nút bấm đã kiểm thử**: `{$grandTotalButtons}` nút\n";
$mdContent .= "- **Tổng liên kết đã quét**: `{$grandTotalLinks}` liên kết\n";
$mdContent .= "- **Tổng lỗi phát hiện**: `" . ($grandTotalErrors > 0 ? "⚠️ {$grandTotalErrors} lỗi" : "✅ 0 lỗi (100% PASS)") . "`\n\n";

$mdContent .= "## 📋 Bảng Tổng Hợp Theo Phân Quyền\n\n";
$mdContent .= "| Vai trò | Trạng thái Đăng nhập | Số trang | Nút bấm | Liên kết | Số lỗi | Cảnh báo | Thời gian |\n";
$mdContent .= "| :--- | :--- | :---: | :---: | :---: | :---: | :---: | :---: |\n";

foreach ($allResults as $role => $r) {
    $loginText = $r['login_success'] ? '✅ Thành công' : '❌ Thất bại';
    $errText = count($r['errors']) > 0 ? '❌ **' . count($r['errors']) . '**' : '✅ 0';
    $warnText = count($r['warnings']) > 0 ? '⚠️ ' . count($r['warnings']) : '0';
    $mdContent .= sprintf(
        "| **%s** | %s | %d | %d | %d | %s | %s | %s ms |\n",
        strtoupper($role),
        $loginText,
        $r['pages_checked'],
        $r['buttons_tested'],
        $r['links_clicked'],
        $errText,
        $warnText,
        round($r['duration_ms'])
    );
}

if ($grandTotalErrors > 0) {
    $mdContent .= "\n## ❌ Danh Sách Chi Tiết Lỗi Phát Hiện\n\n";
    foreach ($allResults as $role => $r) {
        if (!empty($r['errors'])) {
            $mdContent .= "### Phân quyền: `" . strtoupper($role) . "`\n";
            foreach ($r['errors'] as $idx => $err) {
                $num = $idx + 1;
                $url = $err['url'] ?? $err['page_url'] ?? 'N/A';
                $mdContent .= "{$num}. **[{$err['type']}]** tại `{$url}`\n";
                $mdContent .= "   - **Thông báo**: `{$err['message']}`\n";
                if (!empty($err['button_text'])) {
                    $mdContent .= "   - **Nút bấm liên quan**: `{$err['button_text']}` (Target: `{$err['target_id']}`)\n";
                }
            }
            $mdContent .= "\n";
        }
    }
} else {
    $mdContent .= "\n> [!TIP]\n> **Tuyệt vời!** Tất cả các trang và nút bấm của các phân quyền đều hoạt động trơn tru không có lỗi HTTP 500, lỗi cú pháp PHP, hay lỗi Modal target nào.\n";
}

file_put_contents($mdPath, $mdContent);

// 3. Xuất file HTML Report trực quan
$htmlPath = $reportDir . '/e2e_button_test_report.html';
$htmlContent = '<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Báo Cáo Kiểm Thử Tự Động Giao Diện & Nút Bấm - EnglishDoAn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .hero-card { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); color: #fff; border-radius: 16px; }
        .stat-card { border-radius: 12px; transition: transform 0.2s; border: none; }
        .stat-card:hover { transform: translateY(-3px); }
        .badge-role { font-size: 0.85rem; padding: 6px 12px; border-radius: 8px; }
        .role-admin { background: #fee2e2; color: #991b1b; }
        .role-manager { background: #e0e7ff; color: #3730a3; }
        .role-teacher { background: #fef3c7; color: #92400e; }
        .role-student { background: #dcfce7; color: #166534; }
        .role-guest { background: #f1f5f9; color: #475569; }
        .card-custom { border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
    </style>
</head>
<body class="py-4">
<div class="container-fluid px-lg-5">

    <!-- HERO HEADER -->
    <div class="hero-card p-4 p-md-5 mb-4 shadow">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <span class="badge bg-primary px-3 py-2 mb-2"><i class="fas fa-robot me-1"></i> QA E2E Test Suite</span>
                <h1 class="h2 fw-bold mb-1">Báo Cáo Kiểm Thử Tự Động Đa Phân Quyền & Nút Bấm</h1>
                <p class="text-white-50 mb-0">Tự động đăng nhập, quét phân cấp DOM và kích hoạt tương tác trên toàn hệ thống <strong>EnglishDoAn</strong></p>
            </div>
            <div class="text-end">
                <div class="small text-white-50">Thời gian chạy</div>
                <div class="fw-bold fs-5">' . date('d/m/Y H:i:s') . '</div>
                <span class="badge bg-success-subtle text-success border border-success-subtle mt-1">Host: ' . htmlspecialchars($baseUrl) . '</span>
            </div>
        </div>
    </div>

    <!-- STAT METRICS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm border-start border-4 border-primary">
                <div class="text-muted small">Tổng Trang Đã Quét</div>
                <div class="fs-3 fw-bold text-primary">' . $grandTotalPages . '</div>
                <div class="small text-muted"><i class="fas fa-file-alt me-1"></i> 5 phân quyền</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm border-start border-4 border-info">
                <div class="text-muted small">Tổng Nút Bấm Đã Quét</div>
                <div class="fs-3 fw-bold text-info">' . $grandTotalButtons . '</div>
                <div class="small text-muted"><i class="fas fa-mouse-pointer me-1"></i> Buttons & Modals</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm border-start border-4 border-warning">
                <div class="text-muted small">Tổng Liên Kết Đã Quét</div>
                <div class="fs-3 fw-bold text-warning">' . $grandTotalLinks . '</div>
                <div class="small text-muted"><i class="fas fa-link me-1"></i> Links nội bộ</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card bg-white p-3 shadow-sm border-start border-4 ' . ($grandTotalErrors > 0 ? 'border-danger' : 'border-success') . '">
                <div class="text-muted small">Tổng Lỗi Phát Hiện</div>
                <div class="fs-3 fw-bold ' . ($grandTotalErrors > 0 ? 'text-danger' : 'text-success') . '">' . $grandTotalErrors . '</div>
                <div class="small text-muted">' . ($grandTotalErrors === 0 ? '<i class="fas fa-check-circle text-success me-1"></i> 100% Hoàn Hảo' : '<i class="fas fa-exclamation-triangle text-danger me-1"></i> Cần khắc phục') . '</div>
            </div>
        </div>
    </div>

    <!-- ROLE SUMMARY TABLE -->
    <div class="card card-custom bg-white mb-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="fw-bold mb-0"><i class="fas fa-users-cog text-primary me-2"></i>Chi Tiết Theo Từng Phân Quyền</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Vai Trò (Role)</th>
                        <th>Đăng Nhập</th>
                        <th class="text-center">Số Trang Quét</th>
                        <th class="text-center">Nút Bấm</th>
                        <th class="text-center">Liên Kết</th>
                        <th class="text-center">Lỗi (Errors)</th>
                        <th class="text-center">Cảnh Báo</th>
                        <th class="text-end pe-4">Thời Gian</th>
                    </tr>
                </thead>
                <tbody>';

foreach ($allResults as $role => $r) {
    $errCount = count($r['errors']);
    $warnCount = count($r['warnings']);
    $htmlContent .= '
                    <tr>
                        <td class="ps-4">
                            <span class="badge badge-role role-' . $role . ' fw-bold">' . strtoupper($role) . '</span>
                        </td>
                        <td>' . ($r['login_success'] ? '<span class="text-success"><i class="fas fa-check-circle me-1"></i> Thành công</span>' : '<span class="text-danger"><i class="fas fa-times-circle me-1"></i> Thất bại</span>') . '</td>
                        <td class="text-center fw-semibold">' . $r['pages_checked'] . '</td>
                        <td class="text-center fw-semibold">' . $r['buttons_tested'] . '</td>
                        <td class="text-center fw-semibold">' . $r['links_clicked'] . '</td>
                        <td class="text-center">' . ($errCount > 0 ? '<span class="badge bg-danger rounded-pill px-3">' . $errCount . '</span>' : '<span class="badge bg-success-subtle text-success border rounded-pill px-3">0</span>') . '</td>
                        <td class="text-center">' . ($warnCount > 0 ? '<span class="badge bg-warning-subtle text-warning border rounded-pill px-3">' . $warnCount . '</span>' : '<span class="text-muted small">0</span>') . '</td>
                        <td class="text-end pe-4 text-muted">' . round($r['duration_ms']) . ' ms</td>
                    </tr>';
}

$htmlContent .= '
                </tbody>
            </table>
        </div>
    </div>';

// DETAILS OF ERRORS IF ANY
if ($grandTotalErrors > 0) {
    $htmlContent .= '
    <div class="card card-custom bg-white mb-4 border-danger">
        <div class="card-header bg-danger text-white py-3">
            <h5 class="fw-bold mb-0"><i class="fas fa-bug me-2"></i>Danh Sách Lỗi Kỹ Thuật Cần Khắc Phục</h5>
        </div>
        <div class="card-body p-4">
            <div class="accordion" id="errorAccordion">';

    $errIdx = 0;
    foreach ($allResults as $role => $r) {
        if (!empty($r['errors'])) {
            foreach ($r['errors'] as $e) {
                $errIdx++;
                $url = $e['url'] ?? $e['page_url'] ?? 'N/A';
                $htmlContent .= '
                <div class="accordion-item mb-2 border rounded">
                    <h2 class="accordion-header" id="heading' . $errIdx . '">
                        <button class="accordion-button collapsed py-2 text-danger fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapse' . $errIdx . '">
                            <span class="badge bg-danger me-2">' . strtoupper($role) . '</span>
                            [' . htmlspecialchars($e['type']) . '] ' . htmlspecialchars($e['message']) . '
                        </button>
                    </h2>
                    <div id="collapse' . $errIdx . '" class="accordion-collapse collapse" data-bs-parent="#errorAccordion">
                        <div class="accordion-body bg-light">
                            <p class="mb-1"><strong>URL gặp lỗi:</strong> <code>' . htmlspecialchars($url) . '</code></p>
                            <p class="mb-1"><strong>Chi tiết thông báo:</strong> <pre class="bg-dark text-danger p-2 rounded small">' . htmlspecialchars($e['message']) . '</pre></p>
                        </div>
                    </div>
                </div>';
            }
        }
    }

    $htmlContent .= '
            </div>
        </div>
    </div>';
}

// LOGS OF PAGES VISITED ACCORDION
$htmlContent .= '
    <div class="card card-custom bg-white mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0"><i class="fas fa-list-check text-success me-2"></i>Nhật Ký Quét Chi Tiết Các Trang (Per-Role Page Audit)</h5>
        </div>
        <div class="card-body p-4">
            <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">';

$isFirstTab = true;
foreach ($allResults as $role => $r) {
    $activeClass = $isFirstTab ? 'active' : '';
    $htmlContent .= '
                <li class="nav-item" role="presentation">
                    <button class="nav-link ' . $activeClass . ' fw-bold text-capitalize" id="pills-' . $role . '-tab" data-bs-toggle="pill" data-bs-target="#pills-' . $role . '" type="button" role="tab">
                        ' . $role . ' <span class="badge bg-secondary ms-1">' . count($r['visited_pages']) . '</span>
                    </button>
                </li>';
    $isFirstTab = false;
}

$htmlContent .= '
            </ul>
            <div class="tab-content" id="pills-tabContent">';

$isFirstTabContent = true;
foreach ($allResults as $role => $r) {
    $activeContentClass = $isFirstTabContent ? 'show active' : '';
    $htmlContent .= '
                <div class="tab-pane fade ' . $activeContentClass . '" id="pills-' . $role . '" role="tabpanel">
                    <div class="table-responsive">
                        <table class="table table-sm table-striped align-middle">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>URL Trang</th>
                                    <th class="text-center">HTTP Status</th>
                                    <th class="text-center">Nút Bấm</th>
                                    <th class="text-center">Liên Kết</th>
                                    <th class="text-end">Phản Hồi</th>
                                </tr>
                            </thead>
                            <tbody>';

    foreach ($r['visited_pages'] as $pIdx => $p) {
        $pNum = $pIdx + 1;
        $statusBadge = $p['status_code'] === 200 
            ? '<span class="badge bg-success">200 OK</span>' 
            : '<span class="badge bg-danger">' . $p['status_code'] . '</span>';
        
        $htmlContent .= '
                                <tr>
                                    <td>' . $pNum . '</td>
                                    <td><a href="' . htmlspecialchars($p['url']) . '" target="_blank" class="text-decoration-none text-dark fw-medium font-monospace small">' . htmlspecialchars($p['url']) . '</a></td>
                                    <td class="text-center">' . $statusBadge . '</td>
                                    <td class="text-center">' . $p['buttons_count'] . '</td>
                                    <td class="text-center">' . $p['links_count'] . '</td>
                                    <td class="text-end text-muted small">' . $p['duration_ms'] . ' ms</td>
                                </tr>';
    }

    $htmlContent .= '
                            </tbody>
                        </table>
                    </div>
                </div>';
    $isFirstTabContent = false;
}

$htmlContent .= '
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="text-center text-muted small py-4">
        EnglishDoAn QA E2E Test Suite &bull; Báo cáo được sinh tự động &bull; ' . date('Y') . '
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>';

file_put_contents($htmlPath, $htmlContent);

echo ANSI_BOLD . "📁 Báo cáo chi tiết đã được xuất ra:" . ANSI_RESET . "\n";
echo "  • Markdown : " . ANSI_CYAN . $mdPath . ANSI_RESET . "\n";
echo "  • HTML     : " . ANSI_GREEN . $htmlPath . ANSI_RESET . "\n";
echo "  • JSON     : " . ANSI_YELLOW . $jsonPath . ANSI_RESET . "\n\n";

if ($grandTotalErrors > 0) {
    exit(1);
} else {
    echo ANSI_BOLD . ANSI_GREEN . "🎉 TẤT CẢ KIỂM THỬ ĐỀU THÀNH CÔNG VỚI TỈ LỆ 100% PASS! 🎉" . ANSI_RESET . "\n\n";
    exit(0);
}
