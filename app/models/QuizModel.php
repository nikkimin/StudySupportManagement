<?php
/**
 * QuizModel - Quản lý bài kiểm tra trắc nghiệm
 */
class QuizModel extends Model
{
    protected string $table = 'quizzes';

    // ─── QUIZ CRUD ───

    /** Lấy tất cả quiz của 1 giáo viên (qua classes + quiz_classes) */
    public function getByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT q.*, c.name AS class_name,
                    c.id AS class_id,
                    (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) AS question_count
             FROM quizzes q
             JOIN (
                 SELECT id AS quiz_id, class_id FROM quizzes
                 UNION
                 SELECT quiz_id, class_id FROM quiz_classes
             ) AS qmap ON qmap.quiz_id = q.id
             JOIN classes c ON c.id = qmap.class_id
             WHERE c.teacher_id = ?
             ORDER BY q.created_at DESC",
            [$teacherId]
        );
    }

    public function getAllQuizzesForAssign(): array
    {
        return $this->db->query(
            "SELECT q.*, 
                    (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) AS question_count
             FROM quizzes q
             ORDER BY q.title ASC"
        );
    }

    /** Lấy tất cả quiz kèm thông tin chi tiết (cho admin) */
    public function getAllWithDetails(): array
    {
        return $this->db->query(
            "SELECT q.*, c.name AS class_name,
                    c.id AS class_id,
                    (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) AS question_count
             FROM quizzes q
             LEFT JOIN (
                 SELECT id AS quiz_id, class_id FROM quizzes
                 UNION
                 SELECT quiz_id, class_id FROM quiz_classes
             ) AS qmap ON qmap.quiz_id = q.id
             LEFT JOIN classes c ON c.id = qmap.class_id
             ORDER BY q.created_at DESC"
        );
    }

    /** Lấy quiz theo class_id */
    public function getByClass(int $classId): array
    {
        return $this->db->query(
            "SELECT q.*,
                    (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) AS question_count
             FROM quizzes q
             WHERE q.class_id = ?
             ORDER BY q.created_at DESC",
            [$classId]
        );
    }
    public function getActiveByClassForStudent(int $classId, int $studentId): array
    {
        return $this->db->query(
            "SELECT DISTINCT q.*,
                    (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) AS question_count,
                    qs.score, qs.submitted_at, qs.id AS submission_id
             FROM quizzes q
             JOIN (
                 SELECT id AS quiz_id, class_id FROM quizzes WHERE is_active = 1
                 UNION
                 SELECT quiz_id, class_id FROM quiz_classes
             ) AS qmap ON qmap.quiz_id = q.id
             LEFT JOIN quiz_attempts qs ON qs.quiz_id = q.id AND qs.student_id = ? AND qs.submitted_at IS NOT NULL
             WHERE qmap.class_id = ? AND q.is_active = 1
             ORDER BY q.created_at DESC",
            [$studentId, $classId]
        );
    }
    public function getQuizzesByClass(int $classId): array
    {
        return $this->db->query(
            "SELECT DISTINCT q.*,
                    (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) AS question_count
             FROM quizzes q
             JOIN (
                 SELECT id AS quiz_id, class_id FROM quizzes
                 UNION
                 SELECT quiz_id, class_id FROM quiz_classes
             ) AS qmap ON qmap.quiz_id = q.id
             WHERE qmap.class_id = ?
             ORDER BY q.created_at DESC",
            [$classId]
        );
    }



    /** Lấy chi tiết quiz kèm câu hỏi + đáp án (dùng cho giáo viên) */
    public function getWithQuestions(int $quizId): array|false
    {
        return $this->getFullQuiz($quizId);
    }

    // ─── QUESTIONS ───

    /** Thêm câu hỏi (không thuộc section) */
    public function addQuestion(int $quizId, string $text, int $orderNum): string
    {
        $this->db->execute(
            "INSERT INTO quiz_questions (quiz_id, question_text, order_num) VALUES (?, ?, ?)",
            [$quizId, $text, $orderNum]
        );
        return $this->db->lastInsertId();
    }

    /** Xóa tất cả câu hỏi của quiz (cascade sẽ xóa options) */
    public function deleteQuestions(int $quizId): void
    {
        $this->db->execute("DELETE FROM quiz_questions WHERE quiz_id = ?", [$quizId]);
    }

    // ─── OPTIONS ───

    /** Thêm đáp án cho câu hỏi */
    public function addOption(int $questionId, string $text, bool $isCorrect, int $orderNum): string
    {
        $this->db->execute(
            "INSERT INTO quiz_options (question_id, option_text, is_correct, order_num) VALUES (?, ?, ?, ?)",
            [$questionId, $text, $isCorrect ? 1 : 0, $orderNum]
        );
        return $this->db->lastInsertId();
    }

    // ─── ATTEMPTS (Student) ───

    /** Đếm số lần đã làm */
    public function countAttempts(int $quizId, int $studentId): int
    {
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as cnt FROM quiz_attempts WHERE quiz_id = ? AND student_id = ?",
            [$quizId, $studentId]
        );
        return (int) ($row['cnt'] ?? 0);
    }

    /** Tạo lần làm bài mới */
    public function createAttempt(int $quizId, int $studentId, int $totalQuestions): string
    {
        $this->db->execute(
            "INSERT INTO quiz_attempts (quiz_id, student_id, total_questions) VALUES (?, ?, ?)",
            [$quizId, $studentId, $totalQuestions]
        );
        return $this->db->lastInsertId();
    }

    /** Lưu câu trả lời */
    public function saveAnswer(int $attemptId, int $questionId, ?int $optionId): void
    {
        $this->db->execute(
            "INSERT INTO quiz_attempt_answers (attempt_id, question_id, selected_option_id) VALUES (?, ?, ?)",
            [$attemptId, $questionId, $optionId]
        );
    }

    /** Chấm điểm và cập nhật attempt */
    public function gradeAttempt(int $attemptId): array
    {
        // Đếm số câu đúng
        $row = $this->db->queryOne(
            "SELECT COUNT(*) as correct_count
             FROM quiz_attempt_answers aa
             JOIN quiz_options o ON aa.selected_option_id = o.id
             WHERE aa.attempt_id = ? AND o.is_correct = 1",
            [$attemptId]
        );
        $correct = (int) ($row['correct_count'] ?? 0);

        // Lấy tổng câu hỏi
        $attempt = $this->db->queryOne(
            "SELECT total_questions, quiz_id FROM quiz_attempts WHERE id = ?",
            [$attemptId]
        );
        $total = (int) ($attempt['total_questions'] ?? 0);

        // Tính điểm trên thang 10
        $score = $total > 0 ? round(($correct / $total) * 10, 1) : 0;

        // Cập nhật
        $this->db->execute(
            "UPDATE quiz_attempts SET submitted_at = NOW(), score = ?, correct_count = ? WHERE id = ?",
            [$score, $correct, $attemptId]
        );

        return [
            'correct' => $correct,
            'total'   => $total,
            'score'   => $score,
            'quiz_id' => $attempt['quiz_id'],
        ];
    }

    /** Lấy kết quả attempt (cho trang kết quả) */
    public function getAttemptResult(int $attemptId): array|false
    {
        $attempt = $this->db->queryOne(
            "SELECT a.*, q.title AS quiz_title, q.pass_score, q.show_result
             FROM quiz_attempts a
             JOIN quizzes q ON a.quiz_id = q.id
             WHERE a.id = ?",
            [$attemptId]
        );
        if (!$attempt) return false;

        // Lấy chi tiết câu trả lời
        $attempt['answers'] = $this->db->query(
            "SELECT aa.question_id, aa.selected_option_id,
                    qq.question_text, qq.order_num,
                    o.option_text AS selected_text,
                    o.is_correct AS selected_is_correct,
                    (SELECT option_text FROM quiz_options WHERE question_id = qq.id AND is_correct = 1 LIMIT 1) AS correct_text
             FROM quiz_attempt_answers aa
             JOIN quiz_questions qq ON aa.question_id = qq.id
             LEFT JOIN quiz_options o ON aa.selected_option_id = o.id
             WHERE aa.attempt_id = ?
             ORDER BY qq.order_num ASC",
            [$attemptId]
        );

        return $attempt;
    }

    /** Lấy lịch sử làm bài của học sinh */
    public function getStudentAttempts(int $studentId): array
    {
        return $this->db->query(
            "SELECT a.*, q.title AS quiz_title, q.pass_score, c.name AS class_name
             FROM quiz_attempts a
             JOIN quizzes q ON a.quiz_id = q.id
             JOIN classes c ON q.class_id = c.id
             WHERE a.student_id = ?
             ORDER BY a.started_at DESC",
            [$studentId]
        );
    }

    /** Lấy danh sách quiz active cho học sinh (theo enrollment + quiz_classes) */
    public function getActiveForStudent(int $studentId): array
    {
        return $this->db->query(
            "SELECT DISTINCT q.*,
                    ec.id AS class_id,
                    ec.name AS class_name,
                    (SELECT COUNT(*) FROM quiz_questions WHERE quiz_id = q.id) AS question_count,
                    (SELECT COUNT(*) FROM quiz_attempts WHERE quiz_id = q.id AND student_id = ?) AS attempt_count
             FROM enrollments e
             JOIN classes ec ON ec.id = e.class_id
             JOIN quizzes q ON q.is_active = 1
                  AND (
                      q.class_id = e.class_id
                      OR EXISTS (SELECT 1 FROM quiz_classes qc WHERE qc.quiz_id = q.id AND qc.class_id = e.class_id)
                  )
             WHERE e.student_id = ? AND e.status = 'active'
             ORDER BY q.created_at DESC",
            [$studentId, $studentId]
        );
    }

    // ─── TEACHER: XEM KẾT QUẢ ───

    /**
     * Lấy toàn bộ bài đã nộp của tất cả lớp thuộc giáo viên (trang sổ điểm tổng hợp).
     */
    public function getAllAttemptsByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT a.id AS attempt_id, a.score, a.submitted_at,
                    a.correct_count, a.total_questions,
                    u.id AS student_id, u.full_name AS student_name, u.email,
                    q.id AS quiz_id, q.title AS quiz_title, q.pass_score,
                    c.id AS class_id, c.name AS class_name,
                    (SELECT COUNT(*) FROM writing_submissions ws
                     WHERE ws.attempt_id = a.id AND ws.graded_at IS NULL) AS pending_writing
             FROM quiz_attempts a
             JOIN quizzes q  ON a.quiz_id   = q.id
             JOIN classes c  ON q.class_id  = c.id
             JOIN users u    ON a.student_id = u.id
             WHERE c.teacher_id = ? AND a.submitted_at IS NOT NULL
             ORDER BY a.submitted_at DESC",
            [$teacherId]
        );
    }

    /** Lấy danh sách tất cả học sinh trong lớp kèm trạng thái đã làm/chưa làm quiz */
    public function getStudentStatusByQuiz(int $quizId): array
    {
        $quiz = $this->find($quizId);
        if (!$quiz) return [];

        // Lấy tất cả học sinh trong lớp
        $students = $this->db->query(
            "SELECT u.id, u.full_name, u.email, u.avatar
             FROM users u
             JOIN enrollments e ON e.student_id = u.id
             WHERE e.class_id = ? AND e.status = 'active'
             ORDER BY u.full_name ASC",
            [$quiz['class_id']]
        );

        // Lấy attempts của quiz này
        foreach ($students as &$s) {
            $s['attempts'] = $this->db->query(
                "SELECT id, started_at, submitted_at, score, correct_count, total_questions
                 FROM quiz_attempts
                 WHERE quiz_id = ? AND student_id = ?
                 ORDER BY started_at DESC",
                [$quizId, $s['id']]
            );
            $s['attempt_count'] = count($s['attempts']);
            $s['best_score'] = null;
            if ($s['attempt_count'] > 0) {
                $scores = array_column($s['attempts'], 'score');
                $scores = array_filter($scores, fn($v) => $v !== null);
                $s['best_score'] = !empty($scores) ? max($scores) : null;
            }
        }

        return $students;
    }

    /** Lấy tất cả attempts của quiz (cho bảng thống kê giáo viên) */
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

    // ─── MULTI-CLASS ─────────────────────────────────────────────

    /** Giao quiz cho nhiều lớp */
    public function assignToClasses(int $quizId, array $classIds): void
    {
        $this->db->execute("DELETE FROM `quiz_classes` WHERE quiz_id = ?", [$quizId]);
        foreach ($classIds as $cid) {
            $this->db->execute(
                "INSERT IGNORE INTO `quiz_classes` (quiz_id, class_id) VALUES (?, ?)",
                [$quizId, (int) $cid]
            );
        }
    }

    /** Lấy danh sách class_id của quiz */
    public function getClassIds(int $quizId): array
    {
        $rows = $this->db->query(
            "SELECT class_id FROM `quiz_classes` WHERE quiz_id = ?", [$quizId]
        );
        return array_column($rows, 'class_id');
    }

    public function assignToSingleClass(int $quizId, int $classId): void
    {
        $quiz = $this->find($quizId);
        if ($quiz && (int)$quiz['class_id'] === $classId) {
            return;
        }
        $this->db->execute(
            "INSERT IGNORE INTO `quiz_classes` (quiz_id, class_id) VALUES (?, ?)",
            [$quizId, $classId]
        );
    }

    public function unassignFromSingleClass(int $quizId, int $classId): void
    {
        $this->db->execute(
            "DELETE FROM `quiz_classes` WHERE quiz_id = ? AND class_id = ?",
            [$quizId, $classId]
        );
    }


    /** Lấy quiz active cho học sinh (check cả class_id cũ và quiz_classes) */
    public function getActiveForStudentV2(int $studentId): array
    {
        return $this->db->query(
            "SELECT DISTINCT q.*, c.name AS class_name
             FROM `quizzes` q
             JOIN `classes` c ON (
                 q.class_id = c.id
                 OR c.id IN (SELECT class_id FROM quiz_classes WHERE quiz_id = q.id)
             )
             JOIN `enrollments` e ON e.class_id = c.id AND e.student_id = ? AND e.status = 'active'
             WHERE q.is_active = 1
             ORDER BY q.created_at DESC",
            [$studentId]
        );
    }

    // ─── SECTIONS ────────────────────────────────────────────────

    /** Lấy sections kèm questions + options */
    public function getSectionsWithQuestions(int $quizId): array
    {
        $sections = $this->db->query(
            "SELECT * FROM `quiz_sections` WHERE quiz_id = ? ORDER BY order_num ASC",
            [$quizId]
        );
        foreach ($sections as &$s) {
            $s['questions'] = $this->db->query(
                "SELECT * FROM `quiz_questions` WHERE section_id = ? ORDER BY order_num ASC",
                [$s['id']]
            );
            foreach ($s['questions'] as &$q) {
                $q['options'] = $this->db->query(
                    "SELECT * FROM `quiz_options` WHERE question_id = ? ORDER BY order_num ASC",
                    [$q['id']]
                );
            }
        }
        return $sections;
    }

    /** Tạo section */
    public function addSection(int $quizId, array $data): string
    {
        $this->db->execute(
            "INSERT INTO `quiz_sections`
             (quiz_id, order_num, title, instruction, content_type, content_text, audio_url, audio_max_plays)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)",
            [
                $quizId,
                $data['order_num']      ?? 1,
                $data['title']          ?: null,
                $data['instruction']    ?: null,
                $data['content_type']   ?? 'none',
                $data['content_text']   ?: null,
                $data['audio_url']      ?: null,
                (int)($data['audio_max_plays'] ?? 0),
            ]
        );
        return $this->db->lastInsertId();
    }

    /** Xóa sections của quiz */
    public function deleteSections(int $quizId): void
    {
        $this->db->execute("DELETE FROM `quiz_sections` WHERE quiz_id = ?", [$quizId]);
    }

    /** Thêm câu hỏi vào section */
    public function addQuestionToSection(int $quizId, int $sectionId, string $text, int $orderNum): string
    {
        $this->db->execute(
            "INSERT INTO `quiz_questions` (quiz_id, section_id, question_text, order_num)
             VALUES (?, ?, ?, ?)",
            [$quizId, $sectionId, $text, $orderNum]
        );
        return $this->db->lastInsertId();
    }

    /** Lấy full quiz kèm sections + questions */
    public function getFullQuiz(int $quizId): array|false
    {
        $quiz = $this->find($quizId);
        if (!$quiz) return false;

        // Câu hỏi không thuộc section
        $quiz['questions'] = $this->db->query(
            "SELECT * FROM `quiz_questions` WHERE quiz_id = ? AND section_id IS NULL ORDER BY order_num ASC",
            [$quizId]
        );
        foreach ($quiz['questions'] as &$q) {
            $q['options'] = $this->db->query(
                "SELECT * FROM `quiz_options` WHERE question_id = ? ORDER BY order_num ASC",
                [$q['id']]
            );
        }

        $quiz['sections'] = $this->getSectionsWithQuestions($quizId);

        // Gộp tất cả câu hỏi
        $quiz['all_questions'] = [];
        foreach ($quiz['questions'] as $q) $quiz['all_questions'][] = $q;
        foreach ($quiz['sections'] as $s) {
            foreach ($s['questions'] as $q) $quiz['all_questions'][] = $q;
        }

        $quiz['class_ids'] = $this->getClassIds($quizId);

        return $quiz;
    }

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

    // ─── WRITING ─────────────────────────────────────────────────

    public function addWritingQuestion(int $quizId, ?int $sectionId, string $text, int $minWords, ?string $imageUrl, int $orderNum): string
    {
        $this->db->execute(
            "INSERT INTO `quiz_questions` (quiz_id, section_id, question_text, question_type, image_url, min_words, order_num)
             VALUES (?, ?, ?, 'writing', ?, ?, ?)",
            [$quizId, $sectionId, $text, $imageUrl, $minWords, $orderNum]
        );
        return $this->db->lastInsertId();
    }

    public function saveWritingAnswer(int $attemptId, int $questionId, string $answerText, int $wordCount): void
    {
        $this->db->execute(
            "INSERT INTO `writing_submissions` (attempt_id, question_id, answer_text, word_count)
             VALUES (?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE answer_text = VALUES(answer_text), word_count = VALUES(word_count), submitted_at = NOW()",
            [$attemptId, $questionId, $answerText, $wordCount]
        );
    }
    // Lưu câu trả lời viết của học sinh, nếu đã có thì cập nhật lại answer_text, word_count và submitted_at
    public function getPendingWritingByTeacher(int $teacherId): array
    {
        return $this->db->query(
            "SELECT ws.id AS submission_id, ws.attempt_id, ws.question_id,
                    ws.answer_text, ws.word_count, ws.submitted_at,
                    u.full_name AS student_name, u.avatar,
                    qq.question_text, qq.min_words, qq.image_url,
                    q.id AS quiz_id, q.title AS quiz_title,
                    c.name AS class_name
             FROM `writing_submissions` ws
             JOIN `quiz_attempts` a   ON ws.attempt_id  = a.id
             JOIN `users` u           ON a.student_id   = u.id
             JOIN `quiz_questions` qq ON ws.question_id = qq.id
             JOIN `quizzes` q         ON a.quiz_id      = q.id
             JOIN `classes` c         ON q.class_id     = c.id
             WHERE c.teacher_id = ? AND ws.graded_at IS NULL
             ORDER BY ws.submitted_at ASC",
            [$teacherId]
        );
    }

    public function gradeWriting(int $submissionId, float $score, string $feedback): void
    {
        $this->db->execute(
            "UPDATE `writing_submissions` SET score = ?, feedback = ?, graded_at = NOW() WHERE id = ?",
            [$score, $feedback, $submissionId]
        );
    }

    /**
     * Sau khi chấm 1 bài viết: nếu tất cả writing của attempt đã được chấm,
     * tính điểm tổng và cập nhật quiz_attempts.score.
     */
    public function checkAndUpdateAttemptScore(int $attemptId): void
    {
        $stat = $this->db->queryOne(
            "SELECT COUNT(*)                                                 AS total,
                    SUM(graded_at IS NOT NULL)                               AS graded,
                    AVG(CASE WHEN graded_at IS NOT NULL THEN score END)      AS avg_writing
             FROM `writing_submissions` WHERE attempt_id = ?",
            [$attemptId]
        );
        if (!$stat || (int)$stat['total'] === 0) return;
        if ((int)$stat['graded'] < (int)$stat['total']) return; // chưa chấm hết
        //thống kê số câu hỏi trắc nghiệm và câu trả lời đúng
        $attempt = $this->db->queryOne(
            "SELECT total_questions, correct_count FROM quiz_attempts WHERE id = ?",
            [$attemptId]
        );
        if (!$attempt) return;

        $mcqTotal    = (int) $attempt['total_questions']; //số câu hỏi trắc nghiệm
        $writingAvg  = (float) $stat['avg_writing']; //điểm trung bình câu trả lời

        if ($mcqTotal === 0) { //nếu không có câu hỏi trắc nghiệm, điểm cuối cùng là điểm trung bình câu trả lời
            $finalScore = round($writingAvg, 1);
        } else { //nếu có câu hỏi trắc nghiệm, tính điểm cuối cùng là điểm trung bình của điểm trắc nghiệm và điểm trung bình câu trả lời
            $mcqScore   = round(((int)$attempt['correct_count'] / $mcqTotal) * 10, 1);
            $finalScore = round(($mcqScore + $writingAvg) / 2, 1);
        }

        $this->db->execute(
            "UPDATE quiz_attempts SET score = ? WHERE id = ?",
            [$finalScore, $attemptId]
        );
    }

    public function getWritingSubmission(int $attemptId, int $questionId): array|false
    {
        return $this->db->queryOne(
            "SELECT * FROM `writing_submissions` WHERE attempt_id = ? AND question_id = ?",
            [$attemptId, $questionId]
        );
    }

    public function getWritingSubmissionsByAttempt(int $attemptId): array
    {
        return $this->db->query(
            "SELECT ws.*, qq.question_text, qq.min_words, qq.image_url, qq.order_num
             FROM `writing_submissions` ws
             JOIN `quiz_questions` qq ON ws.question_id = qq.id
             WHERE ws.attempt_id = ?
             ORDER BY qq.order_num ASC",
            [$attemptId]
        );
    }

    public function getWritingSubmissionById(int $submissionId): array|false
    {
        return $this->db->queryOne(
            "SELECT ws.*, qq.question_text, qq.min_words, qq.image_url,
                    u.full_name AS student_name,
                    a.student_id,
                    q.title AS quiz_title, q.id AS quiz_id, q.class_id,
                    a.started_at
             FROM `writing_submissions` ws
             JOIN `quiz_attempts` a   ON ws.attempt_id  = a.id
             JOIN `users` u           ON a.student_id   = u.id
             JOIN `quiz_questions` qq ON ws.question_id = qq.id
             JOIN `quizzes` q         ON a.quiz_id      = q.id
             WHERE ws.id = ?",
            [$submissionId]
        );
    }

}