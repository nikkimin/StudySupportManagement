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
    
    .doc-detail-container {
        background-color: #ffffff;
        min-height: 100vh;
        /* Đảm bảo clear float và dòng chảy nội dung */
        display: flex;
        flex-direction: column;
    }
    
    .doc-detail-banner {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo asset('images/banner-bg.png'); ?>');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 60px 20px;
        text-align: center;
    }
    
    .doc-detail-content {
        padding: 0;
        /* Đảm bảo khối nội dung chính luôn tự tạo ngữ cảnh layout mới */
        display: block;
        overflow: hidden; 
        width: 100%;
    }
    
    .doc-detail-title {
        color: #486800;
        font-size: 2.3rem;
        font-weight: bold;
        margin-bottom: 20px;
    }
    
    .doc-detail-meta {
        color: #999;
        font-size: 0.95rem;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #f0f0f0;
    }
    
    /* Khung bao bọc file đính kèm chính ở đầu trang */
    .doc-embed-wrapper {
        width: 100%;
        margin-bottom: 35px;
        border-radius: 12px;
        overflow: hidden;
        background-color: #1a1c18;
        border: 1px solid #e2e3dd;
        /* Tạo block flow rõ ràng để tránh sụp/tràn layout */
        display: block;
        position: relative;
        clear: both;
    }
    
    .doc-detail-body {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #333;
        clear: both;
    }
    
    .doc-detail-body p { margin-bottom: 15px; }
    .doc-detail-body strong { color: #486800; }
    
    .doc-detail-body img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 20px 0;
    }
    
    /* CSS bọc video trong nội dung chi tiết tự động co giãn đẹp mắt */
    .doc-detail-body .inner-video-youtube {
        position: relative;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
        max-width: 100%;
        margin: 20px 0;
        display: block;
    }
    .doc-detail-body .inner-video-youtube iframe {
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%; border: 0;
        border-radius: 8px;
    }
    
    .back-link {
        display: inline-block;
        margin-top: 30px;
        color: #82b440;
        text-decoration: none;
        font-weight: 500;
        clear: both;
    }
    
    .back-link:hover {
        color: #486800;
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .doc-detail-title { font-size: 1.7rem; }
    }
</style>

<div class="doc-detail-banner">
    <h1 class="display-4 fw-bold" style="color: #82b440;">Tài liệu học tập</h1>
    <p class="text-light opacity-75">Nội dung chi tiết tài liệu</p>
</div>

<div class="doc-detail-container">
    <div class="container py-4 flex-grow-1">
        <div class="doc-detail-content">
            <h2 class="doc-detail-title"><?php echo htmlspecialchars($document['title']); ?></h2>
            
            <div class="doc-detail-meta">
                <span><i class="far fa-calendar"></i> <?php echo date('d/m/Y', strtotime($document['created_at'])); ?></span>
                <span class="ms-3">
                    <i class="far fa-folder"></i> 
                    <?php 
                        $catClean = strtolower(str_replace(' ', '-', $document['category']));
                        $catLabels = [
                            'tai-lieu' => 'Tài Liệu',
                            'video' => 'Video',
                            'game' => 'Game',
                            'listening-video' => 'Listening video'
                        ];
                        echo htmlspecialchars($catLabels[$catClean] ?? $document['category'] ?? 'Không xác định'); 
                    ?>
                </span>
                <span class="badge bg-success ms-3">
                    <?php echo $document['status'] === 'published' ? 'Chính thức' : 'Nháp'; ?>
                </span>
            </div>
            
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
                    <?php if ($catClean === 'tai-lieu'): ?>
                        <iframe src="<?php echo asset($document['file_path']); ?>" width="100%" height="650px" style="display: block; border: none;"></iframe>
                    
                    <?php elseif (in_array($catClean, ['video', 'listening-video'])): ?>
                        <?php if (strpos($document['file_path'], 'youtube.com') !== false || strpos($document['file_path'], 'youtu.be') !== false): ?>
                            <?php 
                                $youtubeUrl = $document['file_path'];
                                $videoId = '';
                                
                                if (preg_match('/youtu\.be\/([a-zA-Z0-9_-]{11})/i', $youtubeUrl, $match)) {
                                    $videoId = $match[1];
                                } elseif (preg_match('/v=([a-zA-Z0-9_-]{11})/i', $youtubeUrl, $match)) {
                                    $videoId = $match[1];
                                } elseif (preg_match('/embed\/([a-zA-Z0-9_-]{11})/i', $youtubeUrl, $match)) {
                                    $videoId = $match[1];
                                }
                                
                                $embedUrl = !empty($videoId) ? "https://www.youtube-nocookie.com/embed/" . $videoId . "?rel=0" : $youtubeUrl;
                            ?>
                            <div class="video-container">
                                <iframe 
                                    src="<?php echo $embedUrl; ?>" 
                                    title="<?php echo htmlspecialchars($document['title']); ?>"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                    allowfullscreen>
                                </iframe>
                            </div>
                        <?php else: ?>
                            <div class="p-4 text-center text-white">
                                <a href="<?php echo htmlspecialchars($document['file_path']); ?>" target="_blank" class="btn btn-danger">
                                    <i class="fab fa-youtube"></i> Xem Video đính kèm bên ngoài
                                </a>
                            </div>
                        <?php endif; ?>

                    <?php elseif ($catClean === 'game'): ?>
                        <?php if (strpos($document['file_path'], '<iframe') !== false): ?>
                            <div class="game-embedded-wrapper p-2">
                                <?php echo $document['file_path']; ?>
                            </div>
                        <?php else: ?>
                            <iframe src="<?php echo $document['file_path']; ?>" width="100%" height="600px" style="border:0; display: block;"></iframe>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="doc-detail-body mt-3">
                <?php 
                    $rawContent = html_entity_decode($document['content'], ENT_QUOTES, 'UTF-8');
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
                        
            <a href="<?php echo url('tai-lieu'); ?>" class="back-link">
                <i class="fas fa-chevron-left"></i> Quay lại danh sách tài liệu
            </a>
        </div>
    </div>
</div>