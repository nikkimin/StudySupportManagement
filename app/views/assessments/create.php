<!-- Header -->
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="<?= url('assessments') ?>" class="btn p-2 rounded-circle border-0" style="background:var(--surface-container-high);">
        <span class="material-symbols-outlined fs-5">arrow_back</span>
    </a>
    <div>
        <h2 class="fw-bolder text-primary-custom mb-0" style="font-size:1.8rem;">Tạo Phiếu Đánh Giá Mới</h2>
        <p class="text-on-surface-variant fw-medium mb-0" style="font-size:0.9rem;">
            Tạo thông báo kết quả đánh giá giữa khóa cho học viên
        </p>
    </div>
</div>

<form id="createAssessmentForm" action="<?= url('assessments/create') ?>" method="POST">
    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>">
    
    <div class="row g-4">
        <!-- CỘT TRÁI: Form điền thông tin -->
        <div class="col-12 col-lg-8">
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold mb-4 border-bottom pb-2">Thông Tin Chung</h5>
                
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">Học viên & Lớp học *</label>
                        <select name="student_class" id="student_class" class="form-select" required onchange="handleStudentChange()">
                            <option value="">-- Chọn học viên --</option>
                            <?php foreach ($students as $s): ?>
                                <option value="<?= $s['id'] ?>-<?= $s['class_id'] ?>">
                                    <?= e($s['full_name']) ?> (Lớp: <?= e($s['class_name']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <!-- Hidden inputs để lấy ID lẻ gửi lên controller -->
                        <input type="hidden" name="student_id" id="student_id">
                        <input type="hidden" name="class_id" id="class_id">
                    </div>
                    
                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">Trình độ</label>
                        <input type="text" name="level" id="level" class="form-control" placeholder="Trình độ (Sơ cấp, Trung cấp,...)">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">GVCN</label>
                        <input type="text" name="teacher_name" id="teacher_name" class="form-control" placeholder="Tên Giáo viên chủ nhiệm">
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label fw-bold">Giám khảo chấm thi *</label>
                        <input type="text" name="examiner_name" id="examiner_name" class="form-control" required
                               value="<?= e($currentUser['full_name'] ?? $currentUser['name'] ?? '') ?>" placeholder="Tên giám khảo chấm thi">
                    </div>
                </div>
            </div>

            <!-- 1. BẢNG ĐIỂM CHI TIẾT CÁC KỸ NĂNG -->
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold mb-4 border-bottom pb-2">1. Điểm số & Nhận xét chi tiết</h5>
                
                <?php
                $basicSkills = [
                    'listening' => 'Nghe (Listening)',
                    'reading' => 'Đọc (Reading)'
                ];
                foreach ($basicSkills as $key => $name):
                ?>
                <div class="skill-section mb-4 p-3 rounded border" style="background:var(--surface-container-low);">
                    <h6 class="fw-bold text-primary mb-3"><span class="material-symbols-outlined align-middle me-1">menu_book</span> <?= $name ?></h6>
                    <div class="row g-3 mb-2">
                        <div class="col-6 col-md-4">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Điểm số (ví dụ: 23/40)</label>
                            <input type="text" name="<?= $key ?>_score" class="form-control" placeholder="Điểm số">
                        </div>
                        <div class="col-6 col-md-4">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">IELTS tương ứng</label>
                            <input type="text" name="<?= $key ?>_ielts" class="form-control" placeholder="Ví dụ: 6.0">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Link bài chữa chi tiết</label>
                            <input type="text" name="<?= $key ?>_link" class="form-control" placeholder="URL bài chữa">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Nhận xét về bài kiểm tra</label>
                            <textarea name="<?= $key ?>_comment" class="form-control" rows="5" 
                                      placeholder="Mẫu nhập:&#10;Nhận xét chung: Bạn nghe tốt...&#10;[✓] Những gì bạn có thể làm được:&#10;- Nghe hiểu ý chính...&#10;[✗] Những điểm cần cải thiện:&#10;- Hay nhầm lẫn chi tiết...&#10;[ ] Cách cải thiện:&#10;- Luyện nghe không transcript..."></textarea>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>

                <!-- Writing Task 1 -->
                <div class="skill-section mb-4 p-3 rounded border" style="background:var(--surface-container-low);">
                    <h6 class="fw-bold text-primary mb-3"><span class="material-symbols-outlined align-middle me-1">edit</span> Viết (Writing) - Task 1</h6>
                    <?php
                    $wt1_criteria = [
                        'achievement' => 'Task Achievement (Mức độ hoàn thành bài)',
                        'coherence' => 'Coherence & Cohesion (Độ trôi chảy và mạch lạc)',
                        'lexical' => 'Lexical Resource (Từ vựng)',
                        'grammar' => 'Grammatical Range & Accuracy (Phạm vi ngữ pháp và độ chính xác)'
                    ];
                    foreach($wt1_criteria as $c_key => $c_name): ?>
                    <div class="row g-3 mb-3 border-bottom pb-2">
                        <div class="col-12 col-md-4">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;"><?= $c_name ?> - Score</label>
                            <input type="text" name="writing_task1_details[<?= $c_key ?>][score]" class="form-control" placeholder="Ví dụ: 5.0">
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Nhận xét</label>
                            <textarea name="writing_task1_details[<?= $c_key ?>][comment]" class="form-control" rows="3" placeholder="Nhận xét chi tiết..."></textarea>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Writing Task 2 -->
                <div class="skill-section mb-4 p-3 rounded border" style="background:var(--surface-container-low);">
                    <h6 class="fw-bold text-primary mb-3"><span class="material-symbols-outlined align-middle me-1">edit_document</span> Viết (Writing) - Task 2</h6>
                    <?php
                    $wt2_criteria = [
                        'response' => 'Task Response (Mức độ đáp ứng yêu cầu bài)',
                        'coherence' => 'Coherence & Cohesion (Độ trôi chảy và mạch lạc)',
                        'lexical' => 'Lexical Resource (Từ vựng)',
                        'grammar' => 'Grammatical Range & Accuracy (Phạm vi ngữ pháp và độ chính xác)'
                    ];
                    foreach($wt2_criteria as $c_key => $c_name): ?>
                    <div class="row g-3 mb-3 border-bottom pb-2">
                        <div class="col-12 col-md-4">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;"><?= $c_name ?> - Score</label>
                            <input type="text" name="writing_task2_details[<?= $c_key ?>][score]" class="form-control" placeholder="Ví dụ: 5.0">
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Nhận xét</label>
                            <textarea name="writing_task2_details[<?= $c_key ?>][comment]" class="form-control" rows="3" placeholder="Nhận xét chi tiết..."></textarea>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

                <!-- Speaking -->
                <div class="skill-section mb-4 p-3 rounded border" style="background:var(--surface-container-low);">
                    <h6 class="fw-bold text-primary mb-3"><span class="material-symbols-outlined align-middle me-1">record_voice_over</span> Nói (Speaking)</h6>
                    <?php
                    $sp_criteria = [
                        'fluency' => 'Fluency & Coherence (Độ trôi chảy và mạch lạc)',
                        'lexical' => 'Lexical Resource (Từ vựng)',
                        'grammar' => 'Grammatical Range & Accuracy (Phạm vi ngữ pháp và độ chính xác)',
                        'pronunciation' => 'Pronunciation (Phát âm)'
                    ];
                    foreach($sp_criteria as $c_key => $c_name): ?>
                    <div class="row g-3 mb-3 border-bottom pb-2">
                        <div class="col-12 col-md-4">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;"><?= $c_name ?> - Score</label>
                            <input type="text" name="speaking_details[<?= $c_key ?>][score]" class="form-control" placeholder="Ví dụ: 5.0">
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Nhận xét</label>
                            <textarea name="speaking_details[<?= $c_key ?>][comment]" class="form-control" rows="3" placeholder="Nhận xét chi tiết..."></textarea>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- 2. PHÂN TÍCH ĐIỂM MẠNH, ĐIỂM YẾU VÀ CẢI THIỆN -->
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold mb-4 border-bottom pb-2">2. Phân tích chi tiết (theo kỹ năng)</h5>
                
                <?php
                $skills = [
                    'listening' => 'Nghe (Listening)',
                    'reading' => 'Đọc (Reading)',
                    'writing' => 'Viết (Writing)',
                    'speaking' => 'Nói (Speaking)'
                ];
                ?>
                <div class="mb-4">
                    <h6 class="fw-bold text-success mb-2"><span class="material-symbols-outlined align-middle fs-5">thumb_up</span> Điểm mạnh:</h6>
                    <div class="row g-2">
                        <?php foreach ($skills as $key => $name): ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-outline fw-medium" style="font-size:0.75rem;">Kỹ năng <?= $name ?></label>
                            <input type="text" name="<?= $key ?>_strength" class="form-control" placeholder="Điểm mạnh kĩ năng">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-4">
                    <h6 class="fw-bold text-danger mb-2"><span class="material-symbols-outlined align-middle fs-5">thumb_down</span> Điểm yếu:</h6>
                    <div class="row g-2">
                        <?php foreach ($skills as $key => $name): ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-outline fw-medium" style="font-size:0.75rem;">Kỹ năng <?= $name ?></label>
                            <input type="text" name="<?= $key ?>_weakness" class="form-control" placeholder="Điểm yếu kĩ năng">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mb-2">
                    <h6 class="fw-bold text-primary mb-2"><span class="material-symbols-outlined align-middle fs-5">trending_up</span> Phương án cải thiện:</h6>
                    <div class="row g-2">
                        <?php foreach ($skills as $key => $name): ?>
                        <div class="col-12 col-md-6">
                            <label class="form-label text-outline fw-medium" style="font-size:0.75rem;">Kỹ năng <?= $name ?></label>
                            <input type="text" name="<?= $key ?>_improve" class="form-control" placeholder="Phương án cải thiện">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- 3. TỔNG KẾT -->
            <div class="card-custom p-4 mb-4">
                <h5 class="fw-bold mb-4 border-bottom pb-2">3. Tổng Kết</h5>
                <div class="row g-3">
                    <div class="col-6 col-md-4">
                        <label class="form-label fw-bold">Band điểm Overall *</label>
                        <input type="text" name="overall_band" class="form-control" required placeholder="Ví dụ: 5.5">
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label fw-bold">Xếp loại *</label>
                        <select name="rating_result" class="form-select" required>
                            <option value="Pass">PASS (ĐẠT)</option>
                            <option value="Fail">FAIL (CHƯA ĐẠT)</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <label class="form-label fw-bold">Ngày đánh giá *</label>
                        <input type="date" name="report_date" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
            </div>

            <!-- Nút Action -->
            <div class="d-flex justify-content-end gap-2 mb-5">
                <a href="<?= url('assessments') ?>" class="btn rounded-pill px-5 border" style="background:var(--surface-container-high);color:var(--on-surface);">
                    Hủy bỏ
                </a>
                <button type="submit" class="btn text-white fw-bold rounded-pill px-5" style="background:var(--primary);">
                    Lưu & Tạo phiếu
                </button>
            </div>
        </div>

        <!-- CỘT PHẢI: Card tham khảo kết quả học viên (Auto-fill reference) -->
        <div class="col-12 col-lg-4">
            <div class="card-custom p-4 position-sticky" style="top: 24px;">
                <h6 class="fw-bold text-outline text-uppercase mb-3" style="font-size:0.75rem;letter-spacing:1px;">
                    Thông Tin Tham Khảo
                </h6>
                <div id="referenceContent">
                    <p class="text-muted" style="font-size:0.82rem; font-style:italic;">
                        Vui lòng chọn học viên ở cột bên trái để hiển thị thông tin điểm và bài tập tham khảo.
                    </p>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function handleStudentChange() {
    const selector = document.getElementById('student_class');
    const val = selector.value;
    const refContainer = document.getElementById('referenceContent');
    
    if (!val) {
        document.getElementById('student_id').value = '';
        document.getElementById('class_id').value = '';
        refContainer.innerHTML = '<p class="text-muted" style="font-size:0.82rem; font-style:italic;">Vui lòng chọn học viên ở cột bên trái để hiển thị thông tin điểm và bài tập tham khảo.</p>';
        return;
    }
    
    const [studentId, classId] = val.split('-');
    document.getElementById('student_id').value = studentId;
    document.getElementById('class_id').value = classId;
    
    refContainer.innerHTML = '<div class="text-center py-4"><div class="spinner-border spinner-border-sm text-primary" role="status"></div><p class="text-muted mt-2" style="font-size:0.8rem;">Đang tải dữ liệu học viên...</p></div>';
    
    // Gọi AJAX lấy thông tin học viên tự động điền (Auto-fill)
    fetch('<?= url("api/assessments/student-data?student_id=") ?>' + studentId + '&class_id=' + classId)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Auto-fill thông tin
            if (data.level) {
                const lvMap = {'beginner':'Sơ cấp', 'intermediate':'Trung cấp', 'advanced':'Nâng cao'};
                document.getElementById('level').value = lvMap[data.level] || data.level;
            }
            if (data.teacher_name) {
                document.getElementById('teacher_name').value = data.teacher_name;
            }
            
            // Render danh sách bài tập đã nộp ở thanh bên
            let html = `<div class="mb-3">
                            <span class="badge bg-secondary mb-2" style="font-size:0.75rem;">Trình độ: ${data.level}</span>
                            <p class="mb-1" style="font-size:0.82rem;"><strong>GVCN:</strong> ${data.teacher_name}</p>
                        </div>
                        <h6 class="fw-bold border-bottom pb-1" style="font-size:0.8rem;">Bài tập đã làm của lớp:</h6>`;
            
            if (data.quizzes && data.quizzes.length > 0) {
                html += '<div class="d-flex flex-column gap-2" style="max-height: 380px; overflow-y: auto;">';
                data.quizzes.forEach(q => {
                    html += `<div class="p-2 border rounded" style="background:var(--surface-container-low);font-size:0.75rem;">
                                <div class="fw-bold">${q.title}</div>
                                <div class="text-outline">Điểm nộp bài: <span class="fw-bold text-primary">${q.score}</span></div>
                                <div style="font-size:0.68rem;color:var(--outline);">${new Date(q.submitted_at).toLocaleDateString('vi-VN')}</div>
                             </div>`;
                });
                html += '</div>';
            } else {
                html += '<p class="text-muted" style="font-size:0.75rem; font-style:italic;">Học viên chưa làm bài tập nào trong lớp học này.</p>';
            }
            refContainer.innerHTML = html;
        } else {
            refContainer.innerHTML = '<p class="text-danger" style="font-size:0.82rem;">Lỗi tải dữ liệu học viên: ' + data.message + '</p>';
        }
    })
    .catch(err => {
        refContainer.innerHTML = '<p class="text-danger" style="font-size:0.82rem;">Lỗi kết nối hệ thống.</p>';
        console.error(err);
    });
}

document.getElementById('createAssessmentForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    fetch(this.action, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            window.location.href = '<?= url("assessments/show/") ?>' + data.id;
        } else {
            alert('Lỗi: ' + data.message);
        }
    })
    .catch(err => {
        alert('Có lỗi hệ thống khi lưu.');
        console.error(err);
    });
});
</script>
