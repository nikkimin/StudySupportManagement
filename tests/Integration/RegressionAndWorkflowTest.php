<?php
/**
 * Regression and Workflow Integration Tests - EnglishDoAn QA Automation
 */

class RegressionAndWorkflowTest extends TestCase
{
    public function testUserControllerFindUserOr404Regression(): void
    {
        $this->mockUser(1, ROLE_ADMIN);
        
        $userModel = new UserModel();
        $nonExistentId = 9999999;
        
        // Ensure user is false/null
        $result = $userModel->find($nonExistentId);
        $this->assertTrue(empty($result));

        // Reflection check on UserController::findUserOr404
        $controller = new UserController();
        $refMethod = new ReflectionMethod(UserController::class, 'findUserOr404');
        $refMethod->setAccessible(true);

        // The method should redirect cleanly rather than throwing fatal error on $user['role']
        try {
            $refMethod->invoke($controller, $nonExistentId);
        } catch (Throwable $e) {
            // If it redirected and exited, it's normal behavior in PHP controller
            $this->assertStringNotContainsString('Cannot access offset of type string on bool', $e->getMessage());
        }
    }

    public function testSupportControllerDatabaseResolutionRegression(): void
    {
        $this->mockUser(1, ROLE_ADMIN);
        $controller = new SupportController();
        $this->assertNotEmpty($controller);
        
        // Ensure Database class is instantiated correctly
        $db = Database::getInstance();
        $this->assertNotEmpty($db);
        $this->assertTrue(class_exists('Database'));
    }

    public function testStudentGradeAttemptsClassNameRegression(): void
    {
        $userModel = new UserModel();
        $classModel = new ClassModel();
        $courseModel = new CourseModel();
        $quizModel = new QuizModel();

        // Create course, class, student, quiz
        $courseId = (int)$courseModel->create(['name' => 'Regression Course', 'price' => 1000, 'status' => 'active']);
        $classId = (int)$classModel->create(['name' => 'Regression Class 101', 'course_id' => $courseId, 'status' => 'active']);
        $studentId = (int)$userModel->create(['full_name' => 'Reg Student', 'email' => 'reg_' . uniqid() . '@test.com', 'role' => 'student', 'status' => 'active']);

        $quizId = (int)$quizModel->create([
            'title'       => 'Regression Quiz',
            'category'    => 'exercise',
            'skill_type'  => 'reading',
            'pass_score'  => 5.0,
            'is_active'   => 1
        ]);
        $quizModel->assignToClasses($quizId, [$classId]);

        // Create attempt
        $attemptId = (int)$quizModel->createAttempt($quizId, $studentId, 10);

        // Fetch attempts
        $attempts = $quizModel->getStudentAttempts($studentId);
        $this->assertIsArray($attempts);
        $this->assertGreaterThan(0, count($attempts));
        
        // Verify class_name key exists and is populated
        $this->assertArrayHasKey('class_name', $attempts[0]);
        $this->assertEquals('Regression Class 101', $attempts[0]['class_name']);

        // Clean up
        $db = Database::getInstance();
        $db->execute("DELETE FROM quiz_attempts WHERE id = ?", [$attemptId]);
        $db->execute("DELETE FROM quiz_classes WHERE quiz_id = ?", [$quizId]);
        $quizModel->delete($quizId);
        $classModel->delete($classId);
        $courseModel->delete($courseId);
        $userModel->delete($studentId);
    }
}
