<?php
/**
 * Student - Làm bài kiểm tra
 * @var array $quiz
 * @var array $attemptCount
 */
$quiz      = $quiz      ?? [];
$quizType  = $quiz['quiz_type']  ?? 'standard';
$maxPlays  = (int) ($quiz['max_plays'] ?? 0);
$sections  = $quiz['sections']   ?? [];
$questions = $quiz['questions']  ?? []; // câu không thuộc section
$duration  = (int) ($quiz['duration_minutes'] ?? 0);

// Hàm parse markdown đơn giản
function simpleMarkdown(string $text): string {
    $text = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    $text = preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
    $text = preg_replace('/\*(.+?)\*/',     '<em>$1</em>',         $text);
    $text = preg_replace('/^### (.+)/m',    '<h6 class="fw-bold mt-3 mb-1">$1</h6>', $text);
    $text = preg_replace('/^## (.+)/m',     '<h5 class="fw-bold mt-3 mb-1">$1</h5>', $text);
    $text = nl2br($text);
    return $text;
}
$labels = ['A','B','C','D','E','F','G','H'];
?>

<style>
.quiz-container { max-width: 100%; }
/* Reading: 2 cột sticky */
.reading-layout { display: flex; gap: 1.5rem; align-items: flex-start; }
.reading-passage {
    flex: 1; position: sticky; top: 80px;
    max-height: calc(100vh - 120px); overflow-y: auto;
    background: white;
    border: 1.5px solid var(--outline-variant);
    border-radius: 7px; padding: 20px;
    font-size: .9rem; line-height: 1.8;
    color: var(--on-surface);
}
.reading-questions { flex: 1; }
/* Audio player card */
.audio-section {
    background: linear-gradient(135deg,rgba(26,52,100,.06),rgba(60,105,52,.04));
    border: 1.5px solid var(--outline-variant);
    border-radius: 7px; padding: 16px; margin-bottom: 16px;
}
/* Options */
.option-label {
    display: flex; align-items: center; gap: 12px;
    padding: 10px 16px; border-radius: 5px;
    border: 1.5px solid var(--outline-variant);
    cursor: pointer; transition: all .15s; margin-bottom: 8px;
    font-size: .875rem; font-weight: 500;
}
.option-label:hover { border-color: var(--primary); background: rgba(26,52,100,.04); }
.option-label input[type="radio"] { accent-color: var(--primary); width: 16px; height: 16px; flex-shrink: 0; }
.option-label.selected { border-color: var(--primary); background: var(--primary-container); }
/* Timer */
#quizTimer {
    font-size: 1.1rem; font-weight: 800;
    color: var(--primary); letter-spacing: .02em;
}
#quizTimer.warning { color: var(--error); animation: pulse 1s infinite; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
/* Play counter */
.play-counter { font-size: .75rem; font-weight: 700; color: var(--outline); }
.play-counter.exhausted { color: var(--error); }
/* Writing question */
.writing-textarea {
    width: 100%; border: 1.5px solid var(--outline-variant);
    border-radius: 6px; padding: 14px 16px;
    font-family: inherit; font-size: .9rem; line-height: 1.8;
    min-height: 300px; resize: vertical;
    transition: border-color .2s;
    background: white;
}
.writing-textarea:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px rgba(26,52,100,.08); }
.word-counter { font-size: .78rem; font-weight: 700; transition: color .2s; }
.word-counter.ok   { color: var(--primary); }
.word-counter.warn { color: #d08000; }
.word-counter.low  { color: var(--error); }
/* Section banner */
.section-banner {
    display: flex; align-items: center; gap: 14px;
    background: linear-gradient(135deg, var(--primary) 0%, #3c6934 100%);
    color: white; border-radius: 8px; padding: 14px 20px;
    margin-bottom: 20px; box-shadow: 0 4px 16px rgba(26,52,100,.22);
}
.section-banner .part-num {
    width: 42px; height: 42px; flex-shrink: 0;
    background: rgba(255,255,255,.18); border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: .78rem; font-weight: 900; line-height: 1.1; text-align: center;
    border: 2px solid rgba(255,255,255,.35);
}
.section-banner .part-body { flex: 1; }
.section-banner .part-title { font-size: 1rem; font-weight: 800; letter-spacing: -.02em; }
.section-banner .part-instr { font-size: .8rem; opacity: .85; margin-top: 2px; }
.section-banner .part-icon {
    font-size: 1.6rem; opacity: .7;
    font-variation-settings: 'FILL' 1,'wght' 400,'GRAD' 0,'opsz' 24;
}
</style>

<!-- Header bài kiểm tra -->
<div class="d-flex justify-content-between align-items-start mb-4 gap-3 flex-wrap">
    <div>
        <h2 class="fw-bolder mb-1" style="font-size:1.5rem;">
            <?php
            $typeIcon = ['standard'=>'quiz','listening'=>'headphones','reading'=>'menu_book','mixed'=>'layers'];
            $typeLabel= ['standard'=>'Trắc nghiệm','listening'=>'Kiểm tra nghe','reading'=>'Kiểm tra đọc','mixed'=>'Tổng hợp'];
            ?>
            <span class="material-symbols-outlined align-middle me-2" style="color:var(--primary);">
                <?= $typeIcon[$quizType] ?? 'quiz' ?>
            </span>
            <?= e($quiz['title']) ?>
        </h2>
        <div class="d-flex gap-3 flex-wrap" style="font-size:.82rem;color:var(--outline);">
            <span>
                <span class="material-symbols-outlined align-middle" style="font-size:.9rem;">label</span>
                <?= $typeLabel[$quizType] ?? 'Trắc nghiệm' ?>
            </span>
            <?php $totalQ = count($quiz['all_questions'] ?? []); ?>
            <span>
                <span class="material-symbols-outlined align-middle" style="font-size:.9rem;">help</span>
                <?= $totalQ ?> câu hỏi
            </span>
            <?php if ($duration > 0): ?>
            <span>
                <span class="material-symbols-outlined align-middle" style="font-size:.9rem;">timer</span>
                <span id="quizTimer"><?= sprintf('%02d:%02d', floor($duration), 0) ?>:00</span>
            </span>
            <?php endif; ?>
        </div>
    </div>
    <button type="button" onclick="confirmSubmit()"
            class="btn rounded-pill fw-bold px-4 py-2 text-white d-flex align-items-center gap-2"
            style="background:var(--primary);box-shadow:0 4px 12px rgba(26,52,100,.25);white-space:nowrap;">
        <span class="material-symbols-outlined fs-6">send</span> Nộp bài
    </button>
</div>

<form method="POST" action="<?= url('student/quizzes/' . $quiz['id'] . '/submit') ?>" id="quizForm">

<div class="quiz-container">

<?php
$globalQNum  = 0;
$writingCount = 0;

// Helper: render 1 writing question (dùng echo để không break function scope)
function renderWritingQuestion(array $q): void {
    $qid      = (int)$q['id'];
    $minW     = (int)($q['min_words'] ?? 0);
    $imgUrl   = (string)($q['image_url'] ?? '');
    $embedSrc = $imgUrl !== '' ? (embedUrl($imgUrl) ?? '') : '';

    if ($imgUrl !== '') {
        $isFrame = $embedSrc !== '' && (
            str_contains($embedSrc, 'drive.google.com') || str_contains($embedSrc, 'youtube')
        );
        echo '<div class="mb-3 rounded-3 overflow-hidden" style="border:1px solid var(--outline-variant);">';
        if ($isFrame) {
            $safeEmbed = htmlspecialchars($embedSrc, ENT_QUOTES, 'UTF-8');
            echo '<div style="position:relative;padding-top:56.25%;">'
               . '<iframe src="' . $safeEmbed . '" style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;" allowfullscreen loading="lazy"></iframe>'
               . '</div>';
        } else {
            // Ảnh upload cục bộ hoặc link ảnh trực tiếp
            $src     = str_starts_with($imgUrl, 'http') ? $imgUrl : url($imgUrl);
            $safeSrc = htmlspecialchars($src, ENT_QUOTES, 'UTF-8');
            echo '<img src="' . $safeSrc . '" alt="" class="img-fluid w-100" style="object-fit:contain;max-height:320px;">';
        }
        echo '</div>';
    }

    echo '<textarea class="writing-textarea"'
       . ' name="writing[' . $qid . ']"'
       . ' id="wta_' . $qid . '"'
       . ' placeholder="Viết bài của bạn tại đây..."'
       . ' oninput="updateWordCount(' . $qid . ',' . $minW . ')"'
       . '></textarea>';

    $minLabel = $minW > 0
        ? ' <span class="text-outline" style="font-size:.75rem;">(Yêu cầu tối thiểu: ' . $minW . ' từ)</span>'
        : '';
    echo '<div class="d-flex align-items-center gap-2 mt-1">'
       . '<span class="material-symbols-outlined" style="font-size:.9rem;color:var(--outline);">format_list_numbered</span>'
       . '<span class="word-counter low" id="wc_' . $qid . '">0 từ</span>'
       . $minLabel
       . '</div>';
}

// ── RENDER SECTIONS ──
foreach ($sections as $secIdx => $sec):
    $contentType = $sec['content_type'] ?? 'none';
    $secMaxPlays = (int)($sec['audio_max_plays'] ?? 0) ?: $maxPlays;
    $embedUrl    = embedUrl($sec['audio_url'] ?? '') ?? '';
    $isReading   = $contentType === 'text' && !empty($sec['content_text']);
    $isListening = $contentType === 'audio' && !empty($sec['audio_url']);
    $secQuestions= $sec['questions'] ?? [];
?>

<!-- Section <?= $secIdx + 1 ?> -->
<div class="mb-5">

    <!-- Section banner -->
    <?php
    $partIcon  = $isListening ? 'headphones' : ($isReading ? 'menu_book' : 'quiz');
    $partLabel = $isListening ? 'Kiểm tra nghe' : ($isReading ? 'Kiểm tra đọc' : 'Trắc nghiệm');
    ?>
    <div class="section-banner">
        <div class="part-num">
            <div>P<br><?= $secIdx + 1 ?></div>
        </div>
        <div class="part-body">
            <div class="part-title"><?= !empty($sec['title']) ? e($sec['title']) : ('Part ' . ($secIdx + 1)) ?></div>
            <div class="part-instr">
                <?= $partLabel ?>
                <?php if (!empty($sec['instruction'])): ?> &nbsp;·&nbsp; <?= e($sec['instruction']) ?><?php endif; ?>
            </div>
        </div>
        <span class="material-symbols-outlined part-icon"><?= $partIcon ?></span>
    </div>

    <?php if ($isListening): ?>
    <!-- ── LISTENING LAYOUT ── -->
    <div class="audio-section mb-3">
        <div class="d-flex align-items-center justify-content-between mb-2">
            <span class="fw-bold d-flex align-items-center gap-2" style="font-size:.85rem;">
                <span class="material-symbols-outlined" style="color:var(--primary);font-size:1rem;">headphones</span>
                Audio bài nghe
            </span>
            <?php if ($secMaxPlays > 0): ?>
            <span class="play-counter" id="playCounter_<?= $secIdx ?>">
                Còn <strong id="playsLeft_<?= $secIdx ?>"><?= $secMaxPlays ?></strong>/<?= $secMaxPlays ?> lần nghe
            </span>
            <?php else: ?>
            <span class="play-counter">Không giới hạn số lần nghe</span>
            <?php endif; ?>
        </div>
        <div class="rounded-3 overflow-hidden" style="position:relative;padding-top:56.25%;">
            <iframe id="audioFrame_<?= $secIdx ?>"
                    src="<?= htmlspecialchars($embedUrl) ?>"
                    style="position:absolute;top:0;left:0;width:100%;height:100%;border:none;"
                    allowfullscreen
                    allow="autoplay; encrypted-media"
                    loading="lazy">
            </iframe>
        </div>
        <?php if ($secMaxPlays > 0): ?>
        <p class="mb-0 mt-2 fw-medium" style="font-size:.75rem;color:var(--outline);">
            <span class="material-symbols-outlined align-middle" style="font-size:.85rem;">info</span>
            Giới hạn <?= $secMaxPlays ?> lần nghe cho Part này. Mỗi lần bấm play tính là 1 lần.
        </p>
        <?php endif; ?>
    </div>
    <!-- Câu hỏi Listening -->
    <div>
    <?php foreach ($secQuestions as $q):
        $globalQNum++;
        $isWriting = ($q['question_type'] ?? 'mcq') === 'writing';
        if ($isWriting) { $writingCount++; }
    ?>
        <div class="card-custom mb-3 border-0">
            <p class="fw-bold mb-3" style="font-size:.95rem;">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold me-2"
                      style="width:26px;height:26px;font-size:.7rem;background:var(--primary);flex-shrink:0;vertical-align:middle;">
                    <?= $globalQNum ?>
                </span>
                <?= htmlspecialchars($q['question_text'], ENT_QUOTES, 'UTF-8') ?>
                <?php if ($isWriting): ?>
                <span class="ms-2 badge rounded-pill" style="font-size:.65rem;background:var(--secondary-container);color:var(--on-secondary-container);">Viết tự luận</span>
                <?php endif; ?>
            </p>
            <?php if ($isWriting): renderWritingQuestion($q); else: ?>
            <?php foreach ($q['options'] as $oi => $opt): ?>
            <label class="option-label" onclick="markSelected(this)">
                <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $opt['id'] ?>">
                <span class="fw-bold" style="color:var(--outline);min-width:20px;"><?= $labels[$oi] ?? $oi+1 ?>.</span>
                <span><?= htmlspecialchars($opt['option_text'], ENT_QUOTES, 'UTF-8') ?></span>
            </label>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    </div>

    <?php elseif ($isReading): ?>
    <!-- ── READING LAYOUT: 2 cột ── -->
    <div class="reading-layout">
        <!-- Đoạn văn -->
        <div class="reading-passage">
            <div class="fw-bold mb-3 d-flex align-items-center gap-2"
                 style="font-size:.75rem;color:var(--outline);text-transform:uppercase;letter-spacing:.08em;">
                <span class="material-symbols-outlined" style="font-size:.9rem;">article</span>
                Đoạn văn
            </div>
            <?= simpleMarkdown($sec['content_text']) ?>
        </div>
        <!-- Câu hỏi -->
        <div class="reading-questions">
        <?php foreach ($secQuestions as $q):
            $globalQNum++;
            $isWriting = ($q['question_type'] ?? 'mcq') === 'writing';
            if ($isWriting) { $writingCount++; }
        ?>
            <div class="card-custom mb-3 border-0">
                <p class="fw-bold mb-3" style="font-size:.95rem;">
                    <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold me-2"
                          style="width:26px;height:26px;font-size:.7rem;background:var(--primary);vertical-align:middle;">
                        <?= $globalQNum ?>
                    </span>
                    <?= htmlspecialchars($q['question_text'], ENT_QUOTES, 'UTF-8') ?>
                    <?php if ($isWriting): ?>
                    <span class="ms-2 badge rounded-pill" style="font-size:.65rem;background:var(--secondary-container);color:var(--on-secondary-container);">Viết tự luận</span>
                    <?php endif; ?>
                </p>
                <?php if ($isWriting): renderWritingQuestion($q); else: ?>
                <?php foreach ($q['options'] as $oi => $opt): ?>
                <label class="option-label" onclick="markSelected(this)">
                    <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $opt['id'] ?>">
                    <span class="fw-bold" style="color:var(--outline);min-width:20px;"><?= $labels[$oi] ?? $oi+1 ?>.</span>
                    <span><?= htmlspecialchars($opt['option_text'], ENT_QUOTES, 'UTF-8') ?></span>
                </label>
                <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        </div>
    </div>

    <?php else: ?>
    <!-- Standard section (no media) -->
    <?php foreach ($secQuestions as $q):
        $globalQNum++;
        $isWriting = ($q['question_type'] ?? 'mcq') === 'writing';
        if ($isWriting) { $writingCount++; }
    ?>
        <div class="card-custom mb-3 border-0">
            <p class="fw-bold mb-3" style="font-size:.95rem;">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold me-2"
                      style="width:26px;height:26px;font-size:.7rem;background:var(--primary);vertical-align:middle;">
                    <?= $globalQNum ?>
                </span>
                <?= htmlspecialchars($q['question_text'], ENT_QUOTES, 'UTF-8') ?>
                <?php if ($isWriting): ?>
                <span class="ms-2 badge rounded-pill" style="font-size:.65rem;background:var(--secondary-container);color:var(--on-secondary-container);">Viết tự luận</span>
                <?php endif; ?>
            </p>
            <?php if ($isWriting): renderWritingQuestion($q); else: ?>
            <?php foreach ($q['options'] as $oi => $opt): ?>
            <label class="option-label" onclick="markSelected(this)">
                <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $opt['id'] ?>">
                <span class="fw-bold" style="color:var(--outline);min-width:20px;"><?= $labels[$oi] ?? $oi+1 ?>.</span>
                <span><?= htmlspecialchars($opt['option_text'], ENT_QUOTES, 'UTF-8') ?></span>
            </label>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php endforeach; // end sections ?>

<!-- Câu hỏi không thuộc section (standard legacy) -->
<?php foreach ($questions as $q):
    $globalQNum++;
    $isWriting = ($q['question_type'] ?? 'mcq') === 'writing';
    if ($isWriting) { $writingCount++; }
?>
<div class="card-custom mb-3 border-0">
    <p class="fw-bold mb-3" style="font-size:.95rem;">
        <span class="rounded-circle d-inline-flex align-items-center justify-content-center text-white fw-bold me-2"
              style="width:26px;height:26px;font-size:.7rem;background:var(--primary);vertical-align:middle;">
            <?= $globalQNum ?>
        </span>
        <?= htmlspecialchars($q['question_text'], ENT_QUOTES, 'UTF-8') ?>
        <?php if ($isWriting): ?>
        <span class="ms-2 badge rounded-pill" style="font-size:.65rem;background:var(--secondary-container);color:var(--on-secondary-container);">Viết tự luận</span>
        <?php endif; ?>
    </p>
    <?php if ($isWriting): renderWritingQuestion($q); else: ?>
    <?php foreach ($q['options'] as $oi => $opt): ?>
    <label class="option-label" onclick="markSelected(this)">
        <input type="radio" name="answers[<?= $q['id'] ?>]" value="<?= $opt['id'] ?>">
        <span class="fw-bold" style="color:var(--outline);min-width:20px;"><?= $labels[$oi] ?? $oi+1 ?>.</span>
        <span><?= htmlspecialchars($opt['option_text'], ENT_QUOTES, 'UTF-8') ?></span>
    </label>
    <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php endforeach; ?>

</div><!-- .quiz-container -->

<!-- Footer nộp bài -->
<div class="d-flex justify-content-between align-items-center mt-4 pt-3"
     style="border-top:1px solid var(--outline-variant);">
    <span class="fw-medium" style="font-size:.85rem;color:var(--outline);">
        Đã trả lời: <span id="answeredCount" class="fw-bold" style="color:var(--primary);">0</span>/<?= $globalQNum ?> câu
        <?php if ($writingCount > 0): ?>
        &nbsp;·&nbsp; <span id="writingDoneCount" class="fw-bold" style="color:var(--secondary);">0</span>/<?= $writingCount ?> bài viết
        <?php endif; ?>
    </span>
    <button type="button" onclick="confirmSubmit()"
            class="btn rounded-pill fw-bold px-5 py-2 text-white d-flex align-items-center gap-2"
            style="background:var(--primary);box-shadow:0 4px 12px rgba(26,52,100,.25);">
        <span class="material-symbols-outlined fs-6">send</span> Nộp bài
    </button>
</div>

</form>

<script>
const TOTAL_Q     = <?= $globalQNum ?>;
const WRITING_Q   = <?= $writingCount ?>;
const DURATION_SEC = <?= $duration * 60 ?>;
const ATTEMPT_KEY = 'quiz_<?= $quiz['id'] ?>_plays';

// ── Đếm đã trả lời (MCQ + Writing) ──
function updateAnswered() {
    const mcqAnswered = new Set(
        [...document.querySelectorAll('#quizForm input[type="radio"]:checked')]
        .map(r => r.name)
    ).size;
    document.getElementById('answeredCount').textContent = mcqAnswered + writingAnswered();
    const wEl = document.getElementById('writingDoneCount');
    if (wEl) wEl.textContent = writingAnswered();
}
function writingAnswered() {
    return [...document.querySelectorAll('#quizForm textarea[name^="writing["]')]
        .filter(t => t.value.trim() !== '').length;
}
document.querySelectorAll('#quizForm input[type="radio"]').forEach(r => {
    r.addEventListener('change', updateAnswered);
});

// ── Highlight option được chọn ──
function markSelected(label) {
    const name = label.querySelector('input').name;
    document.querySelectorAll(`input[name="${name}"]`).forEach(r => {
        r.closest('.option-label').classList.remove('selected');
    });
    label.classList.add('selected');
}
// Restore selected trên load (nếu có)
document.querySelectorAll('#quizForm input[type="radio"]:checked').forEach(r => {
    r.closest('.option-label')?.classList.add('selected');
});

// ── Timer đếm ngược ──
<?php if ($duration > 0): ?>
let timeLeft = DURATION_SEC;
const timerEl = document.getElementById('quizTimer');
const timerInterval = setInterval(() => {
    timeLeft--;
    const m = Math.floor(timeLeft / 60);
    const s = timeLeft % 60;
    timerEl.textContent = String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
    if (timeLeft <= 60) timerEl.classList.add('warning');
    if (timeLeft <= 0) {
        clearInterval(timerInterval);
        alert('Hết giờ! Bài sẽ được tự động nộp.');
        document.getElementById('quizForm').submit();
    }
}, 1000);
<?php endif; ?>

// ── Giới hạn nghe (YouTube IFrame API) ──
<?php foreach ($sections as $secIdx => $sec):
    $secMaxPlays = (int)($sec['audio_max_plays'] ?? 0) ?: $maxPlays;
    if ($secMaxPlays > 0 && ($sec['content_type'] === 'audio') && !empty($sec['audio_url'])):
?>
(function() {
    const MAX   = <?= $secMaxPlays ?>;
    const KEY   = ATTEMPT_KEY + '_sec<?= $secIdx ?>';
    let   plays = parseInt(sessionStorage.getItem(KEY) || '0');

    function updateUI() {
        const el = document.getElementById('playsLeft_<?= $secIdx ?>');
        const ct = document.getElementById('playCounter_<?= $secIdx ?>');
        if (!el) return;
        el.textContent = Math.max(0, MAX - plays);
        if (plays >= MAX) {
            ct.classList.add('exhausted');
            ct.querySelector('strong').textContent = '0';
            // Thay iframe bằng thông báo
            const frame = document.getElementById('audioFrame_<?= $secIdx ?>');
            if (frame) {
                frame.parentElement.innerHTML = '<div class="d-flex align-items-center justify-content-center h-100 p-4" style="background:var(--surface-container);">' +
                    '<div class="text-center"><span class="material-symbols-outlined d-block mb-2" style="font-size:2.5rem;color:var(--outline);">headset_off</span>' +
                    '<p class="fw-bold mb-0" style="color:var(--outline);">Đã hết lượt nghe (<?= $secMaxPlays ?> lần)</p></div></div>';
            }
        }
    }

    // Theo dõi click vào iframe (không chính xác 100% nhưng đủ dùng)
    const frame = document.getElementById('audioFrame_<?= $secIdx ?>');
    if (frame) {
        frame.addEventListener('load', () => updateUI());
        // Phát hiện focus vào iframe = có tương tác
        window.addEventListener('blur', () => {
            if (document.activeElement === frame && plays < MAX) {
                plays++;
                sessionStorage.setItem(KEY, plays);
                updateUI();
            }
        });
    }
    updateUI();
})();
<?php endif; endforeach; ?>

// ── Word counter cho writing questions ──
function updateWordCount(qid, minWords) {
    const ta = document.getElementById('wta_' + qid);
    const el = document.getElementById('wc_' + qid);
    if (!ta || !el) return;
    const words = ta.value.trim() === '' ? 0 : ta.value.trim().split(/\s+/).length;
    el.textContent = words + ' từ';
    el.className = 'word-counter ' + (
        minWords <= 0 ? 'ok' :
        words >= minWords ? 'ok' :
        words >= minWords * 0.8 ? 'warn' : 'low'
    );
    updateAnswered();
}

// ── Xác nhận nộp bài ──
function confirmSubmit() {
    const mcqAnswered = new Set(
        [...document.querySelectorAll('#quizForm input[type="radio"]:checked')]
        .map(r => r.name)
    ).size;
    const wAnswered  = writingAnswered();
    const totalAnswered = mcqAnswered + wAnswered;
    const unanswered = TOTAL_Q - totalAnswered;
    let msg = unanswered > 0
        ? `Bạn còn ${unanswered} câu chưa trả lời. Nộp bài ngay không?`
        : 'Xác nhận nộp bài?';
    if (WRITING_Q > 0 && wAnswered < WRITING_Q) {
        msg = `Bạn chưa viết ${WRITING_Q - wAnswered} bài tự luận. Nộp bài ngay không?`;
    }
    if (confirm(msg)) document.getElementById('quizForm').submit();
}
</script>