<?php

class DocumentModel extends Model
{
    protected string $table = 'documents';

    public function getFilteredDocuments(string $keyword = '', array|string $category = 'all', string $accessType = 'all', string $userRole = ''): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `status` = 'published'";
        $params = [];

        $isStaff = in_array($userRole, ['admin', 'teacher', 'manager']);
        $isStudent = ($userRole === 'student');

        if ($isStaff) {
            if ($accessType !== 'all' && in_array($accessType, ['public', 'student', 'internal'])) {
                $sql .= " AND `access_type` = ?";
                $params[] = $accessType;
            }
        } elseif ($isStudent) {
            if ($accessType === 'public' || $accessType === 'student') {
                $sql .= " AND `access_type` = ?";
                $params[] = $accessType;
            } else {
                $sql .= " AND `access_type` IN ('public', 'student')";
            }
        } else {
            // Khách vãng lai chỉ xem bài công khai
            $sql .= " AND `access_type` = 'public'";
        }

        if ($keyword !== '') {
            $sql .= " AND (`title` LIKE ? OR `summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (is_array($category) && !empty($category)) {
            $cleanCategories = [];
            foreach ($category as $c) {
                if ($c === 'bo-de-mo-phong' || $c === 'bo-de') {
                    $cleanCategories[] = 'bo-de-r';
                    $cleanCategories[] = 'bo-de-l';
                    $cleanCategories[] = 'bo-de-w';
                    $cleanCategories[] = 'bo-de-s';
                } elseif ($c !== 'all' && $c !== '') {
                    $cleanCategories[] = $c;
                }
            }
            $cleanCategories = array_unique($cleanCategories);
            if (!empty($cleanCategories)) {
                $placeholders = implode(',', array_fill(0, count($cleanCategories), '?'));
                $sql .= " AND `category` IN ($placeholders)";
                foreach ($cleanCategories as $c) $params[] = $c;
            }
        } elseif (is_string($category) && $category !== 'all' && $category !== '') {
            if ($category === 'bo-de-mo-phong' || $category === 'bo-de') {
                $sql .= " AND `category` IN ('bo-de-r', 'bo-de-l', 'bo-de-w', 'bo-de-s')";
            } else {
                $sql .= " AND `category` = ?";
                $params[] = $category;
            }
        }

