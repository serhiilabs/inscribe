<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Actions;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Actions\ValidateTemplatesAction;
use SerhiiLabs\Inscribe\Contracts\TemplateDirectoryCheckerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateRegistryInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Contracts\TemplateValidatorInterface;
use SerhiiLabs\Inscribe\Formatters\ValidationErrorFormatter;
use SerhiiLabs\Inscribe\Support\DirectoryCheckResult;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;

class ValidateTemplatesActionTest extends TestCase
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

        $action = new ValidateTemplatesAction(
            $checker,
            $this->createStub(TemplateRegistryInterface::class),
            $this->createStub(TemplateValidatorInterface::class),
            new ValidationErrorFormatter,
        );

        $result = $action->execute($scanner);

        $this->assertSame(DirectoryStatus::NotFound, $result->status);
        $this->assertSame('/missing/path', $result->path);
        $this->assertFalse($result->hasErrors());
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

        $action = new ValidateTemplatesAction(
            $checker,
            $this->createStub(TemplateRegistryInterface::class),
            $this->createStub(TemplateValidatorInterface::class),
            new ValidationErrorFormatter,
        );

        $result = $action->execute($scanner);

        $this->assertSame(DirectoryStatus::Empty, $result->status);
        $this->assertFalse($result->hasErrors());
    }

    #[Test]
    public function it_returns_success_when_all_templates_valid(): void
    {
        $scanner = $this->createStub(TemplateScannerInterface::class);

        $checker = $this->createStub(TemplateDirectoryCheckerInterface::class);
        $checker->method('check')->willReturn(new DirectoryCheckResult(
            DirectoryStatus::HasTemplates,
            collect(['valid1', 'valid2']),
            '/templates',
        ));

        $registry = $this->createStub(TemplateRegistryInterface::class);
        $registry->method('get')->willReturn('Hello {{name}}');

        $validator = $this->createStub(TemplateValidatorInterface::class);
        $validator->method('validate')->willReturn([]);

        $action = new ValidateTemplatesAction(
            $checker,
            $registry,
            $validator,
            new ValidationErrorFormatter,
        );

        $result = $action->execute($scanner);

        $this->assertSame(DirectoryStatus::HasTemplates, $result->status);
        $this->assertSame(2, $result->totalCount);
        $this->assertSame(0, $result->failedCount);
        $this->assertFalse($result->hasErrors());
    }

    #[Test]
    public function it_returns_errors_when_templates_invalid(): void
    {
        $scanner = $this->createStub(TemplateScannerInterface::class);

        $checker = $this->createStub(TemplateDirectoryCheckerInterface::class);
        $checker->method('check')->willReturn(new DirectoryCheckResult(
            DirectoryStatus::HasTemplates,
            collect(['invalid']),
            '/templates',
        ));

        $registry = $this->createStub(TemplateRegistryInterface::class);
        $registry->method('get')->willReturn('Hello {name}');

        $validator = $this->createStub(TemplateValidatorInterface::class);
        $validator->method('validate')->willReturn([
            [
                'line' => 1,
                'content' => 'Hello {name}',
                'invalid' => '{name}',
                'reason' => 'Single brace placeholder',
            ],
        ]);

        $action = new ValidateTemplatesAction(
            $checker,
            $registry,
            $validator,
            new ValidationErrorFormatter,
        );

        $result = $action->execute($scanner);

        $this->assertSame(DirectoryStatus::HasTemplates, $result->status);
        $this->assertSame(1, $result->totalCount);
        $this->assertSame(1, $result->failedCount);
        $this->assertTrue($result->hasErrors());
        $this->assertFalse($result->errorLines->isEmpty());
    }
}
