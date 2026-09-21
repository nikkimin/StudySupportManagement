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

    <?php 
        $curSpec   = $spec ?? 'all';
        $curSearch = $search ?? '';
        $curExp    = $exp ?? '';
        $hasAdv    = (!empty($curSearch) || !empty($curExp));

        $specOptions = [
            'all'        => 'Tất cả chuyên môn',
            'ielts'      => 'Luyện thi IELTS',
            'foundation' => 'Xây gốc & Mất gốc',
            'skills'     => 'Chuyên sâu 4 kỹ năng'
        ];
    ?>

    <!-- Bộ lọc 2 tầng: Lọc nhanh & Lọc nâng cao -->
    <div class="mb-4">
        <!-- 1. Lọc nhanh (Quick Filter Pills) -->
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <?php foreach ($specOptions as $sKey => $sLabel):
                    $isActive = ($curSpec === $sKey);
                ?>
                    <a href="<?= url('giao-vien?' . http_build_query(array_merge($_GET, ['spec' => $sKey, 'page' => 1]))) ?>"
                       class="btn btn-sm rounded-pill px-3 py-1.5 fw-semibold <?= $isActive ? 'btn-primary text-white shadow-sm' : 'btn-outline-secondary bg-white' ?>"
                       style="font-size: 0.82rem;">
                        <?= $sLabel ?>
                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Nút toggle Lọc nâng cao -->
            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 ms-auto"
                    type="button" data-bs-toggle="collapse" data-bs-target="#advancedTeacherFilter" aria-expanded="<?= $hasAdv ? 'true' : 'false' ?>">
                <i class="fas fa-sliders"></i>
                <span>Lọc nâng cao</span>
                <?php if ($hasAdv): ?>
                    <span class="badge bg-danger rounded-pill ms-1">!</span>
                <?php endif; ?>
            </button>
        </div>

        <!-- 2. Lọc nâng cao xổ xuống (Advanced Filter Panel) -->
        <div class="collapse <?= $hasAdv ? 'show' : '' ?> mb-4" id="advancedTeacherFilter">
            <div class="card card-body border-0 shadow-sm rounded-4 p-4 teacher-filter-card">
                <form action="<?= url('giao-vien') ?>" method="GET" class="row g-3 align-items-end">
                    <input type="hidden" name="spec" value="<?= htmlspecialchars($curSpec) ?>">
                    
                    <div class="col-12 col-md-6 col-lg-5">
                        <label class="form-label small fw-bold text-secondary mb-1"><i class="fas fa-search me-1"></i>Tên giảng viên hoặc chứng chỉ</label>
                        <input type="text" name="search" class="form-control rounded-pill px-3 py-2" style="font-size: 0.88rem;"
                               placeholder="Nhập tên, 8.0 IELTS, TESOL..." value="<?= htmlspecialchars($curSearch) ?>">
                    </div>

                    <div class="col-12 col-md-6 col-lg-4">
                        <label class="form-label small fw-bold text-secondary mb-1"><i class="fas fa-award me-1"></i>Kinh nghiệm giảng dạy</label>
                        <select name="exp" class="form-select rounded-pill px-3 py-2" style="font-size: 0.88rem;">
                            <option value="">Tất cả số năm kinh nghiệm</option>
                            <option value="1_3" <?= $curExp === '1_3' ? 'selected' : '' ?>>1 - 3 năm kinh nghiệm</option>
                            <option value="3_5" <?= $curExp === '3_5' ? 'selected' : '' ?>>3 - 5 năm kinh nghiệm</option>
                            <option value="over_5" <?= $curExp === 'over_5' ? 'selected' : '' ?>>Trên 5 năm kinh nghiệm</option>
                        </select>
                    </div>

                    <div class="col-12 col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-bold w-100 shadow-sm" style="font-size: 0.88rem;">
                            <i class="fas fa-filter me-1"></i>Áp dụng
                        </button>
                        <?php if ($hasAdv || $curSpec !== 'all'): ?>
                            <a href="<?= url('giao-vien') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-bold text-nowrap" style="font-size: 0.88rem;">
                                Đặt lại
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php if (empty($teachers)): ?>
        <div class="card border-0 shadow-sm rounded-4 p-5 text-center my-4">
            <div class="mb-3">
                <i class="fas fa-chalkboard-user fa-3x text-muted opacity-50"></i>
            </div>
            <h5 class="fw-bold text-dark mb-2">Không tìm thấy giảng viên phù hợp</h5>
            <p class="text-secondary small mb-3">Vui lòng thử từ khóa khác hoặc điều chỉnh lại các tiêu chí lọc.</p>
            <div>
                <a href="<?= url('giao-vien') ?>" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold" style="font-size: 0.88rem;">
                    <i class="fas fa-rotate-left me-1"></i>Xem tất cả giảng viên
                </a>
            </div>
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

    <!-- Phân trang tối đa 20 giảng viên / trang -->
    <?php 
        $totP = $totalPages ?? 1;
        $curP = $page ?? 1;
        $totItems = $total ?? count($teachers);
    ?>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 mt-5 pt-3 border-top">
        <p class="text-secondary small mb-0">
            Hiển thị <strong><?= min($totItems, ($curP - 1) * ($perPage ?? 20) + 1) ?> - <?= min($totItems, $curP * ($perPage ?? 20)) ?></strong> trong tổng số <strong><?= $totItems ?></strong> giảng viên
        </p>

        <?php if ($totP > 1): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination pagination-sm mb-0 gap-1">
                    <li class="page-item <?= $curP <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link rounded-pill px-3 py-1.5 <?= $curP <= 1 ? 'text-muted' : 'text-primary' ?>"
                           href="<?= $curP <= 1 ? 'javascript:void(0)' : url('giao-vien?' . http_build_query(array_merge($_GET, ['page' => $curP - 1]))) ?>">
                            <i class="fas fa-chevron-left me-1"></i>Trước
                        </a>
                    </li>
                    <?php 
                        $startP = max(1, $curP - 2);
                        $endP   = min($totP, $curP + 2);
                        if ($startP > 1):
                    ?>
                        <li class="page-item"><a class="page-link rounded-circle text-center" style="width:34px;height:34px;line-height:20px;" href="<?= url('giao-vien?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a></li>
                        <?php if ($startP > 2): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                    <?php endif; ?>

                    <?php for ($p = $startP; $p <= $endP; $p++): ?>
                        <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                            <a class="page-link rounded-circle text-center fw-bold <?= $p === $curP ? 'bg-primary text-white border-primary shadow-sm' : 'text-dark' ?>"
                               style="width:34px;height:34px;line-height:20px;"
                               href="<?= url('giao-vien?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                                <?= $p ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($endP < $totP): ?>
                        <?php if ($endP < $totP - 1): ?><li class="page-item disabled"><span class="page-link border-0">…</span></li><?php endif; ?>
                        <li class="page-item"><a class="page-link rounded-circle text-center" style="width:34px;height:34px;line-height:20px;" href="<?= url('giao-vien?' . http_build_query(array_merge($_GET, ['page' => $totP]))) ?>"><?= $totP ?></a></li>
                    <?php endif; ?>

                    <li class="page-item <?= $curP >= $totP ? 'disabled' : '' ?>">
                        <a class="page-link rounded-pill px-3 py-1.5 <?= $curP >= $totP ? 'text-muted' : 'text-primary' ?>"
                           href="<?= $curP >= $totP ? 'javascript:void(0)' : url('giao-vien?' . http_build_query(array_merge($_GET, ['page' => $curP + 1]))) ?>">
                            Sau<i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <div class="text-center mt-5">
        <p class="text-secondary mb-3">Muốn được giảng viên tư vấn lộ trình phù hợp với trình độ của bạn?</p>
        <button type="button" class="btn btn-hero-primary px-5 py-3 fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">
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
.teacher-filter-card {
    background: #f8fafc;
    border: 1px solid rgba(22,83,142,0.1) !important;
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
[data-theme="dark"] .teacher-filter-card {
    background: #161b27 !important;
    border-color: rgba(255,255,255,0.08) !important;
}
[data-theme="dark"] .teacher-page-card { background: #161b27; border-color: rgba(255,255,255,0.08); }
[data-theme="dark"] .teachers-page-badge { background: rgba(244,152,25,0.12); color: #F49819; }
</style>
