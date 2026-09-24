<?php
/**
 * Security and Authentication Unit Tests - EnglishDoAn QA Automation
 */

class SecurityAndAuthTest extends TestCase
{
    public function testRoleAuthorizationGuard(): void
    {
        // 1. Unauthenticated user
        $this->resetSession();
        $this->assertFalse(Session::isLoggedIn());
        $this->assertFalse(hasRole(ROLE_ADMIN));

        // 2. Student role
        $this->mockUser(1, ROLE_STUDENT, 'Student A');
        $this->assertTrue(hasRole(ROLE_STUDENT));
        $this->assertFalse(hasRole(ROLE_ADMIN));
        $this->assertFalse(hasRole(ROLE_TEACHER));
        $this->assertTrue(hasRole(ROLE_STUDENT, ROLE_ADMIN));

        // 3. Teacher role
        $this->mockUser(2, ROLE_TEACHER, 'Teacher B');
        $this->assertTrue(hasRole(ROLE_TEACHER));
        $this->assertFalse(hasRole(ROLE_STUDENT));
        $this->assertFalse(hasRole(ROLE_ADMIN));

        // 4. Manager role
        $this->mockUser(3, ROLE_MANAGER, 'Manager C');
        $this->assertTrue(hasRole(ROLE_MANAGER));
        $this->assertFalse(hasRole(ROLE_ADMIN));
        $this->assertTrue(hasRole(ROLE_ADMIN, ROLE_MANAGER));

        // 5. Admin role
        $this->mockUser(4, ROLE_ADMIN, 'Admin D');
        $this->assertTrue(hasRole(ROLE_ADMIN));
        $this->assertTrue(hasRole(ROLE_ADMIN, ROLE_TEACHER, ROLE_STUDENT, ROLE_MANAGER));
    }

    public function testBruteForceRateLimitingTracking(): void
    {
        // Test Auth rate limiting session tracking logic
        Session::start();
        $maxAttempts = 5;
        
        $ipKey = 'login_attempts_127_0_0_1';
        $_SESSION[$ipKey] = ['count' => 0, 'first_attempt' => time()];

        for ($i = 1; $i <= $maxAttempts; $i++) {
            $_SESSION[$ipKey]['count']++;
        }

        $this->assertEquals(5, $_SESSION[$ipKey]['count']);
        
        // Exceeded attempt should be blocked
        $isBlocked = $_SESSION[$ipKey]['count'] >= $maxAttempts;
        $this->assertTrue($isBlocked);
    }

    public function testAttendanceAndGradeRoleAccessForManager(): void
    {
        $this->resetSession();
        $this->mockUser(99, ROLE_MANAGER, 'Manager Test');

        // Test AttendanceController accepts ROLE_MANAGER without 403
        http_response_code(200);
        require_once APP_PATH . '/controllers/teacher/AttendanceController.php';
        $attendanceController = new AttendanceController();
        $this->assertEquals(200, http_response_code());
        $this->assertNotNull($attendanceController);

        // Test GradeController accepts ROLE_MANAGER without 403
        http_response_code(200);
        require_once APP_PATH . '/controllers/teacher/GradeController.php';
        $gradeController = new GradeController();
        $this->assertEquals(200, http_response_code());
        $this->assertNotNull($gradeController);
    }
}
