<?php

declare(strict_types=1);

namespace ByTIC\ReportGenerator\Tests\AsyncReport;

use ByTIC\ReportGenerator\AsyncReport\ReportJobState;
use PHPUnit\Framework\TestCase;

class ReportJobStateTest extends TestCase
{
    public function testOutputExtensionMatchesFormatAndKeepsFallback(): void
    {
        self::assertSame('csv', ReportJobState::initial('Report', [], 'csv')->getOutputExtension());
        self::assertSame('xlsx', ReportJobState::initial('Report', [], 'xlsx')->getOutputExtension());
        self::assertSame('xlsx', ReportJobState::initial('Report', [], 'custom')->getOutputExtension());
    }
}
