<?php
$statusColors = ['active' => 'badge bg-success', 'inactive' => 'badge bg-secondary', 'completed' => 'badge bg-primary'];
$enrolled     = count($students ?? []);
?>

<div class="mb-4">
    <p class="text-on-surface-variant fw-medium mb-0" style="font-size: 1.1rem;"><?= e($class['name']) ?> — <?= e($class['course_name'] ?? '') ?></p>
</div>

<form method="POST" action="<?= url("admin/classes/edit/{$class['id']}") ?>" enctype="multipart/form-data">
    <?= csrfField() ?>

    <div class="row g-4">
        <!-- Cột trái -->
        <div class="col-lg-8">
            <!-- Thông tin cơ bản -->
            <div class="card-custom p-5 border-0 mb-4">
                <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-primary fs-4">info</span>
                    <h5 class="fw-bold mb-0">Thông tin cơ bản</h5>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-on-surface-variant mb-2">Tên lớp học <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-custom form-control-lg px-4"
                           value="<?= e($class['name']) ?>" required>
                </div>

                <div class="row g-4 mb-2">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-on-surface-variant mb-2">Khóa học <span class="text-danger">*</span></label>
                        <select name="course_id" class="form-select form-select-lg form-control-custom px-4" required>
                            <option value="">— Chọn khóa học —</option>
                            <?php foreach ($courses as $course): ?>
                            <option value="<?= (int)$course['id'] ?>"
                                <?= $class['course_id'] == $course['id'] ? 'selected' : '' ?>>
                                <?= e($course['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-on-surface-variant mb-2">Giáo viên phụ trách</label>
                        <select name="teacher_id" class="form-select form-select-lg form-control-custom px-4">
                            <option value="">— Chưa phân công —</option>
                            <?php foreach ($teachers as $teacher): ?>
                            <option value="<?= (int)$teacher['id'] ?>"
                                <?= $class['teacher_id'] == $teacher['id'] ? 'selected' : '' ?>>
                                <?= e($teacher['full_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Phòng & Lịch học -->
            <div class="card-custom p-5 border-0 mb-4">
                <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-primary fs-4">meeting_room</span>
                    <h5 class="fw-bold mb-0">Phòng học & Lịch học</h5>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-on-surface-variant mb-2">Phòng học</label>
                        <select name="room" class="form-select form-select-lg form-control-custom px-4">
                            <option value="">— Chưa xếp phòng —</option>
                            <?php for ($r = 1; $r <= 10; $r++): 
                                $roomName = "Phòng " . $r;
                                $selected = (($old['room'] ?? $class['room'] ?? '') === $roomName) ? 'selected' : '';
                            ?>
                            <option value="<?= e($roomName) ?>" <?= $selected ?>><?= e($roomName) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-on-surface-variant mb-2">Sĩ số tối đa</label>
                        <div class="input-group">
                            <input type="number" name="max_students" class="form-control form-control-custom form-control-lg border-0 ps-4"
                                   style="background: var(--surface-container-high);"
                                   min="<?= (int)$enrolled ?>" max="200"
                                   value="<?= e($class['max_students'] ?? 30) ?>">
                            <span class="input-group-text border-0 fw-medium" style="background: var(--surface-container-high); padding-right: 20px;">học viên</span>
                        </div>
                        <?php if ($enrolled > 0): ?>
                        <div class="form-text text-warning mt-2 fw-medium">
                            <i class="fas fa-circle-info me-1"></i> Hiện có <?= (int)$enrolled ?> học viên, không thể đặt thấp hơn.
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-bold text-on-surface-variant mb-2">Lịch học</label>
                    <div class="schedule-picker-v2 p-4 rounded-4" style="background: var(--surface-container-lowest); border: 1px solid var(--outline-variant);">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-3" style="font-size: .85rem; color: var(--outline);">CHỌN NGÀY HỌC TRONG TUẦN</label>
                            <div class="d-flex flex-wrap gap-2" id="day-toggles">
                                <?php foreach(['Thứ 2', 'Thứ 3', 'Thứ 4', 'Thứ 5', 'Thứ 6', 'Thứ 7', 'Chủ nhật'] as $day): 
                                      $shortDay = str_replace('Thứ ', 'T', $day);
                                      if($shortDay === 'Chủ nhật') $shortDay = 'CN';
                                ?>
                                <button type="button" class="btn day-toggle-btn rounded-pill fw-bold px-3 py-2" data-day="<?= e($day) ?>" style="background: var(--surface-container-high); color: var(--on-surface-variant); border: 1px solid transparent; font-size: .9rem; transition: all 0.2s;">
                                    <?= e($shortDay) ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div id="day-configs-container" class="d-flex flex-column gap-3 mb-4">
                            <!-- Day configs injected here by JS -->
                        </div>

                        <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                            <div>
                                <span class="badge rounded-pill fw-bolder px-2 py-1 mb-2" style="background: var(--primary-container); color: var(--on-primary-container); font-size: .65rem;">XEM TRƯỚC LỊCH HỌC</span>
                                <p class="mb-0 fw-bold" id="schedule-preview" style="color: var(--primary); font-size: 1.05rem; line-height: 1.6;">Chưa chọn lịch</p>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="schedule" id="schedule-input" value="<?= e($class['schedule'] ?? '') ?>">
                </div>

<style>
.day-toggle-btn.active {
    background: var(--primary) !important;
    color: white !important;
    border-color: var(--primary) !important;
    box-shadow: 0 4px 10px rgba(26,52,100,.2);
}
.day-config-card {
    background: var(--surface-container-low);
    border: 1px solid var(--outline-variant);
    border-radius: 6px;
    padding: 16px;
    border-left: 4px solid var(--primary);
}
.time-slot-row {
    background: var(--surface-container-lowest);
    border: 1px solid var(--outline-variant);
    border-radius: 4px;
    padding: 8px 12px;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const scheduleInput = document.getElementById('schedule-input');
    const schedulePreview = document.getElementById('schedule-preview');
    const dayConfigsContainer = document.getElementById('day-configs-container');
    const toggleBtns = document.querySelectorAll('.day-toggle-btn');
    
    let scheduleData = {};
    const order = {'Thứ 2':2, 'Thứ 3':3, 'Thứ 4':4, 'Thứ 5':5, 'Thứ 6':6, 'Thứ 7':7, 'Chủ nhật':8};
    
    // Parse existing string
    const currentVal = scheduleInput.value;
    if (currentVal && currentVal.trim() !== '') {
        let rules = currentVal.split(';');
        rules.forEach(rule => {
            if (rule.trim() === '') return;
            let parts = rule.split('|');
            let daysPart = parts[0] ? parts[0].trim() : '';
            let timePart = parts[1] ? parts[1].trim() : '';
            
            let tStart = '18:00', tEnd = '21:00';
            if (timePart.includes('-')) {
                let tArr = timePart.split('-');
                tStart = tArr[0].trim();
                tEnd = tArr[1].trim();
            }
            
            Object.keys(order).forEach(day => {
                if (daysPart.includes(day) || daysPart.includes(day.replace('Thứ ', '')) || (daysPart.includes('CN') && day === 'Chủ nhật')) {
                    if (!scheduleData[day]) scheduleData[day] = [];
                    scheduleData[day].push({start: tStart, end: tEnd});
                }
            });
        });
    }
    
    function render() {
        toggleBtns.forEach(btn => {
            const day = btn.getAttribute('data-day');
            if (scheduleData[day] && scheduleData[day].length > 0) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });
        
        let activeDays = Object.keys(scheduleData).sort((a,b) => order[a] - order[b]);
        
        dayConfigsContainer.replaceChildren();
        if (activeDays.length === 0) {
            const emptyDiv = document.createElement('div');
            emptyDiv.className = 'text-center text-muted py-3';
            emptyDiv.style.fontSize = '.9rem';
            const calIcon = document.createElement('span');
            calIcon.className = 'material-symbols-outlined fs-2 mb-2 opacity-50';
            calIcon.textContent = 'calendar_month';
            emptyDiv.append(calIcon, document.createElement('br'), document.createTextNode('Hãy bấm vào các Thứ ở trên để cấu hình ca học.'));
            dayConfigsContainer.appendChild(emptyDiv);

            const previewSpan = document.createElement('span');
            previewSpan.className = 'text-muted fw-normal';
            previewSpan.textContent = 'Chưa chọn ngày học';
            schedulePreview.replaceChildren(previewSpan);
            scheduleInput.value = "";
            return;
        }

        let timeToDays = {};
        schedulePreview.replaceChildren();

        activeDays.forEach(day => {
            let slots = scheduleData[day];

            const card = document.createElement('div');
            card.className = 'day-config-card';

            const header = document.createElement('div');
            header.className = 'd-flex justify-content-between align-items-center mb-3';

            const h6 = document.createElement('h6');
            h6.className = 'fw-bolder mb-0 text-primary';
            h6.textContent = day;

            const addBtn = document.createElement('button');
            addBtn.type = 'button';
            addBtn.className = 'btn btn-sm rounded-pill fw-bold';
            addBtn.style.cssText = 'background: var(--primary-container); color: var(--on-primary-container); font-size: .75rem;';
            addBtn.textContent = '+ Thêm ca học';
            addBtn.onclick = () => window.addSlot(day);

            header.append(h6, addBtn);

            const slotsWrap = document.createElement('div');
            slots.forEach((slot, index) => {
                let selectedShift = 'tối';
                if (slot.start === '08:00' && slot.end === '11:00') selectedShift = 'sáng';
                else if (slot.start === '14:00' && slot.end === '17:00') selectedShift = 'chiều';
                else if (slot.start === '18:00' && slot.end === '21:00') selectedShift = 'tối';

                const slotRow = document.createElement('div');
                slotRow.className = 'time-slot-row d-flex align-items-center gap-3 mb-2';

                const left = document.createElement('div');
                left.className = 'd-flex align-items-center gap-2 flex-grow-1';

                const spanLabel = document.createElement('span');
                spanLabel.className = 'text-muted';
                spanLabel.style.fontSize = '.8rem';
                spanLabel.textContent = 'Ca học';

                const select = document.createElement('select');
                select.className = 'form-select form-select-sm border-0 bg-transparent fw-bold p-0';
                select.style.cssText = 'width: auto; cursor: pointer; padding-right: 24px !important;';
                select.onchange = function() { updateShift(day, index, this.value); };

                [
                    { value: 'sáng', text: 'Sáng (8h-11h)' },
                    { value: 'chiều', text: 'Chiều (14h-17h)' },
                    { value: 'tối', text: 'Tối (18h-21h)' }
                ].forEach(opt => {
                    const option = document.createElement('option');
                    option.value = opt.value;
                    option.textContent = opt.text;
                    if (selectedShift === opt.value) option.selected = true;
                    select.appendChild(option);
                });

                left.append(spanLabel, select);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'btn btn-sm text-danger p-1';
                removeBtn.title = 'Xóa ca này';
                removeBtn.onclick = () => removeSlot(day, index);

                const removeIcon = document.createElement('span');
                removeIcon.className = 'material-symbols-outlined fs-5';
                removeIcon.textContent = 'close';
                removeBtn.appendChild(removeIcon);

                slotRow.append(left, removeBtn);
                slotsWrap.appendChild(slotRow);
            });

            card.append(header, slotsWrap);
            dayConfigsContainer.appendChild(card);

            let timesArr = [...new Set(slots.map(s => `${s.start} - ${s.end}`))].sort();

            const previewRow = document.createElement('div');
            previewRow.className = 'mb-2';
            const b = document.createElement('b');
            b.style.cssText = 'display:inline-block; width: 65px;';
            b.textContent = `${day}:`;
            previewRow.appendChild(b);
            previewRow.appendChild(document.createTextNode(' '));

            timesArr.forEach((t, i) => {
                if (i > 0) {
                    const separator = document.createElement('span');
                    separator.className = 'opacity-50 mx-1';
                    separator.textContent = 'và';
                    previewRow.append(document.createTextNode(' '), separator, document.createTextNode(' '));
                }
                const badge = document.createElement('span');
                badge.className = 'badge rounded-pill fw-bold';
                badge.style.cssText = 'background: var(--surface-container-high); color: var(--on-surface); border: 1px solid var(--outline-variant); font-size: .8rem;';
                badge.textContent = t;
                previewRow.appendChild(badge);
            });
            schedulePreview.appendChild(previewRow);

            timesArr.forEach(tStr => {
                if(!timeToDays[tStr]) timeToDays[tStr] = [];
                timeToDays[tStr].push(day);
            });
        });
        
        let finalSaveParts = [];
        for (const [timeStr, days] of Object.entries(timeToDays)) {
            let shortDays = days.map(d => d === 'Chủ nhật' ? 'CN' : d.replace('Thứ ', ''));
            let daysStr = shortDays.length === 1 && shortDays[0] === 'CN'
                ? 'CN'
                : "Thứ " + shortDays.join(', ');
            finalSaveParts.push(`${daysStr} | ${timeStr}`);
        }
        scheduleInput.value = finalSaveParts.join(' ; ');
    }
    
    window.toggleDayBtn = function(day) {
        if (scheduleData[day]) {
            delete scheduleData[day];
        } else {
            scheduleData[day] = [{start: '18:00', end: '21:00'}];
        }
        render();
    };
    
    window.addSlot = function(day) {
        scheduleData[day].push({start: '18:00', end: '21:00'});
        render();
    };
    
    window.updateShift = function(day, index, val) {
        if (val === 'sáng') {
            scheduleData[day][index] = {start: '08:00', end: '11:00'};
        } else if (val === 'chiều') {
            scheduleData[day][index] = {start: '14:00', end: '17:00'};
        } else {
            scheduleData[day][index] = {start: '18:00', end: '21:00'};
        }
        render();
    };
    
    window.removeSlot = function(day, index) {
        scheduleData[day].splice(index, 1);
        if (scheduleData[day].length === 0) {
            delete scheduleData[day];
        }
        render();
    };
    
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            toggleDayBtn(this.getAttribute('data-day'));
        });
    });
    
    // Auto-fill class name on course select
    const courseSelect = document.querySelector('select[name="course_id"]');
    const nameInput = document.querySelector('input[name="name"]');
    let lastPrefix = '';

    if (courseSelect && nameInput) {
        if (courseSelect.value) {
            const selectedOption = courseSelect.options[courseSelect.selectedIndex];
            lastPrefix = selectedOption.value ? selectedOption.text.trim() + ' - ' : '';
        }
        
        courseSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const selectedText = selectedOption.value ? selectedOption.text.trim() : '';
            const val = this.value;
            
            if (!val) {
                if (lastPrefix && nameInput.value.startsWith(lastPrefix)) {
                    nameInput.value = nameInput.value.substring(lastPrefix.length);
                }
                lastPrefix = '';
                return;
            }
            
            const newPrefix = selectedText + ' - ';
            
            if (nameInput.value === '' || (lastPrefix && nameInput.value.startsWith(lastPrefix))) {
                nameInput.value = newPrefix + nameInput.value.substring(lastPrefix ? lastPrefix.length : 0);
            } else if (!nameInput.value.startsWith(newPrefix)) {
                nameInput.value = newPrefix + nameInput.value;
            }
            
            lastPrefix = newPrefix;
            nameInput.focus();
        });
    }
    
    render();
});

