<?php 
$statusLabel = ['upcoming' => 'Sắp dạy', 'taught' => 'Đã dạy', 'cancelled' => 'Đã hủy'];
$statusStyle = [
    'upcoming'  => ['bg' => '#E3F2FD', 'dot' => '#1565C0', 'txt' => '#1565C0', 'icon' => 'schedule',     'gradient' => 'linear-gradient(135deg, #E3F2FD 0%, #BBDEFB 100%)'],
    'taught'    => ['bg' => '#E8F5E9', 'dot' => '#2E7D32', 'txt' => '#2E7D32', 'icon' => 'check_circle', 'gradient' => 'linear-gradient(135deg, #E8F5E9 0%, #C8E6C9 100%)'],
    'cancelled' => ['bg' => '#FFEBEE', 'dot' => '#C62828', 'txt' => '#C62828', 'icon' => 'cancel',       'gradient' => 'linear-gradient(135deg, #FFEBEE 0%, #FFCDD2 100%)'],
];

// Ảnh minh họa mặc định theo trạng thái (dùng gradient thay vì ảnh thật)
$statusIllustration = [
    'upcoming'  => ['icon' => 'auto_stories', 'bg' => 'linear-gradient(135deg, #1565C0 0%, #42A5F5 100%)'],
    'taught'    => ['icon' => 'task_alt',      'bg' => 'linear-gradient(135deg, #2E7D32 0%, #66BB6A 100%)'],
    'cancelled' => ['icon' => 'event_busy',    'bg' => 'linear-gradient(135deg, #C62828 0%, #EF5350 100%)'],
];

$lessons   ??= [];
$myClasses ??= [];
?>

