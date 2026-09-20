<?php
// Helper to output status badges
if (!function_exists('getStatusBadgeHtml')) {
    function getStatusBadgeHtml(string $status): string {
        return match ($status) {
            'sent' => '<span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis border border-secondary px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">mail</span>Đã gửi</span>',
            'pending_approval' => '<span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">schedule</span>Chờ duyệt</span>',
            'processing' => '<span class="badge rounded-pill bg-info-subtle text-info-emphasis border border-info px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">progress_activity</span>Đang xử lý</span>',
            'completed' => '<span class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">check_circle</span>Hoàn thành</span>',
            'rejected' => '<span class="badge rounded-pill bg-danger-subtle text-danger-emphasis border border-danger px-3 py-2 fw-semibold"><span class="material-symbols-outlined align-middle fs-6 me-1">cancel</span>Bị từ chối</span>',
            default => '<span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis border border-secondary px-3 py-2 fw-semibold">' . e($status) . '</span>',
        };
    }
}

if (!function_exists('getTypeLabelText')) {
    function getTypeLabelText(string $type): string {
        $labels = [
            'class_transfer' => 'Chuyển lớp',
            'course_registration' => 'Đăng ký học',
            'account_support' => 'Hỗ trợ tài khoản',
            'error_report' => 'Báo lỗi',
            'contract_support' => 'Hỗ trợ hợp đồng',
            'class_opening' => 'Khai giảng khóa/lớp học',
            'feedback' => 'Góp ý',
            'leave_request' => 'Xin nghỉ học',
            'grade_appeal' => 'Phúc khảo điểm thi',
            'other' => 'Khác',
        ];
        return $labels[$type] ?? 'Khác';
    }
}

if (!function_exists('getTypeIconName')) {
    function getTypeIconName(string $type): string {
        return match ($type) {
            'class_transfer' => 'move_down',
            'course_registration' => 'app_registration',
            'account_support' => 'manage_accounts',
            'error_report' => 'bug_report',
            'contract_support' => 'history_edu',
            'class_opening' => 'school',
            'feedback' => 'forum',
            'leave_request' => 'event_busy',
            'grade_appeal' => 'rate_review',
            default => 'help',
        };
    }
}

$typeOptions = [
    'class_transfer' => 'Chuyển lớp',
    'course_registration' => 'Đăng ký học',
    'account_support' => 'Hỗ trợ tài khoản',
    'error_report' => 'Báo lỗi',
    'contract_support' => 'Hỗ trợ hợp đồng',
    'class_opening' => 'Khai giảng khóa/lớp học',
    'feedback' => 'Góp ý',
    'leave_request' => 'Xin nghỉ học',
    'grade_appeal' => 'Phúc khảo điểm thi',
    'other' => 'Khác',
];
?>

