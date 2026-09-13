<?php
/**
 * AuditLogPrune Unit Tests - EnglishDoAn QA Automation
 */

class AuditLogPruneTest extends TestCase
{
    private AuditLogModel $auditLogModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->auditLogModel = new AuditLogModel();
    }

    public function testCountAndPruneOldLogs(): void
    {
        $db = Database::getInstance();
        $userModel = new UserModel();

        $userId = (int)$userModel->create([
            'full_name' => 'Prune Test User',
            'email'     => 'prunetest_' . uniqid() . '@test.com',
            'role'      => 'admin',
            'status'    => 'active'
        ]);

        // Insert an old log (> 90 days ago)
        $oldDate = date('Y-m-d H:i:s', strtotime('-95 days'));
        $db->execute(
            "INSERT INTO audit_logs (user_id, user_name, user_role, action, module, description, created_at) VALUES (?, 'Prune Test User', 'admin', 'create', 'test', 'Old Log Entry 95d', ?)",
            [$userId, $oldDate]
        );
        $oldLogId = (int)$db->lastInsertId();

        // Insert a recent log (< 90 days ago)
        $recentDate = date('Y-m-d H:i:s');
        $db->execute(
            "INSERT INTO audit_logs (user_id, user_name, user_role, action, module, description, created_at) VALUES (?, 'Prune Test User', 'admin', 'create', 'test', 'Recent Log Entry', ?)",
            [$userId, $recentDate]
        );
        $recentLogId = (int)$db->lastInsertId();

        $insertedOldRow = $db->queryOne("SELECT id, created_at FROM audit_logs WHERE id = ?", [$oldLogId]);
        $cutoffDate = date('Y-m-d 23:59:59', strtotime("-90 days"));

        // Check countOldLogs
        $oldCount = $this->auditLogModel->countOldLogs(90);
        $this->assertGreaterThanOrEqual(1, $oldCount, "countOldLogs should detect at least 1 log older than 90 days");

        // Execute pruneOldLogs(90)
        $prunedCount = $this->auditLogModel->pruneOldLogs(90);
        $this->assertGreaterThanOrEqual(1, $prunedCount, "pruneOldLogs should delete at least 1 log");

        // Verify old log is gone (queryOne returns false when not found)
        $oldCheck = $db->queryOne("SELECT id FROM audit_logs WHERE id = ?", [$oldLogId]);
        $this->assertEmpty($oldCheck, "Old log entry should be removed after pruning");

        // Verify recent log is preserved
        $recentCheck = $db->queryOne("SELECT id FROM audit_logs WHERE id = ?", [$recentLogId]);
        $this->assertNotNull($recentCheck, "Recent log entry must not be deleted");

        // Clean up
        $db->execute("DELETE FROM audit_logs WHERE id = ?", [$recentLogId]);
        $userModel->delete($userId);
    }
}
