<?php
/**
 * Teacher - Form tạo bài kiểm tra
 * Hỗ trợ 3 loại: Standard / Listening / Reading
 * Mỗi loại có thể có nhiều Section, mỗi Section có câu hỏi riêng
 */
?>
<style>
/* ── Question/Section cards ── */
.section-card {
    background: white;
    border: 1.5px solid var(--outline-variant);
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 16px;
    position: relative;
}
.section-card .section-label {
    position: absolute; top: -12px; left: 16px;
    background: var(--secondary); color: white;
    font-weight: 800; font-size: .7rem;
    padding: 3px 14px; border-radius: 50px;
    letter-spacing: .5px;
}
.question-card {
    background: var(--surface-container-low);
    border: 1px solid rgba(195,201,176,.3);
    border-radius: 6px;
    padding: 16px;
    margin-bottom: 10px;
    position: relative;
}
.question-card .q-number {
    position: absolute; top: -10px; left: 14px;
    background: var(--primary); color: white;
    font-weight: 800; font-size: .65rem;
    padding: 2px 12px; border-radius: 50px;
}
.option-row { display:flex; align-items:center; gap:8px; margin-bottom:7px; }
.option-row input[type="text"] {
    flex:1; border:1px solid var(--outline-variant); border-radius:4px;
    padding:7px 12px; font-family:inherit; font-size:.875rem;
    transition:border-color .2s;
}
.option-row input[type="text"]:focus { border-color:var(--primary); outline:none; box-shadow:0 0 0 2px rgba(26,52,100,.1); }
.correct-radio { accent-color:var(--primary); width:17px; height:17px; cursor:pointer; flex-shrink:0; }
.remove-btn {
    width:28px; height:28px; border:none; border-radius:50%;
    background:rgba(186,26,26,.08); color:var(--error);
    display:flex; align-items:center; justify-content:center;
    cursor:pointer; transition:background .15s; flex-shrink:0; padding:0;
}
.remove-btn:hover { background:rgba(186,26,26,.18); }
.remove-btn .material-symbols-outlined { font-size:.9rem; }
/* Question type toggle */
.q-type-btn {
    display:inline-flex; align-items:center; gap:5px;
    padding:4px 12px; border-radius:50px; font-size:.75rem; font-weight:700;
    border:1.5px solid var(--outline-variant); background:white; cursor:pointer;
    color:var(--outline); transition:all .15s;
}
.q-type-btn:hover { border-color:var(--primary); color:var(--primary); }
.q-type-btn.active { border-color:var(--primary); background:var(--primary-container); color:var(--on-primary-container); }
/* Section type pills */
.sec-type-pill {
    display:inline-flex; align-items:center; gap:5px;
    padding:5px 14px; border-radius:50px; font-size:.78rem; font-weight:700;
    border:1.5px solid var(--outline-variant); background:white; cursor:pointer;
    color:var(--outline); transition:all .15s;
}
.sec-type-pill:hover { border-color:var(--primary); color:var(--primary); }
.sec-type-pill.active { border-color:var(--primary); background:var(--primary-container); color:var(--on-primary-container); }
</style>

<!-- Back -->
<nav class="mb-4">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>" class="text-decoration-none fw-medium text-outline d-inline-flex align-items-center gap-1" style="font-size:.9rem;">
        <span class="material-symbols-outlined fs-6">arrow_back</span> Quay lại danh sách
    </a>
</nav>

<h2 class="fw-bolder mb-1" style="font-size:1.8rem;letter-spacing:-.5px;">
    <span class="material-symbols-outlined fs-3 text-primary-custom align-middle me-2">add_circle</span>
    Tạo bài kiểm tra mới
</h2>
<p class="text-outline mb-4">Thiết lập thông tin, chọn loại bài và thêm nội dung.</p>

<?php if (!empty($errors)): ?>
<div class="alert alert-danger rounded-3 mb-4">
    <ul class="mb-0 ps-3"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form method="POST" action="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes/create') ?>" id="quizForm" enctype="multipart/form-data">

