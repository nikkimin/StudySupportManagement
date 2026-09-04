<?php
$levelLabel = ['beginner' => 'Sơ cấp', 'intermediate' => 'Trung cấp', 'advanced' => 'Nâng cao'];
$lv = $report['level'] ?? '';
$levelText = $levelLabel[$lv] ?? $lv;

$reportDate = !empty($report['report_date']) ? strtotime($report['report_date']) : time();
$dayText = date('d', $reportDate);
$monthText = date('m', $reportDate);
$yearText = date('Y', $reportDate);

$speaking_details = json_decode($report['speaking_details'] ?? '{}', true);
$wt1_details = json_decode($report['writing_task1_details'] ?? '{}', true);
$wt2_details = json_decode($report['writing_task2_details'] ?? '{}', true);
$has_speaking_details = !empty($speaking_details);
$has_writing_details = !empty($wt1_details) || !empty($wt2_details);

// Helper function to format comments beautifully matching the image
function formatReportComment(?string $text): string {
    if (empty($text)) return '<i>Chưa có nhận xét</i>';
    
    // Convert newlines to breaks, and replace bullet symbols or prefixes with beautiful icons
    $lines = explode("\n", $text);
    $html = '';
    
    foreach ($lines as $line) {
        $trimmed = trim($line);
        if (empty($trimmed)) continue;
        
        if (str_starts_with($trimmed, 'Nhận xét chung')) {
            $html .= '<div class="fw-bold text-dark mt-2 mb-1"><span class="material-symbols-outlined align-middle fs-6 me-1 text-primary">chat_bubble</span> Nhận xét chung</div>';
            $content = trim(str_replace('Nhận xét chung:', '', $trimmed));
            if (!empty($content)) $html .= '<p class="mb-2 ps-3 fw-medium text-secondary">' . e($content) . '</p>';
        } elseif (str_starts_with($trimmed, 'Những gì bạn có thể làm được') || str_starts_with($trimmed, '[✓]') || str_starts_with($trimmed, 'Những gì có thể làm được')) {
            $html .= '<div class="fw-bold text-success mt-2 mb-1"><i class="fa-solid fa-square-check me-1"></i> Những gì bạn có thể làm được:</div>';
        } elseif (str_starts_with($trimmed, 'Những điểm cần cải thiện') || str_starts_with($trimmed, '[✗]') || str_starts_with($trimmed, 'Điểm cần cải thiện')) {
            $html .= '<div class="fw-bold text-danger mt-2 mb-1"><i class="fa-solid fa-square-xmark me-1"></i> Những điểm cần cải thiện:</div>';
        } elseif (str_starts_with($trimmed, 'Cách cải thiện') || str_starts_with($trimmed, '[ ]')) {
            $html .= '<div class="fw-bold text-primary mt-2 mb-1"><i class="fa-solid fa-square-pen me-1"></i> Cách cải thiện:</div>';
        } elseif (str_starts_with($trimmed, '-') || str_starts_with($trimmed, '*')) {
            $bulletText = trim(substr($trimmed, 1));
            $html .= '<div class="ps-3 mb-1 text-secondary" style="font-size: 0.82rem; text-align: justify;"><span class="me-1">•</span>' . e($bulletText) . '</div>';
        } else {
            $html .= '<p class="mb-1 text-secondary" style="font-size: 0.82rem; text-align: justify;">' . e($trimmed) . '</p>';
        }
    }
    return $html;
}
?>