<style>
    /* ===== Banner Header ===== */
    .lesson-banner { 
        background: linear-gradient(135deg, var(--primary) 0%, #6e921fff 50%, #4e6f0bff 100%);
        border-radius: 12px;
        padding: 36px 40px;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
    }
    .lesson-banner::before {
        content: '';
        position: absolute;
        top: -30%;
        right: -5%;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(155,211,44,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }
    .lesson-banner::after {
        content: '';
        position: absolute;
        bottom: -40%;
        left: 20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.06) 0%, transparent 70%);
        border-radius: 50%;
    }
    .lesson-banner h2 { color: #fff; font-size: 1.8rem; font-weight: 800; letter-spacing: -0.5px; }
    .lesson-banner p { color: rgba(255,255,255,0.7); font-size: 0.9rem; }
    .lesson-banner .btn-create {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.25);
        color: #fff;
        font-weight: 700;
        border-radius: 50px;
        padding: 10px 24px;
        transition: all 0.3s;
        text-decoration: none;
    }
    .lesson-banner .btn-create:hover {
        background: rgba(255,255,255,0.25);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    /* ===== Filter Pills ===== */
    .filter-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
    .filter-pill {
        padding: 8px 18px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.25s;
        border: 1.5px solid var(--outline-variant);
        color: var(--on-surface-variant);
        background: var(--surface-container-lowest);
    }
    .filter-pill:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-1px); }
    .filter-pill.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(26,52,100,0.25);
    }

    /* ===== Lesson Cards ===== */
    .lesson-card {
        background: var(--surface-container-lowest);
        border-radius: 10px;
        border: 1px solid rgba(195,201,176,0.2);
        overflow: hidden;
        transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .lesson-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 16px 40px rgba(26,52,100,0.1);
        border-color: rgba(26,52,100,0.15);
    }

    /* Thumbnail / Illustration area */
    .lesson-card-thumb {
        height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }
    .lesson-card-thumb .thumb-icon {
        font-size: 3.5rem;
        color: rgba(255,255,255,0.85);
        z-index: 2;
    }
    .lesson-card-thumb .order-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: rgba(0,0,0,0.3);
        backdrop-filter: blur(8px);
        color: white;
        font-weight: 800;
        font-size: 0.7rem;
        padding: 4px 12px;
        border-radius: 50px;
        z-index: 3;
    }
    .lesson-card-thumb .status-badge-float {
        position: absolute;
        top: 14px;
        right: 14px;
        z-index: 3;
    }

    /* Card body */
    .lesson-card-body {
        padding: 20px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }
    .lesson-card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--on-surface);
        margin-bottom: 8px;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .lesson-card-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.2s;
    }
    .lesson-card-title a:hover { color: var(--primary); }

    /* Meta chips */
    .meta-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; }
    .meta-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 50px;
        font-size: 0.7rem;
        font-weight: 600;
        background: var(--surface-container-low);
        color: var(--outline);
    }
    .meta-chip .material-symbols-outlined { font-size: 0.8rem; }
    .meta-chip.chip-primary { background: rgba(26,52,100,0.08); color: var(--primary); }
    .meta-chip.chip-success { background: rgba(46,125,50,0.08); color: #2E7D32; }

    /* Content preview */
    .lesson-card-preview {
        font-size: 0.8rem;
        color: var(--outline);
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 14px;
        flex: 1;
    }

    /* Action buttons row */
    .lesson-card-actions {
        display: flex;
        gap: 6px;
        padding-top: 14px;
        border-top: 1px solid var(--surface-container-high);
        margin-top: auto;
    }
    .lesson-card-actions .btn-action {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        padding: 8px 10px;
        border-radius: 6px;
        font-size: 0.75rem;
        font-weight: 600;
        border: none;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-view {
        background: var(--surface-container-low);
        color: var(--on-surface);
    }
    .btn-view:hover { background: var(--primary-container); color: var(--on-primary-container); }
    .btn-attend {
        background: var(--secondary-container);
        color: var(--on-secondary-container);
    }
    .btn-attend:hover { filter: brightness(0.95); }
    .btn-edit {
        background: var(--surface-container-high);
        color: var(--on-surface);
    }
    .btn-edit:hover { background: var(--primary-container); color: var(--on-primary-container); }
    .btn-del {
        background: #FFEBEE;
        color: #C62828;
        flex: 0 0 auto;
        padding: 8px 12px;
    }
    .btn-del:hover { background: #FFCDD2; }

    /* Status badge (floating) */
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 12px;
        border-radius: 50px;
        font-size: 0.68rem;
        font-weight: 700;
        backdrop-filter: blur(8px);
    }
    .status-badge .status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        display: inline-block;
    }

    /* Stats bar */
    .stats-bar {
        display: flex;
        gap: 16px;
        margin-bottom: 24px;
        flex-wrap: wrap;
    }
    .stat-card {
        background: var(--surface-container-lowest);
        border: 1px solid rgba(195,201,176,0.2);
        border-radius: 8px;
        padding: 16px 20px;
        flex: 1;
        min-width: 140px;
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.2s;
    }
    .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.04); }
    .stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .stat-value { font-size: 1.4rem; font-weight: 800; color: var(--on-surface); line-height: 1; }
    .stat-label { font-size: 0.7rem; font-weight: 600; color: var(--outline); text-transform: uppercase; letter-spacing: 0.03em; }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        background: var(--surface-container-lowest);
        border-radius: 12px;
        border: 2px dashed var(--outline-variant);
    }
    .empty-state-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--surface-container-low);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 20px;
    }

    @media (max-width: 768px) {
        .lesson-banner { padding: 24px 20px; border-radius: 8px; }
        .lesson-banner h2 { font-size: 1.4rem; }
        .stats-bar { gap: 10px; }
        .stat-card { padding: 12px 14px; }
    }
</style>

<!-- ===== Banner Header ===== -->
<div class="lesson-banner">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 position-relative" style="z-index:2;">
        <div>
            <h2 class="mb-1">
                <span class="material-symbols-outlined align-middle me-2" style="font-size:1.6rem;">menu_book</span>
                Bài học
                <?php if (!empty($currentClass)): ?>
                <span style="font-size:1rem;font-weight:500;opacity:0.8;">
                    — <?= e($currentClass['name']) ?>
                </span>
                <?php endif; ?>
            </h2>
            <p class="mb-0">Quản lý nội dung giảng dạy theo từng buổi học</p>
        </div>
        <a href="<?= url('teacher/lessons/create' . ($classId ? '?class_id='.$classId : '')) ?>" class="btn-create d-inline-flex align-items-center gap-2">
            <span class="material-symbols-outlined" style="font-size:1.1rem;">add_circle</span> Tạo bài học mới
        </a>
    </div>