<!-- ── BƯỚC 1: Thông tin chung ── -->
<div class="card-custom mb-4">
    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
        <span class="material-symbols-outlined text-primary-custom fs-5">info</span>
        Thông tin chung
    </h5>
    <div class="row g-3">
        <div class="col-12 col-md-8">
            <label class="form-label fw-bold" style="font-size:.85rem;">Tiêu đề <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control form-control-custom"
                   placeholder="VD: Listening Test Unit 3 – A2 Level"
                   value="<?= e($old['title'] ?? '') ?>" required>
        </div>
        <div class="col-12">
            <label class="form-label fw-bold mb-2" style="font-size:.85rem;">
                Giao cho lớp <span class="text-danger">*</span>
                <span class="badge rounded-pill ms-1 fw-bold" style="background:var(--primary-container);color:var(--on-primary-container);font-size:.68rem;" id="classCountBadge">0 lớp</span>
            </label>
            <?php $selectedClassIds = $old['class_ids'] ?? []; ?>
            <div class="d-flex flex-wrap gap-2 p-3 rounded-3" style="background:var(--surface-container-low);border:1.5px solid var(--outline-variant);">
                <?php if (empty($classes)): ?>
                <p class="mb-0 fw-medium" style="font-size:.85rem;color:var(--outline);">Bạn chưa được phân công dạy lớp nào.</p>
                <?php else: ?>
                <?php foreach ($classes as $c): $checked = in_array($c['id'], $selectedClassIds); ?>
                <label class="class-pill d-flex align-items-center gap-2 px-3 py-2 rounded-pill fw-bold"
                       style="cursor:pointer;border:1.5px solid <?= $checked ? 'var(--primary)' : 'var(--outline-variant)' ?>;background:<?= $checked ? 'var(--primary-container)' : 'white' ?>;font-size:.82rem;transition:all .15s;"
                       onclick="togglePill(<?= $c['id'] ?>)">
                    <input type="checkbox" name="class_ids[]" value="<?= $c['id'] ?>"
                           id="cls_<?= $c['id'] ?>" class="d-none" <?= $checked ? 'checked' : '' ?>>
                    <span class="material-symbols-outlined cls-icon-<?= $c['id'] ?>" style="font-size:.9rem;"><?= $checked ? 'check_circle' : 'radio_button_unchecked' ?></span>
                    <?= e($c['name']) ?>
                </label>
                <?php endforeach; ?>
                <button type="button" onclick="toggleAllClasses()"
                        class="px-3 py-2 rounded-pill fw-bold"
                        style="border:1.5px dashed var(--outline-variant);background:transparent;color:var(--outline);font-size:.78rem;cursor:pointer;">
                    Chọn tất cả
                </button>
                <?php endif; ?>
            </div>
            <p class="fw-medium mt-1 mb-0" style="font-size:.72rem;color:var(--outline);">Bài kiểm tra xuất hiện cho học sinh cả lớp được chọn.</p>
        </div>
        <div class="col-12">
            <label class="form-label fw-bold" style="font-size:.85rem;">Mô tả (tuỳ chọn)</label>
            <textarea name="description" class="form-control form-control-custom" rows="2"
                      placeholder="Mô tả ngắn..."><?= e($old['description'] ?? '') ?></textarea>
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label fw-bold" style="font-size:.85rem;">Thời gian (phút)</label>
            <input type="number" name="duration_minutes" class="form-control form-control-custom"
                   value="<?= e($old['duration_minutes'] ?? '30') ?>" min="5" max="180">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label fw-bold" style="font-size:.85rem;">Số lần làm tối đa</label>
            <input type="number" name="max_attempts" class="form-control form-control-custom"
                   value="<?= e($old['max_attempts'] ?? '1') ?>" min="1" max="10">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label fw-bold" style="font-size:.85rem;">Điểm đạt (thang 10)</label>
            <input type="number" step="0.5" name="pass_score" class="form-control form-control-custom"
                   value="<?= e($old['pass_score'] ?? '5.0') ?>" min="0" max="10">
        </div>
        <div class="col-6 col-md-3">
            <label class="form-label fw-bold" style="font-size:.85rem;">Hạn nộp</label>
            <input type="datetime-local" name="due_date" class="form-control form-control-custom"
                   value="<?= e($old['due_date'] ?? '') ?>">
        </div>

        <!-- Toggle xem đáp án -->
        <div class="col-12">
            <div class="p-3 rounded-3 d-flex align-items-start gap-3"
                 style="background:var(--surface-container-low);border:1.5px solid var(--outline-variant);">
                <div class="form-check form-switch mb-0 mt-1">
                    <input class="form-check-input" type="checkbox" name="show_result" id="showResult" value="1"
                           style="width:2.5rem;height:1.3rem;accent-color:var(--primary);cursor:pointer;">
                </div>
                <div>
                    <label for="showResult" class="fw-bold mb-0" style="font-size:.9rem;cursor:pointer;">
                        <span class="material-symbols-outlined align-middle me-1" style="font-size:1rem;color:var(--primary);">visibility</span>
                        Cho phép học sinh xem lại đáp án sau khi nộp
                    </label>
                    <p class="mb-0 fw-medium" style="font-size:.78rem;color:var(--outline);margin-top:2px;">
                        Nếu bật, học sinh xem được từng câu đúng/sai sau khi hoàn thành.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── BƯỚC 3: Sections + Câu hỏi ── -->
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="fw-bold mb-0 d-flex align-items-center gap-2">
        <span class="material-symbols-outlined text-primary-custom fs-5">layers</span>
        Nội dung bài kiểm tra
        <span class="badge rounded-pill ms-1 fw-bold"
              style="background:var(--primary-container);color:var(--on-primary-container);font-size:.7rem;"
              id="totalCounter">0 câu</span>
    </h5>
    <button type="button" onclick="addSection()"
            class="btn rounded-pill px-3 py-2 fw-bold d-inline-flex align-items-center gap-1"
            style="background:var(--secondary-container);color:var(--on-secondary-container);font-size:.85rem;">
        <span class="material-symbols-outlined fs-6">add</span>
        <span id="addSectionLabel">Thêm Part/Section</span>
    </button>