<div class="no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <a href="<?= url('assessments') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 d-inline-flex align-items-center gap-1">
            <span class="material-symbols-outlined fs-6">arrow_back</span> Quay lại danh sách
        </a>
        <div class="d-flex align-items-center gap-2">
            <?php if ($role === 'admin' || $role === 'teacher' || $role === 'manager'): ?>
            <a href="<?= url('assessments/edit/' . $report['id']) ?>" class="btn btn-warning rounded-pill px-4 fw-semibold d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">edit</span> Chỉnh sửa phiếu
            </a>
            <?php endif; ?>
            <button type="button" onclick="window.print()" class="btn btn-primary rounded-pill px-4 d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">print</span> In báo cáo
            </button>
        </div>
    </div>

    <?php if (!empty($pendingRequest)): ?>
    <div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between p-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <span class="material-symbols-outlined fs-2 text-warning">pending_actions</span>
            <div>
                <h6 class="alert-heading mb-1 fw-bold">Phiếu đánh giá này hiện đang có yêu cầu thay đổi chờ Manager phê duyệt</h6>
                <div class="small">
                    Loại yêu cầu: <strong><?= $pendingRequest['action_type'] === 'delete' ? 'Xóa bỏ' : 'Cập nhật' ?></strong> | 
                    Người đề xuất: <strong><?= htmlspecialchars($pendingRequest['requested_by_name'] ?? 'Admin') ?></strong> 
                    vào lúc <?= date('H:i d/m/Y', strtotime($pendingRequest['created_at'])) ?>.
                </div>
            </div>
        </div>
        <?php if ($role === 'manager'): ?>
        <a href="<?= url('manager/change-requests/show/' . $pendingRequest['id']) ?>" class="btn btn-sm btn-warning rounded-pill px-3 fw-bold">
            Xem & Duyệt
        </a>
        <?php elseif ($role === 'admin'): ?>
        <a href="<?= url('admin/change-requests/show/' . $pendingRequest['id']) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3">
            Xem yêu cầu
        </a>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<!-- CONTAINER BÁO CÁO (KIỂU CHỮ GIẤY A4 CHUẨN IN) -->