</script>
            </div>

            
            <!-- Tài liệu dạy học -->
            <div class="card-custom p-5 border-0 mb-4">
                <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-primary fs-4">folder_open</span>
                    <h5 class="fw-bold mb-0">Tài liệu dạy học</h5>
                </div>
                
                <?php if (!empty($materials)): ?>
                <div class="mb-4">
                    <label class="form-label fw-bold text-on-surface-variant mb-3">Tài liệu đã tải lên:</label>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($materials as $mat):
                            $icon = "description"; $iconColor = "#E53935";
                            if (str_contains($mat['file_type'], 'pdf')) { $icon = 'picture_as_pdf'; $iconColor = '#d32f2f'; }
                            elseif (str_contains($mat['file_type'], 'word')) { $icon = 'description'; $iconColor = '#1976d2'; }
                            $sizeKB = round(($mat['file_size'] ?? 0) / 1024);
                        ?>
                        <div class="d-flex align-items-center gap-3 p-3 rounded-3"
                             style="background:var(--surface-container-low);border:1px solid var(--outline-variant);">
                            <span class="material-symbols-outlined" style="color:<?= $iconColor ?>;font-size:1.4rem;flex-shrink:0;"><?= $icon ?></span>
                            <div class="flex-grow-1 overflow-hidden">
                                <p class="mb-0 fw-medium text-truncate" style="font-size:0.85rem;"><?= e($mat['title']) ?></p>
                                <p class="mb-0 text-outline" style="font-size:0.75rem;"><?= $sizeKB ?>KB</p>
                            </div>
                            <label class="d-flex align-items-center gap-1 text-danger fw-medium" style="font-size:0.78rem;cursor:pointer;">
                                <input type="checkbox" name="delete_material[]" value="<?= (int)$mat['id'] ?>" class="form-check-input mt-0" style="accent-color:#E53935;">
                                Xóa
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <div class="upload-zone" id="uploadZone"
                     style="border:2px dashed var(--outline-variant);border-radius:6px;padding:24px;text-align:center;cursor:pointer;transition:all .2s;"
                     ondragover="this.style.borderColor='var(--primary)';this.style.background='rgba(26,52,100,0.04)';event.preventDefault();"
                     ondragleave="this.style.borderColor='var(--outline-variant)';this.style.background='';"
                     ondrop="handleDrop(event)"
                     onclick="document.getElementById('fileInput').click()">
                    <span class="material-symbols-outlined d-block mb-2" style="font-size:2rem;color:var(--outline);">upload_file</span>
                    <p class="fw-bold mb-1" style="font-size:0.9rem;">Kéo thả file vào đây hoặc bấm để chọn</p>
                    <p class="text-outline mb-0" style="font-size:0.78rem;">PDF, Word, MP3, MP4, ảnh · Tối đa 20MB/file</p>
                    <input type="file" id="fileInput" name="materials[]" multiple accept=".pdf,.doc,.docx,.mp3,.wav,.mp4,.jpg,.jpeg,.png" class="d-none"
                           onchange="handleFilesSelected(this.files)">
                </div>
                <div id="filePreview" class="mt-3 d-flex flex-column gap-2"></div>
            </div>

            <!-- Danh sách học viên -->

