<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Feature\Console;

use Illuminate\Support\Facades\File;
use SerhiiLabs\Inscribe\Tests\TestCase;

class ValidateTemplatesCommandTest extends TestCase
{
    private string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempDir = sys_get_temp_dir().'/inscribe_validate_test_'.uniqid();
        mkdir($this->tempDir, 0755, true);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->tempDir);
        parent::tearDown();
    }

    public function test_validates_correct_templates(): void
    {
        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('All 3 template(s) are valid')
            ->assertSuccessful();
    }

    public function test_detects_space_after_opening_braces(): void
    {
        $this->createTemplate('invalid.md', 'Hello, {{ name }}!');
        config(['inscribe.path' => $this->tempDir]);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('Space after opening braces')
            ->assertFailed();
    }

    public function test_detects_space_between_braces(): void
    {
        $this->createTemplate('invalid.md', 'Hello, { {name}}!');
        config(['inscribe.path' => $this->tempDir]);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('Space between opening braces')
            ->assertFailed();
    }

    public function test_detects_placeholder_starting_with_number(): void
    {
        $this->createTemplate('invalid.md', 'Value: {{123name}}');
        config(['inscribe.path' => $this->tempDir]);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('Name cannot start with a number')
            ->assertFailed();
    }

    public function test_detects_invalid_characters_in_placeholder(): void
    {
        $this->createTemplate('invalid.md', 'Value: {{user.name}}');
        config(['inscribe.path' => $this->tempDir]);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('Invalid characters in name')
            ->assertFailed();
    }

    public function test_detects_single_braces(): void
    {
        $this->createTemplate('invalid.md', 'Value: {name}');
        config(['inscribe.path' => $this->tempDir]);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('Single braces')
            ->assertFailed();
    }

    public function test_detects_unbalanced_braces(): void
    {
        $this->createTemplate('invalid.md', 'Value: {{name}');
        config(['inscribe.path' => $this->tempDir]);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('Unbalanced braces')
            ->assertFailed();
    }

    public function test_shows_error_for_nonexistent_directory(): void
    {
        config(['inscribe.path' => '/nonexistent/path']);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('Templates directory does not exist')
            ->assertFailed();
    }

    public function test_shows_warning_for_empty_directory(): void
    {
        config(['inscribe.path' => $this->tempDir]);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('No template files found')
            ->assertSuccessful();
    }

    public function test_validates_multiple_errors_in_one_file(): void
    {
        $content = <<<'MD'
Line one with {{ space }}.
Line two with {{123number}}.
Line three is fine with {{valid}}.
MD;
        $this->createTemplate('multi-error.md', $content);
        config(['inscribe.path' => $this->tempDir]);

        $this->artisan('inscribe:validate')
            ->expectsOutputToContain('Line 1:')
            ->expectsOutputToContain('Line 2:')
            ->assertFailed();
    }

    private function createTemplate(string $name, string $content): void
    {
        file_put_contents($this->tempDir.'/'.$name, $content);
    }
}
