<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Đăng nhập') ?> | <?= APP_NAME ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fafdF2;
            color: #1a1c18;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Chuyển đổi Color Scheme từ Tailwind sang Bootstrap CSS Custom */
        .text-primary-custom { color: #486800 !important; }
        .text-light-green { color: #9BD32C !important; }
        .bg-primary-custom { background-color: #486800 !important; }
        .bg-footer { background-color: #e8ebe2; } 
        .lumina-gradient { background: linear-gradient(135deg, #486800 0%, #344d00 100%); }
        
        /* Header */
        .header-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(16px);
            border-radius: 0;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.08); 
            padding: 15px 5%; 
        }
        
        .nav-link-custom {
            color: #6c757d;
            font-weight: 500;
            transition: color 0.3s;
        }
        .nav-link-custom:hover { color: #486800; }
        
        /* Card Layout */
        .main-card {
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0px 24px 48px rgba(72,104,0,0.08);
            min-height: 600px; 
            border: none;
            overflow: hidden;
        }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255,255,255,0.4);
            max-width: 450px;
        }
        
        /* Forms & Buttons */
        .btn-custom {
            border-radius: 50px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 4px 15px rgba(72, 104, 0, 0.2);
            position: relative;
            overflow: hidden; 
            z-index: 1;
        }
        
        .btn-custom::after {
            content: '';
            position: absolute;
            top: 0;
            left: -150%;
            width: 60%;
            height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.4) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg); 
            z-index: -1;
            transition: left 0.6s ease-in-out; 
        }

        .btn-custom:hover::after {
            left: 150%;
        }
        
        .form-control-custom {
            border-radius: 50px;
            padding: 18px 24px;
            background-color: #f4f7eb;
            border: 1px solid rgba(198, 201, 182, 0.3);
            color: #1a1c18;
            font-weight: 500;
        }
        .form-control-custom:focus {
            box-shadow: 0 0 0 4px rgba(155, 211, 44, 0.2);
            border-color: #486800;
            background-color: #fff;
        }
        
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        
        /* Footer */
        .footer-custom {
            border-radius: 0; 
            padding: 64px 40px;
        }
    </style>
</head>
<body>

    <?php require_once __DIR__ . '/../partials/header.php'; ?>

    <main class="flex-grow-1 d-flex align-items-center justify-content-center p-3 p-md-5">
        <?php 
        // Tạo một mảng chứa các trang muốn hiển thị FULL màn hình public rộng rãi
        // Tự động kiểm tra dựa trên biến kiểm tra từ Controller hoặc URL URI hiện tại
        $fullWidthPages = ['tin-tuc', 'news', 'tai-lieu', 'document'];
        $isFullWidth = false;

        foreach ($fullWidthPages as $page) {
            if (strpos($_SERVER['REQUEST_URI'], $page) !== false) {
                $isFullWidth = true;
                break;
            }
        }

        // Ưu tiên check biến cứng được truyền trực tiếp từ Controller (nếu có)
        if (isset($isNewsPage) && $isNewsPage === true) $isFullWidth = true;
        if (isset($isDocumentPage) && $isDocumentPage === true) $isFullWidth = true;
        ?>

        <?php if ($isFullWidth): ?>
            
            <div class="container-fluid py-4">
                <?= $content ?>
            </div>

        <?php else: ?>
            
            <div class="container p-0">
                <div class="card main-card flex-md-row">
                    
                    <div class="col-lg-6 d-none d-lg-block position-relative p-0 overflow-hidden" style="background: #e9ecef;">
                        <div id="authBackgroundCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-interval="3500">
                            <?php if (!empty($billboards)): ?>
                                <div class="carousel-indicators" style="z-index: 5;">
                                    <?php foreach ($billboards as $index => $bb): ?>
                                        <button type="button" 
                                                data-bs-target="#authBackgroundCarousel" 
                                                data-bs-slide-to="<?= $index ?>" 
                                                class="<?= $index === 0 ? 'active' : '' ?>"></button>
                                    <?php endforeach; ?>
                                </div>

                                <div class="carousel-inner h-100">
                                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.1); z-index: 2;"></div>
                                    <?php foreach ($billboards as $index => $bb): ?>
                                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?> h-100">
                                            <img src="<?= url($bb['image_path']) ?>" class="d-block w-100 h-100 object-fit-cover" alt="<?= e($bb['title'] ?? 'Student') ?>">
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="carousel-indicators" style="z-index: 5;">
                                    <button type="button" data-bs-target="#authBackgroundCarousel" data-bs-slide-to="0" class="active"></button>
                                    <button type="button" data-bs-target="#authBackgroundCarousel" data-bs-slide-to="1"></button>
                                    <button type="button" data-bs-target="#authBackgroundCarousel" data-bs-slide-to="2"></button>
                                </div>
                                <div class="carousel-inner h-100">
                                    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0,0,0,0.1); z-index: 2;"></div>
                                    <div class="carousel-item active h-100">
                                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?q=80&w=1000" class="d-block w-100 h-100 object-fit-cover" alt="Student 1">
                                    </div>
                                    <div class="carousel-item h-100">
                                        <img src="https://images.unsplash.com/photo-1543269865-cbf427effbad?q=80&w=1000" class="d-block w-100 h-100 object-fit-cover" alt="Student 2">
                                    </div>
                                    <div class="carousel-item h-100">
                                        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?q=80&w=1000" class="d-block w-100 h-100 object-fit-cover" alt="Student 3">
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 d-flex flex-column justify-content-center p-4 p-md-5">
                        <div class="w-100 mx-auto" style="max-width: 450px;">
                            <div class="mb-3">
                                <?= flashMessage() ?>
                            </div>
                            <?= $content ?>
                        </div>
                    </div>

                </div>
            </div>

        <?php endif; ?>
    </main>

    <?php require_once __DIR__ . '/../partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>