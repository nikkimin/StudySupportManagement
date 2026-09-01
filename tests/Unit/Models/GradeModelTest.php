<?php
/**
 * GradeModel Unit Tests - EnglishDoAn QA Automation
 */

class GradeModelTest extends TestCase
{
    private GradeModel $gradeModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->gradeModel = new GradeModel();
    }

    public function testGetClassGradesSummaryWithEmptyClass(): void
    {
        // For non-existent or empty class
        $summary = $this->gradeModel->getClassGradesSummary(999999);
        $this->assertIsArray($summary);
        $this->assertCount(0, $summary);
    }

    public function testGradeSummaryAndRankingCalculations(): void
    {
        $userModel = new UserModel();
        $classModel = new ClassModel();
        $courseModel = new CourseModel();
        $enrollmentModel = new EnrollmentModel();
        $quizModel = new QuizModel();

        // Create course and class
        $courseId = (int)$courseModel->create(['name' => 'Grade Course', 'price' => 1000, 'status' => 'active']);
        $classId = (int)$classModel->create(['name' => 'Grade Class', 'course_id' => $courseId, 'status' => 'active']);

        // Create 2 students
        $s1 = (int)$userModel->create(['full_name' => 'Student High', 'email' => 's1_' . uniqid() . '@test.com', 'role' => 'student', 'status' => 'active']);
        $s2 = (int)$userModel->create(['full_name' => 'Student Low', 'email' => 's2_' . uniqid() . '@test.com', 'role' => 'student', 'status' => 'active']);

        $enrollmentModel->create(['student_id' => $s1, 'course_id' => $courseId, 'class_id' => $classId, 'status' => 'active', 'enrolled_at' => date('Y-m-d H:i:s')]);
        $enrollmentModel->create(['student_id' => $s2, 'course_id' => $courseId, 'class_id' => $classId, 'status' => 'active', 'enrolled_at' => date('Y-m-d H:i:s')]);

        // Create quiz assigned to class
        $quizId = (int)$quizModel->create(['title' => 'Summary Quiz', 'category' => 'exercise', 'skill_type' => 'reading', 'pass_score' => 5.0, 'is_active' => 1]);
        $quizModel->assignToClasses($quizId, [$classId]);

        // Create attempts with scores
        $db = Database::getInstance();
        $db->execute("INSERT INTO quiz_attempts (quiz_id, student_id, score, started_at, submitted_at) VALUES (?, ?, 9.0, NOW(), NOW())", [$quizId, $s1]);
        $db->execute("INSERT INTO quiz_attempts (quiz_id, student_id, score, started_at, submitted_at) VALUES (?, ?, 4.0, NOW(), NOW())", [$quizId, $s2]);

        $summary = $this->gradeModel->getClassGradesSummary($classId);

        $this->assertCount(2, $summary);
        // Student High should be Rank 1
        $this->assertEquals($s1, $summary[0]['student_id']);
        $this->assertEquals(9.0, (float)$summary[0]['avg_total_score']);
        $this->assertEquals(1, $summary[0]['rank']);

        // Student Low should be Rank 2
        $this->assertEquals($s2, $summary[1]['student_id']);
        $this->assertEquals(4.0, (float)$summary[1]['avg_total_score']);
        $this->assertEquals(2, $summary[1]['rank']);

        // Clean up
        $db->execute("DELETE FROM quiz_attempts WHERE quiz_id = ?", [$quizId]);
        $db->execute("DELETE FROM quiz_classes WHERE quiz_id = ?", [$quizId]);
        $quizModel->delete($quizId);
        $db->execute("DELETE FROM enrollments WHERE class_id = ?", [$classId]);
        $classModel->delete($classId);
        $courseModel->delete($courseId);
        $userModel->delete($s1);
        $userModel->delete($s2);
    }
}
