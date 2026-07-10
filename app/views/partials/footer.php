<style>
    .bg-footer-custom {
        background-color: #1A3464; /* IELTS Mentor navy */
    }
    /* Tăng size chữ tiêu đề lên 1.15rem và tạo khoảng cách chuẩn */
    .footer-custom h5, .footer-custom h6 {
        color: #ffffff;
        font-weight: 700;
        text-transform: uppercase;
        margin-top: 0;
        margin-bottom: 24px; 
        font-size: 1.15rem;
        letter-spacing: 0.5px;
    }
    /* Tăng font-size nội dung từ 0.9rem lên 1.05rem cho chữ to, rõ ràng hơn */
    .footer-custom p, .footer-custom div, .footer-custom a {
        color: #ffffff;
        font-size: 1.05rem;
        line-height: 1.6;
    }
    .footer-custom a {
        text-decoration: none;
    }
    .footer-custom a:hover {
        text-decoration: underline;
    }
    /* Giữ nguyên kích thước và căn chỉnh icon mạng xã hội */
    .social-icons a {
        font-size: 2rem; 
        color: #ffffff;
        transition: opacity 0.2s;
        line-height: 1;
    }
    .social-icons a:hover {
        opacity: 0.8;
    }
</style>

<footer class="bg-footer-custom footer-custom py-5 mt-auto">
    <div class="container-fluid px-md-5">
        <div class="row gy-4 align-items-start">
            
            <div class="col-md-3">
                <div class="d-flex align-items-end mb-4" style="height: 65px;">
                    <img src="/EnglishDoAn/public/default_images/logo.svg" alt="Logo" class="img-fluid" style="max-height: 65px;">
                </div>
                <h5>GIỚI THIỆU</h5>
                <p style="max-width: 300px; margin-bottom: 0;">
                    Ielts Mentor – Có MENTOR sợ gì IELTS
                </p>
            </div>
            
            <div class="col-md-3" style="margin-top: calc(1.5rem + 85px);">
                <h5>ĐỊA CHỈ</h5>
                <p style="margin-bottom: 0;">139 Lê Duẩn, Bắc Sơn, Kiến An, Hải Phòng, Hai Phong, Vietnam, 180000</p>
            </div>
            
            <div class="col-md-3" style="margin-top: calc(1.5rem + 85px);">
                <h5>THÔNG TIN LIÊN HỆ</h5>
                <div class="d-flex flex-column gap-2">
                    <div>Hotline: <a href="tel:0389510065">0389510065</a></div>
                    <div>Email: <a href="ieltsmentor40pv@gmail.com">ieltsmentor40pv@gmail.com</a></div>
                    <div>Website: <a href="ieltsmentor.edu.vn" target="_blank">ieltsmentor.edu.vn</a></div>
                </div>
            </div>
            
            <div class="col-md-3" style="margin-top: calc(1.5rem + 85px);">
                <div class="row g-0">
                    <div class="col-6">
                        <h5>LỐI TẮT</h5>
                        <div class="d-flex flex-column gap-2">
                        <a class="nav-link-custom text-decoration-none" href="<?= url('tai-lieu') ?>">Tài liệu</a>
                        <a class="nav-link-custom text-decoration-none" href="<?= url('tin-tuc') ?>">Tin tức</a>
                        </div>
                    </div>
                    
                    <div class="col-6 d-flex justify-content-end">
                        <div class="social-icons d-flex flex-column gap-3" style="padding-top: 4px;">
                            <a href="ieltsmentor40pv@gmail.com" title="Gmail"><i class="fa-solid fa-envelope-open-text"></i></a>
                            <a href="https://www.facebook.com/IeltsMentorDA" target="_blank" title="Facebook"><i class="fa-brands fa-facebook"></i></a>
                            <a href="https://ieltsmentor.edu.vn/?fbclid=IwY2xjawS0pgZleHRuA2FlbQIxMABicmlkETFEN1ZtSWxSYVdqeTl5TXlEc3J0YwZhcHBfaWQQMjIyMDM5MTc4ODIwMDg5MgABHn930h4ah3Ou4L-wFU28zQltTKZ_yBo0RwivuTWiBlqQGRbqb38F7Nyirl4B_aem_BbeThsDJfxVxlpX-kozsVg" target="_blank" title="Google"><i class="fa-brands fa-google"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</footer>