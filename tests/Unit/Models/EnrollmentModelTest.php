<?php
/**
 * EnrollmentModel Unit Tests - EnglishDoAn QA Automation
 */

class EnrollmentModelTest extends TestCase
{
    private EnrollmentModel $enrollmentModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->enrollmentModel = new EnrollmentModel();
    }

    public function testScoreLowerBound(): void
    {
        $refMethod = new ReflectionMethod(EnrollmentModel::class, 'scoreLowerBound');
        $refMethod->setAccessible(true);

        $this->assertNull($refMethod->invoke($this->enrollmentModel, null));
        $this->assertNull($refMethod->invoke($this->enrollmentModel, ''));
        $this->assertEquals(5.5, $refMethod->invoke($this->enrollmentModel, '5.5'));
        $this->assertEquals(6.0, $refMethod->invoke($this->enrollmentModel, '6.0 - 6.5'));
        $this->assertEquals(7.0, $refMethod->invoke($this->enrollmentModel, '7.0+'));
        $this->assertNull($refMethod->invoke($this->enrollmentModel, 'Beginner'));
    }

    public function testCheckCourseAndClassConflict(): void
    {
        $userModel = new UserModel();
        $classModel = new ClassModel();
        $courseModel = new CourseModel();

        // Create temporary student, courses, classes
        $studentId = (int)$userModel->create([
            'full_name'  => 'Conflict Student',
            'email'      => 'conflict_' . uniqid() . '@test.com',
            'role'       => 'student',
            'status'     => 'active',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $courseId1 = (int)$courseModel->create(['name' => 'Conflict Course 1', 'price' => 3000000, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s')]);
        $courseId2 = (int)$courseModel->create(['name' => 'Conflict Course 2', 'price' => 3000000, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s')]);

        $classId1 = (int)$classModel->create(['name' => 'Conflict Class 1', 'course_id' => $courseId1, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s')]);
        $classId2 = (int)$classModel->create(['name' => 'Conflict Class 2', 'course_id' => $courseId1, 'status' => 'active', 'created_at' => date('Y-m-d H:i:s')]);

        // No conflict before enrollment
        $this->assertFalse($this->enrollmentModel->checkCourseConflict($studentId, $courseId1));
        $this->assertFalse($this->enrollmentModel->checkClassConflict($studentId, $classId1));

        // Create active enrollment in Course 1, Class 1
        $enrollmentId = (int)$this->enrollmentModel->create([
            'student_id'  => $studentId,
            'course_id'   => $courseId1,
            'class_id'    => $classId1,
            'status'      => 'active',
            'enrolled_at' => date('Y-m-d H:i:s')
        ]);

        // Conflict check for a different course (Course 2) should return true
        $this->assertTrue($this->enrollmentModel->checkCourseConflict($studentId, $courseId2));

        // Conflict check for a different class of Course 1 (Class 2) should return true
        $this->assertTrue($this->enrollmentModel->checkClassConflict($studentId, $classId2));

        // Excluding current enrollment should not conflict
        $this->assertFalse($this->enrollmentModel->checkCourseConflict($studentId, $courseId2, $enrollmentId));
        $this->assertFalse($this->enrollmentModel->checkClassConflict($studentId, $classId2, $enrollmentId));

        // Clean up
        $this->enrollmentModel->delete($enrollmentId);
        $classModel->delete($classId1);
        $classModel->delete($classId2);
        $courseModel->delete($courseId1);
        $courseModel->delete($courseId2);
        $userModel->delete($studentId);
    }
}
