<?php
/**
 * Student - Làm bài kiểm tra (v2)
 * @var array $quiz
 * @var int $attemptCount
 */
$quiz = $quiz ?? [];
$skill = $quiz['skill_type'] ?? '';
$isTest = ($quiz['category'] ?? '') === 'test';
$duration = (int)($quiz['duration_minutes'] ?? 0);
$maxPlays = (int)($quiz['audio_max_plays'] ?? 0);
$isPracticeMode = $isPracticeMode ?? false;
?>

<style>
    /* Hide student dashboard layout elements on take quiz page to enter focus mode */
    #studentSidebar, .student-sidebar, .student-topbar, .topbar-toggle-btn, .sidebar-collapse-btn, .student-footer, .footer-custom {
        display: none !important;
    }
    
    /* Expand main wrapper to full width and height */
    #studentMainWrapper, .student-main-wrapper {
        margin-left: 0 !important;
        padding-left: 16px !important;
        padding-right: 16px !important;
        padding-top: 16px !important;
        padding-bottom: 12px !important;
        width: 100% !important;
        max-width: 100% !important;
    }

    /* Maximize container height by stripping outer layout padding/margin */
    .container, .container-fluid, main, .content, .py-4, .my-4 {
        padding-top: 0 !important;
        padding-bottom: 0 !important;
        margin-top: 0 !important;
        margin-bottom: 0 !important;
    }

    /* Sticky Topbar */
    .take-topbar {
        position: sticky;
        top: 0;
        z-index: 1020;
        background: var(--surface);
        padding-top: 10px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--outline-variant);
        margin-bottom: 16px !important;
    }

    /* Full height split screen layout */
    .take-container {
        display: flex;
        gap: 16px;
        height: calc(100vh - 120px);
        min-height: 650px;
    }
    .take-left {
        flex: 1.8;
        background: var(--surface-container-low);
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 12px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        overflow-y: auto;
    }
    .take-right {
        flex: 1;
        background: white;
        border: 1px solid var(--outline-variant);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }
    .embed-box {
        flex: 1;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid var(--outline-variant);
        background: white;
    }
    
    /* Tabs styling for Parts/Tasks */
    .nav-pills-custom {
        display: flex;
        gap: 8px;
        border-bottom: 2px solid var(--outline-variant);
        padding-bottom: 10px;
        margin-bottom: 16px;
    }
    .nav-pills-custom .nav-link {
        border-radius: 50px;
        padding: 6px 18px;
        font-weight: 700;
        font-size: 0.82rem;
        background: var(--surface-container-high);
        color: var(--on-surface-variant);
        border: 1px solid var(--outline-variant);
        transition: all 0.2s;
        cursor: pointer;
    }
    .nav-pills-custom .nav-link.active {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }

    /* Section & Question Card */
    .section-card {
        background: var(--surface-container-lowest);
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 16px;
    }
    .q-card {
        background: white;
        border: 1px solid var(--outline-variant);
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 12px;
    }
    .q-number-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 24px;
        border-radius: 50px;
        padding: 0 8px;
        background-color: var(--primary);
        color: white;
        font-weight: 700;
        font-size: 0.72rem;
        margin-right: 8px;
    }

    /* Question Inputs option label */
    .opt-label {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 8px 14px;
        border-radius: 6px;
        border: 1.5px solid var(--outline-variant);
        cursor: pointer;
        transition: all 0.15s;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 6px;
    }
    .opt-label:hover {
        border-color: var(--primary);
        background: rgba(26,52,100,0.03);
    }
    .opt-label.selected {
        border-color: var(--primary);
        background-color: var(--primary-container);
        color: var(--on-primary-container);
    }
    .opt-label input {
        accent-color: var(--primary);
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    /* Timer styles */
    .timer-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-family: monospace;
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--primary);
        padding: 6px 14px;
        border-radius: 50px;
        background: var(--primary-container);
        border: 1px solid var(--primary);
    }
    .timer-badge.warning {
        color: var(--error);
        background: rgba(186,26,26,0.1);
        border-color: var(--error);
        animation: pulse 1s infinite;
    }
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.6; }
    }

    /* Writing Textarea */
    .writing-area {
        width: 100%;
        min-height: 380px;
        border: 1.5px solid var(--outline-variant);
        border-radius: 8px;
        padding: 16px;
        font-size: 0.95rem;
        line-height: 1.7;
        resize: vertical;
    }
    .writing-area:focus {
        border-color: var(--primary);
        outline: none;
        box-shadow: 0 0 0 3px rgba(26,52,100,0.08);
    }
    .word-count-bar {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--outline);
    }
