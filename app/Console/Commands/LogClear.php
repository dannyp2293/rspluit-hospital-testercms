<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class LogClear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * php artisan log:clear
     */
    protected $signature = 'log:clear';

    /**
     * The console command description.
     */
    protected $description = 'Kosongkan laravel.log agar tidak membebani server';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $logPath = storage_path('logs/laravel.log');

        if (!File::exists($logPath)) {
            $this->warn("⚠️ File laravel.log tidak ditemukan.");
            return Command::SUCCESS;
        }

        // Truncate laravel.log (bikin kosong tapi file tetap ada)
        file_put_contents($logPath, '');
        $this->info("✅ laravel.log berhasil dikosongkan.");

        return Command::SUCCESS;
    }
}
