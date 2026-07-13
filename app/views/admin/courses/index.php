<?php
// Helpers hiển thị
$levelLabel = ['beginner' => 'Sơ cấp', 'intermediate' => 'Trung cấp', 'advanced' => 'Nâng cao'];
$levelColor = [
    'beginner'     => 'background:var(--secondary-container);color:var(--on-secondary-container);border-color:var(--secondary)',
    'intermediate' => 'background:var(--primary-container);color:var(--on-primary-container);border-color:var(--primary)',
    'advanced'     => 'background:var(--tertiary-container);color:var(--on-tertiary-container);border-color:var(--tertiary)',
];
$statusLabel = ['draft' => 'Nháp', 'active' => 'Đang mở', 'inactive' => 'Tạm đóng'];
$statusColor = [
    'draft'    => ['bg' => 'var(--surface-container-high)', 'dot' => 'var(--outline)', 'txt' => 'var(--on-surface-variant)'],
    'active'   => ['bg' => 'var(--secondary-container)',    'dot' => 'var(--secondary)', 'txt' => 'var(--on-secondary-container)'],
    'inactive' => ['bg' => 'rgba(186,26,26,0.1)',           'dot' => 'var(--error)', 'txt' => 'var(--error)'],
];
?>

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size:2.5rem;letter-spacing:-1px;">Chương trình Khóa học</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size:1.1rem;">Quản lý danh mục các chương trình đào tạo của trung tâm.</p>
    </div>
    <a href="<?= url('admin/courses/create') ?>"
       class="btn px-4 py-3 fw-bold rounded-pill text-white d-inline-flex align-items-center gap-2"
       style="background-color:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,0.2);">
        <span class="material-symbols-outlined fs-5">add_circle</span> Thêm khóa học
    </a>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