</div>

<div id="sectionsContainer"></div>

<!-- Submit -->
<div class="d-flex justify-content-end gap-3 mt-4 pt-3" style="border-top:1px solid rgba(195,201,176,.2);">
    <a href="<?= url((currentRole() === 'admin' ? 'admin' : 'teacher') . '/quizzes') ?>"
       class="btn rounded-pill px-4 py-2 fw-bold"
       style="background:var(--surface-container-high);color:var(--on-surface-variant);">Huỷ bỏ</a>
    <button type="submit"
            class="btn rounded-pill px-5 py-2 fw-bold text-white d-inline-flex align-items-center gap-2"
            style="background:var(--primary);box-shadow:0 4px 15px rgba(26,52,100,.25);">
        <span class="material-symbols-outlined fs-6">save</span> Lưu bài kiểm tra
    </button>
</div>
</form>

<script>
let sectionIndex = 0;

// ── Thêm Section ──
function addSection() {
    const si = sectionIndex++;
    const container = document.getElementById('sectionsContainer');
    const div = document.createElement('div');
    div.className = 'section-card';
    div.id = `section_${si}`;
    div.innerHTML = buildSectionHTML(si);
    container.appendChild(div);
    updateSectionNumbers();
}

function buildSectionHTML(si) {
    return `
    <span class="section-label" id="secLabel_${si}">Part ${si + 1}</span>
    <div class="d-flex justify-content-between align-items-start mb-3 mt-1">
        <div class="flex-grow-1 me-3">
            <input type="text" name="sections[${si}][title]"
                   class="form-control form-control-custom mb-2"
                   placeholder="Tên Part (VD: Part 1 – Listening)">
            <textarea name="sections[${si}][instruction]" rows="1"
                      class="form-control form-control-custom"
                      placeholder="Hướng dẫn cho Part này (tuỳ chọn)..."
                      style="resize:none;"></textarea>
        </div>
        <button type="button" class="remove-btn ms-2" onclick="removeSection(${si})" title="Xóa Part">
            <span class="material-symbols-outlined">close</span>
        </button>
    </div>

    <!-- Chọn loại nội dung cho Part này -->
    <div class="d-flex gap-2 flex-wrap mb-3">
        <span class="fw-bold align-self-center" style="font-size:.75rem;color:var(--outline);">Loại Part:</span>
        <button type="button" onclick="setSectionType(${si},'none')" id="stype_${si}_none"
                class="sec-type-pill active">
            <span class="material-symbols-outlined" style="font-size:.85rem;">quiz</span> Câu hỏi thường
        </button>
        <button type="button" onclick="setSectionType(${si},'audio')" id="stype_${si}_audio"
                class="sec-type-pill">
            <span class="material-symbols-outlined" style="font-size:.85rem;">headphones</span> Bài nghe
        </button>
        <button type="button" onclick="setSectionType(${si},'text')" id="stype_${si}_text"
                class="sec-type-pill">
            <span class="material-symbols-outlined" style="font-size:.85rem;">menu_book</span> Bài đọc
        </button>
    </div>

    <input type="hidden" name="sections[${si}][content_type]" id="secType_${si}" value="none">
    <div id="secContent_${si}"></div>

    <!-- Câu hỏi -->
    <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
        <span class="fw-bold" style="font-size:.8rem;color:var(--outline);">
            <span class="material-symbols-outlined align-middle" style="font-size:.95rem;">help</span>
            Câu hỏi trong Part này
        </span>
        <button type="button" onclick="addQuestionToSection(${si})"
                class="btn btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1"
                style="background:rgba(26,52,100,.08);color:var(--primary);font-size:.78rem;">
            <span class="material-symbols-outlined" style="font-size:.9rem;">add</span> Thêm câu hỏi
        </button>
    </div>
    <div id="secQuestions_${si}"></div>
    `;
}

