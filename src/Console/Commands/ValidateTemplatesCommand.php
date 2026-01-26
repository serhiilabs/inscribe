<?php

declare(strict_types=1);

namespace SerhiiLabs\Inscribe\Console\Commands;

use Illuminate\Console\Command;
use SerhiiLabs\Inscribe\Actions\ValidateTemplatesAction;
use SerhiiLabs\Inscribe\Contracts\TemplateScannerInterface;
use SerhiiLabs\Inscribe\Support\DirectoryStatus;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand(name: 'inscribe:validate')]
final class ValidateTemplatesCommand extends Command
{
    protected $signature = 'inscribe:validate';

    protected $description = 'Validate placeholder syntax in all templates';

    public function handle(TemplateScannerInterface $scanner, ValidateTemplatesAction $action): int
    {
        $result = $action->execute($scanner);

        if ($result->status === DirectoryStatus::NotFound) {
            $this->components->error("Templates directory does not exist: $result->path");

            return self::FAILURE;
        }

        if ($result->status === DirectoryStatus::Empty) {
            $this->components->warn('No template files found to validate.');

            return self::SUCCESS;
        }

        foreach ($result->errorLines as $line) {
            $this->line($line);
        }

        $this->newLine();

        if ($result->hasErrors()) {
            $this->components->error("Validation failed: $result->failedCount file(s) with errors.");

            return self::FAILURE;
        }

        $this->components->info("All $result->totalCount template(s) are valid.");

        return self::SUCCESS;
    }
}
