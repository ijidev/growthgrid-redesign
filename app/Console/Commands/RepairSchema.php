<?php

namespace App\Console\Commands;

use App\Support\SchemaRepair;
use Illuminate\Console\Command;

class RepairSchema extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'schema:repair';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create any tables or columns defined in remedy.sql that are missing from the database';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $result = SchemaRepair::repair();

        if ($result['tables'] === [] && $result['columns'] === []) {
            $this->info('Schema already matches remedy.sql.');
        }

        foreach ($result['tables'] as $table) {
            $this->line('Created table ' . $table);
        }

        foreach ($result['columns'] as $column) {
            $this->line('Added column ' . $column);
        }

        foreach ($result['errors'] as $error) {
            $this->error($error);
        }

        return $result['errors'] === [] ? self::SUCCESS : self::FAILURE;
    }
}
