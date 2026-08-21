<?php
$old = $old ?? [];
$errors = $errors ?? [];
$users = $users ?? [];
$oldContent = isset($old['content']) ? (is_array($old['content']) ? $old['content'] : json_decode($old['content'], true)) : [];
?>
<style>
.form-section-header{display:flex;align-items:center;gap:8px;padding:14px 20px;background:var(--surface-container-low,#F0F3FC);border-bottom:1px solid var(--outline-variant,#B8C4DC);border-radius:12px 12px 0 0;}
.form-section-body{padding:20px;}
.form-section{border:1.5px solid var(--outline-variant,#B8C4DC);border-radius:12px;margin-bottom:20px;overflow:hidden;}
.type-option-card{border:2px solid var(--outline-variant,#B8C4DC);border-radius:12px;padding:16px;cursor:pointer;transition:all .15s;display:flex;align-items:center;gap:12px;}
.type-option-card.selected,.type-option-card:has(input:checked){border-color:var(--primary,#16538E);background:var(--primary-container,#DCEEFE);}
.type-option-card input{display:none;}
</style>

<div class="container-fluid p-4">
  <!-- Header -->
  <div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= url('admin/contracts') ?>" class="btn btn-light btn-sm rounded-circle d-flex align-items-center justify-content-center" style="width:38px;height:38px;border:1.5px solid var(--outline-variant);">
      <span class="material-symbols-outlined" style="font-size:1.1rem;">arrow_back</span>
    </a>
    <div>
      <h4 class="mb-0 fw-bold">Tạo mới Hợp đồng</h4>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
          <li class="breadcrumb-item"><a href="<?= url('admin/contracts') ?>" class="text-decoration-none">Hợp đồng</a></li>
          <li class="breadcrumb-item active">Tạo mới</li>
        </ol>
      </nav>
    </div>
  </div>

  <form action="<?= url('admin/contracts/create') ?>" method="POST">
    <div class="row g-4">
      <!-- LEFT: Main form -->
      <div class="col-lg-8">
        <!-- Thông tin cơ bản -->
        <div class="form-section">
          <div class="form-section-header">
            <span class="material-symbols-outlined text-primary">info</span>
            <span class="fw-semibold">Thông tin cơ bản</span>
          </div>
          <div class="form-section-body">
            <div class="row g-3">
              <div class="col-md-12">
                <label class="form-label fw-semibold">Người dùng <span class="text-danger">*</span></label>
                <select name="user_id" class="form-select <?= isset($errors['user_id']) ? 'is-invalid' : '' ?>" required>
                  <option value="">-- Chọn người dùng --</option>
                  <?php foreach ($users as $u): ?>
                  <option value="<?= $u['id'] ?>" <?= ($old['user_id']??'') == $u['id'] ? 'selected' : '' ?>>
                    <?= e($u['full_name']) ?> (<?= $u['role'] ?>) — <?= e($u['email']) ?>
                  </option>
                  <?php endforeach; ?>
                </select>
                <?php if (isset($errors['user_id'])): ?><div class="invalid-feedback"><?= $errors['user_id'] ?></div><?php endif; ?>
              </div>
              <div class="col-md-12">
                <label class="form-label fw-semibold">Loại hợp đồng <span class="text-danger">*</span></label>
                <div class="row g-2">
                  <div class="col-md-6">
                    <label class="type-option-card <?= ($old['type']??'') === 'service' ? 'selected' : '' ?>">
                      <input type="radio" name="type" value="service" <?= ($old['type']??'') === 'service' ? 'checked' : '' ?>>
                      <div style="width:36px;height:36px;border-radius:10px;background:#DCEEFE;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <span class="material-symbols-outlined text-primary" style="font-size:1.2rem;">handshake</span>
                      </div>
                      <div>
                        <div class="fw-semibold" style="font-size:.9rem;">Hợp đồng dịch vụ</div>
                        <div class="text-muted" style="font-size:.78rem;">Dành cho học viên đăng ký học</div>
                      </div>
                    </label>
                  </div>
                  <div class="col-md-6">
                    <label class="type-option-card <?= ($old['type']??'') === 'labor' ? 'selected' : '' ?>">
                      <input type="radio" name="type" value="labor" <?= ($old['type']??'') === 'labor' ? 'checked' : '' ?>>
                      <div style="width:36px;height:36px;border-radius:10px;background:#EDE7FF;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <span class="material-symbols-outlined" style="color:#7B1FA2;font-size:1.2rem;">badge</span>
                      </div>
                      <div>
                        <div class="fw-semibold" style="font-size:.9rem;">Hợp đồng lao động</div>
                        <div class="text-muted" style="font-size:.78rem;">Dành cho giáo viên / nhân viên</div>
                      </div>
                    </label>
                  </div>
                </div>
                <?php if (isset($errors['type'])): ?><div class="text-danger small mt-1"><?= $errors['type'] ?></div><?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <!-- Service fields -->
        <div class="form-section" id="service_fields" style="display:none;">
          <div class="form-section-header">
            <span class="material-symbols-outlined" style="color:#16538E;">handshake</span>
            <span class="fw-semibold text-primary">Thông tin Hợp đồng Dịch vụ</span>
          </div>
          <div class="form-section-body">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Tên chương trình đào tạo</label>
                <input type="text" name="content[training_program]" class="form-control" value="<?= e($oldContent['training_program'] ?? '') ?>" placeholder="VD: IELTS 6.5+, Giao tiếp cơ bản...">
              </div>
              <div class="col-md-6">
                <label class="form-label">Hình thức đào tạo</label>
                <input type="text" name="content[training_form]" class="form-control" value="<?= e($oldContent['training_form'] ?? 'Tập trung hoặc không tập trung (offline hoặc online)') ?>">
              </div>
              <div class="col-md-6">
                <label class="form-label">Số buổi học (tối thiểu)</label>
                <input type="number" name="content[total_sessions]" class="form-control" value="<?= e($oldContent['total_sessions'] ?? '') ?>" placeholder="VD: 40">
              </div>
              <div class="col-md-6">
                <label class="form-label">Mục tiêu đầu ra</label>
                <input type="text" name="content[study_goal]" class="form-control" value="<?= e($oldContent['study_goal'] ?? '') ?>" placeholder="VD: IELTS 6.5, TOEIC 700...">
              </div>
              <div class="col-12"><hr class="my-1"><p class="fw-semibold small text-muted mb-2 text-uppercase">Thanh toán</p></div>
              <div class="col-md-6">
                <label class="form-label">Tổng giá trị HĐ (VNĐ)</label>
                <input type="text" name="content[contract_value]" class="form-control" value="<?= e($oldContent['contract_value'] ?? '') ?>" placeholder="VD: 15.000.000">
              </div>
              <div class="col-md-6">
                <label class="form-label">Tổng giá trị HĐ (Bằng chữ)</label>
                <input type="text" name="content[contract_value_words]" class="form-control" value="<?= e($oldContent['contract_value_words'] ?? '') ?>" placeholder="VD: Mười lăm triệu đồng chẵn">
              </div>
              <div class="col-md-4"><label class="form-label">Lần 1: Số tiền (VNĐ)</label><input type="text" name="content[payment_1_amount]" class="form-control" value="<?= e($oldContent['payment_1_amount'] ?? '') ?>"></div>
              <div class="col-md-4"><label class="form-label">Lần 1: Bằng chữ</label><input type="text" name="content[payment_1_words]" class="form-control" value="<?= e($oldContent['payment_1_words'] ?? '') ?>"></div>
              <div class="col-md-4"><label class="form-label">Lần 1: Ngày</label><input type="text" name="content[payment_1_date]" class="form-control" value="<?= e($oldContent['payment_1_date'] ?? '') ?>"></div>
              <div class="col-md-4"><label class="form-label">Lần 2: Số tiền (VNĐ)</label><input type="text" name="content[payment_2_amount]" class="form-control" value="<?= e($oldContent['payment_2_amount'] ?? '') ?>"></div>
              <div class="col-md-4"><label class="form-label">Lần 2: Bằng chữ</label><input type="text" name="content[payment_2_words]" class="form-control" value="<?= e($oldContent['payment_2_words'] ?? '') ?>"></div>
              <div class="col-md-4"><label class="form-label">Lần 2: Ngày</label><input type="text" name="content[payment_2_date]" class="form-control" value="<?= e($oldContent['payment_2_date'] ?? '') ?>"></div>
            </div>
          </div>
        </div>

        <!-- Labor fields -->
        <div class="form-section" id="labor_fields" style="display:none;">
          <div class="form-section-header">
            <span class="material-symbols-outlined" style="color:#7B1FA2;">badge</span>
            <span class="fw-semibold" style="color:#7B1FA2;">Thông tin Hợp đồng Lao động</span>
          </div>
          <div class="form-section-body">
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label">Loại hợp đồng lao động</label><input type="text" name="content[labor_type]" class="form-control" value="<?= e($oldContent['labor_type'] ?? 'Có thời hạn') ?>"></div>
              <div class="col-md-6"><label class="form-label">Chức danh chuyên môn</label><input type="text" name="content[professional_title]" class="form-control" value="<?= e($oldContent['professional_title'] ?? '') ?>" placeholder="VD: Cử nhân Sư phạm Tiếng Anh"></div>
              <div class="col-md-6"><label class="form-label">Chức vụ / Vị trí</label><input type="text" name="content[job_position]" class="form-control" value="<?= e($oldContent['job_position'] ?? 'Giáo viên/Trợ giảng') ?>"></div>
              <div class="col-md-6"><label class="form-label">Trách nhiệm công tác</label><input type="text" name="content[responsibilities]" class="form-control" value="<?= e($oldContent['responsibilities'] ?? 'Các hoạt động dự giờ, đào tạo, giảng dạy và các hoạt động ngoại khóa theo sự phân công của Trung tâm.') ?>"></div>
              <div class="col-md-12"><label class="form-label">Thời giờ làm việc</label><input type="text" name="content[working_hours]" class="form-control" value="<?= e($oldContent['working_hours'] ?? 'Theo yêu cầu công việc và sự thỏa thuận giữa hai bên.') ?>"></div>
              <div class="col-md-6"><label class="form-label">Hiệu lực từ ngày (VD: 01/08/2025)</label><input type="text" name="content[effective_date]" class="form-control" value="<?= e($oldContent['effective_date'] ?? '') ?>"></div>
              <div class="col-md-6"><label class="form-label">Ngày ký (VD: 01/08/2025)</label><input type="text" name="content[signing_date]" class="form-control" value="<?= e($oldContent['signing_date'] ?? '') ?>"></div>
            </div>
          </div>
        </div>
      </div>

      <!-- RIGHT: Sidebar -->
      <div class="col-lg-4">
        <div class="form-section" style="position:sticky;top:80px;">
          <div class="form-section-header">
            <span class="material-symbols-outlined text-primary">tune</span>
            <span class="fw-semibold">Cài đặt</span>
          </div>
          <div class="form-section-body">
            <div class="mb-3">
              <label class="form-label fw-semibold">Trạng thái</label>
              <select name="status" class="form-select">
                <option value="draft"      <?= ($old['status']??'draft')   === 'draft'      ? 'selected' : '' ?>>📝 Bản nháp</option>
                <option value="signed"     <?= ($old['status']??'') === 'signed'     ? 'selected' : '' ?>>✅ Đã ký</option>
                <option value="terminated" <?= ($old['status']??'') === 'terminated' ? 'selected' : '' ?>>❌ Đã chấm dứt</option>
              </select>
            </div>
            <div class="mb-4">
              <label class="form-label fw-semibold">Ghi chú</label>
              <textarea name="note" class="form-control <?= isset($errors['note']) ? 'is-invalid' : '' ?>" rows="4" placeholder="Ghi chú nội bộ..."><?= e($old['note'] ?? '') ?></textarea>
              <?php if (isset($errors['note'])): ?><div class="invalid-feedback"><?= e($errors['note']) ?></div><?php endif; ?>
            </div>
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary fw-bold py-2 rounded-pill">
                <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;">save</span>Lưu &amp; Tạo mới
              </button>
              <a href="<?= url('admin/contracts') ?>" class="btn btn-outline-secondary rounded-pill">Hủy</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const typeInputs = document.querySelectorAll('input[name="type"]');
  const serviceFields = document.getElementById('service_fields');
  const laborFields   = document.getElementById('labor_fields');
  const optionCards   = document.querySelectorAll('.type-option-card');

  function toggleFields() {
    const val = document.querySelector('input[name="type"]:checked')?.value;
    serviceFields.style.display = val === 'service' ? 'block' : 'none';
    laborFields.style.display   = val === 'labor'   ? 'block' : 'none';
    optionCards.forEach(card => {
      const inp = card.querySelector('input');
      card.classList.toggle('selected', inp && inp.checked);
    });
  }

  typeInputs.forEach(inp => inp.addEventListener('change', toggleFields));
  optionCards.forEach(card => card.addEventListener('click', function() {
    const inp = this.querySelector('input');
    if (inp) { inp.checked = true; toggleFields(); }
  }));
  toggleFields();
});
</script>