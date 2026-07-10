<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-5">
    <div>
        <h2 class="fw-bolder text-primary-custom mb-1" style="font-size: 2.5rem; letter-spacing: -1px;">Thêm L?p h?c</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size: 1.1rem;">Kh?i t?o l?p h?c m?i và thi?t l?p l? trình gi?ng d?y.</p>
    </div>
    <a href="<?= url('admin/classes') ?>" class="btn px-4 py-3 fw-bold rounded-pill text-on-surface d-inline-flex align-items-center gap-2" style="background-color: var(--surface-container-high); border: none;">
        <span class="material-symbols-outlined fs-5">arrow_back</span> Quay l?i
    </a>
</div>

<form method="POST" action="<?= url('admin/classes/create') ?>">
    <?= csrfField() ?>

    <div class="row g-4">
        <!-- C?t trái -->
        <div class="col-lg-8">
            <!-- Thông tin co b?n -->
            <div class="card-custom p-5 border-0 mb-4">
                <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-primary fs-4">info</span>
                    <h5 class="fw-bold mb-0">Thông tin co b?n</h5>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold text-on-surface-variant mb-2">Tên l?p h?c <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control form-control-custom form-control-lg px-4"
                           placeholder="VD: A1-K01, IELTS-Advanced-01..."
                           value="<?= old('name') ?>" required>
                </div>

                <div class="row g-4 mb-2">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-on-surface-variant mb-2">Khóa h?c <span class="text-danger">*</span></label>
                        <select name="course_id" class="form-select form-select-lg form-control-custom px-4" required>
                            <option value="">— Ch?n khóa h?c —</option>
                            <?php foreach ($courses as $course): ?>
                            <option value="<?= $course['id'] ?>"
                                <?= old('course_id') == $course['id'] ? 'selected' : '' ?>>
                                <?= e($course['name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text mt-2 text-outline"><i class="fas fa-circle-info me-1"></i> L?p h?c s? thu?c chuong trình c?a khóa này.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-on-surface-variant mb-2">Giáo viên ph? trách</label>
                        <select name="teacher_id" class="form-select form-select-lg form-control-custom px-4">
                            <option value="">— Chua phân công —</option>
                            <?php foreach ($teachers as $teacher): ?>
                            <option value="<?= $teacher['id'] ?>"
                                <?= old('teacher_id') == $teacher['id'] ? 'selected' : '' ?>>
                                <?= e($teacher['full_name']) ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Phòng & L?ch h?c -->
            <div class="card-custom p-5 border-0">
                <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-primary fs-4">meeting_room</span>
                    <h5 class="fw-bold mb-0">Phòng h?c & L?ch h?c</h5>
                </div>

                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-on-surface-variant mb-2">Phòng h?c</label>
                        <input type="text" name="room" class="form-control form-control-custom form-control-lg px-4"
                               placeholder="VD: Phòng 101, T?ng 2..."
                               value="<?= old('room') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-on-surface-variant mb-2">Si s? t?i da</label>
                        <div class="input-group">
                            <input type="number" name="max_students" class="form-control form-control-custom form-control-lg border-0 ps-4"
                                   style="background: var(--surface-container-high);"
                                   min="1" max="200" value="<?= old('max_students', '30') ?>">
                            <span class="input-group-text border-0 fw-medium" style="background: var(--surface-container-high); padding-right: 20px;">h?c viên</span>
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label fw-bold text-on-surface-variant mb-2">L?ch h?c</label>
                    <div class="schedule-picker-v2 p-4 rounded-4" style="background: var(--surface-container-lowest); border: 1px solid rgba(195,201,176,.3);">
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold mb-3" style="font-size: .85rem; color: var(--outline);">CH?N NGÀY H?C TRONG TU?N</label>
                            <div class="d-flex flex-wrap gap-2" id="day-toggles">
                                <?php foreach(['Th? 2', 'Th? 3', 'Th? 4', 'Th? 5', 'Th? 6', 'Th? 7', 'Ch? nh?t'] as $day): 
                                      $shortDay = str_replace('Th? ', 'T', $day);
                                      if($shortDay === 'Ch? nh?t') $shortDay = 'CN';
                                ?>
                                <button type="button" class="btn day-toggle-btn rounded-pill fw-bold px-3 py-2" data-day="<?= $day ?>" style="background: var(--surface-container-high); color: var(--on-surface-variant); border: 1px solid transparent; font-size: .9rem; transition: all 0.2s;">
                                    <?= $shortDay ?>
                                </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div id="day-configs-container" class="d-flex flex-column gap-3 mb-4">
                            <!-- Day configs injected here by JS -->
                        </div>

                        <div class="pt-3 border-top d-flex align-items-center justify-content-between">
                            <div>
                                <span class="badge rounded-pill fw-bolder px-2 py-1 mb-2" style="background: var(--primary-container); color: var(--on-primary-container); font-size: .65rem;">XEM TRU?C L?CH H?C</span>
                                <p class="mb-0 fw-bold" id="schedule-preview" style="color: var(--primary); font-size: 1.05rem; line-height: 1.6;">Chua ch?n l?ch</p>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="schedule" id="schedule-input" value="<?= old('schedule') ?>">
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
    border: 1px solid rgba(195,201,176,.4);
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
    const order = {'Th? 2':2, 'Th? 3':3, 'Th? 4':4, 'Th? 5':5, 'Th? 6':6, 'Th? 7':7, 'Ch? nh?t':8};
    
    // Parse existing string
    const currentVal = scheduleInput.value;
    if (currentVal && currentVal.trim() !== '') {
        let rules = currentVal.split(';');
        rules.forEach(rule => {
            if (rule.trim() === '') return;
            let parts = rule.split('|');
            let daysPart = parts[0] ? parts[0].trim() : '';
            let timePart = parts[1] ? parts[1].trim() : '';
            
            let tStart = '18:00', tEnd = '20:00';
            if (timePart.includes('-')) {
                let tArr = timePart.split('-');
                tStart = tArr[0].trim();
                tEnd = tArr[1].trim();
            }
            
            Object.keys(order).forEach(day => {
                if (daysPart.includes(day) || daysPart.includes(day.replace('Th? ', '')) || (daysPart.includes('CN') && day === 'Ch? nh?t')) {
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
        
        dayConfigsContainer.innerHTML = '';
        if (activeDays.length === 0) {
            dayConfigsContainer.innerHTML = '<div class="text-center text-muted py-3" style="font-size: .9rem;"><span class="material-symbols-outlined fs-2 mb-2 opacity-50">calendar_month</span><br>Hãy b?m vào các Th? ? trên d? c?u hình ca h?c.</div>';
            schedulePreview.innerHTML = "<span class='text-muted fw-normal'>Chua ch?n ngày h?c</span>";
            scheduleInput.value = "";
            return;
        }
        
        let displayStrings = [];
        let timeToDays = {};
        
        activeDays.forEach(day => {
            let slots = scheduleData[day];
            
            let slotsHtml = slots.map((slot, index) => `
                <div class="time-slot-row d-flex align-items-center gap-3 mb-2">
                    <div class="d-flex align-items-center gap-2 flex-grow-1">
                        <span class="text-muted" style="font-size: .8rem;">T?</span>
                        <input type="time" class="form-control form-control-sm border-0 bg-transparent fw-bold p-0 text-center" style="width: 70px;" value="${slot.start}" onchange="updateTime('${day}', ${index}, 'start', this.value)">
                        <span class="text-muted" style="font-size: .8rem;">Ð?n</span>
                        <input type="time" class="form-control form-control-sm border-0 bg-transparent fw-bold p-0 text-center" style="width: 70px;" value="${slot.end}" onchange="updateTime('${day}', ${index}, 'end', this.value)">
                    </div>
                    <button type="button" class="btn btn-sm text-danger p-1" onclick="removeSlot('${day}', ${index})" title="Xóa ca này">
                        <span class="material-symbols-outlined fs-5">close</span>
                    </button>
                </div>
            `).join('');
            
            let cardHtml = `
            <div class="day-config-card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bolder mb-0 text-primary">${day}</h6>
                    <button type="button" class="btn btn-sm rounded-pill fw-bold" style="background: var(--primary-container); color: var(--on-primary-container); font-size: .75rem;" onclick="addSlot('${day}')">
                        + Thêm ca h?c
                    </button>
                </div>
                <div>${slotsHtml}</div>
            </div>`;
            dayConfigsContainer.insertAdjacentHTML('beforeend', cardHtml);
            
            let timesArr = [...new Set(slots.map(s => `${s.start} - ${s.end}`))].sort();
            let displayTimes = timesArr.map(t => `<span class="badge rounded-pill fw-bold" style="background: var(--surface-container-high); color: var(--on-surface); border: 1px solid var(--outline-variant); font-size: .8rem;">${t}</span>`).join(' <span class="opacity-50 mx-1">và</span> ');
            displayStrings.push(`<div class="mb-2"><b style="display:inline-block; width: 65px;">${day}:</b> ${displayTimes}</div>`);
            
            timesArr.forEach(tStr => {
                if(!timeToDays[tStr]) timeToDays[tStr] = [];
                timeToDays[tStr].push(day);
            });
        });
        
        schedulePreview.innerHTML = displayStrings.join('');
        
        let finalSaveParts = [];
        for (const [timeStr, days] of Object.entries(timeToDays)) {
            let shortDays = days.map(d => d.replace('Th? ', ''));
            let daysStr = "Th? " + shortDays.join(', ');
            daysStr = daysStr.replace('Th? Ch? nh?t', 'CN');
            finalSaveParts.push(`${daysStr} | ${timeStr}`);
        }
        scheduleInput.value = finalSaveParts.join(' ; ');
    }
    
    window.toggleDayBtn = function(day) {
        if (scheduleData[day]) {
            delete scheduleData[day];
        } else {
            scheduleData[day] = [{start: '18:00', end: '20:00'}];
        }
        render();
    };
    
    window.addSlot = function(day) {
        scheduleData[day].push({start: '18:00', end: '20:00'});
        render();
    };
    
    window.updateTime = function(day, index, type, val) {
        scheduleData[day][index][type] = val;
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
    
    render();
});
</script>
            </div>
        </div>

        <!-- C?t ph?i -->
        <div class="col-lg-4">
            <!-- Tr?ng thái -->
            <div class="card-custom p-4 border-0 mb-4">
                <div class="d-flex align-items-center gap-2 mb-4 pb-3 border-bottom" style="border-color: var(--outline-variant)!important;">
                    <span class="material-symbols-outlined text-primary fs-4">toggle_on</span>
                    <h5 class="fw-bold mb-0">Tr?ng thái</h5>
                </div>

                <div class="d-flex flex-column gap-3 mb-4">
                    <?php
                    $statuses = [
                        'active' => ['label' => 'Ðang ho?t d?ng', 'icon' => 'play_circle', 'color' => '#16a34a', 'bg' => '#dcfce7'],
                        'inactive' => ['label' => 'T?m d?ng', 'icon' => 'pause_circle', 'color' => '#d97706', 'bg' => '#fef3c7'],
                        'completed'=> ['label' => 'Ðã k?t thúc', 'icon' => 'check_circle', 'color' => '#4f46e5', 'bg' => '#e0e7ff']
                    ];
                    $oldStatus = old('status', 'active');
                    foreach ($statuses as $val => $meta):
                    ?>
                    <label class="form-check d-flex align-items-center gap-3 p-3 rounded-4 mb-0" 
                           style="border: 2px solid <?= $oldStatus === $val ? $meta['color'] : 'transparent' ?>; background: <?= $oldStatus === $val ? $meta['bg'] : 'var(--surface-container-low)' ?>; cursor: pointer; transition: all 0.2s;">
                        <input class="form-check-input mt-0" type="radio" name="status" value="<?= $val ?>" <?= $oldStatus === $val ? 'checked' : '' ?>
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

            <!-- Nút Luu -->
            <div class="card-custom p-4 border-0 mb-4 bg-primary-custom text-white shadow-lg text-center">
                <span class="material-symbols-outlined mb-2" style="font-size: 3rem; opacity: 0.8;">save</span>
                <h5 class="fw-bold mb-3 text-white">Luu d? li?u</h5>
                <button type="submit" class="btn btn-light rounded-pill w-100 py-3 fw-bold fs-6" style="color: var(--primary);">
                    T?o L?p h?c ngay
                </button>
            </div>

            <!-- Ghi chú -->
            <div class="card-custom p-4 border-0" style="background: rgba(217, 119, 6, 0.1);">
                <div class="d-flex gap-3 align-items-start">
                    <span class="material-symbols-outlined fs-4" style="color: #d97706;">lightbulb</span>
                    <div>
                        <h6 class="fw-bold mb-1" style="color: #b45309;">Luu ý</h6>
                        <p class="mb-0 fw-medium" style="font-size: 0.85rem; color: #92400e;">
                            Sau khi t?o l?p h?c thành công, b?n có th? chuy?n d?n <strong>Ghi danh</strong> d? phân b? h?c viên vào l?p này.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>