<?php
/**
 * QuizModel v2 - Quản lý bài kiểm tra (Exercise / Test)
 * Hỗ trợ 3 kỹ năng: Listening, Reading, Writing
 * Cấu trúc: Quiz > Part > Section > Answers
 */
class QuizModel extends Model
{
    protected string $table = 'quizzes';

    // ═══════════════════════════════════════════════════════════
    // QUIZ CRUD
    // ═══════════════════════════════════════════════════════════

    /** Lấy tất cả quiz của giáo viên (qua classes) */
    public function getByTeacher(int $teacherId, ?bool $inLibrary = false): array
    {
        $libraryCondition = "";
        if ($inLibrary === false) {
            $libraryCondition = " AND (q.is_in_library = 0 OR q.is_in_library IS NULL)";
        } elseif ($inLibrary === true) {
            $libraryCondition = " AND q.is_in_library = 1";
        }

        return $this->db->query(
            "SELECT q.*,
                    GROUP_CONCAT(DISTINCT c.name SEPARATOR ', ') AS class_names,
                    d.id AS document_id, d.slug AS document_slug, d.access_type AS document_access_type, d.thumbnail AS document_thumbnail
             FROM quizzes q
             LEFT JOIN quiz_classes qc ON qc.quiz_id = q.id
             LEFT JOIN classes c ON c.id = qc.class_id
             LEFT JOIN documents d ON d.quiz_id = q.id
             WHERE (c.teacher_id = ? OR q.created_by = ?){$libraryCondition}
             GROUP BY q.id
             ORDER BY q.created_at DESC",
            [$teacherId, $teacherId]
        );
    }

    /** Lấy tất cả quiz kèm thông tin (cho admin) */
    public function getAllWithDetails(?bool $inLibrary = false): array
    {
        $libraryCondition = "";
        if ($inLibrary === false) {
            $libraryCondition = " WHERE (q.is_in_library = 0 OR q.is_in_library IS NULL)";
        } elseif ($inLibrary === true) {
            $libraryCondition = " WHERE q.is_in_library = 1";
        }

        return $this->db->query(
            "SELECT q.*,
                    GROUP_CONCAT(DISTINCT c.name SEPARATOR ', ') AS class_names,
                    d.id AS document_id, d.slug AS document_slug, d.access_type AS document_access_type, d.thumbnail AS document_thumbnail
             FROM quizzes q
             LEFT JOIN quiz_classes qc ON qc.quiz_id = q.id
             LEFT JOIN classes c ON c.id = qc.class_id
             LEFT JOIN documents d ON d.quiz_id = q.id
             {$libraryCondition}
             GROUP BY q.id
             ORDER BY q.created_at DESC"
        );
    }

    /** Tổng số câu hỏi của quiz */
    public function getQuestionCount(int $quizId): int
    {
        $row = $this->db->queryOne(
            "SELECT COALESCE(SUM(s.question_count), 0) AS total
             FROM quiz_sections s
             WHERE s.quiz_id = ?",
            [$quizId]
        );
        return (int) ($row['total'] ?? 0);
    }

    // ═══════════════════════════════════════════════════════════
    // PARTS
    // ═══════════════════════════════════════════════════════════

    /** Thêm Part */
    public function addPart(int $quizId, array $data): string
    {
        $this->db->execute(
            "INSERT INTO quiz_parts (quiz_id, order_num, title) VALUES (?, ?, ?)",
            [$quizId, $data['order_num'] ?? 1, $data['title'] ?? null]
        );
        return $this->db->lastInsertId();
    }

    /** Xóa tất cả parts (cascade xóa sections + answers) */
    public function deleteParts(int $quizId): void
    {
        $this->db->execute("DELETE FROM quiz_parts WHERE quiz_id = ?", [$quizId]);
    }

    /** Lấy parts của quiz */
    public function getParts(int $quizId): array
    {
        return $this->db->query(
            "SELECT * FROM quiz_parts WHERE quiz_id = ? ORDER BY order_num ASC",
            [$quizId]
        );
    }

    // ═══════════════════════════════════════════════════════════
    // SECTIONS
    // ═══════════════════════════════════════════════════════════

    /** Thêm Section vào Part */
    public function addSection(int $partId, int $quizId, array $data): string
    {
        $this->db->execute(
            "INSERT INTO quiz_sections
             (part_id, quiz_id, order_num, title, question_type, question_count, option_count)
             VALUES (?, ?, ?, ?, ?, ?, ?)",
            [
                $partId,
                $quizId,
                $data['order_num'] ?? 1,
                $data['title'] ?? null,
                $data['question_type'],
                (int) ($data['question_count'] ?? 1),
                (int) ($data['option_count'] ?? 4),
            ]
        );
        return $this->db->lastInsertId();
    }

    /** Lấy sections của quiz kèm answers */
    public function getSectionsWithAnswers(int $quizId): array
    {
        $sections = $this->db->query(
            "SELECT s.*, p.title AS part_title, p.order_num AS part_order
             FROM quiz_sections s
             JOIN quiz_parts p ON p.id = s.part_id
             WHERE s.quiz_id = ?
             ORDER BY p.order_num ASC, s.order_num ASC",
            [$quizId]
        );
        foreach ($sections as &$s) {
            $s['answers'] = $this->db->query(
                "SELECT * FROM quiz_answers WHERE section_id = ? ORDER BY question_num ASC",
                [$s['id']]
            );
        }
        return $sections;
    }

    // ═══════════════════════════════════════════════════════════
    // ANSWERS (Đáp án giáo viên nhập)
    // ═══════════════════════════════════════════════════════════