</style>

<?php if ($isPracticeMode): ?>
<div class="alert alert-warning d-flex align-items-center gap-2 rounded-4 border-0 shadow-sm mb-3" style="background:#FFF3E0;color:#8a5a00;">
    <span class="material-symbols-outlined">info</span>
    <div>
        <strong>Chế độ Luyện tập lại.</strong> Bạn đã dùng hết lượt làm chính thức của bài này.
        Bạn vẫn có thể xem lại đề và luyện tập tự do — điểm lần này <u>sẽ không</u> tính vào kết quả/điểm chính thức của lớp.
    </div>
</div>
<?php endif; ?>

<!-- Sticky Top bar -->
<div class="take-topbar d-flex justify-content-between align-items-center mb-4 gap-3 flex-wrap">
    <div class="d-flex align-items-center gap-3">
        <div>
            <h4 class="fw-bold text-dark m-0">
                <?php if ($skill === 'listening'): ?>🎧 Listening
                <?php elseif ($skill === 'reading'): ?>📖 Reading
                <?php else: ?>✍️ Writing<?php endif; ?>
                : <?= e($quiz['title']) ?>
            </h4>
            <div class="text-secondary small mt-1">
                <span class="material-symbols-outlined align-middle fs-6 me-1">assignment</span>
                Số câu hỏi: <strong><?= $skill === 'writing' ? (int)($quiz['writing_task_count'] ?? 1) . ' Tasks' : (int)($quiz['total_questions'] ?? 0) . ' Câu' ?></strong>
            </div>
        </div>
    </div>
    
    <div class="d-flex align-items-center gap-3">
        <?php if ($isTest && $duration > 0): ?>
            <div class="timer-badge" id="timerContainer">
                <span class="material-symbols-outlined align-middle fs-5">schedule</span>
                <span id="timerText">--:--</span>
            </div>
        <?php endif; ?>

        <?php if ($skill !== 'writing'): ?>
            <!-- Progress Navigator Dropdown -->
            <div class="dropdown" id="progressDropdownWrapper">
                <button class="btn btn-outline-primary dropdown-toggle rounded-pill px-3 py-2 fw-bold d-flex align-items-center gap-1 shadow-sm" type="button" id="progressDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false" data-bs-auto-close="outside">
                    <span class="material-symbols-outlined fs-5">assignment_turned_in</span>
                    Tiến trình: <span id="progressCompletedCount">0</span>/<span id="progressTotalCount">0</span>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-3 shadow" aria-labelledby="progressDropdownBtn" style="width: 290px; max-height: 400px; overflow-y: auto; border-radius: 12px; border-color: var(--outline-variant);">
                    <h6 class="fw-bold mb-3 pb-2 border-bottom text-dark d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined text-primary fs-5">fact_check</span>
                        Tiến trình làm bài
                    </h6>
                    <div class="d-flex flex-wrap gap-2" id="progressGrid">
                        <!-- Javascript will dynamically populate question buttons here -->
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <button type="button" onclick="confirmQuizSubmit()" class="btn btn-success rounded-pill px-4 py-2 fw-bold d-flex align-items-center gap-1 shadow-sm">
            <span class="material-symbols-outlined fs-5">send</span> Nộp bài
        </button>
    </div>
</div>

