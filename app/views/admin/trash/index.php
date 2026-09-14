<?php
/**
 * Admin Trash View
 * @var array $users
 * @var array $courses
 * @var array $classes
 * @var string $activeTab
 * @var int $totalTrash
 */
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= url('admin') ?>" class="text-decoration-none">Bảng điều khiển</a></li>
                <li class="breadcrumb-item active" aria-current="page">Thùng rác hệ thống</li>
            </ol>
        </nav>
        <h4 class="fw-bold mb-0 text-dark d-flex align-items-center gap-2">
            <span class="material-symbols-outlined text-danger fs-3">auto_delete</span>
            Thùng Rác & Khôi Phục Dữ Liệu
            <?php if ($totalTrash > 0): ?>
                <span class="badge bg-danger rounded-pill fs-6"><?= $totalTrash ?> mục</span>
            <?php endif; ?>
        </h4>
    </div>
    <div class="d-flex align-items-center gap-2">
        <a href="<?= url('admin/users') ?>" class="btn btn-outline-secondary rounded-pill px-3 py-2 fw-semibold text-sm">
            <span class="material-symbols-outlined align-middle fs-6 me-1">people</span> Quản lý người dùng
        </a>
    </div>
</div>

<!-- Nav Tabs -->
<ul class="nav nav-pills mb-4 gap-2 border-bottom pb-3" id="trashTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <a href="<?= url('admin/trash?tab=users') ?>" class="nav-link rounded-pill px-4 py-2 fw-bold d-flex align-items-center gap-2 <?= $activeTab === 'users' ? 'active bg-primary text-white shadow-sm' : 'bg-light text-secondary border' ?>">
            <span class="material-symbols-outlined fs-5">person</span>
            Người dùng
            <span class="badge <?= $activeTab === 'users' ? 'bg-white text-primary' : 'bg-secondary' ?> rounded-pill ms-1"><?= count($users) ?></span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="<?= url('admin/trash?tab=courses') ?>" class="nav-link rounded-pill px-4 py-2 fw-bold d-flex align-items-center gap-2 <?= $activeTab === 'courses' ? 'active bg-primary text-white shadow-sm' : 'bg-light text-secondary border' ?>">
            <span class="material-symbols-outlined fs-5">menu_book</span>
            Khóa học
            <span class="badge <?= $activeTab === 'courses' ? 'bg-white text-primary' : 'bg-secondary' ?> rounded-pill ms-1"><?= count($courses) ?></span>
        </a>
    </li>
    <li class="nav-item" role="presentation">
        <a href="<?= url('admin/trash?tab=classes') ?>" class="nav-link rounded-pill px-4 py-2 fw-bold d-flex align-items-center gap-2 <?= $activeTab === 'classes' ? 'active bg-primary text-white shadow-sm' : 'bg-light text-secondary border' ?>">
            <span class="material-symbols-outlined fs-5">school</span>
            Lớp học
            <span class="badge <?= $activeTab === 'classes' ? 'bg-white text-primary' : 'bg-secondary' ?> rounded-pill ms-1"><?= count($classes) ?></span>
        </a>
    </li>
</ul>

