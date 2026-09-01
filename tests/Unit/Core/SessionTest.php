<?php
/**
 * Session Unit Tests - EnglishDoAn QA Automation
 */

class SessionTest extends TestCase
{
    public function setUp(): void
    {
        parent::setUp();
        Session::start();
    }

    public function testSetGetHasRemove(): void
    {
        $this->assertFalse(Session::has('test_key'));
        $this->assertNull(Session::get('test_key'));
        $this->assertEquals('default_val', Session::get('test_key', 'default_val'));

        Session::set('test_key', 'stored_value');
        $this->assertTrue(Session::has('test_key'));
        $this->assertEquals('stored_value', Session::get('test_key'));

        Session::remove('test_key');
        $this->assertFalse(Session::has('test_key'));
        $this->assertNull(Session::get('test_key'));
    }

    public function testFlashData(): void
    {
        Session::flash('success', 'Thao tác thành công!');
        Session::flash('error', 'Có lỗi xảy ra!');

        $this->assertEquals('Thao tác thành công!', Session::getFlash('success'));
        $this->assertEquals('Có lỗi xảy ra!', Session::getFlash('error'));
        
        // Flash messages should be cleared after reading
        $this->assertNull(Session::getFlash('success'));
        $this->assertNull(Session::getFlash('error'));
    }

    public function testFlashOldInput(): void
    {
        $input = ['username' => 'testuser', 'email' => 'test@example.com'];
        Session::flashOld($input);

        $this->assertEquals($input, $_SESSION['_old_input']);
        $this->assertEquals('testuser', old('username'));
        $this->assertEquals('test@example.com', old('email'));
    }

    public function testCsrfTokenLifecycle(): void
    {
        $token = Session::generateCsrf();
        $this->assertIsString($token);
        $this->assertEquals(64, strlen($token)); // 32 bytes hex
        $this->assertEquals($token, $_SESSION[CSRF_TOKEN_NAME]);

        // Valid token verification
        $this->assertTrue(Session::verifyCsrf($token));

        // Invalid token verifications
        $this->assertFalse(Session::verifyCsrf('invalid_token'));
        $this->assertFalse(Session::verifyCsrf(''));
        $this->assertFalse(Session::verifyCsrf(substr($token, 0, 30)));
    }

    public function testLoginLogoutAndCurrentUser(): void
    {
        $userData = [
            'id'        => 42,
            'role'      => ROLE_TEACHER,
            'full_name' => 'John Doe',
            'email'     => 'teacher@englishcenter.vn',
            'avatar'    => 'uploads/avatars/teacher.png'
        ];

        Session::login($userData);

        $this->assertTrue(Session::isLoggedIn());
        $this->assertEquals(42, Session::get('user_id'));
        $this->assertEquals(ROLE_TEACHER, Session::get('user_role'));
        $this->assertEquals('John Doe', Session::get('user_name'));
        $this->assertEquals('teacher@englishcenter.vn', Session::get('user_email'));

        $current = Session::currentUser();
        $this->assertIsArray($current);
        $this->assertEquals(42, $current['id']);
        $this->assertEquals(ROLE_TEACHER, $current['role']);

        // Logout
        Session::logout();
        $this->assertFalse(Session::isLoggedIn());
        $this->assertNull(Session::get('user_id'));
    }

    public function testDestroySession(): void
    {
        Session::set('persist_key', 'value123');
        $this->assertTrue(Session::has('persist_key'));

        Session::destroy();
        $this->assertFalse(Session::has('persist_key'));
        $this->assertFalse(Session::isLoggedIn());
    }
}
