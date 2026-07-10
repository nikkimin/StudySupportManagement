<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size: 2.5rem; letter-spacing: -1px;">Quản lý Người dùng</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size: 1.1rem;">Hệ thống quản lý tài khoản thành viên trong nền tảng Luminous Scholar.</p>
    </div>
    <a href="<?= url('admin/users/create') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2" style="background-color: var(--primary); box-shadow: 0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined fs-5">person_add</span> Thêm Người Dùng
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
<?php
$statItems = [
    ['Tổng người dùng', $stats['total']??0,         'group',        'var(--primary-container)',   'var(--on-primary-container)',   'Hệ thống', null],
    ['Học viên',        $stats['student_count']??0, 'school',       'var(--secondary-container)', 'var(--on-secondary-container)', null, ($stats['total']??0)>0 ? round((($stats['student_count']??0)/($stats['total']??1))*100).'%' : '0%'],
    ['Giáo viên',       $stats['teacher_count']??0, 'history_edu',  'var(--tertiary-container)',  'var(--on-tertiary-container)',  null, null],
    ['Quản trị',        $stats['admin_count']??0,   'shield_person','var(--surface-container-high)','var(--outline)',              null, null],
];
foreach ($statItems as [$lbl,$val,$icon,$bg,$clr,$note,$pct]):
?>
<div class="col-6 col-xl-3">
    <div class="card-custom h-100 d-flex flex-column justify-content-between border-0"
         style="transition:transform .2s,box-shadow .2s;"
         onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 8px 24px rgba(26,52,100,0.12)'"
         onmouseout="this.style.transform='';this.style.boxShadow=''">
        <div class="d-flex justify-content-between align-items-start mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center"
                 style="width:48px;height:48px;background:<?= $bg ?>;color:<?= $clr ?>;">
                <span class="material-symbols-outlined"><?= $icon ?></span>
            </div>
            <?php if ($note): ?>
            <span class="badge rounded-pill fw-bold" style="background:var(--surface-container-high);color:var(--outline);font-size:0.65rem;padding:4px 10px;"><?= $note ?></span>
            <?php elseif ($pct): ?>
            <span class="fw-bold" style="color:var(--secondary);font-size:0.82rem;"><?= $pct ?></span>
            <?php endif; ?>
        </div>
        <div>
            <div class="fw-black mb-1" style="font-size:2.2rem;line-height:1;color:var(--on-surface);"><?= $val ?></div>
            <div class="fw-bold text-uppercase" style="font-size:0.7rem;letter-spacing:0.08em;color:var(--outline);"><?= $lbl ?></div>
        </div>
    </div>
</div>
<?php endforeach; ?>
</div>