<!-- TAB CONTENT -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="card-body p-0">
        
        <?php if ($activeTab === 'users'): ?>
            <?php if (empty($users)): ?>
                <div class="text-center py-5 text-muted">
                    <span class="material-symbols-outlined text-success" style="font-size: 54px;">check_circle</span>
                    <h6 class="fw-bold mt-2 text-dark">Thùng rác người dùng đang trống</h6>
                    <p class="small text-secondary mb-0">Không có tài khoản người dùng nào bị chuyển vào thùng rác.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small text-uppercase fw-bold">
                            <tr>
                                <th class="ps-4" style="width: 70px;">ID</th>
                                <th>Họ và tên</th>
                                <th>Email / SĐT</th>
                                <th>Vai trò</th>
                                <th>Thời điểm xóa</th>
                                <th class="text-end pe-4" style="width: 220px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">#<?= $u['id'] ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-light border d-flex align-items-center justify-content-center text-primary fw-bold" style="width: 36px; height: 36px;">
                                                <?= mb_strtoupper(mb_substr($u['full_name'], 0, 1)) ?>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark"><?= e($u['full_name']) ?></div>
                                                <div class="small text-muted"><?= e($u['role']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div><i class="fa-regular fa-envelope me-1 text-muted"></i><?= e($u['email']) ?></div>
                                        <?php if (!empty($u['phone'])): ?>
                                            <div class="small text-muted"><i class="fa-solid fa-phone me-1"></i><?= e($u['phone']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $roleBadges = [
                                            'admin'   => 'bg-danger-subtle text-danger border-danger-subtle',
                                            'manager' => 'bg-warning-subtle text-dark border-warning-subtle',
                                            'teacher' => 'bg-primary-subtle text-primary border-primary-subtle',
                                            'student' => 'bg-success-subtle text-success border-success-subtle',
                                        ];
                                        $badgeClass = $roleBadges[$u['role']] ?? 'bg-light text-dark';
                                        ?>
                                        <span class="badge border rounded-pill px-2.5 py-1 <?= $badgeClass ?>"><?= e(strtoupper($u['role'])) ?></span>
                                    </td>
                                    <td>
                                        <div class="text-secondary small">
                                            <i class="fa-regular fa-clock me-1"></i>
                                            <?= !empty($u['deleted_at']) ? date('d/m/Y H:i', strtotime($u['deleted_at'])) : '—' ?>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <!-- Restore Form -->
                                            <form method="POST" action="<?= url('admin/trash/restore/users/' . $u['id']) ?>" class="d-inline">
                                                <?= csrfField() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1">
                                                    <span class="material-symbols-outlined fs-6">restore_from_trash</span> Khôi phục
                                                </button>
                                            </form>

                                            <!-- Force Delete Form -->
                                            <form method="POST" action="<?= url('admin/trash/purge/users/' . $u['id']) ?>" class="d-inline" onsubmit="return confirmPurge(event, 'tài khoản <?= e(addslashes($u['full_name'])) ?>');">
                                                <?= csrfField() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 fw-bold" title="Xóa vĩnh viễn">
                                                    <span class="material-symbols-outlined fs-6">delete_forever</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        <?php elseif ($activeTab === 'courses'): ?>
            <?php if (empty($courses)): ?>
                <div class="text-center py-5 text-muted">
                    <span class="material-symbols-outlined text-success" style="font-size: 54px;">check_circle</span>
                    <h6 class="fw-bold mt-2 text-dark">Thùng rác khóa học đang trống</h6>
                    <p class="small text-secondary mb-0">Không có khóa học nào trong thùng rác.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small text-uppercase fw-bold">
                            <tr>
                                <th class="ps-4" style="width: 70px;">ID</th>
                                <th>Tên khóa học</th>
                                <th>Học phí</th>
                                <th>Thời lượng</th>
                                <th>Thời điểm xóa</th>
                                <th class="text-end pe-4" style="width: 220px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $c): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">#<?= $c['id'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= e($c['name']) ?></div>
                                        <?php if (!empty($c['entry_score']) || !empty($c['target_score'])): ?>
                                            <div class="small text-muted">Mục tiêu: <?= e($c['entry_score']) ?> - <?= e($c['target_score']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold text-primary">
                                        <?= number_format((float)$c['price'], 0, ',', '.') ?> đ
                                    </td>
                                    <td><?= (int)($c['duration'] ?? 0) ?> buổi</td>
                                    <td>
                                        <div class="text-secondary small">
                                            <i class="fa-regular fa-clock me-1"></i>
                                            <?= !empty($c['deleted_at']) ? date('d/m/Y H:i', strtotime($c['deleted_at'])) : '—' ?>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <form method="POST" action="<?= url('admin/trash/restore/courses/' . $c['id']) ?>" class="d-inline">
                                                <?= csrfField() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1">
                                                    <span class="material-symbols-outlined fs-6">restore_from_trash</span> Khôi phục
                                                </button>
                                            </form>

                                            <form method="POST" action="<?= url('admin/trash/purge/courses/' . $c['id']) ?>" class="d-inline" onsubmit="return confirmPurge(event, 'khóa học <?= e(addslashes($c['name'])) ?>');">
                                                <?= csrfField() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 fw-bold" title="Xóa vĩnh viễn">
                                                    <span class="material-symbols-outlined fs-6">delete_forever</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        <?php elseif ($activeTab === 'classes'): ?>
            <?php if (empty($classes)): ?>
                <div class="text-center py-5 text-muted">
                    <span class="material-symbols-outlined text-success" style="font-size: 54px;">check_circle</span>
                    <h6 class="fw-bold mt-2 text-dark">Thùng rác lớp học đang trống</h6>
                    <p class="small text-secondary mb-0">Không có lớp học nào trong thùng rác.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-secondary small text-uppercase fw-bold">
                            <tr>
                                <th class="ps-4" style="width: 70px;">ID</th>
                                <th>Tên lớp học</th>
                                <th>Khóa học</th>
                                <th>Giảng viên</th>
                                <th>Thời điểm xóa</th>
                                <th class="text-end pe-4" style="width: 220px;">Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($classes as $cl): ?>
                                <tr>
                                    <td class="ps-4 fw-bold text-secondary">#<?= $cl['id'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= e($cl['name']) ?></div>
                                        <div class="small text-muted"><?= e($cl['schedule'] ?? 'Chưa có lịch') ?></div>
                                    </td>
                                    <td><?= e($cl['course_name'] ?? '—') ?></td>
                                    <td><?= e($cl['teacher_name'] ?? 'Chưa gán GV') ?></td>
                                    <td>
                                        <div class="text-secondary small">
                                            <i class="fa-regular fa-clock me-1"></i>
                                            <?= !empty($cl['deleted_at']) ? date('d/m/Y H:i', strtotime($cl['deleted_at'])) : '—' ?>
                                        </div>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <form method="POST" action="<?= url('admin/trash/restore/classes/' . $cl['id']) ?>" class="d-inline">
                                                <?= csrfField() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1">
                                                    <span class="material-symbols-outlined fs-6">restore_from_trash</span> Khôi phục
                                                </button>
                                            </form>

                                            <form method="POST" action="<?= url('admin/trash/purge/classes/' . $cl['id']) ?>" class="d-inline" onsubmit="return confirmPurge(event, 'lớp học <?= e(addslashes($cl['name'])) ?>');">
                                                <?= csrfField() ?>
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 fw-bold" title="Xóa vĩnh viễn">
                                                    <span class="material-symbols-outlined fs-6">delete_forever</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>
</div>

<script>
function confirmPurge(e, itemName) {
    if (!confirm('CẢNH BÁO QUAN TRỌNG!\n\nBạn đang thực hiện xóa vĩnh viễn ' + itemName + ' khỏi cơ sở dữ liệu.\nHành động này không thể hoàn tác. Bạn có chắc chắn muốn xóa vĩnh viễn?')) {
        e.preventDefault();
        return false;
    }
    return true;
}
</script>
