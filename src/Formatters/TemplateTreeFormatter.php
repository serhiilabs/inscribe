<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Formatters;

use Illuminate\Support\Collection;

final class TemplateTreeFormatter
{
    private const TREE_BRANCH = '├── ';

    private const TREE_BRANCH_LAST = '└── ';

    private const TREE_VERTICAL = '│   ';

    private const TREE_INDENT = '    ';

    /**
     * @param  Collection<int, string>  $templates
     * @return Collection<int, string>
     */
    public function format(Collection $templates): Collection
    {
        $tree = $this->buildTree($templates);

        return collect($this->renderTree($tree));
    }

    /**
     * @param  Collection<int, string>  $templates
     * @return array<string, mixed>
     */
    private function buildTree(Collection $templates): array
    {
        $tree = [];

        foreach ($templates as $template) {
            $parts = explode('.', $template);
            $this->insertIntoTree($tree, $parts);
        }

        return $tree;
    }

    /**
     * @param  array<string, mixed>  $tree
     * @param  array<int, string>  $parts
     */
    private function insertIntoTree(array &$tree, array $parts): void
    {
        $current = &$tree;

        foreach ($parts as $part) {
            if (! isset($current[$part])) {
                $current[$part] = [];
            }
            $current = &$current[$part];
        }
    }

    /**
     * @param  array<string, mixed>  $tree
     * @return array<int, string>
     */
    private function renderTree(array $tree, string $prefix = ''): array
    {
        $lines = [];
        $keys = array_keys($tree);
        $lastIndex = count($keys) - 1;

        foreach ($keys as $index => $key) {
            $isLast = $index === $lastIndex;
            $branch = $isLast ? self::TREE_BRANCH_LAST : self::TREE_BRANCH;
            $children = $tree[$key];
            $hasChildren = ! empty($children);

            $label = $hasChildren ? $key.'/' : $key;
            $lines[] = $prefix.$branch.$label;

            if ($hasChildren) {
                $childPrefix = $prefix.($isLast ? self::TREE_INDENT : self::TREE_VERTICAL);
                $lines = array_merge($lines, $this->renderTree($children, $childPrefix));
            }
        }

        return $lines;
    }
}