<div class="card-custom p-0 overflow-hidden border-0">

    <!-- Filter -->
    <form method="GET" action="<?= url('admin/users') ?>" class="px-4 py-3 border-bottom m-0" style="background-color: rgba(242,245,227,0.3);">
        <input type="hidden" name="role" id="roleHidden" value="<?= e($role ?? '') ?>">
        <input type="hidden" name="sort" id="sortHidden" value="<?= e($sort ?? 'id_desc') ?>">

        <div class="row g-3 align-items-center">
            <!-- Search -->
            <div class="col-12 col-md-4 col-lg-3">
                <div class="input-group shadow-sm rounded-pill overflow-hidden" style="border: 1px solid var(--outline-variant); background: white;">
                    <span class="input-group-text bg-white border-0" style="padding-left: 20px;"><i class="fas fa-magnifying-glass text-outline"></i></span>
                    <input type="text" name="search" class="form-control border-0 fw-medium shadow-none px-2"
                           placeholder="Tìm kiếm tên, email..." value="<?= e($search ?? '') ?>" style="background: transparent;">
                    <button type="submit" class="d-none"></button>
                </div>
            </div>

            <!-- Role filter -->
            <div class="col-12 col-md-4 col-lg-5">
                <div class="d-flex gap-2 flex-wrap">
                    <?php
                    $roleFilters = ['' => 'Tất cả', 'admin' => 'Leadership', 'teacher' => 'Teacher', 'student' => 'Student'];
                    foreach ($roleFilters as $val => $label):
                        $active = ($role ?? '') === $val;
                    ?>
                    <button type="button"
                            onclick="document.getElementById('roleHidden').value='<?= $val ?>'; this.form.submit();"
                            class="badge rounded-pill border-0 px-3 py-2 fw-bold text-uppercase <?= $active ? 'bg-primary-custom text-white shadow-sm' : 'bg-white text-on-surface-variant border' ?>"
                            style="letter-spacing: 1px; <?= !$active ? 'border-color: rgba(195,201,176,0.4)!important;' : '' ?>">
                        <?= $label ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sort -->
            <div class="col-12 col-md-4 col-lg-4 d-flex justify-content-md-end">
                <div class="dropdown">
                    <button class="btn dropdown-toggle rounded-pill fw-bold d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="dropdown"
                            style="background-color: rgba(155,211,44,0.15); color: var(--primary); border: 1px solid rgba(26,52,100,0.15); padding: 8px 20px;">
                        <span class="material-symbols-outlined fs-6">sort</span>
                        <?php
                        $sortMap = ['id_desc' => 'Mới nhất', 'id_asc' => 'Cũ nhất', 'name_asc' => 'Tên A–Z', 'name_desc' => 'Tên Z–A'];
                        echo $sortMap[$sort ?? 'id_desc'] ?? 'Mới nhất';
                        ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2 p-2" style="min-width: 180px;">
                        <?php foreach ($sortMap as $val => $label): ?>
                        <li>
                            <a class="dropdown-item rounded-3 fw-medium py-2 px-3 mb-1 <?= ($sort ?? 'id_desc') === $val ? 'active-dropdown' : '' ?>"
                               href="#"
                               onclick="document.getElementById('sortHidden').value='<?= $val ?>'; this.closest('form').submit(); return false;">
                               <?= $label ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead style="background-color: rgba(242,245,227,0.5);">
                <tr>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:rgba(195,201,176,0.3);">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:rgba(195,201,176,0.3);">Họ tên & Email</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:rgba(195,201,176,0.3);">Vai trò</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:rgba(195,201,176,0.3);">Trạng thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-color:rgba(195,201,176,0.3);">Đăng nhập lần cuối</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem; letter-spacing:1px; border-color:rgba(195,201,176,0.3);">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $u): ?>
                    <tr style="border-color:rgba(195,201,176,0.2);" class="hover-bg-surface-low">

                        <!-- ID -->
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #LS-<?= str_pad($u['id'], 4, '0', STR_PAD_LEFT) ?>
                        </td>

                        <!-- Họ tên & Email -->
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                <?= renderAvatar($u['avatar'] ?? null, $u['full_name'], 44, '0.85rem', '', $u['role'] ?? 'student') ?>
                                <div>
                                    <p class="mb-0 fw-bolder text-on-surface" style="font-size:0.95rem;"><?= e($u['full_name']) ?></p>
                                    <p class="mb-0 text-outline fw-medium" style="font-size:0.8rem;"><?= e($u['email']) ?></p>
                                    <?php if (!empty($u['phone'])): ?>
                                    <p class="mb-0 text-outline fw-medium" style="font-size:0.75rem; opacity:0.7;">
                                        <i class="fas fa-phone-volume fa-xs me-1"></i><?= e($u['phone']) ?>
                                    </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>

                        <!-- Vai trò -->
                        <td class="px-4 py-3">
                            <?php
                            $roleStyle = match($u['role']) {
                                'admin'   => 'background:#baedab; color:#24501e; border-color:rgba(36,80,30,0.2)',
                                'teacher' => 'background:var(--primary-container); color:var(--on-primary-container); border-color:rgba(60,88,0,0.2)',
                                default   => 'background:var(--surface-container-high); color:var(--on-surface-variant); border-color:rgba(115,122,100,0.2)',
                            };
                            $roleLabel = match($u['role']) {
                                'admin'   => 'Leadership',
                                'teacher' => 'Teacher',
                                default   => 'Student',
                            };
                            ?>
                            <span class="badge rounded-pill fw-bolder text-uppercase border"
                                  style="<?= $roleStyle ?>; font-size:0.65rem; padding:5px 12px; letter-spacing:0.5px;">
                                <?= $roleLabel ?>
                            </span>
                        </td>

                        <!-- Trạng thái -->
                        <td class="px-4 py-3">
                            <?php if (($u['status'] ?? 'active') === 'active'): ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:var(--primary);"></div>
                                <span class="fw-bold text-on-surface" style="font-size:0.85rem;">Hoạt động</span>
                            </div>
                            <?php else: ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:var(--outline);"></div>
                                <span class="fw-bold text-outline" style="font-size:0.85rem;">Vô hiệu</span>
                            </div>
                            <?php endif; ?>
                        </td>

                        <!-- Đăng nhập lần cuối -->
                        <td class="px-4 py-3">
                            <?php if (!empty($u['last_login_at'])): ?>
                                <?php
                                $ts   = strtotime($u['last_login_at']);
                                $diff = time() - $ts;
                                if ($diff < 60)          $ago = 'Vừa xong';
                                elseif ($diff < 3600)    $ago = floor($diff/60) . ' phút trước';
                                elseif ($diff < 86400)   $ago = floor($diff/3600) . ' giờ trước';
                                elseif ($diff < 604800)  $ago = floor($diff/86400) . ' ngày trước';
                                else                     $ago = date('d/m/Y', $ts);
                                ?>
                                <span class="fw-medium" style="font-size:0.82rem; color:var(--on-surface);"
                                      title="<?= date('H:i:s d/m/Y', $ts) ?>">
                                    <span class="material-symbols-outlined align-middle" style="font-size:0.9rem; color:var(--primary);">schedule</span>
                                    <?= $ago ?>
                                </span>
                            <?php else: ?>
                                <span class="text-outline" style="font-size:0.82rem;">
                                    <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">remove</span>
                                    Chưa đăng nhập
                                </span>
                            <?php endif; ?>
                        </td>

                        <!-- Thao tác -->
                        <td class="px-4 py-3 text-end">
                            <a href="<?= url('admin/users/edit/' . $u['id']) ?>"
                               class="btn btn-link text-primary-custom p-2 rounded-circle hover-bg-surface text-decoration-none"
                               title="Chỉnh sửa">
                                <span class="material-symbols-outlined fs-5">edit</span>
                            </a>
                            <?php if ((int)$u['id'] !== (int)($currentUser['id'] ?? 0)): ?>
                            <form action="<?= url('admin/users/delete/' . $u['id']) ?>" method="POST"
                                  class="d-inline form-delete-user" data-role="<?= $u['role'] ?>" data-name="<?= e($u['full_name']) ?>">
                                <button type="submit" class="btn btn-link text-danger p-2 rounded-circle hover-bg-surface text-decoration-none" title="Xóa">
                                    <span class="material-symbols-outlined fs-5">delete</span>
                                </button>
                            </form>
                            <?php endif; ?>
                        </td>

                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <span class="material-symbols-outlined fs-1 text-outline-variant mb-3">sentiment_dissatisfied</span>
                            <p class="mb-0 fw-medium text-outline">Không tìm thấy người dùng nào.</p>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: tổng số + phân trang thật -->
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center" style="border-color:rgba(195,201,176,0.3)!important;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($users ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> người dùng
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/users?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>

                <!-- Pages -->
                <?php for ($p = 1; $p <= ($totalPages ?? 1); $p++): ?>
                <li class="page-item <?= $p === ($page ?? 1) ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === ($page ?? 1) ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/users?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                </li>
                <?php endfor; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/users?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

</div>

<style>
.hover-bg-surface-low { transition: background-color 0.2s; }
.hover-bg-surface-low:hover { background-color: rgba(242,245,227,0.8) !important; }
.hover-bg-surface:hover { background-color: rgba(231,234,216,0.5); }
.dropdown-item.active-dropdown {
    background-color: var(--primary-container);
    color: var(--on-primary-container) !important;
    font-weight: 700 !important;
}
.dropdown-item:hover:not(.active-dropdown) {
    background-color: var(--surface-container-high);
    color: var(--primary);
}
</style>

<script>
document.querySelectorAll('.form-delete-user').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const role = this.dataset.role;
        const name = this.dataset.name;

        if (role === '<?= ROLE_ADMIN ?>') {
            const pwd = prompt(`Tài khoản "${name}" có quyền Quản trị viên.\nNhập mật khẩu CỦA BẠN để xác nhận xóa:`);
            if (!pwd) return;
            if (!pwd.trim()) { alert('Vui lòng nhập mật khẩu.'); return; }
            const inp = document.createElement('input');
            inp.type = 'hidden'; inp.name = 'admin_password'; inp.value = pwd;
            this.appendChild(inp);
        } else {
            if (!confirm(`Xóa tài khoản "${name}"?\nHành động này không thể hoàn tác.`)) return;
        }
        this.submit();
    });
});
</script>
