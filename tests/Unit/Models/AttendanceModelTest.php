<?php
/**
 * AttendanceModel Unit Tests - EnglishDoAn QA Automation
 */

class AttendanceModelTest extends TestCase
{
    private AttendanceModel $attendanceModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->attendanceModel = new AttendanceModel();
    }

    public function testGetComplianceAudit(): void
    {
        $audit = $this->attendanceModel->getComplianceAudit();
        $this->assertIsArray($audit);
        foreach ($audit as $row) {
            $this->assertArrayHasKey('class_name', $row);
            $this->assertArrayHasKey('lesson_date', $row);
            $this->assertArrayHasKey('attendance_count', $row);
        }
    }

    public function testGetAbsenceStatsByClass(): void
    {
        $stats = $this->attendanceModel->getAbsenceStatsByClass('2026-01-01', '2026-12-31');
        $this->assertIsArray($stats);
        foreach ($stats as $row) {
            $this->assertArrayHasKey('class_name', $row);
            $this->assertArrayHasKey('total_records', $row);
            $this->assertArrayHasKey('absent_count', $row);
        }
    }

    public function testBatchAttendanceRecording(): void
    {
        $userModel = new UserModel();
        $classModel = new ClassModel();
        $courseModel = new CourseModel();
        $lessonModel = new LessonModel();

        $courseId = (int)$courseModel->create(['name' => 'Att Course', 'price' => 1000, 'status' => 'active']);
        $classId = (int)$classModel->create(['name' => 'Att Class', 'course_id' => $courseId, 'status' => 'active']);
        $lessonId = (int)$lessonModel->create([
            'course_id'   => $courseId,
            'class_id'    => $classId,
            'title'       => 'Att Lesson 1',
            'order_num'   => 1,
            'lesson_date' => date('Y-m-d'),
            'status'      => 'taught'
        ]);

        $s1 = (int)$userModel->create(['full_name' => 'Att Student 1', 'email' => 'att1_' . uniqid() . '@test.com', 'role' => 'student', 'status' => 'active']);
        $s2 = (int)$userModel->create(['full_name' => 'Att Student 2', 'email' => 'att2_' . uniqid() . '@test.com', 'role' => 'student', 'status' => 'active']);

        $records = [
            ['student_id' => $s1, 'status' => 'present', 'note' => 'On time'],
            ['student_id' => $s2, 'status' => 'absent', 'note' => 'Sick leave']
        ];

        $this->attendanceModel->saveAll($classId, $lessonId, $records);

        $savedRecords = $this->attendanceModel->getByLesson($lessonId);
        $this->assertCount(2, $savedRecords);

        // Verify summary
        $summary = $this->attendanceModel->getSummaryByClass($classId);
        $this->assertIsArray($summary);

        // Clean up
        $db = Database::getInstance();
        $db->execute("DELETE FROM attendances WHERE lesson_id = ?", [$lessonId]);
        $lessonModel->delete($lessonId);
        $classModel->delete($classId);
        $courseModel->delete($courseId);
        $userModel->delete($s1);
        $userModel->delete($s2);
    }
}
