<?php /* views/documents/detail.php */ ?>
<style>
    /* Giúp video nhúng lồng nội dung tự co giãn 16:9 trên mobile */
    .video-container {
        position: relative;
        padding-bottom: 56.25%; /* Tỷ lệ 16:9 */
        height: 0;
        overflow: hidden;
        max-width: 100%;
        width: 100%;
        display: block;
    }
    .video-container iframe {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%; border: 0;
    }

    /* Giúp khối Game tương tác thích ứng mượt mà */
    .game-embedded-wrapper iframe, 
    .doc-embed-wrapper iframe {
        max-width: 100% !important;
        width: 100% !important;
    }

    /* ── LIGHT MODE ── */
    .doc-detail-container {
        background-color: #F0F6FC;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .doc-detail-banner {
        background: linear-gradient(rgba(13,28,56,0.75), rgba(13,28,56,0.85)), url('<?php echo asset('default_images/banner-bg.svg'); ?>'), linear-gradient(135deg, #0d1c38 0%, #16538E 100%);
        background-size: cover;
        background-position: center;
        color: white;
        padding: 60px 20px;
        text-align: center;
    }
    .doc-detail-banner h1 { color: #F49819; }

    .doc-detail-content {
        padding: 0;
        display: block;
        overflow: hidden;
        width: 100%;
    }

    .doc-detail-title {
        color: var(--primary, #16538E);
        font-size: 2.3rem;
        font-weight: bold;
        margin-bottom: 20px;
        line-height: 1.3;
    }

    .doc-detail-meta {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(22, 83, 142, 0.1);
    }

    /* Khung bao bọc file đính kèm */
    .doc-embed-wrapper {
        width: 100%;
        margin-bottom: 35px;
        border-radius: 12px;
        overflow: hidden;
        background-color: #0d1c38;
        border: 1px solid rgba(22, 83, 142, 0.2);
        display: block;
        position: relative;
        clear: both;
        box-shadow: 0 4px 20px rgba(22, 83, 142, 0.15);
    }

    .doc-detail-body {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #1e293b;
        clear: both;
    }
    .doc-detail-body p        { margin-bottom: 15px; color: #1e293b; }
    .doc-detail-body strong   { color: var(--primary, #16538E); }

    .doc-detail-body img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 20px 0;
        box-shadow: 0 4px 16px rgba(22, 83, 142, 0.1);
    }

    /* Video youtube trong nội dung */
    .doc-detail-body .inner-video-youtube {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
        max-width: 100%;
        margin: 20px 0;
        display: block;
        border-radius: 12px;
    }
    .doc-detail-body .inner-video-youtube iframe {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%; border: 0;
        border-radius: 12px;
    }

    /* Bảng */
    .doc-detail-body table {
        width: 100%;
        max-width: 100%;
        margin: 24px 0;
        border-collapse: collapse;
        display: block;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(22, 83, 142, 0.08);
    }
    .doc-detail-body table th {
        background-color: #16538E;
        color: #ffffff;
        font-weight: 600;
        padding: 12px 16px;
        border: 1px solid rgba(22, 83, 142, 0.2);
        min-width: 140px;
    }
    .doc-detail-body table td {
        padding: 12px 16px;
        border: 1px solid rgba(22, 83, 142, 0.1);
        color: #1e293b;
        min-width: 140px;
    }
    .doc-detail-body table tr:nth-child(even) td { background-color: #f0f4ff; }

    /* Back link */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 30px;
        padding: 10px 24px;
        color: var(--primary, #16538E);
        text-decoration: none;
        font-weight: 600;
        border: 2px solid rgba(22, 83, 142, 0.25);
        border-radius: 50px;
        transition: all 0.25s ease;
        clear: both;
    }
    .back-link:hover {
        background: var(--primary, #16538E);
        color: #ffffff;
        border-color: var(--primary, #16538E);
        transform: translateX(-3px);
    }

    @media (max-width: 768px) {
        .doc-detail-title { font-size: 1.7rem; }
    }

    /* ── DARK MODE ── */
    [data-theme="dark"] .doc-detail-container { background-color: #0d1117 !important; }
    [data-theme="dark"] .doc-detail-title   { color: #F49819 !important; }
    [data-theme="dark"] .doc-detail-meta    {
        color: #94a3b8 !important;
        border-color: rgba(255,255,255,0.1) !important;
    }
    [data-theme="dark"] .doc-detail-body    { color: #e2e8f0 !important; }
    [data-theme="dark"] .doc-detail-body p  { color: #e2e8f0 !important; }
    [data-theme="dark"] .doc-detail-body strong { color: #F49819 !important; }

    [data-theme="dark"] .doc-detail-body table {
        background-color: #161b27 !important;
        box-shadow: none !important;
    }
    [data-theme="dark"] .doc-detail-body table th {
        background-color: #0d1c38 !important;
        color: #f1f5f9 !important;
        border-color: rgba(255,255,255,0.12) !important;
    }
    [data-theme="dark"] .doc-detail-body table td {
        background-color: #161b27 !important;
        color: #e2e8f0 !important;
        border-color: rgba(255,255,255,0.08) !important;
    }
    [data-theme="dark"] .doc-detail-body table tr:nth-child(even) td {
        background-color: #1e2433 !important;
    }

    /* doc-embed-wrapper: giữ nền tối cố định cho mọi iframe */
    [data-theme="dark"] .doc-embed-wrapper {
        background-color: #0d1c38 !important;
        border-color: rgba(255,255,255,0.1) !important;
        box-shadow: none !important;
    }

    [data-theme="dark"] .back-link {
        color: #F49819 !important;
        border-color: rgba(244,152,25,0.3) !important;
    }
    [data-theme="dark"] .back-link:hover {
        background: rgba(244,152,25,0.15) !important;
        color: #F49819 !important;
        border-color: #F49819 !important;
    }
</style>



<div class="doc-detail-container">
    <div class="container py-5 flex-grow-1">
        <div class="doc-detail-content">
            <h2 class="doc-detail-title"><?php echo htmlspecialchars($document['title']); ?></h2>
            
            <div class="doc-detail-meta d-flex align-items-center flex-wrap gap-2">
                <span><i class="far fa-calendar me-1"></i><?php echo date('d/m/Y', strtotime($document['created_at'])); ?></span>
                <span class="ms-3">
                    <i class="far fa-folder me-1"></i>
                    <?php 
                        $catClean = strtolower(str_replace(' ', '-', $document['category'] ?? 'tai-lieu'));
                        $catLabels = [
                            'tai-lieu'  => 'Tài Liệu',
                            'bieu-mau'  => 'Biểu Mẫu',
                            'bo-de-r'   => 'Reading (R)',
                            'bo-de-l'   => 'Listening (L)',
                            'bo-de-w'   => 'Writing (W)',
                            'bo-de-s'   => 'Speaking (S)',
                            'video'     => 'Video',
                            'game'      => 'Game',
                            'listening-video' => 'Listening video'
                        ];
                        echo htmlspecialchars($catLabels[$catClean] ?? $document['category'] ?? 'Không xác định'); 
                    ?>
                </span>
                
                <!-- Loại truy cập -->
                <?php 
                    $acc = $document['access_type'] ?? (!empty($document['is_internal']) ? 'internal' : 'public');
                ?>
                <span class="ms-3">
                    <?php if ($acc === 'internal'): ?>
                        <span class="badge bg-secondary px-2 py-1"><i class="fas fa-lock me-1"></i>Nội bộ</span>
                    <?php elseif ($acc === 'student'): ?>
                        <span class="badge bg-info text-dark px-2 py-1"><i class="fas fa-graduation-cap me-1"></i>Học viên</span>
                    <?php else: ?>
                        <span class="badge bg-success px-2 py-1"><i class="fas fa-globe me-1"></i>Công khai</span>
                    <?php endif; ?>
                </span>

                <span class="ms-3"><i class="fas fa-user-edit me-1"></i>Tạo bởi: <strong><?php echo empty($document['created_by']) ? 'Hệ thống' : 'Admin'; ?></strong></span>
                <span class="badge ms-3" style="background-color: var(--primary, #16538E); color: #ffffff; padding: 6px 12px; border-radius: 50px; font-size: 0.8rem;">
                    <?php echo $document['status'] === 'published' ? 'Chính thức' : 'Nháp'; ?>
                </span>
            </div>

            <?php 
                $isPracticeSimulation = in_array($catClean, ['bo-de-r', 'bo-de-l', 'bo-de-w']);
                if ($isPracticeSimulation): 
            ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div>
                            <div class="badge bg-warning text-dark px-3 py-1 rounded-pill fw-bold mb-2">
                                <i class="fas fa-fire me-1"></i> BỘ ĐỀ TỰ LUYỆN MÔ PHỎNG TRỰC TUYẾN
                            </div>
                            <h4 class="fw-bold mb-1 text-white"><?php echo htmlspecialchars($document['title']); ?></h4>
                            <p class="mb-0 text-light small" style="opacity: 0.9;">
                                <?php if ($catClean === 'bo-de-r'): ?>
                                    📖 Tự luyện kỹ năng Đọc (Reading) với giao diện thi mô phỏng, bấm giờ và tự động chấm điểm.
                                <?php elseif ($catClean === 'bo-de-l'): ?>
                                    🎧 Tự luyện kỹ năng Nghe (Listening) kết hợp Audio chuẩn, đồng hồ đếm ngược và chấm điểm ngay.
                                <?php else: ?>
                                    ✍️ Tự luyện Viết (Writing) với khung soạn thảo đếm từ và đối chiếu dàn ý gợi ý, bài mẫu Band 8.0+.
                                <?php endif; ?>
                                <?php if (!empty($document['duration_minutes'])): ?>
                                    &nbsp;•&nbsp; <strong>Thời gian: <?php echo (int)$document['duration_minutes']; ?> phút</strong>
                                <?php endif; ?>
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <a href="<?php echo url('tai-lieu/' . $document['slug'] . '/lam-bai'); ?>" class="btn btn-warning btn-lg rounded-pill px-4 py-2 fw-bold text-dark shadow d-inline-flex align-items-center gap-2">
                                <i class="fas fa-play"></i> BẮT ĐẦU LÀM BÀI NGAY
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (!empty(trim($document['file_path'] ?? ''))): ?>
                <?php 
                    $filePath = trim($document['file_path']);
                    // Phát hiện loại nội dung của file_path thay vì dựa vào category
                    $isYoutube    = (strpos($filePath, 'youtube.com') !== false || strpos($filePath, 'youtu.be') !== false);
                    $isIframeCode = (strpos($filePath, '<iframe') !== false);
                    $isExternalUrl = preg_match('~^https?://~i', $filePath);
                ?>
                <div class="doc-embed-wrapper shadow-sm">
                    <?php if ($isYoutube): ?>
                        <?php 
                            $videoId = '';
                            if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]{11})/i', $filePath, $match)) {
                                $videoId = $match[1];
                            } elseif (preg_match('/v=([a-zA-Z0-9_-]{11})/i', $filePath, $match)) {
                                $videoId = $match[1];
                            } elseif (preg_match('/embed\/([a-zA-Z0-9_-]{11})/i', $filePath, $match)) {
                                $videoId = $match[1];
                            }
                            $embedUrl = !empty($videoId) 
                                ? "https://www.youtube-nocookie.com/embed/" . $videoId . "?rel=0" 
                                : $filePath;
                        ?>
                        <div class="video-container" style="margin-bottom: 0;">
                            <iframe 
                                src="<?php echo $embedUrl; ?>" 
                                title="<?php echo htmlspecialchars($document['title']); ?>"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen>
                            </iframe>
                        </div>

                    <?php elseif ($isIframeCode): ?>
                        <div class="game-embedded-wrapper p-2">
                            <?php echo $filePath; ?>
                        </div>

                    <?php elseif ($isExternalUrl): ?>
                        <div class="p-3 text-center text-white">
                            <a href="<?php echo htmlspecialchars($filePath); ?>" target="_blank" class="btn btn-danger">
                                <i class="fas fa-external-link-alt"></i> Mở liên kết bên ngoài
                            </a>
                        </div>

                    <?php else: ?>
                        <iframe src="<?php echo asset($filePath); ?>" width="100%" height="650px"></iframe>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="doc-detail-body mt-4">
                <?php 
                    $rawContent = html_entity_decode($document['content'], ENT_QUOTES, 'UTF-8');
                    $pattern = '/(?:src|url)=["\']([^"\']*(?:youtube\.com|youtu\.be)[^"\']*)["\']|/i';
                    $pattern = '/(?:src|url)=["\']([^"\']*(?:youtube\.com|youtu\.be)[^"\']*)["\']/i';
                    
                    if (preg_match_all($pattern, $rawContent, $matches)) {
                        foreach ($matches[1] as $index => $url) {
                            $videoId = '';
                            if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]{11})/i', $url, $match)) {
                                $videoId = $match[1];
                            } elseif (preg_match('/v=([a-zA-Z0-9_-]{11})/i', $url, $match)) {
                                $videoId = $match[1];
                            } elseif (preg_match('/embed\/([a-zA-Z0-9_-]{11})/i', $url, $match)) {
                                $videoId = $match[1];
                            }
                            
                            if (!empty($videoId)) {
                                $newIframeHtml = '<div class="inner-video-youtube"><iframe src="https://www.youtube-nocookie.com/embed/' . $videoId . '?rel=0" allowfullscreen></iframe></div>';
                                $replacePattern = '/<(iframe|oembed)[^>]*' . preg_quote($url, '/') . '[^>]*>.*?<\/\1>|<(iframe|oembed)[^>]*' . preg_quote($url, '/') . '[^>]*\/>/i';
                                $rawContent = preg_replace($replacePattern, $newIframeHtml, $rawContent);
                            }
                        }
                    }
                    echo $rawContent; 
                ?>
            </div>
                    
            <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-2 border-top border-light">
                <a href="<?php echo url('tai-lieu'); ?>" class="back-link me-2">
                    <i class="fas fa-chevron-left me-1"></i> Quay lại danh sách tài liệu
                </a>
                <a href="<?php echo url(); ?>#section-documents" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 py-1.5 fw-semibold text-decoration-none">
                    <i class="fas fa-house text-warning me-1.5"></i> Về mục Tài liệu trang chủ
                </a>
            </div>
        </div>
    </div>
</div>