<?php
/**
 * GradeAndWritingWorkflowTest - Module 4 Unit Tests
 */

class GradeAndWritingWorkflowTest extends TestCase
{
    private QuizModel $quizModel;
    private ChangeRequestModel $changeRequestModel;
    private Database $db;
    private PDO $pdo;

    private int $teacherId = 9991;
    private int $studentId = 9992;
    private int $managerId = 9993;
    private int $courseId = 4;
    private int $classId = 9994;
    private int $quizId = 9995;
    private int $attemptId = 0;
    private int $submissionId = 0;

    public function setUp(): void
    {
        parent::setUp();

        $this->quizModel = new QuizModel();
        $this->changeRequestModel = new ChangeRequestModel();
        $this->db = Database::getInstance();
        $this->pdo = $this->db->getConnection();

        // Clean up any test fixtures from previous runs
        $this->cleanupModuleTestData();

        // Seed mock users
        $this->pdo->exec("INSERT INTO users (id, full_name, email, password, role, status) VALUES 
            ({$this->teacherId}, 'Test Teacher', 'teacher_test_mod4@test.com', 'pwd', 'teacher', 'active'),
            ({$this->studentId}, 'Test Student', 'student_test_mod4@test.com', 'pwd', 'student', 'active'),
            ({$this->managerId}, 'Test Manager', 'manager_test_mod4@test.com', 'pwd', 'manager', 'active')
            ON DUPLICATE KEY UPDATE full_name=VALUES(full_name)");

        // Seed mock class
        $this->pdo->exec("INSERT INTO classes (id, name, course_id, teacher_id, status) VALUES
            ({$this->classId}, 'Test Class Mod4', {$this->courseId}, {$this->teacherId}, 'active')
            ON DUPLICATE KEY UPDATE name=VALUES(name)");

        // Seed mock enrollment
        $this->pdo->exec("INSERT INTO enrollments (student_id, class_id, status, enrolled_at) VALUES
            ({$this->studentId}, {$this->classId}, 'active', NOW())
            ON DUPLICATE KEY UPDATE status='active'");

        // Seed mock quiz
        $this->pdo->exec("INSERT INTO quizzes (id, title, description, category, skill_type, score_scale, pdf_url, pass_score, max_attempts, is_active, created_by) VALUES
            ({$this->quizId}, 'Mock IELTS Test', 'Desc', 'test', 'writing', 'ielts', '/sample.pdf', 5.0, 3, 1, {$this->teacherId})
            ON DUPLICATE KEY UPDATE title=VALUES(title)");

        // Link quiz to class
        $this->pdo->exec("INSERT INTO quiz_classes (quiz_id, class_id) VALUES ({$this->quizId}, {$this->classId})
            ON DUPLICATE KEY UPDATE class_id=VALUES(class_id)");

        // Seed attempt
        $stmt = $this->pdo->prepare("INSERT INTO quiz_attempts (quiz_id, student_id, total_questions, correct_count, score, status, started_at, submitted_at)
            VALUES (?, ?, 1, 1, 6.0, 'submitted', NOW(), NOW())");
        $stmt->execute([$this->quizId, $this->studentId]);
        $this->attemptId = (int)$this->pdo->lastInsertId();

        // Seed writing submission
        $stmt = $this->pdo->prepare("INSERT INTO writing_submissions (attempt_id, task_num, answer_text, word_count, score_task_achievement, score_coherence, score_lexical, score_grammar, score, feedback, graded_at, submitted_at)
            VALUES (?, 1, 'Sample IELTS essay content for testing', 250, 6.0, 6.0, 6.0, 6.0, 6.0, 'Good job', NOW(), NOW())");
        $stmt->execute([$this->attemptId]);
        $this->submissionId = (int)$this->pdo->lastInsertId();
    }

    public function tearDown(): void
    {
        $this->cleanupModuleTestData();
        parent::tearDown();
    }

    protected function cleanupModuleTestData(): void
    {
        if (isset($this->pdo) && $this->pdo) {
            $this->pdo->exec("DELETE FROM user_notifications WHERE user_id = {$this->studentId}");
            $this->pdo->exec("DELETE FROM change_requests WHERE entity_type = 'grade_appeal'");
            $this->pdo->exec("DELETE FROM support_requests WHERE user_id = {$this->studentId}");
            $this->pdo->exec("DELETE FROM writing_submissions WHERE attempt_id IN (SELECT id FROM quiz_attempts WHERE student_id = {$this->studentId})");
            $this->pdo->exec("DELETE FROM quiz_extra_attempts WHERE student_id = {$this->studentId}");
            $this->pdo->exec("DELETE FROM quiz_attempts WHERE student_id = {$this->studentId}");
            $this->pdo->exec("DELETE FROM quiz_classes WHERE quiz_id = {$this->quizId}");
            $this->pdo->exec("DELETE FROM quizzes WHERE id = {$this->quizId}");
            $this->pdo->exec("DELETE FROM enrollments WHERE student_id = {$this->studentId}");
            $this->pdo->exec("DELETE FROM classes WHERE id = {$this->classId}");
            $this->pdo->exec("DELETE FROM users WHERE id IN ({$this->teacherId}, {$this->studentId}, {$this->managerId})");
        }
    }

    public function testGetGradedWritingByTeacher(): void
    {
        $gradedList = $this->quizModel->getGradedWritingByTeacher($this->teacherId);
        $this->assertTrue(is_array($gradedList));
        $this->assertNotEmpty($gradedList);

        $found = false;
        foreach ($gradedList as $item) {
            if ((int)$item['submission_id'] === $this->submissionId) {
                $found = true;
                $this->assertEquals(6.0, (float)$item['score']);
                $this->assertEquals('Test Student', $item['student_name']);
                break;
            }
        }
        $this->assertTrue($found);
    }

    public function testWritingReGradingUpdatesScores(): void
    {
        $newTR = 7.0;
        $newCC = 7.5;
        $newLR = 7.0;
        $newGRA = 7.5;
        $newOverall = round(($newTR + $newCC + $newLR + $newGRA) / 4, 1);
        $newFeedback = 'Updated thorough feedback';

        $stmt = $this->pdo->prepare("UPDATE writing_submissions SET 
            score_task_achievement = ?, score_coherence = ?, score_lexical = ?, score_grammar = ?, score = ?, feedback = ?, graded_at = NOW()
            WHERE id = ?");
        $stmt->execute([$newTR, $newCC, $newLR, $newGRA, $newOverall, $newFeedback, $this->submissionId]);

        $updateAttempt = $this->pdo->prepare("UPDATE quiz_attempts SET score = ? WHERE id = ?");
        $updateAttempt->execute([$newOverall, $this->attemptId]);

        $attempt = $this->quizModel->getAttemptResult($this->attemptId);
        $this->assertEquals($newOverall, (float)$attempt['score']);

        $submission = $this->quizModel->getWritingSubmissionById($this->submissionId);
        $this->assertEquals($newFeedback, $submission['feedback']);
        $this->assertEquals(7.5, (float)$submission['score_coherence']);
    }

    public function testGradeAppealLifecycle(): void
    {
        // 1. Học sinh gửi đơn phúc khảo (tạo support_requests với trạng thái ban đầu 'sent')
        $supportModel = new SupportRequestModel();
        $supportReqId = $supportModel->createGeneral($this->studentId, [
            'account_type' => 'student',
            'title'        => 'Yêu cầu phúc khảo điểm thi Mock IELTS Test',
            'content'      => 'Chi tiết phúc khảo',
            'reason'       => 'I believe my Task 2 essay met all band 7 criteria.',
            'request_type' => 'grade_appeal',
            'page_url'     => 'student/quizzes/result/' . $this->attemptId,
            'contract_reference' => "ATTEMPT-{$this->attemptId}"
        ]);
        $this->assertGreaterThan(0, $supportReqId);
        $appeal = $supportModel->getById($supportReqId);
        $this->assertEquals('sent', $appeal['status']);

        // 2. Giáo viên hoặc Admin tiếp nhận đơn ('processing')
        $started = $supportModel->startProcessing($supportReqId, $this->teacherId);
        $this->assertTrue($started);
        $appeal = $supportModel->getById($supportReqId);
        $this->assertEquals('processing', $appeal['status']);

        // 3. Giáo viên / Admin thẩm định & đề xuất điểm mới ('pending_approval')
        $beforeData = [
            'attempt_id'    => $this->attemptId,
            'student_id'    => $this->studentId,
            'quiz_title'    => 'Mock IELTS Test',
            'current_score' => 6.0,
        ];
        $afterData = [
            'attempt_id'    => $this->attemptId,
            'student_id'    => $this->studentId,
            'quiz_title'    => 'Mock IELTS Test',
            'current_score' => 6.0,
            'desired_score' => 7.5,
            'score'         => 7.5,
            'reason'        => 'I believe my Task 2 essay met all band 7 criteria.',
            'proposer_note' => 'Đã chấm lại 4 tiêu chí, đề xuất nâng lên 7.5',
        ];

        $reqId = $this->changeRequestModel->createRequest(
            ChangeRequestModel::ENTITY_GRADE_APPEAL,
            ChangeRequestModel::ACTION_APPEAL,
            $this->attemptId,
            'Đề xuất sửa điểm phúc khảo: Mock IELTS Test (HV: Test Student)',
            $beforeData,
            $afterData,
            null,
            $this->teacherId,
            'Test Teacher',
            'Đã chấm lại 4 tiêu chí, đề xuất nâng lên 7.5'
        );
        $this->assertGreaterThan(0, $reqId);

        // Cập nhật support_requests sang pending_approval
        $this->pdo->exec("UPDATE support_requests SET status = 'pending_approval' WHERE id = {$supportReqId}");
        $appeal = $supportModel->getById($supportReqId);
        $this->assertEquals('pending_approval', $appeal['status']);

        // 4. Manager Phê duyệt yêu cầu thay đổi điểm
        $approvedScore = 7.5;
        $approveRes = $this->changeRequestModel->executeApprovedAction(
            $reqId,
            $this->managerId,
            'Manager',
            'Đồng ý nâng điểm phúc khảo lên 7.5 sau khi hội đồng thẩm định'
        );
        $this->assertTrue($approveRes['success'] ?? false);

        // Verify attempt & writing submission scores updated
        $updatedAttempt = $this->quizModel->getAttemptResult($this->attemptId);
        $this->assertEquals($approvedScore, (float)$updatedAttempt['score']);

        $updatedSubmission = $this->quizModel->getWritingSubmissionById($this->submissionId);
        $this->assertEquals($approvedScore, (float)$updatedSubmission['score']);

        // Verify support_requests status was synced to 'completed'
        $syncedSupport = $supportModel->getById($supportReqId);
        $this->assertEquals('completed', $syncedSupport['status']);

        // 5. Verify notification was automatically generated for student
        require_once __DIR__ . '/../../../app/models/NotificationModel.php';
        $notifModel = new NotificationModel();
        $studentNotifs = $notifModel->getUnreadByUser($this->studentId, 'grade_appeal_result');
        $this->assertNotEmpty($studentNotifs);
        $this->assertEquals("student/quizzes/result/{$this->attemptId}", $studentNotifs[0]['link_url']);
        $this->assertStringContainsString('7.5', $studentNotifs[0]['content']);
    }

    public function testAttemptDisqualification(): void
    {
        $reason = 'Sử dụng tài liệu trái phép trong giờ thi';
        $result = $this->quizModel->disqualifyAttempt($this->attemptId, $reason, $this->teacherId);
        $this->assertTrue($result);

        $attempt = $this->quizModel->getAttemptResult($this->attemptId);
        $this->assertEquals('disqualified', $attempt['status']);
        $this->assertEquals(0.0, (float)$attempt['score']);
        $this->assertEquals($reason, $attempt['disqualification_reason']);
        $this->assertEquals($this->teacherId, (int)$attempt['disqualified_by']);

        $studentStatuses = $this->quizModel->getStudentStatusByQuiz($this->quizId);
        $this->assertNotEmpty($studentStatuses);
        $studentStatus = null;
        foreach ($studentStatuses as $s) {
            if ((int)$s['id'] === $this->studentId) {
                $studentStatus = $s;
                break;
            }
        }
        $this->assertNotNull($studentStatus);
        $this->assertEquals(1, $studentStatus['attempt_count']);
        $this->assertNull($studentStatus['best_score']);
    }

    public function testAttemptReset(): void
    {
        $result = $this->quizModel->resetAttempt($this->attemptId, $this->teacherId, 'Sự cố mất điện máy chủ');
        $this->assertTrue($result);

        $attempt = $this->quizModel->getAttemptResult($this->attemptId);
        $this->assertNotEmpty($attempt);
        $this->assertEquals('archived', $attempt['status']);
        $this->assertStringContainsString('Sự cố mất điện máy chủ', $attempt['disqualification_reason']);
        $this->assertEquals(1, $this->quizModel->countExtraAttempts($this->quizId, $this->studentId));

        $studentStatuses = $this->quizModel->getStudentStatusByQuiz($this->quizId);
        $studentStatus = null;
        foreach ($studentStatuses as $s) {
            if ((int)$s['id'] === $this->studentId) {
                $studentStatus = $s;
                break;
            }
        }
        $this->assertNotNull($studentStatus);
        $this->assertEquals(0, $studentStatus['attempt_count']);
    }

    public function testAttemptDeleteByAdmin(): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO quiz_attempts (quiz_id, student_id, total_questions, correct_count, score, status, started_at, submitted_at, is_practice) VALUES (?, ?, 1, 1, 8.0, 'completed', NOW(), NOW(), 0)");
        $stmt->execute([$this->quizId, $this->studentId]);
        $newAttemptId = (int)$this->pdo->lastInsertId();

        $stmtAns = $this->pdo->prepare("INSERT INTO writing_submissions (attempt_id, task_num, answer_text, word_count, score, graded_at, submitted_at) VALUES (?, 1, 'Sample Essay text', 180, 8.0, NOW(), NOW())");
        $stmtAns->execute([$newAttemptId]);
        $newSubId = (int)$this->pdo->lastInsertId();

        $deleteRes = $this->quizModel->deleteAttempt($newAttemptId, 1);
        $this->assertTrue($deleteRes);

        $this->assertFalse($this->quizModel->getAttemptResult($newAttemptId));
        $this->assertFalse($this->quizModel->getWritingSubmissionById($newSubId));
    }
}