</div>

<!-- ===== Stats Bar ===== -->
<?php
    $totalLessons  = count($lessons);
    $upcomingCount = count(array_filter($lessons, fn($l) => ($l['status'] ?? '') === 'upcoming'));
    $taughtCount   = count(array_filter($lessons, fn($l) => ($l['status'] ?? '') === 'taught'));
    $cancelledCount = count(array_filter($lessons, fn($l) => ($l['status'] ?? '') === 'cancelled'));
?>
<div class="stats-bar">
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(26,52,100,0.1);">
            <span class="material-symbols-outlined" style="color:var(--primary);font-size:1.3rem;">library_books</span>
        </div>
        <div>
            <div class="stat-value"><?= $totalLessons ?></div>
            <div class="stat-label">Tổng bài học</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(21,101,192,0.1);">
            <span class="material-symbols-outlined" style="color:#1565C0;font-size:1.3rem;">schedule</span>
        </div>
        <div>
            <div class="stat-value"><?= $upcomingCount ?></div>
            <div class="stat-label">Sắp dạy</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(46,125,50,0.1);">
            <span class="material-symbols-outlined" style="color:#2E7D32;font-size:1.3rem;">check_circle</span>
        </div>
        <div>
            <div class="stat-value"><?= $taughtCount ?></div>
            <div class="stat-label">Đã dạy</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background: rgba(198,40,40,0.1);">
            <span class="material-symbols-outlined" style="color:#C62828;font-size:1.3rem;">cancel</span>
        </div>
        <div>
            <div class="stat-value"><?= $cancelledCount ?></div>
            <div class="stat-label">Đã hủy</div>
        </div>
    </div>
</div>

<!-- ===== Filter Pills ===== -->
 <!-- Hiển thị các filter pills để lọc bài học theo lớp, có pill "Tất cả lớp" để hiển thị tất cả bài học mà không lọc theo lớp nào -->
<div class="filter-pills">
    <a href="<?= url('teacher/lessons') ?>" class="filter-pill <?= !$classId ? 'active' : '' ?>">
        <span class="material-symbols-outlined align-middle me-1" style="font-size:0.9rem;">apps</span>Tất cả lớp
    </a>
    <?php foreach ($myClasses as $cls): ?>
    <a href="<?= url('teacher/lessons?class_id=' . $cls['id']) ?>"
       class="filter-pill <?= $classId == $cls['id'] ? 'active' : '' ?>">
        <?= e($cls['name']) ?>
    </a>
    <?php endforeach; ?>
</div>

<?php if (!empty($lessons)): ?>

