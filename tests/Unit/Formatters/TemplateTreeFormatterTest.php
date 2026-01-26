<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Tests\Unit\Formatters;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use SerhiiLabs\Inscribe\Formatters\TemplateTreeFormatter;

class TemplateTreeFormatterTest extends TestCase
{
    private TemplateTreeFormatter $formatter;

    protected function setUp(): void
    {
        parent::setUp();
        $this->formatter = new TemplateTreeFormatter;
    }

    #[Test]
    public function it_formats_flat_templates_as_tree(): void
    {
        $templates = collect(['alpha', 'beta', 'gamma']);

        $result = $this->formatter->format($templates);

        $this->assertEquals([
            '├── alpha',
            '├── beta',
            '└── gamma',
        ], $result->all());
    }

    #[Test]
    public function it_formats_nested_templates_as_tree(): void
    {
        $templates = collect(['nested.deep.template', 'simple']);

        $result = $this->formatter->format($templates);

        $this->assertEquals([
            '├── nested/',
            '│   └── deep/',
            '│       └── template',
            '└── simple',
        ], $result->all());
    }

    #[Test]
    public function it_handles_single_template(): void
    {
        $templates = collect(['single']);

        $result = $this->formatter->format($templates);

        $this->assertEquals([
            '└── single',
        ], $result->all());
    }

    #[Test]
    public function it_handles_empty_collection(): void
    {
        $templates = collect([]);

        $result = $this->formatter->format($templates);

        $this->assertTrue($result->isEmpty());
    }

    #[Test]
    public function it_groups_templates_with_common_prefix(): void
    {
        $templates = collect(['api.users', 'api.posts', 'web.home']);

        $result = $this->formatter->format($templates);

        $this->assertEquals([
            '├── api/',
            '│   ├── users',
            '│   └── posts',
            '└── web/',
            '    └── home',
        ], $result->all());
    }

    #[Test]
    public function it_handles_deeply_nested_structure(): void
    {
        $templates = collect(['a.b.c.d']);

        $result = $this->formatter->format($templates);

        $this->assertEquals([
            '└── a/',
            '    └── b/',
            '        └── c/',
            '            └── d',
        ], $result->all());
    }
}
