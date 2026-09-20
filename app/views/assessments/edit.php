<div class="mb-4">
    <p class="text-muted small mb-0">Học viên: <strong><?= e($report['student_name']) ?></strong> · Lớp: <strong><?= e($report['class_name']) ?></strong></p>
</div>

<?php if (!empty($pendingRequest)): ?>
<div class="alert alert-warning border-0 shadow-sm rounded-3 d-flex align-items-center gap-3 p-3 mb-4">
    <span class="material-symbols-outlined fs-2 text-warning">pending_actions</span>
    <div>
        <h6 class="alert-heading mb-1 fw-bold">Phiếu đánh giá này hiện đang có yêu cầu thay đổi chờ Manager phê duyệt</h6>
        <div class="small">
            Yêu cầu: <strong>#CR-<?= $pendingRequest['id'] ?> - <?= htmlspecialchars($pendingRequest['title']) ?></strong>
            · Người đề xuất: <strong><?= htmlspecialchars($pendingRequest['requested_by_name'] ?? 'Admin') ?></strong> lúc <?= date('H:i d/m/Y', strtotime($pendingRequest['created_at'])) ?>.
            Vui lòng chờ Quản lý xử lý xong trước khi gửi thay đổi mới.
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($role !== 'manager'): ?>
<div class="alert alert-info border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 p-3 mb-4">
    <span class="material-symbols-outlined fs-4 text-primary">info</span>
    <span class="small">Lưu ý: Bạn đang thực hiện chỉnh sửa với vai trò <strong><?= ($role === 'teacher') ? 'Giáo viên' : 'Quản trị viên' ?></strong>. Sau khi bấm Lưu, thông tin sẽ được gửi tới <strong>Quản lý</strong> phê duyệt trước khi cập nhật chính thức.</span>
</div>
<?php endif; ?>