<script>
const dt = new DataTransfer();
let customTitles = [];

function handleFilesSelected(newFiles) {
    for (let i = 0; i < newFiles.length; i++) {
        dt.items.add(newFiles[i]);
        customTitles.push(newFiles[i].name);
    }
    document.getElementById('fileInput').files = dt.files;
    renderPreview();
}

function updateTitle(index, val) {
    customTitles[index] = val;
}

function removeFile(index) {
    event.stopPropagation();
    dt.items.remove(index);
    customTitles.splice(index, 1);
    document.getElementById('fileInput').files = dt.files;
    renderPreview();
}

function renderPreview() {
    const preview = document.getElementById('filePreview');
    preview.replaceChildren();
    [...dt.files].forEach((f, index) => {
        const div = document.createElement('div');
        div.className = 'd-flex align-items-center gap-3 p-3 rounded-3 mb-2';
        div.style.cssText = 'background:var(--surface-container-low);border:1px solid var(--outline-variant);';
        
        const iconSpan = document.createElement('span');
        iconSpan.className = 'material-symbols-outlined';
        iconSpan.style.cssText = 'color:var(--primary);font-size:1.5rem;';
        iconSpan.textContent = 'attach_file';

        const contentDiv = document.createElement('div');
        contentDiv.className = 'flex-grow-1 overflow-hidden';

        const p = document.createElement('p');
        p.className = 'mb-1 fw-medium text-truncate';
        p.style.fontSize = '0.85rem';
        p.textContent = f.name + ' ';

        const sizeSpan = document.createElement('span');
        sizeSpan.className = 'text-outline';
        sizeSpan.style.fontSize = '0.75rem';
        sizeSpan.textContent = `(${(f.size/1024).toFixed(0)} KB)`;
        p.appendChild(sizeSpan);

        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'material_titles[]';
        input.className = 'form-control form-control-sm';
        input.placeholder = 'Nhập tiêu đề cho file này (tuỳ chọn)...';
        input.value = customTitles[index] || '';
        input.oninput = (e) => updateTitle(index, e.target.value);

        contentDiv.appendChild(p);
        contentDiv.appendChild(input);

        const removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'btn btn-sm text-danger p-1';
        removeBtn.title = 'Xóa file này';
        removeBtn.onclick = () => removeFile(index);
        const closeIcon = document.createElement('span');
        closeIcon.className = 'material-symbols-outlined fs-5';
        closeIcon.textContent = 'close';
        removeBtn.appendChild(closeIcon);

        div.appendChild(iconSpan);
        div.appendChild(contentDiv);
        div.appendChild(removeBtn);
        preview.appendChild(div);
    });
}

