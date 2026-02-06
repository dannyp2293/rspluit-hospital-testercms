<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DoctorLeave;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AutoSoftDeleteDoctorLeave extends Command
{
    protected $signature = 'doctorleave:auto-soft-delete';

    protected $description = 'Auto soft delete doctor leave after expired (testing 1 day)';

    public function handle()
    {
        DoctorLeave::whereDate('end_date', '<=', Carbon::today()->subDays(1))
            ->whereNull('deleted_at')
            ->delete();


        $this->info('Auto soft delete completed.');
    }
}
