<?php
$types = [
    'account' => ['Tài khoản', ['account_login' => 'Đăng nhập', 'account_password' => 'Mật khẩu', 'account_profile' => 'Hồ sơ']],
    'technical' => ['Kỹ thuật', ['technical_website' => 'Website', 'technical_document' => 'Tài liệu', 'technical_video' => 'Video', 'technical_quiz' => 'Quiz']],
    'billing' => ['Thanh toán / Hợp đồng', ['payment' => 'Thanh toán', 'contract' => 'Hợp đồng']],
    'feedback' => ['Góp ý / Khiếu nại', ['feedback_service' => 'Dịch vụ', 'feedback_teacher' => 'Giảng viên', 'feedback_class' => 'Lớp học']],
    'other' => ['Khác', ['other' => 'Yêu cầu khác']],
];
?>
<div class="container py-5" style="max-width:820px;">
    <div class="mb-4"><h1 class="h3 fw-bold">Tạo yêu cầu hỗ trợ</h1><p class="text-muted mb-0">Chọn đúng loại để yêu cầu được chuyển đến bộ phận phù hợp.</p></div>
    <form method="post" action="<?= url('support/create') ?>" enctype="multipart/form-data" class="card border-0 shadow-sm p-4">
        <?= csrfField() ?>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nhóm hỗ trợ</label>
                <select class="form-select" id="supportCategory" name="category" required>
                    <option value="">Chọn nhóm</option>
                    <?php foreach ($types as $category => [$label, $items]): ?><option value="<?= $category ?>"><?= e($label) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Loại yêu cầu</label>
                <select class="form-select" id="supportType" name="request_type" required disabled><option value="">Chọn nhóm trước</option></select>
            </div>
            <div class="col-12">
                <label class="form-label">Nội dung</label>
                <textarea class="form-control" name="content" rows="5" required placeholder="Mô tả yêu cầu của bạn"></textarea>
            </div>
            <div class="col-md-6" id="pageUrlField" hidden>
                <label class="form-label">Trang gặp lỗi</label><input class="form-control" name="page_url" placeholder="https://...">
            </div>
            <div class="col-md-6" id="deviceField" hidden>
                <label class="form-label">Thiết bị / trình duyệt</label><input class="form-control" name="device_info">
            </div>
            <div class="col-md-6" id="contractField" hidden>
                <label class="form-label">Mã hợp đồng</label><input class="form-control" name="contract_reference">
            </div>
            <div class="col-12">
                <label class="form-label">File đính kèm <span class="text-muted fw-normal">(tối đa 5 file, 10MB/file)</span></label>
                <input class="form-control" type="file" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf,.doc,.docx">
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4"><a class="btn btn-light" href="<?= url('support/requests') ?>">Hủy</a><button class="btn btn-primary" type="submit">Gửi yêu cầu</button></div>
    </form>
</div>
<script>
const supportTypes = <?= json_encode(array_map(fn($entry) => $entry[1], $types), JSON_UNESCAPED_UNICODE) ?>;
const category = document.getElementById('supportCategory');
const type = document.getElementById('supportType');
category.addEventListener('change', () => {
    type.innerHTML = '<option value="">Chọn loại yêu cầu</option>';
    Object.entries(supportTypes[category.value] || {}).forEach(([value, label]) => type.add(new Option(label, value)));
    type.disabled = !category.value;
    document.getElementById('pageUrlField').hidden = category.value !== 'technical';
    document.getElementById('deviceField').hidden = category.value !== 'technical';
    document.getElementById('contractField').hidden = category.value !== 'billing';
});
</script>