    /** Thêm đáp án cho 1 câu trong section */
    public function addAnswer(int $sectionId, int $questionNum, ?string $answerText): string
    {
        $this->db->execute(
            "INSERT INTO quiz_answers (section_id, question_num, answer_text) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE answer_text = VALUES(answer_text)",
            [$sectionId, $questionNum, $answerText]
        );
        return $this->db->lastInsertId();
    }

    // ═══════════════════════════════════════════════════════════
    // MULTI-CLASS
    // ═══════════════════════════════════════════════════════════

    /** Giao quiz cho nhiều lớp */
    public function assignToClasses(int $quizId, array $classIds): void
    {
        $this->db->execute("DELETE FROM quiz_classes WHERE quiz_id = ?", [$quizId]);
        foreach ($classIds as $cid) {
            $this->db->execute(
                "INSERT IGNORE INTO quiz_classes (quiz_id, class_id) VALUES (?, ?)",
                [$quizId, (int) $cid]
            );
        }
    }

    /** Lấy danh sách class_id */
    public function getClassIds(int $quizId): array
    {
        $rows = $this->db->query(
            "SELECT class_id FROM quiz_classes WHERE quiz_id = ?",
            [$quizId]
        );
        return array_column($rows, 'class_id');
    }

    // ═══════════════════════════════════════════════════════════
    // FULL QUIZ (kèm Parts + Sections + Answers)
    // ═══════════════════════════════════════════════════════════

    /** Lấy quiz đầy đủ cấu trúc Part > Section > Answers */
    public function getFullQuiz(int $quizId): array|false
    {
        $quiz = $this->find($quizId);
        if (!$quiz) return false;

        // Lấy Parts
        $quiz['parts'] = $this->getParts($quizId);

        // Lấy Sections + Answers cho mỗi Part
        foreach ($quiz['parts'] as &$part) {
            $part['sections'] = $this->db->query(
                "SELECT * FROM quiz_sections WHERE part_id = ? AND quiz_id = ? ORDER BY order_num ASC",
                [$part['id'], $quizId]
            );
            foreach ($part['sections'] as &$section) {
                $section['answers'] = $this->db->query(
                    "SELECT * FROM quiz_answers WHERE section_id = ? ORDER BY question_num ASC",
                    [$section['id']]
                );
            }
        }

        // Tính tổng câu hỏi
        $quiz['total_questions'] = $this->getQuestionCount($quizId);

        // Lấy class_ids
        $quiz['class_ids'] = $this->getClassIds($quizId);

        return $quiz;
    }

    // ═══════════════════════════════════════════════════════════
    // ACCESS CODE (Mã truy cập 5 số cho bài kiểm tra)
    // ═══════════════════════════════════════════════════════════

    /** Tạo mã truy cập 5 số ngẫu nhiên unique */
    public function generateAccessCode(): string
    {
        do {
            $code = str_pad((string) random_int(0, 99999), 5, '0', STR_PAD_LEFT);
            $exists = $this->db->queryOne(
                "SELECT id FROM quizzes WHERE access_code = ? AND is_active = 1",
                [$code]
            );
        } while ($exists);

        return $code;
    }

    /** Xác thực mã truy cập */
    public function verifyAccessCode(int $quizId, string $code): bool
    {
        $quiz = $this->find($quizId);
        if (!$quiz || $quiz['category'] !== 'test') return false;
        return $quiz['access_code'] === $code;
    }

    // ═══════════════════════════════════════════════════════════
    // FILE UPLOAD (PDF + Audio)
    // ═══════════════════════════════════════════════════════════

    /**
     * Upload file PDF hoặc Audio
     * @param string $inputName Tên input trong form (VD: 'pdf_file', 'audio_file')
     * @param string $type 'pdf' hoặc 'audio'
     * @return string|null Đường dẫn relative nếu upload thành công, null nếu không
     */
    public function uploadFile(string $inputName, string $type): ?string
    {
        $tmp   = $_FILES[$inputName]['tmp_name'] ?? '';
        $error = $_FILES[$inputName]['error'] ?? UPLOAD_ERR_NO_FILE;

        if ($error !== UPLOAD_ERR_OK || empty($tmp)) {
            return null;
        }

        $finfo    = new \finfo(FILEINFO_MIME_TYPE);
        $mime     = strtolower((string)$finfo->file($tmp));
        $origName = $_FILES[$inputName]['name'] ?? '';
        $fileExt  = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        if ($type === 'pdf') {
            $allowedPdfMimes = [
                'application/pdf',
                'application/x-pdf',
                'application/acrobat',
                'applications/vnd.pdf',
                'text/pdf',
                'application/octet-stream',
            ];
            if (!in_array($mime, $allowedPdfMimes, true) || $fileExt !== 'pdf') {
                return null;
            }
            $maxSize = 20 * 1024 * 1024; // 20MB
            $subDir  = 'pdf';
            $ext     = 'pdf';
        } elseif ($type === 'audio') {
            $allowedAudioMimes = [
                'audio/mpeg',
                'audio/mp3',
                'audio/mpg',
                'audio/x-mpeg',
                'audio/wav',
                'audio/x-wav',
                'audio/wave',
                'audio/x-pn-wav',
                'application/octet-stream',
            ];
            if (!in_array($mime, $allowedAudioMimes, true) || !in_array($fileExt, ['mp3', 'wav'], true)) {
                return null;
            }
            $maxSize = 50 * 1024 * 1024; // 50MB
            $subDir  = 'audio';
            $ext     = ($fileExt === 'wav' || str_contains($mime, 'wav')) ? 'wav' : 'mp3';
        } else {
            return null;
        }

        if ($_FILES[$inputName]['size'] > $maxSize) {
            return null;
        }

        $dir = dirname(__DIR__, 2) . '/public/uploads/quiz/' . $subDir . '/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $filename = uniqid("quiz_{$type}_", true) . '.' . $ext;
        if (!move_uploaded_file($tmp, $dir . $filename)) {
            return null;
        }

        return "uploads/quiz/{$subDir}/{$filename}";
    }

