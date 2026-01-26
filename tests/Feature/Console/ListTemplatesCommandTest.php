<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Feature\Console;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use SerhiiLabs\Inscribe\Tests\TestCase;

class ListTemplatesCommandTest extends TestCase
{
    public function test_lists_available_templates_as_tree(): void
    {
        Artisan::call('inscribe:list');
        $output = Artisan::output();

        $this->assertStringContainsString('Available templates:', $output);
        $this->assertStringContainsString('nested/', $output);
        $this->assertStringContainsString('deep/', $output);
        $this->assertStringContainsString('└── template', $output);
        $this->assertStringContainsString('simple', $output);
        $this->assertStringContainsString('with-placeholders', $output);
        $this->assertStringContainsString('Total: 3 template(s)', $output);
    }

    public function test_shows_error_for_nonexistent_directory(): void
    {
        config(['inscribe.path' => '/nonexistent/path']);

        $this->artisan('inscribe:list')
            ->expectsOutputToContain('Templates directory does not exist')
            ->assertFailed();
    }

    public function test_shows_warning_for_empty_directory(): void
    {
        $emptyDir = sys_get_temp_dir().'/inscribe_test_empty_'.uniqid();
        mkdir($emptyDir);

        config(['inscribe.path' => $emptyDir]);

        $this->artisan('inscribe:list')
            ->expectsOutputToContain('No templates found')
            ->assertSuccessful();

        rmdir($emptyDir);
    }

    public function test_limits_display_when_exceeds_max(): void
    {
        $tempDir = sys_get_temp_dir().'/inscribe_limit_test_'.uniqid();
        mkdir($tempDir, 0755, true);

        for ($i = 1; $i <= 5; $i++) {
            file_put_contents($tempDir."/template{$i}.md", "content {$i}");
        }

        config(['inscribe.path' => $tempDir]);
        config(['inscribe.list.max_display' => 3]);

        Artisan::call('inscribe:list');
        $output = Artisan::output();

        $this->assertStringContainsString('Showing 3 of 5 templates', $output);
        $this->assertStringContainsString('--all', $output);
        $this->assertStringContainsString('Total: 5 template(s)', $output);

        File::deleteDirectory($tempDir);
    }

    public function test_shows_all_templates_with_all_flag(): void
    {
        $tempDir = sys_get_temp_dir().'/inscribe_all_test_'.uniqid();
        mkdir($tempDir, 0755, true);

        for ($i = 1; $i <= 5; $i++) {
            file_put_contents($tempDir."/template{$i}.md", "content {$i}");
        }

        config(['inscribe.path' => $tempDir]);
        config(['inscribe.list.max_display' => 3]);

        Artisan::call('inscribe:list', ['--all' => true]);
        $output = Artisan::output();

        $this->assertStringNotContainsString('Showing 3 of 5', $output);
        $this->assertStringContainsString('template1', $output);
        $this->assertStringContainsString('template5', $output);
        $this->assertStringContainsString('Total: 5 template(s)', $output);

        File::deleteDirectory($tempDir);
    }

    public function test_no_limit_warning_when_within_max(): void
    {
        Artisan::call('inscribe:list');
        $output = Artisan::output();

        $this->assertStringNotContainsString('Use --all to show all', $output);
    }
}
