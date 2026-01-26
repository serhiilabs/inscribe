<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Console\Commands;

use Illuminate\Console\Command;
use SerhiiLabs\Inscribe\Actions\ListTemplatesAction;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'inscribe:list')]
final class ListTemplatesCommand extends Command
{
    protected $signature = 'inscribe:list {--all : Show all templates without limit}';

    protected $description = 'List all available templates';

    public function handle(TemplateScannerInterface $scanner, ListTemplatesAction $action): int
    {
        $result = $action->execute($scanner, (bool) $this->option('all'));

        if ($result->status === DirectoryStatus::NotFound) {
            $this->components->error("Templates directory does not exist: $result->path");

            return self::FAILURE;
        }

        if ($result->status === DirectoryStatus::Empty) {
            $this->components->warn('No templates found.');

            return self::SUCCESS;
        }

        $this->components->info('Available templates:');
        $this->newLine();

        foreach ($result->lines as $line) {
            $this->line($line);
        }

        $this->newLine();

        if ($result->isLimited()) {
            $this->components->warn(
                "Showing $result->displayedCount of $result->totalCount templates. Use --all to show all."
            );
        }

        $this->components->info("Total: $result->totalCount template(s)");

        return self::SUCCESS;
    }
}
