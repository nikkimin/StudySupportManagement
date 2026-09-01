<?php
/**
 * Base TestCase for QA Test Automation Suite
 */

abstract class TestCase
{
    protected int $assertionCount = 0;
    protected array $failures = [];

    public function setUp(): void
    {
        $this->resetSession();
    }

    public function tearDown(): void
    {
        $this->resetSession();
        $this->cleanupTestData();
    }

    protected function cleanupTestData(): void
    {
        try {
            $db = Database::getInstance();
            $db->query("DELETE FROM enrollments WHERE student_id IN (SELECT id FROM users WHERE email LIKE '%@test.com%') OR class_id IN (SELECT id FROM classes WHERE name LIKE 'Conflict%' OR name LIKE 'Grade%')");
            $db->query("DELETE FROM quiz_classes WHERE quiz_id IN (SELECT id FROM quizzes WHERE title LIKE 'Regression%')");
            $db->query("DELETE FROM quiz_attempt_answers WHERE attempt_id IN (SELECT id FROM quiz_attempts WHERE quiz_id IN (SELECT id FROM quizzes WHERE title LIKE 'Regression%'))");
            $db->query("DELETE FROM quiz_attempts WHERE quiz_id IN (SELECT id FROM quizzes WHERE title LIKE 'Regression%')");
            $db->query("DELETE FROM quiz_answers WHERE section_id IN (SELECT id FROM quiz_sections WHERE part_id IN (SELECT id FROM quiz_parts WHERE quiz_id IN (SELECT id FROM quizzes WHERE title LIKE 'Regression%')))");
            $db->query("DELETE FROM quiz_sections WHERE part_id IN (SELECT id FROM quiz_parts WHERE quiz_id IN (SELECT id FROM quizzes WHERE title LIKE 'Regression%'))");
            $db->query("DELETE FROM quiz_parts WHERE quiz_id IN (SELECT id FROM quizzes WHERE title LIKE 'Regression%')");
            $db->query("DELETE FROM quizzes WHERE title LIKE 'Regression%'");
            $db->query("DELETE FROM attendances WHERE class_id IN (SELECT id FROM classes WHERE name LIKE 'Conflict%' OR name LIKE 'Grade%')");
            $db->query("DELETE FROM class_sessions WHERE class_id IN (SELECT id FROM classes WHERE name LIKE 'Conflict%' OR name LIKE 'Grade%')");
            $db->query("DELETE FROM lessons WHERE class_id IN (SELECT id FROM classes WHERE name LIKE 'Conflict%' OR name LIKE 'Grade%')");
            $db->query("DELETE FROM classes WHERE name LIKE 'Conflict%' OR name LIKE 'Grade%'");
            $db->query("DELETE FROM courses WHERE name LIKE 'Conflict%' OR name LIKE 'Grade%'");
            $db->query("DELETE FROM audit_logs WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%@test.com%')");
            $db->query("DELETE FROM support_requests WHERE user_id IN (SELECT id FROM users WHERE email LIKE '%@test.com%')");
            $db->query("DELETE FROM users WHERE email LIKE '%@test.com%'");
        } catch (\Throwable $e) {
            // Ignore if DB is not connected or in non-DB tests
        }
    }

    public function getAssertionCount(): int
    {
        return $this->assertionCount;
    }

