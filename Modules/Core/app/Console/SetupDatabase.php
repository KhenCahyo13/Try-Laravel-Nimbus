<?php

namespace Modules\Core\Console;

use Illuminate\Console\Command;

class SetupDatabase extends Command
{
    protected $signature = 'app:setup-database {--with-factories : Run module seeders after migrations}';

    protected $description = 'Run module migrations (and optional seeders) in sequence';

    public function handle(): int
    {
        $modules = [
            'Auth',
            'Core',
            'Catalog',
            'Membership',
            'Circulation',
        ];

        foreach ($modules as $module) {
            $this->info("Migrating {$module}...");
            $this->call('module:migrate', ['module' => $module]);
        }

        if ($this->option('with-factories')) {
            foreach ($modules as $module) {
                $this->info("Seeding {$module}...");
                $this->call('module:seed', ['module' => $module]);
            }
        }

        $this->info('All commands executed successfully.');

        return self::SUCCESS;
    }
}