// ── Đổi loại nội dung từng section ──
function setSectionType(si, type) {
    document.getElementById('secType_' + si).value = type;
    ['none','audio','text'].forEach(t => {
        document.getElementById(`stype_${si}_${t}`)?.classList.toggle('active', t === type);
    });
    document.getElementById('secContent_' + si).innerHTML = buildSecContent(si, type);
}

function buildSecContent(si, type) {
    if (type === 'audio') {
        return `
        <div class="p-3 rounded-3 mb-2" style="background:rgba(26,52,100,.04);border:1px dashed var(--outline-variant);">
            <p class="fw-bold mb-2" style="font-size:.82rem;">
                <span class="material-symbols-outlined align-middle me-1" style="font-size:.95rem;color:var(--primary);">headphones</span>
                Link audio (YouTube hoặc Google Drive)
            </p>
            <input type="url" name="sections[${si}][audio_url]"
                   class="form-control form-control-custom mb-2"
                   placeholder="https://youtube.com/watch?v=... hoặc https://drive.google.com/file/d/...">
            <div class="d-flex align-items-center gap-3">
                <label class="fw-bold mb-0" style="font-size:.78rem;color:var(--outline);">Giới hạn nghe:</label>
                <input type="number" name="sections[${si}][audio_max_plays]"
                       class="form-control form-control-custom" min="0" max="99"
                       value="0" style="max-width:80px;font-size:.85rem;">
                <span style="font-size:.75rem;color:var(--outline);">lần &nbsp;(0 = không giới hạn)</span>
            </div>
        </div>`;
    }
    if (type === 'text') {
        return `
        <div class="p-3 rounded-3 mb-2" style="background:rgba(26,52,100,.04);border:1px dashed var(--outline-variant);">
            <p class="fw-bold mb-2" style="font-size:.82rem;">
                <span class="material-symbols-outlined align-middle me-1" style="font-size:.95rem;color:var(--primary);">article</span>
                Đoạn văn
            </p>
            <div class="d-flex gap-2 mb-2 flex-wrap">
                <button type="button" onclick="insertFormat(${si},'**','**')" class="btn btn-sm rounded-pill px-2 fw-bold" style="background:var(--surface-container-high);font-size:.75rem;"><b>B</b></button>
                <button type="button" onclick="insertFormat(${si},'*','*')" class="btn btn-sm rounded-pill px-2 fw-bold" style="background:var(--surface-container-high);font-size:.75rem;"><i>I</i></button>
                <button type="button" onclick="insertFormat(${si},'### ','')" class="btn btn-sm rounded-pill px-2 fw-bold" style="background:var(--surface-container-high);font-size:.75rem;">H3</button>
                <button type="button" onclick="insertFormat(${si},'\\n- ','')" class="btn btn-sm rounded-pill px-2 fw-bold" style="background:var(--surface-container-high);font-size:.75rem;">• List</button>
            </div>
            <textarea name="sections[${si}][content_text]" id="readingText_${si}" rows="8"
                      class="form-control form-control-custom"
                      placeholder="Nhập đoạn văn... Hỗ trợ **bold**, *italic*, ### Tiêu đề"></textarea>
        </div>`;
    }
    return '';
}

