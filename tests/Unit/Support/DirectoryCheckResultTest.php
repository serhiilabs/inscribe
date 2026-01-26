<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Support;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Support\DirectoryCheckResult;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;

class DirectoryCheckResultTest extends TestCase
{
    #[Test]
    public function it_creates_result_with_not_found_status(): void
    {
        $result = new DirectoryCheckResult(
            DirectoryStatus::NotFound,
            collect(),
            '/some/path',
        );

        $this->assertSame(DirectoryStatus::NotFound, $result->status);
        $this->assertTrue($result->templates->isEmpty());
        $this->assertSame('/some/path', $result->path);
    }

    #[Test]
    public function it_creates_result_with_empty_status(): void
    {
        $result = new DirectoryCheckResult(
            DirectoryStatus::Empty,
            collect(),
            '/empty/path',
        );

        $this->assertSame(DirectoryStatus::Empty, $result->status);
        $this->assertTrue($result->templates->isEmpty());
        $this->assertSame('/empty/path', $result->path);
    }

    #[Test]
    public function it_creates_result_with_templates(): void
    {
        $templates = collect(['template1', 'template2']);

        $result = new DirectoryCheckResult(
            DirectoryStatus::HasTemplates,
            $templates,
            '/templates/path',
        );

        $this->assertSame(DirectoryStatus::HasTemplates, $result->status);
        $this->assertCount(2, $result->templates);
        $this->assertSame('/templates/path', $result->path);
    }
}