<form id="takeQuizForm" method="POST" action="<?= url('student/quizzes/' . $quiz['id'] . '/submit') ?>">
    <?= csrfField() ?>
    <div class="take-container">
        
        <!-- Left Pane: PDF Exam paper & Audio -->
        <div class="take-left shadow-sm">
            <h6 class="fw-bold m-0 d-flex align-items-center gap-2 border-bottom pb-2">
                <span class="material-symbols-outlined text-primary">picture_as_pdf</span> Tài liệu đề thi
            </h6>

            <?php if (has_valid_pdf($quiz['pdf_url'] ?? '')): ?>
                <div class="embed-box">
                    <iframe src="<?= url($quiz['pdf_url']) ?>#toolbar=1" width="100%" height="100%" style="border:none;"></iframe>
                </div>
            <?php else: ?>
                <div class="border border-dashed rounded-4 p-4 text-center bg-light my-auto">
                    <span class="material-symbols-outlined text-warning mb-2" style="font-size: 2.5rem;">file_present</span>
                    <h6 class="fw-bold text-dark mb-1">Chưa có file đề thi PDF</h6>
                    <p class="text-muted small mb-0">Tài liệu đề thi chưa được tải lên hoặc file không khả dụng. Vui lòng liên hệ giáo viên bộ môn để được hỗ trợ cập nhật đề bài.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Right Pane: Answer forms -->
        <div class="take-right shadow-sm">
            
            <?php if ($skill === 'listening' && !empty($quiz['audio_url'])): ?>
                <div class="bg-light p-3 rounded-3 border mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="fw-bold small text-warning">🔊 Audio Player:</label>
                        <?php if ($maxPlays > 0): ?>
                            <span class="badge bg-secondary rounded-pill small" id="audioPlaysBadge">Số lần phát: 0 / <?= $maxPlays ?></span>
                        <?php endif; ?>
                    </div>
                    <audio id="listeningAudio" src="<?= url($quiz['audio_url']) ?>" controls class="w-100"></audio>
                </div>
            <?php endif; ?>
            
            <?php if ($skill === 'writing'): ?>
                <!-- Writing Tasks Sheets -->
                <div class="nav-pills-custom">
                    <?php 
                    $taskCount = (int)($quiz['writing_task_count'] ?? 1);
                    for ($t = 1; $t <= $taskCount; $t++): ?>
                        <div class="nav-link <?= $t === 1 ? 'active' : '' ?>" id="tabBtn_task_<?= $t ?>" onclick="switchTab('task', <?= $t ?>, <?= $taskCount ?>)">
                            Task <?= $t ?>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="flex-grow-1 overflow-auto pe-1">
                    <?php for ($t = 1; $t <= $taskCount; $t++): ?>
                        <div class="tab-content-panel <?= $t === 1 ? '' : 'd-none' ?>" id="tabContent_task_<?= $t ?>">
                            <h6 class="fw-bold text-dark mb-2">Bài làm Task <?= $t ?>:</h6>
                            <textarea name="writing[<?= $t ?>]" id="writingArea_<?= $t ?>" class="writing-area mb-2" placeholder="Viết câu trả lời của bạn tại đây..." oninput="updateWordCount(<?= $t ?>)"></textarea>
                            <div class="word-count-bar">
                                <span class="material-symbols-outlined align-middle fs-6 me-1">format_list_numbered</span>
                                Số lượng từ: <strong id="wordCountText_<?= $t ?>">0</strong> từ
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

            <?php else: ?>
                <!-- Listening / Reading Answer Sheet -->
                <div class="nav-pills-custom">
                    <?php 
                    $parts = $quiz['parts'] ?? [];
                    foreach ($parts as $pi => $part): ?>
                        <div class="nav-link <?= $pi === 0 ? 'active' : '' ?>" id="tabBtn_part_<?= $part['id'] ?>" onclick="switchTab('part', <?= $part['id'] ?>, null)">
                            Part <?= $pi + 1 ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="flex-grow-1 overflow-auto pe-1" id="answersFormContainer">
                    <?php 
                    $globalQuestionNumber = 0;
                    foreach ($parts as $pi => $part): ?>
                        <div class="tab-content-panel <?= $pi === 0 ? '' : 'd-none' ?>" id="tabContent_part_<?= $part['id'] ?>">
                            <?php foreach ($part['sections'] as $section): ?>
                                <div class="section-card p-3 mb-3 border rounded-3 bg-white">
                                    <div class="fw-bold text-dark border-bottom pb-1 mb-3" style="font-size: 0.95rem;">
                                        <?= e($section['title']) ?>
                                    </div>
                                    
                                    <div class="d-flex flex-column gap-2">
                                        <?php 
                                        $qCount = (int)$section['question_count'];
                                        $type = $section['question_type'];
                                        $optCount = (int)($section['option_count'] ?? 4);

                                        if ($type === 'mcq_multiple'): 
                                            $startQ = $globalQuestionNumber + 1;
                                            $endQ = $globalQuestionNumber + $qCount;
                                            $globalQuestionNumber += $qCount;
                                        ?>
                                            <div class="q-card p-3 border rounded-3 bg-light mb-2">
                                                <div class="fw-bold text-dark mb-2" style="font-size: 0.85rem;">
                                                    <span class="q-number-badge m-0 me-1" style="min-width: 22px; height: 22px; border-radius: 50px; padding: 0 6px; font-size: 0.7rem;"><?= $startQ ?>-<?= $endQ ?></span>
                                                    Chọn đúng <?= $qCount ?> đáp án cho các câu <?= $startQ ?> - <?= $endQ ?>:
                                                </div>
                                                
                                                <div class="mcq-multi-opts-container d-flex flex-wrap gap-2" data-section="<?= $section['id'] ?>" data-start="<?= $startQ ?>" data-limit="<?= $qCount ?>">
                                                    <?php for ($o = 0; $o < $optCount; $o++): 
                                                        $char = chr(65 + $o);
                                                    ?>
                                                        <label class="opt-label m-0 py-1 px-3" style="font-size: 0.8rem;" onclick="toggleCheckbox(event, this)">
                                                            <input type="checkbox" value="<?= $char ?>">
                                                            <?= $char ?>
                                                        </label>
                                                    <?php endfor; ?>
                                                </div>
                                                
                                                <div class="hidden-mcq-group-inputs" id="mcqGroupInputs_<?= $section['id'] ?>">
                                                    <?php for ($i = 0; $i < $qCount; $i++): ?>
                                                        <input type="hidden" data-qnum="<?= $startQ + $i ?>" name="answers[<?= $section['id'] ?>][<?= $startQ + $i ?>]" id="hiddenMcq_<?= $section['id'] ?>_<?= $startQ + $i ?>" class="hidden-mcq-multi" data-index="<?= $i ?>">
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        <?php else: ?>
                                            <?php 
                                            for ($q = 1; $q <= $qCount; $q++): 
                                                $globalQuestionNumber++;
                                            ?>
                                                <div class="d-flex align-items-center justify-content-between gap-3 py-2 border-bottom flex-wrap" style="border-bottom-style: dashed !important; border-bottom-color: rgba(0,0,0,0.08) !important;">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="q-number-badge m-0" style="width: 22px; height: 22px; font-size: 0.7rem;"><?= $globalQuestionNumber ?></span>
                                                        <span class="fw-bold text-secondary small">Câu <?= $globalQuestionNumber ?></span>
                                                    </div>

                                                    <?php if ($type === 'mcq_single'): ?>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <?php for ($o = 0; $o < $optCount; $o++): 
                                                                $char = chr(65 + $o);
                                                            ?>
                                                                <label class="opt-label m-0 py-1 px-3" style="font-size: 0.8rem;" onclick="selectRadio(this)">
                                                                    <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $section['id'] ?>][<?= $q ?>]" value="<?= $char ?>">
                                                                    <?= $char ?>
                                                                </label>
                                                            <?php endfor; ?>
                                                        </div>

                                                    <?php elseif ($type === 'true_false_ng'): ?>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <?php foreach (['TRUE', 'FALSE', 'NOT GIVEN'] as $opt): ?>
                                                                <label class="opt-label m-0 py-1 px-2" style="font-size: 0.75rem;" onclick="selectRadio(this)">
                                                                    <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $section['id'] ?>][<?= $q ?>]" value="<?= $opt ?>">
                                                                    <?= e(ucfirst(strtolower($opt))) ?>
                                                                </label>
                                                            <?php endforeach; ?>
                                                        </div>

                                                    <?php elseif ($type === 'yes_no_ng'): ?>
                                                        <div class="d-flex flex-wrap gap-2">
                                                            <?php foreach (['YES', 'NO', 'NOT GIVEN'] as $opt): ?>
                                                                <label class="opt-label m-0 py-1 px-2" style="font-size: 0.75rem;" onclick="selectRadio(this)">
                                                                    <input type="radio" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $section['id'] ?>][<?= $q ?>]" value="<?= $opt ?>">
                                                                    <?= e(ucfirst(strtolower($opt))) ?>
                                                                </label>
                                                            <?php endforeach; ?>
                                                        </div>

                                                    <?php else: ?>
                                                        <div class="flex-grow-1" style="max-width: 250px;">
                                                            <input type="text" data-qnum="<?= $globalQuestionNumber ?>" name="answers[<?= $section['id'] ?>][<?= $q ?>]" class="form-control form-control-sm border-0 border-bottom bg-transparent rounded-0 shadow-none px-2" placeholder="Gõ câu trả lời của bạn..." oninput="updateProgress()" style="border-bottom: 1.5px solid var(--outline-variant) !important; font-size: 0.85rem;">
                                                        </div>
                                                    <?php endif; ?>
                                                </div>
                                            <?php endfor; ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <!-- Progress summary -->
            <?php if ($skill !== 'writing'): ?>
                <div class="mt-3 p-3 rounded bg-light border d-flex justify-content-between align-items-center">
                    <span class="fw-bold small">Tiến trình làm bài:</span>
                    <span class="badge bg-secondary rounded-pill fw-bold" id="quizAnswersProgress">Đã trả lời: 0 / <?= (int)$quiz['total_questions'] ?> câu</span>
                </div>
            <?php endif; ?>
        </div>
    </div>
