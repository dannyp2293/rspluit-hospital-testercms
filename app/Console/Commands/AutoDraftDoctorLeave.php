<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DoctorLeave;
use Carbon\Carbon;

class AutoDraftDoctorLeave extends Command
{
    protected $signature = 'doctorleave:auto-draft';

    protected $description = 'Auto draft doctor leave after end_date passed';

    public function handle()
{
    \App\Models\DoctorLeave::whereDate('end_date', '<', \Carbon\Carbon::today())
        ->where('is_active', 1)
        ->update([
            'is_active' => 0
        ]);

    $this->info('Auto draft completed.');
}

}