<div class="assessment-print-container shadow-sm p-5 bg-white mx-auto text-dark" style="max-width: 850px; font-family: 'Times New Roman', Times, serif; font-size: 14px; line-height: 1.5; color: #000;">
    
    <!-- Header của IELTS Login -->
    <div class="row align-items-center mb-4 text-center text-md-start">
        <div class="col-12 col-md-6 d-flex flex-column align-items-center align-items-md-start mb-3 mb-md-0">
            <span class="fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Công Ty Cổ Phần Giáo Dục Login Language</span>
            <div class="d-flex align-items-center gap-2 mt-2">
                <img src="<?= url('default_images/logo.svg') ?>" alt="IELTS LOGIN" style="max-height: 42px; width: auto;">
                <span class="fw-bold" style="font-size: 18px; color: #16538E;">IELTS LOGIN</span>
            </div>
        </div>
        <div class="col-12 col-md-6 text-center text-md-end">
            <span class="fw-bold text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Cộng Hòa Xã Hội Chủ Nghĩa Việt Nam</span>
            <div class="fw-bold mt-1" style="font-size: 12px; text-decoration: underline; text-underline-offset: 3px;">Độc lập – Tự do – Hạnh phúc</div>
        </div>
    </div>

    <div class="text-center my-4">
        <h3 class="fw-bold text-uppercase" style="font-size: 18px; letter-spacing: 0.5px; margin-bottom: 20px; color: #000;">Thông Báo Kết Quả Đánh Giá Giữa Khóa</h3>
    </div>

    <!-- Thông tin học viên -->
    <div class="student-info-grid mb-4" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px 30px;">
        <div>
            <strong>Họ và tên:</strong> <?= e($report['student_name']) ?>
        </div>
        <div>
            <strong>Trình độ:</strong> <?= e($levelText) ?>
        </div>
        <div>
            <strong>Lớp:</strong> <?= e($report['class_name']) ?>
        </div>
        <div>
            <strong>Giám khảo chấm thi:</strong> <?= e($report['examiner_name'] ?: '—') ?>
        </div>
        <div>
            <strong>GVCN:</strong> <?= e($report['teacher_name'] ?: '—') ?>
        </div>
    </div>

    <!-- 1. BẢNG ĐIỂM CHI TIẾT CÁC KỸ NĂNG -->
    <div class="mt-4 mb-4">
        <h5 class="fw-bold text-uppercase" style="font-size: 12px; margin-bottom: 10px;">1. Bảng Điểm Chi Tiết Các Kỹ Năng</h5>
        <table class="table table-bordered border-dark text-dark" style="border-collapse: collapse; width: 100%; border: 1.5px solid #000;">
            <thead>
                <tr class="text-center" style="background-color: #f2f2f2;">
                    <th style="border: 1px solid #000; width: 15%; padding: 8px; font-weight: bold; font-size: 12px;">Kỹ năng</th>
                    <th style="border: 1px solid #000; width: 12%; padding: 8px; font-weight: bold; font-size: 12px;">Điểm số</th>
                    <th style="border: 1px solid #000; width: 15%; padding: 8px; font-weight: bold; font-size: 12px;">Điểm IELTS tương ứng</th>
                    <th style="border: 1px solid #000; width: 58%; padding: 8px; font-weight: bold; font-size: 12px;">Nhận xét về bài kiểm tra</th>
                </tr>
            </thead>
            <tbody>
                <!-- Listening -->
                <tr>
                    <td class="text-center align-middle" style="border: 1px solid #000; padding: 10px;">
                        <strong>Nghe</strong><br><span class="text-secondary" style="font-size:11px;">(Listening)</span>
                    </td>
                    <td class="text-center align-middle fw-bold" style="border: 1px solid #000; padding: 10px; font-size: 14px;">
                        <?= e($report['listening_score'] ?: '—') ?>
                    </td>
                    <td class="text-center align-middle fw-bold" style="border: 1px solid #000; padding: 10px; font-size: 14px; color: #16538E;">
                        <?= e($report['listening_ielts'] ?: '—') ?>
                    </td>
                    <td style="border: 1px solid #000; padding: 10px;">
                        <?= formatReportComment($report['listening_comment']) ?>
                    </td>
                </tr>
                <!-- Reading -->
                <tr>
                    <td class="text-center align-middle" style="border: 1px solid #000; padding: 10px;">
                        <strong>Đọc</strong><br><span class="text-secondary" style="font-size:11px;">(Reading)</span>
                    </td>
                    <td class="text-center align-middle fw-bold" style="border: 1px solid #000; padding: 10px; font-size: 14px;">
                        <?= e($report['reading_score'] ?: '—') ?>
                    </td>
                    <td class="text-center align-middle fw-bold" style="border: 1px solid #000; padding: 10px; font-size: 14px; color: #16538E;">
                        <?= e($report['reading_ielts'] ?: '—') ?>
                    </td>
                    <td style="border: 1px solid #000; padding: 10px;">
                        <?= formatReportComment($report['reading_comment']) ?>
                    </td>
                </tr>
                <!-- Writing -->
                <?php if (!$has_writing_details): ?>
                <tr>
                    <td class="text-center align-middle" style="border: 1px solid #000; padding: 10px;">
                        <strong>Viết</strong><br><span class="text-secondary" style="font-size:11px;">(Writing)</span>
                    </td>
                    <td class="text-center align-middle fw-bold" style="border: 1px solid #000; padding: 10px; font-size: 14px;">
                        <?= e($report['writing_score'] ?: '--') ?>
                    </td>
                    <td class="text-center align-middle fw-bold" style="border: 1px solid #000; padding: 10px; font-size: 14px; color: #16538E;">
                        <?= e($report['writing_ielts'] ?: '--') ?>
                    </td>
                    <td style="border: 1px solid #000; padding: 10px;">
                        <?= formatReportComment($report['writing_comment']) ?>
                    </td>
                </tr>
                <?php endif; ?>
                <!-- Speaking -->
                <?php if (!$has_speaking_details): ?>
                <tr>
                    <td class="text-center align-middle" style="border: 1px solid #000; padding: 10px;">
                        <strong>Nói</strong><br><span class="text-secondary" style="font-size:11px;">(Speaking)</span>
                    </td>
                    <td class="text-center align-middle fw-bold" style="border: 1px solid #000; padding: 10px; font-size: 14px;">
                        <?= e($report['speaking_score'] ?: '--') ?>
                    </td>
                    <td class="text-center align-middle fw-bold" style="border: 1px solid #000; padding: 10px; font-size: 14px; color: #16538E;">
                        <?= e($report['speaking_ielts'] ?: '--') ?>
                    </td>
                    <td style="border: 1px solid #000; padding: 10px;">
                        <?= formatReportComment($report['speaking_comment']) ?>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- CHI TIẾT WRITING VÀ SPEAKING (NẾU CÓ) -->
    <?php if ($has_writing_details || $has_speaking_details): ?>
    <div class="mt-4 mb-4">
        <h5 class="fw-bold text-uppercase" style="font-size: 12px; margin-bottom: 15px;">Chi Tiết Đánh Giá Viết & Nói</h5>
        
        <?php if (!empty($wt1_details)): ?>
        <div class="mb-4 p-3" style="border: 1px solid #000;">
            <h6 class="fw-bold text-dark mb-3">Writing Task 1 <?= !empty($report['writing_score']) ? '- ' . e($report['writing_score']) : '' ?></h6>
            <?php 
            $wt1_lbl = [
                'achievement' => 'Task Achievement (Mức độ hoàn thành bài)',
                'coherence' => 'Coherence & Cohesion (Độ trôi chảy và mạch lạc)',
                'lexical' => 'Lexical Resource (Từ vựng)',
                'grammar' => 'Grammatical Range & Accuracy (Phạm vi ngữ pháp và độ chính xác)'
            ];
            foreach ($wt1_lbl as $key => $lbl): if (!empty($wt1_details[$key])): ?>
                <div class="mb-3">
                    <div class="fw-bold text-dark"><?= $lbl ?> <?= !empty($wt1_details[$key]['score']) ? ' - ' . e($wt1_details[$key]['score']) : '' ?></div>
                    <div class="ps-3 mt-1 text-secondary" style="font-size: 13px;">
                        <?= formatReportComment($wt1_details[$key]['comment'] ?? '') ?>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($wt2_details)): ?>
        <div class="mb-4 p-3" style="border: 1px solid #000;">
            <h6 class="fw-bold text-dark mb-3">Writing Task 2 <?= !empty($report['writing_score']) ? '- ' . e($report['writing_score']) : '' ?></h6>
            <?php 
            $wt2_lbl = [
                'response' => 'Task Response (Mức độ đáp ứng yêu cầu bài)',
                'coherence' => 'Coherence & Cohesion (Độ trôi chảy và mạch lạc)',
                'lexical' => 'Lexical Resource (Từ vựng)',
                'grammar' => 'Grammatical Range & Accuracy (Phạm vi ngữ pháp và độ chính xác)'
            ];
            foreach ($wt2_lbl as $key => $lbl): if (!empty($wt2_details[$key])): ?>
                <div class="mb-3">
                    <div class="fw-bold text-dark"><?= $lbl ?> <?= !empty($wt2_details[$key]['score']) ? ' - ' . e($wt2_details[$key]['score']) : '' ?></div>
                    <div class="ps-3 mt-1 text-secondary" style="font-size: 13px;">
                        <?= formatReportComment($wt2_details[$key]['comment'] ?? '') ?>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if ($has_speaking_details): ?>
        <div class="mb-4 p-3" style="border: 1px solid #000;">
            <h6 class="fw-bold text-dark mb-3">Speaking <?= !empty($report['speaking_score']) ? '- ' . e($report['speaking_score']) : '' ?></h6>
            <?php 
            $sp_lbl = [
                'fluency' => 'Fluency & Coherence (Độ trôi chảy và mạch lạc)',
                'lexical' => 'Lexical Resource (Từ vựng)',
                'grammar' => 'Grammatical Range & Accuracy (Phạm vi ngữ pháp và độ chính xác)',
                'pronunciation' => 'Pronunciation (Phát âm)'
            ];
            foreach ($sp_lbl as $key => $lbl): if (!empty($speaking_details[$key])): ?>
                <div class="mb-3">
                    <div class="fw-bold text-dark"><?= $lbl ?> <?= !empty($speaking_details[$key]['score']) ? ' - ' . e($speaking_details[$key]['score']) : '' ?></div>
                    <div class="ps-3 mt-1 text-secondary" style="font-size: 13px;">
                        <?= formatReportComment($speaking_details[$key]['comment'] ?? '') ?>
                    </div>
                </div>
            <?php endif; endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- 2. BÀI CHỮA CHI TIẾT -->
    <div class="mt-4 mb-4">
        <h5 class="fw-bold text-uppercase" style="font-size: 12px; margin-bottom: 5px;">2. Bài Chữa Chi Tiết</h5>
        <p class="text-secondary" style="font-size: 12px; font-style: italic; margin-bottom: 8px;">(Học viên truy cập vào các đường link sau để nhận được bài chữa chi tiết)</p>
        <ul style="list-style-type: none; padding-left: 0;">
            <?php 
            $skillsMap = [
                'listening_link' => 'Nghe (Listening)',
                'reading_link' => 'Đọc (Reading)',
                'speaking_link' => 'Nói (Speaking)',
                'writing_link' => 'Viết (Writing)'
            ];
            $hasLinks = false;
            foreach ($skillsMap as $key => $lbl):
                if (!empty($report[$key])): 
                    $hasLinks = true;
            ?>
                <li class="mb-1">
                    <strong>Kỹ năng <?= $lbl ?>:</strong> 
                    <a href="<?= e($report[$key]) ?>" target="_blank" class="text-decoration-underline fw-bold" style="color: #16538E;">LINK BÀI CHỮA</a>
                </li>
            <?php 
                endif;
            endforeach; 
            if (!$hasLinks):
            ?>
                <li class="text-muted" style="font-style: italic;">Chưa cập nhật link bài chữa chi tiết.</li>
            <?php endif; ?>
        </ul>
    </div>

    <!-- 3. PHÂN TÍCH ĐIỂM MẠNH, ĐIỂM YẾU VÀ PHƯƠNG ÁN CẢI THIỆN -->
    <div class="mt-4 mb-4">
        <h5 class="fw-bold text-uppercase" style="font-size: 12px; margin-bottom: 10px;">3. Phân Tích Điểm Mạnh, Điểm Yếu và Phương Án Cải Thiện</h5>
        
        <!-- Điểm mạnh -->
        <div class="mb-3">
            <strong class="text-success"><span class="material-symbols-outlined align-middle fs-6 text-success me-1">thumb_up</span> Điểm mạnh:</strong>
            <?php if (!empty($report['overall_strength'])): ?>
                <div class="mt-1 ps-3 text-secondary" style="text-align: justify; white-space: pre-wrap; font-size: 13px;"><?= e($report['overall_strength']) ?></div>
            <?php else: ?>
                <ul class="mt-1" style="padding-left: 20px;">
                    <?php foreach (['listening_strength' => 'Nghe', 'speaking_strength' => 'Nói', 'reading_strength' => 'Đọc', 'writing_strength' => 'Viết'] as $key => $lbl): ?>
                        <?php if (!empty($report[$key])): ?>
                            <li class="mb-1 text-secondary" style="text-align: justify; font-size: 13px;"><strong>Kỹ năng <?= $lbl ?>:</strong> <?= e($report[$key]) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Điểm yếu -->
        <div class="mb-3">
            <strong class="text-danger"><span class="material-symbols-outlined align-middle fs-6 text-danger me-1">thumb_down</span> Điểm yếu:</strong>
            <?php if (!empty($report['overall_weakness'])): ?>
                <div class="mt-1 ps-3 text-secondary" style="text-align: justify; white-space: pre-wrap; font-size: 13px;"><?= e($report['overall_weakness']) ?></div>
            <?php else: ?>
                <ul class="mt-1" style="padding-left: 20px;">
                    <?php foreach (['listening_weakness' => 'Nghe', 'speaking_weakness' => 'Nói', 'reading_weakness' => 'Đọc', 'writing_weakness' => 'Viết'] as $key => $lbl): ?>
                        <?php if (!empty($report[$key])): ?>
                            <li class="mb-1 text-secondary" style="text-align: justify; font-size: 13px;"><strong>Kỹ năng <?= $lbl ?>:</strong> <?= e($report[$key]) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Phương án cải thiện -->
        <div class="mb-3">
            <strong class="text-primary"><span class="material-symbols-outlined align-middle fs-6 text-primary me-1">trending_up</span> Phương án cải thiện:</strong>
            <?php if (!empty($report['overall_improve'])): ?>
                <div class="mt-1 ps-3 text-secondary" style="text-align: justify; white-space: pre-wrap; font-size: 13px;"><?= e($report['overall_improve']) ?></div>
            <?php else: ?>
                <ul class="mt-1" style="padding-left: 20px;">
                    <?php foreach (['listening_improve' => 'Nghe', 'speaking_improve' => 'Nói', 'reading_improve' => 'Đọc', 'writing_improve' => 'Viết'] as $key => $lbl): ?>
                        <?php if (!empty($report[$key])): ?>
                            <li class="mb-1 text-secondary" style="text-align: justify; font-size: 13px;"><strong>Kỹ năng <?= $lbl ?>:</strong> <?= e($report[$key]) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <!-- 4. TỔNG KẾT -->
    <div class="row align-items-end mt-5">
        <div class="col-6">
            <h5 class="fw-bold text-uppercase mb-3" style="font-size: 12px;">4. Tổng Kết</h5>
            <ul style="list-style-type: none; padding-left: 0; margin-bottom: 0;">
                <li class="mb-2" style="font-size: 14px;"><strong>Band điểm Overall:</strong> <span class="fw-bold fs-5 text-primary" style="font-family:'Times New Roman', Times, serif;"><?= e($report['overall_band']) ?></span></li>
                <li style="font-size: 14px;"><strong>Xếp loại (Fail/Pass):</strong> <span class="badge rounded-pill fw-bold" style="background:<?= $report['rating_result'] === 'Pass' ? '#E8F5E9' : '#FFEBEE' ?>;color:<?= $report['rating_result'] === 'Pass' ? '#2E7D32' : '#C62828' ?>;padding:6px 14px;font-size:11px;font-family:sans-serif;"><?= $report['rating_result'] === 'Pass' ? 'PASS' : 'FAIL' ?></span></li>
            </ul>
        </div>
        <div class="col-6 text-end">
            <p class="mb-1" style="font-style: italic; font-size: 13px;">Hải Phòng, ngày <?= $dayText ?> tháng <?= $monthText ?> năm <?= $yearText ?></p>
            <p class="fw-bold mb-5" style="margin-bottom: 60px !important;">Trân trọng!</p>
            <div style="font-size: 14px; font-weight: bold; border-top: 1px dotted #ccc; display: inline-block; padding-top: 5px; min-width: 150px; text-align: center;">
                Ban Đào Tạo
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .no-print {
        display: none !important;
    }
    .assessment-print-container, .assessment-print-container * {
        visibility: visible;
    }
    .assessment-print-container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
        box-shadow: none !important;
        border: none !important;
    }
}
</style>