<?php
$statItems = [
    ['Tổng khóa học',   $stats['total']??0,     'menu_book',   'var(--primary-container)',   'var(--on-primary-container)',   'Tất cả', null],
    ['Đang hoạt động',  $stats['active']??0,    'rocket_launch','var(--secondary-container)', 'var(--on-secondary-container)', null, ($stats['total']??0)>0 ? round((($stats['active']??0)/($stats['total']??1))*100).'%' : '0%'],
    ['Tạm đóng',        $stats['inactive']??0,  'pause_circle', 'var(--tertiary-container)',  'var(--on-tertiary-container)',  null, null],
    ['Nháp',            $stats['draft']??0,     'edit_document','var(--surface-container-high)','var(--outline)',              null, null],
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
    <form method="GET" action="<?= url('admin/courses') ?>" class="px-4 py-3 border-bottom m-0" style="background-color:var(--surface-container-low);">
        <input type="hidden" name="level"  id="levelHidden"  value="<?= e($level  ?? '') ?>">
        <input type="hidden" name="status" id="statusHidden" value="<?= e($status ?? '') ?>">
        <input type="hidden" name="sort"   id="sortHidden"   value="<?= e($sort   ?? 'newest') ?>">

        <div class="row g-3 align-items-center">
            <!-- Search -->
            <div class="col-12 col-md-3">
                <div class="input-group shadow-sm rounded-pill overflow-hidden" style="border:1px solid var(--outline-variant);background:white;">
                    <span class="input-group-text bg-white border-0 ps-4"><i class="fas fa-magnifying-glass text-outline"></i></span>
                    <input type="text" name="search" class="form-control border-0 fw-medium shadow-none px-2"
                           placeholder="Tìm tên khóa học..." value="<?= e($keyword ?? '') ?>" style="background:transparent;">
                    <button type="submit" class="d-none"></button>
                </div>
            </div>

            <!-- Level filter -->
            <div class="col-12 col-md-4">
                <div class="d-flex gap-2 flex-wrap">
                    <?php foreach (['' => 'Tất cả', 'beginner' => 'Sơ cấp', 'intermediate' => 'Trung cấp', 'advanced' => 'Nâng cao'] as $val => $lbl):
                        $active = ($level ?? '') === $val; ?>
                    <button type="button"
                            onclick="document.getElementById('levelHidden').value='<?= $val ?>'; this.form.submit();"
                            class="badge rounded-pill border-0 px-3 py-2 fw-bold <?= $active ? 'bg-primary-custom text-white shadow-sm' : 'bg-white text-on-surface-variant border' ?>"
                            style="letter-spacing:0.5px;<?= !$active ? 'border-color:var(--outline-variant)!important;' : '' ?>">
                        <?= $lbl ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Status filter -->
            <div class="col-12 col-md-3">
                <div class="d-flex gap-2 flex-wrap">
                    <?php foreach (['' => 'Tất cả', 'active' => 'Đang mở', 'draft' => 'Nháp', 'inactive' => 'Tạm đóng'] as $val => $lbl):
                        $active = ($status ?? '') === $val; ?>
                    <button type="button"
                            onclick="document.getElementById('statusHidden').value='<?= $val ?>'; this.form.submit();"
                            class="badge rounded-pill border-0 px-3 py-2 fw-bold <?= $active ? 'bg-primary-custom text-white shadow-sm' : 'bg-white text-on-surface-variant border' ?>"
                            style="letter-spacing:0.5px;<?= !$active ? 'border-color:var(--outline-variant)!important;' : '' ?>">
                        <?= $lbl ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Sort -->
            <div class="col-12 col-md-2 d-flex justify-content-md-end">
                <div class="dropdown">
                    <button class="btn dropdown-toggle rounded-pill fw-bold d-flex align-items-center gap-2" type="button"
                            data-bs-toggle="dropdown"
                            style="background-color:var(--primary-container);color:var(--on-primary-container);border:1px solid var(--outline-variant);padding:8px 16px;font-size:0.85rem;">
                        <span class="material-symbols-outlined" style="font-size:1rem;">sort</span>
                        <?php
                        $sortLabels = ['newest'=>'Mới nhất','oldest'=>'Cũ nhất','name_asc'=>'Tên A–Z','name_desc'=>'Tên Z–A','price_asc'=>'Giá thấp','price_desc'=>'Giá cao'];
                        echo $sortLabels[$sort ?? 'newest'] ?? 'Mới nhất';
                        ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-2 p-2" style="min-width:170px;">
                        <?php foreach ($sortLabels as $val => $lbl): ?>
                        <li><a class="dropdown-item rounded-3 fw-medium py-2 px-3 mb-1 <?= ($sort ?? 'newest') === $val ? 'active-dropdown' : '' ?>"
                               href="#"
                               onclick="document.getElementById('sortHidden').value='<?= $val ?>'; this.closest('form').submit(); return false;">
                            <?= $lbl ?>
                        </a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="bg-surface-container">
                <tr>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">ID</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Tên khóa học</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Trình độ</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Giáo viên</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Học phí</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Học viên</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Trạng thái</th>
                    <th class="px-4 py-4 text-outline text-uppercase fw-bolder text-end" style="font-size:0.75rem;letter-spacing:1px;border-color:var(--outline-variant);">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($courses)): ?>
                    <?php foreach ($courses as $c): ?>
                    <?php
                        $lvl = $c['level'] ?? 'beginner';
                        $st  = $c['status'] ?? 'draft';
                        $sc  = $statusColor[$st] ?? $statusColor['draft'];
                    ?>
                    <tr style="border-color:var(--outline-variant);" class="hover-bg-surface-low">

                        <!-- ID -->
                        <td class="px-4 py-3 fw-bold text-outline" style="font-size:0.85rem;">
                            #<?= str_pad($c['id'], 3, '0', STR_PAD_LEFT) ?>
                        </td>

                        <!-- Tên + mô tả -->
                        <td class="px-4 py-3" style="max-width:280px;">
                            <p class="mb-0 fw-bolder text-on-surface" style="font-size:0.95rem;"><?= e($c['name']) ?></p>
                            <?php if (!empty($c['description'])): ?>
                            <p class="mb-0 text-outline fw-medium text-truncate" style="font-size:0.78rem;max-width:240px;">
                                <?= e($c['description']) ?>
                            </p>
                            <?php endif; ?>
                            <?php if (!empty($c['duration'])): ?>
                            <p class="mb-0 mt-1" style="font-size:0.75rem;color:var(--primary);">
                                <span class="material-symbols-outlined align-middle" style="font-size:0.85rem;">schedule</span>
                                <?= $c['duration'] ?> buổi
                            </p>
                            <?php endif; ?>
                        </td>

                        <!-- Trình độ -->
                        <td class="px-4 py-3">
                            <span class="badge rounded-pill fw-bolder text-uppercase border"
                                  style="<?= $levelColor[$lvl] ?? '' ?>;font-size:0.65rem;padding:5px 12px;letter-spacing:0.5px;">
                                <?= $levelLabel[$lvl] ?? $lvl ?>
                            </span>
                        </td>

                        <!-- Giáo viên -->
                        <td class="px-4 py-3">
                            <?php if (!empty($c['teacher_name'])): ?>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white"
                                     style="width:28px;height:28px;background:var(--primary);font-size:0.7rem;flex-shrink:0;">
                                    <?= mb_strtoupper(mb_substr($c['teacher_name'], 0, 1)) ?>
                                </div>
                                <span class="fw-medium" style="font-size:0.85rem;"><?= e($c['teacher_name']) ?></span>
                            </div>
                            <?php else: ?>
                            <span class="text-outline" style="font-size:0.82rem;">
                                <span class="material-symbols-outlined align-middle" style="font-size:0.9rem;">person_off</span>
                                Chưa phân công
                            </span>
                            <?php endif; ?>
                        </td>

                        <!-- Học phí -->
                        <td class="px-4 py-3 fw-bolder" style="font-size:0.9rem;color:var(--primary);">
                            <?php if ((float)$c['price'] > 0): ?>
                                <?= number_format((float)$c['price'], 0, ',', '.') ?>đ
                            <?php else: ?>
                                <span class="text-outline fw-medium" style="font-size:0.82rem;">Miễn phí</span>
                            <?php endif; ?>
                        </td>

                        <!-- Số học viên -->
                        <td class="px-4 py-3 text-center">
                            <span class="fw-bolder" style="font-size:1rem;color:var(--on-surface);">
                                <?= $c['student_count'] ?? 0 ?>
                            </span>
                            <span class="text-outline fw-medium" style="font-size:0.75rem;"> HV</span>
                        </td>

                        <!-- Trạng thái -->
                        <td class="px-4 py-3">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle" style="width:8px;height:8px;background-color:<?= $sc['dot'] ?>;flex-shrink:0;"></div>
                                <span class="fw-bold" style="font-size:0.85rem;color:<?= $sc['txt'] ?>;">
                                    <?= $statusLabel[$st] ?? $st ?>
                                </span>
                            </div>
                        </td>

                        <!-- Thao tác -->
                        <td class="px-4 py-3 text-end">
                            <a href="<?= url('admin/courses/edit/' . $c['id']) ?>"
                               class="btn btn-link text-primary-custom p-2 rounded-circle hover-bg-surface text-decoration-none"
                               title="Chỉnh sửa">
                                <span class="material-symbols-outlined fs-5">edit</span>
                            </a>
                            <form action="<?= url('admin/courses/delete/' . $c['id']) ?>" method="POST"
                                  class="d-inline form-delete-course"
                                  data-name="<?= e($c['name']) ?>"
                                  data-count="<?= $c['student_count'] ?? 0 ?>">
                                <button type="submit"
                                        class="btn btn-link text-danger p-2 rounded-circle hover-bg-surface text-decoration-none"
                                        title="Xóa khóa học">
                                    <span class="material-symbols-outlined fs-5">delete</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <span class="material-symbols-outlined fs-1 text-outline-variant mb-3 d-block">menu_book</span>
                            <p class="mb-1 fw-bolder text-on-surface">Chưa có khóa học nào</p>
                            <p class="mb-3 fw-medium text-outline" style="font-size:0.9rem;">Bắt đầu bằng cách thêm chương trình đào tạo đầu tiên.</p>
                            <a href="<?= url('admin/courses/create') ?>"
                               class="btn px-4 py-2 fw-bold rounded-pill text-white"
                               style="background-color:var(--primary);">
                                <span class="material-symbols-outlined fs-6 align-middle me-1">add</span> Thêm khóa học
                            </a>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: tổng số + phân trang -->
    <div class="px-4 py-3 border-top d-flex justify-content-between align-items-center" style="border-color:var(--outline-variant)!important;">
        <p class="mb-0 text-outline fw-medium" style="font-size:0.85rem;">
            Hiển thị <span class="fw-bold"><?= count($courses ?? []) ?></span>
            / <span class="fw-bold"><?= $total ?? 0 ?></span> khóa học
        </p>

        <?php if (($totalPages ?? 1) > 1): ?>
        <nav>
            <ul class="pagination pagination-sm mb-0 gap-1">
                <!-- Prev -->
                <li class="page-item <?= ($page ?? 1) <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/courses?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) - 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </a>
                </li>

                <!-- Pages -->
                <?php
                $totalP = $totalPages ?? 1;
                $curP   = $page ?? 1;
                $start  = max(1, $curP - 2);
                $end    = min($totalP, $curP + 2);
                if ($start > 1): ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/courses?' . http_build_query(array_merge($_GET, ['page' => 1]))) ?>">1</a>
                </li>
                <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <?php endif; ?>

                <?php for ($p = $start; $p <= $end; $p++): ?>
                <li class="page-item <?= $p === $curP ? 'active' : '' ?>">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center <?= $p === $curP ? 'bg-primary-custom text-white shadow-sm' : 'bg-transparent text-outline' ?>"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/courses?' . http_build_query(array_merge($_GET, ['page' => $p]))) ?>"><?= $p ?></a>
                </li>
                <?php endfor; ?>

                <?php if ($end < $totalP): ?>
                <?php if ($end < $totalP - 1): ?><li class="page-item disabled"><span class="page-link border-0 bg-transparent text-outline" style="width:32px;height:32px;">…</span></li><?php endif; ?>
                <li class="page-item">
                    <a class="page-link rounded-circle border-0 fw-bold d-flex align-items-center justify-content-center bg-transparent text-outline" style="width:32px;height:32px;"
                       href="<?= url('admin/courses?' . http_build_query(array_merge($_GET, ['page' => $totalP]))) ?>"><?= $totalP ?></a>
                </li>
                <?php endif; ?>

                <!-- Next -->
                <li class="page-item <?= ($page ?? 1) >= ($totalPages ?? 1) ? 'disabled' : '' ?>">
                    <a class="page-link rounded-circle border-0 text-outline bg-transparent d-flex align-items-center justify-content-center"
                       style="width:32px;height:32px;"
                       href="<?= url('admin/courses?' . http_build_query(array_merge($_GET, ['page' => ($page ?? 1) + 1]))) ?>">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>

</div>


<style>
.hover-bg-surface-low { transition:background-color 0.2s; }
.hover-bg-surface-low:hover { background-color:var(--surface-container)!important; }
.hover-bg-surface:hover { background-color:var(--surface-container-high); }
.dropdown-item.active-dropdown { background-color:var(--primary-container);color:var(--on-primary-container)!important;font-weight:700!important; }
.dropdown-item:hover:not(.active-dropdown) { background-color:var(--surface-container-high);color:var(--primary); }
</style>

<script>
document.querySelectorAll('.form-delete-course').forEach(form => {
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        const name  = this.dataset.name;
        const count = parseInt(this.dataset.count);

        if (count > 0) {
            alert(`Không thể xóa khóa học "${name}" vì đang có ${count} học viên đăng ký.\nVui lòng chuyển học viên sang khóa khác trước.`);
            return;
        }

        if (!confirm(`Xóa khóa học "${name}"?\nHành động này không thể hoàn tác.`)) return;
        this.submit();
    });
});
</script>