    protected function resetSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION = [];
        } else {
            $_SESSION = [];
        }
        $_GET = [];
        $_POST = [];
        $_FILES = [];
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $_SERVER['HTTP_X_REQUESTED_WITH'] = '';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        $_SERVER['HTTP_USER_AGENT'] = 'PHPUnitTest/1.0';
    }

    protected function mockUser(int $id, string $role, string $name = 'Test User', string $email = 'test@example.com'): void
    {
        Session::start();
        $_SESSION['user_id'] = $id;
        $_SESSION['user_role'] = $role;
        $_SESSION['user_name'] = $name;
        $_SESSION['user_email'] = $email;
        $_SESSION['user'] = [
            'id' => $id,
            'role' => $role,
            'full_name' => $name,
            'name' => $name,
            'email' => $email,
            'status' => 'active'
        ];
    }

    public function assertTrue(mixed $condition, string $message = ''): void
    {
        $this->assertionCount++;
        if ($condition !== true) {
            $this->fail($message ?: "Failed asserting that " . var_export($condition, true) . " is true.");
        }
    }

    public function assertFalse(mixed $condition, string $message = ''): void
    {
        $this->assertionCount++;
        if ($condition !== false) {
            $this->fail($message ?: "Failed asserting that " . var_export($condition, true) . " is false.");
        }
    }

    public function assertEquals(mixed $expected, mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if ($expected != $actual) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " matches expected " . var_export($expected, true) . ".");
        }
    }

    public function assertSame(mixed $expected, mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if ($expected !== $actual) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " is identical to " . var_export($expected, true) . ".");
        }
    }

    public function assertNotEquals(mixed $expected, mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if ($expected == $actual) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " does not match " . var_export($expected, true) . ".");
        }
    }

    public function assertNull(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if ($actual !== null) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " is null.");
        }
    }

    public function assertNotNull(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if ($actual === null) {
            $this->fail($message ?: "Failed asserting that value is not null.");
        }
    }

    public function assertCount(int $expectedCount, mixed $countable, string $message = ''): void
    {
        $this->assertionCount++;
        $actualCount = is_countable($countable) ? count($countable) : 0;
        if ($expectedCount !== $actualCount) {
            $this->fail($message ?: "Failed asserting that count of " . var_export($countable, true) . " ({$actualCount}) matches expected {$expectedCount}.");
        }
    }

    public function assertEmpty(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!empty($actual)) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " is empty.");
        }
    }

    public function assertNotEmpty(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (empty($actual)) {
            $this->fail($message ?: "Failed asserting that value is not empty.");
        }
    }

    public function assertContains(mixed $needle, mixed $haystack, string $message = ''): void
    {
        $this->assertionCount++;
        if (is_array($haystack)) {
            if (!in_array($needle, $haystack, true)) {
                $this->fail($message ?: "Failed asserting that array contains " . var_export($needle, true) . ".");
            }
        } elseif (is_string($haystack)) {
            if (strpos($haystack, (string)$needle) === false) {
                $this->fail($message ?: "Failed asserting that '{$haystack}' contains '{$needle}'.");
            }
        } else {
            $this->fail("Haystack must be an array or string.");
        }
    }

    public function assertStringContainsString(string $needle, string $haystack, string $message = ''): void
    {
        $this->assertionCount++;
        if (strpos($haystack, $needle) === false) {
            $this->fail($message ?: "Failed asserting that '{$haystack}' contains '{$needle}'.");
        }
    }

    public function assertStringNotContainsString(string $needle, string $haystack, string $message = ''): void
    {
        $this->assertionCount++;
        if (strpos($haystack, $needle) !== false) {
            $this->fail($message ?: "Failed asserting that '{$haystack}' does not contain '{$needle}'.");
        }
    }

    public function assertArrayHasKey(string|int $key, array $array, string $message = ''): void
    {
        $this->assertionCount++;
        if (!array_key_exists($key, $array)) {
            $this->fail($message ?: "Failed asserting that array has key '{$key}'.");
        }
    }

    public function assertIsArray(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!is_array($actual)) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " is an array.");
        }
    }

    public function assertIsString(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!is_string($actual)) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " is a string.");
        }
    }

    public function assertIsInt(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!is_int($actual)) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " is an integer.");
        }
    }

    public function assertIsFloat(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!is_float($actual)) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " is a float.");
        }
    }

    public function assertIsBool(mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!is_bool($actual)) {
            $this->fail($message ?: "Failed asserting that " . var_export($actual, true) . " is a boolean.");
        }
    }

    public function assertGreaterThan(mixed $expected, mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!($actual > $expected)) {
            $this->fail($message ?: "Failed asserting that {$actual} is greater than {$expected}.");
        }
    }

    public function assertGreaterThanOrEqual(mixed $expected, mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!($actual >= $expected)) {
            $this->fail($message ?: "Failed asserting that {$actual} is greater than or equal to {$expected}.");
        }
    }

    public function assertLessThan(mixed $expected, mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!($actual < $expected)) {
            $this->fail($message ?: "Failed asserting that {$actual} is less than {$expected}.");
        }
    }

    public function assertLessThanOrEqual(mixed $expected, mixed $actual, string $message = ''): void
    {
        $this->assertionCount++;
        if (!($actual <= $expected)) {
            $this->fail($message ?: "Failed asserting that {$actual} is less than or equal to {$expected}.");
        }
    }

    public function assertMatchesRegularExpression(string $pattern, string $string, string $message = ''): void
    {
        $this->assertionCount++;
        if (!preg_match($pattern, $string)) {
            $this->fail($message ?: "Failed asserting that '{$string}' matches pattern '{$pattern}'.");
        }
    }

    public function assertException(callable $callback, string $expectedExceptionClass = 'Throwable', ?string $expectedMessage = null): void
    {
        $this->assertionCount++;
        $thrown = false;
        try {
            $callback();
        } catch (Throwable $e) {
            $thrown = true;
            if (!($e instanceof $expectedExceptionClass)) {
                $this->fail("Expected exception of type '{$expectedExceptionClass}', but caught '" . get_class($e) . "': " . $e->getMessage());
            }
            if ($expectedMessage !== null && strpos($e->getMessage(), $expectedMessage) === false) {
                $this->fail("Expected exception message to contain '{$expectedMessage}', but was: '" . $e->getMessage() . "'");
            }
        }

        if (!$thrown) {
            $this->fail("Failed asserting that exception '{$expectedExceptionClass}' was thrown.");
        }
    }

    protected function fail(string $message): void
    {
        throw new \AssertionError($message);
    }
}