</form>

<script>
    // Tab switching
    function switchTab(type, id, total) {
        if (type === 'task') {
            for (let i = 1; i <= total; i++) {
                document.getElementById(`tabBtn_task_${i}`).classList.toggle('active', i === id);
                document.getElementById(`tabContent_task_${i}`).classList.toggle('d-none', i !== id);
            }
        } else {
            // Part tab
            document.querySelectorAll('.nav-pills-custom .nav-link').forEach(btn => {
                const btnId = btn.id.replace('tabBtn_part_', '');
                btn.classList.toggle('active', parseInt(btnId) === id);
            });
            document.querySelectorAll('[id^="tabContent_part_"]').forEach(pane => {
                const paneId = pane.id.replace('tabContent_part_', '');
                pane.classList.toggle('d-none', parseInt(paneId) !== id);
            });
        }
    }

    // Radio button styling toggle
    function selectRadio(label) {
        const input = label.querySelector('input[type="radio"]');
        const name = input.name;
        
        // Unselect others with same name
        document.querySelectorAll(`input[name="${name}"]`).forEach(inp => {
            inp.closest('.opt-label').classList.remove('selected');
        });

        label.classList.add('selected');
        input.checked = true;
        updateProgress();
    }

    // Checkbox styling toggle
    function toggleCheckbox(event, label) {
        const input = label.querySelector('input[type="checkbox"]');
        const container = label.closest('.mcq-multi-opts-container');
        const limit = parseInt(container.dataset.limit) || 2;

        if (event.target.tagName === 'INPUT') {
            // Clicked directly on the checkbox - browser already toggled input.checked
            const checkedCount = container.querySelectorAll('input[type="checkbox"]:checked').length;
            if (checkedCount > limit) {
                // Exceeded limit - undo the browser toggle
                input.checked = false;
                alert(`Bạn chỉ được phép chọn tối đa ${limit} đáp án.`);
                event.stopPropagation();
                return;
            }
            label.classList.toggle('selected', input.checked);
            updateMultiChoiceHidden(input);
            return;
        }

        // Clicked on label body - toggle manually
        const checkedCount = container.querySelectorAll('input[type="checkbox"]:checked').length;
        if (!input.checked && checkedCount >= limit) {
            alert(`Bạn chỉ được phép chọn tối đa ${limit} đáp án.`);
            return;
        }

        input.checked = !input.checked;
        label.classList.toggle('selected', input.checked);
        updateMultiChoiceHidden(input);
    }

    // MCQ Multiple hidden sync
    function updateMultiChoiceHidden(checkbox) {
        const container = checkbox.closest('.mcq-multi-opts-container');
        const sectionId = container.dataset.section;
        const limit = parseInt(container.dataset.limit) || 2;

        const selectedVals = Array.from(container.querySelectorAll('input[type="checkbox"]:checked')).map(cb => cb.value);
        
        const groupContainer = document.getElementById(`mcqGroupInputs_${sectionId}`);
        if (groupContainer) {
            const hiddenInputs = groupContainer.querySelectorAll('.hidden-mcq-multi');
            hiddenInputs.forEach((hiddenInput, index) => {
                hiddenInput.value = selectedVals[index] || '';
            });
        }
        
        updateProgress();
    }

    // Audio player plays count tracker and test mode controls
    let playsCount = 0;
    const maxAudioPlays = <?= $maxPlays ?>;
    const audioEl = document.getElementById('listeningAudio');

    if (audioEl) {
        const isTestMode = <?= $isTest ? 'true' : 'false' ?>;
        
        if (isTestMode) {
            // Auto play on load or gesture
            const startPlaying = () => {
                if (audioEl.src !== '') {
                    audioEl.play().catch(err => {
                        console.log("Autoplay waiting for user gesture...");
                    });
                }
            };
            startPlaying();
            document.addEventListener('click', startPlaying, { once: true });
            document.addEventListener('keydown', startPlaying, { once: true });

            // Prevent pausing
            audioEl.addEventListener('pause', function(e) {
                if (audioEl.currentTime < audioEl.duration && audioEl.src !== '') {
                    audioEl.play();
                }
            });

            // Prevent seeking (rewind/fast-forward)
            let lastTime = 0;
            audioEl.addEventListener('timeupdate', function() {
                if (!audioEl.seeking) {
                    lastTime = audioEl.currentTime;
                }
            });
            audioEl.addEventListener('seeking', function() {
                const delta = audioEl.currentTime - lastTime;
                if (Math.abs(delta) > 1.5) {
                    audioEl.currentTime = lastTime;
                }
            });
        }

        if (maxAudioPlays > 0) {
            audioEl.addEventListener('ended', function() {
                playsCount++;
                const badge = document.getElementById('audioPlaysBadge');
                if (badge) {
                    badge.textContent = `Số lần phát: ${playsCount} / ${maxAudioPlays}`;
                }

                if (playsCount >= maxAudioPlays) {
                    audioEl.pause();
                    audioEl.src = '';
                    audioEl.load();
                    
                    if (badge) {
                        badge.className = 'badge bg-danger rounded-pill small';
                        badge.textContent = 'Đã hết lượt nghe';
                    }
                }
            });
        }
    }

    // Word counter for Writing Tasks
    function updateWordCount(taskId) {
        const textarea = document.getElementById(`writingArea_${taskId}`);
        const wordsText = document.getElementById(`wordCountText_${taskId}`);
        const text = textarea.value.trim();
        
        if (text === '') {
            wordsText.textContent = '0';
            return;
        }

        const count = text.split(/\s+/).filter(word => word.length > 0).length;
        wordsText.textContent = count;
    }

    // Initialize Progress Navigator Dropdown Grid
    function initProgressGrid() {
        const totalQ = <?= (int)($quiz['total_questions'] ?? 0) ?>;
        const grid = document.getElementById('progressGrid');
        if (!grid || totalQ === 0) return;

        grid.innerHTML = '';
        for (let i = 1; i <= totalQ; i++) {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.id = `progressBtn_${i}`;
            btn.className = 'btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center fw-bold';
            btn.style.width = '38px';
            btn.style.height = '38px';
            btn.style.fontSize = '0.85rem';
            btn.style.borderRadius = '8px';
            btn.textContent = i;
            btn.onclick = function() {
                jumpToQuestion(i);
            };
            grid.appendChild(btn);
        }
    }

    // Scroll to the specific question
    function jumpToQuestion(qNum) {
        // Find input with data-qnum
        const el = document.querySelector(`[data-qnum="${qNum}"]`);
        if (el) {
            // Find parent tab content panel (Part tab) to auto switch if it's hidden
            const tabContent = el.closest('.tab-content-panel');
            if (tabContent && tabContent.classList.contains('d-none')) {
                const match = tabContent.id.match(/tabContent_part_(\d+)/);
                if (match) {
                    const partId = parseInt(match[1]);
                    switchTab('part', partId, null);
                }
            }

            // Find closest parent wrapper to highlight or scroll to
            const parent = el.closest('.py-2') || el.closest('.q-card') || el;
            parent.scrollIntoView({ behavior: 'smooth', block: 'center' });
            
            // Focus if it's text input
            if (el.type === 'text') {
                el.focus();
            } else {
                // Highlight the group visually for a brief moment
                parent.style.backgroundColor = 'rgba(22, 83, 142, 0.1)';
                parent.style.transition = 'background-color 0.3s ease';
                setTimeout(() => {
                    parent.style.backgroundColor = '';
                }, 1500);
            }
        }
    }

    // Answer sheet progress count & dropdown coloring
    function updateProgress() {
        const totalQ = <?= (int)($quiz['total_questions'] ?? 0) ?>;
        if (totalQ === 0) return;

        // Store which question numbers are answered
        const answeredMap = {};

        // 1. Text inputs
        document.querySelectorAll('#answersFormContainer input[type="text"][data-qnum]').forEach(input => {
            const qNum = parseInt(input.getAttribute('data-qnum'));
            if (input.value.trim() !== '') {
                answeredMap[qNum] = true;
            }
        });

        // 2. Checked radio inputs
        document.querySelectorAll('#answersFormContainer input[type="radio"][data-qnum]:checked').forEach(radio => {
            const qNum = parseInt(radio.getAttribute('data-qnum'));
            answeredMap[qNum] = true;
        });

        // 3. Hidden MCQ Multi inputs
        document.querySelectorAll('input[id^="hiddenMcq_"][data-qnum]').forEach(hidden => {
            const qNum = parseInt(hidden.getAttribute('data-qnum'));
            if (hidden.value !== '') {
                answeredMap[qNum] = true;
            }
        });

        // Update counts
        let answeredCount = 0;
        for (let i = 1; i <= totalQ; i++) {
            const btn = document.getElementById(`progressBtn_${i}`);
            if (btn) {
                if (answeredMap[i]) {
                    answeredCount++;
                    btn.classList.remove('btn-outline-secondary');
                    btn.classList.add('btn-success', 'text-white');
                } else {
                    btn.classList.remove('btn-success', 'text-white');
                    btn.classList.add('btn-outline-secondary');
                }
            }
        }

        // Update badge and text
        const badgeSpan = document.getElementById('progressCompletedCount');
        if (badgeSpan) badgeSpan.textContent = answeredCount;
        
        const badgeSpanTotal = document.getElementById('progressTotalCount');
        if (badgeSpanTotal) badgeSpanTotal.textContent = totalQ;

        const progressBadge = document.getElementById('quizAnswersProgress');
        if (progressBadge) {
            progressBadge.textContent = `Đã trả lời: ${answeredCount} / ${totalQ} câu`;
        }
    }

    // Call init on DOM load & attach change listeners
    document.addEventListener('DOMContentLoaded', () => {
        initProgressGrid();
        
        // Listen to all text input events
        document.querySelectorAll('#answersFormContainer input[type="text"]').forEach(input => {
            input.addEventListener('input', updateProgress);
        });

        // Listen to all radio changes
        document.querySelectorAll('#answersFormContainer input[type="radio"]').forEach(radio => {
            radio.addEventListener('change', updateProgress);
        });

        // Listen to all checkbox changes (MCQ multiple)
        document.querySelectorAll('.mcq-multi-opts-container input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', updateProgress);
        });

        updateProgress();
    });

    // Countdown Timer for Test
    const isTestMode = <?= $isTest ? 'true' : 'false' ?>;
    const durationMinutes = <?= $duration ?>;

    if (isTestMode && durationMinutes > 0) {
        const endTimeKey = `quiz_end_time_<?= $quiz['id'] ?>`;
        let endTime = sessionStorage.getItem(endTimeKey);
        
        if (!endTime) {
            endTime = Date.now() + durationMinutes * 60 * 1000;
            sessionStorage.setItem(endTimeKey, endTime);
        } else {
            endTime = parseInt(endTime);
        }

        const timerText = document.getElementById('timerText');
        const timerContainer = document.getElementById('timerContainer');

        const timerInterval = setInterval(function() {
            const remaining = endTime - Date.now();
            
            if (remaining <= 0) {
                clearInterval(timerInterval);
                sessionStorage.removeItem(endTimeKey);
                alert('Thời gian làm bài đã kết thúc! Hệ thống tự động nộp bài.');
                document.getElementById('takeQuizForm').submit();
                return;
            }

            const totalSeconds = Math.floor(remaining / 1000);
            const m = Math.floor(totalSeconds / 60);
            const s = totalSeconds % 60;
            
            timerText.textContent = `${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;

            // Warn when <= 60 seconds
            if (totalSeconds <= 60) {
                timerContainer.classList.add('warning');
            }
        }, 1000);
    }

    // Confirm Submission
    function confirmQuizSubmit() {
        // Warning if questions left blank (L/R)
        const skill = '<?= $skill ?>';
        if (skill !== 'writing') {
            let total = <?= (int)($quiz['total_questions'] ?? 0) ?>;
            let answered = 0;
            
            document.querySelectorAll('#answersFormContainer select').forEach(select => {
                if (select.value) answered++;
            });
            document.querySelectorAll('#answersFormContainer input[type="text"]').forEach(input => {
                if (input.value.trim() !== '') answered++;
            });
            const radioGroups = {};
            document.querySelectorAll('#answersFormContainer input[type="radio"]:checked').forEach(radio => {
                radioGroups[radio.name] = true;
            });
            answered += Object.keys(radioGroups).length;
            document.querySelectorAll('input[id^="hiddenMcq_"]').forEach(hidden => {
                if (hidden.value !== '') answered++;
            });

            if (answered < total) {
                if (!confirm(`Bạn còn bỏ sót ${total - answered} câu hỏi chưa trả lời. Vẫn muốn nộp bài chứ?`)) {
                    return;
                }
            } else {
                if (!confirm('Bạn đã hoàn thành toàn bộ bài làm. Xác nhận nộp bài?')) return;
            }
        } else {
            // Writing confirmation
            if (!confirm('Xác nhận hoàn tất và nộp bài viết luận?')) return;
        }

        // Clear session timer on successful manual submit
        sessionStorage.removeItem(`quiz_end_time_<?= $quiz['id'] ?>`);
        document.getElementById('takeQuizForm').submit();
    }
</script>