    // ═══════════════════════════════════════════════════════════
    // ATTEMPTS (Lượt làm bài)
    // ═══════════════════════════════════════════════════════════

    /** Đếm số lần đã làm CHÍNH THỨC (không tính lượt luyện tập) */
    public function countAttempts(int $quizId, int $studentId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as cnt FROM quiz_attempts WHERE quiz_id = ? AND student_id = ? AND is_practice = 0 AND status != 'archived'",
            [$quizId, $studentId]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    /** Số lượt bổ sung mà giáo viên đã cấp thêm cho học viên với bài này */
    public function countExtraAttempts(int $quizId, int $studentId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as cnt FROM quiz_extra_attempts WHERE quiz_id = ? AND student_id = ?",
            [$quizId, $studentId]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    /** Giới hạn lượt làm hiệu lực = max_attempts gốc + số lượt được cấp thêm (0 = không giới hạn) */
    public function getEffectiveMaxAttempts(int $quizId, int $studentId, int $baseMax): int
    {
        if ($baseMax === 0) return 0; // vốn đã không giới hạn
        return $baseMax + $this->countExtraAttempts($quizId, $studentId);
    }

    /** Giáo viên cấp thêm 1 lượt làm bài cho học viên */
    public function grantExtraAttempt(int $quizId, int $studentId, ?int $grantedBy = null, ?string $note = null): string
    {
        $this->db->execute(
            "INSERT INTO quiz_extra_attempts (quiz_id, student_id, granted_by, note) VALUES (?, ?, ?, ?)",
            [$quizId, $studentId, $grantedBy, $note]
        );
        return $this->db->lastInsertId();
    }

    /** Tạo lượt làm bài mới. $isPractice = true khi học viên đã hết lượt chính thức và đang luyện tập lại. */
    public function createAttempt(int $quizId, int $studentId, int $totalQuestions = 0, bool $isPractice = false): string
    {
        $this->db->execute(
            "INSERT INTO quiz_attempts (quiz_id, student_id, total_questions, is_practice) VALUES (?, ?, ?, ?)",
            [$quizId, $studentId, $totalQuestions, $isPractice ? 1 : 0]
        );
        return $this->db->lastInsertId();
    }

    /** Lưu câu trả lời của học sinh (L/R) */
    public function saveAttemptAnswer(int $attemptId, int $sectionId, int $questionNum, ?string $answerText): void
    {
        $this->db->execute(
            "INSERT INTO quiz_attempt_answers (attempt_id, section_id, question_num, answer_text) VALUES (?, ?, ?, ?)",
            [$attemptId, $sectionId, $questionNum, $answerText]
        );
    }

    /** Lưu bài viết Writing */
    public function saveWritingSubmission(int $attemptId, int $taskNum, string $answerText, int $wordCount): void
    {
        $this->db->execute(
            "INSERT INTO writing_submissions (attempt_id, task_num, answer_text, word_count)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE answer_text = VALUES(answer_text), word_count = VALUES(word_count), submitted_at = NOW()",
            [$attemptId, $taskNum, $answerText, $wordCount]
        );
    }

    // ═══════════════════════════════════════════════════════════
    // GRADING — Chấm điểm tự động (Listening / Reading)
    // ═══════════════════════════════════════════════════════════

    /**
     * Chấm điểm tự động cho bài Listening/Reading.
     * So sánh quiz_attempt_answers.answer_text với quiz_answers.answer_text
     */
    public function gradeAttempt(int $attemptId): array
    {
        $attempt = $this->db->queryOne(
            "SELECT total_questions, quiz_id FROM quiz_attempts WHERE id = ?",
            [$attemptId]
        );
        if (!$attempt) return ['correct' => 0, 'total' => 0, 'score' => 0, 'quiz_id' => 0];

        $total   = (int) $attempt['total_questions'];
        $correct = 0;

        // Group student answers by section so we can grade mcq_multiple as a set!
        $studentAnswers = $this->db->query(
            "SELECT aa.id, aa.section_id, aa.question_num, aa.answer_text,
                    s.question_type
             FROM quiz_attempt_answers aa
             JOIN quiz_sections s ON s.id = aa.section_id
             WHERE aa.attempt_id = ?
             ORDER BY aa.section_id ASC, aa.question_num ASC",
            [$attemptId]
        );

        $grouped = [];
        foreach ($studentAnswers as $sa) {
            $grouped[$sa['section_id']]['type'] = $sa['question_type'];
            $grouped[$sa['section_id']]['answers'][] = $sa;
        }

        foreach ($grouped as $sectionId => $secData) {
            $type = $secData['type'];
            $answers = $secData['answers'];

            // Get correct answers for this section
            $correctAnswers = $this->db->query(
                "SELECT question_num, answer_text FROM quiz_answers WHERE section_id = ? ORDER BY question_num ASC",
                [$sectionId]
            );
            $correctMap = [];
            foreach ($correctAnswers as $ca) {
                $correctMap[$ca['question_num']] = $ca['answer_text'];
            }

            if ($type === 'mcq_multiple') {
                // Grade as a set!
                $correctSet = array_map('strtoupper', array_map('trim', array_values(array_filter($correctMap, fn($v) => $v !== null && $v !== ''))));
                
                $tempCorrectSet = $correctSet;
                $studentResultFlags = [];
                $matchedCount = 0;

                foreach ($answers as $sa) {
                    $val = strtoupper(trim($sa['answer_text'] ?? ''));
                    $isCorrectFlag = 0;
                    if ($val !== '') {
                        $matchIndex = array_search($val, $tempCorrectSet);
                        if ($matchIndex !== false) {
                            $isCorrectFlag = 1;
                            $matchedCount++;
                            unset($tempCorrectSet[$matchIndex]); // Prevent duplicate matching
                        }
                    }
                    $studentResultFlags[$sa['id']] = $isCorrectFlag;
                }

                $correct += $matchedCount;

                // Update is_correct in DB
                foreach ($studentResultFlags as $saId => $flag) {
                    $this->db->execute(
                        "UPDATE quiz_attempt_answers SET is_correct = ? WHERE id = ?",
                        [$flag, $saId]
                    );
                }
            } else {
                // Standard 1-to-1 grading
                foreach ($answers as $sa) {
                    $correctText = $correctMap[$sa['question_num']] ?? null;
                    if ($correctText === null) continue;

                    $isCorrect = $this->compareAnswers(
                        $sa['answer_text'] ?? '',
                        $correctText,
                        $type
                    );

                    if ($isCorrect) $correct++;

                    $this->db->execute(
                        "UPDATE quiz_attempt_answers SET is_correct = ? WHERE id = ?",
                        [$isCorrect ? 1 : 0, $sa['id']]
                    );
                }
            }
        }

        // Tính điểm theo thang điểm IELTS 9.0
        $score = $total > 0 ? round(($correct / $total) * 9.0, 1) : 0.0;

        // Cập nhật attempt
        $this->db->execute(
            "UPDATE quiz_attempts SET submitted_at = NOW(), score = ?, correct_count = ? WHERE id = ?",
            [$score, $correct, $attemptId]
        );

        return [
            'correct'  => $correct,
            'total'    => $total,
            'score'    => $score,
            'quiz_id'  => $attempt['quiz_id'],
        ];
    }

    /**
     * So sánh đáp án học sinh vs đáp án đúng
     * - MCQ: so sánh chính xác (A = A)
     * - MCQ Multiple: so sánh set (A,C,E = C,A,E — thứ tự không quan trọng)
     * - Fill-in, Short Answer, Map Labeling: case-insensitive, trim
     * - T/F/NG, Y/N/NG: case-insensitive
     * - Matching: case-insensitive
     */
    private function compareAnswers(string $student, string $correct, string $questionType): bool
    {
        $student = trim($student);
        $correct = trim($correct);

        if ($student === '' || $correct === '') return false;

        switch ($questionType) {
            case 'mcq_single':
                return strtoupper($student) === strtoupper($correct);

            case 'true_false_ng':
            case 'yes_no_ng':
                $normalizeTf = function(string $val): string {
                    $u = strtoupper(trim($val));
                    if ($u === 'T') return 'TRUE';
                    if ($u === 'F') return 'FALSE';
                    if ($u === 'NG') return 'NOT GIVEN';
                    if ($u === 'Y') return 'YES';
                    if ($u === 'N') return 'NO';
                    return $u;
                };
                return $normalizeTf($student) === $normalizeTf($correct);

            case 'mcq_multiple':
                // So sánh set: "A,C,E" vs "C,A,E"
                $studentSet = array_values(array_filter(array_map('trim', explode(',', strtoupper($student))), fn($x) => $x !== ''));
                $correctSet = array_values(array_filter(array_map('trim', explode(',', strtoupper($correct))), fn($x) => $x !== ''));
                sort($studentSet);
                sort($correctSet);
                return $studentSet === $correctSet;

            case 'fill_in':
            case 'short_answer':
            case 'map_labeling':
            case 'matching':
                $correctVariants = array_map('trim', explode('/', mb_strtolower($correct)));
                return in_array(mb_strtolower($student), $correctVariants, true);

            default:
                return strtoupper($student) === strtoupper($correct);
        }
    }

    // ═══════════════════════════════════════════════════════════
    // GRADING — Chấm bài Writing (Rubric IELTS)
    // ═══════════════════════════════════════════════════════════

    /** Chấm điểm bài Writing với rubric 4 tiêu chí */
    public function gradeWriting(int $submissionId, array $scores, string $feedback): void
    {
        $ta = round_ielts_band((float) ($scores['task_achievement'] ?? 0));
        $cc = round_ielts_band((float) ($scores['coherence'] ?? 0));
        $lr = round_ielts_band((float) ($scores['lexical'] ?? 0));
        $gr = round_ielts_band((float) ($scores['grammar'] ?? 0));
        $total = round_ielts_band(($ta + $cc + $lr + $gr) / 4);

        $this->db->execute(
            "UPDATE writing_submissions
             SET score_task_achievement = ?, score_coherence = ?, score_lexical = ?, score_grammar = ?,
                 score = ?, feedback = ?, graded_at = NOW()
             WHERE id = ?",
            [$ta, $cc, $lr, $gr, $total, $feedback, $submissionId]
        );
    }

    /**
     * Kiểm tra & cập nhật điểm attempt sau khi chấm xong tất cả writing.
     * Bài Writing: điểm attempt = trung bình điểm các tasks.
     * Bài L/R kèm writing (mixed): (mcqScore + writingAvg) / 2
     * Nhưng trong v2, mỗi bài chỉ 1 kỹ năng, nên:
     *   - Writing quiz: attempt.score = avg writing scores (đã đổi sang thang 10)
     */
    public function checkAndUpdateAttemptScore(int $attemptId): void
    {
        $stat = $this->db->queryOne(
            "SELECT COUNT(*) AS total,
                    SUM(graded_at IS NOT NULL) AS graded,
                    AVG(CASE WHEN graded_at IS NOT NULL THEN score END) AS avg_writing
             FROM writing_submissions WHERE attempt_id = ?",
            [$attemptId]
        );
        if (!$stat || (int)$stat['total'] === 0) return;
        if ((int)$stat['graded'] < (int)$stat['total']) return; // chưa chấm hết

        // Writing quiz: điểm = trung bình các tiêu chí, thang 9.0 IELTS
        $writingAvg = (float) $stat['avg_writing'];
        $finalScore = round_ielts_band($writingAvg);

        $this->db->execute(
            "UPDATE quiz_attempts SET score = ?, submitted_at = COALESCE(submitted_at, NOW()) WHERE id = ?",
            [$finalScore, $attemptId]
        );
    }

    // ═══════════════════════════════════════════════════════════
    // ATTEMPT RESULTS
    // ═══════════════════════════════════════════════════════════

    /** Lấy kết quả attempt (cho trang kết quả) */
    public function getAttemptResult(int $attemptId): array|false
    {
        $attempt = $this->db->queryOne(
            "SELECT a.*, q.title AS quiz_title, q.pass_score, q.show_result,
                    q.skill_type, q.category, q.pdf_url
             FROM quiz_attempts a
             JOIN quizzes q ON a.quiz_id = q.id
             WHERE a.id = ?",
            [$attemptId]
        );
        if (!$attempt) return false;

        // Lấy chi tiết câu trả lời (L/R)
        $attempt['answers'] = $this->db->query(
            "SELECT aa.section_id, aa.question_num, aa.answer_text AS student_answer,
                    aa.is_correct,
                    ca.answer_text AS correct_answer,
                    s.question_type, s.title AS section_title,
                    p.title AS part_title, p.order_num AS part_order
             FROM quiz_attempt_answers aa
             JOIN quiz_sections s ON s.id = aa.section_id
             JOIN quiz_parts p ON p.id = s.part_id
             LEFT JOIN quiz_answers ca ON ca.section_id = aa.section_id AND ca.question_num = aa.question_num
             WHERE aa.attempt_id = ?
             ORDER BY p.order_num ASC, s.order_num ASC, aa.question_num ASC",
            [$attemptId]
        );

        return $attempt;
    }

    /** Lấy lịch sử làm bài của học sinh */
    public function getStudentAttempts(int $studentId): array
    {
        return $this->db->query(
            "SELECT a.*, q.title AS quiz_title, q.pass_score, q.skill_type, q.category,
                    q.writing_task_count, q.pdf_url,
                    (SELECT c.name FROM quiz_classes qc JOIN classes c ON c.id = qc.class_id WHERE qc.quiz_id = q.id LIMIT 1) AS class_name,
                    (SELECT l.order_num FROM quiz_classes qc JOIN lessons l ON l.id = qc.lesson_id WHERE qc.quiz_id = q.id LIMIT 1) AS lesson_order_num,
                    (SELECT l.title FROM quiz_classes qc JOIN lessons l ON l.id = qc.lesson_id WHERE qc.quiz_id = q.id LIMIT 1) AS lesson_title
             FROM quiz_attempts a
             JOIN quizzes q ON a.quiz_id = q.id
             WHERE a.student_id = ?
             ORDER BY a.started_at DESC",
            [$studentId]
        );
    }

    /** Lấy quiz active cho học sinh kèm thông tin buổi học & kết quả */
    public function getActiveForStudent(int $studentId): array
    {
        return $this->db->query(
            "SELECT DISTINCT q.*,
                    c.name AS class_name,
                    qc.lesson_id,
                    l.order_num AS lesson_order_num,
                    l.title AS lesson_title,
                    cs.session_date,
                    cs.topic AS session_topic,
                    (SELECT COALESCE(SUM(s.question_count), 0) FROM quiz_sections s WHERE s.quiz_id = q.id) AS question_count,
                    (SELECT COUNT(*) FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND is_practice = 0 AND status != 'archived') AS attempt_count,
                    (SELECT COUNT(*) FROM quiz_extra_attempts WHERE quiz_id = q.id AND student_id = ?) AS extra_attempts,
                    (SELECT score FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND submitted_at IS NOT NULL AND status != 'archived' ORDER BY submitted_at DESC LIMIT 1) AS score,
                    (SELECT id FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND submitted_at IS NOT NULL AND status != 'archived' ORDER BY submitted_at DESC LIMIT 1) AS submission_id
             FROM quizzes q
             LEFT JOIN quiz_classes qc ON qc.quiz_id = q.id
             LEFT JOIN classes c ON c.id = qc.class_id
             LEFT JOIN enrollments e ON e.class_id = c.id AND e.student_id = ? AND e.status = 'active'
             LEFT JOIN lessons l ON l.id = qc.lesson_id
             LEFT JOIN class_sessions cs ON cs.id = l.class_session_id
             WHERE q.is_active = 1 AND (q.is_in_library = 0 OR q.is_in_library IS NULL) AND (e.student_id IS NOT NULL OR qc.quiz_id IS NULL)
             ORDER BY q.created_at DESC",
            [$studentId, $studentId, $studentId, $studentId, $studentId]
        );
    }

    /** Lấy quiz active cho học sinh theo lớp học cụ thể */
    public function getActiveByClassForStudent(int $classId, int $studentId): array
    {
        return $this->db->query(
            "SELECT DISTINCT q.*,
                    c.name AS class_name,
                    qc.lesson_id,
                    l.order_num AS lesson_order_num,
                    l.title AS lesson_title,
                    cs.session_date,
                    cs.topic AS session_topic,
                    (SELECT COALESCE(SUM(s.question_count), 0) FROM quiz_sections s WHERE s.quiz_id = q.id) AS question_count,
                    (SELECT COUNT(*) FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND is_practice = 0 AND status != 'archived') AS attempt_count,
                    (SELECT COUNT(*) FROM quiz_extra_attempts WHERE quiz_id = q.id AND student_id = ?) AS extra_attempts,
                    (SELECT score FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND submitted_at IS NOT NULL AND status != 'archived' ORDER BY submitted_at DESC LIMIT 1) AS score,
                    (SELECT id FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND submitted_at IS NOT NULL AND status != 'archived' ORDER BY submitted_at DESC LIMIT 1) AS submission_id
             FROM quizzes q
             LEFT JOIN quiz_classes qc ON qc.quiz_id = q.id
             LEFT JOIN classes c ON c.id = qc.class_id
             LEFT JOIN enrollments e ON e.class_id = c.id AND e.student_id = ? AND e.status = 'active'
             LEFT JOIN lessons l ON l.id = qc.lesson_id
             LEFT JOIN class_sessions cs ON cs.id = l.class_session_id
             WHERE q.is_active = 1 AND (q.is_in_library = 0 OR q.is_in_library IS NULL)
               AND (NOT EXISTS (SELECT 1 FROM quiz_classes qc_all WHERE qc_all.quiz_id = q.id)
                    OR (c.id = ? AND e.student_id IS NOT NULL))
             ORDER BY q.created_at DESC",
            [$studentId, $studentId, $studentId, $studentId, $studentId, $classId]
        );
    }

    /** Lấy quiz cho 1 buổi học cụ thể của học sinh */
    public function getByLessonForStudent(int $lessonId, int $studentId): array
    {
        return $this->db->query(
            "SELECT DISTINCT q.*,
                    c.name AS class_name,
                    qc.lesson_id,
                    l.order_num AS lesson_order_num,
                    l.title AS lesson_title,
                    (SELECT COALESCE(SUM(s.question_count), 0) FROM quiz_sections s WHERE s.quiz_id = q.id) AS question_count,
                    (SELECT COUNT(*) FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND is_practice = 0 AND status != 'archived') AS attempt_count,
                    (SELECT score FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND submitted_at IS NOT NULL AND status != 'archived' ORDER BY submitted_at DESC LIMIT 1) AS score,
                    (SELECT id FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ? AND submitted_at IS NOT NULL AND status != 'archived' ORDER BY submitted_at DESC LIMIT 1) AS submission_id
             FROM quiz_classes qc
             JOIN quizzes q ON q.id = qc.quiz_id AND q.is_active = 1
             JOIN classes c ON c.id = qc.class_id
             JOIN enrollments e ON e.class_id = c.id
             LEFT JOIN lessons l ON l.id = qc.lesson_id
             WHERE qc.lesson_id = ? AND e.student_id = ? AND e.status = 'active'
             ORDER BY q.created_at DESC",
            [$studentId, $studentId, $studentId, $lessonId, $studentId]
        );
    }

    // ═══════════════════════════════════════════════════════════
    // TEACHER: Xem kết quả & Chấm Writing
    // ═══════════════════════════════════════════════════════════

    /** Danh sách trạng thái làm bài của học sinh theo quiz */
    public function getStudentStatusByQuiz(int $quizId): array
    {
        // Lấy danh sách class_ids
        $classIds = $this->getClassIds($quizId);
        if (empty($classIds)) return [];

        $placeholders = implode(',', array_fill(0, count($classIds), '?'));
        $students = $this->db->query(
            "SELECT DISTINCT u.id, u.full_name, u.email, u.avatar
             FROM users u
             JOIN enrollments e ON e.student_id = u.id
             WHERE e.class_id IN ({$placeholders}) AND e.status = 'active'
             ORDER BY u.full_name ASC",
            $classIds
        );

        foreach ($students as &$s) {
            $s['attempts'] = $this->db->query(
                "SELECT id, started_at, submitted_at, score, correct_count, total_questions, is_practice,
                        status, disqualification_reason, disqualified_by, disqualified_at
                 FROM quiz_attempts
                 WHERE quiz_id = ? AND student_id = ?
                 ORDER BY started_at DESC",
                [$quizId, $s['id']]
            );
            // Chỉ tính lượt & điểm CHÍNH THỨC (bỏ qua các lượt luyện tập lại và lượt archived)
            $officialAttempts   = array_filter($s['attempts'], fn($a) => empty($a['is_practice']) && ($a['status'] ?? '') !== 'archived');
            $practiceAttempts   = array_filter($s['attempts'], fn($a) => !empty($a['is_practice']));
            $s['attempt_count'] = count($officialAttempts);
            $s['practice_count'] = count($practiceAttempts);
            $s['best_score'] = null;
            if (!empty($officialAttempts)) {
                $validAttempts = array_filter($officialAttempts, fn($a) => !in_array($a['status'] ?? 'submitted', ['disqualified', 'archived'], true));
                $scores = array_filter(array_column($validAttempts, 'score'), fn($v) => $v !== null);
                $s['best_score'] = !empty($scores) ? max($scores) : null;
            }
            $s['extra_attempts'] = $this->countExtraAttempts($quizId, (int) $s['id']);
        }

        return $students;
    }

    /** Bài writing chờ chấm */
    public function getPendingWritingByTeacher(int $teacherId = 0): array
    {
        $where = $teacherId > 0 ? "WHERE c.teacher_id = ? AND ws.graded_at IS NULL" : "WHERE ws.graded_at IS NULL";
        $params = $teacherId > 0 ? [$teacherId] : [];
        return $this->db->query(
            "SELECT ws.id AS submission_id, ws.attempt_id, ws.task_num,
                    ws.answer_text, ws.word_count, ws.submitted_at,
                    u.full_name AS student_name, u.avatar,
                    q.id AS quiz_id, q.title AS quiz_title, q.pdf_url,
                    GROUP_CONCAT(DISTINCT c.name SEPARATOR ', ') AS class_name
             FROM writing_submissions ws
             JOIN quiz_attempts a ON ws.attempt_id = a.id
             JOIN users u ON a.student_id = u.id
             JOIN quizzes q ON a.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             JOIN classes c ON c.id = qc.class_id
             {$where}
             GROUP BY ws.id
             ORDER BY ws.submitted_at ASC",
            $params
        );
    }

    /** Bài writing đã được chấm */
    public function getGradedWritingByTeacher(int $teacherId = 0, int $limit = 100): array
    {
        $where = $teacherId > 0 ? "WHERE c.teacher_id = ? AND ws.graded_at IS NOT NULL" : "WHERE ws.graded_at IS NOT NULL";
        $params = $teacherId > 0 ? [$teacherId, $limit] : [$limit];
        return $this->db->query(
            "SELECT ws.id AS submission_id, ws.attempt_id, ws.task_num,
                    ws.answer_text, ws.word_count, ws.submitted_at, ws.graded_at,
                    ws.score, ws.score_task_achievement, ws.score_coherence,
                    ws.score_lexical, ws.score_grammar, ws.feedback,
                    u.full_name AS student_name, u.avatar,
                    q.id AS quiz_id, q.title AS quiz_title, q.pdf_url,
                    GROUP_CONCAT(DISTINCT c.name SEPARATOR ', ') AS class_name
             FROM writing_submissions ws
             JOIN quiz_attempts a ON ws.attempt_id = a.id
             JOIN users u ON a.student_id = u.id
             JOIN quizzes q ON a.quiz_id = q.id
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             JOIN classes c ON c.id = qc.class_id
             {$where}
             GROUP BY ws.id
             ORDER BY ws.graded_at DESC
             LIMIT ?",
            $params
        );
    }

    /** Hủy bài thi do vi phạm quy chế (Disqualify) */
    public function disqualifyAttempt(int $attemptId, string $reason, int $actorId): bool
    {
        return $this->db->execute(
            "UPDATE quiz_attempts
             SET status = 'disqualified',
                 score = 0.0,
                 disqualification_reason = ?,
                 disqualified_by = ?,
                 disqualified_at = NOW()
             WHERE id = ?",
            [$reason, $actorId, $attemptId]
        );
    }

    /** Đặt lại bài thi / lượt thi (Reset Attempt) - Lưu trữ lịch sử (Archive) và cấp lượt làm mới */
    public function resetAttempt(int $attemptId, int $actorId, string $reason = ''): bool
    {
        $att = $this->getAttemptResult($attemptId);
        if (!$att) return false;

        $note = "Đặt lại lượt thi bởi user #{$actorId}" . ($reason !== '' ? ". Lý do: {$reason}" : '');
        $this->db->execute(
            "UPDATE quiz_attempts 
             SET status = 'archived',
                 disqualification_reason = ?
             WHERE id = ?",
            [$note, $attemptId]
        );
        $this->grantExtraAttempt((int)$att['quiz_id'], (int)$att['student_id'], $actorId, $reason);
        return true;
    }

    /** Xóa vĩnh viễn lượt làm bài (Chỉ Admin) */
    public function deleteAttempt(int $attemptId, int $actorId = 0): bool
    {
        // 1. Xóa chi tiết answers & writing submissions phụ thuộc
        $this->db->execute("DELETE FROM quiz_attempt_answers WHERE attempt_id = ?", [$attemptId]);
        $this->db->execute("DELETE FROM writing_submissions WHERE attempt_id = ?", [$attemptId]);
        
        // 2. Xóa attempt
        return $this->db->execute("DELETE FROM quiz_attempts WHERE id = ?", [$attemptId]);
    }

    /** Lấy writing submission theo ID */
    public function getWritingSubmissionById(int $submissionId): array|false
    {
        return $this->db->queryOne(
            "SELECT ws.*,
                    u.full_name AS student_name,
                    a.student_id, a.started_at,
                    q.title AS quiz_title, q.id AS quiz_id, q.pdf_url, q.writing_task_count
             FROM writing_submissions ws
             JOIN quiz_attempts a ON ws.attempt_id = a.id
             JOIN users u ON a.student_id = u.id
             JOIN quizzes q ON a.quiz_id = q.id
             WHERE ws.id = ?",
            [$submissionId]
        );
    }

    /** Lấy tất cả writing submissions của 1 attempt */
    public function getWritingSubmissionsByAttempt(int $attemptId): array
    {
        return $this->db->query(
            "SELECT * FROM writing_submissions WHERE attempt_id = ? ORDER BY task_num ASC",
            [$attemptId]
        );
    }

    /** Lấy tất cả attempts của quiz */
    public function getAllAttemptsByQuiz(int $quizId): array
    {
        return $this->db->query(
            "SELECT a.*, u.full_name, u.email
             FROM quiz_attempts a
             JOIN users u ON a.student_id = u.id
             WHERE a.quiz_id = ?
             ORDER BY a.submitted_at DESC",
            [$quizId]
        );
    }

    // ═══════════════════════════════════════════════════════════
    // EMBED URL HELPER
    // ═══════════════════════════════════════════════════════════

    /** Chuyển YouTube/Drive URL sang embed URL */
    public static function toEmbedUrl(string $url): string
    {
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1] . '?rel=0&enablejsapi=1';
        }
        if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $m)) {
            return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
        }
        return $url;
    }

    // ═══════════════════════════════════════════════════════════
    // CLASS ASSIGNMENT HELPERS
    // ═══════════════════════════════════════════════════════════

    public function getQuizzesByClass(int $classId): array
    {
        return $this->db->query(
            "SELECT DISTINCT q.*, qc.lesson_id,
                    (SELECT COALESCE(SUM(s.question_count), 0) FROM quiz_sections s WHERE s.quiz_id = q.id) AS question_count
             FROM quizzes q
             JOIN quiz_classes qc ON qc.quiz_id = q.id
             WHERE qc.class_id = ?
             ORDER BY q.created_at DESC",
            [$classId]
        );
    }

    public function getAllQuizzesForAssign(): array
    {
        return $this->db->query(
            "SELECT q.*,
                    (SELECT COALESCE(SUM(s.question_count), 0) FROM quiz_sections s WHERE s.quiz_id = q.id) AS question_count
             FROM quizzes q
             ORDER BY q.created_at DESC"
        );
    }

    public function assignToSingleClass(int $quizId, int $classId, ?int $lessonId = null): void
    {
        $this->db->execute(
            "INSERT IGNORE INTO quiz_classes (quiz_id, class_id, lesson_id) VALUES (?, ?, ?)",
            [$quizId, $classId, $lessonId]
        );
    }

    public function unassignFromSingleClass(int $quizId, int $classId, ?int $lessonId = null): void
    {
        if ($lessonId !== null) {
            $this->db->execute(
                "DELETE FROM quiz_classes WHERE quiz_id = ? AND class_id = ? AND lesson_id = ?",
                [$quizId, $classId, $lessonId]
            );
        } else {
            $this->db->execute(
                "DELETE FROM quiz_classes WHERE quiz_id = ? AND class_id = ? AND lesson_id IS NULL",
                [$quizId, $classId]
            );
        }
    }

    /**
     * Lấy danh sách lịch sử làm bài theo mốc thời gian (cho Giáo viên / Admin / Manager)
     * Sắp xếp theo mốc thời gian nộp / bắt đầu mới nhất
     */
    public function getAttemptsHistoryForTeacher(int $teacherId = 0, array $filters = []): array
    {
        $params = [];
        $where = [];

        if ($teacherId > 0) {
            $where[] = "(q.created_by = ? OR EXISTS (
                SELECT 1 FROM quiz_classes qc2 
                JOIN classes c2 ON c2.id = qc2.class_id 
                WHERE qc2.quiz_id = q.id AND c2.teacher_id = ?
            ))";
            $params[] = $teacherId;
            $params[] = $teacherId;
        }

        if (!empty($filters['category'])) {
            $where[] = "q.category = ?";
            $params[] = $filters['category'];
        }

        if (!empty($filters['skill_type'])) {
            $where[] = "q.skill_type = ?";
            $params[] = $filters['skill_type'];
        }

        if (!empty($filters['status'])) {
            if ($filters['status'] === 'active') {
                $where[] = "q.is_active = 1";
            } elseif ($filters['status'] === 'inactive') {
                $where[] = "q.is_active = 0";
            }
        }

        if (!empty($filters['class_ids'])) {
            $classIds = array_filter(array_map('intval', (array)$filters['class_ids']));
            if (!empty($classIds)) {
                $cPlaceholders = implode(',', array_fill(0, count($classIds), '?'));
                $where[] = "EXISTS (
                    SELECT 1 FROM quiz_classes qc3 
                    WHERE qc3.quiz_id = q.id AND qc3.class_id IN ({$cPlaceholders})
                )";
                foreach ($classIds as $cid) {
                    $params[] = $cid;
                }
            }
        }

        if (!empty($filters['keyword'])) {
            $kw = '%' . trim($filters['keyword']) . '%';
            $where[] = "(u.full_name LIKE ? OR u.email LIKE ? OR q.title LIKE ?)";
            $params[] = $kw;
            $params[] = $kw;
            $params[] = $kw;
        }

        $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

        $sql = "SELECT a.id, a.quiz_id, a.student_id, a.total_questions, a.correct_count, a.score, 
                       a.status, a.disqualification_reason, a.is_practice, a.started_at, a.submitted_at,
                       u.full_name AS student_name, u.email AS student_email, u.avatar AS student_avatar,
                       q.title AS quiz_title, q.category, q.skill_type, q.pass_score, q.duration_minutes,
                       (SELECT c.name 
                        FROM quiz_classes qc 
                        JOIN enrollments e ON e.class_id = qc.class_id AND e.student_id = a.student_id 
                        JOIN classes c ON c.id = qc.class_id 
                        WHERE qc.quiz_id = a.quiz_id 
                        LIMIT 1) AS class_name
                FROM quiz_attempts a
                JOIN users u ON u.id = a.student_id
                JOIN quizzes q ON q.id = a.quiz_id
                {$whereClause}
                ORDER BY COALESCE(a.submitted_at, a.started_at) DESC";

        return $this->db->query($sql, $params);
    }
}