function insertFormat(si, before, after) {
    const ta = document.getElementById('readingText_' + si);
    if (!ta) return;
    const start = ta.selectionStart, end = ta.selectionEnd;
    ta.value = ta.value.substring(0, start) + before + ta.value.substring(start, end) + after + ta.value.substring(end);
    ta.focus();
    ta.selectionStart = start + before.length;
    ta.selectionEnd   = end + before.length;
}

function removeSection(si) {
    const el = document.getElementById('section_' + si);
    if (el) { el.remove(); updateSectionNumbers(); updateTotalCounter(); }
}

function updateSectionNumbers() {
    document.querySelectorAll('#sectionsContainer .section-card').forEach((card, i) => {
        const label = card.querySelector('[id^="secLabel_"]');
        if (label) label.textContent = 'Part ' + (i + 1);
    });
}

// ── Câu hỏi trong Section ──
let questionCounters = {};

function addQuestionToSection(si, text = '') {
    if (!questionCounters[si]) questionCounters[si] = 0;
    const qi = questionCounters[si]++;
    const container = document.getElementById('secQuestions_' + si);

    const card = document.createElement('div');
    card.className = 'question-card';
    card.id = `sq_${si}_${qi}`;
    card.innerHTML = `
        <span class="q-number">Câu ${qi + 1}</span>
        <div class="d-flex justify-content-between align-items-start mb-2 mt-1">
            <input type="text" name="sections[${si}][questions][${qi}][text]"
                   class="form-control form-control-custom flex-grow-1 me-2"
                   placeholder="Nội dung câu hỏi..." value="${escapeHtml(text)}" required>
            <button type="button" class="remove-btn" onclick="removeSecQuestion('${si}','${qi}')">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <!-- Loại câu hỏi -->
        <div class="d-flex align-items-center gap-2 mb-2">
            <span style="font-size:.72rem;font-weight:700;color:var(--outline);">Loại:</span>
            <button type="button" onclick="setQType(${si},${qi},'mcq')" id="qtype_${si}_${qi}_mcq" class="q-type-btn active">
                <span class="material-symbols-outlined" style="font-size:.8rem;">radio_button_checked</span> Trắc nghiệm
            </button>
            <button type="button" onclick="setQType(${si},${qi},'writing')" id="qtype_${si}_${qi}_writing" class="q-type-btn">
                <span class="material-symbols-outlined" style="font-size:.8rem;">edit_note</span> Viết tự luận
            </button>
        </div>
        <input type="hidden" name="sections[${si}][questions][${qi}][question_type]" id="qtype_val_${si}_${qi}" value="mcq">
        <!-- MCQ options -->
        <div id="mcq_area_${si}_${qi}" class="ps-1">
            <p class="fw-bold mb-2" style="font-size:.75rem;color:var(--outline);">
                <span class="material-symbols-outlined fs-6 align-middle me-1">radio_button_checked</span>
                Đáp án (radio = đáp án đúng):
            </p>
            <div id="secopts_${si}_${qi}"></div>
            <button type="button" onclick="addSecOption(${si},${qi})"
                    class="btn btn-sm rounded-pill px-3 py-1 mt-1 fw-medium d-inline-flex align-items-center gap-1"
                    style="background:rgba(26,52,100,.08);color:var(--primary);font-size:.75rem;">
                <span class="material-symbols-outlined" style="font-size:.85rem;">add</span> Thêm đáp án
            </button>
        </div>
        <!-- Writing fields (hidden by default) -->
        <div id="writing_area_${si}_${qi}" class="ps-1" style="display:none;">
            <div class="row g-2">
                <div class="col-md-4">
                    <label class="fw-bold mb-1" style="font-size:.75rem;color:var(--outline);">Số từ tối thiểu</label>
                    <input type="number" name="sections[${si}][questions][${qi}][min_words]"
                           class="form-control form-control-custom" min="0" value="150" placeholder="0">
                </div>
                <div class="col-12">
                    <label class="fw-bold mb-1" style="font-size:.75rem;color:var(--outline);">
                        Hình ảnh đề bài (tuỳ chọn)
                    </label>
                    <div class="d-flex gap-2 align-items-center flex-wrap">
                        <div>
                            <input type="file" name="img_upload[${si}_${qi}]" accept="image/*"
                                   style="font-size:.8rem;"
                                   onchange="previewQImg(this,'qimgprev_${si}_${qi}','qimgurl_${si}_${qi}')">
                            <p class="mb-0 mt-1" style="font-size:.68rem;color:var(--outline);">JPG/PNG/GIF/WEBP · tối đa 5MB</p>
                        </div>
                        <span style="font-size:.78rem;color:var(--outline);">hoặc</span>
                        <input type="url" name="sections[${si}][questions][${qi}][image_url]"
                               id="qimgurl_${si}_${qi}"
                               class="form-control form-control-custom flex-grow-1"
                               style="max-width:300px;"
                               placeholder="https://... (link Drive/URL)">
                    </div>
                    <div id="qimgprev_${si}_${qi}" class="mt-2"></div>
                </div>
            </div>
        </div>
    `;
    container.appendChild(card);

    // Mặc định 4 đáp án
    for (let i = 0; i < 4; i++) addSecOption(si, qi);
    renumberSecQuestions(si);
    updateTotalCounter();
}

