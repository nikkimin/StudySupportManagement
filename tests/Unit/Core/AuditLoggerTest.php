<?php
/**
 * AuditLogger Unit Tests - EnglishDoAn QA Automation
 */

class AuditLoggerTest extends TestCase
{
    public function testDiffCalculation(): void
    {
        $old = [
            'name'         => 'Khóa IELTS 5.0',
            'price'        => 4000000,
            'max_students' => 20,
            'status'       => 'draft'
        ];

        $new = [
            'name'         => 'Khóa IELTS 5.5 Intensive',
            'price'        => 4500000,
            'max_students' => 20, // unchanged
            'status'       => 'active'
        ];

        $diff = AuditLogger::diff($old, $new);

        $this->assertArrayHasKey('old', $diff);
        $this->assertArrayHasKey('new', $diff);

        $this->assertEquals('Khóa IELTS 5.0', $diff['old']['name']);
        $this->assertEquals('Khóa IELTS 5.5 Intensive', $diff['new']['name']);
        $this->assertEquals(4000000, $diff['old']['price']);
        $this->assertEquals(4500000, $diff['new']['price']);
        $this->assertEquals('draft', $diff['old']['status']);
        $this->assertEquals('active', $diff['new']['status']);

        // Unchanged field should not be in diff
        $this->assertFalse(isset($diff['old']['max_students']));
        $this->assertFalse(isset($diff['new']['max_students']));
    }

    public function testDiffWithEmptyArrays(): void
    {
        $this->assertEquals(['old' => ['a' => null], 'new' => ['a' => 1]], AuditLogger::diff([], ['a' => 1]));
        $this->assertEquals(['old' => [], 'new' => []], AuditLogger::diff(['a' => 1], []));
        $this->assertEquals(['old' => [], 'new' => []], AuditLogger::diff([], []));
    }

    public function testSanitizeSensitiveData(): void
    {
        $refMethod = new ReflectionMethod(AuditLogger::class, 'sanitizeData');
        $refMethod->setAccessible(true);

        $data = [
            'username'         => 'student01',
            'password'         => 'secret123456',
            'current_password' => 'secret123456',
            'new_password'     => 'adminSecret',
            '_csrf_token'      => 'xyz123456789',
            'details'          => [
                'password' => 'oldSecret',
                'role'     => 'student'
            ]
        ];

        $sanitized = $refMethod->invoke(null, $data);

        $this->assertEquals('student01', $sanitized['username']);
        $this->assertEquals('********', $sanitized['password']);
        $this->assertEquals('********', $sanitized['current_password']);
        $this->assertEquals('********', $sanitized['new_password']);
        $this->assertEquals('********', $sanitized['_csrf_token']);
        $this->assertEquals('********', $sanitized['details']['password']);
        $this->assertEquals('student', $sanitized['details']['role']);
    }

    public function testDeviceDetection(): void
    {
        $mobileUa = 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148';
        $tabletUa = 'Mozilla/5.0 (iPad; CPU OS 16_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148';
        $desktopUa = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36';

        $this->assertStringContainsString('Mobile', AuditLogger::detectDevice($mobileUa));
        $this->assertStringContainsString('Tablet', AuditLogger::detectDevice($tabletUa));
        $this->assertStringContainsString('Desktop', AuditLogger::detectDevice($desktopUa));
        $this->assertEquals('Không xác định', AuditLogger::detectDevice(null));
    }
}
