<?php
/**
 * SoftDeleteAndBackupTest - Unit Tests for Phase 1 features
 */

class SoftDeleteAndBackupTest extends TestCase
{
    private UserModel $userModel;
    private CourseModel $courseModel;
    private ClassModel $classModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->userModel = new UserModel();
        $this->courseModel = new CourseModel();
        $this->classModel = new ClassModel();
    }

    public function testUserSoftDeleteAndRestoreLifecycle(): void
    {
        // 1. Tạo user thử nghiệm
        $testEmail = 'soft_delete_test_' . uniqid() . '@example.com';
        $userId = (int)$this->userModel->create([
            'full_name' => 'Soft Delete Tester',
            'email'     => $testEmail,
            'password'  => password_hash('123456', PASSWORD_BCRYPT),
            'role'      => ROLE_STUDENT,
            'status'    => 'active',
        ]);
        $this->assertGreaterThan(0, $userId);

        // Kiểm tra user tồn tại bình thường
        $userActive = $this->userModel->findByEmail($testEmail);
        $this->assertNotEmpty($userActive);
        $this->assertEquals($userId, $userActive['id']);

        // 2. Soft delete
        $rowsAffected = $this->userModel->softDelete($userId);
        $this->assertEquals(1, $rowsAffected);

        // findByEmail phải bỏ qua user bị soft delete
        $userDeleted = $this->userModel->findByEmail($testEmail);
        $this->assertTrue(empty($userDeleted));

        // getTrashUsers phải chứa user này
        $trashUsers = $this->userModel->getTrashUsers();
        $inTrash = false;
        foreach ($trashUsers as $tu) {
            if ((int)$tu['id'] === $userId) {
                $inTrash = true;
                $this->assertNotEmpty($tu['deleted_at']);
                break;
            }
        }
        $this->assertTrue($inTrash);

        // 3. Khôi phục (Restore)
        $restoredRows = $this->userModel->restore($userId);
        $this->assertEquals(1, $restoredRows);

        // findByEmail tìm thấy lại user bình thường
        $userRestored = $this->userModel->findByEmail($testEmail);
        $this->assertNotEmpty($userRestored);
        $this->assertEquals($userId, $userRestored['id']);

        // 4. Dọn dẹp (Force delete)
        $this->userModel->forceDelete($userId);
        $this->assertTrue(empty($this->userModel->find($userId)));
    }

    public function testCourseAndClassSoftDelete(): void
    {
        // Test Course Soft Delete
        $courseId = (int)$this->courseModel->create([
            'name'        => 'Test Course Soft Delete ' . uniqid(),
            'price'       => 1500000,
            'status'      => 'active',
            'entry_score' => 4.5,
            'target_score'=> 6.0,
        ]);
        $this->assertGreaterThan(0, $courseId);

        $this->courseModel->softDelete($courseId);
        $trashCourses = $this->courseModel->getTrashCourses();
        $courseInTrash = false;
        foreach ($trashCourses as $tc) {
            if ((int)$tc['id'] === $courseId) {
                $courseInTrash = true;
                break;
            }
        }
        $this->assertTrue($courseInTrash);

        // Khôi phục lại khóa học để liên kết lớp học
        $this->courseModel->restore($courseId);

        // Test Class Soft Delete
        $classId = (int)$this->classModel->create([
            'name'       => 'Test Class Soft Delete ' . uniqid(),
            'course_id'  => $courseId,
            'status'     => 'active',
            'schedule'   => 'T2-4-6 (18:00 - 20:00)',
            'room'       => 'P101',
        ]);
        $this->assertGreaterThan(0, $classId);

        $this->classModel->softDelete($classId);
        $trashClasses = $this->classModel->getTrashClasses();
        $classInTrash = false;
        foreach ($trashClasses as $tcl) {
            if ((int)$tcl['id'] === $classId) {
                $classInTrash = true;
                break;
            }
        }
        $this->assertTrue($classInTrash);

        $this->classModel->restore($classId);
        $this->classModel->forceDelete($classId);
        $this->courseModel->forceDelete($courseId);
    }

    public function testDatabaseBackupExportEngine(): void
    {
        $db = Database::getInstance();
        $pdo = $db->getConnection();

        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $this->assertNotEmpty($tables);
        $this->assertTrue(in_array('users', $tables));

        // Xuất thử nghiệm cấu trúc bảng users
        $createRow = $pdo->query("SHOW CREATE TABLE `users`")->fetch(PDO::FETCH_NUM);
        $this->assertNotEmpty($createRow[1]);
        $this->assertStringContainsString('CREATE TABLE `users`', $createRow[1]);

        // Kiểm tra khả năng nén gzip và giải nén
        $sampleSql = "-- Backup Test\n" . $createRow[1] . ";\n";
        $gz = gzencode($sampleSql, 9);
        $this->assertNotEmpty($gz);
        $decoded = gzdecode($gz);
        $this->assertEquals($sampleSql, $decoded);
    }
}
