<?php
/**
 * Report and AuditLog Models Unit Tests - EnglishDoAn QA Automation
 */

class ReportAndAuditLogTest extends TestCase
{
    private ReportModel $reportModel;
    private AuditLogModel $auditLogModel;

    public function setUp(): void
    {
        parent::setUp();
        $this->reportModel = new ReportModel();
        $this->auditLogModel = new AuditLogModel();
    }

    public function testOverviewStatsStructure(): void
    {
        $overview = $this->reportModel->getOverviewStats();
        $this->assertIsArray($overview);
        $this->assertArrayHasKey('total_students', $overview);
        $this->assertArrayHasKey('total_courses', $overview);
        $this->assertArrayHasKey('total_active_classes', $overview);
    }

    public function testEnrollmentTrend(): void
    {
        $trend = $this->reportModel->getEnrollmentTrend(6);
        $this->assertIsArray($trend);
        $this->assertLessThanOrEqual(6, count($trend));
    }

    public function testBentoChartDataContract(): void
    {
        $chart = $this->reportModel->getBentoMiniChartData('students', '1M');
        $this->assertIsArray($chart);
        $this->assertArrayHasKey('labels', $chart);
        $this->assertArrayHasKey('values', $chart);
        $this->assertCount(count($chart['labels']), $chart['values']);

        $dynamic = $this->reportModel->getDynamicChartData('students', '1M');
        $this->assertIsArray($dynamic);
        $this->assertArrayHasKey('type', $dynamic);
        $this->assertArrayHasKey('labels', $dynamic);
        $this->assertArrayHasKey('values', $dynamic);
    }

    public function testAuditLogPaginationAndStats(): void
    {
        $stats = $this->auditLogModel->getStats();
        $this->assertIsArray($stats);
        $this->assertArrayHasKey('total', $stats);
        $this->assertArrayHasKey('today', $stats);

        $paginated = $this->auditLogModel->paginate([], 1, 10);
        $this->assertIsArray($paginated);
        $this->assertArrayHasKey('data', $paginated);
        $this->assertArrayHasKey('total', $paginated);
        $this->assertArrayHasKey('current_page', $paginated);
        $this->assertArrayHasKey('per_page', $paginated);
    }

    public function testAuditLogExportRows(): void
    {
        $rows = $this->auditLogModel->exportRows([]);
        $this->assertIsArray($rows);
        if (!empty($rows)) {
            $this->assertArrayHasKey('action', $rows[0]);
            $this->assertArrayHasKey('module', $rows[0]);
            $this->assertArrayHasKey('description', $rows[0]);
        }
    }
}
