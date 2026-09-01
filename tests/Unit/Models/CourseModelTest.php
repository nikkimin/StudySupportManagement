<?php
/**
 * CourseModel Unit Tests - EnglishDoAn QA Automation
 */

class CourseModelTest extends TestCase
{
    private CourseModel $courseModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->courseModel = new CourseModel();
    }

    public function testGetStats(): void
    {
        $stats = $this->courseModel->getStats();
        $this->assertIsArray($stats);
        $this->assertArrayHasKey('total', $stats);
        $this->assertArrayHasKey('active', $stats);
        $this->assertArrayHasKey('draft', $stats);
        $this->assertArrayHasKey('inactive', $stats);
    }

    public function testGetActiveCourses(): void
    {
        $activeCourses = $this->courseModel->getActive();
        $this->assertIsArray($activeCourses);
        foreach ($activeCourses as $c) {
            $this->assertEquals('active', $c['status']);
        }
    }

    public function testGetRoadmapSortedByEntryScore(): void
    {
        $roadmap = $this->courseModel->getRoadmap();
        $this->assertIsArray($roadmap);
        
        // Check sorted ascending by (entry_score + 0)
        $prevScore = -1.0;
        foreach ($roadmap as $c) {
            $this->assertEquals('active', $c['status']);
            $score = (float)($c['entry_score'] ?? 0);
            $this->assertGreaterThanOrEqual($prevScore, $score);
            $prevScore = $score;
        }
    }

    public function testFilterCoursesByPriceRange(): void
    {
        // Price range under 500k
        $under500 = $this->courseModel->getFiltered('', [], '', 'under_500');
        foreach ($under500 as $c) {
            $this->assertLessThan(500000, (float)$c['price']);
        }

        // Price range 500k-1m
        $midRange = $this->courseModel->getFiltered('', [], '', '500_1000');
        foreach ($midRange as $c) {
            $price = (float)$c['price'];
            $this->assertGreaterThanOrEqual(500000, $price);
            $this->assertLessThanOrEqual(1000000, $price);
        }

        // Price range over 1m
        $over1m = $this->courseModel->getFiltered('', [], '', 'over_1000');
        foreach ($over1m as $c) {
            $this->assertGreaterThan(1000000, (float)$c['price']);
        }
    }

    public function testCourseCrudLifecycle(): void
    {
        $name = 'QA Test Course ' . uniqid();
        $newId = (int)$this->courseModel->create([
            'name'         => $name,
            'description'  => 'Comprehensive QA Course',
            'entry_score'  => '4.0',
            'target_score' => '6.5',
            'price'        => 3500000,
            'duration'     => 30,
            'status'       => 'active',
            'created_at'   => date('Y-m-d H:i:s')
        ]);

        $this->assertGreaterThan(0, $newId);

        $course = $this->courseModel->find($newId);
        $this->assertNotEmpty($course);
        $this->assertEquals($name, $course['name']);
        $this->assertEquals('4.0', $course['entry_score']);
        $this->assertEquals('6.5', $course['target_score']);
        $this->assertEquals(3500000, (float)$course['price']);

        // Update
        $this->courseModel->update($newId, ['price' => 3800000, 'status' => 'draft']);
        $updated = $this->courseModel->find($newId);
        $this->assertEquals(3800000, (float)$updated['price']);
        $this->assertEquals('draft', $updated['status']);

        // Clean up
        $this->courseModel->delete($newId);
        $this->assertTrue(empty($this->courseModel->find($newId)));
    }
}