function handleDrop(e) {
    e.preventDefault(); 
    document.getElementById('uploadZone').style.borderColor = 'var(--outline-variant)';
    document.getElementById('uploadZone').style.background = '';
    handleFilesSelected(e.dataTransfer.files);
}
</script>
            <?php if (!empty($students)): ?>
            <div class="card-custom p-0 border-0 mb-4 overflow-hidden">
                <div class="p-4 d-flex justify-content-between align-items-center" style="background: var(--surface-container-low); border-bottom: 1px solid var(--outline-variant);">
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-symbols-outlined text-outline">group</span>
                        <h5 class="fw-bold mb-0">Học viên trong lớp</h5>
                    </div>
                    <span class="badge rounded-pill fw-bold" style="background: var(--primary); font-size: 1rem; padding: 6px 12px;"><?= (int)$enrolled ?></span>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead class="bg-surface-container">
                            <tr>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-bottom: 1px solid var(--outline-variant);">#</th>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-bottom: 1px solid var(--outline-variant);">Họ tên</th>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-bottom: 1px solid var(--outline-variant);">Email / Điện thoại</th>
                                <th class="px-4 py-3 text-outline text-uppercase fw-bolder" style="font-size:0.75rem; letter-spacing:1px; border-bottom: 1px solid var(--outline-variant);">Ngày đăng ký</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($students as $i => $s): ?>
                            <tr style="border-bottom: 1px solid var(--surface-container-high);">
                                <td class="px-4 py-3 fw-bold text-outline"><?= (int)($i + 1) ?></td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-3">
                                        <?= renderAvatar($s['avatar'] ?? null, $s['full_name'], 40, '0.85rem', '', 'student') ?>
                                        <span class="fw-bold" style="color: var(--on-surface);"><?= e($s['full_name']) ?></span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="fw-medium" style="color: var(--on-surface-variant); font-size: 0.9rem;"><?= e($s['email']) ?></div>
                                    <div class="text-outline" style="font-size: 0.8rem;"><?= e($s['phone'] ?? '—') ?></div>
                                </td>
                                <td class="px-4 py-3 fw-medium text-outline"><?= formatDate($s['enrolled_at']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Cột phải -->
        <div class="col-lg-4" style="position: sticky; top: 20px; align-self: start; z-index: 100;">

            <!-- Ảnh đại diện lớp học -->
            <div class="card-custom p-4 border-0 mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-primary fs-4">image</span>
                    <h5 class="fw-bold mb-0">Ảnh đại diện</h5>
                </div>

                <!-- Hidden inputs -->
                <input type="hidden" name="image_preset" id="classImagePreset" value="<?= e($class['image'] ?? '') ?>">
                <input type="file" name="image_file" id="classImageFile" accept="image/jpeg,image/png,image/gif,image/webp" class="d-none">

                <?php
                $classImgSrc = !empty($class['image']) ? get_image($class['image']) : default_class_image();
                ?>
                <div class="rounded-3 overflow-hidden mb-3" style="height: 140px; background: var(--surface-container-high);">
                    <img id="classImagePreview" src="<?= e($classImgSrc) ?>" alt="Ảnh lớp học"
                         class="w-100 h-100 object-fit-cover" style="display: block;">
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1 fw-bold"
                            onclick="ImagePicker.open({
                                category: 'class',
                                lockCategory: true,
                                targetPresetInput: '#classImagePreset',
                                targetFileInput: '#classImageFile',
                                targetPreview: '#classImagePreview',
                                onSelect: function(item) {
                                    document.getElementById('classImagePreview').src = item.url;
                                }
                            })">
                        <span class="material-symbols-outlined fs-6 align-middle me-1">photo_library</span>
                        Chọn ảnh
                    </button>
                    <?php if (!empty($class['image'])): ?>
                    <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill fw-bold px-3"
                            onclick="ImagePicker.clear('#classImagePreview','#classImagePreset','#classImageFile','<?= default_class_image() ?>')"
                            title="Xóa ảnh, trở về mặc định">
                        <span class="material-symbols-outlined fs-6">delete</span>
                    </button>
                    <?php endif; ?>
                </div>
                <p class="text-outline fw-medium mt-2 mb-0" style="font-size: 0.78rem;">
                    Chọn ảnh minh họa cho lớp học từ thư viện hoặc tải lên.
                </p>
            </div>

            <!-- Trạng thái -->
            <div class="card-custom p-4 border-0 mb-4">
                <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-primary fs-4">toggle_on</span>
                    <h5 class="fw-bold mb-0">Trạng thái</h5>
                </div>

                <div class="d-flex flex-column gap-3 mb-4">
                    <?php
                    $statuses = [
                        'active' => ['label' => 'Đang hoạt động', 'icon' => 'play_circle', 'color' => 'var(--secondary)', 'bg' => 'var(--secondary-container)'],
                        'inactive' => ['label' => 'Tạm dừng', 'icon' => 'pause_circle', 'color' => 'var(--error)', 'bg' => 'rgba(186,26,26,0.1)'],
                        'completed'=> ['label' => 'Đã kết thúc', 'icon' => 'check_circle', 'color' => 'var(--tertiary)', 'bg' => 'var(--tertiary-container)']
                    ];
                    foreach ($statuses as $val => $meta):
                    ?>
                    <label class="form-check d-flex align-items-center gap-3 p-3 rounded-4 mb-0" 
                           style="border: 2px solid <?= $class['status'] === $val ? $meta['color'] : 'transparent' ?>; background: <?= $class['status'] === $val ? $meta['bg'] : 'var(--surface-container-low)' ?>; cursor: pointer; transition: all 0.2s;">
                        <input class="form-check-input mt-0" type="radio" name="status" value="<?= e($val) ?>" <?= $class['status'] === $val ? 'checked' : '' ?>
                               style="width: 20px; height: 20px; border-color: <?= $meta['color'] ?>;"
                               onchange="this.closest('form').querySelectorAll('label.form-check').forEach(l => {l.style.borderColor='transparent'; l.style.background='var(--surface-container-low)'}); this.closest('label').style.borderColor='<?= $meta['color'] ?>'; this.closest('label').style.background='<?= $meta['bg'] ?>';">
                        <div class="d-flex align-items-center gap-2" style="color: <?= $meta['color'] ?>">
                            <span class="material-symbols-outlined fs-5"><?= $meta['icon'] ?></span>
                            <span class="fw-bold"><?= $meta['label'] ?></span>
                        </div>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Nút Lưu -->
            <div class="card-custom p-4 border-0 mb-4 bg-primary-custom text-white shadow-lg text-center">
                <span class="material-symbols-outlined mb-2" style="font-size: 3rem; opacity: 0.8;">save</span>
                <h5 class="fw-bold mb-3 text-white">Lưu dữ liệu</h5>
                <button type="submit" class="btn btn-light rounded-pill w-100 py-3 fw-bold fs-6" style="color: var(--primary);">
                    Lưu Thay Đổi
                </button>
            </div>

            <!-- Thông tin nhanh -->
            <div class="card-custom p-4 border-0 mb-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-outline fs-5">info</span>
                    <h6 class="fw-bold mb-0">Thông tin lớp</h6>
                </div>
                <div class="d-flex flex-column gap-3" style="font-size: 0.95rem;">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-outline fw-medium">Mã lớp</span>
                        <strong class="text-on-surface">#<?= (int)$class['id'] ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-outline fw-medium">Sĩ số hiện tại</span>
                        <strong class="text-primary"><?= (int)$enrolled ?> / <?= (int)$class['max_students'] ?></strong>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-outline fw-medium">Ngày tạo</span>
                        <strong class="text-on-surface"><?= formatDate($class['created_at']) ?></strong>
                    </div>
                </div>
            </div>

            <!-- Xóa lớp -->
            <?php if ($enrolled == 0): ?>
            <div class="card-custom p-4 border-0" style="background: var(--error-container); border: 1px solid var(--error) !important;">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="material-symbols-outlined text-danger fs-4">warning</span>
                    <h6 class="fw-bold text-danger mb-0">Vùng nguy hiểm</h6>
                </div>
                <p class="mb-3 fw-medium" style="font-size: 0.85rem; color: #991b1b;">
                    Xóa lớp học này sẽ không thể hoàn tác. Hành động này xóa toàn bộ dữ liệu liên quan.
                </p>
                <form method="POST" action="<?= url("admin/classes/delete/{$class['id']}") ?>"
                      onsubmit="return confirm('Bạn chắc chắn muốn xóa lớp học «<?= e($class['name']) ?>»?')">
                    <?= csrfField() ?>
                    <button type="submit" class="btn btn-danger rounded-pill w-100 fw-bold d-flex align-items-center justify-content-center gap-2 py-2">
                        <span class="material-symbols-outlined fs-5">delete_forever</span> Xóa Lớp Học
                    </button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
</form>