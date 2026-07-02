<style>
    /* Bỏ ép nền đen, sử dụng màu nền mặc định của layout hoặc màu sáng nhẹ */
    body { background-color: #fafdF2 !important; color: #1a1c18; }
    
    .news-card {
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0px 10px 30px rgba(72, 104, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid rgba(198, 201, 182, 0.2) !important;
    }
    
    .news-card:hover {
        transform: translateY(-10px);
        box-shadow: 0px 20px 40px rgba(72, 104, 0, 0.12);
    }

    .search-section {
        background: #ffffff !important;
        border: 1px solid rgba(72, 104, 0, 0.1) !important;
        box-shadow: 0px 15px 35px rgba(0,0,0,0.03);
        color: #1a1c18 !important;
    }

    /* Chỉnh lại input cho nền sáng */
    .search-section .form-control, .search-section .form-select {
        background-color: #f4f7eb !important;
        border: 1px solid rgba(198, 201, 182, 0.5) !important;
        color: #1a1c18 !important;
    }

    .news-card .card-img-top {
        width: 100%;
        height: 220px;
        object-fit: cover;
        object-position: center;
        border-radius: 15px 15px 0 0;
        background: #f4f7eb;
    }

    .news-card .card-img-top[data-loaded="false"] {
        display: block;
        width: 100%;
        height: 220px;
        background: #f4f7eb url('https://via.placeholder.com/660x824?text=No+Image') center center / cover no-repeat;
    }
</style>

<div class="news-banner text-center py-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?= asset('images/banner-bg.png') ?>'); background-size: cover; background-position: center;">
    <h1 class="display-4 fw-bold" style="color: #82b440;">Tin tức</h1>
    <p class="text-light opacity-75">Danh sách các tin mới nhất</p>
</div>

<div class="container my-5">
    <!-- Thanh tìm kiếm -->
    <div class="search-section p-4 mb-5" style="background: #111; border: 1px solid #222; border-radius: 20px; color: white;">
        <form action="<?= url('tin-tuc') ?>" method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label text-secondary small">Tìm kiếm</label>
                <div class="input-group">
                    <span class="input-group-text bg-dark text-secondary"><i class="fas fa-search"></i></span>
                    <input type="text" name="keyword" class="form-control bg-dark text-white" placeholder="Nhập từ khóa..." value="<?= htmlspecialchars($_GET['keyword'] ?? '') ?>">
                </div>
            </div>
            <div class="col-md-4">
                <label class="form-label text-secondary small">Chuyên đề</label>
                <select name="category" class="form-select bg-dark text-white">
                    <option value="all" <?= ($_GET['category'] ?? '') === 'all' ? 'selected' : '' ?>>Tất cả</option>
                    <option value="Tin tức" <?= ($_GET['category'] ?? '') === 'Tin tức' ? 'selected' : '' ?>>Tin tức</option>
                    <option value="IELTS" <?= ($_GET['category'] ?? '') === 'IELTS' ? 'selected' : '' ?>>IELTS</option>
                    <option value="Sự kiện" <?= ($_GET['category'] ?? '') === 'Sự kiện' ? 'selected' : '' ?>>Sự kiện</option>
                    <option value="Khác" <?= ($_GET['category'] ?? '') === 'Khác' ? 'selected' : '' ?>>Khác</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn w-100 fw-bold" style="background: #82b440; color: white; height: 45px; border-radius: 10px;">Áp dụng</button>
            </div>
        </form>
    </div>

    <!-- Danh sách Card tin tức -->
    <div class="row g-4">
    <?php foreach ($newsList as $news): ?>
    <div class="col-md-4">
        <div class="card h-100 news-card border-0 d-flex flex-column">
            <?php 
                $thumb = !empty($news['thumbnail']) ? trim($news['thumbnail']) : '';
                if ($thumb === '' || strtolower($thumb) === 'null') {
                    $thumb = 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=500';
                } elseif (preg_match('~^(https?://|data:)~i', $thumb)) {
                    // Giữ nguyên URL đầy đủ hoặc data URI
                } elseif (preg_match('~^([\\/]?storage|[\\/]?uploads?)[\\/].+~i', $thumb)) {
                    $thumb = asset(ltrim($thumb, '/'));
                } else {
                    $thumb = asset('uploads/news/' . ltrim($thumb, '/'));
                }
            ?>
            <img src="<?= $thumb ?>" class="card-img-top" alt="<?= htmlspecialchars($news['title']) ?>" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=500';"> 
            
            <div class="card-body d-flex flex-column">
                <!-- Sử dụng màu xanh thương hiệu của bạn (#486800) -->
                <h5 class="card-title fw-bold" style="color: #486800;"><?= htmlspecialchars($news['title']) ?></h5>
                <p class="text-muted small mb-2">
                    <i class="far fa-clock"></i> <?= date('d/m/Y', strtotime($news['created_at'])) ?>
                </p>
                <p class="card-text text-secondary small flex-grow-1">
                    <?= htmlspecialchars($news['summary']) ?>
                </p>
                <a href="<?= url('news/' . $news['slug']) ?>" class="btn btn-sm" style="background: #82b440; color: white; margin-top: auto;">
                    <i class="fas fa-arrow-right"></i> Xem chi tiết
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>