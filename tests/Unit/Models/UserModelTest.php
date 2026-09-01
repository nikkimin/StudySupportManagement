<?php
/**
 * UserModel Unit Tests - EnglishDoAn QA Automation
 */

class UserModelTest extends TestCase
{
    private UserModel $userModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->userModel = new UserModel();
    }

    public function testGetStatsReturnsValidStructure(): void
    {
        $stats = $this->userModel->getStats();

        $this->assertIsArray($stats);
        $this->assertArrayHasKey('total', $stats);
        $this->assertArrayHasKey('student_count', $stats);
        $this->assertArrayHasKey('teacher_count', $stats);
        $this->assertArrayHasKey('admin_count', $stats);
        $this->assertArrayHasKey('active', $stats);

        $this->assertGreaterThanOrEqual(0, $stats['total']);
        $this->assertGreaterThanOrEqual(0, $stats['student_count']);
    }

    public function testFindByEmail(): void
    {
        // Find non-existing email
        $nonExisting = $this->userModel->findByEmail('non_existing_user_99999@test.com');
        $this->assertTrue(empty($nonExisting));

        // Case insensitivity
        $allUsers = $this->userModel->all();
        if (!empty($allUsers)) {
            $first = $allUsers[0];
            $found = $this->userModel->findByEmail(strtoupper($first['email']));
            $this->assertNotEmpty($found);
            $this->assertEquals($first['id'], $found['id']);
        }
    }

    public function testGetStudentsAndTeachers(): void
    {
        $students = $this->userModel->getStudents();
        $this->assertIsArray($students);
        foreach ($students as $s) {
            $this->assertEquals(ROLE_STUDENT, $s['role']);
        }

        $teachers = $this->userModel->getTeachers();
        $this->assertIsArray($teachers);
        foreach ($teachers as $t) {
            $this->assertEquals(ROLE_TEACHER, $t['role']);
        }
    }

    public function testGetFilteredUsersWithVariousFilters(): void
    {
        // Filter by role student
        $students = $this->userModel->getFilteredUsers('', 'student', [], 0, 'DAY', 'id_desc', 1, 10);
        $this->assertIsArray($students);
        foreach ($students as $u) {
            $this->assertEquals('student', $u['role']);
        }

        // Count filtered
        $count = $this->userModel->countFiltered('', 'student');
        $this->assertIsInt($count);
        $this->assertGreaterThanOrEqual(count($students), $count);

        // Filter by status
        $activeStudents = $this->userModel->getFilteredUsers('', 'student', ['active'], 0, 'DAY', 'id_desc', 1, 10);
        foreach ($activeStudents as $u) {
            $this->assertEquals('active', $u['status']);
        }
    }

    public function testUserCrudLifeCycle(): void
    {
        $testEmail = 'qa_test_' . uniqid() . '@example.com';
        $newId = (int)$this->userModel->create([
            'full_name'  => 'QA Test User',
            'email'      => $testEmail,
            'phone'      => '0901234567',
            'role'       => ROLE_STUDENT,
            'status'     => 'active',
            'password'   => password_hash('Secret123!', PASSWORD_BCRYPT),
            'created_at' => date('Y-m-d H:i:s')
        ]);

        $this->assertGreaterThan(0, $newId);

        // Verify retrieval
        $user = $this->userModel->find($newId);
        $this->assertNotEmpty($user);
        $this->assertEquals('QA Test User', $user['full_name']);
        $this->assertEquals($testEmail, $user['email']);
        $this->assertTrue(password_verify('Secret123!', $user['password']));

        // Update password
        $newHash = password_hash('NewSecret456!', PASSWORD_BCRYPT);
        $this->userModel->updatePassword($newId, $newHash);
        $updatedUser = $this->userModel->find($newId);
        $this->assertTrue(password_verify('NewSecret456!', $updatedUser['password']));

        // Update avatar
        $this->userModel->updateAvatar($newId, 'uploads/avatars/test.jpg');
        $userWithAvatar = $this->userModel->find($newId);
        $this->assertEquals('uploads/avatars/test.jpg', $userWithAvatar['avatar']);

        // Clean up
        $this->userModel->delete($newId);
        $this->assertTrue(empty($this->userModel->find($newId)));
    }
}
