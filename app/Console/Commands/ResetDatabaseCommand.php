<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetDatabaseCommand extends Command
{
    protected $signature = 'db:reset';
    protected $description = 'Reset the database by dropping all tables and running migrations';

    public function handle()
    {
        if (! $this->confirm('This will drop all tables and re-run migrations. Continue?')) {
            $this->info('Command cancelled.');
            return 1;
        }

        $this->info('Dropping all tables...');
        
        // Nonaktifkan foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Dapatkan semua nama tabel
        $tables = DB::select('SHOW TABLES');
        $databaseName = DB::getDatabaseName();
        
        foreach ($tables as $table) {
            $tableName = $table->{"Tables_in_{$databaseName}"};
            $this->line("Dropping table: {$tableName}");
            Schema::dropIfExists($tableName);
        }
        
        // Aktifkan kembali foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
        
        $this->info('\nRunning migrations...');
        $this->call('migrate', ['--force' => true]);
        
        $this->info('\nDatabase has been reset successfully!');
        
        return 0;
    }
}
