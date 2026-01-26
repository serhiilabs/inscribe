<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;
use SerhiiLabs\Inscribe\TemplateDirectoryChecker;

class TemplateDirectoryCheckerTest extends TestCase
{
    private TemplateDirectoryChecker $checker;

    protected function setUp(): void
    {
        parent::setUp();
        $this->checker = new TemplateDirectoryChecker;
    }

    #[Test]
    public function it_returns_not_found_when_directory_does_not_exist(): void
    {
        $scanner = $this->createStub(TemplateScannerInterface::class);
        $scanner->method('getBasePath')->willReturn('/nonexistent/path');
        $scanner->method('baseDirectoryExists')->willReturn(false);

        $result = $this->checker->check($scanner);

        $this->assertSame(DirectoryStatus::NotFound, $result->status);
        $this->assertSame('/nonexistent/path', $result->path);
        $this->assertTrue($result->templates->isEmpty());
    }

    #[Test]
    public function it_returns_empty_when_directory_has_no_templates(): void
    {
        $scanner = $this->createStub(TemplateScannerInterface::class);
        $scanner->method('getBasePath')->willReturn('/empty/path');
        $scanner->method('baseDirectoryExists')->willReturn(true);
        $scanner->method('scan')->willReturn(collect([]));

        $result = $this->checker->check($scanner);

        $this->assertSame(DirectoryStatus::Empty, $result->status);
        $this->assertSame('/empty/path', $result->path);
        $this->assertTrue($result->templates->isEmpty());
    }

    #[Test]
    public function it_returns_has_templates_when_templates_exist(): void
    {
        $templates = collect(['template1', 'template2']);

        $scanner = $this->createStub(TemplateScannerInterface::class);
        $scanner->method('getBasePath')->willReturn('/templates/path');
        $scanner->method('baseDirectoryExists')->willReturn(true);
        $scanner->method('scan')->willReturn($templates);

        $result = $this->checker->check($scanner);

        $this->assertSame(DirectoryStatus::HasTemplates, $result->status);
        $this->assertSame('/templates/path', $result->path);
        $this->assertSame($templates, $result->templates);
    }
}
