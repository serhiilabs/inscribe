<?php

declare(strict_types=1);

require_once __DIR__.'/vendor/autoload.php';

use SerhiiLabs\Inscribe\TemplateBuilder;
use SerhiiLabs\Inscribe\TemplateCompiler;
use SerhiiLabs\Inscribe\TemplateRegistry;

// Setup
$registry = new TemplateRegistry(__DIR__.'/tests/Fixtures/prompts');
$compiler = new TemplateCompiler;
$builder = new TemplateBuilder($registry, $compiler, "\n\n");

// Example 1: Simple include
echo "=== Example 1: Simple include ===\n";
$result = $builder
    ->make()
    ->separator(PHP_EOL)
    ->include('simple')
    ->build();
echo $result."\n\n";

// Example 2: With placeholders
echo "=== Example 2: With placeholders ===\n";
$result = $builder
    ->make()
    ->context(['name' => 'World', 'date' => 'Monday'])
    ->include('with-placeholders')
    ->build();
echo $result."\n\n";

// Example 3: Multiple includes with separator
echo "=== Example 3: Multiple includes ===\n";
$result = $builder
    ->make()
    ->separator("\n---\n")
    ->include('simple')
    ->raw('Custom text in between')
    ->include('simple')
    ->build();
echo $result."\n\n";

// Example 4: Context with inline override
echo "=== Example 4: Context with inline override ===\n";
$result = $builder
    ->make()
    ->context(['name' => 'Global', 'date' => 'Wednesday'])
    ->include('with-placeholders', ['name' => 'Overridden'])
    ->build();
echo $result."\n\n";

// Example 5: Nested templates
echo "=== Example 5: Nested template ===\n";
$result = $builder
    ->make()
    ->include('nested.deep.template')
    ->build();
echo $result."\n\n";

// Example 6: Build complex prompt
echo "=== Example 6: Complex prompt ===\n";
$result = $builder
    ->make()
    ->separator("\n\n")
    ->raw('You are a helpful assistant.')
    ->context(['name' => 'User', 'date' => 'today'])
    ->include('with-placeholders')
    ->raw('Please respond in a friendly manner.')
    ->build();
echo $result."\n";
