<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class LogRetention extends Command
{
    /**
     * The name and signature of the console command.
     *
     * php artisan log:retention
     */
    protected $signature = 'log:retention {--days=7 : Jumlah hari untuk keep file log}';

    /**
     * The console command description.
     */
    protected $description = 'Hapus file log lama dan keep hanya sesuai retention days';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $logPath = storage_path('logs');

        $this->info(">>> Retention log: keep {$days} hari terakhir");

        if (!File::exists($logPath)) {
            $this->error("Folder logs tidak ditemukan: {$logPath}");
            return Command::FAILURE;
        }

        $files = File::files($logPath);
        $cutoff = Carbon::now()->subDays($days);

        foreach ($files as $file) {
            $lastModified = Carbon::createFromTimestamp(File::lastModified($file));
            if ($lastModified->lt($cutoff)) {
                File::delete($file);
                $this->line("🗑️ Deleted: {$file->getFilename()} (last modified: {$lastModified})");
            } else {
                $this->line("✅ Keep: {$file->getFilename()} (last modified: {$lastModified})");
            }
        }

        $this->info(">>> Done log retention");
        return Command::SUCCESS;
    }
}
