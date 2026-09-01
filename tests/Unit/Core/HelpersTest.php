<?php
/**
 * Helpers Unit Tests - EnglishDoAn QA Automation
 */

class HelpersTest extends TestCase
{
    public function testEscapeHtml(): void
    {
        $this->assertEquals('&lt;script&gt;alert(1)&lt;/script&gt;', e('<script>alert(1)</script>'));
        $this->assertEquals('&quot;quoted&quot; &amp; &#039;single&#039;', e('"quoted" & \'single\''));
        $this->assertEquals('', e(''));
        $this->assertEquals('123', e(123));
    }

    public function testSlugify(): void
    {
        // Vietnamese accents and special characters
        $this->assertEquals('khoa-hoc-tieng-anh-giao-tiep-cap-toc', slugify('Khóa Học Tiếng Anh Giao Tiếp Cấp Tốc!'));
        $this->assertEquals('ielts-academic-75-intensive', slugify('IELTS Academic 7.5+ Intensive'));
        $this->assertEquals('hoc-phi-10000000-vnd', slugify('Học phí: 10,000,000 VNĐ'));
        
        // Edge cases
        $this->assertEquals('', slugify(''));
        $this->assertEquals('test', slugify('   test   '));
        $this->assertEquals('a-b-c', slugify('a---b---c'));
        $this->assertEquals('123', slugify('123'));
    }

    public function testFormatCurrency(): void
    {
        $this->assertEquals('1.500.000 đ', formatCurrency(1500000));
        $this->assertEquals('0 đ', formatCurrency(0));
        $this->assertEquals('-50.000 đ', formatCurrency(-50000));
        $this->assertEquals('99.999.999.999 đ', formatCurrency(99999999999));
        $this->assertEquals('1.235 đ', formatCurrency(1234.56));
    }

    public function testFormatDate(): void
    {
        $this->assertEquals('15/09/2026', formatDate('2026-09-15'));
        $this->assertEquals('01/01/2026', formatDate('2026-01-01 14:30:00'));
        $this->assertEquals('', formatDate(null));
        $this->assertEquals('', formatDate(''));
    }

    public function testFormatDateTime(): void
    {
        $this->assertEquals('14:30 - 15/09/2026', formatDateTime('2026-09-15 14:30:00'));
        $this->assertEquals('', formatDateTime(null));
        $this->assertEquals('', formatDateTime(''));
    }

    public function testTruncate(): void
    {
        $text = 'Trung tâm Anh ngữ EduCenter cung cấp lộ trình IELTS tinh gọn và hiệu quả hàng đầu.';
        
        $this->assertEquals('Trung tâm Anh ngữ...', truncate($text, 17));
        $this->assertEquals($text, truncate($text, 200));
        $this->assertEquals('', truncate('', 10));
        $this->assertEquals('...', truncate('Một đoạn văn', 0));
        $this->assertEquals('Đoạn văn[xem thêm]', truncate('Đoạn văn dài này', 8, '[xem thêm]'));
    }

    public function testEmbedUrl(): void
    {
        // Standard YouTube watch URL
        $this->assertEquals(
            'https://www.youtube.com/embed/dQw4w9WgXcQ?rel=0&modestbranding=1&showinfo=0',
            embedUrl('https://www.youtube.com/watch?v=dQw4w9WgXcQ')
        );

        // Short YouTube URL
        $this->assertEquals(
            'https://www.youtube.com/embed/dQw4w9WgXcQ?rel=0&modestbranding=1&showinfo=0',
            embedUrl('https://youtu.be/dQw4w9WgXcQ')
        );

        // Google Drive file preview URL
        $this->assertEquals(
            'https://drive.google.com/file/d/1a2b3c4d/preview',
            embedUrl('https://drive.google.com/file/d/1a2b3c4d/view')
        );

        // Non-embeddable URL
        $this->assertNull(embedUrl('https://example.com/video.mp4'));
        $this->assertNull(embedUrl(''));
    }

    public function testActiveHelper(): void
    {
        $_GET['url'] = 'admin/classes';
        $this->assertEquals('active', active('admin/classes'));
        $this->assertEquals('', active('student/dashboard'));
        $this->assertEquals('nav-selected', active('admin/classes', 'nav-selected'));
    }

    public function testOldHelper(): void
    {
        $_SESSION['_old_input'] = ['email' => 'student@example.com', 'role' => 'student'];
        
        $this->assertEquals('student@example.com', old('email'));
        $this->assertEquals('student', old('role'));
        $this->assertEquals('default_phone', old('phone', 'default_phone'));
        $this->assertEquals('', old('address'));
    }

    public function testAuthHelpers(): void
    {
        $this->assertFalse(isLoggedIn());
        $this->assertNull(currentRole());
        $this->assertFalse(hasRole(ROLE_ADMIN, ROLE_TEACHER));

        $this->mockUser(10, ROLE_TEACHER, 'Teacher John', 'john@example.com');
        
        $this->assertTrue(isLoggedIn());
        $this->assertEquals(ROLE_TEACHER, currentRole());
        $this->assertTrue(hasRole(ROLE_TEACHER));
        $this->assertTrue(hasRole(ROLE_TEACHER, ROLE_ADMIN));
        $this->assertFalse(hasRole(ROLE_STUDENT, ROLE_ADMIN));
    }

    public function testAvatarHelper(): void
    {
        $this->assertStringContainsString('default_images/default.jpg', avatar(null));
        $this->assertStringContainsString('default_images/default.jpg', avatar(''));
        $this->assertEquals('https://example.com/photo.jpg', avatar('https://example.com/photo.jpg'));
    }

    public function testCsrfField(): void
    {
        Session::start();
        Session::generateCsrf();
        $field = csrfField();
        $this->assertStringContainsString('<input type="hidden"', $field);
        $this->assertStringContainsString(CSRF_TOKEN_NAME, $field);
        $this->assertNotEmpty($_SESSION[CSRF_TOKEN_NAME]);
    }
}
