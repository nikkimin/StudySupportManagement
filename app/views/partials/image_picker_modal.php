<!-- Image Picker Modal (Thư viện ảnh có sẵn & Tải lên từ thiết bị) -->
<div class="modal fade" id="imagePickerModal" tabindex="-1" aria-labelledby="imagePickerModalLabel" aria-hidden="true" style="z-index: 1065;">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg" style="background: var(--surface, #ffffff); overflow: hidden;">
            <!-- Modal Header -->
            <div class="modal-header border-bottom px-4 py-3" style="border-color: var(--outline-variant, #e2e8f0) !important; background: var(--surface-container-lowest, #ffffff);">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-primary fs-3">photo_library</span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="imagePickerModalLabel" style="color: var(--on-surface, #1e293b); font-size: 1.15rem;">
                            Chọn ảnh
                        </h5>
                        <small class="text-muted" style="font-size: 0.8rem;">Chọn ảnh có sẵn trong thư viện hệ thống hoặc tải lên từ thiết bị</small>
                    </div>
                </div>
                
                <div class="d-flex align-items-center gap-3 ms-auto">
                    <!-- Nav tabs -->
                    <ul class="nav nav-pills p-1 rounded-pill" id="imagePickerTabs" role="tablist" style="background: var(--surface-container-high, #f1f5f9);">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active rounded-pill px-3 py-1 fw-bold d-flex align-items-center gap-1" id="tab-preset-btn" data-bs-toggle="pill" data-bs-target="#tab-preset-pane" type="button" role="tab" style="font-size: 0.85rem;">
                                <span class="material-symbols-outlined fs-6">collections</span>
                                <span>Thư viện ảnh có sẵn</span>
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link rounded-pill px-3 py-1 fw-bold d-flex align-items-center gap-1" id="tab-upload-btn" data-bs-toggle="pill" data-bs-target="#tab-upload-pane" type="button" role="tab" style="font-size: 0.85rem;">
                                <span class="material-symbols-outlined fs-6">cloud_upload</span>
                                <span>Tải từ thiết bị</span>
                            </button>
                        </li>
                    </ul>
                    <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Đóng"></button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4" style="background: var(--surface-container-lowest, #f8fafc); min-height: 480px;">
                <div class="tab-content" id="imagePickerTabContent">
                    <!-- TAB 1: THƯ VIỆN ẢNH CÓ SẴN -->
                    <div class="tab-pane fade show active" id="tab-preset-pane" role="tabpanel">
                        <!-- Category Navigation & Search -->
                        <div class="row g-3 align-items-center mb-4 pb-3 border-bottom" style="border-color: var(--outline-variant, #e2e8f0) !important;">
                            <!-- Category Pills (lọc theo role) -->
                            <?php
                                $ipRole = currentRole();
                                $ipAllCats = [
                                    'profile_pic'      => ['icon' => 'account_circle',  'label' => 'Avatar mẫu',        'roles' => ['admin','teacher','student','manager']],
                                    'courses'           => ['icon' => 'school',          'label' => 'Khóa học',           'roles' => ['admin','manager']],
                                    'class'             => ['icon' => 'meeting_room',    'label' => 'Lớp học',            'roles' => ['admin','manager']],
                                    'news'              => ['icon' => 'newspaper',       'label' => 'Tin tức',            'roles' => ['admin','manager']],
                                    'documents'         => ['icon' => 'folder_open',     'label' => 'Tài liệu chung',    'roles' => ['admin','manager','teacher']],
                                    'work_sheet_image'  => ['icon' => 'description',     'label' => 'Đề thi & Bài tập',  'roles' => ['admin','teacher']],
                                ];
                                // Lọc danh mục theo role hiện tại
                                $ipVisibleCats = array_filter($ipAllCats, fn($c) => in_array($ipRole, $c['roles'], true));
                                // Chỉ hiển thị nút "Tất cả" khi có >= 2 danh mục
                                $ipShowAll = count($ipVisibleCats) >= 2;
                            ?>
                            <div class="col-12 col-md-8">
                                <div class="d-flex flex-wrap gap-2" id="ip-category-bar">
                                    <?php if ($ipShowAll): ?>
                                    <button type="button" class="btn btn-sm rounded-pill fw-bold ip-cat-btn active" data-cat="all">
                                        <span class="material-symbols-outlined fs-6 align-middle">grid_view</span> Tất cả
                                    </button>
                                    <?php endif; ?>
                                    <?php foreach ($ipVisibleCats as $catKey => $catInfo): ?>
                                    <button type="button" class="btn btn-sm rounded-pill fw-bold ip-cat-btn <?= (!$ipShowAll ? 'active' : '') ?>" data-cat="<?= $catKey ?>">
                                        <span class="material-symbols-outlined fs-6 align-middle"><?= $catInfo['icon'] ?></span> <?= $catInfo['label'] ?>
                                    </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Search -->
                            <div class="col-12 col-md-4">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white border-end-0 rounded-start-pill text-muted ps-3">
                                        <span class="material-symbols-outlined fs-6">search</span>
                                    </span>
                                    <input type="text" id="ip-search-input" class="form-control border-start-0 rounded-end-pill ps-1 shadow-none" placeholder="Tìm kiếm ảnh...">
                                </div>
                            </div>

                            <!-- Subcategories for Worksheet Images (Hidden by default) -->
                            <div class="col-12 d-none" id="ip-subcat-container">
                                <div class="d-flex align-items-center gap-2 pt-2">
                                    <span class="text-muted fw-bold" style="font-size: 0.78rem; text-transform: uppercase;">Kỹ năng / Phân loại:</span>
                                    <div class="d-flex flex-wrap gap-1" id="ip-subcat-bar">
                                        <button type="button" class="btn btn-xs rounded-pill ip-subcat-btn active" data-sub="">Tất cả</button>
                                        <button type="button" class="btn btn-xs rounded-pill ip-subcat-btn" data-sub="L">Listening (Nghe)</button>
                                        <button type="button" class="btn btn-xs rounded-pill ip-subcat-btn" data-sub="R">Reading (Đọc)</button>
                                        <button type="button" class="btn btn-xs rounded-pill ip-subcat-btn" data-sub="W">Writing (Viết)</button>
                                        <button type="button" class="btn btn-xs rounded-pill ip-subcat-btn" data-sub="S">Speaking (Nói)</button>
                                        <button type="button" class="btn btn-xs rounded-pill ip-subcat-btn" data-sub="All">Đề thi tổng hợp</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Gallery Grid -->
                        <div id="ip-gallery-loading" class="text-center py-5 d-none">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Đang tải ảnh...</span>
                            </div>
                            <p class="text-muted mt-2 fw-medium" style="font-size: 0.9rem;">Đang tải thư viện ảnh...</p>
                        </div>

                        <div id="ip-gallery-empty" class="text-center py-5 d-none">
                            <span class="material-symbols-outlined text-muted fs-1 mb-2 opacity-50">image_not_supported</span>
                            <p class="text-muted mb-0 fw-medium">Không tìm thấy ảnh nào phù hợp.</p>
                        </div>

                        <div class="row g-3" id="ip-gallery-grid" style="max-height: 420px; overflow-y: auto;">
                            <!-- Dynamic Cards loaded via JS -->
                        </div>
                    </div>

                    <!-- TAB 2: TẢI LÊN TỪ THIẾT BỊ -->
                    <div class="tab-pane fade" id="tab-upload-pane" role="tabpanel">
                        <div class="d-flex flex-column align-items-center justify-content-center p-5 rounded-4"
                             id="ip-dropzone"
                             style="border: 2px dashed var(--outline-variant, #cbd5e1); background: #ffffff; min-height: 380px; cursor: pointer; transition: all 0.2s;">
                            
                            <div id="ip-upload-prompt" class="text-center">
                                <div class="rounded-circle d-inline-flex align-items-center justify-content-center p-3 mb-3" style="background: rgba(26, 52, 100, 0.08); color: var(--primary);">
                                    <span class="material-symbols-outlined" style="font-size: 3rem;">cloud_upload</span>
                                </div>
                                <h5 class="fw-bold mb-1" style="color: var(--on-surface, #1e293b);">Kéo thả ảnh vào đây hoặc bấm để chọn</h5>
                                <p class="text-muted mb-3" style="font-size: 0.85rem;">Hỗ trợ định dạng: JPG, PNG, WEBP, GIF · Tối đa 10MB</p>
                                <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                                    <span class="material-symbols-outlined fs-6 align-middle me-1">folder_open</span> Duyệt file từ máy tính
                                </button>
                            </div>

                            <!-- Upload Preview Container (Hidden initially) -->
                            <div id="ip-upload-preview-box" class="d-none text-center">
                                <div class="position-relative d-inline-block shadow-sm rounded-4 overflow-hidden mb-3" style="max-width: 320px; max-height: 240px; border: 2px solid var(--primary);">
                                    <img id="ip-upload-preview-img" src="" alt="Upload Preview" style="max-width: 100%; max-height: 240px; object-fit: contain; display: block;">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2 rounded-circle p-1 shadow" id="ip-upload-remove-btn" title="Hủy ảnh này">
                                        <span class="material-symbols-outlined fs-6" style="display:block;">close</span>
                                    </button>
                                </div>
                                <div>
                                    <span class="fw-bold text-dark d-block" id="ip-upload-filename">filename.jpg</span>
                                    <small class="text-muted" id="ip-upload-filesize">0 KB</small>
                                </div>
                            </div>

                            <input type="file" id="ip-file-input" accept="image/jpeg,image/png,image/gif,image/webp" class="d-none">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer px-4 py-3 border-top d-flex justify-content-between align-items-center" style="border-color: var(--outline-variant, #e2e8f0) !important; background: var(--surface-container-lowest, #ffffff);">
                <div class="d-flex align-items-center gap-2" id="ip-selected-status">
                    <span class="badge rounded-pill bg-light text-muted border px-3 py-2 fw-medium" id="ip-status-badge">
                        Chưa chọn ảnh
                    </span>
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-muted" data-bs-dismiss="modal">Hủy bỏ</button>
                    <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold text-white shadow-sm" id="ip-confirm-btn" disabled>
                        <span class="material-symbols-outlined fs-6 align-middle me-1">check_circle</span> Sử dụng ảnh này
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.ip-cat-btn {
    border: 1px solid var(--outline-variant, #cbd5e1);
    background: #ffffff;
    color: var(--on-surface-variant, #475569);
    padding: 6px 14px;
    transition: all 0.2s;
}
.ip-cat-btn:hover {
    background: var(--surface-container-high, #f1f5f9);
    color: var(--primary, #1a3464);
}
.ip-cat-btn.active {
    background: var(--primary, #1a3464) !important;
    border-color: var(--primary, #1a3464) !important;
    color: #ffffff !important;
}

.ip-subcat-btn {
    font-size: 0.76rem;
    padding: 3px 10px;
    border: 1px solid var(--outline-variant, #e2e8f0);
    background: #ffffff;
    color: #64748b;
    font-weight: 600;
}
.ip-subcat-btn.active {
    background: var(--secondary, #006699) !important;
    border-color: var(--secondary, #006699) !important;
    color: #ffffff !important;
}

.ip-card {
    border: 2px solid transparent;
    border-radius: 12px;
    background: #ffffff;
    cursor: pointer;
    overflow: hidden;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    position: relative;
}
.ip-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    border-color: rgba(26, 52, 100, 0.3);
}
.ip-card.selected {
    border-color: var(--primary, #1a3464) !important;
    box-shadow: 0 0 0 3px rgba(26, 52, 100, 0.2) !important;
}
.ip-card .ip-check-badge {
    position: absolute;
    top: 8px;
    right: 8px;
    width: 26px;
    height: 26px;
    background: var(--primary, #1a3464);
    color: #ffffff;
    border-radius: 50%;
    display: none;
    align-items: center;
    justify-content: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.25);
    z-index: 2;
}
.ip-card.selected .ip-check-badge {
    display: flex;
}
.ip-thumb-wrapper {
    width: 100%;
    height: 120px;
    background: #f1f5f9;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}
.ip-thumb-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}
.ip-card:hover .ip-thumb-img {
    transform: scale(1.05);
}
.ip-card-body {
    padding: 8px 10px;
}
.ip-card-title {
    font-size: 0.8rem;
    font-weight: 600;
    color: #334155;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    margin-bottom: 2px;
}
.ip-card-sub {
    font-size: 0.72rem;
    color: #94a3b8;
}
</style>

<script>
/**
 * ImagePicker Global Helper
 * Sử dụng:
 * ImagePicker.open({
 *     category: 'courses', // hoặc 'class', 'profile_pic', 'work_sheet_image', 'all'
 *     targetPresetInput: '#hidden_preset_path',
 *     targetFileInput: '#hidden_file_input',
 *     targetPreview: '#preview_img',
 *     onSelect: function(data) { ... }
 * });
 */
window.ImagePicker = (function() {
    let modalInstance = null;
    let currentOptions = {};
    let galleryItems = [];
    let selectedItem = null; // { type: 'preset'|'file', path: '', url: '', file: null, name: '' }
    let activeCategory = 'all';
    let activeSub = '';
    let uploadedFile = null;

    function init() {
        const modalEl = document.getElementById('imagePickerModal');
        if (!modalEl) return;
        modalInstance = new bootstrap.Modal(modalEl);

        // Category clicks
        document.querySelectorAll('.ip-cat-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.ip-cat-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeCategory = this.getAttribute('data-cat');
                activeSub = '';
                
                const subContainer = document.getElementById('ip-subcat-container');
                if (activeCategory === 'work_sheet_image') {
                    subContainer.classList.remove('d-none');
                    document.querySelectorAll('.ip-subcat-btn').forEach(sb => sb.classList.remove('active'));
                    document.querySelector('.ip-subcat-btn[data-sub=""]')?.classList.add('active');
                } else {
                    subContainer.classList.add('d-none');
                }

                loadGallery();
            });
        });

        // Subcategory clicks
        document.querySelectorAll('.ip-subcat-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.ip-subcat-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                activeSub = this.getAttribute('data-sub');
                loadGallery();
            });
        });

        // Search input
        const searchInput = document.getElementById('ip-search-input');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                renderFilteredCards(this.value.trim().toLowerCase());
            });
        }

        // Dropzone & File input
        const dropzone = document.getElementById('ip-dropzone');
        const fileInput = document.getElementById('ip-file-input');
        if (dropzone && fileInput) {
            dropzone.addEventListener('click', function(e) {
                if (!e.target.closest('#ip-upload-remove-btn')) {
                    fileInput.click();
                }
            });

            dropzone.addEventListener('dragover', function(e) {
                e.preventDefault();
                dropzone.style.borderColor = 'var(--primary, #1a3464)';
                dropzone.style.background = 'rgba(26, 52, 100, 0.04)';
            });

            dropzone.addEventListener('dragleave', function() {
                dropzone.style.borderColor = 'var(--outline-variant, #cbd5e1)';
                dropzone.style.background = '#ffffff';
            });

            dropzone.addEventListener('drop', function(e) {
                e.preventDefault();
                dropzone.style.borderColor = 'var(--outline-variant, #cbd5e1)';
                dropzone.style.background = '#ffffff';
                if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                    handleLocalFile(e.dataTransfer.files[0]);
                }
            });

            fileInput.addEventListener('change', function() {
                if (this.files && this.files.length > 0) {
                    handleLocalFile(this.files[0]);
                }
            });
        }

        // Remove uploaded file preview button
        const removeUploadBtn = document.getElementById('ip-upload-remove-btn');
        if (removeUploadBtn) {
            removeUploadBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                clearUploadedFile();
            });
        }

        // Confirm button
        const confirmBtn = document.getElementById('ip-confirm-btn');
        if (confirmBtn) {
            confirmBtn.addEventListener('click', function() {
                confirmSelection();
            });
        }
    }

    function open(options) {
        currentOptions = options || {};
        selectedItem = null;
        uploadedFile = null;
        clearUploadedFile();
        updateStatusBadge();

        // Xác định danh mục được phép hiển thị
        let allowedList = null;
        if (Array.isArray(currentOptions.allowedCategories) && currentOptions.allowedCategories.length > 0) {
            allowedList = currentOptions.allowedCategories;
        } else if (currentOptions.lockCategory || (currentOptions.category && currentOptions.category !== 'all')) {
            allowedList = [currentOptions.category];
        }

        const allCatBtns = document.querySelectorAll('.ip-cat-btn');
        let firstVisibleCat = null;

        allCatBtns.forEach(b => {
            const cat = b.getAttribute('data-cat');
            if (cat === 'all') {
                // Chỉ hiển thị nút "Tất cả" nếu không bị giới hạn hoặc được phép >= 2 danh mục
                if (allowedList && allowedList.length <= 1) {
                    b.style.display = 'none';
                } else {
                    b.style.display = '';
                }
            } else {
                if (allowedList && !allowedList.includes(cat)) {
                    b.style.display = 'none';
                } else {
                    b.style.display = '';
                    if (!firstVisibleCat) firstVisibleCat = cat;
                }
            }
        });

        let defaultCat = currentOptions.category || 'all';
        if (allowedList && !allowedList.includes(defaultCat) && defaultCat !== 'all') {
            defaultCat = firstVisibleCat || 'all';
        }
        if (defaultCat === 'all' && allowedList && allowedList.length === 1) {
            defaultCat = allowedList[0];
        }

        activeCategory = defaultCat;
        activeSub = '';

        // Update active tab & buttons
        const presetTabBtn = document.getElementById('tab-preset-btn');
        if (presetTabBtn) {
            bootstrap.Tab.getOrCreateInstance(presetTabBtn).show();
        }

        document.querySelectorAll('.ip-cat-btn').forEach(b => {
            if (b.getAttribute('data-cat') === defaultCat) {
                b.classList.add('active');
            } else {
                b.classList.remove('active');
            }
        });

        const subContainer = document.getElementById('ip-subcat-container');
        if (activeCategory === 'work_sheet_image') {
            subContainer.classList.remove('d-none');
            document.querySelectorAll('.ip-subcat-btn').forEach(sb => sb.classList.remove('active'));
            document.querySelector('.ip-subcat-btn[data-sub=""]')?.classList.add('active');
        } else {
            subContainer.classList.add('d-none');
        }

        // Cập nhật hướng dẫn tải file ở Tab 2
        const uploadPromptTitle = document.querySelector('#ip-upload-prompt h5');
        if (uploadPromptTitle) {
            const catTitles = {
                'profile_pic': 'Tải ảnh đại diện mới từ thiết bị',
                'courses': 'Tải ảnh bìa khóa học từ thiết bị',
                'class': 'Tải ảnh phòng học / lớp học từ thiết bị',
                'news': 'Tải ảnh tin tức từ thiết bị',
                'documents': 'Tải ảnh bìa tài liệu từ thiết bị',
                'work_sheet_image': 'Tải ảnh đề thi / bài tập từ thiết bị'
            };
            uploadPromptTitle.textContent = catTitles[activeCategory] || 'Kéo thả ảnh vào đây hoặc bấm để chọn';
        }

        const searchInput = document.getElementById('ip-search-input');
        if (searchInput) searchInput.value = '';

        loadGallery();

        if (modalInstance) {
            modalInstance.show();
        }
    }

    function loadGallery() {
        const grid = document.getElementById('ip-gallery-grid');
        const loading = document.getElementById('ip-gallery-loading');
        const empty = document.getElementById('ip-gallery-empty');

        grid.replaceChildren();
        loading.classList.remove('d-none');
        empty.classList.add('d-none');

        let url = '<?= url("api/media/library") ?>' + `?category=${encodeURIComponent(activeCategory)}&sub=${encodeURIComponent(activeSub)}`;
        if (currentOptions.allowedCategories && Array.isArray(currentOptions.allowedCategories)) {
            url += `&allowed_categories=${encodeURIComponent(currentOptions.allowedCategories.join(','))}`;
        }

        fetch(url)
            .then(res => res.json())
            .then(data => {
                loading.classList.add('d-none');
                if (data.success && data.items && data.items.length > 0) {
                    galleryItems = data.items;
                    renderFilteredCards('');
                } else {
                    galleryItems = [];
                    empty.classList.remove('d-none');
                }
            })
            .catch(err => {
                loading.classList.add('d-none');
                empty.classList.remove('d-none');
                console.error('Lỗi tải thư viện ảnh:', err);
            });
    }

    function renderFilteredCards(query) {
        const grid = document.getElementById('ip-gallery-grid');
        const empty = document.getElementById('ip-gallery-empty');
        grid.replaceChildren();

        const filtered = galleryItems.filter(item => {
            if (!query) return true;
            return item.name.toLowerCase().includes(query) || item.filename.toLowerCase().includes(query);
        });

        if (filtered.length === 0) {
            empty.classList.remove('d-none');
            return;
        }
        empty.classList.add('d-none');

        filtered.forEach(item => {
            const col = document.createElement('div');
            col.className = 'col-6 col-sm-4 col-md-3 col-lg-2';

            const isSelected = selectedItem && selectedItem.type === 'preset' && selectedItem.path === item.relative_path;
            const sizeKb = Math.round((item.size || 0) / 1024);
            const subText = (item.sub ? (item.sub + ' · ') : '') + sizeKb + ' KB';

            const card = document.createElement('div');
            card.className = `ip-card ${isSelected ? 'selected' : ''}`.trim();
            card.setAttribute('data-path', item.relative_path || '');

            const badge = document.createElement('div');
            badge.className = 'ip-check-badge';
            const badgeIcon = document.createElement('span');
            badgeIcon.className = 'material-symbols-outlined fs-6';
            badgeIcon.textContent = 'check';
            badge.appendChild(badgeIcon);

            const thumbWrapper = document.createElement('div');
            thumbWrapper.className = 'ip-thumb-wrapper';
            const img = document.createElement('img');
            img.src = item.url || '';
            img.alt = item.name || '';
            img.className = 'ip-thumb-img';
            img.loading = 'lazy';
            thumbWrapper.appendChild(img);

            const cardBody = document.createElement('div');
            cardBody.className = 'ip-card-body';

            const titleEl = document.createElement('div');
            titleEl.className = 'ip-card-title';
            titleEl.title = item.name || '';
            titleEl.textContent = item.name || '';

            const subEl = document.createElement('div');
            subEl.className = 'ip-card-sub';
            subEl.textContent = subText;

            cardBody.append(titleEl, subEl);
            card.append(badge, thumbWrapper, cardBody);

            card.addEventListener('click', function() {
                selectPresetItem(item);
            });

            col.appendChild(card);
            grid.appendChild(col);
        });
    }

    function selectPresetItem(item) {
        selectedItem = {
            type: 'preset',
            path: item.relative_path,
            url: item.url,
            name: item.name,
            file: null
        };

        // Update cards visual
        document.querySelectorAll('.ip-card').forEach(c => {
            if (c.getAttribute('data-path') === item.relative_path) {
                c.classList.add('selected');
            } else {
                c.classList.remove('selected');
            }
        });

        updateStatusBadge();
    }

    function handleLocalFile(file) {
        if (!file.type.startsWith('image/')) {
            alert('Vui lòng chọn file hình ảnh hợp lệ (JPG, PNG, WEBP, GIF).');
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            alert('Dung lượng ảnh không được vượt quá 10MB.');
            return;
        }

        uploadedFile = file;
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('ip-upload-preview-img').src = e.target.result;
            document.getElementById('ip-upload-filename').textContent = file.name;
            document.getElementById('ip-upload-filesize').textContent = (file.size / 1024).toFixed(1) + ' KB';
            document.getElementById('ip-upload-prompt').classList.add('d-none');
            document.getElementById('ip-upload-preview-box').classList.remove('d-none');

            selectedItem = {
                type: 'file',
                path: '',
                url: e.target.result,
                name: file.name,
                file: file
            };

            // Unselect preset cards
            document.querySelectorAll('.ip-card').forEach(c => c.classList.remove('selected'));
            updateStatusBadge();
        };
        reader.readAsDataURL(file);
    }

    function clearUploadedFile() {
        uploadedFile = null;
        const fileInput = document.getElementById('ip-file-input');
        if (fileInput) fileInput.value = '';
        document.getElementById('ip-upload-prompt')?.classList.remove('d-none');
        document.getElementById('ip-upload-preview-box')?.classList.add('d-none');

        if (selectedItem && selectedItem.type === 'file') {
            selectedItem = null;
            updateStatusBadge();
        }
    }

    function updateStatusBadge() {
        const badge = document.getElementById('ip-status-badge');
        const confirmBtn = document.getElementById('ip-confirm-btn');

        if (!selectedItem) {
            badge.textContent = 'Chưa chọn ảnh';
            badge.className = 'badge rounded-pill bg-light text-muted border px-3 py-2 fw-medium';
            confirmBtn.disabled = true;
        } else {
            const prefix = selectedItem.type === 'preset' ? 'Thư viện' : 'Từ máy';
            badge.textContent = '';
            const spanPrefix = document.createElement('span');
            spanPrefix.className = 'badge bg-primary me-1';
            spanPrefix.textContent = prefix;
            badge.appendChild(spanPrefix);
            badge.appendChild(document.createTextNode(' ' + (selectedItem.name || '')));
            badge.className = 'badge rounded-pill bg-white text-dark border px-3 py-2 fw-bold shadow-sm';
            confirmBtn.disabled = false;
        }
    }

    function confirmSelection() {
        if (!selectedItem) return;

        // 1. Cập nhật preview hình ảnh nếu có targetPreview
        if (currentOptions.targetPreview) {
            const previewEl = document.querySelector(currentOptions.targetPreview);
            if (previewEl) {
                previewEl.src = selectedItem.url;
                previewEl.style.display = 'block';
            }
        }

        // 2. Gán giá trị preset path
        if (currentOptions.targetPresetInput) {
            const presetInput = document.querySelector(currentOptions.targetPresetInput);
            if (presetInput) {
                presetInput.value = selectedItem.type === 'preset' ? selectedItem.path : '';
            }
        }

        // 3. Gán file upload sang file input của form (sử dụng DataTransfer)
        if (currentOptions.targetFileInput) {
            const formFileInput = document.querySelector(currentOptions.targetFileInput);
            if (formFileInput) {
                if (selectedItem.type === 'file' && selectedItem.file) {
                    const dt = new DataTransfer();
                    dt.items.add(selectedItem.file);
                    formFileInput.files = dt.files;
                } else {
                    formFileInput.value = '';
                }
            }
        }

        // 4. Gọi callback onSelect nếu có
        if (typeof currentOptions.onSelect === 'function') {
            currentOptions.onSelect(selectedItem);
        }

        if (modalInstance) {
            modalInstance.hide();
        }
    }

    /** Reset ảnh về mặc định */
    function clear(previewSelector, presetInputSelector, fileInputSelector, defaultImageUrl) {
        if (previewSelector) {
            const p = document.querySelector(previewSelector);
            if (p && defaultImageUrl) p.src = defaultImageUrl;
        }
        if (presetInputSelector) {
            const pi = document.querySelector(presetInputSelector);
            if (pi) pi.value = '';
        }
        if (fileInputSelector) {
            const fi = document.querySelector(fileInputSelector);
            if (fi) fi.value = '';
        }
    }

    document.addEventListener('DOMContentLoaded', init);

    return {
        open: open,
        clear: clear
    };
})();
</script>
