<style>
    .news-detail-container {
        background-color: #ffffff; /* Đổi thành nền trắng cho sang và thoáng trang */
        min-height: 100vh;
    }
    
    .news-detail-banner {
        background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo asset('images/banner-bg.png'); ?>');
        background-size: cover;
        background-position: center;
        color: white;
        padding: 60px 20px;
        text-align: center;
    }
    
    /* XÓA BỎ kiểu dáng "bức thư": Không bo góc, không đổ bóng, không giới hạn block trắng */
    .news-detail-wrapper {
        padding: 40px 0; 
    }
    
    .news-detail-title {
        color: #486800;
        font-size: 2.6rem;
        font-weight: bold;
        margin-bottom: 20px;
        line-height: 1.3;
    }
    
    .news-detail-meta {
        color: #999;
        font-size: 0.95rem;
        margin-bottom: 40px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eeeeee;
    }
    
    .news-detail-body {
        font-size: 1.15rem;
        line-height: 1.8;
        color: #333;
        overflow-wrap: break-word;
        word-wrap: break-word;
        word-break: break-word;
    }
    
    .news-detail-body p {
        margin-bottom: 20px;
    }
    
    .news-detail-body strong {
        color: #486800;
    }
    
    /* KHỐNG CHẾ HÌNH ẢNH: Ảnh tự rộng bằng khung bài viết nhưng không vượt quá kích thước thật */
    .news-detail-body img {
        max-width: 100% !important;
        height: auto !important;
        border-radius: 2px;
        margin: 25px 0;
        display: block;
    }
    
    /* KHỐNG CHẾ BẢNG DỮ LIỆU: Tràn bằng chiều rộng web, tự xuất hiện cuộn ngang nếu quá dài */
    .news-detail-body table {
        width: 100% !important;
        max-width: 100%;
        margin: 30px 0;
        border-collapse: collapse;
        display: block;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .news-detail-body table td, 
    .news-detail-body table th {
        border: 1px solid #dee2e6;
        padding: 12px;
        min-width: 140px;
    }
    
    .news-detail-body .ql-align-center { text-align: center; }
    .news-detail-body .ql-align-right { text-align: right; }
    .news-detail-body .ql-align-left { text-align: left; }
    
    .back-link {
        display: inline-block;
        margin-top: 40px;
        color: #82b440;
        text-decoration: none;
        font-weight: 500;
        padding-top: 20px;
        border-top: 1px solid #eeeeee;
        width: 100%;
    }
    
    .back-link:hover {
        color: #486800;
        text-decoration: underline;
    }
</style>

<div class="news-detail-banner">
    <h1 class="display-4 fw-bold" style="color: #82b440;">Tin tức</h1>
    <p class="text-light opacity-75">Chi tiết tin tức</p>
</div>

<div class="news-detail-container">
    <div class="container py-4"> <div class="news-detail-wrapper">
            
            <h2 class="news-detail-title"><?php echo htmlspecialchars($article['title']); ?></h2>
            
            <div class="news-detail-meta">
                <span><i class="far fa-calendar"></i> <?php echo date('d/m/Y', strtotime($article['created_at'])); ?></span>
                <span class="ms-3"><i class="far fa-folder"></i> <?php echo htmlspecialchars($article['category'] ?? 'Không xác định'); ?></span>
                <span class="badge bg-success ms-3">
                    <?php echo $article['status'] === 'published' ? 'Chính thức' : 'Nháp'; ?>
                </span>
            </div>
            
            <div class="news-detail-body">
                <?php echo $article['content']; ?>
            </div>
            
            <a href="<?php echo url('tin-tuc'); ?>" class="back-link">
                <i class="fas fa-arrow-left"></i> Quay lại danh sách tin tức
            </a>
            
        </div>
    </div>
</div>