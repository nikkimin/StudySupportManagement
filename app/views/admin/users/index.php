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
    <form method="GET" action="<?= url('admin/users') ?>" class="px-4 py-3 border-bottom m-0 bg-surface-container-low" id="filterForm">
        <div class="d-flex flex-column flex-md-row gap-3 justify-content-between align-items-md-center">
            <div class="d-flex flex-column flex-md-row gap-2 flex-grow-1" style="max-width: 600px;">
                <!-- Search -->
                <div class="position-relative flex-grow-1">
                    <span class="material-symbols-outlined position-absolute top-50 translate-middle-y ms-3"
                          style="color:var(--outline);font-size:1.1rem;pointer-events:none;">search</span>
                    <input type="text" name="search" class="form-control rounded-pill border-0 fw-medium w-100"
                           placeholder="Tìm kiếm tên, email..." value="<?= e($search ?? '') ?>" 
                           style="background:white;padding:10px 16px 10px 44px;font-size:0.875rem;box-shadow:0 1px 4px rgba(0,0,0,0.06);">
                </div>

                <!-- Filter Toggle Button -->
                <?php 
                    $hasFilters = (!empty($role) || !empty($status) || !empty($loginTime));
                ?>
                <button class="btn rounded-pill fw-bold px-3 py-2 d-flex align-items-center gap-1 flex-shrink-0"
                        type="button" data-bs-toggle="collapse" data-bs-target="#filterCollapse" aria-expanded="<?= $hasFilters ? 'true' : 'false' ?>"
                        style="background:white;color:var(--primary);border:1.5px solid var(--outline-variant);font-size:0.85rem;">
                    <span class="material-symbols-outlined" style="font-size:1rem;">filter_list</span>
                    Lọc
                    <?php 
                        $filterCount = count((array)($role ?? [])) + count((array)($status ?? [])) + (!empty($loginTime) ? 1 : 0);
                        if ($filterCount > 0) echo "<span class='badge bg-primary rounded-circle ms-1'>{$filterCount}</span>";
                    ?>
                </button>
            </div>

            <!-- Sort -->
            <div class="d-flex align-items-center flex-shrink-0">
                <input type="hidden" name="sort" id="sortHidden" value="<?= e($sort ?? 'id_desc') ?>">
                <div class="dropdown">
                    <button class="btn dropdown-toggle rounded-pill fw-bold d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="dropdown"
                            style="background-color: var(--surface-container); color: var(--primary); border: 1px solid var(--outline-variant); padding: 8px 20px;">
                        <span class="material-symbols-outlined fs-6">sort</span>
                        <?php
                        $sortMap = ['id_desc' => 'Mới nhất', 'id_asc' => 'Cũ nhất', 'name_asc' => 'Tên A–Z', 'name_desc' => 'Tên Z–A'];
                        echo $sortMap[$sort ?? 'id_desc'] ?? 'Mới nhất';
                        ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2 p-2" style="min-width:180px;">
                        <?php foreach($sortMap as $k => $v): ?>
                            <li><a class="dropdown-item rounded-3 mb-1 <?= ($sort ?? 'id_desc')===$k?'active-dropdown':'' ?>" href="javascript:void(0)" onclick="document.getElementById('sortHidden').value='<?= $k ?>'; document.getElementById('filterForm').submit();"><?= $v ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Filter Collapse Panel -->
        <div class="collapse <?= $hasFilters ? 'show' : '' ?> mt-3" id="filterCollapse">
            <div class="card card-body border-0 shadow-sm rounded-4" style="background:var(--surface-container-lowest);">
                <div class="row g-4">
                    <div class="col-12 col-md-4">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Vai trò</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả vai trò">
                                    <?php 
                                    $selected = (array)($role ?? []);
                                    $labels = ['admin' => 'Leadership', 'teacher' => 'Teacher', 'student' => 'Student'];
                                    $selectedNames = [];
                                    foreach ($selected as $s) {
                                        if (isset($labels[$s])) $selectedNames[] = $labels[$s];
                                    }
                                    if (empty($selectedNames)) {
                                        echo '<span class="text-muted">Tất cả vai trò</span>';
                                    } elseif (count($selectedNames) === 1) {
                                        echo e($selectedNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php
                                    $roleFilters = ['admin' => 'Leadership', 'teacher' => 'Teacher', 'student' => 'Student'];
                                    foreach ($roleFilters as $val => $label):
                                        $isChecked = in_array($val, (array)($role ?? []));
                                    ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="role[]" value="<?= $val ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= $label ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Trạng thái</h6>
                        <div class="dropdown">
                            <button class="btn bg-white border rounded-3 px-3 py-2 text-start w-100 d-flex justify-content-between align-items-center shadow-sm"
                                    type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false"
                                    style="font-size:0.85rem; border-color:var(--outline-variant) !important; min-height:38px;">
                                <span class="text-truncate filter-dropdown-text" data-default="Tất cả trạng thái">
                                    <?php 
                                    $selected = (array)($status ?? []);
                                    $labels = ['active' => 'Đang hoạt động', 'inactive' => 'Ngừng hoạt động'];
                                    $selectedNames = [];
                                    foreach ($selected as $s) {
                                        if (isset($labels[$s])) $selectedNames[] = $labels[$s];
                                    }
                                    if (empty($selectedNames)) {
                                        echo '<span class="text-muted">Tất cả trạng thái</span>';
                                    } elseif (count($selectedNames) === 1) {
                                        echo e($selectedNames[0]);
                                    } else {
                                        echo 'Đã chọn (' . count($selectedNames) . ')';
                                    }
                                    ?>
                                </span>
                                <span class="material-symbols-outlined ms-2 flex-shrink-0" style="font-size:1.1rem; color:var(--outline);">expand_more</span>
                            </button>
                            <div class="dropdown-menu p-3 shadow-lg rounded-4 border-0 w-100" style="max-height: 260px; overflow-y: auto; z-index: 1050; background: var(--surface-container-lowest);" onclick="event.stopPropagation();">
                                <div class="d-flex flex-column gap-2">
                                    <?php
                                    $statusFilters = ['active' => 'Đang hoạt động', 'inactive' => 'Ngừng hoạt động'];
                                    foreach ($statusFilters as $val => $label):
                                        $isChecked = in_array($val, (array)($status ?? []));
                                    ?>
                                    <label class="d-flex align-items-center gap-2 m-0 px-2 py-1 rounded hover-bg-surface text-on-surface" style="cursor:pointer;font-size:0.85rem;">
                                        <input type="checkbox" name="status[]" value="<?= $val ?>" <?= $isChecked ? 'checked' : '' ?> class="form-check-input mt-0 filter-checkbox-item" style="cursor:pointer;">
                                        <span><?= $label ?></span>
                                    </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <h6 class="fw-bold mb-2" style="font-size:0.85rem;color:var(--outline);">Đăng nhập lần cuối (trong vòng)</h6>
                        <div class="d-flex gap-2">
                            <input type="number" name="login_time" class="form-control rounded-3 px-3" min="1" step="1" value="<?= $loginTime > 0 ? e($loginTime) : '' ?>" placeholder="VD: 5" style="font-size:0.85rem; max-width: 120px;">
                            <select name="login_unit" class="form-select rounded-3 px-3" style="font-size:0.85rem;">
                                <option value="DAY" <?= ($loginUnit ?? 'DAY') === 'DAY' ? 'selected' : '' ?>>Ngày</option>
                                <option value="HOUR" <?= ($loginUnit ?? 'DAY') === 'HOUR' ? 'selected' : '' ?>>Giờ</option>
                                <option value="MINUTE" <?= ($loginUnit ?? 'DAY') === 'MINUTE' ? 'selected' : '' ?>>Phút</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <?php if ($search || $hasFilters): ?>
                        <a href="<?= url('admin/users') ?>" class="btn btn-outline-danger rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Xóa lọc</a>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary rounded-pill fw-bold px-4 py-2" style="font-size:0.85rem;">Áp dụng</button>
                </div>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-surface-container">
                <tr>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Họ tên & Email</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Vai trò</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Trạng thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom" style="font-size:0.75rem; letter-spacing:1px;">Đăng nhập lần cuối</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder border-bottom text-end" style="font-size:0.75rem; letter-spacing:1px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($users)): ?>
                    <?php foreach ($users as $u): ?>
                    <tr class="hover-bg-surface-low border-bottom">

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
                                'admin'   => 'background:var(--secondary-container); color:var(--on-secondary-container); border-color:var(--outline-variant)',
                                'teacher' => 'background:var(--primary-container); color:var(--on-primary-container); border-color:var(--outline-variant)',
                                default   => 'background:var(--surface-container-high); color:var(--on-surface-variant); border-color:var(--outline-variant)',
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
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center">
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
.hover-bg-surface-low:hover { background-color: var(--surface-container) !important; }
.hover-bg-surface:hover { background-color: var(--surface-container-high); }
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
