<?php
/* Normalize YouTube iframe URLs saved by older versions of the news editor. */
$newsContent = (string)($article['content'] ?? '');
$newsContent = preg_replace_callback(
    '/(<iframe\b[^>]*\bsrc=["\'])([^"\']+)(["\'][^>]*>)/i',
    static function (array $matches): string {
        $src = html_entity_decode($matches[2], ENT_QUOTES, 'UTF-8');
        if (!preg_match('/(?:youtube\.com\/(?:watch\?[^#]*v=|embed\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/i', $src, $videoMatch)) {
            return $matches[0];
        }

        return '<iframe src="https://www.youtube-nocookie.com/embed/' . $videoMatch[1] . '?rel=0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen>';
    },
    $newsContent
);
?>
<style>
    /* The dashboard topbar must stay in normal flow on detail pages so it
       cannot cover the article title while the page is scrolled. */
    body:has(.news-detail-container) .topbar,
    body:has(.news-detail-container) .student-topbar {
        position: relative !important;
    }

    /* ── LIGHT MODE ── */
    .news-detail-container {
        background-color: #F0F6FC;
        min-height: 100vh;
        padding: 32px 0 56px;
    }

    .news-detail-wrapper {
        max-width: 980px;
        margin: 0 auto;
        padding: 36px 48px 44px;
        background: #ffffff;
        border: 1px solid rgba(22, 83, 142, 0.1);
        border-radius: 18px;
        box-shadow: 0 8px 28px rgba(22, 83, 142, 0.08);
    }

    .news-detail-title {
        color: var(--primary, #16538E);
        font-size: clamp(1.8rem, 3vw, 2.6rem);
        font-weight: bold;
        margin: 0 0 20px;
        line-height: 1.3;
    }

    .news-detail-meta {
        color: #6b7280;
        font-size: 0.95rem;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 2px solid rgba(22, 83, 142, 0.1);
    }
    .news-detail-meta span { margin-right: 4px; }

    .news-detail-body {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #1e293b;
        overflow-wrap: break-word;
        word-wrap: break-word;
        word-break: break-word;
    }
    .news-detail-body > :first-child { margin-top: 0; }
    .news-detail-body h1,
    .news-detail-body h2,
    .news-detail-body h3,
    .news-detail-body h4 {
        color: var(--primary, #16538E);
        line-height: 1.35;
        margin: 28px 0 14px;
    }
    .news-detail-body ul,
    .news-detail-body ol {
        padding-left: 1.5rem;
        margin-bottom: 20px;
    }
    .news-detail-body a { color: var(--primary, #16538E); }
    .news-detail-body p { margin-bottom: 20px; color: #1e293b; }
    .news-detail-body strong { color: var(--primary, #16538E); }
    .news-detail-body iframe {
        display: block;
        width: min(100%, 800px);
        min-height: 315px;
        margin: 25px auto;
        border: 0;
        border-radius: 12px;
    }

    /* Hình ảnh */
    .news-detail-body img {
        max-width: 100% !important;
        height: auto !important;
        border-radius: 12px;
        margin: 25px 0;
        display: block;
        box-shadow: 0 4px 16px rgba(22, 83, 142, 0.12);
    }

    /* Bảng */
    .news-detail-body table {
        width: 100% !important;
        max-width: 100%;
        margin: 30px 0;
        border-collapse: collapse;
        display: block;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(22, 83, 142, 0.08);
    }
    .news-detail-body table td,
    .news-detail-body table th {
        border: 1px solid rgba(22, 83, 142, 0.12);
        padding: 12px 16px;
        min-width: 140px;
        color: #1e293b;
    }
    .news-detail-body table th {
        background-color: #16538E;
        color: #ffffff;
        font-weight: 600;
    }
    .news-detail-body table tr:nth-child(even) td { background-color: #f0f4ff; }

    .news-detail-body .ql-align-center { text-align: center; }
    .news-detail-body .ql-align-right  { text-align: right; }
    .news-detail-body .ql-align-left   { text-align: left; }

    /* Back link */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin-top: 40px;
        padding: 10px 24px;
        color: var(--primary, #16538E);
        text-decoration: none;
        font-weight: 600;
        border: 2px solid rgba(22, 83, 142, 0.25);
        border-radius: 50px;
        transition: all 0.25s ease;
        background: transparent;
    }
    .back-link:hover {
        background: var(--primary, #16538E);
        color: #ffffff;
        border-color: var(--primary, #16538E);
        transform: translateX(-3px);
    }

    /* ── DARK MODE ── */
    [data-theme="dark"] .news-detail-container {
        background-color: #0d1117 !important;
    }
    [data-theme="dark"] .news-detail-wrapper {
        background-color: #161b27 !important;
        border-color: rgba(255,255,255,0.08) !important;
        box-shadow: none !important;
    }
    [data-theme="dark"] .news-detail-title  { color: #F49819 !important; }
    [data-theme="dark"] .news-detail-meta   {
        color: #94a3b8 !important;
        border-color: rgba(255,255,255,0.1) !important;
    }
    [data-theme="dark"] .news-detail-body   { color: #e2e8f0 !important; }
    [data-theme="dark"] .news-detail-body p { color: #e2e8f0 !important; }
    [data-theme="dark"] .news-detail-body strong { color: #F49819 !important; }

    [data-theme="dark"] .news-detail-body table {
        background-color: #161b27 !important;
        box-shadow: none !important;
    }
    [data-theme="dark"] .news-detail-body table th {
        background-color: #0d1c38 !important;
        color: #f1f5f9 !important;
        border-color: rgba(255,255,255,0.12) !important;
    }
    [data-theme="dark"] .news-detail-body table td {
        background-color: #161b27 !important;
        color: #e2e8f0 !important;
        border-color: rgba(255,255,255,0.08) !important;
    }
    [data-theme="dark"] .news-detail-body table tr:nth-child(even) td {
        background-color: #1e2433 !important;
    }

    [data-theme="dark"] .back-link {
        color: #F49819 !important;
        border-color: rgba(244,152,25,0.3) !important;
    }
    [data-theme="dark"] .back-link:hover {
        background: rgba(244,152,25,0.15) !important;
        color: #F49819 !important;
        border-color: #F49819 !important;
        transform: translateX(-3px);
    }

    @media (max-width: 767.98px) {
        .news-detail-container { padding: 16px 0 32px; }
        .news-detail-wrapper {
            padding: 24px 20px 30px;
            border-radius: 12px;
        }
        .news-detail-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 12px;
            margin-bottom: 28px;
        }
        .news-detail-meta span { margin: 0 !important; }
        .news-detail-body { font-size: 1rem; }
    }
</style>

<div class="news-detail-container">
    <div class="container">
        <div class="news-detail-wrapper">
            
            <h2 class="news-detail-title"><?php echo htmlspecialchars($article['title']); ?></h2>
            
            <div class="news-detail-meta">
                <span><i class="far fa-calendar me-1"></i><?php echo date('d/m/Y', strtotime($article['created_at'])); ?></span>
                <span class="ms-3"><i class="far fa-folder me-1"></i><?php echo htmlspecialchars($article['category'] ?? 'Không xác định'); ?></span>
                <span class="ms-3"><i class="fas fa-user-edit me-1"></i>Tạo bởi: <strong><?php echo empty($article['created_by']) ? 'Hệ thống' : 'Admin'; ?></strong></span>
                <span class="badge ms-3" style="background-color: var(--primary, #16538E); color: #ffffff; padding: 6px 12px; border-radius: 50px; font-size: 0.8rem;">
                    <?php echo $article['status'] === 'published' ? 'Chính thức' : 'Nháp'; ?>
                </span>
                <?php 
                    $aType = $article['access_type'] ?? ($article['is_internal'] ? 'internal' : 'public');
                    if ($aType === 'public'): ?>
                    <span class="badge bg-success ms-2 px-2 py-1"><i class="fas fa-globe me-1"></i>Công khai</span>
                <?php elseif ($aType === 'student'): ?>
                    <span class="badge bg-primary ms-2 px-2 py-1"><i class="fas fa-user-graduate me-1"></i>Học viên</span>
                <?php elseif ($aType === 'internal'): ?>
                    <span class="badge bg-warning text-dark ms-2 px-2 py-1"><i class="fas fa-lock me-1"></i>Nội bộ</span>
                <?php endif; ?>
            </div>
            
            <?php 
                $newsThumb = news_image($article['thumbnail'] ?? null);
                $hasThumb = !empty($article['thumbnail']) && strtolower(trim((string)$article['thumbnail'])) !== 'null';
            ?>
            <?php if ($hasThumb): ?>
                <div class="news-detail-featured-image mb-4 overflow-hidden rounded-4 shadow-sm" style="max-height: 420px; background: #f1f5f9;">
                    <img src="<?= $newsThumb ?>" 
                         alt="<?= htmlspecialchars($article['title']) ?>" 
                         class="w-100 object-fit-cover" 
                         style="max-height: 420px; width: 100%; display: block;"
                         onerror="this.onerror=null;this.src='<?= default_news_image() ?>';">
                </div>
            <?php endif; ?>
            
            <div class="news-detail-body">
                <?php echo $newsContent; ?>
            </div>
            
            <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-2 border-top border-light">
                <a href="<?php echo url('tin-tuc'); ?>" class="back-link me-2">
                    <i class="fas fa-arrow-left-long me-1"></i> Quay lại danh sách tin tức
                </a>
                <a href="<?php echo url(); ?>#section-news" class="btn btn-sm btn-outline-warning text-dark rounded-pill px-3 py-1.5 fw-semibold text-decoration-none">
                    <i class="fas fa-house text-warning me-1.5"></i> Về mục Tin tức trang chủ
                </a>
            </div>
            
        </div>
    </div>
</div>