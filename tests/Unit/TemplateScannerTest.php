<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\TemplateScanner;

class TemplateScannerTest extends TestCase
{
    private string $fixturesPath;

    protected function setUp(): void
    {
        $this->fixturesPath = __DIR__.'/../Fixtures/prompts';
    }

    public function test_scans_all_template_files(): void
    {
        $scanner = new TemplateScanner($this->fixturesPath, '.md');
        $templates = $scanner->scan();

        $this->assertCount(3, $templates);
        $this->assertTrue($templates->contains('simple'));
        $this->assertTrue($templates->contains('with-placeholders'));
        $this->assertTrue($templates->contains('nested.deep.template'));
    }

    public function test_returns_sorted_template_names(): void
    {
        $scanner = new TemplateScanner($this->fixturesPath, '.md');
        $templates = $scanner->scan();

        $sorted = $templates->values()->toArray();
        $expected = $sorted;
        sort($expected);

        $this->assertSame($expected, $sorted);
    }

    public function test_returns_empty_collection_for_nonexistent_directory(): void
    {
        $scanner = new TemplateScanner('/nonexistent/path', '.md');
        $templates = $scanner->scan();

        $this->assertTrue($templates->isEmpty());
    }

    public function test_exists_returns_true_for_existing_directory(): void
    {
        $scanner = new TemplateScanner($this->fixturesPath, '.md');

        $this->assertTrue($scanner->baseDirectoryExists());
    }

    public function test_exists_returns_false_for_nonexistent_directory(): void
    {
        $scanner = new TemplateScanner('/nonexistent/path', '.md');

        $this->assertFalse($scanner->baseDirectoryExists());
    }

    public function test_returns_base_path(): void
    {
        $scanner = new TemplateScanner($this->fixturesPath, '.md');

        $this->assertSame($this->fixturesPath, $scanner->getBasePath());
    }

    public function test_ignores_files_with_different_extension(): void
    {
        $scanner = new TemplateScanner($this->fixturesPath, '.txt');
        $templates = $scanner->scan();

        $this->assertTrue($templates->isEmpty());
    }

    public function test_handles_extension_with_and_without_dot(): void
    {
        $scanner1 = new TemplateScanner($this->fixturesPath, '.md');
        $scanner2 = new TemplateScanner($this->fixturesPath, 'md');

        $this->assertEquals($scanner1->scan()->count(), $scanner2->scan()->count());
    }
}