<!-- ===== Lesson Cards Grid ===== -->
<div class="row g-4">
    <?php foreach ($lessons as $i => $l):
        $st = $l['status'] ?? 'upcoming';
        $ss = $statusStyle[$st] ?? $statusStyle['upcoming'];
        $ill = $statusIllustration[$st] ?? $statusIllustration['upcoming'];
    ?>
    <div class="col-12 col-md-6 col-xl-4">
        <div class="lesson-card">
            <!-- Thumbnail -->
            <div class="lesson-card-thumb" style="background:<?= $ill['bg'] ?>;">
                <span class="material-symbols-outlined thumb-icon"><?= $ill['icon'] ?></span>
                <!-- Order number -->
                <span class="order-badge">Buổi <?= $l['order_num'] ?? $i+1 ?></span>
                <!-- Status badge -->
                <div class="status-badge-float">
                    <span class="status-badge" style="background:rgba(255,255,255,0.9);color:<?= $ss['txt'] ?>;">
                        <span class="status-dot" style="background:<?= $ss['dot'] ?>;"></span>
                        <?= $statusLabel[$st] ?>
                    </span>
                </div>
            </div>

            <!-- Body -->
            <div class="lesson-card-body">
                <h5 class="lesson-card-title">
                    <a href="<?= url('teacher/lessons/' . $l['id']) ?>"><?= e($l['title']) ?></a>
                </h5>

                <!-- Meta chips -->
                <div class="meta-chips">
                    <?php if (!empty($l['lesson_date'])): ?>
                    <span class="meta-chip">
                        <span class="material-symbols-outlined">calendar_today</span>
                        <?= date('d/m/Y', strtotime($l['lesson_date'])) ?>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($l['class_name'])): ?>
                    <span class="meta-chip">
                        <span class="material-symbols-outlined">school</span>
                        <?= e($l['class_name']) ?>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($l['material_count'])): ?>
                    <span class="meta-chip chip-primary">
                        <span class="material-symbols-outlined">attach_file</span>
                        <?= $l['material_count'] ?> file
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($l['attendance_count'])): ?>
                    <span class="meta-chip chip-success">
                        <span class="material-symbols-outlined">how_to_reg</span>
                        <?= $l['attendance_count'] ?> ĐD
                    </span>
                    <?php endif; ?>
                </div>

                <!-- Content preview -->
                <?php if (!empty($l['content'])): ?>
                <p class="lesson-card-preview"><?= e(strip_tags($l['content'])) ?></p>
                <?php else: ?>
                <p class="lesson-card-preview" style="font-style:italic;opacity:0.6;">Chưa có nội dung mô tả...</p>
                <?php endif; ?>

                <!-- Actions -->
                <div class="lesson-card-actions">
                    <a href="<?= url('teacher/lessons/' . $l['id']) ?>" class="btn-action btn-view" title="Xem chi tiết">
                        <span class="material-symbols-outlined" style="font-size:0.9rem;">visibility</span> Xem
                    </a>
                    <?php if ($st !== 'taught'): ?>
                    <a href="<?= url('teacher/attendance/' . $l['class_id'] . '?lesson_id=' . $l['id']) ?>"
                       class="btn-action btn-attend" title="Điểm danh">
                        <span class="material-symbols-outlined" style="font-size:0.9rem;">how_to_reg</span> Điểm danh
                    </a>
                    <?php endif; ?>
                    <a href="<?= url('teacher/lessons/edit/' . $l['id']) ?>" class="btn-action btn-edit" title="Sửa">
                        <span class="material-symbols-outlined" style="font-size:0.9rem;">edit</span>
                    </a>
                    <form action="<?= url('teacher/lessons/delete/' . $l['id']) ?>" method="POST"
                          class="d-inline form-delete-lesson" data-title="<?= e($l['title']) ?>">
                        <button type="submit" class="btn-action btn-del" title="Xóa">
                            <span class="material-symbols-outlined" style="font-size:0.9rem;">delete</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php else: ?>

<!-- ===== Empty State ===== -->
<div class="empty-state">
    <div class="empty-state-icon">
        <span class="material-symbols-outlined" style="font-size:2.5rem;color:var(--outline-variant);">menu_book</span>
    </div>
    <h5 class="fw-bold mb-2" style="color:var(--on-surface);">Chưa có bài học nào</h5>
    <p class="text-outline fw-medium mb-4" style="font-size:0.9rem;max-width:400px;margin:0 auto;">
        <?= $classId ? 'Lớp này chưa có buổi học nào được tạo. Hãy bắt đầu tạo bài học đầu tiên!' : 'Bạn chưa tạo bài học nào. Chọn lớp và bắt đầu soạn giáo án ngay!' ?>
    </p>
    <a href="<?= url('teacher/lessons/create' . ($classId ? '?class_id='.$classId : '')) ?>"
       class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
       style="background:var(--primary);border:none;box-shadow:0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined" style="font-size:1.1rem;">add_circle</span> Tạo bài học đầu tiên
    </a>
</div>

<?php endif; ?>

<script>
document.querySelectorAll('.form-delete-lesson').forEach(f => {
    f.addEventListener('submit', function(e) {
        e.preventDefault();
        if (!confirm(`Xóa bài học "${this.dataset.title}"?\nTài liệu đính kèm cũng sẽ bị xóa.`)) return;
        this.submit();
    });
});
</script>