<form id="editAssessmentForm" action="<?= url('assessments/edit/' . $report['id']) ?>" method="POST">
    <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= $_SESSION[CSRF_TOKEN_NAME] ?? '' ?>">
    
    <!-- Hidden inputs for level and teacher_name populated automatically -->
    <input type="hidden" name="level" id="level" value="<?= e($report['level']) ?>">
    <input type="hidden" name="teacher_name" id="teacher_name" value="<?= e($report['teacher_name']) ?>">

    <div class="row g-4">
        <!-- CỘT TRÁI: Form điền thông tin chia theo Tabs -->
        <div class="col-12 col-lg-8">
            <!-- Navigation Tabs -->
            <ul class="nav nav-pills nav-justified mb-4 border p-1 rounded-pill bg-light" id="assessmentTabs" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill fw-bold py-2" id="info-tab" data-bs-toggle="tab" data-bs-target="#info-pane" type="button" role="tab" style="font-size: 0.82rem;">
                  <span class="d-flex align-items-center justify-content-center gap-1">
                    <span class="material-symbols-outlined fs-5">info</span> Thông tin chung
                  </span>
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-bold py-2" id="listening-reading-tab" data-bs-toggle="tab" data-bs-target="#listening-reading-pane" type="button" role="tab" style="font-size: 0.82rem;">
                  <span class="d-flex align-items-center justify-content-center gap-1">
                    <span class="material-symbols-outlined fs-5">hearing</span> Nghe & Đọc
                  </span>
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-bold py-2" id="writing-speaking-tab" data-bs-toggle="tab" data-bs-target="#writing-speaking-pane" type="button" role="tab" style="font-size: 0.82rem;">
                  <span class="d-flex align-items-center justify-content-center gap-1">
                    <span class="material-symbols-outlined fs-5">edit</span> Viết & Nói
                  </span>
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill fw-bold py-2" id="summary-tab" data-bs-toggle="tab" data-bs-target="#summary-pane" type="button" role="tab" style="font-size: 0.82rem;">
                  <span class="d-flex align-items-center justify-content-center gap-1">
                    <span class="material-symbols-outlined fs-5">analytics</span> Đánh giá tổng hợp
                  </span>
                </button>
              </li>
            </ul>

            <!-- Tab Contents -->
            <div class="tab-content" id="assessmentTabsContent">
                
                <!-- TAB 1: THÔNG TIN CHUNG -->
                <div class="tab-pane fade show active" id="info-pane" role="tabpanel" aria-labelledby="info-tab">
                    <div class="card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-4 border-bottom pb-2 text-primary">Thông Tin Chung</h5>
                        
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Học viên & Lớp học (Cố định)</label>
                                <input type="text" class="form-control bg-light fw-bold" readonly 
                                       value="<?= e($report['student_name']) ?> (Lớp: <?= e($report['class_name']) ?>)">
                                <input type="hidden" name="student_id" id="student_id" value="<?= $report['student_id'] ?>">
                                <input type="hidden" name="class_id" id="class_id" value="<?= $report['class_id'] ?>">
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-bold">Giám khảo chấm thi *</label>
                                <input type="text" name="examiner_name" id="examiner_name" class="form-control" required
                                       value="<?= e($report['examiner_name']) ?>" placeholder="Tên giám khảo chấm thi">
                            </div>

                            <div class="col-12">
                                <div id="studentInfoBadges" class="p-3 rounded bg-light">
                                    <span class="small text-muted me-3">Dữ liệu học tập:</span>
                                    <span class="badge bg-primary me-2 py-2 px-3 fw-bold" style="font-size:0.8rem;">
                                        Trình độ: <span id="badgeLevel"><?= e($report['level']) ?></span>
                                    </span>
                                    <span class="badge bg-secondary py-2 px-3 fw-bold" style="font-size:0.8rem;">
                                        GVCN: <span id="badgeTeacher"><?= e($report['teacher_name']) ?></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4">
                            <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="switchTab('listening-reading-tab')">Tiếp theo</button>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: NGHE & ĐỌC -->
                <div class="tab-pane fade" id="listening-reading-pane" role="tabpanel" aria-labelledby="listening-reading-tab">
                    <div class="card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-4 border-bottom pb-2 text-primary">Kỹ năng Nghe & Đọc</h5>
                        
                        <!-- Listening -->
                        <div class="skill-section mb-4 p-3 rounded border" style="background:var(--surface-container-low);">
                            <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined align-middle fs-5">hearing</span>
                                Nghe
                            </h6>
                            <div class="row g-3 mb-2">
                                <div class="col-6 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Số câu đúng</label>
                                    <input type="text" name="listening_score" class="form-control" value="<?= e($report['listening_score'] ?? '') ?>" placeholder="Ví dụ: 23/40">
                                </div>
                                <div class="col-6 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">IELTS tương ứng</label>
                                    <select name="listening_ielts" id="listening_ielts" class="form-select ielts-select" onchange="calculateOverallBand()">
                                        <option value="">Chọn Band</option>
                                        <?php for($i=0.0; $i<=9.0; $i+=0.5): ?>
                                            <option value="<?= number_format($i, 1) ?>" <?= (isset($report['listening_ielts']) && (float)$report['listening_ielts'] == $i) ? 'selected' : '' ?>><?= number_format($i, 1) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Link bài sửa chi tiết</label>
                                    <input type="text" name="listening_link" class="form-control" value="<?= e($report['listening_link'] ?? '') ?>" placeholder="URL bài chữa">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Nhận xét</label>
                                    <textarea name="listening_comment" class="form-control" rows="4" placeholder="Nhận xét chi tiết kỹ năng Nghe..."><?= e($report['listening_comment'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Reading -->
                        <div class="skill-section mb-2 p-3 rounded border" style="background:var(--surface-container-low);">
                            <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined align-middle fs-5">menu_book</span>
                                Đọc
                            </h6>
                            <div class="row g-3 mb-2">
                                <div class="col-6 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Số câu đúng</label>
                                    <input type="text" name="reading_score" class="form-control" value="<?= e($report['reading_score'] ?? '') ?>" placeholder="Ví dụ: 25/40">
                                </div>
                                <div class="col-6 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">IELTS tương ứng</label>
                                    <select name="reading_ielts" id="reading_ielts" class="form-select ielts-select" onchange="calculateOverallBand()">
                                        <option value="">Chọn Band</option>
                                        <?php for($i=0.0; $i<=9.0; $i+=0.5): ?>
                                            <option value="<?= number_format($i, 1) ?>" <?= (isset($report['reading_ielts']) && (float)$report['reading_ielts'] == $i) ? 'selected' : '' ?>><?= number_format($i, 1) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Link bài sửa chi tiết</label>
                                    <input type="text" name="reading_link" class="form-control" value="<?= e($report['reading_link'] ?? '') ?>" placeholder="URL bài chữa">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Nhận xét</label>
                                    <textarea name="reading_comment" class="form-control" rows="4" placeholder="Nhận xét chi tiết kỹ năng Đọc..."><?= e($report['reading_comment'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" onclick="switchTab('info-tab')">Bước trước</button>
                            <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="switchTab('writing-speaking-tab')">Tiếp theo</button>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: VIẾT & NÓI -->
                <div class="tab-pane fade" id="writing-speaking-pane" role="tabpanel" aria-labelledby="writing-speaking-tab">
                    <div class="card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-4 border-bottom pb-2 text-primary">Kỹ năng Viết & Nói</h5>
                        
                        <?php
                        $sp_details = json_decode($report['speaking_details'] ?? '{}', true);
                        $wt1_details = json_decode($report['writing_task1_details'] ?? '{}', true);
                        $wt2_details = json_decode($report['writing_task2_details'] ?? '{}', true);
                        ?>

                        <!-- Writing -->
                        <div class="skill-section mb-4 p-3 rounded border" style="background:var(--surface-container-low);">
                            <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined align-middle fs-5">edit_note</span>
                                Viết
                            </h6>
                            <div class="row g-3 mb-3">
                                <div class="col-6 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Điểm thi Viết Overall</label>
                                    <input type="text" name="writing_score" class="form-control" value="<?= e($report['writing_score'] ?? '') ?>" placeholder="Ví dụ: 6.0/9">
                                </div>
                                <div class="col-6 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">IELTS tương ứng *</label>
                                    <select name="writing_ielts" id="writing_ielts" class="form-select ielts-select" required onchange="calculateOverallBand()">
                                        <option value="">Chọn Band</option>
                                        <?php for($i=0.0; $i<=9.0; $i+=0.5): ?>
                                            <option value="<?= number_format($i, 1) ?>" <?= (isset($report['writing_ielts']) && (float)$report['writing_ielts'] == $i) ? 'selected' : '' ?>><?= number_format($i, 1) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Link bài sửa chi tiết</label>
                                    <input type="text" name="writing_link" class="form-control" value="<?= e($report['writing_link'] ?? '') ?>" placeholder="URL bài chữa">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Nhận xét chung kỹ năng Viết</label>
                                    <textarea name="writing_comment" class="form-control" rows="3" placeholder="Nhận xét chung cho kỹ năng viết..."><?= e($report['writing_comment'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <!-- Writing Task 1 Criteria -->
                            <div class="p-2 border rounded mb-3" style="background: var(--surface-container-lowest);">
                                <span class="badge bg-secondary mb-2" style="font-size: 0.72rem;">Writing Task 1 Details</span>
                                <?php
                                $wt1_criteria = [
                                    'achievement' => 'Task Achievement',
                                    'coherence' => 'Coherence & Cohesion',
                                    'lexical' => 'Lexical Resource',
                                    'grammar' => 'Grammatical Range & Accuracy'
                                ];
                                foreach($wt1_criteria as $c_key => $c_name): ?>
                                <div class="row g-2 mb-2 pb-2 border-bottom align-items-center">
                                    <div class="col-4 small fw-bold text-muted"><?= $c_name ?></div>
                                    <div class="col-2">
                                         <input type="text" name="writing_task1_details[<?= $c_key ?>][score]" class="form-control form-control-sm" value="<?= e($wt1_details[$c_key]['score'] ?? '') ?>" placeholder="Score">
                                    </div>
                                    <div class="col-6">
                                         <input type="text" name="writing_task1_details[<?= $c_key ?>][comment]" class="form-control form-control-sm" value="<?= e($wt1_details[$c_key]['comment'] ?? '') ?>" placeholder="Nhận xét ngắn...">
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Writing Task 2 Criteria -->
                            <div class="p-2 border rounded" style="background: var(--surface-container-lowest);">
                                <span class="badge bg-secondary mb-2" style="font-size: 0.72rem;">Writing Task 2 Details</span>
                                <?php
                                $wt2_criteria = [
                                    'response' => 'Task Response',
                                    'coherence' => 'Coherence & Cohesion',
                                    'lexical' => 'Lexical Resource',
                                    'grammar' => 'Grammatical Range & Accuracy'
                                ];
                                foreach($wt2_criteria as $c_key => $c_name): ?>
                                <div class="row g-2 mb-2 pb-2 border-bottom align-items-center">
                                    <div class="col-4 small fw-bold text-muted"><?= $c_name ?></div>
                                    <div class="col-2">
                                        <input type="text" name="writing_task2_details[<?= $c_key ?>][score]" class="form-control form-control-sm" value="<?= e($wt2_details[$c_key]['score'] ?? '') ?>" placeholder="Score">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="writing_task2_details[<?= $c_key ?>][comment]" class="form-control form-control-sm" value="<?= e($wt2_details[$c_key]['comment'] ?? '') ?>" placeholder="Nhận xét ngắn...">
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Speaking -->
                        <div class="skill-section mb-2 p-3 rounded border" style="background:var(--surface-container-low);">
                            <h6 class="fw-bold text-primary mb-3 d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined align-middle fs-5">record_voice_over</span>
                                Nói
                            </h6>
                            <div class="row g-3 mb-3">
                                <div class="col-6 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Điểm thi Nói Overall</label>
                                    <input type="text" name="speaking_score" class="form-control" value="<?= e($report['speaking_score'] ?? '') ?>" placeholder="Ví dụ: 6.5/9">
                                </div>
                                <div class="col-6 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">IELTS tương ứng *</label>
                                    <select name="speaking_ielts" id="speaking_ielts" class="form-select ielts-select" required onchange="calculateOverallBand()">
                                        <option value="">Chọn Band</option>
                                        <?php for($i=0.0; $i<=9.0; $i+=0.5): ?>
                                            <option value="<?= number_format($i, 1) ?>" <?= (isset($report['speaking_ielts']) && (float)$report['speaking_ielts'] == $i) ? 'selected' : '' ?>><?= number_format($i, 1) ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="col-12 col-md-4">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Link bài nói ghi âm/feedback</label>
                                    <input type="text" name="speaking_link" class="form-control" value="<?= e($report['speaking_link'] ?? '') ?>" placeholder="URL ghi âm">
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-outline fw-medium" style="font-size:0.8rem;">Nhận xét chung kỹ năng Nói</label>
                                    <textarea name="speaking_comment" class="form-control" rows="3" placeholder="Nhận xét chung cho kỹ năng nói..."><?= e($report['speaking_comment'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <!-- Speaking Criteria -->
                            <div class="p-2 border rounded" style="background: var(--surface-container-lowest);">
                                <span class="badge bg-secondary mb-2" style="font-size: 0.72rem;">Speaking Criteria Details</span>
                                <?php
                                $sp_criteria = [
                                    'fluency' => 'Fluency & Coherence',
                                    'lexical' => 'Lexical Resource',
                                    'grammar' => 'Grammatical Range & Accuracy',
                                    'pronunciation' => 'Pronunciation'
                                ];
                                foreach($sp_criteria as $c_key => $c_name): ?>
                                <div class="row g-2 mb-2 pb-2 border-bottom align-items-center">
                                    <div class="col-4 small fw-bold text-muted"><?= $c_name ?></div>
                                    <div class="col-2">
                                        <input type="text" name="speaking_details[<?= $c_key ?>][score]" class="form-control form-control-sm" value="<?= e($sp_details[$c_key]['score'] ?? '') ?>" placeholder="Score">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="speaking_details[<?= $c_key ?>][comment]" class="form-control form-control-sm" value="<?= e($sp_details[$c_key]['comment'] ?? '') ?>" placeholder="Nhận xét ngắn...">
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" onclick="switchTab('listening-reading-tab')">Bước trước</button>
                            <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold" onclick="switchTab('summary-tab')">Tiếp theo</button>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: ĐÁNH GIÁ TỔNG HỢP -->
                <div class="tab-pane fade" id="summary-pane" role="tabpanel" aria-labelledby="summary-tab">
                    <!-- Gộp nhận xét điểm mạnh, điểm yếu, phương án cải thiện -->
                    <div class="card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-4 border-bottom pb-2 text-primary">Đánh Giá & Nhận Xét Tổng Hợp</h5>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold d-flex align-items-center gap-1 text-success">
                                <span class="material-symbols-outlined fs-5">thumb_up</span> Điểm mạnh chung *
                            </label>
                            <textarea name="overall_strength" class="form-control" rows="3" required placeholder="Nêu các điểm mạnh chung của học viên..."><?= e($report['overall_strength'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold d-flex align-items-center gap-1 text-danger">
                                <span class="material-symbols-outlined fs-5">thumb_down</span> Điểm yếu cần khắc phục *
                            </label>
                            <textarea name="overall_weakness" class="form-control" rows="3" required placeholder="Nêu các mặt hạn chế học viên cần khắc phục..."><?= e($report['overall_weakness'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold d-flex align-items-center gap-1 text-primary">
                                <span class="material-symbols-outlined fs-5">trending_up</span> Phương án cải thiện & kiến nghị *
                            </label>
                            <textarea name="overall_improve" class="form-control" rows="3" required placeholder="Lộ trình và cách thức cải thiện trong thời gian tới..."><?= e($report['overall_improve'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <!-- Bảng điểm tổng kết -->
                    <div class="card-custom p-4 mb-4">
                        <h5 class="fw-bold mb-4 border-bottom pb-2 text-primary">Kết Quả Đánh Giá Tổng Kết</h5>
                        
                        <div class="row g-3">
                            <div class="col-6 col-md-4">
                                <label class="form-label fw-bold">Band điểm Overall</label>
                                <input type="text" name="overall_band" id="overall_band" class="form-control fw-bold text-primary bg-light" readonly value="<?= e($report['overall_band']) ?>" placeholder="Tính tự động">
                            </div>
                            <div class="col-6 col-md-4">
                                <label class="form-label fw-bold">Xếp loại *</label>
                                <select name="rating_result" id="rating_result" class="form-select fw-bold" required>
                                    <option value="Pass" <?= ($report['rating_result'] ?? 'Pass') === 'Pass' ? 'selected' : '' ?>>PASS (ĐẠT)</option>
                                    <option value="Fail" <?= ($report['rating_result'] ?? 'Pass') === 'Fail' ? 'selected' : '' ?>>FAIL (CHƯA ĐẠT)</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-4">
                                <label class="form-label fw-bold">Ngày đánh giá *</label>
                                <input type="date" name="report_date" class="form-control" required value="<?= e($report['report_date']) ?>">
                            </div>
                        </div>
                    </div>

                    <!-- Nút Actions -->
                    <div class="d-flex justify-content-between mb-5">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4 fw-bold" onclick="switchTab('writing-speaking-tab')">Bước trước</button>
                        <div class="d-flex gap-2">
                            <a href="<?= url('assessments') ?>" class="btn rounded-pill px-4 border" style="background:var(--surface-container-high);color:var(--on-surface);">
                                Hủy bỏ
                            </a>
                            <button type="submit" class="btn text-white fw-bold rounded-pill px-5" style="background:var(--primary);">
                                Lưu & Cập nhật
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- CỘT PHẢI: Card tham khảo kết quả học viên (Auto-fill reference) -->
        <div class="col-12 col-lg-4">
            <div class="card-custom p-4 position-sticky" style="top: 24px; max-height: 90vh; overflow-y: auto;">
                <h6 class="fw-bold text-outline text-uppercase mb-3 d-flex align-items-center gap-1" style="font-size:0.75rem;letter-spacing:1px;">
                    <span class="material-symbols-outlined fs-5">receipt_long</span>
                    Thông Tin Học Tập Tham Khảo
                </h6>
                <div id="referenceContent">
                    <div class="text-center py-4">
                        <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                        <p class="text-muted mt-2" style="font-size:0.8rem;">Đang tải dữ liệu học viên...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

document.addEventListener('DOMContentLoaded', function() {
    loadStudentData();
});

function loadStudentData() {
    const studentId = document.getElementById('student_id').value;
    const classId = document.getElementById('class_id').value;
    const refContainer = document.getElementById('referenceContent');
    
    if (!studentId || !classId) return;
    
    refContainer.replaceChildren();
    const spinDiv = document.createElement('div');
    spinDiv.className = 'text-center py-4';
    const spinner = document.createElement('div');
    spinner.className = 'spinner-border spinner-border-sm text-primary';
    spinner.setAttribute('role', 'status');
    const spinP = document.createElement('p');
    spinP.className = 'text-muted mt-2';
    spinP.style.fontSize = '0.8rem';
    spinP.textContent = 'Đang tải dữ liệu học viên...';
    spinDiv.append(spinner, spinP);
    refContainer.appendChild(spinDiv);
    
    // Call AJAX to fetch student data
    fetch('<?= url("api/assessments/student-data?student_id=") ?>' + studentId + '&class_id=' + classId)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            // Render rich student data
            let html = '';
            
            // 1. Chuyên cần (Attendance)
            let attHtml = '';
            if (data.attendance && data.attendance.length > 0) {
                let total = 0;
                let present = 0;
                let absent = 0;
                let late = 0;
                
                data.attendance.forEach(att => {
                    const c = parseInt(att.count);
                    total += c;
                    if (att.status === 'present') present = c;
                    else if (att.status === 'absent') absent = c;
                    else if (att.status === 'late') late = c;
                });
                
                const rate = total > 0 ? Math.round((present / total) * 100) : 0;
                
                attHtml = `
                    <div class="mb-3 p-3 border rounded bg-white">
                        <h6 class="fw-bold mb-2 text-primary d-flex align-items-center gap-1" style="font-size:0.85rem;">
                            <span class="material-symbols-outlined fs-5">assignment_turned_in</span>
                            Chuyên cần
                        </h6>
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small text-secondary">Tỷ lệ đi học:</span>
                            <span class="fw-bold text-success">${rate}%</span>
                        </div>
                        <div class="progress mb-2" style="height: 6px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: ${rate}%"></div>
                        </div>
                        <div class="d-flex justify-content-between small text-muted mt-1" style="font-size:0.72rem;">
                            <div>Có mặt: <strong class="text-dark">${present}</strong></div>
                            <div>Nghỉ học: <strong class="text-danger">${absent}</strong></div>
                            <div>Đi muộn: <strong class="text-warning">${late}</strong></div>
                        </div>
                    </div>
                `;
            } else {
                attHtml = `
                    <div class="mb-3 p-3 border rounded bg-white">
                        <h6 class="fw-bold mb-2 text-primary d-flex align-items-center gap-1" style="font-size:0.85rem;">
                            <span class="material-symbols-outlined fs-5">assignment_turned_in</span>
                            Chuyên cần
                        </h6>
                        <p class="text-muted mb-0" style="font-size:0.75rem; font-style:italic;">Chưa có dữ liệu chuyên cần.</p>
                    </div>
                `;
            }
            html += attHtml;
            
            // 2. Điểm số định kỳ (Grades)
            let gradeHtml = '';
            if (data.grade) {
                gradeHtml = `
                    <div class="mb-3 p-3 border rounded bg-white">
                        <h6 class="fw-bold mb-2 text-primary d-flex align-items-center gap-1" style="font-size:0.85rem;">
                            <span class="material-symbols-outlined fs-5">grade</span>
                            Điểm định kỳ
                        </h6>
                        <div class="row g-2 text-center text-dark">
                            <div class="col-4">
                                <div class="small text-muted" style="font-size: 0.72rem;">Giữa kỳ</div>
                                <div class="fw-bold text-primary fs-6">${data.grade.midterm_score || '—'}</div>
                            </div>
                            <div class="col-4">
                                <div class="small text-muted" style="font-size: 0.72rem;">Cuối kỳ</div>
                                <div class="fw-bold text-primary fs-6">${data.grade.final_score || '—'}</div>
                            </div>
                            <div class="col-4">
                                <div class="small text-muted" style="font-size: 0.72rem;">Trung bình</div>
                                <div class="fw-bold text-success fs-6">${data.grade.avg_score || '—'}</div>
                            </div>
                        </div>
                    </div>
                `;
            } else {
                gradeHtml = `
                    <div class="mb-3 p-3 border rounded bg-white">
                        <h6 class="fw-bold mb-2 text-primary d-flex align-items-center gap-1" style="font-size:0.85rem;">
                            <span class="material-symbols-outlined fs-5">grade</span>
                            Điểm định kỳ
                        </h6>
                        <p class="text-muted mb-0" style="font-size:0.75rem; font-style:italic;">Chưa có điểm định kỳ.</p>
                    </div>
                `;
            }
            html += gradeHtml;

            // 3. Bài tập trắc nghiệm (Quizzes)
            let quizHtml = `
                <div class="mb-3 p-3 border rounded bg-white">
                    <h6 class="fw-bold mb-2 text-primary d-flex align-items-center gap-1" style="font-size:0.85rem;">
                        <span class="material-symbols-outlined fs-5">quiz</span>
                        Trắc nghiệm (${data.quizzes ? data.quizzes.length : 0})
                    </h6>
            `;
            if (data.quizzes && data.quizzes.length > 0) {
                quizHtml += '<div class="d-flex flex-column gap-2" style="max-height: 180px; overflow-y: auto;">';
                data.quizzes.forEach(q => {
                    quizHtml += `
                        <div class="p-2 border rounded bg-light" style="font-size:0.75rem;">
                            <div class="fw-bold">${escapeHtml(q.title)}</div>
                            <div class="text-outline">Điểm nộp bài: <span class="fw-bold text-primary">${escapeHtml(q.score)}</span></div>
                            <div style="font-size:0.68rem;color:var(--outline);">${new Date(q.submitted_at).toLocaleDateString('vi-VN')}</div>
                        </div>
                    `;
                });
                quizHtml += '</div>';
            } else {
                quizHtml += '<p class="text-muted mb-0" style="font-size:0.75rem; font-style:italic;">Chưa làm bài trắc nghiệm nào.</p>';
            }
            quizHtml += '</div>';
            html += quizHtml;

            // 4. Bài tập tự luận (Assignments)
            let subHtml = `
                <div class="mb-3 p-3 border rounded bg-white">
                    <h6 class="fw-bold mb-2 text-primary d-flex align-items-center gap-1" style="font-size:0.85rem;">
                        <span class="material-symbols-outlined fs-5">description</span>
                        Lịch sử bài tự luận / Homework (${data.submissions ? data.submissions.length : 0})
                    </h6>
            `;
            if (data.submissions && data.submissions.length > 0) {
                subHtml += '<div class="d-flex flex-column gap-2" style="max-height: 220px; overflow-y: auto;">';
                data.submissions.forEach(s => {
                    subHtml += `
                        <div class="p-2 border rounded bg-light" style="font-size:0.75rem;">
                            <div class="fw-bold">${escapeHtml(s.title)}</div>
                            <div class="text-outline">Điểm: <span class="fw-bold text-success">${escapeHtml(s.grade || 'Chưa chấm')}</span></div>
                            ${s.feedback ? `<div class="text-muted fst-italic mt-1" style="font-size:0.7rem; border-top: 1px dashed #ccc; padding-top:4px; white-space: pre-wrap;">Nhận xét: ${escapeHtml(s.feedback)}</div>` : ''}
                            <div class="text-end" style="font-size:0.68rem;color:var(--outline);">${new Date(s.submitted_at).toLocaleDateString('vi-VN')}</div>
                        </div>
                    `;
                });
                subHtml += '</div>';
            } else {
                subHtml += '<p class="text-muted mb-0" style="font-size:0.75rem; font-style:italic;">Chưa nộp bài tự luận nào.</p>';
            }
            subHtml += '</div>';
            html += subHtml;

            const doc = new DOMParser().parseFromString(html, 'text/html');
            refContainer.replaceChildren(...doc.body.childNodes);
        } else {
            const errP = document.createElement('p');
            errP.className = 'text-danger';
            errP.style.fontSize = '0.82rem';
            errP.textContent = 'Lỗi tải dữ liệu: ' + (data.message || '');
            refContainer.replaceChildren(errP);
        }
    })
    .catch(err => {
        const errP = document.createElement('p');
        errP.className = 'text-danger';
        errP.style.fontSize = '0.82rem';
        errP.textContent = 'Lỗi kết nối hệ thống.';
        refContainer.replaceChildren(errP);
        console.error(err);
    });
}

function switchTab(tabId) {
    const tabEl = document.getElementById(tabId);
    if (tabEl) {
        bootstrap.Tab.getInstance(tabEl)?.show() || new bootstrap.Tab(tabEl).show();
    }
}

function calculateOverallBand() {
    const l = parseFloat(document.getElementById('listening_ielts').value) || 0;
    const r = parseFloat(document.getElementById('reading_ielts').value) || 0;
    const w = parseFloat(document.getElementById('writing_ielts').value) || 0;
    const s = parseFloat(document.getElementById('speaking_ielts').value) || 0;
    
    if (l && r && w && s) {
        const avg = (l + r + w + s) / 4;
        const rounded = Math.round(avg * 2) / 2;
        
        document.getElementById('overall_band').value = rounded.toFixed(1);
        
        // Auto recommend Rating
        const ratingResult = document.getElementById('rating_result');
        if (rounded >= 5.0) {
            ratingResult.value = 'Pass';
        } else {
            ratingResult.value = 'Fail';
        }
    } else {
        document.getElementById('overall_band').value = '';
    }
}

document.getElementById('editAssessmentForm').addEventListener('submit', function(e) {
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
            window.location.href = '<?= url("assessments/show/" . $report["id"]) ?>';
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