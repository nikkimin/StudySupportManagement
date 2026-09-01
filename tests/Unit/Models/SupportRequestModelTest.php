<?php
/**
 * SupportRequestModel Unit Tests - EnglishDoAn QA Automation
 */

class SupportRequestModelTest extends TestCase
{
    private SupportRequestModel $supportModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->supportModel = new SupportRequestModel();
    }

    public function testSupportRequestStateTransitions(): void
    {
        $userModel = new UserModel();
        $studentId = (int)$userModel->create(['full_name' => 'Support Student', 'email' => 'sup_' . uniqid() . '@test.com', 'role' => 'student', 'status' => 'active']);
        $managerId = (int)$userModel->create(['full_name' => 'Manager User', 'email' => 'mgr_' . uniqid() . '@test.com', 'role' => 'manager', 'status' => 'active']);
        $adminId = (int)$userModel->create(['full_name' => 'Admin User', 'email' => 'adm_' . uniqid() . '@test.com', 'role' => 'admin', 'status' => 'active']);

        // 1. Create request requiring approval (e.g. class_transfer)
        $reqId = (int)$this->supportModel->createGeneral($studentId, [
            'account_type' => 'student',
            'title'        => 'Yêu cầu chuyển lớp QA',
            'content'      => 'Chuyển sang ca tối',
            'request_type' => 'class_transfer'
        ]);

        $this->assertGreaterThan(0, $reqId);

        $req = $this->supportModel->getById($reqId);
        $this->assertEquals('pending_approval', $req['status']);

        // hasPending check
        $this->assertTrue($this->supportModel->hasPending($studentId, 'class_transfer'));

        // 2. Manager approves (transitions to processing)
        $approved = $this->supportModel->approve($reqId, $managerId);
        $this->assertTrue($approved);

        $req = $this->supportModel->getById($reqId);
        $this->assertEquals('processing', $req['status']);
        $this->assertTrue($this->supportModel->canComplete($reqId));

        // 3. Admin completes
        $completed = $this->supportModel->complete($reqId, $adminId, 'Đã hoàn tất chuyển lớp.');
        $this->assertTrue($completed);

        $req = $this->supportModel->getById($reqId);
        $this->assertEquals('completed', $req['status']);
        $this->assertFalse($this->supportModel->hasPending($studentId, 'class_transfer'));

        // Clean up
        $this->supportModel->deleteRequest($reqId);
        $userModel->delete($studentId);
        $userModel->delete($managerId);
        $userModel->delete($adminId);
    }
}
