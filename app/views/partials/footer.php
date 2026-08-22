<style>
    .bg-footer-custom { background-color: #033366; }
    .footer-custom a { text-decoration: none; color: #fff; }
    .footer-custom a:hover { text-decoration: underline; }
    .footer-title { padding-bottom: 10px; margin-bottom: 15px; font-size: 14px; }
    .footer-links-list li { margin-bottom: 10px; font-size: 14px; }
    .footer-links-list li strong { font-weight: normal; } /* Bỏ in đậm Cơ sở 1,2,3 nếu muốn giống hình, nhưng để lại cho đẹp cũng được */
    .footer-bottom { border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px; margin-top: 30px; font-size: 14px; }
</style>

<footer class="footer-custom bg-footer-custom py-5 text-white">
    <div class="container">
        <div class="row g-4 justify-content-between">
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

<!-- Modal Đăng Ký Học -->
<div class="modal fade" id="registerCourseModal" tabindex="-1" aria-labelledby="registerCourseModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content text-dark">
      <div class="modal-header">
        <h5 class="modal-title" id="registerCourseModalLabel">Đăng Ký Khóa Học</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= url('api/support/register') ?>" method="POST" id="registerCourseForm">
          <div class="modal-body">
            <!-- Nếu đã đăng nhập thì ẩn các trường thông tin khách -->
            <?php if (!isset($_SESSION['user'])): ?>
                <div class="mb-3">
                    <label for="guest_name" class="form-label">Họ và tên *</label>
                    <input type="text" class="form-control" id="guest_name" name="guest_name" required>
                </div>
                <div class="mb-3">
                    <label for="guest_email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="guest_email" name="guest_email">
                </div>
                <div class="mb-3">
                    <label for="guest_phone" class="form-label">Số điện thoại *</label>
                    <input type="text" class="form-control" id="guest_phone" name="guest_phone" required>
                </div>
            <?php endif; ?>
            
            <div class="mb-3">
                <label for="course_id" class="form-label">Khóa học quan tâm *</label>
                <!-- Lưu ý: Cần truyền biến $courses vào view, hoặc load bằng AJAX, tạm thời để danh sách tĩnh hoặc input text -->
                <select class="form-select" id="course_id" name="course_id" required>
                    <option value="">-- Chọn khóa học --</option>
                    <option value="1">Khóa học Beginner</option>
                    <option value="2">Khóa học Pre IELTS</option>
                    <option value="3">Khóa học Freshman</option>
                    <option value="4">Khóa học Sophomore</option>
                    <option value="5">Khóa học Junior</option>
                    <option value="6">Khóa học Senior</option>
                    <option value="7">Khóa học Expert</option>
                    <option value="8">Khóa học Master</option>
                </select>
                <div class="form-text">Vui lòng chọn khóa học bạn muốn đăng ký.</div>
            </div>

            <div class="mb-3">
                <label for="shift" class="form-label">Ca học mong muốn *</label>
                <select class="form-select" id="shift" name="shift" required>
                    <option value="">-- Chọn ca học --</option>
                    <option value="morning">Sáng</option>
                    <option value="afternoon">Chiều</option>
                    <option value="evening">Tối</option>
                </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            <button type="submit" class="btn btn-primary">Gửi Yêu Cầu</button>
          </div>
      </form>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('registerCourseForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert('Đăng ký thành công! Chúng tôi sẽ liên hệ lại sớm.');
                    bootstrap.Modal.getInstance(document.getElementById('registerCourseModal')).hide();
                    this.reset();
                } else {
                    alert('Lỗi: ' + (data.message || 'Đã có lỗi xảy ra.'));
                }
            })
            .catch(err => {
                alert('Có lỗi hệ thống khi gửi form.');
                console.error(err);
            });
        });
    }
});
</script>
