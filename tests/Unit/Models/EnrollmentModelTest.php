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

    public function testDefaultEnrollmentForStudentAndFiltering(): void
    {
        $userModel = new UserModel();
        $email = 'auto_en_' . uniqid() . '@test.com';

        // 1. Creating a student should automatically create an unassigned enrollment
        $studentId = (int)$userModel->create([
            'full_name'  => 'Auto Enrolled Student',
            'email'      => $email,
            'role'       => 'student',
            'status'     => 'active',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->assertGreaterThan(0, $studentId);

        $db = Database::getInstance();
        $en = $db->queryOne("SELECT * FROM enrollments WHERE student_id = ? LIMIT 1", [$studentId]);
        $this->assertNotEmpty($en);
        $this->assertNull($en['course_id']);
        $this->assertNull($en['class_id']);
        $this->assertEquals('active', $en['status']);

        // 2. ensureDefaultEnrollment returns the existing enrollment id without duplicating
        $sameEnId = $this->enrollmentModel->ensureDefaultEnrollment($studentId);
        $this->assertEquals((int)$en['id'], $sameEnId);
        $totalForStudent = $db->queryOne("SELECT COUNT(*) as c FROM enrollments WHERE student_id = ?", [$studentId]);
        $this->assertEquals(1, (int)$totalForStudent['c']);

        // 3. Filter by 'empty' course_ids should return this enrollment
        $filtered = $this->enrollmentModel->getFilteredEnrollments(
            keyword: 'Auto Enrolled Student',
            courseIds: ['empty']
        );
        $this->assertNotEmpty($filtered);
        $this->assertNull($filtered[0]['course_id']);
        $this->assertNull($filtered[0]['class_id']);

        // 4. checkCourseConflict returns false for unassigned student
        $this->assertFalse($this->enrollmentModel->checkCourseConflict($studentId, 9999));

        // Clean up
        $userModel->delete($studentId); // CASCADE deletes enrollment
        $checkDeleted = $db->queryOne("SELECT id FROM enrollments WHERE student_id = ?", [$studentId]);
        $this->assertFalse($checkDeleted);
    }
}
