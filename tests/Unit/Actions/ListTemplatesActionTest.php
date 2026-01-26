<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Actions;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Actions\ListTemplatesAction;
use SerhiiLabs\Inscribe\Contracts\TemplateDirectoryCheckerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Formatters\TemplateTreeFormatter;
use SerhiiLabs\Inscribe\Support\DirectoryCheckResult;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;

class ListTemplatesActionTest extends TestCase
{
    #[Test]
    public function it_returns_not_found_when_directory_missing(): void
    {
        $scanner = $this->createStub(TemplateScannerInterface::class);

        $checker = $this->createStub(TemplateDirectoryCheckerInterface::class);
        $checker->method('check')->willReturn(new DirectoryCheckResult(
            DirectoryStatus::NotFound,
            collect(),
            '/missing/path',
        ));

        $action = new ListTemplatesAction($checker, new TemplateTreeFormatter);
        $result = $action->execute($scanner);

        $this->assertSame(DirectoryStatus::NotFound, $result->status);
        $this->assertSame('/missing/path', $result->path);
        $this->assertTrue($result->lines->isEmpty());
    }

    #[Test]
    public function it_returns_empty_when_no_templates(): void
    {
        $scanner = $this->createStub(TemplateScannerInterface::class);

        $checker = $this->createStub(TemplateDirectoryCheckerInterface::class);
        $checker->method('check')->willReturn(new DirectoryCheckResult(
            DirectoryStatus::Empty,
            collect(),
            '/empty/path',
        ));

        $action = new ListTemplatesAction($checker, new TemplateTreeFormatter);
        $result = $action->execute($scanner);

        $this->assertSame(DirectoryStatus::Empty, $result->status);
        $this->assertTrue($result->lines->isEmpty());
    }

    #[Test]
    public function it_returns_formatted_templates(): void
    {
        $scanner = $this->createStub(TemplateScannerInterface::class);

        $checker = $this->createStub(TemplateDirectoryCheckerInterface::class);
        $checker->method('check')->willReturn(new DirectoryCheckResult(
            DirectoryStatus::HasTemplates,
            collect(['alpha', 'beta']),
            '/templates',
        ));

        $action = new ListTemplatesAction($checker, new TemplateTreeFormatter);
        $result = $action->execute($scanner);

        $this->assertSame(DirectoryStatus::HasTemplates, $result->status);
        $this->assertSame(2, $result->totalCount);
        $this->assertSame(2, $result->displayedCount);
        $this->assertFalse($result->isLimited());
        $this->assertCount(2, $result->lines);
    }

    #[Test]
    public function it_returns_all_when_show_all_is_true(): void
    {
        $scanner = $this->createStub(TemplateScannerInterface::class);

        $templates = collect(range(1, 150))->map(fn ($i) => "template{$i}");

        $checker = $this->createStub(TemplateDirectoryCheckerInterface::class);
        $checker->method('check')->willReturn(new DirectoryCheckResult(
            DirectoryStatus::HasTemplates,
            $templates,
            '/templates',
        ));

        $action = new ListTemplatesAction($checker, new TemplateTreeFormatter);
        $result = $action->execute($scanner, showAll: true);

        $this->assertSame(150, $result->totalCount);
        $this->assertSame(150, $result->displayedCount);
        $this->assertFalse($result->isLimited());
    }
}
