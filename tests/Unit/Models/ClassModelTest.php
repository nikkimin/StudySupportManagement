<?php
/**
 * ClassModel Unit Tests - EnglishDoAn QA Automation
 */

class ClassModelTest extends TestCase
{
    private ClassModel $classModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->classModel = new ClassModel();
    }

    public function testCountByStatus(): void
    {
        $counts = $this->classModel->countByStatus();
        $this->assertIsArray($counts);
        foreach ($counts as $row) {
            $this->assertArrayHasKey('status', $row);
            $this->assertArrayHasKey('total', $row);
        }
    }

    public function testGetFilteredClasses(): void
    {
        $classes = $this->classModel->getFiltered('', ['active']);
        $this->assertIsArray($classes);
        foreach ($classes as $c) {
            $this->assertEquals('active', $c['status']);
        }
    }

    public function testClassCrudAndSessionsGeneration(): void
    {
        // 1. Fetch an active course or create one
        $courseModel = new CourseModel();
        $courses = $courseModel->getActive();
        $courseId = !empty($courses) ? (int)$courses[0]['id'] : 1;

        $className = 'QA Test Class ' . uniqid();
        $newClassId = (int)$this->classModel->create([
            'name'         => $className,
            'course_id'    => $courseId,
            'teacher_id'   => null,
            'room'         => 'Phòng 204',
            'schedule'     => 'Thứ 2, 4, 6 (18:00 - 19:30)',
            'max_students' => 25,
            'status'       => 'active',
            'created_at'   => date('Y-m-d H:i:s')
        ]);

        $this->assertGreaterThan(0, $newClassId);

        // 2. Test generateSessions
        $this->classModel->generateSessions($newClassId);

        $db = Database::getInstance();
        $sessions = $db->query("SELECT * FROM class_sessions WHERE class_id = ? ORDER BY session_date ASC", [$newClassId]);
        
        $this->assertIsArray($sessions);

        // 3. Test details retrieval
        $detail = $this->classModel->getDetail($newClassId);
        $this->assertNotEmpty($detail);
        $this->assertEquals($className, $detail['name']);
        $this->assertEquals(25, (int)$detail['max_students']);

        // 4. Test Material management
        $this->classModel->addMaterial($newClassId, 'Syllabus PDF', 'uploads/test.pdf', 'application/pdf', 102400);

        $materials = $this->classModel->getMaterials($newClassId);
        $this->assertCount(1, $materials);
        $this->assertEquals('Syllabus PDF', $materials[0]['title']);

        $matId = (int)$materials[0]['id'];
        $deletedPath = $this->classModel->deleteMaterial($matId);
        $this->assertEquals('uploads/test.pdf', $deletedPath);
        $this->assertCount(0, $this->classModel->getMaterials($newClassId));

        // 5. Clean up
        $db->execute("DELETE FROM class_sessions WHERE class_id = ?", [$newClassId]);
        $this->classModel->delete($newClassId);
        $this->assertTrue(empty($this->classModel->find($newClassId)));
    }
}