// ── Toggle loại câu hỏi MCQ / Writing ──
function setQType(si, qi, type) {
    document.getElementById('qtype_val_' + si + '_' + qi).value = type;
    ['mcq','writing'].forEach(t => {
        document.getElementById('qtype_' + si + '_' + qi + '_' + t)?.classList.toggle('active', t === type);
    });
    const mcqArea     = document.getElementById('mcq_area_' + si + '_' + qi);
    const writingArea = document.getElementById('writing_area_' + si + '_' + qi);
    if (mcqArea)     mcqArea.style.display     = type === 'mcq'     ? '' : 'none';
    if (writingArea) writingArea.style.display  = type === 'writing' ? '' : 'none';
    // Disable required on MCQ inputs when writing mode
    if (mcqArea) {
        mcqArea.querySelectorAll('input[required]').forEach(i => { i.required = type === 'mcq'; });
    }
}

function addSecOption(si, qi) {
    const container = document.getElementById(`secopts_${si}_${qi}`);
    const oi = container.children.length;
    const labels = ['A','B','C','D','E','F','G','H'];

    const row = document.createElement('div');
    row.className = 'option-row';
    row.innerHTML = `
        <input type="radio" name="sections[${si}][questions][${qi}][options][${oi}][is_correct]"
               value="1" class="correct-radio"
               onclick="clearSecRadios(this,${si},${qi})">
        <span class="fw-bold" style="font-size:.78rem;color:var(--outline);min-width:18px;">${labels[oi] || oi+1}.</span>
        <input type="text" name="sections[${si}][questions][${qi}][options][${oi}][text]"
               placeholder="Đáp án ${labels[oi] || oi+1}..." required>
        <button type="button" class="remove-btn" onclick="this.parentElement.remove()">
            <span class="material-symbols-outlined">close</span>
        </button>
    `;
    container.appendChild(row);
}

