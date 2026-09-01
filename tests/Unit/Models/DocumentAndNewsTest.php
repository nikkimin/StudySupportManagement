<?php
/**
 * Document and News Models Unit Tests - EnglishDoAn QA Automation
 */

class DocumentAndNewsTest extends TestCase
{
    private DocumentModel $docModel;
    private NewsModel $newsModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->docModel = new DocumentModel();
        $this->newsModel = new NewsModel();
    }

    public function testDocumentInternalVisibilityGuard(): void
    {
        $publicSlug = 'qa-doc-public-' . uniqid();
        $internalSlug = 'qa-doc-internal-' . uniqid();

        $publicId = $this->docModel->create([
            'title'       => 'Public Doc',
            'slug'        => $publicSlug,
            'category'    => 'tai-lieu',
            'is_internal' => 0,
            'status'      => 'published',
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        $internalId = $this->docModel->create([
            'title'       => 'Internal Doc',
            'slug'        => $internalSlug,
            'category'    => 'tai-lieu',
            'is_internal' => 1,
            'status'      => 'published',
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        // Student / Guest ($canViewInternal = false)
        $this->assertNotNull($this->docModel->getBySlug($publicSlug, false));
        $this->assertNull($this->docModel->getBySlug($internalSlug, false));

        // Staff / Admin ($canViewInternal = true)
        $this->assertNotNull($this->docModel->getBySlug($publicSlug, true));
        $this->assertNotNull($this->docModel->getBySlug($internalSlug, true));

        // Clean up
        $this->docModel->delete($publicId);
        $this->docModel->delete($internalId);
    }

    public function testNewsInternalVisibilityGuard(): void
    {
        $publicSlug = 'qa-news-public-' . uniqid();
        $internalSlug = 'qa-news-internal-' . uniqid();

        $publicId = $this->newsModel->create([
            'title'       => 'Public News',
            'slug'        => $publicSlug,
            'summary'     => 'Public News Summary',
            'content'     => 'Public News Full Content',
            'category'    => 'Tin tức',
            'is_internal' => 0,
            'status'      => 'published',
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        $internalId = $this->newsModel->create([
            'title'       => 'Internal News',
            'slug'        => $internalSlug,
            'summary'     => 'Internal News Summary',
            'content'     => 'Internal News Full Content',
            'category'    => 'Tin tức',
            'is_internal' => 1,
            'status'      => 'published',
            'created_at'  => date('Y-m-d H:i:s')
        ]);

        // Guest ($canViewInternal = false)
        $this->assertNotNull($this->newsModel->getBySlug($publicSlug, false));
        $this->assertNull($this->newsModel->getBySlug($internalSlug, false));

        // Admin / Teacher ($canViewInternal = true)
        $this->assertNotNull($this->newsModel->getBySlug($publicSlug, true));
        $this->assertNotNull($this->newsModel->getBySlug($internalSlug, true));

        // Clean up
        $this->newsModel->delete($publicId);
        $this->newsModel->delete($internalId);
    }
}
