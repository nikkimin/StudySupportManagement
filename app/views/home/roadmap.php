<?php
$roadmap = $roadmap ?? [];

if (!function_exists('roadmapBadge')) {
function roadmapBadge(string $name): array
{
    $u = mb_strtoupper($name);
    if (str_contains($u, 'BEGINNER'))   return ['linear-gradient(135deg, #F49819 0%, #F8C377 100%)', 'fa-seedling'];
    if (str_contains($u, 'PRE'))        return ['linear-gradient(135deg, #E65C00 0%, #F9D423 100%)', 'fa-leaf'];
    if (str_contains($u, 'FRESHMAN'))   return ['linear-gradient(135deg, #e052a0 0%, #f1a7c4 100%)', 'fa-book-open'];
    if (str_contains($u, 'SOPHOMORE'))  return ['linear-gradient(135deg, #6B0F1A 0%, #B91372 100%)', 'fa-pen-fancy'];
    if (str_contains($u, 'JUNIOR'))     return ['linear-gradient(135deg, #4A00E0 0%, #8E2DE2 100%)', 'fa-headphones'];
    if (str_contains($u, 'SENIOR'))     return ['linear-gradient(135deg, #0f2027 0%, #203a43 100%, #2c5364 100%)', 'fa-comments'];
    if (str_contains($u, 'EXPERT'))     return ['linear-gradient(135deg, #11998e 0%, #38ef7d 100%)', 'fa-bolt'];
    if (str_contains($u, 'MASTER'))     return ['linear-gradient(135deg, #3a7bd5 0%, #3a6073 100%)', 'fa-crown'];
    return ['linear-gradient(135deg, #16538E 0%, #1698DC 100%)', 'fa-graduation-cap'];
}
}
?>

<div class="container py-5" style="max-width:980px;">
    <div class="text-center mb-5">
        <span class="badge roadmap-badge mb-3">Góc lộ trình</span>
        <h1 class="fw-bolder text-primary-custom mb-3" style="font-size: clamp(1.7rem, 4vw, 2.4rem); letter-spacing:-1px;">
            Lộ trình học IELTS từ mất gốc đến 7.5+
        </h1>
        <p class="text-secondary fw-medium mx-auto" style="max-width:680px;">
            Mỗi học viên đi qua các cấp độ theo đúng năng lực hiện tại, đảm bảo nền tảng vững chắc
            trước khi bước sang giai đoạn tiếp theo. Dưới đây là lộ trình <?= count($roadmap) ?> khóa học của <?= e(APP_NAME) ?>.
        </p>
    </div>

    <div class="roadmap-timeline">
        <?php foreach ($roadmap as $index => $course):
            [$gradient, $icon] = roadmapBadge($course['name']);
            $entry = $course['entry_score'] ?: 'Mất gốc';
            $target = $course['target_score'] ?: '—';
        ?>
        <div class="roadmap-step">
            <div class="roadmap-step-marker" style="background: <?= $gradient ?>;">
                <i class="fas <?= $icon ?>"></i>
            </div>
            <div class="roadmap-step-card">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div>
                        <span class="text-muted small fw-semibold">Giai đoạn <?= $index + 1 ?></span>
                        <h5 class="fw-bold mb-0 text-uppercase"><?= e($course['name']) ?></h5>
                    </div>
                    <span class="roadmap-score-badge">
                        <?= e($entry) ?> &rarr; <?= e($target) ?> band
                    </span>
                </div>
                <p class="text-secondary small mb-3">
                    <?= e(truncate(strip_tags($course['description'] ?? ''), 160)) ?>
                </p>
                <div class="d-flex flex-wrap gap-3 mb-3">
                    <span class="roadmap-meta"><i class="fas fa-clock me-1"></i><?= (int)$course['duration'] ?> buổi</span>
                    <span class="roadmap-meta"><i class="fas fa-sack-dollar me-1"></i><?= formatCurrency((float)$course['price']) ?></span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= url('courses/' . $course['id']) ?>" class="btn btn-outline-primary-custom btn-sm fw-bold px-3">
                        Xem chi tiết khóa học
                    </a>
                    <a href="<?= url('course-registration?course_id=' . $course['id']) ?>" class="btn btn-primary-custom btn-sm fw-bold px-3">
                        Đăng ký khóa này
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

        <?php if (empty($roadmap)): ?>
            <div class="text-center text-secondary py-5">
                <i class="fas fa-route fa-2x mb-3 d-block"></i>
                Hiện chưa có khóa học nào được mở. Vui lòng quay lại sau.
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center mt-5">
        <p class="text-secondary mb-3">Chưa chắc mình đang ở giai đoạn nào? Để lại thông tin, đội ngũ tư vấn sẽ kiểm tra trình độ miễn phí.</p>
        <button type="button" class="btn btn-primary-custom lumina-gradient text-white btn-custom px-5 py-3 fw-bold border-0" data-bs-toggle="modal" data-bs-target="#registerModal">
            <i class="fas fa-pen-to-square me-2"></i>Đăng ký kiểm tra trình độ
        </button>
    </div>
</div>

<style>
.roadmap-badge {
    background: rgba(22,83,142,0.08);
    color: #16538E;
    font-weight: 700;
    font-size: 0.8rem;
    padding: 8px 18px;
    border-radius: 50px;
}
.roadmap-timeline {
    position: relative;
    padding-left: 48px;
}
.roadmap-timeline::before {
    content: '';
    position: absolute;
    left: 23px;
    top: 12px;
    bottom: 12px;
    width: 3px;
    background: linear-gradient(180deg, #F49819 0%, #16538E 100%);
    border-radius: 4px;
}
.roadmap-step {
    position: relative;
    margin-bottom: 28px;
}
.roadmap-step-marker {
    position: absolute;
    left: -48px;
    top: 0;
    width: 46px;
    height: 46px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 1.1rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 1;
}
.roadmap-step-card {
    background: #fff;
    border: 1px solid rgba(0,0,0,0.05);
    border-radius: 16px;
    padding: 22px 24px;
    box-shadow: 0 4px 16px rgba(22,83,142,0.06);
    transition: all 0.25s ease;
}
.roadmap-step-card:hover {
    box-shadow: 0 10px 22px rgba(22,83,142,0.12);
    transform: translateY(-2px);
}
.roadmap-score-badge {
    background: rgba(244,152,25,0.12);
    color: #F49819;
    font-weight: 700;
    font-size: 0.8rem;
    padding: 6px 14px;
    border-radius: 50px;
    white-space: nowrap;
}
.roadmap-meta {
    font-size: 0.82rem;
    color: #16538E;
    font-weight: 600;
    background: rgba(22,83,142,0.06);
    padding: 4px 12px;
    border-radius: 50px;
}
.btn-outline-primary-custom {
    border: 2px solid #16538E;
    color: #16538E;
    border-radius: 50px;
    background: transparent;
    transition: all 0.25s ease;
}
.btn-outline-primary-custom:hover { background: #16538E; color: #fff; }

[data-theme="dark"] .roadmap-step-card { background: #161b27; border-color: rgba(255,255,255,0.08); }
[data-theme="dark"] .roadmap-badge { background: rgba(244,152,25,0.12); color: #F49819; }
[data-theme="dark"] .roadmap-meta { background: rgba(244,152,25,0.1); color: #F49819; }
[data-theme="dark"] .btn-outline-primary-custom { border-color: #F49819; color: #F49819; }
[data-theme="dark"] .btn-outline-primary-custom:hover { background: #F49819; color: #fff; }
</style>
