<?php
/**
 * Lesson and ClassSession Models Unit Tests - EnglishDoAn QA Automation
 */

class LessonAndSessionTest extends TestCase
{
    private LessonModel $lessonModel;
    private ClassSessionModel $sessionModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->lessonModel = new LessonModel();
        $this->sessionModel = new ClassSessionModel();
    }

    public function testGetContentGapAlerts(): void
    {
        $alerts = $this->lessonModel->getContentGapAlerts(7);
        $this->assertIsArray($alerts);
        foreach ($alerts as $a) {
            $this->assertArrayHasKey('class_name', $a);
            $this->assertArrayHasKey('lesson_date', $a);
        }
    }

    public function testCollapseDisplayDuplicates(): void
    {
        $refMethod = new ReflectionMethod(LessonModel::class, 'collapseDisplayDuplicates');
        $refMethod->setAccessible(true);

        $rawLessons = [
            ['id' => 1, 'course_id' => 1, 'title' => 'Lesson 1', 'content' => 'Content A', 'video_url' => '', 'created_at' => '2026-09-01 10:00:00', 'class_id' => 10],
            ['id' => 2, 'course_id' => 1, 'title' => 'Lesson 1', 'content' => 'Content A', 'video_url' => '', 'created_at' => '2026-09-01 10:00:00', 'class_id' => 11],
            ['id' => 3, 'course_id' => 1, 'title' => 'Lesson 2', 'content' => 'Content B', 'video_url' => '', 'created_at' => '2026-09-01 10:00:00', 'class_id' => 10],
        ];

        $collapsed = $refMethod->invoke($this->lessonModel, $rawLessons);
        $this->assertCount(2, $collapsed);
    }

    public function testClassSessionProgressCalculation(): void
    {
        $classModel = new ClassModel();
        $courseModel = new CourseModel();

        $courseId = (int)$courseModel->create(['name' => 'Session Progress Course', 'price' => 1000, 'status' => 'active']);
        $classId = (int)$classModel->create(['name' => 'Session Progress Class', 'course_id' => $courseId, 'status' => 'active']);

        $db = Database::getInstance();
        // Insert a past session (< NOW()) and a future session
        $db->execute("INSERT INTO class_sessions (class_id, session_date, start_time, end_time, status) VALUES (?, '2020-01-01', '18:00:00', '19:30:00', 'completed')", [$classId]);
        $db->execute("INSERT INTO class_sessions (class_id, session_date, start_time, end_time, status) VALUES (?, '2030-01-01', '18:00:00', '19:30:00', 'upcoming')", [$classId]);

        $progress = $this->sessionModel->getProgress($classId);
        $this->assertEquals(2, $progress['total']);
        $this->assertEquals(1, $progress['taught']);

        // Clean up
        $db->execute("DELETE FROM class_sessions WHERE class_id = ?", [$classId]);
        $classModel->delete($classId);
        $courseModel->delete($courseId);
    }

    public function testCanTakeAttendanceValidation(): void
    {
        // 1. Empty date
        $res = ClassSessionModel::canTakeAttendance(null, '08:00:00');
        $this->assertFalse($res['allowed']);
        $this->assertEquals('no_date', $res['reason']);

        // 2. Future date
        $futureDate = date('Y-m-d', strtotime('+3 days'));
        $res = ClassSessionModel::canTakeAttendance($futureDate, '08:00:00');
        $this->assertFalse($res['allowed']);
        $this->assertEquals('not_yet_date', $res['reason']);
        $this->assertStringContainsString('Chưa tới ngày học', $res['message']);

        // 3. Today, but start_time is more than 15 mins in the future (e.g. 2 hours before)
        $fixedNow = strtotime('2026-05-15 14:00:00');
        $today = '2026-05-15';
        $futureTime = '16:00:00';
        $res = ClassSessionModel::canTakeAttendance($today, $futureTime, $fixedNow);
        $this->assertFalse($res['allowed']);
        $this->assertEquals('not_yet_time', $res['reason']);
        $this->assertStringContainsString('Chưa tới giờ dạy', $res['message']);

        // 3b. Today, within 15 mins before start_time (e.g. 10 mins before class) -> Allowed
        $tenMinsBefore = strtotime('2026-05-15 15:50:00');
        $resEarly = ClassSessionModel::canTakeAttendance($today, $futureTime, $tenMinsBefore);
        $this->assertTrue($resEarly['allowed']);
        $this->assertEquals('', $resEarly['reason']);

        // 4. Today, and start_time is in the past
        $pastTime = '10:00:00';
        $res = ClassSessionModel::canTakeAttendance($today, $pastTime, $fixedNow);
        $this->assertTrue($res['allowed']);
        $this->assertEquals('', $res['reason']);

        // 5. Past date
        $pastDate = date('Y-m-d', strtotime('-2 days'));
        $res = ClassSessionModel::canTakeAttendance($pastDate, '08:00:00');
        $this->assertTrue($res['allowed']);
        $this->assertEquals('', $res['reason']);
    }

    public function testUpdateSessionStatusTimeRestriction(): void
    {
        $classModel = new ClassModel();
        $courseModel = new CourseModel();

        $courseId = (int)$courseModel->create(['name' => 'Session Time Course', 'price' => 1000, 'status' => 'active']);
        $classId = (int)$classModel->create(['name' => 'Session Time Class', 'course_id' => $courseId, 'status' => 'active']);

        $db = Database::getInstance();
        // Create a future session
        $futureDate = date('Y-m-d', strtotime('+5 days'));
        $db->execute("INSERT INTO class_sessions (class_id, session_date, start_time, end_time, status) VALUES (?, ?, '18:00:00', '19:30:00', 'upcoming')", [$classId, $futureDate]);
        $futureSessionId = (int)$db->lastInsertId();

        // Attempt to update future session to 'taught'
        $updateRes = $this->sessionModel->updateSessionStatus($futureSessionId, 'taught', 'Unit 1 Introduction', 'Detailed content here');
        $this->assertFalse($updateRes['success']);
        $this->assertStringContainsString('chưa tới giờ học', $updateRes['message']);

        // Create a past session
        $pastDate = date('Y-m-d', strtotime('-2 days'));
        $db->execute("INSERT INTO class_sessions (class_id, session_date, start_time, end_time, status) VALUES (?, ?, '08:00:00', '09:30:00', 'upcoming')", [$classId, $pastDate]);
        $pastSessionId = (int)$db->lastInsertId();

        // Updating past session with valid lesson to 'taught' should succeed
        $updateRes = $this->sessionModel->updateSessionStatus($pastSessionId, 'taught', 'Unit 1 Past Lesson', 'Content for past lesson');
        $this->assertTrue($updateRes['success']);
        $this->assertEquals('taught', $updateRes['status']);

        // Clean up
        $db->execute("DELETE FROM lessons WHERE class_session_id IN (?, ?)", [$futureSessionId, $pastSessionId]);
        $db->execute("DELETE FROM class_sessions WHERE class_id = ?", [$classId]);
        $classModel->delete($classId);
        $courseModel->delete($courseId);
    }
}
