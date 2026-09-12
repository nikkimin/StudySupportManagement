<?php
/**
 * TodayAttendanceMonitor Unit Tests - EnglishDoAn QA Automation
 */

class TodayAttendanceMonitorTest extends TestCase
{
    private AttendanceModel $attendanceModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->attendanceModel = new AttendanceModel();
    }

    public function testGetTodayAttendanceMonitorStructure(): void
    {
        $monitor = $this->attendanceModel->getTodayAttendanceMonitor();
        $this->assertIsArray($monitor);
        $this->assertArrayHasKey('summary', $monitor);
        $this->assertArrayHasKey('sessions', $monitor);

        $summary = $monitor['summary'];
        $this->assertArrayHasKey('total_sessions', $summary);
        $this->assertArrayHasKey('recorded_sessions', $summary);
        $this->assertArrayHasKey('pending_sessions', $summary);
        $this->assertArrayHasKey('total_enrolled', $summary);
        $this->assertArrayHasKey('total_present', $summary);
        $this->assertArrayHasKey('total_late', $summary);
        $this->assertArrayHasKey('total_absent', $summary);
        $this->assertArrayHasKey('attendance_rate', $summary);

        $this->assertIsArray($monitor['sessions']);
        if (!empty($monitor['sessions'])) {
            $firstSession = $monitor['sessions'][0];
            $this->assertArrayHasKey('session_id', $firstSession);
            $this->assertArrayHasKey('class_name', $firstSession);
            $this->assertArrayHasKey('start_time', $firstSession);
            $this->assertArrayHasKey('end_time', $firstSession);
            $this->assertArrayHasKey('shift', $firstSession);
            $this->assertArrayHasKey('is_recorded', $firstSession);
            $this->assertArrayHasKey('status_label', $firstSession);
            $this->assertArrayHasKey('severity', $firstSession);
        }
    }

    public function testTodayAttendanceMonitorCalculationWithLiveSession(): void
    {
        $db = Database::getInstance();
        $courseModel = new CourseModel();
        $classModel = new ClassModel();
        $lessonModel = new LessonModel();
        $userModel = new UserModel();

        $courseId = (int)$courseModel->create(['name' => 'Monitor Course', 'price' => 2000, 'status' => 'active']);
        $classId = (int)$classModel->create(['name' => 'Monitor Class', 'course_id' => $courseId, 'status' => 'active']);

        $today = date('Y-m-d');
        $sessionId = (int)$db->execute(
            "INSERT INTO class_sessions (class_id, session_date, start_time, end_time, room, status) VALUES (?, ?, '08:00:00', '10:00:00', 'Room 101', 'scheduled')",
            [$classId, $today]
        );
        $this->assertGreaterThan(0, $sessionId);
        $actualSessionId = (int)$db->lastInsertId();

        $lessonId = (int)$lessonModel->create([
            'course_id'        => $courseId,
            'class_id'         => $classId,
            'class_session_id' => $actualSessionId,
            'title'            => 'Monitor Test Lesson',
            'order_num'        => 1,
            'lesson_date'      => $today,
            'status'           => 'taught'
        ]);

        $studentId = (int)$userModel->create([
            'full_name' => 'Monitor Student',
            'email'     => 'monitor_' . uniqid() . '@test.com',
            'role'      => 'student',
            'status'    => 'active'
        ]);

        $db->execute("INSERT INTO enrollments (class_id, student_id, status) VALUES (?, ?, 'active')", [$classId, $studentId]);

        // Save attendance record
        $this->attendanceModel->saveAll($classId, $lessonId, [
            ['student_id' => $studentId, 'status' => 'present', 'note' => 'On time']
        ]);

        $monitor = $this->attendanceModel->getTodayAttendanceMonitor();
        $this->assertGreaterThanOrEqual(1, $monitor['summary']['total_sessions']);
        $this->assertGreaterThanOrEqual(1, $monitor['summary']['recorded_sessions']);
        $this->assertGreaterThanOrEqual(1, $monitor['summary']['total_present']);

        // Check if our session exists in list
        $found = false;
        foreach ($monitor['sessions'] as $s) {
            if ((int)$s['session_id'] === $actualSessionId) {
                $found = true;
                $this->assertTrue($s['is_recorded']);
                $this->assertEquals('recorded', $s['severity']);
                $this->assertEquals('Monitor Class', $s['class_name']);
                break;
            }
        }
        $this->assertTrue($found, "Created session should appear in today's attendance monitor");

        // Cleanup
        $db->execute("DELETE FROM attendances WHERE lesson_id = ?", [$lessonId]);
        $db->execute("DELETE FROM enrollments WHERE class_id = ?", [$classId]);
        $lessonModel->delete($lessonId);
        $db->execute("DELETE FROM class_sessions WHERE id = ?", [$actualSessionId]);
        $classModel->delete($classId);
        $courseModel->delete($courseId);
        $userModel->delete($studentId);
    }
}