        $sql .= " ORDER BY `created_at` DESC";
        return $this->db->query($sql, $params);
    }

    public function getFilteredDocumentsForManagement(
        string $keyword = '', 
        array|string $status = '', 
        array|string $category = '', 
        string $date = '', 
        array|string $creatorIds = '',
        array|string $creatorRoles = '',
        int $updatedTime = 0,
        string $updatedUnit = '',
        ?int $currentUserId = null,
        int $isInternal = 0,
        array|string $accessType = ''
    ): array {
        $sql = "SELECT d.*, u.full_name as created_by_name FROM `{$this->table}` d LEFT JOIN `users` u ON d.created_by = u.id WHERE 1=1";
        $params = [];

        if ($currentUserId !== null) {
            $sql .= " AND (d.`status` != 'draft' OR d.`created_by` = ?)";
            $params[] = $currentUserId;
        }

        if (!empty($accessType) && $accessType !== 'all') {
            if (is_array($accessType)) {
                $placeholders = implode(',', array_fill(0, count($accessType), '?'));
                $sql .= " AND d.`access_type` IN ($placeholders)";
                foreach ($accessType as $at) $params[] = $at;
            } else {
                $sql .= " AND d.`access_type` = ?";
                $params[] = $accessType;
            }
        } elseif ($isInternal === 1) {
            $sql .= " AND d.`access_type` = 'internal'";
        }

        if ($keyword !== '') {
            $sql .= " AND (d.`title` LIKE ? OR d.`summary` LIKE ?)";
            $params[] = "%{$keyword}%";
            $params[] = "%{$keyword}%";
        }

        if (is_array($status) && !empty($status)) {
            $hasEmpty = in_array('empty', $status);
            $cleanStatus = array_filter($status, fn($s) => $s !== 'empty');
            
            $conds = [];
            if (!empty($cleanStatus)) {
                $placeholders = implode(',', array_fill(0, count($cleanStatus), '?'));
                $conds[] = "d.`status` IN ($placeholders)";
                foreach ($cleanStatus as $s) $params[] = $s;
            }
            if ($hasEmpty) {
                $conds[] = "(d.`status` IS NULL OR d.`status` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($status) && $status !== '') {
            if ($status === 'empty') {
                $sql .= " AND (d.`status` IS NULL OR d.`status` = '')";
            } else {
                $sql .= " AND d.`status` = ?";
                $params[] = $status;
            }
        }

        if (is_array($category) && !empty($category)) {
            $hasEmpty = in_array('empty', $category);
            $cleanCategory = array_filter($category, fn($c) => $c !== 'empty');
            
            $conds = [];
            if (!empty($cleanCategory)) {
                $placeholders = implode(',', array_fill(0, count($cleanCategory), '?'));
                $conds[] = "d.`category` IN ($placeholders)";
                foreach ($cleanCategory as $c) $params[] = $c;
            }
            if ($hasEmpty) {
                $conds[] = "(d.`category` IS NULL OR d.`category` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($category) && $category !== '') {
            if ($category === 'empty') {
                $sql .= " AND (d.`category` IS NULL OR d.`category` = '')";
            } else {
                $sql .= " AND d.`category` = ?";
                $params[] = $category;
            }
        }

        if (is_array($creatorIds) && !empty($creatorIds)) {
            $hasEmpty = in_array('empty', $creatorIds);
            $cleanIds = array_filter($creatorIds, fn($c) => $c !== 'empty');
            
            $conds = [];
            if (!empty($cleanIds)) {
                $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
                $conds[] = "d.`created_by` IN ($placeholders)";
                foreach ($cleanIds as $c) $params[] = $c;
            }
            if ($hasEmpty) {
                $conds[] = "(d.`created_by` IS NULL OR d.`created_by` = 0)";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($creatorIds) && $creatorIds !== '') {
            if ($creatorIds === 'empty') {
                $sql .= " AND (d.`created_by` IS NULL OR d.`created_by` = 0)";
            } else {
                $sql .= " AND d.`created_by` = ?";
                $params[] = $creatorIds;
            }
        }

        if (is_array($creatorRoles) && !empty($creatorRoles)) {
            $hasEmpty = in_array('empty', $creatorRoles);
            $cleanRoles = array_filter($creatorRoles, fn($c) => $c !== 'empty');
            
            $conds = [];
            if (!empty($cleanRoles)) {
                $placeholders = implode(',', array_fill(0, count($cleanRoles), '?'));
                $conds[] = "u.`role` IN ($placeholders)";
                foreach ($cleanRoles as $c) $params[] = $c;
            }
            if ($hasEmpty) {
                $conds[] = "(u.`role` IS NULL OR u.`role` = '')";
            }
            if (!empty($conds)) {
                $sql .= " AND (" . implode(' OR ', $conds) . ")";
            }
        } elseif (is_string($creatorRoles) && $creatorRoles !== '') {
            if ($creatorRoles === 'empty') {
                $sql .= " AND (u.`role` IS NULL OR u.`role` = '')";
            } else {
                $sql .= " AND u.`role` = ?";
                $params[] = $creatorRoles;
            }
        }

        if ($updatedTime > 0 && in_array($updatedUnit, ['DAY', 'MONTH', 'YEAR'])) {
            $sql .= " AND (d.`created_at` >= NOW() - INTERVAL ? {$updatedUnit} OR d.`updated_at` >= NOW() - INTERVAL ? {$updatedUnit})";
            $params[] = $updatedTime;
            $params[] = $updatedTime;
        }

        if ($date !== '') {
            if ($date === 'empty') {
                $sql .= " AND (d.`created_at` IS NULL OR d.`created_at` = '')";
            } else {
                $sql .= " AND (DATE(d.`created_at`) = ? OR DATE(d.`updated_at`) = ?)";
                $params[] = $date;
                $params[] = $date;
            }
        }

        $sql .= " ORDER BY d.`created_at` DESC";
        return $this->db->query($sql, $params);
    }

    public function getBySlug(string $slug, bool $canViewInternal = false): ?array
    {
        $sql = "SELECT d.*, u.full_name as author_name 
                FROM `{$this->table}` d 
                LEFT JOIN `users` u ON d.created_by = u.id 
                WHERE d.`slug` = ? AND d.`status` = 'published'";
        if (!$canViewInternal) {
            $sql .= " AND (d.`is_internal` = 0 OR d.`is_internal` IS NULL)";
        }
        $sql .= " LIMIT 1";
        
        $result = $this->db->query($sql, [$slug]);
        return $result ? $result[0] : null;
    }

    /**
     * Chuyển đổi chuỗi đáp án thô (JSON hoặc text từng dòng) thành mảng [câu => đáp án]
     */
    public function parseAnswerKeys(?string $rawKeys): array
    {
        if (empty($rawKeys)) return [];
        $decoded = json_decode($rawKeys, true);
        if (is_array($decoded)) {
            if (isset($decoded['answers']) && is_array($decoded['answers'])) {
                return $decoded['answers'];
            }
            return $decoded;
        }

        $lines = preg_split('/\r\n|\r|\n/', trim($rawKeys));
        $answers = [];
        $idx = 1;
        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') continue;
            if (preg_match('/^(\d+)[\.\:\-\s]+(.+)$/', $line, $m)) {
                $answers[(int)$m[1]] = trim($m[2]);
            } else {
                $answers[$idx] = $line;
            }
            $idx++;
        }
        return $answers;
    }

    /**
     * Tự động chấm điểm bài tự luyện mô phỏng Reading / Listening
     */
    public function gradePractice(int $documentId, array $submittedAnswers): array
    {
        $doc = $this->find($documentId);
        if (!$doc) return ['score' => 0, 'correct' => 0, 'total' => 0, 'details' => []];

        $correctKeys = [];
        if (!empty($doc['quiz_id'])) {
            require_once __DIR__ . '/QuizModel.php';
            $quizModel = new QuizModel();
            $fullQuiz = $quizModel->getFullQuiz((int)$doc['quiz_id']);
            if ($fullQuiz && !empty($fullQuiz['parts'])) {
                $qIdx = 1;
                foreach ($fullQuiz['parts'] as $p) {
                    foreach ($p['sections'] as $s) {
                        foreach ($s['answers'] as $a) {
                            $correctKeys[$qIdx] = $a['answer_text'];
                            $qIdx++;
                        }
                    }
                }
            }
        }

        if (empty($correctKeys)) {
            $correctKeys = $this->parseAnswerKeys($doc['answer_keys'] ?? '');
        }

        $total = count($correctKeys);
        if ($total === 0 && !empty($doc['total_questions'])) {
            $total = (int)$doc['total_questions'];
        }
        if ($total === 0) {
            $total = count($submittedAnswers);
        }

        $correct = 0;
        $details = [];

        for ($q = 1; $q <= $total; $q++) {
            $userAns = trim((string)($submittedAnswers[$q] ?? ''));
            $correctAns = trim((string)($correctKeys[$q] ?? ''));
            
            $isCorrect = false;
            if ($correctAns !== '' && $userAns !== '') {
                $possibleAnswers = array_map('trim', preg_split('/[\/\|]/', $correctAns));
                foreach ($possibleAnswers as $pa) {
                    if (strcasecmp($userAns, $pa) === 0) {
                        $isCorrect = true;
                        break;
                    }
                }
            }

            if ($isCorrect) {
                $correct++;
            }

            $details[$q] = [
                'question_num'   => $q,
                'user_answer'    => $userAns,
                'correct_answer' => $correctAns,
                'is_correct'     => $isCorrect
            ];
        }

        $score = $total > 0 ? round(($correct / $total) * 10, 1) : 0;

        return [
            'score'   => $score,
            'correct' => $correct,
            'total'   => $total,
            'details' => $details
        ];
    }

    /**
     * Lưu kết quả lượt làm bài tự luyện
     */
    public function savePracticeAttempt(array $data): string
    {
        $this->db->execute(
            "INSERT INTO `document_practice_attempts` 
             (`document_id`, `user_id`, `guest_name`, `guest_phone`, `guest_email`, `score`, `correct_count`, `total_questions`, `answers_json`, `writing_content`, `created_at`) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())",
            [
                $data['document_id'],
                $data['user_id'] ?? null,
                $data['guest_name'] ?? null,
                $data['guest_phone'] ?? null,
                $data['guest_email'] ?? null,
                $data['score'] ?? null,
                $data['correct_count'] ?? 0,
                $data['total_questions'] ?? 0,
                $data['answers_json'] ?? null,
                $data['writing_content'] ?? null,
            ]
        );
        return $this->db->lastInsertId();
    }

    /**
     * Lấy chi tiết lượt làm bài tự luyện
     */
    public function getPracticeAttempt(int $id): ?array
    {
        $sql = "SELECT a.*, d.title as document_title, d.category as document_category, d.slug as document_slug, d.writing_guide, d.file_path, d.audio_url
                FROM `document_practice_attempts` a
                JOIN `documents` d ON a.document_id = d.id
                WHERE a.id = ? LIMIT 1";
        $row = $this->db->queryOne($sql, [$id]);
        return $row ?: null;
    }

    /**
     * Đồng bộ bài kiểm tra/bài tập từ quizzes sang kho tài liệu (bộ đề tự luyện mô phỏng)
     */
    public function syncFromQuiz(int $quizId, array $options = []): array
    {
        require_once __DIR__ . '/QuizModel.php';
        $quizModel = new QuizModel();
        $quiz = $quizModel->getFullQuiz($quizId);
        if (!$quiz) {
            throw new \Exception("Quiz ID #{$quizId} không tồn tại.");
        }

        $skill = $quiz['skill_type'] ?? 'reading';
        $docCategory = match($skill) {
            'listening' => 'bo-de-l',
            'writing'   => 'bo-de-w',
            default     => 'bo-de-r',
        };

        // Trích xuất đáp án liên tục 1, 2, 3...
        $answerLines = [];
        $qNum = 1;
        if (!empty($quiz['parts'])) {
            foreach ($quiz['parts'] as $part) {
                foreach ($part['sections'] as $sec) {
                    foreach ($sec['answers'] as $ans) {
                        $val = trim($ans['answer_text'] ?? '');
                        $answerLines[] = "{$qNum}. {$val}";
                        $qNum++;
                    }
                }
            }
        }
        $answerKeysText = !empty($options['answer_keys']) ? $options['answer_keys'] : implode("\n", $answerLines);
        $totalQuestions = !empty($options['total_questions']) 
            ? (int)$options['total_questions'] 
            : ((int)($quiz['total_questions'] ?: count($answerLines)));

        $duration = !empty($options['duration_minutes']) 
            ? (int)$options['duration_minutes'] 
            : ((int)($quiz['duration_minutes'] ?: 60));

        $accessType = $options['access_type'] ?? 'public';
        $isInternal = ($accessType === 'internal') ? 1 : 0;
        $status = $options['status'] ?? 'published';
        $writingGuide = $options['writing_guide'] ?? '';
        $createdBy = $options['created_by'] ?? ($quiz['created_by'] ?: null);
        $title = !empty($options['title']) ? trim($options['title']) : $quiz['title'];
        $summary = !empty($options['summary']) 
            ? trim($options['summary']) 
            : ($quiz['description'] ?: "Bộ đề tự luyện mô phỏng IELTS " . strtoupper($skill) . " - " . $title);
        $content = !empty($options['content']) 
            ? trim($options['content']) 
            : ("<p>Bộ đề tự luyện mô phỏng kỹ năng " . strtoupper($skill) . " được đồng bộ tự động từ đề thi: <strong>" . htmlspecialchars($title) . "</strong>.</p>");

        $existing = $this->db->queryOne("SELECT * FROM documents WHERE quiz_id = ? LIMIT 1", [$quizId]);

        if ($existing) {
            $docId = (int)$existing['id'];
            $slug = $existing['slug'];
            $this->update($docId, [
                'title'            => $title,
                'summary'          => $summary,
                'content'          => $content,
                'category'         => $docCategory,
                'access_type'      => $accessType,
                'is_internal'      => $isInternal,
                'file_path'        => $quiz['pdf_url'],
                'audio_url'        => $quiz['audio_url'],
                'duration_minutes' => $duration,
                'total_questions'  => $totalQuestions,
                'answer_keys'      => $answerKeysText,
                'writing_guide'    => $writingGuide ?: ($existing['writing_guide'] ?? ''),
                'status'           => $status,
                'updated_at'       => date('Y-m-d H:i:s'),
            ]);

            return ['id' => $docId, 'slug' => $slug, 'action' => 'updated'];
        } else {
            $baseSlug = slugify($title);
            $slug = $baseSlug;
            $counter = 1;
            while ($this->db->queryOne("SELECT id FROM documents WHERE slug = ?", [$slug])) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            $docId = (int)$this->create([
                'title'            => $title,
                'slug'             => $slug,
                'summary'          => $summary,
                'content'          => $content,
                'thumbnail'        => null,
                'category'         => $docCategory,
                'access_type'      => $accessType,
                'is_internal'      => $isInternal,
                'file_path'        => $quiz['pdf_url'],
                'audio_url'        => $quiz['audio_url'],
                'duration_minutes' => $duration,
                'total_questions'  => $totalQuestions,
                'answer_keys'      => $answerKeysText,
                'writing_guide'    => $writingGuide,
                'quiz_id'          => $quizId,
                'status'           => $status,
                'created_by'       => $createdBy,
                'created_at'       => date('Y-m-d H:i:s'),
                'updated_at'       => date('Y-m-d H:i:s'),
            ]);

            return ['id' => $docId, 'slug' => $slug, 'action' => 'created'];
        }
    }
}