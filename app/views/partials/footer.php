<footer class="footer-custom bg-footer-custom py-5 text-white">
    <div class="container">
        <!-- Phần trên: Các cột thông tin -->
        <div class="row g-4 justify-content-between">
            
            <!-- Cột 1: Logo & Cơ sở -->
            <div class="col-12 col-md-5 col-lg-4">
                <div class="mb-4">
                    <a href="<?= url() ?>">
                        <img src="<?= url('default_images/logo.svg') ?>" alt="IELTS LOGIN" class="img-fluid" style="max-height: 60px;">
                    </a>
                </div>
                <h6 class="footer-title text-uppercase fw-bold mb-3">Cơ sở tại Hải Phòng</h6>
                <div class="footer-divider mb-3"></div>
                <ul class="list-unstyled footer-links-list">
                    <li class="mb-2"><strong class="text-orange">Cơ sở 1:</strong> Số 92 Nguyễn Đức Cảnh, phường Lê Chân, Hải Phòng</li>
                    <li class="mb-2"><strong class="text-orange">Cơ sở 2:</strong> Số 59 Trần Thành Ngọ, phường Phù Liễn, Hải Phòng</li>
                    <li class="mb-2"><strong class="text-orange">Cơ sở 3:</strong> Số 205 đường tỉnh 351, phường An Dương, Hải Phòng</li>
                </ul>
            </div>

            <!-- Cột 2: Khóa học IELTS & Danh mục khác -->
            <div class="col-12 col-md-3 col-lg-3">
                <!-- Khóa học IELTS -->
                <div class="mb-4">
                    <h6 class="footer-title text-uppercase fw-bold mb-3">Khóa học IELTS</h6>
                    <div class="footer-divider mb-3"></div>
                    <ul class="list-unstyled footer-links-list">
                        <li><a href="<?= url('courses') ?>">Xem tất cả khóa học</a></li>
                    </ul>
                </div>
                <!-- Danh mục khác -->
                <div>
                    <h6 class="footer-title text-uppercase fw-bold mb-3">Danh mục khác</h6>
                    <div class="footer-divider mb-3"></div>
                    <ul class="list-unstyled footer-links-list">
                        <li><a href="<?= url('tin-tuc') ?>">Tin tức</a></li>
                        <li><a href="<?= url('tai-lieu') ?>">Tài liệu</a></li>
                        <li><a href="<?= url('course-registration') ?>">Đăng ký học</a></li>
                    </ul>
                </div>
            </div>

            <!-- Cột 3: Thông tin liên hệ -->
            <div class="col-12 col-md-4 col-lg-4">
                <h6 class="footer-title text-uppercase fw-bold mb-3">Thông tin liên hệ</h6>
                <div class="footer-divider mb-3"></div>
                <ul class="list-unstyled footer-links-list">
                    <li class="mb-2">
                        <i class="fa-solid fa-phone me-2 text-orange"></i>
                        <strong>Số điện thoại:</strong> 
                        <a href="tel:0358648258" class="text-white text-decoration-none">0358648258</a>
                    </li>
                    <li class="mb-2">
                        <i class="fa-regular fa-envelope me-2 text-orange"></i>
                        <strong>Email:</strong> 
                        <a href="mailto:IELTSloginhaiphong@gmail.com" class="text-white text-decoration-none">IELTSloginhaiphong@gmail.com</a>
                    </li>
                </ul>
            </div>

        </div>
    </div>
</footer>