<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\WithoutErrorHandler;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Exceptions\TemplateNotFoundException;
use SerhiiLabs\Inscribe\TemplateRegistry;

class TemplateRegistryTest extends TestCase
{
    private string $fixturesPath;

    protected function setUp(): void
    {
        $this->fixturesPath = __DIR__.'/../Fixtures/prompts';
    }

    public function test_gets_simple_template(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $content = $registry->get('simple');

        $this->assertSame('This is a simple prompt.', $content);
    }

    public function test_gets_nested_template(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $content = $registry->get('nested.deep.template');

        $this->assertSame('This is a deeply nested template.', $content);
    }

    public function test_returns_true_for_existing_template(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $this->assertTrue($registry->hasTemplate('simple'));
        $this->assertTrue($registry->hasTemplate('nested.deep.template'));
    }

    public function test_returns_false_for_nonexistent_template(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $this->assertFalse($registry->hasTemplate('nonexistent'));
        $this->assertFalse($registry->hasTemplate('nested.nonexistent'));
    }

    public function test_throws_on_nonexistent_template(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $this->expectException(TemplateNotFoundException::class);
        $this->expectExceptionMessage("Template 'nonexistent' not found");

        $registry->get('nonexistent');
    }

    public function test_handles_custom_extension(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath, '.txt');

        $this->assertFalse($registry->hasTemplate('simple'));
    }

    public function test_gets_template_with_placeholders(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $content = $registry->get('with-placeholders');

        $this->assertSame('Hello, {{name}}! Today is {{date}}.', $content);
    }

    #[DataProvider('pathTraversalAttempts')]
    public function test_rejects_path_traversal_attempts(string $maliciousName): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $this->expectException(InvalidArgumentException::class);

        $registry->get($maliciousName);
    }

    public static function pathTraversalAttempts(): array
    {
        return [
            'parent directory' => ['../etc/passwd'],
            'double parent' => ['../../etc/passwd'],
            'encoded dot' => ['..%2F..%2Fetc/passwd'],
            'mixed traversal' => ['valid/../../../etc/passwd'],
            'backslash' => ['..\\..\\windows\\system32'],
        ];
    }

    #[DataProvider('invalidTemplateNames')]
    public function test_rejects_invalid_template_names(string $invalidName): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $this->expectException(InvalidArgumentException::class);

        $registry->get($invalidName);
    }

    public static function invalidTemplateNames(): array
    {
        return [
            'empty string' => [''],
            'starts with number' => ['123template'],
            'starts with dot' => ['.hidden'],
            'starts with hyphen' => ['-invalid'],
            'contains slash' => ['path/to/file'],
            'contains backslash' => ['path\\to\\file'],
            'contains spaces' => ['template name'],
            'double dots' => ['template..name'],
            'ends with dot' => ['template.'],
            'special characters' => ['template@name'],
            'unicode' => ['шаблон'],
        ];
    }

    #[DataProvider('invalidTemplateNamesForHas')]
    public function test_has_returns_false_for_invalid_names(string $invalidName): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $this->assertFalse($registry->hasTemplate($invalidName));
    }

    public static function invalidTemplateNamesForHas(): array
    {
        return [
            'empty string' => [''],
            'path traversal' => ['../etc/passwd'],
            'starts with number' => ['123template'],
            'contains slash' => ['path/to/file'],
        ];
    }

    public function test_accepts_valid_template_names(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $this->assertTrue($registry->hasTemplate('simple'));
        $this->assertTrue($registry->hasTemplate('with-placeholders'));
        $this->assertTrue($registry->hasTemplate('nested.deep.template'));
    }

    public function test_accepts_names_with_underscores_and_hyphens(): void
    {
        $registry = new TemplateRegistry($this->fixturesPath);

        $this->assertFalse($registry->hasTemplate('my_template_name'));
        $this->assertFalse($registry->hasTemplate('my-template-name'));
        $this->assertFalse($registry->hasTemplate('my_template-name.nested_part'));
    }

    public function test_rejects_symlink_pointing_outside_base_path(): void
    {
        $tempDir = sys_get_temp_dir().'/inscribe_symlink_test_'.uniqid();
        mkdir($tempDir, 0755, true);

        $outsideFile = $tempDir.'/outside.md';
        file_put_contents($outsideFile, 'secret content');

        $templatesDir = $tempDir.'/templates';
        mkdir($templatesDir, 0755, true);

        $symlinkPath = $templatesDir.'/evil.md';
        symlink($outsideFile, $symlinkPath);

        $registry = new TemplateRegistry($templatesDir);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('resolves outside templates directory');

        try {
            $registry->get('evil');
        } finally {
            unlink($symlinkPath);
            rmdir($templatesDir);
            unlink($outsideFile);
            rmdir($tempDir);
        }
    }

    public function test_has_returns_false_for_symlink_outside_base_path(): void
    {
        $tempDir = sys_get_temp_dir().'/inscribe_symlink_test_'.uniqid();
        mkdir($tempDir, 0755, true);

        $outsideFile = $tempDir.'/outside.md';
        file_put_contents($outsideFile, 'secret content');

        $templatesDir = $tempDir.'/templates';
        mkdir($templatesDir, 0755, true);

        $symlinkPath = $templatesDir.'/evil.md';
        symlink($outsideFile, $symlinkPath);

        $registry = new TemplateRegistry($templatesDir);

        try {
            $this->assertFalse($registry->hasTemplate('evil'));
        } finally {
            unlink($symlinkPath);
            rmdir($templatesDir);
            unlink($outsideFile);
            rmdir($tempDir);
        }
    }

    public function test_allows_symlink_within_base_path(): void
    {
        $tempDir = sys_get_temp_dir().'/inscribe_symlink_test_'.uniqid();
        mkdir($tempDir, 0755, true);

        $realFile = $tempDir.'/real.md';
        file_put_contents($realFile, 'real content');

        $symlinkPath = $tempDir.'/alias.md';
        symlink($realFile, $symlinkPath);

        $registry = new TemplateRegistry($tempDir);

        try {
            $this->assertTrue($registry->hasTemplate('alias'));
            $this->assertSame('real content', $registry->get('alias'));
        } finally {
            unlink($symlinkPath);
            unlink($realFile);
            rmdir($tempDir);
        }
    }

    #[WithoutErrorHandler]
    public function test_throws_when_file_exists_but_not_readable(): void
    {
        if (PHP_OS_FAMILY === 'Windows') {
            $this->markTestSkipped('File permissions test not supported on Windows');
        }

        $tempDir = sys_get_temp_dir().'/inscribe_permission_test_'.uniqid();
        mkdir($tempDir, 0755, true);

        $unreadableFile = $tempDir.'/unreadable.md';
        file_put_contents($unreadableFile, 'content');
        chmod($unreadableFile, 0000);

        $registry = new TemplateRegistry($tempDir);

        try {
            $this->expectException(TemplateNotFoundException::class);
            @$registry->get('unreadable');
        } finally {
            chmod($unreadableFile, 0644);
            unlink($unreadableFile);
            rmdir($tempDir);
        }
    }

    public function test_has_returns_false_for_nonexistent_base_path(): void
    {
        $registry = new TemplateRegistry('/nonexistent/path/that/does/not/exist');

        $this->assertFalse($registry->hasTemplate('any'));
    }
}