function clearSecRadios(selected, si, qi) {
    document.getElementById(`secopts_${si}_${qi}`)
        .querySelectorAll('.correct-radio')
        .forEach(r => { if (r !== selected) r.checked = false; });
}

function removeSecQuestion(si, qi) {
    const el = document.getElementById(`sq_${si}_${qi}`);
    if (el) { el.remove(); renumberSecQuestions(si); updateTotalCounter(); }
}

function renumberSecQuestions(si) {
    const container = document.getElementById('secQuestions_' + si);
    if (!container) return;
    container.querySelectorAll('.question-card').forEach((card, i) => {
        const num = card.querySelector('.q-number');
        if (num) num.textContent = 'Câu ' + (i + 1);
    });
}

function updateTotalCounter() {
    const total   = document.querySelectorAll('#sectionsContainer .question-card').length;
    const writing = document.querySelectorAll('#sectionsContainer input[id^="qtype_val_"][value="writing"]').length;
    const mcq     = total - writing;
    let label = total + ' câu';
    if (writing > 0) label = mcq + ' trắc nghiệm + ' + writing + ' tự luận';
    document.getElementById('totalCounter').textContent = label;
}

function escapeHtml(t) {
    const d = document.createElement('div');
    d.textContent = t;
    return d.innerHTML;
}

// ── Preview ảnh upload writing question ──
function previewQImg(input, prevId, urlInputId) {
    const prev = document.getElementById(prevId);
    if (!prev) return;
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            prev.innerHTML = `<img src="${e.target.result}" class="rounded-3"
                style="max-height:140px;max-width:100%;object-fit:contain;border:1px solid var(--outline-variant);">`;
        };
        reader.readAsDataURL(input.files[0]);
        const urlEl = document.getElementById(urlInputId);
        if (urlEl) urlEl.value = '';
    } else {
        prev.innerHTML = '';
    }
}

// Thêm 1 section mặc định khi load
document.addEventListener('DOMContentLoaded', () => { addSection(); });

// ── Multi-class pill picker ──
function togglePill(classId) {
    const cb    = document.getElementById('cls_' + classId);
    const label = cb.closest('label');
    const icon  = label.querySelector('.cls-icon-' + classId);
    cb.checked = !cb.checked;
    if (cb.checked) {
        label.style.borderColor = 'var(--primary)';
        label.style.background  = 'var(--primary-container)';
        icon.textContent = 'check_circle';
    } else {
        label.style.borderColor = 'var(--outline-variant)';
        label.style.background  = 'white';
        icon.textContent = 'radio_button_unchecked';
    }
    updateClassCount();
}

function toggleAllClasses() {
    const cbs = document.querySelectorAll('input.d-none[name="class_ids[]"]');
    const allChecked = [...cbs].every(cb => cb.checked);
    cbs.forEach(cb => {
        const id = cb.value;
        if (cb.checked !== !allChecked) {
            cb.checked = !allChecked;
            const label = cb.closest('label');
            const icon  = label.querySelector('.cls-icon-' + id);
            if (!allChecked) {
                label.style.borderColor = 'var(--primary)';
                label.style.background  = 'var(--primary-container)';
                icon.textContent = 'check_circle';
            } else {
                label.style.borderColor = 'var(--outline-variant)';
                label.style.background  = 'white';
                icon.textContent = 'radio_button_unchecked';
            }
        }
    });
    updateClassCount();
}

function updateClassCount() {
    const n = document.querySelectorAll('input.d-none[name="class_ids[]"]:checked').length;
    const badge = document.getElementById('classCountBadge');
    if (badge) badge.textContent = n + ' lớp được chọn';
}

document.addEventListener('DOMContentLoaded', updateClassCount);
</script>