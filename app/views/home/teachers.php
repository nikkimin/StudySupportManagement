<?php $teachers = $teachers ?? []; ?>

<div class="container py-5">
    <div class="text-center mb-5">
        <span class="badge teachers-page-badge mb-3">Góc giảng viên</span>
        <h1 class="fw-bolder text-primary-custom mb-3" style="font-size: clamp(1.7rem, 4vw, 2.4rem); letter-spacing:-1px;">
            Đội ngũ giảng viên <?= e(APP_NAME) ?>
        </h1>
        <p class="text-secondary fw-medium mx-auto" style="max-width:680px;">
            Giảng viên giàu kinh nghiệm, đồng hành sát sao cùng học viên trong suốt quá trình học tập,
            từ xây nền tảng đến luyện thi chuyên sâu.
        </p>
    </div>

    <?php if (empty($teachers)): ?>
        <div class="text-center text-secondary py-5">
            <i class="fas fa-chalkboard-user fa-2x mb-3 d-block"></i>
            Thông tin giảng viên đang được cập nhật. Vui lòng quay lại sau.
        </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($teachers as $t): ?>
            <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                <div class="teacher-page-card h-100 p-4 text-center">
                    <?= renderAvatar($t['avatar'] ?? null, $t['full_name'], 110, '1.6rem', 'mx-auto mb-3', 'teacher') ?>
                    <h5 class="fw-bold mb-1"><?= e($t['full_name']) ?></h5>
                    <p class="text-primary-custom fw-semibold small mb-2">
                        <?= e($t['specialization'] ?: 'Giảng viên IELTS') ?>
                    </p>

                    <?php if (!empty($t['experience_years'])): ?>
                        <span class="badge teacher-exp-badge mb-3">
                            <i class="fas fa-medal me-1"></i><?= (int)$t['experience_years'] ?> năm kinh nghiệm
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($t['certificates'])): ?>
                        <p class="text-secondary small mb-0 mt-2">
                            <i class="fas fa-certificate me-1 text-warning"></i>
                            <?= e(truncate($t['certificates'], 90)) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="text-center mt-5">
        <p class="text-secondary mb-3">Muốn được giảng viên tư vấn lộ trình phù hợp với trình độ của bạn?</p>
        <button type="button" class="btn btn-primary-custom lumina-gradient text-white btn-custom px-5 py-3 fw-bold border-0" data-bs-toggle="modal" data-bs-target="#registerModal">
            <i class="fas fa-pen-to-square me-2"></i>Đăng ký tư vấn miễn phí
        </button>
    </div>
</div>

<style>
.teachers-page-badge {
    background: rgba(22,83,142,0.08);
    color: #16538E;
    font-weight: 700;
    font-size: 0.8rem;
    padding: 8px 18px;
    border-radius: 50px;
}
.teacher-page-card {
    background: #fff;
    border-radius: 18px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 16px rgba(22,83,142,0.06);
    transition: all 0.25s ease;
}
.teacher-page-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(22,83,142,0.12);
}
.teacher-exp-badge {
    background: rgba(244,152,25,0.12);
    color: #F49819;
    font-weight: 700;
    font-size: 0.75rem;
    padding: 6px 12px;
    border-radius: 50px;
}
[data-theme="dark"] .teacher-page-card { background: #161b27; border-color: rgba(255,255,255,0.08); }
[data-theme="dark"] .teachers-page-badge { background: rgba(244,152,25,0.12); color: #F49819; }
</style>