<style>
    .support-card {
        background: var(--surface-container-lowest, #ffffff);
        border-radius: 16px;
        border: 1px solid rgba(195,201,176,.15);
        box-shadow: 0 4px 30px rgba(25,29,18,.05);
    }
    .filter-tab {
        border-bottom: 3px solid transparent;
        color: var(--outline, #6B7A99);
        font-weight: 600;
        font-size: 0.9rem;
        padding: 12px 18px;
        transition: all 0.2s ease;
        text-decoration: none;
        white-space: nowrap;
    }
    .filter-tab:hover {
        color: var(--primary, #16538E);
        background-color: rgba(22, 83, 142, 0.03);
    }
    .filter-tab.active {
        border-bottom-color: var(--primary, #16538E);
        color: var(--primary, #16538E);
    }
    .table-hover-custom tbody tr {
        transition: background-color 0.15s ease;
    }
    .table-hover-custom tbody tr:hover {
        background-color: var(--surface-container-low, #F5F7FF) !important;
    }
    .search-input-group {
        border: 1px solid var(--outline-variant, #C3C9B0);
        border-radius: 50px;
        background-color: var(--surface-container-lowest, #ffffff);
        transition: border-color 0.2s, box-shadow 0.2s;
        padding: 4px 16px;
    }
    .search-input-group:focus-within {
        border-color: var(--primary, #16538E);
        box-shadow: 0 0 0 3px rgba(22, 83, 142, 0.15);
    }
    .search-input-group input {
        border: none;
        outline: none;
        background: transparent;
        padding: 6px 8px;
        font-size: 0.9rem;
        width: 100%;
        color: var(--on-surface, #0d1c38);
    }
    .filter-select {
        border-radius: 50px !important;
        border: 1px solid var(--outline-variant, #C3C9B0) !important;
        padding: 8px 16px !important;
        font-size: 0.88rem !important;
        background-color: var(--surface-container-lowest, #ffffff) !important;
    }
    .filter-select:focus {
        border-color: var(--primary, #16538E) !important;
        box-shadow: 0 0 0 3px rgba(22, 83, 142, 0.15) !important;
    }
    /* Mobile Card View styling */
    .mobile-support-card {
        border-radius: 12px;
        border: 1px solid var(--outline-variant, rgba(195,201,176,.2));
        background: var(--surface-container-lowest, #ffffff);
        box-shadow: 0 2px 12px rgba(25,29,18,.02);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .mobile-support-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(25,29,18,.06);
    }
</style>

<div class="container-fluid p-4">
    <!-- Header Actions -->
    <div class="d-flex justify-content-end align-items-center gap-2 mb-4">
        <a class="btn btn-primary d-inline-flex align-items-center gap-1 fw-semibold px-4 py-2 rounded-pill shadow-sm" href="<?= url('support/create') ?>">
            <span class="material-symbols-outlined fs-5">add_circle</span>
            Tạo yêu cầu
        </a>
    </div>

    <!-- Filter Tab & Advanced Controls -->
    <div class="support-card mb-4">
        <div class="d-flex overflow-auto border-bottom px-2">
            <a href="javascript:void(0)" class="filter-tab active" data-filter="all">Tất cả</a>
            <a href="javascript:void(0)" class="filter-tab" data-filter="pending">Chờ xử lý / Đã gửi</a>
            <a href="javascript:void(0)" class="filter-tab" data-filter="in_progress">Đang xử lý</a>
            <a href="javascript:void(0)" class="filter-tab" data-filter="completed">Đã hoàn thành</a>
            <a href="javascript:void(0)" class="filter-tab" data-filter="rejected">Bị từ chối</a>
        </div>

        <!-- Advanced Filter Controls bar -->
        <div class="p-3 border-bottom d-flex flex-column flex-md-row gap-3 align-items-stretch align-items-md-center bg-light-subtle">
            <div class="flex-grow-1">
                <div class="search-input-group d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-muted fs-5">search</span>
                    <input type="text" id="requestsSearch" placeholder="Tìm kiếm theo tiêu đề hoặc nội dung yêu cầu...">
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <select id="requestsTypeSelect" class="form-select filter-select" style="min-width: 170px;">
                    <option value="">Tất cả loại yêu cầu</option>
                    <?php foreach ($typeOptions as $val => $lbl): ?>
                        <option value="<?= e($val) ?>"><?= e($lbl) ?></option>
                    <?php endforeach; ?>
                </select>
                <select id="requestsDateSelect" class="form-select filter-select" style="min-width: 170px;">
                    <option value="all">Tất cả thời gian</option>
                    <option value="today">Hôm nay</option>
                    <option value="7days">7 ngày gần đây</option>
                    <option value="30days">30 ngày gần đây</option>
                </select>
            </div>
        </div>

        <?php if (empty($requests)): ?>
            <!-- Empty State Global -->
            <div class="text-center text-muted py-5 border-top" id="emptyRowGlobal">
                <span class="material-symbols-outlined d-block mb-2 text-muted" style="font-size: 3.5rem;">support_agent</span>
                <h5 class="fw-bold mb-1 text-secondary">Danh sách yêu cầu hỗ trợ trống</h5>
                <p class="mb-3 text-muted small">Chưa ghi nhận yêu cầu hỗ trợ nào trong hệ thống.</p>
                <a class="btn btn-primary px-4 fw-semibold shadow-sm" href="<?= url('support/create') ?>">Tạo yêu cầu mới</a>
            </div>
        <?php else: ?>

            <!-- Desktop View: Table Layout (Hidden on Mobile) -->
            <div class="table-responsive d-none d-md-block" id="desktopTableContainer">
                <table class="table table-hover-custom align-middle mb-0 text-nowrap" id="requestsTable">
                    <thead>
                        <tr class="table-light">
                            <th class="ps-4 py-3" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Tiêu đề</th>
                            <th class="py-3" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Loại yêu cầu</th>
                            <th class="py-3" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Trạng thái</th>
                            <th class="py-3" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Ngày gửi</th>
                            <th class="pe-4 py-3 text-end" style="font-weight: 700; font-size: 0.85rem; text-transform: uppercase; color: var(--outline, #6B7A99);">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="requestsTableBody">
                    <?php foreach ($requests as $request): 
                        $createdTime = strtotime($request['created_at']);
                    ?>
                        <tr class="request-item" 
                            data-status="<?= e($request['status']) ?>" 
                            data-type="<?= e($request['request_type']) ?>" 
                            data-timestamp="<?= $createdTime ?>"
                            data-search-text="<?= e(strtolower($request['title'] . ' ' . $request['content'])) ?>">
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center flex-shrink-0" style="width:38px; height:38px; background-color: rgba(22,83,142,0.06) !important;">
                                        <span class="material-symbols-outlined text-primary fs-5"><?= getTypeIconName($request['request_type']) ?></span>
                                    </div>
                                    <div style="max-width: 320px; white-space: normal;">
                                        <a class="fw-bold text-decoration-none d-block mb-1 text-dark text-hover-primary" href="<?= url('support/show?id=' . (int)$request['id']) ?>">
                                            <?= e($request['title']) ?>
                                        </a>
                                        <span class="text-muted small text-truncate d-block" style="max-width: 300px;">
                                            <?= e(mb_strimwidth($request['content'], 0, 80, "...")) ?>
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3">
                                <span class="fw-semibold text-secondary" style="font-size: 0.9rem;"><?= getTypeLabelText($request['request_type']) ?></span>
                            </td>
                            <td class="py-3">
                                <?= getStatusBadgeHtml($request['status']) ?>
                            </td>
                            <td class="py-3 text-muted small">
                                <span class="d-block fw-semibold"><?= e(date('d/m/Y', $createdTime)) ?></span>
                                <span><?= e(date('H:i', $createdTime)) ?></span>
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <div class="dropdown">
                                    <button class="btn btn-link text-outline p-1 rounded-circle hover-bg-surface text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="Thao tác">
                                        <span class="material-symbols-outlined fs-5">settings</span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2">
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url('support/show?id=' . (int)$request['id']) ?>">
                                                <span class="material-symbols-outlined text-primary fs-5">visibility</span> Xem chi tiết
                                            </a>
                                        </li>
                                        <?php 
                                        $canEditOrDelete = in_array($request['status'], ['sent', 'pending_approval', 'rejected'], true);
                                        if ($canEditOrDelete):
                                        ?>
                                        <li>
                                            <a class="dropdown-item rounded-3 d-flex align-items-center gap-2 py-2" href="<?= url('support/edit?id=' . (int)$request['id']) ?>">
                                                <span class="material-symbols-outlined text-warning fs-5">edit</span> Chỉnh sửa
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button type="button" class="dropdown-item rounded-3 text-danger d-flex align-items-center gap-2 py-2 w-100 text-start border-0 bg-transparent" onclick="clientDeleteRequest(<?= (int)$request['id'] ?>)">
                                                <span class="material-symbols-outlined fs-5">delete</span> Xóa yêu cầu
                                            </button>
                                        </li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile View: Card List Layout (Hidden on Desktop) -->
            <div class="d-block d-md-none p-3" id="mobileCardsContainer">
                <div class="row g-3" id="mobileCardsList">
                    <?php foreach ($requests as $request): 
                        $createdTime = strtotime($request['created_at']);
                    ?>
                        <div class="col-12 mobile-request-card-wrapper request-item" 
                            data-status="<?= e($request['status']) ?>" 
                            data-type="<?= e($request['request_type']) ?>" 
                            data-timestamp="<?= $createdTime ?>"
                            data-search-text="<?= e(strtolower($request['title'] . ' ' . $request['content'])) ?>">
                            <div class="mobile-support-card p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="material-symbols-outlined text-primary fs-5 p-2 rounded-circle" style="background-color: rgba(22,83,142,0.06);"><?= getTypeIconName($request['request_type']) ?></span>
                                        <span class="fw-bold text-secondary small"><?= getTypeLabelText($request['request_type']) ?></span>
                                    </div>
                                    <div>
                                        <?= getStatusBadgeHtml($request['status']) ?>
                                    </div>
                                </div>
                                <h6 class="fw-bold mb-1">
                                    <a href="<?= url('support/show?id=' . (int)$request['id']) ?>" class="text-decoration-none text-dark"><?= e($request['title']) ?></a>
                                </h6>
                                <p class="text-muted small mb-3 text-truncate-2" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; white-space: normal; line-height: 1.4;">
                                    <?= e($request['content']) ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center border-top pt-2">
                                    <div class="text-muted small">
                                        <span class="material-symbols-outlined fs-6 align-middle me-1">schedule</span><?= date('d/m/Y H:i', $createdTime) ?>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <a href="<?= url('support/show?id=' . (int)$request['id']) ?>" class="btn btn-sm btn-light border rounded-pill px-2">Chi tiết</a>
                                        <?php if (in_array($request['status'], ['sent', 'pending_approval', 'rejected'], true)): ?>
                                            <a href="<?= url('support/edit?id=' . (int)$request['id']) ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-2">Sửa</a>
                                            <button class="btn btn-sm btn-outline-danger rounded-pill px-2" onclick="clientDeleteRequest(<?= (int)$request['id'] ?>)">Xóa</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Pagination Footer (Max 20 per page) -->
            <div id="requestsPaginationBar" class="px-4 py-3 border-top d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
                <p id="requestsTableInfo" class="mb-0 text-muted small fw-medium">Hiển thị 0 yêu cầu</p>
                <nav aria-label="Requests navigation">
                    <ul id="requestsPaginationList" class="pagination pagination-sm mb-0 gap-1"></ul>
                </nav>
            </div>

            <!-- Custom JS-based Empty State Row (Hidden by default) -->
            <div id="emptyRowFiltered" class="text-center text-muted py-5 border-top d-none">
                <span class="material-symbols-outlined d-block mb-2 text-muted" style="font-size: 3.5rem;">filter_alt_off</span>
                <h5 class="fw-bold mb-1">Không tìm thấy kết quả</h5>
                <p class="mb-0 small">Vui lòng điều chỉnh lại từ khóa hoặc bộ lọc của bạn.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
const csrfToken = <?= json_encode($_SESSION[CSRF_TOKEN_NAME] ?? '') ?>;

function clientDeleteRequest(id) {
    if (!confirm('Bạn có chắc chắn muốn xóa yêu cầu hỗ trợ này?')) return;
    
    fetch('<?= url('support/delete') ?>', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'id=' + id + '&_csrf_token=' + encodeURIComponent(csrfToken)
    })
    .then(r => r.json())
    .then(d => {
        if (d.success) {
            window.location.reload();
        } else {
            alert(d.message || 'Xóa thất bại.');
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const tabs = document.querySelectorAll('.filter-tab');
    const searchInput = document.getElementById('requestsSearch');
    const typeSelect = document.getElementById('requestsTypeSelect');
    const dateSelect = document.getElementById('requestsDateSelect');
    const emptyRowGlobal = document.getElementById('emptyRowGlobal');
    const emptyRowFiltered = document.getElementById('emptyRowFiltered');
    
    const desktopContainer = document.getElementById('desktopTableContainer');
    const mobileContainer = document.getElementById('mobileCardsContainer');
    const paginationBar = document.getElementById('requestsPaginationBar');
    const paginationList = document.getElementById('requestsPaginationList');
    const tableInfo = document.getElementById('requestsTableInfo');

    if (emptyRowGlobal) {
        if (paginationBar) paginationBar.classList.add('d-none');
        return; // No requests exist at all
    }

    const items = Array.from(document.querySelectorAll('.request-item'));
    const rows = Array.from(document.querySelectorAll('#requestsTableBody tr'));
    const cards = Array.from(document.querySelectorAll('#mobileCardsList .mobile-support-card'));

    let currentPage = 1;
    const perPage = 20;

    function filterRequests() {
        const activeTab = document.querySelector('.filter-tab.active')?.getAttribute('data-filter') || 'all';
        const searchQuery = searchInput ? searchInput.value.trim().toLowerCase() : '';
        const selectedType = typeSelect ? typeSelect.value : '';
        const selectedDateRange = dateSelect ? dateSelect.value : 'all';
        
        const now = Math.floor(Date.now() / 1000);
        let matchedIndices = [];

        // Check each request by index (desktop row & mobile card share the same index)
        rows.forEach((row, idx) => {
            const status = row.getAttribute('data-status');
            const type = row.getAttribute('data-type');
            const timestamp = parseInt(row.getAttribute('data-timestamp'));
            const searchText = row.getAttribute('data-search-text') || '';
            
            // 1. Tab Status Filter
            let statusMatch = false;
            if (activeTab === 'all') {
                statusMatch = true;
            } else if (activeTab === 'pending') {
                statusMatch = (status === 'sent' || status === 'pending_approval');
            } else if (activeTab === 'in_progress') {
                statusMatch = (status === 'processing');
            } else if (activeTab === 'completed') {
                statusMatch = (status === 'completed');
            } else if (activeTab === 'rejected') {
                statusMatch = (status === 'rejected');
            }
            
            // 2. Search Text Filter
            let searchMatch = true;
            if (searchQuery !== '') {
                searchMatch = searchText.includes(searchQuery);
            }
            
            // 3. Type Filter
            let typeMatch = true;
            if (selectedType !== '') {
                typeMatch = (type === selectedType);
            }
            
            // 4. Date Range Filter
            let dateMatch = true;
            if (selectedDateRange !== 'all') {
                const diffSec = now - timestamp;
                if (selectedDateRange === 'today') {
                    const todayStart = new Date();
                    todayStart.setHours(0,0,0,0);
                    const todayStartTs = Math.floor(todayStart.getTime() / 1000);
                    dateMatch = (timestamp >= todayStartTs);
                } else if (selectedDateRange === '7days') {
                    dateMatch = (diffSec <= 7 * 24 * 3600);
                } else if (selectedDateRange === '30days') {
                    dateMatch = (diffSec <= 30 * 24 * 3600);
                }
            }

            if (statusMatch && searchMatch && typeMatch && dateMatch) {
                matchedIndices.push(idx);
            }
        });

        const totalVisible = matchedIndices.length;
        const totalPages = Math.ceil(totalVisible / perPage) || 1;
        if (currentPage > totalPages) currentPage = totalPages;
        if (currentPage < 1) currentPage = 1;

        // Hide all rows/cards first
        rows.forEach(r => r.classList.add('d-none'));
        cards.forEach(c => c.classList.add('d-none'));

        // Show slice for current page
        const startIdx = (currentPage - 1) * perPage;
        const endIdx = startIdx + perPage;
        const pageIndices = matchedIndices.slice(startIdx, endIdx);

        pageIndices.forEach(idx => {
            if (rows[idx]) rows[idx].classList.remove('d-none');
            if (cards[idx]) cards[idx].classList.remove('d-none');
        });

        // Toggle containers
        if (totalVisible === 0) {
            if (emptyRowFiltered) emptyRowFiltered.classList.remove('d-none');
            if (desktopContainer) desktopContainer.classList.add('d-none');
            if (mobileContainer) mobileContainer.classList.add('d-none');
            if (paginationBar) paginationBar.classList.add('d-none');
        } else {
            if (emptyRowFiltered) emptyRowFiltered.classList.add('d-none');
            if (desktopContainer) desktopContainer.classList.remove('d-none');
            if (mobileContainer) mobileContainer.classList.remove('d-none');
            if (paginationBar) paginationBar.classList.remove('d-none');

            // Update Info
            const fromNum = totalVisible > 0 ? startIdx + 1 : 0;
            const toNum = Math.min(endIdx, totalVisible);
            tableInfo.textContent = `Hiển thị ${fromNum} - ${toNum} trong tổng số ${totalVisible} yêu cầu`;

            // Render Pagination Buttons
            renderPagination(totalPages);
        }
    }

    function renderPagination(totalPages) {
        paginationList.textContent = '';
        if (totalPages <= 1) return;

        // Prev button
        const prevLi = document.createElement('li');
        prevLi.className = `page-item ${currentPage === 1 ? 'disabled' : ''}`;
        const prevA = document.createElement('a');
        prevA.className = 'page-link rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1';
        prevA.href = 'javascript:void(0)';
        const prevIcon = document.createElement('span');
        prevIcon.className = 'material-symbols-outlined fs-6';
        prevIcon.textContent = 'chevron_left';
        prevA.appendChild(prevIcon);
        prevA.appendChild(document.createTextNode('Trước'));
        prevLi.appendChild(prevA);
        prevLi.onclick = (e) => {
            e.preventDefault();
            if (currentPage > 1) {
                currentPage--;
                filterRequests();
            }
        };
        paginationList.appendChild(prevLi);

        // Page numbers
        const startP = Math.max(1, currentPage - 2);
        const endP = Math.min(totalPages, currentPage + 2);

        if (startP > 1) {
            const firstLi = createPageLi(1);
            paginationList.appendChild(firstLi);
            if (startP > 2) {
                const dots = document.createElement('li');
                dots.className = 'page-item disabled';
                const dotsSpan = document.createElement('span');
                dotsSpan.className = 'page-link border-0';
                dotsSpan.textContent = '…';
                dots.appendChild(dotsSpan);
                paginationList.appendChild(dots);
            }
        }

        for (let p = startP; p <= endP; p++) {
            const li = createPageLi(p);
            paginationList.appendChild(li);
        }

        if (endP < totalPages) {
            if (endP < totalPages - 1) {
                const dots = document.createElement('li');
                dots.className = 'page-item disabled';
                const dotsSpan = document.createElement('span');
                dotsSpan.className = 'page-link border-0';
                dotsSpan.textContent = '…';
                dots.appendChild(dotsSpan);
                paginationList.appendChild(dots);
            }
            const lastLi = createPageLi(totalPages);
            paginationList.appendChild(lastLi);
        }

        // Next button
        const nextLi = document.createElement('li');
        nextLi.className = `page-item ${currentPage === totalPages ? 'disabled' : ''}`;
        const nextA = document.createElement('a');
        nextA.className = 'page-link rounded-pill px-3 py-1.5 d-inline-flex align-items-center gap-1';
        nextA.href = 'javascript:void(0)';
        nextA.appendChild(document.createTextNode('Sau'));
        const nextIcon = document.createElement('span');
        nextIcon.className = 'material-symbols-outlined fs-6';
        nextIcon.textContent = 'chevron_right';
        nextA.appendChild(nextIcon);
        nextLi.appendChild(nextA);
        nextLi.onclick = (e) => {
            e.preventDefault();
            if (currentPage < totalPages) {
                currentPage++;
                filterRequests();
            }
        };
        paginationList.appendChild(nextLi);
    }

    function createPageLi(p) {
        const li = document.createElement('li');
        li.className = `page-item ${p === currentPage ? 'active' : ''}`;
        const a = document.createElement('a');
        a.className = `page-link rounded-circle text-center fw-bold ${p === currentPage ? 'bg-primary text-white border-primary shadow-sm' : ''}`;
        a.style.width = '32px';
        a.style.height = '32px';
        a.style.lineHeight = '18px';
        a.href = 'javascript:void(0)';
        a.textContent = p;
        li.appendChild(a);
        li.onclick = (e) => {
            e.preventDefault();
            if (currentPage !== p) {
                currentPage = p;
                filterRequests();
            }
        };
        return li;
    }

    // Bind filter listeners
    tabs.forEach(tab => {
        tab.addEventListener('click', function () {
            tabs.forEach(t => t.classList.remove('active'));
            this.classList.add('active');
            currentPage = 1;
            filterRequests();
        });
    });
    
    if (searchInput) searchInput.addEventListener('input', () => { currentPage = 1; filterRequests(); });
    if (typeSelect) typeSelect.addEventListener('change', () => { currentPage = 1; filterRequests(); });
    if (dateSelect) dateSelect.addEventListener('change', () => { currentPage = 1; filterRequests(); });
    
    // Initial filter run
    filterRequests();
});
</script>
